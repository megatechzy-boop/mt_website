<?php
// Recent client websites (data in includes/data.php: $projects): homepage screenshot + name + work.
// Used on the home page (Selected work) and the Industries page.
$projectHeading = $projectHeading ?? 'h3';
?>
<div class="container project-grid">
    <?php foreach ($projects as $project): ?>
        <a class="project-card" href="https://<?= e($project['domain']); ?>" target="_blank" rel="noopener" data-reveal>
            <img src="<?= e(asset_url('images/work/' . $project['image'])); ?>" alt="<?= e($project['name']); ?> website home page" loading="lazy" decoding="async" width="960" height="600">
            <div class="project-card-body">
                <p><?= e($project['industry']); ?></p>
                <<?= $projectHeading; ?>><?= e($project['name']); ?></<?= $projectHeading; ?>>
                <small><?= e($project['work']); ?></small>
                <span><?= e($project['domain']); ?> <span aria-hidden="true">&nearr;</span></span>
            </div>
        </a>
    <?php endforeach; ?>
</div>
