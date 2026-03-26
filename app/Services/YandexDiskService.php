<?php

namespace App\Services;

use Mackey\Yandex\Disk;

class YandexDiskService
{
    protected Disk $disk;

    public function __construct()
    {
        $this->disk = new Disk(config('services.yandex_disk.token'));
    }

    /**
     * Информация о диске
     */
    public function getDiskInfo(): array
    {
        return $this->disk->getContents();
    }

    /**
     * Список файлов/папок в директории
     */
    public function listFiles(string $path = '/'): array
    {
        $resource = $this->disk->resource($path);
        $data = $resource->getContents();

        $items = [];

        if (!empty($data['items']) && is_array($data['items'])) {
            foreach ($data['items'] as $item) {
                $items[] = [
                    'name'      => $item->get('name'),
                    'path'      => $item->get('path'),      
                    'type'      => $item->get('type'),       
                    'size'      => $item->get('size'),
                    'created'   => $item->get('created'),
                    'modified'  => $item->get('modified'),
                    'mime_type' => $item->get('mime_type'),
                ];
            }
        }

        return $items;
    }

    /**
     * Загрузить файл на диск
     *
     * @param string 
     * @param string 
     */
    public function uploadFile(string $localPath, string $remotePath): bool
    {
        $resource = $this->disk->resource($remotePath);
        return $resource->upload($localPath, true); // true = перезаписать
    }

    public function downloadFile(string $remotePath, string $localPath): bool
    {
        $resource = $this->disk->resource($remotePath);
        return $resource->download($localPath, true);
    }

    public function delete(string $remotePath, bool $permanently = false)
    {
        $resource = $this->disk->resource($remotePath);
        return $resource->delete($permanently);
    }

    public function createFolder(string $path)
    {
        $resource = $this->disk->resource($path);
        return $resource->create();
    }

    public function rename(string $oldPath, string $newName): bool
    {
        $cleanOld = preg_replace('/^disk:/', '', $oldPath);
        $dir = rtrim(dirname($cleanOld), '/');
        $newPath = 'disk:' . $dir . '/' . $newName;

        $resource = $this->disk->resource($oldPath);
        return $resource->move($newPath, true);
    }

    public function move(string $fromPath, string $toPath): bool
    {
        $resource = $this->disk->resource($fromPath);
        return $resource->move($toPath, true);
    }
    
    public function copy(string $fromPath, string $toPath): bool
    {
        $resource = $this->disk->resource($fromPath);
        return $resource->copy($toPath, true);
    }
}
