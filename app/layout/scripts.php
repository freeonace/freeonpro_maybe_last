<script>
		(function () {
		var root = document.documentElement;
		var items = document.querySelectorAll('[data-theme-value]');
		var mq = matchMedia('(prefers-color-scheme: dark)');

		function apply(pref) {
			var dark = pref === 'dark' || (pref === 'system' && mq.matches);
			root.setAttribute('data-theme-pref', pref);
			root.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
			root.style.colorScheme = dark ? 'dark' : 'light';
			items.forEach(function (el) {
				var on = el.dataset.themeValue === pref;
				el.classList.toggle('active', on);
				if (on) el.setAttribute('aria-current', 'true');
				else el.removeAttribute('aria-current');
			});
		}

		items.forEach(function (el) {
			el.addEventListener('click', function () {
				var pref = el.dataset.themeValue;
				try { localStorage.setItem('theme', pref); } catch (err) {}
				apply(pref);
			});
		});

		mq.addEventListener('change', function () {
			if (root.getAttribute('data-theme-pref') === 'system') apply('system');
		});

		addEventListener('storage', function (e) {
			if (e.key === 'theme') apply(e.newValue || 'system');
		});

		addEventListener('pageshow', function (e) {
			if (!e.persisted) return;
			var p = 'system';
			try { p = localStorage.getItem('theme') || 'system'; } catch (err) {}
			apply(p);
		});

		apply(root.getAttribute('data-theme-pref') || 'system');

		addEventListener('load', function () {
			requestAnimationFrame(function () {
				requestAnimationFrame(function () { root.classList.add('ready'); });
			});
		});

		var interacted = false;
		['pointerdown', 'keydown'].forEach(function (t) {
			addEventListener(t, function () { interacted = true; }, true);
		});
		var menuEl = document.querySelector('.menu');
		if (menuEl) {
			new MutationObserver(function () {
				if (menuEl.classList.contains('show') && !interacted) {
					console.warn('[menu] open', {
						ms: Math.round(performance.now()),
						readyState: document.readyState,
						ready: root.classList.contains('ready')
					});
				}
			}).observe(menuEl, { attributes: true, attributeFilter: ['class'] });
		}
	})();
</script>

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

<script>
	document.addEventListener('DOMContentLoaded', () => {
		const wrap = document.querySelector('.theme-toggle');
		if (!wrap) return;

		const btn   = wrap.querySelector('.theme-toggle-btn');
		const panel = wrap.querySelector('.theme-toggle-menu');

		function setOpen(open) {
			btn.setAttribute('aria-expanded', String(open));
			panel.hidden = !open;
		}

		btn.addEventListener('click', () => {
			setOpen(btn.getAttribute('aria-expanded') !== 'true');
		});

		panel.addEventListener('click', (e) => {
			if (e.target.closest('button')) setOpen(false);
		});

		document.addEventListener('click', (e) => {
			if (!wrap.contains(e.target)) setOpen(false);
		});

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape') { setOpen(false); btn.focus(); }
		});
	});
</script>

