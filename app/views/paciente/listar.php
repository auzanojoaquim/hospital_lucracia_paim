<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-baby"></i> Recém-Nascidos Cadastrados</h2>
    <a href="<?= SITE_URL ?>paciente/cadastrar" class="btn btn-success">
        <i class="fas fa-plus"></i> Novo Recém-Nascido
    </a>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Nome</th>
                <th>Data Nasc.</th>
                <th>Mãe</th>
                <th>Peso (kg)</th>
                <th>Altura (cm)</th>
                <th>Tipo Parto</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pacientes as $paciente): ?>
            <tr>
                <td><strong><?= htmlspecialchars($paciente['codigo_paciente']) ?></strong></td>
                <td><?= htmlspecialchars($paciente['nome']) ?></td>
                <td><?= date('d/m/Y', strtotime($paciente['data_nascimento'])) ?></td>
                <td><?= htmlspecialchars($paciente['nome_mae']) ?></td>
                <td><?= number_format($paciente['peso'], 2) ?></td>
                <td><?= number_format($paciente['altura'], 1) ?></td>
                <td>
                    <?php 
                    $tipoParto = [
                        'normal' => 'Normal',
                        'cesarea' => 'Cesárea',
                        'forceps' => 'Fórceps'
                    ];
                    echo $tipoParto[$paciente['tipo_parto']] ?? 'Não informado';
                    ?>
                </td>
                <td>
                    <a href="<?= SITE_URL ?>paciente/visualizar/<?= $paciente['id'] ?>" class="btn btn-sm btn-info">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="<?= SITE_URL ?>paciente/editar/<?= $paciente['id'] ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>