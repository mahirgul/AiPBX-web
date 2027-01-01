<?php
/**
 * aipbx.bid — content shared by the pages: features, screenshots, FAQ, install
 * command. The pages (index, features, install, videos, mobile) pick sections
 * from includes/sections/.
 */
$rel     = latest_release();
$version = $rel['tag'] ?? '';
$L       = fn(array $v) => $v[$LANG] ?? $v['en'];

$faq = [
    [
        'qTR' => 'AiPBX ücretsiz mi?', 'qEN' => 'Is AiPBX free?', 'qDE' => 'Ist AiPBX kostenlos?', 'qAZ' => 'AiPBX pulsuzdur?',
        'aTR' => 'Evet. AiPBX MIT lisanslı açık kaynak bir projedir: lisans, kullanıcı ya da dahili ücreti yoktur. Kaynak kodu GitHub\'dadır.',
        'aEN' => 'Yes. AiPBX is open source under the MIT license: no licence, user or extension fees. The source code is on GitHub.',
        'aDE' => 'Ja. AiPBX ist Open Source unter der MIT-Lizenz: keine Lizenz-, Benutzer- oder Nebenstellengebühren. Der Quellcode liegt auf GitHub.',
        'aAZ' => 'Bəli. AiPBX MIT lisenziyalı açıq mənbəli layihədir: lisenziya, istifadəçi və ya daxili nömrə haqqı yoxdur. Mənbə kodu GitHub-dadır.',
    ],
    [
        'qTR' => 'Hangi sunucuya kurulur?', 'qEN' => 'What server does it need?', 'qDE' => 'Welchen Server braucht es?', 'qAZ' => 'Hansı server lazımdır?',
        'aTR' => 'Temiz bir 64-bit Ubuntu Server (26.04 LTS+) kurulumu. x86_64 ve ARM64 (Raspberry Pi 4/5 dahil) desteklenir. En az 2 vCPU (veya 4 çekirdek ARM), 2 GB RAM ve 15 GB disk; kurumsal kullanım için 4 vCPU, 4 GB RAM önerilir. Sanal makine veya Raspberry Pi olur.',
        'aEN' => 'A clean 64-bit Ubuntu Server (26.04 LTS+) installation. Both x86_64 and ARM64 (including Raspberry Pi 4/5) are supported. At least 2 vCPU, 2 GB RAM and 15 GB disk; 4 vCPU and 4 GB RAM recommended for production. Virtual machines and SBCs are fine.',
        'aDE' => 'Eine frische 64-Bit-Installation mit Ubuntu Server (26.04 LTS+). Sowohl x86_64 als auch ARM64 (inkl. Raspberry Pi 4/5) werden unterstützt. Mindestens 2 vCPU, 2 GB RAM und 15 GB Speicher. Eine VM oder ein Pi genügt.',
        'aAZ' => 'Təmiz 64-bit Ubuntu Server (26.04 LTS+) quraşdırması. Həm x86_64, həm də ARM64 (Raspberry Pi 4/5 daxil) dəstəklənir. Ən azı 2 vCPU, 2 GB RAM və 15 GB disk.',
    ],
    [
        'qTR' => 'İnternet olmadan çalışır mı?', 'qEN' => 'Does it work without internet access?', 'qDE' => 'Funktioniert es ohne Internet?', 'qAZ' => 'İnternetsiz işləyir?',
        'aTR' => 'Evet. Kurulumdan sonra santral, telefonlar, yerel ses (TTS) modelleri ve portaldaki Yardım sayfası internet olmadan çalışır. Bulut servisleri isteğe bağlıdır.',
        'aEN' => 'Yes. After installation the PBX, the phones, the local voice (text-to-speech) models and the Help pages in the portal work without internet access. Cloud services are optional.',
        'aDE' => 'Ja. Nach der Installation laufen Telefonanlage, Telefone, lokale Sprachausgabe-Modelle und die Hilfe im Portal ohne Internet. Cloud-Dienste sind optional.',
        'aAZ' => 'Bəli. Quraşdırmadan sonra santral, telefonlar, yerli səsləndirmə modelləri və portaldakı Kömək səhifəsi internetsiz işləyir. Bulud xidmətləri isteğe bağlıdır.',
    ],
    [
        'qTR' => 'Mevcut santralimle ya da operatörümle çalışır mı?', 'qEN' => 'Does it work with my existing PBX or provider?', 'qDE' => 'Funktioniert es mit meiner Anlage oder meinem Anbieter?', 'qAZ' => 'Mövcud santralım və ya operatorumla işləyir?',
        'aTR' => 'SIP trunk veren her operatörle ve SIP konuşan santrallerle (NEC …) bağlanır; Microsoft Teams Direct Routing da desteklenir.',
        'aEN' => 'It connects to any provider that offers a SIP trunk and to PBXes that speak SIP (NEC …); Microsoft Teams Direct Routing is supported too.',
        'aDE' => 'Es verbindet sich mit jedem Anbieter mit SIP-Trunk und mit Anlagen, die SIP sprechen (NEC …); Microsoft Teams Direct Routing wird ebenfalls unterstützt.',
        'aAZ' => 'SIP trunk verən istənilən operatorla və SIP danışan santrallarla (NEC …) qoşulur; Microsoft Teams Direct Routing da dəstəklənir.',
    ],
    [
        'qTR' => 'Neden PHP kullanılıyor? Performans sorunu olur mu?', 'qEN' => 'Why PHP? Does it hurt telephony performance?', 'qDE' => 'Warum PHP? Gibt es Performance-Probleme?', 'qAZ' => 'Niyə PHP istifadə olunur? Performans problemi yaradırmı?',
        'aTR' => 'AiPBX\'te PHP hiçbir zaman ses, SIP sinyalleşme, sohbet veya canlı AI yolunda değildir — yalnızca kontrol düzlemidir (formlar, REST API ve Apply anında Asterisk ayar üretimi). SIP/RTP/WebRTC C\'de (Asterisk 22 + Nginx + coturn), sohbet Go\'da, canlı AI ve ONNX TTS/VAD Python/C++\'ta çalışır. 4 vCPU / 4 GB RAM sunucuda ~40–70 WebRTC veya ~80–120 SIP çağrısı rahat taşınır.',
        'aEN' => 'In AiPBX, PHP is never in the media or signaling hot path — it is strictly the control plane (admin UI, REST CRUD, and generating Asterisk configs on Apply). SIP/RTP/WebRTC run in C (Asterisk 22 + Nginx + coturn), real-time chat runs in Go, and live AI/ONNX TTS run in Python/C++. A 4 vCPU / 4 GB RAM server handles ~40–70 concurrent WebRTC calls or ~80–120 SIP passthrough calls.',
        'aDE' => 'In AiPBX liegt PHP niemals im Medien- oder Signalisierungspfad, sondern ist rein die Steuerungsebene. SIP/RTP/WebRTC laufen in C (Asterisk 22 + Nginx + coturn), Echtzeit-Chat in Go und Live-KI/ONNX in Python/C++. Ein 4-vCPU-/4-GB-RAM-Server trägt ~40–70 gleichzeitige WebRTC- oder ~80–120 SIP-Anrufe.',
        'aAZ' => 'AiPBX-də PHP heç vaxt səs, SIP siqnalizasiya, söhbət və ya canlı AI yolunda deyil — yalnız idarəetmə müstəvisidir. SIP/RTP/WebRTC C-də, söhbət Go-da, canlı AI və ONNX TTS Python/C++-da işləyir. 4 vCPU / 4 GB RAM serverdə ~40–70 WebRTC və ya ~80–120 SIP zəngi rahat işləyir.',
        'link' => '/why-php',
    ],
    [
        'qTR' => 'Neden Node.js ve React ile yapılmadı?', 'qEN' => 'Why is AiPBX not built with Node.js and React?', 'qDE' => 'Warum ist AiPBX nicht mit Node.js und React gebaut?', 'qAZ' => 'AiPBX niyə Node.js və React ilə qurulmayıb?',
        'aTR' => 'Panel bir kontrol düzlemi: ses C, Go ve Python\'da çalışıyor, PHP canlı çağrıya hiç dokunmuyor. Derleme zinciri olmayan tek komutlu kurulum, 2.800\'ü aşkın test ve az bellek bir santral için framework modasından önemli. Eleştirinin haklı olduğu yerler (katkı veren sayısı, canlı ekranlar) var; bunlar için /api/v1 (OpenAPI 3.1) açık, gerekirse yalnızca ilgili ekrana JavaScript katmanı eklenir.',
        'aEN' => 'The portal is a control plane: audio runs in C, Go and Python, and PHP never touches a live call. A one-command install with no build chain, more than 2,800 tests and low memory matter more to a PBX than framework fashion. The critics are right on contributor numbers and live screens; for those the /api/v1 REST API (OpenAPI 3.1) is open, and a small JavaScript layer can be added to just that screen.',
        'aDE' => 'Das Portal ist eine Steuerungsebene: Der Ton läuft in C, Go und Python, PHP berührt nie ein laufendes Gespräch. Eine Installation mit einem Befehl ohne Build-Kette, über 2.800 Tests und wenig Speicher zählen für eine Telefonanlage mehr als Framework-Moden. Bei Entwicklerzahl und Live-Bildschirmen hat die Kritik recht; dafür ist die REST-API /api/v1 (OpenAPI 3.1) offen, und eine kleine JavaScript-Schicht kann gezielt ergänzt werden.',
        'aAZ' => 'Panel idarəetmə müstəvisidir: səs C, Go və Python-da işləyir, PHP canlı zəngə toxunmur. Build zənciri olmayan tək əmrli quraşdırma, 2800-dən çox test və az yaddaş santral üçün framework dəbindən vacibdir. Tənqid töhfəçi sayı və canlı ekranlarda haqlıdır; bunun üçün /api/v1 REST API (OpenAPI 3.1) açıqdır və lazım olsa yalnız həmin ekrana kiçik JavaScript qatı əlavə olunur.',
        'link' => '/faq/why-not-node-react',
    ],
    [
        'qTR' => 'VoIP over QUIC (AiPBX-QUIC) nasıl çalışıyor ve üretimde mi?', 'qEN' => 'How does VoIP over QUIC (AiPBX-QUIC) work, and is it in production?', 'qDE' => 'Wie funktioniert VoIP über QUIC (AiPBX-QUIC)?', 'qAZ' => 'VoIP over QUIC (AiPBX-QUIC) necə işləyir?',
        'aTR' => 'AiPBX-QUIC, tek bir UDP 443 portundan SIP sinyalleşmesini QUIC stream\'lerinde, RTP sesi ise gecikmesiz QUIC Datagramlarında (RFC 9000 / 9221) taşıyarak Wi-Fi ↔ 4G/5G geçişlerini koparmamayı hedefleyen deneysel Go ağ geçidimizdir. Yapılandırma testleri geçer; canlı Asterisk çağrı doğrulaması yol haritasındadır, üretimde ise Port 443 ALPN + WSS/TURNS çalışır.',
        'aEN' => 'AiPBX-QUIC is our experimental standalone Go gateway using QUIC streams for SIP and QUIC Datagrams (RFC 9000 / 9221) for RTP over a single UDP 443 port to survive Wi-Fi ↔ 4G/5G handoffs. Config/unit tests pass while live two-way Asterisk calls remain on the roadmap; production uses Port 443 ALPN + WSS/TURNS.',
        'aDE' => 'AiPBX-QUIC ist unser experimentelles Go-Gateway (RFC 9000 / 9221), das SIP über QUIC-Streams und RTP über QUIC-Datagramme auf UDP 443 bündelt. Live-Zweiwege-Anrufe stehen auf der Roadmap; produktiv läuft Port 443 ALPN + WSS/TURNS.',
        'aAZ' => 'AiPBX-QUIC, UDP 443 üzərindən SIP və RTP trafikini QUIC (RFC 9000 / 9221) ilə daşıyan təcrübi Go şlüzüdür. Canlı Asterisk səs zəngi yol xəritəsindədir; istehsalatda Port 443 ALPN + WSS/TURNS işləyir.',
        'link' => '/faq/quic',
    ],
    [
        'qTR' => 'Kuantum sonrası şifreleme (PQC) ve eklenti izolasyonu nasıl çalışır?',
        'qEN' => 'How do Post-Quantum Cryptography (PQC) and plugin isolation work?',
        'qDE' => 'Wie funktionieren Post-Quanten-Kryptographie (PQC) und Plugin-Isolation?',
        'qAZ' => 'Kvantdan sonrakı şifrələmə (PQC) və plagin izolyasiyası necə işləyir?',
        'aTR' => 'Web/WSS için yapılandırılabilir hibrit X25519MLKEM768 TLS 1.3 ve yetenek denetimli coturn TURNS TLS politikası, eski IP telefonlar için TLS 1.2 uyumluluğunu bozmadan isteğe bağlı SIP TLS 1.3, PQ-hazır age X25519 şifreli yedekler ve WireGuard PSK / OpenVPN tls-crypt sunar (istemci ve çalışma zamanı desteğine bağlıdır). Eklenti servisleri ise konteyner yükü olmadan systemd (DynamicUser=yes, ProtectSystem=strict, PrivateNetwork) içinde izole edilir ve /run/aipbx-plugins/<slug>/plugin.sock üzerinden haberleşir.',
        'aEN' => 'AiPBX provides configurable hybrid PQC (X25519MLKEM768 TLS 1.3) for Web/WSS with capability-gated coturn TURNS TLS policy, opt-in SIP TLS 1.3 keeping TLS 1.2 desk-phone compatibility, PQ-ready age encrypted backups, and WireGuard 256-bit PSK / OpenVPN tls-crypt (backwards compatible, subject to client/runtime support). Plugin services run without container overhead inside hardened systemd units (DynamicUser=yes, ProtectSystem=strict, PrivateNetwork) over /run/aipbx-plugins/<slug>/plugin.sock.',
        'aDE' => 'AiPBX bietet konfigurierbares Hybrid-PQC (X25519MLKEM768 TLS 1.3) für Web/WSS, fähigkeitsgesteuerte coturn-TURNS-Richtlinie, optionales SIP-TLS 1.3 bei TLS-1.2-Telefonkompatibilität, PQ-fähige age-Backups und WireGuard-PSK / OpenVPN tls-crypt (abwärtskompatibel je nach Client-/Runtime-Unterstützung). Plugin-Dienste laufen containerlos in gehärteten systemd-Units (DynamicUser=yes, ProtectSystem=strict, PrivateNetwork) über /run/aipbx-plugins/<slug>/plugin.sock.',
        'aAZ' => 'AiPBX Web/WSS üçün tənzimlənən hibrid PQC (X25519MLKEM768 TLS 1.3) və bacarıq yoxlanışlı coturn TURNS TLS siyasəti, telefon uyğunluğu ilə istəyə bağlı SIP TLS 1.3, PQ-hazır age ehtiyat nüsxələri və WireGuard 256-bit PSK / OpenVPN tls-crypt təklif edir (müştəri/sistem dəstəyindən asılıdır). Plagin servisləri konteyner yükü olmadan systemd (DynamicUser=yes, ProtectSystem=strict, PrivateNetwork) daxilində /run/aipbx-plugins/<slug>/plugin.sock üzərindən işləyir.',
        'link' => '/faq/post-quantum-and-plugin-isolation',
    ],
];

