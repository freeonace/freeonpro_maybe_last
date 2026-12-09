<?php
$leagues  = team_leagues();

$lq      = $_GET['league'] ?? null;
$active  = team_league_by_slug($leagues, is_string($lq) ? $lq : null);
$slug    = $active['slug'] ?? null;
$search  = team_search_term($_GET['q'] ?? null);
$pq      = $_GET['page'] ?? '1';

$result  = team_page(
	$active ? (int)$active['id'] : null,
	$search,
	is_string($pq) && ctype_digit($pq) ? (int)$pq : 1
);
$teams   = $result['rows'];
$pg      = $result['page'];
$pages   = $result['pages'];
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
					<div class="d-flex flex-column gap-3" style="position: sticky; top: 0;">
						<form class="order-2 lg:order-1" id="teamSearchForm" method="get" action="<?= e(url('home', 'team')) ?>" role="search">
						<?php if ($slug): ?>
							<input type="hidden" name="league" value="<?= e($slug) ?>">
						<?php endif; ?>
							<label class="search-type">
								<span class="material-symbols-outlined search-icon">search</span>
								<input type="text" id="teamSearch" name="q" value="<?= e($search) ?>" placeholder="Search teams" autocomplete="off" data-min="<?= TEAM_SEARCH_MIN ?>">
								<a class="search-clear" id="teamSearchClear" role="button" href="<?= e(team_list_url($slug)) ?>" aria-label="Clear search"<?= $search === '' ? ' hidden' : '' ?> title="Clear">
									<i class="fa-solid fa-xmark"></i>
								</a>
							</label>
						</form>
						<div class="order-1 lg:order-2">
							<ul class="nav-search" id="teamTabs">
								<li class="nav-item">
									<button type="button" class="nav-link<?= $active ? '' : ' active' ?>" data-href="<?= e(team_list_url(null, $search)) ?>"<?= $active ? '' : ' aria-current="true"' ?>>All</button>
								</li>
								<?php foreach ($leagues as $l):
									$on = $active && (int)$active['id'] === (int)$l['id']; ?>
								<li class="nav-item">
									<button type="button" class="nav-link<?= $on ? ' active' : '' ?>" data-href="<?= e(team_list_url($l['slug'], $search)) ?>"<?= $on ? ' aria-current="true"' : '' ?>><?= e($l['name']) ?></button>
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
						<?php if ($pages > 1): ?>
						<nav aria-label="Team Page" id="teamPagination">
							<ul class="pagination">
								<li class="page-item<?= $pg <= 1 ? ' disabled' : '' ?>">
									<?php if ($pg > 1): ?>
									<a class="page-link" href="<?= e(team_list_url($slug, $search, $pg - 1)) ?>" aria-label="Previous">
										<span aria-hidden="true">&laquo;</span>
									</a>
									<?php else: ?>
									<span class="page-link" aria-hidden="true">&laquo;</span>
									<?php endif; ?>
								</li>
								<?php foreach (team_page_window($pg, $pages) as $n): ?>
									<?php if ($n === null): ?>
								<li class="page-item disabled"><span class="page-link">&hellip;</span></li>
									<?php else: ?>
								<li class="page-item<?= $n === $pg ? ' active' : '' ?>"<?= $n === $pg ? ' aria-current="page"' : '' ?>>
									<a class="page-link" href="<?= e(team_list_url($slug, $search, $n)) ?>"><?= $n ?></a>
								</li>
									<?php endif; ?>
								<?php endforeach; ?>
								<li class="page-item<?= $pg >= $pages ? ' disabled' : '' ?>">
									<?php if ($pg < $pages): ?>
									<a class="page-link" href="<?= e(team_list_url($slug, $search, $pg + 1)) ?>" aria-label="Next">
										<span aria-hidden="true">&raquo;</span>
									</a>
									<?php else: ?>
									<span class="page-link" aria-hidden="true">&raquo;</span>
									<?php endif; ?>
								</li>
							</ul>
						</nav>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>
		</div>
	</div>
</div>

<script src="<?= e(asset('js/teams.js')) ?>" defer></script>