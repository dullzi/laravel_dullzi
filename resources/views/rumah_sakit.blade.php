<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Rumah Sakit</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <br>
            <div>
                <a href="{{ route('rumah_sakit.create') }}"
                    class=" sm:mt-0 px-4 py-3 bg-gray-700 hover:bg-gray-500 rounded-md text-gray-200">Tambah Data Rumah
                    Sakit</a>
            </div>

            <div class="overflow-x-auto bg-white shadow-md rounded-lg mt-10">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID
                            </th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Rumah Sakit</th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Alamat</th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email</th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Telepon</th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($data as $rs)
                            <tr>
                                <td class="px-8 py-6">{{ $rs->id }}</td>
                                <td class="px-8 py-6">{{ $rs->nama_rumah_sakit }}</td>
                                <td class="px-8 py-6">{{ $rs->alamat }}</td>
                                <td class="px-8 py-6">{{ $rs->email }}</td>
                                <td class="px-8 py-6">{{ $rs->telepon }}</td>
                                <td class="px-8 py-6 space-x-2 flex">
                                    <a href="#"
                                        class="text-white delete-btn-rs bg-red-700 hover:bg-gray-500 rounded-md py-2 px-4"
                                        data-id="{{ $rs->id }}">
                                        Delete
                                    </a>
                                    <a href="{{ route('rumah_sakit.edit', $rs->id) }}"
                                        class="text-white edit-btn-rs bg-blue-700 hover:bg-gray-500 rounded-md py-2 px-4"
                                        data-id="{{ $rs->id }}">
                                        Edit
                                    </a>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-app-layout>
