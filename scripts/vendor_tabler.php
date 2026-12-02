<?php

// Unduh SATU KALI: @tabler/core@1.7.1 (MIT) -> public/vendor/tabler (pin versi).
$base = 'https://cdn.jsdelivr.net/npm/@tabler/core@1.7.1/dist';
$files = [
    'css/tabler.min.css' => 'css/tabler.min.css',
    'js/tabler.min.js' => 'js/tabler.min.js',
];
$dest = __DIR__.'/../public/vendor/tabler';
foreach ($files as $remote => $local) {
    $target = $dest.'/'.$local;
    @mkdir(dirname($target), 0777, true);
    $data = file_get_contents($base.'/'.$remote);
    if ($data === false) {
        fwrite(STDERR, "GAGAL: {$remote}\n");
        exit(1);
    }
    file_put_contents($target, $data);
    echo 'OK '.strlen($data)." bytes -> {$target}\n";
}
echo "--- referensi eksternal di CSS ---\n";
$css = file_get_contents($dest.'/css/tabler.min.css');
preg_match_all('/https?:\/\/[^"\'()\s]+/', $css, $m);
$ext = array_values(array_unique(array_filter($m[0], fn ($u) => ! str_starts_with($u, 'data:'))));
echo empty($ext) ? "(tidak ada)\n" : implode("\n", array_slice($ext, 0, 20))."\n";
echo 'total unik: '.count($ext)."\n";
