<?php

include_once __DIR__ . '/../racine.php';
require_once __DIR__ . '/../vendor/autoload.php';
include_once RACINE . '/services/RdvService.php';

session_start();
require_once __DIR__ . '/auth_guard.php';
requirePatientRole();

if (!isset($_GET['id'])) {
    die('Identifiant de rendez-vous manquant.');
}

$rdvService = new RdvService();
$rdvId = (int) $_GET['id'];
$rdv = $rdvService->getRdvById($rdvId);

if (!$rdv) {
    die('Rendez-vous introuvable.');
}

$date = htmlspecialchars($rdv['date']);
$heure = (new DateTime($rdv['heureRdv']))->format('H:i');

// --- TCPDF Initialization ---
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

// Document metadata
$pdf->SetCreator('MediBooking');
$pdf->SetAuthor('MediBooking Clinic');
$pdf->SetTitle('Confirmation de RDV - ' . $rdv['patient_nom']);

// Remove default header/footer lines and configure margins
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(true, 15);
$pdf->AddPage();

// --- Header Section: Logo + Clinic Header ---
$logoPath = RACINE . '/img/stethoscope(1).png';
$logoWidth = 22;
$logoHeight = 22;

if (file_exists($logoPath)) {
    $imgData = file_get_contents($logoPath);
    // Draw logo at top-left
    $pdf->Image('@' . $imgData, 15, 15, $logoWidth, $logoHeight, 'PNG');
}

// Title block aligned with logo
$pdf->SetXY(42, 14);
$pdf->SetFont('helvetica', 'B', 19);
$pdf->SetTextColor(15, 76, 129); // Modern clinical navy
$pdf->Cell(0, 8, 'MediBooking', 0, 1, 'L');

$pdf->SetX(42);
$pdf->SetFont('helvetica', '', 10);
$pdf->SetTextColor(110, 120, 135);
$pdf->Cell(0, 5, 'Confirmation officielle de rendez-vous médical', 0, 1, 'L');

// Move cursor clearly below header/logo area
$pdf->SetY(42);

// --- Structured Styled Content ---
$html = '
<style>
    .card {
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
    }
    .card-header {
        background-color: #0F4C81;
        color: #FFFFFF;
        font-size: 11pt;
        font-weight: bold;
    }
    .badge-box {
        background-color: #EBF4FF;
        border: 1px solid #BFDBFE;
    }
    .label {
        font-weight: bold;
        color: #475569;
        font-size: 10pt;
        width: 32%;
    }
    .value {
        color: #1E293B;
        font-size: 10pt;
        width: 68%;
    }
    .footer-note {
        font-size: 8.5pt;
        color: #64748B;
        text-align: center;
    }
</style>

<!-- Primary Appointment Overview Box -->
<table class="badge-box" cellpadding="10" cellspacing="0" width="100%">
    <tr>
        <td width="50%" align="center">
            <span style="font-size: 9pt; color: #1E40AF; text-transform: uppercase;">Date du Rendez-vous</span><br>
            <span style="font-size: 15pt; font-weight: bold; color: #1E3A8A;">' . $date . '</span>
        </td>
        <td width="50%" align="center" style="border-left: 1px solid #BFDBFE;">
            <span style="font-size: 9pt; color: #1E40AF; text-transform: uppercase;">Heure</span><br>
            <span style="font-size: 15pt; font-weight: bold; color: #1E3A8A;">' . $heure . '</span>
        </td>
    </tr>
</table>

<br><br>

<!-- Patient Information Section -->
<table class="card" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <td class="card-header" colspan="2">INFORMATIONS DU PATIENT</td>
    </tr>
    <tr>
        <td class="label" style="border-bottom: 1px solid #EDF2F7;">Nom complet :</td>
        <td class="value" style="border-bottom: 1px solid #EDF2F7;"><strong>' . htmlspecialchars($rdv['patient_nom'] . ' ' . $rdv['patient_prenom']) . '</strong></td>
    </tr>
    <tr>
        <td class="label">Numéro de téléphone :</td>
        <td class="value">' . htmlspecialchars($rdv['patient_telephone']) . '</td>
    </tr>
</table>

<br><br>

<!-- Doctor Information Section -->
<table class="card" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <td class="card-header" colspan="2">INFORMATIONS DU PRATICIEN & CABINET</td>
    </tr>
    <tr>
        <td class="label" style="border-bottom: 1px solid #EDF2F7;">Médecin :</td>
        <td class="value" style="border-bottom: 1px solid #EDF2F7;"><strong>Dr. ' . htmlspecialchars($rdv['medecin_nom'] . ' ' . $rdv['medecin_prenom']) . '</strong></td>
    </tr>
    <tr>
        <td class="label" style="border-bottom: 1px solid #EDF2F7;">Spécialité :</td>
        <td class="value" style="border-bottom: 1px solid #EDF2F7;">' . htmlspecialchars($rdv['specialite']) . '</td>
    </tr>
    <tr>
        <td class="label" style="border-bottom: 1px solid #EDF2F7;">Contact cabinet :</td>
        <td class="value" style="border-bottom: 1px solid #EDF2F7;">' . htmlspecialchars($rdv['medecin_telephone']) . '</td>
    </tr>
    <tr>
        <td class="label">Adresse du cabinet :</td>
        <td class="value">' . nl2br(htmlspecialchars($rdv['adresse'])) . '</td>
    </tr>
</table>

<br><br><br>
<p class="footer-note">
    Document généré automatiquement le ' . date('d/m/Y à H:i') . ' par la plateforme <strong>MediBooking</strong>.<br>
    Veuillez vous présenter au cabinet 10 minutes avant l\'horaire indiqué muni de votre pièce d\'identité.
</p>
';

$pdf->writeHTML($html, true, false, true, false, '');

// Clean any accidental output buffer before streaming PDF
if (ob_get_length()) {
    ob_end_clean();
}

// Output
$filename = 'rdv_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $rdv['patient_nom'] . '_' . $rdv['patient_prenom']) . '.pdf';
$pdf->Output($filename, 'I'); // Use 'I' to preview inline in browser, or 'D' to force immediate download