<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function index(): View
    {
        $files = collect(File::glob(storage_path('app/backups/*')))->map(fn ($path) => ['name' => basename($path), 'size' => File::size($path), 'date' => File::lastModified($path)])->sortByDesc('date');

        return view('backups.index', compact('files'));
    }

    public function store(): RedirectResponse
    {
        File::ensureDirectoryExists(storage_path('app/backups'));
        $stamp = now()->format('Y-m-d_H-i-s');
        if (config('database.default') === 'sqlite') {
            $source = config('database.connections.sqlite.database');
            $name = "otms_{$stamp}.sqlite";
            File::copy($source, storage_path("app/backups/{$name}"));
        } else {
            $name = "otms_{$stamp}.sql";
            $c = config('database.connections.mysql');
            $binary = File::exists('C:/xampp/mysql/bin/mysqldump.exe') ? 'C:/xampp/mysql/bin/mysqldump.exe' : 'mysqldump';
            $result = Process::env(['MYSQL_PWD' => (string) $c['password']])->run([$binary, '--host='.$c['host'], '--port='.$c['port'], '--user='.$c['username'], '--single-transaction', $c['database']]);
            abort_unless($result->successful(), 500, __('app.backup_failed'));
            File::put(storage_path("app/backups/{$name}"), $result->output());
        }
        ActivityLog::record('backup_created', null, $name);

        return back()->with('success', __('app.backup_created'));
    }

    public function download(string $file): BinaryFileResponse
    {
        $name = basename($file);
        $path = storage_path("app/backups/{$name}");
        abort_unless(File::exists($path), 404);

        return response()->download($path);
    }
}
