<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Lamaran Saya</h2></x-slot>
    <div class="py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="p-3 mb-4 text-green-800 bg-green-100 rounded-lg">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
            <table class="min-w-full text-sm">
                <thead class="text-left bg-gray-100">
                    <tr><th class="p-3">Lowongan</th><th class="p-3">Perusahaan</th>
                        <th class="p-3">Tanggal Lamar</th><th class="p-3">Status</th></tr>
                </thead>
                <tbody>
                @forelse ($applications as $a)
                    @php
                        $color = match ($a->status) {
                            'Diterima' => 'bg-green-100 text-green-800',
                            'Ditolak'  => 'bg-red-100 text-red-800',
                            'Diproses' => 'bg-yellow-100 text-yellow-800',
                            default    => 'bg-gray-100 text-gray-800',
                        };
                    @endphp
                    <tr class="border-t">
                        <td class="p-3">{{ $a->vacancy->judul }}</td>
                        <td class="p-3">{{ $a->vacancy->company->nama_perusahaan }}</td>
                        <td class="p-3">{{ $a->created_at->format('d-m-Y') }}</td>
                        <td class="p-3"><span class="px-3 py-1 text-xs font-semibold rounded-full {{ $color }}">{{ $a->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada lamaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $applications->links() }}</div>
    </div>
</x-app-layout>