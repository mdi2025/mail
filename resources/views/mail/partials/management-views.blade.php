            <!-- User Management View -->
            <div x-show="activeView === 'users'"
                class="h-full flex flex-col pt-10 px-10 pb-10 overflow-y-auto custom-scrollbar bg-slate-50/30 dark:bg-slate-900/10">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight uppercase">User
                            Management</h2>
                        <p class="text-sm text-slate-500 font-medium">Manage corporate access and employee accounts.</p>
                    </div>
                    <button @click.stop="isUserModalOpen = true; userModalMode = 'create'"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-2xl font-bold uppercase tracking-widest text-[10px] flex items-center gap-2 transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="3" stroke-linecap="round">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <span>Add Employee</span>
                    </button>
                </div>

                <div class="w-full">
                    <!-- Directory Table -->
                    <div
                        class="w-full glass rounded-[2.5rem] shadow-2xl border border-white/10 dark:border-white/5 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 bg-slate-100/50 dark:bg-white/[0.02] border-b border-white/5">
                                        <th class="py-6 px-10">Member</th>
                                        <th class="py-6 px-10">Username</th>
                                        <th class="py-6 px-10">Connected Email (email_id)</th>
                                        <th class="py-6 px-10">Assigned Corporate Emails</th>
                                        <th class="py-6 px-10">Status</th>
                                        <th class="py-6 px-10">Joined Date</th>
                                        <th class="py-6 px-10 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5">
                                    @forelse($users as $user)
                                                                        <tr class="hover:bg-slate-500/5 transition-colors">
                                                                            <td class="py-6 px-8">
                                                                                <div class="flex items-center gap-4">
                                                                                    <div
                                                                                        class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-500/20 to-purple-500/20 border border-indigo-500/20 flex items-center justify-center font-black text-indigo-400 shadow-inner flex-shrink-0">
                                                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                                                    </div>
                                                                                    <span
                                                                                        class="font-bold text-slate-900 dark:text-white tracking-tight">{{ $user->name }}</span>
                                                                                </div>
                                                                            </td>
                                                                            <td class="py-6 px-8 font-bold text-slate-800 dark:text-slate-200 text-sm">
                                                                                <span class="text-indigo-500 font-semibold">@</span>{{ $user->username }}
                                                                            </td>
                                                                            <td class="py-6 px-8 font-bold text-slate-600 dark:text-slate-400 text-sm">
                                                                                @if($user->emailAccount)
                                                                                    <span
                                                                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 font-mono text-xs">
                                                                                        <span class="text-[10px] opacity-60">#{{ $user->email_id }}</span>
                                                                                        <span>{{ $user->emailAccount->email }}</span>
                                                                                    </span>
                                                                                @elseif($user->email_id)
                                                                                    <span class="text-xs text-slate-400 font-mono">email_id:
                                                                                        #{{ $user->email_id }}</span>
                                                                                @else
                                                                                    <span class="text-xs text-slate-400 italic">None</span>
                                                                                @endif
                                                                            </td>
                                                                            <td class="py-6 px-8 relative"
                                                                                x-data="{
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
                                                                                <div class="flex items-center gap-2 flex-wrap">
                                                                                    <!-- Display Assigned Email Badges -->
                                                                                    <template x-for="em in assignedEmailsList" :key="em">
                                                                                        <span
                                                                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-indigo-500/10 text-indigo-500 dark:text-indigo-400 border border-indigo-500/20 text-xs font-bold shadow-sm">
                                                                                            <span x-text="em"></span>
                                                                                            <button type="button" @click.stop="toggleEmail(em)"
                                                                                                class="hover:text-rose-500 transition-colors text-slate-400 ml-0.5"
                                                                                                title="Unassign">
                                                                                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                                                                                                    stroke="currentColor" stroke-width="3">
                                                                                                    <line x1="18" y1="6" x2="6" y2="18" />
                                                                                                    <line x1="6" y1="6" x2="18" y2="18" />
                                                                                                </svg>
                                                                                            </button>
                                                                                        </span>
                                                                                    </template>

                                                                                    <!-- Manage / Add More Button -->
                                                                                    <button type="button" @click.stop="openDropdown = !openDropdown"
                                                                                        class="px-2.5 py-1 rounded-xl border border-dashed border-slate-300 dark:border-white/20 hover:border-indigo-500 dark:hover:border-indigo-400 text-slate-500 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-indigo-400 text-xs font-bold transition-all flex items-center gap-1.5 bg-slate-50/50 dark:bg-white/[0.02]">
                                                                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                                                            stroke="currentColor" stroke-width="3">
                                                                                            <line x1="12" y1="5" x2="12" y2="19" />
                                                                                            <line x1="5" y1="12" x2="19" y2="12" />
                                                                                        </svg>
                                                                                        <span
                                                                                            x-text="assignedEmailsList.length === 0 ? 'Assign Emails' : '+ Manage'"></span>
                                                                                    </button>

                                                                                    <!-- Status Indicator -->
                                                                                    <div class="flex items-center min-w-[50px]">
                                                                                        <span x-show="status === 'saving'"
                                                                                            class="w-3.5 h-3.5 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin"></span>
                                                                                        <span x-show="status === 'saved'" x-cloak
                                                                                            class="text-emerald-500 text-[10px] font-black uppercase tracking-wider">✓
                                                                                            Saved</span>
                                                                                        <span x-show="status === 'error'" x-cloak
                                                                                            class="text-rose-500 text-[10px] font-black uppercase tracking-wider">✕
                                                                                            Error</span>
                                                                                    </div>
                                                                                </div>

                                                                                <!-- Multi-Email Selection Popover Dropdown -->
                                                                                <div x-show="openDropdown" @click.away="openDropdown = false" x-cloak
                                                                                    x-transition:enter="transition ease-out duration-200"
                                                                                    x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                                                                                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                                                                    x-transition:leave="transition ease-in duration-150"
                                                                                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                                                                    x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                                                                                    class="absolute left-6 top-16 z-50 w-72 p-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-2xl shadow-2xl space-y-2">
                                                                                    <div
                                                                                        class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-white/5">
                                                                                        <span
                                                                                            class="text-[10px] font-black uppercase tracking-wider text-slate-500">Assign
                                                                                            Emails (Multiple)</span>
                                                                                        <button @click="openDropdown = false"
                                                                                            class="text-slate-400 hover:text-slate-600 dark:hover:text-white p-0.5">
                                                                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                                                                                stroke="currentColor" stroke-width="3">
                                                                                                <line x1="18" y1="6" x2="6" y2="18" />
                                                                                                <line x1="6" y1="6" x2="18" y2="18" />
                                                                                            </svg>
                                                                                        </button>
                                                                                    </div>
                                                                                    <div class="max-h-48 overflow-y-auto custom-scrollbar space-y-1">
                                                                                        @forelse($assignedEmails->unique('email') as $corporateEmail)
                                                                                            <label
                                                                                                class="flex items-center gap-2.5 p-2 rounded-xl hover:bg-slate-50 dark:hover:bg-white/5 cursor-pointer transition-colors text-xs select-none">
                                                                                                <input type="checkbox"
                                                                                                    :checked="assignedEmailsList.includes('{{ strtolower($corporateEmail->email) }}')"
                                                                                                    @change="toggleEmail('{{ strtolower($corporateEmail->email) }}')"
                                                                                                    class="w-4 h-4 text-indigo-600 border-slate-300 dark:border-white/20 rounded focus:ring-indigo-500 bg-slate-50 dark:bg-slate-800 cursor-pointer">
                                                                                                <div class="flex-1 min-w-0">
                                                                                                    <div
                                                                                                        class="font-bold text-slate-800 dark:text-slate-200 truncate">
                                                                                                        {{ $corporateEmail->email }}
                                                                                                    </div>
                                                                                                    @if($corporateEmail->sender_name)
                                                                                                        <div class="text-[10px] text-slate-400 truncate">
                                                                                                            {{ $corporateEmail->sender_name }}
                                                                                                        </div>
                                                                                                    @endif
                                                                                                </div>
                                                                                            </label>
                                                                                        @empty
                                                                                            <div class="py-4 text-center text-xs text-slate-400">
                                                                                                No corporate emails created yet. Add one in the Emails tab.
                                                                                            </div>
                                                                                        @endforelse
                                                                                    </div>
                                                                                    <div
                                                                                        class="pt-2 border-t border-slate-100 dark:border-white/5 flex justify-end">
                                                                                        <button type="button" @click="openDropdown = false"
                                                                                            class="px-3 py-1 bg-indigo-600 hover:bg-indigo-500 text-white rounded-lg text-[10px] font-bold uppercase tracking-wider transition-all shadow-md">Done</button>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class="py-6 px-8">
                                                                                <span
                                                                                    class="px-3 py-1.5 bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-sm">Active</span>
                                                                            </td>
                                                                            <td class="py-6 px-8 text-xs font-black text-slate-500 tracking-wider">
                                                                                {{ $user->created_at ? $user->created_at->format('M d, Y') : '-' }}
                                                                            </td>
                                                                            <td class="py-6 px-8 text-right">
                                                                                <button
                                                                                    @click.stop="editingUser = { id: {{ $user->id }}, name: '{{ addslashes($user->name) }}', username: '{{ addslashes($user->username ?? '') }}', email_id: '{{ $user->email_id ?? '' }}' }; userModalMode = 'edit'; isUserModalOpen = true"
                                                                                    class="p-2 hover:bg-indigo-500/10 rounded-lg text-slate-400 hover:text-indigo-500 transition-all">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z" />
                                                                                    </svg>
                                                                                </button>
                                                                            </td>
                                                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="py-20 text-center">
                                                <div class="flex flex-col items-center justify-center gap-4">
                                                    <div
                                                        class="w-16 h-16 bg-slate-100 dark:bg-white/5 rounded-full flex items-center justify-center text-slate-400">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                                            <path d="M16 21v-2a4 4 0 0 0-4-4H5c-1.1 0-2 .9-2 2v2" />
                                                            <circle cx="8.5" cy="7" r="4" />
                                                            <line x1="20" y1="8" x2="20" y2="14" />
                                                            <line x1="23" y1="11" x2="17" y2="11" />
                                                        </svg>
                                                    </div>
                                                    <p class="text-slate-500 font-medium">No users found. Please <a
                                                            href="{{ route('login') }}"
                                                            class="text-indigo-500 font-bold hover:underline">login</a> to
                                                        view member directory.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Templates Page -->
            <div x-show="activeView === 'templates'" x-cloak
                class="flex-1 flex flex-col bg-white dark:bg-slate-950/20 overflow-hidden">
                <div
                    class="h-full flex flex-col pt-10 px-10 pb-10 overflow-y-auto custom-scrollbar bg-white dark:bg-slate-900/10">
                    <div class="flex items-center justify-between mb-10">
                        <div>
                            <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight uppercase">
                                Email
                                Templates</h2>
                            <p class="text-sm text-slate-500 font-medium">Create and manage your reusable email
                                templates.</p>
                        </div>
                        <button
                            @click.stop="editingTemplate = { id: null, title: '', subject: '', body: '' }; templateModalMode = 'create'; isTemplateModalOpen = true"
                            class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-2xl font-bold uppercase tracking-widest text-[10px] flex items-center gap-2 transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="3" stroke-linecap="round">
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            <span>Create New Template</span>
                        </button>
                    </div>

                    <div
                        class="glass rounded-[2.5rem] shadow-2xl border border-white/10 dark:border-white/5 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 bg-slate-100/50 dark:bg-white/[0.02] border-b border-white/5">
                                        <th class="py-6 px-10">Title</th>
                                        <th class="py-6 px-10">Subject</th>
                                        <th class="py-6 px-10">Content Preview</th>
                                        <th class="py-6 px-10 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5">
                                    <template x-for="template in templates" :key="template.id">
                                        <tr class="hover:bg-slate-500/5 transition-colors">
                                            <td class="py-6 px-10 font-bold text-slate-900 dark:text-white tracking-tight"
                                                x-text="template.title"></td>
                                            <td class="py-6 px-10 font-bold text-slate-600 dark:text-slate-400 text-sm"
                                                x-text="template.subject"></td>
                                            <td class="py-6 px-10 text-slate-500 dark:text-slate-400 text-xs font-medium max-w-xs truncate"
                                                x-text="template.body ? (template.body.length > 50 ? template.body.substring(0,50) + '...' : template.body) : ''">
                                            </td>
                                            <td class="py-6 px-10 text-right">
                                                <div class="flex items-center justify-end gap-2">
                                                    <button
                                                        @click.stop="editingTemplate = { id: template.id, title: template.title, subject: template.subject, body: template.body }; templateModalMode = 'edit'; isTemplateModalOpen = true"
                                                        class="p-2.5 hover:bg-indigo-500/10 rounded-xl text-slate-400 hover:text-indigo-500 transition-all flex items-center justify-center"
                                                        title="Edit Template">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2.5" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z" />
                                                        </svg>
                                                    </button>
                                                    <form :action="`{{ url('templates') }}/${template.id}`"
                                                        method="POST" class="inline-flex items-center m-0 p-0"
                                                        @submit="return confirm('Are you sure you want to delete this template?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="p-2.5 bg-rose-500/10 hover:bg-rose-500/20 text-rose-500 hover:text-rose-600 dark:text-rose-400 dark:hover:text-rose-300 rounded-xl transition-all flex items-center justify-center"
                                                            title="Delete Template">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                height="16" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2.5"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <polyline points="3 6 5 6 21 6" />
                                                                <path
                                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                                <line x1="10" y1="11" x2="10" y2="17" />
                                                                <line x1="14" y1="11" x2="14" y2="17" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="templates.length === 0">
                                        <td colspan="4" class="py-16 text-center text-slate-400 font-medium text-sm">
                                            No templates found. Click "Create New Template" above to add one!
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add / Manage Emails Page -->
            <div x-show="activeView === 'emails'" x-cloak
                class="flex-1 flex flex-col bg-white dark:bg-slate-950/20 overflow-hidden">
                <div
                    class="h-full flex flex-col pt-8 px-8 pb-10 overflow-y-auto custom-scrollbar bg-white dark:bg-slate-900/10">
                    <!-- Page Header -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                        <div>
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-500 shadow-sm">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                        <polyline points="22,6 12,13 2,6" />
                                    </svg>
                                </div>
                                <div>
                                    <h2
                                        class="text-2xl font-black text-slate-900 dark:text-white tracking-tight uppercase">
                                        Corporate Email Directory</h2>
                                    <p class="text-xs text-slate-500 font-medium mt-0.5">Corporate email accounts &
                                        mailbox configurations (<span class="font-bold text-indigo-500"
                                            x-text="filteredEmails.length"></span> of <span
                                            class="font-bold text-slate-700 dark:text-slate-300"
                                            x-text="((emails && emails.length > 0) ? emails : (assignedEmails || [])).length"></span>
                                        total saved emails).</p>
                                </div>
                            </div>
                        </div>

                        <!-- Search & Add Actions -->
                        <div class="flex items-center gap-3">
                            <!-- Real-time Search Box -->
                            <div class="relative w-64 sm:w-80">
                                <input type="text" x-model="emailSearchQuery"
                                    placeholder="Search by email, name, host..."
                                    class="w-full pl-10 pr-9 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-semibold text-slate-800 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 transition-all shadow-inner">
                                <div
                                    class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </div>
                                <button x-show="emailSearchQuery" @click="emailSearchQuery = ''"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-white">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="3" stroke-linecap="round">
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Bulk Paste Toggle -->
                            <button @click="isEmailPasteOpen = !isEmailPasteOpen"
                                class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-white/5 dark:hover:bg-white/10 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition-all flex items-center gap-2 border border-slate-200 dark:border-white/10 whitespace-nowrap">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5">
                                    <path
                                        d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                </svg>
                                <span x-text="isEmailPasteOpen ? 'Hide Bulk Paste' : 'Bulk Paste'"></span>
                            </button>

                            <!-- Modal Trigger -->
                            <button @click.stop="isEmailModalOpen = true"
                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-lg shadow-indigo-600/25 flex items-center gap-2 transform active:scale-95 whitespace-nowrap">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="3" stroke-linecap="round">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                <span>Add Email</span>
                            </button>
                        </div>
                    </div>

                    <!-- Filter Tabs -->
                    <div class="flex items-center gap-2 mb-6">
                        <button @click="emailFilterType = 'all'"
                            :class="emailFilterType === 'all' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/10'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                            <span>All Emails</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                                :class="emailFilterType === 'all' ? 'bg-white/20' : 'bg-slate-200 dark:bg-white/10'"
                                x-text="((emails && emails.length > 0) ? emails : (assignedEmails || [])).length"></span>
                        </button>
                        <button @click="emailFilterType = 'assigned'"
                            :class="emailFilterType === 'assigned' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/10'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                            <span>Assigned</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                                :class="emailFilterType === 'assigned' ? 'bg-white/20' : 'bg-slate-200 dark:bg-white/10'"
                                x-text="((emails && emails.length > 0) ? emails : assignedEmails).filter(e => e.user || (users && users.some(u => u.email_id == e.id))).length"></span>
                        </button>
                        <button @click="emailFilterType = 'available'"
                            :class="emailFilterType === 'available' ? 'bg-amber-600 text-white shadow-md shadow-amber-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/10'"
                            class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                            <span>Available</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                                :class="emailFilterType === 'available' ? 'bg-white/20' : 'bg-slate-200 dark:bg-white/10'"
                                x-text="((emails && emails.length > 0) ? emails : assignedEmails).filter(e => !e.user && !(users && users.some(u => u.email_id == e.id))).length"></span>
                        </button>
                    </div>

                    <!-- Bulk Paste TSV Box -->
                    <div x-show="isEmailPasteOpen" x-cloak
                        class="mb-6 p-5 rounded-3xl bg-indigo-500/[0.04] dark:bg-white/[0.02] border border-indigo-500/20 space-y-3 animate-fade-in shadow-xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-xl bg-indigo-500/10 text-indigo-500 flex items-center justify-center">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5">
                                        <path
                                            d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                        <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                    </svg>
                                </div>
                                <div>
                                    <h4
                                        class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-white">
                                        Bulk Paste Emails (Tab / Comma / Line Separated)</h4>
                                    <p class="text-[10px] text-slate-500">Columns: <code
                                            class="text-indigo-500 font-mono font-bold">Email Address &nbsp; [Sender Display Name] &nbsp; [Host ID]</code>
                                    </p>
                                </div>
                            </div>
                            <button @click="isEmailPasteOpen = false"
                                class="text-slate-400 hover:text-slate-600 dark:hover:text-white p-1">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        </div>
                        <textarea x-model="emailPasteText" rows="5"
                            placeholder="support@company.com	Customer Support&#10;sales@company.com	Sales Desk"
                            class="w-full p-4 font-mono text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/30 outline-none text-slate-800 dark:text-slate-200 shadow-inner custom-scrollbar"></textarea>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] text-slate-400 font-semibold"
                                x-text="emailPasteText.trim() ? (emailPasteText.trim().split('\n').length + ' lines detected') : 'Paste email lines directly from Excel or spreadsheets'"></span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="emailPasteText = ''"
                                    class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 dark:hover:bg-white/5">Clear</button>
                                <button type="button" @click="importPastedEmails()" :disabled="!emailPasteText.trim()"
                                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 disabled:opacity-40">
                                    <span>Import Emails into Table</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Emails Table with Direct Inline Entry -->
                    <div
                        class="glass rounded-[2rem] shadow-2xl border border-white/10 dark:border-white/5 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 bg-slate-100/50 dark:bg-white/[0.02] border-b border-white/5">
                                        <th class="py-4 px-6 w-16">#</th>
                                        <th class="py-4 px-6">Email Address</th>
                                        <th class="py-4 px-6">SMTP / IMAP Config</th>
                                        <th class="py-4 px-6 w-44">Assigned To</th>
                                        <th class="py-4 px-6 w-24 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5 text-xs font-semibold">
                                    <!-- Direct Inline Entry Row inside Table -->
                                    <tr
                                        class="bg-indigo-500/[0.04] dark:bg-indigo-500/[0.08] border-b-2 border-indigo-500/20">
                                        <td class="py-3 px-6 text-slate-400 font-mono text-center font-bold">New</td>
                                        <!-- Email Address Input -->
                                        <td class="py-3 px-6">
                                            <input type="email" x-model="newEmailRow.email"
                                                placeholder="e.g. mdi2025018@gmail.com"
                                                @keydown.enter="saveInlineEmail()"
                                                class="w-full px-3 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-semibold text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500/30 outline-none shadow-inner">
                                        </td>
                                        <!-- App Password Input -->
                                        <td class="py-3 px-6">
                                            <input type="password" x-model="newEmailRow.password"
                                                placeholder="App Password (optional)" @keydown.enter="saveInlineEmail()"
                                                class="w-full px-3 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-semibold text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500/30 outline-none shadow-inner">
                                        </td>
                                        <!-- Status Indicator -->
                                        <td class="py-3 px-6">
                                            <span
                                                class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Ready
                                                to Save</span>
                                        </td>
                                        <!-- Save / Add Button -->
                                        <td class="py-3 px-6 text-right">
                                            <button type="button" @click="saveInlineEmail()"
                                                :disabled="!newEmailRow.email || isSavingEmail"
                                                :class="(!newEmailRow.email || isSavingEmail) ? 'opacity-40 cursor-not-allowed bg-slate-200 dark:bg-white/10 text-slate-400' : 'bg-indigo-600 hover:bg-indigo-500 text-white shadow-md active:scale-95'"
                                                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center gap-1.5 ml-auto whitespace-nowrap">
                                                <span x-show="!isSavingEmail" class="flex items-center gap-1.5">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="3">
                                                        <line x1="12" y1="5" x2="12" y2="19" />
                                                        <line x1="5" y1="12" x2="19" y2="12" />
                                                    </svg>
                                                    <span>Add</span>
                                                </span>
                                                <span x-show="isSavingEmail" x-cloak
                                                    class="w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Filtered Table Rows -->
                                    <template x-for="(item, index) in filteredEmails" :key="item.id || index">
                                        <tr class="hover:bg-slate-500/5 transition-colors">
                                            <td class="py-4 px-6 text-slate-400 font-mono text-[11px]"
                                                x-text="'#' + (item.id || (index + 1))"></td>
                                            <td class="py-4 px-6 font-bold text-indigo-500 text-sm tracking-tight"
                                                x-text="item.email"></td>
                                            <td class="py-4 px-6 text-xs text-slate-600 dark:text-slate-400">
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 font-mono text-[11px]"
                                                    x-text="(item.smtp_host || (item.mail_host ? item.mail_host.smtp_host : 'smtp.gmail.com')) + ':' + (item.smtp_port || (item.mail_host ? item.mail_host.smtp_port : 587))">
                                                </span>
                                            </td>
                                            <td class="py-4 px-6">
                                                <template x-if="item.user">
                                                    <span
                                                        class="px-2.5 py-1 text-[9px] font-black uppercase tracking-widest bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 rounded-lg shadow-sm"
                                                        x-text="'Assigned: ' + (item.user.name || item.user.username)"></span>
                                                </template>
                                                <template x-if="!item.user">
                                                    <span
                                                        class="px-2.5 py-1 text-[9px] font-black uppercase tracking-widest bg-slate-100 dark:bg-white/5 text-slate-400 border border-slate-200 dark:border-white/10 rounded-lg">Available</span>
                                                </template>
                                            </td>
                                            <td class="py-4 px-6 text-right">
                                                <button type="button" @click="deleteEmail(item.id)"
                                                    class="p-2.5 hover:bg-rose-500/10 rounded-xl text-slate-400 hover:text-rose-500 transition-all inline-flex items-center justify-center ml-auto"
                                                    title="Remove Email Address">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2.5" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path
                                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>

                                    <!-- Empty / No Match State -->
                                    <tr x-show="!filteredEmails || filteredEmails.length === 0">
                                        <td colspan="5" class="py-16 text-center">
                                            <div class="flex flex-col items-center justify-center gap-3">
                                                <div
                                                    class="w-14 h-14 bg-slate-100 dark:bg-white/5 rounded-2xl flex items-center justify-center text-slate-400">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                                        <circle cx="11" cy="11" r="8"></circle>
                                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                                    </svg>
                                                </div>
                                                <p class="text-slate-500 font-semibold text-xs"
                                                    x-text="emailSearchQuery ? ('No email addresses found matching &quot;' + emailSearchQuery + '&quot;.') : 'No email addresses found. Enter an email in the top row of the table above and click &quot;Add&quot; to save it.'">
                                                </p>
                                                <button x-show="emailSearchQuery" @click="emailSearchQuery = ''"
                                                    class="text-indigo-500 text-xs font-bold hover:underline">Clear
                                                    Search Filter</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mail Hosts Directory Page -->
            <div x-show="activeView === 'hosts'" x-cloak
                class="flex-1 flex flex-col bg-white dark:bg-slate-950/20 overflow-hidden">
                <div
                    class="h-full flex flex-col pt-8 px-8 pb-10 overflow-y-auto custom-scrollbar bg-white dark:bg-slate-900/10">
                    <!-- Page Header -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                        <div>
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 flex items-center justify-center text-indigo-500 shadow-sm">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="20" height="8" x="2" y="2" rx="2" ry="2" />
                                        <rect width="20" height="8" x="2" y="14" rx="2" ry="2" />
                                        <line x1="6" x2="6.01" y1="6" y2="6" />
                                        <line x1="6" x2="6.01" y1="18" y2="18" />
                                    </svg>
                                </div>
                                <div>
                                    <h2
                                        class="text-2xl font-black text-slate-900 dark:text-white tracking-tight uppercase">
                                        Mail Host Directory</h2>
                                    <p class="text-xs text-slate-500 font-medium mt-0.5">Inbound (IMAP) & Outbound
                                        (SMTP) mail server host configurations (<span class="font-bold text-indigo-500"
                                            x-text="mailHosts.length"></span> total servers).</p>
                                </div>
                            </div>
                        </div>

                        <!-- Search & Add Actions -->
                        <div class="flex items-center gap-3">
                            <div class="relative w-64 sm:w-80">
                                <input type="text" x-model="hostSearchQuery" @input="hostPage = 1"
                                    placeholder="Search by host, port, protocol..."
                                    class="w-full pl-10 pr-9 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-semibold text-slate-800 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 transition-all shadow-inner">
                                <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    </svg>
                                </div>
                                <button x-show="hostSearchQuery" @click="hostSearchQuery = ''; hostPage = 1"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-white">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="3" stroke-linecap="round">
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Bulk Paste Toggle -->
                            <button @click="isPasteBoxOpen = !isPasteBoxOpen"
                                class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 dark:bg-white/5 dark:hover:bg-white/10 text-slate-700 dark:text-slate-300 rounded-xl text-xs font-bold transition-all flex items-center gap-2 border border-slate-200 dark:border-white/10 whitespace-nowrap">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5">
                                    <path
                                        d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                    <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                </svg>
                                <span x-text="isPasteBoxOpen ? 'Hide Paste Panel' : 'Bulk Paste TSV'"></span>
                            </button>

                            <!-- Add Mail Host Modal Button -->
                            <button @click.stop="openHostModal()"
                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-lg shadow-indigo-600/25 flex items-center gap-2 transform active:scale-95 whitespace-nowrap">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="3" stroke-linecap="round">
                                    <line x1="12" y1="5" x2="12" y2="19" />
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                </svg>
                                <span>Add Mail Host</span>
                            </button>
                        </div>
                    </div>

                    <!-- Filter Tabs & Rows Per Page -->
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                        <div class="flex items-center gap-2">
                            <button @click="hostFilterType = 'all'; hostPage = 1"
                                :class="hostFilterType === 'all' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/10'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                                <span>All Hosts</span>
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                                    :class="hostFilterType === 'all' ? 'bg-white/20' : 'bg-slate-200 dark:bg-white/10'"
                                    x-text="mailHosts.length"></span>
                            </button>
                            <button @click="hostFilterType = 'ssl'; hostPage = 1"
                                :class="hostFilterType === 'ssl' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/10'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                                <span>SSL Secure</span>
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                                    :class="hostFilterType === 'ssl' ? 'bg-white/20' : 'bg-slate-200 dark:bg-white/10'"
                                    x-text="mailHosts.filter(h => (h.imap_encryption || '').toLowerCase() === 'ssl').length"></span>
                            </button>
                            <button @click="hostFilterType = 'notls'; hostPage = 1"
                                :class="hostFilterType === 'notls' ? 'bg-amber-600 text-white shadow-md shadow-amber-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/10'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                                <span>No-TLS</span>
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                                    :class="hostFilterType === 'notls' ? 'bg-white/20' : 'bg-slate-200 dark:bg-white/10'"
                                    x-text="mailHosts.filter(h => (h.imap_encryption || '').toLowerCase() === 'notls').length"></span>
                            </button>
                            <button @click="hostFilterType = 'gmail'; hostPage = 1"
                                :class="hostFilterType === 'gmail' ? 'bg-rose-600 text-white shadow-md shadow-rose-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/10'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                                <span>Gmail</span>
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                                    :class="hostFilterType === 'gmail' ? 'bg-white/20' : 'bg-slate-200 dark:bg-white/10'"
                                    x-text="mailHosts.filter(h => (h.imap_host || '').includes('gmail') || (h.smtp_host || '').includes('gmail')).length"></span>
                            </button>
                            <button @click="hostFilterType = 'mdimembrane'; hostPage = 1"
                                :class="hostFilterType === 'mdimembrane' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-white/10'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5">
                                <span>MDIMembrane</span>
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-mono"
                                    :class="hostFilterType === 'mdimembrane' ? 'bg-white/20' : 'bg-slate-200 dark:bg-white/10'"
                                    x-text="mailHosts.filter(h => (h.imap_host || '').includes('mdimembrane') || (h.smtp_host || '').includes('mdimembrane')).length"></span>
                            </button>
                        </div>

                        <div class="flex items-center gap-2 text-xs text-slate-500 font-semibold">
                            <span>Rows per page:</span>
                            <select x-model.number="hostPageSize" @change="hostPage = 1"
                                class="px-2.5 py-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-lg text-xs font-bold text-slate-700 dark:text-slate-300 outline-none">
                                <option :value="15">15</option>
                                <option :value="25">25</option>
                                <option :value="50">50</option>
                                <option :value="100">100</option>
                                <option :value="-1">All</option>
                            </select>
                        </div>
                    </div>

                    <!-- Bulk Paste TSV Box -->
                    <div x-show="isPasteBoxOpen" x-cloak
                        class="mb-6 p-5 rounded-3xl bg-indigo-500/[0.04] dark:bg-white/[0.02] border border-indigo-500/20 space-y-3 animate-fade-in shadow-xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-8 h-8 rounded-xl bg-indigo-500/10 text-indigo-500 flex items-center justify-center">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5">
                                        <path
                                            d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                        <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
                                    </svg>
                                </div>
                                <div>
                                    <h4
                                        class="text-xs font-black uppercase tracking-wider text-slate-800 dark:text-white">
                                        Bulk Paste Data (Tab / Space Separated)</h4>
                                    <p class="text-[10px] text-slate-500">Columns: <code
                                            class="text-indigo-500 font-mono font-bold">ID &nbsp; IMAP Host &nbsp; Port &nbsp; Security &nbsp; SMTP Host &nbsp; Port</code>
                                    </p>
                                </div>
                            </div>
                            <button @click="isPasteBoxOpen = false"
                                class="text-slate-400 hover:text-slate-600 dark:hover:text-white p-1">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        </div>
                        <textarea x-model="pasteText" rows="6" placeholder="1	mail.mdimembrane.in	993	ssl	mail.mdimembrane.in	465
