<?php
$head = [
    t(
        'AiPBX vs FreePBX, Issabel & 3CX',
        'AiPBX vs FreePBX, Issabel & 3CX',
        'AiPBX vs. FreePBX, Issabel & 3CX',
        az: 'AiPBX vs FreePBX, Issabel & 3CX'
    ),
    t(
        'Açık kaynak IP santral, sanal santral ve kendi sunucunuzda çalışan VoIP çözümleri arasında lisans, yerleşik yapay zekâ, çağrı merkezi ve kurulum farkları.',
        'How AiPBX compares with FreePBX, Issabel and 3CX across MIT licensing, built-in AI voice agents, call center tools, WebRTC and self-hosted deployment.',
        'Wie sich AiPBX im Vergleich zu FreePBX, Issabel und 3CX bei MIT-Lizenz, integrierter KI, Callcenter-Funktionen, WebRTC und Self-Hosting unterscheidet.',
        az: 'Açıq mənbəli IP santral, virtual santral və öz serverinizdə işləyən VoIP həlləri arasında lisenziya, daxili süni intellekt, çağrı mərkəzi və quraşdırma fərqləri.'
    ),
];
include __DIR__ . '/pagehead.php';

$rows = [
    [
        t('Lisans & Dahili Ücreti', 'License & Seat Fees', 'Lizenz & Nebenstellen', az: 'Lisenziya və Ödəniş'),
        t('%100 MIT açık kaynak · Sınırsız dahili & modül ücretsiz', '100% MIT open source · Unlimited extensions & modules free', '100 % MIT Open Source · Unbegrenzte Nebenstellen & Module kostenlos', az: '100% MIT açıq mənbə · Limitsiz daxili nömrə və modul pulsuz'),
        t('Açık kaynak çekirdek · Çağrı merkezi, CRM, HA gibi ticari modüller ücretli', 'Open-source core · Commercial add-ons (call center, CRM, HA) paid', 'Open-Source-Kern · Kommerzielle Module (Callcenter, CRM, HA) kostenpflichtig', az: 'Açıq mənbəli əsas · Kommersiya modulları (çağrı mərkəzi, CRM) ödənişli'),
        t('GPL açık kaynak · Eski CentOS/Asterisk tabanı, güncel AI/WebRTC sınırlı', 'GPL open source · Legacy stack, limited modern AI & WebRTC', 'GPL Open Source · Älterer Stack, kaum moderne KI/WebRTC', az: 'GPL açıq mənbə · Köhnə baza, məhdud müasir AI/WebRTC'),
        t('Tescilli / Kapalı kaynak · Eşzamanlı çağrıya göre yıllık lisans', 'Proprietary / Closed source · Annual per-SC licensing', 'Proprietär · Jährliche Lizenz nach gleichzeitigen Anrufen', az: 'Qapalı mənbə · Eyni vaxtda zəng sayına görə illik lisenziya'),
    ],
    [
        t('Telefon Çekirdeği', 'Telephony Engine', 'Telefonie-Kern', az: 'Telefoniya Mühərriki'),
        'Asterisk 22 LTS + PJSIP (Ubuntu 26.04 LTS+)',
        'Asterisk 20/21 + PJSIP (Debian)',
        'Asterisk 16/18',
        t('Tescilli medya sunucusu', 'Proprietary media server', 'Proprietärer Medienserver', az: 'Qapalı media serveri'),
    ],
    [
        t('Yerleşik Yapay Zekâ & Sesli Ajan', 'Built-in AI & Voice Agents', 'Integrierte KI & Sprachagenten', az: 'Daxili Süni İntellekt və AI Agent'),
        t('Yerleşik (ARI & AudioSocket, yerel TTS/VAD, ElevenLabs MOH, CDR AI özet)', 'Built in (ARI & AudioSocket, local TTS/VAD, ElevenLabs MOH, CDR AI summary)', 'Integriert (ARI & AudioSocket, lokales TTS/VAD, ElevenLabs MOH, KI-Zusammenfassung)', az: 'Daxili (ARI & AudioSocket, yerli TTS/VAD, ElevenLabs MOH, CDR AI xülasə)'),
        t('Yok (harici entegrasyon gerekir)', 'None built in (external integration required)', 'Nicht integriert (externe Integration nötig)', az: 'Yoxdur (kənar inteqrasiya tələb olunur)'),
        t('Yok', 'None', 'Keine', az: 'Yoxdur'),
        t('Kısıtlı transkripsiyon (üst paketlerde)', 'Limited transcription (higher tiers)', 'Eingeschränkte Transkription (höhere Tarife)', az: 'Məhdud transkripsiya (yuxarı paketlərdə)'),
    ],
    [
        t('Çağrı Merkezi & Kalite (Auto-QA)', 'Call Center & Auto-QA', 'Callcenter & Auto-QA', az: 'Çağrı Mərkəzi və Auto-QA'),
        t('Dahili (ACD, canlı pano, Dinle/Fısılda/Katıl, geri arama, Auto-QA)', 'Included (ACD, live wallboard, Spy/Whisper/Barge, callback, Auto-QA)', 'Inklusive (ACD, Live-Wallboard, Mithören/Flüstern, Rückruf, Auto-QA)', az: 'Daxildir (ACD, canlı panel, Dinlə/Pıçılda/Qoşul, geri zəng, Auto-QA)'),
        t('Gelişmiş kuyruk ve raporlar ücretli modüllerde', 'Advanced queues & reports require paid modules', 'Erweiterte Warteschlangen/Berichte als Bezahlmodul', az: 'Ətraflı növbə və hesabatlar ödənişli modullardadır'),
        t('Dahili klasik çağrı merkezi modülü', 'Built-in classic call center module', 'Integriertes klassisches Callcenter-Modul', az: 'Daxili klassik çağrı mərkəzi modulu'),
        t('PRO / Enterprise paketlerine bağlı', 'Requires PRO / Enterprise tiers', 'Abhängig von PRO-/Enterprise-Tarifen', az: 'PRO / Enterprise paketlərindən asılıdır'),
    ],
    [
        t('WebRTC, Mobil & Tarayıcı', 'WebRTC, Mobile & Browser', 'WebRTC, Mobil & Browser', az: 'WebRTC, Mobil və Brauzer'),
        t('Dahili WebRTC, Android/iOS (CallKit, QR), Chrome/Edge/Firefox eklentisi, Port 443 ALPN', 'Built-in WebRTC, Android/iOS (CallKit, QR), Chrome/Edge/Firefox extension, Port 443 ALPN', 'Integriertes WebRTC, Android/iOS (CallKit, QR), Browser-Erweiterung, Port 443 ALPN', az: 'Daxili WebRTC, Android/iOS (CallKit, QR), brauzer əlavəsi, Port 443 ALPN'),
        t('UCP + ücretli Zulu / Sangoma Connect', 'UCP + paid Zulu / Sangoma Connect', 'UCP + kostenpflichtiges Sangoma Connect', az: 'UCP + ödənişli Sangoma Connect'),
        t('Sınırlı WebRTC, resmi mobil uygulama yok', 'Limited WebRTC, no official mobile apps', 'Eingeschränktes WebRTC, keine offiziellen Apps', az: 'Məhdud WebRTC, rəsmi mobil tətbiq yoxdur'),
        t('WebClient + Android/iOS uygulamaları', 'WebClient + Android/iOS apps', 'WebClient + Android/iOS-Apps', az: 'WebClient + Android/iOS tətbiqləri'),
    ],
    [
        t('ERP / CRM & Microsoft Teams', 'ERP / CRM & Microsoft Teams', 'ERP / CRM & Microsoft Teams', az: 'ERP / CRM və Microsoft Teams'),
        t('Odoo 17/18/19, ERPNext/Frappe, HubSpot, Zendesk, Teams Direct Routing SBC ücretsiz', 'Odoo 17/18/19, ERPNext/Frappe, HubSpot, Zendesk, Teams Direct Routing SBC included', 'Odoo 17/18/19, ERPNext/Frappe, HubSpot, Zendesk, Teams Direct Routing SBC inklusive', az: 'Odoo 17/18/19, ERPNext/Frappe, HubSpot, Zendesk, Teams Direct Routing SBC daxildir'),
        t('CRM Link ticari modül gerektirir', 'CRM Link requires paid module', 'CRM Link erfordert Bezahlmodul', az: 'CRM Link ödənişli modul tələb edir'),
        t('Temel Vtiger / özel betikler', 'Basic Vtiger / custom scripts', 'Basis-Vtiger / eigene Skripte', az: 'Əsas Vtiger / xüsusi skriptlər'),
        t('CRM & Teams entegrasyonu üst lisanslarda', 'CRM & Teams integration in higher tiers', 'CRM & Teams in höheren Lizenzen', az: 'CRM və Teams yuxarı lisenziyalarda'),
    ],
    [
        t('Kurulum & Yönetim', 'Deployment & Management', 'Installation & Betrieb', az: 'Quraşdırma və İdarəetmə'),
        t('Tek komutla kurulum, age/restic (S3/SFTP/NFS) yedekleme, Passkey/2FA, 24 dil', 'One-command install, age/restic off-site backups, Passkeys/2FA, 24 languages', 'Ein-Befehl-Installation, age/restic-Backups, Passkeys/2FA, 24 Sprachen', az: 'Bir əmrlə quraşdırma, age/restic (S3/SFTP/NFS) nüsxələmə, Passkey/2FA, 24 dil'),
        t('ISO / betik kurulumu, modül bazlı yönetim', 'ISO / script install, module-based admin', 'ISO-/Skript-Installation, modulbasiert', az: 'ISO / skript quraşdırması, modul əsaslı'),
        t('ISO kurulumu', 'ISO install', 'ISO-Installation', az: 'ISO quraşdırması'),
        t('Debian / bulut imajı', 'Debian / cloud image', 'Debian-/Cloud-Image', az: 'Debian / bulud imici'),
    ],
    [
        t('PQC Güvenlik & Eklenti İzolasyonu', 'PQC Security & Plugin Isolation', 'PQC-Sicherheit & Plugin-Isolation', az: 'PQC Təhlükəsizlik & Plagin İzolyasiyası'),
        t('İsteğe bağlı hibrit PQC (X25519MLKEM768) TLS 1.3 + konteynersiz systemd DynamicUser & Unix soket IPC', 'Configurable hybrid PQC (X25519MLKEM768) TLS 1.3 + containerless systemd DynamicUser & Unix-socket IPC', 'Konfigurierbares Hybrid-PQC (X25519MLKEM768) TLS 1.3 + containerlose systemd-DynamicUser- & Unix-Socket-Isolation', az: 'Tənzimlənən hibrid PQC (X25519MLKEM768) TLS 1.3 + konteynersiz systemd DynamicUser & Unix soket IPC'),
        t('Klasik TLS; eklentiler aynı Apache/PHP sürecinde', 'Classical TLS only; modules run inside shared web process', 'Nur klassisches TLS; Module im selben Webprozess', az: 'Yalnız klassik TLS; modullar ortaq veb prosesdə işləyir'),
        t('Klasik TLS; modül izolasyonu yok', 'Classical TLS only; no service isolation', 'Nur klassisches TLS; keine Service-Isolation', az: 'Yalnız klassik TLS; servis izolyasiyası yoxdur'),
        t('Tescilli TLS yönetimi; kapalı eklenti modeli', 'Proprietary TLS management; closed add-on model', 'Proprietäres TLS; geschlossenes Add-on-Modell', az: 'Qapalı TLS idarəetməsi; qapalı əlavə modeli'),
    ],
];
?>
<section class="sx-section">
    <div class="sx-wrap">
        <article class="sx-article">
            <div class="sx-table-wrap">
                <table class="sx-table">
                    <thead>
                        <tr>
                            <th scope="col"><?= t('Özellik', 'Capability', 'Funktion', az: 'Xüsusiyyət') ?></th>
                            <th scope="col">AiPBX (MIT)</th>
                            <th scope="col">FreePBX</th>
                            <th scope="col">Issabel</th>
                            <th scope="col">3CX</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                        <tr>
                            <th scope="row"><?= $r[0] ?></th>
                            <td><?= $r[1] ?></td>
                            <td><?= $r[2] ?></td>
                            <td><?= $r[3] ?></td>
                            <td><?= $r[4] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="sx-article-actions">
                <a href="<?= e(lang_url('/install', $LANG)) ?>" class="sx-btn sx-btn-primary"><i class="fa-solid fa-terminal"></i> <?= t('Tek Komutla Kur', 'Install in One Command', 'Mit einem Befehl installieren', az: 'Bir əmrlə quraşdır') ?></a>
                <a href="<?= e(lang_url('/features', $LANG)) ?>" class="sx-btn sx-btn-ghost"><i class="fa-solid fa-list-check"></i> <?= t('Tüm Özellikler', 'All Features', 'Alle Funktionen', az: 'Bütün xüsusiyyətlər') ?></a>
                <a href="/docs" class="sx-btn sx-btn-ghost"><i class="fa-solid fa-book"></i> <?= t('Dokümantasyon', 'Documentation', 'Dokumentation', az: 'Sənədlər') ?></a>
                <a href="<?= e(lang_url('/why-php', $LANG)) ?>" class="sx-btn sx-btn-ghost"><i class="fa-solid fa-server"></i> <?= t('Mimari & Kapasite', 'Architecture & Sizing', 'Architektur & Kapazität', az: 'Memarlıq və Tutum') ?></a>
            </div>
        </article>
    </div>
</section>
