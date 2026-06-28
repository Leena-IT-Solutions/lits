#!/bin/bash
# Run this whenever you add new pages or new Tailwind classes
cd "$(dirname "$0")"
./tailwindcss -i assets/css/input.css -o assets/css/tailwind.min.css --minify
echo "Done — $(wc -c < assets/css/tailwind.min.css) bytes"
