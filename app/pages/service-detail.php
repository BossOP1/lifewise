<?php
/** @var array $page @var array $serviceItem @var array $services @var array $serviceHeadlines @var array $serviceCopy @var array $media */

/** Split a <br>-separated paragraph into trimmed lines. */
$linesFrom = function (DOMElement $node): array {
    $clone = $node->cloneNode(true);
    foreach (iterator_to_array($clone->getElementsByTagName('br')) as $br) {
        $br->parentNode->replaceChild($clone->ownerDocument->createTextNode("\n"), $br);
    }
    $text = preg_replace('/Low energy Disconnection/', "Low energy\nDisconnection", $clone->textContent, 1);
    return array_values(array_filter(array_map('trim', explode("\n", $text)), fn ($line) => $line !== ''));
};

/** Render imported nodes, turning <br>-separated paragraphs into lists. */
$richBlocks = function (array $nodes, string $className = '') use ($linesFrom): string {
    $html = '';
    foreach ($nodes as $node) {
        if (tag($node) === 'hr') continue;
        if (tag($node) === 'p' && br_count($node) >= 2) {
            $html .= '<ul class="service-detail-list">' . implode('', array_map(fn ($line) => '<li>' . e($line) . '</li>', $linesFrom($node))) . '</ul>';
        } else {
            $html .= outer_html($node);
        }
    }
    return '<div class="service-copy ' . e($className) . '">' . $html . '</div>';
};

// Group the imported page into heading-led sections.
$sections = [];
$current = null;
foreach (html_elements($page['html']) as $element) {
    $text = trim($element->textContent);
    if (preg_match('/^h[234]$/', tag($element))) {
        if ($text === '') continue;
        $sections[] = ['title' => str_replace('shows uP', 'shows up', $text), 'id' => $element->getAttribute('id'), 'nodes' => []];
        $current = array_key_last($sections);
    } elseif ($current !== null && ($text !== '' || tag($element) === 'hr')) {
        $sections[$current]['nodes'][] = $element;
    }
}

$first = array_shift($sections);
$firstDivider = null;
foreach ($first['nodes'] as $i => $node) if (tag($node) === 'hr') { $firstDivider = $i; break; }
$intro = array_filter(array_slice($first['nodes'], 0, $firstDivider ?? count($first['nodes'])), fn ($n) => tag($n) === 'p');
$experience = array_slice($first['nodes'], $firstDivider === null ? 0 : $firstDivider + 1);

$symptoms = [];
foreach ($experience as $node) {
    if (br_count($node) >= 2) foreach ($linesFrom($node) as $line) if (!str_ends_with($line, ':')) $symptoms[] = $line;
}
$notes = array_values(array_filter($experience, fn ($n) => tag($n) === 'p' && br_count($n) === 0 && trim($n->textContent) !== (($s = strong_text($n)) === null ? null : trim($s))));

$helpIndex = null;
foreach ($sections as $i => $section) if (preg_match('/how counseling can help/i', $section['title'])) { $helpIndex = $i; break; }
$cards = [];
foreach ($helpIndex === null ? [] : $sections[$helpIndex]['nodes'] as $node) {
    $strong = tag($node) === 'p' ? strong_text($node) : null;
    if ($strong === null) continue;
    $cards[] = ['title' => $strong, 'text' => trim(mb_substr($node->textContent, mb_strlen($strong)))];
}
$before = $helpIndex === null ? $sections : array_slice($sections, 0, $helpIndex);
$closing = end($sections) ?: ['title' => '', 'nodes' => []];
$after = $helpIndex === null ? [] : array_slice($sections, $helpIndex + 1, -1);
$closingNodes = array_filter($closing['nodes'], fn ($n) => tag($n) === 'p' && !preg_match('/^schedule a 15/i', $n->textContent));

$copy = $serviceCopy[$serviceItem['path']] ?? [];
[$opening, $accent] = $copy['headline'] ?? $serviceHeadlines[$serviceItem['path']];
$heroImage = isset($copy['heroImage']) ? $media[$copy['heroImage']] : $serviceItem['hero'];
$detailImage = $serviceItem['detailImage'] ?? ['src' => $serviceItem['image'], 'alt' => $serviceItem['imageAlt']];

