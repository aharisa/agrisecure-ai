<x-app-layout>

    <div class="max-w-5xl mx-auto">

        <div class="mb-8">

            <h1 class="text-3xl font-bold">
                🌱 Register New Crop
            </h1>

            <p class="text-gray-500 mt-2">
                Add a new crop and assign it to a farm.
            </p>

        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">

            <form action="{{ route('crops.store') }}" method="POST">

                @csrf

                @include('crops.form')

                <div class="mt-8 flex justify-end gap-4">

                    <a href="{{ route('crops.index') }}"
                       class="px-6 py-3 border rounded-xl hover:bg-gray-100">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-semibold">

                        Save Crop

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>