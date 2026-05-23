import {
    login,
    encryptEntry,
    decryptEntry,
    register,
    deriveKEK,
    reEncryptItemKeyForRecipient,
} from "./encryption/vault.js";

window.VaultCrypto = { login, encryptEntry, decryptEntry, register, reEncryptItemKeyForRecipient };
window.VaultPrivateKey = null;

// Temporarily holds the plaintext password between form submit and 'zk-data' event
let loginTempPassword = null;
let zkNewItemBound = false;

// ─── Helpers ──────────────────────────────────────────────────────────────────

function toBase64(buffer) {
    return btoa(String.fromCharCode(...new Uint8Array(buffer)));
}

function fromBase64(b64) {
    return Uint8Array.from(atob(b64), c => c.charCodeAt(0));
}

async function importPrivateKey(pkcs8Bytes) {
    return crypto.subtle.importKey(
        'pkcs8',
        pkcs8Bytes,
        { name: 'RSA-OAEP', hash: 'SHA-256' },
        false,
        ['decrypt'],
    );
}

// ─── Session Storage: persist private key across full-page redirects ──────────

async function savePrivateKeyToSession(rawPkcs8Bytes) {
    sessionStorage.setItem('vault_pk', toBase64(rawPkcs8Bytes));
}

async function restorePrivateKey() {
    if (window.VaultPrivateKey) return;

    // Pending data written synchronously before redirect — derive key now
    const pending = sessionStorage.getItem('_vault_zk_pending');
    if (pending) {
        try {
            const { p, s, epk, kiv } = JSON.parse(pending);
            sessionStorage.removeItem('_vault_zk_pending');
            await deriveAndStorePrivateKey(p, s, epk, kiv);
        } catch {
            sessionStorage.removeItem('_vault_zk_pending');
        }
        return;
    }

    const stored = sessionStorage.getItem('vault_pk');
    if (!stored) return;
    try {
        window.VaultPrivateKey = await importPrivateKey(fromBase64(stored));
    } catch {
        sessionStorage.removeItem('vault_pk');
        window.VaultPrivateKey = null;
    }
}

// ─── Helper: Find the Livewire component that owns a given element ────────────

function findComponent(el) {
    let node = el.parentElement;
    while (node && !node.hasAttribute("wire:id")) {
        node = node.parentElement;
    }
    return node ? Livewire.find(node.getAttribute("wire:id")) : null;
}

// ─── Registration ─────────────────────────────────────────────────────────────

function setupZKRegisterForm() {
    if (window.location.pathname !== "/user/register") return;

    const form = document.getElementById("form");
    if (!form || form.dataset.encryptBound) return;
    form.dataset.encryptBound = "true";

    form.addEventListener(
        "submit",
        async (e) => {
            e.preventDefault();
            e.stopImmediatePropagation();

            const password =
                document.getElementById("form.password")?.value ?? "";
            if (!password) return;

            const component = findComponent(form);
            if (!component) return;

            const {
                saltBase64,
                publicKeyBase64,
                encryptedPrivateKeyBase64,
                privateKeyIVBase64,
            } = await register(password);

            // Decrypt private key raw bytes, store in sessionStorage, import as CryptoKey
            const kek = await deriveKEK(password, saltBase64);
            const rawBytes = await crypto.subtle.decrypt(
                { name: 'AES-GCM', iv: fromBase64(privateKeyIVBase64) },
                kek,
                fromBase64(encryptedPrivateKeyBase64),
            );
            await savePrivateKeyToSession(new Uint8Array(rawBytes));
            window.VaultPrivateKey = await importPrivateKey(new Uint8Array(rawBytes));

            await Promise.all([
                component.set("data.salt", saltBase64),
                component.set("data.public_key", publicKeyBase64),
                component.set(
                    "data.encrypted_private_key",
                    encryptedPrivateKeyBase64,
                ),
                component.set("data.private_key_iv", privateKeyIVBase64),
            ]);

            component.call("register");
        },
        true, // capture phase — fires before Livewire's bubble-phase listener
    );
}

// ─── Login ────────────────────────────────────────────────────────────────────

