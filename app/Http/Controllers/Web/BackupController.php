<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Process\Process;

class BackupController extends Controller
{
    public function index()
    {
        $disk = $this->backupDisk();
        $files = collect(Storage::disk($disk)->allFiles($this->backupDirectory()))
            ->filter(fn (string $path) => str_ends_with(strtolower($path), '.zip'))
            ->map(fn (string $path) => [
                'path' => $path,
                'filename' => basename($path),
                'size' => Storage::disk($disk)->size($path),
                'created_at' => Storage::disk($disk)->lastModified($path),
            ])
            ->sortByDesc('created_at')
            ->values();

        return view('admin.backups.index', compact('files'));
    }

    public function create(): RedirectResponse
    {
        set_time_limit(0);

        $result = $this->runBackup();

        if (! $result['success']) {
            return back()->withErrors([
                'backup' => 'No se pudo completar el respaldo: '.$result['output'],
            ]);
        }

        return back()->with('success', 'El respaldo se generó correctamente.');
    }

    public function runBackup(): array
    {
        $process = new Process(
            [PHP_BINARY, base_path('artisan'), 'backup:run'],
            base_path(),
            $this->childEnvironment(),
            null,
            0
        );

        $process->run();

        return [
            'success' => $process->isSuccessful(),
            'exit_code' => $process->getExitCode(),
            'output' => trim($process->getOutput().$process->getErrorOutput()),
        ];
    }

    private function childEnvironment(): array
    {
        $excluded = [
            'AUTH_TYPE', 'CONTENT_LENGTH', 'CONTENT_TYPE', 'DOCUMENT_ROOT',
            'DOCUMENT_URI', 'GATEWAY_INTERFACE', 'HTTPS', 'PATH_INFO',
            'PATH_TRANSLATED', 'PHP_AUTH_DIGEST', 'PHP_AUTH_PW', 'PHP_AUTH_USER',
            'PHP_SELF', 'QUERY_STRING', 'REMOTE_ADDR', 'REMOTE_HOST',
            'REMOTE_IDENT', 'REMOTE_PORT', 'REMOTE_USER', 'REQUEST_METHOD',
            'REQUEST_SCHEME', 'REQUEST_TIME', 'REQUEST_TIME_FLOAT', 'REQUEST_URI',
            'SCRIPT_FILENAME', 'SCRIPT_NAME', 'SCRIPT_URI', 'SCRIPT_URL',
            'SERVER_ADDR', 'SERVER_ADMIN', 'SERVER_NAME', 'SERVER_PORT',
            'SERVER_PROTOCOL', 'SERVER_SIGNATURE', 'SERVER_SOFTWARE',
        ];

        $environment = [];

        foreach (getenv() ?: [] as $key => $value) {
            $normalized = strtoupper($key);

            if (
                str_starts_with($normalized, 'HTTP_')
                || str_starts_with($normalized, 'ORIG_')
                || str_starts_with($normalized, 'REDIRECT_')
                || str_starts_with($normalized, 'REQUEST_')
                || str_starts_with($normalized, 'SERVER_')
                || str_starts_with($normalized, 'SCRIPT_')
                || str_starts_with($normalized, 'QUERY_')
                || str_starts_with($normalized, 'REMOTE_')
                || str_starts_with($normalized, 'CONTENT_')
                || str_starts_with($normalized, 'GATEWAY_')
                || in_array($normalized, $excluded, true)
            ) {
                continue;
            }

            $environment[$key] = $value;
        }

        $temporaryDirectory = sys_get_temp_dir();
        $environment['APP_ENV'] = app()->environment();
        $environment['TMP'] = $temporaryDirectory;
        $environment['TEMP'] = $temporaryDirectory;
        $environment['TMPDIR'] = $temporaryDirectory;

        return $environment;
    }

    public function download(string $filename): StreamedResponse
    {
        $path = $this->findBackupPath($filename);

        return Storage::disk($this->backupDisk())->download($path, $filename);
    }

    public function destroy(string $filename): RedirectResponse
    {
        $path = $this->findBackupPath($filename);
        Storage::disk($this->backupDisk())->delete($path);

        return back()->with('success', 'El respaldo fue eliminado.');
    }

    private function findBackupPath(string $filename): string
    {
        abort_unless(
            preg_match('/\A[A-Za-z0-9._-]+\.zip\z/i', $filename) === 1,
            404
        );

        $matches = collect(Storage::disk($this->backupDisk())->allFiles($this->backupDirectory()))
            ->filter(fn (string $path) => basename($path) === $filename);

        abort_unless($matches->count() === 1, 404);

        return $matches->first();
    }

    private function backupDisk(): string
    {
        return config('backup.backup.destination.disks.0', 'local');
    }

    private function backupDirectory(): string
    {
        return config('backup.backup.name', config('app.name', 'Laravel'));
    }
}
