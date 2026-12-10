<?php
// Recent client websites (data in includes/data.php: $projects): homepage screenshot + name + work.
// Used on the home page (Selected work) and the Industries page.
$projectHeading = $projectHeading ?? 'h3';
?>
<p class="container project-note">Screenshots of client home pages, taken in December 2026. Mega Techzy designed and built each of these websites.</p>
<div class="container project-grid">
    <?php foreach ($projects as $project): ?>
        <a class="project-card" href="https://<?= e($project['domain']); ?>" target="_blank" rel="noopener" data-reveal>
            <img src="<?= e(asset_url('images/work/' . $project['image'])); ?>" alt="Screenshot of the <?= e($project['name']); ?> website built by Mega Techzy" loading="lazy" decoding="async" width="960" height="600">
            <div class="project-card-body">
                <p><?= e($project['industry']); ?></p>
                <<?= $projectHeading; ?>><?= e($project['name']); ?></<?= $projectHeading; ?>>
                <small><?= e($project['work']); ?></small>
                <span><?= e($project['domain']); ?> <span aria-hidden="true">&nearr;</span></span>
            </div>
        </a>
    <?php endforeach; ?>
</div>