function setupZKLoginForm() {
    if (window.location.pathname !== "/user/login") return;

    const form = document.getElementById("form");
    if (!form || form.dataset.encryptBound) return;
    form.dataset.encryptBound = "true";

    form.addEventListener(
        "submit",
        (e) => {
            e.preventDefault();
            e.stopImmediatePropagation();

            // Hold the plaintext password — needed after the server responds
            loginTempPassword =
                document.getElementById("form.password")?.value ?? "";

            const component = findComponent(form);
            if (component) component.call("authenticate");
        },
        true,
    );
}

// ─── Key derivation helper ────────────────────────────────────────────────────

async function deriveAndStorePrivateKey(password, salt, encryptedPrivateKey, privateKeyIV) {
    try {
        const kek = await deriveKEK(password, salt);
        const rawBytes = await crypto.subtle.decrypt(
            { name: 'AES-GCM', iv: fromBase64(privateKeyIV) },
            kek,
            fromBase64(encryptedPrivateKey),
        );
        await savePrivateKeyToSession(new Uint8Array(rawBytes));
        window.VaultPrivateKey = await importPrivateKey(new Uint8Array(rawBytes));
        sessionStorage.removeItem('_vault_zk_pending');
    } catch {
        window.VaultPrivateKey = null;
        sessionStorage.removeItem('vault_pk');
    }
}

// ─── ZK data event — fired by PHP only on successful authentication ───────────

// The zk-data event fires before a full-page redirect. Argon2id (~300-500 ms)
// cannot complete before the page navigates, so we store everything synchronously
// first. restorePrivateKey() on the next page finishes the derivation.
function registerZKDataListener() {
    Livewire.on(
        "zk-data",
        ({ salt, encrypted_private_key, private_key_iv }) => {
            const password = loginTempPassword;
            loginTempPassword = null;

            if (!password || !salt) return;

            // Persist synchronously so it survives a full-page redirect
            try {
                sessionStorage.setItem('_vault_zk_pending', JSON.stringify({
                    p:    password,
                    s:    salt,
                    epk:  encrypted_private_key,
                    kiv: private_key_iv,
                }));
            } catch { /* storage full — best effort */ }

            // Also start derivation immediately for SPA / no-redirect cases
            deriveAndStorePrivateKey(password, salt, encrypted_private_key, private_key_iv);
        },
    );
}

// ─── New Item — Action Handlers ──────────────────────────────────────────────
// Each handler: intercepts submit, encrypts the sensitive field, sets hidden
// Livewire state, then calls callMountedAction.
// Action form data lives at mountedActions.{index}.data.* in Livewire state.

async function handleLoginAction(e, component, index) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const password = component.mountedActions[index]?.data?.password ?? "";
    if (!password) return;

    const publicKey = await component.call("getPublicKey");
    if (!publicKey) return;

    const { encryptedEntryBase64, entryIVBase64, encryptedItemKeyBase64 } =
        await window.VaultCrypto.encryptEntry(password, publicKey);

    const path = `mountedActions.${index}.data`;
    await Promise.all([
        component.set(`${path}.encrypted_password`, encryptedEntryBase64),
        component.set(`${path}.iv`, entryIVBase64),
        component.set(`${path}.encrypted_item_key`, encryptedItemKeyBase64),
    ]);

    component.call("callMountedAction");
}

async function handleEditPasswordAction(e, component, index) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const password = component.mountedActions[index]?.data?.password ?? "";
    if (!password) return;

    const publicKey = await component.call("getPublicKey");
    if (!publicKey) return;

    const { encryptedEntryBase64, entryIVBase64, encryptedItemKeyBase64 } =
        await window.VaultCrypto.encryptEntry(password, publicKey);

    const path = `mountedActions.${index}.data`;
    await Promise.all([
        component.set(`${path}.encrypted_password`, encryptedEntryBase64),
        component.set(`${path}.iv`, entryIVBase64),
        component.set(`${path}.encrypted_item_key`, encryptedItemKeyBase64),
    ]);

    component.call("callMountedAction");
}

async function handleShareAction(e, component, index) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const data = component.mountedActions[index]?.data ?? {};
    const email = data.email ?? '';
    if (!email) return;

    if (!window.VaultPrivateKey) {
        await component.call('notifyError', 'Session expired. Please log in again.');
        return;
    }

    const encryptedItemKey = data.encrypted_item_key ?? '';
    if (!encryptedItemKey) return;

    const result = await component.call('getRecipientPublicKey', email);

    if (result?.error) {
        await component.call('notifyError', result.error);
        return;
    }

    try {
        const reEncryptedKey = await window.VaultCrypto.reEncryptItemKeyForRecipient(
            encryptedItemKey,
            window.VaultPrivateKey,
            result.public_key,
        );

        const path = `mountedActions.${index}.data`;
        await Promise.all([
            component.set(`${path}.recipient_id`, result.id),
            component.set(`${path}.re_encrypted_item_key`, reEncryptedKey),
        ]);

        component.call('callMountedAction');
    } catch {
        await component.call('notifyError', 'Encryption failed. Please try again.');
    }
}

