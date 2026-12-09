<?php
$topIds   = [10, 11, 12, 13, 16];
$fallback = BASE_URL . '/asset/img/team_blank.png';

$found = leagues_by_ids($topIds);
$topCards = [];
foreach ($topIds as $id) {
	if (isset($found[$id])) $topCards[] = [$found[$id], league_url($id, $found[$id]['alt'])];
}

$groups = [];
foreach (leagues_by_entity() as $rows) {
	$items = [];
	foreach ($rows as $c) {
		if (!isset($found[$c['id']])) $items[] = [$c, league_url($c['id'], $c['alt'])];
	}
	if ($items) $groups[] = [$rows[0]['entity'], $items];
}
?>

<div class="d-flex flex-column">
	<div class="league-list-banner">
		<div class="container">
			<span class="banner-title">League</span>
			<p class="banner-subtitle"></p>
		</div>
	</div>
	<div class="lg:container">
		<div class="layout">
			<div class="league-list">
				<div class="d-flex flex-column gap-5">
					<h4>Top-5 League</h4>
					<div class="container">
						<div class="league-list-grid">
						<?php foreach ($topCards as [$c, $href]): compact('c', 'href', 'fallback'); ?>
							<a class="league-card" href="<?= e($href) ?>" style="<?= e(league_style($c['color'], $c['subcol'])) ?>">
								<img class="league-img" src="" onerror="this.onerror=null;this.src='<?= e($fallback) ?>'">
								<div class="league-name">
									<span><?= e($c['name']) ?></span>
								</div>
							</a>
						<?php endforeach; ?>
						</div>
					</div>
				</div>
				<div class="d-flex flex-column gap-5">
					<h4>Other League</h4>
					<ul class="league-list-group">
					<?php foreach ($groups as [$entity, $items]): ?>
						<li class="league-list-item">
							<div class="league-list-card">
								<div class="league-list-name">
									<img class="flag-sm" src="">
									<span><?= e($entity) ?></span>
								</div>
								<div class="league-list-link">
								<?php foreach ($items as [$c, $href]): ?>
									<a role="button" class="league-link" href="<?= e($href) ?>" style="<?= e(league_style($c['color'], $c['subcol'])) ?>">
										<div class="d-flex align-items-center gap-1">
											<img class="logo-sm" src="..." onerror="this.onerror=null;this.src='<?= e($fallback) ?>'">
											<span><?= e($c['name']) ?></span>
										</div>
									</a>
								<?php endforeach; ?>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>