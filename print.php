<?php
require_once 'includes/config.php';
require_once 'fpdf/fpdf.php';

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Camara Genie Construction', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Gestion de Vitres et Accessoires', 0, 1, 'C');
        $this->Ln(10);
    }
    
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

$data = loadData();
$document = null;

switch ($type) {
    case 'devis':
        foreach ($data['devis'] as $d) {
            if ($d['id'] === $id) {
                $document = $d;
                break;
            }
        }
        $title = 'DEVIS';
        break;
        
    case 'fv':
        foreach ($data['factures_vitres'] as $f) {
            if ($f['id'] === $id) {
                $document = $f;
                break;
            }
        }
        $title = 'FACTURE VITRES';
        break;
        
    case 'fa':
        foreach ($data['factures_accessoires'] as $f) {
            if ($f['id'] === $id) {
                $document = $f;
                break;
            }
        }
        $title = 'FACTURE ACCESSOIRES';
        break;
        
    case 'fc':
        foreach ($data['factures_constructions'] as $f) {
            if ($f['id'] === $id) {
                $document = $f;
                break;
            }
        }
        $title = 'FACTURE CONSTRUCTIONS';
        break;
}

if (!$document) {
    die('Document non trouve');
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 11);

// En-tête du document
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, $title, 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 11);
$pdf->Cell(40, 7, 'Numero: ', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 7, $document['numero'], 0, 1);
$pdf->SetFont('Arial', '', 11);

$pdf->Cell(40, 7, 'Client: ', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 7, $document['nom'], 0, 1);
$pdf->SetFont('Arial', '', 11);

$pdf->Cell(40, 7, 'Telephone: ', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 7, $document['telephone'], 0, 1);
$pdf->SetFont('Arial', '', 11);

$pdf->Cell(40, 7, 'Date: ', 0, 0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 7, date('d/m/Y', strtotime($document['date'])), 0, 1);
$pdf->Ln(10);

// Tableau des lignes
$pdf->SetFont('Arial', 'B', 10);

if ($type === 'fv') {
    // Facture Vitres avec colonnes specifiques
    $pdf->Cell(15, 7, 'Ref', 1);
    $pdf->Cell(50, 7, 'Designation', 1);
    $pdf->Cell(20, 7, 'Qte', 1, 0, 'C');
    $pdf->Cell(25, 7, 'Prix Base', 1, 0, 'R');
    $pdf->Cell(20, 7, 'Long', 1, 0, 'C');
    $pdf->Cell(20, 7, 'Larg', 1, 0, 'C');
    $pdf->Cell(30, 7, 'P.U.', 1, 0, 'R');
    $pdf->Cell(30, 7, 'Total', 1, 1, 'R');
} else {
    // Autres documents (Devis, FA, FC)
    $pdf->Cell(80, 7, 'Designation', 1);
    $pdf->Cell(25, 7, 'Quantite', 1, 0, 'C');
    $pdf->Cell(35, 7, 'Prix Unitaire', 1, 0, 'R');
    $pdf->Cell(40, 7, 'Total', 1, 1, 'R');
}

$pdf->SetFont('Arial', '', 10);

foreach ($document['lignes'] as $ligne) {
    if ($type === 'fv') {
        $pdf->Cell(15, 6, $ligne['reference'] ?? '', 1);
        $pdf->Cell(50, 6, substr($ligne['designation'], 0, 25), 1);
        $pdf->Cell(20, 6, $ligne['quantite'], 1, 0, 'C');
        $pdf->Cell(25, 6, number_format($ligne['prix_base'] ?? 0, 0, ',', ' '), 1, 0, 'R');
        $pdf->Cell(20, 6, $ligne['long'] ?? '1', 1, 0, 'C');
        $pdf->Cell(20, 6, $ligne['larg'] ?? '1', 1, 0, 'C');
        $pdf->Cell(30, 6, number_format($ligne['prix_unitaire'], 0, ',', ' '), 1, 0, 'R');
        $pdf->Cell(30, 6, number_format($ligne['total'], 0, ',', ' '), 1, 1, 'R');
    } else {
        $pdf->Cell(80, 6, substr($ligne['designation'], 0, 40), 1);
        $pdf->Cell(25, 6, $ligne['quantite'], 1, 0, 'C');
        $pdf->Cell(35, 6, number_format($ligne['prix_unitaire'], 0, ',', ' '), 1, 0, 'R');
        $pdf->Cell(40, 6, number_format($ligne['total'], 0, ',', ' '), 1, 1, 'R');
    }
}

// Total
$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(130, 8, 'TOTAL A PAYER:', 1, 0, 'R');
$pdf->Cell(40, 8, number_format($document['total'], 0, ',', ' ') . ' FCFA', 1, 1, 'R');

// Total en lettres
$pdf->Ln(5);
$pdf->SetFont('Arial', 'I', 10);
$totalLettres = numberToLetters($document['total']);
$pdf->MultiCell(0, 6, 'Arrete le present devis/facture a la somme de : ' . ucfirst($totalLettres) . ' FCFA', 0, 'L');

$pdf->Ln(15);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 6, 'Merci de votre confiance!', 0, 1, 'C');

$pdf->Output();
?>
