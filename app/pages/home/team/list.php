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
					<div class="team-list-layout">
						<div class="team-list-grid">
						<?php for ($i=1; $i <= 20; $i++): ?>
							<a class="team-list-card">
								<div class="team-list-body">
									<img class="team-list-img" src="">
									<div class="team-list-detail">
										<div class="team-list-name">
											<span>teamName</span>
										</div>
										<div class="team-list-location">
											<div class="team-list-city">
												<span class="material-symbols-outlined">location_city</span>
												<span>City</span>
											</div>
											<div class="team-list-stade">
												<span class="material-symbols-outlined">stadium</span>
												<span>Stadium</span>
											</div>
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
						<?php endfor; ?>
						</div>
						<nav aria-label="Team Page">
							<ul class="pagination">
								<li class="page-item">
									<a class="page-link" href="" aria-label="Previous">
										<span aria-hidden="true">&laquo;</span>
									</a>
								</li>
								<li class="page-item"><a class="page-link" href="#">1</a></li>
								<li class="page-item">
									<a class="page-link" href="" aria-label="Next">
										<span aria-hidden="true">&raquo;</span>
									</a>
								</li>
							</ul>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>