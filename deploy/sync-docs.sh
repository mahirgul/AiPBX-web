#!/bin/sh
# aipbx.bid/docs — keeps the documentation in step with the AiPBX repository.
#
# The site shows docs/*.md of github.com/mahirgul/AiPBX using the locally vendored
# renderer (public_html/includes/DocsService.php) so untrusted remote code is never
# executed during sync or web requests. This pulls ONLY documentation data files
# (sparse checkout) into ../aipbx-docs and writes sitemap-docs.xml. Run hourly as
# unprivileged user aipbx-docs via /etc/cron.d/aipbx-docs.
set -eu
SRC=/var/www/aipbx.bid/aipbx-docs
WEB=/var/www/aipbx.bid/public_html
REPO=https://github.com/mahirgul/AiPBX.git
BRANCH=${BRANCH:-main}
GIT_SAFE="-c core.hooksPath=/dev/null -c protocol.file.allow=never"

if [ ! -d "$SRC/.git" ]; then
    # shellcheck disable=SC2086
    git $GIT_SAFE clone -q --depth 1 --filter=blob:none --no-checkout -b "$BRANCH" "$REPO" "$SRC"
fi
# Data-only sparse checkout: never pull executable PHP code from the remote repo.
# shellcheck disable=SC2086
git $GIT_SAFE -C "$SRC" sparse-checkout set --no-cone /docs/ \
    /INSTALL.md /ARCHITECTURE.md /CHANGELOG.md /CONTRIBUTING.md /SECURITY.md
# shellcheck disable=SC2086
git $GIT_SAFE -C "$SRC" fetch -q --depth 1 origin "$BRANCH"
# shellcheck disable=SC2086
git $GIT_SAFE -C "$SRC" reset -q --hard FETCH_HEAD

# Sitemap of the documents (robots.txt points to it).
# Exclude internal developer/process docs (kept noindex in docs.php), map README
# to the canonical /docs index URL, and include public root docs.
php -r '
    putenv("AIPBX_DOCS_DIR=" . $argv[1] . "/docs");
    require $argv[2] . "/includes/DocsService.php";
    $exclude = [
        "RELEASE_CHECKLIST", "UI_STANDARD", "roadmap-archive", "code-simplification",
        "root-log-paths", "root-state-paths", "security-regression-tests",
        "translating", "CONTRIBUTING", "CHANGELOG",
    ];
    $publicRoots = ["INSTALL", "ARCHITECTURE", "SECURITY"];
    $day = trim((string) shell_exec("git -c core.hooksPath=/dev/null -C " . escapeshellarg($argv[1]) . " log -1 --format=%cs"));
    $x = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    $names = array_column(DocsService::list(), "name");
    foreach ($publicRoots as $rootDoc) {
        if (DocsService::resolveFile($rootDoc) !== null && !in_array($rootDoc, $names, true)) {
            $names[] = $rootDoc;
        }
    }
    foreach ($names as $name) {
        if (in_array($name, $exclude, true)) {
            continue;
        }
        $loc = ($name === "README")
            ? "https://aipbx.bid/docs"
            : "https://aipbx.bid/docs/" . htmlspecialchars($name, ENT_XML1, "UTF-8");
        $x .= "  <url><loc>$loc</loc><lastmod>$day</lastmod></url>\n";
    }
    $outPath = $argv[3];
    // If sitemap-docs.xml is a symlink into an aipbx-docs-owned state directory
    // (e.g. ../aipbx-docs-state/sitemap-docs.xml), write atomically there so
    // unprivileged aipbx-docs never needs write permission on public_html/.
    $target = is_link($outPath) ? (realpath($outPath) ?: readlink($outPath)) : $outPath;
    if (is_string($target) && !str_starts_with($target, "/")) {
        $target = dirname($outPath) . "/" . $target;
    }
    $xml = $x . "</urlset>\n";
    $tmp = $target . ".tmp." . getmypid();
    if (@file_put_contents($tmp, $xml) !== false) {
        @chmod($tmp, 0644);
        if (!@rename($tmp, $target)) {
            @unlink($tmp);
            fwrite(STDERR, "Failed to replace sitemap: $target\n");
            exit(1);
        }
    } elseif (@file_put_contents($target, $xml, LOCK_EX) === false) {
        fwrite(STDERR, "Failed to write sitemap: $target\n");
        exit(1);
    }
' "$SRC" "$WEB" "$WEB/sitemap-docs.xml"
