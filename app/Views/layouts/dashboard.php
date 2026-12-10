<?php
declare(strict_types=1);
/**
 * Dashboard layout - TRANSACTIONAL track, all five roles.
 *
 * Sidebar pinned from 1024px, Bootstrap offcanvas below that. The sidebar is
 * built from DashboardNav so five dashboards cannot drift apart.
 *
 * The customer, seller, delivery and support routes are protected by `auth`
 * plus `role:*` middleware. The admin routes are not yet gated; that is tracked
 * separately in the route table and is not surfaced as a page banner.
 *
 * @var string $content
 * @var string $role      customer|seller|delivery|support|admin
 * @var string $title
 */
$role = $role ?? 'customer';
$meta = \App\Support\DashboardNav::roleMeta($role);
$nav  = \App\Support\DashboardNav::for($role);
?>
<!doctype html>
<html lang="<?= e((string) config('app.locale', 'en')) ?>"
      data-currency="<?= e((string) config('app.currency')) ?>"
      data-currency-symbol="<?= e((string) config('app.currency_symbol')) ?>">
<head>
    <?= partial('head', ['title' => $title ?? '', 'metaDesc' => $metaDesc ?? '', 'track' => 'transactional']) ?>
</head>
<body class="track-transactional">

<a class="skip-link visually-hidden-focusable" href="#main">Skip to main content</a>

<div class="sl-dash">
    <!-- Sidebar: pinned on desktop -->
    <aside class="sl-dash-side tw-hidden lg:tw-block" aria-label="<?= e($meta['label']) ?> navigation">
        <?= partial('dash-sidebar', ['role' => $role, 'nav' => $nav, 'meta' => $meta, 'idPrefix' => 'd']) ?>
    </aside>

    <!-- Sidebar: offcanvas on mobile -->
    <div class="offcanvas offcanvas-start lg:tw-hidden" tabindex="-1" id="dashNav"
         aria-labelledby="dashNavLabel" style="background:var(--c-canvas-light);width:280px">
        <div class="offcanvas-header">
            <h2 class="t-heading-md" id="dashNavLabel"><?= e($meta['label']) ?></h2>
            <button type="button" class="sl-btn sl-btn-ghost sl-btn-icon" data-bs-dismiss="offcanvas"
                    aria-label="Close navigation">
                <?= component('icon', ['name' => 'close', 'size' => 20]) ?>
            </button>
        </div>
        <div class="offcanvas-body tw-pt-0">
            <?= partial('dash-sidebar', ['role' => $role, 'nav' => $nav, 'meta' => $meta, 'idPrefix' => 'm', 'compact' => true]) ?>
        </div>
    </div>

    <div class="sl-dash-main">
        <?= partial('dash-topbar', ['role' => $role, 'meta' => $meta]) ?>

        <?= partial('flash', ['flashes' => $flashes ?? []]) ?>

        <main id="main" tabindex="-1" class="sl-dash-body">
            <?= $content ?>
        </main>

        <footer class="sl-container-wide sl-container tw-py-8">
            <hr class="sl-divider">
            <p class="t-micro t-muted tw-mb-0">
                SokoLink &middot; <?= e($meta['badge']) ?> view &middot;
                times in <?= e((string) config('app.display_timezone')) ?> &middot;
                <a class="sl-link-quiet" href="<?= e(route('home')) ?>">Back to the marketplace</a>
            </p>
        </footer>
    </div>
</div>

<?= partial('scripts') ?>
</body>
</html>
