<?php $jsVersion = @filemtime(dirname(APP_ROOT) . '/public/assets/js/site.js') ?: 1; ?>
    <aside class="concierge-dock hidden" aria-label="Complimentary consultation" data-concierge>
      <div class="concierge-inner">
        <div class="concierge-status">
          <span class="concierge-dot"></span>
          <div class="concierge-info">
            <strong>Complimentary 15-Minute Consultation</strong>
            <span>Find the counselor who fits you</span>
          </div>
        </div>
        <a class="concierge-btn" href="<?= CONSULTATION ?>">Reserve Time ↗</a>
        <button class="concierge-close" type="button" aria-label="Close consultation banner" title="Close" data-concierge-close>✕</button>
      </div>
    </aside>

<?php
$footerGroups = [
    'Explore' => [
        ['/services/', 'Services'], ['/careteam/', 'Meet the Team'], ['/reflections/', 'Insights'], ['/frequently-asked-questions/', 'FAQs'],
    ],
    'Clients' => [
        ['/consultation/', 'Complimentary Consultation'], ['/pricing/', 'Insurance & Pricing'], ['/good-faith-estimate/', 'Good Faith Estimate'],
        ['/client-rights/', 'Client Rights'], ['/client-information-and-website-disclosures/', 'Credentials and Disclosures'],
    ],
    'Professionals' => [
        ['/supervision/', 'LPC Supervision'], ['/lifewise-career-development-program-2/', 'Career Development'],
        ['https://steelarmormindset.com/', 'Steel Armor Mindset'],
    ],
];
$socials = [
    ['Instagram', 'https://www.instagram.com/lifewise.counseling/', '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>'],
    ['Facebook', 'https://www.facebook.com/profile.php?id=61584168267011', '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8.5a.5.5 0 0 1 .5-.5Z"/>'],
    ['TikTok', 'https://www.tiktok.com/@lifewisecounselingtx?_r=1&_t=ZP-99ITP85AI4U', '<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.5 3 2.5 5 5.5 5"/>'],
    ['YouTube', 'https://www.youtube.com/@lifewisetx', '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3V9Z" fill="currentColor" stroke="none"/>'],
];
const GOOGLE_REVIEW_URL = 'https://share.google/lk0hXazpT7yjozgP1';
?>
    <div class="cookie-banner" role="dialog" aria-modal="false" aria-labelledby="cookie-title" aria-describedby="cookie-text" hidden data-cookie-banner>
      <div class="cookie-banner-inner">
        <div class="cookie-banner-copy">
          <p class="cookie-banner-title" id="cookie-title">Your privacy matters</p>
          <p class="cookie-banner-text" id="cookie-text">We use essential cookies to keep this site working. With your permission, we may also use analytics cookies to understand how visitors use the site so we can improve it. We never use cookies to collect clinical or personal health information. <a href="/website-privacy-policy/">Read our Website Privacy Policy</a>.</p>
        </div>
        <div class="cookie-banner-actions">
          <button type="button" class="cookie-btn cookie-btn--secondary" data-cookie-choice="declined">Essential Only</button>
          <button type="button" class="cookie-btn cookie-btn--primary" data-cookie-choice="accepted">Accept All</button>
        </div>
      </div>
    </div>

    <footer class="lw-footer">
      <div class="relative mx-auto max-w-[1280px] px-6 pt-16 sm:px-10 lg:pt-20 xl:px-16">

        <div class="grid items-center gap-10 border-b border-white/10 pb-14 lg:grid-cols-[0.9fr_2.1fr] lg:gap-14">
          <div>
            <a class="inline-block" href="/" aria-label="LifeWise home"><img class="block h-auto w-[260px]" src="/images/lifewise-logo-light.png" alt="LifeWise Counseling and Wellness" width="1200" height="178" loading="lazy" /></a>
            <div class="mt-5 max-w-[300px] text-[15px] leading-[1.7] text-white/65">Counseling grounded in connection, clinical experience, and individualized care.<br />Virtual Telehealth throughout Texas and in person in select locations.</div>
            <ul class="lw-footer-socials" aria-label="LifeWise on social media">
<?php foreach ($socials as [$network, $url, $iconPath]): ?>
              <li><a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($network) ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $iconPath ?></svg></a></li>
