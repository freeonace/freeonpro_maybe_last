<?php
$leagues  = team_leagues();

$q       = $_GET['league'] ?? null;
$active  = team_league_by_slug($leagues, is_string($q) ? $q : null);
$teams   = team_list($active ? (int)$active['id'] : null);
?>

<div class="d-flex flex-column">
	<div class="team-list-banner">
		<div class="container">
			<span class="banner-title">Team</span>
			<p class="banner-subtitle"></p>
		</div>
	</div>
	<div class="lg:container">
		<div class="layout">
		<?php if (!$leagues): ?>
			<p class="info-error">No teams yet.</p>
		<?php else: ?>
			<div class="row g-9">
				<div class="col-12 lg:col-4 xl:col-3">
					<div class="d-flex flex-column gap-3">
						<div class="order-2 lg:order-1">
							<label class="search-type">
								<span class="material-symbols-outlined search-icon">search</span>
								<input type="text" id="teamSearch" placeholder="Search teams">
							</label>
						</div>
						<div class="order-1 lg:order-2">
							<ul class="nav-search" id="teamTabs">
								<li class="nav-item">
									<button class="nav-link<?= $active ? '' : ' active' ?>" data-league="" aria-selected="<?= $active ? 'false' : 'true' ?>">All</button>
								</li>
								<?php foreach ($leagues as $l): $on = $active && (int)$active['id'] === (int)$l['id'];?>
								<li class="nav-item">
									<button class="nav-link<?= $on ? ' active' : '' ?>" data-league="<?= e($l['slug']) ?>" aria-selected="<?= $on ? 'true' : 'false' ?>"><?= e($l['name']) ?></button>
								</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-12 lg:col-8 xl:col-9">
					<div class="team-list-layout">
						<div id="teamResults">
						<?php if (!$teams): ?>
							<p class="info-error">No teams found.</p>
						<?php else: ?>
							<div class="team-list-grid">
							<?php foreach ($teams as $t): ?>
								<?php component('card-teams', compact('t')); ?>
							<?php endforeach; ?>
							</div>
						<?php endif; ?>
						</div>
						<nav aria-label="Team Page">
							<ul class="pagination">
								<li class="page-item">
									<button class="page-link" aria-label="Previous">
										<span aria-hidden="true">&laquo;</span>
									</button>
								</li>
								<li class="page-item">
									<button class="page-link">1</button>
								</li>
								<li class="page-item">
									<button class="page-link" aria-label="Next">
										<span aria-hidden="true">&raquo;</span>
									</button>
								</li>
							</ul>
						</nav>
					</div>
				</div>
			</div>
		<?php endif; ?>
		</div>
	</div>
</div>

<script src="<?= e(asset('js/teams.js')) ?>" defer></script>