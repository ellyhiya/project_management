<x-app-layout>
    <x-slot name="header">Studio Workspace</x-slot>

    <div class="space-y-10">
        <div class="flex justify-between items-center">
            <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">All Active Projects</h3>
            <div class="flex gap-4">
                <span class="text-[10px] font-black uppercase text-slate-400 self-center">Filter:</span>
                <select class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-[10px] font-black uppercase outline-none focus:ring-2 focus:ring-indigo-500/10">
                    <option>All Status</option>
                    <option>To-Do</option>
                    <option>In Progress</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $project)
            <a href="{{ route('projects.show', $project->id) }}" class="group bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-indigo-500/5 hover:-translate-y-1 transition-all duration-300">
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 bg-slate-50 rounded-2xl group-hover:bg-indigo-50 transition-colors">
                        <svg class="w-6 h-6 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                        </svg>
                    </div>
                    <span class="text-[9px] font-black uppercase px-3 py-1.5 rounded-lg {{ $project->status === 'done' ? 'bg-emerald-100 text-emerald-600' : 'bg-indigo-100 text-indigo-600' }}">
                        {{ str_replace('-', ' ', $project->status) }}
                    </span>
                </div>

                <h4 class="text-lg font-black text-slate-800 mb-2">{{ $project->title }}</h4>
                <p class="text-xs text-slate-400 font-bold mb-6">Launched {{ $project->created_at->format('M d, Y') }}</p>

                <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                    <div class="flex -space-x-2">
                        @foreach($project->users->take(3) as $u)
                        <div class="w-8 h-8 rounded-full bg-slate-100 border-2 border-white flex items-center justify-center text-[8px] font-black text-slate-500 uppercase">{{ substr($u->name, 0, 2) }}</div>
                        @endforeach
                    </div>
                    <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">View Details</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</x-app-layout>