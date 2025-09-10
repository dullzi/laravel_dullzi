<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Pasien</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4 flex items-center justify-between">
                <div>
                    <label for="filter-rs" class="block text-sm font-medium text-gray-700">Filter Rumah Sakit:</label>
                    <select id="filter-rs"
                        class="mt-1 block w-full sm:w-64 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2">
                        <option value="">Semua Rumah Sakit</option>
                        @foreach ($rumahSakitList as $rs)
                            <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button id="reset-filter" class="mt-5 sm:mt-0 px-4 py-2 bg-gray-700 hover:bg-gray-500 rounded-md text-gray-200">Reset Filter</button>
                
                    <a href="{{ route('pasien.create') }}" class="mt-5 sm:mt-0 px-4 py-2 bg-gray-700 hover:bg-gray-500 rounded-md text-gray-200">Tambah Pasien</a>
                </div>
            </div>

            <div class="overflow-x-auto bg-white shadow-md rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider ">
                                ID</th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama Pasien</th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Alamat</th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Telepon</th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Rumah Sakit</th>
                            <th class="px-8 py-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($data as $p)
                            <tr data-rs="{{ $p->rumahSakit->id ?? '' }}">
                                <td class="px-8 py-6">{{ $p->id }}</td>
                                <td class="px-8 py-6">{{ $p->nama_pasien }}</td>
                                <td class="px-8 py-6">{{ $p->alamat }}</td>
                                <td class="px-8 py-6">{{ $p->no_telpon }}</td>
                                <td class="px-8 py-6">{{ $p->rumahSakit->nama_rumah_sakit ?? '-' }}</td>
                                <td class="px-8 py-6">
                                    <a href="#" class="text-white  delete-btn bg-red-700 hover:bg-gray-500 rounded-md py-2 px-4"
                                        data-id="{{ $p->id }}">Delete</a>
                                    <a href="{{ route('pasien.edit', $p->id) }}" class="text-white bg-blue-700 hover:bg-gray-500 rounded-md py-2 px-4">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const filter = document.getElementById('filter-rs');
        const resetBtn = document.getElementById('reset-filter');
        const rows = document.querySelectorAll('tbody tr');

        filter.addEventListener('change', () => {
            const value = filter.value;
            rows.forEach(row => {
                if (!value || row.dataset.rs === value) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        resetBtn.addEventListener('click', () => {
            filter.value = '';
            rows.forEach(row => row.style.display = '');
        });
    </script>

</x-app-layout>
