#!/usr/bin/env bash
# Builds a static copy of the site in _site/ for GitHub Pages (which cannot run PHP).
# Each PHP page is rendered to HTML once from storage/content.json. The admin panel and
# the enquiry form backend are not included: on the static preview the form shows the
# company email and phone instead of sending.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/_site"
cd "$ROOT"

rm -rf "$OUT"
mkdir -p "$OUT/uploads"

# Static files
cp jaraa-global.png robots.txt ./*.pdf "$OUT"/
cp -R assets clientlogos "$OUT"/
find uploads -maxdepth 1 -type f \( -name '*.jpg' -o -name '*.png' -o -name '*.webp' -o -name '*.gif' \) -exec cp {} "$OUT/uploads/" \;
touch "$OUT/.nojekyll"

# Render PHP pages to HTML
php index.php > "$OUT/index.html"
for page in industries products profiles careers; do
  php "$page.php" > "$OUT/$page.html"
done
php sitemap.php > "$OUT/sitemap.xml"
php -r '
require "partials/site.php";
foreach (site_content()["posts"] as $post) { if (!empty($post["published"])) { echo $post["id"], "\n"; } }
' | while read -r id; do
  php -r '$_GET["id"] = $argv[1]; require "blog.php";' "$id" > "$OUT/blog-$id.html"
done

# Point links at the static files
for file in "$OUT"/*.html "$OUT/sitemap.xml"; do
  sed -E -i.bak \
    -e 's#(industries|products|profiles|careers)\.php#\1.html#g' \
    -e 's#blog\.php\?id=([A-Za-z0-9_-]+)#blog-\1.html#g' \
    -e 's#sitemap\.php#sitemap.xml#g' \
    "$file"
  rm "$file.bak"
done
sed -i.bak 's#sitemap\.php#sitemap.xml#' "$OUT/robots.txt" && rm "$OUT/robots.txt.bak"

echo "Static site written to $OUT"
