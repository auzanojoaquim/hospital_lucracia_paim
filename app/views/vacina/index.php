<h2 class="mb-4"><i class="fas fa-syringe"></i> Controle de Vacinação</h2>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" href="#aplicadas" data-bs-toggle="tab">
                            <i class="fas fa-check-circle"></i> Vacinas Aplicadas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pendentes" data-bs-toggle="tab">
                            <i class="fas fa-exclamation-triangle"></i> Vacinas Pendentes
                            <?php if (!empty($vacinasPendentes)): ?>
                            <span class="badge bg-danger"><?= count($vacinasPendentes) ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#calendario" data-bs-toggle="tab">
                            <i class="fas fa-calendar-alt"></i> Calendário
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="aplicadas">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Histórico de Vacinação</h5>
                            <a href="<?= SITE_URL ?>vacina/aplicar" class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Nova Vacinação
                            </a>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Paciente</th>
                                        <th>Vacina</th>
                                        <th>Dose</th>
                                        <th>Lote</th>
                                        <th>Aplicador</th>
                                        <th>Próxima Dose</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($vacinasAplicadas)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Nenhuma vacina aplicada ainda</td>
                                    </tr>
                                    <?php else: ?>
                                    <?php foreach ($vacinasAplicadas as $vacina): ?>
                                    <tr>
                                        <td><?= date('d/m/Y', strtotime($vacina['data_aplicacao'])) ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($vacina['paciente_nome']) ?></strong><br>
                                            <small class="text-muted"><?= $vacina['codigo_paciente'] ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($vacina['vacina_nome']) ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= $vacina['dose'] ?></span>
                                        </td>
                                        <td><small><?= $vacina['lote'] ?></small></td>
                                        <td><small><?= htmlspecialchars($vacina['aplicador_nome']) ?></small></td>
                                        <td>
                                            <?php if (!empty($vacina['proxima_dose'])): ?>
                                            <?= date('d/m/Y', strtotime($vacina['proxima_dose'])) ?>
                                            <?php else: ?>
                                            <span class="badge bg-success">Completo</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="pendentes">
                        <h5 class="mb-3">Vacinas com Aplicação Pendente</h5>
                        
                        <?php if (empty($vacinasPendentes)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Nenhuma vacina pendente!
                        </div>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Paciente</th>
                                        <th>Data Nasc.</th>
                                        <th>Idade</th>
                                        <th>Alerta</th>
                                        <th>Data Alerta</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vacinasPendentes as $alerta): ?>
                                    <?php 
                                    $nascimento = new DateTime($alerta['data_nascimento']);
                                    $hoje = new DateTime();
                                    $idade = $nascimento->diff($hoje)->days;
                                    ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($alerta['paciente_nome']) ?></strong><br>
                                            <small class="text-muted"><?= $alerta['codigo_paciente'] ?></small>
                                        </td>
                                        <td><?= date('d/m/Y', strtotime($alerta['data_nascimento'])) ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= $idade ?> dias</span>
                                        </td>
                                        <td><?= htmlspecialchars($alerta['mensagem']) ?></td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($alerta['data_alerta'])) ?>
                                            <?php if ($alerta['data_alerta'] < date('Y-m-d')): ?>
                                            <span class="badge bg-danger">Atrasada!</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?= SITE_URL ?>vacina/aplicar?paciente=<?= $alerta['paciente_id'] ?>" 
                                               class="btn btn-success btn-sm">
                                                <i class="fas fa-syringe"></i> Aplicar
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="tab-pane fade" id="calendario">
                        <h5 class="mb-3">Cobertura Vacinal</h5>
                        
                        <div class="row mb-4">
                            <?php foreach ($calendario as $vacina): ?>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title"><?= htmlspecialchars($vacina['vacina_nome']) ?></h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="h4 mb-0"><?= $vacina['cobertura'] ?>%</div>
                                                <small class="text-muted">Cobertura</small>
                                            </div>
                                            <div class="text-end">
                                                <div class="text-success"><?= $vacina['aplicadas'] ?></div>
                                                <small class="text-muted">Aplicadas</small>
                                            </div>
                                        </div>
                                        <div class="progress mt-2" style="height: 10px;">
                                            <div class="progress-bar bg-success" 
                                                 style="width: <?= $vacina['cobertura'] ?>%">
                                            </div>
                                        </div>
                                        <small><?= $vacina['aplicadas'] ?> de <?= $vacina['total_pacientes'] ?> pacientes</small>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="text-center">
                            <a href="<?= SITE_URL ?>vacina/calendario" class="btn btn-primary">
                                <i class="fas fa-calendar-alt"></i> Ver Calendário Completo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>