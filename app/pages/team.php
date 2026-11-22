<?php /** @var array $providers @var array $teamTiers */ ?>
<?php partial('hero', [
    'eyebrow' => 'OUR CARE TEAM', 'title' => 'Meet the LifeWise', 'accent' => 'Care Team',
    'description' => 'Every counselor brings a different perspective, personality, and approach. Finding someone you feel comfortable with matters, and we’re here to help you make that connection.',
    'compact' => true, 'actions' => button('Get to Know Us', '#care-team'),
]); ?>
<section class="page-section team-page-section" id="care-team">
<?php foreach ($teamTiers as $tierKey => [$tierTitle, $tierText]):
    $members = array_values(array_filter($providers, fn ($p) => $p['tier'] === $tierKey));
    if (!$members) continue; ?>
  <div class="team-tier" id="<?= e($tierKey) ?>">
    <div class="team-tier-heading"><h2><?= e($tierTitle) ?></h2><p><?= e($tierText) ?></p></div>
    <div class="provider-grid">
<?php foreach ($members as $person): ?>
<?php
    $cardHref = $person['path'] ?? $person['link'] ?? null;
    $cardTag = $cardHref ? 'a' : 'div';
    $cardAttrs = $cardHref ? ' href="' . e($cardHref) . '"' . (!empty($person['link']) ? ' target="_blank" rel="noopener noreferrer"' : '') : '';
?>
      <<?= $cardTag ?> class="provider-card<?= $cardHref ? '' : ' provider-card--static' ?>"<?= $cardAttrs ?>>
        <div class="provider-portrait"><img src="<?= e($person['image']) ?>" alt="<?= e($person['name']) ?>" loading="lazy" /><span><?= e($person['pronouns']) ?></span></div>
        <div class="provider-copy">
          <p class="eyebrow"><?= e($person['role']) ?></p>
          <h3><?= e($person['name']) ?><?php if ($cardHref): ?><span aria-hidden="true">↗</span><?php endif; ?></h3>
          <p class="provider-credentials"><?= e($person['credentials']) ?></p>
<?php if (!empty($person['supervised'])): ?>
          <p class="provider-supervision">Supervised by Stacy Hixon, LPC-S</p>
<?php endif; ?>
<?php if (!empty($person['note'])): ?>
          <p><?= e($person['note']) ?></p>
<?php endif; ?>
<?php if (!empty($person['tags'])): ?>
          <div class="page-tags"><?php foreach ($person['tags'] as $tagLabel): ?><span><?= e($tagLabel) ?></span><?php endforeach; ?></div>
<?php endif; ?>
          <small><?= e($person['format']) ?></small>
        </div>
      </<?= $cardTag ?>>
<?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>
</section>
<?php partial('faq-block', ['id' => 'team-faq', 'eyebrow' => 'QUESTIONS ABOUT OUR CARE TEAM', 'items' => [
    ['How do I choose the right counselor?', 'Start with a complimentary 15 minute consultation. We’ll discuss what you’re looking for and help you explore your options.'],
    ['What’s the difference between an LPC, LPC Associate, and graduate counseling intern?', 'Our clinicians have different levels of training, licensure, and experience. LPC Associates and graduate interns work under clinical supervision.'],
    ['Do all counselors accept the same insurance?', 'No. Insurance participation and private pay rates vary by counselor. Visit our Insurance & Pricing page for details.'],
    ['Can I see a counselor in person?', 'LifeWise offers virtual counseling throughout Texas. In person appointments are available in select locations, depending on your counselor.'],
]]); ?>
<?php partial('closing'); ?>
