<x-app-layout>
    <div class="py-10 bg-orange-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            <div class="mb-8">
                <h1 class="text-4xl font-extrabold text-orange-500">❤️ Dashboard Adopter</h1>
                <p class="text-gray-600 mt-2">Halo, {{ Auth::user()->name }}. Temukan kucing yang menunggu rumah baru.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <p class="text-sm text-gray-500">Kucing Tersedia untuk Diadopsi</p>
                    <p class="text-3xl font-bold text-green-600">{{ $catsAvailable }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <p class="text-sm text-gray-500">Pengajuan Menunggu</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $myPending }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <p class="text-sm text-gray-500">Pengajuan Disetujui</p>
                    <p class="text-3xl font-bold text-rose-500">{{ $myApproved }}</p>
                </div>
            </div>

            @if($latestCats->count())
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Kucing Terbaru</h2>
                <div class="grid md:grid-cols-3 gap-6 mb-8">
                    @foreach($latestCats as $cat)
                        <a href="{{ route('cats.show', $cat) }}" class="bg-white rounded-2xl shadow-md hover:shadow-xl transition overflow-hidden block">
                            @if($cat->foto)
                                <img src="{{ asset('storage/' . $cat->foto) }}" alt="{{ $cat->nama }}" class="w-full h-44 object-cover">
                            @else
                                <div class="w-full h-44 bg-gray-200 flex items-center justify-center text-gray-500">Tidak Ada Foto</div>
                            @endif
                            <div class="p-4">
                                <h3 class="text-lg font-bold text-gray-800">{{ $cat->nama }}</h3>
                                <p class="text-sm text-gray-600">{{ $cat->lokasi }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('adoptions.index') }}" class="bg-rose-500 hover:bg-rose-600 text-white px-5 py-3 rounded-xl shadow-md">📋 Riwayat Pengajuan</a>
                <a href="{{ route('cats.index') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl shadow-md">🐱 Lihat Semua Kucing</a>
                <a href="{{ route('shelters.index') }}" class="bg-green-500 hover:bg-green-600 text-white px-5 py-3 rounded-xl shadow-md">📍 Lokasi Penampungan</a>
            </div>

        </div>
    </div>
</x-app-layout>
