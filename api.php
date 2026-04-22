<?php
require_once 'includes/config.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$data = loadData();

try {
    switch ($action) {
        // === GESTION DES VITRES ===
        case 'get_vitres':
            echo json_encode(['success' => true, 'data' => $data['vitres']]);
            break;
            
        case 'add_vitre':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $vitre = [
                    'id' => generateId(),
                    'reference' => $input['reference'],
                    'designation' => $input['designation'],
                    'prix' => (int)$input['prix']
                ];
                $data['vitres'][] = $vitre;
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Vitre ajoutée avec succès']);
            }
            break;
            
        case 'update_vitre':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                foreach ($data['vitres'] as &$vitre) {
                    if ($vitre['id'] === $input['id']) {
                        $vitre['reference'] = $input['reference'];
                        $vitre['designation'] = $input['designation'];
                        $vitre['prix'] = (int)$input['prix'];
                        break;
                    }
                }
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Vitre modifiée avec succès']);
            }
            break;
            
        case 'delete_vitre':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $data['vitres'] = array_filter($data['vitres'], function($v) use ($input) {
                    return $v['id'] !== $input['id'];
                });
                $data['vitres'] = array_values($data['vitres']);
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Vitre supprimée avec succès']);
            }
            break;
            
        // === GESTION DES ACCESSOIRES ===
        case 'get_accessoires':
            echo json_encode(['success' => true, 'data' => $data['accessoires']]);
            break;
            
        case 'add_accessoire':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $accessoire = [
                    'id' => generateId(),
                    'reference' => $input['reference'],
                    'designation' => $input['designation'],
                    'prix' => (int)$input['prix'],
                    'stock_initial' => (int)$input['stock_initial'],
                    'stock_actuel' => (int)$input['stock_initial']
                ];
                $data['accessoires'][] = $accessoire;
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Accessoire ajouté avec succès']);
            }
            break;
            
        case 'update_accessoire':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                foreach ($data['accessoires'] as &$accessoire) {
                    if ($accessoire['id'] === $input['id']) {
                        $accessoire['reference'] = $input['reference'];
                        $accessoire['designation'] = $input['designation'];
                        $accessoire['prix'] = (int)$input['prix'];
                        $accessoire['stock_initial'] = (int)$input['stock_initial'];
                        break;
                    }
                }
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Accessoire modifié avec succès']);
            }
            break;
            
        case 'delete_accessoire':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                $data['accessoires'] = array_filter($data['accessoires'], function($a) use ($input) {
                    return $a['id'] !== $input['id'];
                });
                $data['accessoires'] = array_values($data['accessoires']);
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Accessoire supprimé avec succès']);
            }
            break;
            
        case 'update_stock':
            if ($method === 'POST') {
                $input = json_decode(file_get_contents('php://input'), true);
                foreach ($data['accessoires'] as &$accessoire) {
                    if ($accessoire['id'] === $input['id']) {
                        $accessoire['quantite_vendue'] = (int)$input['quantite_vendue'];
                        $accessoire['stock_restant'] = $accessoire['stock_initial'] - (int)$input['quantite_vendue'];
                        break;
                    }
                }
                saveData($data);
                echo json_encode(['success' => true, 'message' => 'Stock mis à jour']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Action inconnue']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
