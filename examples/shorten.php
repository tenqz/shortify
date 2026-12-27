<?php

declare(strict_types=1);

use Tenqz\Shortify\Exceptions\InvalidUrlException;
use Tenqz\Shortify\Infrastructure\Repository\InMemoryRepository;
use Tenqz\Shortify\Shortify;

require __DIR__ . '/../vendor/autoload.php';

if ($argc !== 2) {
    fwrite(STDERR, "Usage: php examples/shorten.php <url>\n");
    exit(1);
}

$shortify = new Shortify(new InMemoryRepository());

try {
    $code = $shortify->shorten($argv[1])->getShortCode();
    echo "Short code: ", $code, PHP_EOL;
    echo "Expanded URL: ", $shortify->expand($code), PHP_EOL;
} catch (InvalidUrlException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
