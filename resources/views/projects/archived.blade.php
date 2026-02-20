<x-app-layout>
    <x-slot name="header">Studio Archive</x-slot>

    <div class="space-y-10">
        <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Completed & Hidden Workspaces</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($projects as $project)
            <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm opacity-75 grayscale hover:grayscale-0 transition-all duration-300">
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 bg-slate-50 rounded-2xl">
                        <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                        </svg>
                    </div>
                    <form action="/projects/{{ $project->id }}/restore" method="POST">
                        @csrf
                        <button type="submit" class="text-[9px] font-black uppercase px-3 py-1.5 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition-colors">
                            Restore
                        </button>
                    </form>
                </div>

                <h4 class="text-lg font-black text-slate-800 mb-2">{{ $project->title }}</h4>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Archived {{ $project->updated_at->diffForHumans() }}</p>
            </div>
            @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-slate-300 font-bold">The archive is empty.</p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>