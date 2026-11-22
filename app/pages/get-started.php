<?php
/**
 * /get-started/ — standalone paid-traffic landing page.
 *
 * Renders its own full document (no site navigation or site footer), like the
 * WordPress original. Title, robots, canonical and Open Graph tags, every heading
 * and paragraph, and every image alt text are carried over verbatim from
 * https://lifewisetx.com/get-started/. The original has no meta description, so
 * none is output here.
 */
$cssVersion = @filemtime(dirname(APP_ROOT) . '/public/assets/css/site.css') ?: 1;
$pageTitle = 'Texas Therapists Who Treat You Like a Person, Not a Case History - LifeWise Counseling and Wellness, PLLC';
$canonical = 'https://lifewisetx.com/get-started/';
$img = '/images/get-started/';
$email = 'connect@lifewisetx.com';
$smsHref = 'sms:+18176028520';
$bookHref = '#consultation-call';
$bookingEmbed = 'https://calendar.google.com/calendar/appointments/schedules/AcZssZ3luzZ6IOxJYuHl6LXrU-FjCvSACgG0v-Kg_TGWShIK8ToLB52DXArNdktuy3uyRjf7H9fl_0O4?gv=true';

$highlights = [
    ['people', 'Individual, Couples and Family'],
    ['screen', 'Virtual Across Texas'],
    ['pin', 'In-Person in North Fort Worth & Montgomery'],
    ['shield', 'In-Network Options with Select Plans'],
];

$services = [
    ['Individual Counseling', 'Individual counseling covers anxiety, depression, trauma, grief, stress, identity, women’s health, and life transitions, beginning with assessments. You’ll leave session one with a clear picture of what’s going on and tools to use in between visits.'],
    ['Couples Counseling', 'Couples counseling tackles what actually breaks relationships down: communication, trust, conflict, intimacy, and boundaries. We help you understand your own patterns and build better ones. No blame games.'],
    ['Family Counseling', 'Family counseling addresses the daily strain that appears among family relationships: recurring conflict, breakdowns in communication, or a big transition that requires patience during an adjustment. We work on the patterns underneath it, while developing healthy boundaries.'],
    ['Empathetic & Affirming Care', 'You shouldn’t have to explain yourself before you get to heal. We offer trauma-informed care for first responders, military and veterans, and neurodivergent clients, and affirming care for LGBTQIA+ clients.'],
];

$partners = [
    ['partner-blue-chip.png', 'Blue Chip'],
    ['partner-copline.png', 'COPLINE'],
    ['partner-peer-connect.png', 'Peer Connect'],
    ['partner-dfw-first-responder.png', 'DFW First Responder Support Network'],
    ['partner-blue-rose-project.png', 'The Blue Rose Project'],
];

$clinicians = [
    [
        'name' => 'Stacy Hixon, MA, LPC-S, CCTP, FRTP',
        'photo' => 'stacy-hixon.jpg', 'w' => 640, 'h' => 640,
        'alt' => 'Stacy Hixon, MA, LPC-S, CCTP, FRTP | LifeWise Counseling',
        'status' => 'LIMITED AVAILABILITY', 'limited' => true,
        'bio' => 'Owner and clinical director of LifeWise Counseling, Stacy works with adults across Texas, often first responders, veterans, and LGBTQIA+ clients working through trauma, stress, and relationships. Every client starts with real assessments, so each session provides a clear picture of what’s going on and something concrete to work on. Her approach is grounded in CBT and delivered without the clinical distance: plain talk, humor-infused, and a client list that runs from bank presidents to DoorDash drivers. Stacy is available for both virtual and in-person sessions.',
        'insurance' => 'Participating plans may include Aetna, Aetna Medicare Advantage, Anthem EAP (Standard & Expanded), Ascension Smart Health, Blue Cross/Blue Shield (MA & TX), Carelon, Cigna, Curative, Devoted Health Medicare Advantage, Horizon Blue Cross/Blue Shield (NJ), Humana Medicare Advantage, Optum (Oscar & Oxford / United Health Care), Providence Health Plan (Medicare Advantage), TRICARE, and TriWest.',
        'fees' => 'Sessions are $165 individual and $185 for couples or family.',
    ],
    [
        'name' => 'Martha Sharpe, MA, LPC Associate – Supervised by Stacy Hixon, LPC-S',
        'photo' => 'martha-sharpe.jpg', 'w' => 512, 'h' => 640,
        'alt' => 'Martha Sharpe, MA, LPC Associate - Supervised by Stacy Hixon, LPC-S | LifeWise Counseling',
        'status' => 'ACCEPTING NEW CLIENTS', 'limited' => false,
        'bio' => 'Martha is a Montgomery-based LPC Associate who works with teens through adults, including couples. She cultivates a zen and calming environment for her clients, paired with a warm, relationship-focused style. Martha is available for virtual and some in-person session work.',
        'insurance' => 'Participating plans may include Aetna, BC/BS of Texas, and Cigna through available credentialing pathways.',
        'fees' => 'Sessions are $135 individual and $155 for couples or family.',
    ],
    [
        'name' => 'Caity Boyd, Graduate Counseling Intern – Supervised by Stacy Hixon, LPC-S',
        'photo' => 'caity-boyd.jpg', 'w' => 640, 'h' => 640,
        'alt' => 'Caity Boyd, Graduate Counseling Intern - Supervised by Stacy Hixon, LPC-S | LifeWise Counseling',
        'status' => 'ACCEPTING NEW CLIENTS', 'limited' => false,
        'bio' => 'Caity is completing her counseling internship at LifeWise Counseling, working with trauma-focused teens and adults. She leans into open-ended, curious questions and hands-on tools, including worksheets and exercises, to help clients get concrete about what they’re working through. Caity is available for virtual sessions only.',
        'insurance' => 'Private pay only. Insurance billing is not available for intern services.',
        'fees' => 'Sessions are $70 individual and $85 for couples or family.',
    ],
];

