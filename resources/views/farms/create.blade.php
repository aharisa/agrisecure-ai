<x-app-layout>

    <div class="max-w-5xl mx-auto">

        <div class="mb-8">

            <h1 class="text-3xl font-bold">
                🌾 Register New Farm
            </h1>

            <p class="text-gray-500 mt-2">
                Complete the form below to register a new farm.
            </p>

        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">

            <form action="{{ route('farms.store') }}" method="POST">

                @csrf

                @include('farms.form')

                <div class="mt-8 flex justify-end gap-4">

                    <a href="{{ route('farms.index') }}"
                       class="px-6 py-3 rounded-xl border border-gray-300 hover:bg-gray-100">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-semibold">

                        Save Farm

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>