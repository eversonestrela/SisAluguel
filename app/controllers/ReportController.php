<?php

namespace Controllers;

use Core\Controller;
use Core\Auth;
use Core\Database;
use Repositories\BoletoRepository;
use Repositories\ContractRepository;
use Repositories\PropertyRepository;

class ReportController extends Controller
{
    private BoletoRepository   $boletos;
    private ContractRepository $contracts;
    private PropertyRepository $properties;

    public function __construct()
    {
        $this->boletos    = new BoletoRepository();
        $this->contracts  = new ContractRepository();
        $this->properties = new PropertyRepository();
    }

    public function index(array $params): void
    {
        $this->requireRole('admin', 'owner');

        $year     = (int) $this->input('year', date('Y'));
        $ownerId  = Auth::isOwner() ? Auth::id() : (int) $this->input('owner_id', 0);

        $monthlyData     = $this->getMonthlyRevenue($year, $ownerId);
        $summary         = $this->getSummary($ownerId);

        $this->render('reports/index', [
            'pageTitle'       => 'Relatórios',
            'year'            => $year,
            'monthlyData'     => $monthlyData,
            'summary'         => $summary,
            'ownerId'         => $ownerId,
            'totalYear'       => (float) ($summary['total_paid'] ?? 0),
            'boletosPaidCount'=> (int)   ($summary['boletos_paid_count'] ?? 0),
            'contractsActive' => (int)   ($summary['contracts'] ?? 0),
        ]);
    }

    // ----------------------------------------------------------------

    private function getMonthlyRevenue(int $year, int $ownerId = 0): array
    {
        $params = ["{$year}-%"];
        $where  = "mes_referencia LIKE ?";

        if ($ownerId) {
            $where   .= " AND c.proprietario_id = ?";
            $params[] = $ownerId;
        }

        return Database::query(
            "SELECT CAST(SUBSTRING(b.mes_referencia, 6, 2) AS UNSIGNED) AS month,
                    SUM(CASE WHEN b.status = 'paid' THEN b.valor_total ELSE 0 END) AS total,
                    COUNT(CASE WHEN b.status = 'paid' THEN 1 END)                  AS count
             FROM boletos b
             INNER JOIN contratos c ON c.id = b.contrato_id
             WHERE {$where}
             GROUP BY b.mes_referencia
             ORDER BY b.mes_referencia",
            $params
        );
    }

    private function getSummary(int $ownerId = 0): array
    {
        $ownerFilter = $ownerId ? "AND c.proprietario_id = {$ownerId}" : '';

        $row = Database::queryOne(
            "SELECT
                SUM(CASE WHEN b.status = 'paid'    THEN b.valor_total ELSE 0 END) AS total_paid,
                SUM(CASE WHEN b.status = 'pending' THEN b.valor_total ELSE 0 END) AS total_pending,
                SUM(CASE WHEN b.status = 'overdue' THEN b.valor_total ELSE 0 END) AS total_overdue,
                COUNT(CASE WHEN b.status = 'paid' THEN 1 END)                     AS boletos_paid_count,
                COUNT(DISTINCT b.contrato_id)                                      AS contracts
             FROM boletos b
             INNER JOIN contratos c ON c.id = b.contrato_id
             WHERE 1=1 {$ownerFilter}"
        );

        return $row ?: ['total_paid'=>0,'total_pending'=>0,'total_overdue'=>0,'boletos_paid_count'=>0,'contracts'=>0];
    }
}
