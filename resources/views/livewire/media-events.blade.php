<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-[#184B81] py-16">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="flex mb-4 text-sm text-blue-200" aria-label="Breadcrumb">
                <a href="{{ route('home')}}" class="hover:text-white transition">Home</a>
                <span class="mx-2 text-blue-300">›</span>
                <span class="text-white">Events</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 tracking-tight">Media Event(s)</h1>
            <p class="text-lg text-blue-100 max-w-2xl leading-relaxed opacity-90">
                Browse all Media Events in Rwanda's media landscape, from press conferences to workshops.
            </p>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 mt-8 relative z-10">
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search"
                placeholder="Search events..." 
                class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-slate-700"
            >
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-4 mt-16 space-y-20">
        
        @if($totalUpcomingEvents > 0)
        <div>
            <div class="flex items-center justify-between mb-8 border-b border-slate-200 pb-4">
                <div class="flex items-center gap-2 text-[#184B81]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <h2 class="text-2xl font-bold tracking-tight">Upcoming Events ({{ $totalUpcomingEvents }})</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($upcomingEvents as $event)
                    <a href="{{ route('single-event', $event) }}" class="group" wire:navigate>
                        <div class="h-full bg-white border border-slate-200 rounded-2xl p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-center gap-2 text-sm mb-4">
                                <svg 
                                    xmlns="http://www.w3.org/2000/svg" 
                                    viewBox="0 0 24 24" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    stroke-width="2" 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    class="w-5 h-5 text-[#184B81]"
                                >
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <span class="bg-blue-50 text-[#184B81] font-bold px-3 py-1 rounded-full">{{ $event->end_date->format('M j, Y @ H:i') }}</span>
                            </div>

                            <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-[#184B81] transition-colors leading-snug">
                                {{ $event->name }}
                            </h3>

                            <div class="flex items-center gap-2 text-sm text-slate-500 mt-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                <span class="truncate font-medium">{{ $event->venue ?? 'N/A' }}, {{ $event->district->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $upcomingEvents->links('pagination::simple-tailwind') }}
            </div>
        </div>
        @endif

        @if($totalPastEvents > 0)
        <div class="pt-10">
            <h2 class="text-xl font-bold text-slate-400 mb-8 flex items-center gap-2 capitalize tracking-widest">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Past Events Archive ({{ $totalPastEvents }})
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($pastEvents as $event)
                    <a href="{{ route('single-event', $event) }}" class="group">
                        <div class="h-full bg-slate-50 border border-slate-200 rounded-xl p-5 hover:bg-white hover:shadow-md transition-all duration-200">
                            <div class="flex justify-between items-center mb-3">
                                <div class="flex items-center">
                                    <svg 
                                    xmlns="http://www.w3.org/2000/svg" 
                                    viewBox="0 0 24 24" 
                                    fill="none" 
                                    stroke="currentColor" 
                                    stroke-width="2" 
                                    stroke-linecap="round" 
                                    stroke-linejoin="round" 
                                    class="w-5 h-5 text-[#184B81]"
                                >
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    <span class="bg-blue-50 text-[#184B81] ml-2 font-bold px-3 py-1 rounded-full">{{ $event->end_date->format('M j, Y @ H:i') }}</span>
                                </div>
                                
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 bg-slate-200 px-2 py-0.5 rounded">Completed</span>
                            </div>

                            <h3 class="text-lg font-bold text-slate-600 mb-2 group-hover:text-[#184b81] transition-colors leading-tight">
                                {{ $event->name }}
                            </h3>

                            <div class="text-xs text-slate-400 font-medium">
                                {{ $event->district->name ?? 'N/A' }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $pastEvents->links() }}
            </div>
        </div>
        @endif

        @if($totalUpcomingEvents === 0 && $totalPastEvents === 0)
            <div class="py-24 text-center bg-white rounded-3xl border border-dashed border-slate-300 shadow-sm">
                <div class="bg-slate-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2">No events found</h3>
                <p class="text-slate-500 max-w-xs mx-auto">We couldn't find any upcoming or past events matching "<span class="font-bold text-slate-700">{{ $search }}</span>".</p>
                <button wire:click="$set('search', '')" class="mt-6 text-[#184B81] font-bold hover:underline">Clear search</button>
            </div>
        @endif
    </section>
</div>