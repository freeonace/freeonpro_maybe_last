<?php
function team_slug(?string $alt, ?string $name = null): string {
	$src = trim((string)$alt) !== '' ? $alt : $name;
	return slugify($src) ?: 'teams';
}

function team_info_url(int $id, ?string $alt = null, ?string $name = null, ?string $tab = null): string {
	$u = url('home', 'team') . '/' . $id . '/' . team_slug($alt, $name);
	return $tab ? $u . '/' . $tab : $u;
}

function team_by_id(int $id): ?array {
	$st = db()->prepare(
		'SELECT t.teamID AS id, t.teamName AS name, t.teamShort AS short, t.teamCity AS city, t.teamAlt AS alt, t.teamEst AS est,
		        t.teamColor AS color, t.teamSubCol AS subcol,
		        t.teamRegion AS region_id,
		        t.teamEntity AS entity_id,
		        r.regionName AS region,
		        e.entityName AS entity,
		        s.stadeName  AS stadium, s.stadeCapc AS capacity
		 FROM team t
		 LEFT JOIN region r ON r.regionID = t.teamRegion
		 LEFT JOIN stadium s ON s.stadeID = t.teamStade
		 LEFT JOIN entity e ON e.entityID = t.teamEntity
		 WHERE t.teamID = :id'
	);
	$st->execute(['id' => $id]);
	return $st->fetch() ?: null;
}

function team_leagues(): array {
	$rows = db()->query(
		"SELECT entityId AS id, entityName AS name
		 FROM entity
		 WHERE entityName LIKE '%League%'
		 AND entityID NOT IN (18,19,20,21)
		 ORDER BY entityName"
	)->fetchAll();
	return array_map(static fn(array $r): array => $r + ['slug' => slugify($r['name'])], $rows);
}

function team_league_by_slug(array $leagues, ?string $slug): ?array {
	if ($slug === null || $slug === '') return null;
	foreach ($leagues as $l) {
		if ($l['slug'] === $slug) return $l;
	}
	return null;
}

function team_sorts(): array {
	return [
		'id'     => 't.teamID',
		'name'   => 't.teamName, t.teamID',
		'entity' => 'e.entityName, t.teamName, t.teamID',
	];
}

function team_list(?int $entityId = null, string $sort = 'id'): array {
	$sorts = team_sorts();
	$order = $sorts[$sort] ?? $sorts['id'];

	$sql = 'SELECT t.teamID AS id, t.teamName AS name, t.teamAlt AS alt, t.teamShort AS short,
	               t.teamCity AS city, t.teamEntity AS entity_id,
	               t.teamColor AS color, t.teamSubCol AS subcol,
	               e.entityName AS entity,
	               s.stadeName AS stadium
	        FROM team t
	        LEFT JOIN entity e ON e.entityId = t.teamEntity
	        LEFT JOIN stadium s ON s.stadeID = t.teamStade';

	$params = [];
	if ($entityId !== null) {
		$sql .= ' WHERE t.teamEntity = :entity';
		$params['entity'] = $entityId;
	}

	$st = db()->prepare($sql . ' ORDER BY ' . $order);
	$st->execute($params);
	return $st->fetchAll();
}

function team_style(?string $color, ?string $subcol): string {
	return color_style($color, $subcol, 'team');
}