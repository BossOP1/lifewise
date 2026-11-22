<?php
/**
 * FAQ section with every answer expanded, plus FAQPage structured data.
 * Vars: items ([question, answer] pairs), eyebrow, title, accent, id, link (bool), class.
 */
$eyebrow ??= 'FREQUENTLY ASKED QUESTIONS';
$title ??= 'Common Questions.';
$accent ??= 'Clear Answers.';
$id ??= 'faq';
$link ??= true;
$class ??= '';
?>
<section class="faq<?= $class ? ' ' . e($class) : '' ?>" id="<?= e($id) ?>" aria-labelledby="<?= e($id) ?>-title">
  <?php partial('divider'); ?>
  <div class="faq-heading">
    <p class="eyebrow"><?= e($eyebrow) ?></p>
    <h2 id="<?= e($id) ?>-title"><?= e($title) ?> <em><?= e($accent) ?></em></h2>
<?php if ($link): ?>
    <a class="under-link" href="/frequently-asked-questions/">More Frequently Asked Questions <span aria-hidden="true">↗</span></a>
<?php endif; ?>
  </div>
  <div class="faq-list">
<?php foreach ($items as [$question, $answer]): ?>
    <details open><summary><?= e($question) ?></summary><p><?= e($answer) ?></p></details>
<?php endforeach; ?>
  </div>
  <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $items)], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
</section>
