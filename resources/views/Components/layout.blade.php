<!DOCTYPE html>
<html lang="en" class="scroll-smooth scroll-pt-18">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <link rel="icon" href="https://file.garden/akKwbN_l8hKnlUCW/Iza%20website/icon.webp">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400&display=swap">

    {{-- This is needed for mobile to work, however thinking of not including the mobile drop down? --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body>

<nav class="sticky top-0 z-50 bg-background shadow-md rounded-lg">
    <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
        <div class="relative flex h-16 items-center justify-between">
{{--            <div class="absolute inset-y-0 left-0 flex items-center sm:hidden">--}}
{{--                <!-- Mobile menu button-->--}}
{{--                <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-md p-2 text-white hover:bg-white/5 hover:text-white focus:outline-2 focus:-outline-offset-1 focus:outline-indigo-500">--}}
{{--                    <span class="absolute -inset-0.5"></span>--}}
{{--                    <span class="sr-only">Open main menu</span>--}}
{{--                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 in-aria-expanded:hidden">--}}
{{--                        <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />--}}
{{--                    </svg>--}}
{{--                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 not-in-aria-expanded:hidden">--}}
{{--                        <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />--}}
{{--                    </svg>--}}
{{--                </button>--}}
{{--            </div>--}}
            <div class="flex flex-1 items-center justify-center sm:items-stretch sm:justify-between">
                <a href="#illustrations" aria-current="page" class="rounded-2xl px-3 py-2 text-base font-medium text-text-red bg-primary">Illustrations</a>
                        <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
                <div class="flex items-center gap-2.5 sm:justify-between">
                    <a href="#" aria-current="page" class="rounded-2xl px-3 py-2 text-base font-medium text-text-red ">About</a>
                    <a href="#contact" aria-current="page" class="rounded-2xl px-3 py-2 text-base font-medium text-text-red bg-primary">Contact</a>
                </div>
            </div>
        </div>
    </div>

{{--    Mobile dropdown--}}
{{--    <el-disclosure id="mobile-menu" hidden class="block sm:hidden">--}}
{{--        <div class="space-y-1 px-2 pt-2 pb-3">--}}
{{--            <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->--}}
{{--            <a href="/" aria-current="page" class="block rounded-md bg-blue-500 px-3 py-2 text-base font-medium text-white">Dashboard</a>--}}
{{--            <a href="/test" class="block rounded-md bg-blue-500 px-3 py-2 text-base font-medium text-text hover:bg-white/10 hover:text-white">Test</a>--}}
{{--        </div>--}}
{{--    </el-disclosure>--}}
</nav>

<div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
    {{ $slot }}
</div>

</body>
</html>

