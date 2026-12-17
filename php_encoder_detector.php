#!/usr/bin/env php
<?php
/**
 * PHP Encoder & Obfuscator Detector — zero-dependency PHP 7.4/8.x CLI.
 * Read-only header scanner; never executes scanned files.
 * https://decodesrc.com
 */
if ($argc < 2) {
    fwrite(STDERR, "Usage: php php_encoder_detector.php <file-or-dir>\n");
    exit(2);
}
$target = $argv[1];
if (!file_exists($target)) {
    fwrite(STDERR, "Error: path not found: {$target}\n");
    exit(2);
}

function detectEncoder(string $data): string {
    $head = substr($data, 0, 8192);
    if (strpos($head, 'ionCube Loader') !== false || strpos($head, 'ioncube_loader') !== false) return 'ionCube';
    if (strpos($head, 'sg_load(') !== false || strpos($head, 'SourceGuardian') !== false) return 'SourceGuardian';
    if (strpos($head, '<?php @Zend;') === 0 || strpos($head, 'Zend Guard') !== false) return 'Zend Guard';
    if (strpos($head, 'swoole_compiler') !== false || strpos($head, 'swoole_loader') !== false) return 'Swoole Compiler';
    if (strpos($head, 'nu_coder') !== false || strpos($head, 'NuSphere') !== false) return 'Nu-Coder';
    if (strpos($head, 'mfenc') !== false || stripos($head, 'mofang') !== false) return 'Mofang / mfenc';
    if (strpos($head, 'bolt_decrypt(') !== false) return 'PHPBolt';
    if (strpos($head, 'phpshield_load(') !== false) return 'phpShield';
    if (strpos($head, "\xe8\x16\xa4\x0c\xf2\xb2\x60\xee") === 0) return 'php-beast';
    if (strpos($head, 'a57f658413a1a067') === 0) return 'ScrewPlus';
    if (strpos($head, "\tPM9SCREW\t") === 0) return 'php_screw';
    if (strpos($head, "\tSCREWIM DATA\t") === 0) return 'ScrewIm';
    if (preg_match('/\b(?:eval|assert)\s*\(\s*(?:gzinflate|gzuncompress|base64_decode|str_rot13)\s*\(/i', $head)) return 'eval / base64 wrapper';
    if (preg_match_all('/\bgoto\s+[A-Za-z0-9_\x80-\xff]+;/', substr($data, 0, 32768)) >= 12) return 'goto obfuscator';
    return '';
}

$exts = ['php', 'php3', 'php4', 'php5', 'php7', 'phtml', 'inc', 'phar'];
$files = [];
if (is_file($target)) {
    $files[] = $target;
} else {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($target, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if ($f->isFile() && in_array(strtolower($f->getExtension()), $exts, true)) {
            $files[] = $f->getPathname();
        }
    }
    sort($files);
}

$hits = [];
$counts = [];
foreach ($files as $p) {
    $raw = @file_get_contents($p, false, null, 0, 65536);
    if ($raw === false) continue;
    $enc = detectEncoder($raw);
    if ($enc !== '') {
        $rel = is_dir($target) ? ltrim(str_replace(realpath($target), '', realpath($p)), '/\\') : basename($p);
        $hits[] = [$enc, $rel];
        $counts[$enc] = ($counts[$enc] ?? 0) + 1;
    }
}
arsort($counts);

echo "Scanned " . count($files) . " PHP file(s) (" . count($hits) . " encoded/obfuscated):\n\n";
foreach ($counts as $k => $n) {
    printf("  %-26s %d\n", $k, $n);
}
if ($hits) {
    echo "\nFiles:\n";
    foreach (array_slice($hits, 0, 50) as [$enc, $rel]) {
        echo "  [{$enc}] {$rel}\n";
    }
    echo "\n" . str_repeat('-', 60) . "\n";
    echo "Need clean source, IOC/license audit, or PHP 8.4 migration?\n";
    echo "-> Free preview & batch decode: https://decodesrc.com/?utm_source=github&utm_medium=php-cli&utm_campaign=encoder-detector\n";
    echo "-> Free snippet deobfuscator (<=5 KB): https://decodesrc.com/tools/php-deobfuscator\n";
} else {
    echo "  No encoded or obfuscated PHP files detected.\n";
}
