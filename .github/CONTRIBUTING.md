# Maintaining the starter

This folder isn't part of a site created from the starter.

- **Don't commit `composer.lock` or `package-lock.json`.** New sites should get current
  dependencies, not the ones from the starter's last release.
- **`garner/cms` is pinned to one minor version** (`^0.13`, which under 0.x means
  0.13.x). Patch releases come through, and a breaking 0.x minor doesn't. Garner releases
  don't touch the starter. Move the pin when you next work on the starter: set the new
  minor, read Garner's changelog for anything the starter uses, and tag. There is nothing
  else to track between the two.
- **After changing styles, scripts or templates,** run `npm run build` and commit
  `public/assets/`.
- Keep it small. Something belongs here if nearly every site needs it, or as example
  content that shows a Garner feature. Every example gets a removal recipe in the
  README's "Remove the examples" section.
