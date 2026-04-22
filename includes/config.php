<?php
// Configuration de l'application
define('APP_NAME', 'Camara Genie Construction');
define('DB_FILE', __DIR__ . '/data/database.json');
define('DATA_DIR', __DIR__ . '/data');

// Initialiser les données si elles n'existent pas
function initData() {
    if (!file_exists(DATA_DIR)) {
        mkdir(DATA_DIR, 0777, true);
    }
    
    if (!file_exists(DB_FILE)) {
        $defaultData = [
            'vitres' => [],
            'accessoires' => [],
            'devis' => [],
            'factures_vitres' => [],
            'factures_accessoires' => [],
            'factures_constructions' => [],
            'counters' => [
                'devis' => 0,
                'facture_vitre' => 0,
                'facture_accessoire' => 0,
                'facture_construction' => 0
            ]
        ];
        file_put_contents(DB_FILE, json_encode($defaultData, JSON_PRETTY_PRINT));
    }
}

// Charger les données
function loadData() {
    initData();
    return json_decode(file_get_contents(DB_FILE), true);
}

// Sauvegarder les données
function saveData($data) {
    file_put_contents(DB_FILE, json_encode($data, JSON_PRETTY_PRINT));
}

// Générer un ID unique
function generateId() {
    return uniqid('id_', true);
}

// Convertir un nombre en lettres (en français)
function numberToLetters($number) {
    $units = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf'];
    $teens = ['dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize', 'dix-sept', 'dix-huit', 'dix-neuf'];
    $tens = ['', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante-dix', 'quatre-vingt', 'quatre-vingt-dix'];
    
    if ($number == 0) return 'zéro';
    if ($number < 0) return 'moins ' . numberToLetters(-$number);
    
    $result = '';
    
    // Milliards
    if ($number >= 1000000000) {
        $milliards = floor($number / 1000000000);
        $result .= ($milliards > 1 ? numberToLetters($milliards) . ' ' : '') . 'milliard' . ($milliards > 1 ? 's' : '');
        $number %= 1000000000;
        if ($number > 0) $result .= ' ';
    }
    
    // Millions
    if ($number >= 1000000) {
        $millions = floor($number / 1000000);
        $result .= ($millions > 1 ? numberToLetters($millions) . ' ' : ($millions == 1 ? 'un ' : '')) . 'million' . ($millions > 1 ? 's' : '');
        $number %= 1000000;
        if ($number > 0) $result .= ' ';
    }
    
    // Milliers
    if ($number >= 1000) {
        $thousands = floor($number / 1000);
        if ($thousands == 1) {
            $result .= 'mille';
        } else {
            $result .= numberToLetters($thousands) . ' mille';
        }
        $number %= 1000;
        if ($number > 0) $result .= ' ';
    }
    
    // Centaines
    if ($number >= 100) {
        $hundreds = floor($number / 100);
        if ($hundreds == 1) {
            $result .= 'cent';
        } else {
            $result .= $units[$hundreds] . ' cent' . ($number % 100 == 0 && $hundreds > 1 ? 's' : '');
        }
        $number %= 100;
        if ($number > 0) $result .= ' ';
    }
    
    // Dizaines et unités
    if ($number > 0) {
        if ($number < 10) {
            $result .= $units[$number];
        } elseif ($number < 20) {
            $result .= $teens[$number - 10];
        } elseif ($number < 70) {
            $ten = floor($number / 10);
            $unit = $number % 10;
            if ($unit == 0) {
                $result .= $tens[$ten] . ($ten == 8 ? 's' : '');
            } elseif ($unit == 1 && $ten != 8) {
                $result .= $tens[$ten] . '-et-un';
            } else {
                $result .= $tens[$ten] . '-' . $units[$unit];
            }
        } elseif ($number < 80) {
            $unit = $number % 10;
            if ($unit == 0) {
                $result .= 'soixante-dix';
            } else {
                $result .= 'soixante-' . $teens[$unit];
            }
        } elseif ($number < 90) {
            $unit = $number % 10;
            if ($unit == 0) {
                $result .= 'quatre-vingts';
            } else {
                $result .= 'quatre-vingt-' . $units[$unit];
            }
        } else {
            $unit = $number % 10;
            if ($unit == 0) {
                $result .= 'quatre-vingt-dix';
            } else {
                $result .= 'quatre-vingt-' . $teens[$unit];
            }
        }
    }
    
    return trim($result);
}

// Formater le montant en FCFA
function formatAmount($amount) {
    return number_format(floor($amount), 0, ',', ' ') . ' FCFA';
}

// Incrémenter un compteur
function incrementCounter($data, $type) {
    $data['counters'][$type]++;
    return $data['counters'][$type];
}

// Générer un numéro formaté
function generateNumber($type, $year) {
    $data = loadData();
    $counter = incrementCounter($data, $type);
    $prefixes = [
        'devis' => 'DEV',
        'facture_vitre' => 'FV',
        'facture_accessoire' => 'FA',
        'facture_construction' => 'FC'
    ];
    $prefix = $prefixes[$type] ?? 'DOC';
    $number = str_pad($counter, 4, '0', STR_PAD_LEFT);
    saveData($data);
    return $prefix . '-' . $year . '-' . $number;
}

initData();
?>
