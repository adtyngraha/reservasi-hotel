{{-- resources/views/reservasi/detail.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Reservasi</title>
</head>
<body>

    <h1>Detail Reservasi & Pilihan Kamar</h1>

    <p>Tanggal Check-in: <strong>{{ $data_reservasi['check_in'] }}</strong></p>
    <p>Tanggal Check-out: <strong>{{ $data_reservasi['check_out'] }}</strong></p>
    <p>Jumlah Kamar yang Dibutuhkan: <strong>{{ $data_reservasi['jumlah_kamar'] }}</strong></p>

    <hr>

    <h2>Kamar Tersedia</h2>

    @if (count($kamar_tersedia) > 0)
        @foreach ($kamar_tersedia as $kamar)
            <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 10px;">
                <h3>{{ $kamar['nama'] }}</h3>
                <p>Harga per Malam: **Rp {{ number_format($kamar['harga'], 0, ',', '.') }}**</p>

                {{-- Form untuk memilih kamar dan melanjutkan ke finalisasi data diri --}}
                <form method="POST" action="#">
                    @csrf
                    
                    {{-- Kita akan mengirimkan semua data yang sudah ada + ID kamar yang dipilih --}}
                    <input type="hidden" name="check_in" value="{{ $data_reservasi['check_in'] }}">
                    <input type="hidden" name="check_out" value="{{ $data_reservasi['check_out'] }}">
                    <input type="hidden" name="jumlah_kamar" value="{{ $data_reservasi['jumlah_kamar'] }}">
                    <input type="hidden" name="kamar_id" value="{{ $kamar['id'] }}">
                    <input type="hidden" name="harga_kamar" value="{{ $kamar['harga'] }}">

                    <button type="submit">Pilih Kamar Ini & Lanjutkan</button>
                </form>
            </div>
        @endforeach
    @else
        <p>Maaf, tidak ada kamar yang tersedia untuk tanggal yang Anda pilih.</p>
    @endif

</body>
</html>