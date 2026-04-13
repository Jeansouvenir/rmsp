<div class="min-h-screen bg-white"> <div class="relative w-full overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/rmsp-hero-img.jpg') }}')"></div>
    <div class="absolute inset-0 bg-[#244C78]/80"></div>
        <div class="relative z-10 flex flex-col items-center justify-center py-32 text-white text-center px-4">
            <h1 class="text-[32px] lg:text-[64px] max-w-[1000px] font-bold leading-none">
                One Stop Centre for Information on the Media Sector in Rwanda
            </h1>
            
            <p class="mt-4 text-lg max-w-[700px] leading-relaxed text-white/90 mb-8">
                Access media laws, directories, reports, events, and resources — all in one place.
            </p>

            <div class="flex items-center bg-white rounded-md shadow-lg overflow-hidden w-full max-w-2xl">
                <div class="relative flex-1 flex items-center">
                    <div class="absolute left-4 text-gray-400">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </div>
                    <input 
                        type="text" 
                        placeholder="Search media laws, organizations, reports..." 
                        class="w-full pl-11 pr-5 py-4 text-[15px] outline-none text-[#000] placeholder:text-gray-400"
                    >
                </div>
                <div class="w-px h-6 bg-gray-200"></div>
                <button class="bg-yellow-400 hover:bg-yellow-500 px-8 py-4 text-sm font-bold transition-colors">
                    <span class="text-[16px] text-[#000] font-semibold">Search</span>
                </button>
            </div> 

            <div class="flex flex-wrap gap-4 justify-center mt-8">
                <a href="{{ route('media-directory')}}" class="inline-flex items-center justify-center gap-2 h-12 rounded-md px-8 bg-yellow-400 text-black hover:bg-yellow-500 font-semibold transition-all shadow-md" wire:navigate>
                    Explore Directory
                </a>
                <a href="{{ route('documents') }}" class="inline-flex items-center justify-center gap-2 h-12 rounded-md px-8 border-2 border-white text-white bg-transparent hover:bg-white/10 font-bold transition-all" wire:navigate>
                    Browse Documents
                </a>
            </div>
        </div>
    </div>

    <section class="bg-[#eef5fc] py-12">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-5">
          <div class="text-center group">
            <div class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-[#1d3f60] transition-colors duration-200 group-hover:bg-[#1d3f60] group-hover:text-white">
              <i data-lucide="building-2" class="w-6 h-6"></i>
            </div>
            <div class="mt-4 text-2xl font-semibold text-slate-900">
                {{ $mediaHouses }}
            </div>
            <div class="mt-1 text-sm text-slate-500">Media Houses</div>
          </div>
          <div class="text-center group">
            <div class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-[#1d3f60] transition-colors duration-200 group-hover:bg-[#1d3f60] group-hover:text-white">
              <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div class="mt-4 text-2xl font-semibold text-slate-900">
                {{ $journalists }}
            </div>
            <div class="mt-1 text-sm text-slate-500">Journalists</div>
          </div>
          <div class="text-center group">
            <div class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-[#1d3f60] transition-colors duration-200 group-hover:bg-[#1d3f60] group-hover:text-white">
              <i data-lucide="mic" class="w-6 h-6"></i>
            </div>
            <div class="mt-4 text-2xl font-semibold text-slate-900">
                {{ $mediaAssociations }}
            </div>
            <div class="mt-1 text-sm text-slate-500">Media Associations</div>
          </div>
          <div class="text-center group">
            <div class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-[#1d3f60] transition-colors duration-200 group-hover:bg-[#1d3f60] group-hover:text-white">
              <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <div class="mt-4 text-2xl font-semibold text-slate-900">
                {{ $jobs }}
            </div>
            <div class="mt-1 text-sm text-slate-500">Job Opportunities</div>
          </div>
          <div class="text-center group">
            <div class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-[#1d3f60] transition-colors duration-200 group-hover:bg-[#1d3f60] group-hover:text-white">
              <i data-lucide="calendar" class="w-6 h-6"></i>
            </div>
            <div class="mt-4 text-2xl font-semibold text-slate-900">
                {{ $events }}
            </div>
            <div class="mt-1 text-sm text-slate-500">Events</div>
          </div>
          <div class="text-center group">
            <div class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-[#1d3f60] transition-colors duration-200 group-hover:bg-[#1d3f60] group-hover:text-white">
              <i data-lucide="book-open" class="w-6 h-6"></i>
            </div>
            <div class="mt-4 text-2xl font-semibold text-slate-900">
                {{ $posts }}
            </div>
            <div class="mt-1 text-sm text-slate-500">Blog Posts</div>
          </div>
        </div>
      </div>
    </section>

    <section class="bg-[#F3F5F7] py-16">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
          <div>
            <h2 class="text-3xl font-semibold text-slate-900">Featured Media Houses</h2>
            <p class="mt-3 max-w-2xl text-sm text-slate-600">Key media outlets in the Rwanda media landscape</p>
          </div>
          <div class="flex justify-start">
                <a href="{{ route('featured-media') }}" wire:navigate 
                class="inline-flex items-center gap-2 rounded border border-slate-200 bg-slate-50 
                        px-4 py-2 text-sm font-semibold text-slate-700 transition 
                        hover:border-slate-300 hover:bg-green-700 hover:text-white
                        
                        md:px-4 md:py-2
                        px-6 py-4 text-base">
                    View all
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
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
                                <i data-lucide="map-pin" class="h-4 w-4 text-slate-400"></i>
                                {{ $media->district->name ?? 'N/A' }}
                            </p>
                        </div>
                        
                    </div>
                </div>
            @endforeach
        </div>
      </div>
    </section>

    <!-- Upcoming Events -->
    <section class=" bg-[#F3F5F7] mx-auto px-8">
        <div class="max-w-7xl mx-auto px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-semibold text-slate-900">Upcoming Events</h2>
                <a href="{{ route('media-events')}}" class="inline-flex items-center gap-2 rounded border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-green-700 hover:text-white" wire:navigate>
                    View all
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
            <!-- Cards -->
            <div class="flex flex-col md:flex-row gap-6">
                <!-- Card 1 -->
                @foreach($upcomingEvents as $event)
                    <a href="{{ route('single-event', $event) }}" class="group" wire:navigate>
                        <div class="flex-1 bg-white border border-slate-200 rounded-xl p-5 hover:shadow-md transition hover:cursor-pointer">
                            <!-- Date -->
                            <div class="flex items-center gap-2 text-sm text-slate-600 mb-3">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                                <span class="text-[#184b81] font-semibold">{{ $event->end_date->format('M j, Y') }}</span>
                            </div>

                            <!-- Title -->
                            <h3 class="text-lg font-semibold text-slate-900 mb-2 truncate w-40">
                                {{ $event->name }}
                            </h3>

                            <!-- Location -->
                            <div class="flex items-center gap-2 text-sm text-slate-600">
                                <i data-lucide="map-pin" class="w-4 h-4"></i>
                                <span>{{ $event->venue ?? 'N/A' }}, {{ $event->district->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div> 
    </section>
</div>