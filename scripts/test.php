<?php

declare(strict_types=1);

$mode = $argv[1] ?? 'full';
if (! in_array($mode, ['full', 'fast', 'baseline'], true)) {
    fwrite(STDERR, "Usage: php scripts/test.php full|fast|baseline [--processes=N] [--profile]\n");
    exit(2);
}

$extra = array_slice($argv, 2);
foreach ($extra as $arg) {
    if ($arg !== '--profile' && ! preg_match('/^--processes=[1-9][0-9]*$/', $arg)) {
        fwrite(STDERR, "Unsupported test runner argument: {$arg}\n");
        exit(2);
    }
}

$pcov = extension_loaded('pcov') && (bool) ini_get('pcov.enabled');
$xdebug = extension_loaded('xdebug');
$driver = $pcov ? 'pcov' : ($xdebug ? 'xdebug' : 'none');
if ($mode === 'baseline' && $driver === 'none') {
    fwrite(STDERR, "TIA baseline requires an enabled PCOV or installed Xdebug extension.\n");
    exit(2);
}

if ($mode === 'fast' && $driver === 'none') {
    fwrite(STDOUT, "No coverage driver; running the complete suite without TIA.\n");
    $mode = 'full';
}

putenv('XDEBUG_MODE='.(($mode !== 'full' && $driver === 'xdebug') ? 'coverage' : 'off'));
$args = [PHP_BINARY];
if ($mode === 'full') {
    $args = [...$args, '-d', 'pcov.enabled=0'];
}
$args = [...$args, 'vendor/bin/pest', '--parallel', '--compact'];
$args[] = $mode === 'full' ? '--no-tia' : '--tia';
if ($mode === 'baseline') {
    $args[] = '--fresh';
}
$args = [...$args, ...$extra];
fwrite(STDOUT, 'Test mode: '.$mode.'; coverage: '.($mode === 'full' ? 'off' : $driver).PHP_EOL);
$process = proc_open($args, [STDIN, STDOUT, STDERR], $pipes, dirname(__DIR__));
exit(is_resource($process) ? proc_close($process) : 1);
