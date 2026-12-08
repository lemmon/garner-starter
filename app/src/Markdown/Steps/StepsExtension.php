<?php

declare(strict_types=1);

namespace App\Markdown\Steps;

use League\CommonMark\Environment\EnvironmentBuilderInterface;
use League\CommonMark\Event\DocumentParsedEvent;
use League\CommonMark\Extension\ExtensionInterface;

/**
 * Numbered steps written as headings in a `:::steps` container:
 *
 *     :::steps
 *
 *     ### Install
 *
 *     Text, lists and code blocks of the first step.
 *
 *     ### Configure
 *
 *     :::
 *
 * The first heading's level starts each step, and everything up to the next
 * heading of that level is its body. Content before the first heading stays
 * in front of the list. Each step is a `<li class="step">` holding a
 * `.step-title` div with its heading and, when there is more, a `.step-body`
 * div; `.copy .steps` in `src/css/copy.css` styles them.
 */
final class StepsExtension implements ExtensionInterface
{
    public function register(EnvironmentBuilderInterface $environment): void
    {
        $environment->addBlockStartParser(new StepsStartParser());
        $environment->addRenderer(StepPart::class, new StepPartRenderer());

        // After the attributes extension (priority 0), so `{#id .class}` on
        // the line above `:::steps` has reached the container and is carried
        // over to the list.
        $environment->addEventListener(DocumentParsedEvent::class, new StepsListener(), -10);
    }
}
