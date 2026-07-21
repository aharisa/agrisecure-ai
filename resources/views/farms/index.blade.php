<form method="GET" action="{{ route('farms.index') }}" class="mb-6">

    <div class="flex gap-3">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search farms..."
            class="border rounded-xl px-4 py-2 w-full">

        <button
            class="bg-green-600 text-white px-6 rounded-xl">

            Search

        </button>

    </div>

</form>

<x-app-layout>

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold">
                🌾 Farm Management
            </h1>

            <p class="text-gray-500 mt-2">
                Manage all registered farms in one place.
            </p>

        </div>

        <a href="{{ route('farms.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold">

            + Add Farm

        </a>

    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <table class="w-full">

            <thead class="bg-green-600 text-white">

                <tr>

                    <th class="text-left p-4">Farm Name</th>

                    <th class="text-left p-4">Country</th>

                    <th class="text-left p-4">State</th>

                    <th class="text-left p-4">Size</th>

                    <th class="text-left p-4">Status</th>

                    <th class="text-center p-4">Actions</th>

                </tr>

            </thead>

            <tbody>

            @forelse($farms as $farm)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4 font-semibold">
                        {{ $farm->farm_name }}
                    </td>

                    <td class="p-4">
                        {{ $farm->country }}
                    </td>

                    <td class="p-4">
                        {{ $farm->state }}
                    </td>

                    <td class="p-4">
                        {{ $farm->farm_size }} {{ $farm->size_unit }}
                    </td>

                    <td class="p-4">

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                            {{ ucfirst($farm->status) }}

                        </span>

                    </td>

                    <td class="p-4 text-center space-x-2">

                        <a href="{{ route('farms.show',$farm) }}"
                           class="text-blue-600 font-semibold">
                            View
                        </a>

                        <a href="{{ route('farms.edit',$farm) }}"
                           class="text-yellow-600 font-semibold">
                            Edit
                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center py-10">

                        No farms found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

        <div class="p-6">

            {{ $farms->links() }}

        </div>

    </div>

</x-app-layout>