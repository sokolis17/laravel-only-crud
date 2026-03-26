 <?php

    use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
        return response()->json([
            'message' => 'Yandex Disk API',
            'endpoints' => [
                'GET  /api/disk/info',
                'GET  /api/disk/files?path=/',
                'POST /api/disk/folder',
                'POST /api/disk/upload',
                'GET  /api/disk/download?path=...',
                'POST /api/disk/rename',
                'POST /api/disk/replace',
                'POST /api/disk/delete',
            ],
        ]);
    });
