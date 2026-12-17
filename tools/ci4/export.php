<?php

// Render only the approved prototype views. Never export sessions or authentication forms.
if (PHP_SAPI !== 'cli') {
    exit(1);
}
define('FCPATH', dirname(__DIR__, 2) . '/public/');
define('ENVIRONMENT', 'production');
chdir(FCPATH);
require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootConsole($paths);
config('App')->baseURL = 'http://export.invalid/';
$root = ROOTPATH . 'tools/demo/.runtime/site/';
$pages = Config\SitePages::FRONTEND + Config\SitePages::BACKEND;
$pathsByUrl = [];
foreach ($pages as $page => [$path]) {
    $pathsByUrl[site_url($path)] = (str_starts_with($path, 'backend') ? 'backend/' : '') . $page . '.html';
}
function saveDemo(string $file, string $data): void
{
    if (! is_dir(dirname($file)) && ! mkdir(dirname($file), 0755, true)) {
        throw new RuntimeException("Cannot create directory for $file");
    }
    if (file_put_contents($file, $data) !== strlen($data)) {
        throw new RuntimeException("Cannot export $file");
    }
}
foreach ($pages as $page => [$path, $template]) {
    $prefix = str_starts_with($path, 'backend') ? '../' : './';
    $html = view($template, ['page' => $page, 'staticExport' => true], ['saveData' => false]);
    $html = str_replace(['data-root="' . base_url() . '"', base_url('assets/')], ['data-root="' . $prefix . '"', $prefix . 'assets/'], $html);
    $html = strtr($html, array_map(static fn ($file) => $prefix . $file, $pathsByUrl));
    if (str_contains($html, '<?') || str_contains($html, 'export.invalid') || str_contains($html, 'csrf_test_name')) {
        throw new RuntimeException("Unexpected dynamic output in $page");
    }
    saveDemo($root . $pathsByUrl[site_url($path)], $html);
}
foreach (['css/style.css', 'js/main.js', 'js/data.js', 'brand/mainlogo-light.png', 'brand/mainlogo-web.png',
    'admin/css/admin-style.css', 'admin/js/admin-main.js'] as $asset) {
    saveDemo($root . 'assets/' . $asset, file_get_contents(FCPATH . 'assets/' . $asset));
}
saveDemo(dirname($root) . '/pages.json', json_encode(array_values($pathsByUrl), JSON_THROW_ON_ERROR));
echo count($pages) . " pages exported\n";
