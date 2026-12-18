#!/usr/bin/env bash
# Builds a static copy of the site in _site/ for GitHub Pages (which cannot run PHP).
# PHP pages are rendered to HTML once, and the public site content (contact details,
# gallery, published posts) is saved as content.json for the home page to load.
# Not included: the admin panel, storage/ (admin login, enquiries) and the enquiry form
# backend. On the static preview the form asks visitors to call or email instead.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/_site"
cd "$ROOT"

rm -rf "$OUT"
mkdir -p "$OUT"
touch "$OUT/.nojekyll"

# Public images, video and PDFs, keeping their folders. New image folders are picked up
# automatically; code and private folders are never copied.
find . \( -path ./_site -o -path ./admin -o -path ./storage -o -path ./scripts -o -path './.*' \) -prune -o \
  -type f \( -iname '*.jpg' -o -iname '*.jpeg' -o -iname '*.png' -o -iname '*.webp' -o -iname '*.gif' \
  -o -iname '*.svg' -o -iname '*.ico' -o -iname '*.mp4' -o -iname '*.webm' -o -iname '*.pdf' \) -print0 |
while IFS= read -r -d '' file; do
  mkdir -p "$OUT/$(dirname "$file")"
  cp "$file" "$OUT/$file"
done

# Pages
cp index.html industries.html "$OUT"/
php profiles.php > "$OUT/profiles.html"
php careers.php > "$OUT/careers.html"

# Same public data the live site serves: no enquiries and no draft posts
php admin/public-content.php > "$OUT/content.json"

php -r '
$content = json_decode(file_get_contents($argv[1]), true);
if (!isset($content["settings"], $content["gallery"], $content["posts"])) {
    fwrite(STDERR, "Could not read the site content.\n");
    exit(1);
}
foreach ($content["posts"] as $post) { echo $post["id"], "\n"; }
' "$OUT/content.json" | while IFS= read -r id; do
  php -r '$_GET["id"] = $argv[1]; require "blog.php";' "$id" > "$OUT/blog-$id.html"
done

# Point pages at the static files. Stops the build if the home page code these
# replacements rely on has changed, instead of publishing a broken page.
php -r '
$out = $argv[1];
$page = file_get_contents("$out/index.html");
$replacements = [
    // Load the content from the static file
    "~fetch\(\x27admin/public-content\.php\x27,\{cache:~" => "fetch(\x27content.json\x27,{cache:",
    // Article links
    "~\x27blog\.php\?id=\x27\+encodeURIComponent\(post\.id\)~" => "\x27blog-\x27+encodeURIComponent(post.id)+\x27.html\x27",
    // The enquiry form has nowhere to send to
    "~const response=await fetch\(\x27admin/public-content\.php\x27,\{method:\x27POST\x27[^\n]*~" =>
        "throw new Error(\x27This preview cannot send enquiries. Please call \x27+\$(\x27#contactPhone\x27).textContent+\x27 or email \x27+\$(\x27#contactEmail\x27).textContent+\x27.\x27);",
    // No admin panel here
    "~<a [^>]*href=\"admin/index\.php\"[^>]*>.*?</a>~s" => "",
];
foreach ($replacements as $pattern => $replacement) {
    $page = preg_replace_callback($pattern, static fn() => $replacement, $page, -1, $count);
    if ($count !== 1) {
        fwrite(STDERR, "index.html has changed: expected 1 match, found $count, for $pattern\n");
        exit(1);
    }
}
file_put_contents("$out/index.html", $page);

foreach (glob("$out/*.html") as $file) {
    $html = preg_replace("~\b(profiles|careers)\.php\b~", "$1.html", file_get_contents($file));
    if (preg_match("~[\w/-]+\.php\b~", $html, $match)) {
        fwrite(STDERR, basename($file) . " still links to $match[0], which GitHub Pages cannot run.\n");
        exit(1);
    }
    file_put_contents($file, $html);
}
' "$OUT"

echo "Static site written to $OUT"
