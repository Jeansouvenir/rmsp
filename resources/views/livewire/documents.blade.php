<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-[#184B81] relative overflow-hidden py-16">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <nav class="flex mb-6 text-sm text-blue-200/80" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors" wire:navigate>Home</a>
                <span class="mx-2">›</span>
                <span class="text-white">Documentation Centre</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 tracking-tight">Documentation Centre</h1>
            <p class="text-lg text-blue-100/90 max-w-3xl leading-relaxed">
                A comprehensive knowledge repository of research, publications, laws, and audio-visual resources.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-12 space-y-10">
        
        <section>
            <div class="flex items-center gap-3 mb-8 border-b border-slate-200 pb-4">
                <i data-lucide="file-text" class="w-7 h-7 text-[#184B81]"></i>
                <h2 class="text-2xl font-bold text-slate-800">11.1 Research and Studies</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @php
                    $studies = [
                        ['title' => 'Rwanda Media Sector Mapping Report 2024', 'tag' => 'Mapping Report', 'date' => 'Feb 2024', 'pages' => '156 pages', 'desc' => 'Comprehensive mapping of all media outlets, ownership structures, and geographic distribution across Rwanda.'],
                        ['title' => 'Media Consumption Survey 2023', 'tag' => 'Survey', 'date' => 'Nov 2023', 'pages' => '89 pages', 'desc' => 'National survey on media consumption habits, preferences, and trust levels among Rwandan citizens.'],
                        ['title' => 'Digital Media Landscape Study', 'tag' => 'Study', 'date' => 'Jul 2023', 'pages' => '112 pages', 'desc' => 'Analysis of online media growth, social media usage, and digital journalism trends in Rwanda.'],
                        ['title' => 'Gender in Rwandan Media Report', 'tag' => 'Study', 'date' => 'Mar 2023', 'pages' => '74 pages', 'desc' => 'Assessment of gender representation in media content, newsroom staffing, and editorial leadership.'],
                    ];
                @endphp

                @foreach($studies as $study)
                <div class="bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg transition-all group">
                    <span class="inline-block px-3 py-1 rounded-md bg-blue-50 text-[#184B81] text-xs font-bold uppercase tracking-wider mb-4">{{ $study['tag'] }}</span>
                    <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-[#184B81] transition-colors">{{ $study['title'] }}</h3>
                    <p class="text-slate-600 text-sm mb-6 leading-relaxed">{{ $study['desc'] }}</p>
                    <div class="flex items-center justify-between text-xs text-slate-400 font-medium pt-4 border-t border-slate-50">
                        <span>{{ $study['date'] }} • {{ $study['pages'] }}</span>
                        <a href="#" class="flex items-center gap-1.5 text-[#184B81] hover:underline font-bold uppercase">
                            <i data-lucide="download" class="w-4 h-4"></i> Download
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 mb-8 border-b border-slate-200 pb-4">
                <i data-lucide="book-open" class="w-7 h-7 text-[#184B81]"></i>
                <h2 class="text-2xl font-bold text-slate-800">11.2 Publications</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach([
                    ['title' => 'Media Sustainability Policy Brief', 'tag' => 'Policy Brief', 'date' => 'Jan 2025'],
                    ['title' => 'Press Freedom in East Africa: Comparative Analysis', 'tag' => 'Academic Paper', 'date' => 'Dec 2024'],
                    ['title' => 'Community Media Impact Assessment', 'tag' => 'Media Report', 'date' => 'Oct 2024'],
                    ['title' => 'AI and Journalism: Rwanda Readiness Report', 'tag' => 'Policy Brief', 'date' => 'Sept 2024'],
                ] as $pub)
                <div class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col justify-between hover:border-blue-300 transition-colors">
                    <div>
                        <span class="bg-amber-50 text-amber-700 text-[10px] font-bold px-2 py-1 rounded mb-3 inline-block uppercase">{{ $pub['tag'] }}</span>
                        <h3 class="font-bold text-slate-900 text-lg mb-4">{{ $pub['title'] }}</h3>
                    </div>
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-400 uppercase tracking-tighter">{{ $pub['date'] }}</span>
                        <div class="flex gap-4">
                            <a href="#" class="flex items-center gap-1 text-slate-600 hover:text-blue-600"><i data-lucide="eye" class="w-4 h-4"></i> READ</a>
                            <a href="#" class="flex items-center gap-1 text-[#184B81]"><i data-lucide="download" class="w-4 h-4"></i> DOWNLOAD</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
                <i data-lucide="gavel" class="w-7 h-7 text-[#184B81]"></i>
                <h2 class="text-2xl font-bold text-slate-800">11.3 Media Laws Library</h2>
            </div>
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-[#184B81] text-white">
                        <tr>
                            <th class="px-6 py-4 text-sm font-semibold uppercase tracking-wider">Law Title</th>
                            <th class="px-6 py-4 text-sm font-semibold uppercase tracking-wider">Year</th>
                            <th class="px-6 py-4 text-sm font-semibold uppercase tracking-wider">Category</th>
                            <th class="px-6 py-4 text-sm font-semibold uppercase tracking-wider text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach([
                            ['title' => 'Constitution of Rwanda (2003, revised 2015)', 'year' => '2015', 'cat' => 'Constitution', 'color' => 'bg-blue-50 text-blue-700'],
                            ['title' => 'Media Law (Law N° 02/2013)', 'year' => '2013', 'cat' => 'Media', 'color' => 'bg-emerald-50 text-emerald-700'],
                            ['title' => 'Access to Information Law (Law N° 04/2013)', 'year' => '2013', 'cat' => 'Information', 'color' => 'bg-purple-50 text-purple-700'],
                            ['title' => 'ICT Law (Law N° 24/2016)', 'year' => '2016', 'cat' => 'ICT', 'color' => 'bg-sky-50 text-sky-700'],
                        ] as $law)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $law['title'] }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $law['year'] }}</td>
                            <td class="px-6 py-4">
                                <span class="{{ $law['color'] }} text-[11px] font-bold px-2.5 py-0.5 rounded-full uppercase">{{ $law['cat'] }}</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="#" class="text-[#184B81] hover:text-blue-800 font-bold text-sm inline-flex items-center gap-1">
                                    <i data-lucide="download" class="w-4 h-4"></i> Download
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 mb-8 border-b border-slate-200 pb-4">
                <i data-lucide="video" class="w-7 h-7 text-[#184B81]"></i>
                <h2 class="text-2xl font-bold text-slate-800">11.4 Audio-Visual Resources</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['title' => 'Masterclass: Investigative Journalism', 'type' => 'Recorded Lecture', 'icon' => 'video', 'info' => 'Speaker: Prof. Jean Bosco', 'meta' => '1h 45m'],
                    ['title' => 'Interview: RMC Chairperson', 'type' => 'Interview', 'icon' => 'mic-2', 'info' => 'Speaker: RMC Leadership', 'meta' => '35m'],
                    ['title' => 'Digital Transformation Podcast', 'type' => 'Podcast', 'icon' => 'headphones', 'info' => 'Speaker: Various Panelists', 'meta' => '42m'],
                ] as $av)
                <div class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition-shadow group">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="p-2 bg-slate-100 rounded-lg text-[#184B81] group-hover:bg-[#184B81] group-hover:text-white transition-colors">
                            <i data-lucide="{{ $av['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">{{ $av['type'] }}</span>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-1 leading-tight group-hover:text-blue-700">{{ $av['title'] }}</h3>
                    <p class="text-xs text-slate-500 mb-4">{{ $av['info'] }}</p>
                    <div class="text-[11px] font-bold text-slate-400 flex items-center gap-1">
                        <i data-lucide="clock" class="w-3 h-3"></i> Duration: {{ $av['meta'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </section>
    </div>
</div>