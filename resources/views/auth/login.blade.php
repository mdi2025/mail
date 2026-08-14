<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" :class="{ 'dark': darkMode }" x-data="{ darkMode: true }"
    x-init="darkMode = JSON.parse(localStorage.getItem('darkMode')) ?? true; $watch('darkMode', val => localStorage.setItem('darkMode', val))">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nexus | Secure Login</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><defs><linearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'><stop offset='0%25' stop-color='%236366f1'/><stop offset='100%25' stop-color='%232563eb'/></linearGradient></defs><circle cx='16' cy='16' r='16' fill='url(%23g)'/><path d='M22 12l-8.97 5.7c-.63.4-1.43.4-2.06 0L2 12M2 9v11a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2H4a2 2 0 00-2 2z' transform='translate(4,3)' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/></svg>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                        outfit: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        slate: { 950: '#020617' }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        :root {
            --glass-bg: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(0, 0, 0, 0.05);
        }

        .dark {
            --glass-bg: rgba(15, 23, 42, 0.7);
            --glass-border: rgba(255, 255, 255, 0.05);
        }

        .glass {
            background: var(--glass-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--glass-border);
        }

        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</head>

<body
    class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-200 antialiased font-sans transition-colors duration-500 min-h-screen flex items-center justify-center p-6 overflow-hidden">

    <!-- Animated Background Blobs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div
            class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-indigo-600/15 blur-[120px] rounded-full animate-blob">
        </div>
        <div
            class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-blue-600/15 blur-[120px] rounded-full animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute top-[20%] right-[10%] w-[30%] h-[30%] bg-purple-600/10 blur-[100px] rounded-full animate-blob animation-delay-4000">
        </div>
    </div>

    <!-- Theme Toggle Wrapper -->
    <div class="fixed top-8 right-8 z-50">
        <button @click="darkMode = !darkMode"
            class="p-3 rounded-2xl bg-white/10 dark:bg-slate-900/40 glass text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-indigo-400 transition-all shadow-xl">
            <svg x-show="!darkMode" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
            </svg>
            <svg x-show="darkMode" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

    <!-- Login Card -->
    <main class="w-full max-w-[400px] relative z-10" 
        x-data="{ loading: false, exiting: false }"
        :class="exiting ? 'opacity-0 scale-95 blur-xl transition-all duration-700 ease-in-out' : 'animate-fade-in transition-all duration-700'"
    >
        <div
            class="glass rounded-[2rem] p-8 md:p-10 shadow-[0_32px_64px_-16px_rgba(0,0,0,0.1)] dark:shadow-[0_32px_64px_-16px_rgba(0,0,0,0.5)]">

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Logo -->
            <div class="flex flex-col items-center mb-8 text-center">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-indigo-500/25 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                        class="text-white">
                        <rect width="20" height="16" x="2" y="4" rx="2" />
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                    </svg>
                </div>
                <h1
                    class="text-2xl font-outfit font-bold tracking-tight text-slate-900 dark:text-white uppercase italic">
                    <span class="text-indigo-600 dark:text-indigo-400 font-light">MAIL</span></h1>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 font-medium">Welcome back to premium communication</p>
            </div>

            <form method="POST" action="{{ route('login') }}" @submit="loading = true" class="space-y-4">
                @csrf
                <div class="space-y-1 group">
                    <label for="email"
                        class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest ml-4 group-focus-within:text-indigo-500 transition-colors">Email
                        Address</label>
                    <div class="relative">
                        <div
                            class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            class="w-full pl-14 pr-6 py-3.5 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/5 rounded-[1.2rem] outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500/50 transition-all text-sm text-slate-900 dark:text-white font-medium placeholder-slate-400 dark:placeholder-slate-500"
                            placeholder="john@nexus.io">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-500 text-xs ml-4 font-semibold" />
                </div>

                <div class="space-y-1 group">
                    <div class="flex justify-between items-center px-4">
                        <label for="password"
                            class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest group-focus-within:text-indigo-500 transition-colors">Password</label>
                    </div>
                    <div class="relative">
                        <div
                            class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full pl-14 pr-6 py-3.5 bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/5 rounded-[1.2rem] outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500/50 transition-all text-sm text-slate-900 dark:text-white font-medium placeholder-slate-400 dark:placeholder-slate-500"
                            placeholder="••••••••">
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-500 text-xs ml-4 font-semibold" />
                    
                    <div class="flex justify-end px-4 mt-1">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-[9px] font-bold text-indigo-500 hover:text-indigo-400 dark:text-indigo-400 dark:hover:text-indigo-300 uppercase tracking-widest transition-all">Forgot password?</a>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3 px-2 py-1">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="w-4 h-4 rounded border-slate-300 dark:border-white/10 dark:bg-white/5 text-indigo-600 focus:ring-indigo-500/20">
                    <label for="remember_me"
                        class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 cursor-pointer">Remember this
                        device</label>
                </div>

                <button type="submit"
                    class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-[1.2rem] font-bold shadow-2xl shadow-indigo-600/30 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3"
                    :disabled="loading">
                    <span x-show="!loading" class="tracking-widest uppercase text-xs">Authorize Nexus</span>
                    <div x-show="loading"
                        class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                </button>

            </form>
        </div>

        <!-- Footer Links -->
        <div
            class="mt-8 flex justify-center gap-8 text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">
            <a href="#" class="hover:text-indigo-500 dark:hover:text-indigo-400 transition-colors">Privacy</a>
            <a href="#" class="hover:text-indigo-500 dark:hover:text-indigo-400 transition-colors">Terms</a>
            <a href="#" class="hover:text-indigo-500 dark:hover:text-indigo-400 transition-colors">Security</a>
        </div>
    </main>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>

</html>