// Normalise the parsed page and the client overrides into one shape.
$paras = fn (array $list) => '<div class="service-copy">' . implode('', array_map(fn ($t) => '<p>' . e($t) . '</p>', $list)) . '</div>';
$introTitle = $copy['introTitle'] ?? $first['title'];
$introHtml = isset($copy['intro']) ? $paras($copy['intro']) : $richBlocks($intro);
$symptomGroups = $copy['symptomGroups'] ?? [$serviceItem['title'] => $symptoms];
$stories = isset($copy['understanding'])
    ? array_map(fn ($u) => ['id' => $u['id'] ?? '', 'eyebrow' => $u['eyebrow'] ?? '', 'title' => $u['title'], 'html' => $paras($u['paras'])
        . (isset($u['link']) ? '<a class="service-story-link" href="' . e($u['link'][0]) . '">' . e($u['link'][1]) . ' <span aria-hidden="true">↗</span></a>' : '')], $copy['understanding'])
    : array_map(fn ($sec) => ['id' => $sec['id'], 'title' => $sec['title'], 'html' => $richBlocks($sec['nodes'])], $before);
$cards = isset($copy['cards']) ? array_map(fn ($c) => ['title' => $c[0], 'text' => $c[1]], $copy['cards']) : $cards;
[$counselingOpening, $counselingAccent] = $copy['counselingTitle'] ?? ['Small shifts.', 'More room to live.'];
$counselingText = $copy['counselingText'] ?? 'We’ll work together to understand your patterns and build support around what matters to you.';
$endingTitle = $copy['endingTitle'] ?? $closing['title'];
$endingHtml = isset($copy['endingText']) ? $paras([$copy['endingText']]) : $richBlocks($closingNodes);
$related = $copy['related'] ?? array_map(fn ($s) => [$s['path'], $s['title']], array_slice(array_values(array_filter($services, fn ($s) => $s['path'] !== $serviceItem['path'])), 0, 3));
$faqs = $copy['faqs'] ?? array_merge($serviceFaqs[$serviceItem['path']] ?? [], $serviceFaqShared);

$botanicalRule = fn (bool $dark = false) => '<div class="service-rule service-rule--line' . ($dark ? ' service-rule--dark' : '') . '" aria-hidden="true"><span></span><span></span></div>';
$action = fn (string $label = CONSULT_LABEL, bool $light = false) => '<a class="service-action' . ($light ? ' service-action--light' : '') . '" href="' . CONSULTATION . '">' . e($label) . '<span aria-hidden="true">↗</span></a>';
?>
<div class="service-detail">
  <section class="service-hero">
    <figure class="service-hero-photo"><img src="<?= e($heroImage['src']) ?>" alt="<?= e($heroImage['alt']) ?>" style="object-position: <?= e($heroImage['position'] ?? 'center 35%') ?>" /></figure>
    <div class="service-hero-shade" aria-hidden="true"></div>
    <div class="service-hero-inner">
      <div class="service-breadcrumb"><a href="/">Home</a><span>/</span><a href="/services/">Our Services</a><span>/</span><span><?= e($serviceItem['title']) ?></span></div>
      <p class="eyebrow"><?= e($serviceItem['title']) ?></p>
      <h1><?= e($opening) ?><br /><em><?= e($accent) ?></em></h1>
      <p class="service-hero-description"><?= e($copy['desc'] ?? $serviceItem['desc']) ?></p>
      <div class="service-hero-actions"><?= $action(light: true) ?></div>
<?php if (!empty($copy['note'])): ?>
      <div class="service-hero-note"><?= e($copy['note']) ?></div>
<?php endif; ?>
    </div>
  </section>

  <section class="service-introduction service-section" id="your-experience">
    <div class="service-intro-heading"><p class="eyebrow"><?= e($copy['introEyebrow'] ?? 'A PLACE TO BE UNDERSTOOD') ?></p><h2><?= e($introTitle) ?></h2><span class="service-small-rule" aria-hidden="true"></span></div>
    <?= $introHtml ?>
  </section>

<?php if (isset($copy['symptomGroups'])): ?>
  <section class="service-experience service-experience--pair<?= count($symptomGroups) === 1 ? ' service-experience--single' : '' ?> service-section">
