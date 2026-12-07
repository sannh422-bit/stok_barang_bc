<?php

namespace App\Http\Controllers;

use App\Exports\BarangExport;
use App\Exports\BarangTemplateExport;
use App\Imports\BarangImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class BarangExcelController extends Controller
{
    // Menampilkan halaman Import Excel
    public function showImportForm()
    {
        return view('master.barang.import');
    }

    // Download Template Excel
    public function template()
    {
        return Excel::download(
            new BarangTemplateExport,
            'template-data-barang.xlsx'
        );
    }

    // Import Data Barang
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes' => 'Format file harus XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $import = new BarangImport();

        try {
            Excel::import($import, $request->file('file'));

            return redirect()
                ->route('barang.index')
                ->with('import_result', [
                    'berhasil' => $import->berhasil,
                    'gagal' => $import->gagal,
                    'errors' => $import->errors,
                ]);
        } catch (Throwable $e) {
            return back()->withErrors([
                'file' => 'File gagal diproses. Pastikan format dan susunan kolom sudah sesuai template.',
            ]);
        }
    }

    // Export Seluruh Data Barang
    public function export()
    {
        return Excel::download(
            new BarangExport,
            'data-barang.xlsx'
        );
    }
}
