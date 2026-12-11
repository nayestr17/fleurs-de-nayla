<x-guest-layout>

    <!-- JUDUL REGISTER -->
    <div style="text-align: center; margin-bottom: 30px;">

        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 34px; color: #352d2a; margin-bottom: 8px;">
            Bergabung dengan Kami
        </h2>

        <p style="font-size: 14px; color: #8b817b;">
            Buat akun dan nikmati keindahan Fleurs de Nayla.
        </p>

    </div>

    <!-- FORM REGISTER -->
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- NAMA -->
        <div style="margin-bottom: 18px;">

            <label for="name" style="display: block; margin-bottom: 8px; font-size: 14px; color: #51433e;">
                Nama Lengkap
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Masukkan nama lengkap"
                style="width: 100%; box-sizing: border-box; padding: 13px 15px; border: 1px solid #eadbd5; border-radius: 10px; background: #fffaf7; outline: none;"
            >

            @error('name')
                <p style="color: #b34d62; font-size: 12px; margin-top: 6px;">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- EMAIL -->
        <div style="margin-bottom: 18px;">

            <label for="email" style="display: block; margin-bottom: 8px; font-size: 14px; color: #51433e;">
                Email
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                placeholder="Masukkan email kamu"
                style="width: 100%; box-sizing: border-box; padding: 13px 15px; border: 1px solid #eadbd5; border-radius: 10px; background: #fffaf7; outline: none;"
            >

            @error('email')
                <p style="color: #b34d62; font-size: 12px; margin-top: 6px;">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- PASSWORD -->
        <div style="margin-bottom: 18px;">

            <label for="password" style="display: block; margin-bottom: 8px; font-size: 14px; color: #51433e;">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Buat password"
                style="width: 100%; box-sizing: border-box; padding: 13px 15px; border: 1px solid #eadbd5; border-radius: 10px; background: #fffaf7; outline: none;"
            >

            @error('password')
                <p style="color: #b34d62; font-size: 12px; margin-top: 6px;">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div style="margin-bottom: 25px;">

            <label for="password_confirmation" style="display: block; margin-bottom: 8px; font-size: 14px; color: #51433e;">
                Konfirmasi Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi password"
                style="width: 100%; box-sizing: border-box; padding: 13px 15px; border: 1px solid #eadbd5; border-radius: 10px; background: #fffaf7; outline: none;"
            >

            @error('password_confirmation')
                <p style="color: #b34d62; font-size: 12px; margin-top: 6px;">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- TOMBOL REGISTER -->
        <button
            type="submit"
            style="width: 100%; padding: 14px; background: #a34e68; color: white; border: none; border-radius: 30px; font-size: 15px; font-weight: 600; cursor: pointer;"
        >
            Daftar Sekarang
        </button>

    </form>

    <!-- LINK LOGIN -->
    <div style="text-align: center; margin-top: 25px;">

        <p style="font-size: 13px; color: #766b66;">
            Sudah memiliki akun?

            <a href="{{ route('login') }}"
               style="color: #a34e68; font-weight: 600; text-decoration: none;">

                Masuk di Sini

            </a>
        </p>

    </div>

</x-guest-layout>