<x-filament-panels::page>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">

        <button wire:click="mountAction('login')"
            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-200 transition text-left">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 shrink-0">
                <x-heroicon-o-key class="w-5 h-5 text-blue-600" />
            </div>
            <div>
                <p class="font-semibold text-gray-900 dark:text-white text-sm">Login</p>
                <p class="text-xs text-gray-500">Username & password</p>
            </div>
        </button>

        <button wire:click="mountAction('passkey')"
            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-200 transition text-left">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 shrink-0">
                <x-heroicon-o-finger-print class="w-5 h-5 text-blue-600" />
            </div>
            <div>
                <p class="font-semibold text-gray-900 dark:text-white text-sm">Passkey</p>
                <p class="text-xs text-gray-500">Passwordless sign-in</p>
            </div>
        </button>

        <button wire:click="mountAction('card')"
            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-200 transition text-left">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 shrink-0">
                <x-heroicon-o-credit-card class="w-5 h-5 text-blue-600" />
            </div>
            <div>
                <p class="font-semibold text-gray-900 dark:text-white text-sm">Card</p>
                <p class="text-xs text-gray-500">Credit or debit</p>
            </div>
        </button>

        {{-- <button wire:click="mountAction('identity')"
            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-200 transition text-left">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 shrink-0">
                <x-heroicon-o-user class="w-5 h-5 text-blue-600" />
            </div>
            <div>
                <p class="font-semibold text-gray-900 dark:text-white text-sm">Identity</p>
                <p class="text-xs text-gray-500">Personal info</p>
            </div>
        </button>

        <button wire:click="mountAction('secure_note')"
            class="flex items-center gap-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-blue-200 transition text-left col-span-1">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 shrink-0">
                <x-heroicon-o-document-text class="w-5 h-5 text-blue-600" />
            </div>
            <div>
                <p class="font-semibold text-gray-900 dark:text-white text-sm">Secure note</p>
                <p class="text-xs text-gray-500">Free-form notes</p>
            </div>
        </button> --}}

    </div>

    <div class="flex items-center gap-2 border-t border-gray-100">
        <x-heroicon-o-shield-check class="w-4 h-4 text-gray-400" />
        <p class="text-xs text-gray-400">Items are encrypted on this device before saving.</p>
    </div>

    <style>
        .fi-header { display: none !important; }
    </style>

    {{-- এই দুটো লাইন যোগ করো --}}
    <x-filament-actions::modals />

</x-filament-panels::page>