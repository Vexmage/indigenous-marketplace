<?php

declare(strict_types=1);

function data_path(string $file): string
{
    return __DIR__ . '/../data/' . $file;
}

function read_json_file(string $file): array
{
    $path = data_path($file);

    if (!file_exists($path)) {
        return [];
    }

    $json = file_get_contents($path);

    if ($json === false || trim($json) === '') {
        return [];
    }

    $data = json_decode($json, true);

    return is_array($data) ? $data : [];
}

function write_json_file(string $file, array $data): bool
{
    $path = data_path($file);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    if ($json === false) {
        return false;
    }

    return file_put_contents($path, $json . PHP_EOL, LOCK_EX) !== false;
}

function site_content(): array
{
    return read_json_file('site.json');
}

function vendors_content(): array
{
    return read_json_file('vendors.json');
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}