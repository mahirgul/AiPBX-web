<?php
/**
 * aipbx.bid — home page: AiPBX introduction, feature carousel and main actions.
 * Details have their own pages.
 */
$page = 'index';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/content.php';
?>
<!DOCTYPE html>
<html lang="<?= e($LANG) ?>" data-lang="<?= e($LANG) ?>">
<head>
    <?php include __DIR__ . '/includes/head.php'; ?>
    <?php include __DIR__ . '/includes/seo-helper.php'; ?>
</head>
<body class="sx-page">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<main>
    <section class="sx-hero">
        <div class="sx-wrap">
            <h1><?= t('Açık kaynak IP santral, <em>yapay zekâ</em> ile', 'The open-source IP PBX, with <em>AI</em> built in', 'Die Open-Source-Telefonanlage mit <em>KI</em>', az: 'Açıq mənbəli IP santral, <em>süni intellekt</em> ilə') ?></h1>
            <?php include __DIR__ . '/includes/sections/hero-slider.php'; ?>
            <p><?= t(
                'Tek komutla kurulan kurumsal santral: web portalı, masaüstü telefonlar, mobil uygulamalar, çağrı merkezi ve faks. Ücretsiz ve kendi sunucunuzda.',
                'A business phone system installed with one command: web portal, desk phones, mobile apps, call centre and fax. Free, on your own server.',
                'Eine Telefonanlage für Unternehmen, mit einem Befehl installiert: Webportal, Tischtelefone, Apps, Callcenter und Fax. Kostenlos, auf Ihrem eigenen Server.',
                az: 'Bir əmrlə quraşdırılan korporativ santral: veb portal, masaüstü telefonlar, mobil tətbiqlər, çağrı mərkəzi və faks. Pulsuz və öz serverinizdə.'
            ) ?></p>
            <div class="sx-hero-cta">
                <a href="/install" class="sx-btn sx-btn-primary"><i class="fa-solid fa-terminal"></i> <?= t('Kurulum', 'Install', 'Installieren', az: 'Quraşdırma') ?></a>
                <a href="https://aipbx.bid/demo/<?= in_array($LANG, ['tr', 'de'], true) ? $LANG : 'en' ?>/dashboard/" class="sx-btn sx-btn-demo"><i class="fa-solid fa-display"></i> <?= t('Dene', 'Try', 'Testen', az: 'Sına') ?></a>
                <a href="/videos" class="sx-btn sx-btn-ghost"><i class="fa-solid fa-circle-play"></i> <?= t('Videoyu izle', 'Watch the video', 'Video ansehen', az: 'Videoya bax') ?></a>
                <a href="https://github.com/mahirgul/AiPBX" class="sx-btn sx-btn-ghost" target="_blank" rel="noopener"><i class="fa-brands fa-github"></i> GitHub</a>
            </div>
            <div class="sx-hero-meta">
                <?php if ($version !== ''): ?><b><?= e($version) ?></b> · <?php endif; ?>Asterisk 22 · <?= t('Tek port 443', 'Single-port 443', 'Einzelport 443', az: 'Tək port 443') ?> · Ubuntu Server (x86_64 / ARM64) · <?= t('MIT lisansı', 'MIT license', 'MIT-Lizenz', az: 'MIT lisenziyası') ?>
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
