<?php

declare(strict_types=1);

namespace App\Markdown\Steps;

use League\CommonMark\Node\Block\AbstractBlock;

/**
 * A `:::steps` container while the document is parsed. StepsListener
 * replaces each one with an ordered list, so none is ever rendered.
 */
final class Steps extends AbstractBlock {}
