<x-filament-panels::page>
    <div class="flex flex-col gap-3 w-full lg:max-h-[calc(100vh-60px)] overflow-hidden bg-slate-50 dark:bg-zinc-950 py-2">

        {{-- ── Main tab switcher ── --}}
        <div class="flex gap-1 p-1 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl w-fit shadow-sm flex-shrink-0">
            <button wire:click="switchTab('with_me')"
                class="px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-200
                    {{ $this->activeTab === 'with_me' ? 'bg-primary-500 text-white shadow-sm' : 'text-slate-500 dark:text-zinc-400 hover:text-slate-700 dark:hover:text-zinc-200' }}">
                Shared With Me
            </button>
            <button wire:click="switchTab('with_others')"
                class="px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-200
                    {{ $this->activeTab === 'with_others' ? 'bg-primary-500 text-white shadow-sm' : 'text-slate-500 dark:text-zinc-400 hover:text-slate-700 dark:hover:text-zinc-200' }}">
                Shared With Others
            </button>
        </div>

        {{-- ── Sub-tab switcher ── --}}
        <div class="flex gap-1 flex-shrink-0">
            @foreach (['all' => 'All', 'password' => 'Password', 'passkey' => 'Passkey', 'card' => 'Card'] as $key => $label)
                <button wire:click="switchSubTab('{{ $key }}')"
                    class="px-4 py-1.5 rounded-lg text-xs font-semibold transition-all duration-200
                        {{ $this->activeSubTab === $key
                            ? 'bg-slate-800 dark:bg-zinc-100 text-white dark:text-zinc-900'
                            : 'bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 text-slate-500 dark:text-zinc-400 hover:text-slate-700 dark:hover:text-zinc-200' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- ══════════════════════════════════════════════════
             SHARED WITH ME
        ══════════════════════════════════════════════════ --}}
        @if ($this->activeTab === 'with_me')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 flex-1 overflow-hidden min-h-0">

                {{-- Left: item list --}}
                <section class="lg:col-span-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl flex flex-col overflow-hidden shadow-sm">
                    <div class="px-5 py-4 border-b border-slate-100 dark:border-zinc-800 flex items-center justify-between flex-shrink-0">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-zinc-100">Shared With Me</h2>
                            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">Items others shared with you</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 border border-primary-100 dark:border-primary-900/50">
                            {{ $this->sharedWithMe->count() }} Items
                        </span>
                    </div>

                    <div class="flex-1 overflow-y-auto custom-scrollbar">
                        @forelse ($this->sharedWithMe as $share)
                            @php
                                $type = class_basename($share->shareable_type);
                                $typeColors = [
                                    'Password' => 'bg-blue-100 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400',
                                    'PassKey'  => 'bg-violet-100 dark:bg-violet-950/40 text-violet-600 dark:text-violet-400',
                                    'Card'     => 'bg-amber-100 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400',
                                ];
                                $typeColor = $typeColors[$type] ?? 'bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-400';
                            @endphp
                            <button wire:click="selectShare({{ $share->id }})"
                                class="w-full text-left px-4 py-3.5 border-b border-slate-50 dark:border-zinc-800/50 flex items-center gap-3 transition-colors duration-150 group
                                    {{ $selectedShareId === $share->id
                                        ? 'bg-primary-50/50 dark:bg-primary-950/10'
                                        : 'hover:bg-slate-50 dark:hover:bg-zinc-850' }}">
                                <div class="w-9 h-9 rounded-xl {{ $selectedShareId === $share->id ? 'bg-primary-500 text-white' : 'bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-300' }} flex items-center justify-center font-bold text-sm uppercase flex-shrink-0 transition-colors">
                                    {{ Str::substr($share->shareable?->name ?? '?', 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-zinc-100 truncate">
                                        {{ $share->shareable?->name ?? 'Unknown' }}
                                    </p>
                                    <p class="text-xs text-slate-400 dark:text-zinc-500 mt-0.5 truncate">
                                        by {{ $share->owner?->name ?? '—' }}
                                    </p>
                                </div>
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded uppercase tracking-wide {{ $typeColor }} flex-shrink-0">
                                    {{ $type }}
                                </span>
                            </button>
                        @empty
                            <div class="flex flex-col items-center justify-center h-full py-16 text-center px-6">
                                <div class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-zinc-850 flex items-center justify-center mb-3 border border-slate-100 dark:border-zinc-800">
                                    <svg class="w-7 h-7 text-slate-300 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                    </svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-600 dark:text-zinc-400">No items shared with you</p>
                                <p class="text-xs text-slate-400 dark:text-zinc-500 mt-1">Items shared by others will appear here.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- Right: detail / decrypt view --}}
                <section class="lg:col-span-7 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl flex flex-col overflow-y-auto p-6 shadow-sm custom-scrollbar">

                    @if ($this->selectedShare)
                        @php
                            $share = $this->selectedShare;
                            $type  = class_basename($share->shareable_type);
                        @endphp

                        <div class="w-full space-y-5" wire:key="share-detail-{{ $share->id }}">

                            {{-- Header --}}
                            <div class="bg-slate-50 dark:bg-zinc-850/50 rounded-2xl p-5 flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    @php
                                        $badgeColors = [
                                            'Password' => 'bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 border-blue-100 dark:border-blue-900/30',
                                            'PassKey'  => 'bg-violet-50 dark:bg-violet-950/30 text-violet-600 dark:text-violet-400 border-violet-100 dark:border-violet-900/30',
                                            'Card'     => 'bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 border-amber-100 dark:border-amber-900/30',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border mb-2 {{ $badgeColors[$type] ?? '' }}">
                                        {{ $type }}
                                    </span>
                                    <h3 class="text-xl font-bold text-slate-900 dark:text-zinc-100 truncate">
                                        {{ $share->shareable?->name ?? 'Unknown' }}
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-zinc-400 mt-1">
                                        Shared by <span class="font-semibold text-slate-700 dark:text-zinc-300">{{ $share->owner?->name ?? '—' }}</span>
                                        · {{ $share->created_at?->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-primary-500 to-indigo-600 text-white flex items-center justify-center font-bold text-base shadow-md flex-shrink-0">
                                    🔑
                                </div>
                            </div>

                            {{-- Fields --}}
                            <div class="space-y-4">

                                {{-- ── PASSWORD type ── --}}
                                @if ($type === 'Password')

                                    {{-- Username --}}
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">USERNAME</label>
                                        <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                            <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 truncate pr-4">
                                                {{ $share->shareable?->username ?? '—' }}
                                            </span>
                                            <button type="button" x-data="{ copied: false }"
                                                @click="navigator.clipboard.writeText('{{ $share->shareable?->username }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="text-xs font-semibold text-primary-600 dark:text-primary-400 flex-shrink-0">
                                                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Password (encrypted) --}}
                                    <div x-data="{
                                        shown: false, loading: false, copied: false, plaintext: '', error: '',
                                        encryptedData:    '{{ $share->shareable?->encrypted_password ?? '' }}',
                                        iv:               '{{ $share->shareable?->iv ?? '' }}',
                                        encryptedItemKey: '{{ $share->encrypted_item_key }}',
                                        async reveal() {
                                            if (this.shown) { this.shown = false; this.plaintext = ''; return; }
                                            if (!window.VaultPrivateKey) { this.error = 'Session expired. Please log in again.'; return; }
                                            this.loading = true; this.error = '';
                                            try {
                                                this.plaintext = await window.VaultCrypto.decryptEntry(this.encryptedData, this.iv, this.encryptedItemKey, window.VaultPrivateKey);
                                                this.shown = true;
                                            } catch { this.error = 'Decryption failed.'; }
                                            finally { this.loading = false; }
                                        },
                                        async copyPlaintext() {
                                            if (!this.shown) { await this.reveal(); if (!this.shown) return; }
                                            await navigator.clipboard.writeText(this.plaintext);
                                            this.copied = true; setTimeout(() => this.copied = false, 2000);
                                        }
                                    }">
                                        <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">PASSWORD</label>
                                        <p x-show="error" x-text="error" class="text-xs text-red-500 mb-1.5" x-cloak></p>
                                        <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                            <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 truncate pr-4" x-text="shown ? plaintext : '••••••••••••••••'"></span>
                                            <div class="flex items-center gap-3 flex-shrink-0">
                                                <button @click="reveal()" type="button" :disabled="loading" class="text-xs font-medium text-slate-500 dark:text-zinc-400 hover:text-slate-700 disabled:opacity-50">
                                                    <span x-show="loading">...</span>
                                                    <span x-show="!loading" x-text="shown ? 'Hide' : 'Show'"></span>
                                                </button>
                                                <span class="w-px h-3 bg-slate-200 dark:bg-zinc-700"></span>
                                                <button @click="copyPlaintext()" type="button" class="text-xs font-semibold text-primary-600 dark:text-primary-400">
                                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                {{-- ── PASSKEY type ── --}}
                                @elseif ($type === 'PassKey')

                                    {{-- Username --}}
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">USERNAME</label>
                                        <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                            <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 truncate pr-4">{{ $share->shareable?->username ?? '—' }}</span>
                                            <button type="button" x-data="{ copied: false }"
                                                @click="navigator.clipboard.writeText('{{ $share->shareable?->username }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="text-xs font-semibold text-primary-600 dark:text-primary-400 flex-shrink-0">
                                                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Credential ID (encrypted) --}}
                                    <div x-data="{
                                        shown: false, loading: false, copied: false, plaintext: '', error: '',
                                        encryptedData:    '{{ $share->shareable?->encrypted_credential_id ?? '' }}',
                                        iv:               '{{ $share->shareable?->iv ?? '' }}',
                                        encryptedItemKey: '{{ $share->encrypted_item_key }}',
                                        async reveal() {
                                            if (this.shown) { this.shown = false; this.plaintext = ''; return; }
                                            if (!window.VaultPrivateKey) { this.error = 'Session expired. Please log in again.'; return; }
                                            this.loading = true; this.error = '';
                                            try {
                                                this.plaintext = await window.VaultCrypto.decryptEntry(this.encryptedData, this.iv, this.encryptedItemKey, window.VaultPrivateKey);
                                                this.shown = true;
                                            } catch { this.error = 'Decryption failed.'; }
                                            finally { this.loading = false; }
                                        },
                                        async copyPlaintext() {
                                            if (!this.shown) { await this.reveal(); if (!this.shown) return; }
                                            await navigator.clipboard.writeText(this.plaintext);
                                            this.copied = true; setTimeout(() => this.copied = false, 2000);
                                        }
                                    }">
                                        <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">CREDENTIAL ID</label>
                                        <p x-show="error" x-text="error" class="text-xs text-red-500 mb-1.5" x-cloak></p>
                                        <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                            <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 truncate pr-4" x-text="shown ? plaintext : '••••••••••••••••'"></span>
                                            <div class="flex items-center gap-3 flex-shrink-0">
                                                <button @click="reveal()" type="button" :disabled="loading" class="text-xs font-medium text-slate-500 dark:text-zinc-400 hover:text-slate-700 disabled:opacity-50">
                                                    <span x-show="loading">...</span>
                                                    <span x-show="!loading" x-text="shown ? 'Hide' : 'Show'"></span>
                                                </button>
                                                <span class="w-px h-3 bg-slate-200 dark:bg-zinc-700"></span>
                                                <button @click="copyPlaintext()" type="button" class="text-xs font-semibold text-primary-600 dark:text-primary-400">
                                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                {{-- ── CARD type ── --}}
                                @elseif ($type === 'Card')

                                    {{-- Cardholder Name --}}
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">CARDHOLDER NAME</label>
                                        <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                            <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 truncate pr-4">{{ $share->shareable?->cardholder_name ?? '—' }}</span>
                                            <button type="button" x-data="{ copied: false }"
                                                @click="navigator.clipboard.writeText('{{ $share->shareable?->cardholder_name }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="text-xs font-semibold text-primary-600 dark:text-primary-400 flex-shrink-0">
                                                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Card Number --}}
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">CARD NUMBER</label>
                                        <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                            <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 truncate pr-4 tracking-widest">
                                                {{ implode(' ', str_split(str_replace(' ', '', $share->shareable?->card_number ?? ''), 4)) }}
                                            </span>
                                            <button type="button" x-data="{ copied: false }"
                                                @click="navigator.clipboard.writeText('{{ $share->shareable?->card_number }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="text-xs font-semibold text-primary-600 dark:text-primary-400 flex-shrink-0">
                                                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Expiry --}}
                                    <div>
                                        <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">EXPIRY</label>
                                        <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                            <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 truncate pr-4">{{ $share->shareable?->expiry ?? '—' }}</span>
                                            <button type="button" x-data="{ copied: false }"
                                                @click="navigator.clipboard.writeText('{{ $share->shareable?->expiry }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="text-xs font-semibold text-primary-600 dark:text-primary-400 flex-shrink-0">
                                                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- CVV (encrypted) --}}
                                    <div x-data="{
                                        shown: false, loading: false, copied: false, plaintext: '', error: '',
                                        encryptedData:    '{{ $share->shareable?->encrypted_cvv ?? '' }}',
                                        iv:               '{{ $share->shareable?->iv ?? '' }}',
                                        encryptedItemKey: '{{ $share->encrypted_item_key }}',
                                        async reveal() {
                                            if (this.shown) { this.shown = false; this.plaintext = ''; return; }
                                            if (!window.VaultPrivateKey) { this.error = 'Session expired. Please log in again.'; return; }
                                            this.loading = true; this.error = '';
                                            try {
                                                this.plaintext = await window.VaultCrypto.decryptEntry(this.encryptedData, this.iv, this.encryptedItemKey, window.VaultPrivateKey);
                                                this.shown = true;
                                            } catch { this.error = 'Decryption failed.'; }
                                            finally { this.loading = false; }
                                        },
                                        async copyPlaintext() {
                                            if (!this.shown) { await this.reveal(); if (!this.shown) return; }
                                            await navigator.clipboard.writeText(this.plaintext);
                                            this.copied = true; setTimeout(() => this.copied = false, 2000);
                                        }
                                    }">
                                        <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">CVV</label>
                                        <p x-show="error" x-text="error" class="text-xs text-red-500 mb-1.5" x-cloak></p>
                                        <div class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                            <span class="font-mono text-sm text-slate-800 dark:text-zinc-200 truncate pr-4" x-text="shown ? plaintext : '•••'"></span>
                                            <div class="flex items-center gap-3 flex-shrink-0">
                                                <button @click="reveal()" type="button" :disabled="loading" class="text-xs font-medium text-slate-500 dark:text-zinc-400 hover:text-slate-700 disabled:opacity-50">
                                                    <span x-show="loading">...</span>
                                                    <span x-show="!loading" x-text="shown ? 'Hide' : 'Show'"></span>
                                                </button>
                                                <span class="w-px h-3 bg-slate-200 dark:bg-zinc-700"></span>
                                                <button @click="copyPlaintext()" type="button" class="text-xs font-semibold text-primary-600 dark:text-primary-400">
                                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                @endif
                            </div>
                        </div>

                    @else
                        <div class="m-auto text-center max-w-xs py-12">
                            <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-50 dark:bg-zinc-850 flex items-center justify-center mb-4 border border-slate-100 dark:border-zinc-800">
                                <svg class="w-8 h-8 text-primary-400 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold text-slate-700 dark:text-zinc-300">No Item Selected</h3>
                            <p class="mt-1 text-xs text-slate-400 dark:text-zinc-500">Click an item from the left to view and decrypt its contents.</p>
                        </div>
                    @endif
                </section>
            </div>
        @endif

        {{-- ══════════════════════════════════════════════════
             SHARED WITH OTHERS
        ══════════════════════════════════════════════════ --}}
        @if ($this->activeTab === 'with_others')
            <section class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl shadow-sm flex flex-col flex-1 overflow-hidden">

                <div class="px-6 py-4 border-b border-slate-100 dark:border-zinc-800 flex items-center justify-between flex-shrink-0">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-zinc-100">Shared With Others</h2>
                        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">Items you have shared with others</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 border border-primary-100 dark:border-primary-900/50">
                        {{ $this->sharedWithOthers->count() }} Items
                    </span>
                </div>

                @if ($this->sharedWithOthers->isEmpty())
                    <div class="flex-1 flex flex-col items-center justify-center py-16 text-center">
                        <div class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-zinc-850 flex items-center justify-center mb-3 border border-slate-100 dark:border-zinc-800">
                            <svg class="w-7 h-7 text-slate-300 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-600 dark:text-zinc-400">You haven't shared anything yet</p>
                    </div>
                @else
                    <div class="flex-1 overflow-y-auto custom-scrollbar divide-y divide-slate-100 dark:divide-zinc-800">
                        @foreach ($this->sharedWithOthers as $share)
                            @php
                                $type = class_basename($share->shareable_type);
                                $typeColors = [
                                    'Password' => 'bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 border-blue-100 dark:border-blue-900/30',
                                    'PassKey'  => 'bg-violet-50 dark:bg-violet-950/30 text-violet-600 dark:text-violet-400 border-violet-100 dark:border-violet-900/30',
                                    'Card'     => 'bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 border-amber-100 dark:border-amber-900/30',
                                ];
                                $typeColor = $typeColors[$type] ?? 'bg-slate-50 dark:bg-zinc-800 text-slate-500 border-slate-100';
                                $statusColors = [
                                    'pending' => 'bg-yellow-50 dark:bg-yellow-950/30 text-yellow-600 dark:text-yellow-400 border-yellow-100 dark:border-yellow-900/30',
                                    'active'  => 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-900/30',
                                    'revoked' => 'bg-red-50 dark:bg-red-950/30 text-red-500 dark:text-red-400 border-red-100 dark:border-red-900/30',
                                ];
                                $statusColor = $statusColors[$share->status->value] ?? '';
                                $isRevoked = $share->status->value === 'revoked';
                            @endphp
                            <div class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 dark:hover:bg-zinc-850 transition-colors duration-150 {{ $isRevoked ? 'opacity-60' : '' }}">
                                <div class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-zinc-800 flex items-center justify-center font-bold text-sm text-slate-600 dark:text-zinc-300 uppercase flex-shrink-0">
                                    {{ Str::substr($share->shareable?->name ?? '?', 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-zinc-100 truncate">
                                        {{ $share->shareable?->name ?? 'Unknown' }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">
                                        To <span class="font-semibold text-slate-700 dark:text-zinc-300">{{ $share->recipient?->name ?? '—' }}</span>
                                        · {{ $share->created_at?->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $typeColor }}">
                                        {{ $type }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $statusColor }}">
                                        {{ $share->status->value }}
                                    </span>
                                    @if (! $isRevoked)
                                        <button
                                            wire:click="mountAction('revokeShare', @js(['id' => $share->id]))"
                                            wire:loading.attr="disabled"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wide border border-red-200 dark:border-red-900/50 text-red-500 dark:text-red-400 bg-white dark:bg-zinc-900 hover:bg-red-50 dark:hover:bg-red-950/20 transition-colors duration-150">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                            </svg>
                                            Revoke
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

    </div>

    <x-filament-actions::modals />

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #3f3f46; }
        .fi-main-ctn, .fi-main { overflow: visible !important; }
        .fi-page-header-main-ctn { padding-block: 0px !important; }
        .fi-header { display: none !important; }
    </style>
</x-filament-panels::page>
