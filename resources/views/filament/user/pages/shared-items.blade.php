<x-filament-panels::page>
    <div class="w-full lg:max-h-[calc(100vh-60px)] overflow-hidden bg-slate-50 dark:bg-zinc-950 py-2 flex flex-col gap-3">

        {{-- Tab switcher --}}
        <div class="flex gap-1 p-1 bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl w-fit shadow-sm flex-shrink-0">
            <button wire:click="switchTab('with_me')"
                class="px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-200
                    {{ $this->activeTab === 'with_me'
                        ? 'bg-primary-500 text-white shadow-sm'
                        : 'text-slate-500 dark:text-zinc-400 hover:text-slate-700 dark:hover:text-zinc-200' }}">
                Shared With Me
            </button>
            <button wire:click="switchTab('with_others')"
                class="px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-200
                    {{ $this->activeTab === 'with_others'
                        ? 'bg-primary-500 text-white shadow-sm'
                        : 'text-slate-500 dark:text-zinc-400 hover:text-slate-700 dark:hover:text-zinc-200' }}">
                Shared With Others
            </button>
        </div>

        {{-- ── Shared With Me ── --}}
        @if ($this->activeTab === 'with_me')
            <section class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-2xl shadow-sm flex flex-col flex-1 overflow-hidden">

                <div class="px-6 py-4 border-b border-slate-100 dark:border-zinc-800 flex items-center justify-between flex-shrink-0">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-zinc-100">Shared With Me</h2>
                        <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">Items others have shared with you</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 border border-primary-100 dark:border-primary-900/50">
                        {{ $this->sharedWithMe->count() }} Items
                    </span>
                </div>

                @if ($this->sharedWithMe->isEmpty())
                    <div class="flex-1 flex flex-col items-center justify-center py-16 text-center">
                        <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-zinc-850 flex items-center justify-center mb-4 border border-slate-100 dark:border-zinc-800">
                            <svg class="w-8 h-8 text-slate-300 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-zinc-300">No items shared with you yet</p>
                        <p class="text-xs text-slate-400 dark:text-zinc-500 mt-1">When someone shares an item with you, it will appear here.</p>
                    </div>
                @else
                    <div class="flex-1 overflow-y-auto custom-scrollbar divide-y divide-slate-100 dark:divide-zinc-800">
                        @foreach ($this->sharedWithMe as $share)
                            @php
                                $type = class_basename($share->shareable_type);
                                $typeColors = [
                                    'Password' => 'bg-blue-50 dark:bg-blue-950/30 text-blue-600 dark:text-blue-400 border-blue-100 dark:border-blue-900/30',
                                    'PassKey'  => 'bg-violet-50 dark:bg-violet-950/30 text-violet-600 dark:text-violet-400 border-violet-100 dark:border-violet-900/30',
                                    'Card'     => 'bg-amber-50 dark:bg-amber-950/30 text-amber-600 dark:text-amber-400 border-amber-100 dark:border-amber-900/30',
                                ];
                                $typeColor = $typeColors[$type] ?? 'bg-slate-50 dark:bg-zinc-800 text-slate-600 dark:text-zinc-400 border-slate-100 dark:border-zinc-700';
                            @endphp
                            <div class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 dark:hover:bg-zinc-850 transition-colors duration-150">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-zinc-800 flex items-center justify-center font-bold text-sm text-slate-600 dark:text-zinc-300 uppercase flex-shrink-0">
                                    {{ Str::substr($share->shareable?->name ?? '?', 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-zinc-100 truncate">
                                        {{ $share->shareable?->name ?? 'Unknown Item' }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">
                                        Shared by
                                        <span class="font-semibold text-slate-700 dark:text-zinc-300">{{ $share->owner?->name ?? '—' }}</span>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $typeColor }}">
                                        {{ $type }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 dark:text-zinc-500 whitespace-nowrap">
                                        {{ $share->created_at?->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        {{-- ── Shared With Others ── --}}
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
                        <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-zinc-850 flex items-center justify-center mb-4 border border-slate-100 dark:border-zinc-800">
                            <svg class="w-8 h-8 text-slate-300 dark:text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700 dark:text-zinc-300">You haven't shared anything yet</p>
                        <p class="text-xs text-slate-400 dark:text-zinc-500 mt-1">Share a password, passkey or card with another user.</p>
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
                                $typeColor = $typeColors[$type] ?? 'bg-slate-50 dark:bg-zinc-800 text-slate-600 dark:text-zinc-400 border-slate-100 dark:border-zinc-700';

                                $statusColors = [
                                    'pending' => 'bg-yellow-50 dark:bg-yellow-950/30 text-yellow-600 dark:text-yellow-400 border-yellow-100 dark:border-yellow-900/30',
                                    'active'  => 'bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 border-emerald-100 dark:border-emerald-900/30',
                                    'revoked' => 'bg-red-50 dark:bg-red-950/30 text-red-500 dark:text-red-400 border-red-100 dark:border-red-900/30',
                                ];
                                $statusColor = $statusColors[$share->status->value] ?? '';
                            @endphp
                            <div class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 dark:hover:bg-zinc-850 transition-colors duration-150">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-zinc-800 flex items-center justify-center font-bold text-sm text-slate-600 dark:text-zinc-300 uppercase flex-shrink-0">
                                    {{ Str::substr($share->shareable?->name ?? '?', 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 dark:text-zinc-100 truncate">
                                        {{ $share->shareable?->name ?? 'Unknown Item' }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">
                                        Shared with
                                        <span class="font-semibold text-slate-700 dark:text-zinc-300">{{ $share->recipient?->name ?? '—' }}</span>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $typeColor }}">
                                        {{ $type }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $statusColor }}">
                                        {{ $share->status->value }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 dark:text-zinc-500 whitespace-nowrap">
                                        {{ $share->created_at?->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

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
</x-filament-panels::page>
