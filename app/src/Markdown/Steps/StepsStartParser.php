<?php

declare(strict_types=1);

namespace App\Markdown\Steps;

use League\CommonMark\Parser\Block\BlockStart;
use League\CommonMark\Parser\Block\BlockStartParserInterface;
use League\CommonMark\Parser\Cursor;
use League\CommonMark\Parser\MarkdownParserStateInterface;

/**
 * Opens a container on a `:::steps` line (three or more colons).
 */
final class StepsStartParser implements BlockStartParserInterface
{
    public function tryStart(Cursor $cursor, MarkdownParserStateInterface $parserState): ?BlockStart
    {
        if ($cursor->isIndented() || $cursor->getNextNonSpaceCharacter() !== ':') {
            return BlockStart::none();
        }

        if (preg_match('/^[ \t]*(:{3,})[ \t]*steps[ \t]*$/', $cursor->getRemainder(), $matches) !== 1) {
            return BlockStart::none();
        }

        $cursor->advanceToEnd();

        return BlockStart::of(new StepsParser(strlen($matches[1])))->at($cursor);
    }
}
