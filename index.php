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
                        'ARI ve AudioSocket üzerinden gerçek zamanlı sesli AI ajanlar, yerel AI (TTS, 75 dilli TinyASR STT, VAD), ElevenLabs bekleme müziği ve MariaDB Vector ile kalıcı arayan hafızası.',
                        'Realtime AI voice agents over ARI and AudioSocket, on-premise Local AI (TTS, 75-language TinyASR STT, VAD), ElevenLabs hold music, call summaries and persistent MariaDB Vector caller memory.',
                        'Echtzeit-KI-Sprachagenten über ARI und AudioSocket, lokale KI (TTS, 75-Sprachen-TinyASR-STT, VAD), ElevenLabs-Wartemusik und persistentes Anrufergedächtnis via MariaDB Vector.',
                        az: 'ARI və AudioSocket üzərindən real vaxtlı AI səsli agentlər, yerli AI (TTS, 75 dilli TinyASR STT, VAD), ElevenLabs gözləmə musiqisi və MariaDB Vector ilə arayan yaddaşı.'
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

    <section class="sx-section" id="architecture">
        <div class="sx-wrap">
            <h2 class="sx-h2"><?= t('Gerçek üretim santralleri için tasarlandı', 'Built for real production telephony', 'Gebaut für produktive Unternehmens-Telefonie', az: 'Real istehsalat santralları üçün hazırlanıb') ?></h2>
            <p class="sx-lead"><?= t(
                'AiPBX, Asterisk 22 LTS üzerine kurulu açık kaynak bir kurumsal IP santral ve sanal santral platformudur. Ticari eklenti kilidi, kanal başı lisans veya gizli abonelik olmadan tam özellikli VoIP, çağrı merkezi, Microsoft Teams SBC ve yapay zekâ sunar.',
                'AiPBX is a free, MIT-licensed enterprise IP PBX and virtual PBX built on Asterisk 22 LTS. Every capability — call center queues, Microsoft Teams Direct Routing SBC, AI voice agents, CRM connectors and native apps — ships without commercial module paywalls or per-channel fees.',
                'AiPBX ist eine kostenlose Open-Source-Telefonanlage (MIT-Lizenz) auf Basis von Asterisk 22 LTS. Callcenter, Microsoft Teams Direct Routing SBC, KI-Sprachagenten, CRM-Connectoren und native Apps sind ohne kostenpflichtige Zusatzmodule enthalten.',
                az: 'AiPBX, Asterisk 22 LTS üzərində qurulmuş MIT lisenziyalı açıq mənbəli IP və virtual santral platformasıdır. Çağrı mərkəzi, Microsoft Teams SBC, AI səsli agentlər, CRM qoşucuları və mobil tətbiqlər ödənişli modul kilidi olmadan təqdim olunur.'
            ) ?></p>
            <div class="sx-grid">
                <div class="sx-card">
                    <h3><?= t('Microsoft Teams Direct Routing SBC & SIP Trunk', 'Microsoft Teams Direct Routing SBC & SIP Trunks', 'Microsoft Teams Direct Routing SBC & SIP-Trunks', az: 'Microsoft Teams Direct Routing SBC & SIP Trunk') ?></h3>
                    <p><?= t(
                        'Pahalı ticari SBC donanımı veya kanal lisansı olmadan Asterisk 22 PJSIP, karşılıklı SIP/TLS sertifikaları, OPTIONS sağlık kontrolü ve SRTP medya şifrelemesi ile Microsoft Teams Phone ve operatör SIP trunk\'larını doğrudan bağlayın. Cisco CUCM, çoklu operatör yedekliliği ve gelişmiş numara normalizasyonu yerleşiktir.',
                        'Connect Microsoft Teams Phone and carrier SIP trunks directly using Asterisk 22 PJSIP, mutually verified SIP/TLS certificates, OPTIONS keepalives and SRTP encryption — no commercial SBC appliance or per-session license required. Cisco CUCM trunking, multi-carrier failover and E.164 normalization are built in.',
                        'Verbinden Sie Microsoft Teams Phone und SIP-Trunks direkt über Asterisk 22 PJSIP, gegenseitiges SIP/TLS, OPTIONS-Keepalives und SRTP – ohne kommerzielle SBC-Appliance oder Sitzungslizenzen. Cisco CUCM, Carrier-Failover und Rufnummern-Normalisierung sind integriert.',
                        az: 'Kommersiya SBC cihazı və kanal lisenziyası olmadan Asterisk 22 PJSIP, SIP/TLS sertifikatları, OPTIONS yoxlamaları və SRTP şifrələməsi ilə Microsoft Teams Phone və operator SIP xətlərini birbaşa qoşun.'
                    ) ?></p>
                    <p><a href="/faq/microsoft-teams-sbc"><?= t('Teams Direct Routing SBC rehberi →', 'Teams Direct Routing SBC guide →', 'Teams Direct Routing SBC Leitfaden →', az: 'Teams Direct Routing SBC bələdçisi →') ?></a></p>
                </div>
                <div class="sx-card">
                    <h3><?= t('Tek Port 443, PQC TLS 1.3 & Eklenti İzolasyonu', 'Single-Port 443, Hybrid PQC TLS 1.3 & Hardening', 'Einzelport 443, Hybrid-PQC TLS 1.3 & Sicherheit', az: 'Tək Port 443, Hibrid PQC TLS 1.3 & Təhlükəsizlik') ?></h3>
                    <p><?= t(
                        'Nginx L4 ALPN çoklama ile web portalı, WebRTC (WSS), coturn TURNS ve Go canlı sohbet tek bir TCP 443 portundan akar; katı kurumsal güvenlik duvarlarında sıfır NAT sorunu yaşarsınız. Yapılandırılabilir hibrit kuanta dayanıklı TLS 1.3 (X25519MLKEM768), age şifreli yedekleme ve konteynersiz systemd eklenti izolasyonu hazır gelir.',
                        'Nginx L4 ALPN multiplexing serves the admin portal, WebRTC (WSS), coturn TURNS and Go real-time chat over a single TCP 443 port to traverse strict firewalls reliably. Configurable hybrid post-quantum TLS 1.3 (X25519MLKEM768), age-encrypted backups and containerless systemd plugin isolation come preconfigured.',
                        'Nginx-L4-ALPN-Multiplexing bündelt Portal, WebRTC (WSS), coturn TURNS und Go-Chat auf einem einzigen TCP-Port 443 für reibungslosen Betrieb hinter strengen Firewalls. Hybrid-PQC TLS 1.3 (X25519MLKEM768), age-verschlüsselte Backups und systemd-Plugin-Isolation sind vorkonfiguriert.',
                        az: 'Nginx L4 ALPN ilə veb portal, WebRTC (WSS), coturn TURNS və Go söhbət tək TCP 443 portundan işləyir. Hibrid PQC TLS 1.3 (X25519MLKEM768), age şifrəli yedəkləmə və systemd plagin izolyasiyası hazırdır.'
                    ) ?></p>
                    <p><a href="<?= e(lang_url('/security', $LANG)) ?>"><?= t('Güvenlik mimarisi →', 'Security architecture →', 'Sicherheitsarchitektur →', az: 'Təhlükəsizlik memarlığı →') ?></a></p>
                </div>
                <div class="sx-card">
                    <h3><?= t('Opus & G.729A/B Kodekleri, Mobil & Tarayıcı', 'Opus & G.729A/B Codecs, Mobile & Browser Apps', 'Opus & G.729A/B Codecs, Mobil- & Browser-Apps', az: 'Opus & G.729A/B Kodekləri, Mobil & Brauzer') ?></h3>
                    <p><?= t(
                        'Yerli Android (Google Play) ve iOS (App Store / CallKit) uygulamaları, Chrome/Edge/Firefox tek tıkla arama eklentisi ve 206 model SIP masaüstü telefon (Yealink, Grandstream, Fanvil, Snom, Gigaset, Cisco SPA/MPP, NEC, Poly) + çoklu hesaplı DECT otomatik provizyonu. Açık kaynak Opus, güçlendirilmiş G.729A/B ve imzalı Asterisk PLC yaması tek komutla kurulur.',
                        'Native Android (Google Play) and iOS (App Store / CallKit) softphones, a click-to-call extension for Chrome/Edge/Firefox, and auto-provisioned SIP desk phones (206 models across Yealink, Grandstream, Fanvil, Snom, Gigaset, Cisco SPA/MPP, NEC, Poly + multi-account DECT). Open-source Opus, hardened G.729A/B and signed Asterisk PLC packages install with one command.',
                        'Native Android- (Google Play) und iOS-Apps (App Store / CallKit), Click-to-Call-Erweiterung für Chrome/Edge/Firefox sowie Auto-Provisioning für 206 Tischtelefon-Modelle (Yealink, Grandstream, Fanvil, Snom, Gigaset, Cisco SPA/MPP, NEC, Poly + DECT). Open-Source-Opus, gehärtetes G.729A/B und signierte Asterisk-PLC-Pakete installieren sich per Befehl.',
                        az: 'Yerli Android (Google Play) və iOS (App Store / CallKit) tətbiqləri, Chrome/Edge/Firefox əlavəsi və 206 model SIP telefon (Yealink, Grandstream, Fanvil, Snom, Gigaset, Cisco, NEC, Poly) proviziyası. Açıq mənbəli Opus, G.729A/B və imzalı Asterisk PLC tək əmrlə qurulur.'
                    ) ?></p>
                    <p><a href="<?= e(lang_url('/mobile', $LANG)) ?>"><?= t('Uygulamalar ve eklentiler →', 'Apps & browser extension →', 'Apps & Erweiterung →', az: 'Tətbiqlər və əlavələr →') ?></a> · <a href="/faq/open-source-opus"><?= t('Opus →', 'Opus →', 'Opus →', az: 'Opus →') ?></a> · <a href="/faq/hardened-g729"><?= t('G.729A/B →', 'G.729A/B →', 'G.729A/B →', az: 'G.729A/B →') ?></a></p>
                </div>
                <div class="sx-card">
                    <h3><?= t('Düşük Kaynak, Yüksek Ölçek (x86_64 & ARM64)', 'Lean Runtime, High Concurrency (x86_64 & ARM64)', 'Schlanke Laufzeit, hohe Kapazität (x86_64 & ARM64)', az: 'Az Resurs, Yüksək Tutum (x86_64 & ARM64)') ?></h3>
                    <p><?= t(
                        'PHP yalnızca kontrol düzlemindedir; hiçbir canlı SIP veya RTP ses yoluna girmez. Ses Asterisk 22 (C), anlık sohbet Go, yapay zekâ ses hattı Python ve ONNX/C++ üzerinde çalışır. Tek komutla temiz Ubuntu Server 26.04 LTS (VPS, fiziksel sunucu veya ARM64) üzerinde birkaç dakikada kurulur ve güvenli yedek/geri alma desteği sunar.',
                        'PHP stays strictly in the control plane and never enters the live SIP or RTP hot path. Audio runs in Asterisk 22 (C), real-time chat in Go, and AI voice pipelines in Python/ONNX. Installs on clean Ubuntu Server 26.04 LTS (VPS, bare metal or ARM64) in minutes with atomic backup and rollback.',
                        'PHP bleibt strikt in der Steuerungsebene und berührt nie den Echtzeit-SIP/RTP-Pfad. Audio läuft in Asterisk 22 (C), Echtzeit-Chat in Go und KI-Pipelines in Python/ONNX. Läuft auf Ubuntu Server 26.04 LTS (x86_64 & ARM64) inklusive atomarem Backup und Rollback.',
                        az: 'PHP yalnız idarəetmə müstəvisindədir; canlı səs Asterisk 22 (C), söhbət Go, AI səs axını isə Python/ONNX üzərində işləyir. Ubuntu Server 26.04 LTS (x86_64 & ARM64) sistemində bir neçə dəqiqəyə qurulur.'
                    ) ?></p>
                    <p><a href="<?= e(lang_url('/why-php', $LANG)) ?>"><?= t('Mimari ve kapasite analizi →', 'Architecture & sizing →', 'Architektur & Kapazität →', az: 'Memarlıq və tutum →') ?></a></p>
                </div>
            </div>
        </div>
    </section>

    <section class="sx-section alt" id="home-faq">
        <div class="sx-wrap">
            <h2 class="sx-h2"><?= t('Sık Sorulan Sorular', 'Common Questions', 'Häufige Fragen', az: 'Tez-tez verilən suallar') ?></h2>
            <p class="sx-lead"><?= t(
                'AiPBX açık kaynak IP santral hakkında en sık sorulan soruların kısa yanıtları.',
                'Quick answers about licensing, Microsoft Teams Direct Routing, migrations and hardware.',
                'Kurze Antworten zu Lizenzierung, Microsoft Teams Direct Routing, Migration und Hardware.',
                az: 'AiPBX açıq mənbəli IP santral haqqında ən çox verilən sualların qısa cavabları.'
            ) ?></p>
            <div class="sx-faq">
                <details open>
                    <summary><?= t('AiPBX gerçekten %100 ücretsiz ve açık kaynak mı? Ticari eklenti kilidi var mı?', 'Is AiPBX really 100% free and open source, with no paid commercial modules?', 'Ist AiPBX wirklich zu 100 % kostenlos und Open Source ohne kostenpflichtige Module?', az: 'AiPBX həqiqətən 100% pulsuz və açıq mənbəlidir? Ödənişli modul kilidi var?') ?></summary>
                    <p><?= t(
                        'Evet. AiPBX sunucusu ve eklentileri MIT lisansı altında %100 açık kaynaktır; çağrı merkezi kuyrukları, canlı duvar panosu, dinleme/fısıldama, CRM bağlayıcıları (Odoo, ERPNext), yapay zekâ sesli ajanlar, faks ve tarayıcı eklentisi ücretli paket arkasında kilitli değildir. Resmi Android ve iOS uygulamaları ise Source-Available (AiPBX Mobile License 1.0) kapsamında ücretsiz kullanılır; yalnızca özel marka (white-label) ve mağaza yayını ticari lisans gerektirir.',
                        'Yes. The AiPBX server and plugins are 100% open source under the MIT license — call center queues, supervisor wallboard, Spy/Whisper/Barge, Odoo and ERPNext connectors, AI voice agents, T.38 fax and the browser extension ship without paywalls or per-user licensing. Official Android and iOS apps are free to use under the Source-Available AiPBX Mobile License 1.0 (a Commercial / White-Label License is only required for custom branding or store publishing).',
                        'Ja. Der AiPBX-Server und die Plugins stehen zu 100 % unter der MIT-Lizenz — Callcenter, Wallboard, Mithören/Flüstern, Odoo-/ERPNext-Connectoren, KI-Sprachagenten, T.38-Fax und Browser-Erweiterung sind ohne Paywalls oder Nutzerlizenzen enthalten. Die offiziellen Android- und iOS-Apps sind unter der Source-Available AiPBX Mobile License 1.0 kostenlos nutzbar (eine Commercial-/White-Label-Lizenz ist nur für eigenes Branding oder Store-Veröffentlichungen erforderlich).',
                        az: 'Bəli. AiPBX serveri və plaginləri MIT lisenziyası ilə 100% açıq mənbəlidir — çağrı mərkəzi, CRM qoşucuları (Odoo, ERPNext), AI səsli agentlər, faks və brauzer əlavəsi ödənişsiz daxildir. Rəsmi Android və iOS tətbiqləri Source-Available AiPBX Mobile License 1.0 ilə pulsuz istifadə olunur (xüsusi brendinq və mağaza yayımı üçün Kommersiya / White-Label Lisenziyası tələb olunur).'
                    ) ?> <a href="<?= e(lang_url('/compare', $LANG)) ?>"><?= t('FreePBX, Issabel ve 3CX ile karşılaştır →', 'Compare with FreePBX, Issabel & 3CX →', 'Mit FreePBX, Issabel & 3CX vergleichen →', az: 'FreePBX, Issabel və 3CX ilə müqayisə et →') ?></a></p>
                </details>
                <details>
                    <summary><?= t('AiPBX, Microsoft Teams Direct Routing SBC olarak kullanılabilir mi?', 'Can AiPBX act as an open-source Microsoft Teams Direct Routing SBC?', 'Kann AiPBX als Open-Source-SBC für Microsoft Teams Direct Routing eingesetzt werden?', az: 'AiPBX Microsoft Teams Direct Routing SBC kimi işlədilə bilərmi?') ?></summary>
                    <p><?= t(
                        'Evet. Asterisk 22 PJSIP üzerinde karşılıklı SIP/TLS, FQDN sertifikası, OPTIONS keepalive ve SRTP ile Microsoft Teams Phone ve mevcut SIP trunk\'larınız arasında çift yönlü ses köprüsü kurabilirsiniz.',
                        'Yes. AiPBX uses Asterisk 22 PJSIP with mutual SIP/TLS, FQDN certificates, OPTIONS keepalives and SRTP to bridge Microsoft Teams Phone with your SIP trunk carriers and local extensions.',
                        'Ja. Über Asterisk 22 PJSIP mit gegenseitigem SIP/TLS, FQDN-Zertifikaten, OPTIONS-Keepalives und SRTP verbindet AiPBX Microsoft Teams Phone mit Ihren SIP-Trunks und lokalen Nebenstellen.',
                        az: 'Bəli. Asterisk 22 PJSIP üzərində SIP/TLS, FQDN sertifikatı, OPTIONS və SRTP ilə Microsoft Teams Phone və SIP trunk xətlərinizi birbaşa birləşdirə bilərsiniz.'
                    ) ?> <a href="/faq/microsoft-teams-sbc"><?= t('Teams Direct Routing SBC rehberini oku →', 'Read the Teams SBC guide →', 'Teams-SBC-Leitfaden lesen →', az: 'Teams SBC bələdçisini oxu →') ?></a></p>
                </details>
                <details>
                    <summary><?= t('Kurulum için hangi sunucu gerekir ve kaç dakikada hazır olur?', 'What server is required and how long does installation take?', 'Welcher Server wird benötigt und wie lange dauert die Installation?', az: 'Quraşdırma üçün hansı server lazımdır və nə qədər vaxt aparır?') ?></summary>
                    <p><?= t(
                        'Temiz bir Ubuntu Server 26.04 LTS (x86_64 veya ARM64, minimum 2 vCPU / 2 GB RAM; yapay zekâ ve çağrı merkezi için 4 vCPU / 4 GB RAM önerilir) üzerinde tek komutla (curl -fsSL aipbx.bid/i | sudo bash) yaklaşık 5–10 dakikada Asterisk 22, Nginx, TLS ve güvenlik duvarı hazır hale gelir.',
                        'A clean Ubuntu Server 26.04 LTS host (x86_64 or ARM64; 2 vCPU / 2 GB RAM minimum, 4 vCPU / 4 GB RAM recommended for AI and call centers) installs Asterisk 22, Nginx, TLS and firewall rules in 5–10 minutes via a single command: curl -fsSL aipbx.bid/i | sudo bash.',
                        'Auf einem frischen Ubuntu Server 26.04 LTS (x86_64 oder ARM64, mind. 2 vCPU / 2 GB RAM) installiert ein einziger Befehl (curl -fsSL aipbx.bid/i | sudo bash) Asterisk 22, Nginx, TLS und Firewall in ca. 5–10 Minuten.',
                        az: 'Təmiz Ubuntu Server 26.04 LTS (x86_64 və ya ARM64) üzərində tək əmrlə (curl -fsSL aipbx.bid/i | sudo bash) 5–10 dəqiqəyə Asterisk 22, Nginx, TLS və firewall hazır olur.'
                    ) ?> <a href="<?= e(lang_url('/install', $LANG)) ?>"><?= t('Kurulum sayfasına git →', 'View install guide →', 'Zur Installationsanleitung →', az: 'Quraşdırma səhifəsinə keç →') ?></a></p>
                </details>
                <details>
                    <summary><?= t('Yerleşik yapay zekâ sesli ajanlar ve CRM entegrasyonları nasıl çalışır?', 'How do built-in AI voice agents and CRM integrations work?', 'Wie funktionieren integrierte KI-Sprachagenten und CRM-Integrationen?', az: 'Daxili AI səsli agentlər və CRM inteqrasiyaları necə işləyir?') ?></summary>
                    <p><?= t(
                        'Sesli AI ajanlar Asterisk ARI ve AudioSocket üzerinden düşük gecikmeli Realtime veya Cascade (STT + LLM + yerel/bulut TTS) modlarında çağrıları karşılar, özet çıkarır ve dahiliye aktarabilir. Odoo 17/18/19, ERPNext/Frappe, HubSpot, Zendesk, n8n, REST API v1 ve imzalı webhook\'lar kutudan çıktığı gibi desteklenir.',
                        'AI voice agents connect directly to Asterisk via ARI and AudioSocket in low-latency Realtime or Cascade (STT + LLM + local/cloud TTS) mode to answer calls, transfer extensions and log summaries. Odoo 17/18/19, ERPNext/Frappe, HubSpot, Zendesk, n8n, REST API v1 and signed webhooks work out of the box.',
                        'KI-Sprachagenten verbinden sich per ARI und AudioSocket direkt mit Asterisk (Realtime oder Cascade mit STT/LLM/TTS), nehmen Anrufe entgegen, vermitteln weiter und erstellen Zusammenfassungen. Odoo, ERPNext, HubSpot, Zendesk, n8n, REST API v1 und Webhooks sind sofort einsatzbereit.',
                        az: 'AI səsli agentlər ARI və AudioSocket üzərindən zəngləri cavablandırır, yönləndirir və xülasə yaradır. Odoo 17/18/19, ERPNext/Frappe, HubSpot, Zendesk, n8n və REST API v1 dəstəklənir.'
                    ) ?> <a href="<?= e(lang_url('/integrations', $LANG)) ?>"><?= t('Tüm entegrasyonları gör →', 'Explore all integrations →', 'Alle Integrationen ansehen →', az: 'Bütün inteqrasiyalara bax →') ?></a></p>
                </details>
            </div>
        </div>
    </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
