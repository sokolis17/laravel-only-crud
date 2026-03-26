<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\YandexDiskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class YandexDiskController extends Controller
{
    protected YandexDiskService $diskService;

    public function __construct(YandexDiskService $diskService)
    {
        $this->diskService = $diskService;
    }

    public function info(): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data'    => $this->diskService->getDiskInfo(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function files(Request $request): JsonResponse
    {
        $path = $request->query('path', '/');

        try {
            return response()->json([
                'success' => true,
                'path'    => $path,
                'files'   => $this->diskService->listFiles($path),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function createFolder(Request $request): JsonResponse
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        try {
            $this->diskService->createFolder($request->input('path'));

            return response()->json([
                'success' => true,
                'message' => 'Папка создана',
                'path'    => $request->input('path'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file',
            'path' => 'required|string',
        ]);

        try {
            $file       = $request->file('file');
            $uploadPath = rtrim($request->input('path'), '/');
            $remotePath = $uploadPath . '/' . $file->getClientOriginalName();

            $this->diskService->uploadFile(
                $file->getRealPath(),
                $remotePath
            );

            return response()->json([
                'success'     => true,
                'message'     => 'Файл загружен',
                'path' => $remotePath,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function download(Request $request)
    {
        $remotePath = $request->get('path');

        if (!$remotePath) {
            return response()->json([
                'success' => false,
                'message' => 'Параметр path обязателен',
            ], 422);
        }

        try {
            $fileName = basename($remotePath);
            $tempDir  = storage_path('app/temp');

            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0755, true);
            }

            $localPath = $tempDir . '/' . $fileName;

            $this->diskService->downloadFile($remotePath, $localPath);

            return response()->download($localPath, $fileName)->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function rename(Request $request): JsonResponse
    {
        $request->validate([
            'path' => 'required|string',
            'new_name' => 'required|string|max:255',
        ]);

        try {
            $this->diskService->rename(
                $request->input('path'),
                $request->input('new_name')
            );

            return response()->json([
                'success'  => true,
                'message'  => 'Переименовано',
                'path' => $request->input('path'),
                'new_name' => $request->input('new_name'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function replace(Request $request): JsonResponse
    {
        $request->validate([
            'file'        => 'required|file',
            'path' => 'required|string',
        ]);

        try {
            $this->diskService->uploadFile(
                $request->file('file')->getRealPath(),
                $request->input('path')
            );

            return response()->json([
                'success'     => true,
                'message'     => 'Файл заменён',
                'path' => $request->input('path'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete(Request $request): JsonResponse
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        try {
            $this->diskService->delete($request->input('path'));

            return response()->json([
                'success' => true,
                'message' => 'Удалено',
                'path'    => $request->input('path'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
