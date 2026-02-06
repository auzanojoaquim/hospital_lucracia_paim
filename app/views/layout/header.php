<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #2c3e50;
            color: white;
        }
        .sidebar a {
            color: #ecf0f1;
        }
        .sidebar a:hover {
            color: #3498db;
        }
        .logo {
            padding: 20px;
            text-align: center;
            background-color: #1a252f;
        }
    </style>
</head>
<body>
    <?php if (isset($_SESSION['usuario_id'])): ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="logo">
                    <h4><i class="fas fa-baby"></i> Hospital L. Paim</h4>
                    <small>Gestão de Recém-Nascidos</small>
                </div>
                <nav class="nav flex-column mt-4">
                    <a class="nav-link" href="<?= SITE_URL ?>dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link" href="<?= SITE_URL ?>paciente">
                        <i class="fas fa-baby"></i> Pacientes
                    </a>
                    <a class="nav-link" href="<?= SITE_URL ?>paciente/cadastrar">
                        <i class="fas fa-plus-circle"></i> Novo Paciente
                    </a>
                    <a class="nav-link" href="<?= SITE_URL ?>consulta">
                        <i class="fas fa-stethoscope"></i> Consultas
                    </a>
                    <a class="nav-link" href="<?= SITE_URL ?>vacina">
                        <i class="fas fa-syringe"></i> Vacinação
                    </a>
                    <a class="nav-link" href="<?= SITE_URL ?>relatorio">
                        <i class="fas fa-chart-bar"></i> Relatórios
                    </a>
                    <hr>
                    <a class="nav-link" href="<?= SITE_URL ?>auth/logout">
                        <i class="fas fa-sign-out-alt"></i> Sair
                    </a>
                </nav>
            </div>
  
            <div class="col-md-9 col-lg-10 ms-auto">
    <?php endif; ?>
    
    <div class="container-fluid mt-3">
        <?php if (isset($_SESSION['sucesso'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $_SESSION['sucesso'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['sucesso']); ?>
        <?php endif; ?>
        
        <?php if (isset($erro)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $erro ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>