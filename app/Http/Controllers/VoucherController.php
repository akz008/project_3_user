<?php
namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function myVouchers()
    {
        $vouchers = Voucher::all();
        return response()->json($vouchers);
    }

    public function validate(Request $request)
    {
        $code = strtoupper(trim($request->code));

        $voucher = Voucher::where('code', $code)
                          ->where('is_active', 1)
                          ->first();

        if (!$voucher) {
            return response()->json([
                'valid'   => false,
                'message' => 'Kode voucher tidak ditemukan atau tidak aktif',
            ]);
        }

        // Cek expired
        if ($voucher->expired_date && now()->gt($voucher->expired_date)) {
            return response()->json([
                'valid'   => false,
                'message' => 'Voucher sudah kadaluarsa',
            ]);
        }

        return response()->json([
            'valid'        => true,
            'voucher_id'   => $voucher->id,
            'code'         => $voucher->code,
            'discount'     => $voucher->discount,
            'min_purchase' => $voucher->min_purchase,
            'expired_date' => $voucher->expired_date,
            'message'      => 'Voucher valid!',
        ]);
    }

    public function claim(Request $request)
    {
        return response()->json(['message' => 'Fitur klaim voucher belum tersedia']);
    }

    public function markUsed(Request $request)
    {
        return response()->json(['message' => 'Voucher berhasil digunakan']);
    }
}