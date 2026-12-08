<?php
$brandKey = (!empty($menu['sections'][$section]) && empty($menu['sections'][$section]['hidden']))
	? $section
	: 'home';
$brandSec = $menu['sections'][$brandKey];
$brandTo  = $brandSec['url'] ?? $brandKey;
?>
<header class="header-content">
	<nav class="navigation-widget">
		<div class="lg:container">
			<div class="navigation-ref">
			<?php foreach ($menu['sections'] as $key => $sec):
				if (!empty($sec['hidden'])) continue;
				$to = $sec['url'] ?? $key;
				$on = ($to === $section); ?>
				<a class="nav-ref<?= $on ? ' active' : '' ?>"
					<?= $on ? 'aria-current="' . ($page === null ? 'page' : 'true') . '"' : '' ?>
					href="<?= url($to) ?>"
					data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="SFC <?= e($sec['name']) ?>">
					<span class="material-symbols-outlined"><?= e($sec['icon']) ?></span>
					<span class="nav-ref-title"><?= e($sec['brand']) ?></span>
				</a>
			<?php endforeach; ?>
			</div>
			<div class="d-flex align-items-center gap-5">
				<a class="store-link" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Coming Soon">
					<span class="material-symbols-outlined">shopping_bag</span>
					<span class="store-text">Store</span>
				</a>
				<a class="btn-user" href="<?= e(url('account','signin')) ?>" role="button">
					<span class="btn-user-name">Sign In</span>
					<span class="material-symbols-outlined">account_circle</span>
				</a>
			</div>
		</div>
	</nav>
	<nav class="navigation-menu">
		<div class="lg:container">
			<div class="md:none nav-menu-toggle">
				<button type="button" class="nav-toggle">
					<span class="material-symbols-outlined">menu</span>
				</button>
			</div>
			<div class="nav-menu-brand">
				<a class="brand" data-assocs="<?= e(site('name')) ?>"
					data-menu="<?= e(strtolower($brandSec['name'])) ?>"
					aria-label="<?= e(site('name')).e(strtolower($brandSec['name'])) ?>"
					href="<?= e(url($brandTo)) ?>"></a>
			</div>
			<div class="md:none nav-menu-users">
				<a role="button" class="nav-user" href="<?= e(url('account','signin')) ?>">
					<span class="material-symbols-outlined">account_circle</span>
				</a>
			</div>
			<div class="nav-menu-link">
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
			<div class="nav-menu-widget">
				<div class="navigation-settings">
					<div class="theme-toggle" aria-label="Theme toggle">
						<button type="button" class="theme-toggle-btn" aria-expanded="false">
							<span>Theme</span>
							<span class="material-symbols-outlined caretBtn">arrow_drop_down</span>
						</button>
						<div class="theme-toggle-menu" id="theme-menu" hidden>
							<button data-theme-value="light">
								Light <span class="material-symbols-outlined">light_mode</span>
							</button>
							<button data-theme-value="dark">
								Dark <span class="material-symbols-outlined">dark_mode</span>
							</button>
							<button data-theme-value="system">
								System <span class="material-symbols-outlined">contrast</span>
							</button>
						</div>
					</div>
				</div>
			</div>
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
		<div class="nav-theme-toggle" aria-label="Theme toggle">
			<div class="d-flex flex-column gap-3">
				<span class="nav-theme-label">Theme</span>
				<div id="theme-menu" class="d-grid" style="grid-template-columns: repeat(3, 1fr); gap: .25rem;">
					<button data-theme-value="light">
						Light <span class="material-symbols-outlined">light_mode</span>
					</button>
					<button data-theme-value="dark">
						Dark <span class="material-symbols-outlined">dark_mode</span>
					</button>
					<button data-theme-value="system">
						System <span class="material-symbols-outlined">contrast</span>
					</button>
				</div>
			</div>
		</div>
		<div class="nav-toggle-widget">
			<a class="nav-btn-search">
				<div class="d-flex align-items-center gap-3">
					<span>Search</span>
					<span class="material-symbols-outlined">search</span>
				</div>
			</a>
		</div>
	</div>
</header>