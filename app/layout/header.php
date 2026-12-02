<?php
$brandKey = (!empty($menu['sections'][$section]) && empty($menu['sections'][$section]['hidden']))
	? $section
	: 'home';
$brandSec = $menu['sections'][$brandKey];
$brandTo  = $brandSec['url'] ?? $brandKey;
?>

<header class="navigation-widget">
	<div class="lg:container">
		<div class="navigation-ref">
		<?php foreach ($menu['sections'] as $key => $sec):
			if (!empty($sec['hidden'])) continue;
			$to = $sec['url'] ?? $key;
			$on = ($to === $section); ?>
			<a class="nav-ref<?= $on ? ' active' : '' ?>"
				<?= $on ? 'aria-current="' . ($page === null ? 'page' : 'true') . '"' : '' ?>
				href="<?= url($to) ?>"
				title="<?= e($sec['label']) ?>">
				<span class="material-symbols-outlined"><?= e($sec['icon']) ?></span>
			</a>
		<?php endforeach; ?>
		</div>
		<div class="navigation-settings">
			<a class="btn-search">
				<span class="material-symbols-outlined">search</span>
			</a>
			<a class="btn-setting">
				<span class="material-symbols-outlined">settings</span>
			</a>
			<a class="btn-user" href="<?= e(url('account','signin')) ?>">
				<span class="material-symbols-outlined">account_circle</span>
			</a>
		</div>
	</div>
</header>
<nav class="navigation-menu">
	<div class="lg:container">
		<button type="button" class="nav-toggle">
			<span class="material-symbols-outlined">menu</span>
		</button>
		<a class="brand" data-assocs="<?= e(site('name')) ?>"
			data-menu="<?= e(strtolower($brandSec['name'])) ?>"
			aria-label="<?= e(site('name')).e(strtolower($brandSec['name'])) ?>"
			href="<?= e(url($brandTo)) ?>"></a>
		<a role="button" class="nav-user">
			<span class="material-symbols-outlined">account_circle</span>
		</a>
		<ul class="nav-menu">
		<?php foreach ($subs as $key => $label): $on = ($key === $page); ?>
			<li class="nav-item">
				<a class="nav-link<?= $on ? ' active' : '' ?>"
					<?= $on ? 'aria-current="page"' : '' ?>
					href="<?= url($section, $key) ?>"><?= e($label) ?></a>
			</li>
		<?php endforeach; ?>
		</ul>
	</div>
</nav>
<div class="navigation-toggle" style="--nav-toggle-height: 0;">
	<ul class="nav-toggle-menu">
	<?php foreach ($subs as $key => $label): $on = ($key === $page); ?>
		<li class="nav-toggle-item">
			<a class="nav-toggle-link<?= $on ? ' active' : '' ?>"
				<?= $on ? 'aria-current="page"' : '' ?>
				href="<?= url($section, $key) ?>"><?= e($label) ?></a>
		</li>
	<?php endforeach; ?>
	</ul>
	<div class="nav-btn-menu">
		<a class="nav-btn-search">
			<div class="d-flex align-items-center gap-3">
				<span>Search</span>
				<span class="material-symbols-outlined">search</span>
			</div>
		</a>
		<a class="nav-btn-setting">
			<div class="d-flex align-items-center gap-3">
				<span>Setting</span>
				<span class="material-symbols-outlined">settings</span>
			</div>
		</a>
	</div>
</div>