<div class="bg-[#F3F5F7] min-h-screen">
    {{-- Banner Section with Background Image --}}
    <div class="relative bg-[#184B81] py-20 bg-cover bg-center bg-no-repeat" 
         style="background-image: url('{{ asset('storage/' . $event->banner) }}');">
        
        {{-- Overlay to make text pop --}}
        <div class="absolute inset-0 bg-[#184B81]/80 backdrop-blur-[2px]"></div>

        <div class="relative max-w-7xl mx-auto px-4">
            <nav class="flex mb-4 text-sm text-blue-100/80" aria-label="Breadcrumb">
                <a href="/" class="hover:text-white transition-colors">Home</a>
                <span class="mx-2 text-blue-300">›</span>
                <span class="text-white">Event</span>
            </nav>

            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 drop-shadow-md">
                {{ $event->name }}
            </h1>
            
            <p class="text-lg text-blue-50 max-w-2xl leading-relaxed drop-shadow-sm">
                Full details and schedules for the {{ $event->name }} event.
            </p>
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-8 rounded-md py-12 bg-white">
        <div>
            <h2 class="text-[35px] font-bold">{{ $event->name }}</h2>
            <h3 class="flex items-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" color="#003f88" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin-icon lucide-map-pin"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                <span class="text-[18px] px-2">{{ $event->venue }}</span>
            </h3>
            <h3 class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" color="#003f88" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-check-icon lucide-calendar-check"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="m9 16 2 2 4-4"/></svg>
                <span class="text-[18px] px-2">{{ $event->end_date->format('F j, Y @  H:i') }}</span>
            </h3>
        </div>
        <div>
            <p class="flex">
            <span class="text-[26px] font-semibold mt-4">Overview</span>
            </p>
            <p>{!! $event->description !!}</p>
            <h3 class="flex">
                <span class="text-[26px] font-semibold mt-4">Location</span>
            </h3>
            <p>{{ $event->venue }}</p>
            <h3 class="flex">
                <span class="text-[26px] font-semibold mt-4">Organizer Details</span>
            </h3>
            <div>
                <p>Organizer Name: {{ $event->contact_person }}</p>
            </div>
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" color="#003f88" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone-icon lucide-phone"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg>
                <span class="px-2">{{ $event->contact_person_phone }}</span>
            </div>
            <div class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" color="#003f88" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail-icon lucide-mail"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
                <span class="px-2">{{ $event->contact_person_email }}</span>
            </div>
        </div>
    </section>
</div>