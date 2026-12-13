<?php

namespace App\Http\Controllers;

use App\Services\LogViewer;
use Illuminate\Http\Request;

class LogViewerController extends Controller
{
    /**
     * Show the log file with an optional level filter.
     */
    public function index(Request $request, LogViewer $logViewer)
    {
        $level = (string) $request->query('level', 'all');

        if (! array_key_exists($level, LogViewer::filterLevels())) {
            $level = 'all';
        }

        return view('logs.index', [
            'entries' => $logViewer->entries($level, 100),
            'level' => $level,
            'levels' => LogViewer::filterLevels(),
            'summary' => $logViewer->summary(),
            'path' => $logViewer->path(),
            'exists' => $logViewer->exists(),
            'fileSize' => $logViewer->fileSize(),
            'updatedAt' => $logViewer->updatedAt(),
        ]);
    }
}
