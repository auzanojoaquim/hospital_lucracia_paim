<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-stethoscope"></i> Consultas Médicas</h2>
    <div>
        <a href="<?= SITE_URL ?>consulta/agendar" class="btn btn-primary">
            <i class="fas fa-calendar-plus"></i> Agendar Consulta
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="tabelaConsultas">
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Paciente</th>
                        <th>Tipo</th>
                        <th>Médico</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($consultas as $consulta): ?>
                    <?php 
                    $status = empty($consulta['diagnostico']) ? 'Agendada' : 'Realizada';
                    $statusClass = $status === 'Agendada' ? 'warning' : 'success';
                    ?>
                    <tr>
                        <td>
                            <strong><?= date('d/m/Y', strtotime($consulta['data_consulta'])) ?></strong><br>
                            <small class="text-muted"><?= date('H:i', strtotime($consulta['data_consulta'])) ?></small>
                        </td>
                        <td>
                            <div><?= htmlspecialchars($consulta['paciente_nome']) ?></div>
                            <small class="text-muted"><?= $consulta['codigo_paciente'] ?></small>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                <?= ucfirst($consulta['tipo_consulta']) ?>
                            </span>
                        </td>
                        <td>
                            <div><?= htmlspecialchars($consulta['medico_nome']) ?></div>
                            <small class="text-muted"><?= ucfirst($consulta['medico_tipo']) ?></small>
                        </td>
                        <td>
                            <span class="badge bg-<?= $statusClass ?>">
                                <?= $status ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?= SITE_URL ?>consulta/visualizar/<?= $consulta['id'] ?>" 
                                   class="btn btn-info" title="Visualizar">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <?php if ($status === 'Agendada'): ?>
                                <a href="<?= SITE_URL ?>consulta/registrar/<?= $consulta['id'] ?>" 
                                   class="btn btn-success" title="Registrar">
                                    <i class="fas fa-file-medical"></i>
                                </a>
                                <?php endif; ?>
                                
                                <a href="<?= SITE_URL ?>consulta/cancelar/<?= $consulta['id'] ?>" 
                                   class="btn btn-danger" title="Cancelar"
                                   onclick="return confirm('Cancelar esta consulta?')">
                                    <i class="fas fa-times"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelaConsultas').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.11.5/i18n/pt-PT.json'
        },
        order: [[0, 'desc']],
        pageLength: 25
    });
});
</script>