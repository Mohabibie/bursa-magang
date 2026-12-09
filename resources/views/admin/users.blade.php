<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Kelola User</h2></x-slot>
    <div class="py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="p-3 mb-4 text-green-800 bg-green-100 rounded-lg">{{ session('success') }}</div>
        @endif

        <form method="GET" class="flex flex-wrap gap-2 mb-4">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
                   class="flex-1 border-gray-300 rounded-md shadow-sm min-w-[200px]">
            <select name="role" class="border-gray-300 rounded-md shadow-sm">
                <option value="">Semua role</option>
                @foreach (['admin', 'company', 'applicant'] as $r)
                    <option value="{{ $r }}" @selected(request('role') === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
            <button class="px-4 py-2 text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg font-medium">Filter</button>
        </form>

        <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
            <table class="min-w-full text-sm">
                <thead class="text-left bg-gray-100">
                    <tr><th class="p-3">Nama</th><th class="p-3">Email</th>
                        <th class="p-3">Role</th><th class="p-3">Daftar</th><th class="p-3">Aksi</th></tr>
                </thead>
                <tbody>
                @foreach ($users as $u)
                    <tr class="border-t">
                        <td class="p-3">{{ $u->name }}</td>
                        <td class="p-3">{{ $u->email }}</td>
                        <td class="p-3">{{ ucfirst($u->role) }}</td>
                        <td class="p-3">{{ $u->created_at->format('d-m-Y') }}</td>
                        <td class="p-3">
                            @if ($u->role !== 'admin')
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                      onsubmit="return confirm('Hapus user ini beserta datanya?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-app-layout>