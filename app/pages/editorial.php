<?php
/** @var array $page @var string $path @var array $legalPaths @var array $resourceLinks @var ?array $serviceItem */
$legal = in_array($path, $legalPaths, true);
$career = $path === '/lifewise-career-development-program-2/';
$actions = '';
if ($career) $actions .= button('Inquire About the Program', 'mailto:lifewise@lifewisetx.com?subject=Career%20Development%20Program');
elseif (!$legal) $actions .= button('Find support');
if ($serviceItem) $actions .= text_link('/services/', '← All services');
partial('hero', [
    'eyebrow' => $legal ? 'CLIENT INFORMATION' : ($career ? 'PROFESSIONAL DEVELOPMENT' : 'OUR SERVICES'),
    'title' => $serviceItem['title'] ?? $page['title'],
    'description' => $serviceItem['desc'] ?? ($career ? $page['excerpt'] : null),
    'image' => $serviceItem['hero']['src'] ?? null,
    'imageAlt' => $serviceItem['hero']['alt'] ?? '',
    'compact' => $legal || $career, 'actions' => $actions, 'alwaysActions' => true,
]);
$links = $legal ? $resourceLinks : array_map(fn ($h) => ['#' . $h[0], $h[1]], content_headings($page['html']));
?>
<section class="page-editorial-layout">
  <aside class="page-sidebar">
    <p class="eyebrow"><?= $legal ? 'RESOURCES' : 'ON THIS PAGE' ?></p>
<?php foreach ($links as [$href, $label]): ?>
    <a<?= current_attr($href === $path) ?> href="<?= e($href) ?>"><?= e($label) ?></a>
<?php endforeach; ?>
<?php if (!$legal && !$career): ?>
    <?php partial('editorial-sidebar-note', ['eyebrow' => 'A THOUGHTFUL NEXT STEP', 'text' => 'Not sure where to begin? We can help you find the right counselor.', 'href' => '/careteam/', 'label' => 'Meet the Team']); ?>
<?php endif; ?>
  </aside>
  <div class="page-prose"><?= $page['html'] ?></div>
</section>
<?php if (!$legal && !$career) partial('closing'); ?>
