<?php

// Pemetaan satu-kali: Heroicon -> ikon Tabler lokal (tabler-*).
// Aman diulang (idempotent): hanya menyentuh pola Heroicon:: / heroicon-o|m|s-.
require __DIR__.'/../vendor/autoload.php';

use App\Support\TablerIcons;

$map = TablerIcons::heroiconMap();

$kebab = fn (string $s): string => strtolower(preg_replace(
    '/(?<=[a-z0-9])(?=[A-Z])|(?<=[A-Za-z])(?=[0-9])|(?<=[0-9])(?=[A-Za-z])/',
    '-',
    $s
)); // Cog6Tooth -> cog-6-tooth; CurrencyDollar -> currency-dollar

$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__.'/../app/Filament', FilesystemIterator::SKIP_DOTS));
$changed = [];
$kept = [];

foreach ($files as $file) {
    if ($file->getExtension() !== 'php') {
        continue;
    }
    $path = $file->getPathname();
    $src = file_get_contents($path);
    $orig = $src;

    // 1. Heroicon::OutlinedFoo / Heroicon::SolidFoo -> 'tabler-bar'
    $src = preg_replace_callback(
        '/Heroicon::(?:Outlined|Solid|Mini)([A-Za-z0-9]+)/',
        function ($m) use ($map, $kebab, $path, &$kept) {
            $key = $kebab($m[1]);
            $target = $map[$key] ?? null;
            if ($target && TablerIcons::has($target)) {
                return "'tabler-{$target}'";
            }
            $kept[] = "{$path} :: {$m[0]} (tanpa padanan)";

            return $m[0];
        },
        $src
    );

    // 2. 'heroicon-o-foo-bar' / "heroicon-m-..." -> 'tabler-baz'
    $src = preg_replace_callback(
        '/([\'"])heroicon-[oms]-([a-z0-9-]+)\1/',
        function ($m) use ($map, &$kept, $path) {
            $target = $map[$m[2]] ?? null;
            if ($target && TablerIcons::has($target)) {
                return "'tabler-{$target}'";
            }
            $kept[] = "{$path} :: heroicon {$m[2]} (tanpa padanan)";

            return $m[0];
        },
        $src
    );

    if ($src !== $orig) {
        // 3. Hapus import Heroicon bila tak terpakai lagi
        if (! str_contains($src, 'Heroicon::')) {
            $src = preg_replace('/^use Filament\\\\Support\\\\Icons\\\\Heroicon;\n/m', '', $src);
        }
        file_put_contents($path, $src);
        $changed[] = $path;
    }
}

echo 'DIUBAH: '.count($changed)."\n";
foreach ($changed as $c) {
    echo '  '.$c."\n";
}
echo 'DIPERTAHANKAN ('.count(array_unique($kept))."):\n";
foreach (array_unique($kept) as $k) {
    echo '  '.$k."\n";
}
