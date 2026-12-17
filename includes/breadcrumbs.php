<?php
/**
 * Visible breadcrumb trail. Expects $crumbs = [[name, path], ...]
 */
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
    <ol>
        <?php foreach ($crumbs as $i => $crumb): ?>
            <li>
                <?php if ($i < count($crumbs) - 1): ?>
                    <a href="<?= e(url($crumb[1])) ?>"><?= e($crumb[0]) ?></a>
                <?php else: ?>
                    <span aria-current="page"><?= e($crumb[0]) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
