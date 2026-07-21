<x-app-layout>

    <div class="max-w-6xl mx-auto space-y-8">

        @if(session('success'))

            <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl">

                {{ session('success') }}

            </div>

        @endif

        <form action="{{ route('profile.update') }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="grid lg:grid-cols-3 gap-8">

                {{-- Left Card --}}
                <div class="bg-white rounded-2xl shadow-lg p-8 text-center">

                    <div class="w-32 h-32 rounded-full bg-green-100 mx-auto flex items-center justify-center text-6xl">

                        👨‍🌾

                    </div>

                    <h2 class="text-2xl font-bold mt-5">

                        {{ $user->name }}

                    </h2>

                    <p class="text-gray-500">

                        Farmer

                    </p>

                    <div class="mt-6">

                        <p class="text-sm text-gray-500">

                            Main Crop

                        </p>

                        <p class="font-semibold">

                            {{ $user->main_crop ?? 'Not Selected' }}

                        </p>

                    </div>

                    <div class="mt-4">

                        <p class="text-sm text-gray-500">

                            Experience

                        </p>

                        <p class="font-semibold">

                            {{ $user->experience_level }}

                        </p>

                    </div>

                </div>

                {{-- Right Side --}}
                <div class="lg:col-span-2 space-y-8">

                    {{-- Personal --}}
                    <div class="bg-white rounded-2xl shadow-lg p-8">

                        <h2 class="text-xl font-bold mb-6">

                            👤 Personal Information

                        </h2>

                        <div class="grid md:grid-cols-2 gap-6">

                            <div>

                                <label>Name</label>

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name',$user->name) }}"
                                    class="w-full border rounded-xl p-3 mt-2">

                            </div>

                            <div>

                                <label>Email</label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email',$user->email) }}"
                                    class="w-full border rounded-xl p-3 mt-2">

                            </div>

                            <div>

                                <label>Phone</label>

                                <input
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone',$user->phone) }}"
                                    class="w-full border rounded-xl p-3 mt-2">

                            </div>

                        </div>

                    </div>

                    {{-- Location --}}
                    <div class="bg-white rounded-2xl shadow-lg p-8">

                        <h2 class="text-xl font-bold mb-6">

                            📍 Location

                        </h2>

                        <div class="grid md:grid-cols-3 gap-6">

                            <div>

                                <label>Country</label>

                                <input
                                    type="text"
                                    name="country"
                                    value="{{ old('country',$user->country) }}"
                                    class="w-full border rounded-xl p-3 mt-2">

                            </div>

                            <div>

                                <label>State</label>

                                <input
                                    type="text"
                                    name="state"
                                    value="{{ old('state',$user->state) }}"
                                    class="w-full border rounded-xl p-3 mt-2">

                            </div>

                            <div>

                                <label>LGA</label>

                                <input
                                    type="text"
                                    name="lga"
                                    value="{{ old('lga',$user->lga) }}"
                                    class="w-full border rounded-xl p-3 mt-2">

                            </div>

                        </div>

                    </div>

                    {{-- Farm --}}
                    <div class="bg-white rounded-2xl shadow-lg p-8">

                        <h2 class="text-xl font-bold mb-6">

                            🌾 Farm Information

                        </h2>

                        <div class="grid md:grid-cols-2 gap-6">

                            <div>

                                <label>Main Crop</label>

                                <input
                                    type="text"
                                    name="main_crop"
                                    value="{{ old('main_crop',$user->main_crop) }}"
                                    class="w-full border rounded-xl p-3 mt-2">

                            </div>

                            <div>

                                <label>Farm Size</label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="farm_size"
                                    value="{{ old('farm_size',$user->farm_size) }}"
                                    class="w-full border rounded-xl p-3 mt-2">

                            </div>

                            <div>

                                <label>Farm Size Unit</label>

                                <select
                                    name="farm_size_unit"
                                    class="w-full border rounded-xl p-3 mt-2">

                                    <option value="hectares" @selected($user->farm_size_unit=='hectares')>Hectares</option>

                                    <option value="acres" @selected($user->farm_size_unit=='acres')>Acres</option>

                                </select>

                            </div>

                            <div>

                                <label>Experience</label>

                                <select
                                    name="experience_level"
                                    class="w-full border rounded-xl p-3 mt-2">

                                    <option value="Beginner" @selected($user->experience_level=='Beginner')>Beginner</option>

                                    <option value="Intermediate" @selected($user->experience_level=='Intermediate')>Intermediate</option>

                                    <option value="Advanced" @selected($user->experience_level=='Advanced')>Advanced</option>

                                </select>

                            </div>

                        </div>

                    </div>

                    {{-- Preferences --}}
                    <div class="bg-white rounded-2xl shadow-lg p-8">

                        <h2 class="text-xl font-bold mb-6">

                            ⚙️ Preferences

                        </h2>

                        <div class="grid md:grid-cols-2 gap-6">

                            <div>

                                <label>Language</label>

                                <select
                                    name="language"
                                    class="w-full border rounded-xl p-3 mt-2">

                                    <option value="English" @selected($user->language=='English')>English</option>

                                    <option value="Hausa" @selected($user->language=='Hausa')>Hausa</option>

                                </select>

                            </div>

                        </div>

                    </div>

                    <button
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-xl font-semibold">

                        💾 Save Profile

                    </button>

                </div>

            </div>

        </form>

    </div>

</x-app-layout>