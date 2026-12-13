<?php

namespace App\Http\Controllers;

use App\Services\LogViewer;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SystemStatusController extends Controller
{
    /**
     * Show the live system status dashboard.
     */
    public function index(LogViewer $logViewer)
    {
        $api = $this->checkApi();
        $database = $this->checkDatabase();

        $counts = $logViewer->todayCounts();

        $criticalToday = ($counts['emergency'] ?? 0)
            + ($counts['alert'] ?? 0)
            + ($counts['critical'] ?? 0);

        $errorsToday = $criticalToday + ($counts['error'] ?? 0);
        $warningsToday = $counts['warning'] ?? 0;

        return view('status.index', [
            'api' => $api,
            'database' => $database,
            'counts' => $counts,
            'errorsToday' => $errorsToday,
            'criticalToday' => $criticalToday,
            'warningsToday' => $warningsToday,
            'allUp' => $api['status'] === 'up' && $database['status'] === 'up',
            'app' => [
                'laravel' => app()->version(),
                'php' => PHP_VERSION,
                'environment' => app()->environment(),
                'debug' => (bool) config('app.debug'),
            ],
            'log' => [
                'path' => $logViewer->path(),
                'exists' => $logViewer->exists(),
                'size' => $logViewer->fileSize(),
            ],
            'checkedAt' => now(),
        ]);
    }

    /**
     * Check the configured external API, or report the app itself as up.
     *
     * @return array{status: string, label: string, message: string, url: ?string, latency: ?int}
     */
    protected function checkApi(): array
    {
        $url = config('services.status.api_url');

        if (blank($url)) {
            return [
                'status' => 'up',
                'label' => 'UP',
                'message' => 'Application is responding (no external API configured)',
                'url' => null,
                'latency' => null,
            ];
        }

        $start = microtime(true);

        try {
            $response = Http::timeout((int) config('services.status.api_timeout', 3))
                ->acceptJson()
                ->get($url);

            $latency = (int) round((microtime(true) - $start) * 1000);
            $up = $response->successful();

            return [
                'status' => $up ? 'up' : 'down',
                'label' => $up ? 'UP' : 'DOWN',
                'message' => 'HTTP '.$response->status(),
                'url' => $url,
                'latency' => $latency,
            ];
        } catch (ConnectionException) {
            return [
                'status' => 'down',
                'label' => 'DOWN',
                'message' => 'Connection failed',
                'url' => $url,
                'latency' => (int) round((microtime(true) - $start) * 1000),
            ];
        } catch (\Throwable) {
            return [
                'status' => 'down',
                'label' => 'DOWN',
                'message' => 'Request failed',
                'url' => $url,
                'latency' => (int) round((microtime(true) - $start) * 1000),
            ];
        }
    }

    /**
     * Run a tiny query to confirm the database is reachable.
     *
     * @return array{status: string, label: string, message: string, driver: string, database: ?string, latency: int}
     */
    protected function checkDatabase(): array
    {
        $start = microtime(true);
        $connection = DB::connection();

        try {
            $connection->getPdo();
            $connection->select('select 1');

            return [
                'status' => 'up',
                'label' => 'UP',
                'message' => 'Connection established',
                'driver' => $connection->getDriverName(),
                'database' => $connection->getDatabaseName(),
                'latency' => (int) round((microtime(true) - $start) * 1000),
            ];
        } catch (\Throwable) {
            return [
                'status' => 'down',
                'label' => 'DOWN',
                'message' => 'Connection failed',
                'driver' => (string) config('database.default'),
                'database' => null,
                'latency' => (int) round((microtime(true) - $start) * 1000),
            ];
        }
    }
}
