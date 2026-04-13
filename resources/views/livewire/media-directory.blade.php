<div class="bg-slate-50 min-h-screen font-sans">
    <div class="bg-[#1e3a5f] py-20">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="flex mb-6 text-sm text-blue-200" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white" wire:navigate>Home</a>
                <span class="mx-2 text-blue-400">›</span>
                <span class="text-white">Media Directory</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">Media Stakeholders Directory</h1>
            <p class="text-xl text-blue-100 max-w-3xl leading-relaxed">
                A comprehensive searchable database of media houses, associations, training institutions, and development partners.
            </p>
        </div>
    </div>

    <section class="py-16 bg-[#F9FAFB] max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1e3a5f] mb-10 flex items-center gap-3">
            <i data-lucide="building-2" class="w-7 h-7"></i> 9.1 Media Houses / Outlets
        </h2>
            <div class="flex flex-wrap -mx-3">
                <div class="w-full sm:w-1/2 lg:w-1/4 px-3 mb-6">
                    <a href="{{ route('televisions')}}" class="block h-full bg-white p-8 rounded-xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:border-blue-200 hover:shadow-md transition-all" wire:navigate>
                        <div class="w-14 h-14 bg-blue-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
                            <i data-lucide="tv-2" class="w-7 h-7 text-blue-600"></i>
                        </div>
                        <h3 class="font-bold text-[#1e3a5f] text-lg">TV</h3>                
                        <p class="text-3xl font-black text-[#1e3a5f] my-2">{{ $tvCount }}</p>                
                        <p class="text-sm text-slate-500 mb-4 font-medium capitalize tracking-tighter">Registered Television outlets</p>
                        <div class="mt-auto text-blue-600 text-xs font-bold flex items-center gap-1 group-hover:underline">
                            View all <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </div>
                    </a>
                </div>
                <div class="w-full sm:w-1/2 lg:w-1/4 px-3 mb-6">
                    <a href="{{ route('radio-stations')}}" class="block h-full bg-white p-8 rounded-xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:border-blue-200 hover:shadow-md transition-all" wire:navigate>
                        <div class="w-14 h-14 bg-blue-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
                            <i data-lucide="tv-2" class="w-7 h-7 text-blue-600"></i>
                        </div>
                        <h3 class="font-bold text-[#1e3a5f] text-lg">Radio</h3>                
                        <p class="text-3xl font-black text-[#1e3a5f] my-2">{{ $radioCount }}</p>                
                        <p class="text-sm text-slate-500 mb-4 font-medium capitalize tracking-tighter">Registered Radio outlets</p>
                        <div class="mt-auto text-blue-600 text-xs font-bold flex items-center gap-1 group-hover:underline">
                            View all <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </div>
                    </a>
                </div>
                <div class="w-full sm:w-1/2 lg:w-1/4 px-3 mb-6">
                    <a href="{{ route('online-medias')}}" class="block h-full bg-white p-8 rounded-xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:border-blue-200 hover:shadow-md transition-all" wire:navigate>
                        <div class="w-14 h-14 bg-blue-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
                            <i data-lucide="tv-2" class="w-7 h-7 text-blue-600"></i>
                        </div>
                        <h3 class="font-bold text-[#1e3a5f] text-lg">Online Media</h3>                
                        <p class="text-3xl font-black text-[#1e3a5f] my-2">{{ $onlineCount }}</p>                
                        <p class="text-sm text-slate-500 mb-4 font-medium capitalize tracking-tighter">Registered Online outlets</p>
                        <div class="mt-auto text-blue-600 text-xs font-bold flex items-center gap-1 group-hover:underline">
                            View all <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </div>
                    </a>
                </div>
                <div class="w-full sm:w-1/2 lg:w-1/4 px-3 mb-6">
                    <a href="{{route('print-media')}}" class="block h-full bg-white p-8 rounded-xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:border-blue-200 hover:shadow-md transition-all" wire:navigate>
                        <div class="w-14 h-14 bg-blue-50 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-100 transition-colors">
                            <i data-lucide="tv-2" class="w-7 h-7 text-blue-600"></i>
                        </div>
                        <h3 class="font-bold text-[#1e3a5f] text-lg">Print Media</h3>                
                        <p class="text-3xl font-black text-[#1e3a5f] my-2">{{ $printCount }}</p>                
                        <p class="text-sm text-slate-500 mb-4 font-medium capitalize tracking-tighter">Registered Print outlets</p>
                        <div class="mt-auto text-blue-600 text-xs font-bold flex items-center gap-1 group-hover:underline">
                            View all <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </div>
                    </a>
                </div>
            </div>
    </section>

    <section class="py-16 bg-[#f3f5f7] border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-[#1e3a5f] mb-10 flex items-center gap-3">
                <i data-lucide="users" class="w-7 h-7"></i> 9.2 Media Associations
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                @foreach($mediaAssociations as $assoc)
                    <div class="bg-white p-8 rounded-xl border border-slate-200 flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow">
                        <div>
                            <span class="inline-block px-2 py-0.5 bg-amber-200 text-dark text-[12px] capitalize rounded mb-4">{{ $assoc->membership_type }}</span>
                            <h3 class="font-bold text-[#1e3a5f] text-lg mb-2">{{ $assoc->name }}</h3>
                            <p class="text-slate-500 text-sm leading-relaxed">{{ $assoc->area_of_work }}</p>
                            <div class="flex flex-wrap gap-2 mt-4">
                                <p class="text-sm">Offered Services: </p>
                                @forelse($assoc->services_offered ?? [] as $service)
                                    <span class="flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-500 text-white shadow-sm">
                                        {{ $service['service_name'] ?? 'N/A' }}
                                    </span>
                                @empty
                                    <p class="text-slate-400 text-xs italic">No services offered</p>
                                @endforelse
                            </div>
                        </div>
                        <p class="mt-6 pt-4 border-t border-slate-100 text-blue-600 font-semibold text-md">{{ $assoc->number_of_members }} Members</p>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-center w-full">
                <button class="inline-flex items-center gap-2 bg-blue-500 mt-4 hover:bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg shadow-sm transition-colors hover:cursor-pointer">
                    <span><a href="{{ route('media-associations')}}" class="" wire:navigate>View All</a></span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
    </section>

    <section class="py-16 max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1e3a5f] mb-10 flex items-center gap-3">
            <i data-lucide="graduation-cap" class="w-7 h-7"></i> 9.3 Media Training Institutions
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                $training = [
                    ['tag' => 'University', 'name' => 'University of Rwanda - School of Journalism', 'loc' => 'Huye', 'desc' => 'BA, MA in Journalism & Communication'],
                    ['tag' => 'University', 'name' => 'East African University Rwanda', 'loc' => 'Kigali', 'desc' => 'BA in Mass Communication'],
                    ['tag' => 'Training Centre', 'name' => 'Rwanda Media Training Centre', 'loc' => 'Kigali', 'desc' => 'Short courses, workshops, certifications'],
                    ['tag' => 'Training Centre', 'name' => 'Great Lakes Media Centre', 'loc' => 'Kigali', 'desc' => 'Investigative journalism, data journalism']
                ];
            @endphp

            @foreach($training as $school)
                <div class="bg-white p-8 rounded-xl border border-slate-100 shadow-sm flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2 py-0.5 bg-blue-50 text-blue-700 text-[10px] font-bold uppercase rounded mb-4">{{ $school['tag'] }}</span>
                        <h3 class="font-bold text-[#1e3a5f] text-lg mb-2">{{ $school['name'] }}</h3>
                        <p class="text-slate-500 text-sm">{{ $school['desc'] }}</p>
                    </div>
                    <div class="mt-6 flex items-center gap-1 text-slate-400">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <span class="text-xs font-medium">{{ $school['loc'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="py-16 bg-[#f8fafc] border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-[#1e3a5f] mb-10 flex items-center gap-3">
                <i data-lucide="shield-check" class="w-7 h-7"></i> 9.4 Regulatory & Coordination Bodies
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @php
                    $bodies = [
                        ['name' => 'Rwanda Media Commission (RMC)', 'desc' => 'Self-regulation, ethics enforcement, complaint adjudication'],
                        ['name' => 'Rwanda Utilities Regulatory Authority (RURA)', 'desc' => 'Broadcasting licensing, spectrum allocation, technical standards'],
                        ['name' => 'Rwanda Governance Board (RGB)', 'desc' => 'Media development policy, sector coordination, capacity building'],
                        ['name' => 'Ministry of ICT and Innovation (MINICT)', 'desc' => 'ICT policy, digital transformation, media innovation support']
                    ];
                @endphp

                @foreach($bodies as $body)
                    <div class="bg-white p-8 rounded-xl border border-slate-200 shadow-sm">
                        <h3 class="font-bold text-[#1e3a5f] text-lg mb-2">{{ $body['name'] }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">{{ $body['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1e3a5f] mb-10 flex items-center gap-3">
            <i data-lucide="heart-handshake" class="w-7 h-7"></i> 9.5 Development Partners
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $partners = [
                    ['tag' => 'International Organization', 'name' => 'UNESCO', 'desc' => 'Press freedom, journalist safety, media development indicators'],
                    ['tag' => 'NGO', 'name' => 'Internews', 'desc' => 'Media capacity building, investigative journalism training'],
                    ['tag' => 'International Organization', 'name' => 'Deutsche Welle Akademie', 'desc' => 'Professional training, media viability'],
                    ['tag' => 'International Organization', 'name' => 'UNDP Rwanda', 'desc' => 'Governance, democratic participation through media'],
                    ['tag' => 'NGO', 'name' => 'Reporters Without Borders', 'desc' => 'Press freedom monitoring, journalist protection'],
                    ['tag' => 'Foundation', 'name' => 'Bill & Melinda Gates Foundation', 'desc' => 'Health and development journalism']
                ];
            @endphp

            @foreach($partners as $partner)
                <div class="bg-white p-8 rounded-xl border border-slate-100 shadow-sm h-full flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2 py-0.5 bg-green-50 text-green-700 text-[10px] font-bold uppercase rounded mb-4">{{ $partner['tag'] }}</span>
                        <h3 class="font-bold text-[#1e3a5f] text-sm mb-2 leading-tight">{{ $partner['name'] }}</h3>
                        <p class="text-slate-500 text-[11px] leading-relaxed">{{ $partner['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>