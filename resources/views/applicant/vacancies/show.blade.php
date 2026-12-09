<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">{{ $vacancy->judul }}</h2></x-slot>
    <div class="max-w-3xl py-8 mx-auto sm:px-6 lg:px-8">

        @if (session('error'))
            <div class="p-3 mb-4 text-red-800 bg-red-100 rounded-lg">{{ session('error') }}</div>
        @endif

        <div class="p-6 mb-6 bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
            <p class="text-gray-600">{{ $vacancy->company->nama_perusahaan }} · {{ $vacancy->lokasi }} · {{ ucfirst($vacancy->tipe) }}</p>
            <p class="mb-4 text-sm text-gray-500">Deadline: {{ $vacancy->deadline->format('d-m-Y') }}</p>
            <div class="whitespace-pre-line">{{ $vacancy->deskripsi }}</div>
        </div>

        <div class="p-6 bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
            @if ($applied)
                <p class="text-green-700">Kamu sudah melamar lowongan ini.
                    <a href="{{ route('applicant.applications.index') }}" class="underline">Lihat status</a></p>
            @elseif (! $vacancy->isOpen())
                <p class="text-red-700">Lowongan ini sudah ditutup.</p>
            @else
                <h3 class="mb-3 font-semibold">Lamar Sekarang</h3>
                <form method="POST" action="{{ route('applicant.applications.store', $vacancy) }}" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <x-input-label for="cv" value="CV (PDF, maks 2 MB)" />
                        <input id="cv" type="file" name="cv" accept="application/pdf" class="block w-full mt-1">
                        <x-input-error :messages="$errors->get('cv')" class="mt-1" />
                    </div>
                    <div class="mt-4">
                        <x-input-label for="pesan" value="Pesan (opsional)" />
                        <textarea id="pesan" name="pesan" rows="3"
                            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ old('pesan') }}</textarea>
                        <x-input-error :messages="$errors->get('pesan')" class="mt-1" />
                    </div>
                    <div class="mt-4"><x-primary-button>Kirim Lamaran</x-primary-button></div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>