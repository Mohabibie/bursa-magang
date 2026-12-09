<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Cari Lowongan</h2></x-slot>
    <div class="py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">

        <form method="GET" class="flex flex-wrap gap-2 mb-6">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau lokasi..."
                   class="flex-1 border-gray-300 rounded-md shadow-sm min-w-[200px]">
            <select name="tipe" class="border-gray-300 rounded-md shadow-sm">
                <option value="">Semua tipe</option>
                <option value="magang" @selected(request('tipe') === 'magang')>Magang</option>
                <option value="part-time" @selected(request('tipe') === 'part-time')>Part-time</option>
            </select>
            <button class="px-4 py-2 text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg font-medium">Cari</button>
        </form>

        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($vacancies as $v)
                <div class="p-4 bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
                    <h3 class="font-semibold">{{ $v->judul }}</h3>
                    <p class="text-sm text-gray-600">{{ $v->company->nama_perusahaan }}</p>
                    <p class="mt-2 text-sm">{{ $v->lokasi }} · {{ ucfirst($v->tipe) }}</p>
                    <p class="text-sm text-gray-500">Deadline: {{ $v->deadline->format('d-m-Y') }}</p>
                    <a href="{{ route('applicant.vacancies.show', $v) }}"
                       class="inline-block mt-3 text-blue-600">Lihat detail →</a>
                </div>
            @empty
                <p class="text-gray-500 col-span-3">Tidak ada lowongan yang cocok.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $vacancies->links() }}</div>
    </div>
</x-app-layout>