<x-app-layout>
    <div class="py-10 bg-orange-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8">
                <div>
                    <h1 class="text-4xl font-extrabold text-orange-500">👥 Kelola Pengguna</h1>
                    <p class="text-gray-600 mt-2">Atur role admin, owner, dan adopter.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="mt-4 md:mt-0 bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl shadow-md">← Dashboard</a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-6">{{ session('error') }}</div>
            @endif

            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-2 mb-6">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email..."
                       class="flex-1 min-w-[200px] border border-orange-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-orange-300">
                <select name="role" class="border border-orange-200 rounded-xl px-4 py-3">
                    <option value="">Semua role</option>
                    @foreach(\App\Models\User::ROLES as $role)
                        <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-5 rounded-xl">Cari</button>
            </form>

            <div class="bg-white rounded-2xl shadow-md overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-orange-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Ubah Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr class="border-t">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-700">{{ ucfirst($user->role) }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($user->id === Auth::id())
                                        <span class="text-gray-400 text-xs">(akun Anda)</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="border rounded-lg px-2 py-1">
                                                @foreach(\App\Models\User::ROLES as $role)
                                                    <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg">Simpan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Tidak ada pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
