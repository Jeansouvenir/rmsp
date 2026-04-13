<div class="bg-slate-50 min-h-screen">
    <div class="bg-[#184B81] py-16">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="flex mb-4 text-sm text-blue-200" aria-label="Breadcrumb">
                <a href="/" class="hover:text-white">Home</a>
                <span class="mx-2 text-blue-300">›</span>
                <a href="/directory" class="hover:text-white">Media Directory</a>
                <span class="mx-2 text-blue-300">›</span>
                <span class="text-white">Online Media</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Online Media</h1>
            <p class="text-lg text-blue-100 max-w-2xl leading-relaxed">
                Browse all Online Media registered in Rwanda's media landscape.
            </p>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 mt-8">
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i data-lucide="search" class="w-5 h-5 text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
            </div>
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search"
                placeholder="Search radio..." 
                class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-slate-700"
            >
        </div>
    </div>

    @if($onlineMedias->isEmpty())
        <div class="text-center py-20">
            <p class="text-slate-500 italic">No radios found matching "{{ $search }}"</p>
        </div>
    @endif

    <section class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 mb-8 text-slate-600">
            <i data-lucide="tv-2" class="w-5 h-5"></i>
            <span class="font-bold text-sm uppercase tracking-wide">{{ $totalOnlineMedias }} Total Online Media</span>
        </div>
        <div class="flex flex-wrap -mx-3">
            @foreach($onlineMedias as $onlineMedia)
                <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-6">
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow h-full flex flex-col">
                        <div class="p-6 border-b border-slate-50 flex items-start gap-4">
                            <div class="p-3 bg-blue-50 rounded-lg shrink-0">
                                <svg 
                                    xmlns="http://www.w3.org/2000/svg" 
                                    width="24" 
                                    height="24" 
                                    viewBox="0 0 24 24" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    stroke-width="2" 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    class="w-6 h-6 text-blue-500"
                                >
                                    <rect width="20" height="15" x="2" y="7" rx="2" ry="2"/>
                                    <polyline points="17 2 12 7 7 2"/>
                                </svg>
                            </div>
                            <h3 class="font-bold text-[#1e3a5f] text-xl leading-tight mt-2">{{ $onlineMedia->name }}</h3>
                        </div>

                        <div class="p-6 space-y-3 flex-grow">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Ownership</span>
                                <span class="font-bold text-[#1e3a5f]">{{ ucfirst($onlineMedia->ownership_type) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Primary Language</span>
                                <span class="font-bold text-[#1e3a5f]">{{ ucfirst($onlineMedia->primary_language) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Coverage</span>
                                <span class="font-bold text-[#1e3a5f] text-right">{{ ucfirst
                                ($onlineMedia->broadcast_scope) }}</span>
                            </div>
                            <div class="flex text-sm">
                                <span class="text-slate-500 mr-1">Other Languages: </span>
                                @foreach(collect($onlineMedia->secondary_language ?? []) as $item)
                                    <span class="inline-flex items-center mr-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-blue-500 text-slate-100 border border-slate-400/20 shadow-sm transition-hover hover:bg-blue-400">
                                        {{ ucfirst($item['language']) }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="mt-6 flex flex-row flex-wrap items-center justify-center pt-6 border-t border-slate-100 gap-4">
                                <div class="flex items-center gap-2 text-slate-500 text-xs">
                                    <svg 
                                        xmlns="http://www.w3.org/2000/svg" 
                                        width="14" 
                                        height="14" 
                                        viewBox="0 0 24 24" 
                                        fill="none" 
                                        stroke="currentColor" 
                                        stroke-width="2" 
                                        stroke-linecap="round" 
                                        stroke-linejoin="round" 
                                        style="width: 14px; height: 14px;"
                                    >
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    {{ $onlineMedia->district->name ?? 'Unknown Location' }}
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $onlineMedias->links('pagination::simple-tailwind') }}
        </div>
    </section>
</div>
