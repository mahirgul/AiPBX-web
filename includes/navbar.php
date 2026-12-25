<?php
/**
 * aipbx.bid — navigation bar (all pages).
 *
 * Pages in words (docs, FAQ, Why PHP and videos under one Resources menu); sponsor,
 * YouTube and GitHub as icons, so the bar stays uncrowded. The hamburger menu
 * below 860 px is the same list with words.
 */
global $LANG, $PAGE_SLUG, $page;
$langNames = ['tr' => 'Türkçe', 'en' => 'English', 'de' => 'Deutsch', 'az' => 'Azərbaycan'];
$langFlags = [
    'tr' => '<svg class="flag-icon" viewBox="0 0 1200 800" width="20" height="14" aria-hidden="true"><rect width="1200" height="800" fill="#E30A17"/><circle cx="480" cy="400" r="200" fill="#fff"/><circle cx="520" cy="400" r="160" fill="#E30A17"/><polygon fill="#fff" points="583,400 641,335 600,400 641,465" transform="rotate(18,610,400)"/></svg>',
    'en' => '<svg class="flag-icon" viewBox="0 0 60 30" width="20" height="14" aria-hidden="true"><rect width="60" height="30" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></svg>',
    'de' => '<svg class="flag-icon" viewBox="0 0 900 600" width="20" height="14" aria-hidden="true"><rect width="900" height="600" fill="#fff"/><rect width="900" height="200" fill="#ed2939"/><rect y="400" width="900" height="200" fill="#ed2939"/></svg>', 'az' => '<svg class="flag-icon" viewBox="0 0 1200 800" width="20" height="14" aria-hidden="true"><rect width="1200" height="800" fill="#00B5E2"/><rect y="267" width="1200" height="266" fill="#EF3340"/><rect y="533" width="1200" height="267" fill="#509E2F"/><circle cx="580" cy="400" r="92" fill="#fff"/><circle cx="604" cy="400" r="76" fill="#EF3340"/><polygon fill="#fff" points="680,354 673,382 647,367 662,393 634,400 662,407 647,433 673,418 680,446 687,418 713,433 698,407 726,400 698,393 713,367 687,382"/></svg>',
];

