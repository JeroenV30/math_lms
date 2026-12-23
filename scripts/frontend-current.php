<?php

// Exitcode 0 betekent dat start.bat de bestaande Vite-build kan gebruiken.
$root = dirname(__DIR__);
$build = $root.'/public/build/';
$path = $build.'manifest.json';
if (! is_file($path) || ! is_file($build.'fonts-manifest.json')) {
    exit(1);
}

$manifest = json_decode(file_get_contents($path), true);
if (! isset($manifest['resources/js/app.js'], $manifest['resources/css/app.css'])) {
    exit(1);
}
foreach ($manifest as $asset) {
    if (! isset($asset['file'])) {
        exit(1);
    }
    foreach ([$asset['file'], ...($asset['assets'] ?? []), ...($asset['css'] ?? [])] as $file) {
        if (! is_file($build.$file)) {
            exit(1);
        }
    }
}

$built = filemtime($path);
foreach (['package.json', 'package-lock.json', 'vite.config.js', '.env', '.env.production'] as $name) {
    if (is_file($root.'/'.$name) && filemtime($root.'/'.$name) >= $built) {
        exit(1);
    }
}

// Ook de Blade-templates tellen mee voor de klassen die Tailwind genereert.
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/resources', FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST) as $entry) {
    if ($entry->getMTime() >= $built) {
        exit(1);
    }
}
exit(0);
