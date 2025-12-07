<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Tipe Kamar') }}: {{ $tipeKamar->nama_tipe }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    {{-- Pesan Error --}}
                    @if ($errors->any())
                        <div class="mb-4 font-medium text-sm text-red-600">
                            {{ __('Whoops! Ada yang salah dengan input Anda.') }}
                        </div>
                        <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    {{-- Form Edit Tipe Kamar (WAJIB DENGAN enctype UNTUK UPLOAD FILE) --}}
                    <form method="POST" action="{{ route('tipe-kamar.update', $tipeKamar->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') {{-- Method untuk Update --}}

                        {{-- Nama Tipe --}}
                        <div>
                            <label for="nama_tipe" class="block font-medium text-sm text-gray-700">
                                {{ __('Nama Tipe') }}
                            </label>
                            <input id="nama_tipe"
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm"
                                type="text"
                                name="nama_tipe"
                                value="{{ old('nama_tipe', $tipeKamar->nama_tipe) }}"
                                required autofocus
                                placeholder="Contoh: Deluxe, Superior, Suite" />
                            @error('nama_tipe')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Harga per Malam --}}
                        <div class="mt-4">
                            <label for="harga_per_malam" class="block font-medium text-sm text-gray-700">
                                {{ __('Harga per Malam (Rp)') }}
                            </label>
                            <input id="harga_per_malam"
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm"
                                type="number"
                                name="harga_per_malam"
                                value="{{ old('harga_per_malam', $tipeKamar->harga_per_malam) }}"
                                required
                                min="0"
                                placeholder="Contoh: 350000" />
                            @error('harga_per_malam')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        {{-- GAMBAR TIPE KAMAR (FIELD BARU) --}}
                        <div class="mt-4">
                            <label for="image" class="block font-medium text-sm text-gray-700">
                                {{ __('Gambar Tipe Kamar') }}
                            </label>

                            @if($tipeKamar->image)
                                <div class="mb-2">
                                    <p class="text-xs text-gray-500">Gambar Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $tipeKamar->image) }}" alt="Gambar Lama" class="w-24 h-24 object-cover rounded-md border">
                                </div>
                            @endif

                            <input id="image" class="block mt-1 w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm p-2"
                                type="file"
                                name="image"
                                accept="image/*"
                                {{-- Gambar tidak wajib diisi jika sudah ada gambar lama --}}
                                @if(!$tipeKamar->image) required @endif /> 
                            
                            <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                            @error('image')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>


                        {{-- Deskripsi --}}
                        <div class="mt-4">
                            <label for="deskripsi" class="block font-medium text-sm text-gray-700">
                                {{ __('Deskripsi') }}
                            </label>
                            <textarea id="deskripsi"
                                name="deskripsi"
                                rows="4"
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-300
                                focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm"
                                placeholder="Tuliskan fasilitas dan detail tipe kamar...">{{ old('deskripsi', $tipeKamar->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol Update --}}
                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="ml-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Perbarui Tipe Kamar') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>