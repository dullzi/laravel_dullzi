<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Rumah Sakit</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6">
        <form action="{{ route('rumah_sakit.update', $rumahSakit->id) }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4 mt-2">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Rumah Sakit</label>
                <input type="text" name="nama_rumah_sakit" value="{{ old('nama_rumah_sakit', $rumahSakit->nama_rumah_sakit) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                @error('nama_rumah_sakit')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                <textarea name="alamat" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">{{ old('alamat', $rumahSakit->alamat) }}</textarea>
                @error('alamat')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $rumahSakit->email) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Telepon</label>
                <input type="text" name="telepon" value="{{ old('telepon', $rumahSakit->telepon) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
                @error('telepon')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="px-4 py-2 bg-gray-700 hover:bg-gray-500 text-gray-200 rounded-md">Update</button>
                <a href="{{ route('rumah_sakit') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
