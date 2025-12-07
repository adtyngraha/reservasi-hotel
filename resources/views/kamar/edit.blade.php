<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Kamar') }}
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

                    {{-- Form Edit --}}
                    <form method="POST" action="{{ route('kamar.update', $kamar->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Pilih Tipe Kamar --}}
                        <div>
                            <label for="tipe_kamar_id" class="block font-medium text-sm text-gray-700">
                                {{ __('Pilih Tipe Kamar') }}
                            </label>

                            <select name="tipe_kamar_id" id="tipe_kamar_id" required
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-300
                                focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm">

                                <option value="">-- Pilih Tipe --</option>
                                @foreach ($semuaTipeKamar as $tipe)
                                    <option value="{{ $tipe->id }}"
                                        {{ old('tipe_kamar_id', $kamar->tipe_kamar_id) == $tipe->id ? 'selected' : '' }}>
                                        {{ $tipe->nama_tipe }} (Rp {{ number_format($tipe->harga_per_malam, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>

                            @error('tipe_kamar_id')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nomor Kamar --}}
                        <div class="mt-4">
                            <label for="nomor_kamar" class="block font-medium text-sm text-gray-700">
                                {{ __('Nomor Kamar') }}
                            </label>
                            <input id="nomor_kamar" class="block mt-1 w-full border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm"
                                type="text" name="nomor_kamar"
                                value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required />
                            @error('nomor_kamar')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="mt-4">
                            <label for="status" class="block font-medium text-sm text-gray-700">
                                {{ __('Status Kamar') }}
                            </label>
                            <select name="status" id="status"
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-300
                                focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm">
                                <option value="tersedia" {{ old('status', $kamar->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="maintenance" {{ old('status', $kamar->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                            @error('status')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tombol Simpan --}}
                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="ml-4 inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                {{ __('Update Kamar') }}
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>