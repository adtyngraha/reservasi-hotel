<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan package Dompdf sudah diinstall

class ExportController extends Controller
{
    /**
     * Mengambil data reservasi untuk laporan (Reservasi Confirmed/Checked-in).
     */
    protected function getReportData()
    {
        return Reservasi::whereIn('status', ['confirmed', 'checked_in'])
                        ->with(['user', 'kamar.tipeKamar'])
                        ->orderBy('created_at', 'desc')
                        ->get();
    }

    /**
     * Export data reservasi ke format CSV.
     */
    public function exportCsv()
    {
        $reservations = $this->getReportData();

        $filename = 'reservasi_laporan_' . now()->format('Ymd_His') . '.csv';

        // Header CSV
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        // Konversi data ke format CSV
        $callback = function() use ($reservations) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'ID', 'Tamu', 'Email', 'Tipe Kamar', 'No. Kamar',
                'Check In', 'Check Out', 'Total Harga (Rp)', 'Status'
            ]);

            foreach ($reservations as $res) {
                fputcsv($file, [
                    $res->id,
                    $res->user->name ?? 'N/A',
                    $res->user->email ?? 'N/A',
                    $res->kamar->tipeKamar->nama_tipe ?? 'N/A',
                    $res->kamar->nomor_kamar ?? 'N/A',
                    $res->check_in,
                    $res->check_out,
                    $res->total_harga,
                    $res->status,
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export data reservasi ke format PDF.
     */
    public function exportPdf()
    {
        $reservations = $this->getReportData();

        // Memuat view blade yang akan dijadikan PDF
        $pdf = Pdf::loadView('admin.laporan.pdf_template', ['reservations' => $reservations]);

        // Mengirimkan file PDF ke browser
        return $pdf->download('laporan_reservasi_' . now()->format('Ymd_His') . '.pdf');
    }
}
