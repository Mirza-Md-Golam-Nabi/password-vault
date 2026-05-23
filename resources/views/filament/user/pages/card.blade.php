<x-filament-panels::page>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 w-full lg:max-h-[calc(100vh-60px)] overflow-hidden bg-slate-50 dark:bg-zinc-950 py-2">

        {{-- Left column: Item list --}}
        <section class="lg:col-span-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl flex flex-col h-full overflow-hidden shadow-sm">

            <div class="p-5 border-b border-slate-100 dark:border-zinc-800 space-y-4 flex-shrink-0">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-zinc-100 tracking-tight">Vault Items</h2>
                        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">Manage your secure credentials</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 border border-primary-100 dark:border-primary-900/50">
                        {{ $this->items->count() }} Saved
                    </span>
                </div>

                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400 dark:text-zinc-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="search"
                        placeholder="Search by name or cardholder name"
                        class="w-full pl-9 pr-4 py-2.5 bg-slate-50 dark:bg-zinc-850 border border-slate-200 dark:border-zinc-800 rounded-xl text-sm text-slate-900 dark:text-zinc-100 placeholder-slate-400 dark:placeholder-zinc-500 focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 transition-all duration-200" />
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-2 custom-scrollbar">
                @foreach ($this->items as $item)
                    <button wire:click="selectItem({{ $item->id }})"
                        class="w-full text-left p-3.5 rounded-xl border transition-all duration-200 group relative overflow-hidden flex items-center gap-3.5
                            {{ $selectedItemId === $item->id
                                ? 'border-primary-500 ring-2 ring-primary-500/10 bg-primary-50/30 dark:bg-primary-950/10'
                                : 'bg-white dark:bg-zinc-900 border-slate-100 dark:border-zinc-800 hover:bg-slate-50 dark:hover:bg-zinc-850' }}">

                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-base transition-colors duration-200 uppercase
                            {{ $selectedItemId === $item->id
                                ? 'bg-primary-500 text-white'
                                : 'bg-slate-100 dark:bg-zinc-800 text-slate-700 dark:text-zinc-300 group-hover:bg-primary-50 dark:group-hover:bg-primary-950/30 group-hover:text-primary-600' }}">
                            {{ Str::substr($item->name, 0, 1) }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold truncate text-slate-900 dark:text-zinc-200">{{ $item->name }}</p>
                            <p class="text-xs truncate mt-0.5 text-slate-500 dark:text-zinc-400">{{ $item->cardholder_name }}</p>
                        </div>

                        <svg class="w-4 h-4 text-slate-400 dark:text-zinc-600 group-hover:text-slate-600 dark:group-hover:text-zinc-400 transform group-hover:translate-x-0.5 transition-transform"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                @endforeach
            </div>
        </section>

        {{-- Right column: Detail view --}}
        <section class="lg:col-span-7 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl flex flex-col h-full overflow-y-auto p-6 shadow-sm custom-scrollbar">

            @if ($this->selectedItem)
                <div class="w-full space-y-6">

                    {{-- Card header --}}
                    <div class="bg-slate-50 dark:bg-zinc-850/50 rounded-2xl p-6 flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/30 uppercase tracking-wider mb-2">
                                Encrypted AES-256
                            </span>
                            <h3 class="text-2xl font-bold text-slate-900 dark:text-zinc-100 tracking-tight truncate">
                                {{ $this->selectedItem->name }}
                            </h3>
                        </div>

                        <div class="flex items-center gap-2 flex-shrink-0">
                            <button
                                wire:click="mountAction('edit', @js(['id' => $this->selectedItem->id]))"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-slate-200 dark:border-zinc-700 text-slate-600 dark:text-zinc-300 bg-white dark:bg-zinc-900 hover:bg-primary-50 hover:text-primary-600 hover:border-primary-200 dark:hover:bg-primary-950/20 dark:hover:text-primary-400 dark:hover:border-primary-800 transition-all duration-200 shadow-sm"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </button>

                            <button
                                wire:click="mountAction('share', @js(['id' => $this->selectedItem->id]))"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-emerald-200 dark:border-emerald-900/50 text-emerald-600 dark:text-emerald-400 bg-white dark:bg-zinc-900 hover:bg-emerald-50 hover:border-emerald-300 dark:hover:bg-emerald-950/20 dark:hover:border-emerald-800 transition-all duration-200 shadow-sm"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                                Share
                            </button>

                            <button
                                wire:click="mountAction('delete', @js(['id' => $this->selectedItem->id]))"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold border border-red-200 dark:border-red-900/50 text-red-600 dark:text-red-400 bg-white dark:bg-zinc-900 hover:bg-red-50 hover:border-red-300 dark:hover:bg-red-950/20 dark:hover:border-red-800 transition-all duration-200 shadow-sm"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete
                            </button>

                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-500 to-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-md shadow-primary-500/20">
                                🔑
                            </div>
                        </div>
                    </div>

                    {{-- Credentials --}}
                    <div class="space-y-5" wire:key="creds-{{ $this->selectedItem->id }}-{{ $this->selectedItem->updated_at?->timestamp }}">

                        {{-- Cardholder name --}}
                        <div class="group/field">
                            <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">Cardholder Name</label>
                            <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 select-all truncate pr-4">
                                    {{ $this->selectedItem->cardholder_name }}
                                </span>
                                <button type="button" x-data="{ copied: false }"
                                    @click="navigator.clipboard.writeText('{{ $this->selectedItem->cardholder_name }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="text-xs font-semibold text-primary-600 dark:text-primary-400 flex-shrink-0">
                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- Card Number --}}
                        <div class="group/field">
                            <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">Card Number</label>
                            <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 select-all truncate pr-4">
                                    {{ implode(' ', str_split(str_replace(' ', '', $this->selectedItem->card_number), 4)) }}
                                </span>
                                <button type="button" x-data="{ copied: false }"
                                    @click="navigator.clipboard.writeText('{{ $this->selectedItem->card_number }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="text-xs font-semibold text-primary-600 dark:text-primary-400 flex-shrink-0">
                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- Expire --}}
                        <div class="group/field">
                            <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">Expire</label>
                            <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 select-all truncate pr-4">
                                    {{  $this->selectedItem->expiry }}
                                </span>
                                <button type="button" x-data="{ copied: false }"
                                    @click="navigator.clipboard.writeText('{{ $this->selectedItem->expiry }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="text-xs font-semibold text-primary-600 dark:text-primary-400 flex-shrink-0">
                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- Cvv --}}
                        <div class="group/field" x-data="{
                            shown: false,
                            copied: false,
                            loading: false,
                            plaintext: '',
                            error: '',
                            encryptedPassword: '{{ $this->selectedItem->encrypted_cvv }}',
                            iv: '{{ $this->selectedItem->iv }}',
                            encryptedItemKey: '{{ $this->selectedItem->encrypted_item_key }}',

                            async reveal() {
                                if (this.shown) {
                                    this.shown = false;
                                    this.plaintext = '';
                                    return;
                                }
                                if (!window.VaultPrivateKey) {
                                    this.error = 'Session expired. Please log in again.';
                                    return;
                                }
                                this.loading = true;
                                this.error = '';
                                try {
                                    this.plaintext = await window.VaultCrypto.decryptEntry(
                                        this.encryptedPassword,
                                        this.iv,
                                        this.encryptedItemKey,
                                        window.VaultPrivateKey
                                    );
                                    this.shown = true;
                                } catch {
                                    this.error = 'Decryption failed. Data may be corrupted.';
                                } finally {
                                    this.loading = false;
                                }
                            },

                            async copyPassword() {
                                if (!this.shown) {
                                    await this.reveal();
                                    if (!this.shown) return;
                                }
                                await navigator.clipboard.writeText(this.plaintext);
                                this.copied = true;
                                setTimeout(() => this.copied = false, 2000);
                            }
                        }">
                            <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">CVV</label>

                            <p x-show="error" x-text="error" class="text-xs text-red-500 font-medium mb-2" x-cloak></p>

                            <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                <span class="font-mono text-sm tracking-wide text-slate-800 dark:text-zinc-200 select-all truncate pr-4"
                                    x-text="shown ? plaintext : '••••••••••••••••'">
                                </span>
                                <div class="flex items-center gap-3 ml-2 flex-shrink-0">
                                    <button @click="reveal()" type="button" :disabled="loading"
                                        class="text-xs font-medium text-slate-500 dark:text-zinc-400 hover:text-slate-700 transition-colors disabled:opacity-50">
                                        <span x-show="loading">...</span>
                                        <span x-show="!loading" x-text="shown ? 'Hide' : 'Show'"></span>
                                    </button>
                                    <span class="w-px h-3 bg-slate-200 dark:bg-zinc-700"></span>
                                    <button @click="copyPassword()" type="button"
                                        class="text-xs font-semibold text-primary-600 dark:text-primary-400">
                                        <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            @else
                {{-- Empty state --}}
                <div class="m-auto text-center max-w-sm py-12">
                    <div class="w-20 h-20 mx-auto rounded-3xl bg-slate-50 dark:bg-zinc-850 flex items-center justify-center text-slate-400 dark:text-zinc-500 mb-5 border border-slate-100 dark:border-zinc-800">
                        <svg class="w-10 h-10 animate-pulse text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-zinc-200 tracking-tight">No Item Selected</h3>
                    <p class="mt-1.5 text-xs text-slate-400 dark:text-zinc-500 leading-relaxed">Click on any item from the left to view its details.</p>
                </div>
            @endif
        </section>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #3f3f46; }
        .fi-main-ctn, .fi-main { overflow: visible !important; }
        .fi-page-header-main-ctn { padding-block: 0px !important; }
        .fi-header { display: none !important; }
    </style>

    <x-filament-actions::modals />
</x-filament-panels::page>
