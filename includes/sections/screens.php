<?php
/** aipbx.bid — portal screenshots. Uses includes/content.php. */
?>
    <section class="sx-section" id="screenshots">
        <div class="sx-wrap">
            <h1 class="sx-h2"><?= t('Ekranlar', 'Screenshots', 'Screenshots', az: 'Ekranlar') ?></h1>
            <p class="sx-lead"><?= t('Demo santralden, olduğu gibi.', 'From the demo PBX, as they are.', 'Aus der Demo-Anlage, unverändert.', az: 'Demo santraldan, olduğu kimi.') ?></p>
            <div class="sx-tabs" role="tablist">
            <?php foreach ($shots as $i => [$id, $label]):
                $tabId = pathinfo($id, PATHINFO_FILENAME); ?>
                <button type="button" class="sx-tab<?= $i === 0 ? ' active' : '' ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-shot-tab="shot-<?= $tabId ?>"><?= $label ?></button>
            <?php endforeach; ?>
        </div>
        <?php foreach ($shots as $i => [$id, $label, $caption]):
            $tabId = pathinfo($id, PATHINFO_FILENAME);
            $imgFile = str_contains($id, '.') ? $id : $id . '.jpg'; ?>
            <figure class="sx-shot-margin sx-shot<?= $i === 0 ? ' active' : '' ?>" id="shot-<?= $tabId ?>">
                <div class="sx-frame">
                    <div class="sx-frame-bar"><i></i><i></i><i></i></div>
                    <img src="/img/shots/<?= $imgFile ?>" width="1440" height="900" loading="lazy" alt="<?= e(strip_tags(strip_foreign_lang($label, $LANG))) ?>">
                </div>
                <figcaption><?= $caption ?></figcaption>
            </figure>
        <?php endforeach; ?>
        </div>
    </section>
