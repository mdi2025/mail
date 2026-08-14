<style>
    @keyframes loading {
        0% { transform: translateX(-100%); }
        50% { transform: translateX(100%); }
        100% { transform: translateX(-100%); }
    }
</style>

<!-- Preloader Overlay -->
<div x-show="!isPageLoaded"
    class="preloader-overlay fixed inset-0 z-[200] bg-slate-50 dark:bg-slate-950 flex flex-col items-center justify-center transition-all duration-700"
    x-transition:leave="opacity-0 blur-3xl scale-125">
    <div class="relative items-center justify-center flex flex-col">
        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-indigo-500/30 animate-pulse">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                class="text-white">
                <rect width="20" height="16" x="2" y="4" rx="2" />
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
            </svg>
        </div>
        <div class="mt-8 flex flex-col items-center gap-2">
            <h1 class="text-xl font-outfit font-bold tracking-tight text-slate-900 dark:text-white italic">
                <span class="text-indigo-600 dark:text-indigo-400 font-light">MAIL</span>
            </h1>
            <div class="w-32 h-1 bg-slate-200 dark:bg-white/5 rounded-full overflow-hidden">
                <div class="h-full bg-indigo-500 w-1/3 animate-[loading_1.5s_infinite_ease-in-out]"></div>
            </div>
        </div>
    </div>
</div>
