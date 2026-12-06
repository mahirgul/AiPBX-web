# AiPBX website roadmap

Maintain the public site, localized navigation and documentation publishing.
For site changes, check the canonical URLs, locale routes, and the documentation
viewer and its generated sitemap where affected. See [deployment](README.md#-deployment).

Open proposals belong in [Ideas](IDEAS.md).

## Code maintenance

Review duplicate markup, styles and locale routing using the
[shared review process](https://github.com/mahirgul/AiPBX/blob/main/docs/code-simplification.md).
Extend existing website includes and style utilities when the public pages need a
shared component. Check desktop, mobile, locale routes and canonical URLs after
consolidation.

The reviewed public pages use the shared head, navigation and footer includes.
Simple content pages can use `includes/section-page.php`. The localized
`404.php` has its own head and handles the error response directly, keeping
404 status and locale selection independent of the redirect and cookie logic
for ordinary pages.
