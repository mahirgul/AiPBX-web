<?php
$heroSlides = [
    [
        'key' => 'ai',
        'label' => t('Yapay zekâ', 'AI', 'KI', az: 'Süni intellekt'),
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
        'key' => 'crm',
        'label' => t('Açık kaynak CRM', 'Open-source CRM', 'Open-Source-CRM', az: 'Açıq mənbəli CRM'),
        'title' => t('Santrali CRM’inize bağlayın', 'Bring calls into your CRM', 'Anrufe direkt im CRM', az: 'Santralı CRM sisteminizə qoşun'),
        'copy' => t(
            'Odoo ve ERPNext/Frappe ile tıkla-ara, gelen çağrıda müşteri kartı ve çağrı geçmişi.',
            'Click to call, open customer records on incoming calls, and sync call history with Odoo or ERPNext/Frappe.',
            'Click-to-Call, Kundenkarten bei eingehenden Anrufen und Anrufhistorie in Odoo oder ERPNext/Frappe.',
            az: 'Odoo və ERPNext/Frappe ilə kliklə zəng, gələn zəngdə müştəri kartı və zəng tarixçəsi.'
        ),
        'href' => '/integrations#crm-erp',
        'link' => t('CRM entegrasyonlarını görün', 'Explore CRM integrations', 'CRM-Integrationen ansehen', az: 'CRM inteqrasiyalarına baxın'),
        'image' => '/img/hero/crm.svg',
        'alt' => $L(['tr' => 'AiPBX CRM müşteri kartı, çağrı geçmişi ve arama düğmesi', 'en' => 'AiPBX CRM customer record, call history and call button', 'de' => 'AiPBX-CRM mit Kundenakte, Anrufverlauf und Anrufschaltfläche', 'az' => 'AiPBX CRM müştəri kartı, zəng tarixçəsi və zəng düyməsi']),
    ],
    [
        'key' => 'call-center',
        'label' => t('Çağrı merkezi', 'Call center', 'Callcenter', az: 'Çağrı mərkəzi'),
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
        <div class="sx-hero-slider-topics">
            <?php foreach ($heroSlides as $i => $slide): ?>
                <button type="button" data-hero-select="<?= $i ?>" aria-controls="hero-<?= e($slide['key']) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><?= $slide['label'] ?></button>
            <?php endforeach; ?>
        </div>
        <div class="sx-hero-slider-actions">
            <button type="button" data-hero-step="-1" aria-controls="hero-slides" aria-label="<?= e($L(['tr' => 'Önceki özellik', 'en' => 'Previous feature', 'de' => 'Vorherige Funktion', 'az' => 'Əvvəlki xüsusiyyət'])) ?>"><span aria-hidden="true">‹</span></button>
            <button type="button" data-hero-toggle aria-controls="hero-slides"
                data-pause="<?= e($L(['tr' => 'Slayt gösterisini duraklat', 'en' => 'Pause slideshow', 'de' => 'Diashow pausieren', 'az' => 'Slaydları dayandır'])) ?>"
                data-play="<?= e($L(['tr' => 'Slayt gösterisini başlat', 'en' => 'Play slideshow', 'de' => 'Diashow starten', 'az' => 'Slaydları başlat'])) ?>"><span aria-hidden="true">Ⅱ</span></button>
            <button type="button" data-hero-step="1" aria-controls="hero-slides" aria-label="<?= e($L(['tr' => 'Sonraki özellik', 'en' => 'Next feature', 'de' => 'Nächste Funktion', 'az' => 'Növbəti xüsusiyyət'])) ?>"><span aria-hidden="true">›</span></button>
        </div>
    </div>
</section>
