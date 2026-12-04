<?php
/**
 * aipbx.bid — features, FAQ and sponsoring.
 */
$page = 'features';
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/content.php';
$featureVisuals = [
    'fa-phone-volume' => '/img/shots/portal-dashboard-sm.jpg',
    'fa-tty' => '/img/shots/portal-network-services-sm.jpg',
    'fa-mobile-screen' => '/img/app_dialer.jpg',
    'fa-wand-magic-sparkles' => '/img/hero/voice-assistant.svg',
    'fa-headset' => '/img/hero/call-center.svg',
    'fa-fax' => ['fa-fax', 'fa-file-pdf', 'fa-envelope'],
    'fa-shield-halved' => ['fa-lock', 'fa-shield-halved', 'fa-key'],
    'fa-database' => '/img/hero/crm.svg',
    'fa-heart-pulse' => '/img/shots/portal-health-sm.jpg',
];
$head = [
    t('Bir santralde ne gerekiyorsa', 'Everything a phone system needs', 'Alles, was eine Telefonanlage braucht', az: 'Santralda lazım olan hər şey'),
    t('Asterisk üzerine kurulu, tek bir portaldan yönetilir.', 'Built on Asterisk, managed from one web portal.', 'Auf Asterisk aufgebaut, über ein Webportal verwaltet.', az: 'Asterisk üzərində qurulub, bir portaldan idarə olunur.'),
];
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
    <?php include __DIR__ . '/includes/sections/pagehead.php'; ?>
    <?php include __DIR__ . '/includes/sections/features.php'; ?>
    <?php include __DIR__ . '/includes/sections/faq.php'; ?>
    <?php include __DIR__ . '/includes/sections/sponsor.php'; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
