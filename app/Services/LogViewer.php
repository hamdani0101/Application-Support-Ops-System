<?php

namespace App\Services;

class LogViewer
{
    /**
     * Levels Laravel can write, from most to least severe.
     *
     * @var list<string>
     */
    public const LEVELS = [
        'emergency',
        'alert',
        'critical',
        'error',
        'warning',
        'notice',
        'info',
        'debug',
    ];

    protected string $path;

    /**
     * @param  string|null  $path  Optional explicit log file path (useful for testing).
     */
    public function __construct(?string $path = null)
    {
        $this->path = $path ?? config(
            'logging.channels.single.path',
            storage_path('logs/laravel.log')
        );
    }

    /**
     * Levels available in the filter dropdown.
     *
     * @return array<string, string>
     */
    public static function filterLevels(): array
    {
        return [
            'all' => 'All levels',
            'error' => 'Error',
            'warning' => 'Warning',
            'critical' => 'Critical',
            'info' => 'Info',
            'debug' => 'Debug',
        ];
    }

    public function path(): string
    {
        return $this->path;
    }

    public function exists(): bool
    {
        return is_file($this->path) && is_readable($this->path);
    }

    public function fileSize(): int
    {
        return $this->exists() ? (int) filesize($this->path) : 0;
    }

    public function updatedAt(): ?int
    {
        return $this->exists() ? (int) filemtime($this->path) : null;
    }

    /**
     * Read the most recent entries, optional level filter, newest first.
     *
     * @return list<array{timestamp: string, channel: string, level: string, message: string, detail: string}>
     */
    public function entries(string $level = 'all', int $limit = 300, int $maxBytes = 1_500_000): array
    {
        $entries = $this->all($maxBytes);

        if ($level !== 'all' && in_array($level, self::LEVELS, true)) {
            $entries = array_values(array_filter(
                $entries,
                fn (array $entry) => $entry['level'] === $level
            ));
        }

        return array_slice($entries, 0, $limit);
    }

    /**
     * Parse all entries found in the tail of the log file.
     *
     * @return list<array{timestamp: string, channel: string, level: string, message: string, detail: string}>
     */
    public function all(int $maxBytes = 1_500_000): array
    {
        if (! $this->exists()) {
            return [];
        }

        return $this->parse($this->readTail($maxBytes));
    }

    /**
     * Counts per level plus the latest errors/warnings for the dashboard widget.
     *
     * @return array{counts: array<string, int>, error: int, warning: int, critical: int, total: int, latest: list<array{timestamp: string, channel: string, level: string, message: string, detail: string}>, exists: bool}
     */
    public function summary(int $maxBytes = 1_500_000): array
    {
        $entries = $this->all($maxBytes);
        $counts = array_count_values(array_column($entries, 'level'));

        $latest = array_values(array_filter(
            $entries,
            fn (array $entry) => in_array($entry['level'], ['critical', 'error', 'warning'], true)
        ));

        return [
            'counts' => $counts,
            'error' => $counts['error'] ?? 0,
            'warning' => $counts['warning'] ?? 0,
            'critical' => $counts['critical'] ?? 0,
            'total' => count($entries),
            'latest' => array_slice($latest, 0, 3),
            'exists' => $this->exists(),
        ];
    }

    /**
     * Count entries per level for a given date (defaults to today).
     *
     * Only the tail of the file is scanned, so this stays fast on large logs.
     *
     * @return array<string, int>
     */
    public function todayCounts(?string $date = null, int $maxBytes = 10_000_000): array
    {
        $date = $date ?: date('Y-m-d');
        $counts = array_fill_keys(self::LEVELS, 0);

        if (! $this->exists()) {
            return $counts;
        }

        $content = $this->readTail($maxBytes);

        foreach (preg_split("/\r\n|\n|\r/", $content) as $line) {
            if (! preg_match('/^\[([^\]]+)\]\s+([\w\-]+)\.([A-Z]+):/', $line, $matches)) {
                continue;
            }

            if (! str_starts_with($matches[1], $date)) {
                continue;
            }

            $level = strtolower($matches[3]);
            $counts[$level] = ($counts[$level] ?? 0) + 1;
        }

        return $counts;
    }

    /**
     * Read the last N bytes of the file, dropping a possibly truncated first line.
     */
    protected function readTail(int $maxBytes): string
    {
        $size = $this->fileSize();

        if ($size === 0) {
            return '';
        }

        $start = max(0, $size - $maxBytes);

        $handle = fopen($this->path, 'rb');

        if ($handle === false) {
            return '';
        }

        try {
            // Read one byte before the window so we can drop the partial first line.
            fseek($handle, $start > 0 ? $start - 1 : 0);
            $content = (string) stream_get_contents($handle);
        } finally {
            fclose($handle);
        }

        if ($start > 0) {
            $newline = strpos($content, "\n");
            $content = $newline === false ? '' : substr($content, $newline + 1);
        }

        return $content;
    }

    /**
     * Turn raw log text into structured entries.
     *
     * @return list<array{timestamp: string, channel: string, level: string, message: string, detail: string}>
     */
    protected function parse(string $content): array
    {
        $entries = [];
        $current = null;

        foreach (preg_split("/\r\n|\n|\r/", $content) as $line) {
            if (preg_match('/^\[([^\]]+)\]\s+([\w\-]+)\.([A-Z]+):\s?(.*)$/', $line, $matches)) {
                if ($current !== null) {
                    $entries[] = $current;
                }

                $current = [
                    'timestamp' => $matches[1],
                    'channel' => $matches[2],
                    'level' => strtolower($matches[3]),
                    'message' => $matches[4],
                    'detail' => '',
                ];

                continue;
            }

            if ($current !== null) {
                $current['detail'] .= ($current['detail'] === '' ? '' : "\n").$line;
            }
        }

        if ($current !== null) {
            $entries[] = $current;
        }

        return array_reverse($entries);
    }
}