$features = [
    ['fa-phone-volume', '#0284c7',
        t('Eksiksiz santral', 'A complete PBX', 'Komplette Telefonanlage', az: 'Tam santral'),
        t('Dahililer, IVR, kuyruklar, zaman koşulları, konferans, sekreter, yönlendirme ve sesli mesaj.', 'Extensions, IVR, queues, time conditions, conferences, boss–secretary, forwarding and voicemail.', 'Nebenstellen, IVR, Warteschlangen, Zeitsteuerung, Konferenzen, Chef–Sekretär, Weiterleitung und Voicemail.', az: 'Daxili nömrələr, IVR, növbələr, vaxt şərtləri, konfrans, katibə, yönləndirmə və səsli poçt.')],
    ['fa-tty', '#0f172a',
        t('Masaüstü telefonlar', 'Desk phones', 'Tischtelefone', az: 'Masaüstü telefonlar'),
        t('206 model (Yealink, Grandstream, Fanvil, Snom, Gigaset, Cisco SPA/MPP, Poly, NEC) ve çoklu hesaplı DECT otomatik kurulur; DHCP, TFTP ve NTP dahil.', '206 models (Yealink, Grandstream, Fanvil, Snom, Gigaset, Cisco SPA/MPP, Poly, NEC) and multi-account DECT provision automatically; DHCP, TFTP and NTP included.', '206 Modelle (Yealink, Grandstream, Fanvil, Snom, Gigaset, Cisco SPA/MPP, Poly, NEC) sowie DECT-Basen richten sich automatisch ein; DHCP, TFTP und NTP inklusive.', az: '206 model (Yealink, Grandstream, Fanvil, Snom, Gigaset, Cisco SPA/MPP, Poly, NEC) və DECT avtomatik qurulur; DHCP, TFTP və NTP daxildir.')],
    ['fa-mobile-screen', '#059669',
        t('Tarayıcı ve mobil', 'Browser and mobile', 'Browser und Mobil', az: 'Brauzer və mobil'),
        t('Portaldan WebRTC ile arama (danışmalı aktarım dahil), Android ve iOS uygulaması, dahili & WhatsApp/Telegram/Messenger sohbeti ve durumsuz Push Relay.', 'Call from the portal over WebRTC (incl. attended Consult transfer), Android and iOS apps, internal & WhatsApp/Telegram/Messenger inbox, and stateless Push Relay.', 'Anrufe im Portal per WebRTC (inkl. Rückfrage-Weiterleitung), Android- und iOS-App, interner & WhatsApp-/Telegram-/Messenger-Chat sowie zustandsloser Push-Relay.', az: 'Portaldan WebRTC ilə zəng, Android və iOS tətbiqi, daxili & WhatsApp/Telegram/Messenger söhbəti və Push Relay.')],
    ['fa-wand-magic-sparkles', '#7c3aed',
        t('Yapay zekâ', 'AI', 'KI', az: 'Süni intellekt'),
        t('Arayanı anlayan sesli menüler ve AI ajanlar; sunucuda yerel TTS ve 75 dilli TinyASR konuşma tanıma, hazır anons şablonları, ElevenLabs bekleme müziği (MOH) ve dil modelleri.', 'Voice menus and AI agents that understand the caller; on-premise local TTS and 75-language TinyASR speech recognition, ready prompt templates, ElevenLabs hold music (MOH) and language models.', 'Sprachmenüs und KI-Agenten, die Anrufer verstehen; lokale Sprachausgabe und 75-Sprachen-TinyASR-Spracherkennung, Ansagevorlagen, ElevenLabs-Wartemusik (MOH) und Sprachmodelle.', az: 'Zəng edəni anlayan səsli menyular və AI agentlər; serverdə yerli TTS və 75 dilli TinyASR nitq tanıma, hazır şablonlar, ElevenLabs gözləmə musiqisi (MOH) və dil modelləri.')],
    ['fa-headset', '#db2777',
        t('Çağrı merkezi', 'Call centre', 'Callcenter', az: 'Çağrı mərkəzi'),
        t('Canlı pano, temsilci ekranı, mola kodları, dinleme ve SLA raporları; PDF ve Excel çıktısı.', 'Live wallboard, agent screen, break codes, listen-in and SLA reports with PDF and Excel export.', 'Live-Wallboard, Agentenansicht, Pausencodes, Mithören und SLA-Berichte mit PDF- und Excel-Export.', az: 'Canlı panel, operator ekranı, fasilə kodları, dinləmə və SLA hesabatları; PDF və Excel çıxışı.')],
    ['fa-fax', '#ea580c',
        t('Faks', 'Fax', 'Fax', az: 'Faks'),
        t('Gelen faks PDF olarak e-postaya ve portala; portaldan PDF ya da metin faks gönderme.', 'Incoming faxes as PDF by e-mail and in the portal; send PDFs or text as fax from the portal.', 'Eingehende Faxe als PDF per E-Mail und im Portal; PDFs oder Text aus dem Portal faxen.', az: 'Gələn faks PDF kimi e-poçta və portala; portaldan PDF və ya mətn faks göndərmə.')],
    ['fa-shield-halved', '#16a34a',
        t('Güvenli', 'Secure', 'Sicher', az: 'Təhlükəsiz'),
        t('Tek port 443 üzerinde isteğe bağlı hibrit PQC (X25519MLKEM768) TLS 1.3, konteynersiz systemd + Unix soket eklenti izolasyonu, WireGuard PSK / OpenVPN tls-crypt, age şifreli yedekler, fail2ban, passkey ve 2FA.', 'Configurable hybrid PQC (X25519MLKEM768) TLS 1.3 over Port 443, containerless systemd + Unix-socket plugin isolation, WireGuard PSK / OpenVPN tls-crypt, age encrypted backups, fail2ban, passkeys and 2FA.', 'Konfigurierbares Hybrid-PQC (X25519MLKEM768) TLS 1.3 über Port 443, containerlose systemd- + Unix-Socket-Plugin-Isolation, WireGuard-PSK / OpenVPN tls-crypt, age-verschlüsselte Backups, fail2ban, Passkeys und 2FA.', az: 'Tək port 443 üzərindən tənzimlənən hibrid PQC (X25519MLKEM768) TLS 1.3, konteynersiz systemd + Unix soket plagin izolyasiyası, WireGuard PSK / OpenVPN tls-crypt, age şifrəli nüsxələr, fail2ban, passkey və 2FA.')],
    ['fa-database', '#4f46e5',
        t('Otomasyon ve veri', 'Automation and data', 'Automatisierung und Daten', az: 'Avtomatlaşdırma və məlumat'),
        t('Odoo ve ERPNext bağlayıcıları, REST API ve webhook\'lar; IVR\'da veritabanı/HTTP sorgusu ve korumalı zamanlanmış betikler.', 'Odoo and ERPNext connectors, REST API and webhooks; database or HTTP caller lookups in IVRs and sandboxed scheduled scripts.', 'Odoo- und ERPNext-Connectoren, REST-API und Webhooks; Datenbank-/HTTP-Abfragen im IVR und geplante Skripte in einer Sandbox.', az: 'Odoo və ERPNext qoşucuları, REST API və webhook-lar; IVR-da verilənlər bazası/HTTP sorğusu və qorunan planlaşdırılmış skriptlər.')],
    ['fa-heart-pulse', '#0891b2',
        t('Kendini izler', 'Looks after itself', 'Überwacht sich selbst', az: 'Özünü izləyir'),
        t('Sağlık kontrolleri ve alarm e-postaları, S3/SFTP/NFS’e age/restic yedekleri, portaldan sürüm ve OS paket güncellemesi.', 'Health checks and alarm e-mails, off-site age/restic backups to S3/SFTP/NFS, one-click portal and OS package updates.', 'Zustandsprüfungen und Alarm-E-Mails, externe age/restic-Backups (S3/SFTP/NFS), Portal- und OS-Paketupdates.', az: 'Sağlamlıq yoxlamaları və xəbərdarlıq e-poçtları, S3/SFTP/NFS-ə age/restic ehtiyat nüsxələri, portal və OS paket yeniləmələri.')],
];

