<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

$user = require_login();
require_perm('personale', $user);

// ---- periodo ----
$preset = (string)($_GET['periodo'] ?? 'tutto');
$da = (string)($_GET['da'] ?? '');
$a = (string)($_GET['a'] ?? '');
$from = null;
$to = null;
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $da) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $a)) {
    $preset = 'custom';
    $from = preg_match('/^\d{4}-\d{2}-\d{2}$/', $da) ? strtotime($da . ' 00:00:00') : null;
    $to = preg_match('/^\d{4}-\d{2}-\d{2}$/', $a) ? strtotime($a . ' 23:59:59') : null;
} elseif ($preset === '7') {
    $from = time() - 7 * 86400;
} elseif ($preset === '30') {
    $from = time() - 30 * 86400;
} elseif ($preset === 'mese') {
    $from = strtotime(date('Y-m-01 00:00:00'));
} else {
    $preset = 'tutto';
}
$ord = (($_GET['ord'] ?? '') === 'ore') ? 'ore' : 'grado';

// ---- calcolo (una sola lettura dei turni) ----
$stat = [];
foreach (find_all('shifts', []) as $s) {
    $st = (int)$s['start_at'];
    if (($from !== null && $st < $from) || ($to !== null && $st > $to)) {
        continue;
    }
    $uid = (string)$s['user_id'];
    $stat[$uid] ??= ['turni' => 0, 'sec' => 0, 'ultimo' => 0, 'attivo' => false];
    $stat[$uid]['turni']++;
    $stat[$uid]['sec'] += shift_net_seconds($s);
    $stat[$uid]['ultimo'] = max($stat[$uid]['ultimo'], $st);
    if (empty($s['end_at'])) {
        $stat[$uid]['attivo'] = true;
    }
}

$people = array_filter(find_all('users', []), static fn($u) => !empty($u['attivo']) && empty($u['licenziato']));
$rows = [];
foreach ($people as $p) {
    $s = $stat[(string)$p['id']] ?? ['turni' => 0, 'sec' => 0, 'ultimo' => 0, 'attivo' => false];
    $rows[] = ['p' => $p] + $s;
}
if ($ord === 'ore') {
    usort($rows, static fn($x, $y) => $y['sec'] <=> $x['sec']);
} else {
    $sorted = sort_by_grade(array_column($rows, 'p'));
    $byId = [];
    foreach ($rows as $r) {
        $byId[(string)$r['p']['id']] = $r;
    }
    $rows = array_map(static fn($p) => $byId[(string)$p['id']], $sorted);
}
$totSec = array_sum(array_column($rows, 'sec'));
$totTurni = array_sum(array_column($rows, 'turni'));

// ---- esportazione CSV ----
if (($_GET['csv'] ?? '') === '1') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="ore-operatori-' . date('Y-m-d') . '.csv"');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['Operatore', 'Matricola', 'Grado', 'Turni', 'Ore totali', 'Ore decimali'], ';');
    foreach ($rows as $r) {
        fputcsv($o, [full_name($r['p']), $r['p']['matricola'] ?? '', $r['p']['grado'] ?? '', $r['turni'], fmt_duration($r['sec']), number_format($r['sec'] / 3600, 2, ',', '')], ';');
    }
    fputcsv($o, ['TOTALE', '', '', $totTurni, fmt_duration($totSec), number_format($totSec / 3600, 2, ',', '')], ';');
    exit;
}

$qs = static fn(array $x) => http_build_query(array_filter($x + ['periodo' => $preset, 'da' => $da, 'a' => $a, 'ord' => $ord], static fn($v) => $v !== '' && $v !== null));

page_head('Ore operatori', 'wide');
?>
<div class="head">
  <?= brand_block() ?>
  <div><h1>Ore operatori</h1>
  <p class="sub" style="margin:0"><?= count($rows) ?> operatori · <?= (int)$totTurni ?> turni · <b><?= e(fmt_duration((int)$totSec)) ?></b> in totale</p></div>
</div>

<form method="get" class="sec" style="padding:12px 14px;margin-bottom:14px;display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end">
  <div class="field" style="margin:0"><label>Periodo</label>
    <select name="periodo" onchange="this.form.da.value='';this.form.a.value='';this.form.submit()">
      <?php foreach (['tutto' => 'Tutto lo storico', '7' => 'Ultimi 7 giorni', '30' => 'Ultimi 30 giorni', 'mese' => 'Mese in corso', 'custom' => 'Date personalizzate'] as $k => $l): ?>
        <option value="<?= e($k) ?>"<?= $preset === $k ? ' selected' : '' ?>><?= e($l) ?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="field" style="margin:0"><label>Dal</label><input type="date" name="da" value="<?= e($da) ?>"></div>
  <div class="field" style="margin:0"><label>Al</label><input type="date" name="a" value="<?= e($a) ?>"></div>
  <div class="field" style="margin:0"><label>Ordina per</label>
    <select name="ord" onchange="this.form.submit()"><option value="grado"<?= $ord === 'grado' ? ' selected' : '' ?>>Grado</option><option value="ore"<?= $ord === 'ore' ? ' selected' : '' ?>>Ore (più alte prima)</option></select></div>
  <button class="btn teal small" type="submit">Applica</button>
  <a class="btn slate small" href="ore.php?<?= e($qs(['csv' => '1'])) ?>">Scarica CSV</a>
</form>

<div class="tbl-wrap">
<table class="tbl">
  <tr><th>Operatore</th><th>Matricola</th><th>Grado</th><th>Turni</th><th>Ore totali</th><th>Media per turno</th><th>Ultimo turno</th></tr>
  <?php foreach ($rows as $r): $p = $r['p']; ?>
  <tr>
    <td><?= e(full_name($p)) ?><?= $r['attivo'] ? ' <span class="badge on">In servizio</span>' : '' ?></td>
    <td><?= e($p['matricola'] ?? '—') ?></td>
    <td><?= e($p['grado'] ?? '—') ?></td>
    <td><?= (int)$r['turni'] ?></td>
    <td><b><?= e(fmt_duration((int)$r['sec'])) ?></b></td>
    <td><?= $r['turni'] ? e(fmt_duration((int)($r['sec'] / $r['turni']))) : '—' ?></td>
    <td><?= $r['ultimo'] ? e(date('d/m/Y', $r['ultimo'])) : '—' ?></td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td class="empty" colspan="7">Nessun operatore attivo.</td></tr><?php endif; ?>
  <tr><td colspan="3"><b>Totale</b></td><td><b><?= (int)$totTurni ?></b></td><td><b><?= e(fmt_duration((int)$totSec)) ?></b></td><td colspan="2"></td></tr>
</table>
</div>
<p class="sub" style="margin-top:10px">Le ore sono nette: pause escluse e rettifiche degli shift incluse. I turni ancora aperti contano fino a questo momento.</p>
<a class="btn teal small" href="dashboard.php" style="margin-top:12px">Torna alla Dashboard</a>
<?php page_foot();
