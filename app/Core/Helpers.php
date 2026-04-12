<?php

if (!function_exists('h')) {
    function h(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('money')) {
    function money(float $value): string
    {
        return 'R$ ' . number_format($value, 2, ',', '.');
    }
}

if (!function_exists('dateBR')) {
    function dateBR(?string $date): string
    {
        if (empty($date)) return '-';
        $d = \DateTime::createFromFormat('Y-m-d', substr($date, 0, 10));
        return $d ? $d->format('d/m/Y') : '-';
    }
}

if (!function_exists('monthBR')) {
    function monthBR(?string $yearMonth): string
    {
        if (empty($yearMonth)) return '-';
        $months = [
            '01'=>'Janeiro','02'=>'Fevereiro','03'=>'Março','04'=>'Abril',
            '05'=>'Maio','06'=>'Junho','07'=>'Julho','08'=>'Agosto',
            '09'=>'Setembro','10'=>'Outubro','11'=>'Novembro','12'=>'Dezembro',
        ];
        [$y, $m] = explode('-', $yearMonth);
        return ($months[$m] ?? $m) . '/' . $y;
    }
}

if (!function_exists('statusBadge')) {
    function statusBadge(string $status, string $context = 'contract'): string
    {
        $map = [
            'contract' => [
                'active'    => ['success', 'Ativo'],
                'expired'   => ['danger',  'Expirado'],
                'cancelled' => ['secondary','Cancelado'],
                'pending'   => ['warning', 'Pendente'],
            ],
            'boleto' => [
                'pending'   => ['warning', 'Pendente'],
                'paid'      => ['success', 'Pago'],
                'overdue'   => ['danger',  'Vencido'],
                'cancelled' => ['secondary','Cancelado'],
            ],
            'maintenance' => [
                'open'       => ['info',    'Aberto'],
                'in_progress'=> ['warning', 'Em Andamento'],
                'completed'  => ['success', 'Concluído'],
                'cancelled'  => ['secondary','Cancelado'],
            ],
            'property' => [
                'available'   => ['success',  'Disponível'],
                'rented'      => ['primary',  'Alugado'],
                'maintenance' => ['warning',  'Manutenção'],
                'inactive'    => ['secondary','Inativo'],
            ],
            'user' => [
                'active'   => ['success', 'Ativo'],
                'inactive' => ['danger',  'Inativo'],
            ],
        ];

        $info = $map[$context][$status] ?? ['secondary', ucfirst($status)];
        return sprintf(
            '<span class="badge badge-%s">%s</span>',
            h($info[0]),
            h($info[1])
        );
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_input')) {
    function csrf_input(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . h(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(): bool
    {
        $token = $_POST['_csrf_token'] ?? '';
        return hash_equals(csrf_token(), $token);
    }
}

if (!function_exists('paginate')) {
    /**
     * @return array{total:int, per_page:int, current_page:int, last_page:int, offset:int}
     */
    function paginate(int $total, int $perPage = 15, ?int $currentPage = null): array
    {
        $currentPage = max(1, $currentPage ?? (int)($_GET['page'] ?? 1));
        $lastPage    = max(1, (int) ceil($total / $perPage));
        $currentPage = min($currentPage, $lastPage);
        $offset      = ($currentPage - 1) * $perPage;

        return [
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $currentPage,
            'last_page'    => $lastPage,
            'offset'       => $offset,
        ];
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $file = PUBLIC_PATH . '/' . ltrim($path, '/');
        $v    = file_exists($file) ? filemtime($file) : APP_VERSION;
        return '/' . ltrim($path, '/') . '?v=' . $v;
    }
}
