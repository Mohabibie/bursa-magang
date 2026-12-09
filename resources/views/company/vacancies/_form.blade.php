@php $v = $vacancy ?? null; @endphp

<div class="space-y-4">
    <div>
        <x-input-label for="judul" value="Judul Lowongan" />
        <x-text-input id="judul" name="judul" class="block w-full mt-1" :value="old('judul', $v?->judul)" />
        <x-input-error :messages="$errors->get('judul')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="deskripsi" value="Deskripsi" />
        <textarea id="deskripsi" name="deskripsi" rows="5"
            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">{{ old('deskripsi', $v?->deskripsi) }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="lokasi" value="Lokasi" />
        <x-text-input id="lokasi" name="lokasi" class="block w-full mt-1" :value="old('lokasi', $v?->lokasi)" />
        <x-input-error :messages="$errors->get('lokasi')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="tipe" value="Tipe" />
        <select id="tipe" name="tipe" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">
            @foreach (['magang' => 'Magang', 'part-time' => 'Part-time'] as $val => $label)
                <option value="{{ $val }}" @selected(old('tipe', $v?->tipe) === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('tipe')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="deadline" value="Batas Pendaftaran" />
        <x-text-input id="deadline" type="date" name="deadline" class="block w-full mt-1"
            :value="old('deadline', $v?->deadline?->format('Y-m-d'))" />
        <x-input-error :messages="$errors->get('deadline')" class="mt-1" />
    </div>
    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">
            @foreach (['buka' => 'Buka', 'tutup' => 'Tutup'] as $val => $label)
                <option value="{{ $val }}" @selected(old('status', $v?->status ?? 'buka') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-1" />
    </div>
</div>