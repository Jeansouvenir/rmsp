<div class="bg-slate-50 min-h-screen font-sans antialiased text-slate-900">
    {{-- Header Section --}}
    <header class="bg-[#184B81] py-16">
        <div class="max-w-7xl mx-auto px-6">
            <nav class="flex mb-6 text-sm text-blue-100/80" aria-label="Breadcrumb">
                <a href="{{ route('home')}}" class="hover:text-white transition-colors" wire:navigate>Home</a>
                <span class="mx-3 opacity-50">›</span>
                <span class="text-white">Opportunities</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6 tracking-tight">
                Opportunities
            </h1>
            <p class="text-lg md:text-xl text-blue-50 max-w-3xl leading-relaxed opacity-90">
                Jobs, grants, fellowships, internships and calls for proposals in the media sector.
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 space-y-16">
        <div class="max-w-3xl mx-auto px-4 mt-4">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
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
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                    </div>
                </div>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    placeholder="Jobs, grants, fellowships, internships and calls for proposals..." 
                    class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-slate-700"
                >
            </div>
        </div>

        @if($jobs->isNotEmpty())
        <section id="jobs">
            <div class="flex items-center justify-between mb-10">
                <div class="flex items-center gap-3">
                    <div class="text-[#184B81]">
                        <div class="text-[#184B81]">
                            <svg 
                                xmlns="http://www.w3.org/2000/svg" 
                                viewBox="0 0 24 24" 
                                fill="none" 
                                stroke="currentColor" 
                                stroke-width="2" 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                class="w-7 h-7"
                            >
                                <rect width="20" height="14" x="2" y="7" rx="2" ry="2"></rect>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Jobs & Calls</h2>
                </div>
                <span class="text-sm text-slate-500 font-medium">
                    {{ $jobs->total() }} {{ Str::plural('result', $jobs->total()) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($jobs as $job)
                    <a href="{{ route('single-opportunity', ['opportunity' => $job->slug]) }}" wire:navigate class="bg-white border border-slate-100 rounded-xl p-8 hover:shadow-lg transition-all duration-300 group flex flex-col h-full">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-[#184B81] transition-colors">
                                {{ $job->job_position }}
                            </h3>
                            <span class="px-2 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wider rounded border border-blue-100 whitespace-nowrap">
                                {{ $job->jobCategory->title }}
                            </span>
                        </div>
                        <p class="text-[#184B81] font-semibold text-sm mb-2">{{ $job->stakeholder->name }}</p>
                        <p class="text-slate-500 text-sm mb-6 leading-relaxed line-clamp-2 flex-grow">
                            {!! Str::limit(strip_tags($job->description), 150) !!}
                        </p>
                        <div class="flex items-center gap-6 text-xs text-slate-400 font-medium pt-4 border-t border-slate-50">
                            <span class="flex items-center gap-1.5">
                                {{-- SVG Map Pin icon here --}}
                                {{ $job->job_location }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                {{-- SVG Calendar icon here --}}
                                Deadline: {{ $job->end_date->format('d M Y') }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $jobs->links() }}
            </div>
        </section>
        @endif

        {{-- Internships Section: Hidden if empty --}}
        @if($internships->isNotEmpty())
        <section id="internships">
            <div class="flex items-center justify-between mb-10">
                <div class="flex items-center gap-3">
                    <div class="text-[#184B81]">
                        <div class="text-[#184B81]">
                            <svg 
                                xmlns="http://www.w3.org/2000/svg" 
                                viewBox="0 0 24 24" 
                                fill="none" 
                                stroke="currentColor" 
                                stroke-width="2" 
                                stroke-linecap="round" 
                                stroke-linejoin="round" 
                                class="w-7 h-7"
                            >
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Internships</h2>
                </div>
                <span class="text-sm text-slate-500 font-medium">
                    {{ $internships->total() }} {{ Str::plural('result', $internships->total()) }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($internships as $internship)
                    <a href="{{ route('single-opportunity', ['opportunity' => $internship->slug]) }}" wire:navigate class="bg-white border border-slate-100 rounded-xl p-8 hover:shadow-lg transition-all duration-300 group flex flex-col h-full">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-[#184B81] transition-colors">
                                {{ $internship->job_position }}
                            </h3>
                            <span class="px-2 py-1 bg-green-50 text-green-600 text-[10px] font-bold uppercase tracking-wider rounded border border-green-100 whitespace-nowrap">
                                {{ $internship->jobCategory->title }}
                            </span>
                        </div>
                        <p class="text-[#184B81] font-semibold text-sm mb-2">{{ $internship->stakeholder->name }}</p>
                        <p class="text-slate-500 text-sm mb-6 leading-relaxed line-clamp-2 flex-grow">
                            {!! Str::limit(strip_tags($internship->description), 150) !!}
                        </p>
                        {{-- Footer meta info as above --}}
                    </a>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $internships->links() }}
            </div>
        </section>
        @endif

        @if($jobs->isEmpty() && $internships->isEmpty())
            <div class="py-20 text-center bg-white rounded-3xl border border-slate-100 shadow-sm">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-slate-50 mb-6 text-slate-300">
                    <i data-lucide="search-x" class="w-10 h-10"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">No matching opportunities</h3>
                <p class="text-slate-500 max-w-sm mx-auto">
                    We couldn't find any results for <span class="font-semibold text-slate-900">"{{ $search }}"</span>. 
                    Try checking your spelling or using different keywords.
                </p>
                <button 
                    wire:click="$set('search', '')" 
                    class="mt-8 px-6 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-bold transition-colors"
                >
                    Clear Search
                </button>
            </div>
        @endif
    </main>
</div>