<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-[#184B81] py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-tr from-blue-900/40 to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <nav class="flex mb-4 text-sm text-blue-200/80">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <span class="mx-2">›</span>
                <span class="text-white">Data & Statistics</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Data & Statistics</h1>
            <p class="text-lg text-blue-50 max-w-2xl">Evidence-based data for media sector planning, policy development, and research.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-12 ">
        <section>
            <div class="flex items-center gap-3 mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                </svg>
                <h2 class="text-2xl font-bold text-slate-800">Media Census</h2>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-[#184B81] text-white text-sm uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold"># ID</th>
                            <th class="px-6 py-4 font-semibold">Category</th>
                            <th class="px-6 py-4 font-semibold text-center">Total</th>
                            <th class="px-6 py-4 font-semibold text-center">Public</th>
                            <th class="px-6 py-4 font-semibold text-center">Private</th>
                            <th class="px-6 py-4 font-semibold text-center">Community</th>
                            <th class="px-6 py-4 font-semibold text-center">Faith-Based</th>
                            <th class="px-6 py-4 font-semibold text-center">Non-Profit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @php
                        $id = 1;
                        @endphp
                        @foreach($census as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $id++ }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $item['label'] }}</td>
                            <td class="px-6 py-4 text-center font-bold text-blue-700">{{ $item['total'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $item['public'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $item['private'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $item['community'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $item['faith-based'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $item['non-profit'] }}</td>
                        </tr>
                        @endforeach

                        {{-- Grand Totals Row --}}
                        <tr class="bg-slate-50 font-bold text-slate-900">
                            <td class="px-6 py-4"></td>
                            <td class="px-6 py-4">Total</td>
                            <td class="px-6 py-4 text-center">{{ $grandTotals['total'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $grandTotals['public'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $grandTotals['private'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $grandTotals['community'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $grandTotals['faith-based'] }}</td>
                            <td class="px-6 py-4 text-center">{{ $grandTotals['non-profit'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 my-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <h2 class="text-2xl font-bold text-slate-800">Media Ownership Data</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach($ownershipStats as $owner)
                <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-bold text-slate-500 uppercase mb-1">{{ $owner['label'] }}</p>
                    <div class="flex items-baseline gap-2 mb-3">
                        <span class="text-2xl font-extrabold text-slate-900">{{ $owner['perc'] }}%</span>
                        <span class="text-xs text-slate-400">
                            {{ $owner['outlets'] }} {{ str('outlet')->plural($owner['outlets']) }}
                        </span>
                    </div>
                    <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                        <div class="bg-[#184B81] h-full rounded-full transition-all duration-500" 
                            style="width: {{ $owner['perc'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 my-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                <h2 class="text-2xl font-bold text-slate-800">Audience Statistics</h2>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
                <table class="w-full text-left min-w-[800px]">
                    <thead class="bg-[#184B81] text-white text-xs uppercase">
                        <tr>
                            <th class="px-6 py-4">Medium</th>
                            <th class="px-6 py-4">Daily Reach</th>
                            <th class="px-6 py-4">Weekly Reach</th>
                            <th class="px-6 py-4">Trust Level</th>
                            <th class="px-6 py-4">Preferred Source</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach([
                            ['m' => 'Radio', 'd' => '72%', 'w' => '85%', 't' => '78%', 'p' => '45%'],
                            ['m' => 'Television', 'd' => '35%', 'w' => '43%', 't' => '72%', 'p' => '22%'],
                            ['m' => 'Online News', 'd' => '28%', 'w' => '37%', 't' => '54%', 'p' => '18%'],
                            ['m' => 'Social Media', 'd' => '41%', 'w' => '52%', 't' => '32%', 'p' => '12%'],
                            ['m' => 'Print', 'd' => '8%', 'w' => '15%', 't' => '68%', 'p' => '3%'],
                        ] as $row)
                        <tr class="text-sm">
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $row['m'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $row['d'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $row['w'] }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $row['t'] }}</td>
                            <td class="px-6 py-4 text-slate-600 font-medium">{{ $row['p'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 my-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                <h2 class="text-2xl font-bold text-slate-800">Gender Representation</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($genderStats as $gender)
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <h4 class="text-sm font-bold text-slate-800 mb-4">{{ $gender['role'] }}</h4>
        
        {{-- Progress Bar --}}
        <div class="flex h-3 rounded-full overflow-hidden mb-3 bg-slate-100">
            <div class="bg-[#184B81] h-full transition-all duration-700" 
                 style="width: {{ $gender['w'] }}%"></div>
            <div class="bg-amber-400 h-full transition-all duration-700" 
                 style="width: {{ $gender['m'] }}%"></div>
        </div>

        {{-- Labels --}}
        <div class="flex justify-between text-[11px] font-bold uppercase tracking-tighter">
            <span class="text-[#184B81]">Women: {{ $gender['w'] }}%</span>
            <span class="text-amber-600">Men: {{ $gender['m'] }}%</span>
        </div>
    </div>
    @endforeach
</div>
    
        </section>

        <section>
            <div class="flex items-center gap-3 my-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                <h2 class="text-2xl font-bold text-slate-800">Employment in Media Sector</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach([
                    ['num' => '892', 'type' => 'Full-time Employees', 'perc' => '53% of workforce', 'color' => 'bg-blue-50'],
                    ['num' => '340', 'type' => 'Part-time/Contract', 'perc' => '20% of workforce', 'color' => 'bg-indigo-50'],
                    ['num' => '310', 'type' => 'Freelancers', 'perc' => '18% of workforce', 'color' => 'bg-slate-100'],
                    ['num' => '150', 'type' => 'Interns/Trainees', 'perc' => '9% of workforce', 'color' => 'bg-blue-50'],
                ] as $stat)
                <div class="{{ $stat['color'] }} p-8 rounded-xl text-center border border-white bg-white shadow-sm">
                    <p class="text-4xl font-extrabold text-[#184B81] mb-2">{{ $stat['num'] }}</p>
                    <p class="text-sm font-bold text-slate-700 mb-1">{{ $stat['type'] }}</p>
                    <p class="text-xs text-emerald-600 font-medium">{{ $stat['perc'] }}</p>
                </div>
                @endforeach
            </div>
        </section>
    </div>
</div>