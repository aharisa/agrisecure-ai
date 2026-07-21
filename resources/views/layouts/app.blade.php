<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AgriSecure AI') }}</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-gray-100 overflow-x-hidden">

<div class="min-h-screen bg-gray-100 lg:flex">

    {{-- Mobile Overlay --}}
    <div
        id="sidebarOverlay"
        class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden">
    </div>

    {{-- Desktop Sidebar --}}
    <div class="hidden lg:block w-72 flex-shrink-0">

        @include('layouts.sidebar')

    </div>

   

    {{-- Main Content --}}
   <div class="flex-1 min-w-0 flex flex-col lg:ml-40">

        {{-- Navbar --}}
        @include('layouts.navbar')

        <main class="flex-1 p-4 md:p-6 xl:p-8 lg:pl-8 overflow-x-hidden">

            @if(session('success'))

                <div class="mb-6 rounded-xl bg-green-100 border border-green-300 text-green-700 p-4">

                    {{ session('success') }}

                </div>

            @endif

            {{ $slot }}

        </main>

        {{-- Footer --}}
        @include('layouts.footer')

    </div>

</div>

</body>

</html>