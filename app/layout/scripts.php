<script>
	document.addEventListener('DOMContentLoaded', () => {
		const root       = document.documentElement;
		const navMenu    = document.querySelector('.navigation-menu');
		const toggleBtn  = document.querySelector('.nav-toggle');
		const toggleMenu = document.querySelector('.navigation-toggle');
		if (!navMenu || !toggleBtn || !toggleMenu) return;

		const icon    = toggleBtn.querySelector('.material-symbols-outlined');
		const desktop = window.matchMedia('(min-width: 768px)');

		toggleMenu.inert = true;
		toggleBtn.setAttribute('aria-expanded', 'false');

		new ResizeObserver(() => {
			root.style.setProperty('--nav-height', navMenu.offsetHeight + 'px');
		}).observe(navMenu);

		function setMenu(open) {
			toggleMenu.style.setProperty(
				'--nav-toggle-height',
				open ? 'calc(100dvh - var(--nav-height))' : '0'
			);
			toggleMenu.inert = !open;
			root.classList.toggle('nav-open', open);
			toggleBtn.setAttribute('aria-expanded', String(open));
			icon.textContent = open ? 'menu_open' : 'menu';
		}

		toggleBtn.addEventListener('click', () => {
			setMenu(!root.classList.contains('nav-open'));
		});

		desktop.addEventListener('change', (e) => {
			if (e.matches) setMenu(false);
		});

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape') setMenu(false);
		});
	});
</script>