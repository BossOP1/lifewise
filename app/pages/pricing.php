<?php /** @var array $rates @var array $insurers */ ?>
<?php partial('hero', [
    'eyebrow' => 'INSURANCE & PRICING', 'title' => 'Clear from', 'accent' => 'the beginning.',
    'description' => 'Counseling fees vary by provider, and insurance participation depends on your clinician and specific plan. Here’s what you need to know about costs and coverage before getting started.',
    'compact' => true, 'actions' => button(CONSULT_LABEL),
]); ?>
<section class="page-section page-section--sage" id="insurance">
  <div class="page-section-heading"><div><p class="eyebrow">INSURANCE PARTICIPATION</p><h2>Understand<br /><em>your coverage.</em></h2></div><p>Individual counselors accept varying insurance plans. Before scheduling, we recommend confirming your provider’s network status, eligibility, copays, deductibles, and other potential out of pocket costs directly with your insurance company.</p></div>
  <div class="page-two-grid">
    <article class="insurance-page-card">
      <h3>Licensed Professional Counselor</h3>
      <ul class="insurer-tiles"><?php foreach ($insurers as $insurer): ?><li><?= e($insurer) ?></li><?php endforeach; ?></ul>
      <a class="page-text-link" href="/careteam/#lpc">View Available Providers ↗</a>
    </article>
    <article class="insurance-page-card">
      <h3>LPC Associate</h3>
      <ul class="insurer-tiles"><li>Aetna</li><li>Blue Cross Blue Shield of Texas</li><li>Cigna</li></ul>
      <p>Insurance participation does not guarantee coverage. Benefits and financial responsibility depend on your specific plan, provider, and eligibility.</p>
      <a class="page-text-link" href="/careteam/#associate">View Available Providers ↗</a>
      <div class="estimate-note"><p class="eyebrow">PLANNING AHEAD</p><h4>Good Faith Estimates</h4><p>If you’re uninsured or choosing to pay privately, you have the right to receive a Good Faith Estimate of your expected counseling costs.</p><p>Estimates are provided as required by law and are also available upon request before scheduling.</p><a href="/good-faith-estimate/">Learn About Good Faith Estimates ↗</a></div>
    </article>
  </div>
</section>
<section class="page-section">
  <div class="page-section-heading"><div><p class="eyebrow">STANDARD PRIVATE PAY</p><h2>Counseling Options<br /><em>and Fees</em></h2></div><div><p>Our counselors bring different levels of education, training, and clinical experience. All provide professional counseling services appropriate to their qualifications, with supervision provided where required.</p><p>Fees are listed per session.</p></div></div>
  <div class="pricing-grid">
<?php foreach ($rates as $rate): ?>
    <article class="pricing-page-card">
      <p class="eyebrow"><?= e($rate['label']) ?></p>
      <h3><?= e($rate['title']) ?></h3>
      <p><?= e($rate['subtitle']) ?></p>
      <div class="rate-row"><span>Individual counseling</span><strong>$<?= $rate['individual'] ?><small> / session</small></strong></div>
      <div class="rate-row"><span>Couples counseling</span><strong>$<?= $rate['couples'] ?><small> / session</small></strong></div>
      <a class="page-text-link" href="<?= e($rate['path']) ?>">View Provider Profiles ↗</a>
<?php if (!empty($rate['note'])): ?>
      <small class="rate-note"><?= e($rate['note']) ?></small>
<?php endif; ?>
    </article>
<?php endforeach; ?>
  </div>
</section>
<?php partial('faq-block', ['id' => 'pricing-faq', 'eyebrow' => 'QUESTIONS ABOUT FEES AND INSURANCE', 'items' => [
    ['Do you accept insurance?', 'Yes. Insurance participation varies by counselor. Accepted plans are listed above, and we recommend confirming your benefits with your insurance company before scheduling.'],
    ['Why do fees vary between counselors?', 'Private pay rates vary by clinician qualifications and experience, from fully licensed counselors to LPC Associates and graduate counseling interns.'],
    ['Can I use insurance with a graduate counseling intern?', 'No. Graduate counseling intern sessions are private pay only and cannot be billed to insurance through LifeWise.'],
    ['What is a Good Faith Estimate?', 'If you’re uninsured or choosing to pay privately, you have the right to receive a Good Faith Estimate of your expected counseling costs before scheduling.'],
]]); ?>
<?php partial('closing'); ?>
