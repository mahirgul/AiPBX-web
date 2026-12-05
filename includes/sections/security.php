<?php
require __DIR__ . '/../security-content.php';
$head = [
    t('AiPBX Güvenlik Rehberi', 'AiPBX Security Guide', 'AiPBX-Sicherheitsleitfaden', az: 'AiPBX Təhlükəsizlik Bələdçisi'),
    t('Linux sunucusu ve kurulum betiğinden başlayın. Ağ, telefonlar ve verileri koruyun, ardından güncelleme ve kurtarma hazırlığını doğrulayın.',
      'Start with the Linux host and installer. Secure the network, phones and data, then verify update and recovery readiness.',
      'Beginnen Sie beim Linux-Server und Installationsskript. Sichern Sie Netz, Telefone und Daten und prüfen Sie anschließend Updates und Wiederherstellung.',
      az: 'Linux serveri və quraşdırma skriptindən başlayın. Şəbəkəni, telefonları və məlumatları qoruyun, sonra yeniləmə və bərpanı yoxlayın.'),
];
include __DIR__ . '/pagehead.php';
?>
<section class="sx-section">
    <div class="sx-wrap">
        <article class="sx-article sx-security-guide">
            <nav class="sx-callout" aria-labelledby="security-contents">
                <strong id="security-contents"><?= t('Rehber içeriği', 'In this guide', 'In diesem Leitfaden', az: 'Bələdçinin məzmunu') ?></strong>
                <ol>
                    <?php foreach ($steps as $id => [$title]): ?>
                        <li><a href="#<?= e($id) ?>"><?= $title ?></a></li>
                    <?php endforeach; ?>
                </ol>
            </nav>

            <?php $number = 0; ?>
            <?php foreach ($steps as $id => [$title, $paragraphs, $references]): ?>
                <section aria-labelledby="<?= e($id) ?>">
                    <h2 id="<?= e($id) ?>"><?= ++$number ?>. <?= $title ?></h2>
                    <?php foreach ($paragraphs as $paragraph): ?>
                        <p><?= $paragraph ?></p>
                    <?php endforeach; ?>
                    <?php if ($id === 'firewall'): ?>
                        <?php $firewallCheck = "sudo firewall-cmd --get-active-zones\nsudo firewall-cmd --list-all-zones\nsudo ss -lntup\nsudo fail2ban-client status"; ?>
                        <h3><?= t('Sunucuda doğrulayın', 'Verify on the server', 'Auf dem Server prüfen', az: 'Serverdə yoxlayın') ?></h3>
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