async function handleEditCardAction(e, component, index) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const cvv = component.mountedActions[index]?.data?.cvv ?? "";
    if (!cvv) return;

    const publicKey = await component.call("getPublicKey");
    if (!publicKey) return;

    const { encryptedEntryBase64, entryIVBase64, encryptedItemKeyBase64 } =
        await window.VaultCrypto.encryptEntry(cvv, publicKey);

    const path = `mountedActions.${index}.data`;
    await Promise.all([
        component.set(`${path}.encrypted_cvv`, encryptedEntryBase64),
        component.set(`${path}.iv`, entryIVBase64),
        component.set(`${path}.encrypted_item_key`, encryptedItemKeyBase64),
    ]);

    component.call("callMountedAction");
}

async function handleEditPasskeyAction(e, component, index) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const credentialId = component.mountedActions[index]?.data?.credential_id ?? "";
    if (!credentialId) return;

    const publicKey = await component.call("getPublicKey");
    if (!publicKey) return;

    const { encryptedEntryBase64, entryIVBase64, encryptedItemKeyBase64 } =
        await window.VaultCrypto.encryptEntry(credentialId, publicKey);

    const path = `mountedActions.${index}.data`;
    await Promise.all([
        component.set(`${path}.encrypted_credential_id`, encryptedEntryBase64),
        component.set(`${path}.iv`, entryIVBase64),
        component.set(`${path}.encrypted_item_key`, encryptedItemKeyBase64),
    ]);

    component.call("callMountedAction");
}

async function handleCardAction(e, component, index) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const cvv = component.mountedActions[index]?.data?.cvv ?? "";
    if (!cvv) return;

    const publicKey = await component.call("getPublicKey");
    if (!publicKey) return;

    const { encryptedEntryBase64, entryIVBase64, encryptedItemKeyBase64 } =
        await window.VaultCrypto.encryptEntry(cvv, publicKey);

    const path = `mountedActions.${index}.data`;
    await Promise.all([
        component.set(`${path}.encrypted_cvv`, encryptedEntryBase64),
        component.set(`${path}.iv`, entryIVBase64),
        component.set(`${path}.encrypted_item_key`, encryptedItemKeyBase64),
    ]);

    component.call("callMountedAction");
}

async function handlePasskeyAction(e, component, index) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const credentialId = component.mountedActions[index]?.data?.credential_id ?? "";
    if (!credentialId) return;

    const publicKey = await component.call("getPublicKey");
    if (!publicKey) return;

    const { encryptedEntryBase64, entryIVBase64, encryptedItemKeyBase64 } =
        await window.VaultCrypto.encryptEntry(credentialId, publicKey);

    const path = `mountedActions.${index}.data`;
    await Promise.all([
        component.set(`${path}.encrypted_credential_id`, encryptedEntryBase64),
        component.set(`${path}.iv`, entryIVBase64),
        component.set(`${path}.encrypted_item_key`, encryptedItemKeyBase64),
    ]);

    component.call("callMountedAction");
}

// ─── New Item — Dispatcher ────────────────────────────────────────────────────

function setupZKNewItemForm() {
    if (zkNewItemBound) return;
    zkNewItemBound = true;

    document.addEventListener(
        "submit",
        async (e) => {
            const component = findComponent(e.target);
            if (!component) return;

            const actions = component.mountedActions ?? [];

            const loginIndex   = actions.findIndex((a) => a?.name === "login");
            const passkeyIndex = actions.findIndex((a) => a?.name === "passkey");
            const cardIndex    = actions.findIndex((a) => a?.name === "card");
            const shareIndex   = actions.findIndex((a) => a?.name === "share");
            const editIndex    = actions.findIndex((a) => a?.name === "edit");

            if (loginIndex !== -1)   return handleLoginAction(e, component, loginIndex);
            if (passkeyIndex !== -1) return handlePasskeyAction(e, component, passkeyIndex);
            if (cardIndex !== -1)    return handleCardAction(e, component, cardIndex);
            if (shareIndex !== -1)   return handleShareAction(e, component, shareIndex);
            if (editIndex !== -1) {
                const editData = actions[editIndex]?.data ?? {};
                if ('encrypted_credential_id' in editData) return handleEditPasskeyAction(e, component, editIndex);
                if ('encrypted_cvv' in editData)           return handleEditCardAction(e, component, editIndex);
                return handleEditPasswordAction(e, component, editIndex);
            }
        },
        true,
    );
}

