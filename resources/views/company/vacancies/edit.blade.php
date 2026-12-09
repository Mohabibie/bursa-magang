<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Edit Lowongan</h2></x-slot>
    <div class="max-w-3xl py-8 mx-auto sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('company.vacancies.update', $vacancy) }}" class="p-6 bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
            @csrf @method('PUT')
            @include('company.vacancies._form')
            <div class="mt-6"><x-primary-button>Perbarui</x-primary-button></div>
        </form>
    </div>
</x-app-layout>