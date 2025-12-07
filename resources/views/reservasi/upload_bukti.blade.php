<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Upload Bukti Pembayaran - Reservasi #{{ $reservasi->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    {{-- Pilihan Metode Pembayaran --}}
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4">Pilih Metode Pembayaran</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="payment-methods">
                            {{-- Bank Transfer --}}
                            <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition payment-option" data-method="bca">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-lg">Bank BCA</p>
                                        <p class="text-sm text-gray-600">Transfer Bank</p>
                                    </div>
                                    <div class="w-12 h-12 bg-blue-600 rounded flex items-center justify-center text-white font-bold">BCA</div>
                                </div>
                            </div>

                            <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition payment-option" data-method="mandiri">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-lg">Bank Mandiri</p>
                                        <p class="text-sm text-gray-600">Transfer Bank</p>
                                    </div>
                                    <div class="w-12 h-12 bg-yellow-500 rounded flex items-center justify-center text-white font-bold text-xs">MDR</div>
                                </div>
                            </div>

                            <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition payment-option" data-method="bri">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-lg">Bank BRI</p>
                                        <p class="text-sm text-gray-600">Transfer Bank</p>
                                    </div>
                                    <div class="w-12 h-12 bg-blue-800 rounded flex items-center justify-center text-white font-bold">BRI</div>
                                </div>
                            </div>

                            <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition payment-option" data-method="bni">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-lg">Bank BNI</p>
                                        <p class="text-sm text-gray-600">Transfer Bank</p>
                                    </div>
                                    <div class="w-12 h-12 bg-orange-500 rounded flex items-center justify-center text-white font-bold">BNI</div>
                                </div>
                            </div>

                            <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition payment-option" data-method="gopay">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-lg">GoPay</p>
                                        <p class="text-sm text-gray-600">E-Wallet</p>
                                    </div>
                                    <div class="w-12 h-12 bg-green-500 rounded flex items-center justify-center text-white font-bold">GP</div>
                                </div>
                            </div>

                            <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition payment-option" data-method="ovo">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-lg">OVO</p>
                                        <p class="text-sm text-gray-600">E-Wallet</p>
                                    </div>
                                    <div class="w-12 h-12 bg-purple-600 rounded flex items-center justify-center text-white font-bold">OVO</div>
                                </div>
                            </div>

                            <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition payment-option" data-method="dana">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-lg">DANA</p>
                                        <p class="text-sm text-gray-600">E-Wallet</p>
                                    </div>
                                    <div class="w-12 h-12 bg-blue-400 rounded flex items-center justify-center text-white font-bold">DNA</div>
                                </div>
                            </div>

                            <div class="border-2 border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition payment-option" data-method="shopeepay">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-lg">ShopeePay</p>
                                        <p class="text-sm text-gray-600">E-Wallet</p>
                                    </div>
                                    <div class="w-12 h-12 bg-orange-600 rounded flex items-center justify-center text-white font-bold text-xs">SPY</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Info Transfer (akan muncul setelah pilih metode) --}}
                    <div id="payment-info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 hidden">
                        <h3 class="font-semibold text-blue-900 mb-2">Informasi Transfer</h3>
                        <p class="text-sm text-blue-800 mb-3" id="payment-instruction"></p>
                        <div class="space-y-1" id="payment-details"></div>
                        <p class="text-lg font-bold text-green-600 mt-3">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</p>
                    </div>

                    {{-- Form Upload --}}
                    <form action="{{ route('reservasi.upload.bukti', $reservasi->id) }}" method="POST" enctype="multipart/form-data" id="upload-form" class="hidden">
                        @csrf
                        
                        <input type="hidden" name="bank_tujuan" id="selected-bank" required>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Nomor Referensi Transfer *</label>
                            <input type="text" name="nomor_referensi" class="w-full border border-gray-300 rounded-lg px-4 py-2" placeholder="Contoh: TRF20251103XXXXX" value="{{ old('nomor_referensi') }}" required>
                            <p class="text-sm text-gray-500 mt-1">Nomor referensi yang tertera di bukti transfer Anda</p>
                            @error('nomor_referensi')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-2">Upload Bukti Transfer *</label>
                            <input type="file" name="bukti_transfer" class="w-full border border-gray-300 rounded-lg px-4 py-2" accept="image/*,application/pdf" required>
                            <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, atau PDF (Maksimal 2MB)</p>
                            @error('bukti_transfer')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end space-x-3 mt-6">
                            <a href="{{ route('dashboard') }}" class="px-6 py-2 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-100 transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                                Kirim Bukti Transfer
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const paymentData = {
            bca: {
                name: 'Bank BCA',
                instruction: 'Silakan transfer ke rekening BCA berikut:',
                account: '1234567890',
                holder: 'Hotel Reservation System'
            },
            mandiri: {
                name: 'Bank Mandiri',
                instruction: 'Silakan transfer ke rekening Mandiri berikut:',
                account: '1370012345678',
                holder: 'Hotel Reservation System'
            },
            bri: {
                name: 'Bank BRI',
                instruction: 'Silakan transfer ke rekening BRI berikut:',
                account: '0123-01-098765-43-2',
                holder: 'Hotel Reservation System'
            },
            bni: {
                name: 'Bank BNI',
                instruction: 'Silakan transfer ke rekening BNI berikut:',
                account: '0987654321',
                holder: 'Hotel Reservation System'
            },
            gopay: {
                name: 'GoPay',
                instruction: 'Silakan transfer ke nomor GoPay berikut:',
                account: '081234567890',
                holder: 'Hotel Reservation System'
            },
            ovo: {
                name: 'OVO',
                instruction: 'Silakan transfer ke nomor OVO berikut:',
                account: '081234567890',
                holder: 'Hotel Reservation System'
            },
            dana: {
                name: 'DANA',
                instruction: 'Silakan transfer ke nomor DANA berikut:',
                account: '081234567890',
                holder: 'Hotel Reservation System'
            },
            shopeepay: {
                name: 'ShopeePay',
                instruction: 'Silakan transfer ke nomor ShopeePay berikut:',
                account: '081234567890',
                holder: 'Hotel Reservation System'
            }
        };

        document.querySelectorAll('.payment-option').forEach(option => {
            option.addEventListener('click', function() {
                // Reset semua border
                document.querySelectorAll('.payment-option').forEach(opt => {
                    opt.classList.remove('border-blue-500', 'bg-blue-50');
                    opt.classList.add('border-gray-300');
                });

                // Highlight yang dipilih
                this.classList.remove('border-gray-300');
                this.classList.add('border-blue-500', 'bg-blue-50');

                // Ambil metode yang dipilih
                const method = this.dataset.method;
                const data = paymentData[method];

                // Set hidden input
                document.getElementById('selected-bank').value = method;

                // Tampilkan info pembayaran
                document.getElementById('payment-instruction').textContent = data.instruction;
                document.getElementById('payment-details').innerHTML = `
                    <p class="font-semibold">${data.name}</p>
                    <p>No. Rek/HP: <strong>${data.account}</strong></p>
                    <p>a/n: <strong>${data.holder}</strong></p>
                `;
                document.getElementById('payment-info').classList.remove('hidden');
                document.getElementById('upload-form').classList.remove('hidden');
            });
        });
    </script>
</x-app-layout>