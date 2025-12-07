<!DOCTYPE html>
<html>
<head>
    <title>Laporan Reservasi Hotel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #667eea;
        }

        .header h1 {
            color: #2d3748;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .header .subtitle {
            color: #718096;
            font-size: 13px;
            font-weight: 500;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }

        .info-text {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 9px;
            color: #a0aec0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .info-value {
            font-size: 12px;
            color: #2d3748;
            font-weight: 600;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        th {
            padding: 15px 12px;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
        }

        th:first-child {
            border-top-left-radius: 10px;
        }

        th:last-child {
            border-top-right-radius: 10px;
        }

        tbody tr {
            transition: all 0.3s ease;
            background: white;
        }

        tbody tr:nth-child(even) {
            background: #f7fafc;
        }

        tbody tr:hover {
            background: #edf2f7;
            transform: scale(1.01);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }

        td {
            padding: 14px 12px;
            text-align: left;
            color: #4a5568;
            font-size: 11px;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:last-child td:first-child {
            border-bottom-left-radius: 10px;
        }

        tbody tr:last-child td:last-child {
            border-bottom-right-radius: 10px;
        }

        .id-badge {
            display: inline-block;
            background: #edf2f7;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            color: #4a5568;
            font-size: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 10px;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fef5e7;
            color: #d68910;
        }

        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .status-completed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .price {
            font-weight: 700;
            color: #667eea;
            font-size: 11px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #e2e8f0;
            color: #a0aec0;
            font-size: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-weight: 700;
            color: #667eea;
            font-size: 12px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                padding: 20px;
            }

            tbody tr:hover {
                transform: none;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Laporan Detail Reservasi Hotel</h1>
            <p class="subtitle">Sistem Manajemen Reservasi Terpadu</p>
        </div>

        <div class="info-section">
            <div class="info-item">
                <div class="info-icon">📅</div>
                <div class="info-text">
                    <span class="info-label">Tanggal Cetak</span>
                    <span class="info-value">{{ now()->format('d F Y H:i:s') }}</span>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">📊</div>
                <div class="info-text">
                    <span class="info-label">Total Reservasi</span>
                    <span class="info-value">{{ count($reservations) }} Data</span>
                </div>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Tamu</th>
                        <th>Tipe Kamar</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $res)
                        <tr>
                            <td><span class="id-badge">#{{ $res->id }}</span></td>
                            <td><strong>{{ $res->user->name ?? 'Tamu Dihapus' }}</strong></td>
                            <td>{{ $res->kamar->tipeKamar->nama_tipe ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($res->check_in)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($res->check_out)->format('d M Y') }}</td>
                            <td><span class="price">Rp {{ number_format($res->total_harga, 0, ',', '.') }}</span></td>
                            <td>
                                <span class="status-badge status-{{ strtolower($res->status) }}">
                                    {{ ucfirst($res->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="footer">
            <span class="footer-logo">ARC Grand Hotel Management System</span>
            <span>Dicetak oleh Sistem Administrasi • Confidential Document</span>
        </div>
    </div>
</body>
</html>
