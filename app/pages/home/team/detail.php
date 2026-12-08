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

$fallback = BASE_URL . '/asset/img/team/default.png';
?>

<div class="d-flex flex-column" style="<?= e(team_style($team['color'], $team['subcol'])) ?>">
	<div class="team-detail-banner">
		<div class="lg:container">
			<span>A1</span>
			<div class="team-detail-nav" aria-label="Team sections">
				<ul class="nav-team">
				<?php foreach ($tabs as $key => $label): $on = ($key === $tab); ?>
					<li class="nav-item">
						<a class="nav-link<?= $on ? ' active' : '' ?>"<?= $on ? ' aria-current="page"' : '' ?> href="<?= e(team_info_url($teamId, $team['alt'], $team['name'], $key === 'overview' ? null : $key)) ?>"><?= e($label) ?></a>
					</li>
				<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
	<div class="team-detail">
		<div class="team-nav">A1</div>
		<div class="layout">
			<?php require __DIR__ . "/tabs/$tab.php"; ?>
		</div>
	</div>
</div>