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
        <div class="flex h-16 items-center justify-center gap-2.5">
            <a href="#illustrations"
               class="rounded-2xl bg-primary px-3 py-2 font-medium text-text-red sm:mr-auto">
                Illustrations
            </a>

            <a href="#about"
               class="rounded-2xl bg-background px-3 py-2 font-medium text-text-red">
                About
            </a>

            <a href="#contact"
               class="rounded-2xl bg-primary px-3 py-2 font-medium text-text-red">
                Contact
            </a>
        </div>
    </div>
</nav>

<div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
    {{ $slot }}
</div>

</body>
</html>

