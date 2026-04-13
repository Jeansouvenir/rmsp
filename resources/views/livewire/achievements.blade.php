<div class="bg-slate-50 min-h-screen">
    <div class="bg-[#184b81] py-16">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="flex mb-4 text-sm text-blue-200" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white" wire:navigate>Home</a>
                <span class="mx-2 text-blue-300">›</span>
                <span class="text-white">Achievements</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Media Sector Achievements</h1>
            <p class="text-lg text-blue-100 max-w-2xl leading-relaxed">
                Highlighting the impact, innovation, and excellence within Rwanda's media sector.
            </p>
        </div>
    </div>

    <section class="py-16 max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-3 mb-10">
            <i data-lucide="award" class="w-6 h-6 text-amber-500"></i>
            <h2 class="text-2xl font-bold text-[#1e3a5f]">Development Journalism Awards</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                $awards = [
                    [
                        'category' => 'Investigative',
                        'title' => 'Best Investigative Report 2024',
                        'winner' => 'Jean Pierre Nkurunziza — The New Times',
                        'desc' => 'In-depth exposé on public procurement irregularities that led to policy reforms.',
                        'color' => 'border-amber-400'
                    ],
                    [
                        'category' => 'Digital',
                        'title' => 'Best Digital Innovation 2024',
                        'winner' => 'Igihe.com Team — Igihe.com',
                        'desc' => 'Launch of interactive data dashboard tracking development indicators across districts.',
                        'color' => 'border-amber-400'
                    ],
                    [
                        'category' => 'Health',
                        'title' => 'Best Health Reporting 2024',
                        'winner' => 'Marie Claire Uwimana — Radio Rwanda',
                        'desc' => 'Series on mental health awareness that reached 2.3 million listeners.',
                        'color' => 'border-amber-400'
                    ],
                    [
                        'category' => 'Rising Star',
                        'title' => 'Young Journalist of the Year 2024',
                        'winner' => 'Eric Mugisha — KT Press',
                        'desc' => 'Outstanding data-driven reporting on youth employment and entrepreneurship.',
                        'color' => 'border-amber-400'
                    ]
                ];
            @endphp

            @foreach($awards as $award)
                <div class="bg-white p-8 rounded-lg shadow-sm border-l-4 {{ $award['color'] }} flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2 py-0.5 bg-amber-50 text-amber-700 text-[10px] font-bold uppercase tracking-wider rounded mb-4">
                            {{ $award['category'] }}
                        </span>
                        <h3 class="text-xl font-bold text-[#1e3a5f] mb-1">{{ $award['title'] }}</h3>
                        <p class="text-[#184b81] font-semibold text-sm mb-3">{{ $award['winner'] }}</p>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $award['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="py-16 bg-[#F3F5F7] border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center gap-3 mb-12">
                <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
                <h2 class="text-2xl font-bold text-[#1e3a5f]">Outstanding Journalists</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $journalists = [
                        ['name' => 'Eugène Kabayiza', 'role' => 'Investigative Journalism • 22 years', 'desc' => 'Multiple national awards, uncovered major public interest stories.'],
                        ['name' => 'Grace Ingabire', 'role' => 'Environmental Journalism • 15 years', 'desc' => 'UNESCO recognition, environmental policy impact.'],
                        ['name' => 'Théogène Nsengimana', 'role' => 'Political Analysis • 18 years', 'desc' => 'Leading political analyst, published author.'],
                        ['name' => 'Diane Mushimiyimana', 'role' => 'Health Journalism • 12 years', 'desc' => 'Gates Foundation fellowship, health reporting excellence.']
                    ];
                @endphp

                @foreach($journalists as $person)
                    <div class="bg-white p-8 rounded-xl border border-slate-300 text-center flex flex-col items-center">
                        <div class="w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center mb-4">
                            <i data-lucide="user" class="w-8 h-8 text-blue-500"></i>
                        </div>
                        <h4 class="font-bold text-[#1e3a5f] mb-1">{{ $person['name'] }}</h4>
                        <p class="text-[13px] font-bold text-amber-400 mb-3">{{ $person['role'] }}</p>
                        <p class="text-slate-500 text-sm leading-relaxed">{{ $person['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 bg-[#F9FAFB] max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-3 mb-12">
            <i data-lucide="lightbulb" class="w-6 h-6 text-amber-500"></i>
            <h2 class="text-2xl font-bold text-[#1e3a5f]">Media Innovation Projects</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @php
                $innovations = [
                    ['title' => 'Mobile News SMS Service', 'stat' => '500,000+ subscribers', 'desc' => 'Reaching rural audiences without smartphones through automated SMS news bulletins in Kinyarwanda.'],
                    ['title' => 'AI Fact-Checking Platform', 'stat' => '10,000+ claims verified', 'desc' => 'Automated verification tool for claims made in political speeches and public statements.'],
                    ['title' => 'Community Radio Digital Archive', 'stat' => '45,000 hours archived', 'desc' => 'Digitization of 20 years of community radio broadcasts for research and preservation.'],
                    ['title' => 'Interactive Election Dashboard', 'stat' => '1.2M unique visitors', 'desc' => 'Real-time election results visualization platform used during 2024 elections.']
                ];
            @endphp

            @foreach($innovations as $project)
                <div class="bg-white p-8 rounded-xl border border-slate-300 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#1e3a5f] mb-3">{{ $project['title'] }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-6">{{ $project['desc'] }}</p>
                    </div>
                    <div>
                        <span class="inline-block px-3 py-1 bg-green-50 text-green-700 text-xs font-bold rounded">
                            {{ $project['stat'] }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="pt-10 bg-[#F3F5F7] border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center gap-3 mb-12">
                <i data-lucide="globe" class="w-6 h-6 text-blue-700"></i>
                <h2 class="text-2xl font-bold text-[#1e3a5f]">Media Contributions to National Development</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                    $contributions = [
                        ['title' => 'National Unity', 'desc' => 'Media campaigns promoting reconciliation and social cohesion through balanced, inclusive reporting across communities.'],
                        ['title' => 'Health Outcomes', 'desc' => 'Health journalism contributed to increased vaccination rates, HIV testing, and malaria prevention awareness.'],
                        ['title' => 'Economic Development', 'desc' => 'Business journalism supporting entrepreneurship, financial literacy, and investment promotion.'],
                        ['title' => 'Education', 'desc' => 'Educational broadcasts reaching remote schools, complementing the national curriculum.'],
                        ['title' => 'Governance', 'desc' => 'Accountability journalism strengthening transparency in public institutions and service delivery.']
                    ];
                @endphp

                @foreach($contributions as $item)
                    <div class="bg-white p-8 rounded-xl border border-slate-300 h-full">
                        <h3 class="text-lg font-bold text-[#1e3a5f] mb-3 border-b border-slate-200 pb-2">{{ $item['title'] }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>