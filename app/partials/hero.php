<?php
/**
 * Interior page hero. Vars: eyebrow, title, accent, tagline (italic line under the title), description, image, imageAlt,
 * compact, imagePosition, caption (bool), actions (pre-rendered HTML),
 * alwaysActions (render the actions wrapper even when empty, for consistent spacing),
 * captionText (figure caption), crumbs (extra [href, label] breadcrumb links before the current page).
 */
$accent ??= null;
$description ??= null;
$tagline ??= null;
$image ??= null;
$imageAlt ??= '';
$compact ??= false;
$imagePosition ??= null;
$caption ??= true;
$actions ??= '';
$alwaysActions ??= false;
$captionText ??= 'LifeWise Counseling and Wellness';
$crumbs ??= [];
$crumbLabel ??= $eyebrow;
$classes = 'page-hero' . ($image ? ' page-hero--split' : '') . ($compact ? ' page-hero--compact' : '');
?>
<section class="<?= $classes ?>">
  <div class="page-hero-copy">
    <div class="page-breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><?php foreach ($crumbs as [$crumbHref, $crumbText]): ?><a href="<?= e($crumbHref) ?>"><?= e($crumbText) ?></a><span aria-hidden="true">/</span><?php endforeach; ?><span><?= e($crumbLabel) ?></span></div>
    <p class="eyebrow"><?= e($eyebrow) ?></p>
    <h1><?= e($title) ?><?php if ($accent): ?> <em><?= e($accent) ?></em><?php endif; ?></h1>
<?php if ($tagline): ?>
    <p class="page-hero-tagline"><?= e($tagline) ?></p>
<?php endif; ?>
<?php if ($description): ?>
    <p class="page-lead"><?= e($description) ?></p>
<?php endif; ?>
<?php if ($actions !== '' || $alwaysActions): ?>
    <div class="page-hero-actions"><?= $actions ?></div>
<?php endif; ?>
  </div>
<?php if ($image): ?>
  <figure class="page-hero-image"><img src="<?= e($image) ?>" alt="<?= e($imageAlt) ?>"<?= $imagePosition ? ' style="object-position: ' . e($imagePosition) . '"' : '' ?> /><?php if ($caption): ?><figcaption><?= e($captionText) ?> <span>Texas</span></figcaption><?php endif; ?></figure>
<?php endif; ?>
</section>
