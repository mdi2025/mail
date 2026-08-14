<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" :class="{ 'dark': darkMode }" x-data="{ darkMode: true }"
    x-init="darkMode = JSON.parse(localStorage.getItem('darkMode')) ?? true; $watch('darkMode', val => localStorage.setItem('darkMode', val))">

<head>
    <script>
        // Check local storage for dark mode preference and apply class immediately to prevent white flash
        try {
            const darkMode = localStorage.getItem('darkMode') === null || localStorage.getItem('darkMode') === 'true';
            if (darkMode) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        } catch (e) {}
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nexus Mail | Premium Communication</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><defs><linearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'><stop offset='0%25' stop-color='%236366f1'/><stop offset='100%25' stop-color='%232563eb'/></linearGradient></defs><circle cx='16' cy='16' r='16' fill='url(%23g)'/><path d='M22 12l-8.97 5.7c-.63.4-1.43.4-2.06 0L2 12M2 9v11a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2H4a2 2 0 00-2 2z' transform='translate(4,3)' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- DOMPurify for safe HTML injection -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/3.0.6/purify.min.js"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                        outfit: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        slate: {
                            950: '#020617',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }

        /* Immediate background colors to prevent white flash before Tailwind loads */
        html.dark, html.dark body {
            background-color: #020617 !important;
        }
        html:not(.dark), html:not(.dark) body {
            background-color: #f8fafc !important;
        }

        .preloader-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        html.dark .preloader-overlay {
            background-color: #020617 !important;
        }
        
        html:not(.dark) .preloader-overlay {
            background-color: #f8fafc !important;
        }

        :root {
            --glass-bg: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(0, 0, 0, 0.05);
            --scrollbar-thumb: #cbd5e1;
        }

        .dark {
            --glass-bg: rgba(15, 23, 42, 0.7);
            --glass-border: rgba(255, 255, 255, 0.05);
            --scrollbar-thumb: #1e293b;
        }

        [x-cloak] {
            display: none !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: var(--scrollbar-thumb);
            border-radius: 20px;
            border: 2px solid transparent;
            background-clip: content-box;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #6366f1;
            border: 2px solid transparent;
            background-clip: content-box;
        }

        .glow-indigo {
            box-shadow: 0 0 20px -5px rgba(99, 102, 241, 0.3);
        }

        .glow-indigo:hover {
            box-shadow: 0 0 30px -5px rgba(99, 102, 241, 0.5);
        }

        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--glass-border);
        }

        .mail-item-active {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.1) 0%, rgba(99, 102, 241, 0.02) 100%);
            border-left-color: #6366f1 !important;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .animate-slide-up {
            animation: slideUp 0.4s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out forwards;
        }
    </style>
</head>

