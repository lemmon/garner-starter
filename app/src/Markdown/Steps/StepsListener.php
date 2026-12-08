<?php

declare(strict_types=1);

namespace App\Markdown\Steps;

use League\CommonMark\Event\DocumentParsedEvent;
use League\CommonMark\Extension\CommonMark\Node\Block\Heading;
use League\CommonMark\Extension\CommonMark\Node\Block\ListBlock;
use League\CommonMark\Extension\CommonMark\Node\Block\ListData;
use League\CommonMark\Extension\CommonMark\Node\Block\ListItem;

/**
 * Turns each parsed Steps container into `<ol class="steps">`, one item per
 * heading of the level its first heading has. `role="list"` keeps list
 * semantics in Safari, which drops them from lists styled without markers.
 */
final class StepsListener
{
    public function __invoke(DocumentParsedEvent $event): void
    {
        $containers = [];

        foreach ($event->getDocument()->iterator() as $node) {
            if ($node instanceof Steps) {
                $containers[] = $node;
            }
        }

        foreach ($containers as $steps) {
            self::transform($steps);
        }
    }

    private static function transform(Steps $steps): void
    {
        $level = null;

        foreach ($steps->children() as $child) {
            if ($child instanceof Heading) {
                $level = $child->getLevel();
                break;
            }
        }

        // No heading, no steps: leave the content in place, unwrapped.
        if ($level === null) {
            foreach ($steps->children() as $child) {
                $steps->insertBefore($child);
            }

            $steps->detach();

            return;
        }

        $data = new ListData();
        $data->type = ListBlock::TYPE_ORDERED;
        $data->start = 1;
        $data->delimiter = ListBlock::DELIM_PERIOD;
        $data->markerOffset = 0;

        $list = new ListBlock($data);
        $attributes = $steps->data->get('attributes', []);
        $attributes['class'] = trim('steps ' . ($attributes['class'] ?? ''));
        $attributes['role'] = 'list';
        $list->data->set('attributes', $attributes);

        $item = null;
        $body = null;

        foreach ($steps->children() as $child) {
            if ($child instanceof Heading && $child->getLevel() === $level) {
                $item = new ListItem($data);
                $item->data->set('attributes', ['class' => 'step']);
                $title = new StepPart('step-title');
                $title->appendChild($child);
                $item->appendChild($title);
                $list->appendChild($item);
                $body = null;

                continue;
            }

            if ($item === null) {
                $steps->insertBefore($child);

                continue;
            }

            if ($body === null) {
                $body = new StepPart('step-body');
                $item->appendChild($body);
            }

            $body->appendChild($child);
        }

        $steps->replaceWith($list);
    }
}
