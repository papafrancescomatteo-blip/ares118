<?php
/**
 * Elenchi usati nella scheda di soccorso.
 * Puoi aggiungere/togliere voci liberamente: basta tenere la sintassi.
 */

const LUOGHI = [
    'strada' => 'Strada',
    'uffici_esercizi' => 'Uffici ed esercizi pubblici',
    'impianti_sportivi' => 'Impianti sportivi',
    'casa' => 'Casa',
    'impianto_lavorativo' => 'Impianto lavorativo',
    'scuole' => 'Scuole',
    'altro' => 'Altro',
];
// Vecchie chiavi (schede e chiamate salvate prima dell'aggiornamento): solo per la lettura
const LUOGHI_LEGACY = [
    'C' => 'Casa', 'S' => 'Strada', 'L' => 'Lavoro', 'P' => 'Luogo pubblico',
    'K' => 'Scuola', 'I' => 'Impianto sportivo', 'A' => 'Altro',
];

const CODICI_PARTENZA = [
    'bianco' => 'Bianco', 'giallo' => 'Giallo', 'verde' => 'Verde', 'rosso' => 'Rosso',
];

const TIPI_CHIAMATA = [
    'nue112' => 'Centralino NUE 112', 'coe118' => 'Centralino COE 118', 'altro' => 'Altro',
];
const TIPI_CHIAMATA_LEGACY = [
    'forze_ordine' => "Forze dell'ordine", 'vvf' => 'Vigili del fuoco', 'aci' => 'ACI Global',
];

const MEZZI = ['msb' => 'MSB', 'msa' => 'MSA'];
const MEZZI_LEGACY = [
    'msi' => 'Mezzo di soccorso infermieristico (MSI)', 'am' => 'Automedica (AM)', 'ai' => 'Autoinfermieristica (AI)',
];

/** Etichetta di una chiave cercando prima nell'elenco attuale, poi nei vecchi valori. */
function opt_label(array $cur, array $legacy, $key): string {
    $key = (string)$key;
    return $cur[$key] ?? ($legacy[$key] ?? $key);
}

const POSIZIONI = [
    'supina' => 'Supina', 'prona' => 'Prona', 'seduta' => 'Seduta',
    'semi_seduta' => 'Semi-seduta', 'eretta' => 'Eretta',
    'laterale' => 'Laterale di sicurezza', 'altro' => 'Altro',
];

const AVPU = [
    'A' => 'A (Alert)', 'V' => 'V (Verbal)', 'P' => 'P (Pain)', 'U' => 'U (Unresponsive)',
];

const GCS_E = [4 => 'E4 - SPONTANEA', 3 => 'E3 - ALLA VOCE', 2 => 'E2 - AL DOLORE', 1 => 'E1 - NESSUNA RISPOSTA'];
const GCS_V = [5 => 'V5 - ORIENTATO', 4 => 'V4 - CONFUSO', 3 => 'V3 - PAROLE INAPPROPRIATE', 2 => 'V2 - SUONI INCOMPRENSIBILI', 1 => 'V1 - NESSUNA RISPOSTA'];
const GCS_M = [6 => 'M6 - OBBEDISCE AI COMANDI', 5 => 'M5 - LOCALIZZA IL DOLORE', 4 => 'M4 - RITIRA ARTO AL DOLORE', 3 => 'M3 - FLESSORIA ANOMALA', 2 => 'M2 - ESTENSORIA ANOMALA', 1 => 'M1 - NESSUNA RISPOSTA'];

// Codice di rientro (C1-C4)
const CODICI_RIENTRO = ['C1' => 'C1', 'C2' => 'C2', 'C3' => 'C3', 'C4' => 'C4'];