<?php foreach ($symptomGroups as $groupTitle => $groupItems): ?>
    <div class="service-topics-panel"><h3><?= e($groupTitle) ?></h3><ul class="service-topics"><?php foreach ($groupItems as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul><?php if (!empty($copy['symptomNote'])): ?><p class="service-topics-note"><?= e($copy['symptomNote']) ?></p><?php endif; ?></div>
<?php endforeach; ?>
  </section>
<?php else: ?>
  <section class="service-experience service-section">
    <div class="service-experience-heading"><p class="eyebrow">YOU MAY RECOGNIZE SOME OF THIS</p><h2>Whatever you’re carrying,<br /><em>there’s room for it here.</em></h2><?= $notes ? $richBlocks($notes) : '' ?></div>
    <div class="service-topics-panel"><div class="service-topics-label"><span aria-hidden="true">✦</span><span><?= e($serviceItem['title']) ?></span></div><ul class="service-topics"><?php foreach ($symptoms as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul><p>You don’t need to have the perfect words before reaching out.</p></div>
  </section>
<?php endif; ?>

  <section class="service-understanding service-section">
    <div class="service-understanding-photo"><img src="<?= e($detailImage['src']) ?>" alt="<?= e($detailImage['alt']) ?>" style="object-position: center 35%" loading="lazy" /><span class="service-photo-seal" aria-hidden="true">ROOM TO<br /><em>be you.</em></span></div>
    <div class="service-story-stack"><p class="eyebrow">UNDERSTANDING YOUR EXPERIENCE</p><?php foreach ($stories as $story): ?><article class="service-story"<?= $story['id'] !== '' ? ' id="' . e($story['id']) . '"' : '' ?>><?php if (!empty($story['eyebrow'])): ?><p class="eyebrow service-story-eyebrow"><?= e($story['eyebrow']) ?></p><?php endif; ?><h2><?= e($story['title']) ?></h2><?= $story['html'] ?></article><?php endforeach; ?></div>
  </section>

<?php if ($cards): ?>
  <section class="service-counseling service-section" id="how-counseling-can-help">
    <div class="service-counseling-heading"><p class="eyebrow">HOW COUNSELING CAN HELP</p><h2><?= e($counselingOpening) ?><br /><em><?= e($counselingAccent) ?></em></h2><p><?= e($counselingText) ?></p></div>
    <div class="service-methods"><?php foreach ($cards as $i => $card): ?><article><div class="service-method-top"><span><?= num($i + 1) ?></span><span aria-hidden="true">✦</span></div><h3><?= e($card['title']) ?></h3><p><?= e($card['text']) ?></p></article><?php endforeach; ?></div>
    <a class="service-counseling-link" href="/careteam/">Get to Know Us <span aria-hidden="true">↗</span></a>
  </section>
<?php endif; ?>

<?php if ($after && !isset($copy['understanding'])): ?>
  <section class="service-more service-section"><div class="service-more-heading"><p class="eyebrow">CARE THAT SEES THE WHOLE PERSON</p><h2>There’s more to you<br /><em>than what brings you here.</em></h2></div><div class="service-more-grid"><?php foreach ($after as $section): ?><article id="<?= e($section['id']) ?>"><span class="service-more-mark" aria-hidden="true">✧</span><h3><?= e($section['title']) ?></h3><?= $richBlocks($section['nodes']) ?></article><?php endforeach; ?></div></section>
<?php endif; ?>

  <section class="faq service-faq" id="faq" aria-labelledby="service-faq-title">
    <?= $botanicalRule() ?>
    <div class="faq-heading">
      <p class="eyebrow"><?= e($copy['faqEyebrow'] ?? 'QUESTIONS ABOUT ' . mb_strtoupper($serviceItem['title'])) ?></p>
      <h2 id="service-faq-title">Common Questions. <em>Clear Answers.</em></h2>
      <a class="under-link" href="/frequently-asked-questions/">More Frequently Asked Questions <span aria-hidden="true">↗</span></a>
    </div>
    <div class="faq-list">
<?php foreach ($faqs as [$q, $a]): ?>
      <details open><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details>
<?php endforeach; ?>
    </div>
    <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
  </section>

  <section class="service-ending service-section">
    <?= $botanicalRule() ?>
    <p class="eyebrow">GETTING STARTED</p><h2><?= e($endingTitle) ?></h2><?= $endingHtml ?><?= $action() ?><p class="service-ending-note">A small first conversation. No pressure to have everything figured out.</p>
  </section>

  <section class="service-related service-section"><div><p class="eyebrow">OTHER WAYS WE CAN HELP</p><h2>Explore Related <em>Services</em></h2></div><div class="service-related-links"><?php foreach ($related as [$relatedPath, $relatedLabel]): ?><a href="<?= e($relatedPath) ?>"><span><?= e($relatedLabel) ?></span><b aria-hidden="true">↗</b></a><?php endforeach; ?><a href="/services/" class="service-related-all"><span>View All Services</span><b aria-hidden="true">↗</b></a></div></section>
</div>
