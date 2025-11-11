<?php
// scripts/find-datatables.php
// Recursively search the project for uses of .DataTable( and exit code 1 if any found.

$root = dirname(__DIR__);
$patterns = [
    '/\.DataTable\(/i',
    '/dataTable\(/i'
];

$extensions = ['php','blade.php','js','vue','ts','jsx','html'];

$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$matches = [];

foreach ($rii as $file) {
    if ($file->isDir()) continue;
    $path = $file->getPathname();

    // skip vendor and node_modules and storage and obvious third-party datatables bundles
    if (preg_match('#/vendor/|/node_modules/|/storage/|/public/template/assets/datatable#i', str_replace('\\', '/', $path))) continue;

    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $isBlade = str_ends_with($path, '.blade.php');
    if (!in_array($ext, ['php','js','ts','jsx','html']) && !$isBlade) continue;

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $i => $line) {
        foreach ($patterns as $pat) {
            if (preg_match($pat, $line)) {
                $matches[] = [$path, $i+1, trim($line)];
            }
        }
    }
}

if (!empty($matches)) {
    echo "Found potential DataTable initializations:\n\n";
    foreach ($matches as $m) {
        echo $m[0] . ':' . $m[1] . " => " . $m[2] . PHP_EOL;
    }
    echo "\nRecommendation: wrap initializations with $.fn.DataTable.isDataTable('#id') or destroy() before re-init.\n";
    exit(1);
}

echo "No DataTable initializations found.\n";
exit(0);
