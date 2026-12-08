<?php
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
						<?php for ($a=1; $a <=5; $a++) : ?>
							<a class="league-card" href="">
								<img class="league-img" src="...">
								<span class="league-name">League</span>
							</a>
						<?php endfor; ?>
						</div>
					</div>
				</div>
				<div class="d-flex flex-column gap-5">
					<h4>Other League</h4>
					<ul class="league-list-group">
					<?php for ($i=1; $i <= 10; $i++): ?>
						<li class="league-list-item">
							<div class="league-list-card">
								<div class="league-list-name">
									<img class="flag-sm" src="">
									<span>League</span>
								</div>
								<div class="league-list-link">
								<?php for ($e=1; $e <= 3; $e++): ?>
									<a role="button" class="btn-solid btn-sm" href="">A</a>
								<?php endfor; ?>
								</div>
							</div>
						</li>
					<?php endfor; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>