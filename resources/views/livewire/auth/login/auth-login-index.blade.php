<div class="min-h-screen flex items-center justify-center px-4 bg-gradient-to-tr from-teal-50 to-white">
    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl border border-teal-100">
        <div class="flex flex-col items-center mb-6">
            <div class="w-16 h-16 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center text-3xl font-bold">
                🏥
            </div>
            <h1 class="text-2xl font-semibold text-teal-700 mt-4">Selamat Datang Kembali</h1>
            <p class="text-sm text-gray-500">Masuk ke akun klinik Anda</p>
        </div>

        @if (session()->has('error'))
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="login" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" wire:model.defer="email" placeholder="you@example.com" class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-400">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" wire:model.defer="password" placeholder="••••••••" class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-400">
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="w-full bg-teal-500 hover:bg-teal-600 text-white py-3 rounded-lg font-semibold transition duration-200">Masuk</button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">Belum punya akun? <a href="/register" class="text-teal-600 hover:underline font-medium">Daftar Sekarang</a></p>
    </div>
</div>
