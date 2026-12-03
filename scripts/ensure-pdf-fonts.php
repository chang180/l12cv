<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$fonts = $root.'/vendor/tecnickcom/tc-lib-pdf-font/target/fonts';

if (is_file($fonts.'/core/helvetica.json') && is_file($fonts.'/cid0/cid0ct.json')) {
    exit(0);
}

$builder = $root.'/vendor/tecnickcom/tc-lib-pdf-font/util/build_fonts.php';
if (! is_file($builder)) {
    fwrite(STDERR, "TCPDF font builder is missing. Run composer install.\n");
    exit(1);
}

$process = proc_open([PHP_BINARY, '-d', 'memory_limit=1G', $builder], [STDIN, STDOUT, STDERR], $pipes, $root);
$status = is_resource($process) ? proc_close($process) : 1;
if ($status !== 0 || ! is_file($fonts.'/core/helvetica.json') || ! is_file($fonts.'/cid0/cid0ct.json')) {
    fwrite(STDERR, "Required TCPDF fonts could not be generated.\n");
    exit(1);
}
