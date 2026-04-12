<?php

namespace Services;

use Repositories\BoletoRepository;
use Repositories\ContractRepository;
use Core\Database;
use Core\Logger;

class BoletoService
{
    private BoletoRepository   $boletos;
    private ContractRepository $contracts;

    public function __construct()
    {
        $this->boletos   = new BoletoRepository();
        $this->contracts = new ContractRepository();
    }

    /**
     * Gera um boleto para o mês de referência informado.
     * Formato referenceMonth: YYYY-MM
     */
    public function generate(int $contractId, string $referenceMonth, int $userId): int
    {
        $contract = $this->contracts->findById($contractId);
        if (!$contract) {
            throw new \InvalidArgumentException("Contrato #{$contractId} não encontrado.");
        }

        if ($this->boletos->existsForMonth($contractId, $referenceMonth)) {
            throw new \RuntimeException("Boleto para {$referenceMonth} já existe neste contrato.");
        }

        [$year, $month] = explode('-', $referenceMonth);
        $dueDate = sprintf('%04d-%02d-%02d', (int)$year, (int)$month, $contract['payment_day']);

        $boletoId = $this->boletos->insert([
            'contract_id'     => $contractId,
            'reference_month' => $referenceMonth,
            'due_date'        => $dueDate,
            'value'           => $contract['rent_value'],
            'fine_value'      => 0.00,
            'interest_value'  => 0.00,
            'total_value'     => $contract['rent_value'],
            'status'          => 'pending',
            'barcode'         => $this->generateBarcode($contractId, $referenceMonth),
        ]);

        Logger::log('boleto_generated', "Boleto #{$boletoId} gerado ({$referenceMonth}).", $userId);
        return $boletoId;
    }

    /**
     * Gerar boletos em lote para múltiplos meses
     */
    public function generateBatch(int $contractId, string $from, string $to, int $userId): int
    {
        $start   = new \DateTime($from . '-01');
        $end     = new \DateTime($to   . '-01');
        $count   = 0;

        while ($start <= $end) {
            $ym = $start->format('Y-m');
            try {
                $this->generate($contractId, $ym, $userId);
                $count++;
            } catch (\RuntimeException) {
                // skip already existing
            }
            $start->modify('+1 month');
        }

        return $count;
    }

    public function markPaid(int $boletoId, string $paymentDate, int $userId): void
    {
        $boleto = $this->boletos->findById($boletoId);
        if (!$boleto) {
            throw new \InvalidArgumentException("Boleto não encontrado.");
        }

        // Apply fines/interest if overdue
        $fineValue     = 0.0;
        $interestValue = 0.0;
        $configs       = $this->getConfigs();

        $due     = new \DateTime($boleto['due_date']);
        $payment = new \DateTime($paymentDate);
        if ($payment > $due) {
            $days          = (int) $due->diff($payment)->days;
            $fineValue     = $boleto['value'] * ((float)$configs['fine_percentage'] / 100);
            $interestValue = $boleto['value'] * ((float)$configs['interest_percentage'] / 100) * ($days / 30);
        }

        $this->boletos->update($boletoId, [
            'status'         => 'paid',
            'payment_date'   => $paymentDate,
            'fine_value'     => round($fineValue, 2),
            'interest_value' => round($interestValue, 2),
            'total_value'    => round($boleto['value'] + $fineValue + $interestValue, 2),
        ]);

        Logger::log('boleto_paid', "Boleto #{$boletoId} marcado como pago.", $userId);
    }

    public function markOverdue(): void
    {
        $this->boletos->markOverdue();
    }

    // ----------------------------------------------------------------

    private function generateBarcode(int $contractId, string $refMonth): string
    {
        return sprintf('0001%05d%s%09d', $contractId, str_replace('-', '', $refMonth), random_int(100000000, 999999999));
    }

    private function getConfigs(): array
    {
        $rows = Database::query('SELECT chave AS config_key, valor AS config_value FROM configuracoes_sistema');
        $cfg  = [];
        foreach ($rows as $r) {
            $cfg[$r['config_key']] = $r['config_value'];
        }
        return $cfg;
    }
}