$faqs = [
    ['How much does therapy cost?', 'Private-pay rates run $70–85 for sessions with our counseling intern, $135–155 with our LPC Associate, and $165–185 with our clinical director, depending on whether your sessions are geared for individual or couples/family therapy. Coverage, eligibility, network status, copays, deductibles, coinsurance, and contracted rates are determined by the insurance company. We recommend contacting your insurance company directly to verify benefits and financial responsibility before beginning services.'],
    ['What typically happens during a therapy session?', 'Your first session begins with an assessment, so you and your therapist have a clear picture of what’s going on. From there, most sessions involve talking through what’s happening in your life with real tools you can use right away. It’s perfectly normal to feel nervous during your first call!'],
    ['Do you accept insurance?', 'Yes! Coverage depends on which clinician you see. Stacy Hixon, LPC-S, may be in-network for BCBS Texas, Aetna, Cigna, United/Optum/Oxford, and TRICARE/TriWest. Martha Sharpe, LPC Associate, may be in-network for BCBS Texas, Aetna, and Cigna. Sessions with our counseling intern are private pay only. Always be sure to check with your insurance provider to confirm in-network status for any provider.'],
    ['Are your therapy sessions virtual or in-person?', 'Sessions are available virtually across Texas. A limited number of in-person sessions are also available at our North Fort Worth and Montgomery office location.'],
];

$socials = [
    ['Instagram', 'https://www.instagram.com/lifewise.counseling/'],
    ['Facebook', 'https://www.facebook.com/profile.php?id=61584168267011'],
    ['TikTok', 'https://www.tiktok.com/@lifewisecounselingtx?_r=1&_t=ZP-99ITP85AI4U'],
    ['YouTube', 'https://www.youtube.com/@lifewisetx'],
];

$hours = [
    ['Monday', '12–7 PM CT'], ['Tuesday', '12–7 PM CT'], ['Wednesday', '12–7 PM CT'], ['Thursday', '12–7 PM CT'],
    ['Friday', 'Closed'], ['Saturday', 'Closed'], ['Sunday', 'Closed'],
];

$icons = [
    'people' => '<path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20"/><circle cx="10" cy="8" r="3.5"/><path d="M20 20v-1.5a3.5 3.5 0 0 0-2.5-3.35M15.5 4.65a3.5 3.5 0 0 1 0 6.7"/>',
    'screen' => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/>',
    'pin' => '<path d="M12 21s-7-6.1-7-11.5a7 7 0 0 1 14 0C19 14.9 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
    'shield' => '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.4 7.5 9.5 4.3-1.1 7.5-4.9 7.5-9.5V6L12 3Z"/><path d="m9 12 2 2 4-4"/>',
    'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'chat' => '<path d="M4 5h16v11H9l-5 4V5Z"/>',
    'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
];
$icon = fn (string $name, string $class = 'gs-icon') => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[$name] . '</svg>';