// Patologia riscontrata all'arrivo (dal 16 al 18 non esistono)
const PATOLOGIE = [
    'C01' => 'Traumatologico', 'C02' => 'Cardiocircolatorio', 'C03' => 'Respiratorio', 'C04' => 'Neurologico',
    'C05' => 'Psichiatrico', 'C06' => 'Neoplastico', 'C07' => 'Intossicazione', 'C08' => 'Metabolico',
    'C09' => 'Gastroenterologico', 'C10' => 'Urologico', 'C11' => 'Oculistico', 'C12' => 'Otorinolaringoiatrico',
    'C13' => 'Dermatologico', 'C14' => 'Ostetrico-ginecologico', 'C15' => 'Infettivo',
    'C19' => 'Altra patologia', 'C20' => 'Patologia non identificata',
];
// compatibilita' con le schede gia' salvate (solo il codice)
const CODICI_PATOLOGIA = ['C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'C7', 'C8', 'C9', 'C10', 'C11', 'C12', 'C13', 'C14', 'C15', 'C19', 'C20'];

// Codice riscontrato (colore + numero)
const CODICI_RISCONTRATO = ['B' => 'B - 0', 'V' => 'V - 1', 'G' => 'G - 2', 'R' => 'R - 3', 'N' => 'N - 4'];

const RINVENIMENTI = ['casco' => 'Casco', 'cintura' => 'Cintura', 'altro' => 'Altro'];

const DINAMICHE = [
    'pedone' => 'Pedone', 'ciclista_motociclista' => 'Ciclista / Motociclista', 'autista' => 'Autista',
    'passeggero' => 'Passeggero', 'over70' => '+70 anni', 'under5' => '-5 anni', 'caduta' => 'Caduta',
    'aggressione' => 'Aggressione', 'arma_bianca' => 'Arma bianca', 'arma_fuoco' => 'Arma da fuoco',
    'esplosione' => 'Esplosione', 'incendio' => 'Incendio', 'incidente_strada' => 'Incidente in strada',
    'eiezione' => 'Eiezione', 'proiezione' => 'Proiezione', 'incarcerato' => 'Incarcerato',
    'tuffo_immersione' => 'Tuffo / Immersione', 'altro' => 'Altro',
];

const VIE_AEREE = ['pervie' => 'Pervie', 'parz_ostruite' => 'Parzialmente ostruite', 'ostruite' => 'Ostruite'];
const RESPIRO = [
    'tachipnea' => 'Tachipnea', 'polipnea' => 'Polipnea', 'bradipnea' => 'Bradipnea',
    'dispnea' => 'Dispnea', 'apnea' => 'Apnea',
];
const SUDORAZIONE = ['asciutta' => 'Asciutta', 'sudata' => 'Sudata'];
const CUTE = ['rosea' => 'Rosea', 'pallida' => 'Pallida'];
const POLSO_FREQ = ['normale' => 'Normale', 'accelerato' => 'Accelerato', 'rallentato' => 'Rallentato'];
const STATO_D = ['agitato' => 'Agitato', 'collaborante' => 'Collaborante'];
const POS_NEG = ['positivo' => 'Positivo', 'negativo' => 'Negativo'];
const NORM_ANORM = ['normale' => 'Normale', 'anormale' => 'Anormale'];

// Vecchi codici a colore: restano solo per leggere le schede salvate prima della modifica
const CODICI_COLORI = [
    'bianco' => '#e5e7eb', 'verde' => '#16a34a', 'giallo' => '#eab308', 'rosso' => '#dc2626', 'nero' => '#111827',
];

// Trattamenti (codice + descrizione). Elenco ricostruito dagli screenshot: puo' essere incompleto.
const TRATTAMENTI = [
    'EM04.81 Iniezione di anestetico in nervo periferico per analgesia',
    'EM21.01 Tamponamento anteriore per epistassi',
    'EM31.1 Cricotiroidotomia',
    'EM34.04 Drenaggio toracico',
    'EM34.09 Decompressione pneumotorace (pnx)',
    'EM37.0 Pericardiocentesi',
    'EM38.93 Accesso venoso centrale',
    'EM38.98 Prelievo di sangue arterioso',
    'EM38.99 Prelievo di sangue venoso',
    'EM39.98 Controllo emorragia esterna',
    'EM57.94 Cateterismo vescicale',
    'EM73.99 Clampaggio e taglio cordone ombelicale dopo il parto',
    'EM79.70 Riduzione chiusa di lussazione',
    'EM83.14 Fasciotomia',
    'EM86.59 Sutura di ferita',
    'EM89.37.1 Spirometria',
    'EM89.52 Elettrocardiogramma',
    'EM89.61 Monitoraggio della pressione arteriosa sistemica',
    'EM89.65.5 Controllo saturazione O2',
    'EM89.66 Prelievo sangue venoso per determinazione CO',
    'EM89.7 Visita generale',
    "EM90.18.3 Ricerca sostanze d'abuso (droghe) su liquidi biologici",
    'EM93.57.1 Medicazione di ustioni',
    'EM93.59 Controllo pneumotorace (pnx) aperto',
    'EM93.59.1 Immobilizzazione colonna con estricatore',
    'EM93.59.2 Immobilizzazione colonna con materassino a depressione',
    'EM93.59.3 Immobilizzazione colonna con tavola spinale',
    'EM93.93 Ventilazione con pallone auto espansibile',
    'EM93.94 Somministrazione farmaci con aerosol',
    'EM93.96 Somministrazione ossigeno',
    'EM96.01 Inserzione tubo naso tracheale o nasofaringeo',
    'EM96.01.1 Aspirazione secreti',
    'EM96.02 Inserzione tubo orotracheale',
    'EM96.02.1 Inserzione tubo o maschera laringea (o altro presidio sovraglottico)',
    'EM96.04 Inserzione di tubo endotracheale',
    'EM96.70 Ventilazione meccanica',
    'EM98.01 Disostruzione vie aeree',
    'EM98.14 Rimozione corpo estraneo laringe',
    'EM98.15 Rimozione corpo estraneo trachea',
    'EM99.18 Accesso venoso periferico',
    'EM99.19 Somministrazione Anticoagulanti',
    'EM99.2 Iniezione o infusione di farmaci e liquidi',
    'EM99.22 Rimozione corpo estraneo occhio',
    'EM99.29.0 Infusione intraossea per liquidi e farmaci',
    'EM99.29.1 Accesso Infraosseo',
    'EM99.60 Rianimazione cardiopolmonare di base',
    'EM99.62 Terapie cardiache elettriche (cardioversione, pacing, defibrillazione)',
];

// Equipaggio: campo => etichetta
const EQUIPAGGIO = [
    'soccorritore1' => 'A. Soccorritore', 'soccorritore2' => 'Soccorritore 2', 'soccorritore3' => 'Soccorritore 3',
    'infermiere1'   => 'Infermiere',      'infermiere2'   => 'Infermiere 2',   'infermiere3'   => 'Infermiere 3',
    'medico1'       => 'Medico',          'medico2'       => 'Medico 2',       'medico3'       => 'Medico 3',
];

// ---------- Centrale Operativa ----------
// Gradi (titolo mostrato nel profilo, assegnato dagli amministrativi). Elenco suggerito: si puo' scrivere anche altro.
const GRADI = [
    'Direttore Generale ARES 118', 'Direttore Sanitario ARES 118', 'Direttore Amministrativo ARES 118',
    'U.O.C. Direzione Risorse Umane', 'U.O.C. Direzione Medica e Infermieristica', 'U.O.C. Direzione Grandi Eventi e Maxiemergenze',
    'U.O.C. Direzione Formazione, Aggiornamento e Clinical Governance', 'U.O.C. Direzione Gestione Tecnico, Patrimoniale e Logistica',
    'Ispettore Operativo', 'Capo Turno',
    'Medico Emergenza Urgenza 118', 'Infermiere Emergenza Urgenza 118',
    'Soccorritore Avanzato', 'Soccorritore Esperto', 'Soccorritore 118', 'Soccorritore in Formazione', 'Aspirante Soccorritore',
    // reparto USAR (non nell'ultimo elenco dei ruoli Discord: restano per chi ce l'ha ancora)
    'Direttore Generale USAR', 'Direttore Sanitario', 'Direttore U.O.C. Grandi eventi', 'Coordinatore Infermieristico',
    'Operatore USAR Expert', 'Operatore USAR Effective', 'Operatore in Affiancamento', 'Discente', 'Candidato',
    'Operatore della Settimana',
];

// Vecchi nomi dei gradi -> nuovi (il sito li aggiorna da solo nelle persone gia' inserite)
const GRADI_RINOMINATI = [
    'Dirigente ARES 118' => 'Direttore Generale ARES 118',
    'Vice Dirigente ARES 118' => 'Direttore Sanitario ARES 118',
    'Referente Medici' => 'U.O.C. Direzione Medica e Infermieristica',
    'Referente Infermieri' => 'U.O.C. Direzione Medica e Infermieristica',
    'Referente Operatori' => 'U.O.C. Direzione Risorse Umane',
    'Referente Emergenze' => 'U.O.C. Direzione Grandi Eventi e Maxiemergenze',
    'Referente Formazione' => 'U.O.C. Direzione Formazione, Aggiornamento e Clinical Governance',
    'Referente Materiali' => 'U.O.C. Direzione Gestione Tecnico, Patrimoniale e Logistica',
    'Soccorritore Esperto / Operatore' => 'Soccorritore Esperto',
    'Soccorritore in Prova' => 'Soccorritore in Formazione',
    'Allievo Soccorritore' => 'Aspirante Soccorritore',
];

const TIPI_MEZZO = ['MSB', 'MSA1', 'MSA2', 'AI', 'AM', 'USAR'];
const GRUPPI_MEZZO = ['MSB', 'MSA1', 'MSA2', 'USAR'];

// Mezzi iniziali (nome, tipo, gruppo): vengono creati la prima volta; poi si gestiscono dalla pagina "Gestione mezzi".
const MEZZI_INIT = [
    ['Bravo 01', 'MSB', 'MSB'], ['Bravo 02', 'MSB', 'MSB'], ['Bravo 03', 'MSB', 'MSB'],
    ['India 01', 'MSA1', 'MSA1'], ['India 02', 'MSA1', 'MSA1'], ['Sierra 01', 'AI', 'MSA1'],
    ['Mike 01', 'MSA2', 'MSA2'], ['Mike 02', 'MSA2', 'MSA2'], ['Alfa 01', 'AM', 'MSA2'],
    ['Victor 01', 'USAR', 'USAR'], ['Victor 02', 'USAR', 'USAR'],
];

// Ruoli a bordo e posti nella scheda di soccorso (sezione 11). Il numero di posti e' il limite per mezzo.
const RUOLI_EQUIPAGGIO = [
    'Autista'      => ['soccorritore1'],
    'Capo Equipaggio' => ['soccorritore2'],
    'Soccorritore' => ['soccorritore3'],
    'Infermiere'   => ['infermiere1', 'infermiere2', 'infermiere3'],
    'Medico'       => ['medico1', 'medico2', 'medico3'],
];

// Tipo di mezzo -> casella "Mezzi attivati" della scheda (da verificare: MSA1 = infermieristico, MSA2 = avanzato)
const TIPO_MEZZO_SCHEDA = ['MSB' => 'msb', 'MSA1' => 'msa', 'MSA2' => 'msa', 'AM' => 'msa', 'AI' => 'msa'];

const STATI_MEZZO = [
    'libero' => 'Libero', 'occupato' => 'Occupato', 'in_pausa' => 'In pausa',
    'fuori_servizio' => 'Fuori servizio', 'disattivato' => 'Disattivato',
];
const BADGE_MEZZO = ['libero' => 'on', 'occupato' => 'busy', 'in_pausa' => 'man', 'fuori_servizio' => 'idle', 'disattivato' => 'off'];

const STATI_ASSEGNAZIONE = [
    'assegnata' => 'Assegnata', 'partita' => 'In viaggio', 'sul_posto' => 'Sul posto',
    'in_trasporto' => 'In trasporto', 'arrivata_ps' => 'Arrivata in PS', 'libera' => 'Conclusa', 'annullata' => 'Annullata',
];
// Da quale stato si puo' passare a quale
const TRANSIZIONI = [
    'assegnata'    => ['partita'],
    'partita'      => ['sul_posto'],
    'sul_posto'    => ['in_trasporto', 'libera'],
    'in_trasporto' => ['arrivata_ps'],
    'arrivata_ps'  => ['libera'],
];
const AZIONE_LABEL = [
    'partita' => 'Partiti per la chiamata', 'sul_posto' => 'Arrivati sul posto',
    'in_trasporto' => 'Partiti verso il PS', 'arrivata_ps' => 'Arrivati in PS',
    'libera' => 'Mezzo libero',
];
const STATI_CHIAMATA = ['in_attesa' => 'In attesa', 'in_corso' => 'In corso', 'chiusa' => 'Chiusa', 'annullata' => 'Annullata'];
