<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-3">
                <div
                    class="w-8 h-8 rounded-lg bg-indigo-500/20 text-indigo-600 flex items-center justify-center font-bold">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                        <polyline points="22,6 12,13 2,6" />
                    </svg>
                </div>
                {{ __('Assigned Email Addresses') }}
            </h2>
            <a href="{{ route('users.index') }}"
                class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1.5 transition-colors">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round">
                    <path d="M19 12H5" />
                    <polyline points="12 19 5 12 12 5" />
                </svg>
                Back to User Directory
            </a>
        </div>
    </x-slot>

    <!-- Custom Aesthetics CSS -->
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        }
    </style>

    <div class="py-12 relative overflow-hidden" x-data="{ addMode: true, loading: false, searchQuery: '' }">
        <!-- Background Blobs -->
        <div
            class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-500/20 blur-[120px] rounded-full pointer-events-none hidden dark:block">
        </div>
        <div
            class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-500/20 blur-[120px] rounded-full pointer-events-none hidden dark:block">
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">

            @if (session('status'))
                <div class="mb-6 px-4 py-3 glass rounded-xl border-l-4 border-emerald-500 flex items-center gap-3">
                    <svg class="text-emerald-500" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    <span class="text-sm font-bold text-slate-700 tracking-wide">{{ session('status') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 px-4 py-3 glass rounded-xl border-l-4 border-rose-500 flex items-center gap-3">
                    <svg class="text-rose-500" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <span class="text-sm font-bold text-slate-700 tracking-wide">{{ session('error') }}</span>
                </div>
            @endif

            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight uppercase">Assigned Sending Email IDs
                    </h3>
                    <p class="text-sm text-slate-500 font-medium">Assign specific email addresses to corporate users
                        from which they can send mail.</p>
                </div>
                <button @click="addMode = !addMode"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-bold uppercase tracking-widest text-[10px] flex items-center gap-2 transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">
                    <svg x-show="!addMode" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="3" stroke-linecap="round">
                        <line x1="12" y1="5" x2="12" y2="19" />
                        <line x1="5" y1="12" x2="19" y2="12" />
                    </svg>
                    <svg x-show="addMode" x-cloak width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="3" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                    <span x-text="addMode ? 'Cancel' : 'Assign New Email'"></span>
                </button>
            </div>

            <div class="flex flex-col md:flex-row gap-8 items-start">

                <!-- Add Email Assignment Form -->
                <div x-show="addMode" x-transition.opacity.duration.400ms x-cloak
                    class="w-full md:w-1/3 glass rounded-[2rem] p-8 shadow-xl">
                    <h4 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <svg class="text-indigo-500" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5c-1.1 0-2 .9-2 2v2" />
                            <circle cx="8.5" cy="7" r="4" />
                            <line x1="20" y1="8" x2="20" y2="14" />
                            <line x1="23" y1="11" x2="17" y2="11" />
                        </svg>
                        Add Email Address
                    </h4>

                    <form method="POST" action="{{ route('assigned-emails.store') }}" @submit="loading = true"
                        class="space-y-4">
                        @csrf
                        <input type="hidden" name="redirect_to" value="{{ route('assigned-emails.index') }}">

                        <div class="space-y-1.5 focus-within:text-indigo-600 transition-colors">
                            <label
                                class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-2">Email
                                Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm"
                                placeholder="support@company.com">
                            <x-input-error :messages="$errors->get('email')"
                                class="mt-1 text-xs text-rose-500 font-bold ml-2" />
                        </div>

                        <div class="space-y-1.5 focus-within:text-indigo-600 transition-colors">
                            <label
                                class="text-[10px] font-black uppercase tracking-widest text-slate-500 select-none ml-2">Sender
                                Display Name (Optional)</label>
                            <input type="text" name="sender_name" value="{{ old('sender_name') }}"
                                class="w-full px-4 py-3 bg-white/50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-semibold text-slate-800 shadow-sm"
                                placeholder="Corporate Support Desk">
                            <x-input-error :messages="$errors->get('sender_name')"
                                class="mt-1 text-xs text-rose-500 font-bold ml-2" />
                        </div>

                        <button type="submit"
                            class="w-full mt-6 bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-2xl uppercase tracking-widest text-[10px] transition-all shadow-lg shadow-indigo-500/30 flex items-center justify-center"
                            :disabled="loading">
                            <span x-show="!loading">Add Email Address</span>
                            <div x-show="loading"
                                class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                        </button>
                    </form>
                </div>

                <!-- Assigned Emails Table -->
                <div class="flex-1 glass rounded-[2rem] p-4 sm:p-8 shadow-xl">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
                        <div class="relative w-full sm:w-72">
                            <input type="text" x-model="searchQuery"
                                placeholder="Search by email, name..."
                                class="w-full pl-10 pr-9 py-2 bg-white/60 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 transition-all shadow-sm">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                            <button x-show="searchQuery" @click="searchQuery = ''" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-200">
                                    <th class="pb-2.5 pt-1 px-4">User</th>
                                    <th class="pb-2.5 pt-1 px-4">Assigned Email ID</th>
                                    <th class="pb-2.5 pt-1 px-4">Sender Display Name</th>
                                    <th class="pb-2.5 pt-1 px-4">Status</th>
                                    <th class="pb-2.5 pt-1 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm border-b border-slate-100">
                                @foreach($assignedEmails as $assigned)
                                    <tr x-show="!searchQuery || '{{ strtolower($assigned->email . ' ' . ($assigned->sender_name ?? '') . ' ' . ($assigned->user->name ?? '')) }}'.includes(searchQuery.toLowerCase().trim())" class="hover:bg-slate-50/50 transition-colors group border-b border-slate-100/60">
                                        <td class="py-2 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <div
                                                    class="w-7 h-7 rounded-lg bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-indigo-500/20 flex items-center justify-center font-bold text-xs text-indigo-600 shadow-inner flex-shrink-0">
                                                    {{ strtoupper(substr($assigned->user->name ?? 'U', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-800 tracking-tight leading-tight">
                                                        {{ $assigned->user->name ?? 'Unknown User' }}
                                                    </div>
                                                    <div class="text-[11px] text-slate-400 leading-tight">
                                                        {{ $assigned->user->email ?? '' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    <td class="py-2 px-4 font-bold text-indigo-600 tracking-tight">{{ $assigned->email }}</td>
                                    <td class="py-2 px-4 font-semibold text-slate-600">{{ $assigned->sender_name ?: '-' }}</td>
                                    <td class="py-2 px-4">
                                        @if($assigned->is_default)
                                            <span class="px-2.5 py-1 text-[9px] font-black uppercase tracking-widest bg-emerald-500/10 text-emerald-600 border border-emerald-500/20 rounded-md shadow-sm">Default Sender</span>
                                        @else
                                            <span class="px-2.5 py-1 text-[9px] font-black uppercase tracking-widest bg-slate-100 text-slate-500 border border-slate-200 rounded-md">Secondary</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-4 text-right">
                                        <form method="POST" action="{{ route('assigned-emails.destroy', $assigned->id) }}" onsubmit="return confirm('Are you sure you want to unassign and delete this email ID?')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="redirect_to" value="{{ route('assigned-emails.index') }}">
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all" title="Remove Assigned Email">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if($assignedEmails->isEmpty())
                            <div class="text-center py-12">
                                <p class="text-slate-400 font-medium">No assigned email addresses found.</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>