<x-guest-layout>

    <!-- JUDUL LOGIN -->
    <div style="text-align: center; margin-bottom: 30px;">

        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 34px; color: #352d2a; margin-bottom: 8px;">
            Selamat Datang Kembali
        </h2>

        <p style="font-size: 14px; color: #8b817b;">
            Masuk untuk menikmati keindahan Fleurs de Nayla.
        </p>

    </div>

    <!-- SESSION STATUS -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- FORM LOGIN -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- EMAIL -->
        <div style="margin-bottom: 20px;">

            <label for="email" style="display: block; margin-bottom: 8px; font-size: 14px; color: #51433e;">
                Email
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan email kamu"
                style="width: 100%; padding: 13px 15px; border: 1px solid #eadbd5; border-radius: 10px; background: #fffaf7; outline: none;"
            >

            @error('email')
                <p style="color: #b34d62; font-size: 12px; margin-top: 6px;">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- PASSWORD -->
        <div style="margin-bottom: 20px;">

            <label for="password" style="display: block; margin-bottom: 8px; font-size: 14px; color: #51433e;">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
                style="width: 100%; padding: 13px 15px; border: 1px solid #eadbd5; border-radius: 10px; background: #fffaf7; outline: none;"
            >

            @error('password')
                <p style="color: #b34d62; font-size: 12px; margin-top: 6px;">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- REMEMBER ME -->
        <div style="display: flex; align-items: center; margin-bottom: 25px;">

            <input
                id="remember_me"
                type="checkbox"
                name="remember"
                style="accent-color: #a34e68;"
            >

            <label for="remember_me" style="margin-left: 8px; font-size: 13px; color: #766b66;">
                Ingat saya
            </label>

        </div>

        <!-- TOMBOL LOGIN -->
        <button
            type="submit"
            style="width: 100%; padding: 14px; background: #a34e68; color: white; border: none; border-radius: 30px; font-size: 15px; font-weight: 600; cursor: pointer;"
        >
            Masuk
        </button>

    </form>

    <!-- LINK REGISTER -->
    <div style="text-align: center; margin-top: 25px;">

        <p style="font-size: 13px; color: #766b66;">
            Belum memiliki akun?

            <a href="{{ route('register') }}"
               style="color: #a34e68; font-weight: 600; text-decoration: none;">

                Daftar Sekarang

            </a>
        </p>

    </div>

</x-guest-layout>