<div class="lg:container">
	<h3><?= e($team['name']) ?> Overview</h3>
	<div class="stats-row row row-cols-2 sm:row-cols-4 text-center g-5">
		<div class="col card">
			<div class="d-flex flex-column">
				<strong class="points">8</strong>
				<span class="status">Play</span>
			</div>
		</div>
		<div class="col card">
			<div class="d-flex flex-column">
				<strong class="points">8</strong>
				<span class="status">Win</span>
			</div>
		</div>
		<div class="col card">
			<div class="d-flex flex-column">
				<strong class="points">+8</strong>
				<span class="status">Diff.</span>
			</div>
		</div>
		<div class="col card">
			<div class="d-flex flex-column">
				<strong class="points">8</strong>
				<span class="status">Points</span>
			</div>
		</div>
	</div>

	<div class="form-row row row-cols-1 md:row-cols-2 g-5">
		<div class="col card">A</div>
		<div class="col card">
			<span class="card-title"><?= e($team['alt']) ?> Form</span>
		</div>
	</div>

	<div class="standing-row">
		<div class="card">
			<div class="card-title">
				<span class="d-none md:d-inline"><?= e($team['name']) ?> Tables</span>
				<span class="d-inline md:d-none"><?= e($team['alt']) ?> Tables</span>
			</div>
			<div class="table-responsive">
				<table class="table table-detail">
					<thead>
						<tr>
							<th>Pos</th><th>Team</th><th>Pts</th><th>W</th><th>D</th>
							<th>L</th><th>GF</th><th>GA</th><th>Diff</th><th>M</th>
						</tr>
					</thead>
					<tbody>
					<?php for ($t=1; $t<=5; $t++): ?>
						<tr>
							<td><?= $t ?></td>
							<td>Team <?= $t ?></td>
							<td>0</td><td>0</td><td>0</td><td>0</td>
							<td>0</td><td>0</td><td>0</td><td>0</td>
						</tr>
					<?php endfor; ?>
					</tbody>
				</table>
			</div>
			<a class="card-link" href="">See full tables</a>
		</div>
	</div>
</div>
<!--<div class="lg:container">
	<div class="row g-5">
		<div class="col-12 lg:col-8 xl:col-9 order-2 lg:order-1">
			<div class="d-flex flex-column gap-5">
				<div class="row row-cols-1 xl:row-cols-2 g-5">
					<div class="col card matches">
						<div class="d-flex flex-column gap-3">
							<small class="d-inline">Next match &middot; <?= e($team['entity']) ?></small>
							<div class="team-matches">teamAlt vs teamAlt</div>
							<div class="d-flex justify-content-between align-items-center">
								<span class="d-inline">Sat, Nov 14 &hyphen; 20:00</span>
								<a role="button" class="btn-theme">Detail</a>
							</div>
						</div>
					</div>
					<div class="col card">
						<div class="card-title"><?= e($team['alt']) ?> Form</div>
						<div class="form-grid">
						<?php for($y=1; $y<=5; $y++): ?>
							<div class="form-l">
								<strong>L</strong>
								<small>1-0</small>
							</div>
						<?php endfor; ?>
						</div>
					</div>
				</div>

				<div class="row row-cols-2 sm:row-cols-4 xl:row-cols-4 text-center g-5">
					<div class="col card">
						<div class="d-flex flex-column">
							<strong class="points">8</strong>
							<span class="status">Play</span>
						</div>
					</div>
					<div class="col card">
						<div class="d-flex flex-column">
							<strong class="points">8</strong>
							<span class="status">Win</span>
						</div>
					</div>
					<div class="col card">
						<div class="d-flex flex-column">
							<strong class="points">+8</strong>
							<span class="status">Diff.</span>
						</div>
					</div>
					<div class="col card">
						<div class="d-flex flex-column">
							<strong class="points">8</strong>
							<span class="status">Points</span>
						</div>
					</div>
				</div>

				<div class="row row-cols-1 g-5">
				<?php for($m=1; $m<=5; $m++): ?>
					<div class="col">A</div>
				<?php endfor; ?>
				</div>
			</div>
		</div>

		<aside class="col-12 lg:col-4 xl:col-3 order-1 lg:order-2">
			<div class="d-flex flex-column gap-5 aside">
				<div class="card">
					<div class="card-title">About <?= e($team['alt']) ?></div>
					<div>
						<p class="text-justify"><?= e($team['name']) ?> is a football club based in <?= e($team['city']) ?>, <?= e($team['region']) ?>. <?= e($team['alt']) ?> competes in the <?= e($team['entity']) ?> and was established on 12 March 2004.</p>
					</div>
					<div class="detail-information">
						<?php if ($stadium !== ''): ?>
						<span>Stadium</span>
						<span><?= e($team['stadium']) ?></span>
						<?php endif; ?>

						<?php if ($seats !== null): ?>
						<span>Capacity</span>
						<span><?= e($seats) ?> seats</span>
						<?php endif; ?>

						<?php if (trim((string)$team['city']) !== ''): ?>
						<span>City</span>
						<span><?= e($team['city']) ?></span>
						<?php endif; ?>

						<?php if ($estTxt !== null): ?>
						<span>Founded</span>
						<span><?= e($estTxt) ?> (<?= (int)$age ?> Years)</span>
						<?php endif; ?>

						<span>Club color</span>
						<div class="d-flex gap-2 align-items-center">
							<div class="team-color"></div>
							<div class="team-color-sub"></div>
						</div>
					</div>
				</div>

				<div class="card">
					<div class="card-title">Team Tables</div>
					<div>A</div>
					<a class="card-link" href="">See all tables</a>
				</div>
			</div>
		</aside>
	</div>
</div>
-->