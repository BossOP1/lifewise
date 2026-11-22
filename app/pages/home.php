<?php
/** @var array $media */
/** @var array $areas */
/** @var array $providers */
/** @var array $homeReflections */
$homeTeam = array_values(array_filter($providers, fn ($p) => !empty($p['home'])));
?>
<main id="home" tabindex="-1">
  <section class="lw-hero relative isolate flex min-h-[700px] items-start overflow-hidden sm:min-h-[720px] lg:min-h-[clamp(720px,100svh,960px)] lg:items-center" aria-labelledby="hero-title">
    <div class="absolute inset-0 -z-20" aria-hidden="true">
      <img class="size-full object-cover object-[center_70%]" src="<?= e($media['home-bluebonnets']['src']) ?>" alt="" width="2400" height="1600" fetchpriority="high" />
    </div>
    <div class="lw-hero-wash absolute inset-0 -z-10" aria-hidden="true"></div>

    <div class="mx-auto w-full max-w-[1280px] px-6 pt-12 pb-16 sm:px-10 lg:py-20 xl:px-16">
      <div class="lw-hero-copy relative max-w-[720px]">

        <h1 id="hero-title" class="m-0 font-royal text-[clamp(42px,4.9vw,68px)] font-medium leading-[1.06] tracking-[-0.025em] text-lw-navy">
          Life Is Complicated. <em class="block font-normal text-lw-teal">Counseling Doesn&apos;t Have to Be.</em>
        </h1>

        <p class="m-0 mt-7 max-w-[32rem] text-[19px] leading-[1.65] text-lw-slate sm:text-[20px]">
          Real conversations, clinical training, and individualized counseling for adults, couples, and families.
        </p>

        <div class="mt-9 flex flex-wrap items-center gap-x-6 gap-y-4">
          <a class="lw-hero-cta group inline-flex items-center gap-3 rounded-full bg-lw-navy py-2 pr-2 pl-6 text-[15px] font-semibold text-white no-underline shadow-[0_14px_30px_-12px_rgba(0,30,75,0.55)] transition hover:bg-lw-teal" href="<?= CONSULTATION ?>">
            <span class="sm:hidden">Book a Consultation</span><span class="hidden sm:inline">Book a Complimentary 15-Minute Consultation</span>
            <span class="grid size-10 place-items-center rounded-full bg-lw-aqua text-lw-navy transition group-hover:translate-x-0.5" aria-hidden="true">↗</span>
          </a>
          <a class="inline-flex items-center gap-2 rounded-full border border-white/70 bg-white/80 px-5 py-3.5 text-[15px] font-semibold text-lw-navy no-underline shadow-[0_10px_24px_-16px_rgba(0,30,75,0.5)] backdrop-blur-md transition hover:bg-white hover:text-lw-teal" href="/careteam/">Meet Our Team <span aria-hidden="true">→</span></a>
        </div>

      </div>
    </div>
  </section>

  <section class="support" id="support">
    <?php partial('divider'); ?>
    <div class="section-head">
      <div>
        <p class="eyebrow">COUNSELING FOR REAL LIFE</p>
        <h2>Whatever Life Brings, <em>There&apos;s More Than One Way Forward.</em></h2>
      </div>
      <p>From anxiety and trauma to relationships, ADHD, and life&apos;s unexpected challenges, our counselors draw from different clinical approaches to help you better understand yourself, navigate difficulties, and make meaningful changes.</p>
    </div>
    <div class="area-grid">
<?php foreach ($areas as $area): $areaImage = $media[$area['media']]; ?>
      <a class="area-card area-card-link" href="<?= e($area['href']) ?>">
        <div class="area-card-thumb">
          <img src="<?= e($areaImage['src']) ?>" alt="<?= e($areaImage['alt']) ?>" loading="lazy" />
          <span class="area-badge"><?= e($area['badge']) ?></span>
        </div>
        <div class="area-card-body">
          <div class="area-card-header">
            <span class="area-card-num"><?= e($area['num']) ?></span>
            <span class="area-card-arrow">↗</span>
          </div>
          <h3><?= e($area['title']) ?></h3>
          <p><?= e($area['desc']) ?></p>
          <div class="area-card-tags">
