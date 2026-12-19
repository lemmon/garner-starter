# AGENTS.md

This site runs on [Garner](https://github.com/lemmon/garner-cms-php), a flat-file PHP
CMS.

Read `vendor/garner/cms/llms.txt` before working on routes, pages, content, templates
or controllers. When updating `garner/cms`, read `vendor/garner/cms/CHANGELOG.md` for
every version in between: 0.x releases can contain breaking changes.

- Pages and their content are in `routes/`, templates in `app/templates/`.
- Styles use Tailwind CSS, scripts are bundled with esbuild. Edit `src/css/` and
  `src/js/`, never the generated `public/assets/main.css` and `public/assets/main.js`.
- Colors and the type scale are tokens in `src/css/index.css`. Rendered Markdown goes in
  a `.copy` block (`src/css/copy.css`). Garner strips raw HTML from Markdown, so write
  keys as `` `Shift`{.kbd} `` instead of `<kbd>`.
- Numbered steps are headings between `:::steps` and `:::`: each heading of the
  first heading's level starts a step. The extension is in `app/src/Markdown/Steps/`,
  registered in `config/app.php`.
- Run `npm run build` after changing styles or scripts, or using new Tailwind classes,
  and commit `public/assets/` with the change. The server doesn't need Node.
- Run `vendor/bin/garner validate` after changing pages or content.
- `routes/images/` is example content. The README's "Remove the examples" section
  says how to remove it; do so when asked to clean up the starter.
