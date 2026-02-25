<?php
session_start();
require_once "../config/database.php";

/* =====================================================
   🔒 PROTEÇÃO DE ACESSO (ADMINISTRADOR)
===================================================== */
if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
    header("Location: ../login.php");
    exit;
}
$id_usuario = (int) $_SESSION['id_usuario'];
// Funções de resumo
$totalUsuarios = $pdo->query("SELECT COUNT(*) FROM tb_usuario")->fetchColumn();
$totalDoacoes  = $pdo->query("SELECT COUNT(*) FROM tb_doacao")->fetchColumn();
$totalAlimentos = $pdo->query("SELECT COUNT(*) FROM tb_alimento")->fetchColumn();
$totalInstituicoes = $pdo->query("SELECT COUNT(*) FROM tb_instituicao")->fetchColumn();
$totalSolicitacoesPendentes = $pdo->query("SELECT COUNT(*) FROM tb_solicitacao WHERE status='pendente'")->fetchColumn();

// Dados para gráficos
$doacoesStatus = $pdo->query("SELECT status, COUNT(*) AS total FROM tb_doacao GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$usuariosStatus = $pdo->query("SELECT status, COUNT(*) AS total FROM tb_usuario GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrador | Portal de Doações</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <script src="../assets/JS/jquery.min.js"></script>
    <script src="../assets/JS/chart.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery (caso precise) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            background-color: #16a085;
            color: #fff;
            padding-top: 20px;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            margin-bottom: 2px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background-color: #12876f;
        }

        .main-content {
            margin-left: 260px;
            padding: 20px;
        }

        .card-summary {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h3 class="text-center mb-4"><i class="bi bi-shield-lock"></i> Admin</h3>
        <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="Alimento.php"><i class="bi bi-basket3"></i> Alimentos</a>
        <a href="Doacao.php"><i class="bi bi-gift"></i> Doações</a>
        <a href="Estabelecimento.php"><i class="bi bi-shop"></i> Estabelecimentos</a>
        <a href="Instituicao.php"><i class="bi bi-building"></i> Instituições</a>
        <a href="Solicitacao.php"><i class="bi bi-envelope"></i> Solicitações</a>
        <a href="RelatorioImpacto.php"><i class="bi bi-graph-up"></i> Relatórios</a>
        <a href="Usuario.php"><i class="bi bi-people"></i> Usuários</a>
        <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Sair</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Painel de Controle</h2>

        <!-- Resumo Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card card-summary p-3 text-center">
                    <h5>Total Usuários</h5>
                    <h3><?= $totalUsuarios ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-summary p-3 text-center">
                    <h5>Total Doações</h5>
                    <h3><?= $totalDoacoes ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-summary p-3 text-center">
                    <h5>Total Alimentos</h5>
                    <h3><?= $totalAlimentos ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-summary p-3 text-center">
                    <h5>Solicitações Pendentes</h5>
                    <h3><?= $totalSolicitacoesPendentes ?></h3>
                </div>
            </div>
        </div>

        <!-- Gráficos -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card card-summary p-3">
                    <h5 class="mb-3">Status das Doações</h5>
                    <canvas id="chartDoacoes"></canvas>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-summary p-3">
                    <h5 class="mb-3">Status dos Usuários</h5>
                    <canvas id="chartUsuarios"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chart Doações
        const ctxDoacoes = document.getElementById('chartDoacoes').getContext('2d');
        const chartDoacoes = new Chart(ctxDoacoes, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_keys($doacoesStatus)) ?>,
                datasets: [{
                    label: 'Doações',
                    data: <?= json_encode(array_values($doacoesStatus)) ?>,
                    backgroundColor: ['#1abc9c', '#16a085', '#f1c40f', '#e74c3c'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });

        // Chart Usuários
        const ctxUsuarios = document.getElementById('chartUsuarios').getContext('2d');
        const chartUsuarios = new Chart(ctxUsuarios, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_keys($usuariosStatus)) ?>,
                datasets: [{
                    label: 'Usuários',
                    data: <?= json_encode(array_values($usuariosStatus)) ?>,
                    backgroundColor: ['#3498db', '#95a5a6', '#e74c3c'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>

</html>
