# Maintaining the starter

This folder isn't part of a site created from the starter.

- **Don't commit `composer.lock` or `package-lock.json`.** New sites should get current
  dependencies, not the ones from the starter's last release.
- **After each Garner minor release,** raise `garner/cms` in `composer.json`, read
  Garner's changelog for anything the starter uses, and tag a new version. Under 0.x,
  `^0.11` doesn't include 0.12.
- **After changing styles, scripts or templates,** run `npm run build` and commit
  `public/assets/`.
- Keep it small. Something belongs here only if nearly every site needs it.
