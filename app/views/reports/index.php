
<div class="page-header">
    <h1 class="page-title">Relatórios</h1>
    <form method="GET" action="/reports" class="d-flex gap-2">
        <select name="year" class="form-control" style="width:120px" onchange="this.form.submit()">
            <?php for($y = date('Y'); $y >= date('Y')-5; $y--): ?>
            <option value="<?= $y ?>" <?= (int)$year===$y?'selected':''?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
    </form>
</div>

<!-- Summary Cards -->
<div class="stats-grid mb-4">
    <div class="stat-card">
        <div class="stat-label">Total Recebido (<?= $year ?>)</div>
        <div class="stat-value text-success"><?= money($totalYear ?? 0) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Boletos Pagos</div>
        <div class="stat-value"><?= $boletosPaidCount ?? 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Contratos Ativos</div>
        <div class="stat-value"><?= $contractsActive ?? 0 ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Média Mensal</div>
        <div class="stat-value"><?= money(($totalYear ?? 0) / 12) ?></div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Receita Mensal <?= $year ?></h3></div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Resumo por Mês</h3></div>
            <div class="card-body p-0">
                <table class="table">
                    <thead><tr><th>Mês</th><th>Recebido</th><th>Qtd</th></tr></thead>
                    <tbody>
                    <?php
                    $months = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
                    $dataByMonth = [];
                    foreach ($monthlyData as $row) {
                        $dataByMonth[(int)$row['month']] = $row;
                    }
                    $chartValues = [];
                    for ($i = 1; $i <= 12; $i++):
                        $row = $dataByMonth[$i] ?? null;
                        $chartValues[] = $row ? (float)$row['total'] : 0;
                    ?>
                    <tr>
                        <td><?= $months[$i-1] ?></td>
                        <td class="font-medium"><?= $row ? money($row['total']) : '—' ?></td>
                        <td class="text-muted"><?= $row ? $row['count'] : '—' ?></td>
                    </tr>
                    <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const months = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
    const values = <?= json_encode($chartValues) ?>;
    if (window.Chart && document.getElementById('revenueChart')) {
        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Receita (R$)',
                    data: values,
                    backgroundColor: 'rgba(37,99,235,0.8)',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { ticks: { callback: v => 'R$ ' + v.toLocaleString('pt-BR') } }
                }
            }
        });
    }
});
</script>
