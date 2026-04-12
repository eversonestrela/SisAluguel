<?php

namespace Services;

use Repositories\MaintenanceRepository;
use Core\Logger;

class MaintenanceService
{
    private MaintenanceRepository $maintenances;

    public function __construct()
    {
        $this->maintenances = new MaintenanceRepository();
    }

    public function open(array $data): int
    {
        $id = $this->maintenances->insert([
            'contract_id' => $data['contract_id'],
            'tenant_id'   => $data['tenant_id'],
            'property_id' => $data['property_id'],
            'title'       => $data['title'],
            'description' => $data['description'],
            'category'    => $data['category']  ?? 'other',
            'priority'    => $data['priority']  ?? 'medium',
            'status'      => 'open',
        ]);

        Logger::log('maintenance_opened', "Chamado #{$id} aberto.");
        return $id;
    }

    public function updateStatus(int $id, string $status, string $notes, int $userId): void
    {
        $update = [
            'status'      => $status,
            'admin_notes' => $notes,
        ];

        if ($status === 'completed') {
            $update['completed_at'] = date('Y-m-d H:i:s');
        }

        $this->maintenances->update($id, $update);
        Logger::log('maintenance_updated', "Chamado #{$id} status: {$status}.", $userId);
    }
}
