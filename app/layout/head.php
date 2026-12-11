<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(page_title() ?? $title) ?> | <?= e(site('name').site('site')) ?></title>
<link rel="icon" type="image/x-icon" href="<?= asset('favicon.ico') ?>" sizes="any">

<script>
	(function () {
		var pref = 'system';
		try { pref = localStorage.getItem('theme') || 'system'; } catch (e) {}
		var dark = pref === 'dark' ||
		(pref === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
		var root = document.documentElement;
		root.setAttribute('data-theme-pref', pref);
		root.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
		root.style.colorScheme = dark ? 'dark' : 'light';
	})();
</script>

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet" />
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet" />
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@100..900&family=Manrope:wght@200..800&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>

<link rel="stylesheet" href="<?= asset('/css/default.css') ?>">
<link rel="stylesheet" href="<?= asset('/css/teams.css') ?>">
<link rel="stylesheet" href="<?= asset('/css/landing.css') ?>">
<link rel="stylesheet" href="<?= asset('/css/bootstrap_edit.css') ?>">