This page is two files: `routes/+page.json` holds its title, `routes/main.md` its text. Edit either one and reload.

## How it works

There is no database and no admin panel. The site is a folder of files, so you can read, change and undo everything in a text editor or with Git.

- Every folder in `routes/` with a `+page.json` is a page, and its path is its address: `routes/about/` is `/about`.
- A page's text sits beside it. `main.md` becomes `content.main` in the template, and a JSON or YAML file becomes structured data.
- Pages render through Twig templates in `app/templates/`: `default.twig`, unless a page's `+page.json` names another with `"template"`.
- `public/` is the web root. `runtime/` holds an index and caches that Garner rebuilds from the files.

## Next steps

{.steps}
1. ### Name the site

   Set its title in `routes/+site.json`. It appears in the header, in the browser tab and on the preview image when someone shares a link.

2. ### Add a page

   Create it from the command line, and it appears in the navigation on its own:

   ```sh
   vendor/bin/garner page:create about --title="About"
   ```

   Then write its text in `routes/about/main.md`.

3. ### Change the layout

   Templates are in `app/templates/`, styles in `src/css/`. On localhost, press `Shift`{.kbd}+`G`{.kbd} for the [dev toolbar](https://github.com/lemmon/dev-toolbar), which shows the current breakpoint, the viewport size and spacing rulers.

4. ### Work with an AI agent

   People and agents edit the same files, so you can review an agent's changes like any other. `AGENTS.md` shows the agent around and points it to Garner's own guide, `vendor/garner/cms/llms.txt`.

   Ask in plain words, such as "add a Contact page with our opening hours". As the site grows, add your own rules to `AGENTS.md`.

## Going live

Any host with PHP 8.4 or newer and `pdo_sqlite` can run the site. Point the web server at `public/`, set `APP_URL` in `.env`, and run `composer deploy` after each update. The README has the setup for Apache, Caddy and nginx.

Garner treats every host but localhost as production, unless `APP_ENV` says otherwise. There, the dev toolbar is left out.
