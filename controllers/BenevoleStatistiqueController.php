<?php

declare(strict_types=1);

class BenevoleStatistiqueController
{
    public function __construct(
        private PDO $pdo,
        private Benevole $benevoles,
        private Participation $participations
    ) {}

    public function index(): void
    {
        $benevoleCount = (int) $this->pdo->query('SELECT COUNT(*) FROM benevole')->fetchColumn();
        $participationCount = (int) $this->pdo->query(
            "SELECT COUNT(*) FROM participation WHERE statut <> 'Annulee'"
        )->fetchColumn();
        $activeVolunteerCount = (int) $this->pdo->query(
            "SELECT COUNT(DISTINCT id_benevole) FROM participation WHERE statut <> 'Annulee'"
        )->fetchColumn();
        $campaignStats = $this->pdo->query(
            "SELECT c.titre,
                    COUNT(CASE WHEN p.statut <> 'Annulee' THEN p.id_participation END) AS participation_count
             FROM campagne c
             LEFT JOIN participation p ON p.id_campagne = c.id_campagne
             GROUP BY c.id_campagne, c.titre, c.`date`
             ORDER BY c.`date`, c.id_campagne"
        )->fetchAll();

        require __DIR__ . '/../views/statistics/benevoles.php';
    }

    public function exportParticipationHistory(): void
    {
        $filterVolunteerId = (int) ($_GET['id_benevole'] ?? 0);
        $participations = $filterVolunteerId > 0
            ? $this->participations->getHistory($filterVolunteerId)
            : $this->participations->getHistory();
        $participations = array_values(array_filter(
            $participations,
            static fn (array $p): bool => $p['statut'] !== 'Annulee'
        ));
        $benevole = $filterVolunteerId > 0
            ? $this->benevoles->getById($filterVolunteerId)
            : null;

        require_once __DIR__ . '/../libs/fpdf/fpdf.php';

        $pdf = new FPDF('L', 'mm', 'A4');
        $pdf->SetTitle('Historique des participations');
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 12);
        $pdf->AddPage();

        $today = new DateTimeImmutable('now', new DateTimeZone('Africa/Tunis'));
        $pdf->SetFont('Helvetica', 'B', 16);
        $pdf->SetTextColor(25, 135, 84);
        $pdf->Cell(0, 10, $this->pdfText('Green Tunisia'), 0, 1);
        $pdf->SetFont('Helvetica', 'B', 12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(0, 8, $this->pdfText('Historique des participations'), 0, 1);
        if ($benevole) {
            $pdf->SetFont('Helvetica', '', 10);
            $pdf->Cell(
                0,
                6,
                $this->pdfText('Bénévole : ' . $benevole['prenom'] . ' ' . $benevole['nom']),
                0,
                1
            );
        }
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->Cell(0, 6, $this->pdfText('Exporté le ' . $today->format('d/m/Y H:i')), 0, 1);
        $pdf->Ln(4);

        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->SetFillColor(25, 135, 84);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->Cell(55, 8, $this->pdfText('Bénévole'), 1, 0, 'L', true);
        $pdf->Cell(58, 8, $this->pdfText('Email'), 1, 0, 'L', true);
        $pdf->Cell(85, 8, $this->pdfText('Campagne'), 1, 0, 'L', true);
        $pdf->Cell(39, 8, $this->pdfText('Date campagne'), 1, 0, 'C', true);
        $pdf->Cell(40, 8, $this->pdfText('Date inscription'), 1, 1, 'C', true);

        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(0, 0, 0);
        if (!$participations) {
            $pdf->Cell(277, 8, $this->pdfText('Aucune participation enregistrée.'), 1, 1, 'C');
        }
        foreach ($participations as $participation) {
            $pdf->Cell(
                55,
                8,
                $this->pdfText($this->truncatePdfText($participation['prenom'] . ' ' . $participation['nom'], 30)),
                1
            );
            $pdf->Cell(58, 8, $this->pdfText($this->truncatePdfText($participation['email'], 32)), 1);
            $pdf->Cell(85, 8, $this->pdfText($this->truncatePdfText($participation['titre'], 48)), 1);
            $pdf->Cell(39, 8, $this->pdfText(date('d/m/Y', strtotime($participation['date_campagne']))), 1, 0, 'C');
            $inscriptionDate = $participation['date_inscription'] !== null
                ? date('d/m/Y H:i', strtotime($participation['date_inscription']))
                : '';
            $pdf->Cell(40, 8, $this->pdfText($inscriptionDate), 1, 1, 'C');
        }

        $pdf->Ln(4);
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->Cell(0, 6, $this->pdfText('Total : ' . count($participations) . ' participation(s)'), 0, 1);
        $pdf->Output('D', 'historique_participations_' . $today->format('Y-m-d') . '.pdf');
    }

    private function pdfText(string $value): string
    {
        $converted = iconv('UTF-8', 'windows-1252//TRANSLIT', $value);
        if ($converted === false) {
            throw new RuntimeException('Impossible de convertir le texte pour le PDF.');
        }
        return $converted;
    }

    private function truncatePdfText(string $value, int $maxLength): string
    {
        if (iconv_strlen($value, 'UTF-8') <= $maxLength) {
            return $value;
        }
        return iconv_substr($value, 0, $maxLength - 3, 'UTF-8') . '...';
    }
}
