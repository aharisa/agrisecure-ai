<x-app-layout>

    <div class="max-w-5xl mx-auto">

        <div class="mb-8">

            <h1 class="text-3xl font-bold">
                ✏️ Edit Farm
            </h1>

            <p class="text-gray-500 mt-2">
                Update farm information.
            </p>

        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">

            <form action="{{ route('farms.update', $farm) }}" method="POST">

                @csrf
                @method('PUT')

                @include('farms.form')

                <div class="mt-8 flex justify-end gap-4">

                    <a href="{{ route('farms.index') }}"
                       class="px-6 py-3 border rounded-xl hover:bg-gray-100">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-8 py-3 rounded-xl font-semibold">

                        Update Farm

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>