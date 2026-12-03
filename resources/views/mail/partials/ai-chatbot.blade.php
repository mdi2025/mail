        <!-- Floating Bottom-Right AI Chatbot Launcher -->
        <button @click="toggleAiChatbot()"
            class="fixed bottom-6 right-6 z-[115] w-14 h-14 rounded-full bg-gradient-to-br from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white shadow-[0_12px_35px_rgba(79,70,229,0.45)] flex items-center justify-center transition-all duration-300 hover:scale-105 active:scale-95 group"
            :title="isAiPanelOpen ? 'Close AI Chatbot' : 'Chat with AI Assistant'">
            <svg x-show="!isAiPanelOpen" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                class="group-hover:scale-110 transition-transform">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                <path d="M8 10h.01" />
                <path d="M12 10h.01" />
                <path d="M16 10h.01" />
            </svg>
            <svg x-show="isAiPanelOpen" x-cloak xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>

        <!-- Right-Side AI Chatbot Window -->
        <aside x-show="isAiPanelOpen" x-cloak
            x-transition:enter="transition ease-out duration-250 transform origin-bottom-right"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150 transform origin-bottom-right"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 scale-95"
            class="fixed bottom-24 right-6 w-[calc(100%-3rem)] sm:w-[400px] h-[560px] max-h-[calc(100vh-8rem)] z-[120] flex flex-col bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-3xl shadow-[0_25px_60px_rgba(15,23,42,0.35)] overflow-hidden">

            <!-- Chat Header -->
            <div class="px-5 py-4 border-b border-slate-200 dark:border-white/10 flex items-center justify-between bg-gradient-to-r from-indigo-600/10 via-purple-600/10 to-transparent flex-shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/30 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-outfit font-black text-slate-900 dark:text-white tracking-tight uppercase truncate">AI Chatbot</h3>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium truncate">
                            Mail Assist
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-1 flex-shrink-0">
                    <button @click="aiChatHistory = []; aiOverviewData = null; aiError = null"
                        class="px-2.5 py-1.5 hover:bg-slate-100 dark:hover:bg-white/5 text-slate-400 hover:text-slate-700 dark:hover:text-white rounded-xl text-[10px] font-bold uppercase tracking-wider transition-all"
                        title="Clear Chat">Clear</button>
                    <button @click="isAiPanelOpen = false"
                        class="p-2 rounded-xl text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/5 transition-all"
                        title="Close Chatbot">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
            </div>

            <!-- Quick Prompt Chips -->
            <div class="px-4 py-2.5 border-b border-slate-100 dark:border-white/5 flex items-center gap-2 overflow-x-auto custom-scrollbar flex-shrink-0 bg-slate-50/50 dark:bg-slate-950/30">
                <button @click="generateMailboxOverview()" :disabled="isAiLoading"
                    class="px-3 py-1.5 rounded-xl bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 hover:border-indigo-500/40 text-[10px] font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-500 whitespace-nowrap transition-all">
                    ✨ Summarize Inbox
                </button>
                <button @click="aiQuestion = 'Which emails are unread or urgent?'; askAiAgent()" :disabled="isAiChatLoading"
                    class="px-3 py-1.5 rounded-xl bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 hover:border-indigo-500/40 text-[10px] font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-500 whitespace-nowrap transition-all">
                    🔥 Urgent & Unread
                </button>
                <button @click="aiQuestion = 'List all action items or tasks I need to do.'; askAiAgent()" :disabled="isAiChatLoading"
                    class="px-3 py-1.5 rounded-xl bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 hover:border-indigo-500/40 text-[10px] font-bold text-slate-600 dark:text-slate-300 hover:text-indigo-500 whitespace-nowrap transition-all">
                    ✅ Action Items
                </button>
            </div>

            <!-- Scrollable Chat Messages Area -->
            <div x-ref="aiChatScroll" class="flex-1 overflow-y-auto p-4 space-y-3.5 custom-scrollbar bg-slate-50/30 dark:bg-slate-950/20">
                <!-- Default Bot Greeting -->
                <div x-show="aiChatHistory.length === 0 && !aiOverviewData && !isAiLoading" class="flex items-start gap-2.5">
                    <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-[10px] font-black flex-shrink-0 mt-0.5">AI</div>
                    <div class="max-w-[85%] bg-white dark:bg-slate-800/90 border border-slate-200 dark:border-white/10 rounded-2xl rounded-tl-sm px-4 py-3 text-xs text-slate-700 dark:text-slate-200 leading-relaxed shadow-sm">
                        Hi! I'm your local Ollama AI assistant. Ask me anything about your <span class="font-bold text-indigo-500" x-text="activeFolder"></span> emails, or tap <span class="font-bold">Summarize Inbox</span> above!
                    </div>
                </div>
                <!-- Error State -->
                <div x-show="aiError && !isAiLoading" class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-500 text-xs font-medium" x-text="aiError"></div>

                <!-- Initial / Overview AI Bubble -->
                <div x-show="isAiLoading" class="flex items-start gap-2.5">
                    <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-[10px] font-black flex-shrink-0 mt-0.5">AI</div>
                    <div class="bg-white dark:bg-slate-800/90 border border-slate-200 dark:border-white/10 rounded-2xl rounded-tl-sm px-4 py-3 text-xs text-slate-600 dark:text-slate-300 flex items-center gap-2.5 shadow-sm">
                        <div class="w-3.5 h-3.5 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
                        <span>Analyzing your <span x-text="activeFolder"></span> emails...</span>
                    </div>
                </div>

                <template x-if="aiOverviewData && !isAiLoading">
                    <div class="flex items-start gap-2.5">
                        <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-[10px] font-black flex-shrink-0 mt-0.5">AI</div>
                        <div class="flex-1 min-w-0 bg-white dark:bg-slate-800/90 border border-slate-200 dark:border-white/10 rounded-2xl rounded-tl-sm p-4 space-y-4 shadow-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-black uppercase tracking-widest text-indigo-500">Mailbox Overview</span>
                                <span class="text-[10px] font-bold text-slate-400" x-show="aiOverviewData.stats" x-text="(aiOverviewData.stats?.analyzed || 0) + ' emails • ' + (aiOverviewData.stats?.unread || 0) + ' unread'"></span>
                            </div>
                            <p class="text-xs text-slate-800 dark:text-slate-200 leading-relaxed" x-text="aiOverviewData.overview"></p>

                            <!-- Categories -->
                            <div class="flex flex-wrap gap-1.5" x-show="(aiOverviewData.categories?.length || 0) > 0">
                                <template x-for="(cat, idx) in (aiOverviewData.categories || [])" :key="idx">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-indigo-500/10 text-indigo-500 dark:text-indigo-400 border border-indigo-500/20 text-[10px] font-bold"
                                        x-text="cat.name + ' (' + (cat.count ?? 0) + ')'"></span>
                                </template>
                            </div>

                            <!-- Priority Emails -->
                            <div x-show="(aiOverviewData.priority_items?.length || 0) > 0" class="space-y-2 pt-1">
                                <div class="text-[10px] font-black uppercase tracking-widest text-rose-500">Priority Emails</div>
                                <template x-for="(item, idx) in (aiOverviewData.priority_items || [])" :key="idx">
                                    <div @click="openMailFromAi(item.mail_id)"
                                        class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900/70 border border-slate-200/80 dark:border-white/5 hover:border-indigo-500/50 cursor-pointer transition-all group">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[11px] font-bold text-slate-900 dark:text-white truncate group-hover:text-indigo-500" x-text="item.subject"></span>
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase flex-shrink-0"
                                                :class="{
                                                    'bg-rose-500/10 text-rose-500': (item.urgency || '').toLowerCase() === 'high',
                                                    'bg-amber-500/10 text-amber-500': (item.urgency || '').toLowerCase() === 'medium',
                                                    'bg-emerald-500/10 text-emerald-500': (item.urgency || '').toLowerCase() === 'low'
                                                }"
                                                x-text="item.urgency || 'medium'"></span>
                                        </div>
                                        <p class="text-[10px] text-slate-500 truncate mt-0.5" x-text="item.sender"></p>
                                        <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-1" x-text="item.reason"></p>
                                    </div>
                                </template>
                            </div>

                            <!-- Action Items -->
                            <div x-show="(aiOverviewData.action_items?.length || 0) > 0" class="space-y-1.5 pt-1">
                                <div class="text-[10px] font-black uppercase tracking-widest text-amber-500">Action Items</div>
                                <ul class="space-y-1.5">
                                    <template x-for="(act, idx) in (aiOverviewData.action_items || [])" :key="idx">
                                        <li class="flex items-start gap-2 text-[11px] text-slate-700 dark:text-slate-300">
                                            <span class="text-amber-500 font-black">•</span>
                                            <span x-text="act"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Chat Conversation Messages -->
                <template x-for="(msg, idx) in aiChatHistory" :key="idx">
                    <div x-show="msg.role === 'user' || (msg.text && msg.text.length > 0)" class="flex items-start gap-2.5" :class="msg.role === 'user' ? 'justify-end' : 'justify-start'">
                        <template x-if="msg.role !== 'user'">
                            <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-[10px] font-black flex-shrink-0 mt-0.5">AI</div>
                        </template>
                        <div class="max-w-[82%] space-y-2">
                            <div class="rounded-2xl px-4 py-3 text-xs leading-relaxed whitespace-pre-line shadow-sm"
                                :class="msg.role === 'user'
                                    ? 'bg-indigo-600 text-white rounded-tr-sm font-medium'
                                    : 'bg-white dark:bg-slate-800/90 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-white/10 rounded-tl-sm'"
                                x-text="msg.text"></div>

                            <!-- Jump to Mentioned Emails -->
                            <div x-show="msg.role !== 'user' && getMentionedEmails(msg).length > 0" class="flex flex-wrap gap-1.5">
                                <template x-for="em in getMentionedEmails(msg)" :key="em.id + '-' + em.num">
                                    <button type="button" @click="openMailFromAi(em.id)"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-indigo-500/10 hover:bg-indigo-600 text-indigo-600 dark:text-indigo-300 hover:text-white border border-indigo-500/20 text-[10px] font-bold transition-all shadow-xs active:scale-95"
                                        :title="em.subject">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg>
                                        <span x-text="'Open Email ' + em.num + ': ' + em.sender"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Typing Indicator -->
                <div x-show="isAiChatLoading" class="flex items-start gap-2.5">
                    <div class="w-7 h-7 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-[10px] font-black flex-shrink-0 mt-0.5">AI</div>
                    <div class="bg-white dark:bg-slate-800/90 border border-slate-200 dark:border-white/10 rounded-2xl rounded-tl-sm px-4 py-3 text-xs text-slate-500 flex items-center gap-2 shadow-sm">
                        <div class="w-3 h-3 border-2 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
                        <span>Thinking...</span>
                    </div>
                </div>
            </div>

            <!-- Chat Input Bar -->
            <div class="p-4 border-t border-slate-200 dark:border-white/10 bg-white dark:bg-slate-900 flex-shrink-0">
                <form @submit.prevent="askAiAgent()" class="flex items-center gap-2">
                    <input type="text" x-model="aiQuestion" :disabled="isAiChatLoading || isAiLoading"
                        placeholder="Message AI about your emails..."
                        class="flex-1 bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-white/10 rounded-2xl px-4 py-3 text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/40" />
                    <button x-show="!(isAiChatLoading || isAiLoading)" type="submit" :disabled="!aiQuestion.trim()"
                        class="p-3 bg-indigo-600 hover:bg-indigo-500 disabled:opacity-40 text-white rounded-2xl transition-all flex items-center justify-center shadow-lg shadow-indigo-600/20 flex-shrink-0"
                        title="Send Message">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13" />
                            <polygon points="22 2 15 22 11 13 2 9 22 2" />
                        </svg>
                    </button>
                    <button x-show="isAiChatLoading || isAiLoading" x-cloak type="button" @click="stopAiChat()"
                        class="px-3.5 py-3 bg-rose-600 hover:bg-rose-500 text-white rounded-2xl transition-all flex items-center gap-1.5 text-[10px] font-black uppercase tracking-wider shadow-lg shadow-rose-600/25 flex-shrink-0"
                        title="Stop AI Response">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="currentColor">
                            <rect x="5" y="5" width="14" height="14" rx="2" />
                        </svg>
                        <span>Stop</span>
                    </button>
                </form>
            </div>
        </aside>

