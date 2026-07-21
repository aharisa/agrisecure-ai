<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Farm --}}
    <div>
        <label class="block font-semibold mb-2">Farm</label>

        <select name="farm_id"
                class="w-full rounded-xl border-gray-300"
                required>

            <option value="">Select Farm</option>

            @foreach($farms as $farmItem)

                <option value="{{ $farmItem->id }}"
                    @selected(old('farm_id', $crop->farm_id ?? '') == $farmItem->id)>

                    {{ $farmItem->farm_name }}

                </option>

            @endforeach

        </select>
    </div>

    {{-- Crop Name --}}
    <div>
        <label class="block font-semibold mb-2">Crop Name</label>

        <input
            type="text"
            name="crop_name"
            value="{{ old('crop_name', $crop->crop_name ?? '') }}"
            class="w-full rounded-xl border-gray-300"
            required>
    </div>

    {{-- Crop Type --}}
    <div>
        <label class="block font-semibold mb-2">Crop Type</label>

        <select name="crop_type"
                class="w-full rounded-xl border-gray-300">

            <option value="Cereal">Cereal</option>
            <option value="Vegetable">Vegetable</option>
            <option value="Fruit">Fruit</option>
            <option value="Legume">Legume</option>
            <option value="Root Crop">Root Crop</option>
            <option value="Cash Crop">Cash Crop</option>

        </select>
    </div>

    {{-- Growth Stage --}}
    <div>
        <label class="block font-semibold mb-2">Growth Stage</label>

        <select name="growth_stage"
                class="w-full rounded-xl border-gray-300">

            <option value="Seed">Seed</option>
            <option value="Germination">Germination</option>
            <option value="Vegetative">Vegetative</option>
            <option value="Flowering">Flowering</option>
            <option value="Harvest">Harvest</option>

        </select>
    </div>

    {{-- Planting Date --}}
    <div>
        <label class="block font-semibold mb-2">
            Planting Date
        </label>

        <input
            type="date"
            name="planting_date"
            value="{{ old('planting_date', $crop->planting_date ?? '') }}"
            class="w-full rounded-xl border-gray-300">
    </div>

    {{-- Harvest Date --}}
    <div>
        <label class="block font-semibold mb-2">
            Expected Harvest
        </label>

        <input
            type="date"
            name="harvest_date"
            value="{{ old('harvest_date', $crop->harvest_date ?? '') }}"
            class="w-full rounded-xl border-gray-300">
    </div>

    {{-- Water --}}
    <div>
        <label class="block font-semibold mb-2">
            Water Requirement
        </label>

        <select name="water_requirement"
                class="w-full rounded-xl border-gray-300">

            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>

        </select>
    </div>

    {{-- Fertilizer --}}
    <div>
        <label class="block font-semibold mb-2">
            Fertilizer
        </label>

        <input
            type="text"
            name="fertilizer"
            value="{{ old('fertilizer', $crop->fertilizer ?? '') }}"
            class="w-full rounded-xl border-gray-300">
    </div>

    {{-- Status --}}
    <div>
        <label class="block font-semibold mb-2">
            Status
        </label>

        <select name="status"
                class="w-full rounded-xl border-gray-300">

            <option value="active">Active</option>
            <option value="inactive">Inactive</option>

        </select>
    </div>

</div>