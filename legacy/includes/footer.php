<?php
require_once __DIR__ . '/config.php';
$u = CESE_PORTAL_URL;
?>
    </main>
    <footer class="cese-footer">
        <div class="cese-footer-toplinks">
            <div class="cese-footer-top-inner">
                <a href="<?php echo htmlspecialchars($u); ?>/phototheque/">Photothèque</a>
                <a href="<?php echo htmlspecialchars($u); ?>/contact/">Contact</a>
                <span>Offres d'emploi</span>
                <span>Mentions légales</span>
                <span>Plan du site</span>
            </div>
        </div>
        <div class="cese-footer-main">
            <div class="cese-footer-grid">
                <div class="cese-footer-col cese-footer-logo">
                    <a href="<?php echo htmlspecialchars($u); ?>/"><img src="<?php echo htmlspecialchars($u); ?>/wp-content/uploads/2025/06/logo-cese.svg" alt="CESE"></a>
                </div>
                <div class="cese-footer-col">
                    <h6>Participation citoyenne</h6>
                    <ul>
                        <li><a href="index.php">Espace citoyen</a></li>
                        <li><a href="<?php echo htmlspecialchars($u); ?>/evenements/">Événements</a></li>
                        <li><a href="index.php#consultations">Consultations</a></li>
                    </ul>
                    <h6 style="margin-top:1.25rem;">Rapport d'activité</h6>
                    <ul>
                        <li><a href="<?php echo htmlspecialchars($u); ?>/travaux/">Nos travaux</a></li>
                        <li><a href="<?php echo htmlspecialchars($u); ?>/rapports-annuels/">Rapports annuels</a></li>
                    </ul>
                </div>
                <div class="cese-footer-col">
                    <h6>FAQ</h6>
                    <ul>
                        <li><a href="<?php echo htmlspecialchars($u); ?>/qui-sommes-nous/">Qui sommes-nous ?</a></li>
                        <li><a href="<?php echo htmlspecialchars($u); ?>/histoire-du-cese/">Notre histoire</a></li>
                        <li><a href="<?php echo htmlspecialchars($u); ?>/composition-du-cese/">Composition</a></li>
                    </ul>
                    <h6 style="margin-top:1.25rem;">Documents officiels</h6>
                    <ul>
                        <li><span>Documentation</span></li>
                        <li><span>Textes juridiques</span></li>
                        <li><span>Avis et recommandations</span></li>
                    </ul>
                </div>
                <div class="cese-footer-col cese-footer-col--social">
                    <div class="cese-footer-social">
                        <a class="fb" href="https://www.facebook.com/CESECongo/" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z"/></svg></a>
                        <a class="yt" href="https://www.youtube.com/@cesecongo" target="_blank" rel="noopener" aria-label="Youtube"><svg viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg"><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"/></svg></a>
                        <a class="li" href="https://www.linkedin.com/company/cesecongo/" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z"/></svg></a>
                        <a class="ig" href="https://www.instagram.com/cesecongo/" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8s-26.8-12-26.8-26.8 12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg></a>
                        <a class="x" href="https://x.com/cesecongo" target="_blank" rel="noopener" aria-label="X"><svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg></a>
                        <a class="tt" href="https://www.tiktok.com/@cesecongo" target="_blank" rel="noopener" aria-label="TikTok"><svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M448 209.91a210.06 210.06 0 0 1-122.77-39.25V349.38A162.55 162.55 0 1 1 185 188.31V278.2a74.62 74.62 0 1 0 52.23 71.18V0l88 0a121.18 121.18 0 0 0 1.86 22.17h0A122.18 122.18 0 0 0 381 102.39a121.43 121.43 0 0 0 67 20.14Z"/></svg></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="cese-footer-bottom">
            <p>Copyright © <?php echo date('Y'); ?> Conseil Économique Social et Environnemental, CESE. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>
