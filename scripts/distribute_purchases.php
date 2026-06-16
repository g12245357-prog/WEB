<?php
// Distribui compras sem `rifa_id` para rifas definidas em resources/data/raffles.php
$root = dirname(__DIR__);
$dataFile = $root . '/resources/data/raffles.php';
$purchasesFile = $root . '/storage/app/rifa_purchases.json';

if (!file_exists($dataFile)) {
    echo "Raffles data file not found: $dataFile\n";
    exit(1);
}
if (!file_exists($purchasesFile)) {
    echo "Purchases file not found: $purchasesFile\n";
    exit(1);
}

$raffles = require $dataFile;
$purchases = json_decode(file_get_contents($purchasesFile), true) ?: [];

// build weights by raffle goal (fallback to 1)
$weights = [];
foreach ($raffles as $r) {
    $weights[$r['id']] = isset($r['goal']) && $r['goal'] > 0 ? (int)$r['goal'] : 1;
}
$totalWeight = array_sum($weights);

function pickRaffle(array $weights, $totalWeight) {
    $rand = mt_rand() / mt_getrandmax();
    $threshold = $rand * $totalWeight;
    $acc = 0;
    foreach ($weights as $id => $w) {
        $acc += $w;
        if ($threshold <= $acc) return $id;
    }
    // fallback
    return array_key_first($weights);
}

$changed = 0;
foreach ($purchases as &$p) {
    if (empty($p['rifa_id'])) {
        $chosen = pickRaffle($weights, $totalWeight);
        $p['rifa_id'] = $chosen;
        $changed++;
    }
}
unset($p);

if ($changed > 0) {
    file_put_contents($purchasesFile, json_encode($purchases, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo "Assigned rifas to $changed purchases.\n";
} else {
    echo "No purchases needed assignment.\n";
}

// report per-raffa counts
$counts = [];
foreach ($purchases as $p) {
    $id = $p['rifa_id'] ?? 'unassigned';
    $counts[$id] = ($counts[$id] ?? 0) + (isset($p['quantidade']) ? (int)$p['quantidade'] : 0);
}
echo "\nSummary (numbers per raffle):\n";
foreach ($counts as $id => $cnt) {
    echo " - $id: $cnt\n";
}

echo "\nDone.\n";
