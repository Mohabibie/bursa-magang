<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Lowongan Saya</h2></x-slot>
    <div class="py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="p-3 mb-4 text-green-800 bg-green-100 rounded-lg">{{ session('success') }}</div>
        @endif

        <a href="{{ route('company.vacancies.create') }}"
           class="inline-block px-4 py-2 mb-4 text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg font-medium">+ Tambah Lowongan</a>

        <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
            <table class="min-w-full text-sm">
                <thead class="text-left bg-gray-100">
                    <tr>
                        <th class="p-3">Judul</th><th class="p-3">Tipe</th>
                        <th class="p-3">Deadline</th><th class="p-3">Status</th>
                        <th class="p-3">Pelamar</th><th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($vacancies as $v)
                    <tr class="border-t">
                        <td class="p-3">{{ $v->judul }}</td>
                        <td class="p-3">{{ ucfirst($v->tipe) }}</td>
                        <td class="p-3">{{ $v->deadline->format('d-m-Y') }}</td>
                        <td class="p-3">{{ ucfirst($v->status) }}</td>
                        <td class="p-3">
                            <a href="{{ route('company.applications.index', $v) }}" class="text-blue-600 underline">
                                {{ $v->applications_count }} pelamar
                            </a>
                        </td>
                        <td class="flex gap-3 p-3">
                            <a href="{{ route('company.vacancies.edit', $v) }}" class="text-blue-600">Edit</a>
                            <form method="POST" action="{{ route('company.vacancies.destroy', $v) }}"
                                  onsubmit="return confirm('Hapus lowongan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada lowongan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $vacancies->links() }}</div>
    </div>
</x-app-layout>