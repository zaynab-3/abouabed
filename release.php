<?php

// Run from the synced laptop checkout. Only committed files enter staging.
chdir(__DIR__);
function runBuild(string $command): void
{
    passthru($command, $status);
    if ($status !== 0) {
        throw new RuntimeException("Failed to run $command");
    }
}
runBuild('git diff --quiet HEAD --');
$revision = trim((string) shell_exec('git rev-parse --short=12 HEAD'));
if (! preg_match('/^[a-f0-9]{12,40}$/', $revision)) {
    throw new RuntimeException('No Git revision');
}
$base = sys_get_temp_dir().DIRECTORY_SEPARATOR.'abouabed-'.bin2hex(random_bytes(6));
mkdir($base, 0700);
$archive = $base.DIRECTORY_SEPARATOR.'src.zip';
$stage = $base.DIRECTORY_SEPARATOR.'app';
runBuild('git archive --format=zip --output='.escapeshellarg($archive).' HEAD');
$src = new ZipArchive;
if ($src->open($archive) !== true || ! $src->extractTo($stage)) {
    throw new RuntimeException('Extraction failed');
}
$src->close();
chdir($stage);
if (file_exists('.env')) {
    throw new RuntimeException('Refusing to package .env');
}
runBuild('composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader --no-scripts');
$out = dirname(__DIR__).DIRECTORY_SEPARATOR."AbouAbed-cPanel-$revision.zip";
$zip = new ZipArchive;
if ($zip->open($out, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    throw new RuntimeException('Cannot open output');
}
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($stage, FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    $path = str_replace('\\', '/', substr($file->getPathname(), strlen($stage) + 1));
    if (str_starts_with($path, 'tests/') || in_array($path, ['phpunit.xml', 'release.php', '.gitattributes'])) {
        continue;
    }
    if ($file->isLink() || ! $zip->addFile($file->getPathname(), $path)) {
        throw new RuntimeException($path);
    }
}
if (! $zip->close()) {
    throw new RuntimeException('ZIP write failed');
}
echo "Created $out".PHP_EOL;
