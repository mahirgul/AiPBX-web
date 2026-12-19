#!/bin/sh
# aipbx.bid/docs — keeps the documentation in step with the AiPBX repository.
#
# The site shows docs/*.md of github.com/mahirgul/AiPBX with the repository's
# own renderer (web/src/services/DocsService.php), the same text the AiPBX portal
# shows under Admin → Help. This pulls only those paths and the root documents (sparse checkout)
# into ../aipbx-docs and writes sitemap-docs.xml. Run hourly by
# /etc/cron.d/aipbx-docs; nothing on the site is edited by hand for the docs.
set -eu
SRC=/var/www/aipbx.bid/aipbx-docs
WEB=/var/www/aipbx.bid/public_html
REPO=https://github.com/mahirgul/AiPBX.git
BRANCH=${BRANCH:-main}

if [ ! -d "$SRC/.git" ]; then
    git clone -q --depth 1 --filter=blob:none --no-checkout -b "$BRANCH" "$REPO" "$SRC"
fi
# Set on every run, so an existing copy gets paths added later. The root documents
# (INSTALL.md, ARCHITECTURE.md, ...) are linked from docs/ and shown by DocsService too.
git -C "$SRC" sparse-checkout set --no-cone /docs/ /web/src/services/DocsService.php \
    /INSTALL.md /ARCHITECTURE.md /CHANGELOG.md /CONTRIBUTING.md /SECURITY.md
git -C "$SRC" fetch -q --depth 1 origin "$BRANCH"
git -C "$SRC" reset -q --hard FETCH_HEAD

# Sitemap of the documents (robots.txt points to it).
# Exclude internal developer/process docs (kept noindex in docs.php) and map
# README to the canonical /docs index URL so sitemap, navbar and canonical match.
php -r '
    putenv("AIPBX_DOCS_DIR=" . $argv[1] . "/docs");
    require $argv[1] . "/web/src/services/DocsService.php";
    $exclude = [
        "RELEASE_CHECKLIST", "UI_STANDARD", "roadmap-archive", "code-simplification",
        "root-log-paths", "root-state-paths", "security-regression-tests",
        "translating", "CONTRIBUTING", "CHANGELOG",
    ];
    $day = trim((string) shell_exec("git -C " . escapeshellarg($argv[1]) . " log -1 --format=%cs"));
    $x = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach (DocsService::list() as $d) {
        $name = $d["name"];
        if (in_array($name, $exclude, true)) {
            continue;
        }
        $loc = ($name === "README")
            ? "https://aipbx.bid/docs"
            : "https://aipbx.bid/docs/" . htmlspecialchars($name, ENT_XML1, "UTF-8");
        $x .= "  <url><loc>$loc</loc><lastmod>$day</lastmod></url>\n";
    }
    file_put_contents($argv[2] . ".tmp", $x . "</urlset>\n");
    rename($argv[2] . ".tmp", $argv[2]);
' "$SRC" "$WEB/sitemap-docs.xml"
