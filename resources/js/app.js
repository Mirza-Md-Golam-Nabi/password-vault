import {
    login,
    encryptEntry,
    decryptEntry,
    register,
} from "./encryption/vault.js";

window.VaultCrypto = { login, encryptEntry, decryptEntry, register };

function setupZKRegisterForm() {
    const path = window.location.pathname;

    if (path !== "/user/register") {
        return;
    }

    const form = document.getElementById("form");

    if (!form || form.dataset.encryptBound) return;

    form.dataset.encryptBound = "true";

    form.addEventListener(
        "submit",
        async (e) => {
            // Capture phase — fires before Livewire's wire:submit handler
            e.preventDefault();
            e.stopImmediatePropagation();

            const password =
                document.getElementById("form.password")?.value ?? "";

            if (!password) {
                form.submit();
                return;
            }


            // Find the parent Livewire component
            let wireEl = form.parentElement;
            while (wireEl && !wireEl.hasAttribute("wire:id")) {
                wireEl = wireEl.parentElement;
            }

            const component = wireEl
                ? Livewire.find(wireEl.getAttribute("wire:id"))
                : null;
                
            if (!component) return;

            const {
                saltBase64,
                publicKeyBase64,
                encryptedPrivateKeyBase64,
                privateKeyIVBase64,
            } = await register(password);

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
        true,
    ); // true = capture phase → fires before Livewire's bubble-phase listener
}

document.addEventListener("livewire:init", () => {
    setupZKRegisterForm();
    document.addEventListener("livewire:navigated", setupZKRegisterForm);
});