2	imap.gmail.com	993	notls	smtp.gmail.com	465"
                            class="w-full p-4 font-mono text-xs bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/30 outline-none text-slate-800 dark:text-slate-200 shadow-inner custom-scrollbar"></textarea>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] text-slate-400 font-semibold"
                                x-text="pasteText.trim() ? (pasteText.trim().split('\n').length + ' lines detected') : 'Paste lines directly from Excel or spreadsheets'"></span>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="pasteText = ''"
                                    class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 dark:hover:bg-white/5">Clear</button>
                                <button type="button" @click="importPastedData()" :disabled="!pasteText.trim()"
                                    class="px-5 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-black uppercase tracking-wider shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2 disabled:opacity-40">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5">
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    <span>Import into Table</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Host Table -->
                    <div
                        class="glass rounded-[2rem] shadow-2xl border border-white/10 dark:border-white/5 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 bg-slate-100/50 dark:bg-white/[0.02] border-b border-white/5">
                                        <th class="py-4 px-4 w-20">ID</th>
                                        <th class="py-4 px-4">IMAP Host</th>
                                        <th class="py-4 px-4 w-28">Port</th>
                                        <th class="py-4 px-4 w-28">Security</th>
                                        <th class="py-4 px-4">SMTP Host</th>
                                        <th class="py-4 px-4 w-28">Port</th>
                                        <th class="py-4 px-4 w-24 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5 text-xs font-semibold">
                                    <template x-for="host in paginatedHosts" :key="host.id">
                                        <tr class="hover:bg-slate-500/5 transition-colors">
                                            <!-- ID -->
                                            <td class="py-4 px-4 font-bold text-slate-400">
                                                <span
                                                    class="px-2 py-1 rounded-md bg-slate-100 dark:bg-white/5 font-mono text-[11px]"
                                                    x-text="'#' + host.id"></span>
                                            </td>
                                            <!-- IMAP Host -->
                                            <td class="py-4 px-4">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-2 h-2 rounded-full"
                                                        :class="host.imap_host ? 'bg-indigo-500' : 'bg-slate-400'">
                                                    </div>
                                                    <span class="font-bold text-slate-800 dark:text-slate-200"
                                                        x-text="host.imap_host || '(None)'"></span>
                                                </div>
                                            </td>
                                            <!-- IMAP Port -->
                                            <td class="py-4 px-4">
                                                <span class="px-2.5 py-1 rounded-md text-[11px] font-mono font-bold"
                                                    :class="host.imap_port === 993 ? 'bg-indigo-500/10 text-indigo-500 border border-indigo-500/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400'"
                                                    x-text="host.imap_port"></span>
                                            </td>
                                            <!-- IMAP Encryption / Security -->
                                            <td class="py-4 px-4">
                                                <template x-if="(host.imap_encryption || '').toLowerCase() === 'ssl'">
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-lg bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 shadow-sm">
                                                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2.5">
                                                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                                        </svg>
                                                        ssl
                                                    </span>
                                                </template>
                                                <template x-if="(host.imap_encryption || '').toLowerCase() !== 'ssl'">
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider rounded-lg bg-amber-500/10 text-amber-500 border border-amber-500/20">
                                                        notls
                                                    </span>
                                                </template>
                                            </td>
                                            <!-- SMTP Host -->
                                            <td class="py-4 px-4">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-2 h-2 rounded-full"
                                                        :class="host.smtp_host ? 'bg-blue-500' : 'bg-slate-400'"></div>
                                                    <span class="font-bold text-slate-800 dark:text-slate-200"
                                                        x-text="host.smtp_host || '(None)'"></span>
                                                </div>
                                            </td>
                                            <!-- SMTP Port -->
                                            <td class="py-4 px-4">
                                                <span class="px-2.5 py-1 rounded-md text-[11px] font-mono font-bold"
                                                    :class="host.smtp_port === 465 ? 'bg-blue-500/10 text-blue-500 border border-blue-500/20' : (host.smtp_port === 587 ? 'bg-purple-500/10 text-purple-500 border border-purple-500/20' : 'bg-slate-100 dark:bg-white/5 text-slate-600 dark:text-slate-400')"
                                                    x-text="host.smtp_port"></span>
                                            </td>
                                            <!-- Actions -->
                                            <td class="py-4 px-4 text-right">
                                                <button type="button" @click="deleteHost(host.id)"
                                                    class="p-1.5 rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-500/10 transition-colors"
                                                    title="Delete Host">
                                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path
                                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="mailHosts.length === 0">
                                        <td colspan="7" class="py-16 text-center">
                                            <div class="flex flex-col items-center justify-center gap-3">
                                                <div
                                                    class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-white/5 flex items-center justify-center text-slate-400">
                                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <rect width="20" height="8" x="2" y="2" rx="2" ry="2" />
                                                        <rect width="20" height="8" x="2" y="14" rx="2" ry="2" />
                                                        <line x1="6" x2="6.01" y1="6" y2="6" />
                                                        <line x1="6" x2="6.01" y1="18" y2="18" />
                                                    </svg>
                                                </div>
                                                <p class="text-sm font-bold text-slate-700 dark:text-slate-300">No mail
                                                    hosts in table</p>
                                                <p class="text-xs text-slate-400">Click "Add Mail Host" above, or
                                                    click "Bulk Paste TSV" to import your rows.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr x-show="mailHosts.length > 0 && filteredHosts.length === 0">
                                        <td colspan="7" class="py-16 text-center text-slate-400 font-medium text-sm">
                                            No mail hosts matching your filter or search query.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Footer -->
                        <div x-show="mailHosts.length > 0 && filteredHosts.length > 0 && hostPageSize !== -1"
                            class="px-6 py-4 bg-slate-50/50 dark:bg-white/[0.02] border-t border-slate-200/60 dark:border-white/5 flex items-center justify-between">
                            <div class="text-xs text-slate-500 font-medium">
                                Showing <span class="font-bold text-slate-800 dark:text-white"
                                    x-text="(hostPage - 1) * hostPageSize + 1"></span>
                                to <span class="font-bold text-slate-800 dark:text-white"
                                    x-text="Math.min(hostPage * hostPageSize, filteredHosts.length)"></span>
                                of <span class="font-bold text-slate-800 dark:text-white"
                                    x-text="filteredHosts.length"></span> hosts
                            </div>
                            <div class="flex items-center gap-2">
                                <button @click="prevHostPage()" :disabled="hostPage === 1"
                                    :class="hostPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-200 dark:hover:bg-white/10 active:scale-95'"
                                    class="px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-300 transition-all flex items-center gap-1 shadow-sm">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5">
                                        <polyline points="15 18 9 12 15 6" />
                                    </svg>
                                    <span>Previous</span>
                                </button>
                                <span class="px-3 py-1 text-xs font-bold text-indigo-500 bg-indigo-500/10 rounded-xl"
                                    x-text="'Page ' + hostPage + ' of ' + totalHostPages"></span>
                                <button @click="nextHostPage()" :disabled="hostPage >= totalHostPages"
                                    :class="hostPage >= totalHostPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-200 dark:hover:bg-white/10 active:scale-95'"
                                    class="px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-300 transition-all flex items-center gap-1 shadow-sm">
                                    <span>Next</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5">
                                        <polyline points="9 18 15 12 9 6" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
