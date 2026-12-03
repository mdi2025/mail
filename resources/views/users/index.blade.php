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
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-500/20 blur-[120px] rounded-full pointer-events-none hidden dark:block"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-500/20 blur-[120px] rounded-full pointer-events-none hidden dark:block"></div>
        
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
                <div class="flex items-center gap-3">
                    <a href="{{ url('/?view=emails') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold uppercase tracking-widest text-[10px] flex items-center gap-2 transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <span>Add Email</span>
                    </a>
                    <a href="{{ route('assigned-emails.index') }}" class="bg-slate-800 hover:bg-slate-900 text-white px-5 py-2.5 rounded-xl font-bold uppercase tracking-widest text-[10px] flex items-center gap-2 transition-all shadow-xl shadow-slate-900/20 transform active:scale-95">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <span>Assigned Emails</span>
                    </a>
                    <button @click="addMode = !addMode" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold uppercase tracking-widest text-[10px] flex items-center gap-2 transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">
                        <svg x-show="!addMode" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        <svg x-show="addMode" x-cloak width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        <span x-text="addMode ? 'Cancel' : 'New User'"></span>
                    </button>
                </div>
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
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-2">Connected Email (email_id)</label>
                            <select name="email_id" class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm">
                                <option value="">-- No Email Assigned --</option>
                                @foreach($assignedEmails->unique('id') as $em)
                                    <option value="{{ $em->id }}" {{ old('email_id') == $em->id ? 'selected' : '' }}>
                                        #{{ $em->id }} {{ $em->email }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('email_id')" class="mt-1 text-xs text-rose-500 font-bold ml-2" />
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
                                    <th class="pb-2.5 pt-1 px-4 w-10 text-center">User</th>
                                    <th class="pb-2.5 pt-1 px-4">Name</th>
                                    <th class="pb-2.5 pt-1 px-4">Connected Email (email_id)</th>
                                    <th class="pb-2.5 pt-1 px-4">Corporate Emails</th>
                                    <th class="pb-2.5 pt-1 px-4">Status</th>
                                    <th class="pb-2.5 pt-1 px-4">Joined</th>
                                    <th class="pb-2.5 pt-1 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm border-b border-slate-100">
                                @foreach($users as $user)
                                <tr class="hover:bg-slate-50/50 transition-colors group border-b border-slate-100/60">
                                    <td class="py-2 px-4">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-indigo-500/20 flex items-center justify-center font-bold text-xs text-indigo-600 shadow-inner flex-shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    </td>
                                    <td class="py-2 px-4 font-bold text-slate-800 tracking-tight">{{ $user->name }}</td>
                                    <td class="py-2 px-4 font-semibold text-slate-500">
                                        @if($user->emailAccount)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-600 border border-indigo-200 font-mono text-xs font-bold">
                                                <span class="text-[10px] opacity-60">#{{ $user->email_id }}</span>
                                                <span>{{ $user->emailAccount->email }}</span>
                                            </span>
                                        @elseif($user->email_id)
                                            <span class="text-xs text-slate-400 font-mono">email_id: #{{ $user->email_id }}</span>
                                        @else
                                            <span class="text-xs text-slate-400 italic">None</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 relative" x-data="{
                                        openDropdown: false,
                                        assignedEmailsList: {{ json_encode(array_values(array_unique(array_filter(array_merge(
                                            $user->emailAccount ? [strtolower(trim($user->emailAccount->email))] : [],
                                            $user->assignedEmails->pluck('email')->map(fn($e) => strtolower(trim($e)))->toArray()
                                        ))))) }},
                                        status: '',
                                        toggleEmail(emailStr) {
                                            emailStr = emailStr.toLowerCase().trim();
                                            if (this.assignedEmailsList.includes(emailStr)) {
                                                this.assignedEmailsList = this.assignedEmailsList.filter(e => e !== emailStr);
                                            } else {
                                                this.assignedEmailsList.push(emailStr);
                                            }
                                            this.save();
                                        },
                                        save() {
                                            this.status = 'saving';
                                            fetch('{{ route('users.assign-email', $user->id) }}', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                    'Accept': 'application/json'
                                                },
                                                body: JSON.stringify({ emails: this.assignedEmailsList })
                                            })
                                            .then(res => res.json())
                                            .then(data => {
                                                this.status = 'saved';
                                                setTimeout(() => { this.status = ''; }, 2000);
                                            })
                                            .catch(() => {
                                                this.status = 'error';
                                                setTimeout(() => { this.status = ''; }, 3000);
                                            });
                                        }
                                    }">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <template x-for="em in assignedEmailsList" :key="em">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-indigo-50 text-indigo-600 border border-indigo-200 text-xs font-semibold">
                                                    <span x-text="em"></span>
                                                    <button type="button" @click.stop="toggleEmail(em)" class="hover:text-rose-500 text-slate-400">
                                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                                    </button>
                                                </span>
                                            </template>
                                            <button type="button" @click.stop="openDropdown = !openDropdown"
                                                class="px-2 py-0.5 rounded-lg border border-dashed border-slate-300 hover:border-indigo-500 text-slate-500 hover:text-indigo-600 text-xs font-semibold transition-all flex items-center gap-1">
                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                                <span x-text="assignedEmailsList.length === 0 ? 'Assign' : '+ Manage'"></span>
                                            </button>
                                            <span x-show="status === 'saving'" class="w-3 h-3 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin"></span>
                                            <span x-show="status === 'saved'" x-cloak class="text-emerald-500 text-[10px] font-bold">✓</span>
                                            <span x-show="status === 'error'" x-cloak class="text-rose-500 text-[10px] font-bold">✕</span>
                                        </div>

                                        <div x-show="openDropdown" @click.away="openDropdown = false" x-cloak
                                            class="absolute left-4 top-10 z-50 w-64 p-3 bg-white border border-slate-200 rounded-2xl shadow-xl space-y-2">
                                            <div class="flex items-center justify-between pb-1.5 border-b border-slate-100">
                                                <span class="text-[10px] font-black uppercase tracking-wider text-slate-500">Corporate Emails</span>
                                                <button @click="openDropdown = false" class="text-slate-400 hover:text-slate-600 p-0.5">
                                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                                </button>
                                            </div>
                                            <div class="max-h-40 overflow-y-auto space-y-1">
                                                @forelse($assignedEmails->unique('email') as $corporateEmail)
                                                    <label class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-50 cursor-pointer text-xs">
                                                        <input type="checkbox"
                                                            :checked="assignedEmailsList.includes('{{ strtolower($corporateEmail->email) }}')"
                                                            @change="toggleEmail('{{ strtolower($corporateEmail->email) }}')"
                                                            class="w-3.5 h-3.5 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                                                        <div class="flex-1 min-w-0">
                                                            <div class="font-bold text-slate-700 truncate">{{ $corporateEmail->email }}</div>
                                                            @if($corporateEmail->sender_name)
                                                                <div class="text-[10px] text-slate-400 truncate">{{ $corporateEmail->sender_name }}</div>
                                                            @endif
                                                        </div>
                                                    </label>
                                                @empty
                                                    <div class="py-2 text-center text-xs text-slate-400">No corporate emails available.</div>
                                                @endforelse
                                            </div>
                                            <div class="pt-1.5 border-t border-slate-100 flex justify-end">
                                                <button type="button" @click="openDropdown = false" class="px-2.5 py-0.5 bg-indigo-600 text-white rounded text-[10px] font-bold">Done</button>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-2 px-4">
                                        <span class="px-2.5 py-1 text-[9px] font-black uppercase tracking-widest bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 rounded-md shadow-sm">Active</span>
                                    </td>
                                    <td class="py-2 px-4 text-xs font-bold text-slate-400">{{ $user->created_at ? $user->created_at->format('M d, Y') : '-' }}</td>
                                    <td class="py-2 px-4 text-right flex items-center justify-end gap-1.5">
                                        <a href="{{ route('assigned-emails.index') }}" class="p-1.5 text-indigo-500 hover:text-indigo-700 hover:bg-indigo-50 rounded-lg transition-all" title="Manage Assigned Emails">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                        </a>
                                        @if(Auth::id() !== $user->id)
                                        <form method="POST" action="{{ route('users.destroy', $user->id) }}" onsubmit="return confirm('Are you sure you want to soft delete this employee?')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-rose-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all" title="Soft Delete Employee">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                            </button>
                                        </form>
                                        @endif
                                    </td>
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