$faqSchema = [
    '@context' => 'https://schema.org', '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs),
];
?><!doctype html>
<html lang="en-US" data-theme="light">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#001e4b" />
    <meta name="color-scheme" content="light" />
    <title><?= e($pageTitle) ?></title>
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
    <link rel="canonical" href="<?= e($canonical) ?>" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="<?= e($pageTitle) ?>" />
    <meta property="og:url" content="<?= e($canonical) ?>" />
    <meta property="og:site_name" content="LifeWise Counseling and Wellness, PLLC" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="preload" as="image" href="<?= $img ?>team-hero.jpg" />
    <link rel="stylesheet" href="/assets/css/site.css?v=<?= $cssVersion ?>" />
    <script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
  </head>
  <body class="gs-body" id="top">
    <a class="skip-link" href="#gs-main">Skip to content</a>

    <div class="gs-ribbon">
      <p><span class="gs-pulse" aria-hidden="true"></span>NOW ACCEPTING NEW CLIENTS · FREE 15-MIN CONSULTATION</p>
    </div>

    <header class="gs-header">
      <div class="gs-wrap gs-header-inner">
        <a class="gs-logo" href="/"><img src="/images/lifewise-logo.png" alt="LifeWise Counseling and Wellness, PLLC" width="1200" height="178" /></a>
        <div class="gs-header-actions">
          <a class="gs-header-text" href="<?= $smsHref ?>"><?= $icon('chat') ?><span>Questions? Text (817) 602-8520</span></a>
          <a class="gs-btn gs-btn--sm" href="<?= $bookHref ?>">BOOK A FREE CONSULTATION</a>
        </div>
      </div>
    </header>

    <main id="gs-main" tabindex="-1">

      <section class="gs-hero" aria-labelledby="gs-hero-title">
        <div class="gs-wrap gs-hero-copy">
          <h1 id="gs-hero-title">Texas Therapists Who Treat You Like a Person, <em>Not a Case History</em></h1>
          <p class="gs-lede">At LifeWise Counseling we offer trauma-informed counseling for adults, couples, and teens across Texas, including first responders, veterans, and LGBTQIA+ clients who are tired of constantly explaining themselves before they can begin to heal. Every client starts with real assessments, so you’ll leave your first session knowing what’s going on and with one thing you can work on that week.</p>
          <div class="gs-hero-actions">
            <a class="gs-btn" href="<?= $bookHref ?>">Book a free 15-minute CONSULTATION<?= $icon('arrow', 'gs-btn-arrow') ?></a>
            <p class="gs-hero-note"><a href="<?= $smsHref ?>"><strong>Prefer to text? (817) 602-8520.</strong></a> No cost, no commitment.</p>
          </div>
        </div>
        <div class="gs-hero-media">
          <img src="<?= $img ?>team-hero.jpg" alt="Team at LifeWise Counseling" width="1600" height="640" fetchpriority="high" />
        </div>
        <div class="gs-wrap">
          <ul class="gs-highlights">
<?php foreach ($highlights as [$iconName, $label]): ?>
            <li><?= $icon($iconName) ?><span><?= e($label) ?></span></li>
<?php endforeach; ?>
          </ul>
        </div>
      </section>

      <section class="gs-section gs-promise" aria-labelledby="gs-promise-title">
        <div class="gs-wrap gs-promise-grid">
          <div class="gs-promise-intro">
            <p class="gs-eyebrow">How we work</p>
            <h2 id="gs-promise-title">A promise we keep <em>to our clients.</em></h2>
            <p>Every client starts with real assessments, and every session gives you something practical to take home.</p>
          </div>
          <div class="gs-services">
<?php foreach ($services as $i => [$serviceTitle, $serviceText]): ?>
            <article class="gs-service">
              <span class="gs-service-num" aria-hidden="true"><?= num($i + 1) ?></span>
              <h3><?= e($serviceTitle) ?></h3>
              <p><?= e($serviceText) ?></p>
            </article>
<?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="gs-partners" aria-labelledby="gs-partners-title">
        <div class="gs-wrap">
          <h2 id="gs-partners-title">Proud partner of</h2>
          <ul>
<?php foreach ($partners as [$file, $alt]): ?>
            <li><img src="<?= $img . $file ?>" alt="<?= e($alt) ?>" width="360" height="160" loading="lazy" /></li>
<?php endforeach; ?>
          </ul>
        </div>
      </section>

      <section class="gs-section gs-team" aria-labelledby="gs-team-title">
        <div class="gs-wrap">
          <div class="gs-section-head">
            <p class="gs-eyebrow">Your care team</p>
            <h2 id="gs-team-title">Who we are.</h2>
          </div>
          <div class="gs-clinicians">
<?php foreach ($clinicians as $c): ?>
            <article class="gs-clinician">
              <div class="gs-clinician-photo">
                <img src="<?= $img . $c['photo'] ?>" alt="<?= e($c['alt']) ?>" width="<?= $c['w'] ?>" height="<?= $c['h'] ?>" loading="lazy" />
              </div>
              <div class="gs-clinician-body">
                <p class="gs-status<?= $c['limited'] ? ' gs-status--limited' : '' ?>"><span aria-hidden="true"></span><?= e($c['status']) ?></p>
                <h3><?= e($c['name']) ?></h3>
                <p class="gs-clinician-bio"><?= e($c['bio']) ?></p>
                <div class="gs-clinician-meta">
                  <div>
                    <p class="gs-meta-label">ACCEPTED INSURANCE</p>
                    <p><?= e($c['insurance']) ?></p>
                  </div>
                  <p class="gs-fees"><?= e($c['fees']) ?></p>
                </div>
              </div>
            </article>
