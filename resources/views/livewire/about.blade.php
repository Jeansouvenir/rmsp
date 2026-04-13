<div class="bg-slate-50 min-h-screen">
    <div class="bg-[#184B81] py-20">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="flex mb-6 text-sm text-blue-200" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white" wire:navigate>Home</a>
                <span class="mx-2">›</span>
                <span class="text-white">About</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">About the Portal</h1>
            <p class="text-xl text-blue-100 max-w-3xl leading-relaxed">
                The Rwanda Media Sector Portal is a comprehensive one-stop centre for information, data, and resources on the media ecosystem in Rwanda.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-15 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white p-8 rounded-md border border-slate-300">
            <div class="flex items-center gap-4 mb-6">
                <div class="p-3 bg-blue-50 rounded-full">
                    <i data-lucide="eye" class="w-6 h-6 text-[#1e3a5f]"></i>
                </div>
                <h2 class="text-2xl font-bold text-[#1e3a5f]">Our Vision</h2>
            </div>
            <p class="text-slate-600 leading-relaxed">
                A vibrant, free, and professional media sector that serves as a pillar of democratic governance, national development, and informed citizenry in Rwanda. We envision a media ecosystem where every journalist has access to the resources, protection, and support they need to deliver quality, ethical, and impactful journalism.
            </p>
        </div>

        <div class="bg-white p-8 rounded-md border border-slate-300">
            <div class="flex items-center gap-4 mb-6">
                <div class="p-3 bg-amber-50 rounded-full">
                    <i data-lucide="target" class="w-6 h-6 text-amber-500"></i>
                </div>
                <h2 class="text-2xl font-bold text-[#1e3a5f]">Our Mission</h2>
            </div>
            <p class="text-slate-600 leading-relaxed">
                To provide a centralized, authoritative, and up-to-date digital platform that aggregates data, research, legal frameworks, and resources about Rwanda's media sector — empowering journalists, researchers, policymakers, and citizens with the knowledge they need to strengthen media development.
            </p>
        </div>
    </div>

    <section class="py-20 max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-[#1e3a5f] text-center mb-12">Portal Objectives</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $objectives = [
                    'Centralize media sector information for researchers, policymakers and practitioners',
                    'Provide real-time data and statistics on the media landscape',
                    'Document legal and regulatory developments affecting media',
                    'Track media freedom indicators and journalist safety',
                    'Support capacity building through training and resource sharing',
                    'Promote transparency and accountability in the media sector'
                ];
            @endphp

            @foreach($objectives as $objective)
                <div class="bg-white p-6 rounded-md border border-slate-300 flex items-start gap-4">
                    <div class="mt-1 bg-green-50 p-1 rounded-full text-green-600">
                        <i data-lucide="check" class="w-4 h-4"></i>
                    </div>
                    <p class="text-slate-700 text-sm font-medium leading-snug">{{ $objective }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="py-16 bg-white border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-[#1e3a5f] mb-10 flex items-center gap-3">
                <i data-lucide="users" class="w-7 h-7"></i> Governance & Management
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @php
                    $governance = [
                        ['title' => 'Steering Committee', 'members' => '12 Members', 'desc' => 'Composed of representatives from RGB, RMC, media associations, and development partners. Meets quarterly to provide strategic direction.'],
                        ['title' => 'Technical Working Group', 'members' => '8 Members', 'desc' => 'Media professionals and data specialists responsible for content curation, data validation, and platform maintenance.'],
                        ['title' => 'Advisory Board', 'members' => '6 Members', 'desc' => 'Senior media experts, academics, and international advisors who review methodologies and ensure alignment with global standards.']
                    ];
                @endphp

                @foreach($governance as $item)
                    <div class="rounded-xl overflow-hidden shadow-sm border border-slate-200">
                        <div class="bg-[#1e3a5f] p-5 text-white">
                            <h3 class="font-bold text-lg leading-tight">{{ $item['title'] }}</h3>
                            <p class="text-blue-200 text-xs mt-1">{{ $item['members'] }}</p>
                        </div>
                        <div class="p-6 bg-white">
                            <p class="text-slate-600 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-[#1e3a5f] mb-10 flex items-center gap-3">
            <i data-lucide="shield-check" class="w-7 h-7"></i> Partners & Supporters
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $partners = [
                    ['tag' => 'Government', 'name' => 'Rwanda Governance Board (RGB)', 'role' => 'Lead Government Partner', 'color' => 'bg-blue-50 text-blue-700'],
                    ['tag' => 'Regulatory', 'name' => 'Rwanda Media Commission (RMC)', 'role' => 'Media Self-Regulation Partner', 'color' => 'bg-cyan-50 text-cyan-700'],
                    ['tag' => 'International', 'name' => 'UNESCO', 'role' => 'Technical & Funding Partner', 'color' => 'bg-indigo-50 text-indigo-700'],
                    ['tag' => 'NGO', 'name' => 'Internews', 'role' => 'Media Development Partner', 'color' => 'bg-slate-100 text-slate-700'],
                    ['tag' => 'Association', 'name' => 'Rwanda Journalists Association (ARJ)', 'role' => 'Professional Network Partner', 'color' => 'bg-sky-50 text-sky-700'],
                    ['tag' => 'Academic', 'name' => 'University of Rwanda - School of Journalism', 'role' => 'Academic & Research Partner', 'color' => 'bg-violet-50 text-violet-700'],
                    ['tag' => 'International', 'name' => 'Deutsche Welle Akademie', 'role' => 'Training & Capacity Building Partner', 'color' => 'bg-indigo-50 text-indigo-700'],
                    ['tag' => 'International', 'name' => 'UNDP Rwanda', 'role' => 'Governance & Development Partner', 'color' => 'bg-indigo-50 text-indigo-700'],
                ];
            @endphp

            @foreach($partners as $partner)
                <div class="bg-white p-6 rounded-lg border border-slate-300 flex flex-col justify-between h-full">
                    <div>
                        <span class="inline-block px-2 py-1 {{ $partner['color'] }} rounded text-[10px] font-bold uppercase tracking-wider mb-3">
                            {{ $partner['tag'] }}
                        </span>
                        <h4 class="font-bold text-[#1e3a5f] text-md mb-2 leading-tight">{{ $partner['name'] }}</h4>
                    </div>
                    <p class="text-slate-500 text-[13px] mt-2 pt-2">{{ $partner['role'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="py-20 bg-white border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl font-bold text-[#1e3a5f] mb-12 flex items-center gap-3">
                <i data-lucide="bar-chart-3" class="w-7 h-7"></i> Methodology of Data Collection
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                @php
                    $steps = [
                        ['n' => '1', 'title' => 'Data Collection', 'desc' => 'Surveys, interviews, and desk research conducted across media houses, journalists, and stakeholders across all 30 districts.'],
                        ['n' => '2', 'title' => 'Validation', 'desc' => 'Cross-referencing with official records from RGB, RMC, RURA and other regulatory bodies to ensure accuracy.'],
                        ['n' => '3', 'title' => 'Analysis', 'desc' => 'Statistical analysis and trend mapping using standardized UNESCO Media Development Indicators (MDI) framework.'],
                        ['n' => '4', 'title' => 'Publication', 'desc' => 'Data published on the portal with regular quarterly updates and annual comprehensive reviews.']
                    ];
                @endphp

                @foreach($steps as $step)
                    <div class="flex flex-col gap-4">
                        <div class="w-10 h-10 bg-[#184B81] text-white rounded-full flex items-center justify-center font-bold">
                            {{ $step['n'] }}
                        </div>
                        <h3 class="font-bold text-[#184B81]" text-[18px]>{{ $step['title'] }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
