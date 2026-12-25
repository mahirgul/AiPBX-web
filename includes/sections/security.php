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
            <div class="sx-tabs sx-security-tabs" role="tablist" aria-label="<?= e($sectionNavigationLabel) ?>">
                <?php $i = 0; foreach ($securitySections as $id => $sectionContent): ?>
                    <button type="button"
                            class="sx-tab<?= $i === 0 ? ' active' : '' ?>"
                            role="tab"
                            aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                            aria-controls="panel-<?= e($id) ?>"
                            data-sec-tab="<?= e($id) ?>">
                        <?= $sectionContent['title'] ?>
                    </button>
                <?php $i++; endforeach; ?>
            </div>

            <?php $i = 0; foreach ($securitySections as $id => $sectionContent): ?>
                <section id="panel-<?= e($id) ?>"
                         class="sx-security-panel"
                         role="tabpanel"
                         data-sec-panel="<?= e($id) ?>"<?= $i > 0 ? ' hidden' : '' ?>>
                    <div class="sx-security-banner sx-security-banner--<?= e($id) ?>">
                        <span class="sx-security-badge"><?= $sectionContent['badge'] ?></span>
                        <h2 id="<?= e($id) ?>"><?= $sectionContent['title'] ?></h2>
                        <p><?= $sectionContent['intro'] ?></p>
                    </div>

                    <?php foreach ($sectionContent['topics'] as $topicId => [$title, $paragraph, $references]): ?>
                        <div class="sx-security-topic">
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

                            <p class="sx-security-refs">
                                <strong><?= t('Kaynaklar', 'References', 'Quellen', az: 'Mənbələr') ?></strong> ·
                                <?php foreach ($references as $index => $reference): ?>
                                    <?php
                                    $internal = str_starts_with($reference, '/');
                                    $slug = basename(parse_url($reference, PHP_URL_PATH));
                                    $label = $internal ? ucwords(str_replace('-', ' ', $slug)) : $slug;
                                    $refHref = ($internal && !str_starts_with($reference, '/docs')) ? lang_url($reference, $LANG, false) : $reference;
                                    ?>
                                    <?= $index === 0 ? '' : ' · ' ?><a href="<?= e($refHref) ?>"<?= $internal ? '' : ' target="_blank" rel="noopener noreferrer"' ?>><?= e($label) ?></a>
                                <?php endforeach; ?>
                            </p>
                        </div>
                    <?php endforeach; ?>

                    <div class="sx-article-actions">
                        <?php if ($id === 'built-in'): ?>
                            <button type="button" class="sx-btn sx-btn-ghost" data-sec-jump="operator">
                                <?= t('Bölüm 2: Yöneticiler neler yapmalı? →', 'Part 2: What administrators should do →', 'Teil 2: Was Administratoren tun sollten →', az: 'Bölmə 2: Administratorlar nə etməlidir? →') ?>
                            </button>
                        <?php else: ?>
                            <button type="button" class="sx-btn sx-btn-ghost" data-sec-jump="built-in">
                                <?= t('← Bölüm 1: Geliştirme ekibi korumaları', '← Part 1: Engineering team protections', '← Teil 1: Schutz durch das Entwicklerteam', az: '← Bölmə 1: İnkişaf qrupu qorumaları') ?>
                            </button>
                        <?php endif; ?>
                        <a class="sx-btn sx-btn-primary" href="https://github.com/mahirgul/AiPBX/security/advisories/new">
                            <?= t('Güvenlik açığını özel olarak bildir', 'Report a vulnerability privately', 'Schwachstelle privat melden', az: 'Zəifliyi məxfi bildirin') ?>
                        </a>
                    </div>
                </section>
            <?php $i++; endforeach; ?>
        </article>
    </div>
</section>