<?php endforeach; ?>
          </div>
          <div class="gs-center">
            <a class="gs-btn" href="<?= $bookHref ?>">Book a free 15-minute CONSULTATION<?= $icon('arrow', 'gs-btn-arrow') ?></a>
          </div>
        </div>
      </section>

      <section class="gs-section gs-faq" aria-labelledby="gs-faq-title">
        <div class="gs-wrap gs-faq-grid">
          <div>
            <p class="gs-eyebrow">Good to know</p>
            <h2 id="gs-faq-title">FAQs</h2>
          </div>
          <div class="gs-faq-list">
<?php foreach ($faqs as $i => [$question, $answer]): ?>
            <details<?= $i === 0 ? ' open' : '' ?>>
              <summary><h3><?= e($question) ?></h3><span class="gs-faq-toggle" aria-hidden="true"></span></summary>
              <p><?= e($answer) ?></p>
            </details>
<?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="gs-book" id="consultation-call" aria-labelledby="gs-book-title">
        <div class="gs-wrap gs-book-grid">
          <div class="gs-book-copy">
            <h2 id="gs-book-title">Let’s get started. <em>Book a Free 15-Minute Video Consultation.</em></h2>
            <p>Schedule a video consultation with Clinical Director, Stacy Hixon to match you with the right clinician on our team.</p>
            <p>This video consultation is no-commitment and doesn’t constitute a therapeutic relationship. <strong>For your privacy, please don’t include health details in forms, texts or emails.</strong></p>
            <p class="gs-book-question"><strong>Have a question before you book?</strong> Text <a href="<?= $smsHref ?>">(817) 602-8520</a> or email <a href="mailto:<?= $email ?>"><?= $email ?></a>.</p>
          </div>
          <div class="gs-book-frame">
            <iframe src="<?= e($bookingEmbed) ?>" title="Book a Free 15-Minute Video Consultation" width="100%" height="640" loading="lazy"></iframe>
          </div>
        </div>
      </section>

    </main>

    <footer class="gs-footer">
      <div class="gs-wrap gs-footer-grid">
        <div class="gs-footer-about">
          <img src="/images/lifewise-logo-light.png" alt="LifeWise Counseling and Wellness, PLLC" width="1200" height="178" loading="lazy" />
          <h3>About LifeWise Counseling and Wellness, PLLC</h3>
          <p>LifeWise Counseling and Wellness, PLLC is a Texas-based group practice offering therapy for adults, couples, and teens across the state. Our sessions are mostly virtual, with limited in-person sessions available in the North Fort Worth and Montgomery area. We start with real assessments, so you leave knowing what’s going on and how to address it in real time. We work with trauma, first responders, veterans, and LGBTQIA+ clients who are tired of explaining themselves before they get to the real work.</p>
        </div>
        <div>
          <p class="gs-footer-label">Contact Us</p>
          <ul class="gs-footer-list">
            <li><a href="<?= $smsHref ?>"><?= $icon('chat') ?>Text: 1 (817) 602-8520</a></li>
            <li><a href="mailto:<?= $email ?>"><?= $icon('mail') ?>Email: <?= $email ?></a></li>
          </ul>
          <p class="gs-footer-small">Serving the State of Texas.</p>
          <ul class="gs-socials">
<?php foreach ($socials as [$network, $url]): ?>
            <li><a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($network) ?></a></li>
<?php endforeach; ?>
          </ul>
        </div>
        <div>
          <p class="gs-footer-label">Business Hours:</p>
          <ul class="gs-hours">
<?php foreach ($hours as [$day, $time]): ?>
            <li><span><?= e($day) ?></span><span<?= $time === 'Closed' ? ' class="gs-closed"' : '' ?>><?= e($time) ?></span></li>
<?php endforeach; ?>
          </ul>
        </div>
      </div>
      <div class="gs-footer-base">
        <div class="gs-wrap">
          <span>© <?= date('Y') ?> LifeWise Counseling and Wellness, PLLC. All rights reserved.</span>
          <span class="gs-crisis">Not an emergency service. In a crisis, call or text <a href="tel:988">988</a> or call <a href="tel:911">911</a>.</span>
        </div>
      </div>
    </footer>

    <nav class="gs-mobile-bar" aria-label="Quick contact">
      <a class="gs-mobile-text" href="<?= $smsHref ?>"><?= $icon('chat') ?><span>Text us</span></a>
      <a class="gs-btn" href="<?= $bookHref ?>">BOOK A FREE CONSULTATION</a>
    </nav>
  </body>
</html>
