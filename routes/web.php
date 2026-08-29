<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;

Route::get('/', [AuthenticatedSessionController::class, 'create']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route Publik untuk Trigger Schedule Run via HTTP Request
Route::get('/cron/schedule-run', function (Request $request) {
    $token = $request->query('token');
    $validToken = env('CRON_TOKEN', 'tokosembakoeli-secret-cron-key');

    if ($token !== $validToken) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthorized access. Invalid token.'
        ], 403);
    }

    try {
        Artisan::call('schedule:run');
        $output = Artisan::output();

        return response()->json([
            'status' => 'success',
            'message' => 'Schedule run executed successfully.',
            'output' => trim($output) ?: 'No scheduled tasks were due.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to execute schedule: ' . $e->getMessage()
        ], 500);
    }
});

require __DIR__ . '/auth.php';

require __DIR__ . '/admin.php';
