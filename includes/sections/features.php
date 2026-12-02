<?php
/** aipbx.bid — feature cards. Uses includes/content.php. */
?>
    <section class="sx-section alt" id="features">
        <div class="sx-wrap">
            <h2 class="sx-h2"><?= t('Bir santralde ne gerekiyorsa', 'Everything a phone system needs', 'Alles, was eine Telefonanlage braucht', az: 'Santralda lazım olan hər şey') ?></h2>
            <p class="sx-lead"><?= t('Asterisk üzerine kurulu, tek bir portaldan yönetilir.', 'Built on Asterisk, managed from one web portal.', 'Auf Asterisk aufgebaut, über ein Webportal verwaltet.', az: 'Asterisk üzərində qurulub, bir portaldan idarə olunur.') ?></p>
            <div class="sx-grid<?= isset($featureVisuals) ? ' sx-feature-grid' : '' ?>">
                <?php foreach ($features as $idx => [$icon, $color, $title, $text]): ?>
                    <?php $visual = $featureVisuals[$icon] ?? null; ?>
                    <div class="sx-card">
                        <?php if (is_string($visual)): ?>
                            <div class="sx-feature-visual">
                                <img src="<?= e($visual) ?>" alt=""<?= $idx >= 3 ? ' loading="lazy"' : '' ?> decoding="async">
                            </div>
                        <?php elseif (is_array($visual)): ?>
                            <div class="sx-feature-visual sx-feature-icons <?= e(siteToneClass($color)) ?>" aria-hidden="true">
                                <?php foreach ($visual as $symbol): ?>
                                    <i class="fa-solid <?= e($symbol) ?>"></i>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="sx-tone-bg <?= e(siteToneClass($color)) ?> ico" aria-hidden="true"><i class="fa-solid <?= e($icon) ?>"></i></div>
                        <?php endif; ?>
                        <h3><?= $title ?></h3>
                        <p><?= $text ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
