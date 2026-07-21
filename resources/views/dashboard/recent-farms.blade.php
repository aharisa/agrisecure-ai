<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-xl font-bold">
            🌾 Recent Farms
        </h2>

        <a href="{{ route('farms.index') }}"
           class="text-green-600 font-semibold hover:underline">
            View All
        </a>

    </div>

    @php
        $farms = \App\Models\Farm::latest()->take(5)->get();
    @endphp

    @forelse($farms as $farm)

        <div class="flex justify-between items-center py-4 border-b">

            <div>

                <h3 class="font-semibold">
                    {{ $farm->farm_name }}
                </h3>

                <p class="text-sm text-gray-500">
                    {{ $farm->state ?? 'Unknown State' }},
                    {{ $farm->country ?? 'Nigeria' }}
                </p>

            </div>

            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                {{ ucfirst($farm->status ?? 'Active') }}
            </span>

        </div>

    @empty

        <div class="text-center py-10">

            <div class="text-5xl mb-3">
                🌾
            </div>

            <p class="text-gray-500">
                No farms added yet.
            </p>

            <a href="{{ route('farms.create') }}"
               class="inline-block mt-4 bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">

                Add Your First Farm

            </a>

        </div>

    @endforelse

</div>