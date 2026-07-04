<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mini College IMS Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-50 antialiased">

    <div class="min-h-screen flex flex-col">

        {{-- Top bar --}}
        <header class="border-b border-slate-200 bg-white/70 backdrop-blur">
            <div class="mx-auto max-w-6xl px-6 py-4 flex items-center justify-between">
                <span class="text-lg font-bold text-indigo-600">Mini College IMS</span>
                <nav class="flex items-center gap-6">
                    <span class="hidden sm:inline text-xs text-slate-400">Achievement Management Portal</span>
                    <a href="{{ route('register') }}" wire:navigate class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Register</a>
                </nav>
            </div>
        </header>

        {{-- Hero --}}
        <main class="flex-1 mx-auto max-w-6xl w-full px-6 py-16"
              x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">

            <div class="text-center mb-14"
                 x-show="show" x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0">
                <h1 class="text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                    Select Your Portal
                </h1>
                <p class="mt-4 text-lg text-slate-500">
                    Submit, review, and manage student achievements — all in one place.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">

                {{-- Student card --}}
                <div x-show="show" x-transition:enter="transition ease-out duration-500 delay-100"
                   x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                   class="group rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-900/5 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:ring-indigo-200">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.42A12.083 12.083 0 0121 12.5c0 2.755-1.03 5.27-2.75 7.17M12 14v7m0-7l-6.16-3.42A12.083 12.083 0 003 12.5c0 2.755 1.03 5.27 2.75 7.17" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">Student</h3>
                    <p class="mt-1 text-sm text-slate-500">Submit achievements and track your review status.</p>
                    <div class="mt-4 flex items-center gap-4">
                        <a href="{{ route('login', ['role' => 'student']) }}" wire:navigate
                           class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-700">
                            Log in <span class="ml-1 transition group-hover:translate-x-1">&rarr;</span>
                        </a>
                        <a href="{{ route('register') }}" wire:navigate
                           class="text-sm font-medium text-slate-400 underline decoration-dotted transition hover:text-slate-600">
                            New here? Register
                        </a>
                    </div>
                </div>

                {{-- Faculty card --}}
                <a href="{{ route('login', ['role' => 'faculty']) }}" wire:navigate
                   x-show="show" x-transition:enter="transition ease-out duration-500 delay-200"
                   x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                   class="group rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-900/5 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:ring-emerald-200">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">Faculty</h3>
                    <p class="mt-1 text-sm text-slate-500">Review submissions and approve or reject with remarks.</p>
                    <span class="mt-4 inline-flex items-center text-sm font-medium text-emerald-600">
                        Log in <span class="ml-1 transition group-hover:translate-x-1">&rarr;</span>
                    </span>
                </a>

                {{-- Admin card --}}
                <a href="{{ route('login', ['role' => 'admin']) }}" wire:navigate
                   x-show="show" x-transition:enter="transition ease-out duration-500 delay-300"
                   x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                   class="group rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-900/5 transition duration-200 hover:-translate-y-1 hover:shadow-lg hover:ring-slate-300">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-600 transition group-hover:bg-slate-800 group-hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">Admin</h3>
                    <p class="mt-1 text-sm text-slate-500">Manage student and faculty accounts across the portal.</p>
                    <span class="mt-4 inline-flex items-center text-sm font-medium text-slate-700">
                        Log in <span class="ml-1 transition group-hover:translate-x-1">&rarr;</span>
                    </span>
                </a>
            </div>
        </main>

        <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-400">
            Mini College IMS Portal &middot; Department Internship Project
        </footer>
    </div>

    @livewireScripts
</body>
</html>
