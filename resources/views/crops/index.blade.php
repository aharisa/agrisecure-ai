<x-app-layout>

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold">
                🌱 Crop Management
            </h1>

            <p class="text-gray-500 mt-2">
                Manage all registered crops.
            </p>

        </div>

        <a href="{{ route('crops.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold">

            + Add Crop

        </a>

    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
<form method="GET" action="{{ route('crops.index') }}" class="mb-6">

    <div class="flex gap-3">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search crops..."
            class="border rounded-xl px-4 py-2 w-full">

        <button
            class="bg-green-600 text-white px-6 rounded-xl">

            Search

        </button>

    </div>

</form>
        <table class="w-full">

            <thead class="bg-green-600 text-white">

                <tr>

                    <th class="p-4 text-left">Crop Name</th>

                    <th class="p-4 text-left">Farm</th>

                    <th class="p-4 text-left">Type</th>

                    <th class="p-4 text-left">Growth Stage</th>

                    <th class="p-4 text-left">Status</th>

                    <th class="p-4 text-center">Actions</th>

                </tr>

            </thead>

            <tbody>

            @forelse($crops as $crop)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4">

                        {{ $crop->crop_name }}

                    </td>

                    <td class="p-4">

                        {{ $crop->farm->farm_name ?? '-' }}

                    </td>

                    <td class="p-4">

                        {{ $crop->crop_type }}

                    </td>

                    <td class="p-4">

                        {{ $crop->growth_stage }}

                    </td>

                    <td class="p-4">

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                            {{ ucfirst($crop->status) }}

                        </span>

                    </td>

                    <td class="p-4 text-center space-x-2">

                        <a href="{{ route('crops.show',$crop) }}"
                           class="text-blue-600">

                            View

                        </a>

                        <a href="{{ route('crops.edit',$crop) }}"
                           class="text-yellow-600">

                            Edit

                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center py-10">

                        No crops found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

        <div class="p-6">

            {{ $crops->links() }}

        </div>

    </div>

</x-app-layout>