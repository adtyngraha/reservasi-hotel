<x-app-layout>
    <x-slot name="header">
        <div class="relative overflow-hidden bg-gradient-to-r from-teal-800 via-teal-700 to-teal-800 rounded-lg shadow-xl">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute transform rotate-12 text-6xl">❄️</div>
                <div class="absolute right-10 top-2 transform -rotate-12 text-5xl">✨</div>
                <div class="absolute right-32 bottom-1 text-4xl">⭐</div>
            </div>
            <h2 class="relative font-bold text-2xl text-white leading-tight py-4 px-6 tracking-wide">
                ✨ {{ __('Manajemen Semua Reservasi') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-teal-900 via-teal-800 to-teal-900 min-h-screen relative overflow-hidden">
        <!-- Elegant snowflakes decoration matching landing page -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <!-- Snowflakes with subtle animation -->
            <div class="absolute top-10 left-10 text-xl text-white opacity-20 animate-pulse">❄️</div>
            <div class="absolute top-20 right-20 text-lg text-white opacity-15 animate-pulse" style="animation-delay: 0.5s">❄️</div>
            <div class="absolute top-40 left-1/4 text-2xl text-white opacity-20 animate-pulse" style="animation-delay: 1s">❄️</div>
            <div class="absolute top-60 right-1/3 text-xl text-white opacity-15 animate-pulse" style="animation-delay: 1.5s">❄️</div>
            <div class="absolute top-32 left-2/3 text-lg text-white opacity-10 animate-pulse" style="animation-delay: 0.8s">❄️</div>
            <div class="absolute bottom-40 left-1/3 text-lg text-white opacity-15 animate-pulse" style="animation-delay: 2s">❄️</div>
            <div class="absolute bottom-60 right-1/4 text-2xl text-white opacity-20 animate-pulse" style="animation-delay: 2.5s">❄️</div>
            <div class="absolute bottom-32 left-1/4 text-xl text-white opacity-10 animate-pulse" style="animation-delay: 1.8s">❄️</div>
            <div class="absolute top-1/3 right-10 text-lg text-white opacity-15 animate-pulse" style="animation-delay: 1.2s">❄️</div>
            <div class="absolute bottom-20 right-2/3 text-xl text-white opacity-20 animate-pulse" style="animation-delay: 2.2s">❄️</div>
            
            <!-- Additional decorative elements -->
            <div class="absolute top-1/4 left-1/2 text-3xl text-white opacity-5 animate-pulse" style="animation-delay: 3s">✨</div>
            <div class="absolute bottom-1/4 right-1/3 text-2xl text-white opacity-5 animate-pulse" style="animation-delay: 3.5s">⭐</div>
        </div>

        <div class="max-w-full mx-auto sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl border-t-4 border-amber-400">
                
                <div class="p-6 md:p-8">
                    <!-- Elegant Title with festive decoration -->
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-teal-100">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-teal-700 to-teal-900 rounded-lg flex items-center justify-center shadow-lg">
                                <span class="text-2xl">✨</span>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-teal-900">
                                    Daftar Semua Reservasi Hotel
                                </h3>
                                <p class="text-sm text-amber-600 font-semibold">Christmas & New Year Special</p>
                            </div>
                            <span class="px-4 py-2 bg-gradient-to-r from-amber-400 to-amber-500 text-teal-900 rounded-full text-sm font-bold shadow-lg">
                                {{ $reservations->count() }} Reservasi
                            </span>
                        </div>
                        <div class="flex gap-2 text-2xl opacity-60">
                            <span class="animate-pulse">❄️</span>
                            <span class="animate-pulse" style="animation-delay: 0.5s">✨</span>
                        </div>
                    </div>
                    
                    @if(session('success'))
                        <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border-l-4 border-emerald-500 text-teal-800 px-6 py-4 rounded-lg relative mb-6 shadow-md">
                            <div class="flex items-center gap-3">
                                <span class="text-2xl">✨</span>
                                <span class="font-semibold">{{ session('success') }}</span>
                            </div>
                        </div>
                    @endif

                    <!-- Elegant festive message -->
                    <div class="mb-6 p-6 bg-gradient-to-r from-teal-700 to-teal-800 rounded-xl shadow-lg relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10">
                            <div class="absolute top-2 right-2 text-4xl">❄️</div>
                            <div class="absolute bottom-2 left-2 text-3xl">✨</div>
                        </div>
                        <div class="relative text-center">
                            <p class="text-xl font-bold text-white mb-1">
                                ✨ Christmas & New Year Celebration ✨
                            </p>
                            <p class="text-amber-300 text-sm font-medium">
                                Experience luxury and warmth in our festive haven
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl shadow-lg border border-teal-100">
                        <table class="min-w-full divide-y divide-teal-100">
                            <thead class="bg-gradient-to-r from-teal-700 to-teal-800">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                        ID / Tamu
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                        Tipe Kamar / No.
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                        Periode
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                        Total Harga
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                        Status Reservasi
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                        Status Bayar
                                    </th>
                                    <th class="relative px-6 py-4">
                                        <span class="sr-only">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-teal-50">
                                @forelse($reservations as $reservasi)
                                    <tr class="hover:bg-teal-50 transition-all duration-300">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-500 rounded-lg flex items-center justify-center shadow-md">
                                                    <span class="text-white font-bold text-xs">#{{ $reservasi->id }}</span>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-teal-900">{{ $reservasi->user->name ?? 'Tamu Dihapus' }}</div>
                                                    <div class="text-gray-500 text-xs">ID: {{ $reservasi->id }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <div class="font-bold text-teal-800">{{ $reservasi->kamar->tipeKamar->nama_tipe ?? 'N/A' }}</div>
                                            <div class="text-gray-500 text-xs">Kamar No. {{ $reservasi->kamar->nomor_kamar ?? 'N/A' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <span class="font-medium">{{ date('d/M', strtotime($reservasi->check_in)) }} - {{ date('d/M', strtotime($reservasi->check_out)) }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span class="font-bold text-teal-700">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @php $resStatus = $reservasi->status; @endphp
                                            <span class="px-3 py-1.5 inline-flex items-center gap-1 text-xs leading-5 font-semibold rounded-full shadow-sm
                                                @if($resStatus === 'confirmed') bg-emerald-100 text-emerald-800 border border-emerald-200
                                                @elseif($resStatus === 'pending') bg-amber-100 text-amber-800 border border-amber-200
                                                @else bg-red-100 text-red-800 border border-red-200 @endif">
                                                @if($resStatus === 'confirmed') 
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                                @elseif($resStatus === 'pending') 
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path></svg>
                                                @else 
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                                @endif
                                                {{ ucfirst($resStatus) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @php $payStatus = $reservasi->pembayaran->status ?? 'N/A'; @endphp
                                            <span class="px-3 py-1.5 inline-flex items-center gap-1 text-xs leading-5 font-semibold rounded-full shadow-sm
                                                @if($payStatus === 'paid') bg-emerald-100 text-emerald-800 border border-emerald-200
                                                @elseif($payStatus === 'unpaid') bg-red-100 text-red-800 border border-red-200
                                                @else bg-gray-100 text-gray-800 border border-gray-200 @endif">
                                                @if($payStatus === 'paid') 
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path></svg>
                                                @elseif($payStatus === 'unpaid') 
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                                @else 
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path></svg>
                                                @endif
                                                {{ ucfirst($payStatus) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('admin.reservasi.show', $reservasi->id) }}" 
                                               class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-400 to-amber-500 text-teal-900 rounded-lg hover:from-amber-500 hover:to-amber-600 transition-all duration-300 shadow-md hover:shadow-lg font-semibold text-xs">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-12">
                                            <div class="flex flex-col items-center gap-3">
                                                <div class="w-20 h-20 bg-gradient-to-br from-teal-100 to-teal-200 rounded-full flex items-center justify-center">
                                                    <span class="text-4xl">❄️</span>
                                                </div>
                                                <p class="text-gray-600 text-lg font-medium">Tidak ada data reservasi.</p>
                                                <p class="text-gray-400 text-sm">Semoga segera ada tamu baru di musim liburan ini!</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Elegant bottom message -->
            <div class="mt-8 text-center">
                <div class="inline-block px-8 py-4 bg-gradient-to-r from-teal-700 to-teal-800 rounded-full shadow-xl">
                    <p class="text-lg font-bold text-white flex items-center gap-3">
                        <span class="text-xl">✨</span>
                        Merry Christmas & Happy New Year 2025
                        <span class="text-xl">✨</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes snowfall {
            0% { transform: translateY(-10px) rotate(0deg); }
            100% { transform: translateY(100vh) rotate(360deg); }
        }
    </style>
</x-app-layout>