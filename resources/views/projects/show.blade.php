<x-app-layout>
    <x-slot name="header">{{ $project->title }}</x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10" x-data="{ folderModal: false }">
        <div class="lg:col-span-2 space-y-8">

            <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Project Assets</h3>
                    <button @click="folderModal = true" class="text-[10px] font-black text-indigo-600 uppercase hover:text-indigo-800 transition-colors">+ Create Folder</button>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
                    @forelse($project->folders as $folder)
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100 group hover:bg-white hover:border-indigo-200 transition-all">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <svg class="w-6 h-6 text-indigo-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path>
                            </svg>
                            <span class="text-[10px] font-black text-slate-600 uppercase truncate">{{ $folder->name }}</span>
                        </div>
                        <a href="{{ route('folders.zip', [$project->id, $folder->id]) }}" class="opacity-0 group-hover:opacity-100 transition-opacity ml-2">
                            <svg class="w-4 h-4 text-slate-400 hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                        </a>
                    </div>
                    @empty
                    <div class="col-span-full py-4 text-center border-2 border-dashed border-slate-50 rounded-2xl">
                        <p class="text-[10px] font-black uppercase text-slate-300">No folders created yet</p>
                    </div>
                    @endforelse
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($project->image_path)
                    <div class="group relative rounded-3xl overflow-hidden border border-slate-100 shadow-sm">
                        <img src="{{ asset('storage/' . $project->image_path) }}" class="w-full h-48 object-cover">
                        <div class="absolute inset-0 bg-slate-900/60 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center gap-4">
                            <a href="{{ route('projects.download', $project->id) }}" class="bg-white text-slate-900 px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-xl">Download Asset</a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-8">Activity Stream</h3>
                <div class="space-y-8 relative">
                    <div class="absolute left-[7px] top-2 bottom-2 w-[2px] bg-slate-50"></div>
                    @forelse($project->activities as $activity)
                    <div class="relative flex items-start gap-6 pl-8">
                        <div class="absolute left-0 top-1.5 w-4 h-4 rounded-full border-4 border-white bg-indigo-500 shadow-sm"></div>
                        <div>
                            <p class="text-sm font-bold text-slate-800 leading-relaxed">{{ $activity->description }}</p>
                            <span class="text-[10px] text-slate-400 font-black uppercase tracking-wider">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-slate-300 text-sm font-bold py-4">No recent activity.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-8">Team Discussion</h3>
                <div class="space-y-6 mb-10">
                    @forelse($project->comments as $comment)
                    <div class="group bg-slate-50/50 p-6 rounded-3xl border border-transparent hover:border-slate-100 hover:bg-white transition-all">
                        <div class="flex justify-between items-center mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-[10px] font-black text-indigo-600 uppercase">{{ substr($comment->user->name, 0, 2) }}</div>
                                <span class="text-xs font-black text-slate-800 uppercase">{{ $comment->user->name }}</span>
                            </div>
                            <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">{{ $comment->created_at->format('M d, H:i') }}</span>
                        </div>
                        <p class="text-sm text-slate-600 font-medium leading-relaxed pl-11">{{ $comment->content }}</p>
                    </div>
                    @empty
                    <p class="text-center text-slate-300 text-sm font-bold py-4">Start the conversation...</p>
                    @endforelse
                </div>
                <form action="{{ route('projects.comment', $project->id) }}" method="POST">
                    @csrf
                    <textarea name="content" required placeholder="Type a professional note..." class="w-full bg-slate-50 border border-slate-100 rounded-[1.5rem] p-6 text-sm font-bold text-slate-800 outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all h-32 resize-none"></textarea>
                    <div class="mt-4 flex justify-end">
                        <button type="submit" class="bg-slate-900 text-white px-8 py-3.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-lg shadow-slate-900/10">Post Note</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-8">
            <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-6">Edit Assigned Team</h3>
                <form action="{{ route('projects.updateTeam', $project) }}" method="POST">
                    @csrf
                    <select name="user_ids[]" multiple class="...">
                        @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ $project->users->contains($member->id) ? 'selected' : '' }}>
                            {{ $member->name }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full bg-slate-900 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all">Update Team</button>
                </form>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-6">Pipeline Status</h3>
                <form action="{{ route('projects.status', $project->id) }}" method="POST" class="space-y-3">
                    @csrf @method('PATCH')
                    @foreach(['to-do', 'in-progress', 'done'] as $s)
                    <button type="submit" name="status" value="{{ $s }}" class="w-full text-left px-5 py-4 rounded-2xl text-[10px] font-black uppercase tracking-wider transition-all {{ $project->status === $s ? 'bg-slate-900 text-white shadow-xl shadow-slate-900/20' : 'bg-slate-50 text-slate-400 hover:bg-slate-100' }}">
                        {{ str_replace('-', ' ', $s) }}
                    </button>
                    @endforeach
                </form>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">
                <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-6">Upload Asset</h3>
                <form action="{{ route('projects.upload', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="file" name="image" class="text-[9px] text-slate-400 uppercase font-black file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-indigo-50 file:text-indigo-600">
                    <button type="submit" class="w-full bg-slate-100 py-3 rounded-xl text-[10px] font-black uppercase text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 transition-all">Upload File</button>
                </form>
            </div>

            <form action="{{ route('projects.archive', $project->id) }}" method="POST" onsubmit="return confirm('Archive this project?')">
                @csrf
                <button type="submit" class="w-full py-4 text-[10px] font-black uppercase text-red-400 hover:text-red-600 transition-colors">Archive Project</button>
            </form>
        </div>

        <div x-show="folderModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm">
            <div @click.away="folderModal = false" class="bg-white rounded-[2.5rem] p-10 w-full max-w-sm shadow-2xl">
                <h2 class="text-xl font-black text-slate-800 mb-6">New Folder</h2>
                <form action="{{ route('projects.createFolder', $project->id) }}" method="POST">
                    @csrf
                    <input type="text" name="name" required placeholder="Folder Name..." class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-4 mb-6 font-bold outline-none focus:ring-4 focus:ring-indigo-500/10">
                    <div class="flex gap-4">
                        <button type="button" @click="folderModal = false" class="flex-1 py-4 text-[10px] font-black uppercase text-slate-400">Cancel</button>
                        <button type="submit" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl text-[10px] font-black uppercase shadow-lg shadow-indigo-500/20">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>