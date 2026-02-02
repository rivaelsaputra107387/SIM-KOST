<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BackupController extends Controller
{
    public function backupDatabase()
    {
        // Nama file backup
        $fileName = 'backup-' . date('Y-m-d_H-i-s') . '.sql';
        $filePath = storage_path('app/' . $fileName);
        // Ambil konfigurasi database
        $database = env('DB_DATABASE');
        $username = env('DB_USERNAME');
        $password = env('DB_PASSWORD');
        $host = env('DB_HOST');

        // Perintah untuk melakukan dump database
        $command = "mysqldump --user={$username} --password={$password} --host={$host} {$database} > {$filePath}";

        // Jalankan command
        $output = null;
        $returnVar = null;
        exec($command, $output, $returnVar);

        // Cek apakah berhasil
        if ($returnVar !== 0) {
            return response()->json(['error' => 'Gagal melakukan backup'], 500);
        }

        // Return file untuk didownload
        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
