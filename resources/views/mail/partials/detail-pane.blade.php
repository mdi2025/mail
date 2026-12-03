        <!-- Detail Pane -->
        <section x-show="selectedMailId" x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-x-12" x-transition:enter-end="opacity-100 translate-x-0"
            class="flex-1 flex flex-col bg-white dark:bg-slate-950/0 relative">
            <template x-if="selectedMail">
                <div class="h-full flex flex-col overflow-hidden">
                    <!-- Toolbar -->
                    <div
                        class="px-8 py-4 border-b border-slate-200 dark:border-white/5 flex items-center justify-between bg-white dark:bg-slate-900/40">
                        <div class="flex items-center gap-4">
                            <button @click="selectedMailId = null; isFocusMode = false"
                                class="p-2 -ml-2 hover:bg-slate-100 dark:hover:bg-white/5 rounded-xl text-slate-500 hover:text-indigo-500 transition-all flex items-center gap-2 group">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="group-hover:-translate-x-1 transition-transform">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                                <span class="text-xs font-bold uppercase tracking-widest">Back</span>
                            </button>
                            <div class="w-px h-6 bg-slate-200 dark:bg-white/10 mx-2"></div>
                            <div class="flex items-center gap-1.5">
                                <button
                                    class="p-2.5 hover:bg-slate-200/50 dark:hover:bg-white/5 rounded-xl text-slate-400 hover:text-slate-900 dark:hover:text-white transition-all"
                                    title="Archive">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                        <polyline points="9 22 9 12 15 12 15 22" />
                                    </svg>
                                </button>
                                <button
                                    class="p-2.5 hover:bg-rose-500/10 rounded-xl text-slate-400 hover:text-rose-400 transition-all"
                                    title="Delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M3 6h18" />
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                        <line x1="10" x2="10" y1="11" y2="17" />
                                        <line x1="14" x2="14" y1="11" y2="17" />
                                    </svg>
                                </button>
                                <div class="w-px h-6 bg-white/5 mx-2"></div>
                                <button
                                    class="p-2.5 hover:bg-slate-200/50 dark:hover:bg-white/5 rounded-xl text-slate-400 hover:text-slate-900 dark:hover:text-white transition-all"
                                    title="Mark Unread">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <rect width="20" height="16" x="2" y="4" rx="2" />
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button @click="isFocusMode = !isFocusMode"
                                class="p-2.5 hover:bg-indigo-500/10 rounded-xl transition-all"
                                :class="isFocusMode ? 'text-indigo-400 bg-indigo-500/10' : 'text-slate-400'"
                                title="Focus Mode">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M15 3h6v6" />
                                    <path d="M9 21H3v-6" />
                                    <path d="M21 3l-7 7" />
                                    <path d="M3 21l7-7" />
                                </svg>
                            </button>
                            <button @click="replyToMail(selectedMail)"
                                class="flex items-center gap-2 px-5 py-2.5 bg-indigo-600/10 hover:bg-indigo-600/20 text-indigo-400 rounded-xl transition-all font-bold text-xs uppercase tracking-widest active:scale-95"
                                title="Reply to Message">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <polyline points="9 17 4 12 9 7" />
                                    <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                                </svg>
                                Reply
                            </button>
                            <button
                                class="p-2.5 hover:bg-slate-200/50 dark:hover:bg-white/5 rounded-xl text-slate-400 hover:text-slate-900 dark:hover:text-white transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="1" />
                                    <circle cx="19" cy="12" r="1" />
                                    <circle cx="5" cy="12" r="1" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Mail Content -->
                    <div class="flex-1 overflow-y-auto p-6 md:p-10 custom-scrollbar"
                        x-effect="if(selectedMailId) $el.scrollTop = 0">
                        <div class="max-w-4xl mx-auto space-y-8 w-full min-w-0">
                            <!-- Thread Subject Header -->
                            <div
                                class="flex items-start justify-between pb-6 border-b border-slate-200 dark:border-white/10 gap-4">
                                <div class="flex items-center gap-4 flex-1 min-w-0 flex-wrap sm:flex-nowrap">
                                    <h2 class="text-2xl md:text-3xl font-outfit font-bold text-slate-900 dark:text-white tracking-tight leading-tight break-words [word-break:break-word] min-w-0"
                                        x-text="selectedMail.subject"></h2>
                                    <span x-show="getThreadMails(selectedMail).length > 1"
                                        class="px-3.5 py-1 bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-300 rounded-full text-xs font-black border border-indigo-500/20 flex-shrink-0"
                                        x-text="getThreadMails(selectedMail).length + ' messages in thread'"></span>
                                </div>
                                <button @click="selectedMail.isFavorite = !selectedMail.isFavorite"
                                    class="ml-4 p-3 rounded-2xl transition-all border border-slate-200 dark:border-white/5"
                                    :class="selectedMail.isFavorite ? 'bg-amber-500/10 text-amber-500 border-amber-500/20' : 'bg-slate-100/50 dark:bg-white/5 text-slate-500 hover:text-slate-900 dark:hover:text-white'">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                        :fill="selectedMail.isFavorite ? 'currentColor' : 'none'" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                    </svg>
                                </button>
                            </div>

                            <!-- AI Thread Overview Card -->
                            <div x-show="threadAiSummary || threadAiLoading || threadAiError" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="rounded-3xl border border-indigo-500/20 bg-gradient-to-br from-indigo-500/[0.06] via-purple-500/[0.04] to-transparent p-6 shadow-sm">
                                <div class="flex items-center justify-between gap-4 mb-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 3l1.912 5.813a2 2 0 0 0 1.275 1.275L21 12l-5.813 1.912a2 2 0 0 0-1.275 1.275L12 21l-1.912-5.813a2 2 0 0 0-1.275-1.275L3 12l5.813-1.912a2 2 0 0 0 1.275-1.275L12 3Z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="text-xs font-black uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Ollama AI Thread Overview</h4>
                                            <p class="text-[10px] text-slate-500 font-medium" x-text="threadAiSummary?.model ? 'Model: ' + threadAiSummary.model : 'Analyzing conversation...'"></p>
                                        </div>
                                    </div>
                                    <button @click="threadAiSummary = null; threadAiError = null" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-white hover:bg-white/10 transition-all" title="Dismiss">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </button>
                                </div>

                                <div x-show="threadAiLoading" class="flex items-center gap-3 py-3 text-xs text-slate-500 dark:text-slate-400 font-medium">
                                    <div class="w-4 h-4 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
                                    <span>Generating overview with local Ollama model...</span>
                                </div>

                                <div x-show="threadAiError && !threadAiLoading" class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/20 text-xs text-rose-500 font-medium" x-text="threadAiError"></div>

                                <div x-show="threadAiSummary && !threadAiLoading" class="space-y-4">
                                    <p class="text-sm text-slate-800 dark:text-slate-200 leading-relaxed font-medium" x-text="threadAiSummary?.summary"></p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4" x-show="(threadAiSummary?.key_points?.length || 0) > 0 || (threadAiSummary?.action_items?.length || 0) > 0">
                                        <div x-show="(threadAiSummary?.key_points?.length || 0) > 0" class="bg-white/60 dark:bg-slate-900/50 rounded-2xl p-4 border border-slate-200/60 dark:border-white/5">
                                            <div class="text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2">Key Points</div>
                                            <ul class="space-y-1.5 text-xs text-slate-700 dark:text-slate-300">
                                                <template x-for="(pt, i) in (threadAiSummary?.key_points || [])" :key="i">
                                                    <li class="flex items-start gap-2">
                                                        <span class="text-indigo-500 font-bold mt-0.5">•</span>
                                                        <span x-text="pt"></span>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>

                                        <div x-show="(threadAiSummary?.action_items?.length || 0) > 0" class="bg-white/60 dark:bg-slate-900/50 rounded-2xl p-4 border border-slate-200/60 dark:border-white/5">
                                            <div class="text-[10px] font-black uppercase tracking-widest text-amber-500 mb-2">Action Items</div>
                                            <ul class="space-y-1.5 text-xs text-slate-700 dark:text-slate-300">
                                                <template x-for="(act, i) in (threadAiSummary?.action_items || [])" :key="i">
                                                    <li class="flex items-start gap-2">
                                                        <span class="text-amber-500 font-bold mt-0.5">→</span>
                                                        <span x-text="act"></span>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                    </div>

                                    <div x-show="threadAiSummary?.suggested_reply" class="bg-white/70 dark:bg-slate-900/60 rounded-2xl p-4 border border-indigo-500/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="text-[10px] font-black uppercase tracking-widest text-indigo-500 mb-1">Suggested Reply</div>
                                            <p class="text-xs text-slate-600 dark:text-slate-300 italic line-clamp-2" x-text="threadAiSummary?.suggested_reply"></p>
                                        </div>
                                        <button @click="applySuggestedReply(threadAiSummary?.suggested_reply)"
                                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-[10px] font-black uppercase tracking-widest whitespace-nowrap transition-all shadow-sm flex-shrink-0">
                                            Use Reply
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- SINGLE MESSAGE VIEW (When thread count is 1) -->
                            <template x-if="getThreadMails(selectedMail).length <= 1">
                                <div
                                    class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-white/10 rounded-3xl p-6 md:p-8 shadow-sm overflow-hidden min-w-0">
                                    <!-- Sender Details Header -->
                                    <div
                                        class="flex items-center gap-4 mb-6 pb-6 border-b border-slate-100 dark:border-white/5">
                                        <div
                                            class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-md shadow-indigo-500/20 flex-shrink-0">
                                            <span
                                                x-text="(selectedMail.sender_name || selectedMail.sender || 'U').charAt(0).toUpperCase()"></span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between gap-2 mb-1">
                                                <div class="flex items-center gap-2 truncate">
                                                    <span
                                                        class="font-bold text-slate-900 dark:text-white text-base truncate"
                                                        x-text="selectedMail.sender_name || selectedMail.sender"></span>
                                                    <span class="text-xs text-slate-400 font-medium truncate"
                                                        x-text="'<' + (selectedMail.sender_email || selectedMail.sender) + '>'"></span>
                                                </div>
                                                <span class="text-xs text-slate-500 font-semibold whitespace-nowrap"
                                                    x-text="selectedMail.fullDate"></span>
                                            </div>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                to <span class="text-indigo-600 dark:text-indigo-400 font-medium"
                                                    x-text="selectedMail.folder === 'sent' ? (selectedMail.receiver_name || selectedMail.receiver) : 'me'"></span>
                                                <span class="opacity-60"
                                                    x-text="selectedMail.folder === 'sent' ? '<' + selectedMail.receiver_email + '>' : ''"></span>
                                            </p>
                                        </div>
                                        <button @click="replyToMail(selectedMail)"
                                            class="px-4 py-2 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-xl transition-all font-bold text-xs flex items-center gap-1.5 border border-indigo-200 dark:border-indigo-800/40"
                                            title="Reply to message">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="9 17 4 12 9 7" />
                                                <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                                            </svg>
                                            <span>Reply</span>
                                        </button>
                                    </div>

                                    <!-- Email Content Body -->
                                    <div
                                        class="w-full text-slate-800 dark:text-slate-200 leading-relaxed mb-6 overflow-hidden min-w-0">
                                        <div class="w-full max-w-full border border-slate-100 dark:border-white/5 rounded-2xl bg-white dark:bg-slate-950/40 p-6 shadow-inner min-h-[160px] overflow-hidden min-w-0"
                                            x-init="
                                                 const shadow = $el.attachShadow({ mode: 'open' });
                                                 const renderHTML = (val) => {
                                                     if (!val) return;
                                                     const clean = DOMPurify.sanitize(val, { ADD_ATTR: ['target', 'style', 'class', 'src', 'href'] });
                                                     const isDark = document.documentElement.classList.contains('dark');
                                                     const colorCss = isDark ? 'color: #cbd5e1; font-family: Inter, system-ui, sans-serif; line-height: 1.6;' : 'color: #1e293b; font-family: Inter, system-ui, sans-serif; line-height: 1.6;';
                                                     shadow.innerHTML = `<style>* { box-sizing: border-box !important; max-width: 100% !important; } html, body { margin: 0; padding: 2px; width: 100% !important; max-width: 100% !important; overflow-x: hidden !important; word-break: break-word; overflow-wrap: anywhere; ${colorCss} } img, svg, video, iframe, embed, object { max-width: 100% !important; height: auto !important; object-fit: contain; border-radius: 8px; } table { width: 100% !important; max-width: 100% !important; height: auto !important; table-layout: auto !important; } tr, td, th { max-width: 100% !important; word-break: break-word; overflow-wrap: anywhere; } pre, code { max-width: 100% !important; white-space: pre-wrap !important; word-break: break-word; } a { color: #6366f1; word-break: break-all; }</style><body>${clean}</body>`;
                                                 };
                                                 $watch('selectedMail.body', renderHTML);
                                                 renderHTML(selectedMail.body);
                                             ">
                                        </div>
                                    </div>

                                    <!-- Attachments -->
                                    <div x-show="selectedMail.attachments && selectedMail.attachments.length > 0"
                                        class="pt-6 border-t border-slate-100 dark:border-white/5">
                                        <div class="flex items-center gap-2 mb-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                                stroke-linecap="round" stroke-linejoin="round" class="text-indigo-500">
                                                <path
                                                    d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.51a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                            </svg>
                                            <span
                                                class="text-[11px] font-black text-slate-500 uppercase tracking-wider">Attachments
                                                (<span x-text="selectedMail.attachments.length"></span>)</span>
                                        </div>
                                        <div class="flex flex-wrap gap-3">
                                            <template x-for="(att, idx) in selectedMail.attachments" :key="idx">
                                                <a :href="att.url" target="_blank" download
                                                    class="flex items-center gap-3 p-3 bg-slate-100/80 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl cursor-pointer hover:bg-indigo-500/10 hover:border-indigo-500/30 transition-all no-underline">
                                                    <div
                                                        class="w-8 h-8 bg-indigo-500/20 rounded-lg flex items-center justify-center text-indigo-500 dark:text-indigo-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                                            <polyline points="14 2 14 8 20 8" />
                                                        </svg>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="text-xs font-bold text-slate-900 dark:text-white truncate max-w-[180px]"
                                                            x-text="att.name"></p>
                                                        <p class="text-[10px] text-slate-500 font-semibold"
                                                            x-text="formatFileSize(att.size)"></p>
                                                    </div>
                                                </a>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- MULTI-MESSAGE CONVERSATION THREAD STACK (When thread count > 1) -->
                            <template x-if="getThreadMails(selectedMail).length > 1">
                                <div class="relative space-y-6">
                                    <template x-for="(threadMail, index) in getThreadMails(selectedMail)"
                                        :key="threadMail.id">
                                        <div
                                            class="relative pl-6 md:pl-8 border-l-2 border-indigo-500/20 dark:border-indigo-500/30 group">
                                            <!-- Thread Node Indicator -->
                                            <div
                                                class="absolute -left-[9px] top-6 w-4 h-4 rounded-full border-2 border-indigo-500 bg-white dark:bg-slate-900 shadow">
                                            </div>

                                            <div
                                                class="bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-white/10 rounded-3xl p-6 shadow-sm hover:shadow-md transition-shadow overflow-hidden min-w-0">
                                                <!-- Replying to Indicator Badge -->
                                                <div x-show="threadMail.parent_mail || threadMail.parent_id"
                                                    class="mb-4">
                                                    <div
                                                        class="inline-flex items-center gap-2 px-3 py-1.5 bg-indigo-50 dark:bg-indigo-950/50 border border-indigo-200 dark:border-indigo-800/50 rounded-xl text-xs font-semibold text-indigo-700 dark:text-indigo-300">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2.5" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <polyline points="9 17 4 12 9 7" />
                                                            <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                                                        </svg>
                                                        <span>Replying to <span
                                                                class="font-bold underline decoration-indigo-400/50"
                                                                x-text="threadMail.parent_mail ? threadMail.parent_mail.sender_name : 'previous message'"></span></span>
                                                    </div>
                                                </div>

                                                <!-- Sender Avatar & Details -->
                                                <div
                                                    class="flex items-center gap-4 mb-6 pb-4 border-b border-slate-100 dark:border-white/5">
                                                    <div
                                                        class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-md shadow-indigo-500/20 flex-shrink-0">
                                                        <span
                                                            x-text="(threadMail.sender_name || threadMail.sender || 'U').charAt(0).toUpperCase()"></span>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex items-center justify-between gap-2 mb-1">
                                                            <div class="flex items-center gap-2 truncate">
                                                                <span
                                                                    class="font-bold text-slate-900 dark:text-white text-base truncate"
                                                                    x-text="threadMail.sender_name || threadMail.sender"></span>
                                                                <span
                                                                    class="text-xs text-slate-400 font-medium truncate"
                                                                    x-text="'<' + (threadMail.sender_email || threadMail.sender) + '>'"></span>
                                                            </div>
                                                            <span
                                                                class="text-xs text-slate-500 font-semibold whitespace-nowrap"
                                                                x-text="threadMail.fullDate"></span>
                                                        </div>
                                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                                            to <span
                                                                class="text-indigo-600 dark:text-indigo-400 font-medium"
                                                                x-text="threadMail.folder === 'sent' ? (threadMail.receiver_name || threadMail.receiver) : 'me'"></span>
                                                            <span class="opacity-60"
                                                                x-text="threadMail.folder === 'sent' ? '<' + threadMail.receiver_email + '>' : ''"></span>
                                                        </p>
                                                    </div>
                                                    <button @click="replyToMail(threadMail)"
                                                        class="px-3 py-1.5 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-xl transition-all font-bold text-xs flex items-center gap-1.5 border border-indigo-200 dark:border-indigo-800/40"
                                                        title="Reply to this message">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2.5" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <polyline points="9 17 4 12 9 7" />
                                                            <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                                                        </svg>
                                                        <span>Reply</span>
                                                    </button>
                                                </div>

                                                <!-- Email Content Body -->
                                                <div
                                                    class="w-full text-slate-800 dark:text-slate-200 leading-relaxed mb-4 overflow-hidden min-w-0">
                                                    <div class="w-full max-w-full border border-slate-100 dark:border-white/5 rounded-2xl bg-white dark:bg-slate-950/40 p-5 shadow-inner min-h-[140px] overflow-hidden min-w-0"
                                                        x-init="
                                                             const shadow = $el.attachShadow({ mode: 'open' });
                                                             const renderHTML = (val) => {
                                                                 if (!val) return;
                                                                 const clean = DOMPurify.sanitize(val, { ADD_ATTR: ['target', 'style', 'class', 'src', 'href'] });
                                                                 const isDark = document.documentElement.classList.contains('dark');
                                                                 const colorCss = isDark ? 'color: #cbd5e1; font-family: Inter, system-ui, sans-serif; line-height: 1.6;' : 'color: #1e293b; font-family: Inter, system-ui, sans-serif; line-height: 1.6;';
                                                                 shadow.innerHTML = `<style>* { box-sizing: border-box !important; max-width: 100% !important; } html, body { margin: 0; padding: 2px; width: 100% !important; max-width: 100% !important; overflow-x: hidden !important; word-break: break-word; overflow-wrap: anywhere; ${colorCss} } img, svg, video, iframe, embed, object { max-width: 100% !important; height: auto !important; object-fit: contain; border-radius: 8px; } table { width: 100% !important; max-width: 100% !important; height: auto !important; table-layout: auto !important; } tr, td, th { max-width: 100% !important; word-break: break-word; overflow-wrap: anywhere; } pre, code { max-width: 100% !important; white-space: pre-wrap !important; word-break: break-word; } a { color: #6366f1; word-break: break-all; }</style><body>${clean}</body>`;
                                                             };
                                                             $watch('threadMail.body', renderHTML);
                                                             renderHTML(threadMail.body);
                                                         ">
                                                    </div>
                                                </div>

                                                <!-- Attachments -->
                                                <div x-show="threadMail.attachments && threadMail.attachments.length > 0"
                                                    class="pt-4 border-t border-slate-100 dark:border-white/5">
                                                    <div class="flex items-center gap-2 mb-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2.5" stroke-linecap="round"
                                                            stroke-linejoin="round" class="text-indigo-500">
                                                            <path
                                                                d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.51a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                                        </svg>
                                                        <span
                                                            class="text-[11px] font-black text-slate-500 uppercase tracking-wider">Attachments
                                                            (<span
                                                                x-text="threadMail.attachments.length"></span>)</span>
                                                    </div>
                                                    <div class="flex flex-wrap gap-3">
                                                        <template x-for="(att, idx) in threadMail.attachments"
                                                            :key="idx">
                                                            <a :href="att.url" target="_blank" download
                                                                class="flex items-center gap-3 p-3 bg-slate-100/80 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl cursor-pointer hover:bg-indigo-500/10 hover:border-indigo-500/30 transition-all no-underline">
                                                                <div
                                                                    class="w-8 h-8 bg-indigo-500/20 rounded-lg flex items-center justify-center text-indigo-500 dark:text-indigo-400">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                        height="16" viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round">
                                                                        <path
                                                                            d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                                                        <polyline points="14 2 14 8 20 8" />
                                                                    </svg>
                                                                </div>
                                                                <div class="min-w-0">
                                                                    <p class="text-xs font-bold text-slate-900 dark:text-white truncate max-w-[180px]"
                                                                        x-text="att.name"></p>
                                                                    <p class="text-[10px] text-slate-500 font-semibold"
                                                                        x-text="formatFileSize(att.size)"></p>
                                                                </div>
                                                            </a>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <!-- Thread Bottom Quick Reply Container -->
                            <div id="quickReplyContainer"
                                class="mt-8 p-6 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-3xl shadow-sm">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-xl bg-indigo-600/10 text-indigo-500 flex items-center justify-center font-bold text-xs">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="9 17 4 12 9 7" />
                                                <path d="M20 18v-2a4 4 0 0 0-4-4H4" />
                                            </svg>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-slate-900 dark:text-white">Reply to
                                                Thread</span>
                                            <template x-if="replyParentMail">
                                                <span
                                                    class="text-xs font-semibold text-indigo-500 bg-indigo-500/10 px-2 py-0.5 rounded-lg"
                                                    x-text="'to ' + (replyParentMail.sender_name || replyParentMail.sender)"></span>
                                            </template>
                                        </div>
                                    </div>
                                    <button
                                        @click="replyToMail(replyParentMail || getThreadMails(selectedMail).slice(-1)[0] || selectedMail)"
                                        class="text-xs font-semibold text-indigo-500 hover:underline flex items-center gap-1">
                                        <span>Full Editor</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="13" x2="18" y2="6" />
                                            <line x1="18" y1="6" x2="11" y2="6" />
                                            <line x1="18" y1="6" x2="6" y2="18" />
                                        </svg>
                                    </button>
                                </div>
                                <textarea x-ref="quickReplyInput" rows="3"
                                    placeholder="Type your reply to this conversation..."
                                    class="w-full p-4 bg-white dark:bg-slate-950/60 border border-slate-200 dark:border-white/10 rounded-2xl text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:outline-none resize-none transition-all mb-4"></textarea>
                                <div class="flex items-center justify-end gap-3">
                                    <button
                                        @click="sendMail(true, replyParentMail || getThreadMails(selectedMail).slice(-1)[0] || selectedMail)"
                                        :disabled="isSendingMail"
                                        class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50 text-white rounded-xl font-bold text-xs uppercase tracking-wider transition-all flex items-center gap-2 shadow-lg shadow-indigo-500/25 active:scale-95">
                                        <span x-text="isSendingMail ? 'Sending...' : 'Send Reply'"></span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="22" y1="2" x2="11" y2="13" />
                                            <polygon points="22 2 15 22 11 13 2 9 22 2" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <template x-if="!selectedMail">
                <div
                    class="h-full flex flex-col items-center justify-center text-center p-12 bg-white dark:bg-slate-950/20">
                    <div
                        class="w-32 h-32 bg-indigo-500/5 rounded-full flex items-center justify-center mb-8 border border-white/5 relative overflow-hidden group">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 to-transparent translate-y-full group-hover:translate-y-0 transition-transform duration-700">
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                            class="text-slate-700 relative z-10 animate-pulse">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-outfit font-bold text-slate-500 mb-3 tracking-tight italic uppercase">
                        Select a Conversation</h2>
                    <p class="text-slate-600 max-w-sm text-sm leading-relaxed">Choose a message from your <span
                            class="text-indigo-400/60 underline decoration-indigo-500/30 font-bold"
                            x-text="activeFolder"></span> folder to begin your flow.</p>
                </div>
            </template>
        </section>
