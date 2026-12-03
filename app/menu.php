<?php
return [
	'sections'	=> [
		'home'			=> ['label' => 'Home', 'name' => 'One', 'brand' => 'One', 'icon' => 'home', 'group' => 'home'],

		'nations'		=> ['label' => 'Nations', 'name' => 'Nations', 'brand' => 'Nat', 'icon' => 'flag_circle', 'group' => 'nations', 'comp' => 5],

		'continental'	=> ['label' => 'Continental', 'name' => 'Continental', 'brand' => 'Cnt', 'icon' => 'public', 'group' => 'competition', 'comp' => 1],

		'challenge'		=> ['label' => 'Challenge', 'name' => 'Challenge', 'brand' => 'Chl', 'icon' => 'globe', 'group' => 'competition', 'comp' => 2],

		'champions'		=> ['label' => 'Champions', 'name' => 'Champions', 'brand' => 'Chm', 'icon' => 'stars', 'group' => 'champions', 'comp' => 3],

		// Users
		'account'		=> ['label' => 'ACCOUNT', 'name' => 'Account', 'icon' => 'fa-user', 'group' => 'account', 'hidden' => true],
		'admin'			=> ['label' => 'ADMIN', 'name' => 'Admin', 'icon' => 'fa-user-shield', 'group' => 'admin', 'hidden' => true],

	],
	'groups' => [
		'home'		=> [
			'association' => 'Association', 'team' => 'Team', 'league' => 'League', 'fixture' => 'Fixture', 'player' => 'Player', 'news' => 'News',
		],

		'nations'	=> [
			'matches' => 'Matches', 'standings' => 'Standings', 'team-stats' => 'Team & Stats', 'news' => 'News',
		],

		'competition'	=> [
			'draw' => 'Draw', 'table' => 'Table', 'team-stats' => 'Team & Stats', 'history' => 'History', 'news' => 'News',
		],

		'champions'		=> ['matches' => 'Matches', 'history' => 'History', 'news' => 'News',],

		// Users
		'account'	=> ['signin' => 'Sign In', 'signup' => 'Sign Up', 'signout' => 'Sign Out', 'icon' => 'Change Icon'],
		'admin'		=> [],
	],
	
	'args' => [
	],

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