<x-app-layout>
    <x-slot name="header">Studio Workspace</x-slot>

    <div class="flex gap-8 overflow-x-auto pb-12 items-start min-h-[calc(100vh-200px)]">

        @foreach(['to-do', 'in-progress', 'done'] as $status)
        <div class="flex-shrink-0 w-85 bg-slate-50/50 rounded-[2.5rem] p-6 border border-slate-100 flex flex-col max-h-full shadow-inner">
            <div class="flex justify-between items-center mb-8 px-4">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">
                    {{ str_replace('-', ' ', $status) }}
                </h3>
                <span class="text-[10px] font-black px-2.5 py-1 bg-white border border-slate-100 rounded-lg text-slate-400 shadow-sm">
                    {{ $projects->where('status', $status)->count() }}
                </span>
            </div>

            <div id="{{ $status }}-list" class="space-y-4 min-h-[500px] px-2">
                @foreach($projects->where('status', $status) as $project)
                <div data-id="{{ $project->id }}"
                    class="group bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 cursor-grab active:cursor-grabbing hover:border-indigo-500 hover:shadow-xl hover:shadow-indigo-500/5 transition-all duration-300">

                    @if($project->image_path)
                    <div class="mb-4 rounded-2xl overflow-hidden h-24 border border-slate-50">
                        <img src="{{ asset('storage/' . $project->image_path) }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500">
                    </div>
                    @endif

                    <h4 class="text-sm font-black text-slate-800 mb-6 leading-relaxed">{{ $project->title }}</h4>

                    <div class="flex justify-between items-center pt-4 border-t border-slate-50">
                        <div class="flex -space-x-2">
                            @foreach($project->users->take(2) as $u)
                            <div class="w-7 h-7 rounded-full bg-slate-100 border-2 border-white flex items-center justify-center text-[8px] font-black text-slate-500 uppercase">
                                {{ substr($u->name, 0, 2) }}
                            </div>
                            @endforeach
                        </div>
                        <a href="{{ route('projects.show', $project->id) }}" class="text-[9px] font-black text-indigo-500 uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">Details</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        const statusColumns = ['to-do', 'in-progress', 'done'];

        statusColumns.forEach(status => {
            new Sortable(document.getElementById(status + '-list'), {
                group: 'studio_workspace',
                animation: 250,
                ghostClass: 'opacity-10',
                dragClass: 'rotate-2',
                handle: '.cursor-grab',
                forceFallback: true, // Better experience on macOS/Safari
                onEnd: function(evt) {
                    const projectId = evt.item.getAttribute('data-id');
                    const newStatus = evt.to.id.replace('-list', '');

                    // Update database via modern Fetch API
                    fetch(`/projects/${projectId}/status`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            status: newStatus
                        })
                    }).then(response => {
                        if (!response.ok) {
                            console.error('Studio sync failed.');
                            // Optional: Refresh if sync fails to reset card position
                        }
                    });
                }
            });
        });
    </script>
</x-app-layout>