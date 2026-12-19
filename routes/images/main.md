An image beside a page belongs to it: `sailing.webp` sits in `routes/images/`, next to this text. The `gallery` template shows every image of its page, in filename order.

Alt text and a caption come from a sidecar file with the same name plus `.json`, such as `sailing.webp.json`. Width and height are read from the image itself, so the layout doesn't jump while it loads.

The original is 2400 pixels wide. The template asks for smaller copies with `srcset`, and Garner writes each one the first time the page needs it, so a phone downloads a fraction of the file.
