<footer class="footer">
	<div class="lg:container">B</div>
</footer>
<nav class="footer-navigation">
	<div class="lg:container">
	<?php foreach ($menu['sections'] as $key => $sec):
		if (!empty($sec['hidden'])) continue;
		$to = $sec['url'] ?? $key;
		$on = ($to === $section); ?>
		<a class="foot-nav-link<?= $on ? ' active' : '' ?>"
			<?= $on ? 'aria-current="' . ($page === null ? 'page' : 'true') . '"' : '' ?>
			href="<?= url($to) ?>">
			<div class="d-flex align-items-center flex-column">
				<span class="material-symbols-outlined"><?= e($sec['icon']) ?></span>
				<span class="footnav-menu-item"><?= e($sec['name']) ?></span>
			</div>
		</a>
	<?php endforeach; ?>
	</div>
</nav>