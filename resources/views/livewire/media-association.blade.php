<div class="bg-slate-50 min-h-screen">
    <div class="bg-[#184B81] py-16">
        <div class="max-w-7xl mx-auto px-4">
            <nav class="flex mb-4 text-sm text-blue-200" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white" wire:navigate>Home</a>
                <span class="mx-2 text-blue-300">›</span>
                <a href="{{ route('media-directory') }}" class="hover:text-white" wire:navigate>Media Directory</a>
                <span class="mx-2 text-blue-300">›</span>
                <span class="text-white">Media Associations</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Media Association</h1>
            <p class="text-lg text-blue-100 max-w-2xl leading-relaxed">
                Browse all Media Associations registered in Rwanda's media landscape.
            </p>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 mt-8">
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <i data-lucide="search" class="w-5 h-5 text-slate-400 group-focus-within:text-blue-500 transition-colors"></i>
            </div>
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search"
                placeholder="Search media associations..." 
                class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-xl shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-slate-700"
            >
        </div>
    </div>

    @if($associations->isEmpty())
        <div class="text-center py-20">
            <p class="text-slate-500 italic">No association found matching "{{ $search }}"</p>
        </div>
    @endif

    <section class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 mb-8 text-slate-600">
            <i data-lucide="newspaper" class="w-5 h-5"></i>
            <span class="font-bold text-sm uppercase tracking-wide">{{ $totalAsociations }} Total Media Associations</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($associations as $association)
                    <div class="bg-white p-8 rounded-xl border border-slate-200 flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow">
                        <div>
                            <span class="inline-block px-2 py-0.5 bg-amber-200 text-dark text-[12px] capitalize rounded mb-4">{{ $association->membership_type }}</span>
                            <h3 class="font-bold text-[#1e3a5f] text-lg mb-2">{{ $association->name }}</h3>
                            <p class="text-slate-500 text-sm leading-relaxed">{{ $association->area_of_work }}</p>
                            <div class="flex flex-wrap gap-2 mt-4">
                                <p class="text-sm">Offered Services: </p>
                                @forelse($association->services_offered ?? [] as $service)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-500 text-white shadow-sm">
                                        {{ $service['service_name'] ?? 'N/A' }}
                                    </span>
                                @empty
                                    <p class="text-slate-400 text-xs italic">No services offered</p>
                                @endforelse
                            </div>
                        </div>
                        <p class="mt-6 pt-4 border-t border-slate-100 text-blue-600 font-semibold text-md">{{ $association->number_of_members }} Members</p>
                    </div>
                @endforeach
            </div>
        <div class="mt-8">
            {{ $associations->links('pagination::simple-tailwind') }}
        </div>
    </section>
</div>
