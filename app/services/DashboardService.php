<?php

namespace Services;

use Repositories\ContractRepository;
use Repositories\BoletoRepository;
use Repositories\PropertyRepository;
use Repositories\MaintenanceRepository;
use Repositories\MessageRepository;
use Repositories\UserRepository;
use Core\Database;

class DashboardService
{
    private ContractRepository    $contracts;
    private BoletoRepository      $boletos;
    private PropertyRepository    $properties;
    private MaintenanceRepository $maintenances;
    private MessageRepository     $messages;
    private UserRepository        $users;

    public function __construct()
    {
        $this->contracts    = new ContractRepository();
        $this->boletos      = new BoletoRepository();
        $this->properties   = new PropertyRepository();
        $this->maintenances = new MaintenanceRepository();
        $this->messages     = new MessageRepository();
        $this->users        = new UserRepository();
    }

    public function getAdminStats(): array
    {
        $this->boletos->markOverdue();

        return [
            'total_received'       => $this->boletos->sumPaid(),
            'boletos_pending'      => $this->boletos->countByStatus('pending'),
            'boletos_overdue'      => $this->boletos->countByStatus('overdue'),
            'contracts_active'     => $this->contracts->countActive(),
            'maintenances_open'    => $this->maintenances->countOpen(),
            'properties_available' => $this->properties->count('status = "available"'),
            'users_tenants'        => $this->users->count('perfil = "tenant"'),
            'users_owners'        => $this->users->count('perfil = "owner"'),
            'recent_boletos'       => $this->recentBoletos(),
            'recent_contracts'     => $this->recentContracts(),
            'monthly_chart'        => $this->monthlyChart(),
        ];
    }

    public function getOwnerStats(int $ownerId): array
    {
        $this->boletos->markOverdue();

        return [
            'total_received'   => $this->boletos->sumPaidByOwner($ownerId),
            'contracts_active' => $this->contracts->searchCount(['owner_id' => $ownerId, 'status' => 'active']),
            'boletos_pending'  => $this->boletos->searchCount(['owner_id' => $ownerId, 'status' => 'pending']),
            'boletos_overdue'  => $this->boletos->searchCount(['owner_id' => $ownerId, 'status' => 'overdue']),
            'maintenances_open'=> $this->maintenancesByOwner($ownerId),
            'properties'       => $this->properties->findByOwner($ownerId),
            'recent_boletos'   => $this->boletos->search(['owner_id' => $ownerId], 5),
        ];
    }

    public function getTenantStats(int $tenantId): array
    {
        $this->boletos->markOverdue();

        $contract = $this->contracts->findByTenant($tenantId);

        // Next unpaid boleto (overdue first, then pending)
        $nextBoleto = null;
        if ($contract) {
            $overdue = $this->boletos->search(['contract_id' => $contract['id'], 'status' => 'overdue'], 1);
            if ($overdue) {
                $nextBoleto = $overdue[0];
            } else {
                $pending = $this->boletos->search(['contract_id' => $contract['id'], 'status' => 'pending'], 1);
                if ($pending) $nextBoleto = $pending[0];
            }
        }

        return [
            'contract'           => $contract,
            'next_boleto'        => $nextBoleto,
            'boletos_pending'    => $contract ? $this->boletos->searchCount(['contract_id' => $contract['id'], 'status' => 'pending']) : 0,
            'boletos_overdue'    => $contract ? $this->boletos->searchCount(['contract_id' => $contract['id'], 'status' => 'overdue']) : 0,
            'maintenances_open'  => $this->maintenances->countByTenant($tenantId),
            'unread_messages'    => $this->messages->countUnread($tenantId),
            'recent_boletos'     => $contract
                                     ? $this->boletos->search(['contract_id' => $contract['id']], 5)
                                     : [],
        ];
    }

    // ----------------------------------------------------------------

    private function recentBoletos(): array
    {
        return $this->boletos->search([], 5);
    }

    private function recentContracts(): array
    {
        return $this->contracts->search([], 5);
    }

    private function maintenancesByOwner(int $ownerId): int
    {
        $row = Database::queryOne(
            'SELECT COUNT(*) as total
             FROM manutencoes m
             INNER JOIN imoveis p ON p.id = m.imovel_id
             WHERE p.proprietario_id = ? AND m.status IN ("open","in_progress")',
            [$ownerId]
        );
        return (int) ($row['total'] ?? 0);
    }

    private function monthlyChart(): array
    {
        $rows = Database::query(
            'SELECT mes_referencia AS reference_month, SUM(valor_total) as total
             FROM boletos
             WHERE status = "paid" AND mes_referencia >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 6 MONTH), "%Y-%m")
             GROUP BY mes_referencia
             ORDER BY mes_referencia'
        );
        return $rows;
    }
}
