import { argon2id } from 'hash-wasm';

// ─── Helpers ──────────────────────────────────────────────────────────────────

function toBase64(buffer) {
    return btoa(String.fromCharCode(...new Uint8Array(buffer)));
}

function fromBase64(b64) {
    return Uint8Array.from(atob(b64), c => c.charCodeAt(0));
}

function randomBytes(n) {
    return crypto.getRandomValues(new Uint8Array(n));
}

// ─── KEK Derivation — Argon2id(password, salt) ───────────────────────────────

export function generateSalt() {
    return toBase64(randomBytes(16));
}

export async function deriveKEK(password, saltBase64) {
    const hashBytes = await argon2id({
        password,
        salt: fromBase64(saltBase64),
        parallelism: 1,
        iterations: 3,
        memorySize: 65536,  // 64 MiB
        hashLength: 32,
        outputType: 'binary',
    });

    return crypto.subtle.importKey(
        'raw',
        hashBytes,
        { name: 'AES-GCM' },
        false,
        ['encrypt', 'decrypt'],
    );
}

// ─── RSA-OAEP Key Pair Generation ────────────────────────────────────────────

export async function generateKeyPair() {
    const keyPair = await crypto.subtle.generateKey(
        {
            name: 'RSA-OAEP',
            modulusLength: 4096,
            publicExponent: new Uint8Array([1, 0, 1]),
            hash: 'SHA-256',
        },
        true,
        ['encrypt', 'decrypt'],
    );

    const [spki, pkcs8] = await Promise.all([
        crypto.subtle.exportKey('spki', keyPair.publicKey),
        crypto.subtle.exportKey('pkcs8', keyPair.privateKey),
    ]);

    return {
        publicKeyBase64: toBase64(spki),
        privateKeyBytes: new Uint8Array(pkcs8),
    };
}

// ─── Private Key Encryption / Decryption (KEK wraps private key) ─────────────

export async function encryptPrivateKey(privateKeyBytes, kek) {
    const iv = randomBytes(12);
    const encrypted = await crypto.subtle.encrypt(
        { name: 'AES-GCM', iv },
        kek,
        privateKeyBytes,
    );

    return {
        encryptedPrivateKeyBase64: toBase64(encrypted),
        privateKeyIVBase64: toBase64(iv),
    };
}

export async function decryptPrivateKey(encryptedPrivateKeyBase64, privateKeyIVBase64, kek) {
    const decrypted = await crypto.subtle.decrypt(
        { name: 'AES-GCM', iv: fromBase64(privateKeyIVBase64) },
        kek,
        fromBase64(encryptedPrivateKeyBase64),
    );

    return crypto.subtle.importKey(
        'pkcs8',
        decrypted,
        { name: 'RSA-OAEP', hash: 'SHA-256' },
        false,
        ['decrypt'],
    );
}

// ─── Public Key Import ────────────────────────────────────────────────────────

export async function importPublicKey(publicKeyBase64) {
    return crypto.subtle.importKey(
        'spki',
        fromBase64(publicKeyBase64),
        { name: 'RSA-OAEP', hash: 'SHA-256' },
        false,
        ['encrypt'],
    );
}

// ─── Registration Flow ────────────────────────────────────────────────────────
// Returns data to be stored in the database.
// Call this once when a user registers.

export async function register(password) {
    const saltBase64 = generateSalt();
    const kek = await deriveKEK(password, saltBase64);
    const { publicKeyBase64, privateKeyBytes } = await generateKeyPair();
    const { encryptedPrivateKeyBase64, privateKeyIVBase64 } = await encryptPrivateKey(privateKeyBytes, kek);

    return {
        saltBase64,
        publicKeyBase64,
        encryptedPrivateKeyBase64,
        privateKeyIVBase64,
    };
}

// ─── Login Flow ───────────────────────────────────────────────────────────────
// Returns the private key CryptoKey object (lives in RAM only — never exported).

export async function login(password, saltBase64, encryptedPrivateKeyBase64, privateKeyIVBase64) {
    const kek = await deriveKEK(password, saltBase64);
    return decryptPrivateKey(encryptedPrivateKeyBase64, privateKeyIVBase64, kek);
}

// ─── Save Password Entry ──────────────────────────────────────────────────────
// entryObject: { username, password, ...any other fields }
// Returns encrypted blobs to store in the database.

export async function encryptEntry(entryObject, publicKeyBase64) {
    const publicKey = await importPublicKey(publicKeyBase64);

    const itemKey = await crypto.subtle.generateKey(
        { name: 'AES-GCM', length: 256 },
        true,
        ['encrypt', 'decrypt'],
    );

    const iv = randomBytes(12);
    const encryptedEntry = await crypto.subtle.encrypt(
        { name: 'AES-GCM', iv },
        itemKey,
        new TextEncoder().encode(JSON.stringify(entryObject)),
    );

    const rawItemKey = await crypto.subtle.exportKey('raw', itemKey);
    const encryptedItemKey = await crypto.subtle.encrypt(
        { name: 'RSA-OAEP' },
        publicKey,
        rawItemKey,
    );

    return {
        encryptedEntryBase64: toBase64(encryptedEntry),
        entryIVBase64: toBase64(iv),
        encryptedItemKeyBase64: toBase64(encryptedItemKey),
    };
}

// ─── Decrypt Password Entry ───────────────────────────────────────────────────
// privateKey: CryptoKey from login()
// Returns the original entryObject: { username, password, ... }

export async function decryptEntry(encryptedEntryBase64, entryIVBase64, encryptedItemKeyBase64, privateKey) {
    const rawItemKey = await crypto.subtle.decrypt(
        { name: 'RSA-OAEP' },
        privateKey,
        fromBase64(encryptedItemKeyBase64),
    );

    const itemKey = await crypto.subtle.importKey(
        'raw',
        rawItemKey,
        { name: 'AES-GCM' },
        false,
        ['decrypt'],
    );

    const decrypted = await crypto.subtle.decrypt(
        { name: 'AES-GCM', iv: fromBase64(entryIVBase64) },
        itemKey,
        fromBase64(encryptedEntryBase64),
    );

    return JSON.parse(new TextDecoder().decode(decrypted));
}

// ─── Share Entry ──────────────────────────────────────────────────────────────
// Re-encrypts the item key for a recipient using their public key.
// Returns encryptedItemKeyBase64 to store alongside the shared entry for the recipient.

export async function reEncryptItemKeyForRecipient(encryptedItemKeyBase64, myPrivateKey, recipientPublicKeyBase64) {
    const rawItemKey = await crypto.subtle.decrypt(
        { name: 'RSA-OAEP' },
        myPrivateKey,
        fromBase64(encryptedItemKeyBase64),
    );

    const recipientPublicKey = await importPublicKey(recipientPublicKeyBase64);
    const encryptedForRecipient = await crypto.subtle.encrypt(
        { name: 'RSA-OAEP' },
        recipientPublicKey,
        rawItemKey,
    );

    return toBase64(encryptedForRecipient);
}
