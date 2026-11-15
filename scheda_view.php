<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/layout.php';

$user = require_login();
$id = (string)(is_string($_GET['id'] ?? null) ? $_GET['id'] : '');

$s = find_one_by('schede', id_filter($id));
if (!$s || ((string)$s['autore_id'] !== (string)$user['id'] && !can('vedi_tutte', $user))) {
    http_response_code(404);
    exit('Scheda non trovata.');
}

// ---- Aiuti per il "modulo" (stesso aspetto del PDF del vecchio sito) ----
function bx(?string $x, bool $big = false): string
{
    $x = trim((string)$x);
    return '<span class="in' . ($big ? ' big' : '') . '">' . ($x === '' ? '&nbsp;' : e($x)) . '</span>';
}

function pair(string $label, string $inner, int $w = 1, string $cls = ''): string
{
    return '<div class="mp ' . $cls . '" style="flex:' . $w . '"><div class="ml">' . e($label) . '</div><div class="mv">' . $inner . '</div></div>';
}

function mrow(string ...$pairs): string
{
    return '<div class="mrow">' . implode('', $pairs) . '</div>';
}

function radios(array $opts, ?string $cur, string $cls = ''): string
{
    $h = '<span class="opts ' . $cls . '">';
    foreach ($opts as $k => $label) {
        $h .= '<span class="o"><i class="rd' . ((string)$cur === (string)$k && $cur !== null && $cur !== '' ? ' on' : '') . '"></i>' . e($label) . '</span>';
    }
    return $h . '</span>';
}

function checks(array $opts, $cur, string $cls = ''): string
{
    $arr = is_array($cur) ? $cur : (array)json_decode((string)$cur, true);
    $h = '<span class="opts ' . $cls . '">';
    foreach ($opts as $k => $label) {
        $h .= '<span class="o"><i class="ck' . (in_array((string)$k, array_map('strval', $arr), true) ? ' on' : '') . '"></i>' . e($label) . '</span>';
    }
    return $h . '</span>';
}

function msec(string $title, string $body, bool $crit = false): string
{
    return '<div class="msec"><div class="mh' . ($crit ? ' crit' : '') . '">' . e($title) . '</div>' . $body . '</div>';
}

function chips($json): string
{
    $arr = is_array($json) ? $json : (array)json_decode((string)$json, true);
    if (!$arr) {
        return '<span class="in">&nbsp;</span>';
    }
    $h = '<span class="chips-v">';
    foreach ($arr as $x) {
        $h .= '<span>' . e($x) . '</span>';
    }
    return $h . '</span>';
}

$crew = is_array($s['equipaggio'] ?? null) ? $s['equipaggio'] : [];
$words = preg_match_all('/\S+/u', (string)($s['note'] ?? ''));

page_head('Scheda ' . $s['numero'], 'wide');
?>
<div class="noprint" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px">
  <button class="btn teal small" type="button" id="btn-pdf">Scarica PDF</button>
  <button class="btn blue small" type="button" onclick="window.print()">Stampa</button>
  <a class="btn slate small" href="schede.php<?= can('vedi_tutte', $user) && (string)$s['autore_id'] !== (string)$user['id'] ? '?scope=tutte' : '' ?>">Elenco schede</a>
  <a class="btn teal small" href="dashboard.php">Dashboard</a>
</div>

