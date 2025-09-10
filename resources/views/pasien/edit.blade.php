<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Pasien</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto py-6">

        <form action="{{ route('pasien.update', $pasien->id) }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4 mt-2">
            @csrf
            @method('PUT') <!-- method spoofing untuk update -->

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Pasien</label>
                <input type="text" name="nama_pasien" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('nama_pasien', $pasien->nama_pasien) }}">
                @error('nama_pasien')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                <textarea name="alamat" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('alamat', $pasien->alamat) }}</textarea>
                @error('alamat')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Telepon</label>
                <input type="text" name="no_telpon" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('no_telpon', $pasien->no_telpon) }}">
                @error('no_telpon')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Rumah Sakit</label>
                <select name="id_rumah_sakit" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">-- Pilih Rumah Sakit --</option>
                    @foreach($rumahSakitList as $rs)
                        <option value="{{ $rs->id }}" {{ old('id_rumah_sakit', $pasien->id_rumah_sakit) == $rs->id ? 'selected' : '' }}>
                            {{ $rs->nama_rumah_sakit }}
                        </option>
                    @endforeach
                </select>
                @error('id_rumah_sakit')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="px-4 py-2 bg-gray-700 hover:bg-gray-500 text-gray-200 rounded-md">Update</button>
                <a href="{{ route('pasien') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
