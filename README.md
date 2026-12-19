# Garner Starter

Starting point for a site built with [Garner](https://garnerphp.com/)
([GitHub](https://github.com/lemmon/garner-cms-php)), the flat-file PHP CMS for people and
AI agents. It has a home page, a layout, a 404 page, Tailwind CSS and an example page
with images.

## Start a site

You need PHP 8.4 or newer with `pdo_sqlite`, and Composer.

```sh
composer create-project garner/starter my-site
cd my-site
composer start
```

The site runs at `http://localhost:8000`. Pages are in `routes/`, templates in
`app/templates/`.

## Remove the examples

The starter shows a few Garner features with example content. Keep what you use and
remove the rest:

- **Images** (`/images`): delete `routes/images/`. The `gallery` template it uses,
  `app/templates/gallery.twig`, shows the images beside any page that names it in
  `+page.json`. Delete it too if no page does.

## Change the styles and scripts

The compiled CSS and JavaScript are included, so you need Node only to change them:

```sh
npm install
npm run dev      # rebuilds on every change
npm run build    # minified, the version to commit
```

Tokens are in `src/css/index.css`, styles for rendered Markdown in `src/css/copy.css`.
Scripts are in `src/js/`: `copy-button.js` adds a copy button to every code block.
Garner serves a blue square as the favicon. To use your own, add `app/favicon.ico`.

## Dev toolbar

On localhost, and anywhere else that isn't production, pages load
[dev-toolbar](https://github.com/lemmon/dev-toolbar): the current breakpoint, the viewport
size and click-to-measure rulers between elements. <kbd>Shift</kbd>+<kbd>G</kbd> shows
or hides it, <kbd>Shift</kbd>+<kbd>M</kbd> turns measuring on. It is never loaded in
production.

## Social cards

Shared links get a preview image with the page's and the site's title. The image comes
from `og.tablo.me`, a service by Garner's author, which receives only those two titles.
To use your own image, change `og:image` in `app/templates/default.twig`.

## Deploy

Point the web server at `public/` and send requests for files that don't exist to
`public/index.php`. For Apache, `public/.htaccess` does this. For Caddy or nginx you can
delete that file:

```caddyfile
example.com {
	root * /path/to/my-site/public
	php_fastcgi unix//run/php/php-fpm.sock
	file_server
}
```

```nginx
root /path/to/my-site/public;
location / {
    try_files $uri /index.php$is_args$args;
}
```

Copy `.env.example` to `.env` on the server and set `APP_URL`. After each deploy, run:

```sh
composer install --no-dev
composer deploy
```
