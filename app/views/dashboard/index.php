<h2 class="mb-4"><i class="fas fa-tachometer-alt"></i> Dashboard</h2>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total de Pacientes</h6>
                        <h2 class="mb-0"><?= $dados['total_pacientes'] ?></h2>
                    </div>
                    <i class="fas fa-baby fa-3x"></i>
                </div>
                <small class="text-white-50">Recém-nascidos cadastrados</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Pacientes do Mês</h6>
                        <h2 class="mb-0"><?= $dados['pacientes_mes'] ?></h2>
                    </div>
                    <i class="fas fa-calendar-alt fa-3x"></i>
                </div>
                <small class="text-white-50">Nascidos em <?= date('F') ?></small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Consultas Hoje</h6>
                        <h2 class="mb-0"><?= $dados['consultas_hoje'] ?></h2>
                    </div>
                    <i class="fas fa-stethoscope fa-3x"></i>
                </div>
                <small class="text-white-50">Agendadas para hoje</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Vacinas Pendentes</h6>
                        <h2 class="mb-0"><?= $dados['vacinas_pendentes'] ?></h2>
                    </div>
                    <i class="fas fa-syringe fa-3x"></i>
                </div>
                <small class="text-white-50">Precisam ser aplicadas</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Nascimentos - Últimos 7 Dias</h5>
            </div>
            <div class="card-body">
                <canvas id="nascimentosChart" height="150"></canvas>
            </div>
        </div>
    </div>
  
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Estatísticas de Partos</h5>
            </div>
            <div class="card-body">
                <canvas id="partosChart" height="150"></canvas>
                <div class="mt-3">
                    <?php foreach ($dados['estatisticas_partos'] as $parto): ?>
                    <div class="d-flex justify-content-between mb-1">
                        <span><?= ucfirst($parto['tipo_parto']) ?></span>
                        <span><?= $parto['total'] ?> (<?= $parto['percentual'] ?>%)</span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Alertas Pendentes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th>Tipo</th>
                                <th>Mensagem</th>
                                <th>Data</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dados['alertas_pendentes'])): ?>
                            <tr>
                                <td colspan="5" class="text-center">Nenhum alerta pendente</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($dados['alertas_pendentes'] as $alerta): ?>
                            <tr class="<?= $alerta['data_alerta'] < date('Y-m-d') ? 'table-warning' : '' ?>">
                                <td>
                                    <small><?= $alerta['codigo_paciente'] ?></small><br>
                                    <strong><?= htmlspecialchars($alerta['paciente_nome']) ?></strong>
                                </td>
                                <td>
                                    <?php
                                    $tipoIcon = [
                                        'vacina' => 'fas fa-syringe',
                                        'consulta' => 'fas fa-calendar-check',
                                        'medicamento' => 'fas fa-pills',
                                        'geral' => 'fas fa-bell'
                                    ];
                                    ?>
                                    <i class="<?= $tipoIcon[$alerta['tipo_alerta']] ?>"></i>
                                    <?= ucfirst($alerta['tipo_alerta']) ?>
                                </td>
                                <td><?= htmlspecialchars($alerta['mensagem']) ?></td>
                                <td><?= date('d/m/Y', strtotime($alerta['data_alerta'])) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-success" onclick="marcarConcluido(<?= $alerta['id'] ?>)">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-weight"></i> Estatísticas de Crescimento</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="display-4 text-primary"><?= number_format($dados['crescimento_media']['peso_medio'], 2) ?> kg</div>
                    <small class="text-muted">Peso Médio ao Nascer</small>
                </div>
                
                <div class="row text-center">
                    <div class="col-6">
                        <div class="text-success">
                            <h5><?= number_format($dados['crescimento_media']['peso_maximo'], 2) ?> kg</h5>
                            <small>Peso Máximo</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-warning">
                            <h5><?= number_format($dados['crescimento_media']['peso_minimo'], 2) ?> kg</h5>
                            <small>Peso Mínimo</small>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="text-center">
                    <div class="display-4 text-info"><?= number_format($dados['crescimento_media']['altura_media'], 1) ?> cm</div>
                    <small class="text-muted">Altura Média ao Nascer</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Dados para os gráficos
const nascimentosData = <?= json_encode($dados['nascimentos_diarios']) ?>;
const partosData = <?= json_encode($dados['estatisticas_partos']) ?>;

// Configuração do gráfico de linha (nascimentos)
const labelsNascimentos = nascimentosData.map(item => {
    const date = new Date(item.data);
    return date.toLocaleDateString('pt-AO', { weekday: 'short', day: 'numeric' });
});
const dataNascimentos = nascimentosData.map(item => item.total);

const ctx1 = document.getElementById('nascimentosChart').getContext('2d');
new Chart(ctx1, {
    type: 'line',
    data: {
        labels: labelsNascimentos,
        datasets: [{
            label: 'Nascimentos',
            data: dataNascimentos,
            borderColor: '#3498db',
            backgroundColor: 'rgba(52, 152, 219, 0.1)',
            borderWidth: 2,
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Configuração do gráfico de pizza (partos)
const labelsPartos = partosData.map(item => item.tipo_parto);
const dataPartos = partosData.map(item => item.total);
const coresPartos = ['#2ecc71', '#3498db', '#9b59b6']; // Normal, Cesárea, Fórceps

const ctx2 = document.getElementById('partosChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: labelsPartos,
        datasets: [{
            data: dataPartos,
            backgroundColor: coresPartos,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Função para marcar alerta como concluído
function marcarConcluido(alertaId) {
    if (confirm('Marcar este alerta como concluído?')) {
        fetch('<?= SITE_URL ?>dashboard/concluir-alerta/' + alertaId)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Erro ao marcar alerta como concluído!');
                }
            });
    }
}
</script>