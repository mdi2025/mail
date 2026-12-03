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
        } catch (e) { }
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }

        /* Immediate background colors to prevent white flash before Tailwind loads */
        html.dark,
        html.dark body {
            background-color: #020617 !important;
        }

        html:not(.dark),
        html:not(.dark) body {
            background-color: #ffffff !important;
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
            background-color: #ffffff !important;
        }

        :root {
            --glass-bg: #ffffff;
            --glass-border: rgba(0, 0, 0, 0.08);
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
            background: #f1f5f9;
            border-left-color: #6366f1 !important;
        }

        .dark .mail-item-active {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.1) 0%, rgba(99, 102, 241, 0.02) 100%);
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
    class="bg-white text-slate-900 dark:bg-slate-950 dark:text-slate-200 antialiased font-sans selection:bg-indigo-500/30 selection:text-indigo-900 dark:selection:text-indigo-100 h-screen overflow-hidden transition-colors duration-500"
    x-data="mailApp()" x-init="init()">
    <x-preloader />

    @if (session('status'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            class="fixed top-6 right-6 z-[150] px-6 py-4 bg-emerald-600 text-white font-bold text-xs rounded-2xl shadow-2xl flex items-center gap-3 border border-emerald-400/30 animate-slide-up">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                <polyline points="22 4 12 14.01 9 11.01" />
            </svg>
            <span>{{ session('status') }}</span>
            <button @click="show = false" class="ml-2 hover:opacity-70">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Background Decorative Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none hidden dark:block">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-600/10 blur-[120px] rounded-full"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-blue-600/10 blur-[120px] rounded-full"></div>
    </div>

    <div class="relative flex h-full overflow-hidden backdrop-blur-3xl bg-white dark:bg-slate-950">

        <!-- Sidebar -->
        <aside x-show="!isFocusMode" x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="-translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-500" x-transition:leave-start="translate-x-0 opacity-100"
            x-transition:leave-end="-translate-x-full opacity-0"
            class="w-64 border-r border-slate-200 dark:border-white/5 flex flex-col bg-white dark:bg-slate-900/40">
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
                            <a href="{{ route('login') }}"
                                class="text-[10px] font-black uppercase tracking-widest text-indigo-500 hover:text-indigo-400 px-3 py-2 rounded-xl hover:bg-indigo-500/10 transition-all">Login</a>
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


                <button @click.stop="isComposeOpen = true"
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
                <button @click="activeView = 'emails'; selectedMailId = null; isComposeOpen = false"
                    :class="activeView === 'emails' ? 'bg-indigo-500/10 text-indigo-400' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all group">
                    <div
                        :class="activeView === 'emails' ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-300'">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Add Email</span>
                </button>
                <button @click="activeView = 'hosts'; selectedMailId = null; isComposeOpen = false"
                    :class="activeView === 'hosts' ? 'bg-indigo-500/10 text-indigo-400' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all group">
                    <div
                        :class="activeView === 'hosts' ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-300'">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="8" x="2" y="2" rx="2" ry="2" />
                            <rect width="20" height="8" x="2" y="14" rx="2" ry="2" />
                            <line x1="6" x2="6.01" y1="6" y2="6" />
                            <line x1="6" x2="6.01" y1="18" y2="18" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Mail Hosts</span>
                </button>
                <button @click="activeView = 'templates'; selectedMailId = null"
                    :class="activeView === 'templates' ? 'bg-indigo-500/10 text-indigo-400' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-200/50 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all group">
                    <div
                        :class="activeView === 'templates' ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-300'">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                            <polyline points="10 9 9 9 8 9" />
                        </svg>
                    </div>
                    <span class="font-medium text-sm">Templates</span>
                </button>

                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] px-4 mb-2 mt-8">Labels</div>
                <div class="px-3 space-y-1">
                    <template x-for="label in labels" :key="label.name">
                        <div @click="activeFilter = label.name; activeView = 'mail'; activeFolder = 'all'"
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
                        <div class="h-full bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full shadow-[0_0_8px_rgba(99,102,241,0.5)]"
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
                    <div @click.stop="isSettingsOpen = !isSettingsOpen"
                        class="flex items-center gap-3 px-3 py-3 rounded-2xl hover:bg-slate-200/50 dark:hover:bg-white/5 transition-all cursor-pointer group">
                        <div
                            class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500/20 to-purple-500/20 border border-indigo-500/20 flex items-center justify-center text-indigo-400 font-bold shadow-lg relative">
                            {{ Auth::check() ? strtoupper(substr(Auth::user()->name, 0, 2)) : 'G' }}
                            <div
                                class="absolute -bottom-1 -right-1 w-3.5 h-3.5 {{ Auth::check() ? 'bg-emerald-500' : 'bg-slate-400' }} border-2 border-slate-50 dark:border-slate-900 rounded-full shadow-lg">
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">
                                {{ Auth::user()->name ?? 'Guest User' }}
                            </p>
                            <p class="text-[10px] text-slate-500 font-medium truncate uppercase tracking-wider">
                                {{ Auth::check() ? 'Pro Account' : 'Limited Access' }}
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
                            <a href="#"
                                @click.prevent="activeView = 'emails'; isSettingsOpen = false; selectedMailId = null; isComposeOpen = false"
                                class="flex items-center gap-3 px-3 py-3 rounded-2xl text-slate-700 dark:text-slate-300 hover:bg-indigo-500/10 hover:text-indigo-600 dark:hover:text-indigo-400 transition-all group">
                                <div
                                    class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-500 group-hover:scale-110 transition-transform shadow-sm">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                        <polyline points="22,6 12,13 2,6" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-bold tracking-tight">Add Email</div>
                                    <div class="text-[10px] text-slate-500 font-medium tracking-wide">Manage corporate
                                        email addresses</div>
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
            class="flex-1 border-r border-slate-200 dark:border-white/5 flex flex-col bg-white dark:bg-slate-950/20 overflow-hidden relative">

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
                        <div x-show="filteredMails.length > 0"
                            class="flex items-center gap-2.5 px-3.5 py-2 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/5 rounded-2xl flex-shrink-0 shadow-sm">
                            <span
                                class="text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap select-none">
                                <span class="font-bold text-slate-900 dark:text-white"
                                    x-text="((currentPage - 1) * perPage) + 1"></span>–<span
                                    class="font-bold text-slate-900 dark:text-white"
                                    x-text="Math.min(currentPage * perPage, filteredMails.length)"></span>
                                <span class="text-slate-400 font-normal mx-0.5">of</span>
                                <span class="font-bold text-slate-900 dark:text-white"
                                    x-text="filteredMails.length"></span>
                            </span>

                            <div class="h-4 w-px bg-slate-300 dark:bg-white/10 mx-0.5"></div>

                            <div class="flex items-center gap-1">
                                <button @click="prevPage()" :disabled="currentPage <= 1"
                                    :class="currentPage <= 1 ? 'opacity-25 cursor-not-allowed text-slate-400 dark:text-slate-600' : 'hover:bg-indigo-600/10 hover:text-indigo-500 dark:hover:text-indigo-400 text-slate-700 dark:text-slate-200 active:scale-90'"
                                    class="p-1.5 rounded-xl transition-all flex items-center justify-center"
                                    title="Previous page">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="15 18 9 12 15 6"></polyline>
                                    </svg>
                                </button>
                                <button @click="nextPage()" :disabled="currentPage >= totalPages"
                                    :class="currentPage >= totalPages ? 'opacity-25 cursor-not-allowed text-slate-400 dark:text-slate-600' : 'hover:bg-indigo-600/10 hover:text-indigo-500 dark:hover:text-indigo-400 text-slate-700 dark:text-slate-200 active:scale-90'"
                                    class="p-1.5 rounded-xl transition-all flex items-center justify-center"
                                    title="Next page">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button @click="syncMails()" :disabled="isSyncingMails"
                            :class="isSyncingMails ? 'opacity-75 cursor-not-allowed' : ''"
                            class="p-3 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/5 rounded-2xl hover:bg-indigo-500 hover:border-indigo-500 hover:text-white transition-all text-slate-500 group flex-shrink-0"
                            title="Refresh Mails">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round"
                                :class="isSyncingMails ? 'animate-spin text-indigo-500 dark:text-indigo-400' : 'group-hover:rotate-180 transition-transform duration-500'">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                        </button>
                    </div>

                    <!-- Filter Chips -->
                    <div class="flex items-center gap-2 mt-6 flex-wrap relative z-30 pb-2">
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
                            <button @click.stop="isDateDropdownOpen = !isDateDropdownOpen"
                                :class="['today', 'week', 'month', 'older_month', 'older_6months', 'custom'].includes(activeFilter) ? 'bg-indigo-600/10 text-indigo-400 border-indigo-500/30' : 'bg-slate-100 dark:bg-white/5 text-slate-500 border-transparent'"
                                class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all flex items-center gap-2 border whitespace-nowrap">
                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                </svg>
                                <span x-text="getDateFilterLabel()"></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>
                            <div x-show="isDateDropdownOpen" @click.away="isDateDropdownOpen = false" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                class="absolute top-full left-0 mt-2 w-52 rounded-2xl shadow-xl border border-slate-200 dark:border-white/10 z-50 p-2 overflow-hidden bg-white dark:bg-slate-900">
                                <button @click="activeFilter = 'all'; isDateDropdownOpen = false"
                                    :class="activeFilter === 'all' ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-500/10 font-black' : 'text-slate-600 dark:text-slate-400 font-bold'"
                                    class="w-full text-left px-4 py-2.5 text-[10px] uppercase tracking-widest hover:bg-indigo-500/10 rounded-xl transition-all flex items-center justify-between">
                                    <span>Anytime</span>
                                    <span x-show="activeFilter === 'all'" class="text-indigo-500 font-bold">✓</span>
                                </button>
                                <button @click="activeFilter = 'today'; isDateDropdownOpen = false"
                                    :class="activeFilter === 'today' ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-500/10 font-black' : 'text-slate-600 dark:text-slate-400 font-bold'"
                                    class="w-full text-left px-4 py-2.5 text-[10px] uppercase tracking-widest hover:bg-indigo-500/10 rounded-xl transition-all flex items-center justify-between">
                                    <span>Today</span>
                                    <span x-show="activeFilter === 'today'" class="text-indigo-500 font-bold">✓</span>
                                </button>
                                <button @click="activeFilter = 'week'; isDateDropdownOpen = false"
                                    :class="activeFilter === 'week' ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-500/10 font-black' : 'text-slate-600 dark:text-slate-400 font-bold'"
                                    class="w-full text-left px-4 py-2.5 text-[10px] uppercase tracking-widest hover:bg-indigo-500/10 rounded-xl transition-all flex items-center justify-between">
                                    <span>Last 7 Days</span>
                                    <span x-show="activeFilter === 'week'" class="text-indigo-500 font-bold">✓</span>
                                </button>
                                <button @click="activeFilter = 'month'; isDateDropdownOpen = false"
                                    :class="activeFilter === 'month' ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-500/10 font-black' : 'text-slate-600 dark:text-slate-400 font-bold'"
                                    class="w-full text-left px-4 py-2.5 text-[10px] uppercase tracking-widest hover:bg-indigo-500/10 rounded-xl transition-all flex items-center justify-between">
                                    <span>Last 30 Days</span>
                                    <span x-show="activeFilter === 'month'" class="text-indigo-500 font-bold">✓</span>
                                </button>
                                <button @click="activeFilter = 'older_month'; isDateDropdownOpen = false"
                                    :class="activeFilter === 'older_month' ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-500/10 font-black' : 'text-slate-600 dark:text-slate-400 font-bold'"
                                    class="w-full text-left px-4 py-2.5 text-[10px] uppercase tracking-widest hover:bg-indigo-500/10 rounded-xl transition-all flex items-center justify-between">
                                    <span>Older than 1 Month</span>
                                    <span x-show="activeFilter === 'older_month'"
                                        class="text-indigo-500 font-bold">✓</span>
                                </button>
                                <button @click="activeFilter = 'older_6months'; isDateDropdownOpen = false"
                                    :class="activeFilter === 'older_6months' ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-500/10 font-black' : 'text-slate-600 dark:text-slate-400 font-bold'"
                                    class="w-full text-left px-4 py-2.5 text-[10px] uppercase tracking-widest hover:bg-indigo-500/10 rounded-xl transition-all flex items-center justify-between">
                                    <span>Older than 6 Months</span>
                                    <span x-show="activeFilter === 'older_6months'"
                                        class="text-indigo-500 font-bold">✓</span>
                                </button>
                                <div class="border-t border-slate-200 dark:border-white/5 my-1"></div>
                                <button @click.stop="isCustomDateModalOpen = true; isDateDropdownOpen = false"
                                    :class="activeFilter === 'custom' ? 'text-indigo-600 dark:text-indigo-400 bg-indigo-500/10 font-black' : 'text-indigo-500 font-bold'"
                                    class="w-full text-left px-4 py-2.5 text-[10px] uppercase tracking-widest hover:bg-indigo-500/10 rounded-xl transition-all flex items-center justify-between">
                                    <span>Custom Range...</span>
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
                    <template x-for="mail in paginatedMails" :key="mail.thread_id || mail.id">
                        <div @click="selectMail(mail.latestMail || mail)"
                            :class="selectedMailId === (mail.latestMail ? mail.latestMail.id : mail.id) ? 'mail-item-active' : 'hover:bg-indigo-500/5 hover:border-l-indigo-500/30'"
                            class="p-6 border-b border-white/5 cursor-pointer transition-all border-l-4 border-l-transparent relative overflow-hidden group/item">
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-indigo-500/0 via-indigo-500/0 to-indigo-500/[0.02] opacity-0 group-hover/item:opacity-100 transition-opacity pointer-events-none">
                            </div>
                            <div class="flex gap-3 items-center">
                                <!-- Star Button Component -->
                                <button @click.stop="toggleStar(mail)"
                                    class="p-1.5 rounded-xl hover:bg-amber-500/10 transition-all flex-shrink-0"
                                    :class="mail.isFavorite ? 'text-amber-400 dark:text-amber-400' : 'text-slate-400 dark:text-slate-500 hover:text-amber-400 dark:hover:text-amber-400 opacity-60 hover:opacity-100'"
                                    :title="mail.isFavorite ? 'Unstar message' : 'Star message'">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        :fill="mail.isFavorite ? 'currentColor' : 'none'" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                    </svg>
                                </button>

                                <!-- Avatar Component -->
                                <div class="flex-shrink-0 relative">
                                    <div
                                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-600/20 border border-indigo-500/20 flex items-center justify-center text-indigo-500 dark:text-indigo-400 font-bold text-sm">
                                        <span
                                            x-text="(mail.sender_name || mail.sender || 'U').charAt(0).toUpperCase()"></span>
                                    </div>
                                    <template x-if="!mail.isRead">
                                        <div
                                            class="absolute -top-1 -right-1 w-3 h-3 bg-indigo-500 border-2 border-white dark:border-slate-950 rounded-full shadow-sm shadow-indigo-500/50">
                                        </div>
                                    </template>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-center mb-1">
                                        <div class="flex items-center gap-2 min-w-0 truncate">
                                            <span
                                                :class="mail.isRead ? 'text-slate-600 dark:text-slate-400 font-medium' : 'text-slate-900 dark:text-white font-black'"
                                                class="text-[13px] truncate"
                                                x-text="mail.sender_name || mail.sender"></span>
                                            <template x-if="mail.threadCount > 1">
                                                <span
                                                    class="px-2 py-0.5 bg-indigo-500/10 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-300 rounded-md text-[10px] font-black border border-indigo-500/20 flex-shrink-0"
                                                    x-text="mail.threadCount"></span>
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
                        Showing <span class="font-bold text-slate-800 dark:text-slate-200"
                            x-text="((currentPage - 1) * perPage) + 1"></span>–<span
                            class="font-bold text-slate-800 dark:text-slate-200"
                            x-text="Math.min(currentPage * perPage, filteredMails.length)"></span>
                        of <span class="font-bold text-slate-800 dark:text-slate-200"
                            x-text="filteredMails.length"></span> messages
                    </span>

                    <div class="flex items-center gap-2">
                        <label class="text-[10px] uppercase font-bold text-slate-400">Per page:</label>
                        <select x-model.number="perPage" @change="currentPage = 1"
                            class="bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-[11px] font-bold px-2.5 py-1 rounded-xl border border-slate-200 dark:border-white/10 outline-none focus:ring-2 focus:ring-indigo-500/20 cursor-pointer shadow-sm">
                            <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100" :value="5">5
                            </option>
                            <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100" :value="10">10
                            </option>
                            <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100" :value="20">20
                            </option>
                            <option class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100" :value="50">50
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            @include("mail.partials.management-views")
        </main>

        @include("mail.partials.detail-pane")
        </main>

        @include("mail.partials.ai-chatbot")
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
                    <div class="absolute top-1/2 left-1/2 w-2 h-2 bg-indigo-500 rounded-full animate-ping opacity-75">
                    </div>
                    <div class="absolute top-1/4 left-1/3 w-1 h-1 bg-purple-500 rounded-full animate-bounce opacity-50">
                    </div>
                    <div
                        class="absolute bottom-1/4 right-1/3 w-1 h-1 bg-blue-500 rounded-full animate-bounce delay-75 opacity-50">
                    </div>
                </div>
                <div
                    class="px-8 py-4 bg-slate-900 dark:bg-white text-white dark:text-slate-900 rounded-3xl shadow-[0_20px_50px_rgba(79,70,229,0.3)] flex items-center gap-4 border border-white/10 dark:border-slate-900/10 scale-110">
                    <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </div>
                    <span class="font-bold text-sm tracking-wide">Message sent successfully!</span>
                </div>
            </div>
        </div>

        @include("mail.partials.compose-modal")
        @include("mail.partials.modals")
        @include("mail.partials.scripts")
</body>

</html>