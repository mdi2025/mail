<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
        </h2>
    </x-slot>

    <!-- Custom Aesthetics CSS -->
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        }
    </style>

    <div class="py-12 relative overflow-hidden" x-data="{ addMode: $page.props.errors && Object.keys($page.props.errors).length > 0 ? true : false, loading: false }">
        <!-- Background Blobs to match aesthetic -->
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-500/20 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-500/20 blur-[120px] rounded-full pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            
            @if (session('status'))
                <div class="mb-6 px-4 py-3 glass rounded-xl border-l-4 border-emerald-500 flex items-center gap-3">
                    <svg class="text-emerald-500" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span class="text-sm font-bold text-slate-700 tracking-wide">{{ session('status') }}</span>
                </div>
            @endif

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight uppercase">Corporate Users</h3>
                    <p class="text-sm text-slate-500 font-medium">Manage access and internal accounts.</p>
                </div>
                <button @click="addMode = !addMode" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold uppercase tracking-widest text-[10px] flex items-center gap-2 transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">
                    <svg x-show="!addMode" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <svg x-show="addMode" x-cloak width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    <span x-text="addMode ? 'Cancel' : 'New User'"></span>
                </button>
            </div>

            <div class="flex flex-col md:flex-row gap-8 items-start">
                
                <!-- Add User Form (Animated Reveal) -->
                <div x-show="addMode" x-transition.opacity.duration.400ms x-cloak class="w-full md:w-1/3 glass rounded-[2rem] p-8 shadow-xl">
                    <h4 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <svg class="text-indigo-500" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5c-1.1 0-2 .9-2 2v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        Create Account
                    </h4>

                    <form method="POST" action="{{ route('users.store') }}" @submit="loading = true" class="space-y-4">
                        @csrf
                        
                        <div class="space-y-1.5 focus-within:text-indigo-600 transition-colors">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm" placeholder="Jane Corporate">
                            <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-rose-500 font-bold ml-2" />
                        </div>

                        <div class="space-y-1.5 focus-within:text-indigo-600 transition-colors">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm" placeholder="jane@nexus.io">
                            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-500 font-bold ml-2" />
                        </div>

                        <div class="space-y-1.5 focus-within:text-indigo-600 transition-colors">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-2">Password</label>
                            <input type="password" name="password" required class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm" placeholder="••••••••">
                            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-500 font-bold ml-2" />
                        </div>

                        <div class="space-y-1.5 focus-within:text-indigo-600 transition-colors">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-2">Confirm Password</label>
                            <input type="password" name="password_confirmation" required class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm" placeholder="••••••••">
                        </div>

                        <button type="submit" class="w-full mt-6 bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-2xl uppercase tracking-widest text-[10px] transition-all shadow-lg shadow-indigo-500/30 flex items-center justify-center" :disabled="loading">
                             <span x-show="!loading">Add Employee</span>
                             <div x-show="loading" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                        </button>
                    </form>
                </div>

                <!-- Users Directory -->
                <div class="flex-1 glass rounded-[2rem] p-4 sm:p-8 shadow-xl">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-200">
                                    <th class="pb-4 px-4 w-12 text-center">User</th>
                                    <th class="pb-4 px-4">Name</th>
                                    <th class="pb-4 px-4">Email Address</th>
                                    <th class="pb-4 px-4">Status</th>
                                    <th class="pb-4 px-4 text-right">Joined</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm border-b border-slate-100">
                                @foreach($users as $user)
                                <tr class="hover:bg-slate-50/50 transition-colors group">
                                    <td class="py-4 px-4">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-indigo-500/20 flex items-center justify-center font-bold text-indigo-600 shadow-inner flex-shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-bold text-slate-800 tracking-tight">{{ $user->name }}</td>
                                    <td class="py-4 px-4 font-semibold text-slate-500">{{ $user->email }}</td>
                                    <td class="py-4 px-4">
                                        <span class="px-3 py-1.5 text-[9px] font-black uppercase tracking-widest bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 rounded-lg shadow-sm">Active</span>
                                    </td>
                                    <td class="py-4 px-4 text-right text-xs font-bold text-slate-400">{{ $user->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        @if($users->isEmpty())
                        <div class="text-center py-12">
                            <p class="text-slate-400 font-medium">No users found.</p>
                        </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('userManagement', () => ({
                addMode: {{ $errors->any() ? 'true' : 'false' }},
                loading: false
            }))
        })
    </script>
</x-app-layout>
