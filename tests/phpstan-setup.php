<?php

/*
 * This file is part of datlechin/flarum-usercard-uid.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

use Flarum\Testing\integration\Setup\SetupScript;
use Flarum\Testing\integration\UsesTmpDir;

require __DIR__.'/../vendor/autoload.php';

// flarum/phpstan installs the test site in every parallel worker when none
// exists, and the workers race. Install it once here instead.
$tmp = (new class() {
    use UsesTmpDir;
})->tmpDir();

if (file_exists("$tmp/config.php")) {
    return;
}

(new SetupScript())->run();
