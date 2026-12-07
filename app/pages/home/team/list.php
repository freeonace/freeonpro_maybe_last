<?php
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
							<ul class="nav-search">
								<li class="nav-item">
									<a class="nav-link active" href="">All</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="">Cartbridge League</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-12 lg:col-8 xl:col-9">
					<div class="team-list-grid">
					<?php for ($i=1; $i <= 20; $i++): ?>
						<div class="card card-body">A</div>
					<?php endfor; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>