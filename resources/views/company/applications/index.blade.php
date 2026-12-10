<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Pelamar: {{ $vacancy->judul }}</h2>
    </x-slot>
    <div class="py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="p-3 mb-4 text-green-800 bg-green-100 rounded-lg">{{ session('success') }}</div>
        @endif

        <div class="flex gap-3 mb-4">
            <a href="{{ route('company.vacancies.index') }}" class="text-blue-600">← Kembali</a>
            <a href="{{ route('company.applications.pdf', $vacancy) }}" target="_blank"
                class="px-3 py-1 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Cetak PDF</a>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
            <table class="min-w-full text-sm">
                <thead class="text-left bg-gray-100">
                    <tr>
                        <th class="p-3">Nama</th><th class="p-3">Email</th>
                        <th class="p-3">Pesan</th><th class="p-3">Tanggal</th>
                        <th class="p-3">CV</th><th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($applications as $a)
                    <tr class="border-t">
                        <td class="p-3">{{ $a->user->name }}</td>
                        <td class="p-3">{{ $a->user->email }}</td>
                        <td class="p-3">{{ $a->pesan ?? '-' }}</td>
                        <td class="p-3">{{ $a->created_at->format('d-m-Y') }}</td>
                        <td class="p-3">
                            <a href="{{ route('company.applications.cv', $a) }}" class="text-blue-600">Download</a>
                        </td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('company.applications.status', $a) }}">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="text-sm border-gray-300 rounded-md">
                                    @foreach (['Dikirim', 'Diproses', 'Diterima', 'Ditolak'] as $s)
                                        <option value="{{ $s }}" @selected($a->status === $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada pelamar.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>