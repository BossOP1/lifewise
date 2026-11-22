<?php
/** @var array $articles */
// Topic filters mirror the four core service areas (client feedback).
$categories = ['Anxiety and Depression', 'Neurodivergence and LGBTQIA+', 'Trauma and PTSD', 'Couples and Relationships'];
array_unshift($categories, 'All Insights');
$pageSize = 9;
partial('hero', [
    'eyebrow' => 'LIFEWISE INSIGHTS', 'title' => 'Insights on Being Human', 'tagline' => 'A deeper understanding. A different perspective.',
    'description' => 'Explore insights into relationships, identity, emotional wellbeing, and human behavior through the clinical knowledge and perspectives of the LifeWise Care Team.',
    'compact' => true,
]);
?>
<section class="page-section journal-section" data-journal data-page-size="<?= $pageSize ?>">
  <div class="journal-toolbar">
    <div class="journal-filters" aria-label="Filter reflections">
<?php foreach ($categories as $i => $category): ?>
      <button type="button"<?= $i === 0 ? ' class="active"' : '' ?> aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" data-category="<?= e($category) ?>"><?= e($category) ?></button>
<?php endforeach; ?>
    </div>
    <label class="journal-search"><span class="sr-only">Search insights</span><input type="search" placeholder="Find an insight…" data-journal-search /><span aria-hidden="true">⌕</span></label>
  </div>
  <p class="journal-results" role="status" data-journal-results><?= count($articles) ?> insights to explore</p>
  <div class="journal-grid" data-journal-grid>
<?php foreach ($articles as $i => $article): ?>
    <?php partial('article-card', ['article' => $article]); ?>
<?php endforeach; ?>
  </div>
  <div class="journal-empty hidden" data-journal-empty><h2>No insights found.</h2><p>Try a different word, or explore the full collection.</p><button type="button" class="page-button" data-journal-reset>Show All Insights</button></div>
  <div class="journal-more" data-journal-more><button type="button" class="page-button page-button--outline">Load More Insights <span>↓</span></button></div>
</section>
<?php partial('closing'); ?>
