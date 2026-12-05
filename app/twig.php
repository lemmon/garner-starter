<?php

declare(strict_types=1);

use Garner\Core\Application;
use Twig\Environment;
use Twig\TwigFunction;

return static function (Environment $twig, Application $app): void {
    $twig->addGlobal('is_production', $app->config('app.environment') === 'production');

    // Social card image: the Tablo card service renders the base64url payload
    // {t: title, a: author} into a 1200×630 PNG.
    $twig->addFunction(new TwigFunction('og_image', static function (
        string $title,
        string $author,
    ): string {
        $payload = (string) json_encode(['t' => $title, 'a' => $author]);

        return sprintf('https://og.tablo.me/card/%s.png', strtr(
            rtrim(base64_encode($payload), '='),
            ['+' => '-', '/' => '_'],
        ));
    }));
};
