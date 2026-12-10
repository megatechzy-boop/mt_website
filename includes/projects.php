<?php
// Recent client websites (data in includes/data.php: $projects). Used on the home page and the Industries page.
$projectHeading = $projectHeading ?? 'h3';
?>
<div class="container project-grid">
    <?php foreach ($projects as $project): ?>
        <a class="work-strip project-card" href="https://<?= e($project['domain']); ?>" target="_blank" rel="noopener" data-reveal>
            <p><?= e($project['industry']); ?></p>
            <<?= $projectHeading; ?>><?= e($project['name']); ?></<?= $projectHeading; ?>>
            <small><?= e($project['work']); ?> · <?= e($project['domain']); ?></small>
            <span aria-hidden="true">&nearr;</span>
        </a>
    <?php endforeach; ?>
</div>
