<?php
require_once __DIR__ . '/config.php';


function mongo_kapcsolat() {
    if (!class_exists('MongoDB\Client')) {
        throw new Exception('A MongoDB PHP nincs telepitve.');
    }
    return (new MongoDB\Client(MONGO_URI))->selectDatabase(MONGO_DB);
}

// Új edzés beszúrás
function mongo_edzes_mentes($db, array $gyakorlat, $suly, $ismetles) {
    $db->edzesek->insertOne([
        'gyakorlat'   => $gyakorlat['nev'],
        'izomcsoport' => $gyakorlat['izomcsoport'],
        'suly'        => $suly,
        'ismetles'    => $ismetles,
        'datum'       => new MongoDB\BSON\UTCDateTime(),
    ]);
}

// Legutóbbi edzések
function mongo_legutobbi_edzesek($db, $limit = 10) {
    $docs = $db->edzesek->find([], ['sort' => ['datum' => -1], 'limit' => (int)$limit]);
    $tz = new DateTimeZone(date_default_timezone_get());
    $eredmeny = [];
    foreach ($docs as $d) {
        $eredmeny[] = [
            'nev'      => $d['gyakorlat'] ?? '',
            'suly'     => $d['suly'] ?? '',
            'ismetles' => $d['ismetles'] ?? '',
            'datum'    => isset($d['datum'])
                ? $d['datum']->toDateTime()->setTimezone($tz)->format('Y-m-d H:i:s')
                : '',
        ];
    }
    return $eredmeny;
}
