<x-app-layout>
    <div class="py-10 bg-orange-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4">

            <div class="mb-8">
                <h1 class="text-4xl font-extrabold text-orange-500">🏠 Dashboard Owner</h1>
                <p class="text-gray-600 mt-2">Halo, {{ Auth::user()->name }}. Kelola kucing dan penitipan Anda.</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <p class="text-sm text-gray-500">Kucing Saya</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $myCats }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <p class="text-sm text-gray-500">Tersedia</p>
                    <p class="text-3xl font-bold text-green-600">{{ $myCatsAvailable }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <p class="text-sm text-gray-500">Sudah Diadopsi</p>
                    <p class="text-3xl font-bold text-rose-500">{{ $myCatsAdopted }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <p class="text-sm text-gray-500">Pengajuan Adopsi Masuk</p>
                    <p class="text-3xl font-bold text-rose-500">{{ $incomingAdoptions }}</p>
                </div>
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <p class="text-sm text-gray-500">Pengajuan Penitipan</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $myEntrustments }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('cats.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl shadow-md">+ Tambah Kucing</a>
                <a href="{{ route('adoptions.index') }}" class="bg-rose-500 hover:bg-rose-600 text-white px-5 py-3 rounded-xl shadow-md">❤️ Pengajuan Adopsi</a>
                <a href="{{ route('cats.index') }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-5 py-3 rounded-xl shadow-md">🐱 Data Kucing</a>
                <a href="{{ route('entrustments.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-3 rounded-xl shadow-md">+ Ajukan Penitipan</a>
                <a href="{{ route('entrustments.index') }}" class="bg-blue-400 hover:bg-blue-500 text-white px-5 py-3 rounded-xl shadow-md">📋 Penitipan Saya</a>
                <a href="{{ route('shelters.index') }}" class="bg-green-500 hover:bg-green-600 text-white px-5 py-3 rounded-xl shadow-md">📍 Penampungan</a>
            </div>

        </div>
    </div>
</x-app-layout>