<?php foreach ($area['tags'] as $tagLabel): ?>
            <span class="area-tag-pill"><?= e($tagLabel) ?></span>
<?php endforeach; ?>
          </div>
        </div>
      </a>
<?php endforeach; ?>
    </div>
    <div class="population-row">
      <p class="eyebrow">DIFFERENT EXPERIENCES, INDIVIDUALIZED CARE</p>
      <p>First Responders <i></i> Veterans <i></i> LGBTQIA+ Individuals <i></i> Neurodivergent Adults</p>
    </div>
  </section>

  <section class="recognition">
    <span class="recognition-star">✳</span>
    <p>Clinical Knowledge, Genuine Connection. <a href="/2026/04/09/featured-in-the-dallas-voyager/">Read our feature in Dallas Voyager <b>↗</b></a></p>
  </section>

  <section class="team-section" id="team">
    <?php partial('divider'); ?>
    <div class="team-heading">
      <div>
        <p class="eyebrow">THE PEOPLE BEHIND YOUR CARE</p>
        <h2>Different strengths with <em>one shared purpose.</em></h2>
      </div>
      <div>
        <p>LifeWise brings together counselors, developing clinicians, and dedicated support staff who share a commitment to thoughtful, individualized care. Each person contributes something different, creating a collaborative environment focused on the people we work with.</p>
        <a class="under-link" href="/careteam/">Meet Our Team <span>↗</span></a>
      </div>
    </div>
    <div class="team-grid">
<?php foreach ($homeTeam as $i => $person): ?>
      <a class="team-person" href="<?= e($person['path']) ?>">
        <div class="team-photo team-photo-<?= $i + 1 ?>">
          <img src="<?= e($person['image']) ?>" alt="<?= e($person['shortName'] ?? $person['name']) ?>" loading="lazy" />
        </div>
        <div class="team-person-copy">
          <div>
            <h3><?= e($person['shortName'] ?? $person['name']) ?></h3>
            <p><?= e($person['homeRole']) ?></p>
<?php if (!empty($person['supervised'])): ?>
            <p class="team-person-supervision">Supervised by Stacy Hixon, LPC-S</p>
<?php endif; ?>
            <p class="team-person-bio"><?= e($person['note']) ?></p>
          </div>
          <span aria-hidden="true">↗</span>
        </div>
      </a>