$shots = [
    ['portal-contacts', t('Favoriler & meşguliyet', 'Contacts & presence', 'Kontakte & Präsenz', az: 'Kontaktlar & status'),
        t('Yıldızlı favori kişilerinizin anlık meşguliyet (BLF) durumlarını izleyin; tek tıkla sesli arama, görüntülü arama veya sohbet başlatın.', 'Monitor live BLF presence for your starred favorite contacts and launch audio calls, video calls, or chat in one click.', 'Live-Präsenzstatus (BLF) Ihrer Favoriten im Blick behalten und per Klick Audio-, Videoanrufe oder Chats starten.', az: 'Ulduzlu favorit kontaktlarınızın real vaxt statusunu izləyin; bir kliklə səsli, görüntülü zəng və ya söhbət başladın.')],
    ['portal-dashboard', t('Genel bakış', 'Dashboard', 'Übersicht', az: 'İdarə paneli'),
        t('Çağrı istatistikleri, aktif dahili sayısı, son aramalar ve sistem durumu tek ekranda.', 'Call statistics, active extensions, recent calls, and system status on one screen.', 'Anrufstatistiken, aktive Nebenstellen, letzte Anrufe und Systemstatus auf einen Blick.', az: 'Zəng statistikası, aktiv daxili nömrələr, son zənglər və sistem vəziyyəti bir ekranda.')],
    ['portal-wallboard.webp', t('Çağrı merkezi panosu', 'Live wallboard', 'Live-Wallboard', az: 'Canlı panel'),
        t('Kuyrukta bekleyen çağrılar, müsait operatörler ve SLA göstergeleri gerçek zamanlı güncellenir.', 'Waiting calls, available agents, and SLA metrics update in real time.', 'Wartende Anrufe, verfügbare Agenten und SLA-Kennzahlen in Echtzeit.', az: 'Növbədə gözləyən zənglər, boş operatorlar və SLA göstəriciləri real vaxtda yenilənir.')],
    ['portal-ai-agent', t('Sesli AI asistanlar', 'AI voice agents', 'KI-Sprachassistenten', az: 'Səsli AI köməkçilər'),
        t('Doğal dille arayanı karşılayan, bilgi tabanından yanıtlayan ve kuyruğa aktaran sesli AI ajanları.', 'Voice AI agents that greet callers naturally, answer from knowledge bases, and transfer to queues.', 'KI-Sprachagenten, die Anrufer natürlich begrüßen, aus Wissensdatenbanken antworten und weiterleiten.', az: 'Zəng edənləri təbii dillə qarşılayan, bilik bazasından cavablayan və növbəyə ötürən AI agentlər.')],
    ['portal-connections.webp', t('Bağlantılar & trunk', 'Connections', 'Verbindungen', az: 'Bağlantılar'),
        t('SIP trunk, dahili ve harici bağlantıların kayıt ve durumunu tek görünümden izleyin.', 'Inspect SIP trunks, extensions, and external connection status in one view.', 'SIP-Trunks, Nebenstellen und externe Verbindungen in einer Ansicht überwachen.', az: 'SIP trunk, daxili və xarici bağlantıların vəziyyətini bir yerdən izləyin.')],
    ['portal-health', t('Sağlık kontrolleri', 'Health checks', 'Zustandsprüfungen', az: 'Sağlamlıq yoxlamaları'),
        t('Santral kendini izler; bir sorun olduğunda e-posta gönderir.', 'The PBX watches itself and sends an e-mail when something is wrong.', 'Die Anlage überwacht sich selbst und meldet Probleme per E-Mail.', az: 'Santral özünü izləyir; problem olduqda e-poçt göndərir.')],
    ['portal-local-ai', t('Yerel AI (TTS & STT)', 'Local AI (TTS & STT)', 'Lokale KI (TTS & STT)', az: 'Yerli AI (TTS & STT)'),
        t('Seslendirme (TTS), 75 dilli TinyASR konuşma tanıma ve ses algılama modellerini doğrudan sunucunuzda çalıştırın.', 'Run text-to-speech (TTS), 75-language TinyASR speech recognition, and call detectors directly on your own server.', 'Sprachausgabe (TTS), 75-Sprachen-TinyASR-Spracherkennung und Anrufdetektoren direkt auf dem eigenen Server betreiben.', az: 'Səsləndirmə (TTS), 75 dilli TinyASR nitq tanıma və səs detektorlarını birbaşa öz serverinizdə işlədin.')],
    ['portal-network-services', t('Telefon ağı', 'Phone network', 'Telefonnetz', az: 'Telefon şəbəkəsi'),
        t('Masaüstü telefonlar için DHCP, TFTP, FTP, NTP ve telefon kayıtları.', 'DHCP, TFTP, FTP, NTP and phone logs for desk phones.', 'DHCP, TFTP, FTP, NTP und Telefonprotokolle für Tischtelefone.', az: 'Masaüstü telefonlar üçün DHCP, TFTP, FTP, NTP və telefon jurnalları.')],
    ['portal-help', t('Yerleşik yardım', 'Built-in help', 'Eingebaute Hilfe', az: 'Daxili kömək'),
        t('Dokümantasyon sunucunun içinde: internet olmasa da hata ararken elinizin altında.', 'The documentation is on the server itself: at hand while debugging, even without internet.', 'Die Dokumentation liegt auf dem Server: bei der Fehlersuche griffbereit, auch ohne Internet.', az: 'Sənədlər serverin özündədir: internet olmasa da xəta axtararkən əlinizin altında.')],
];

$installCmd = 'curl -fsSL https://aipbx.bid/i | sudo bash';
