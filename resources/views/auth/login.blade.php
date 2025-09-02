<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Welcome Message -->
    <div class="text-center mb-6">
        <h3 class="text-lg font-semibold text-white drop-shadow mb-2">Selamat Datang</h3>
        <p class="text-sm text-white/80">Silakan masuk untuk mengakses sistem</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-white drop-shadow mb-1">
                📧 Email
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full rounded-lg bg-white/30 border-white/50 shadow-sm focus:border-white focus:ring-white/50 text-white placeholder:text-white/70 backdrop-blur-sm"
                   placeholder="Masukkan email Anda">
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
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full rounded-lg bg-white/30 border-white/50 shadow-sm focus:border-white focus:ring-white/50 text-white placeholder:text-white/70 backdrop-blur-sm"
                   placeholder="Masukkan password Anda">
            @if($errors->get('password'))
                <div class="mt-2 text-sm text-red-600">
                    @foreach($errors->get('password') as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember" 
                   class="h-4 w-4 text-yellow-500 focus:ring-yellow-500/50 border-white/50 rounded bg-white/30 backdrop-blur-sm">
            <label for="remember_me" class="ml-2 block text-sm text-white drop-shadow">
                Ingat saya
            </label>
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit" 
                    class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition duration-150 ease-in-out">
                🚀 Masuk ke Sistem
            </button>
        </div>


    </form>

</x-guest-layout>
