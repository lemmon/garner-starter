<?php

declare(strict_types=1);

namespace App\Markdown\Steps;

use League\CommonMark\Node\Block\AbstractBlock;

/**
 * A step's title or body: a `<div>` with the given class around its blocks.
 */
final class StepPart extends AbstractBlock
{
    public function __construct(
        public readonly string $class,
    ) {
        parent::__construct();
    }
}
