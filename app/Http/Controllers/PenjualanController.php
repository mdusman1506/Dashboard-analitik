<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $list_kategori = Penjualan::select('kategori')->distinct()->get();
        $list_kota = Penjualan::select('kota')->whereNotNull('kota')->distinct()->get();
        $list_pembayaran = Penjualan::select('metode_pembayaran')->whereNotNull('metode_pembayaran')->distinct()->get();
        
        $query = Penjualan::query();

        if ($request->has('filter_kategori') && $request->filter_kategori != '') {
            $query->where('kategori', $request->filter_kategori);
        }

        if ($request->has('filter_kota') && $request->filter_kota != '') {
            $query->where('kota', $request->filter_kota);
        }

        if ($request->has('filter_pembayaran') && $request->filter_pembayaran != '') {
            $query->where('metode_pembayaran', $request->filter_pembayaran);
        }

        if ($request->has('start_date') && $request->start_date != '') {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date != '') {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        $data_mentah = (clone $query)->orderBy('tanggal', 'desc')->get();

        // 1. Tren Penjualan dengan COUNT (Syarat Poin 4)
        $tren = (clone $query)->select(
            DB::raw('DATE_FORMAT(tanggal, "%Y-%m") as bulan'),
            DB::raw('SUM(total) as total'),
            DB::raw('COUNT(id) as jumlah_trx')
        )->groupBy('bulan')->orderBy('bulan')->get();

        // 2. Penjualan per Kategori per BULAN
        $kategori_bulanan = (clone $query)->select(
            'kategori',
            DB::raw('DATE_FORMAT(tanggal, "%Y-%m") as bulan'),
            DB::raw('SUM(total) as total')
        )->groupBy('kategori', 'bulan')->get();

        // 3. Penjualan per Produk per MINGGU
        $produk_mingguan = (clone $query)->select(
            'produk',
            DB::raw('WEEK(tanggal) as minggu'),
            DB::raw('SUM(total) as total')
        )->groupBy('produk', 'minggu')->get();

        // Data untuk Chart
        $produk = (clone $query)->select('produk', DB::raw('SUM(total) as total'))->groupBy('produk')->orderByDesc('total')->get();
        $kategori = (clone $query)->select('kategori', DB::raw('SUM(total) as total'))->groupBy('kategori')->orderByDesc('total')->get();

        // Insight Khusus (Top & Bottom Performance)
        $top_produk = (clone $query)->select('produk', DB::raw('SUM(total) as total'), DB::raw('SUM(jumlah) as qty'))->groupBy('produk')->orderByDesc('total')->limit(5)->get();
        $bottom_produk = (clone $query)->select('produk', DB::raw('SUM(total) as total'), DB::raw('SUM(jumlah) as qty'))->groupBy('produk')->orderBy('total')->limit(5)->get();
        // 4. Scatter Plot Data (Harga vs Kuantitas)
        $scatter_data = (clone $query)->select('harga as x', 'jumlah as y', 'produk')->get();

        // 5. Data Kota (Geografis)
        $kota_data = (clone $query)->select('kota', DB::raw('SUM(total) as total'))->whereNotNull('kota')->groupBy('kota')->orderByDesc('total')->get();

        // 6. Data Pembayaran (Payment Method)
        $pembayaran_data = (clone $query)->select('metode_pembayaran', DB::raw('COUNT(id) as trx_count'), DB::raw('SUM(total) as total'))->whereNotNull('metode_pembayaran')->groupBy('metode_pembayaran')->orderByDesc('trx_count')->get();

        // --- ENTERPRISE FEATURES ---
        // 1. Recent Activity Feed
        $recent_trx = Penjualan::orderBy('tanggal', 'desc')->orderBy('id', 'desc')->limit(7)->get();

        // 2. Growth Metrics (Bulan Terakhir vs Bulan Sebelumnya)
        $max_date = Penjualan::max('tanggal');
        $curr_month = date('m', strtotime($max_date));
        $curr_year = date('Y', strtotime($max_date));
        $prev_month = $curr_month - 1;
        $prev_year = $curr_year;
        if ($prev_month == 0) { $prev_month = 12; $prev_year -= 1; }

        $rev_curr = Penjualan::whereMonth('tanggal', $curr_month)->whereYear('tanggal', $curr_year)->sum('total');
        $rev_prev = Penjualan::whereMonth('tanggal', $prev_month)->whereYear('tanggal', $prev_year)->sum('total');
        $growth_rev = $rev_prev > 0 ? (($rev_curr - $rev_prev) / $rev_prev) * 100 : 0;

        $qty_curr = Penjualan::whereMonth('tanggal', $curr_month)->whereYear('tanggal', $curr_year)->sum('jumlah');
        $qty_prev = Penjualan::whereMonth('tanggal', $prev_month)->whereYear('tanggal', $prev_year)->sum('jumlah');
        $growth_qty = $qty_prev > 0 ? (($qty_curr - $qty_prev) / $qty_prev) * 100 : 0;

        $stats = [
            'total_revenue' => $query->sum('total'),
            'total_qty'     => $query->sum('jumlah'),
            'avg_trx'       => $query->avg('total') ?? 0,
            'count'         => $query->count(),
            'growth_rev'    => round($growth_rev, 1),
            'growth_qty'    => round($growth_qty, 1)
        ];

        // 3. Simple Forecasting (Moving Average)
        $forecast = [];
        $history = [];
        foreach ($tren as $t) {
            $history[] = $t->total;
            if (count($history) > 2) array_shift($history);
            $avg = array_sum($history) / count($history);
            $forecast[] = ['bulan' => $t->bulan, 'total' => round($avg)];
        }
        if (count($tren) > 0) {
            $last_month_str = $tren->last()->bulan;
            $next_month = date('Y-m', strtotime($last_month_str . '-01 + 1 month'));
            $avg = count($history) > 0 ? array_sum($history) / count($history) : 0;
            $forecast[] = ['bulan' => $next_month, 'total' => round($avg)];
        }

        return view('dashboard', compact(
            'produk', 'kategori', 'tren', 'data_mentah', 'stats', 'list_kategori', 
            'list_kota', 'list_pembayaran', 'kota_data', 'pembayaran_data',
            'kategori_bulanan', 'produk_mingguan', 'top_produk', 'bottom_produk', 
            'scatter_data', 'recent_trx', 'forecast'
        ));
    }

    // --- FITUR PREVIEW ---
    public function previewExcel()
    {
        return view('preview_excel');
    }

    public function previewPdf()
    {
        $data = Penjualan::orderBy('tanggal', 'desc')->get();
        $total_revenue = $data->sum('total');
        $total_qty = $data->sum('jumlah');
        $total_trx = $data->count();

        $pdf = Pdf::loadView('pdf_view', compact('data', 'total_revenue', 'total_qty', 'total_trx'))->setPaper('a4', 'portrait');
        return $pdf->stream('Pratinjau_Laporan_Usman.pdf');
    }

    // --- FITUR DOWNLOAD NYATA ---
    public function exportExcel()
    {
        $data = Penjualan::orderBy('tanggal', 'desc')->get();
        return response()->view('excel_view', compact('data'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="Laporan_Penjualan_Specialist.xls"');
    }

    public function exportPdf()
    {
        $data = Penjualan::orderBy('tanggal', 'desc')->get();
        $total_revenue = $data->sum('total');
        $total_qty = $data->sum('jumlah');
        $total_trx = $data->count();

        $pdf = Pdf::loadView('pdf_view', compact('data', 'total_revenue', 'total_qty', 'total_trx'))->setPaper('a4', 'portrait');
        return $pdf->download('Laporan_Penjualan_Specialist.pdf');
    }
}
