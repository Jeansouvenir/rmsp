<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-[#184B81] relative py-16 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <img src="https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&q=80" class="w-full h-full object-cover" alt="Background">
        </div>
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <nav class="flex mb-4 text-sm text-blue-200/80">
                <a href="{{ route('home') }}" class="hover:text-white transition" wire:navigate>Home</a>
                <span class="mx-2">›</span>
                <span class="text-white">Newsroom</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Newsroom & Media Resources</h1>
            <p class="text-lg text-blue-50 max-w-2xl leading-relaxed">Essential tools, contacts, data sources, and story ideas for working journalists.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-12 space-y-20">
        
        <section>
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>
                    <h2 class="text-2xl font-bold text-slate-800">Story Ideas</h2>
                </div>
                <a href="#" class="text-sm font-bold text-[#184B81] hover:underline flex items-center gap-1">View all <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $stories = [
                        ['tag' => 'Technology', 'priority' => 'High', 'p_color' => 'text-red-500 bg-red-50', 'title' => 'Impact of AI on Rwandan Newsrooms', 'desc' => 'How AI tools are changing content production, fact-checking, and audience engagement in local media.'],
                        ['tag' => 'Environment', 'priority' => 'Medium', 'p_color' => 'text-amber-600 bg-amber-50', 'title' => 'Community Radio & Climate Resilience', 'desc' => 'How community radio stations are helping farmers adapt to climate change through localized weather reporting.'],
                        ['tag' => 'Health', 'priority' => 'High', 'p_color' => 'text-red-500 bg-red-50', 'title' => 'Youth Mental Health & Social Media', 'desc' => 'Investigating the impact of social media consumption on mental health among Rwandan youth.'],
                    ];
                @endphp
                @foreach($stories as $story)
                <div class="bg-white rounded-xl p-6 border border-slate-200 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-4">
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 uppercase">{{ $story['tag'] }}</span>
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold {{ $story['p_color'] }} uppercase">{{ $story['priority'] }}</span>
                    </div>
                    <h3 class="font-bold text-slate-900 text-lg mb-2 leading-snug">{{ $story['title'] }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">{{ $story['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </section>

        <section>
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <h2 class="text-2xl font-bold text-slate-800">Expert Database</h2>
                </div>
                <a href="#" class="text-sm font-bold text-[#184B81] hover:underline">View all ›</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['name' => 'Prof. Jean Bosco Rushingabigwi', 'field' => 'Media & Communication', 'inst' => 'University of Rwanda', 'bio' => 'Media law, journalism ethics, press freedom'],
                    ['name' => 'Dr. Alice Mukashyaka', 'field' => 'Public Health', 'inst' => 'Rwanda Biomedical Centre', 'bio' => 'Health communication, epidemic response'],
                    ['name' => 'Eng. Patrick Nyirishema', 'field' => 'ICT & Innovation', 'inst' => 'RISA', 'bio' => 'Digital transformation, smart cities, broadband policy']
                ] as $expert)
                <div class="bg-white p-6 rounded-xl border border-slate-200">
                    <h4 class="font-bold text-slate-900 mb-0.5">{{ $expert['name'] }}</h4>
                    <p class="text-[11px] font-bold text-blue-700 uppercase mb-1">{{ $expert['field'] }}</p>
                    <p class="text-xs text-slate-400 mb-4 font-medium">{{ $expert['inst'] }}</p>
                    <p class="text-xs text-slate-600 italic border-l-2 border-slate-100 pl-3">"{{ $expert['bio'] }}"</p>
                </div>
                @endforeach
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 mb-8">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                <h2 class="text-2xl font-bold text-slate-800">Media Contacts</h2>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#184B81] text-white">
                        <tr>
                            <th class="px-6 py-4 font-semibold uppercase tracking-wider text-xs">Organization</th>
                            <th class="px-6 py-4 font-semibold uppercase tracking-wider text-xs">Contact</th>
                            <th class="px-6 py-4 font-semibold uppercase tracking-wider text-xs">Phone</th>
                            <th class="px-6 py-4 font-semibold uppercase tracking-wider text-xs">Coverage Area</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach([
                            ['org' => 'Office of the President', 'cont' => 'Press Office', 'ph' => '+250 252 584 855', 'area' => 'State affairs, presidential communications'],
                            ['org' => 'Ministry of Health', 'cont' => 'Communications Director', 'ph' => '+250 252 577 437', 'area' => 'Health policy, disease outbreaks'],
                            ['org' => 'Rwanda National Police', 'cont' => 'Spokesperson', 'ph' => '+250 788 311 155', 'area' => 'Security, crime, public safety'],
                        ] as $row)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">{{ $row['org'] }}</td>
                            <td class="px-6 py-4">{{ $row['cont'] }}</td>
                            <td class="px-6 py-4 text-blue-600 font-medium">{{ $row['ph'] }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $row['area'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 mb-8">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                <h2 class="text-2xl font-bold text-slate-800">Reporting Data Sources</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach([
                    ['name' => 'National Institute of Statistics (NISR)', 'url' => 'statistics.gov.rw', 'desc' => 'Census data, economic indicators, and demographic statistics.'],
                    ['name' => 'Rwanda Governance Board (RGB)', 'url' => 'rgb.rw', 'desc' => 'Governance scorecard, citizen participation data, media sector statistics.'],
                    ['name' => 'Central Bank (BNR)', 'url' => 'bnr.rw', 'desc' => 'Financial sector data, monetary policy reports, inflation and exchange rates.']
                ] as $source)
                <div class="bg-white p-6 rounded-xl border border-slate-200 hover:border-blue-300 transition group">
                    <h4 class="font-bold text-slate-900 mb-1 group-hover:text-blue-700">{{ $source['name'] }}</h4>
                    <a href="https://{{ $source['url'] }}" target="_blank" class="text-[11px] font-bold text-blue-600 flex items-center gap-1 mb-3">
                        <i data-lucide="external-link" class="w-3 h-3"></i> {{ $source['url'] }}
                    </a>
                    <p class="text-xs text-slate-500 leading-relaxed">{{ $source['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </section>
    </div>
</div>