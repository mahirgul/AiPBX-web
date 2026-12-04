<?php
/** Site layout for a page built from one existing section. */
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/content.php';
?>
<!DOCTYPE html>
<html lang="<?= e($LANG) ?>" data-lang="<?= e($LANG) ?>">
<head>
    <?php include __DIR__ . '/head.php'; ?>
    <?php include __DIR__ . '/seo-helper.php'; ?>
</head>
<body class="sx-page">
<?php include __DIR__ . '/navbar.php'; ?>
<main>
    <?php include __DIR__ . '/sections/' . $section . '.php'; ?>
</main>
<?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
