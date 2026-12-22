<x-guest-layout>
    <!-- Status Pengiriman -->
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Alamat Email -->
        <div>
            <x-input-label
                for="email"
                :value="__('Alamat Email')"
            />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />
        </div>

        <!-- Tombol Kirim -->
        <div class="flex items-center justify-end mt-8">
            <x-primary-button>
                {{ __('Kirim Tautan Reset') }}
            </x-primary-button>
        </div>

        <div class="text-center mt-4">
            <a
                href="{{ route('login') }}"
                class="text-sm text-gray-600 underline hover:text-gray-900"
            >
                Kembali ke halaman Login
            </a>
        </div>
    </form>
</x-guest-layout>
