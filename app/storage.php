<?php
declare(strict_types=1);

function data_path(string $file): string {
    return __DIR__ . "/../data/" . $file;
}

function read_json(string $file): array {
    $path = data_path($file);
    if (!file_exists($path)) return [];
    $raw = file_get_contents($path);
    $data = json_decode($raw ?: "[]", true);
    return is_array($data) ? $data : [];
}

function write_json(string $file, array $data): void {
    $path = data_path($file);
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}