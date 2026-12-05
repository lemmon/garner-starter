// Copy buttons on code blocks: every <pre> inside .copy gets a button that
// copies its code, cloned from the <template id="copy-button"> in
// default.twig so the icons stay Twig partials. The button swaps its copy
// icon for a check for a second, and its status region tells screen readers.
// Without the clipboard API (plain HTTP outside localhost) no buttons appear.

const CONFIRM_MS = 1000;

export function initializeCopyButtons() {
  const template = document.getElementById("copy-button");
  if (!template || !navigator.clipboard) return;

  for (const pre of document.querySelectorAll(".copy pre")) {
    const fragment = template.content.cloneNode(true);
    const button = fragment.querySelector("button");
    const status = fragment.querySelector("[role=status]");
    const [copyIcon, checkIcon] = button.querySelectorAll("[data-icon]");
    let timeout;

    button.addEventListener("click", () => {
      const text = (pre.querySelector("code") ?? pre).textContent.replace(
        /\n$/,
        "",
      );

      navigator.clipboard
        .writeText(text)
        .then(() => {
          clearTimeout(timeout);
          copyIcon.hidden = true;
          checkIcon.hidden = false;
          status.textContent = "Copied to clipboard";
          timeout = setTimeout(() => {
            copyIcon.hidden = false;
            checkIcon.hidden = true;
            status.textContent = "";
          }, CONFIRM_MS);
        })
        .catch(() => {});
    });

    // Only the elements: the template's whitespace would show up inside <pre>.
    pre.append(button, status);
  }
}
