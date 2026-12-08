<?php

declare(strict_types=1);

namespace App\Markdown\Steps;

use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;

final class StepPartRenderer implements NodeRendererInterface
{
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): \Stringable
    {
        StepPart::assertInstanceOf($node);

        $separator = $childRenderer->getInnerSeparator();

        return new HtmlElement(
            'div',
            ['class' => $node->class],
            $separator . $childRenderer->renderNodes($node->children()) . $separator,
        );
    }
}
