<x-filament-panels::page>
    <div
        class="grid grid-cols-1 lg:grid-cols-12 gap-3 w-full lg:h-[calc(100vh-60x)] lg:max-h-[calc(100vh-60px)] overflow-hidden bg-slate-50 dark:bg-zinc-950 py-2">

        {{-- ===================================================== --}}
        {{-- বাম কলাম: আইটেম লিস্ট                                   --}}
        {{-- ===================================================== --}}
        <section
            class="lg:col-span-5 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl flex flex-col h-full overflow-hidden shadow-sm">

            {{-- হেডার ও সার্চ (ফিক্সড) --}}
            <div class="p-5 border-b border-slate-100 dark:border-zinc-800 space-y-4 flex-shrink-0">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-zinc-100 tracking-tight">Vault Items</h2>
                        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">Manage your secure credentials</p>
                    </div>
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 border border-primary-100 dark:border-primary-900/50">
                        {{ $this->items->count() }} Saved
                    </span>
                </div>

                <div class="relative">
                    <span
                        class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400 dark:text-zinc-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="search"
                        placeholder="Search by name, username or url..."
                        class="w-full pl-9 pr-4 py-2.5 bg-slate-50 dark:bg-zinc-850 border border-slate-200 dark:border-zinc-800 rounded-xl text-sm text-slate-900 dark:text-zinc-100 placeholder-slate-400 dark:placeholder-zinc-500 focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/10 transition-all duration-200" />
                </div>
            </div>

            {{-- লিস্ট ভিউ স্ক্রোল এরিয়া --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-2 custom-scrollbar">
                @foreach ($this->items as $item)
                    <button wire:click="selectItem({{ $item->id }})"
                        class="w-full text-left p-3.5 rounded-xl border transition-all duration-200 group relative overflow-hidden flex items-center gap-3.5
                            {{ $selectedItemId === $item->id ? 'border-primary-500 ring-2 ring-primary-500/10 bg-primary-50/30 dark:bg-primary-950/10' : 'bg-white dark:bg-zinc-900 border-slate-100 dark:border-zinc-800 hover:bg-slate-50 dark:hover:bg-zinc-850' }}">

                        <div
                            class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-base transition-colors duration-200 uppercase
                            {{ $selectedItemId === $item->id ? 'bg-primary-500 text-white' : 'bg-slate-100 dark:bg-zinc-800 text-slate-700 dark:text-zinc-300 group-hover:bg-primary-50 dark:group-hover:bg-primary-950/30 group-hover:text-primary-600' }}">
                            {{ Str::substr($item->name, 0, 1) }}
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold truncate text-slate-900 dark:text-zinc-200">
                                {{ $item->name }}
                            </p>
                            <p class="text-xs truncate mt-0.5 text-slate-500 dark:text-zinc-400">
                                {{ $item->username }}
                            </p>
                        </div>

                        <div
                            class="text-slate-400 dark:text-zinc-600 group-hover:text-slate-600 dark:group-hover:text-zinc-400">
                            <svg class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>

        {{-- ===================================================== --}}
        {{-- ডান কলাম: ডিটেইল ভিউ                                    --}}
        {{-- ===================================================== --}}
        <section
            class="lg:col-span-7 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl flex flex-col h-full overflow-y-auto p-6 shadow-sm custom-scrollbar">

            @if ($this->selectedItem)
                <div class="w-full space-y-6">

                    {{-- কার্ড হেডার --}}
                    <div class="bg-slate-50 dark:bg-zinc-850/50 rounded-2xl p-6 flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/30 uppercase tracking-wider mb-2">
                                Encrypted AES-256
                            </span>
                            <h3 class="text-2xl font-bold text-slate-900 dark:text-zinc-100 tracking-tight truncate">
                                {{ $this->selectedItem->name }}</h3>
                            <a href="{{ $this->selectedItem->url }}" target="_blank"
                                class="inline-flex items-center gap-1 text-xs text-primary-600 dark:text-primary-400 hover:underline mt-1.5 font-medium group">
                                <svg class="w-3.5 h-3.5 opacity-60 group-hover:opacity-100 transition-opacity"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18ZM12 3v18M3 12h18M12 3c2.5 3 3 6.5 3 9s-.5 6-3 9M12 3c-2.5 3-3 6.5-3 9s.5 6 3 9" />
                                </svg>
                                <span>{{ $this->selectedItem->url }}</span>
                            </a>
                        </div>
                        <div
                            class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-500 to-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-md shadow-primary-500/20">
                            🔑</div>
                    </div>

                    {{-- ক্রেডেনশিয়ালস --}}
                    <div class="space-y-5">
                        <div class="group/field">
                            <label
                                class="text-[10px] font-bold text-slate-400 dark:text-zinc-500  tracking-widest block mb-1.5">User
                                Name</label>
                            <div
                                class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                <span
                                    class="font-mono text-sm text-slate-800 dark:text-zinc-200 select-all truncate pr-4">{{ $this->selectedItem->username }}</span>
                                <button type="button" x-data="{ copied: false }"
                                    @click="
                                            navigator.clipboard.writeText('{{ $this->selectedItem->username }}');
                                            copied = true;
                                            setTimeout(() => copied = false, 2000);
                                        "
                                    class="text-xs font-semibold text-primary-600 dark:text-primary-400">
                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                </button>
                            </div>
                        </div>

                        <div class="group/field" x-data="{
                            shown: false,
                            copied: false,
                            loading: false,
                            plaintext: '',
                            masterPassword: '',
                            showMasterPrompt: false,
                            error: '',

                            async reveal() {
                                if (this.shown) {
                                    this.shown = false;
                                    this.plaintext = '';
                                    this.masterPassword = '';
                                    return;
                                }
                                this.showMasterPrompt = true;
                            },

                            async doDecrypt() {
                                this.loading = true;
                                this.error = '';
                                try {
                                    this.plaintext = await window.decryptPassword(
                                        '{{ $this->selectedItem->encrypted_password }}',
                                        '{{ $this->selectedItem->password_iv }}',
                                        '{{ $this->selectedItem->encrypted_dek }}',
                                        '{{ $this->selectedItem->dek_iv }}',
                                        this.masterPassword,
                                        window.userSalt
                                    );
                                    this.shown = true;
                                    this.showMasterPrompt = false;
                                } catch (e) {
                                    this.error = 'Wrong master password or corrupted data.';
                                } finally {
                                    this.loading = false;
                                }
                            },

                            async copyPassword() {
                                const val = this.shown ?
                                    this.plaintext :
                                    '{{ $this->selectedItem->encrypted_password }}';
                                if (!this.shown) { this.reveal(); return; }
                                await navigator.clipboard.writeText(val);
                                this.copied = true;
                                setTimeout(() => this.copied = false, 2000);
                            }
                        }">
                            <label
                                class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 tracking-widest block mb-1.5">Password</label>
                            {{-- Master Password Prompt Modal --}}
                            <div x-show="showMasterPrompt" x-transition
                                class="mb-3 bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-900/40 rounded-xl p-4 space-y-3">
                                <p class="text-xs font-semibold text-amber-700 dark:text-amber-400">
                                    🔐 Enter your Login Password
                                </p>
                                <div class="flex gap-2">
                                    <input x-model="masterPassword" type="password" placeholder="Master password..."
                                        @keydown.enter="doDecrypt()"
                                        class="flex-1 px-3 py-2 text-sm bg-white dark:bg-zinc-900 border border-amber-200 dark:border-amber-900/50 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400/30 text-slate-800 dark:text-zinc-200 placeholder-slate-400" />
                                    <button @click="doDecrypt()" :disabled="loading || !masterPassword"
                                        class="px-4 py-2 bg-amber-500 hover:bg-amber-600 disabled:opacity-50 text-white text-xs font-bold rounded-lg transition-colors">
                                        <span x-show="!loading">Unlock</span>
                                        <span x-show="loading">...</span>
                                    </button>
                                    <button @click="showMasterPrompt = false; masterPassword = ''; error = ''"
                                        class="px-3 py-2 text-xs text-slate-500 hover:text-slate-700 dark:text-zinc-400 dark:hover:text-zinc-200">
                                        Cancel
                                    </button>
                                </div>
                                <p x-show="error" x-text="error" class="text-xs text-red-500 font-medium"></p>
                            </div>

                            {{-- Password Display Row --}}
                            <div
                                class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                <span
                                    class="font-mono text-sm tracking-wide text-slate-800 dark:text-zinc-200 select-all truncate pr-4"
                                    x-text="shown ? plaintext : '••••••••••••••••'">
                                </span>
                                <div class="flex items-center gap-3 ml-2 flex-shrink-0">
                                    <button @click="reveal()" type="button"
                                        class="text-xs font-medium text-slate-500 dark:text-zinc-400 hover:text-slate-700 transition-colors"
                                        x-text="shown ? 'Hide' : 'Show'">
                                    </button>
                                    <span class="w-px h-3 bg-slate-200 dark:bg-zinc-700"></span>
                                    <button @click="copyPassword()" type="button"
                                        class="text-xs font-semibold text-primary-600 dark:text-primary-400">
                                        <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="group/field">
                            <label
                                class="text-[10px] font-bold text-slate-400 dark:text-zinc-500  tracking-widest block mb-1.5">Website</label>
                            <div
                                class="flex items-center justify-between bg-slate-50 dark:bg-zinc-850 rounded-xl px-4 py-3 border border-slate-100 dark:border-zinc-800">
                                <span
                                    class="font-mono text-sm text-slate-800 dark:text-zinc-200 select-all truncate pr-4">{{ $this->selectedItem->url }}</span>
                                <button type="button" x-data="{ copied: false }"
                                    @click="
                                        navigator.clipboard.writeText('{{ $this->selectedItem->url }}');
                                        copied = true;
                                        setTimeout(() => copied = false, 2000);
                                    "
                                    class="text-xs font-semibold text-primary-600 dark:text-primary-400">
                                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- ক্রিপ্টো মেটাডেটা --}}
                    {{-- <div class="space-y-3">
                        <h4 class="text-xs font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-widest px-1">Crypto Metadata & Initialization Vectors</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-slate-50 dark:bg-zinc-850/30 rounded-xl p-4 border border-slate-100 dark:border-zinc-800/60">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-wider block mb-1">Password IV</label>
                                <span class="font-mono text-xs text-slate-600 dark:text-zinc-400 break-all bg-white dark:bg-zinc-900 p-2.5 rounded block border border-slate-100 dark:border-zinc-800/60" x-text="selectedItem.iv"></span>
                            </div>
                            <div class="bg-slate-50 dark:bg-zinc-850/30 rounded-xl p-4 border border-slate-100 dark:border-zinc-800/60">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-wider block mb-1">DEK IV</label>
                                <span class="font-mono text-xs text-slate-600 dark:text-zinc-400 break-all bg-white dark:bg-zinc-900 p-2.5 rounded block border border-slate-100 dark:border-zinc-800/60" x-text="selectedItem.dekIv"></span>
                            </div>
                        </div>

                        <div class="bg-slate-50 dark:bg-zinc-850/30 rounded-xl p-4 border border-slate-100 dark:border-zinc-800/60 shadow-sm">
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[10px] font-bold text-slate-400 dark:text-zinc-500 uppercase tracking-wider block">Encrypted Data Encryption Key (DEK)</label>
                                <button @click="revealDEK = !revealDEK" type="button" class="text-[11px] text-primary-600 dark:text-primary-400 font-semibold hover:underline" x-text="revealDEK ? 'Mask Key' : 'Reveal Key'"></button>
                            </div>
                            <span class="font-mono text-xs text-slate-600 dark:text-zinc-400 break-all bg-white dark:bg-zinc-900 p-2.5 rounded block border border-slate-100 dark:border-zinc-800/60" x-text="revealDEK ? selectedItem.dek : '••••••••••••••••••••••••••••••••••••••••••••••••'"></span>
                        </div>
                    </div> --}}
                </div>
            @else
                {{-- এম্পটি স্টেট --}}
                <div class="m-auto text-center max-w-sm py-12">
                    <div
                        class="w-20 h-20 mx-auto rounded-3xl bg-slate-50 dark:bg-zinc-850 flex items-center justify-center text-slate-400 dark:text-zinc-500 mb-5 border border-slate-100 dark:border-zinc-800">
                        <svg class="w-10 h-10 animate-pulse text-primary-500" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-zinc-200 tracking-tight">No Item Selected
                    </h3>
                    <p class="mt-1.5 text-xs text-slate-400 dark:text-zinc-500 leading-relaxed">Click on any password
                        record from the middle catalog column to view its details.</p>
                </div>
            @endif
        </section>
    </div>

    <style>
        /* Smooth Custom Webkit Scrollbars layout rules */
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .dark .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #3f3f46;
        }

        /* Stop layout collapsing during deep zoom transitions */
        .fi-main-ctn,
        .fi-main {
            overflow: visible !important;
        }

        .fi-page-header-main-ctn {
            padding-block: 0px !important;
        }
    </style>
</x-filament-panels::page>
