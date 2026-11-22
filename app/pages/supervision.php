<?php
/**
 * LPC supervision. Client feedback: follow the layout of the current site
 * (lifewisetx.com/supervision/): a single centered column with no photo, no
 * sidebar and no closing call to action.
 * @var array $page
 */
partial('hero', [
    'eyebrow' => 'LPC SUPERVISION', 'title' => 'LifeWise Counselor', 'accent' => 'Development Program',
    'compact' => true,
]);
?>
<section class="supervision-page">
  <div class="supervision-card">
    <p class="supervision-kicker">It is not just supervision</p>
    <h2>It is career development</h2>
    <p class="supervision-lead">LifeWise helps developing counselors build clinical confidence, ethical judgment, professional identity, and the practical skills needed to create a sustainable counseling career.</p>
    <?= button('Learn About the Program', '/lifewise-career-development-program-2/') ?>
  </div>

  <div class="supervision-audience">
    <h2>Who is it for?</h2>
    <div class="supervision-audience-grid">
      <article>
        <h3>LPC Associates</h3>
        <p>For Texas LPC Associates supervised by Stacy Hixon, LPC-S.</p>
      </article>
      <article>
        <h3>Master Student Interns</h3>
        <p>For counseling students completing approved clinical placement requirements.</p>
      </article>
    </div>
  </div>
</section>
