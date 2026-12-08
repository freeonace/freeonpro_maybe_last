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

			results.replaceChildren(...fresh.childNodes); if (push) history.pushState({ league: slug }, '', url);
		} catch (err) {
			if (err.name === 'AbortError') return; location.href = url;
		} finally {
			if (ctrl === mine) results.removeAttribute('aria-busy');
		}
	}

	tabs.addEventListener('click', function (e) {
		const btn = e.target.closest('.nav-link');
		if (!btn || !tabs.contains(btn)) return; const slug = btn.dataset.league || '';
		if (slug === current()) return; load(slug, true);
	});

	addEventListener('popstate', function () {
		load(current(), false);
	});
})();