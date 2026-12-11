<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

// Lets the tests of one package run with the dependencies of the root composer.json, in the OSS Scanner image. Start
// PHPUnit from the directory of the package: the autoload-dev section of its composer.json joins the root autoloader.
$loader = require dirname(__DIR__) . '/vendor/autoload.php';
$package = json_decode((string) file_get_contents('composer.json'), true, flags: \JSON_THROW_ON_ERROR);

foreach ($package['autoload-dev']['psr-4'] ?? [] as $prefix => $path) {
    $loader->addPsr4($prefix, getcwd() . '/' . $path);
}

foreach ([...$package['autoload-dev']['classmap'] ?? [], ...$package['autoload-dev']['files'] ?? []] as $file) {
    require_once $file;
}
