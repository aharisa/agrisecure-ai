<div class="bg-white rounded-2xl shadow-lg p-6">

    <div class="flex justify-between items-center mb-6">

        <h2 class="text-xl font-bold">
            🌱 Recent Crops
        </h2>

        <a href="{{ route('crops.index') }}"
           class="text-green-600 font-semibold hover:underline">
            View All
        </a>

    </div>

    @forelse($recentCrops as $crop)

        <div class="flex justify-between items-center py-4 border-b">

            <div>

                <h3 class="font-semibold">
                    {{ $crop->crop_name }}
                </h3>

                <p class="text-sm text-gray-500">

                    {{ $crop->farm->farm_name ?? 'No Farm' }}

                    •

                    {{ $crop->crop_type }}

                </p>

            </div>

            <span class="px-3 py-1 rounded-full text-sm
                {{ $crop->status == 'active'
                    ? 'bg-green-100 text-green-700'
                    : 'bg-red-100 text-red-700' }}">

                {{ ucfirst($crop->status) }}

            </span>

        </div>

    @empty

        <div class="text-center py-10">

            <div class="text-5xl mb-3">
                🌱
            </div>

            <p class="text-gray-500">
                No crops found.
            </p>

        </div>

    @endforelse

</div>