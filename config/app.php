<?php

declare(strict_types=1);

use App\Markdown\Steps\StepsExtension;

// Merged over Garner's own config/app.php (vendor/garner/cms/config/app.php),
// so only what this site changes goes here.
return [
    'markdown' => [
        'extensions' => [StepsExtension::class],
    ],
];
