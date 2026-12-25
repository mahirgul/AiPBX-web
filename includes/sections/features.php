<?php
/** aipbx.bid — feature cards. Uses includes/content.php. */
?>
    <section class="sx-section alt" id="features">
        <div class="sx-wrap">
            <div class="sx-grid<?= isset($featureVisuals) ? ' sx-feature-grid' : '' ?>">
                <?php foreach ($features as $idx => [$icon, $color, $title, $text]): ?>
                    <?php $visual = $featureVisuals[$icon] ?? null; ?>
                    <div class="sx-card">
                        <?php if (is_string($visual)): ?>
                            <div class="sx-feature-visual">
                                <img src="<?= e($visual) ?>" alt="<?= e(strip_tags(strip_foreign_lang($title, $LANG))) ?>"<?= $idx >= 3 ? ' loading="lazy"' : '' ?> decoding="async">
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
