<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ffmix · Stream Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-neutral-50 dark:bg-neutral-950 text-neutral-800 dark:text-neutral-100 antialiased">
    @include('components.splash-screen', ['duration' => 3000, 'version' => config('ffmix.version', '1.0.0')])
    <main class="mx-auto max-w-3xl px-4 py-10 pb-20">
        <header class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <img src="/logo.svg" alt="ffMix" width="140" height="35" />
                <span class="text-xs font-mono text-primary/70 dark:text-primary/60 ml-2" aria-label="Version {{ config('ffmix.version', '1.0.0') }}">v{{ config('ffmix.version', '1.0.0') }}</span>
            </div>
            <p class="text-sm text-neutral-500 dark:text-neutral-400">
                HLS capture · DSK overlay · live output
            </p>
        </header>

        @livewire('stream-dashboard')
    </main>

        @include('components.system-footer')
    @livewireScripts
</body>
</html>