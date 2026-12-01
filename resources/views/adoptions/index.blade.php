<x-app-layout>
    @php
        $user = auth()->user();
        $judul = $user->isAdopter() ? 'Riwayat Pengajuan Adopsi' : ($user->isOwner() ? 'Pengajuan untuk Kucing Saya' : 'Semua Pengajuan Adopsi');
        $badge = [
            'menunggu'  => 'bg-yellow-100 text-yellow-700',
            'disetujui' => 'bg-green-100 text-green-700',
            'ditolak'   => 'bg-red-100 text-red-700',
        ];
    @endphp

    <div class="py-10 bg-orange-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            <div class="mb-8">
                <h1 class="text-4xl font-extrabold text-orange-500">❤️ {{ $judul }}</h1>
                <p class="text-gray-600 mt-2">Pantau status pengajuan adopsi kucing.</p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-6">{{ session('error') }}</div>
            @endif

            {{-- Filter status --}}
            <div class="flex flex-wrap gap-2 mb-6">
                <a href="{{ route('adoptions.index') }}"
                   class="px-4 py-2 rounded-full text-sm {{ request('status') ? 'bg-white text-gray-600' : 'bg-orange-500 text-white' }}">Semua</a>
                @foreach(['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $key => $label)
                    <a href="{{ route('adoptions.index', ['status' => $key]) }}"
                       class="px-4 py-2 rounded-full text-sm {{ request('status') === $key ? 'bg-orange-500 text-white' : 'bg-white text-gray-600' }}">{{ $label }}</a>
                @endforeach
            </div>

            <div class="space-y-4">
                @forelse($adoptions as $adoption)
                    <div class="bg-white rounded-2xl shadow-md p-6">
                        <div class="flex flex-wrap justify-between items-start gap-3">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">
                                    🐱 <a href="{{ route('cats.show', $adoption->cat_id) }}" class="hover:text-orange-500">{{ $adoption->cat->nama ?? 'Kucing dihapus' }}</a>
                                </h3>
                                @unless($user->isAdopter())
                                    <p class="text-sm text-gray-600 mt-1">
                                        Pengaju: <b>{{ $adoption->user->name }}</b> ({{ $adoption->user->email }}) · 📞 {{ $adoption->nomor_hp }}
                                    </p>
                                @endunless
                                <p class="text-xs text-gray-400 mt-1">Diajukan {{ $adoption->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $badge[$adoption->status] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($adoption->status) }}
                            </span>
                        </div>

                        <p class="text-gray-700 mt-4"><b>Alasan:</b> {{ $adoption->alasan }}</p>

                        @if($adoption->catatan_admin)
                            <p class="text-gray-600 mt-2 text-sm"><b>Catatan admin:</b> {{ $adoption->catatan_admin }}</p>
                        @endif
                        @if($adoption->processor)
                            <p class="text-gray-400 mt-1 text-xs">Diproses oleh {{ $adoption->processor->name }} pada {{ $adoption->processed_at?->format('d M Y H:i') }}</p>
                        @endif

                        {{-- Aksi admin --}}
                        @if($user->isAdmin() && $adoption->isPending())
                            <div class="flex flex-wrap gap-3 mt-5 items-start">
                                <form method="POST" action="{{ route('adoptions.approve', $adoption) }}"
                                      onsubmit="return confirm('Setujui pengajuan ini? Status kucing akan menjadi diadopsi.')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">✅ Setujui</button>
                                </form>

                                <form method="POST" action="{{ route('adoptions.reject', $adoption) }}" class="flex gap-2 flex-1 min-w-[240px]">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="catatan_admin" maxlength="500" placeholder="Alasan penolakan (opsional)"
                                           class="flex-1 border rounded-lg px-3 py-2 text-sm">
                                    <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">❌ Tolak</button>
                                </form>
                            </div>
                        @endif

                        {{-- Aksi adopter --}}
                        @if($user->isAdopter() && $adoption->isPending())
                            <form method="POST" action="{{ route('adoptions.destroy', $adoption) }}" class="mt-5"
                                  onsubmit="return confirm('Batalkan pengajuan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg">Batalkan Pengajuan</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="bg-white rounded-2xl shadow-md p-10 text-center text-gray-500">
                        Belum ada pengajuan adopsi.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
