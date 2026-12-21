<?php
/** aipbx.bid — FAQ section on /features and quick links to deep-dive technology articles. */
?>
    <section class="sx-section" id="faq">
        <div class="sx-wrap">
            <h2 class="sx-h2"><?= t('Sık sorulanlar', 'Questions', 'Häufige Fragen', az: 'Tez-tez verilən suallar') ?></h2>
            <p class="sx-lead"><?= t('Mimari ve teknolojiler hakkında tüm makaleler SSS bölümünde.', 'Dedicated deep-dives on every technology we use and test live under FAQ.', 'Alle Fachartikel zu eingesetzten und getesteten Technologien im FAQ-Bereich.', az: 'İstifadə etdiyimiz və sınaqdan keçirdiyimiz bütün texnologiyalar haqqında məqalələr.') ?></p>
            <div class="sx-faq">
                <?php foreach ($faq as $i => $f): ?>
                    <details<?= $i === 0 ? ' open' : '' ?>>
                        <summary><?= e(getLocal($f, 'q')) ?></summary>
                        <p>
                            <?= e(getLocal($f, 'a')) ?>
                            <?php if (!empty($f['link'])): ?>
                                <br><a href="<?= e($f['link']) ?>" class="sx-article-read-more"><?= t('Teknik makaleyi oku →', 'Read technical article →', 'Fachartikel lesen →', az: 'Texniki məqaləni oxu →') ?></a>
                            <?php endif; ?>
                        </p>
                    </details>
                <?php endforeach; ?>
            </div>
            <div class="sx-faq-links">
                <a href="/why-php" class="sx-faq-link sx-btn sx-btn-ghost"><?= t('Neden PHP?', 'Why PHP?', 'Warum PHP?', az: 'Niyə PHP?') ?></a>
                <a href="/faq/why-not-node-react" class="sx-faq-link sx-btn sx-btn-ghost"><?= t('Neden Node.js / React değil?', 'Why not Node.js / React?', 'Warum nicht Node.js / React?', az: 'Niyə Node.js / React yox?') ?></a>
                <a href="/faq/quic" class="sx-faq-link sx-btn sx-btn-ghost">VoIP over QUIC</a>
                <a href="/faq/port-443-alpn" class="sx-faq-link sx-btn sx-btn-ghost">Port 443 ALPN</a>
                <a href="/faq/onnx-local-tts" class="sx-faq-link sx-btn sx-btn-ghost">ONNX Local TTS</a>
                <a href="/faq/silero-smart-turn" class="sx-faq-link sx-btn sx-btn-ghost">Silero VAD & Smart Turn</a>
                <a href="/faq/go-chat" class="sx-faq-link sx-btn sx-btn-ghost">Go WebSocket Chat</a>
                <a href="/faq/post-quantum-and-plugin-isolation" class="sx-faq-link sx-btn sx-btn-ghost"><?= t('PQC & Eklenti İzolasyonu', 'PQC & Plugin Isolation', 'PQC & Plugin-Isolation', az: 'PQC & Plagin İzolyasiyası') ?></a>
                <a href="/faq/open-source-opus" class="sx-faq-link sx-btn sx-btn-ghost"><?= t('Açık Kaynak Opus', 'Open-Source Opus', 'Open-Source Opus', az: 'Açıq Mənbə Opus') ?></a>
                <a href="/faq/hardened-g729" class="sx-faq-link sx-btn sx-btn-ghost"><?= t('Güçlendirilmiş G.729A/B', 'Hardened G.729A/B', 'Gehärtetes G.729A/B', az: 'Gücləndirilmiş G.729A/B') ?></a>
                <a href="/faq" class="sx-faq-link sx-btn sx-btn-primary"><?= t('Tüm 16 teknoloji makalesi →', 'All 16 technology articles →', 'Alle 16 Technologie-Artikel →', az: 'Bütün 16 texnologiya məqaləsi →') ?></a>
            </div>
        </div>
    </section>
