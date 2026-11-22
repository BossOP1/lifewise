<?php
/** @var array $provider @var array $page */
$person = $provider;
$firstName = $person['firstName'] ?? explode(' ', $person['name'])[0];
$nonclinical = !empty($person['nonclinical']);
$intro = '<div class="profile-intro"><p>' . e($person['credentials']) . ' <span>· ' . e($person['pronouns']) . '</span></p><p>' . e($person['role']) . '</p>'
    . (!empty($person['supervised']) ? '<p>Supervised by Stacy Hixon, LPC-S</p>' : '')
    . '<p>' . e($person['profileFormat'] ?? $person['format']) . '</p></div>';
partial('hero', [
    'eyebrow' => 'MEET ' . mb_strtoupper($firstName), 'title' => $person['name'], 'description' => $person['note'],
    'crumbs' => [['/careteam/', 'Our Team']], 'crumbLabel' => $person['shortName'] ?? $person['name'],
    'image' => $person['profileImage'] ?? $person['image'], 'imageAlt' => $person['name'],
    'captionText' => $person['practice'] ?? 'LifeWise Counseling and Wellness',
    'actions' => $intro . button($nonclinical ? 'Connect with LifeWise' : 'Take the Next Step'),
]);
?>
<section class="page-editorial-layout">
  <aside class="page-sidebar">
    <p class="eyebrow">GET TO KNOW <?= e(mb_strtoupper($firstName)) ?></p>
<?php foreach (content_headings($page['html']) as [$id, $label]): ?>
    <a href="#<?= e($id) ?>"><?= e($label) ?></a>
<?php endforeach; ?>
<?php if (!empty($person['practiceLogo'])): ?>
    <figure class="profile-practice-logo"><img src="<?= e($person['practiceLogo']) ?>" alt="<?= e($person['practice']) ?> logo" width="1100" height="620" loading="lazy" /></figure>
<?php endif; ?>
<?php if (!$nonclinical): ?>
    <?php partial('editorial-sidebar-note', ['eyebrow' => 'YOUR FIRST STEP', 'text' => 'A complimentary consultation can help you explore the right fit.', 'href' => '/consultation/', 'label' => CONSULT_LABEL]); ?>
<?php endif; ?>
  </aside>
  <div class="page-prose"><?= $page['html'] ?></div>
</section>
<?php if ($nonclinical) partial('closing'); ?>
