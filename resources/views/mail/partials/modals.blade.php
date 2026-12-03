        <!-- User Management Modal (Unified for Create & Edit) -->
        <div x-show="isUserModalOpen" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-slate-900/60 backdrop-blur-md overflow-hidden">

            <div @click.away="isUserModalOpen = false"
                class="w-full max-w-lg max-h-[calc(100vh-2rem)] bg-white dark:bg-slate-900 rounded-[2.5rem] overflow-hidden shadow-2xl border border-slate-200 dark:border-white/10 animate-slide-up flex flex-col my-auto">

                <div
                    class="px-8 py-5 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/5 flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-500 flex-shrink-0">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5c-1.1 0-2 .9-2 2v2" />
                                <circle cx="8.5" cy="7" r="4" />
                                <line x1="20" y1="8" x2="20" y2="14" />
                                <line x1="23" y1="11" x2="17" y2="11" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight uppercase"
                                x-text="userModalMode === 'create' ? 'Create New Member' : 'Edit Member Details'"></h3>
                            <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest"
                                x-text="userModalMode === 'create' ? 'Add a new member to your workspace' : 'Update existing member information'">
                            </p>
                        </div>
                    </div>
                    <button @click="isUserModalOpen = false"
                        class="p-2 hover:bg-white/10 rounded-xl text-slate-400 transition-all">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="3" stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <div class="px-8 py-6 overflow-y-auto custom-scrollbar flex-1">
                    <!-- Create Form -->
                    <form x-show="userModalMode === 'create'" method="POST" action="{{ route('users.store') }}"
                        class="space-y-4">
                        @csrf
                        <input type="hidden" name="redirect_to" value="/">

                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Full
                                    Name</label>
                                <input type="text" name="name" required autocomplete="new-password"
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="Johnathan Doe">
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Username</label>
                                <input type="text" name="username" required autocomplete="off"
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="johnathan">
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Connected
                                    Email (email_id)</label>
                                <select name="email_id"
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner">
                                    <option value="">-- No Email Assigned --</option>
                                    <template x-for="em in (emails || [])" :key="em.id">
                                        <option :value="em.id" x-text="'#' + em.id + ' ' + em.email"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Password</label>
                                <input type="password" name="password" required autocomplete="new-password"
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="••••••••">
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Confirm
                                    Password</label>
                                <input type="password" name="password_confirmation" required autocomplete="new-password"
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="••••••••">
                            </div>
                        </div>

                        <div class="pt-4 flex items-center gap-3">
                            <button type="button" @click="isUserModalOpen = false"
                                class="flex-1 py-3.5 bg-white/5 hover:bg-white/10 text-slate-500 dark:text-slate-400 font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all border border-slate-200 dark:border-white/5">Cancel</button>
                            <button type="submit"
                                class="flex-[2] py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">Register
                                Member</button>
                        </div>
                    </form>

                    <!-- Edit Form -->
                    <template x-if="userModalMode === 'edit'">
                        <form method="POST" :action="`{{ url('users') }}/${editingUser.id}`" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="redirect_to" value="/">

                            <div class="space-y-4">
                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Full
                                        Name</label>
                                    <input type="text" name="name" x-model="editingUser.name" required
                                        autocomplete="new-password"
                                        class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner">
                                </div>

                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Username</label>
                                    <input type="text" name="username" x-model="editingUser.username" required
                                        autocomplete="off"
                                        class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner">
                                </div>

                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Connected
                                        Email (email_id)</label>
                                    <select name="email_id" x-model="editingUser.email_id"
                                        class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner">
                                        <option value="">-- No Email Assigned --</option>
                                        <template x-for="em in (emails || [])" :key="em.id">
                                            <option :value="em.id" x-text="'#' + em.id + ' ' + em.email"></option>
                                        </template>
                                    </select>
                                </div>

                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">New
                                        Password (Optional)</label>
                                    <input type="password" name="password" autocomplete="new-password"
                                        class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                        placeholder="••••••••">
                                </div>
                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Confirm
                                        New Password</label>
                                    <input type="password" name="password_confirmation" autocomplete="new-password"
                                        class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                        placeholder="••••••••">
                                </div>
                            </div>

                            <div class="pt-4 flex items-center gap-3">
                                <button type="button" @click="isUserModalOpen = false"
                                    class="flex-1 py-3.5 bg-white/5 hover:bg-white/10 text-slate-500 dark:text-slate-400 font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all border border-slate-200 dark:border-white/5">Cancel</button>
                                <button type="submit"
                                    class="flex-[2] py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">Update
                                    Information</button>
                            </div>
                        </form>
                    </template>
                </div>
            </div>
        </div>

        <!-- Template Management Modal (Unified for Create & Edit) -->
        <div x-show="isTemplateModalOpen" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-slate-900/60 backdrop-blur-md overflow-hidden">

            <div @click.away="isTemplateModalOpen = false"
                class="w-full max-w-lg max-h-[calc(100vh-2rem)] bg-white dark:bg-slate-900 rounded-[2.5rem] overflow-hidden shadow-2xl border border-slate-200 dark:border-white/10 animate-slide-up flex flex-col my-auto">

                <div
                    class="px-8 py-5 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/5 flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-500 flex-shrink-0">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                                <polyline points="10 9 9 9 8 9" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight uppercase"
                                x-text="templateModalMode === 'create' ? 'Create Email Template' : 'Edit Email Template'">
                            </h3>
                            <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest"
                                x-text="templateModalMode === 'create' ? 'Design a reusable template for quick dispatch' : 'Update existing template details'">
                            </p>
                        </div>
                    </div>
                    <button @click="isTemplateModalOpen = false"
                        class="p-2 hover:bg-white/10 rounded-xl text-slate-400 transition-all">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="3" stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <div class="px-8 py-6 overflow-y-auto custom-scrollbar flex-1">
                    <!-- Create Form -->
                    <form x-show="templateModalMode === 'create'" method="POST" action="{{ route('templates.store') }}"
                        class="space-y-4">
                        @csrf
                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Template
                                    Title</label>
                                <input type="text" name="title" required
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="e.g. Welcome Message">
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Default
                                    Subject</label>
                                <input type="text" name="subject" required
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="e.g. Welcome to Our Service">
                            </div>
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Email
                                    Body</label>
                                <textarea name="body" rows="4" required
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-medium text-slate-800 dark:text-white shadow-inner"
                                    placeholder="Hello @{{name}}, Thank you for joining us..."></textarea>
                            </div>
                        </div>

                        <div class="pt-4 flex items-center gap-3">
                            <button type="button" @click="isTemplateModalOpen = false"
                                class="flex-1 py-3.5 bg-white/5 hover:bg-white/10 text-slate-500 dark:text-slate-400 font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all border border-slate-200 dark:border-white/5">Cancel</button>
                            <button type="submit"
                                class="flex-[2] py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">Save
                                Template</button>
                        </div>
                    </form>

                    <!-- Edit Form -->
                    <template x-if="templateModalMode === 'edit'">
                        <form method="POST" :action="`{{ url('templates') }}/${editingTemplate.id}`" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            <div class="space-y-4">
                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Template
                                        Title</label>
                                    <input type="text" name="title" x-model="editingTemplate.title" required
                                        class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner">
                                </div>

                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Default
                                        Subject</label>
                                    <input type="text" name="subject" x-model="editingTemplate.subject" required
                                        class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner">
                                </div>

                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Email
                                        Body</label>
                                    <textarea name="body" x-model="editingTemplate.body" rows="4" required
                                        class="w-full px-5 py-3 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-medium text-slate-800 dark:text-white shadow-inner"></textarea>
                                </div>
                            </div>

                            <div class="pt-4 flex items-center gap-3">
                                <button type="button" @click="isTemplateModalOpen = false"
                                    class="flex-1 py-3.5 bg-white/5 hover:bg-white/10 text-slate-500 dark:text-slate-400 font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all border border-slate-200 dark:border-white/5">Cancel</button>
                                <button type="submit"
                                    class="flex-[2] py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">Update
                                    Template</button>
                            </div>
                        </form>
                    </template>
                </div>
            </div>
        </div>

        <!-- Add Email Modal -->
        <div x-show="isEmailModalOpen" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-slate-900/60 backdrop-blur-md overflow-hidden">

            <div @click.away="isEmailModalOpen = false"
                class="w-full max-w-lg max-h-[calc(100vh-2rem)] bg-white dark:bg-slate-900 rounded-[2.5rem] overflow-hidden shadow-2xl border border-slate-200 dark:border-white/10 animate-slide-up flex flex-col my-auto">

                <div
                    class="px-8 py-5 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/5 flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-500 flex-shrink-0">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight uppercase">Add
                                Email Address</h3>
                            <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest">Assign corporate
                                email address to a workspace member</p>
                        </div>
                    </div>
                    <button @click="isEmailModalOpen = false"
                        class="p-2 hover:bg-white/10 rounded-xl text-slate-400 transition-all">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="3" stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <div class="px-8 py-6 overflow-y-auto custom-scrollbar flex-1">
                    <form method="POST" action="{{ route('assigned-emails.store') }}"
                        @submit.prevent="submitEmailModal($event)" class="space-y-4">
                        @csrf
                        <input type="hidden" name="redirect_to" value="/?view=emails">

                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Email
                                    Address</label>
                                <input type="email" name="email" required
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="support@company.com">
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">App
                                    Password (Optional)</label>
                                <input type="password" name="password"
                                    class="w-full px-5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="e.g. zjhr wzxm wjlp iqwm">
                            </div>
                        </div>

                        <div class="pt-4 flex items-center gap-3">
                            <button type="button" @click="isEmailModalOpen = false"
                                class="flex-1 py-3.5 bg-slate-100 hover:bg-slate-200 dark:bg-white/5 dark:hover:bg-white/10 text-slate-500 dark:text-slate-400 font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all border border-slate-200 dark:border-white/5">Cancel</button>
                            <button type="submit"
                                class="flex-[2] py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">Add
                                Email Address</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Add Mail Host Modal -->
        <div x-show="isHostModalOpen" x-cloak x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 bg-slate-900/60 backdrop-blur-md overflow-hidden">

            <div @click.away="isHostModalOpen = false"
                class="w-full max-w-2xl max-h-[calc(100vh-2rem)] bg-white dark:bg-slate-900 rounded-[2.5rem] overflow-hidden shadow-2xl border border-slate-200 dark:border-white/10 animate-slide-up flex flex-col my-auto">

                <div
                    class="px-8 py-5 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/5 flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-500 flex-shrink-0">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="8" x="2" y="2" rx="2" ry="2" />
                                <rect width="20" height="8" x="2" y="14" rx="2" ry="2" />
                                <line x1="6" x2="6.01" y1="6" y2="6" />
                                <line x1="6" x2="6.01" y1="18" y2="18" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900 dark:text-white tracking-tight uppercase">Add
                                Mail Host</h3>
                            <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest">Standardized SMTP
                                & IMAP/POP3 port configuration</p>
                        </div>
                    </div>
                    <button @click="isHostModalOpen = false"
                        class="p-2 hover:bg-white/10 rounded-xl text-slate-400 transition-all">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="3" stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <div class="px-8 py-6 overflow-y-auto custom-scrollbar flex-1">
                    <form method="POST" action="{{ route('mail-hosts.store') }}" class="space-y-5">
                        @csrf

                        <!-- Quick Provider Presets -->
                        <div
                            class="flex items-center gap-2 p-3 bg-slate-50 dark:bg-white/[0.02] border border-slate-200/60 dark:border-white/5 rounded-2xl">
                            <span
                                class="text-[10px] font-black uppercase tracking-wider text-slate-400 mr-1">Presets:</span>
                            <button type="button" @click="applyHostPreset('gmail')"
                                class="px-3 py-1 rounded-xl text-xs font-bold bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 hover:border-indigo-500 text-slate-700 dark:text-slate-300 transition-all flex items-center gap-1.5 shadow-sm">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                Gmail / Workspace
                            </button>
                            <button type="button" @click="applyHostPreset('office365')"
                                class="px-3 py-1 rounded-xl text-xs font-bold bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 hover:border-indigo-500 text-slate-700 dark:text-slate-300 transition-all flex items-center gap-1.5 shadow-sm">
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                Office 365
                            </button>
                        </div>

                        <!-- Domain / Server Label -->
                        <div class="space-y-1.5">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Domain /
                                Server Label (Optional)</label>
                            <input type="text" name="domain_name" x-model="hostForm.domain_name"
                                class="w-full px-5 py-3 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                placeholder="e.g. mdimembrane.in or mycompany.com">
                        </div>

                        <!-- SMTP Outgoing Configuration Card -->
                        <div class="p-5 rounded-2xl bg-indigo-500/[0.03] border border-indigo-500/10 space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-7 h-7 rounded-lg bg-indigo-500/10 text-indigo-500 flex items-center justify-center">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5">
                                            <line x1="22" y1="2" x2="11" y2="13" />
                                            <polygon points="22 2 15 22 11 13 2 9 22 2" />
                                        </svg>
                                    </div>
                                    <h4
                                        class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white">
                                        Outgoing Server (SMTP)</h4>
                                </div>
                                <span
                                    class="text-[10px] font-bold text-indigo-500 bg-indigo-500/10 px-2 py-0.5 rounded-md">Port
                                    Auto-Selected</span>
                            </div>

                            <div class="space-y-1.5">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">SMTP
                                    Host</label>
                                <input type="text" name="smtp_host" x-model="hostForm.smtp_host" required
                                    class="w-full px-5 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="smtp.gmail.com or mail.mdimembrane.in">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- SMTP Security -->
                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">SMTP
                                        Security</label>
                                    <select name="smtp_security" x-model="hostForm.smtp_security"
                                        @change="onSmtpSecurityChange()"
                                        class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner">
                                        <option value="starttls">STARTTLS (Standard - Port 587)</option>
                                        <option value="ssl">SSL / TLS (Secure - Port 465)</option>
                                        <option value="notls">No TLS / Plain (Port 25)</option>
                                    </select>
                                </div>

                                <!-- SMTP Port Dropdown -->
                                <div class="space-y-1.5">
                                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">
                                        SMTP Port <span class="text-indigo-500"
                                            x-show="!hostForm.allow_custom_ports">(Auto-selected)</span>
                                    </label>
                                    <div x-show="!hostForm.allow_custom_ports">
                                        <select name="smtp_port" :disabled="hostForm.allow_custom_ports"
                                            x-model.number="hostForm.smtp_port" @change="onSmtpPortDropdownChange()"
                                            class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner font-mono">
                                            <option :value="587">587 — STARTTLS (Standard)</option>
                                            <option :value="465">465 — SSL / TLS</option>
                                            <option :value="25">25 — No TLS / Plain</option>
                                        </select>
                                    </div>
                                    <div x-show="hostForm.allow_custom_ports">
                                        <input type="number" name="smtp_port" :disabled="!hostForm.allow_custom_ports"
                                            x-model.number="hostForm.smtp_port" min="1" max="65535"
                                            class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-amber-500/40 rounded-2xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white font-mono shadow-inner"
                                            placeholder="Custom port e.g. 2525">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Incoming Configuration Card -->
                        <div class="p-5 rounded-2xl bg-emerald-500/[0.03] border border-emerald-500/10 space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-7 h-7 rounded-lg bg-emerald-500/10 text-emerald-500 flex items-center justify-center">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.5">
                                            <path
                                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                            <polyline points="22,6 12,13 2,6" />
                                        </svg>
                                    </div>
                                    <h4
                                        class="text-xs font-black uppercase tracking-wider text-slate-900 dark:text-white">
                                        Incoming Server (<span
                                            x-text="hostForm.incoming_protocol.toUpperCase()"></span>)</h4>
                                </div>
                                <div
                                    class="flex items-center bg-slate-200/60 dark:bg-white/10 p-0.5 rounded-lg text-[10px] font-black uppercase">
                                    <button type="button"
                                        @click="hostForm.incoming_protocol = 'imap'; onIncomingProtocolChange()"
                                        :class="hostForm.incoming_protocol === 'imap' ? 'bg-white dark:bg-slate-800 text-emerald-600 shadow-sm' : 'text-slate-500'"
                                        class="px-2.5 py-1 rounded-md transition-all">IMAP</button>
                                    <button type="button"
                                        @click="hostForm.incoming_protocol = 'pop3'; onIncomingProtocolChange()"
                                        :class="hostForm.incoming_protocol === 'pop3' ? 'bg-white dark:bg-slate-800 text-emerald-600 shadow-sm' : 'text-slate-500'"
                                        class="px-2.5 py-1 rounded-md transition-all">POP3</button>
                                </div>
                            </div>
                            <input type="hidden" name="incoming_protocol" :value="hostForm.incoming_protocol">

                            <div class="space-y-1.5">
                                <label
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Incoming
                                    Host</label>
                                <input type="text" name="imap_host" x-model="hostForm.imap_host" required
                                    class="w-full px-5 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner"
                                    placeholder="imap.gmail.com or mail.mdimembrane.in">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Incoming Security -->
                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Incoming
                                        Security</label>
                                    <select name="imap_security" x-model="hostForm.imap_security"
                                        @change="onIncomingSecurityChange()"
                                        class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner">
                                        <option value="ssl">SSL / TLS (Encrypted - Recommended)</option>
                                        <option value="notls">No TLS / Plain (Unencrypted)</option>
                                    </select>
                                </div>

                                <!-- Incoming Port Dropdown -->
                                <div class="space-y-1.5">
                                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">
                                        Incoming Port <span class="text-emerald-500"
                                            x-show="!hostForm.allow_custom_ports">(Auto-selected)</span>
                                    </label>
                                    <div x-show="!hostForm.allow_custom_ports">
                                        <select name="imap_port" x-show="hostForm.incoming_protocol === 'imap'"
                                            :disabled="hostForm.allow_custom_ports || hostForm.incoming_protocol !== 'imap'"
                                            x-model.number="hostForm.imap_port" @change="onIncomingPortDropdownChange()"
                                            class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner font-mono">
                                            <option :value="993">993 — IMAP SSL / TLS (Standard)</option>
                                            <option :value="143">143 — IMAP No TLS / STARTTLS</option>
                                        </select>
                                        <select name="imap_port" x-show="hostForm.incoming_protocol === 'pop3'"
                                            :disabled="hostForm.allow_custom_ports || hostForm.incoming_protocol !== 'pop3'"
                                            x-model.number="hostForm.imap_port" @change="onIncomingPortDropdownChange()"
                                            class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white shadow-inner font-mono">
                                            <option :value="995">995 — POP3 SSL / TLS (Standard)</option>
                                            <option :value="110">110 — POP3 No TLS</option>
                                        </select>
                                    </div>
                                    <div x-show="hostForm.allow_custom_ports">
                                        <input type="number" name="imap_port" :disabled="!hostForm.allow_custom_ports"
                                            x-model.number="hostForm.imap_port" min="1" max="65535"
                                            class="w-full px-4 py-3 bg-white dark:bg-slate-800 border border-amber-500/40 rounded-2xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none transition-all text-xs font-bold text-slate-800 dark:text-white font-mono shadow-inner"
                                            placeholder="Custom port e.g. 9933">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Advanced Settings -->
                        <div class="pt-1">
                            <div
                                class="flex items-center gap-3 p-3.5 rounded-2xl bg-slate-50 dark:bg-white/[0.02] border border-slate-200/60 dark:border-white/5">
                                <input type="checkbox" id="allow_custom_ports_checkbox" name="allow_custom_ports"
                                    value="1" x-model="hostForm.allow_custom_ports"
                                    class="w-4 h-4 text-indigo-600 border-slate-300 dark:border-white/20 rounded focus:ring-indigo-500 bg-white dark:bg-slate-800">
                                <div>
                                    <label for="allow_custom_ports_checkbox"
                                        class="text-xs font-bold text-slate-700 dark:text-slate-300 select-none cursor-pointer">
                                        Advanced: Enable custom port override
                                    </label>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Enable this only if your corporate mail
                                        server uses non-standard firewall or proxy ports.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="pt-2 flex items-center gap-3">
                            <button type="button" @click="isHostModalOpen = false"
                                class="flex-1 py-3.5 bg-slate-100 hover:bg-slate-200 dark:bg-white/5 dark:hover:bg-white/10 text-slate-500 dark:text-slate-400 font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all border border-slate-200 dark:border-white/5">Cancel</button>
                            <button type="submit"
                                class="flex-[2] py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95 flex items-center justify-center gap-2">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.5">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                                <span>Save Mail Host</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
