<?php

use Rector\Config\RectorConfig;
use Rector\Php55\Rector\Class_\ClassConstantToSelfClassRector;

return RectorConfig::configure()
    ->withPaths([__DIR__.'/src', __DIR__.'/tests'])
    ->withPhpSets(php85: true)
    ->withAttributesSets(phpunit: true)
    // static::class names the subclass in messages; self::class would not.
    ->withSkip([ClassConstantToSelfClassRector::class]);