// The Product and Resources menus keep the bar short.
// A group is ['group' => label, 'items' => [[href, label, page key], ...]]; its button shows as active on any of its pages.
$productGroup = ['id' => 'sxProductLinks', 'group' => t('Ürün', 'Product', 'Produkt', az: 'Məhsul'), 'items' => [
    ['/features', t('Özellikler', 'Features', 'Funktionen', az: 'Xüsusiyyətlər'), 'features'],
    ['/screenshots', t('Ekran Görüntüleri', 'Screenshots', 'Screenshots', az: 'Ekran görüntüləri'), 'screenshots'],
    ['/integrations', t('Entegrasyonlar', 'Integrations', 'Integrationen', az: 'İnteqrasiyalar'), 'integrations'],
    ['/install',  t('Kurulum', 'Install', 'Installation', az: 'Quraşdırma'), 'install'],
    ['/mobile',   t('Mobil', 'Mobile', 'Mobil', az: 'Mobil'), 'mobile'],
]];
$resourceGroup = ['id' => 'sxResourceLinks', 'group' => t('Kaynaklar', 'Resources', 'Ressourcen', az: 'Resurslar'), 'items' => [
    ['/about',     t('AiPBX Hakkında', 'About AiPBX', 'Über AiPBX', az: 'AiPBX haqqında'), 'about'],
    ['/security',  t('Güvenlik', 'Security', 'Sicherheit', az: 'Təhlükəsizlik'), 'security'],
    ['/docs',      t('Belgeler', 'Docs', 'Doku', az: 'Sənədlər'), 'docs'],
    ['/faq',       t('SSS & Teknolojiler', 'FAQ & Tech', 'FAQ & Technik', az: 'Suallar & Texnologiya'), 'faq'],
    ['/why-php',   t('Neden PHP?', 'Why PHP?', 'Warum PHP?', az: 'Niyə PHP?'), 'why-php'],
    ['/videos',    t('Videolar', 'Videos', 'Videos', az: 'Videolar'), 'videos'],
    [lang_url('/brand', $LANG, false), t('AiPBX Logoları', 'AiPBX Logos', 'AiPBX-Logos', az: 'AiPBX loqoları'), 'brand'],
]];
// The portal itself with made-up data, in the visitor's language (no Azerbaijani portal copy).
$demoItem = ['https://aipbx.bid/demo/' . (in_array($LANG, ['tr', 'de'], true) ? $LANG : 'en') . '/dashboard/', t('Dene', 'Try', 'Testen', az: 'Sına'), ''];
$navItems = [
    $productGroup,
    $resourceGroup,
    $demoItem,
    ['/contact',  t('İletişim', 'Contact', 'Kontakt', az: 'Əlaqə'), 'contact'],
];
$groupActive = static function (array $g) use ($page, $PAGE_SLUG): bool {
    foreach ($g['items'] as [$href, , $key]) {
        if (($page ?? '') === $key || str_starts_with((string) $PAGE_SLUG, $href . '/')) {
            return true;
        }
    }
    return false;
};
?>
<header class="sx-nav" id="sxNav">
    <div class="sx-nav-in">
        <a href="/" class="sx-brand" aria-label="AiPBX">
            <img src="/img/logo-68.png" alt="" width="32" height="32"><span>AiPBX</span>
        </a>
        <ul class="sx-links">
            <?php foreach ($navItems as $item): ?>
                <?php if (isset($item['group'])): ?>
                    <li class="sx-res">
                        <button type="button" class="sx-res-btn<?= $groupActive($item) ? ' active' : '' ?>" aria-controls="<?= e($item['id']) ?>" aria-expanded="false"><?= $item['group'] ?> <i class="fa-solid fa-chevron-down"></i></button>
                        <div class="sx-res-menu" id="<?= e($item['id']) ?>" hidden>
                            <?php foreach ($item['items'] as [$href, $label, $key]): ?>
                                <a href="<?= $href ?>"<?= ($page ?? '') === $key ? ' class="active" aria-current="page"' : '' ?>><?= $label ?></a>
                            <?php endforeach; ?>
                        </div>
                    </li>
                <?php else: [$href, $label, $key] = $item; ?>
                    <li><a href="<?= $href ?>"<?= str_contains($href, '/demo/') ? ' class="sx-demo"' : (($key !== '' && ($page ?? '') === $key) ? ' class="active"' : '') ?>><?= $label ?></a></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
        <div class="sx-actions">
            <div class="sx-lang">
                <button class="sx-lang-btn" type="button" aria-expanded="false" aria-controls="sxLanguageLinks" aria-label="<?= e(strip_tags(strip_foreign_lang(t('Dil', 'Language', 'Sprache', az: 'Dil'), $LANG))) ?>">
                    <?= $langFlags[$LANG] ?><span><?= strtoupper($LANG) ?></span>
                </button>
                <div class="sx-lang-menu" id="sxLanguageLinks" hidden>
                    <?php $switchSlug = (($page ?? '') === 'docs') ? '/' : $PAGE_SLUG; ?>
                    <?php foreach (SITE_LANGS as $l): ?>
                        <a href="<?= e(lang_url($switchSlug, $l)) ?>" hreflang="<?= $l ?>" lang="<?= $l ?>"<?= $l === $LANG ? ' class="active" aria-current="true"' : '' ?>><?= $langFlags[$l] ?><?= e($langNames[$l]) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="https://github.com/sponsors/mahirgul" class="sx-icon sx-icon-heart" target="_blank" rel="noopener noreferrer" aria-label="Sponsor" title="<?= e(['tr' => 'Sponsor ol', 'en' => 'Sponsor', 'de' => 'Sponsern', 'az' => 'Sponsor ol'][$LANG]) ?>"><i class="fa-solid fa-heart"></i></a>
            <a href="https://signup.upcloud.com/?promo=affiliate-aipbx250&amp;utm_source=aipbx&amp;utm_medium=affiliate&amp;utm_campaign=affiliate-aipbx250" class="sx-icon sx-icon-cloud" target="_blank" rel="noopener noreferrer sponsored" aria-label="UpCloud" title="<?= e(['tr' => 'UpCloud ($250 Ücretsiz Kredi)', 'en' => 'UpCloud ($250 Free Credit)', 'de' => 'UpCloud ($250 Startguthaben)', 'az' => 'UpCloud ($250 Pulsuz Kredit)'][$LANG]) ?>"><i class="fa-solid fa-cloud"></i></a>
            <a href="<?= YOUTUBE_CHANNEL ?>" class="sx-icon sx-icon-yt" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
            <a href="https://github.com/mahirgul/AiPBX" class="sx-icon sx-icon-gh" target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub"><i class="fa-brands fa-github"></i></a>
            <button class="sx-burger" id="sxBurger" type="button" aria-label="<?= e(strip_tags(strip_foreign_lang(t('Menü', 'Menu', 'Menü', az: 'Menyu'), $LANG))) ?>" aria-expanded="false" aria-controls="sxMobile"><span></span><span></span><span></span></button>
        </div>
    </div>
    <div class="sx-mobile" id="sxMobile" hidden>
        <?php foreach ($navItems as $item): ?>
            <?php if (isset($item['group'])): ?>
                <details class="sx-mres"<?= $groupActive($item) ? ' open' : '' ?>>
                    <summary><?= $item['group'] ?> <i class="fa-solid fa-chevron-down"></i></summary>
                    <?php foreach ($item['items'] as [$href, $label, $key]): ?>
                        <a href="<?= $href ?>"<?= ($page ?? '') === $key ? ' aria-current="page"' : '' ?>><?= $label ?></a>
                    <?php endforeach; ?>
                </details>
            <?php else: [$href, $label] = $item; ?>
                <a href="<?= $href ?>"<?= str_contains($href, '/demo/') ? ' class="sx-demo"' : '' ?>><?= $label ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
        <a href="https://github.com/sponsors/mahirgul" class="sx-sponsor" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-heart"></i> <?= t('GitHub\'da Sponsor Olun', 'Sponsor on GitHub', 'Auf GitHub sponsern', az: 'GitHub-da sponsor olun') ?></a>
        <a href="https://signup.upcloud.com/?promo=affiliate-aipbx250&amp;utm_source=aipbx&amp;utm_medium=affiliate&amp;utm_campaign=affiliate-aipbx250" class="sx-upcloud" target="_blank" rel="noopener noreferrer sponsored"><i class="fa-solid fa-cloud"></i> <?= t('UpCloud ($250 Ücretsiz Kredi)', 'UpCloud ($250 Free Credit)', 'UpCloud ($250 Startguthaben)', az: 'UpCloud ($250 Pulsuz Kredit)') ?></a>
        <a href="<?= YOUTUBE_CHANNEL ?>" class="sx-gh" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-youtube"></i> YouTube</a>
        <a href="https://github.com/mahirgul/AiPBX" class="sx-gh" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-github"></i> GitHub</a>
    </div>
</header>
<div class="sx-lang-hint" id="sxLangHint" hidden></div>
