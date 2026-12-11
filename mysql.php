<?php
require_once __DIR__ . '/config.php';

function mysql_kapcsolat() {
    return new PDO(
        'mysql:host=' . MYSQL_HOST . ';dbname=' . MYSQL_DB . ';charset=utf8mb4',
        MYSQL_USER,
        MYSQL_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,]
    );
}

function mysql_gyakorlatok(PDO $pdo) {
    return $pdo->query('SELECT id, nev, izomcsoport FROM gyakorlatok ORDER BY nev')->fetchAll();
}

function mysql_edzes_mentes(PDO $pdo, $gyakorlatId, $suly, $ismetles) {
    $stmt = $pdo->prepare('INSERT INTO edzesek (gyakorlat_id, suly, ismetles) VALUES (?, ?, ?)');
    $stmt->execute([$gyakorlatId, $suly, $ismetles]);
}

function mysql_legutobbi_edzesek(PDO $pdo, $limit = 10) {
    $stmt = $pdo->prepare(
        'SELECT e.id, g.nev, e.suly, e.ismetles, e.datum
         FROM edzesek e
         JOIN gyakorlatok g ON g.id = e.gyakorlat_id
         ORDER BY e.datum DESC, e.id DESC
         LIMIT ?'
    );
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
