<x-guest-layout>
    <!-- Welcome Message -->
    <div class="text-center mb-6">
        <h3 class="text-lg font-semibold text-white drop-shadow mb-2">Daftar Akun Baru</h3>
        <p class="text-sm text-white/80">Silakan isi data diri untuk membuat akun</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-white drop-shadow mb-1">
                👤 Nama Lengkap
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="w-full rounded-lg bg-white/30 border-white/50 shadow-sm focus:border-white focus:ring-white/50 text-white placeholder:text-white/70 backdrop-blur-sm"
                   placeholder="Masukkan nama lengkap Anda">
            @if($errors->get('name'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach($errors->get('name') as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-white drop-shadow mb-1">
                📧 Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="w-full rounded-lg bg-white/30 border-white/50 shadow-sm focus:border-white focus:ring-white/50 text-white placeholder:text-white/70 backdrop-blur-sm"
                   placeholder="Masukkan alamat email Anda">
            @if($errors->get('email'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach($errors->get('email') as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-white drop-shadow mb-1">
                🔒 Password
            </label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full rounded-lg bg-white/30 border-white/50 shadow-sm focus:border-white focus:ring-white/50 text-white placeholder:text-white/70 backdrop-blur-sm"
                   placeholder="Masukkan password">
            @if($errors->get('password'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach($errors->get('password') as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-white drop-shadow mb-1">
                🔐 Konfirmasi Password
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full rounded-lg bg-white/30 border-white/50 shadow-sm focus:border-white focus:ring-white/50 text-white placeholder:text-white/70 backdrop-blur-sm"
                   placeholder="Ulangi password">
            @if($errors->get('password_confirmation'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach($errors->get('password_confirmation') as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit" 
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition duration-150 ease-in-out">
                ✨ Daftar Akun
            </button>
        </div>

        <!-- Login Link -->
        <div class="text-center mt-6">
            <p class="text-sm text-white/80">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-semibold text-yellow-300 hover:text-yellow-400 underline transition duration-200">
                    Masuk di sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
