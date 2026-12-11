<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/mysql.php';
require_once __DIR__ . '/mongo.php';

$hiba = '';

// ---------- Kapcsolódás ----------
$pdo = null;
$mongo = null;
try {
    $pdo = mysql_kapcsolat();
    $mongo = mongo_kapcsolat();
} catch (Exception $ex) {
    $hiba .= 'hiba: ' . e($ex->getMessage()) . '<br>';
}


// ---------- Gyakorlatok ----------
$gyakorlatok = [];
if ($pdo) {
    try {
        $gyakorlatok = mysql_gyakorlatok($pdo);
    } catch (Exception $ex) {
        $hiba .= 'MySQL lekérdezési hiba: ' . e($ex->getMessage()) . '<br>';
    }
}

// ---------- Mentés ----------
$gyakorlatId = 0;
$suly = 0;
$ismetles = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $gyakorlatId = (int)($_POST['gyakorlat_id'] ?? 0);
    $suly = (float)($_POST['suly'] ?? 0);
    $ismetles = (int)($_POST['ismetles'] ?? 0);

    $gyakorlat = null;
    foreach ($gyakorlatok as $g) {
        if ((int)$g['id'] === $gyakorlatId) {
            $gyakorlat = $g; 
            break; 
        }
    }

    try {
        if (!$gyakorlat || $ismetles <= 0) {
            $hiba .= 'Válassz gyakorlatot és adj meg legalább 1 ismétlést.<br>';
        } elseif (isset($_POST['mentes_mysql']) && $pdo) {
            mysql_edzes_mentes($pdo, $gyakorlatId, $suly, $ismetles);
        } elseif (isset($_POST['mentes_mongo']) && $mongo) {
            mongo_edzes_mentes($mongo, $gyakorlat, $suly, $ismetles);
        }
    } catch (Exception $ex) {
        $hiba .= 'Mentési hiba: ' . e($ex->getMessage()) . '<br>';
    }
}

// ---------- Legutóbbi edzések ----------
$mysqlEdzesek = [];
if ($pdo) {
    try 
    { 
        $mysqlEdzesek = mysql_legutobbi_edzesek($pdo); 
    }
    catch (Exception $ex) {
        $hiba .= 'MySQL lekérdezési hiba: ' . e($ex->getMessage()) . '<br>'; 
    }
}

$mongoEdzesek = [];
if ($mongo) {
    try 
    { 
        $mongoEdzesek = mongo_legutobbi_edzesek($mongo); 
    }
    catch (Exception $ex) 
    { 
        $hiba .= 'MongoDB lekérdezési hiba: ' . e($ex->getMessage()) . '<br>'; 
    }
}

// Táblázat kirajzolása
function edzes_tabla(array $sorok) {
    echo '<table>
            <tr>
                <th>Gyakorlat</th>
                <th>Súly</th>
                <th>Ism.</th>
                <th>Dátum</th>
            </tr>';
    foreach ($sorok as $r) {
        echo '<tr><td>' . e($r['nev']) . '</td><td>' . e($r['suly']) . '</td><td>'
           . e($r['ismetles']) . '</td><td>' . e($r['datum']) . '</td></tr>';
    }
    if (!$sorok) {
        echo '<tr><td colspan="4">Még nincs adat.</td></tr>';
    }
    echo '</table>';
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edzésnapló</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Edzésnapló</h1>

<?php if ($hiba): ?><p class="hiba"><?= $hiba ?></p><?php endif; ?>

<form method="post">
  <label>Gyakorlat
    <select name="gyakorlat_id" required>
      <option value="">válassz</option>
      <?php foreach ($gyakorlatok as $g): ?>
        <option value="<?= e($g['id']) ?>" <?= ((int)$g['id'] === $gyakorlatId) ? 'selected' : '' ?>><?= e($g['nev']) ?> (<?= e($g['izomcsoport']) ?>)</option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Súly (kg)
    <input type="number" name="suly" step="0.5" min="0" value="<?= e($suly) ?>">
  </label>
  <label>Ismétlés
    <input type="number" name="ismetles" min="1" required value="<?= e($ismetles) ?>">
  </label>
  <div class="gombok">
    <button type="submit" name="mentes_mysql" class="mysql">Mentés MySQL-be</button>
    <button type="submit" name="mentes_mongo" class="mongo">Mentés MongoDB-be</button>
  </div>
</form>

<div class="listak">
  <div>
    <h2>MySQL</h2>
    <?php edzes_tabla($mysqlEdzesek); ?>
  </div>
  <div>
    <h2>MongoDB</h2>
    <?php edzes_tabla($mongoEdzesek); ?>
  </div>
</div>

</body>
</html>
