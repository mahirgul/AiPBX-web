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

    <section class="sx-section alt" id="overview">
        <div class="sx-wrap">
            <div class="sx-grid">
                <div class="sx-card">
                    <div class="sx-tone-bg tone-blue ico" aria-hidden="true"><i class="fa-solid fa-server"></i></div>
                    <h3><?= t('Açık Kaynak IP & Sanal Santral', 'Open-Source Virtual & IP PBX', 'Open-Source & Virtuelle Telefonanlage', az: 'Açıq Mənbəli IP və Virtual Santral') ?></h3>
                    <p><?= t(
                        'Asterisk 22 LTS ve PJSIP üzerine kurulu ücretsiz, lisanssız self-hosted santral. SIP trunk, dahili/harici yönlendirme, çağrı filtreleme ve tek komutla kurulum.',
                        'Free MIT-licensed self-hosted PBX built on Asterisk 22 LTS and PJSIP with SIP trunks, WebRTC, call screening and one-command setup.',
                        'Kostenlose Self-Hosted-Telefonanlage auf Basis von Asterisk 22 LTS und PJSIP mit SIP-Trunks, WebRTC, Anrufüberprüfung und Ein-Befehl-Installation.',
                        az: 'Asterisk 22 LTS və PJSIP üzərində pulsuz, lisenziyasız self-hosted santral: SIP trunk, WebRTC, zəng filtrasiyası və bir əmrlə quraşdırma.'
                    ) ?></p>
                    <p><a href="<?= e(lang_url('/install', $LANG)) ?>"><?= t('Kurulum rehberi →', 'Installation guide →', 'Installationsanleitung →', az: 'Quraşdırma bələdçisi →') ?></a></p>
                </div>
                <div class="sx-card">
                    <div class="sx-tone-bg tone-purple ico" aria-hidden="true"><i class="fa-solid fa-robot"></i></div>
                    <h3><?= t('Yerleşik Yapay Zekâ & Sesli Ajanlar', 'Built-in AI Voice Agents & Memory', 'Integrierte KI & Sprachagenten', az: 'Daxili Süni İntellekt və AI Agentlər') ?></h3>
                    <p><?= t(
                        'ARI ve AudioSocket üzerinden gerçek zamanlı sesli AI ajanlar, yerel TTS/VAD, ElevenLabs bekleme müziği ve MariaDB Vector ile kalıcı arayan hafızası.',
                        'Realtime AI voice agents over ARI and AudioSocket, local TTS/VAD, ElevenLabs hold music, call summaries and persistent MariaDB Vector caller memory.',
                        'Echtzeit-KI-Sprachagenten über ARI und AudioSocket, lokales TTS/VAD, ElevenLabs-Wartemusik und persistentes Anrufergedächtnis via MariaDB Vector.',
                        az: 'ARI və AudioSocket üzərindən real vaxtlı AI səsli agentlər, yerli TTS/VAD, ElevenLabs gözləmə musiqisi və MariaDB Vector ilə arayan yaddaşı.'
                    ) ?></p>
                    <p><a href="<?= e(lang_url('/features', $LANG)) ?>"><?= t('Tüm AI özellikleri →', 'Explore AI features →', 'Alle KI-Funktionen →', az: 'Bütün AI xüsusiyyətləri →') ?></a></p>
                </div>
                <div class="sx-card">
                    <div class="sx-tone-bg tone-green ico" aria-hidden="true"><i class="fa-solid fa-headset"></i></div>
                    <h3><?= t('Çağrı Merkezi & Birleşik İletişim', 'Call Center & Unified Comms', 'Callcenter & Unified Comms', az: 'Çağrı Mərkəzi və Birləşmiş Rabitə') ?></h3>
                    <p><?= t(
                        'ACD çağrı kuyrukları, canlı duvar panosu, dinle/fısılda/katıl, Auto-QA, IVR, T.38 faks ve yerleşik video toplantılar tek portalda.',
                        'ACD call queues, live supervisor wallboard, Spy/Whisper/Barge, Auto-QA, IVR, T.38 fax-to-email and built-in WebRTC video meetings.',
                        'ACD-Warteschlangen, Live-Wallboard, Mithören/Flüstern/Aufschalten, Auto-QA, IVR, T.38-Fax und integrierte WebRTC-Videokonferenzen.',
                        az: 'ACD növbələri, canlı panel, dinlə/pıçılda/qoşul, Auto-QA, IVR, T.38 faks və daxili WebRTC video görüşlər.'
                    ) ?></p>
                    <p><a href="/docs"><?= t('Dokümantasyon →', 'Documentation →', 'Dokumentation →', az: 'Sənədlər →') ?></a></p>
                </div>
                <div class="sx-card">
                    <div class="sx-tone-bg tone-amber ico" aria-hidden="true"><i class="fa-solid fa-code-compare"></i></div>
                    <h3><?= t('CRM, Teams & Alternatif Karşılaştırması', 'CRM, Teams & PBX Comparison', 'CRM, Teams & PBX-Vergleich', az: 'CRM, Teams və PBX Müqayisəsi') ?></h3>
                    <p><?= t(
                        'Odoo 17/18/19, ERPNext/Frappe, Microsoft Teams Direct Routing SBC, Android/iOS uygulamaları ve FreePBX / Issabel / 3CX karşılaştırması.',
                        'Official Odoo 17/18/19 and ERPNext connectors, Microsoft Teams Direct Routing SBC, Android/iOS apps, and how AiPBX compares to FreePBX, Issabel & 3CX.',
                        'Offizielle Odoo- und ERPNext-Connectoren, Microsoft Teams Direct Routing SBC, Android/iOS-Apps sowie Vergleich mit FreePBX, Issabel & 3CX.',
                        az: 'Odoo 17/18/19, ERPNext/Frappe, Microsoft Teams SBC, Android/iOS tətbiqləri və FreePBX / Issabel / 3CX müqayisəsi.'
                    ) ?></p>
                    <p><a href="<?= e(lang_url('/compare', $LANG)) ?>"><?= t('Karşılaştırmayı gör →', 'Compare vs FreePBX & 3CX →', 'Vergleich ansehen →', az: 'Müqayisəyə bax →') ?></a></p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
