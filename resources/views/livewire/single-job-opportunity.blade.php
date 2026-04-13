<div class="bg-[#F3F5F7] min-h-screen">
    {{-- Banner Section with Background Image --}}
    <div class="relative bg-[#184B81] py-20">
        
        {{-- Overlay to make text pop --}}
        <div class="absolute inset-0 bg-[#184B81]/80 backdrop-blur-[2px]"></div>

        <div class="relative max-w-7xl mx-auto px-4">
            <nav class="flex mb-4 text-sm text-blue-100/80" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
                <span class="mx-2 text-blue-300">›</span>
                <a href="{{ route('opportunities') }}" class="hover:text-white transition-colors">Opportunities</a>
                <span class="mx-2 text-blue-300">›</span>
                <span class="text-white">Opportunity details.</span>
            </nav>

            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 drop-shadow-md">
                Job Position: {{ $opportunity->job_position }}
            </h1>
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-8 rounded-md py-12 bg-white">
        <div class="flex items-center">
            <h2 class="text-[18px] font-bold">Job Position:</h2>
            <p class="text-[16px] px-2">{{ $opportunity->job_position}}</p>
        </div>
        <div class="flex items-center">
            <h2 class="text-[18px] font-bold">Job Location:</h2>
            <p class="text-[16px] px-2">{{ $opportunity->job_location}}</p>
        </div>
        <div class="flex items-center">
            <h2 class="text-[18px] font-bold">Job Type:</h2>
            <p class="text-[16px] px-2">{{ $opportunity->jobCategory->title}}</p>
        </div>
        <div class="flex items-center">
            <h2 class="text-[18px] font-bold">Deadline:</h2>
            <p class="text-[16px] px-2">{{ $opportunity->end_date->format('d-m-Y') }}</p>
        </div>
        <div class="flex items-center">
            <h2 class="text-[18px] font-bold">Stakeholder:</h2>
            <p class="text-[16px] px-2">{{ $opportunity->stakeholder->name }}</p>
        </div>
        <div class="">
            <h2 class="text-[18px] font-bold">Job Description</h2>
            <p class="text-[16px] px-2">{!! $opportunity->description !!}</p>
        </div>
    </section>
</div>