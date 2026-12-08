<?php

declare(strict_types=1);

namespace App\Markdown\Steps;

use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Extension\CommonMark\Node\Block\HtmlBlock;
use League\CommonMark\Node\Block\AbstractBlock;
use League\CommonMark\Parser\Block\AbstractBlockContinueParser;
use League\CommonMark\Parser\Block\BlockContinue;
use League\CommonMark\Parser\Block\BlockContinueParserInterface;
use League\CommonMark\Parser\Cursor;

/**
 * Keeps a `:::steps` container open, holding any blocks, until a line of
 * only colons at least as long as the opening fence. A longer outer fence
 * lets another container sit inside it. Inside a fenced code block or an
 * HTML block (a comment) a colon line belongs to that block, so an example
 * of this syntax can sit in a step and commented-out steps stay hidden.
 *
 * TODO: a code fence left unclosed inside a quote or list item still holds
 * a colon line after that quote or item ends, so the steps stay open. Only
 * the innermost block is asked; checking every block between would mean
 * tracking parsers CommonMark doesn't hand to tryContinue().
 */
final class StepsParser extends AbstractBlockContinueParser
{
    private readonly Steps $block;

    public function __construct(
        private readonly int $fenceLength,
    ) {
        $this->block = new Steps();
    }

    public function getBlock(): Steps
    {
        return $this->block;
    }

    public function isContainer(): bool
    {
        return true;
    }

    public function canContain(AbstractBlock $childBlock): bool
    {
        return true;
    }

    public function tryContinue(Cursor $cursor, BlockContinueParserInterface $activeBlockParser): ?BlockContinue
    {
        if (
            !self::belongsToRawBlock($cursor, $activeBlockParser)
            && !$cursor->isIndented()
            && preg_match('/^[ \t]*(:{3,})[ \t]*$/', $cursor->getRemainder(), $matches) === 1
            && strlen($matches[1]) >= $this->fenceLength
        ) {
            return BlockContinue::finished();
        }

        return BlockContinue::at($cursor);
    }

    /**
     * Whether the line is content of an open code or HTML block. The
     * container is asked before the blocks inside it, so this asks the
     * innermost one, on a copy of the cursor, whether it takes the line: an
     * HTML comment that ended on an earlier line does not.
     */
    private static function belongsToRawBlock(Cursor $cursor, BlockContinueParserInterface $activeBlockParser): bool
    {
        $block = $activeBlockParser->getBlock();

        if (!$block instanceof FencedCode && !$block instanceof HtmlBlock) {
            return false;
        }

        return $activeBlockParser->tryContinue(clone $cursor, $activeBlockParser) !== null;
    }
}
