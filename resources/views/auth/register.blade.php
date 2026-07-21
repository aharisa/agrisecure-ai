<x-guest-layout>

    <div class="mb-6 text-center">
        <h1 class="text-3xl font-bold text-green-700">
            🌾 AgriSecure AI
        </h1>

        <p class="text-gray-600 mt-2">
            Create your farmer account
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Full Name" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2"/>
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" value="Email Address"/>
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>

        <!-- Phone -->
        <div class="mt-4">
            <x-input-label for="phone" value="Phone Number"/>
            <x-text-input
                id="phone"
                class="block mt-1 w-full"
                type="text"
                name="phone"
                :value="old('phone')"
            />
            <x-input-error :messages="$errors->get('phone')" class="mt-2"/>
        </div>

        <!-- Country -->
        <div class="mt-4">
            <x-input-label for="country" value="Country"/>

            <select
                id="country"
                name="country"
                class="block mt-1 w-full rounded-md border-gray-300"
                required>

                <option value="Nigeria">Nigeria</option>

            </select>

            <x-input-error :messages="$errors->get('country')" class="mt-2"/>
        </div>

        <!-- State -->
        <div class="mt-4">
            <x-input-label for="state" value="State"/>

            <x-text-input
                id="state"
                class="block mt-1 w-full"
                type="text"
                name="state"
                :value="old('state')"
            />

            <x-input-error :messages="$errors->get('state')" class="mt-2"/>
        </div>

        <!-- Language -->
        <div class="mt-4">

            <x-input-label for="language" value="Preferred Language"/>

            <select
                id="language"
                name="language"
                class="block mt-1 w-full rounded-md border-gray-300"
                required>

                <option value="English">English</option>
                <option value="Hausa">Hausa</option>

            </select>

            <x-input-error :messages="$errors->get('language')" class="mt-2"/>

        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password"/>

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2"/>
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label
                for="password_confirmation"
                value="Confirm Password"
            />

            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
            />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
        </div>

        <div class="flex items-center justify-between mt-6">

            <a
                href="{{ route('login') }}"
                class="text-sm text-green-700 hover:underline">

                Already have an account?

            </a>

            <x-primary-button>

                Register

            </x-primary-button>

        </div>

    </form>

</x-guest-layout>