<?php endforeach; ?>
    </div>
  </section>

  <section class="intro" id="approach">
    <?php partial('divider'); ?>
    <div class="intro-visual">
      <div class="intro-tag">COUNSELING FOR REAL LIFE.</div>
      <figure class="intro-nature-frame">
        <img src="/images/home-room-chairs.jpg" alt="A calm counseling room with two armchairs, soft lamps, and a colorful rug" width="1122" height="1402" loading="lazy" decoding="async" />
      </figure>
    </div>
    <div>
      <p class="eyebrow">LET&apos;S FIGURE IT OUT TOGETHER</p>
      <h2>Life is complicated. <em>Counseling doesn&apos;t have to be.</em></h2>
      <p class="intro-copy">Life gets complicated, and sometimes a different perspective makes all the difference. Whether you&apos;re facing a specific challenge, navigating a difficult relationship, or simply trying to make sense of what&apos;s happening in your life, we&apos;ll work together to understand what matters and find practical ways to move forward.</p>

      <div class="intro-media-grid intro-media-grid--single">
        <div class="intro-media-card">
          <div class="intro-media-frame">
            <img src="/images/home-room-living.jpg" alt="A bright, welcoming sitting room with a teal sofa and armchairs" width="1086" height="1448" loading="lazy" />
          </div>
          <div class="intro-media-label">
            <strong>Counseling as Individual as You Are</strong>
            <span>Different People. Different Needs. Different Approaches.</span>
          </div>
        </div>
      </div>

      <a class="under-link" href="<?= CONSULTATION ?>">Start with a Conversation <span>↗</span></a>
    </div>
  </section>

  <section class="philosophy-section">
    <div class="philosophy-glow" aria-hidden="true"></div>
    <div class="philosophy-inner">
      <span class="philosophy-symbol philosophy-symbol--arch" aria-hidden="true">
        <svg viewBox="0 0 64 48" fill="none" focusable="false"><path d="M8 44V22a14 14 0 0 1 28 0v22Z" fill="#0b5f73" fill-opacity=".85"/><path d="M22 46V28a16 16 0 0 1 32 0v18Z" fill="#7fdcdc" fill-opacity=".9"/><path d="M22 44V28a14.1 14.1 0 0 1 14-14v30Z" fill="#0b8a8f" fill-opacity=".9"/></svg>
      </span>
      <blockquote class="philosophy-quote">
        Understanding yourself isn&apos;t about finding what&apos;s wrong. It&apos;s about discovering what works, what doesn&apos;t, and what can change.
      </blockquote>
      <div class="philosophy-meta">
        <span class="philosophy-gold-line"></span>
        <p class="philosophy-caption">LIFEWISE COUNSELING AND WELLNESS</p>
      </div>
    </div>
  </section>

  <section class="reflections-section" id="reflections">
    <?php partial('divider'); ?>
    <div class="section-head">
      <div>
        <p class="eyebrow">BETWEEN SESSIONS</p>
        <h2>There&apos;s Always More <em>to the Story.</em></h2>
      </div>
      <p>Exploring the psychology behind everyday experiences, relationships, emotions, and behavior, with practical insights you can actually use.</p>
    </div>
    <div class="reflections-grid">
<?php foreach ($homeReflections as $ref): ?>
      <article class="reflection-card">
        <div class="reflection-media">
          <img src="<?= e($ref['image']) ?>" alt="<?= e($ref['title']) ?>" loading="lazy" />
          <span class="reflection-pill"><?= e($ref['category']) ?></span>
        </div>
        <div class="reflection-body">
          <div class="reflection-meta-top">
            <time><?= e($ref['date']) ?></time>
            <span class="reflection-read-time"><?= e($ref['readTime']) ?></span>
          </div>
          <h3><?= e($ref['title']) ?></h3>
          <p><?= e($ref['desc']) ?></p>
          <div class="reflection-footer">
            <span class="reflection-author"><?= e($ref['author']) ?></span>
            <a class="reflection-link" href="<?= e($ref['href']) ?>">Read More <span>↗</span></a>
          </div>
        </div>
      </article>
