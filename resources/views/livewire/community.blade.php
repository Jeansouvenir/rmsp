<div class="bg-slate-50 min-h-screen pb-24">
    <div class="bg-[#184B81] relative py-16 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/40 to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 relative z-10">
            <nav class="flex mb-4 text-sm text-blue-200/80" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition" wire:navigate>Home</a>
                <span class="mx-2">›</span>
                <span class="text-white">Community Engagement</span>
            </nav>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 tracking-tight">Community Engagement</h1>
            <p class="text-lg text-blue-50 max-w-3xl leading-relaxed">
                Encouraging citizen participation in media literacy, citizen journalism, and public feedback.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-16 space-y-24">
        
        <section>
            <div class="flex items-center gap-3 mb-8 border-b border-slate-200 pb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Media Literacy Resources</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach([
                    ['tag' => 'Guide', 'target' => 'General Public', 'title' => 'Understanding Media: A Citizen\'s Guide', 'desc' => 'Comprehensive resource helping citizens critically evaluate news sources and identify misinformation.'],
                    ['tag' => 'Toolkit', 'target' => 'Parents & Guardians', 'title' => 'Digital Literacy for Parents', 'desc' => 'Tools and tips for parents to guide children\'s media consumption and responsible social media use.'],
                    ['tag' => 'Online Course', 'target' => 'All Citizens', 'title' => 'Fact-Checking for Everyone', 'desc' => 'Free online course teaching verification techniques, source evaluation, and how to spot fake news.'],
                    ['tag' => 'Curriculum', 'target' => 'Educators', 'title' => 'Media Literacy in Schools Curriculum', 'desc' => 'Educational framework for integrating media literacy into secondary school programs with Ministry of Education.'],
                ] as $resource)
                <div class="bg-white rounded-xl border border-slate-200 p-6 hover:border-blue-300 transition-all group">
                    <div class="flex justify-between items-start mb-4">
                        <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider">{{ $resource['tag'] }}</span>
                        <span class="text-slate-400 text-[10px] font-medium uppercase">{{ $resource['target'] }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-[#184B81] transition-colors">{{ $resource['title'] }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">{{ $resource['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 mb-8 border-b border-slate-200 pb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Citizen Journalism</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach([
                    ['title' => 'Report a Story', 'desc' => 'Submit news tips, story leads, or eyewitness accounts to our editorial team for investigation.', 'btn' => 'Submit a Tip'],
                    ['title' => 'Community Correspondents', 'desc' => 'Join our network of trained community correspondents providing local news from all 30 districts.', 'btn' => 'Apply Now'],
                    ['title' => 'Photo & Video Contributions', 'desc' => 'Share newsworthy photos and videos from your community. All contributions are verified before publication.', 'btn' => 'Upload Content'],
                    ['title' => 'Opinion & Letters', 'desc' => 'Share your perspective on media sector issues through opinion pieces and letters to the editor.', 'btn' => 'Write an Opinion'],
                ] as $action)
                <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $action['title'] }}</h3>
                    <p class="text-slate-500 mb-6 leading-relaxed">{{ $action['desc'] }}</p>
                    <button class="bg-[#184B81] hover:bg-blue-800 text-white font-bold text-sm px-6 py-2.5 rounded-lg transition-colors">
                        {{ $action['btn'] }}
                    </button>
                </div>
                @endforeach
            </div>
        </section>

        <section>
            <div class="flex items-center gap-3 mb-8 border-b border-slate-200 pb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-[#184B81]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Public Feedback Mechanisms</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach([
                    ['title' => 'Media Quality Survey', 'status' => 'Active', 's_color' => 'bg-emerald-50 text-emerald-600', 'desc' => 'Participate in our quarterly survey on media quality, trust, and coverage of issues important to you.', 'meta' => '2,340 responses received'],
                    ['title' => 'Complaint Portal', 'status' => 'Active', 's_color' => 'bg-emerald-50 text-emerald-600', 'desc' => 'File complaints about media content, ethics violations, or inaccurate reporting through the RMC system.', 'meta' => '156 responses received'],
                    ['title' => 'Suggestion Box', 'status' => 'Active', 's_color' => 'bg-emerald-50 text-emerald-600', 'desc' => 'Suggest improvements to the portal, recommend new features, or request additional data and resources.', 'meta' => '423 responses received'],
                    ['title' => 'Annual Public Consultation', 'status' => 'Coming Soon', 's_color' => 'bg-amber-50 text-amber-600', 'desc' => 'Participate in the annual public consultation on media sector priorities and policy recommendations.', 'meta' => ''],
                ] as $feedback)
                <div class="bg-white border border-slate-200 rounded-xl p-6 relative flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-slate-900 text-lg">{{ $feedback['title'] }}</h3>
                            <span class="{{ $feedback['s_color'] }} text-[10px] font-bold px-2 py-0.5 rounded uppercase">{{ $feedback['status'] }}</span>
                        </div>
                        <p class="text-slate-500 text-sm mb-6 leading-relaxed">{{ $feedback['desc'] }}</p>
                    </div>
                    @if($feedback['meta'])
                    <div class="text-[11px] font-medium text-slate-400">
                        {{ $feedback['meta'] }}
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </section>
    </div>
</div>