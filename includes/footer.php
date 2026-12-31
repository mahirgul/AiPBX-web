<?php
/**
 * aipbx.bid — footer (all pages): a few links and the release from GitHub.
 */
$rel = latest_release();
?>
<div class="sx-footer" role="contentinfo">
    <div class="sx-wrap sx-footer-in">
        <div>
            <strong class="sx-footer-brand">AiPBX</strong>
            <?php if (!empty($rel['tag'])): ?> · <a href="https://github.com/mahirgul/AiPBX/releases/tag/<?= e($rel['tag']) ?>" target="_blank" rel="noopener noreferrer"><?= e($rel['tag']) ?></a><?php endif; ?>
            · <?= t('MIT lisansı', 'MIT License', 'MIT-Lizenz', az: 'MIT lisenziyası') ?>
        </div>
        <div class="sx-footer-links">
            <a href="/about"><?= t('Vizyon ve Misyon', 'Vision and Mission', 'Vision und Mission', az: 'Vizyon və Missiya') ?></a>
            <a href="/security"><?= t('Güvenlik', 'Security', 'Sicherheit', az: 'Təhlükəsizlik') ?></a>
            <a href="/docs"><?= t('Dokümantasyon', 'Documentation', 'Dokumentation', az: 'Sənədlər') ?></a>
            <a href="/why-php"><?= t('Neden PHP?', 'Why PHP?', 'Warum PHP?', az: 'Niyə PHP?') ?></a>
            <a href="<?= e(lang_url('/compare', $LANG)) ?>"><?= t('Karşılaştırma', 'Compare', 'Vergleich', az: 'Müqayisə') ?></a>
            <a href="/faq"><?= t('SSS & Teknolojiler', 'FAQ & Tech', 'FAQ & Technik', az: 'Suallar & Texnologiya') ?></a>
            <a href="/docs/roadmap"><?= t('Yol Haritası (Roadmap)', 'Roadmap', 'Roadmap', az: 'Yol xəritəsi') ?></a>
            <a href="/contact"><?= t('İletişim', 'Contact', 'Kontakt', az: 'Əlaqə') ?></a>
            <a href="<?= e(lang_url('/brand', $LANG, false)) ?>"><?= t('AiPBX Logoları', 'AiPBX Logos', 'AiPBX-Logos', az: 'AiPBX loqoları') ?></a>
            <a href="https://github.com/mahirgul/AiPBX/releases" target="_blank" rel="noopener noreferrer"><?= t('Sürüm notları', 'Release notes', 'Versionshinweise', az: 'Buraxılış qeydləri') ?></a>
            <a href="<?= PLAY_STORE_URL ?>" target="_blank" rel="noopener noreferrer"><i class="sx-footer-icon fa-brands fa-google-play"></i>Google Play</a>
            <a href="<?= APP_STORE_URL ?>" target="_blank" rel="noopener noreferrer"><i class="sx-footer-icon fa-brands fa-app-store-ios"></i>App Store</a>
            <a href="https://github.com/mahirgul/AiPBX/issues" target="_blank" rel="noopener noreferrer"><?= t('Hata bildir', 'Report an issue', 'Fehler melden', az: 'Xəta bildir') ?></a>
            <a href="https://github.com/sponsors/mahirgul" target="_blank" rel="noopener noreferrer" class="sx-footer-sponsor"><i class="fa-solid fa-heart"></i> <?= t('Sponsor Ol', 'Sponsor', 'Sponsorn', az: 'Sponsor ol') ?></a>
            <a href="https://signup.upcloud.com/?promo=affiliate-aipbx250&amp;utm_source=aipbx&amp;utm_medium=affiliate&amp;utm_campaign=affiliate-aipbx250" target="_blank" rel="noopener noreferrer sponsored" class="sx-footer-hosting"><i class="sx-footer-icon fa-solid fa-cloud"></i>UpCloud ($250 <?= t('Kredi', 'Credit', 'Guthaben', az: 'Kredit') ?>)</a>
            <a href="<?= REDDIT_COMMUNITY_URL ?>" target="_blank" rel="noopener noreferrer">Reddit · r/AiPBX</a>
            <a href="<?= YOUTUBE_CHANNEL ?>" target="_blank" rel="noopener noreferrer">YouTube</a>
            <a href="https://www.linkedin.com/in/mhrgl/" target="_blank" rel="noopener noreferrer"><i class="sx-footer-icon fa-brands fa-linkedin"></i>LinkedIn</a>
            <a href="https://github.com/mahirgul/AiPBX" target="_blank" rel="noopener noreferrer">GitHub</a>
        </div>
    </div>
    <div class="sx-footer-credit sx-wrap">
        <div class="sx-footer-credit-copy">
            <?= t('Açık kaynak IP santral ve Birleşik İletişim Platformu', 'Open-source IP PBX & Unified Communications Platform', 'Open-Source-Telefonanlage & Unified Communications Plattform', az: 'Açıq mənbəli IP santral və Vahid Rabitə Platforması') ?>
        </div>
        <div class="sx-footer-badges">
            <a id="cy-effective-orcid-url" class="sx-orcid-link underline" href="https://orcid.org/0009-0007-9387-5728" target="orcid.widget" rel="me noopener noreferrer"><img src="https://orcid.org/sites/default/files/images/orcid_16x16.png" class="sx-orcid-icon" width="16" height="16" alt="ORCID iD icon"><span>https://orcid.org/0009-0007-9387-5728</span></a>
            <a href="https://showbuild.co" target="_blank" rel="noopener noreferrer" aria-label="Featured on ShowBuild" class="sx-showbuild-badge"><span class="sx-showbuild-mark">SB</span><span class="sx-showbuild-label"><span class="sx-showbuild-kicker">Featured on</span><span class="sx-showbuild-name">ShowBuild</span></span></a>
        </div>
    </div>
</div>
<script src="<?= asset('/js/site.js') ?>"></script>
