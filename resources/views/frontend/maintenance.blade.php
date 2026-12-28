<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title }} · InnoPark IT</title>@vite(['resources/css/app.css'])</head>
<body class="bg-slate-950 text-white min-h-screen flex items-center justify-center p-6">
<div class="text-center max-w-lg">
 <img src="{{ asset('images/logo.svg') }}" alt="InnoPark IT" class="w-16 h-16 mx-auto rounded-2xl mb-6">
 <h1 class="text-3xl font-extrabold">{{ $title }}</h1>
 <p class="mt-3 text-slate-400">{{ $description }}</p>
 <p class="mt-6 text-sm text-slate-600 dark:text-slate-400">InnoPark IT · info@innoparkit.com · +8801712-916848</p>
</div></body></html>
