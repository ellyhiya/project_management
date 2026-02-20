<x-app-layout>
    <x-slot name="header">Admin Overview</x-slot>

    <div x-data="{ showModal: false }">
        <div class="flex justify-between items-center mb-10">
            <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400">Studio Intelligence</h3>
            <div class="flex gap-4">
                <a href="{{ route('projects.kanban') }}" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-lg shadow-slate-500/25">
                    Kanban Board
                </a>
                <button @click="showModal = true" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-lg shadow-indigo-500/25">
                    + New Project
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <span class="block text-[10px] font-black uppercase text-slate-400 mb-2">Total Projects</span>
                <span class="text-3xl font-black text-slate-800">{{ $totalProjects }}</span>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <span class="block text-[10px] font-black uppercase text-emerald-500 mb-2">Done</span>
                <span class="text-3xl font-black text-slate-800">{{ $statusStats['done'] }}</span>
            </div>
            <a href="{{ route('projects.index', ['status' => 'in-progress']) }}" class="block transition-transform hover:scale-[1.02]">
                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                    <span class="block text-[10px] font-black uppercase text-indigo-500 mb-2">Active</span>
                    <span class="text-3xl font-black text-slate-800">{{ $statusStats['in_progress'] }}</span>
                </div>
            </a>
            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <span class="block text-[10px] font-black uppercase text-slate-400 mb-2">To-Do</span>
                <span class="text-3xl font-black text-slate-800">{{ $statusStats['todo'] }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
    </div>

    <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm mb-12">
        <h3 class="text-[10px] font-black uppercase tracking-widest text-amber-500 mb-6">Quick Calendar Note</h3>
        <form action="{{ route('reminders.store') }}" method="POST" class="flex flex-col md:flex-row gap-4">
            @csrf
            <input type="text" name="title" required placeholder="e.g., Buy more brownie boxes"
                class="flex-1 bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold outline-none focus:ring-4 focus:ring-amber-500/10 transition-all">
            <input type="date" name="due_date" value="{{ $selectedDate }}"
                class="bg-slate-50 border border-slate-100 rounded-2xl px-6 py-4 text-sm font-bold outline-none">
            <button type="submit" class="bg-amber-500 text-white px-8 py-4 rounded-2xl text-[10px] font-black uppercase shadow-lg shadow-amber-500/20 hover:bg-amber-600 transition-all">Save Note</button>
        </form>
    </div>

    <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mt-12 mb-6">Team Utilization</h3>
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">


        <h3 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-6">Team Utilization</h3>
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400">Member Name</th>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400">Load Status</th>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 text-right">Active Tasks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($members as $member)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-6 font-bold text-slate-800">{{ $member->name }}</td>
                        <td class="p-6">
                            @if($member->projects_count > 3)
                            <span class="text-[9px] font-black uppercase px-2.5 py-1 bg-red-100 text-red-600 rounded-lg">Overloaded</span>
                            @elseif($member->projects_count > 0)
                            <span class="text-[9px] font-black uppercase px-2.5 py-1 bg-indigo-100 text-indigo-600 rounded-lg">Productive</span>
                            @else
                            <span class="text-[9px] font-black uppercase px-2.5 py-1 bg-emerald-100 text-emerald-600 rounded-lg">Available</span>
                            @endif
                        </td>
                        <td class="p-6 text-right font-black text-slate-300">{{ $member->projects_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div x-show="showModal" x-transition:enter="transition duration-300" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
            <div @click.away="showModal = false" class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg p-10 transform transition-all">
                <h2 class="text-2xl font-black text-slate-800 mb-8">Launch Project</h2>
                <form action="{{ route('projects.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Project Name</label>
                        <input type="text" name="title" required placeholder="e.g. Fudgy Brownie Production" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-slate-800 font-bold outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Due Date</label>
                            <input type="date" name="due_date" value="{{ $selectedDate }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Due Time</label>
                            <input type="time" name="due_time" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none">
                        </div>
                    </div>

                    <div class="mt-6 space-y-3">
                        @foreach(\App\Models\Reminder::where('user_id', Auth::id())->where('is_completed', false)->get() as $note)
                        <div class="flex justify-between items-center bg-amber-50/50 p-4 rounded-2xl border border-amber-100">
                            <span class="text-xs font-bold text-amber-900">{{ $note->title }}</span>
                            <form action="{{ route('reminders.complete', $note->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-[9px] font-black uppercase text-amber-600 hover:text-amber-800">Done</button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Assign Members (Hold Cmd/Ctrl to select multiple)</label>
                        <select name="user_ids[]" multiple class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-4 font-bold h-32">
                            @foreach($members as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
            </div>

            <div class="flex gap-4 pt-6">
                <button type="button" @click="showModal = false" class="flex-1 px-4 py-4 rounded-2xl font-black text-xs uppercase text-slate-400 hover:bg-slate-50">Discard</button>
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-4 rounded-2xl font-black text-xs uppercase hover:bg-indigo-700 shadow-lg shadow-indigo-500/25">Launch Project</button>
            </div>
            </form>
        </div>
    </div>
    </div>
</x-app-layout>