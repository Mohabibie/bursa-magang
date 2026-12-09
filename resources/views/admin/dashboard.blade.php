<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Dashboard Admin</h2></x-slot>
    <div class="py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid gap-4 md:grid-cols-4">
            @foreach (['pelamar' => 'Pelamar', 'perusahaan' => 'Perusahaan', 'lowongan' => 'Lowongan', 'lamaran' => 'Lamaran'] as $key => $label)
                <div class="p-4 bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="text-3xl font-bold">{{ $stats[$key] }}</p>
                </div>
            @endforeach
        </div>

        <h3 class="mt-8 mb-2 font-semibold">Lamaran Terbaru</h3>
        <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
            <table class="min-w-full text-sm">
                <thead class="text-left bg-gray-100">
                    <tr><th class="p-3">Pelamar</th><th class="p-3">Lowongan</th>
                        <th class="p-3">Tanggal</th><th class="p-3">Status</th></tr>
                </thead>
                <tbody>
                @forelse ($latest as $a)
                    <tr class="border-t">
                        <td class="p-3">{{ $a->user->name }}</td>
                        <td class="p-3">{{ $a->vacancy->judul }}</td>
                        <td class="p-3">{{ $a->created_at->format('d-m-Y') }}</td>
                        <td class="p-3">{{ $a->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada lamaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>