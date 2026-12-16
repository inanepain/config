<?php

/**
 * Inane: Config
 *
 * Configuration helpers.
 *
 * $Id$
 *
 * $Date$
 *
 * PHP version 8.5
 *
 * @author   Philip Michael Raab<philip@cathedral.co.za>
 * @package  inanepain\config
 * @category config
 *
 * @license  UNLICENSE
 * @license  https://unlicense.org/UNLICENSE UNLICENSE
 */

declare(strict_types = 1);

use Inane\Config\Tests\Dummy;

return [
    'foo'        => 'bar',
    'components' => [
        Dummy::class => [
            'answer' => 42,
        ],
    ],
];
