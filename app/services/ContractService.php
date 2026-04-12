<?php

namespace Services;

use Repositories\ContractRepository;
use Repositories\BoletoRepository;
use Repositories\PropertyRepository;
use Core\Logger;
use Core\Database;

class ContractService
{
    private ContractRepository  $contracts;
    private BoletoRepository    $boletos;
    private PropertyRepository  $properties;

    public function __construct()
    {
        $this->contracts  = new ContractRepository();
        $this->boletos    = new BoletoRepository();
        $this->properties = new PropertyRepository();
    }

    public function create(array $data, int $adminId): int
    {
        Database::beginTransaction();
        try {
            $contractId = $this->contracts->insert([
                'property_id'   => $data['property_id'],
                'owner_id'      => $data['owner_id'],
                'tenant_id'     => $data['tenant_id'],
                'start_date'    => $data['start_date'],
                'end_date'      => $data['end_date'],
                'rent_value'    => $data['rent_value'],
                'deposit_value' => $data['deposit_value'] ?? 0,
                'payment_day'   => $data['payment_day']   ?? 5,
                'status'        => 'active',
                'notes'         => $data['notes'] ?? '',
            ]);

            // Mark property as rented
            $this->properties->update((int) $data['property_id'], ['status' => 'rented']);

            Database::commit();
            Logger::log('contract_created', "Contrato #{$contractId} criado.", $adminId);

            return $contractId;
        } catch (\Throwable $e) {
            Database::rollback();
            throw $e;
        }
    }

    public function cancel(int $contractId, int $userId): void
    {
        $contract = $this->contracts->findById($contractId);
        if (!$contract) return;

        $this->contracts->update($contractId, ['status' => 'cancelled']);
        $this->properties->update((int) $contract['property_id'], ['status' => 'available']);

        Logger::log('contract_cancelled', "Contrato #{$contractId} cancelado.", $userId);
    }

    public function uploadDocument(int $contractId, array $file): string
    {
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed  = ['pdf', 'doc', 'docx'];

        if (!in_array($ext, $allowed, true)) {
            throw new \InvalidArgumentException('Formato de arquivo não permitido. Use PDF, DOC ou DOCX.');
        }

        if ($file['size'] > 10 * 1024 * 1024) {
            throw new \InvalidArgumentException('Arquivo muito grande. Máximo 10 MB.');
        }

        $dir = PUBLIC_PATH . '/uploads/contracts';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = "contract_{$contractId}_" . time() . ".{$ext}";
        $dest     = $dir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new \RuntimeException('Falha ao salvar o arquivo.');
        }

        $path = "/uploads/contracts/{$filename}";
        $this->contracts->update($contractId, ['document_path' => $path]);
        return $path;
    }
}
