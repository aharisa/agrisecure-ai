<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>
        <label class="block font-semibold mb-2">Farm Name</label>
        <input type="text"
               name="farm_name"
               value="{{ old('farm_name', $farm->farm_name ?? '') }}"
               class="w-full rounded-xl border-gray-300"
               required>
    </div>

    <div>
        <label class="block font-semibold mb-2">Farm Code</label>
        <input type="text"
               name="farm_code"
               value="{{ old('farm_code', $farm->farm_code ?? '') }}"
               class="w-full rounded-xl border-gray-300">
    </div>

    <div>
        <label class="block font-semibold mb-2">Country</label>
        <input type="text"
               name="country"
               value="{{ old('country', $farm->country ?? 'Nigeria') }}"
               class="w-full rounded-xl border-gray-300"
               required>
    </div>

    <div>
        <label class="block font-semibold mb-2">State</label>
        <input type="text"
               name="state"
               value="{{ old('state', $farm->state ?? '') }}"
               class="w-full rounded-xl border-gray-300">
    </div>

    <div>
        <label class="block font-semibold mb-2">LGA</label>
        <input type="text"
               name="lga"
               value="{{ old('lga', $farm->lga ?? '') }}"
               class="w-full rounded-xl border-gray-300">
    </div>

    <div>
        <label class="block font-semibold mb-2">Ward</label>
        <input type="text"
               name="ward"
               value="{{ old('ward', $farm->ward ?? '') }}"
               class="w-full rounded-xl border-gray-300">
    </div>

    <div class="md:col-span-2">
        <label class="block font-semibold mb-2">Farm Address</label>
        <textarea
            name="address"
            rows="3"
            class="w-full rounded-xl border-gray-300">{{ old('address', $farm->address ?? '') }}</textarea>
    </div>

    <div>
        <label class="block font-semibold mb-2">Latitude</label>
        <input type="number"
               step="any"
               name="latitude"
               value="{{ old('latitude', $farm->latitude ?? '') }}"
               class="w-full rounded-xl border-gray-300">
    </div>

    <div>
        <label class="block font-semibold mb-2">Longitude</label>
        <input type="number"
               step="any"
               name="longitude"
               value="{{ old('longitude', $farm->longitude ?? '') }}"
               class="w-full rounded-xl border-gray-300">
    </div>

    <div>
        <label class="block font-semibold mb-2">Farm Size</label>
        <input type="number"
               step="0.01"
               name="farm_size"
               value="{{ old('farm_size', $farm->farm_size ?? '') }}"
               class="w-full rounded-xl border-gray-300">
    </div>

    <div>
        <label class="block font-semibold mb-2">Size Unit</label>
        <select name="size_unit"
                class="w-full rounded-xl border-gray-300">

            <option value="Hectares"
                @selected(old('size_unit', $farm->size_unit ?? '') == 'Hectares')>
                Hectares
            </option>

            <option value="Acres"
                @selected(old('size_unit', $farm->size_unit ?? '') == 'Acres')>
                Acres
            </option>

        </select>
    </div>

    <div>
        <label class="block font-semibold mb-2">Soil Type</label>
        <select name="soil_type"
                class="w-full rounded-xl border-gray-300">

            <option value="Clay">Clay</option>
            <option value="Loamy">Loamy</option>
            <option value="Sandy">Sandy</option>
            <option value="Silty">Silty</option>

        </select>
    </div>

    <div>
        <label class="block font-semibold mb-2">Irrigation</label>
        <select name="irrigation"
                class="w-full rounded-xl border-gray-300">

            <option value="Rain-fed">Rain-fed</option>
            <option value="Drip">Drip</option>
            <option value="Sprinkler">Sprinkler</option>
            <option value="Flood">Flood</option>

        </select>
    </div>

    <div>
        <label class="block font-semibold mb-2">Status</label>
        <select name="status"
                class="w-full rounded-xl border-gray-300">

            <option value="active">Active</option>
            <option value="inactive">Inactive</option>

        </select>
    </div>

</div>