<?php endforeach; ?>
            </ul>
            <a class="lw-footer-review" href="<?= GOOGLE_REVIEW_URL ?>" target="_blank" rel="noopener noreferrer">
              <span class="lw-footer-review-g" aria-hidden="true">G</span>
              <span><strong>Had a positive experience with LifeWise?</strong> Your feedback helps others learn more about our practice. <em>Leave a Google Review ↗</em></span>
            </a>
          </div>

          <ul class="m-0 grid list-none gap-4 p-0 sm:grid-cols-3">
            <li>
              <a class="lw-footer-tile" href="<?= TEXT_HREF ?>">
                <span class="lw-footer-tile-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 5h16v11H9l-5 4V5Z"/></svg></span>
                <span class="lw-footer-tile-label">Text us</span>
                <span class="lw-footer-tile-value lw-footer-tile-value--plain"><?= PHONE_DISPLAY ?></span>
              </a>
            </li>
            <li>
              <a class="lw-footer-tile" href="mailto:<?= CONTACT_EMAIL ?>">
                <span class="lw-footer-tile-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
                <span class="lw-footer-tile-label">Email us</span>
                <span class="lw-footer-tile-value lw-footer-tile-value--sm">connect@<wbr>lifewisetx.com</span>
              </a>
            </li>
            <li>
              <a class="lw-footer-tile lw-footer-tile--primary" href="<?= CONSULTATION ?>">
                <span class="lw-footer-tile-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 10h16"/></svg></span>
                <span class="lw-footer-tile-label">Complimentary consultation</span>
                <span class="lw-footer-tile-value">Book 15 Minutes <span class="lw-footer-tile-arrow" aria-hidden="true">↗</span></span>
              </a>
            </li>
          </ul>
        </div>

        <div class="grid grid-cols-2 gap-x-6 gap-y-12 py-14 sm:gap-x-8 lg:grid-cols-[1fr_1fr_1fr_1.35fr]">
<?php foreach ($footerGroups as $groupTitle => $links): ?>
          <nav aria-label="<?= e($groupTitle) ?>">
            <h2 class="m-0 text-[12px] font-semibold tracking-[0.18em] text-lw-aqua uppercase"><?= e($groupTitle) ?></h2>
            <ul class="m-0 mt-5 grid list-none gap-3 p-0">
<?php foreach ($links as [$href, $label]): $external = str_starts_with($href, 'http'); ?>
              <li><a class="lw-footer-link" href="<?= e($href) ?>"<?= $external ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($label) ?><?= $external ? ' <span aria-hidden="true">↗</span>' : '' ?></a></li>
<?php endforeach; ?>
            </ul>
          </nav>
<?php endforeach; ?>

          <div class="col-span-2 self-start rounded-2xl border border-lw-aqua/20 bg-white/[0.05] p-6 lg:col-span-1" role="note" aria-label="Crisis support">
            <div class="text-[15px] leading-[1.65] text-white/70"><strong class="block text-[16px] text-white">Need support right now?</strong>LifeWise Counseling does not provide crisis or emergency services. For immediate danger, call <a class="font-semibold text-white" href="tel:911">911</a>. For mental health crisis support, call or text <a class="font-semibold text-white" href="tel:988">988</a>.</div>
            <a class="lw-link lw-link--light mt-5" href="https://988lifeline.org/get-help/" target="_blank" rel="noopener noreferrer">988 Lifeline <span aria-hidden="true">↗</span></a>
          </div>
        </div>
      </div>

      <div class="relative border-t border-white/10 bg-[#00173a]">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-3 px-6 py-5 text-[13px] text-white/55 sm:px-10 md:flex-row md:items-center md:justify-between xl:px-16">
          <span>© <?= date('Y') ?> LifeWise Counseling and Wellness, PLLC. All rights reserved.</span>
          <span class="flex flex-wrap items-center gap-x-6 gap-y-2">
            <a class="lw-footer-legal" href="/website-privacy-policy/">Privacy</a>
            <a class="lw-footer-legal" href="/terms-of-use/">Terms of Use</a>
            <button type="button" class="lw-footer-legal lw-footer-cookie" data-cookie-settings>Cookie Settings</button>
            <a class="lw-footer-legal" href="#top">Back to Top ↑</a>
          </span>
        </div>
      </div>
    </footer>
    <script src="/assets/js/site.js?v=<?= $jsVersion ?>" defer></script>
  </body>
</html>
