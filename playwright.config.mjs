import { defineConfig } from '@playwright/test';
import { resolve } from 'node:path';

const baseURL = 'http://127.0.0.1:8123';
export default defineConfig({
    testDir: './tests/Browser',
    outputDir: 'storage/framework/testing/browser-results',
    workers: 1,
    timeout: 90000,
    reporter: 'list',
    use: { baseURL, trace: 'retain-on-failure' },
    webServer: {
        command: 'node scripts/browser-db.mjs && php artisan migrate --force && cd public && php -S 127.0.0.1:8123 ../server.php',
        url: baseURL,
        stderr: 'ignore',
        env: {
            APP_ENV: 'local', APP_DEBUG: 'false', APP_URL: baseURL,
            APP_CONFIG_CACHE: resolve('storage/framework/testing/browser-config.php'),
            DB_CONNECTION: 'sqlite', DB_URL: '', DB_DATABASE: resolve('storage/framework/testing/browser.sqlite'),
            CACHE_STORE: 'array', SESSION_DRIVER: 'file', SESSION_COOKIE: 'leerhuis_browser_test',
        },
    },
});
