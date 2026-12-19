<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php55\Rector\ClassConstFetch\StaticToSelfOnFinalClassRector;
use Rector\Php81\Rector\Property\ReadOnlyPropertyRector;
use Rector\Php82\Rector\Class_\ReadOnlyClassRector;
use Rector\Php83\Rector\ClassConst\AddTypeToConstRector;
use Rector\PHPUnit\Set\PHPUnitSetList;

return RectorConfig::configure()
    ->withImportNames(importShortClasses: false, removeUnusedImports: true)
    ->withAttributesSets(behat: true)
    ->withPhpSets()
    ->withSets([
        PHPUnitSetList::PHPUNIT_110,
    ])
    ->withSkip([
        // enable one by one, each changes many files
        AddTypeToConstRector::class,
        ReadOnlyClassRector::class,
        ReadOnlyPropertyRector::class,
        StaticToSelfOnFinalClassRector::class,
    ])
;
