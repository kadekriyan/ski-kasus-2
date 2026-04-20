<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class AntrianController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'tanggal_pesan' => 'required|date',
            'kd_stand' => 'required|in:FT,LK'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $tanggal = $request->tanggal_pesan;
        $stand = $request->kd_stand;
        $email = $request->email;

        $cekGanda = DB::table('tbl_antri_stand')
            ->where('email', $email)
            ->where('tanggal_pesan', $tanggal)
            ->where('kd_stand', $stand)
            ->exists();

        if ($cekGanda) {
            return response()->json([
                'error' => "Email $email sudah memesan antrian untuk stand ini pada tanggal tersebut."
            ], 422);
        }

        $kuotaStand = DB::table('tbl_quota_stand')->where('kd_stand', $stand)->value('kuota');

        $jumlahAntrianHariIni = DB::table('tbl_antri_stand')
            ->where('tanggal_pesan', $tanggal)
            ->where('kd_stand', $stand)
            ->count();

        if ($jumlahAntrianHariIni >= $kuotaStand) {
            return response()->json([
                'error' => 'Maaf, antrian untuk stand ini sudah penuh. Silakan pilih tanggal yang lain.'
            ], 422);
        }

        // Format: {Stand}{Tahun}{Bulan}{Tanggal}{Counter 3 Digit} -> contoh: FT20230226021
        $formatTanggal = date('Ymd', strtotime($tanggal));

        $counter = $jumlahAntrianHariIni + 1;
        $urutan = str_pad($counter, 3, '0', STR_PAD_LEFT);

        $nomorAntri = $stand . $formatTanggal . $urutan;

        $idPesanan = DB::table('tbl_antri_stand')->insertGetId([
            'nama' => $request->nama,
            'email' => $email,
            'tanggal_pesan' => $tanggal,
            'kd_stand' => $stand,
            'nomor_antri' => $nomorAntri,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat!',
            'nomor_antri' => $nomorAntri,
            'id_pesanan' => $idPesanan
        ], 201);
    }

    public function downloadPdf($id)
    {
        $data = DB::table('tbl_antri_stand')->where('id', $id)->first();

        if (!$data)
            return abort(404);

        $pdf = Pdf::loadView('pdf.antrian', compact('data'));
        return $pdf->stream('Antrian-' . $data->nomor_antri . '.pdf');
    }
}