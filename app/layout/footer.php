<footer class="footer-content">
	<div class="footer">
		<div class="lg:container">
			<div class="d-flex flex-column gap-9">
				<div class="footer-brand">
					<div class="d-flex flex-column">
						<a class="brand" data-assocs="<?= e(site('name')) ?>"
							data-menu="<?= e(strtolower($brandSec['name'])) ?>"
							aria-label="<?= e(site('name')).e(strtolower($brandSec['name'])) ?>"
							href="<?= e(url($brandTo)) ?>"></a>
						<small><?= e(site('assoc')) ?> &middot; Official Website</small>
					</div>
					<div class="footer-social">
						<i class="fa-brands fa-instagram"></i>
						<i class="fa-brands fa-youtube"></i>
						<i class="fa-brands fa-facebook"></i>
						<i class="fa-brands fa-square-x-twitter"></i>
					</div>
				</div>
				<div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
					<small><b>&copy;<?= site('since') ?>&ndash;<?= date('Y') ?> <?= e(site('name')).e(site('site')) ?></b>. All rights reserved.</small>
					<small class="d-flex flex-wrap align-items-center gap-4">
						<a href="<?= e(home_url()) ?>">Home</a>
						<a href="">Privacy Policies</a>
						<a href="">Terms & Conditions</a>
					</small>
				</div>
			</div>
		</div>
	</div>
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
					<span class="footnav-menu-item"><?= e($sec['label']) ?></span>
				</div>
			</a>
		<?php endforeach; ?>
		</div>
	</nav>
</footer>