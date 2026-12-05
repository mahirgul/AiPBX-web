<?php
require __DIR__ . '/../security-content.php';
$head = [
    t('AiPBX Güvenlik Rehberi', 'AiPBX Security Guide', 'AiPBX-Sicherheitsleitfaden', az: 'AiPBX Təhlükəsizlik Bələdçisi'),
    t('AiPBX’in kurulumda ve uygulama kodunda sağladığı korumaları görün. Ardından kendi santraliniz için yönetici adımlarını izleyin.',
      'See the protections built into the AiPBX installer and application. Then follow the administrator steps for your own PBX.',
      'Sehen Sie, welchen Schutz AiPBX bei der Installation und in der Anwendung bietet. Folgen Sie dann den Schritten für Ihre eigene Telefonanlage.',
      az: 'AiPBX quraşdırıcısının və tətbiq kodunun təmin etdiyi qoruma ilə tanış olun. Sonra öz santralınız üçün administrator addımlarını izləyin.'),
];
$sectionNavigationLabel = match ($LANG) {
    'tr' => 'Güvenlik rehberi bölümleri',
    'de' => 'Abschnitte des Sicherheitsleitfadens',
    'az' => 'Təhlükəsizlik bələdçisinin bölmələri',
    default => 'Security guide sections',
};
include __DIR__ . '/pagehead.php';
?>
<section class="sx-section">
    <div class="sx-wrap">
        <article class="sx-article sx-security-guide">
            <nav class="sx-article-actions" aria-label="<?= e($sectionNavigationLabel) ?>">
                <?php foreach ($securitySections as $id => $sectionContent): ?>
                    <a class="sx-btn <?= $id === 'built-in' ? 'sx-btn-primary' : 'sx-btn-ghost' ?>" href="#<?= e($id) ?>">
                        <?= $sectionContent['title'] ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <?php foreach ($securitySections as $id => $sectionContent): ?>
                <section aria-labelledby="<?= e($id) ?>">
                    <h2 id="<?= e($id) ?>"><?= $sectionContent['title'] ?></h2>
                    <p><?= $sectionContent['intro'] ?></p>

                    <?php foreach ($sectionContent['topics'] as $topicId => [$title, $paragraph, $references]): ?>
                        <h3 id="<?= e($topicId) ?>"><?= $title ?></h3>
                        <p><?= $paragraph ?></p>

                        <?php if ($topicId === 'firewall'): ?>
                            <?php $firewallCheck = "sudo firewall-cmd --get-active-zones
sudo firewall-cmd --list-all-zones
sudo ss -lntup
sudo fail2ban-client status"; ?>
                            <div class="sx-code">
                                <button type="button" class="sx-copy" data-copy="<?= e($firewallCheck) ?>"><?= t('Kopyala', 'Copy', 'Kopieren', az: 'Kopyala') ?></button>
                                <code><?= e($firewallCheck) ?></code>
                            </div>
                        <?php endif; ?>

                        <p>
                            <strong><?= t('Kaynaklar', 'References', 'Quellen', az: 'Mənbələr') ?></strong> ·
                            <?php foreach ($references as $index => $reference): ?>
                                <?php
                                $internal = str_starts_with($reference, '/');
                                $slug = basename(parse_url($reference, PHP_URL_PATH));
                                $label = $internal ? ucwords(str_replace('-', ' ', $slug)) : $slug;
                                ?>
                                <?= $index === 0 ? '' : ' · ' ?><a href="<?= e($internal ? lang_url($reference, $LANG, false) : $reference) ?>"><?= e($label) ?></a>
                            <?php endforeach; ?>
                        </p>
                    <?php endforeach; ?>
                </section>
            <?php endforeach; ?>

            <div class="sx-article-actions">
                <a class="sx-btn sx-btn-primary" href="https://github.com/mahirgul/AiPBX/security/advisories/new">
                    <?= t('Güvenlik açığını özel olarak bildir', 'Report a vulnerability privately', 'Schwachstelle privat melden', az: 'Zəifliyi məxfi bildirin') ?>
                </a>
            </div>
        </article>
    </div>
</section>
