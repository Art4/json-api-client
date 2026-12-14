<?php

// SPDX-FileCopyrightText: 2015-2023 Artur Weigandt https://wlabs.de/kontakt
//
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
    // The BC tests implement the interfaces the way users do; a rewrite would change what they prove.
    ->withSkip([
        __DIR__ . '/tests/BC',
    ])
    // Rules for the lowest PHP version in composer.json (require.php)
    ->withPhpSets()
;
