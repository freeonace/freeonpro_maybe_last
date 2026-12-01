<?php
return [
	'sections'	=> [
		'home'			=> ['label' => 'SFC ONE', 'name' => 'One', 'icon' => 'home', 'group' => 'home'],

		'nations'		=> ['label' => 'SFC NATIONS', 'name' => 'Nations' , 'icon' => 'flag_circle', 'group' => 'nations', 'comp' => 5],

		'continental'	=> ['label' => 'SFC CONTINENTAL', 'name' => 'Continental', 'icon' => 'public', 'group' => 'competition', 'comp' => 1],

		'challenge'		=> ['label' => 'SFC CHALLENGE', 'name' => 'Challenge', 'icon' => 'globe', 'group' => 'competition', 'comp' => 2],

		'champions'		=> ['label' => 'SFC CHAMPIONS', 'name' => 'Champions', 'icon' => 'stars', 'group' => 'champions', 'comp' => 3],

		// Users
		'account'		=> ['label' => 'ACCOUNT', 'name' => 'Account', 'icon' => 'fa-user', 'group' => 'account', 'hidden' => true],
		'admin'			=> ['label' => 'ADMIN', 'name' => 'Admin', 'icon' => 'fa-user-shield', 'group' => 'admin', 'hidden' => true],

	],
	'groups' => [
		'home'		=> [
			'about' => 'About', 'association' => 'Association', 'news' => 'News', 'store' => 'Store',
		],

		'nations'	=> [
			'matches' => 'Matches', 'standings' => 'Standings', 'team-stats' => 'Team & Stats',
		],

		'competition'	=> [
			'draw' => 'Draw', 'table' => 'Table', 'stats' => 'Stats', 'history' => 'History',
		],

		'champions'		=> ['match' => 'Match', 'history' => 'History'],

		// Users
		'account'	=> ['signin' => 'Sign In', 'signup' => 'Sign Up', 'signout' => 'Sign Out', 'icon' => 'Change Icon'],
		'admin'		=> [],
	],
	
	'args' => [
	],

	// Perubahan menu saat admin login (lihat menu_for_user() di data/users.php).
	//   replace: timpa tampilan section; 'url' = section tujuan link (key section tetap, jadi alamat publiknya tidak berubah)
	//   hide:    section yang disembunyikan dari sidebar, mis. ['world-cup']
	//   groups:  sub-menu suatu group, mis. 'admin' => ['teams' => 'Teams'] (butuh pages/admin/teams.php)
	'admin_menu' => [
		'add' => [
			'admin-team'   => ['label' => 'TEAMS',   'name' => 'Teams',   'icon' => 'fa-shield-halved', 'group' => 'admin-team'],

			'admin-player' => ['label' => 'PLAYERS', 'name' => 'Players', 'icon' => 'fa-user-gear', 'group' => 'admin-player'],

			'admin-fixture' => ['label' => 'FIXTURES', 'name' => 'Fixtures', 'icon' => 'fa-calendar', 'group' => 'admin-fixture'],

			'admin-competition' => ['label' => 'COMPETITIONS', 'name' => 'Competitions', 'icon' => 'fa-people-group', 'group' => 'admin-competition'],

			'admin-transfer' => ['label' => 'TRANSFERS', 'name' => 'Transfers', 'icon' => 'fa-handshake', 'group' => 'admin-transfer'],
		],
		'replace' => [
			'home' => ['label' => 'ADMIN', 'name' => 'Admin', 'icon' => 'fa-user-group', 'url' => 'admin'],
		],
		'hide'    => ['home', 'nations', 'continental', 'challenge', 'champions'],
		'groups'  => [
			'admin' => [
				'dashboard' => 'Dashboard', 'users' => 'Users', 'chat' => 'Chat',
			],
		],
	],
];