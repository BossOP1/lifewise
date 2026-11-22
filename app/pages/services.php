<?php
/**
 * Services overview, using the client-supplied page copy. Focus-area photos match
 * the homepage cards and each service page's hero image.
 * @var array $media
 */
$formats = [
    ['Individual Counseling', 'Individual counseling provides an opportunity to explore personal challenges, better understand yourself, and develop practical strategies for navigating life’s complexities. Whether you’re experiencing anxiety, trauma, relationship difficulties, or significant changes, counseling is tailored to your individual needs and goals.'],
    ['Couples Counseling', 'Relationships can be complicated, even when two people care deeply about each other. Couples counseling helps partners understand communication patterns, navigate conflict, address trust concerns, and develop healthier ways of relating.'],
    ['Family Counseling', 'Family relationships influence how we communicate, connect, and respond to challenges. Family counseling helps family members navigate conflict, changing roles, communication difficulties, and relationship dynamics.'],
];
$focusAreas = [
    ['/anxiety-and-depression/', 'Anxiety and Depression', 'home-card-individual', 'Anxiety and depression can affect your thoughts, emotions, relationships, and everyday life. Counseling can help you recognize patterns, better understand your experiences, and develop practical ways to manage symptoms.', 'Learn More'],
    ['/neurodivergence/', 'Neurodivergent and LGBTQIA+ Affirming Care', 'home-card-affirming', 'Affirming counseling that respects your identity, embraces neurodiversity, and supports your individual experiences without judgment.', 'Learn More'],
    ['/trauma/', 'Trauma and PTSD', 'home-card-trauma', 'Trauma can influence how you think, feel, respond to stress, and connect with others. Counseling can help you understand the effects of difficult experiences and develop healthier ways to navigate your present life.', 'Learn More'],
    ['/relationships/', 'Couples and Relationships', 'home-card-relationships', 'Relationships involve more than communication. Explore patterns involving attachment, conflict, boundaries, trust, and emotional connection while developing healthier ways of relating to others.', 'Learn More'],
    ['/stress/', 'Stress and Burnout', 'hero-stress', 'Ongoing stress can affect your physical health, emotional wellbeing, relationships, and daily functioning. Counseling can help you recognize sources of stress, establish boundaries, and develop more sustainable ways of managing responsibilities.', 'Learn More'],
    ['/life-challenges/', 'Life Transitions and Grief', 'hero-life-challenges', 'Changes and losses can challenge your sense of stability, identity, and direction. Whether you’re adjusting to a new chapter or processing a difficult experience, counseling provides an opportunity to explore your emotions and navigate what comes next.', 'Learn More'],
    ['/trauma/#first-responders-and-veterans', 'First Responders and Veterans', 'card-trauma', 'First responders, veterans, military personnel, and their families often face challenges shaped by service, responsibility, trauma exposure, and demanding professional environments. LifeWise provides specialized counseling that recognizes these experiences and their impact on emotional wellbeing, relationships, and family life.', 'Explore First Responder and Veteran Counseling'],
];
partial('hero', [
    'eyebrow' => 'OUR SERVICES', 'title' => 'Not Sure Where', 'accent' => 'to Begin?',
    'description' => 'You don’t have to know exactly which service fits before reaching out. We can help you determine which counselor and type of support may be the best fit for your needs.',
    'compact' => true,
    'actions' => button(CONSULT_LABEL) . '<p class="services-hero-note">Virtual Counseling Throughout Texas | In Person in Select Locations</p>',
]);
?>
<section class="page-section">
  <div class="page-section-heading"><div><p class="eyebrow">SERVICES WE OFFER</p><h2>Counseling That<br /><em>Fits Your Needs</em></h2></div><p>LifeWise offers individual, couples, and family counseling, along with convenient virtual options. Our counselors bring different backgrounds, perspectives, and clinical experience to provide care tailored to your needs.</p></div>
  <div class="services-format-grid">
