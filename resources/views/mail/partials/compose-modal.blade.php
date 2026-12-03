        <!-- Compose Modal -->
        <div x-show="isComposeOpen" x-cloak
            x-transition:enter="transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] transform origin-bottom-right"
            x-transition:enter-start="opacity-0 translate-y-12 scale-90"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] transform origin-bottom-right"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-12 scale-90"
            :class="isComposeMaximized ? 'fixed inset-4 rounded-[3rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.5)]' : 'fixed bottom-4 right-4 w-[480px] h-[500px] max-w-[calc(100vw-2rem)] max-h-[calc(100vh-2rem)] rounded-3xl shadow-[0_30px_70px_rgba(0,0,0,0.4)]'"
            class="bg-white dark:bg-slate-900 z-[100] overflow-hidden flex flex-col border border-slate-200 dark:border-white/10">

            <div
                class="px-4 py-2.5 bg-slate-50 dark:bg-slate-900 flex items-center justify-between gap-2 border-b border-slate-200 dark:border-white/10">
                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                    <h3
                        class="text-sm font-outfit font-bold text-slate-900 dark:text-white flex items-center gap-2 pr-2.5 border-r border-slate-300 dark:border-white/10 whitespace-nowrap flex-shrink-0">
                        <div class="w-7 h-7 rounded-lg flex items-center justify-center transition-colors"
                            :class="replyParentId ? 'bg-indigo-600/20 text-indigo-400' : 'bg-indigo-500/20 text-indigo-400'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="9 17 4 12 9 7" x-show="replyParentId" />
                                <path d="M20 18v-2a4 4 0 0 0-4-4H4" x-show="replyParentId" />
                                <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"
                                    x-show="!replyParentId" />
                                <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z" x-show="!replyParentId" />
                            </svg>
                        </div>
                        <span x-text="replyParentId ? 'Reply' : 'New Message'"></span>
                    </h3>

                    <!-- Header Tools -->
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <!-- Template Picker -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" title="Templates"
                                class="px-2 py-1.5 hover:bg-indigo-500/10 rounded-xl text-slate-600 dark:text-slate-400 hover:text-indigo-500 transition-all flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider border border-slate-300/50 dark:border-white/5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                    <line x1="16" y1="13" x2="8" y2="13" />
                                    <line x1="16" y1="17" x2="8" y2="17" />
                                    <polyline points="10 9 9 9 8 9" />
                                </svg>
                                <span :class="isComposeMaximized ? 'inline' : 'hidden'">Templates</span>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak
                                class="absolute top-full left-0 mt-3 w-72 glass rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.4)] border border-white/10 z-[120] overflow-hidden">
                                <div class="p-3 space-y-1">
                                    <template x-for="t in templates" :key="t.id">
                                        <button @click="subject = t.subject; body = t.body; open = false"
                                            class="w-full text-left px-5 py-4 hover:bg-indigo-500/10 rounded-2xl transition-all group">
                                            <div class="text-[11px] font-black text-slate-900 dark:text-white uppercase tracking-wider mb-1"
                                                x-text="t.title"></div>
                                            <div class="text-[10px] text-slate-500 line-clamp-1" x-text="t.subject">
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Label Picker -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" title="Labels"
                                class="px-2 py-1.5 hover:bg-indigo-500/10 rounded-xl text-slate-600 dark:text-slate-400 hover:text-indigo-500 transition-all flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider border border-slate-300/50 dark:border-white/5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z" />
                                    <line x1="7" y1="7" x2="7.01" y2="7" />
                                </svg>
                                <span :class="isComposeMaximized ? 'inline' : 'hidden'">Labels</span>
                                <template x-if="composeLabels.length > 0">
                                    <span
                                        class="bg-indigo-500 text-white w-4 h-4 rounded-full flex items-center justify-center text-[8px]"
                                        x-text="composeLabels.length"></span>
                                </template>
                            </button>
                            <div x-show="open" @click.away="open = false" x-cloak
                                class="absolute top-full left-0 mt-3 w-56 glass rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.4)] border border-white/10 z-[120] overflow-hidden p-3">
                                <div class="space-y-1">
                                    <template x-for="label in labels" :key="label.name">
                                        <button
                                            @click="composeLabels.includes(label.name) ? composeLabels = composeLabels.filter(l => l !== label.name) : composeLabels.push(label.name)"
                                            class="w-full flex items-center justify-between px-4 py-3 hover:bg-white/5 rounded-2xl transition-all group">
                                            <div class="flex items-center gap-3">
                                                <div class="w-2 h-2 rounded-full" :class="label.color"></div>
                                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300"
                                                    x-text="label.name"></span>
                                            </div>
                                            <div x-show="composeLabels.includes(label.name)" class="text-indigo-400">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="4" stroke-linecap="round">
                                                    <polyline points="20 6 9 17 4 12" />
                                                </svg>
                                            </div>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="w-px h-4 bg-slate-300 dark:bg-white/10 mx-1"></div>

                        <button
                            class="p-2 hover:bg-indigo-500/10 rounded-lg text-slate-500 hover:text-indigo-500 transition-all"><svg
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M6 4v16" />
                                <path d="M6 12h12" />
                                <path d="M18 4v16" />
                            </svg></button>
                        <button
                            class="p-2 hover:bg-indigo-500/10 rounded-lg text-slate-500 hover:text-indigo-500 transition-all"><svg
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="19" x2="10" y1="4" y2="4" />
                                <line x1="14" x2="5" y1="20" y2="20" />
                                <line x1="15" x2="9" y1="4" y2="20" />
                            </svg></button>
                    </div>
                </div>

                <div class="flex items-center gap-1 flex-shrink-0">
                    <!-- Resize (Maximize/Minimize) Button -->
                    <button @click="isComposeMaximized = !isComposeMaximized" type="button"
                        class="p-2 hover:bg-indigo-500/10 rounded-xl text-slate-500 hover:text-indigo-500 transition-all"
                        title="Resize Window">
                        <!-- Icon for Maximize (expand diagonal arrows) -->
                        <svg x-show="!isComposeMaximized" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="15 3 21 3 21 9" />
                            <polyline points="9 21 3 21 3 15" />
                            <line x1="21" x2="14" y1="3" y2="10" />
                            <line x1="3" x2="10" y1="21" y2="14" />
                        </svg>
                        <!-- Icon for Minimize (collapse diagonal arrows) -->
                        <svg x-show="isComposeMaximized" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round" x-cloak>
                            <polyline points="4 14 10 14 10 20" />
                            <polyline points="20 10 14 10 14 4" />
                            <line x1="14" x2="21" y1="10" y2="3" />
                            <line x1="10" x2="3" y1="14" y2="21" />
                        </svg>
                    </button>

                    <button @click="closeCompose()" type="button"
                        class="p-2 hover:bg-rose-500/10 rounded-xl text-slate-500 hover:text-rose-500 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div :class="isComposeMaximized ? 'p-8 space-y-6' : 'p-4 space-y-3'"
                class="flex-1 flex flex-col overflow-y-auto custom-scrollbar">
                <div class="space-y-0.5" x-data="{ showCC: false, showBCC: false }">
                    <!-- From: Modern Sender Email Switcher -->
                    <div class="relative flex items-center gap-3 border-b border-slate-200/60 dark:border-white/5 py-1.5 group"
                        x-data="{ showSenderMenu: false }" @click.away="showSenderMenu = false">
                        <span
                            class="text-slate-500 font-black uppercase tracking-widest text-[10px] w-12 group-focus-within:text-indigo-400 transition-colors select-none">From</span>

                        <div class="flex-1 relative min-w-0">
                            <!-- Sender Trigger Pill -->
                            <button type="button" @click="showSenderMenu = !showSenderMenu"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100/80 hover:bg-slate-200/70 dark:bg-white/[0.04] dark:hover:bg-white/[0.08] border border-slate-200/80 dark:border-white/10 hover:border-indigo-400/50 dark:hover:border-indigo-500/50 transition-all text-left group/btn shadow-xs max-w-full">

                                <!-- Email Only -->
                                <span class="text-xs font-bold text-slate-900 dark:text-white truncate"
                                    x-text="currentSender.email"></span>

                                <!-- Chevron Indicator -->
                                <div
                                    class="flex items-center pl-0.5 text-slate-400 group-hover/btn:text-indigo-500 transition-colors flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="transition-transform duration-200"
                                        :class="showSenderMenu ? 'rotate-180 text-indigo-500' : ''">
                                        <polyline points="6 9 12 15 18 9" />
                                    </svg>
                                </div>
                            </button>

                            <!-- Modern Dropdown Menu Popover -->
                            <div x-show="showSenderMenu" x-cloak x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                                class="absolute top-full left-0 mt-2 w-full sm:w-[340px] bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.35)] z-[150] overflow-hidden backdrop-blur-xl">

                                <!-- Search input if 4+ accounts -->
                                <template x-if="senderOptions.length > 3">
                                    <div
                                        class="p-2 border-b border-slate-200/60 dark:border-white/5 bg-slate-50/50 dark:bg-white/[0.01]">
                                        <div class="relative">
                                            <input type="text" x-model="senderSearchQuery"
                                                placeholder="Search emails..."
                                                class="w-full pl-8 pr-3 py-1.5 bg-white dark:bg-slate-800/80 border border-slate-200 dark:border-white/10 rounded-xl text-xs font-medium text-slate-900 dark:text-white placeholder-slate-400 outline-none focus:ring-1 focus:ring-indigo-500">
                                            <svg class="absolute left-2.5 top-2 text-slate-400" width="12" height="12"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.5">
                                                <circle cx="11" cy="11" r="8" />
                                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                            </svg>
                                        </div>
                                    </div>
                                </template>

                                <!-- Identity Options List -->
                                <div class="max-h-60 overflow-y-auto custom-scrollbar p-1.5 space-y-1">
                                    <template x-for="opt in filteredSenderOptions" :key="opt.email">
                                        <button type="button" @click="selectSender(opt); showSenderMenu = false;"
                                            class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition-all text-left group/item"
                                            :class="opt.email.toLowerCase() === currentSender.email.toLowerCase() ? 'bg-indigo-500/10 dark:bg-indigo-500/20 border border-indigo-500/30' : 'hover:bg-slate-100/80 dark:hover:bg-white/5 border border-transparent'">

                                            <span
                                                class="text-xs font-medium text-slate-800 dark:text-slate-200 truncate"
                                                :class="opt.email.toLowerCase() === currentSender.email.toLowerCase() ? 'font-bold text-indigo-600 dark:text-indigo-400' : ''"
                                                x-text="opt.email"></span>

                                            <!-- Active Checkmark Indicator -->
                                            <div class="flex-shrink-0 pl-2">
                                                <div x-show="opt.email.toLowerCase() === currentSender.email.toLowerCase()"
                                                    class="w-5 h-5 rounded-full bg-indigo-600 text-white flex items-center justify-center shadow-xs">
                                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="3.5" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <polyline points="20 6 9 17 4 12" />
                                                    </svg>
                                                </div>
                                                <div x-show="opt.email.toLowerCase() !== currentSender.email.toLowerCase()"
                                                    class="w-5 h-5 rounded-full border border-slate-300 dark:border-white/10 group-hover/item:border-indigo-400/50 transition-colors">
                                                </div>
                                            </div>
                                        </button>
                                    </template>

                                    <!-- Empty search result message -->
                                    <template x-if="filteredSenderOptions.length === 0">
                                        <div class="py-4 text-center text-xs text-slate-400 font-medium">
                                            No matching emails found.
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 border-b border-white/5 py-1.5 group">
                        <span
                            class="text-slate-500 font-black uppercase tracking-widest text-[10px] w-12 group-focus-within:text-indigo-400 transition-colors">To</span>
                        <input type="text" x-model="receiver_email"
                            class="flex-1 bg-transparent border-none outline-none text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 font-semibold text-xs"
                            placeholder="Recipient">
                        <div class="flex items-center gap-2">
                            <button @click="showCC = !showCC"
                                class="text-[9px] font-black uppercase text-slate-500 hover:text-indigo-400 transition-colors px-2 py-0.5 rounded-lg hover:bg-white/5"
                                x-show="!showCC">Cc</button>
                            <button @click="showBCC = !showBCC"
                                class="text-[9px] font-black uppercase text-slate-500 hover:text-indigo-400 transition-colors px-2 py-0.5 rounded-lg hover:bg-white/5"
                                x-show="!showBCC">Bcc</button>
                        </div>
                    </div>

                    <div x-show="showCC" x-cloak x-transition
                        class="flex items-center gap-3 border-b border-white/5 py-1.5 group">
                        <span
                            class="text-slate-500 font-black uppercase tracking-widest text-[10px] w-12 group-focus-within:text-indigo-400 transition-colors">Cc</span>
                        <input type="text"
                            class="flex-1 bg-transparent border-none outline-none text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 font-semibold text-xs"
                            placeholder="Carbon copy">
                    </div>

                    <div x-show="showBCC" x-cloak x-transition
                        class="flex items-center gap-3 border-b border-white/5 py-1.5 group">
                        <span
                            class="text-slate-500 font-black uppercase tracking-widest text-[10px] w-12 group-focus-within:text-indigo-400 transition-colors">Bcc</span>
                        <input type="text"
                            class="flex-1 bg-transparent border-none outline-none text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 font-semibold text-xs"
                            placeholder="Blind carbon copy">
                    </div>

                    <div class="flex items-center gap-3 border-b border-white/5 py-1.5 group">
                        <span
                            class="text-slate-500 font-black uppercase tracking-widest text-[10px] w-12 group-focus-within:text-indigo-400 transition-colors">Subject</span>
                        <input type="text" x-model="subject"
                            class="flex-1 bg-transparent border-none outline-none text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 font-semibold text-xs"
                            placeholder="Subject">
                    </div>
                </div>

                <!-- Replying to Thread Banner Card -->
                <div x-show="replyParentMail || replyParentId" x-cloak x-transition
                    class="p-4 bg-indigo-50/80 dark:bg-indigo-950/40 border border-indigo-200/80 dark:border-indigo-800/40 rounded-2xl flex items-center justify-between gap-4 transition-all shadow-sm">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div
                            class="w-9 h-9 bg-indigo-500/15 text-indigo-600 dark:text-indigo-400 rounded-xl flex items-center justify-center flex-shrink-0 font-bold border border-indigo-500/20">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="9 17 4 12 9 7" />
                                <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <span
                                    class="px-2 py-0.5 bg-indigo-500/20 text-indigo-700 dark:text-indigo-300 rounded-md text-[10px] font-black uppercase tracking-wider">Replying
                                    to Thread</span>
                                <span class="text-xs font-bold text-slate-900 dark:text-white truncate"
                                    x-text="replyParentMail ? (replyParentMail.sender_name || replyParentMail.sender) : ''"></span>
                                <span class="text-[10px] text-slate-400 font-medium truncate"
                                    x-text="replyParentMail ? '<' + (replyParentMail.sender_email || replyParentMail.sender) + '>' : ''"></span>
                            </div>
                            <p class="text-xs text-slate-600 dark:text-slate-300 truncate font-medium"
                                x-text="replyParentMail ? replyParentMail.subject : subject"></p>
                        </div>
                    </div>
                    <button type="button" @click="replyParentId = null; replyParentMail = null"
                        class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-500/10 rounded-xl transition-all flex-shrink-0"
                        title="Detach from thread reply">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <textarea x-model="body"
                    class="flex-1 bg-transparent border-none outline-none text-slate-700 dark:text-slate-300 resize-none pt-2 custom-scrollbar text-xs sm:text-sm leading-relaxed placeholder-slate-400 dark:placeholder-white/[0.08]"
                    placeholder="Start typing your draft..."></textarea>

                <!-- Attached Files Preview Badges -->
                <div x-show="selectedFiles.length > 0"
                    class="px-2 py-3 border-t border-slate-200 dark:border-white/5 flex flex-wrap gap-2">
                    <template x-for="(file, index) in selectedFiles" :key="index">
                        <div
                            class="flex items-center gap-2 px-3 py-1.5 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl text-xs text-slate-700 dark:text-slate-200 font-medium">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-indigo-400">
                                <path
                                    d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.51a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                            </svg>
                            <span x-text="file.name" class="truncate max-w-[150px]"></span>
                            <span x-text="formatFileSize(file.size)"
                                class="text-[10px] text-slate-400 font-semibold"></span>
                            <button @click="removeSelectedFile(index)"
                                class="text-slate-400 hover:text-rose-500 ml-1 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <div :class="isComposeMaximized ? 'px-10 py-8' : 'px-4 py-3'"
                class="bg-slate-50/50 dark:bg-slate-900/40 border-t border-slate-200 dark:border-white/5 flex items-center justify-between">
                <!-- Left Side: Discard -->
                <div>
                    <button @click="closeCompose()"
                        class="text-slate-500 font-black hover:text-rose-500 transition-all text-[11px] uppercase tracking-widest px-6 py-3 rounded-xl hover:bg-rose-500/5">Discard</button>
                </div>

                <!-- Right Side: Attachment & Send Message Buttons -->
                <div class="flex items-center gap-4">
                    <!-- Attach Files Button -->
                    <label
                        class="cursor-pointer p-3 text-slate-500 hover:text-indigo-500 hover:bg-indigo-500/10 rounded-2xl transition-all flex items-center gap-2 text-xs font-bold"
                        title="Attach file">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.51a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                        </svg>
                        <input type="file" multiple @change="handleFileSelect($event)" class="hidden">
                        <span x-show="selectedFiles.length > 0"
                            class="bg-indigo-500 text-white text-[10px] px-2 py-0.5 rounded-full font-bold"
                            x-text="selectedFiles.length"></span>
                    </label>

                    <!-- Send Message Button -->
                    <button @click="sendMail(false)" :disabled="isSendingMail"
                        :class="isComposeMaximized ? 'px-12 py-5' : 'px-8 py-3.5'"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white rounded-3xl font-black shadow-[0_15px_40px_rgba(79,70,229,0.3)] transition-all transform active:scale-95 text-[11px] uppercase tracking-[0.25em] flex items-center justify-center gap-2.5 disabled:opacity-50 disabled:cursor-not-allowed">
                        <template x-if="isSendingMail">
                            <div class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <span>SENDING...</span>
                            </div>
                        </template>
                        <template x-if="!isSendingMail">
                            <span>SEND MESSAGE</span>
                        </template>
                    </button>
                </div>
            </div>
        </div>
