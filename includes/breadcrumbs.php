<?php
/**
 * Breadcrumb navigation component
 */
declare(strict_types=1);

function render_breadcrumbs(array $items): void
{
    if (empty($items)) {
        return;
    }
    ?>
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <div class="container">
            <ol class="breadcrumbs__list" itemscope itemtype="https://schema.org/BreadcrumbList">
                <?php $i = 1; foreach ($items as $item): ?>
                <li class="breadcrumbs__item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    <?php if (!empty($item['url']) && $i < count($items)): ?>
                    <a href="<?= e($item['url']) ?>" itemprop="item"><span itemprop="name"><?= e($item['name']) ?></span></a>
                    <?php else: ?>
                    <span itemprop="name" aria-current="page"><?= e($item['name']) ?></span>
                    <?php endif; ?>
                    <meta itemprop="position" content="<?= $i ?>">
                </li>
                <?php $i++; endforeach; ?>
            </ol>
        </div>
    </nav>
    <?php
}