<body
    class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-200 antialiased font-sans selection:bg-indigo-500/30 selection:text-indigo-900 dark:selection:text-indigo-100 h-screen overflow-hidden transition-colors duration-500"
    x-data="mailApp()" x-init="init()">
    <x-preloader />

    <!-- Background Decorative Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-600/10 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-blue-600/10 blur-[120px] rounded-full"></div>
    </div>

    <div class="relative flex h-full overflow-hidden backdrop-blur-3xl">

        <!-- Sidebar -->
        <aside x-show="!isFocusMode" x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="-translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-500" x-transition:leave-start="translate-x-0 opacity-100"
            x-transition:leave-end="-translate-x-full opacity-0"
            class="w-64 border-r border-slate-200 dark:border-white/5 flex flex-col bg-slate-50 dark:bg-slate-900/40">
            <div class="p-6">
                <div class="flex items-center justify-between mb-8 px-2">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/25">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-white">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </div>
                        <h1 class="text-xl font-outfit font-bold tracking-tight text-slate-900 dark:text-white italic">
                            <span class="text-indigo-600 dark:text-indigo-400 font-light">MAIL</span>
                        </h1>
                    </div>

                    <!-- Theme Toggle -->
                    <div class="flex items-center gap-2">
                        @guest
                            <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-widest text-indigo-500 hover:text-indigo-400 px-3 py-2 rounded-xl hover:bg-indigo-500/10 transition-all">Login</a>
                        @endguest
                        <button @click="darkMode = !darkMode"
                            class="p-2 rounded-xl bg-slate-200/50 dark:bg-white/5 text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-indigo-400 transition-all border border-transparent hover:border-indigo-500/20">
                            <svg x-show="!darkMode" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="animate-fade-in">
                                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                            </svg>
                            <svg x-show="darkMode" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="animate-fade-in">
                                <circle cx="12" cy="12" r="4" />
                                <path d="M12 2v2" />
                                <path d="M12 20v2" />
                                <path d="m4.93 4.93 1.41 1.41" />
                                <path d="m17.66 17.66 1.41 1.41" />
                                <path d="M2 12h2" />
                                <path d="M22 12h2" />
                                <path d="m4.93 19.07 1.41-1.41" />
                                <path d="m17.66 6.34 1.41-1.41" />
                            </svg>
                        </button>
                    </div>
                </div>


                <button @click="isComposeOpen = true"
                    class="w-full py-3.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white rounded-2xl font-semibold flex items-center justify-center gap-2 transition-all shadow-xl shadow-indigo-600/20 group transform active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                        class="group-hover:rotate-90 transition-transform">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    Compose
                </button>
            </div>

            <nav class="flex-1 px-3 space-y-1.5 overflow-y-auto custom-scrollbar">
                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] px-4 mb-2 mt-4">Mailboxes
                </div>
                <template x-for="folder in folders" :key="folder.id">
                    <button @click="activeFolder = folder.id; selectedMailId = null; activeView = 'mail'"
                        :class="activeFolder === folder.id && activeView === 'mail' ? 'bg-indigo-500/10 text-indigo-400' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white'"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all group">
                        <div class="flex items-center gap-3">
                            <div :class="activeFolder === folder.id ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-300'"
                                x-html="getIcon(folder.icon)"></div>
                            <span x-text="folder.name" class="font-medium text-sm"></span>
                        </div>
                        <span x-show="folder.unread > 0" x-text="folder.unread"
                            class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-indigo-500/20 text-indigo-400"></span>
                    </button>
                </template>

                <div class="border-t border-slate-200 dark:border-white/5 my-6 mx-2"></div>

                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] px-4 mb-2">Management</div>
                <button @click="activeView = 'templates'; selectedMailId = null"
                    :class="activeView === 'templates' ? 'bg-indigo-500/10 text-indigo-400' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all group">
                    <div :class="activeView === 'templates' ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-300'">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    </div>
                    <span class="font-medium text-sm">Templates</span>
                </button>

                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] px-4 mb-2 mt-8">Labels</div>
                <div class="px-3 space-y-1">
                    <template x-for="label in labels" :key="label.name">
                        <div
                            @click="activeFilter = label.name; activeView = 'mail'; activeFolder = 'all'"
                            class="flex items-center gap-3 px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white rounded-xl cursor-pointer group transition-all"
                            :class="activeFilter === label.name ? 'bg-indigo-500/10 text-indigo-400' : ''">
                            <div class="w-2 h-2 rounded-full" :class="label.color"></div>
                            <span x-text="label.name"></span>
                        </div>
                    </template>
                </div>


            </nav>

            <!-- Storage Meter -->
            <div class="px-6 mb-6" x-show="storageUsage >= 80" x-cloak x-transition>
                <div class="p-4 bg-indigo-500/5 rounded-2xl border border-indigo-500/10">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Storage</span>
                        <span class="text-[10px] font-bold text-indigo-400" x-text="storageUsage + '% Used'"></span>
                    </div>
                    <div class="h-1.5 w-full bg-slate-200 dark:bg-white/5 rounded-full overflow-hidden mb-3">
                        <div
                            class="h-full bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full shadow-[0_0_8px_rgba(99,102,241,0.5)]"
                            :style="'width: ' + storageUsage + '%'">
                        </div>
                    </div>
                    <button
                        class="w-full py-2 bg-indigo-600/10 hover:bg-indigo-600/20 text-indigo-400 text-[9px] font-black uppercase tracking-widest rounded-lg transition-all">
                        Upgrade Space
                    </button>
                </div>
            </div>

            <div class="p-4 mt-auto border-t border-slate-200 dark:border-white/5 space-y-2">
                <div x-data="{ isSettingsOpen: false }" @click.away="isSettingsOpen = false" class="relative">
                    <div @click="isSettingsOpen = !isSettingsOpen"
                        class="flex items-center gap-3 px-3 py-3 rounded-2xl hover:bg-slate-200/50 dark:hover:bg-white/5 transition-all cursor-pointer group">
                        <div
                            class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500/20 to-purple-500/20 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold shadow-lg relative">
                            {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'G' }}
                            <div
                                class="absolute -bottom-1 -right-1 w-3.5 h-3.5 {{ Auth::check() ? 'bg-emerald-500' : 'bg-slate-400' }} border-2 border-slate-50 dark:border-slate-900 rounded-full shadow-lg">
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ Auth::user()->name ?? 'Guest User' }}</p>
                            <p class="text-[10px] text-slate-500 font-medium truncate uppercase tracking-wider">{{ Auth::check() ? 'Pro Account' : 'Limited Access' }}
                            </p>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            :class="isSettingsOpen ? 'rotate-90 text-indigo-500 shadow-[0_0_10px_rgba(99,102,241,0.5)]' : 'text-slate-500'"
                            class="transition-all duration-300 group-hover:scale-110">
                            <path
                                d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.1a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </div>

                    <!-- Settings Dropdown -->
                    <div x-show="isSettingsOpen" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                        class="absolute bottom-full left-0 w-64 mb-4 bg-white/90 dark:bg-slate-900/90 backdrop-blur-xl rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.3)] border border-slate-200/50 dark:border-white/10 overflow-hidden z-50">
                        <div class="p-3 space-y-1">
                            <div
                                class="px-4 py-2 text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 border-b border-slate-100 dark:border-white/5 mb-2">
                                Administration
                            </div>
                            <a href="#"
                                @click.prevent="activeView = 'users'; isSettingsOpen = false; selectedMailId = null"
                                class="flex items-center gap-3 px-3 py-3 rounded-2xl text-slate-700 dark:text-slate-300 hover:bg-indigo-500/10 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all group">
                                <div
                                    class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-500 group-hover:scale-110 transition-transform shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-bold tracking-tight">User Accounts</div>
                                    <div class="text-[10px] text-slate-500 font-medium tracking-wide">Manage corporate
                                        access</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Hidden Logout Form -->
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

                <div class="px-2">
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-500 hover:text-rose-500 hover:bg-rose-500/10 transition-all font-bold text-[10px] uppercase tracking-widest group cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                            class="group-hover:-translate-x-1 transition-transform pointer-events-none">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        Logout
                    </a>
                </div>
            </div>
        </aside>

        <!-- Mail List Pane -->
        <main x-show="!selectedMailId && !isFocusMode" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            class="flex-1 border-slate-200 dark:border-white/5 flex flex-col bg-white dark:bg-slate-950/20 overflow-hidden relative">

            <!-- Mail View -->
            <div x-show="activeView === 'mail'" class="h-full flex flex-col">
                <div class="p-6 border-b border-white/5">
                    <div class="flex items-center gap-3">
                        <div class="relative group flex-1">
                            <div
                                class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-indigo-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                                </svg>
                            </div>
                            <input type="text" x-model="searchQuery" placeholder="Search messages..."
                                class="w-full pl-11 pr-4 py-3 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/5 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500/50 focus:bg-white/10 dark:focus:bg-white/10 outline-none transition-all text-sm placeholder-slate-500">
                        </div>

                        <!-- Real Email Client Header Pagination (Gmail / Outlook style) -->
                        <div x-show="filteredMails.length > 0" class="flex items-center gap-2.5 px-3.5 py-2 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/5 rounded-2xl flex-shrink-0 shadow-sm">
                            <span class="text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap select-none">
                                <span class="font-bold text-slate-900 dark:text-white" x-text="((currentPage - 1) * perPage) + 1"></span>–<span class="font-bold text-slate-900 dark:text-white" x-text="Math.min(currentPage * perPage, filteredMails.length)"></span>
                                <span class="text-slate-400 font-normal mx-0.5">of</span>
                                <span class="font-bold text-slate-900 dark:text-white" x-text="filteredMails.length"></span>
                            </span>

                            <div class="h-4 w-px bg-slate-300 dark:bg-white/10 mx-0.5"></div>

                            <div class="flex items-center gap-1">
                                <button @click="prevPage()" :disabled="currentPage <= 1"
                                    :class="currentPage <= 1 ? 'opacity-25 cursor-not-allowed text-slate-400 dark:text-slate-600' : 'hover:bg-indigo-600/10 hover:text-indigo-500 dark:hover:text-indigo-400 text-slate-700 dark:text-slate-200 active:scale-90'"
                                    class="p-1.5 rounded-xl transition-all flex items-center justify-center" title="Previous page">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                </button>
                                <button @click="nextPage()" :disabled="currentPage >= totalPages"
                                    :class="currentPage >= totalPages ? 'opacity-25 cursor-not-allowed text-slate-400 dark:text-slate-600' : 'hover:bg-indigo-600/10 hover:text-indigo-500 dark:hover:text-indigo-400 text-slate-700 dark:text-slate-200 active:scale-90'"
                                    class="p-1.5 rounded-xl transition-all flex items-center justify-center" title="Next page">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                </button>
                            </div>
                        </div>

                        <button @click="syncMails()" class="p-3 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/5 rounded-2xl hover:bg-indigo-500 hover:border-indigo-500 hover:text-white transition-all text-slate-500 group flex-shrink-0" title="Refresh Mails">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="group-hover:rotate-180 transition-transform duration-500"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                        </button>
                    </div>

                    <!-- Filter Chips -->
                    <div class="flex items-center gap-2 mt-6 overflow-x-auto pb-2 custom-scrollbar">
                        <button @click="activeFilter = 'all'"
                            :class="activeFilter === 'all' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-500 hover:text-slate-900 dark:hover:text-white'"
                            class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all whitespace-nowrap">All</button>
                        <button @click="activeFilter = 'unread'"
                            :class="activeFilter === 'unread' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-500 hover:text-slate-900 dark:hover:text-white'"
                            class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all whitespace-nowrap">Unread</button>
                        <button @click="activeFilter = 'starred'"
                            :class="activeFilter === 'starred' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-500 hover:text-slate-900 dark:hover:text-white'"
                            class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all whitespace-nowrap">Starred</button>
                        <button @click="activeFilter = 'attachments'"
                            :class="activeFilter === 'attachments' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-slate-100 dark:bg-white/5 text-slate-500 hover:text-slate-900 dark:hover:text-white'"
                            class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all whitespace-nowrap">Attachments</button>
                        <div class="w-px h-4 bg-white/10 mx-1 flex-shrink-0"></div>
                        <div class="relative">
                            <button @click="isDateDropdownOpen = !isDateDropdownOpen"
                                @click.away="isDateDropdownOpen = false"
                                :class="['today', 'week', 'month', 'custom'].includes(activeFilter) ? 'bg-indigo-600/10 text-indigo-400 border-indigo-500/30' : 'bg-slate-100 dark:bg-white/5 text-slate-500 border-transparent'"
                                class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all flex items-center gap-2 border whitespace-nowrap">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                </svg>
                                <span
                                    x-text="activeFilter === 'custom' ? 'Custom Range' : (['today', 'week', 'month'].includes(activeFilter) ? activeFilter : 'Anytime')"></span>
                            </button>
                            <div x-show="isDateDropdownOpen" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                class="absolute top-full left-0 mt-2 w-48 glass rounded-2xl shadow-xl border border-white/5 z-50 p-2 overflow-hidden">
                                <button @click="activeFilter = 'all'; isDateDropdownOpen = false"
                                    class="w-full text-left px-4 py-2 text-[10px] font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-400 hover:bg-indigo-500/5 rounded-xl transition-all">
                                    Anytime
                                </button>
                                <button @click="activeFilter = 'today'; isDateDropdownOpen = false"
                                    class="w-full text-left px-4 py-2 text-[10px] font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-400 hover:bg-indigo-500/5 rounded-xl transition-all">
                                    Today
                                </button>
                                <button @click="activeFilter = 'week'; isDateDropdownOpen = false"
                                    class="w-full text-left px-4 py-2 text-[10px] font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-400 hover:bg-indigo-500/5 rounded-xl transition-all">
                                    Last 7 Days
                                </button>
                                <button @click="activeFilter = 'month'; isDateDropdownOpen = false"
                                    class="w-full text-left px-4 py-2 text-[10px] font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-400 hover:bg-indigo-500/5 rounded-xl transition-all">
                                    Last 30 Days
                                </button>
                                <div class="border-t border-slate-200 dark:border-white/5 my-1"></div>
                                <button @click="isCustomDateModalOpen = true; isDateDropdownOpen = false"
                                    class="w-full text-left px-4 py-2 text-[10px] font-bold uppercase tracking-widest text-indigo-500 hover:bg-indigo-500/5 rounded-xl transition-all flex items-center justify-between">
                                    Custom Range...
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Custom Date Modal -->
                    <div x-show="isCustomDateModalOpen" x-cloak
                        class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-slate-950/40 backdrop-blur-sm">
                        <div @click.away="isCustomDateModalOpen = false"
                            class="w-full max-w-sm glass rounded-[2rem] p-8 shadow-2xl border border-white/10">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-sm font-black uppercase tracking-widest text-slate-900 dark:text-white">
                                    Custom Range</h3>
                                <button @click="isCustomDateModalOpen = false"
                                    class="text-slate-500 hover:text-rose-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M18 6 6 18" />
                                        <path d="m6 6 12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-4">
                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-2">Start
                                        Date</label>
                                    <input type="date" x-model="customStartDate"
                                        class="w-full px-4 py-3 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/5 rounded-xl text-xs font-semibold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20">
                                </div>
                                <div class="space-y-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-500 uppercase tracking-widest ml-2">End
                                        Date</label>
                                    <input type="date" x-model="customEndDate"
                                        class="w-full px-4 py-3 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/5 rounded-xl text-xs font-semibold text-slate-900 dark:text-white outline-none focus:ring-2 focus:ring-indigo-500/20">
                                </div>
                            </div>

                            <button @click="activeFilter = 'custom'; isCustomDateModalOpen = false"
                                class="w-full mt-8 py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-indigo-600/20 transition-all transform active:scale-95">
                                Apply Range
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto custom-scrollbar">
                    <template x-for="mail in paginatedMails" :key="mail.id">
                        <div @click="selectMail(mail)"
                            :class="selectedMailId === mail.id ? 'mail-item-active' : 'hover:bg-indigo-500/5 hover:border-l-indigo-500/30'"
                            class="p-6 border-b border-white/5 cursor-pointer transition-all border-l-4 border-l-transparent relative overflow-hidden group/item">
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-indigo-500/0 via-indigo-500/0 to-indigo-500/[0.02] opacity-0 group-hover/item:opacity-100 transition-opacity pointer-events-none">
                            </div>
                            <div class="flex gap-4">
                                <!-- Avatar Component -->
                                <div class="flex-shrink-0 relative">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-600/20 border border-indigo-500/20 flex items-center justify-center text-indigo-500 dark:text-indigo-400 font-bold text-sm">
                                        <span x-text="(mail.sender_name || mail.sender).charAt(0).toUpperCase()"></span>
                                    </div>
                                    <template x-if="!mail.isRead">
                                        <div
                                            class="absolute -top-1 -right-1 w-3 h-3 bg-indigo-500 border-2 border-white dark:border-slate-950 rounded-full shadow-sm shadow-indigo-500/50">
                                        </div>
                                    </template>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-center mb-1">
                                        <div class="flex items-center gap-1.5 min-w-0 truncate">
                                            <span
                                                :class="mail.isRead ? 'text-slate-600 dark:text-slate-400 font-medium' : 'text-slate-900 dark:text-white font-black'"
                                                class="text-[13px] truncate" x-text="mail.sender_name || mail.sender"></span>
                                            <template x-if="mail.sender_email">
                                                <div class="flex items-center gap-1.5 min-w-0 truncate">
                                                    <span class="text-slate-400 font-bold text-xs">·</span>
                                                    <span class="text-[11px] text-slate-400 dark:text-slate-500 font-semibold truncate" x-text="mail.sender_email"></span>
                                                </div>
                                            </template>
                                        </div>
                                        <div class="flex items-center gap-2 ml-2">
                                            <template x-if="mail.hasAttachments">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                                                    class="text-slate-400">
                                                    <path
                                                        d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.51a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                                </svg>
                                            </template>
                                            <span
                                                class="text-[10px] uppercase font-bold text-slate-500 whitespace-nowrap"
                                                x-text="formatMailTime(mail)"></span>
                                        </div>
                                    </div>
                                    <h3 :class="mail.isRead ? 'text-slate-700 dark:text-slate-300' : 'text-slate-900 dark:text-white font-bold'"
                                        class="text-[13px] truncate mb-1" x-text="mail.subject"></h3>
                                    <p class="text-[11px] text-slate-600 dark:text-slate-400 line-clamp-1 leading-relaxed font-normal"
                                        x-text="mail.preview"></p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 mt-4">
                                <template x-for="tag in mail.tags" :key="tag">
                                    <span :class="{
                                                'bg-emerald-500/10 text-emerald-500 border-emerald-500/20': tag === 'Work',
                                                'bg-purple-500/10 text-purple-400 border-purple-500/20': tag === 'Priority',
                                                'bg-blue-500/10 text-blue-400 border-blue-500/20': tag === 'Personal'
                                            }"
                                        class="text-[9px] px-2.5 py-0.5 rounded-lg font-black uppercase tracking-wider border"
                                        x-text="tag"></span>
                                </template>
                            </div>
                        </div>
                    </template>

                    <div x-show="filteredMails.length === 0" class="p-12 text-center">
                        <p class="text-slate-600 text-sm italic">No messages found...</p>
                    </div>
                </div>

                <!-- Gmail / Outlook Style Bottom Status Footer -->
                <div x-show="filteredMails.length > 0"
                    class="px-6 py-2.5 border-t border-slate-200 dark:border-white/5 bg-slate-50/50 dark:bg-slate-950/40 backdrop-blur-md flex items-center justify-between">
                    <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                        Showing <span class="font-bold text-slate-800 dark:text-slate-200" x-text="((currentPage - 1) * perPage) + 1"></span>–<span class="font-bold text-slate-800 dark:text-slate-200" x-text="Math.min(currentPage * perPage, filteredMails.length)"></span>
                        of <span class="font-bold text-slate-800 dark:text-slate-200" x-text="filteredMails.length"></span> messages
                    </span>

                    <div class="flex items-center gap-2">
                        <label class="text-[10px] uppercase font-bold text-slate-400">Per page:</label>
                        <select x-model.number="perPage" @change="currentPage = 1"
                            class="bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-[11px] font-bold px-2.5 py-1 rounded-xl border border-slate-200 dark:border-white/10 outline-none focus:ring-2 focus:ring-indigo-500/20 cursor-pointer shadow-sm">
                            <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100" :value="5">5</option>
                            <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100" :value="10">10</option>
                            <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100" :value="20">20</option>
                            <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100" :value="50">50</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- User Management View -->
            <div x-show="activeView === 'users'"
                class="h-full flex flex-col pt-10 px-10 pb-10 overflow-y-auto custom-scrollbar bg-slate-50/30 dark:bg-slate-900/10">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight uppercase">User
                            Management</h2>
                        <p class="text-sm text-slate-500 font-medium">Manage corporate access and employee accounts.</p>
                    </div>
                    <button @click="isUserModalOpen = true; userModalMode = 'create'"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-2xl font-bold uppercase tracking-widest text-[10px] flex items-center gap-2 transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round">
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
                                        <th class="py-6 px-10">Contact</th>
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
                                            <td class="py-6 px-8 font-bold text-slate-600 dark:text-slate-400 text-sm">
                                                {{ $user->email }}</td>
                                            <td class="py-6 px-8">
                                                <span
                                                    class="px-3 py-1.5 bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-sm">Active</span>
                                            </td>
                                            <td class="py-6 px-8 text-xs font-black text-slate-500 tracking-wider">
                                                {{ $user->created_at->format('M d, Y') }}</td>
                                            <td class="py-6 px-8 text-right">
                                                <button
                                                    @click="editingUser = { id: {{ $user->id }}, name: '{{ addslashes($user->name) }}', email: '{{ $user->email }}' }; userModalMode = 'edit'; isUserModalOpen = true"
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
                                            <td colspan="5" class="py-20 text-center">
                                                <div class="flex flex-col items-center justify-center gap-4">
                                                    <div class="w-16 h-16 bg-slate-100 dark:bg-white/5 rounded-full flex items-center justify-center text-slate-400">
                                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5c-1.1 0-2 .9-2 2v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                                                    </div>
                                                    <p class="text-slate-500 font-medium">No users found. Please <a href="{{ route('login') }}" class="text-indigo-500 font-bold hover:underline">login</a> to view member directory.</p>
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

        <!-- Templates View -->
            <div x-show="activeView === 'templates'"
                class="h-full flex flex-col pt-10 px-10 pb-10 overflow-y-auto custom-scrollbar bg-slate-50/30 dark:bg-slate-900/10">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight uppercase">Email
                            Templates</h2>
                        <p class="text-sm text-slate-500 font-medium">Create and manage your reusable email templates.</p>
                    </div>
                    <button @click="isComposeOpen = true"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-2xl font-bold uppercase tracking-widest text-[10px] flex items-center gap-2 transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <span>Create New Template</span>
                    </button>
                </div>

                <div class="glass rounded-[2.5rem] shadow-2xl border border-white/10 dark:border-white/5 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr
                                    class="text-[10px] font-black uppercase tracking-widest text-slate-500 bg-slate-100/50 dark:bg-white/[0.02] border-b border-white/5">
                                    <th class="py-6 px-10">Title</th>
                                    <th class="py-6 px-10">Subject</th>
                                    <th class="py-6 px-10 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                <template x-for="template in templates" :key="template.id">
                                    <tr class="hover:bg-slate-500/5 transition-colors">
                                        <td class="py-6 px-10 font-bold text-slate-900 dark:text-white tracking-tight" x-text="template.title"></td>
                                        <td class="py-6 px-10 font-bold text-slate-600 dark:text-slate-400 text-sm" x-text="template.subject"></td>
                                        <td class="py-6 px-10 text-right">
                                            <button class="p-2 hover:bg-indigo-500/10 rounded-lg text-slate-400 hover:text-indigo-500 transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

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
                    <div class="flex-1 overflow-y-auto p-10 custom-scrollbar" x-effect="if(selectedMailId) $el.scrollTop = 0">
                        <div class="max-w-4xl mx-auto">
                            <div class="flex items-start justify-between mb-10">
                                <h2 class="text-4xl font-outfit font-bold text-slate-900 dark:text-white tracking-tight leading-tight flex-1"
                                    x-text="selectedMail.subject"></h2>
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

                            <div
                                class="flex items-center gap-5 mb-12 p-6 bg-slate-50 dark:bg-white/[0.02] border border-slate-200 dark:border-white/5 rounded-3xl">
                                <div
                                    class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-xl shadow-indigo-500/20">
                                    <span x-text="(selectedMail.sender_name || selectedMail.sender).charAt(0).toUpperCase()"></span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-1">
                                        <div class="flex items-center gap-3">
                                            <span class="font-bold text-slate-900 dark:text-white text-lg"
                                                x-text="selectedMail.sender_name || selectedMail.sender"></span>
                                            <span class="text-xs text-slate-400 font-medium"
                                                x-text="'<' + (selectedMail.sender_email || selectedMail.sender) + '>'"></span>
                                        </div>
                                        <span class="text-xs text-slate-500 font-semibold"
                                            x-text="selectedMail.fullDate"></span>
                                    </div>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">to <span
                                            class="text-indigo-600 dark:text-indigo-400 font-medium" x-text="selectedMail.folder === 'sent' ? (selectedMail.receiver_name || selectedMail.receiver) : 'me'"></span> <span
                                            class="opacity-50 tracking-wider" x-text="selectedMail.folder === 'sent' ? '<' + selectedMail.receiver_email + '>' : ''"></span></p>
                                </div>
                            </div>



                            <div class="max-w-none w-full px-4 mb-4">
                                <div 
                                    class="w-full border border-slate-200 dark:border-white/10 rounded-2xl bg-white dark:bg-slate-900/50 dark:text-white shadow-inner p-6 min-h-[400px]"
                                    x-init="
                                        const shadow = $el.attachShadow({ mode: 'open' });
                                        $watch('selectedMail.body', (val) => {
                                            if(val) shadow.innerHTML = DOMPurify.sanitize(val);
                                        });
                                        if (selectedMail && selectedMail.body) {
                                            shadow.innerHTML = DOMPurify.sanitize(selectedMail.body);
                                        }
                                    "
                                ></div>
                            </div>

                            <!-- Dynamic Attachments -->
                            <div x-show="selectedMail.attachments && selectedMail.attachments.length > 0" class="mt-16 pt-10 border-t border-slate-200 dark:border-white/5 px-4">
                                <div class="flex items-center gap-3 mb-6">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="text-indigo-500 dark:text-indigo-400">
                                        <path
                                            d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.51a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                    </svg>
                                    <span
                                        class="text-xs font-black text-slate-500 uppercase tracking-[0.2em]">Attachments
                                        (<span x-text="selectedMail.attachments.length"></span>)</span>
                                </div>
                                <div class="flex flex-wrap gap-4">
                                    <template x-for="(att, idx) in selectedMail.attachments" :key="idx">
                                        <a :href="att.url" target="_blank" download
                                            class="group relative flex items-center gap-4 p-4 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl cursor-pointer hover:bg-indigo-500/10 hover:border-indigo-500/30 transition-all duration-300 no-underline">
                                            <div class="w-10 h-10 bg-indigo-500/20 rounded-xl flex items-center justify-center text-indigo-500 dark:text-indigo-400 border border-indigo-500/20 flex-shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-xs font-bold text-slate-900 dark:text-white truncate max-w-[200px]" x-text="att.name"></p>
                                                <p class="text-[10px] text-slate-500 font-bold mt-0.5" x-text="formatFileSize(att.size)"></p>
                                            </div>
                                        </a>
                                    </template>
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
        </main>

        <!-- Success Toast -->
        <div x-show="showSuccessToast" x-cloak x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="-translate-y-24 opacity-0 blur-lg"
            x-transition:enter-end="translate-y-0 opacity-100 blur-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="translate-y-0 opacity-100 blur-0"
            x-transition:leave-end="-translate-y-24 opacity-0 blur-lg"
            class="fixed top-12 left-1/2 -translate-x-1/2 z-[9999]">
            <div class="relative">
                <!-- Particle Burst Simulation -->
                <div class="absolute inset-0 -m-10 pointer-events-none">
                    <div
                        class="absolute top-1/2 left-1/2 w-2 h-2 bg-indigo-500 rounded-full animate-ping opacity-75">
                    </div>
                    <div
                        class="absolute top-1/4 left-1/3 w-1 h-1 bg-purple-500 rounded-full animate-bounce opacity-50">
                    </div>
                    <div
                        class="absolute bottom-1/4 right-1/3 w-1 h-1 bg-blue-500 rounded-full animate-bounce delay-75 opacity-50">
                    </div>
                </div>
                <div
                    class="px-8 py-4 bg-slate-900 dark:bg-white text-white dark:text-slate-900 rounded-3xl shadow-[0_20px_50px_rgba(79,70,229,0.3)] flex items-center gap-4 border border-white/10 dark:border-slate-900/10 scale-110">
                    <div
                        class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                            stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </div>
                    <span class="font-bold text-sm tracking-wide">Message sent successfully!</span>
                </div>
            </div>
        </div>

    <!-- Compose Modal -->
    <div x-show="isComposeOpen" x-cloak
        x-transition:enter="transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] transform origin-bottom-right"
        x-transition:enter-start="opacity-0 translate-y-12 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] transform origin-bottom-right"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-12 scale-90"
        :class="isComposeMaximized ? 'fixed inset-4 rounded-[3rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.5)]' : 'fixed bottom-4 right-4 w-[640px] h-[600px] max-w-[calc(100vw-2rem)] max-h-[calc(100vh-2rem)] rounded-[2rem] shadow-[0_30px_70px_rgba(0,0,0,0.4)]'"
        class="bg-white dark:bg-slate-900 z-[100] overflow-hidden flex flex-col border border-slate-200 dark:border-white/10">
        
        <div class="p-6 bg-slate-50 dark:bg-slate-900 flex items-center justify-between border-b border-slate-200 dark:border-white/10">
            <div class="flex items-center gap-6">
                <h3 class="text-xl font-outfit font-bold text-slate-900 dark:text-white flex items-center gap-3 pr-6 border-r border-slate-300 dark:border-white/10">
                    <div class="w-8 h-8 bg-indigo-500/20 rounded-lg flex items-center justify-center text-indigo-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"/></svg>
                    </div>
                    Draft Message
                </h3>

                <!-- Header Tools -->
                <div class="flex items-center gap-2">
                    <!-- Template Picker -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="px-4 py-2 hover:bg-indigo-500/10 rounded-xl text-slate-600 dark:text-slate-400 hover:text-indigo-500 transition-all flex items-center gap-2 text-[10px] font-black uppercase tracking-widest border border-slate-300/50 dark:border-white/5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            Templates
                        </button>
                        <div x-show="open" @click.away="open = false" x-cloak
                            class="absolute top-full left-0 mt-3 w-72 glass rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.4)] border border-white/10 z-[120] overflow-hidden">
                            <div class="p-3 space-y-1">
                                <template x-for="t in templates" :key="t.id">
                                    <button @click="subject = t.subject; body = t.body; open = false"
                                        class="w-full text-left px-5 py-4 hover:bg-indigo-500/10 rounded-2xl transition-all group">
                                        <div class="text-[11px] font-black text-slate-900 dark:text-white uppercase tracking-wider mb-1" x-text="t.title"></div>
                                        <div class="text-[10px] text-slate-500 line-clamp-1" x-text="t.subject"></div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Label Picker -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                            class="px-4 py-2 hover:bg-indigo-500/10 rounded-xl text-slate-600 dark:text-slate-400 hover:text-indigo-500 transition-all flex items-center gap-2 text-[10px] font-black uppercase tracking-widest border border-slate-300/50 dark:border-white/5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                            Labels
                            <template x-if="composeLabels.length > 0">
                                <span class="bg-indigo-500 text-white w-4 h-4 rounded-full flex items-center justify-center text-[8px]" x-text="composeLabels.length"></span>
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
                                            <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300" x-text="label.name"></span>
                                        </div>
                                        <div x-show="composeLabels.includes(label.name)" class="text-indigo-400">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="w-px h-4 bg-slate-300 dark:bg-white/10 mx-1"></div>

                    <button class="p-2 hover:bg-indigo-500/10 rounded-lg text-slate-500 hover:text-indigo-500 transition-all"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4v16"/><path d="M6 12h12"/><path d="M18 4v16"/></svg></button>
                    <button class="p-2 hover:bg-indigo-500/10 rounded-lg text-slate-500 hover:text-indigo-500 transition-all"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="19" x2="10" y1="4" y2="4"/><line x1="14" x2="5" y1="20" y2="20"/><line x1="15" x2="9" y1="4" y2="20"/></svg></button>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <!-- Resize (Maximize/Minimize) Button -->
                <button @click="isComposeMaximized = !isComposeMaximized" type="button"
                    class="p-3 hover:bg-indigo-500/10 rounded-2xl text-slate-500 hover:text-indigo-500 transition-all"
                    title="Resize Window">
                    <!-- Icon for Maximize (expand diagonal arrows) -->
                    <svg x-show="!isComposeMaximized" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 3 21 3 21 9" />
                        <polyline points="9 21 3 21 3 15" />
                        <line x1="21" x2="14" y1="3" y2="10" />
                        <line x1="3" x2="10" y1="21" y2="14" />
                    </svg>
                    <!-- Icon for Minimize (collapse diagonal arrows) -->
                    <svg x-show="isComposeMaximized" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" x-cloak>
                        <polyline points="4 14 10 14 10 20" />
                        <polyline points="20 10 14 10 14 4" />
                        <line x1="14" x2="21" y1="10" y2="3" />
                        <line x1="10" x2="3" y1="14" y2="21" />
                    </svg>
                </button>
                
                <button @click="closeCompose()" type="button"
                    class="p-3 hover:bg-rose-500/10 rounded-2xl text-slate-500 hover:text-rose-500 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        </div>

        <div :class="isComposeMaximized ? 'p-10 space-y-8' : 'p-6 space-y-6'" class="flex-1 flex flex-col overflow-y-auto custom-scrollbar">
            <div class="space-y-0.5" x-data="{ showCC: false, showBCC: false }">
                <div class="flex items-center gap-6 border-b border-white/5 py-2 group">
                    <span class="text-slate-500 font-black uppercase tracking-widest text-[10px] w-16 group-focus-within:text-indigo-400 transition-colors">To</span>
                    <input type="text" x-model="receiver_email" class="flex-1 bg-transparent border-none outline-none text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 font-bold text-sm" placeholder="Recipient">
                    <div class="flex items-center gap-2">
                        <button @click="showCC = !showCC" class="text-[9px] font-black uppercase text-slate-500 hover:text-indigo-400 transition-colors px-2 py-0.5 rounded-lg hover:bg-white/5" x-show="!showCC">Cc</button>
                        <button @click="showBCC = !showBCC" class="text-[9px] font-black uppercase text-slate-500 hover:text-indigo-400 transition-colors px-2 py-0.5 rounded-lg hover:bg-white/5" x-show="!showBCC">Bcc</button>
                    </div>
                </div>

                <div x-show="showCC" x-cloak x-transition class="flex items-center gap-6 border-b border-white/5 py-2 group">
                    <span class="text-slate-500 font-black uppercase tracking-widest text-[10px] w-16 group-focus-within:text-indigo-400 transition-colors">Cc</span>
                    <input type="text" class="flex-1 bg-transparent border-none outline-none text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 font-bold text-sm" placeholder="Carbon copy">
                </div>

                <div x-show="showBCC" x-cloak x-transition class="flex items-center gap-6 border-b border-white/5 py-2 group">
                    <span class="text-slate-500 font-black uppercase tracking-widest text-[10px] w-16 group-focus-within:text-indigo-400 transition-colors">Bcc</span>
                    <input type="text" class="flex-1 bg-transparent border-none outline-none text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 font-bold text-sm" placeholder="Blind carbon copy">
                </div>

                <div class="flex items-center gap-6 border-b border-white/5 py-2 group">
                    <span class="text-slate-500 font-black uppercase tracking-widest text-[10px] w-16 group-focus-within:text-indigo-400 transition-colors">Subject</span>
                    <input type="text" x-model="subject" class="flex-1 bg-transparent border-none outline-none text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 font-bold text-sm" placeholder="Subject">
                </div>
            </div>
            
            <textarea x-model="body" class="flex-1 bg-transparent border-none outline-none text-slate-700 dark:text-slate-300 resize-none pt-4 custom-scrollbar text-lg leading-relaxed placeholder-slate-400 dark:placeholder-white/[0.03]" placeholder="Start typing your draft..."></textarea>

            <!-- Attached Files Preview Badges -->
            <div x-show="selectedFiles.length > 0" class="px-2 py-3 border-t border-slate-200 dark:border-white/5 flex flex-wrap gap-2">
                <template x-for="(file, index) in selectedFiles" :key="index">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl text-xs text-slate-700 dark:text-slate-200 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-indigo-400"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.51a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                        <span x-text="file.name" class="truncate max-w-[150px]"></span>
                        <span x-text="formatFileSize(file.size)" class="text-[10px] text-slate-400 font-semibold"></span>
                        <button @click="removeSelectedFile(index)" class="text-slate-400 hover:text-rose-500 ml-1 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <div :class="isComposeMaximized ? 'px-10 py-8' : 'px-6 py-5'" class="bg-slate-50/50 dark:bg-slate-900/40 border-t border-slate-200 dark:border-white/5 flex items-center justify-between">
            <!-- Left Side: Discard -->
            <div>
                <button @click="closeCompose()" class="text-slate-500 font-black hover:text-rose-500 transition-all text-[11px] uppercase tracking-widest px-6 py-3 rounded-xl hover:bg-rose-500/5">Discard</button>
            </div>

            <!-- Right Side: Attachment & Send Message Buttons -->
            <div class="flex items-center gap-4">
                <!-- Attach Files Button -->
                <label class="cursor-pointer p-3 text-slate-500 hover:text-indigo-500 hover:bg-indigo-500/10 rounded-2xl transition-all flex items-center gap-2 text-xs font-bold" title="Attach file">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.51a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                    <input type="file" multiple @change="handleFileSelect($event)" class="hidden">
                    <span x-show="selectedFiles.length > 0" class="bg-indigo-500 text-white text-[10px] px-2 py-0.5 rounded-full font-bold" x-text="selectedFiles.length"></span>
                </label>

                <!-- Send Message Button -->
                <button @click="sendMail(false)" :disabled="isSendingMail" :class="isComposeMaximized ? 'px-12 py-5' : 'px-8 py-3.5'" class="bg-indigo-600 hover:bg-indigo-500 text-white rounded-3xl font-black shadow-[0_15px_40px_rgba(79,70,229,0.3)] transition-all transform active:scale-95 text-[11px] uppercase tracking-[0.25em] flex items-center justify-center gap-2.5 disabled:opacity-50 disabled:cursor-not-allowed">
                    <template x-if="isSendingMail">
                        <div class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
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

    <!-- AI Chatbot Floating Trigger Button -->
    <button @click="isChatbotOpen = !isChatbotOpen" 
        class="fixed bottom-12 right-6 z-[95] group p-4 bg-gradient-to-r from-violet-600 via-indigo-600 to-cyan-500 hover:from-violet-500 hover:to-cyan-400 text-white rounded-full shadow-[0_10px_30px_rgba(79,70,229,0.5)] hover:shadow-[0_15px_40px_rgba(79,70,229,0.7)] transition-all duration-300 transform hover:scale-110 active:scale-95 flex items-center justify-center"
        title="AI Chatbot">
        <div class="relative flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:scale-110">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-emerald-400 rounded-full border-2 border-slate-900 animate-ping"></span>
            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-emerald-400 rounded-full border-2 border-slate-900"></span>
        </div>
    </button>

    <!-- AI Chatbot Window -->
    <div x-show="isChatbotOpen" x-cloak
        x-transition:enter="transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] transform origin-bottom-right"
        x-transition:enter-start="opacity-0 translate-y-8 scale-90"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition-all duration-200 ease-[cubic-bezier(0.16,1,0.3,1)] transform origin-bottom-right"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-8 scale-90"
        class="fixed bottom-28 right-6 w-96 h-[530px] max-w-[calc(100vw-2rem)] max-h-[calc(100vh-8rem)] bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-[0_30px_90px_rgba(0,0,0,0.4)] border border-slate-200 dark:border-white/10 z-[100] overflow-hidden flex flex-col">
        
        <!-- Header -->
        <div class="px-6 py-4 bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 text-white flex items-center justify-between border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-violet-500 to-cyan-400 flex items-center justify-center shadow-lg text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2a10 10 0 1 0 10 10H12V2z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h4 class="text-sm font-black tracking-wide">AI Chatbot</h4>
                        <span class="px-2 py-0.5 bg-emerald-500/20 text-emerald-400 text-[9px] font-bold rounded-full border border-emerald-500/30">ONLINE</span>
                    </div>
                    <p class="text-[10px] text-slate-400 font-semibold">Instant Smart Answers</p>
                </div>
            </div>
            <button @click="isChatbotOpen = false" class="p-2 hover:bg-white/10 rounded-xl text-slate-400 hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <!-- Chat Messages Container -->
        <div class="flex-1 p-4 overflow-y-auto custom-scrollbar space-y-4 bg-slate-50/50 dark:bg-slate-950/40" x-effect="if(chatbotMessages.length) $nextTick(() => $el.scrollTop = $el.scrollHeight)">
            <template x-for="(msg, idx) in chatbotMessages" :key="idx">
                <div :class="msg.sender === 'user' ? 'justify-end' : 'justify-start'" class="flex items-end gap-2">
                    <template x-if="msg.sender === 'bot'">
                        <div class="w-7 h-7 rounded-xl bg-gradient-to-tr from-violet-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold shadow-md flex-shrink-0">
                            AI
                        </div>
                    </template>

                    <div :class="msg.sender === 'user' 
                        ? 'bg-indigo-600 text-white rounded-2xl rounded-br-none shadow-md shadow-indigo-600/20' 
                        : 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-white/10 rounded-2xl rounded-bl-none shadow-sm'" 
                        class="max-w-[80%] px-4 py-3 text-xs leading-relaxed font-medium">
                        <p x-text="msg.text" class="whitespace-pre-line"></p>
                        <span :class="msg.sender === 'user' ? 'text-indigo-200' : 'text-slate-400'" class="text-[9px] font-semibold mt-1 block text-right" x-text="msg.time"></span>
                    </div>
                </div>
            </template>

            <!-- Typing Indicator -->
            <div x-show="isChatbotTyping" class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-xl bg-gradient-to-tr from-violet-500 to-indigo-600 flex items-center justify-center text-white text-xs font-bold shadow-md">
                    AI
                </div>
                <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-white/10 rounded-2xl rounded-bl-none px-4 py-3 flex items-center gap-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full animate-bounce"></span>
                    <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                    <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full animate-bounce [animation-delay:0.4s]"></span>
                </div>
            </div>
        </div>

        <!-- Quick Suggestion Chips -->
        <div class="px-4 py-2 bg-slate-100/80 dark:bg-slate-900 border-t border-slate-200 dark:border-white/5 flex gap-2 overflow-x-auto custom-scrollbar">
            <button @click="sendChatbotPrompt('How do I attach a file?')" class="px-3 py-1.5 bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl text-[10px] font-bold text-slate-700 dark:text-slate-300 hover:border-indigo-500 hover:text-indigo-500 whitespace-nowrap transition-all">📎 Attachments</button>
            <button @click="sendChatbotPrompt('How to compose a new mail?')" class="px-3 py-1.5 bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl text-[10px] font-bold text-slate-700 dark:text-slate-300 hover:border-indigo-500 hover:text-indigo-500 whitespace-nowrap transition-all">✏️ Compose</button>
            <button @click="sendChatbotPrompt('What are the system features?')" class="px-3 py-1.5 bg-white dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-xl text-[10px] font-bold text-slate-700 dark:text-slate-300 hover:border-indigo-500 hover:text-indigo-500 whitespace-nowrap transition-all">⚡ Features</button>
        </div>

        <!-- Input Box -->
        <div class="p-3 bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-white/10 flex items-center gap-2">
            <input type="text" x-model="chatbotInput" @keydown.enter="sendChatbotMessage()" placeholder="Ask AI Chatbot..." class="flex-1 px-4 py-2.5 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl text-xs font-bold text-slate-800 dark:text-white placeholder-slate-400 outline-none focus:border-indigo-500 transition-all">
            <button @click="sendChatbotMessage()" class="p-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl shadow-md transition-all active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </div>
    </div>

    <!-- User Management Modal (Unified for Create & Edit) -->
    <div x-show="isUserModalOpen" x-cloak x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-slate-900/60 backdrop-blur-md">
        
        <div @click.away="isUserModalOpen = false"
            class="w-full max-w-xl bg-white dark:bg-slate-900 rounded-[3rem] overflow-hidden shadow-2xl border border-slate-200 dark:border-white/10 animate-slide-up">
            
            <div class="px-10 py-6 border-b border-slate-100 dark:border-white/10 flex items-center justify-between bg-slate-50/50 dark:bg-white/5">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 flex items-center justify-center text-indigo-500">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5c-1.1 0-2 .9-2 2v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white tracking-tight uppercase" x-text="userModalMode === 'create' ? 'Create New Member' : 'Edit Member Details'"></h3>
                        <p class="text-[10px] text-slate-500 font-black uppercase tracking-widest" x-text="userModalMode === 'create' ? 'Add a new member to your workspace' : 'Update existing member information'"></p>
                    </div>
                </div>
                <button @click="isUserModalOpen = false" class="p-3 hover:bg-white/10 rounded-2xl text-slate-400 transition-all">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div class="px-10 pb-10 pt-6">
                <!-- Create Form -->
                <form x-show="userModalMode === 'create'" method="POST" action="{{ route('users.store') }}" class="space-y-6">
                    @csrf
                    <input type="hidden" name="redirect_to" value="/">
                    
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Full Name</label>
                            <input type="text" name="name" required autocomplete="new-password" class="w-full px-6 py-4 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-bold text-slate-800 dark:text-white shadow-inner" placeholder="Johnathan Doe">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Email Address</label>
                            <input type="email" name="email" required autocomplete="new-password" class="w-full px-6 py-4 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-bold text-slate-800 dark:text-white shadow-inner" placeholder="john@nexus.io">
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Password</label>
                            <input type="password" name="password" required autocomplete="new-password" class="w-full px-6 py-4 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-bold text-slate-800 dark:text-white shadow-inner" placeholder="••••••••">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Confirm Password</label>
                            <input type="password" name="password_confirmation" required autocomplete="new-password" class="w-full px-6 py-4 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-bold text-slate-800 dark:text-white shadow-inner" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="pt-6 flex items-center gap-4">
                        <button type="button" @click="isUserModalOpen = false" class="flex-1 py-5 bg-white/5 hover:bg-white/10 text-slate-500 dark:text-slate-400 font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all border border-slate-200 dark:border-white/5">Cancel</button>
                        <button type="submit" class="flex-[2] py-5 bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">Register Member</button>
                    </div>
                </form>

                <!-- Edit Form -->
                <template x-if="userModalMode === 'edit'">
                    <form method="POST" :action="`{{ url('users') }}/${editingUser.id}`" class="space-y-6">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="redirect_to" value="/">
                        
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Full Name</label>
                                <input type="text" name="name" x-model="editingUser.name" required autocomplete="new-password" class="w-full px-6 py-4 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-bold text-slate-800 dark:text-white shadow-inner">
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Email Address</label>
                                <input type="email" name="email" x-model="editingUser.email" required autocomplete="new-password" class="w-full px-6 py-4 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-bold text-slate-800 dark:text-white shadow-inner">
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">New Password (Optional)</label>
                                <input type="password" name="password" autocomplete="new-password" class="w-full px-6 py-4 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-bold text-slate-800 dark:text-white shadow-inner" placeholder="••••••••">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Confirm New Password</label>
                                <input type="password" name="password_confirmation" autocomplete="new-password" class="w-full px-6 py-4 bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 rounded-2xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all text-sm font-bold text-slate-800 dark:text-white shadow-inner" placeholder="••••••••">
                            </div>
                        </div>

                        <div class="pt-6 flex items-center gap-4">
                            <button type="button" @click="isUserModalOpen = false" class="flex-1 py-5 bg-white/5 hover:bg-white/10 text-slate-500 dark:text-slate-400 font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all border border-slate-200 dark:border-white/5">Cancel</button>
                            <button type="submit" class="flex-[2] py-5 bg-indigo-600 hover:bg-indigo-500 text-white font-black uppercase tracking-widest text-[10px] rounded-2xl transition-all shadow-xl shadow-indigo-600/30 transform active:scale-95">Update Information</button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </div>

    <!-- Alpine.js Application -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        function mailApp() {
            return {
                activeFolder: 'inbox',
                activeView: 'mail',
                isUserModalOpen: false,
                userModalMode: 'create', // 'create' or 'edit'
                editingUser: { id: null, name: '', email: '' },
                selectedMailId: null,
                isComposeOpen: false,
                isComposeMaximized: false,
                receiver_email: '',
                subject: '',
                body: '',
                labels: [
                    { name: 'Work', color: 'bg-emerald-500' },
                    { name: 'Personal', color: 'bg-blue-500' },
                    { name: 'Clients', color: 'bg-purple-500' },
                    { name: 'Priority', color: 'bg-rose-500' }
                ],
                composeLabels: [],
                isFocusMode: false,
                showSuccessToast: false,
                isSendingMail: false,
                isChatbotOpen: false,
                isChatbotTyping: false,
                chatbotInput: '',
                chatbotMessages: [
                    {
                        sender: 'bot',
                        text: "👋 Hi! I'm AI Chatbot. Ask me anything about sending emails, attachments, searching, or navigation!",
                        time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                    }
                ],
                searchQuery: '',
                activeFilter: 'all',
                isDateDropdownOpen: false,
                isCustomDateModalOpen: false,
                customStartDate: '',
                customEndDate: '',
                isPageLoaded: false,
                storageUsage: 15,
                templates: [
                    {
                        id: 1,
                        title: 'Welcome Template',
                        subject: 'Welcome to Our Service',
                        body: 'Hello @{{name}},\n\nThank you for joining us.',
                    },
                    {
                        id: 2,
                        title: 'Invoice Reminder',
                        subject: 'Your Invoice is Due',
                        body: 'Dear @{{name}},\n\nPlease find your invoice attached.',
                    }
                ],
                folders: [
                    { id: 'inbox', name: 'Inbox', icon: 'inbox', unread: 3 },
                    { id: 'sent', name: 'Sent', icon: 'send', unread: 0 },
                    { id: 'starred', name: 'Starred', icon: 'star', unread: 0 },
                    { id: 'drafts', name: 'Drafts', icon: 'draft', unread: 1 },
                    { id: 'trash', name: 'Trash', icon: 'trash', unread: 0 }
                ],
                mails: [],
                currentPage: 1,
                perPage: 10,
                get totalPages() {
                    return Math.ceil(this.filteredMails.length / this.perPage) || 1;
                },
                get paginatedMails() {
                    const start = (this.currentPage - 1) * this.perPage;
                    return this.filteredMails.slice(start, start + this.perPage);
                },
                nextPage() {
                    if (this.currentPage < this.totalPages) this.currentPage++;
                },
                prevPage() {
                    if (this.currentPage > 1) this.currentPage--;
                },
                selectedFiles: [],
                handleFileSelect(event) {
                    if (event.target.files && event.target.files.length > 0) {
                        const files = Array.from(event.target.files);
                        this.selectedFiles = [...this.selectedFiles, ...files];
                    }
                },
                removeSelectedFile(index) {
                    this.selectedFiles.splice(index, 1);
                },
                formatFileSize(bytes) {
                    if (!bytes) return '0 B';
                    const k = 1024;
                    const sizes = ['B', 'KB', 'MB', 'GB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
                },
                formatMailTime(mail) {
                    if (!mail) return '';
                    if (!mail.timestamp) return mail.time || '';
                    const date = new Date(mail.timestamp);
                    const now = new Date();
                    const isToday = date.toDateString() === now.toDateString();
                    const timeStr = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    if (isToday) {
                        return timeStr;
                    }
                    const isThisYear = date.getFullYear() === now.getFullYear();
                    const dateStr = isThisYear 
                        ? date.toLocaleDateString([], { month: 'short', day: 'numeric' })
                        : date.toLocaleDateString([], { month: 'short', day: 'numeric', year: 'numeric' });
                    return `${dateStr}, ${timeStr}`;
                },
                closeCompose() {
                    this.isComposeOpen = false;
                    setTimeout(() => {
                        this.receiver_email = '';
                        this.subject = '';
                        this.body = '';
                        this.selectedFiles = [];
                    }, 350);
                },
                sendChatbotPrompt(promptText) {
                    this.chatbotInput = promptText;
                    this.sendChatbotMessage();
                },
                sendChatbotMessage() {
                    const text = this.chatbotInput.trim();
                    if (!text || this.isChatbotTyping) return;

                    const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    this.chatbotMessages.push({ sender: 'user', text: text, time: time });
                    this.chatbotInput = '';
                    this.isChatbotTyping = true;

                    setTimeout(() => {
                        const replyText = this.getPredefinedResponse(text);
                        const replyTime = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                        this.chatbotMessages.push({ sender: 'bot', text: replyText, time: replyTime });
                        this.isChatbotTyping = false;
                    }, 700);
                },
                getPredefinedResponse(query) {
                    const q = query.toLowerCase();

                    if (q.includes('attach') || q.includes('file') || q.includes('pdf') || q.includes('doc')) {
                        return "📎 To attach files, open the Compose Message window and click the paperclip button on the right side. You can attach multiple files (PDFs, images, documents) up to 20MB per mail!";
                    }
                    if (q.includes('compose') || q.includes('send') || q.includes('write') || q.includes('draft')) {
                        return "✏️ Click the '+ Compose' button on the left sidebar to open the email editor. Enter recipient, subject, body, and attachments, then click 'SEND MESSAGE'.";
                    }
                    if (q.includes('search') || q.includes('find') || q.includes('filter')) {
                        return "🔍 Use the search bar at the top to filter by sender or subject. You can also click date tags (Today, Last 7 Days, Starred, Attachments) to filter emails instantly.";
                    }
                    if (q.includes('dark') || q.includes('theme') || q.includes('mode')) {
                        return "🌙 You can toggle Light and Dark mode anytime using the theme icon in the top header bar!";
                    }
                    if (q.includes('sync') || q.includes('refresh') || q.includes('fetch') || q.includes('imap')) {
                        return "🔄 Click the Sync button in the header toolbar to trigger a real-time IMAP synchronization with your server.";
                    }
                    if (q.includes('page') || q.includes('pagination') || q.includes('per page')) {
                        return "📄 Use the pagination bar at the top (e.g. 1–10 of 25) to switch pages and select how many emails to view per page (10, 20, 50, 100).";
                    }
                    if (q.includes('hi') || q.includes('hello') || q.includes('hey')) {
                        return "Hello! I'm your AI assistant. How can I help you in your email workspace today?";
                    }
                    if (q.includes('help') || q.includes('feature') || q.includes('what can you do')) {
                        return "⚡ Nexus Mail Features:\n1. SMTP Email Dispatch\n2. Real-time File Attachments\n3. Gmail-Style Header Pagination\n4. Dynamic Date & Keyword Search\n5. Dark & Light Theme Modes\n6. Automatic IMAP Inbox Sync";
                    }
                    return "🤖 I'm AI Chatbot assistant running in offline demo mode. Try asking about 'attachments', 'compose', 'search', 'pagination', 'sync', or 'features'!";
                },
                async init() {
                    this.$watch('searchQuery', () => this.currentPage = 1);
                    this.$watch('activeFolder', () => this.currentPage = 1);
                    this.$watch('activeFilter', () => this.currentPage = 1);
                    this.$watch('isComposeOpen', (value) => {
                        if (value) this.isChatbotOpen = false;
                    });
                    this.$watch('isChatbotOpen', (value) => {
                        if (value) this.closeCompose();
                    });
                    this.$watch('selectedMailId', (value) => {
                        if (!value) this.isFocusMode = false;
                    });
                    try {
                        const response = await fetch('/mails/all', {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin'
                        });
                        
                        if (response.ok) {
                            const resData = await response.json();
                            if (resData.success && resData.data) {
                                this.mails = resData.data;
                            }
                        }
                    } catch (e) {
                        console.error('Error fetching mails', e);
                    } finally {
                        this.isPageLoaded = true;
                    }
                },
                async syncMails() {
                    this.isPageLoaded = false;
                    try {
                        const response = await fetch('/mails/sync', {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin'
                        });
                        
                        if (response.ok) {
                            const resData = await response.json();
                            if (resData.success && resData.data) {
                                this.mails = resData.data;
                            }
                        }
                    } catch (e) {
                        console.error('Error syncing mails', e);
                    } finally {
                        this.isPageLoaded = true;
                    }
                },
                getIcon(type) {
                    const icons = {
                        inbox: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>',
                        send: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>',
                        star: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
                        draft: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>',
                        trash: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>'
                    };
                    return icons[type] || '';
                },
                get filteredMails() {
                    return this.mails.filter(mail => {
                        const inFolder = mail.folder === this.activeFolder;
                        const matchesSearch = mail.sender.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                            mail.subject.toLowerCase().includes(this.searchQuery.toLowerCase());

                        let matchesFilter = true;
                        if (this.activeFilter === 'unread') matchesFilter = !mail.isRead;
                        if (this.activeFilter === 'starred') matchesFilter = mail.isFavorite;
                        if (this.activeFilter === 'attachments') matchesFilter = mail.hasAttachments;

                        // Date filters
                        if (this.activeFilter === 'today') {
                            const startOfDay = new Date().setHours(0, 0, 0, 0);
                            matchesFilter = mail.timestamp >= startOfDay;
                        }
                        if (this.activeFilter === 'week') {
                            const lastWeek = new Date().getTime() - (7 * 24 * 60 * 60 * 1000);
                            matchesFilter = mail.timestamp >= lastWeek;
                        }
                        if (this.activeFilter === 'month') {
                            const lastMonth = new Date().getTime() - (30 * 24 * 60 * 60 * 1000);
                            matchesFilter = mail.timestamp >= lastMonth;
                        }
                        if (this.activeFilter === 'custom') {
                            if (this.customStartDate && this.customEndDate) {
                                const start = new Date(this.customStartDate).setHours(0, 0, 0, 0);
                                const end = new Date(this.customEndDate).setHours(23, 59, 59, 999);
                                matchesFilter = mail.timestamp >= start && mail.timestamp <= end;
                            }
                        }

                        return inFolder && matchesSearch && matchesFilter;
                    });
                },
                get selectedMail() {
                    return this.mails.find(mail => mail.id === this.selectedMailId);
                },
                selectMail(mail) {
                    this.selectedMailId = mail.id;
                    if (!mail.isRead) {
                        mail.isRead = true; // Optimistic update
                        fetch(`/mails/${mail.id}/read`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin'
                        }).catch(e => console.error('Error marking mail as read:', e));
                    }
                },
                replyToMail(mail) {
                    if (!mail) return;
                    this.receiver_email = mail.sender === 'Me' ? mail.receiver : mail.sender;
                    const cleanSubject = mail.subject || '';
                    this.subject = cleanSubject.toLowerCase().startsWith('re:') ? cleanSubject : `Re: ${cleanSubject}`;
                    this.body = `\n\n-------------------\nOn ${mail.fullDate}, ${mail.sender} wrote:\n${mail.preview || ''}`;
                    this.isComposeOpen = true;
                },
                async sendMail(isQuickReply = false) {
                    if (this.isSendingMail) return;
                    this.isSendingMail = true;
                    try {
                        let toEmail = this.receiver_email;
                        if (isQuickReply && this.selectedMail) {
                            toEmail = this.selectedMail.sender === 'Me' ? this.selectedMail.receiver : this.selectedMail.sender;
                        }
                        
                        const quickReplyText = (isQuickReply && this.$refs.quickReplyInput) ? this.$refs.quickReplyInput.value.trim() : '';
                        if (isQuickReply && !quickReplyText) {
                            alert('Please type a reply message before sending.');
                            this.isSendingMail = false;
                            return;
                        }

                        const subjectText = this.subject || (isQuickReply && this.selectedMail ? (this.selectedMail.subject.toLowerCase().startsWith('re:') ? this.selectedMail.subject : `Re: ${this.selectedMail.subject}`) : '');
                        const bodyText = (isQuickReply ? quickReplyText : this.body) || '';

                        function getCookie(name) {
                            const value = `; ${document.cookie}`;
                            const parts = value.split(`; ${name}=`);
                            if (parts.length === 2) return decodeURIComponent(parts.pop().split(';').shift());
                            return '';
                        }

                        const formData = new FormData();
                        formData.append('receiver_email', toEmail);
                        formData.append('subject', subjectText);
                        formData.append('body', bodyText);
                        formData.append('is_draft', '0');

                        if (!isQuickReply && this.selectedFiles && this.selectedFiles.length > 0) {
                            for (let i = 0; i < this.selectedFiles.length; i++) {
                                formData.append('attachments[]', this.selectedFiles[i]);
                            }
                        }

                        const response = await fetch('/mails', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-XSRF-TOKEN': getCookie('XSRF-TOKEN')
                            },
                            body: formData,
                            credentials: 'same-origin'
                        });
                        
                        if (response.ok) {
                            const resData = await response.json().catch(() => ({}));
                            const newMail = resData.data || {};
                            
                            const mailObj = {
                                id: newMail.id || Date.now(),
                                sender: 'Me',
                                receiver: toEmail,
                                subject: subjectText || '(No Subject)',
                                preview: bodyText ? bodyText.substring(0, 100) + '...' : '',
                                body: bodyText || '',
                                time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                                fullDate: new Date().toLocaleString(),
                                timestamp: new Date().getTime(),
                                isRead: true,
                                isFavorite: false,
                                hasAttachments: newMail.has_attachments || (!isQuickReply && this.selectedFiles && this.selectedFiles.length > 0),
                                attachments: newMail.attachments || [],
                                folder: 'sent',
                                tags: []
                            };
                            this.mails.unshift(mailObj);

                            this.showSuccessToast = true;
                            if (isQuickReply && this.$refs.quickReplyInput) {
                                this.$refs.quickReplyInput.value = '';
                            } else {
                                this.closeCompose();
                            }
                            
                            setTimeout(() => this.showSuccessToast = false, 4000);
                        } else {
                            const errorData = await response.json().catch(() => ({}));
                            alert(errorData.message || 'Failed to send reply.');
                        }
                    } catch (error) {
                        console.error(error);
                        alert('Error sending mail: ' + error.message);
                    } finally {
                        this.isSendingMail = false;
                    }
                }
            }
        }
    </script>
</body>

</html>