<div class="modulo-wrap"><div class="modulo" id="sheet">
  <div class="msec">
    <div class="mh">1. INTESTAZIONE</div>
    <div class="mhead">
      <div class="mlogo"><img src="<?= e(logo_url()) ?>" alt="ARES 118"><b>ARES 118 LAZIO</b><small>Unità di Emergenza</small></div>
      <div class="mtitle">RELAZIONE DI SOCCORSO</div>
      <?= pair('Matricola compilatore', bx($s['matricola_comp']), 1, 'last') ?>
    </div>
    <div class="mmeta">N° <b><?= e($s['numero']) ?></b> · compilata il <?= e(date('d/m/Y H:i', (int)$s['created_at'])) ?><?= !empty($s['mezzo']) ? ' · Mezzo: <b>' . e($s['mezzo']) . '</b>' : '' ?><?= !empty($s['chiamata_numero']) ? ' · Chiamata: <b>' . e($s['chiamata_numero']) . '</b>' : '' ?></div>
  </div>

  <?php
  $v2 = (int)($s['versione'] ?? 1) >= 2;
  $g = static fn(string $k) => $s[$k] ?? null;
  $luogoTxt = opt_label(LUOGHI, LUOGHI_LEGACY, $g('luogo_riferito'));
  $tipiAll = $v2 ? TIPI_CHIAMATA : TIPI_CHIAMATA + TIPI_CHIAMATA_LEGACY + ['coe118' => 'Centralino COE 118'];
  $mezziAll = $v2 ? MEZZI : MEZZI + MEZZI_LEGACY;
  $si_no = ['SI' => 'SI', 'NO' => 'NO'];
  ?>
  <?= msec('2. INFORMAZIONI SULLA MISSIONE',
      mrow(pair('Codice colore', radios(CODICI_PARTENZA, $g('codice_partenza'), 'two'), 2), pair('Data', bx(fmt_date($g('data_intervento')))), pair('Ora attivazione', bx(fmt_time($g('ora_attivazione')))), pair('Ora sul posto', bx(fmt_time($g('ora_posto'))))) .
      ($v2 ? mrow(pair('Mezzi attivati (nome)', chips($g('mezzi_nomi') ?? []))) : '') .
      mrow(pair('Dove (civico)', bx($g('numero_civico'))), pair('Informazioni aggiuntive / note', bx($g('info_aggiuntive') ?? $g('condizione_riferita')), 2), pair('Luogo intervento', bx($luogoTxt === '' ? '' : $luogoTxt))) .
      mrow(pair('Tipo di chiamata', checks($tipiAll, $g('tipo_chiamata') ?? []))) .
      mrow(pair('Mezzi attivati (tipologia)', checks($mezziAll, $g('mezzi_attivati') ?? [])))) ?>

  <?= msec('3. ANAGRAFICA',
      mrow(pair('Nome', bx($g('pz_nome'))), pair('Cognome', bx($g('pz_cognome'))), pair('Data di nascita', bx(fmt_date($g('pz_data_nascita')))), pair('Età', bx($g('pz_eta') !== null ? (string)$g('pz_eta') : '')), pair('Sesso', radios(['M' => 'M', 'F' => 'F'], $g('pz_sesso')))) .
      mrow(pair('Cittadinanza', bx($g('pz_cittadinanza'))), pair('Indirizzo', bx($g('pz_indirizzo')), 3))) ?>

  <?php if ($v2): ?>
  <?= msec('4. TARGET',
      mrow(pair('Patologia riscontrata all\'arrivo', bx($g('patologia_cod') ? $g('patologia_cod') . ' ' . (PATOLOGIE[$g('patologia_cod')] ?? '') : ''), 2), pair('Codice riscontrato', radios(CODICI_RISCONTRATO, $g('codice_riscontrato')), 2)) .
      mrow(pair('Posizione paziente all\'arrivo', radios(POSIZIONI, $g('posizione'), 'wide'))) .
      mrow(pair('Rinvenimento', checks(RINVENIMENTI, $g('rinvenimento') ?? []))) .
      mrow(pair('Dinamica riscontrata', checks(DINAMICHE, $g('dinamica_sel') ?? [], 'wide')))) ?>

  <?= msec('5. AIRWAY (A)',
      mrow(pair('Coscienza', radios(AVPU, $g('avpu')), 2), pair('Pervietà delle vie aeree', radios(VIE_AEREE, $g('vie_aeree')), 3)) .
      mrow(pair('Prestazioni in A + C (cervicale)', bx($g('prest_a')))), true) ?>

  <?= msec('6. BREATHING (B)',
      mrow(pair('Freq. respiratoria', bx($g('freq_resp'))), pair('Saturazione', bx($g('saturazione'))), pair('Respiro', radios(RESPIRO, $g('respiro_tipo')), 4)) .
      mrow(pair('Prestazioni in B', bx($g('prest_b')))), true) ?>

  <?= msec('7. CIRCULATION (C)',
      mrow(pair('Sudorazione', radios(SUDORAZIONE, $g('sudorazione')), 2), pair('Cute', radios(CUTE, $g('cute')), 2), pair('Emorragie', radios($si_no, $g('emorragie'))), pair('Polso periferico', radios($si_no, $g('polso_periferico')))) .
      mrow(pair('Frequenza polso', radios(POLSO_FREQ, $g('polso_freq')), 2), pair('Freq. cardiaca', bx($g('freq_cardiaca'))), pair('Pressione arteriosa', bx($g('pressione')))) .
      mrow(pair('Prestazioni in C', bx($g('prest_c')))), true) ?>

  <?= msec('8. DISABILITY (D)',
      mrow(pair('Stato', radios(STATO_D, $g('stato_d')), 2), pair('NRS (1-10)', bx($g('nrs') !== null ? $g('nrs') . '/10' : '')), pair('Glicemia', bx($g('glicemia')))) .
      mrow(pair('Testa-piedi (sensibilità)', radios(POS_NEG, $g('testa_piedi')), 2), pair('G-FAST', radios(POS_NEG, $g('gfast')), 2)) .
      mrow(pair('Glasgow Coma Scale (sanitari)', '<span class="gcs">' . bx(GCS_E[$g('gcs_e')] ?? '', true) . bx(GCS_V[$g('gcs_v')] ?? '', true) . bx(GCS_M[$g('gcs_m')] ?? '', true) . '</span>')) .
      mrow(pair('Punteggio GCS totale', bx($g('gcs_tot') !== null ? (string)$g('gcs_tot') : '') . '<small class="hn">13-15 lieve · 9-12 moderata · ≤ 8 grave (considerare vie aeree)</small>')), true) ?>

  <?= msec('9. EXPOSURE (E) · AMPLE',
      mrow(pair('Allergie', bx($g('ample_allergie'))), pair('Terapie', bx($g('ample_terapie')))) .
      mrow(pair('Patologie pregresse', bx($g('ample_patologie'))), pair('Ultimo pasto', bx($g('ample_pasto'))))) ?>

  <?= msec('10. EVENTI CRITICI',
      '<div class="mfoot up">10.1 ACC</div>' .
      mrow(pair('Ora inizio RCP', bx(fmt_time($g('acc_ora_rcp')))), pair('N° scariche', bx($g('acc_scariche'))), pair('N° scariche manuali', bx($g('acc_scariche_man'))), pair('Ora ROSC', bx(fmt_time($g('acc_ora_rosc'))))) .
      mrow(pair('Farmaci somministrati', bx($g('acc_farmaci')))) .
      '<div class="mfoot up">10.2 Stroke</div>' .
      mrow(pair('Ora esordio sintomi', bx(fmt_time($g('st_ora_esordio')))), pair('Sguardo', radios(NORM_ANORM, $g('st_sguardo')), 2), pair('Mimica facciale', radios(NORM_ANORM, $g('st_mimica')), 2)) .
      mrow(pair('Forza arti', radios(NORM_ANORM, $g('st_forza_arti')), 2), pair('Linguaggio', radios(NORM_ANORM, $g('st_linguaggio')), 2)) .
      '<div class="mfoot up">10.3 Decesso</div>' .
      mrow(pair('Decesso', radios($si_no, $g('decesso'))), pair('Ora decesso', bx(fmt_time($g('ora_decesso')))), pair('Data decesso', bx(fmt_date($g('data_decesso'))))) .
      mrow(pair('Medico che constata', bx($g('medico_constata')), 2), pair('Firma', bx($g('firma_decesso')))), true) ?>

  <?= msec('11. PRESTAZIONI EFFETTUATE',
      mrow(pair('Trattamenti', chips($g('trattamenti')))) .
      mrow(pair('Farmaci / note intervento', bx($g('farmaci_note'))))) ?>
  <?php else: /* schede compilate con il vecchio modulo */ ?>
  <?= msec('4. EVENTO (vecchio modulo)',
      mrow(pair('Patologia riscontrata all\'arrivo', bx($g('patologia'))), pair('Dinamica riscontrata', bx($g('dinamica'))), pair('Codice patologia riscontrata', bx($g('codice_patologia')))) .
      mrow(pair('Posizione paziente all\'arrivo', radios(POSIZIONI, $g('posizione'), 'wide')))) ?>

  <?= msec('5. VALUTAZIONE PARAMETRI (vecchio modulo)',
      mrow(pair('Respiro', bx($g('respiro')), 2), pair('Polso', bx($g('polso'))), pair('Pupille', bx($g('pupille')))) .
      mrow(pair('Pressione arteriosa', bx($g('pressione')), 2), pair('Freq. respiratoria', bx($g('freq_resp'))), pair('Saturazione', bx($g('saturazione')))) .
      mrow(pair('Glasgow Coma Scale (sanitari)', '<span class="gcs">' . bx(GCS_E[$g('gcs_e')] ?? '', true) . bx(GCS_V[$g('gcs_v')] ?? '', true) . bx(GCS_M[$g('gcs_m')] ?? '', true) . '</span>')) .
      mrow(pair('Punteggio GCS totale', bx($g('gcs_tot') !== null ? (string)$g('gcs_tot') : '') . '<small class="hn">13-15 lieve · 9-12 moderata · ≤ 8 grave (considerare vie aeree)</small>', 2), pair('Glicemia', bx($g('glicemia'))), pair('Colorito cute', bx($g('colorito_cute')))) .
      mrow(pair('Temperatura', bx($g('temperatura')), 2), pair('AVPU', radios(AVPU, $g('avpu')), 2)), true) ?>

  <?= msec('6. PRESTAZIONI EFFETTUATE',
      mrow(pair('Trattamenti', chips($g('trattamenti')))) .
      mrow(pair('Farmaci / note intervento', bx($g('farmaci_note'))))) ?>

  <?= msec('7. EVENTI CRITICI',
      mrow(pair('Decesso', radios($si_no, $g('decesso'))), pair('Ora decesso', bx(fmt_time($g('ora_decesso')))), pair('Data decesso', bx(fmt_date($g('data_decesso'))))) .
      mrow(pair('Medico che constata', bx($g('medico_constata')), 2), pair('Firma', bx($g('firma_decesso')))) .
      mrow(pair('Arresto cardiaco', radios($si_no, $g('arresto_cardiaco'))), pair('Scariche DAE', bx($g('scariche_dae')), 2)), true) ?>
  <?php endif; ?>

  <?= msec($v2 ? '12. RIFIUTI' : '8. RIFIUTI',
      mrow(pair('Rifiuto trasporto', radios(['SI' => 'SI', 'NO' => 'NO'], $s['rifiuto_trasporto'])), pair('Firma rifiuto', bx($s['firma_rifiuto']))) .
      mrow(pair('Rifiuto presidi', radios(['SI' => 'SI', 'NO' => 'NO'], $s['rifiuto_presidi'])), pair('Presidi rifiutati', bx($s['presidi_rifiutati']))), true) ?>

  <?= msec($v2 ? '13. STATO TRASPORTO / CODICE' : '9. STATO TRASPORTO / CODICE',
      mrow(pair('Codice rientro', radios(CODICI_RIENTRO, $s['codice_rientro']), 2), pair('Destinazione', bx($s['destinazione']))) .
      mrow(pair('Ora inizio trasporto PS', bx(fmt_time($s['ora_inizio_trasporto'])), 2), pair('Ora arrivo PS', bx(fmt_time($s['ora_arrivo_ps']))))) ?>

  <?= msec($v2 ? '14. ANNOTAZIONI / ANAMNESI' : '10. ANNOTAZIONI / ANAMNESI',
      mrow(pair('Note', bx($s['note'], true))) . '<div class="mfoot"><b>Parole inserite: ' . (int)$words . '</b></div>') ?>

  <?php
  $firme = '';
  foreach (EQUIPAGGIO as $k => $label) {
      $firme .= '<div class="fc"><small>' . e($label) . '</small>' . bx($crew[$k] ?? '') . '</div>';
  }
  echo msec($v2 ? '15. DATI COMPILATORE E FIRME' : '11. DATI COMPILATORE E FIRME',
      mrow(pair('Nome', bx($s['comp_nome'])), pair('Cognome', bx($s['comp_cognome'])), pair('Ruolo', bx($s['comp_ruolo']), 2)) .
      '<div class="mfoot">I dati del compilatore sono precompilati automaticamente e non modificabili per garantire la tracciabilità.</div>' .
      '<div class="mfoot up">Nominativi dei firmatari dell\'equipaggio</div><div class="firme">' . $firme . '</div>');
  ?>
</div></div>

<script>
(function () {
  function download() {
    var el = document.getElementById('sheet');
    if (!window.html2pdf) { window.print(); return; }
    var w = 1240;                      // larghezza fissa: il PDF e' sempre uguale su qualsiasi schermo
    el.style.width = w + 'px';
    var h = el.offsetHeight;
    html2pdf().set({
      margin: 0,
      filename: 'scheda-<?= e($s['numero']) ?>.pdf',
      image: { type: 'jpeg', quality: 0.95 },
      html2canvas: { scale: 2, useCORS: true, width: w, windowWidth: w, scrollX: 0, scrollY: 0 },
      jsPDF: { unit: 'px', format: [w, h], orientation: 'portrait', hotfixes: ['px_scaling'] },
      pagebreak: { mode: [] }
    }).from(el).save().then(function () { el.style.width = ''; }, function () { el.style.width = ''; });
  }
  document.getElementById('btn-pdf').addEventListener('click', download);
  <?php if (!empty($_GET['pdf'])): ?>window.addEventListener('load', function () { setTimeout(download, 400); });<?php endif; ?>
})();
</script>
<?php page_foot(['https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js']);