// ─── Edit Modal — Decrypt & Pre-fill ─────────────────────────────────────────
// fillForm() sends encrypted_password/iv/encrypted_item_key via hidden fields.
// On each commit, JS decrypts and calls component.set() to fill the password
// field. The password field has no dehydrated(false) so component.set() works.
// editPrefillSet prevents re-decryption on subsequent commits once filled.

const editPrefillSet = new Set();

function setupZKEditPrefill() {
    Livewire.hook('commit', ({ component, succeed }) => {
        succeed(() => {
            // component in hook context is the internal object — use Livewire.find()
            // to get the proper proxy where PHP public properties are accessible.
            const wire = Livewire.find(component.id);
            if (!wire) return;

            const actions = wire.mountedActions ?? [];
            const editIdx = actions.findIndex((a) => a?.name === 'edit');

            if (editIdx === -1) {
                editPrefillSet.clear();
                return;
            }

            const data = actions[editIdx]?.data ?? {};

            if (!window.VaultPrivateKey) return;

            // Password edit prefill
            if (data.encrypted_password && data.iv && data.encrypted_item_key && !data.password) {
                const sessionKey = data.encrypted_password.slice(0, 16);
                if (!editPrefillSet.has(sessionKey)) {
                    editPrefillSet.add(sessionKey);
                    window.VaultCrypto.decryptEntry(
                        data.encrypted_password,
                        data.iv,
                        data.encrypted_item_key,
                        window.VaultPrivateKey,
                    ).then((plaintext) => {
                        wire.set(`mountedActions.${editIdx}.data.password`, plaintext);
                    }).catch(() => {
                        editPrefillSet.delete(sessionKey);
                    });
                }
                return;
            }

            // Passkey edit prefill
            if (data.encrypted_credential_id && data.iv && data.encrypted_item_key && !data.credential_id) {
                const sessionKey = data.encrypted_credential_id.slice(0, 16);
                if (!editPrefillSet.has(sessionKey)) {
                    editPrefillSet.add(sessionKey);
                    window.VaultCrypto.decryptEntry(
                        data.encrypted_credential_id,
                        data.iv,
                        data.encrypted_item_key,
                        window.VaultPrivateKey,
                    ).then((plaintext) => {
                        wire.set(`mountedActions.${editIdx}.data.credential_id`, plaintext);
                    }).catch(() => {
                        editPrefillSet.delete(sessionKey);
                    });
                }
                return;
            }

            // Card edit prefill
            if (data.encrypted_cvv && data.iv && data.encrypted_item_key && !data.cvv) {
                const sessionKey = data.encrypted_cvv.slice(0, 16);
                if (!editPrefillSet.has(sessionKey)) {
                    editPrefillSet.add(sessionKey);
                    window.VaultCrypto.decryptEntry(
                        data.encrypted_cvv,
                        data.iv,
                        data.encrypted_item_key,
                        window.VaultPrivateKey,
                    ).then((plaintext) => {
                        wire.set(`mountedActions.${editIdx}.data.cvv`, plaintext);
                    }).catch(() => {
                        editPrefillSet.delete(sessionKey);
                    });
                }
            }
        });
    });
}

// ─── Bootstrap ────────────────────────────────────────────────────────────────

document.addEventListener("livewire:init", async () => {
    await restorePrivateKey(); // Restore key after full-page redirect

    registerZKDataListener(); // Once — event listener survives navigation

    setupZKRegisterForm();
    setupZKLoginForm();
    setupZKNewItemForm();
    setupZKEditPrefill();

    document.addEventListener("livewire:navigated", async () => {
        await restorePrivateKey(); // Restore key after SPA navigation
        setupZKRegisterForm();
        setupZKLoginForm();
        setupZKNewItemForm();
    });
});
