<div class="d-flex flex-column">
	<div class="layout">
		<div class="lg:container">
			<div class="row g-3">
			<?php for ($i=1; $i <= 13; $i++):
				$pat = $i % 6;
				if ($pat == 1 || $pat == 2 ) {
					$colClass = 'col-12 md:col-3';
				} elseif ($pat == 3) {
					$colClass = 'col-12 md:col-6';
				} elseif ($pat == 4) {
					$colClass = 'col-12 md:col-6';
				} else {
					$colClass = 'col-12 md:col-3';
				}?>
				<div class="<?= $colClass ?>">
					<div class="card card-body h-100">
						<div>
							<span class="badge mb-2">Item #<?= $i ?></span>
							<h4 class="fw-bold">Bento <?= $i ?></h4>
						</div>
						<p class="mb-0 opacity-75">Testing for bento pattern-<?= $i ?>.</p>
						<a class="stretched-link" href=""></a>
					</div>
				</div>
			<?php endfor; ?>
			</div>
		</div>
	</div>
</div>