<?php foreach ($formats as $i => [$formatTitle, $formatText]): ?>
    <article class="services-format-card"><span aria-hidden="true"><?= num($i + 1) ?></span><h3><?= e($formatTitle) ?></h3><p><?= e($formatText) ?></p></article>
<?php endforeach; ?>
  </div>
</section>

<section class="page-section page-section--sage" id="areas-of-focus">
  <div class="page-section-heading"><div><p class="eyebrow">AREAS OF FOCUS</p><h2>Support for What<br /><em>You’re Experiencing</em></h2></div><p>Our counselors work with a variety of concerns and life experiences. Explore our areas of focus to learn more about the support available at LifeWise.</p></div>
  <div class="service-page-grid">
<?php foreach ($focusAreas as $i => [$focusPath, $focusTitle, $mediaKey, $focusText, $focusLink]): $focusImage = $media[$mediaKey]; ?>
    <a class="service-page-card" href="<?= e($focusPath) ?>"><div class="service-page-image"><img src="<?= e($focusImage['src']) ?>" alt="<?= e($focusImage['alt']) ?>" loading="lazy" /><span><?= num($i + 1) ?></span></div><div class="service-page-copy"><h3><?= e($focusTitle) ?><span aria-hidden="true">↗</span></h3><p><?= e($focusText) ?></p><span class="page-text-link"><?= e($focusLink) ?></span></div></a>
<?php endforeach; ?>
  </div>
</section>

<section class="page-section">
  <div class="page-section-heading"><div><p class="eyebrow">PROFESSIONAL AND COMMUNITY PROGRAMS</p><h2>Beyond Individual<br /><em>Counseling</em></h2></div><p>LifeWise also provides professional development and specialized programs that extend beyond traditional counseling services.</p></div>
  <div class="page-two-grid">
    <a class="page-feature" href="/supervision/"><span class="eyebrow">CLINICAL SUPERVISION AND COUNSELOR DEVELOPMENT</span><h3>Supporting the Next Generation of Counselors</h3><p>LifeWise provides clinical supervision and professional development for LPC Associates and graduate counseling interns. Our program emphasizes ethical practice, clinical competence, professional confidence, and preparation for a successful counseling career.</p><span class="page-text-link">Explore Supervision and Development ↗</span></a>
    <a class="page-feature" href="https://steelarmormindset.com/" target="_blank" rel="noopener noreferrer"><span class="eyebrow">STEEL ARMOR MINDSET</span><h3>Resilience Beyond the Counseling Room</h3><p>Steel Armor Mindset provides nonclinical resilience, mental readiness, and personal development programming designed for first responders, veterans, and others navigating demanding environments.</p><span class="page-text-link">Explore Steel Armor Mindset ↗</span></a>
  </div>
</section>

<?php partial('faq-block', ['id' => 'services-faq', 'eyebrow' => 'QUESTIONS ABOUT OUR SERVICES', 'items' => [
    ['What kinds of counseling does LifeWise offer?', 'LifeWise offers individual, couples, and family counseling for concerns including anxiety and depression, trauma and PTSD, neurodivergence, relationships, stress and burnout, life transitions and grief, and LGBTQIA+ affirming support.'],
    ['What if I’m not sure which service fits?', 'You don’t need to know before reaching out. Start with a complimentary 15 minute consultation and we’ll help you explore your options.'],
    ['Do you offer online counseling throughout Texas?', 'Yes. LifeWise offers virtual counseling throughout Texas, with in person appointments available in select locations.'],
    ['Do you work with first responders and veterans?', 'Yes. We provide trauma informed counseling for first responders, veterans, military members, and their families.'],
]]); ?>

<?php partial('closing', [
    'eyebrow' => 'Getting Started', 'title' => 'Finding the Right Fit', 'accent' => 'Matters.',
    'text' => 'Every counselor brings something different to the table. Our complimentary 15 minute video consultation gives you an opportunity to ask questions, explore your options, and find a counselor whose experience and approach align with your needs.',
    'label' => CONSULT_LABEL, 'secondary' => ['/careteam/', 'Get to Know Us'],
]); ?>
