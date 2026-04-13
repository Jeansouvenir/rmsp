<div class="bg-slate-50 min-h-screen">
    <div class="bg-[#184B81] py-16">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="flex mb-4 text-sm text-blue-200" aria-label="Breadcrumb">
                <a href="/" class="hover:text-white">Home</a>
                <span class="mx-2 text-blue-300">›</span>
                <a href="/directory" class="hover:text-white">Media Directory</a>
                <span class="mx-2 text-blue-300">›</span>
                <span class="text-white">Featured Media</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Featured Media</h1>
            <p class="text-lg text-blue-100 max-w-2xl leading-relaxed">
                Browse all Featured Media registered in Rwanda's media landscape.
            </p>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 mt-8">
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg 
                    xmlns="http://www.w3.org/2000/svg" 
                    viewBox="0 0 24 24" 
                    fill="none" 
                    stroke="currentColor" 
                    stroke-width="2" 
                    stroke-linecap="round" 
                    stroke-linejoin="round" 
                    class="w-5 h-5 text-slate-400 group-focus-within:text-blue-500 transition-colors"
                >
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </div>
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search"
                placeholder="Search featured media..." 
                class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-slate-700"
            >
        </div>
    </div>

    @if($featuredMedia->isEmpty())
        <div class="text-center py-20">
            <p class="text-slate-500 italic">No featured media found matching "{{ $search }}"</p>
        </div>
    @endif

    <section class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 mb-8 text-slate-600">
            <i data-lucide="tv-2" class="w-5 h-5"></i>
            <span class="font-bold text-sm uppercase tracking-wide">{{ $totalFeatured }} Total Featured Media</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredMedia as $media)
                <div class="flex flex-col bg-white border border-slate-200 rounded-xl p-5 shadow-sm hover:shadow-md transition-all h-full">
                    <div class="flex flex-col h-full">
                        <h3 class="text-lg flex font-semibold text-slate-900 mb-3 line-clamp-1">
                           <span class="mr-3 bg-blue-200 hover:bg-blue-400 hover:text-slate-200 p-2 rounded-md">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-radio-icon lucide-radio"><path d="M16.247 7.761a6 6 0 0 1 0 8.478"/><path d="M19.075 4.933a10 10 0 0 1 0 14.134"/><path d="M4.925 19.067a10 10 0 0 1 0-14.134"/><path d="M7.753 16.239a6 6 0 0 1 0-8.478"/><circle cx="12" cy="12" r="2"/></svg>
                           </span>
                           <span class="px-3">
                                {{ $media->name }}
                           </span>
                        </h3>

                        <div class="flex flex-wrap gap-1.5 mb-4">
                            @php
                                // Decode the JSON string into IDs: e.g. ["1", "2"]
                                $categories = is_array($media->media_category) 
                                    ? $media->media_category 
                                    : json_decode($media->media_category, true);
                            @endphp

                            @if($categories)
                                @foreach($categories as $id)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-[#244C78] capitalize">
                                        {{-- Fetch name from DB map via the ID --}}
                                        {{ $typeMap[$id] ?? 'Media' }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-xs text-slate-400 italic">General Media</span>
                            @endif
                        </div>

                        <div class="mt-auto pt-3">
                            <p class="inline-flex items-center gap-1.5 text-sm text-slate-600">
                                <svg 
                                    xmlns="http://www.w3.org/2000/svg" 
                                    viewBox="0 0 24 24" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    stroke-width="2" 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    class="h-4 w-4 text-slate-400"
                                >
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                {{ $media->district->name ?? 'N/A' }}
                            </p>
                        </div>
                        
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $featuredMedia->links() }}
        </div>
    </section>
</div>