<?php endforeach; ?>
    </div>
  </section>

  <section class="coverage" id="coverage">
    <div>
      <p class="eyebrow">INSURANCE AND PAYMENT OPTIONS</p>
      <h2>Know your options <em>before you begin.</em></h2>
      <p>Insurance participation and private pay rates vary by clinician. Review the details, then reach out if you would like help checking your benefits.</p>
      <a class="under-link" href="/pricing/">Insurance &amp; Pricing <span>↗</span></a>
    </div>
    <div class="coverage-card">
      <small>INSURANCE AND PAYMENTS</small>
      <h3>What you need to know.</h3>
      <ul>
        <li><strong>Insurance Coverage:</strong> Accepted plans vary by counselor.</li>
        <li><strong>Private Pay:</strong> Rates vary by clinician qualifications and experience.</li>
        <li><strong>Payment Options:</strong> Insurance and private pay are available.</li>
        <li><strong>Good Faith Estimates:</strong> Available for uninsured and self pay clients.</li>
      </ul>
    </div>
    <?php partial('divider'); ?>
  </section>

  <?php partial('faq-block', ['items' => [
      ['Do you offer online counseling throughout Texas?', 'Yes. LifeWise offers virtual counseling throughout Texas, with in person appointments available in select locations.'],
      ['Do you accept insurance?', 'Yes. Insurance participation varies by counselor. Visit our Insurance & Pricing page for details about accepted plans and private pay rates.'],
      ['How do I choose the right counselor?', 'Start with a complimentary 15 minute consultation. We’ll discuss what you’re looking for and help you explore your options.'],
      ['What’s the difference between an LPC, LPC Associate, and graduate counseling intern?', 'Our clinicians have different levels of training, licensure, and experience. LPC Associates and graduate interns work under clinical supervision.'],
      ['What can I expect during my first counseling session?', 'Your first session is an opportunity to discuss your concerns, ask questions, and begin identifying what you’d like to work toward.'],
  ]]); ?>

  <section class="lw-connect" aria-label="Professional collaborations and immediate support">
    <div class="mx-auto grid w-full max-w-[1280px] gap-12 px-5 py-16 sm:px-10 lg:grid-cols-2 lg:gap-0 lg:py-24 xl:px-16">
      <div class="lw-connect-pro lg:mr-16">
        <span class="text-[12px] font-bold tracking-[0.16em] text-lw-aqua">PROFESSIONAL COLLABORATIONS</span>
        <h2 class="m-0 mt-4 font-royal type-sub text-white">Connecting Professionals. <em class="font-normal text-lw-aqua">Developing Counselors.</em></h2>
        <span class="mt-5 block max-w-[500px] text-[16px] leading-[1.75] text-white/80">Interested in collaborating with LifeWise? We welcome professional referrals, explore opportunities for collaboration, and provide clinical supervision and professional development for emerging counselors.</span>
        <div class="mt-8 flex flex-wrap gap-x-8 gap-y-3">
          <a class="lw-connect-link lw-connect-link--light" href="/supervision/">LPC Supervision <span aria-hidden="true">↗</span></a>
          <a class="lw-connect-link lw-connect-link--light" href="/lifewise-career-development-program-2/">Career Development <span aria-hidden="true">↗</span></a>
        </div>
      </div>

      <div class="lw-connect-crisis lg:pl-16" aria-labelledby="crisis-title">
        <span class="text-[12px] font-bold tracking-[0.16em] text-lw-teal">NEED SUPPORT RIGHT NOW?</span>
        <h2 id="crisis-title" class="m-0 mt-4 font-royal type-sub text-lw-navy">Immediate Support When You Need It.</h2>
        <p class="m-0 mt-4 max-w-[520px] text-[16px] leading-[1.7] text-lw-slate">LifeWise is not an emergency or crisis response service. If you or someone you know is experiencing a mental health crisis, immediate support is available through the resources below.</p>
        <div class="mt-7">
          <a class="lw-crisis-row" href="tel:911"><b>911</b><span>For immediate danger or medical emergencies.</span><i aria-hidden="true">↗</i></a>
          <a class="lw-crisis-row" href="tel:988"><b>988</b><span>Call or text for confidential crisis support.</span><i aria-hidden="true">↗</i></a>
          <a class="lw-crisis-row" href="https://988lifeline.org/get-help/" target="_blank" rel="noreferrer"><b class="lw-crisis-chat">Chat</b><span>988 Online Chat: Access crisis support through the 988 Lifeline website.</span><i aria-hidden="true">↗</i></a>
        </div>
      </div>
    </div>
    <?php partial('divider'); ?>
  </section>

  <?php partial('closing', [
      'eyebrow' => 'Your Next Step',
      'title' => 'Let’s Start',
      'accent' => 'with a Conversation.',
      'text' => 'Schedule a complimentary 15 minute consultation to discuss what you’re looking for, explore your counseling options, and determine your next steps.',
  ]); ?>
</main>
