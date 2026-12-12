<?php
$tabs = ['overview' => 'Overview', 'squad' => 'Squad', 'stats' => 'Stats', 'history' => 'History', 'matches' => 'Matches'];

$teamId = ctype_digit($args[0] ?? '') ? (int)$args[0] : 0;
$team   = $teamId ? team_by_id($teamId) : null;
$tab    = $args[2] ?? 'overview';

if (!$team || !isset($tabs[$tab])) {
	page_title('Not found');
	require APP . '/pages/errors/404.php';
	return;
}

if (($args[1] ?? '') !== team_slug($team['alt'], $team['name']) || ($tab === 'overview' && isset($args[2]))) {
	header('Location: ' . team_info_url($teamId, $team['alt'], $team['name'], $tab === 'overview' ? null : $tab), true, 302);
	exit;
}

page_title($team['name']);

$fallback = BASE_URL . '/asset/img/team_blank.png';
$estYear = substr((string)$team['est'], 0, 4);
$estYear = ($estYear !== '' && $estYear !== '0000') ? $estYear : null;
$stadium = trim((string)$team['stadium']);
$seats   = (int)$team['capacity'] > 0 ? number_format((int)$team['capacity'], 0, ',') : null;
$estTs  = $estYear !== null ? strtotime((string)$team['est']) : false;
$estTxt = $estTs ? date('j F Y', $estTs) : null;
$age    = $estTs ? (new DateTime('@' . $estTs))->diff(new DateTime())->y : null;
?>

<div class="d-flex flex-column" style="<?= e(team_style($team['color'], $team['subcol'])) ?>">
	<div class="team-detail-banner">
		<div class="lg:container">
			<div class="team-detail-content">
				<div class="team-detail-logo">
					<div class="team-detail-star"></div>
					<div class="team-detail-img">
						<img src="<?= e(team_logo((int)$team['id'])) ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?= e($fallback) ?>'">
					</div>
				</div>
				<div class="team-detail-info">
					<div class="team-detail-name">
						<span class="team-alt"><?= e($team['alt']) ?></span>
						<span class="team-name"><?= e($team['name']) ?></span>
						<span class="team-short">(<?= e($team['short']) ?>)</span>
					</div>
					<div class="team-detail-meta">
						<span class="team-detail-comp"><?= e($team['entity']) ?></span>
					</div>
				</div>
			</div>
			<div class="team-detail-nav" aria-label="Team sections">
				<ul class="nav-team">
				<?php foreach ($tabs as $key => $label): $on = ($key === $tab); ?>
					<li class="nav-item">
						<a class="nav-link<?= $on ? ' active' : '' ?>"<?= $on ? ' aria-current="page"' : '' ?> href="<?= e(team_info_url($teamId, $team['alt'], $team['name'], $key === 'overview' ? null : $key)) ?>"><?= e($label) ?></a>
					</li>
				<?php endforeach; ?>
				</ul>
				<div class="team-detail-button">
					<label class="user-fav">
						<input type="checkbox" disabled>
						<span class="material-icons-outlined">favorite</span>
					</label>
					<div class="team-detail-close">
						<a class="close-btn" role="button" href="<?= e(url('home', 'team')) ?>">Back to menu</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="team-detail">
		<div class="team-nav">
			<ul class="nav-team-sub">
			<?php foreach ($tabs as $key => $label): $on = ($key === $tab); ?>
				<li class="nav-item">
					<a class="nav-link<?= $on ? ' active' : '' ?>"<?= $on ? ' aria-current="page"' : '' ?> href="<?= e(team_info_url($teamId, $team['alt'], $team['name'], $key === 'overview' ? null : $key)) ?>"><?= e($label) ?></a>
				</li>
			<?php endforeach; ?>
			</ul>
		</div>
		<div class="detail">
			<?php require __DIR__ . "/tabs/$tab.php"; ?>
			<!--<div class="team-sponsor">
				<div class="container">
					<div class="d-flex flex-wrap align-items-center justify-content-center gap-5 text-center">
					<?php for($s=1; $s <= 8; $s++): ?>
						<div class="sponsor">
							<img src="">
							<span>Sponsor <?= $s ?></span>
						</div>
					<?php endfor; ?>
					</div>
				</div>
			</div>-->
		</div>
	</div>

	<script>
		document.addEventListener('DOMContentLoaded', () => {
			document.querySelectorAll('.team-nav').forEach(nav => {
				const active = nav.querySelector('.nav-link.active');
				if (!active) return;

				const navRect = nav.getBoundingClientRect();
				const itemRect = active.getBoundingClientRect();
				const offset = itemRect.left - navRect.left - (navRect.width - itemRect.width) / 2;

				nav.scrollLeft += offset;
			});
		});
	</script>
</div>