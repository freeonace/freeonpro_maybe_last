(function () {
	'use strict';

	if (window.__teamListBound) return;
	window.__teamListBound = true;

	function init() {
		const tabs    = document.getElementById('teamTabs');
		const results = document.getElementById('teamResults');
		const form    = document.getElementById('teamSearchForm');
		const input   = document.getElementById('teamSearch');
		const clear   = document.getElementById('teamSearchClear');

		if (!tabs || !results) {
			if (tabs || results) console.warn('[teams.js] #' + (tabs ? 'teamResults' : 'teamTabs') + ' tidak ditemukan; periksa id di list.php');
			return;
		}

		const REGIONS = [tabs, results];
		const MIN     = parseInt(input && input.dataset.min, 10) || 4;
		const DELAY   = 350;

		let ctrl   = null;
		let timer  = null;
		let wanted = currentQ();

		function currentQ() {
			return new URL(location.href).searchParams.get('q') || '';
		}

		function term(v) {
			v = v.replace(/\s+/g, ' ').trim();
			return Array.from(v).length >= MIN ? v : '';
		}

		function canon(href) {
			const u = new URL(href, location.href);
			u.searchParams.sort();
			return u.pathname + '?' + u.searchParams.toString();
		}

		function plainClick(e) {
			return e.button === 0 && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey;
		}

		function syncClear() {
			if (clear && input) clear.hidden = term(input.value) === '';
		}

		function revealActiveTab() {
			const a = tabs.querySelector('.nav-link.active');
			if (a) a.scrollIntoView({ block: 'nearest', inline: 'center' });
		}

		function syncPagination(doc) {
			const cur  = document.getElementById('teamPagination');
			const next = doc.getElementById('teamPagination');
			if (next && cur) cur.replaceWith(next);
			else if (next)   results.after(next);
			else if (cur)    cur.remove();
		}

		async function go(href, mode, toTop) {
			const url = new URL(href, location.href);

			if (ctrl) ctrl.abort();
			const mine = ctrl = new AbortController();
			results.setAttribute('aria-busy', 'true');

			try {
				const res = await fetch(url, { signal: mine.signal });
				if (!res.ok) throw new Error('HTTP ' + res.status);

				const doc   = new DOMParser().parseFromString(await res.text(), 'text/html');
				const fresh = REGIONS.map(function (el) { return doc.getElementById(el.id); });
				if (fresh.some(function (f) { return !f; })) throw new Error('bagian halaman tidak ditemukan');

				REGIONS.forEach(function (el, i) { el.replaceChildren(...fresh[i].childNodes); });
				syncPagination(doc);

				if (mode === 'push')         history.pushState(null, '', url);
				else if (mode === 'replace') history.replaceState(null, '', url);

				revealActiveTab();
				if (toTop) window.scrollTo({ top: 0 });
			} catch (err) {
				if (err.name === 'AbortError') return;
				location.href = url;
			} finally {
				if (ctrl === mine) results.removeAttribute('aria-busy');
			}
		}

		tabs.addEventListener('click', function (e) {
			const btn = e.target.closest('button.nav-link');
			if (!btn || !tabs.contains(btn) || !btn.dataset.href) return;
			if (canon(btn.dataset.href) === canon(location.href)) return;

			tabs.querySelectorAll('.nav-link').forEach(function (x) {
				const on = x === btn;
				x.classList.toggle('active', on);
				if (on) x.setAttribute('aria-current', 'true'); else x.removeAttribute('aria-current');
			});
			go(btn.dataset.href, 'push', false);
		});

		document.addEventListener('click', function (e) {
			const a = e.target.closest('#teamPagination a.page-link');
			if (!a || e.defaultPrevented || !plainClick(e)) return;

			e.preventDefault();
			if (canon(a.href) === canon(location.href)) return;
			go(a.href, 'push', true);
		});

		function search() {
			clearTimeout(timer);
			const t = term(input.value);
			if (t === wanted) return;
			wanted = t;

			const u = new URL(location.href);
			if (t) u.searchParams.set('q', t); else u.searchParams.delete('q');
			u.searchParams.delete('page');
			go(u, 'replace', false);
		}

		if (form && input) {
			input.addEventListener('input', function () {
				syncClear();
				clearTimeout(timer);
				timer = setTimeout(search, DELAY);
			});

			form.addEventListener('submit', function (e) {
				e.preventDefault();
				search();
			});

			if (clear) {
				clear.addEventListener('click', function (e) {
					if (e.defaultPrevented || !plainClick(e)) return;
					e.preventDefault();
					input.value = '';
					syncClear();
					search();
					input.focus();
				});
			}
		}

		addEventListener('popstate', function () {
			wanted = currentQ();
			if (input) { input.value = wanted; syncClear(); }
			go(location.href, 'none', false);
		});

		syncClear();
		revealActiveTab();
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();