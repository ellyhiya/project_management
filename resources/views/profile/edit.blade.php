<x-app-layout>
    <x-slot name="header">Account Settings</x-slot>

    <div class="max-w-4xl space-y-10">
        <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm flex items-center gap-8">
            <div class="w-24 h-24 rounded-full bg-indigo-100 flex items-center justify-center text-2xl font-black text-indigo-600 uppercase shadow-inner">
                {{ substr(Auth::user()->name, 0, 2) }}
            </div>
            <div>
                <h3 class="text-2xl font-black text-slate-800">{{ Auth::user()->name }}</h3>
                <p class="text-xs font-black uppercase tracking-widest text-indigo-500 mt-1">{{ Auth::user()->display_role }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
                <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-8">Studio Identity</h4>
                <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('patch')
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Full Name</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold text-slate-800 outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold text-slate-800 outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <button type="submit" class="bg-slate-900 text-white px-8 py-3.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-lg shadow-slate-900/10">Save Changes</button>
                </form>
            </div>

            <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
                <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-8">Security Access</h4>
                <form method="post" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    @method('put')
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">Current Password</label>
                        <input type="password" name="current_password" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2">New Password</label>
                        <input type="password" name="password" class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-5 py-4 text-sm font-bold outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <button type="submit" class="bg-slate-900 text-white px-8 py-3.5 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-lg shadow-slate-900/10">Update Password</button>
                </form>
            </div>
        </div>

        <div class="bg-red-50/50 rounded-[2.5rem] p-10 border border-red-100">
            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-red-400 mb-4">Danger Zone</h4>
            <p class="text-sm font-bold text-red-800/60 mb-6 leading-relaxed">Permanently remove your studio access and all associated project data.</p>
            <button class="text-[10px] font-black uppercase tracking-widest text-red-600 hover:text-red-800 transition-colors">Delete Account</button>
        </div>
    </div>
</x-app-layout>