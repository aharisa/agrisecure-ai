<div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-green-700 via-green-600 to-emerald-500 shadow-xl">

    <div class="absolute right-0 top-0 w-64 h-64 bg-white/10 rounded-full -translate-y-24 translate-x-24"></div>
    <div class="absolute left-0 bottom-0 w-40 h-40 bg-white/5 rounded-full -translate-x-16 translate-y-16"></div>

    <div class="relative p-5 sm:p-8">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">

            <div class="flex-1">

                <h1 class="text-2xl sm:text-4xl font-bold text-white leading-tight">
                    👋 Welcome back,
                    <br class="sm:hidden">
                    {{ Auth::user()->name }}
                </h1>

                <p class="mt-3 text-green-100 text-sm sm:text-lg">
                    Smart farming starts with smart decisions powered by AI.
                </p>

                <div class="mt-6 flex flex-wrap gap-2">

                    <span class="bg-white/20 backdrop-blur px-3 py-2 rounded-xl text-xs sm:text-sm">
                        📅 {{ now()->format('d M Y') }}
                    </span>

                    <span class="bg-white/20 backdrop-blur px-3 py-2 rounded-xl text-xs sm:text-sm">
                        🌍 {{ Auth::user()->country ?? 'Nigeria' }}
                    </span>

                    <span class="bg-white/20 backdrop-blur px-3 py-2 rounded-xl text-xs sm:text-sm">
                        👨‍🌾 {{ ucfirst(Auth::user()->role ?? 'Farmer') }}
                    </span>

                </div>

            </div>

            <div class="flex flex-col items-center">

                <div class="text-6xl sm:text-8xl animate-bounce">
                    🌾
                </div>

                <p class="mt-3 text-green-100 text-center text-sm sm:text-base">
                    AI Powered Agriculture
                </p>

            </div>

        </div>

        <div class="mt-8 bg-white/10 backdrop-blur rounded-2xl p-5">

            <h3 class="font-bold text-lg sm:text-xl text-white mb-3">
                🤖 AI Insight
            </h3>

            <p class="text-green-100 text-sm sm:text-base leading-7">

                Welcome to AgriSecure AI.

                Your intelligent farming dashboard is ready.

                Start scanning crops, monitoring weather, tracking farm activities, and receiving AI-powered recommendations to improve productivity and protect your harvest.

            </p>

        </div>

    </div>

</div>