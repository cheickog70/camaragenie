<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$data = loadData();

try {
    switch ($action) {
        // === DEVIS ===
        case 'get_devis':
            echo json_encode(['success' => true, 'data' => $data['devis']]);
            break;
            
        case 'add_devis':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $year = date('Y');
                $numero = generateNumber('devis', $year);
                $devis = [
                    'id' => generateId(),
                    'numero' => $numero,
                    'nom' => $input['nom'],
                    'telephone' => $input['telephone'],
                    'date' => $input['date'],
                    'lignes' => $input['lignes'],
                    'total' => (int)$input['total']
                ];
                $data['devis'][] = $devis;
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Devis enregistré', 'numero' => $numero]);
            }
            break;
            
        case 'delete_devis':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $data['devis'] = array_filter($data['devis'], function($d) use ($input) {
                    return $d['id'] !== $input['id'];
                });
                $data['devis'] = array_values($data['devis']);
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Devis supprimé']);
            }
            break;
            
        // === FACTURES VITRES ===
        case 'get_factures_vitres':
            echo json_encode(['success' => true, 'data' => $data['factures_vitres']]);
            break;
            
        case 'add_facture_vitre':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $year = date('Y');
                $numero = generateNumber('facture_vitre', $year);
                $facture = [
                    'id' => generateId(),
                    'numero' => $numero,
                    'nom' => $input['nom'],
                    'telephone' => $input['telephone'],
                    'date' => $input['date'],
                    'lignes' => $input['lignes'],
                    'total' => (int)$input['total']
                ];
                $data['factures_vitres'][] = $facture;
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Facture vitre enregistrée', 'numero' => $numero]);
            }
            break;
            
        case 'delete_facture_vitre':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $data['factures_vitres'] = array_filter($data['factures_vitres'], function($f) use ($input) {
                    return $f['id'] !== $input['id'];
                });
                $data['factures_vitres'] = array_values($data['factures_vitres']);
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Facture vitre supprimée']);
            }
            break;
            
        // === FACTURES ACCESSOIRES ===
        case 'get_factures_accessoires':
            echo json_encode(['success' => true, 'data' => $data['factures_accessoires']]);
            break;
            
        case 'add_facture_accessoire':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $year = date('Y');
                $numero = generateNumber('facture_accessoire', $year);
                $facture = [
                    'id' => generateId(),
                    'numero' => $numero,
                    'nom' => $input['nom'],
                    'telephone' => $input['telephone'],
                    'date' => $input['date'],
                    'lignes' => $input['lignes'],
                    'total' => (int)$input['total']
                ];
                $data['factures_accessoires'][] = $facture;
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Facture accessoire enregistrée', 'numero' => $numero]);
            }
            break;
            
        case 'delete_facture_accessoire':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $data['factures_accessoires'] = array_filter($data['factures_accessoires'], function($f) use ($input) {
                    return $f['id'] !== $input['id'];
                });
                $data['factures_accessoires'] = array_values($data['factures_accessoires']);
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Facture accessoire supprimée']);
            }
            break;
            
        // === FACTURES CONSTRUCTIONS ===
        case 'get_factures_constructions':
            echo json_encode(['success' => true, 'data' => $data['factures_constructions']]);
            break;
            
        case 'add_facture_construction':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $year = date('Y');
                $numero = generateNumber('facture_construction', $year);
                $facture = [
                    'id' => generateId(),
                    'numero' => $numero,
                    'nom' => $input['nom'],
                    'telephone' => $input['telephone'],
                    'date' => $input['date'],
                    'lignes' => $input['lignes'],
                    'total' => (int)$input['total']
                ];
                $data['factures_constructions'][] = $facture;
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Facture construction enregistrée', 'numero' => $numero]);
            }
            break;
            
        case 'delete_facture_construction':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $data['factures_constructions'] = array_filter($data['factures_constructions'], function($f) use ($input) {
                    return $f['id'] !== $input['id'];
                });
                $data['factures_constructions'] = array_values($data['factures_constructions']);
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Facture construction supprimée']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Action inconnue']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
