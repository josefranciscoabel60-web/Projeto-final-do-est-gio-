<?php
session_start();
require_once __DIR__ . "/../config/database.php";

/* =====================================================
   🔒 PROTEÇÃO DE ACESSO (DOADOR)
===================================================== */
if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo_usuario'] !== 'doador') {
    header("Location: ../login.php");
    exit;
}

$idUsuario = $_SESSION['id_usuario'];

/* =====================================================
   📊 BUSCAR ESTABELECIMENTO DO DOADOR
===================================================== */
$stmt = $pdo->prepare("
    SELECT id_estabelecimento, nome
    FROM tb_estabelecimento
    WHERE id_usuario = ?
");
$stmt->execute([$idUsuario]);
$estabelecimento = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$estabelecimento) {
    die("Estabelecimento não encontrado.");
}

/* =====================================================
   📦 MINHAS DOAÇÕES
===================================================== */
$stmt = $pdo->prepare("
    SELECT d.id_doacao, d.status, d.data_disponibilizacao,
           a.nome, a.quantidade, a.unidade_medida, a.data_validade
    FROM tb_doacao d
    JOIN tb_alimento a ON a.id_alimento = d.id_alimento
    WHERE a.id_estabelecimento = ?
    ORDER BY d.data_disponibilizacao DESC
");
$stmt->execute([$estabelecimento['id_estabelecimento']]);
$doacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =====================================================
   📈 CONTADORES
===================================================== */
function contar($array, $status)
{
    return count(array_filter($array, fn($i) => $i['status'] === $status));
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Painel do Doador</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <script src="../assets/JS/jquery.min.js"></script>
    <script src="../assets/JS/chart.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery (caso precise) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
     
            background: linear-gradient(135deg, #fff;, #fff;);
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .card-icon {
            font-size: 2.4rem;
            opacity: .85;
        }

        .table thead {
            background: #198754;
            color: #fff;
        }

        .search-input {
            max-width: 300px;
        }

        .badge {
            padding: .45em .75em;
            border-radius: .6rem;
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <!-- TOPO -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary">
                <i class="bi bi-heart-fill"></i> Painel do Doador
            </h3>
            <div>
                <a href="nova_doacao.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Nova Doação
                </a>
                <a href="../logout.php" class="btn btn-outline-danger ms-2">
                    <i class="bi bi-box-arrow-right"></i> Sair
                </a>
            </div>
        </div>

        <!-- CARDS -->
        <div class="row g-4 mb-4">

            <div class="col-md-2">
                <div class="card text-center p-3">
                    <div class="card-icon text-dark"><i class="bi bi-collection"></i></div>
                    <h6>Total</h6>
                    <h3><?= count($doacoes) ?></h3>
                </div>
            </div>

            <div class="col-md-2">
                <div class="card text-center p-3">
                    <div class="card-icon text-success"><i class="bi bi-check-circle"></i></div>
                    <h6>Disponíveis</h6>
                    <h3><?= contar($doacoes, 'disponivel') ?></h3>
                </div>
            </div>

            <div class="col-md-2">
                <div class="card text-center p-3">
                    <div class="card-icon text-warning"><i class="bi bi-hourglass-split"></i></div>
                    <h6>Reservadas</h6>
                    <h3><?= contar($doacoes, 'reservado') ?></h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center p-3">
                    <div class="card-icon text-primary"><i class="bi bi-truck"></i></div>
                    <h6>Retiradas</h6>
                    <h3><?= contar($doacoes, 'retirado') ?></h3>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center p-3">
                    <div class="card-icon text-danger"><i class="bi bi-x-octagon"></i></div>
                    <h6>Expiradas</h6>
                    <h3><?= contar($doacoes, 'expirado') ?></h3>
                </div>
            </div>

        </div>

        <!-- MINHAS DOAÇÕES -->
        <div class="card">
            <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-seam"></i> Minhas Doações</span>
                <input type="text" id="busca" class="form-control form-control-sm search-input" placeholder="Pesquisar...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabela">
                    <thead>
                        <tr>
                            <th>Alimento</th>
                            <th>Quantidade</th>
                            <th>Validade</th>
                            <th>Status</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($doacoes as $d): ?>
                            <tr>
                                <td><?= htmlspecialchars($d['nome']) ?></td>
                                <td><?= $d['quantidade'] . ' ' . $d['unidade_medida'] ?></td>
                                <td><?= date('d/m/Y', strtotime($d['data_validade'])) ?></td>
                                <td>
                                    <span class="badge bg-<?=
                                                            $d['status'] == 'disponivel' ? 'success' : (
                                                                $d['status'] == 'reservado' ? 'warning' : (
                                                                    $d['status'] == 'retirado' ? 'primary' : 'danger')) ?>">
                                        <?= ucfirst($d['status']) ?>
                                    </span>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($d['data_disponibilizacao'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Pesquisa instantânea
        document.getElementById('busca').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            document.querySelectorAll('#tabela tbody tr').forEach(tr => {
                tr.style.display = tr.innerText.toLowerCase().includes(filtro) ? '' : 'none';
            });
        });
    </script>

</body>

</html>
