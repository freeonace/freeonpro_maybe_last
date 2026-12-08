<?php bare_layout(); ?>
<div class="landing-home">
	<div class="d-flex flex-column align-items-center">
		<h1 class="text-4xl">Welcome to <span class="brand" data-assocs="<?= e(site('name')) ?>" data-menu="<?= e(site('site')) ?>" aria-label="<?= e(site('name')).e(site('site')) ?>"></span>
		</h1>
		<span class="fg-2 fs-lg lh-1">The digital home of <?= e(site('name')) ?> Football Universe.</span>
		<small class="fg-2 lh-1">Explore football database, competititon, and more.</small>
	</div>
	<div class="landing-border">
		<i class="fa-regular fa-futbol"></i>
	</div>
	<div class="landing-menu">
	<?php foreach ($menu['sections'] as $key => $sec):
		if (!empty($sec['hidden'])) continue;
		$to = $sec['url'] ?? $key;
		$group = $sec['group'] ?? $key;
		$subs  = $menu['groups'][$group] ?? [];
		$grp = $menu['sections'][$to]['group'] ?? $sec['group'] ?? '';
		$on = ($to === $section); ?>
		<a class="landing-card" href="<?= url($to) ?>">
			<span class="material-symbols-outlined symbol"><?= e($sec['icon']) ?></span>
			<span class="menu-name"><?= e($sec['label']) ?></span>
			<div class="menu-subs">
			<?php $totalSubs = count($subs); $i = 0; foreach ($subs as $subKey => $label): ?>
				<small class="fg-2"><?= e($label) ?><?= ++$i < $totalSubs ? ',' : '.' ?></small>
			<?php endforeach; ?>
			</div>
			<div class="menu-action">
				Explore <span class="material-symbols-outlined">arrow_right_alt</span>
			</div>
		</a>
	<?php endforeach; ?>
	</div>
	<div class="landing-button-group">
		<div class="landing-theme">
			<span>Select theme</span>
			<div class="landing-theme-button" id="theme-menu">
				<button class="theme-button" data-theme-value="light">
					Light <span class="material-symbols-outlined">light_mode</span>
				</button>
				<button class="theme-button" data-theme-value="dark">
					Dark <span class="material-symbols-outlined">dark_mode</span>
				</button>
				<button class="theme-button" data-theme-value="system">
					System <span class="material-symbols-outlined">contrast</span>
				</button>
			</div>
		</div>
		<div class="landing-account">
			<a role="button" class="btn-outline theme-inverse rounded-pill" href="<?= e(url('account','signin')) ?>">Sign In</a>
			<a role="button" class="btn-outline theme-inverse rounded-pill" href="<?= e(url('account','signup')) ?>">Sign Up</a>
		</div>
	</div>
</div>