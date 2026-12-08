<?php
$fallback = $fallback ?? (BASE_URL . '/asset/img/team_blank.png');
?>
<a class="team-list-card" style="<?= e(team_style($t['color'], $t['subcol'])) ?>" href="<?= e(team_info_url((int)$t['id'], $t['alt'], $t['name'])) ?>">
	<div class="team-list-body">
		<img class="team-list-img"
			src="<?= e(team_logo((int)$t['id'])) ?>"
			alt=""
			loading="lazy"
			onerror="this.onerror=null;this.src='<?= e($fallback) ?>'">
		<div class="team-list-detail">
			<div class="team-list-name">
				<span><?= e($t['name']) ?></span>
			</div>
			<div class="team-list-location">
			<?php if (trim((string)$t['city']) !== ''): ?>
				<div class="team-list-city">
					<span class="material-symbols-outlined">location_city</span>
					<span><?= e($t['city']) ?></span>
				</div>
			<?php endif; ?>
			<?php if (trim((string)$t['stadium']) !== ''): ?>
				<div class="team-list-stade">
					<span class="material-symbols-outlined">stadium</span>
					<span class="stade-name"><?= e($t['stadium']) ?></span>
				</div>
			<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="team-list-bottom">
		<div class="team-list-bottom-1">
			<span>Team Details</span>
		</div>
		<div class="team-list-bottom-2">Coming Soon</div>
	</div>
</a>