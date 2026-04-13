<div class="bg-slate-50 min-h-screen">
    <div class="bg-[#184B81] py-16">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="flex mb-4 text-sm text-blue-200" aria-label="Breadcrumb">
                <a href="/" class="hover:text-white">Home</a>
                <span class="mx-2 text-blue-300">›</span>
                <span class="text-white">Events</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Upcoming Event(s)</h1>
            <p class="text-lg text-blue-100 max-w-2xl leading-relaxed">
                Browse all Upcoming Events in Rwanda's media landscape.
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
                placeholder="Search televisions..." 
                class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-slate-700"
            >
        </div>
    </div>

    @if($upcomingEvent->isEmpty())
        <div class="text-center py-20">
            <p class="text-slate-500 italic">No events found matching "{{ $search }}"</p>
        </div>
    @endif

    <section class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 mb-8 text-slate-600">
            <svg 
                xmlns="http://www.w3.org/2000/svg" 
                viewBox="0 0 24 24" 
                fill="none" 
                stroke="currentColor" 
                stroke-width="2" 
                stroke-linecap="round" 
                stroke-linejoin="round" 
                class="w-5 h-5 text-slate-400"
            >
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            <span class="font-bold text-sm uppercase tracking-wide">{{ $totalEvent }} Total Upcoming Events</span>
        </div>
        <div class="flex flex-col md:flex-row gap-6">
                <!-- Card 1 -->
                @foreach($upcomingEvent as $event)
                <a href="{{ route('single-event', $event) }}">
                    <div class="flex-1 bg-white border border-slate-200 rounded-xl p-5 hover:shadow-md transition hover:cursor-pointer">
                        <!-- Date -->
                        <div class="flex items-center gap-2 text-sm text-slate-600 mb-3">
                            <svg 
                                xmlns="http://www.w3.org/2000/svg" 
                                viewBox="0 0 24 24" 
                                fill="none" 
                                stroke="currentColor" 
                                stroke-width="2" 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                class="w-4 h-4 text-slate-400"
                            >
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span class="text-[#184b81] font-semibold">{{ $event->end_date->format('M j, Y') }}</span>
                        </div>

                        <!-- Title -->
                        <h3 class="text-lg font-semibold text-slate-900 mb-2">
                            {{ $event->name }}
                        </h3>

                        <!-- Location -->
                        <div class="flex items-center gap-2 text-sm text-slate-600">
                            <svg 
                                xmlns="http://www.w3.org/2000/svg" 
                                viewBox="0 0 24 24" 
                                fill="none" 
                                stroke="currentColor" 
                                stroke-width="2" 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                class="w-4 h-4 text-slate-400"
                            >
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span>{{ $event->venue ?? 'N/A' }}, {{ $event->district->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        <div class="mt-8">
            {{ $upcomingEvent->links('pagination::simple-tailwind') }}
        </div>
    </section>
</div>