#!/usr/bin/env bash
# Builds a static copy of the site in _site/ for GitHub Pages (which cannot run PHP).
# PHP pages are rendered to HTML once, and the homepage reads content.json instead of
# admin/public-content.php. The admin panel is not included.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/_site"
cd "$ROOT"

rm -rf "$OUT"
mkdir -p "$OUT/uploads"

# Static files
cp index.html jaraa-global.png ./*.jpg ./*.pdf "$OUT"/
cp -R clientlogos "$OUT"/
find uploads -maxdepth 1 -type f \( -name '*.jpg' -o -name '*.png' -o -name '*.webp' -o -name '*.gif' \) -exec cp {} "$OUT/uploads/" \;
touch "$OUT/.nojekyll"

# Public content only (published posts, settings, gallery). Never storage/admin.json.
php admin/public-content.php > "$OUT/content.json"

# Render PHP pages to HTML
php careers.php > "$OUT/careers.html"
php profiles.php > "$OUT/profiles.html"
php -r '
$content = json_decode(file_get_contents($argv[1]), true);
foreach ($content["posts"] as $post) { echo $post["id"], "\n"; }
' "$OUT/content.json" | while read -r id; do
  php -r '$_GET["id"] = $argv[1]; require "blog.php";' "$id" > "$OUT/blog-$id.html"
done

# Point links at the static files
for file in "$OUT"/*.html; do
  sed -i.bak \
    -e "s#admin/public-content.php#content.json#g" \
    -e "s#careers\.php#careers.html#g" \
    -e "s#profiles\.php#profiles.html#g" \
    -e "s#'blog.php?id='+encodeURIComponent(post.id)#'blog-'+encodeURIComponent(post.id)+'.html'#g" \
    "$file"
  rm "$file.bak"
done

echo "Static site written to $OUT"
