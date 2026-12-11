<div class="lg:container">
	<div class="d-flex flex-column gap-5">
		<div class="d-flex align-items-center justify-content-between">
			<span class="fs-xl lh-1">Team Squad</span>
			<div class="button-date" aria-label="button season">
				<button class="btn-filter" id="buttonDate" type="button">
					<span>20xx/YY</span>
					<span class="material-icons-round">filter_list</span>
				</button>
			</div>
		</div>
		<div class="row row-cols-2 sm:row-cols-4 text-center g-7">
			<div class="col card">
				<div class="d-flex flex-column">
					<strong class="points">3</strong>
					<span class="status">GK</span>
				</div>
			</div>
			<div class="col card">
				<div class="d-flex flex-column">
					<strong class="points">8</strong>
					<span class="status">DF</span>
				</div>
			</div>
			<div class="col card">
				<div class="d-flex flex-column">
					<strong class="points">8</strong>
					<span class="status">MD</span>
				</div>
			</div>
			<div class="col card">
				<div class="d-flex flex-column">
					<strong class="points">8</strong>
					<span class="status">FW</span>
				</div>
			</div>
		</div>
		<div class="card" style="max-width: 500px; margin-top: .5rem;">
			<span class="card-title">Squad Profile</span>
			<div class="squad-information">
				<span>Average squad</span>
				<span>X</span>
				<span>Squad size</span>
				<span>Y</span>
			</div>
		</div>
	</div>

	<ul class="squad-list">
		<li class="squad-list-item">
			<div class="d-flex flex-column gap-4">
				<span class="fs-lg">Goalkeeper</span>
				<div class="squad-list-grid">
					<a class="card card-gk">
						<div class="squad-details">
							<div class="squad-number">
								<span class="material-icons">person</span>
								<span class="squad-info-number">99</span>
							</div>
							<div class="squad-info">
								<div class="squad-name">
									<span class="d-inline md:d-none">R. Hedges</span>
									<span class="d-none md:d-inline">Ryan Hedges</span>
								</div>
								<div class="squad-info-item">
									<span>Cartbridge</span>
									<span>&middot;</span>
									<span>Goalkeeper</span>
								</div>
							</div>
						</div>
					</a>
				</div>
			</div>
		</li>

		<li class="squad-list-item">
			<div class="d-flex flex-column gap-4">
				<span class="fs-lg">Defender</span>
				<div class="squad-list-grid">
					<div class="card card-df"></div>
				</div>
			</div>
		</li>

		<li class="squad-list-item">
			<div class="d-flex flex-column gap-4">
				<span class="fs-lg">Midfielder</span>
				<div class="squad-list-grid">
					<div class="card card-md"></div>
				</div>
			</div>
		</li>

		<li class="squad-list-item">
			<div class="d-flex flex-column gap-4">
				<span class="fs-lg">Forward</span>
				<div class="squad-list-grid">
					<div class="card card-fw"></div>
				</div>
			</div>
		</li>
	</ul>
</div>