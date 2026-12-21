<?php
/** aipbx.bid — contact & channels. Uses includes/content.php. */
?>
<section class="sx-section alt" id="contact">
    <div class="sx-wrap">
        <h2 class="sx-h2"><?= t('İletişim & Destek', 'Contact & Support', 'Kontakt & Support', az: 'Əlaqə & Dəstək') ?></h2>
        <p class="sx-lead"><?= t(
            'AiPBX kurumsal telefon santrali, teknik destek, VoIP danışmanlığı veya iş birliği için doğrudan proje lideri ile iletişime geçebilirsiniz. Aracı formlar olmadan tüm doğrudan iletişim kanallarımız aşağıdadır.',
            'Reach out directly to the project lead for AiPBX inquiries, enterprise VoIP consultancy, technical support, or partnerships. Direct communication channels without intermediary forms.',
            'Wenden Sie sich für Fragen zu AiPBX, VoIP-Beratung, Support oder Partnerschaften direkt an die Projektleitung. Direkte Kanäle ohne Formulare.',
            az: 'AiPBX korporativ santralı, texniki dəstək, VoIP məsləhəti və ya əməkdaşlıq üçün birbaşa layihə rəhbəri ilə əlaqə saxlaya bilərsiniz.'
        ) ?></p>

        <!-- Project Creator Card -->
        <div class="sx-contact-creator">
            <div class="sx-creator-avatar">
                <i class="fa-solid fa-user-tie"></i>
            </div>
            <div class="sx-creator-info">
                <div class="sx-creator-role"><?= t('Proje Kurucusu & Lideri', 'Project Creator & Lead', 'Projektgründer & Leitung', az: 'Layihə Yaradıcısı & Rəhbəri') ?></div>
                <h3 class="sx-creator-name">Mahir Gül</h3>
                <p class="sx-creator-bio"><?= t(
                    '20+ yıllık kurumsal PBX desteği ve VoIP altyapı mühendisliği deneyimi (NEC SV8100/9100/8300/9300/8500/9500, Asterisk, Linux, Rust, Go, PHP).',
                    '20+ years of enterprise PBX support & VoIP infrastructure engineering (NEC SV8100/9100/8300/9300/8500/9500, Asterisk, Linux, Rust, Go, PHP).',
                    '20+ Jahre Erfahrung in Enterprise-Telefonanlagen und VoIP-Infrastruktur (NEC SV8100/9100/8300/9300/8500/9500, Asterisk, Linux, Rust, Go, PHP).',
                    az: '20+ illik korporativ PBX dəstəyi və VoIP infrastruktur mühəndisliyi təcrübəsi (NEC, Asterisk, Linux, Rust, Go, PHP).'
                ) ?></p>
                <div class="sx-creator-links">
                    <a href="https://mhrgl.com" target="_blank" rel="noopener" class="sx-btn sx-btn-ghost"><i class="fa-solid fa-globe"></i> mhrgl.com</a>
                    <a href="https://github.com/mahirgul" target="_blank" rel="noopener" class="sx-btn sx-btn-ghost"><i class="fa-brands fa-github"></i> GitHub (@mahirgul)</a>
                    <a href="https://www.linkedin.com/in/mhrgl/" target="_blank" rel="noopener" class="sx-contact-linkedin sx-btn sx-btn-ghost"><i class="fa-brands fa-linkedin"></i> LinkedIn</a>
                    <a href="https://orcid.org/0009-0007-9387-5728" target="orcid.widget" rel="me noopener noreferrer" class="sx-btn sx-btn-ghost"><img src="https://orcid.org/sites/default/files/images/orcid_16x16.png" class="sx-orcid-icon" width="16" height="16" alt="ORCID iD icon"> ORCID</a>
                </div>
            </div>
            <a href="https://orcid.org/0009-0007-9387-5728" target="orcid.widget" rel="me noopener noreferrer" class="sx-creator-qr" aria-label="ORCID iD 0009-0007-9387-5728">
                <img src="/img/orcid-qr.png" alt="ORCID QR — 0009-0007-9387-5728" width="92" height="92" loading="lazy">
                <span>ORCID iD</span>
            </a>
        </div>

        <!-- Direct Contact Cards Grid -->
        <div class="sx-contact-grid">
            <!-- Email (Official) -->
            <div class="sx-contact-card">
                <div class="sx-contact-icon email"><i class="fa-solid fa-envelope"></i></div>
                <h4><?= t('E-posta (AiPBX)', 'Email (AiPBX)', 'E-Mail (AiPBX)', az: 'E-poçt (AiPBX)') ?></h4>
                <p><?= t('Resmi talepler, teknik destek, lisanslama ve kurumsal sorularınız için.', 'Official inquiries, technical support, licensing, and business proposals.', 'Für offizielle Anfragen, Support, Lizenzierung und Unternehmensfragen.', az: 'Rəsmi müraciətlər, texniki dəstək və korporativ suallar üçün.') ?></p>
                <div class="sx-contact-val">info@aipbx.bid</div>
                <a href="mailto:info@aipbx.bid" class="sx-contact-btn email">
                    <i class="fa-solid fa-envelope"></i> <?= t('E-posta Gönder', 'Send Email', 'E-Mail senden', az: 'E-poçt Göndər') ?>
                </a>
            </div>

            <!-- Email (Project Lead) -->
            <div class="sx-contact-card">
                <div class="sx-contact-icon email"><i class="fa-solid fa-user-tie"></i></div>
                <h4><?= t('E-posta (Mahir Gül)', 'Email (Mahir Gül)', 'E-Mail (Mahir Gül)', az: 'E-poçt (Mahir Gül)') ?></h4>
                <p><?= t('Proje kurucusu ve lideri ile doğrudan kurumsal e-posta iletişimi için.', 'Direct project email with the founder and lead architect.', 'Direkter Projekt-E-Mail-Kontakt mit dem Gründer und Projektleiter.', az: 'Layihə qurucusu və rəhbəri ilə birbaşa e-poçt əlaqəsi üçün.') ?></p>
                <div class="sx-contact-val">mahir@aipbx.bid</div>
                <a href="mailto:mahir@aipbx.bid" class="sx-contact-btn email">
                    <i class="fa-solid fa-envelope"></i> <?= t('E-posta Gönder', 'Send Email', 'E-Mail senden', az: 'E-poçt Göndər') ?>
                </a>
            </div>

            <!-- Email (Direct) -->
            <div class="sx-contact-card">
                <div class="sx-contact-icon email"><i class="fa-solid fa-at"></i></div>
                <h4><?= t('E-posta (Gmail)', 'Email (Gmail)', 'E-Mail (Gmail)', az: 'E-poçt (Gmail)') ?></h4>
                <p><?= t('Alternatif doğrudan e-posta iletişimi ve iş birliği için.', 'Alternative direct email communication and collaboration.', 'Alternativer direkter E-Mail-Kontakt und Zusammenarbeit.', az: 'Alternativ birbaşa e-poçt əlaqəsi və əməkdaşlıq üçün.') ?></p>
                <div class="sx-contact-val">mahirgul@gmail.com</div>
                <a href="mailto:mahirgul@gmail.com" class="sx-contact-btn email">
                    <i class="fa-solid fa-envelope"></i> <?= t('E-posta Gönder', 'Send Email', 'E-Mail senden', az: 'E-poçt Göndər') ?>
                </a>
            </div>

            <!-- LinkedIn -->
            <div class="sx-contact-card">
                <div class="sx-contact-icon linkedin"><i class="fa-brands fa-linkedin"></i></div>
                <h4>LinkedIn</h4>
                <p><?= t('Doğrudan profesyonel mesajlaşma ve ağ bağlantısı.', 'Direct professional messaging and networking.', 'Direkte professionelle Nachrichten und Vernetzung.', az: 'Birbaşa peşəkar mesajlaşma və şəbəkə.') ?></p>
                <div class="sx-contact-val">linkedin.com/in/mhrgl</div>
                <a href="https://www.linkedin.com/in/mhrgl/" target="_blank" rel="noopener" class="sx-contact-btn linkedin">
                    <i class="fa-brands fa-linkedin"></i> <?= t('Profili Aç', 'Open Profile', 'Profil öffnen', az: 'Profili Aç') ?>
                </a>
            </div>

            <div class="sx-contact-card">
                <div class="sx-contact-icon github"><i class="fa-solid fa-comments" aria-hidden="true"></i></div>
                <h4><?= t('Reddit Topluluğu', 'Reddit Community', 'Reddit-Community', az: 'Reddit İcması') ?></h4>
                <p><?= t('AiPBX hakkında soru sorun, kurulumunuzu paylaşın ve toplulukla fikir alışverişi yapın.',
                          'Ask questions about AiPBX, share your setup, and discuss ideas with the community.',
                          'Stellen Sie Fragen zu AiPBX, teilen Sie Ihre Einrichtung und diskutieren Sie Ideen mit der Community.',
                          az: 'AiPBX haqqında sual verin, quraşdırmanızı paylaşın və icma ilə fikir mübadiləsi aparın.') ?></p>
                <div class="sx-contact-val">r/AiPBX</div>
                <a href="<?= REDDIT_COMMUNITY_URL ?>" target="_blank" rel="noopener" class="sx-contact-btn github">
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> <?= t('Reddit topluluğuna git', 'Visit Reddit community', 'Reddit-Community öffnen', az: 'Reddit icmasına keç') ?>
                </a>
            </div>

            <!-- GitHub Issues -->
            <div class="sx-contact-card">
                <div class="sx-contact-icon github"><i class="fa-brands fa-github"></i></div>
                <h4><?= t('Hata Bildirimi & Topluluk', 'Bug Reports & Community', 'Fehlerberichte & Community', az: 'Xəta Bildirişi & İcma') ?></h4>
                <p><?= t('AiPBX kod tabanındaki hata bildirimleri veya yeni özellik önerileri.', 'Submit bug reports or feature proposals directly on GitHub Issues.', 'Bugs oder Funktionsvorschläge direkt auf GitHub melden.', az: 'AiPBX xəta bildirişləri və ya yeni təkliflər.') ?></p>
                <div class="sx-contact-val">mahirgul/AiPBX/issues</div>
                <a href="https://github.com/mahirgul/AiPBX/issues" target="_blank" rel="noopener" class="sx-contact-btn github">
                    <i class="fa-solid fa-bug"></i> <?= t('GitHub Issues Aç', 'Open GitHub Issues', 'GitHub Issues öffnen', az: 'GitHub Issues Aç') ?>
                </a>
            </div>
        </div>

        <!-- GitHub Sponsor Callout -->
        <div class="sx-donation-card">
            <div class="sx-donation-icon">
                <i class="fa-solid fa-heart"></i>
            </div>
            <h3 class="sx-donation-title"><?= t('Açık Kaynak Geliştirmeyi Destekleyin', 'Support Open-Source Development', 'Open-Source-Entwicklung unterstützen', az: 'Açıq Mənbəli İnkişafı Dəstəkləyin') ?></h3>
            <p class="sx-donation-copy">
                <?= t('AiPBX\'in bağımsız, ücretsiz ve engelsiz kalması için sunucu ve geliştirme süreçlerimize GitHub Sponsors üzerinden destek olabilirsiniz.',
                      'Help keep AiPBX independent, free, and accessible by supporting our infrastructure and development via GitHub Sponsors.',
                      'Unterstützen Sie die unabhängige und kostenlose Weiterentwicklung von AiPBX über GitHub Sponsors.',
                      az: 'AiPBX-in müstəqil və pulsuz qalması üçün infrastruktur və inkişaf proseslərimizə GitHub Sponsors vasitəsilə dəstək ola bilərsiniz.') ?>
            </p>
            <a href="https://github.com/sponsors/mahirgul" target="_blank" rel="noopener" class="sx-donation-link sx-btn sx-btn-sponsor">
                <i class="fa-solid fa-heart"></i> <?= t('GitHub\'da Sponsor Olun', 'Sponsor on GitHub', 'Auf GitHub sponsern', az: 'GitHub-da sponsor olun') ?>
            </a>
        </div>
    </div>
</section>
