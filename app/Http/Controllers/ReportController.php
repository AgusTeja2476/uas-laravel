<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\SalesExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function pdf()
    {
        $sales = Sale::with('product','customer')->get();
        $pdf = Pdf::loadView('report.pdf', compact('sales'));
        return $pdf->download('laporan-transaksi.pdf');
    }

    public function excel()
    {
        return Excel::download(new SalesExport, 'laporan-transaksi.xlsx');
    }
}
