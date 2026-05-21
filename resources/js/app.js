import {
    login,
    encryptEntry,
    decryptEntry,
    register,
} from "./encryption/vault.js";

window.VaultCrypto = { login, encryptEntry, decryptEntry, register };
window.VaultPrivateKey = null;

// Temporarily holds the plaintext password between form submit and 'zk-data' event
let loginTempPassword = null;
let zkNewItemBound = false;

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

            // Decrypt private key and keep it in RAM for this session
            window.VaultPrivateKey = await login(
                password,
                saltBase64,
                encryptedPrivateKeyBase64,
                privateKeyIVBase64,
            );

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

// ─── ZK data event — fired by PHP only on successful authentication ───────────

// Registered once at init; loginTempPassword is module-level so it persists
// between the submit handler and this async callback.
function registerZKDataListener() {
    Livewire.on(
        "zk-data",
        async ({ salt, encrypted_private_key, private_key_iv }) => {
            if (!loginTempPassword || !salt) return;

            try {
                // Derive KEK → decrypt RSA private key → store in RAM
                window.VaultPrivateKey = await login(
                    loginTempPassword,
                    salt,
                    encrypted_private_key,
                    private_key_iv,
                );
            } catch {
                window.VaultPrivateKey = null;
            } finally {
                loginTempPassword = null; // Clear from memory immediately
            }
        },
    );
}

// ─── New Item — Login Action Modal ───────────────────────────────────────────
// Intercept the Filament action modal form submit, encrypt entry, then call
// callMountedAction so the server only ever receives encrypted data.
// Action form data lives at mountedActions.{index}.data.* in Livewire state.

function setupZKNewItemForm() {
    if (zkNewItemBound) return;
    zkNewItemBound = true;

    document.addEventListener(
        "submit",
        async (e) => {
            const form = e.target;
            const component = findComponent(form);
            if (!component) return;

            // Only handle the 'login' action modal
            const actions = component.mountedActions ?? [];
            const loginIndex = actions.findIndex((a) => a?.name === "login");
            if (loginIndex === -1) return;

            e.preventDefault();
            e.stopImmediatePropagation();

            const actionData = actions[loginIndex]?.data ?? {};
            const password = actionData.password  ?? "";

            if (!password) return;

            const publicKey = await component.call("getPublicKey");
            if (!publicKey) return;

            const { encryptedEntryBase64, entryIVBase64, encryptedItemKeyBase64 } =
                await window.VaultCrypto.encryptEntry(
                    password,
                    publicKey,
                );

            const statePath = `mountedActions.${loginIndex}.data`;
            await Promise.all([
                component.set(`${statePath}.encrypted_password`, encryptedEntryBase64),
                component.set(`${statePath}.iv`, entryIVBase64),
                component.set(`${statePath}.encrypted_item_key`, encryptedItemKeyBase64),
            ]);

            component.call("callMountedAction");
        },
        true,
    );
}

// ─── Bootstrap ────────────────────────────────────────────────────────────────

document.addEventListener("livewire:init", () => {
    registerZKDataListener(); // Once — event listener survives navigation

    setupZKRegisterForm();
    setupZKLoginForm();
    setupZKNewItemForm();

    document.addEventListener("livewire:navigated", () => {
        setupZKRegisterForm();
        setupZKLoginForm();
        setupZKNewItemForm();
    });
});
