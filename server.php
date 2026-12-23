<?php

// Alleen voor 'php artisan serve'. Op Windows kan de ingebouwde server
// bij gelijktijdige downloads het einde van een groot bestand verliezen.
// Een onvolledig stylesheet blokkeert ook de start van Alpine. Laat Laravel
// alle andere verzoeken afhandelen, inclusief bereikverzoeken voor audio.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$bundle = preg_match('~\A/build/assets/[\w-]+-[\w-]{8}\.(css|js|woff2?|ttf)\z~', $path);
$image = preg_match('~\A/images/(?:[\w-]+/)*[\w-]+\.(jpe?g|png|webp)\z~', $path);
if (PHP_OS_FAMILY === 'Windows'
    && in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)
    && ($bundle || $image)
    && is_file(__DIR__.'/public'.$path)
    && ($handle = fopen(__DIR__.'/public'.$path, 'rb')) !== false) {
    $type = match (pathinfo($path, PATHINFO_EXTENSION)) {
        'css' => 'text/css; charset=UTF-8',
        'js' => 'text/javascript; charset=UTF-8',
        'ttf', 'woff', 'woff2' => 'font/'.pathinfo($path, PATHINFO_EXTENSION),
        'jpg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
    };
    header('Content-Type: '.$type);
    header('Content-Length: '.fstat($handle)['size']);
    // Vite geeft gewijzigde bestanden een andere hash in de naam.
    if ($bundle) {
        header('Cache-Control: public, max-age=31536000, immutable');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        while (($chunk = fread($handle, 16_384)) !== false && $chunk !== '') {
            echo $chunk;
            flush();
        }
    }
    fclose($handle);

    return true;
}

return require __DIR__.'/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';
