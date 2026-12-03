<?php
$page = 'brand';
require_once __DIR__ . '/includes/data.php';

$head = [
    t('AiPBX logoları', 'AiPBX logos', 'AiPBX-Logos', az: 'AiPBX loqoları'),
    t('Beyaz, siyah veya saydam zeminli logoyu PNG olarak indirin.',
      'Download the AiPBX logo as a PNG with a white, black, or transparent background.',
      'Laden Sie das AiPBX-Logo als PNG mit weißem, schwarzem oder transparentem Hintergrund herunter.',
      az: 'AiPBX loqosunu ağ, qara və ya şəffaf fonlu PNG kimi endirin.'),
];

$variants = [
    'transparent' => ['tr' => 'Saydam · açık zeminler için', 'en' => 'Transparent · for light backgrounds', 'de' => 'Transparent · für helle Hintergründe', 'az' => 'Şəffaf · açıq fonlar üçün'],
    'transparent-dark' => ['tr' => 'Saydam · koyu zeminler için', 'en' => 'Transparent · for dark backgrounds', 'de' => 'Transparent · für dunkle Hintergründe', 'az' => 'Şəffaf · tünd fonlar üçün'],
    'white' => ['tr' => 'Beyaz zemin', 'en' => 'White background', 'de' => 'Weißer Hintergrund', 'az' => 'Ağ fon'],
    'black' => ['tr' => 'Siyah zemin', 'en' => 'Black background', 'de' => 'Schwarzer Hintergrund', 'az' => 'Qara fon'],
];
$download = ['tr' => 'PNG indir', 'en' => 'Download PNG', 'de' => 'PNG herunterladen', 'az' => 'PNG endir'][$LANG];
?>
<!DOCTYPE html>
<html lang="<?= e($LANG) ?>" data-lang="<?= e($LANG) ?>">
<head>
    <?php include __DIR__ . '/includes/head.php'; ?>
    <?php include __DIR__ . '/includes/seo-helper.php'; ?>
    <link rel="stylesheet" href="<?= asset('/css/brand.css') ?>">
</head>
<body class="sx-page">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<main>
    <?php include __DIR__ . '/includes/sections/pagehead.php'; ?>
    <div class="sx-wrap sx-brand-assets">
        <?php foreach ($variants as $variant => $labels): ?>
            <?php
            $file = '/img/brand/aipbx-logo-' . $variant . '.png';
            $label = $labels[$LANG];
            ?>
            <article class="sx-card sx-brand-asset">
                <div class="sx-brand-preview sx-brand-preview-<?= e($variant) ?>">
                    <img src="<?= e(asset($file)) ?>" alt="" width="1024" height="1024">
                </div>
                <div class="sx-brand-asset-body">
                    <h2><?= e($label) ?></h2>
                    <p>PNG · 1024 × 1024 px</p>
                    <a class="sx-btn sx-btn-ghost" href="<?= e(asset($file)) ?>" download="<?= e(basename($file)) ?>"
                       aria-label="<?= e($download . ' · ' . $label) ?>"><?= e($download) ?></a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
