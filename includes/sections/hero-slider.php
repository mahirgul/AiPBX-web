<?php
$heroSlides = [
    [
        'key' => 'ai',
        'title' => t('Çağrıları yapay zekâyla karşılayın', 'Let AI answer your calls', 'KI nimmt Ihre Anrufe an', az: 'Zəngləri süni intellektlə cavablandırın'),
        'copy' => t(
            'Sesli AI asistanları arayanı anlar, doğru ekibe yönlendirir ve görüşmeleri özetler.',
            'Voice agents understand callers, route them to the right team, and summarize calls.',
            'Sprachassistenten verstehen Anrufer, leiten sie ans richtige Team weiter und fassen Gespräche zusammen.',
            az: 'Səsli assistentlər zəng edəni anlayır, uyğun komandaya yönləndirir və danışığı xülasə edir.'
        ),
        'href' => '/integrations#ai-voice',
        'link' => t('AI özelliklerini inceleyin', 'Explore AI features', 'KI-Funktionen ansehen', az: 'Süni intellekt imkanlarına baxın'),
        'image' => '/img/hero/voice-assistant.svg',
        'alt' => $L(['tr' => 'Kulaklıklı AiPBX robot asistanı ve çağrı kartları', 'en' => 'AiPBX robot assistant with a headset and call cards', 'de' => 'AiPBX-Roboterassistent mit Headset und Anrufkarten', 'az' => 'Qulaqlıqlı AiPBX robot köməkçisi və zəng kartları']),
    ],
    [
        'key' => 'mcp',
        'title' => t('Santralinizi MCP ile AI araçlarına bağlayın', 'Connect your PBX with MCP', 'Telefonanlage per MCP verbinden', az: 'Santralınızı MCP ilə AI alətlərinə qoşun'),
        'copy' => t(
            'Yerleşik PBX MCP Sunucusu ile yetkili AI istemcileri sistem sağlığını, dahili durumunu, kuyruk özetlerini ve çağrı istatistiklerini okur.',
            'With the built-in PBX MCP Server, authorized AI clients read system health, extension status, queue summaries, and call statistics.',
            'Mit dem integrierten PBX-MCP-Server lesen autorisierte KI-Clients Systemzustand, Nebenstellenstatus, Warteschlangen und Anrufstatistiken.',
            az: 'Daxili PBX MCP Serveri ilə səlahiyyətli AI müştəriləri sistem sağlamlığını, daxili nömrələri, növbələri və zəng statistikasını oxuyur.'
        ),
        'href' => '/integrations#ai-voice',
        'link' => t('AI ve MCP entegrasyonları', 'Explore AI & MCP', 'KI & MCP ansehen', az: 'AI və MCP inteqrasiyaları'),
        'image' => '/img/hero/mcp.svg',
        'alt' => $L(['tr' => 'AiPBX MCP Sunucusu ve yetkili AI istemcisi mimarisi', 'en' => 'AiPBX MCP Server connecting an authorized AI client to PBX telemetry', 'de' => 'AiPBX-MCP-Server verbindet einen autorisierten KI-Client mit der Anlage', 'az' => 'AiPBX MCP Serveri və səlahiyyətli AI müştərisi memarlığı']),
    ],
    [
        'key' => 'crm',
        'title' => t('Santrali CRM’inize bağlayın', 'Bring calls into your CRM', 'Anrufe direkt im CRM', az: 'Santralı CRM sisteminizə qoşun'),
        'copy' => t(
            'Odoo, ERPNext/Frappe, HubSpot ve Zendesk ile tıkla-ara, gelen çağrıda müşteri kartı ve çağrı geçmişi.',
            'Click to call, open customer records on incoming calls, and sync call history with Odoo, ERPNext/Frappe, HubSpot, or Zendesk.',
            'Click-to-Call, Kundenkarten bei eingehenden Anrufen und Anrufhistorie in Odoo, ERPNext/Frappe, HubSpot oder Zendesk.',
            az: 'Odoo, ERPNext/Frappe, HubSpot və Zendesk ilə kliklə zəng, gələn zəngdə müştəri kartı və zəng tarixçəsi.'
        ),
        'href' => '/integrations#crm-erp',
        'link' => t('CRM entegrasyonlarını görün', 'Explore CRM integrations', 'CRM-Integrationen ansehen', az: 'CRM inteqrasiyalarına baxın'),
        'image' => '/img/hero/crm.svg',
        'alt' => $L(['tr' => 'AiPBX CRM müşteri kartı, çağrı geçmişi ve arama düğmesi', 'en' => 'AiPBX CRM customer record, call history and call button', 'de' => 'AiPBX-CRM mit Kundenakte, Anrufverlauf und Anrufschaltfläche', 'az' => 'AiPBX CRM müştəri kartı, zəng tarixçəsi və zəng düyməsi']),
    ],
    [
        'key' => 'call-center',
        'title' => t('Kuyrukları anlık takip edin', 'Track your queues in real time', 'Warteschlangen in Echtzeit sehen', az: 'Növbələri real vaxtda izləyin'),
        'copy' => t(
            'Canlı duvar panosu, operatör ekranı ve SLA raporları aynı portalda.',
            'Live wallboards, agent screens and SLA reports in one portal.',
            'Live-Wallboard, Agentenansicht und SLA-Berichte in einem Portal.',
            az: 'Canlı panel, operator ekranı və SLA hesabatları bir portalda.'
        ),
        'href' => SITE_URL . '/demo/' . (in_array($LANG, ['tr', 'de'], true) ? $LANG : 'en') . '/cc-board/',
        'link' => t('Canlı demoyu açın', 'Open the live demo', 'Live-Demo öffnen', az: 'Canlı demonu açın'),
        'image' => '/img/hero/call-center.svg',
        'alt' => $L(['tr' => 'AiPBX çağrı kuyruğu göstergeleri ve kulaklıklı operatörler', 'en' => 'AiPBX call queue metrics and agents wearing headsets', 'de' => 'AiPBX-Warteschlangenkennzahlen und Mitarbeitende mit Headsets', 'az' => 'AiPBX zəng növbəsi göstəriciləri və qulaqlıqlı operatorlar']),
    ],
    [
        'key' => 'port443',
        'title' => t('Tek Port 443, sıfır NAT karmaşası', 'Single Port 443, zero NAT pain', 'Ein Port 443, kein NAT-Chaos', az: 'Tək Port 443, sıfır NAT problemi'),
        'copy' => t(
            'HTTPS portal, WebRTC (WSS/TURNS) ve SIP/TLS trafiği Nginx ALPN/SNI ile tek 443 portunda güvenli taşınır.',
            'HTTPS portal, WebRTC (WSS/TURNS), and SIP/TLS run encrypted over a single port 443 via Nginx ALPN/SNI multiplexing.',
            'HTTPS-Portal, WebRTC (WSS/TURNS) und SIP/TLS laufen verschlüsselt über einen einzigen Port 443 per Nginx ALPN/SNI.',
            az: 'HTTPS portal, WebRTC (WSS/TURNS) və SIP/TLS trafiki Nginx ALPN/SNI ilə tək 443 portunda şifrələnmiş daşınır.'
        ),
        'href' => '/faq/port-443-alpn',
        'link' => t('443 mimarisini okuyun', 'Read the Port 443 guide', 'Port-443-Architektur lesen', az: '443 memarlığını oxuyun'),
        'image' => '/img/hero/port443.svg',
        'alt' => $L(['tr' => 'HTTPS, WSS, TURNS ve SIP/TLS trafiğinin tek 443 portunda birleşmesi', 'en' => 'HTTPS, WSS, TURNS and SIP/TLS multiplexed on port 443', 'de' => 'HTTPS, WSS, TURNS und SIP/TLS gebündelt auf Port 443', 'az' => 'HTTPS, WSS, TURNS və SIP/TLS trafikinin tək 443 portunda birləşməsi']),
    ],
    [
        'key' => 'apps',
        'title' => t('Tarayıcı eklentisi ve mobil uygulamalar', 'Browser extension & mobile apps', 'Browser-Erweiterung & Mobile Apps', az: 'Brauzer əlavəsi və mobil tətbiqlər'),
        'copy' => t(
            'Chrome, Edge ve Firefox eklentisiyle webden tek tıkla arayın; Android ve iOS uygulamalarıyla her yerden ulaşılabilir kalın.',
            'Click to call from any site with the Chrome, Edge and Firefox extension, and stay reachable on native Android and iOS apps.',
            'Wählen Sie direkt im Browser per Chrome-, Edge- oder Firefox-Erweiterung und bleiben Sie über Android- und iOS-Apps erreichbar.',
            az: 'Chrome, Edge və Firefox əlavəsi ilə vebdən kliklə zəng edin; Android və iOS tətbiqləri ilə hər yerdən əlçatan qalın.'
        ),
        'href' => '/mobile',
        'link' => t('Uygulamaları ve eklentiyi görün', 'Explore apps & extension', 'Apps & Erweiterung ansehen', az: 'Tətbiqlərə və əlavəyə baxın'),
        'image' => '/img/hero/apps-browser.svg',
        'alt' => $L(['tr' => 'AiPBX Browser tarayıcı eklentisi ile Android ve iOS uygulamaları', 'en' => 'AiPBX Browser extension alongside Android and iOS mobile apps', 'de' => 'AiPBX Browser-Erweiterung neben Android- und iOS-Apps', 'az' => 'AiPBX Browser əlavəsi və Android/iOS tətbiqləri']),
    ],
];
?>
<section class="sx-hero-carousel" data-hero-carousel aria-label="<?= e($L(['tr' => 'AiPBX öne çıkan özellikler', 'en' => 'AiPBX highlights', 'de' => 'AiPBX-Highlights', 'az' => 'AiPBX seçilən xüsusiyyətlər'])) ?>">
    <div class="sx-hero-stage" id="hero-slides">
        <?php foreach ($heroSlides as $i => $slide): ?>
            <article class="sx-hero-slide sx-hero-slide-<?= e($slide['key']) ?>" id="hero-<?= e($slide['key']) ?>" data-hero-slide<?= $i === 0 ? '' : ' hidden' ?>>
                <div class="sx-hero-slide-copy">
                    <h2><?= $slide['title'] ?></h2>
                    <p><?= $slide['copy'] ?></p>
                    <a href="<?= e($slide['href']) ?>" class="sx-hero-slide-link"><?= $slide['link'] ?> <span aria-hidden="true">→</span></a>
                </div>
                <div class="sx-hero-slide-media">
                    <div class="sx-frame-bar" aria-hidden="true"><i></i><i></i><i></i></div>
                    <img src="<?= e($slide['image']) ?>" width="960" height="540" alt="<?= e($slide['alt']) ?>" <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"' ?>>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <div class="sx-hero-slider-controls" data-hero-controls hidden>
        <div class="sx-hero-slider-actions">
            <button type="button" data-hero-step="-1" aria-controls="hero-slides" aria-label="<?= e($L(['tr' => 'Önceki özellik', 'en' => 'Previous feature', 'de' => 'Vorherige Funktion', 'az' => 'Əvvəlki xüsusiyyət'])) ?>"><span aria-hidden="true">‹</span></button>
            <button type="button" data-hero-toggle aria-controls="hero-slides"
                data-pause="<?= e($L(['tr' => 'Slayt gösterisini duraklat', 'en' => 'Pause slideshow', 'de' => 'Diashow pausieren', 'az' => 'Slaydları dayandır'])) ?>"
                data-play="<?= e($L(['tr' => 'Slayt gösterisini başlat', 'en' => 'Play slideshow', 'de' => 'Diashow starten', 'az' => 'Slaydları başlat'])) ?>"><span aria-hidden="true">Ⅱ</span></button>
            <button type="button" data-hero-step="1" aria-controls="hero-slides" aria-label="<?= e($L(['tr' => 'Sonraki özellik', 'en' => 'Next feature', 'de' => 'Nächste Funktion', 'az' => 'Növbəti xüsusiyyət'])) ?>"><span aria-hidden="true">›</span></button>
        </div>
    </div>
</section>
