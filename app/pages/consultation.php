<?php
/** @var array $media */
$steps = [
    ['01', 'What Brings You Here?', 'Share what’s bringing you to counseling, what you’re hoping to accomplish, and what matters to you in a counselor.'],
    ['02', 'Ask Questions', 'We’ll discuss counseling approaches, availability, insurance, fees, and anything else you’d like to know.'],
    ['03', 'Explore Your Options', 'Together, we’ll identify a counselor whose experience, approach, and availability align with your needs.'],
];
partial('hero', [
    'eyebrow' => 'COMPLIMENTARY CONSULTATION', 'title' => 'Start with', 'accent' => 'a conversation.',
    'description' => 'Finding the right counselor matters. Let’s talk about what you’re looking for, answer your questions, and explore which LifeWise counselor may be the best fit for you.',
    'image' => $media['consultation-adults']['src'], 'imageAlt' => $media['consultation-adults']['alt'],
    'actions' => button('Book a Complimentary 15-Minute Consultation', BOOKING_URL, external: true) . '<span class="consultation-note">15 minutes · Complimentary · With Stacy Hixon</span>',
]);
?>
<section class="page-section">
  <div class="page-section-heading"><div><p class="eyebrow">A FIRST STEP</p><h2>You don’t need to have<br /><em>it all figured out.</em></h2></div><p>Starting counseling can bring up a lot of questions. During your consultation, you’ll meet with Stacy Hixon, our Clinical Director, to talk about what you’re looking for, explore your options, and find a counselor who feels like the right fit.</p></div>
  <div class="consultation-steps">
<?php foreach ($steps as [$stepNum, $stepTitle, $stepText]): ?>
    <article><span><?= e($stepNum) ?></span><h3><?= e($stepTitle) ?></h3><p><?= e($stepText) ?></p></article>
<?php endforeach; ?>
  </div>
  <div class="consultation-detail">
    <div>
      <h3>Before We Connect</h3>
      <p>A little preparation can help us make the most of our 15 minutes together. Consider what brings you to counseling, what you’d like to accomplish, and what matters most to you in a counselor.</p>
      <p>It may also help to think about previous counseling experiences, whether you prefer virtual or in person sessions, your availability, and whether you’ll be using insurance or paying privately.</p>
      <p>You don’t need to prepare written answers or have everything figured out. These are simply starting points for our conversation.</p>
      <h3>A Few Important Details</h3>
      <p>Your complimentary consultation is an opportunity to ask questions and explore counseling options. It is not a therapy session and does not establish a therapeutic relationship.</p>
      <p><strong>Cancellation Policy:</strong> Please provide at least 24 hours’ notice if you need to cancel or reschedule.</p>
    </div>
    <div class="consultation-contact">
      <p class="eyebrow">HAVE A QUESTION BEFORE SCHEDULING?</p>
      <p>We’re happy to help.</p>
      <a href="mailto:<?= CONTACT_EMAIL ?>">Email: <?= CONTACT_EMAIL ?></a>
      <a href="<?= TEXT_HREF ?>">Text: <?= PHONE_DISPLAY ?></a>
      <p>To protect your privacy, please limit initial messages to general inquiries and scheduling information rather than personal or clinical details.</p>
      <?= button(CONSULT_LABEL, BOOKING_URL, external: true) ?>
    </div>
  </div>
</section>
