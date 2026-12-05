<?php
$head = [
    t('Neden PHP?', 'Why PHP?', 'Warum PHP?', az: 'Niyə PHP?'),
    t('AiPBX, yönetim portalı ve API için PHP kullanır. Çağrı, medya ve canlı güncelleme işlerini ilgili servisler yürütür.',
      'AiPBX uses PHP for the administration portal and API. Dedicated services handle calls, media and live updates.',
      'AiPBX nutzt PHP für Verwaltungsportal und API. Spezialisierte Dienste übernehmen Telefonie, Medien und Live-Updates.',
      az: 'AiPBX idarəetmə portalı və API üçün PHP istifadə edir. Zəng, media və canlı yeniləmələri xüsusi xidmətlər emal edir.'),
];
include __DIR__ . '/pagehead.php';

$components = [
    ['PHP / Apache',
        t('Yönetim ekranları, oturumlar, izinler, REST API, raporlar ve arka plan işleri. Apply ile değişen Asterisk yapılandırmasını üretir ve ilgili modüllerin yeniden yüklenmesini ister. Dinamik yönlendirmedeki veri sorguları gibi bazı çağrı adımları da PHP’ye başvurabilir.',
          'Administration screens, sessions, permissions, the REST API, reports and background jobs. Apply generates the changed Asterisk configuration and requests the relevant reloads. Some call-flow steps also invoke PHP, such as data lookups in Dynamic Routing.',
          'Verwaltung, Sitzungen, Berechtigungen, REST-API, Berichte und Hintergrundaufgaben. Apply erzeugt die geänderte Asterisk-Konfiguration und stößt die nötigen Reloads an. Manche Anrufschritte rufen PHP auf, etwa Datenabfragen im dynamischen Routing.',
          az: 'İdarəetmə ekranları, sessiyalar, icazələr, REST API, hesabatlar və fon işləri. Apply dəyişmiş Asterisk konfiqurasiyasını yaradır və müvafiq modulların yenidən yüklənməsini istəyir. Dinamik marşrutlamada məlumat sorğusu kimi bəzi zəng addımları da PHP-yə müraciət edir.')],
    ['Asterisk 22 / PJSIP',
        t('SIP uç noktaları ve operatör hatları, çağrı planı, kuyruklar, konferanslar ve RTP/SRTP medya işleme. Ses kaydı ve gerektiğinde kodek dönüştürme de Asterisk tarafında yapılır.',
          'SIP endpoints and trunks, dialplan, queues, conferencing and RTP/SRTP media processing. Asterisk also handles call recording and codec transcoding when needed.',
          'SIP-Endpunkte und Trunks, Dialplan, Warteschlangen, Konferenzen und RTP/SRTP-Medien. Asterisk übernimmt auch Aufzeichnung und bei Bedarf Codec-Transcoding.',
          az: 'SIP son nöqtələri və operator xətləri, zəng planı, növbələr, konfranslar və RTP/SRTP media emalı. Yazı və lazım olduqda kodek çevirməsi də Asterisk-də işləyir.')],
    ['Nginx / coturn',
        t('Nginx TCP 443’te gelen bağlantıyı ilgili servise gönderir. coturn gerektiğinde WebRTC medya trafiğine aracılık eder.',
          'Nginx routes incoming connections on TCP 443 to the appropriate service. coturn relays WebRTC media when needed.',
          'Nginx leitet eingehende Verbindungen auf TCP 443 zum passenden Dienst. coturn leitet bei Bedarf WebRTC-Medien weiter.',
          az: 'Nginx TCP 443-də daxil olan bağlantını uyğun xidmətə yönləndirir. coturn lazım olduqda WebRTC mediasını ötürür.')],
    ['Go / aipbx-chat',
        t('Ekip sohbeti, çevrimiçi durum ve çağrı merkezi ekranlarına canlı değişiklik bildirimleri. Ekran güncel veriyi ilgili portal uç noktasından alır.',
          'Team chat, online presence and live change notifications for call center screens. The screen fetches the latest data from the relevant portal endpoint.',
          'Teamchat, Präsenz und Live-Änderungsmeldungen für Callcenter-Ansichten. Die Ansicht lädt aktuelle Daten vom passenden Portal-Endpunkt.',
          az: 'Komanda söhbəti, onlayn status və çağrı mərkəzi ekranlarına canlı dəyişiklik bildirişləri. Ekran aktual məlumatı müvafiq portal son nöqtəsindən alır.')],
    ['Python / aipbx-ai',
        t('Canlı sesli ajanlar, yerel TTS ve seçilen AI sağlayıcılarının çağrı akışları. AI ajanı Asterisk’e ayara göre ARI veya AudioSocket üzerinden bağlanır.',
          'Live voice agents, local TTS and call flows using the selected AI providers. The AI agent connects to Asterisk through ARI or AudioSocket, depending on configuration.',
          'Live-Sprachagenten, lokales TTS und Anrufabläufe mit ausgewählten KI-Anbietern. Der Agent verbindet sich je nach Konfiguration über ARI oder AudioSocket mit Asterisk.',
          az: 'Canlı səsli agentlər, yerli TTS və seçilən AI provayderləri ilə zəng axınları. AI agenti sazlamaya görə ARI və ya AudioSocket üzərindən Asterisk-ə qoşulur.')],
];
?>
<section class="sx-section">
    <div class="sx-wrap">
        <article class="sx-article">
            <h2><?= t('PHP neden burada kullanılıyor?', 'Why PHP fits this part of AiPBX', 'Warum PHP zu diesem Teil von AiPBX passt', az: 'PHP niyə burada istifadə olunur?') ?></h2>
            <p><?= t('Portal işleri çoğunlukla kısa HTTP isteklerinden oluşur. Mevcut PHP uygulaması form doğrulamasını, izinleri, veritabanı işlemlerini ve yapılandırma üretimini bir arada tutar. Çağrının sürekli ses akışını ve telefon sinyalleşmesini Asterisk işler. PHP’nin yönlendirme kararına katıldığı yerlerde o isteğin yanıt süresi çağrının kurulmasını etkileyebilir.',
                     'Portal work mostly consists of short HTTP requests. The existing PHP application keeps form validation, permissions, database operations and configuration generation together. Asterisk handles continuous audio and telephony signaling. Where PHP participates in a routing decision, its response time can affect call setup.',
                     'Die meisten Portalvorgänge sind kurze HTTP-Anfragen. Die PHP-Anwendung bündelt Formularprüfung, Berechtigungen, Datenbankzugriffe und Konfigurationserzeugung. Asterisk verarbeitet den kontinuierlichen Ton und die Telefonsignalisierung. Bei Routingentscheidungen mit PHP kann dessen Antwortzeit den Rufaufbau beeinflussen.',
                     az: 'Portal işləri əsasən qısa HTTP sorğularından ibarətdir. Mövcud PHP tətbiqi forma yoxlamasını, icazələri, verilənlər bazası əməliyyatlarını və konfiqurasiya yaradılmasını bir yerdə saxlayır. Davamlı səs və telefon siqnallaşmasını Asterisk emal edir. PHP marşrut qərarında iştirak etdikdə cavab müddəti zəngin qurulmasına təsir edə bilər.') ?></p>

            <h2><?= t('Her servis ne yapıyor?', 'What each service does', 'Aufgaben der einzelnen Dienste', az: 'Hər xidmət nə edir?') ?></h2>
            <div class="sx-table-wrap">
                <table class="sx-table">
                    <thead>
                        <tr>
                            <th scope="col"><?= t('Bileşen', 'Component', 'Komponente', az: 'Komponent') ?></th>
                            <th scope="col"><?= t('Sorumluluk', 'Responsibility', 'Aufgabe', az: 'Məsuliyyət') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($components as [$component, $responsibility]): ?>
                            <tr><th scope="row"><?= e($component) ?></th><td><?= $responsibility ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <h2><?= t('Canlı ekranlar PHP yükünü nasıl azaltıyor?', 'How live screens reduce PHP load', 'Wie Live-Ansichten PHP entlasten', az: 'Canlı ekranlar PHP yükünü necə azaldır?') ?></h2>
            <p><?= t('Temsilci ve yönetici ekranları, Asterisk’te durum değişince Go WebSocket üzerinden bildirim alır. Tarayıcı sayaçları yerel olarak ilerletir ve bildirimin ardından güncel veriyi alır. Bağlantı kesilirse açık sekme yaklaşık beş saniyede bir portalı sorgular. Tarayıcı yeniden bağlanmayı dener ve bağlantı dönünce canlı bildirimlerle çalışmaya devam eder.',
                     'Agent and supervisor screens receive change notifications over the Go WebSocket when Asterisk state changes. The browser advances timers locally and fetches fresh data after a notification. If the connection drops, the open tab checks the portal about every five seconds. The browser attempts to reconnect and resumes live notifications when the connection returns.',
                     'Agenten- und Supervisor-Ansichten erhalten Zustandsänderungen von Asterisk über den Go-WebSocket. Der Browser zählt Timer lokal weiter und lädt nach einer Meldung aktuelle Daten. Bei einer Unterbrechung fragt der offene Tab das Portal etwa alle fünf Sekunden ab. Der Browser stellt die Verbindung erneut her und verwendet danach wieder Live-Meldungen.',
                     az: 'Agent və nəzarətçi ekranları Asterisk-də vəziyyət dəyişəndə Go WebSocket üzərindən bildiriş alır. Sayğaclar brauzerdə işləyir və bildirişdən sonra yeni məlumat alınır. Bağlantı kəsilərsə, açıq vərəq portalı təxminən hər beş saniyədə bir yoxlayır. Brauzer yenidən qoşulmağa çalışır, bağlantı qayıdanda canlı bildirişlər davam edir.') ?></p>
            <p><?= t('PHP ve MariaDB hâlâ ekran verisi ve raporlar için çalışır. Servisler aynı sunucuda CPU, bellek ve diski paylaştığından yoğun rapor veya medya işleme diğer servislerin gecikmesini de artırabilir.',
                     'PHP and MariaDB still serve screen data and reports. On a shared host, services compete for CPU, memory and disk, so heavy reporting or media workloads can increase latency elsewhere.',
                     'PHP und MariaDB liefern weiterhin Ansichts- und Berichtsdaten. Auf einem gemeinsamen Server teilen sich die Dienste CPU, RAM und Massenspeicher. Hohe Berichts- oder Medienlast kann daher andere Dienste verlangsamen.',
                     az: 'Ekran məlumatı və hesabatları PHP və MariaDB təqdim edir. Eyni serverdə xidmətlər CPU, yaddaş və diski paylaşır. Ağır hesabat və ya media yükü digər xidmətlərdə də gecikməni artıra bilər.') ?></p>

            <h2><?= t('Sunucu kapasitesi nasıl ölçülür?', 'How to size a server', 'Wie man die Servergröße bestimmt', az: 'Server tutumu necə ölçülür?') ?></h2>
            <p><?= t('Kurulum sayfasındaki 4 vCPU ve 4 GB RAM önerisi başlangıç yapılandırmasıdır. Üretim kapasitesini belirlemek için kendi kodeklerinizi, şifrelemeyi, çağrı kaydını, raporları ve yoğun saatte açık kalacak ekranları aynı testte kullanın.',
                     'The installation page’s 4 vCPU and 4 GB RAM recommendation is a starting configuration. To determine production capacity, test with your codecs, encryption, call recording, reports and the number of screens that will be open at peak time.',
                     'Die Empfehlung von 4 vCPU und 4 GB RAM auf der Installationsseite ist ein Ausgangspunkt. Testen Sie für die Produktivkapazität Ihre Codecs, Verschlüsselung, Aufzeichnung, Berichte und die Zahl gleichzeitig geöffneter Ansichten zur Spitzenzeit.',
                     az: 'Quraşdırma səhifəsində 4 vCPU və 4 GB RAM tövsiyəsi başlanğıc konfiqurasiyasıdır. İstehsal tutumunu müəyyən etmək üçün kodeklər, şifrələmə, zəng yazısı, hesabatlar və pik vaxtda açıq ekranlarla sınaq aparın.') ?></p>
            <ul>
                <li><?= t('Kayıtlı telefonları, açık temsilci ekranlarını ve eşzamanlı aktif çağrıları ayrı sayın. Çağrı kurma süresini ve portal yanıt süresini yük altında ölçün.',
                          'Count registered phones, open agent screens and concurrent calls separately. Measure call setup and portal response times under load.',
                          'Zählen Sie registrierte Telefone, offene Agentenansichten und gleichzeitige Anrufe separat. Messen Sie Rufaufbau und Portalantwort unter Last.',
                          az: 'Qeydiyyatlı telefonları, açıq agent ekranlarını və eyni vaxtlı aktiv zəngləri ayrıca sayın. Yük altında zəng qurulma və portal cavab müddətini ölçün.') ?></li>
                <li><?= t('CPU, bellek ve diskle birlikte RTP paket kaybını ve jitter’ı izleyin. AI çağrılarında ilk sesin gecikmesini, model yükünü ve bulut sağlayıcının çağrı ve hız limitlerini ölçün.',
                          'Track CPU, memory and disk alongside RTP packet loss and jitter. For AI calls, measure time to first audio and model load, and check provider concurrency and rate limits.',
                          'Beobachten Sie CPU, RAM, Speicher, RTP-Paketverlust und Jitter. Messen Sie bei KI-Anrufen die Zeit bis zur ersten Audioausgabe und Modelllast und prüfen Sie Parallelitäts- und Anfragelimits beim Anbieter.',
                          az: 'CPU, yaddaş və disklə yanaşı RTP paket itkisini və jitter-i izləyin. AI zənglərində ilk səsə qədər vaxtı və model yükünü ölçün, provayderin paralellik və sorğu limitlərini yoxlayın.') ?></li>
                <li><?= t('Yerel TTS belgesindeki sentez ölçümlerini model seçimi için kullanın. Uçtan uca çağrı kapasitesi için Asterisk, ses algılama, STT/LLM ve TTS’nin birlikte çalıştığı yük testinin sonucunu kullanın.',
                          'Use the local TTS synthesis benchmarks to compare models. Use a load test that runs Asterisk, voice detection, STT/LLM and TTS together to estimate end-to-end call capacity.',
                          'Nutzen Sie lokale TTS-Synthesemessungen zum Modellvergleich. Für die End-to-End-Kapazität verwenden Sie einen Lasttest mit Asterisk, Spracherkennung, STT/LLM und TTS zusammen.',
                          az: 'Modelləri müqayisə etmək üçün yerli TTS sintez ölçmələrindən istifadə edin. Ucdan-uca zəng tutumu üçün Asterisk, səs aşkarlanması, STT/LLM və TTS-ni birlikdə işlədən yük testindən istifadə edin.') ?></li>
            </ul>

            <div class="sx-article-actions">
                <a href="/docs/system-map" class="sx-btn sx-btn-primary"><?= t('Sistem Haritası', 'System Map', 'Systemübersicht', az: 'Sistem xəritəsi') ?></a>
                <a href="/docs/queues#how-the-screen-refreshes" class="sx-btn sx-btn-ghost"><?= t('Temsilci ekranı akışı', 'Agent screen updates', 'Updates der Agentenansicht', az: 'Agent ekranının yenilənməsi') ?></a>
                <a href="/docs/local-ai" class="sx-btn sx-btn-ghost"><?= t('Yerel TTS ölçümleri', 'Local TTS benchmarks', 'Lokale TTS-Messungen', az: 'Yerli TTS ölçmələri') ?></a>
            </div>
        </article>
    </div>
</section>
