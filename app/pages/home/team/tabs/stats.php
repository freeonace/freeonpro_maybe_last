<div class="lg:container">
	<div class="d-flex flex-column gap-5">
		<div class="d-flex align-items-center justify-content-between">
			<span class="fs-xl lh-1">Team Stats</span>
			<div class="filter-group" role="group" aria-label="buttonFilterSeason">
				<button class="btn-filter" type="button" data-dropdown-toggle="menuFilterSeason" aria-expanded="false">
					<span data-dropdown-label>2005/06</span>
					<span class="material-icons-round" aria-hidden="true" data-dropdown-icon>filter_list</span>
				</button>
				<div class="dropdown-menu" id="menuFilterSeason" hidden>
					<div class="dropdown-menu-item">
						<button class="dropdown-menu-btn" type="button" data-dropdown-select="2005/06">2005/06</button>
					</div>
				</div>
			</div>
		</div>
		<div class="d-flex flex-wrap align-items-center gap-3">
			<button class="btn-stats active" type="button">All Competition</button>
			<button class="btn-stats" type="button">League</button>
			<button class="btn-stats" type="button">Continental</button>
		</div>
	</div>

	<div class="row row-cols-1 lg:row-cols-2 g-5">
		<div class="col">
			<div class="card h-100">
				<span class="card-title">Scored and Conceded</span>
				<div class="stats-chart" style="--max: 15;">
					<div class="y-axis">
						<span>15</span><span>10</span><span>5</span><span>0</span>
					</div>
					<div class="stats-body">
						<div class="stats-bar">
							<?php for($x=1; $x <= 5; $x++): ?>
							<div class="stats-bar-info">
								<div class="a-bar" style="--value: 10;">
									<span>10</span>
								</div>
								<div class="b-bar" style="--value: 5;">
									<span>5</span>
								</div>
								<span class="stats-label">Match X</span>
							</div>
							<?php endfor; ?>
						</div>
					</div>
				</div>
				<div class="d-flex flex-wrap align-items-center justify-content-between column-gap-5">
					<div class="d-flex align-items-center gap-3">
						<div class="text-home">
							<div class="square">square</div>
							<span>Scored</span>
						</div>
						<div class="text-away">
							<div class="square">square</div>
							<span>Conceded</span>
						</div>
					</div>
					<span class="card-text-info">Last 5 matches</span>
				</div>
			</div>
		</div>

		<div class="col">
			<div class="card h-100">
				<span class="card-title">Match Records</span>
				<div class="d-flex flex-column gap-6">
					<div class="d-flex align-items-center justify-content-between">
						<div class="d-inline">
							<span>Win:</span>
							<span>10</span>
						</div>
						<div class="d-inline">
							<span>Draw:</span>
							<span>2</span>
						</div>
						<div class="d-inline">
							<span>Loss:</span>
							<span>4</span>
						</div>
					</div>
					<div class="d-flex flex-column gap-2">
						<div class="d-flex align-items-center justify-content-between">
							<strong>Home</strong>
							<span class="card-text-info">5W 1D 2L</span>
						</div>
						<div class="progression-bar">
							<div class="progress-w" style="--progress-w: 62.5%;">5W</div>
							<div class="progress-d" style="--progress-d: 12.5%;">1D</div>
							<div class="progress-l" style="--progress-l: 25%;">2L</div>
						</div>
					</div>
					<div class="d-flex flex-column gap-2">
						<div class="d-flex align-items-center justify-content-between">
							<strong>Away</strong>
							<span class="card-text-info">5W 1D 2L</span>
						</div>
						<div class="progression-bar">
							<div class="progress-w" style="--progress-w: 62.5%;">5W</div>
							<div class="progress-d" style="--progress-d: 12.5%;">1D</div>
							<div class="progress-l" style="--progress-l: 25%">2L</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>