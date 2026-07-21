<footer class="bg-white border-t border-gray-200 py-5 px-8">

    <div class="flex flex-col md:flex-row justify-between items-center">

        <p class="text-gray-500 text-sm">
            © {{ date('Y') }} AgriSecure AI. All rights reserved.
        </p>

        <div class="flex items-center gap-6 mt-3 md:mt-0">

            <span class="text-sm text-gray-500">
                Laravel {{ app()->version() }}
            </span>

            <span class="text-sm text-green-600 font-semibold">
                Powered by OpenAI GPT-5.6
            </span>

        </div>

    </div>

</footer>