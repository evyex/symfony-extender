<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;
use PhpCsFixer\Runner\Parallel\ParallelConfigFactory;

$config = new Config()
    ->setParallelConfig(ParallelConfigFactory::detect()) // @TODO 4.0 no need to call this manually
    ->setRiskyAllowed(false)
    ->setRules([
        '@auto' => true,
        '@PhpCsFixer' => true,
        'new_expression_parentheses' => false,
        'phpdoc_to_comment' => false,
    ])
    // 💡 by default, Fixer looks for `*.php` files excluding `./vendor/` - here, you can groom this config
    ->setFinder(
        (new Finder())->in(__DIR__ . '/src')->in(__DIR__ . '/tests')
    )
;

if (PHP_VERSION_ID >= 80600 && $config instanceof Config) {
    $config->setUnsupportedPhpVersionAllowed(true);
}

return $config;
