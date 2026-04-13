<div class="bg-white">
    <div class="relative w-full h-[400px] overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/kigali-skyline.jpg') }}')"></div>
        <div class="absolute inset-0 bg-[#1e3a5f]/80"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 h-full flex flex-col justify-center text-white">
            <nav class="flex mb-4 text-sm text-gray-300" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white" wire:navigate>Home</a>
                <span class="mx-2">›</span>
                <span class="text-white">Overview</span>
            </nav>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4 tracking-tight">Rwanda Media Sector Overview</h1>
            <p class="text-lg md:text-xl max-w-2xl text-gray-100 leading-relaxed">
                A comprehensive look at the history, current landscape, and future trajectory of Rwanda's dynamic media ecosystem.
            </p>
        </div>
    </div>

    <section class="py-16 max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-[#1e3a5f] mb-4">Media Landscape Today</h2>
        <p class="text-gray-600 max-w-4xl mb-12 leading-relaxed">
            Rwanda's media sector has undergone remarkable transformation, evolving from a handful of state-controlled outlets to a diverse ecosystem of over 200 registered media organizations spanning radio, television, print, and digital platforms.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $stats = [
                    ['label' => 'Internet Penetration', 'value' => '79%', 'sub' => '+12% from 2022'],
                    ['label' => 'Mobile Phone Usage', 'value' => '82%', 'sub' => '+5% from 2022'],
                    ['label' => 'Radio Listenership', 'value' => '85%', 'sub' => 'Stable'],
                    ['label' => 'TV Viewership', 'value' => '57%', 'sub' => '+8% from 2022'],
                    ['label' => 'Online News Readers', 'value' => '42%', 'sub' => '+15% from 2022'],
                    ['label' => 'Social Media Users', 'value' => '6.1M', 'sub' => '+22% from 2022'],
                ];
            @endphp

            @foreach($stats as $stat)
                <div class="bg-[#f8fafc] p-6 rounded-lg border border-gray-100">
                    <p class="text-sm font-semibold text-gray-500">{{ $stat['label'] }}</p>
                    <p class="text-3xl font-bold text-[#1e3a5f] my-1">{{ $stat['value'] }}</p>
                    <p class="text-sm text-green-600 font-medium">{{ $stat['sub'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="py-16 bg-[#F3F5F7] border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 text-center mb-12">
            <h2 class="text-3xl font-bold text-[#1e3a5f]">Types of Media in Rwanda</h2>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-md border border-slate-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg"><i data-lucide="radio" class="w-6 h-6"></i></div>
                    <div>
                        <h3 class="font-bold text-lg">Radio Stations</h3>
                        <p class="text-yellow-600 text-sm font-bold">{{ $radioCount }} Outlets</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Radio remains the most widely consumed medium in Rwanda, reaching over 85% of the population. Community and commercial stations broadcast in Kinyarwanda, English, and French.
                </p>
            </div>
            <div class="bg-white p-8 rounded-md border border-slate-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg"><i data-lucide="tv" class="w-6 h-6"></i></div>
                    <div>
                        <h3 class="font-bold text-lg">Television Stations</h3>
                        <p class="text-yellow-600 text-sm font-bold">{{ $tvCount }} Outlets</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Television broadcasting has expanded significantly with both public and private stations offering news, entertainment, and educational programming nationwide.
                </p>
            </div>
            <div class="bg-white p-8 rounded-md border border-slate-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg"><i data-lucide="newspaper" class="w-6 h-6"></i></div>
                    <div>
                        <h3 class="font-bold text-lg">Print Media</h3>
                        <p class="text-yellow-600 text-sm font-bold">{{ $printCount }} Outlets</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Print publications include daily and weekly newspapers, magazines, and specialized journals covering diverse topics from politics to business.
                </p>
            </div>
            <div class="bg-white p-8 rounded-md border border-slate-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg"><i data-lucide="globe" class="w-6 h-6"></i></div>
                    <div>
                        <h3 class="font-bold text-lg">Online Media</h3>
                        <p class="text-yellow-600 text-sm font-bold">{{ $onlineCount }} Outlets</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Digital-first news outlets and blogs have rapidly grown, driven by increasing internet penetration and mobile connectivity across the country.
                </p>
            </div>
            <div class="bg-white p-8 rounded-md border border-slate-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg"><i data-lucide="users" class="w-6 h-6"></i></div>
                    <div>
                        <h3 class="font-bold text-lg">Community Media</h3>
                        <p class="text-yellow-600 text-sm font-bold">{{ $communityCount }} Outlets</p>
                    </div>
                </div>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Community-based media platforms serve local populations with hyper-local news, development information, and cultural programming in indigenous languages.
                </p>
            </div>
        </div> 
    </section>

    <section class="py-20 bg-[#fbfcfd]">
        <div class="max-w-5xl mx-auto px-4">
            <h2 class="flex items-center gap-3 text-2xl font-bold text-[#1e3a5f] mb-12">
                <i data-lucide="history" class="w-6 h-6"></i> History of Media in Rwanda
            </h2>

            <div class="relative border-l-4 border-[#1e3a5f] ml-4 md:ml-0 space-y-12">
                @php
                    $timeline = [
                        ['year' => '1933', 'text' => "First newspaper 'Kinyamateka' established by Catholic missionaries."],
                        ['year' => '1961', 'text' => "Radio Rwanda launched as the national broadcaster."],
                        ['year' => '2009', 'text' => "Rwanda Media Commission (RMC) established as a self-regulatory body."],
                        ['year' => '2024', 'text' => "Over 200 registered media outlets operating across digital platforms."],
                    ];
                @endphp

                @foreach($timeline as $event)
                <div class="relative pl-10">
                    <div class="absolute -left-[14px] top-0 w-6 h-6 bg-[#1e3a5f] rounded-full border-4 border-white"></div>
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 -mt-2">
                        <span class="text-yellow-600 font-bold">{{ $event['year'] }}</span>
                        <p class="text-gray-700 mt-2 text-sm">{{ $event['text'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pt-10 bg-[#f3f5f7]">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="flex items-center gap-3 text-2xl font-bold text-[#1e3a5f] mb-12">
                <i data-lucide="trending-up" class="w-6 h-6"></i> Media Consumption Trends
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-xl border border-gray-100">
                    <h3 class="font-bold text-lg mb-6 border-b pb-4 border-gray-200">Key Findings (2024)</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Radio remains the dominant medium, especially in rural areas with 85% reach.
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Mobile internet consumption has surged by 45% since 2020.
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Youth (18-35) increasingly prefer online and social media for news.
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            TV viewership growing steadily following digital migration
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Print circulation declining but readership shifting to digital editions
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Podcast consumption emerging as a new trend among urban professionals
                        </li>
                    </ul>
                </div>

                <div class="bg-white p-8 rounded-xl border border-gray-100">
                    <h3 class="font-bold text-lg mb-6 border-b pb-4 border-gray-200">Role of Media in National Development</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Promoting national unity and reconciliation through responsible reporting.
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Supporting governance accountability and transparency.
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Advancing health awareness campaigns (HIV/AIDS, malaria, COVID-19)
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Driving economic development through business and innovation coverage
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Strengthening citizen participation in democratic processes
                        </li>
                        <li class="flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-blue-600 mt-1">•</span>
                            Supporting Rwanda's Vision 2050 goals through public information dissemination
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>

















{{-- <div class="bg-slate-50 min-h-screen">

    <!-- HERO -->
    <section class="relative w-full h-[320px] md:h-[380px] flex items-center overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center"
             style="background-image: url('{{ asset('images/kigali-skyline.jpg') }}');"></div>
        <div class="absolute inset-0 bg-blue-900/70"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6">
            <h1 class="text-3xl md:text-4xl font-bold text-white">Overview</h1>
            <p class="mt-3 text-sm md:text-base text-blue-100">
                Explore Rwanda’s media landscape, including media houses, regulations,
                reports, and key resources shaping the industry.
            </p>
        </div>
    </section>

</div> --}}
