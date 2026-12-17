<?php

namespace App\Http\Controllers;

use App\Exports\BarangExport;
use App\Exports\BarangTemplateExport;
use App\Imports\BarangImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;
use ZipArchive;

class BarangExcelController extends Controller
{
    /**
     * Menampilkan halaman Import Excel.
     */
    public function showImportForm()
    {
        return view('master.barang.import');
    }

    /**
     * Download Template Excel.
     */
    public function template()
    {
        return Excel::download(
            new BarangTemplateExport,
            'template-data-barang.xlsx'
        );
    }

    /**
     * Import Data Barang beserta gambar dari ZIP.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
            'file_gambar' => 'nullable|file|mimes:zip|max:20480',
        ], [
            'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes' => 'Format file Excel harus XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file Excel maksimal 5 MB.',
            'file_gambar.mimes' => 'File gambar harus berformat ZIP.',
            'file_gambar.max' => 'Ukuran file ZIP maksimal 20 MB.',
        ]);

        $folderSementara = null;

        try {
            $gambarMap = [];

            // Ekstrak ZIP gambar jika pengguna mengunggahnya.
            if ($request->hasFile('file_gambar')) {
                if (!class_exists(ZipArchive::class)) {
                    throw ValidationException::withMessages([
                        'file_gambar' => 'Ekstensi PHP ZipArchive belum aktif. Aktifkan ekstensi zip pada PHP terlebih dahulu.',
                    ]);
                }

                $folderSementara = storage_path(
                    'app/temp/import-gambar-' . Str::uuid()
                );

                File::ensureDirectoryExists($folderSementara);

                $zip = new ZipArchive();

                $hasilBuka = $zip->open(
                    $request->file('file_gambar')->getRealPath()
                );

                if ($hasilBuka !== true) {
                    throw ValidationException::withMessages([
                        'file_gambar' => 'File ZIP tidak dapat dibuka atau rusak.',
                    ]);
                }

                // Batasi jumlah file dan ukuran ekstraksi.
                if ($zip->numFiles > 1000) {
                    $zip->close();

                    throw ValidationException::withMessages([
                        'file_gambar' => 'ZIP maksimal berisi 1000 file.',
                    ]);
                }

                $totalUkuran = 0;
                $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $namaDalamZip = $zip->getNameIndex($i);

                    if ($namaDalamZip === false) {
                        continue;
                    }

                    $namaBersih = str_replace('\\', '/', $namaDalamZip);

                    // Abaikan folder dan file tersembunyi.
                    if (
                        str_ends_with($namaBersih, '/') ||
                        str_contains($namaBersih, '../') ||
                        str_starts_with($namaBersih, '/') ||
                        str_contains($namaBersih, "\0")
                    ) {
                        continue;
                    }

                    $extension = strtolower(
                        pathinfo($namaBersih, PATHINFO_EXTENSION)
                    );

                    if (!in_array($extension, $ekstensiDiizinkan, true)) {
                        continue;
                    }

                    $stat = $zip->statIndex($i);

                    if (!$stat) {
                        continue;
                    }

                    $ukuran = (int) ($stat['size'] ?? 0);
                    $totalUkuran += $ukuran;

                    if ($totalUkuran > 100 * 1024 * 1024) {
                        $zip->close();

                        throw ValidationException::withMessages([
                            'file_gambar' => 'Total ukuran gambar setelah diekstrak maksimal 100 MB.',
                        ]);
                    }

                    $namaDasar = pathinfo(
                        basename($namaBersih),
                        PATHINFO_FILENAME
                    );

                    $kode = mb_strtolower(trim($namaDasar));

                    if ($kode === '') {
                        continue;
                    }

                    // Ekstrak ke folder sementara menggunakan nama unik.
                    $isiFile = $zip->getFromIndex($i);

                    if ($isiFile === false) {
                        continue;
                    }

                    $namaSementara = Str::uuid() . '.' . $extension;

                    $pathSementara = $folderSementara
                        . DIRECTORY_SEPARATOR
                        . $namaSementara;

                    if (file_put_contents($pathSementara, $isiFile) === false) {
                        continue;
                    }

                    // Jika ada nama gambar duplikat, gunakan gambar pertama.
                    if (!isset($gambarMap[$kode])) {
                        $gambarMap[$kode] = $pathSementara;
                    }
                }

                $zip->close();
            }

            $import = new BarangImport($gambarMap);

            Excel::import($import, $request->file('file'));

            return redirect()
                ->route('barang.index')
                ->with('import_result', [
                    'berhasil' => $import->berhasil,
                    'gagal' => $import->gagal,
                    'gambar_terpasang' => $import->gambarTerpasang,
                    'gambar_tidak_ditemukan' => $import->gambarTidakDitemukan,
                    'errors' => $import->errors,
                ]);

        } catch (ValidationException $e) {
            throw $e;

        } catch (Throwable $e) {
            return back()->withErrors([
                'file' => 'File gagal diproses. Pastikan format Excel dan ZIP sesuai petunjuk.',
            ]);

        } finally {
            // Bersihkan folder sementara setelah proses selesai.
            if ($folderSementara && File::isDirectory($folderSementara)) {
                File::deleteDirectory($folderSementara);
            }
        }
    }

    /**
     * Export Seluruh Data Barang.
     */
    public function export()
    {
        return Excel::download(
            new BarangExport,
            'data-barang.xlsx'
        );
    }
}