<script>
	(() => {
		const DURATION = 200;
		let active = null;

		function swapIcon(btn, name) {
			const icon = btn.querySelector('[data-dropdown-icon]');
			if (!icon || icon.textContent.trim() === name) return;
			icon.classList.add('is-swapping');
			setTimeout(() => {
				icon.textContent = name;
				icon.classList.remove('is-swapping');
			}, DURATION / 2);
		}

		function position(btn, menu) {
			const r = btn.getBoundingClientRect();
			const w = menu.offsetWidth;
			let left = btn.dataset.dropdownAlign === 'end' ? r.right - w : r.left;
			left = Math.max(8, Math.min(left, window.innerWidth - w - 8));
			menu.style.top = `${r.bottom + 6}px`;
			menu.style.left = `${left}px`;
		}

		function open(btn) {
			const menu = document.getElementById(btn.dataset.dropdownToggle);
			if (!menu) return;
			if (active) close();

			const icon = btn.querySelector('[data-dropdown-icon]');
			if (icon && !btn.dataset.iconOpen) btn.dataset.iconOpen = icon.textContent.trim();

			menu.hidden = false;
			requestAnimationFrame(() => menu.classList.add('is-open'));
			btn.setAttribute('aria-expanded', 'true');
			swapIcon(btn, btn.dataset.iconClose || 'close');
			active = { btn, menu };
		}

		function close() {
			if (!active) return;
			const { btn, menu } = active;
			active = null;
			menu.classList.remove('is-open');
			btn.setAttribute('aria-expanded', 'false');
			swapIcon(btn, btn.dataset.iconOpen || 'filter_list');
			setTimeout(() => {
				if (!menu.classList.contains('is-open')) menu.hidden = true;
			}, DURATION);
		}

		document.addEventListener('click', (e) => {
			const btn = e.target.closest('[data-dropdown-toggle]');
			if (btn) {
				active && active.btn === btn ? close() : open(btn);
				return;
			}
			if (!active) return;

			const opt = e.target.closest('[data-dropdown-select]');
			if (opt && active.menu.contains(opt)) {
				const text = opt.textContent.trim();
				const label = active.btn.querySelector('[data-dropdown-label]');
				if (label) label.textContent = text;

				active.menu.dispatchEvent(new CustomEvent('dropdown:select', {
					bubbles: true,
					detail: { value: opt.dataset.dropdownSelect, label: text }
				}));
				close();
				return;
			}
			if (!active.menu.contains(e.target) || e.target.closest('[data-dropdown-close]')) close();
		});

		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && active) {
				active.btn.focus();
				close();
			}
		});

		window.addEventListener('scroll', () => active && position(active.btn, active.menu), true);
		window.addEventListener('resize', () => active && position(active.btn, active.menu));
	})();
</script>
<!--
<script>
	(function () {
		'use strict';

		const tabs    = document.getElementById('teamTabs');
		const results = document.getElementById('teamResults');
		if (!tabs || !results) return;

		const buttons = Array.from(tabs.querySelectorAll('.nav-link'));
		let ctrl = null;

		function current() {
			const slug = new URL(location.href).searchParams.get('league') || '';
			return buttons.some(function (b) { return b.dataset.league === slug; }) ? slug : '';
		}

		function setActive(slug) {
			buttons.forEach(function (btn) {
				const on = btn.dataset.league === slug;
				btn.classList.toggle('active', on);
				btn.setAttribute('aria-selected', String(on));
				if (on) btn.scrollIntoView({ block: 'nearest', inline: 'nearest' });
			});
		}

		async function load(slug, push) {
			const url = new URL(location.href);
			if (slug) url.searchParams.set('league', slug);
			else url.searchParams.delete('league');

			if (ctrl) ctrl.abort(); const mine = ctrl = new AbortController();

			setActive(slug);
			results.setAttribute('aria-busy', 'true');

			try {
				const res = await fetch(url, {
					signal: mine.signal,
					headers: { 'X-Requested-With': 'fetch' },
				});
				if (!res.ok) throw new Error('HTTP ' + res.status);

				const doc   = new DOMParser().parseFromString(await res.text(), 'text/html');
				const fresh = doc.getElementById('teamResults');
				if (!fresh) throw new Error('#teamResults not found');

				results.replaceChildren(...fresh.childNodes);
				if (push) history.pushState({ league: slug }, '', url);
			} catch (err) {
				if (err.name === 'AbortError') return;
				location.href = url;
			} finally {
				if (ctrl === mine) results.removeAttribute('aria-busy');
			}
		}

		tabs.addEventListener('click', function (e) {
			const btn = e.target.closest('.nav-link');
			if (!btn || !tabs.contains(btn)) return;

			const slug = btn.dataset.league || '';
			if (slug === current()) return;
			load(slug, true);
		});

		addEventListener('popstate', function () {
			load(current(), false);
		});
	})();
</script>
-->