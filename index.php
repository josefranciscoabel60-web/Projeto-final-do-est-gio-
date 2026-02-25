<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Portal de Doações de Alimentos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS do projeto -->
    <link rel="stylesheet" href="./assets/css/bootstrap.css">
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">

    <!-- Bootstrap CDN (última versão) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons e FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- jQuery e JS do projeto -->
    <script src="./assets/JS/jquery.min.js"></script>
    <script src="./assets/JS/chart.min.js"></script>
    <script src="./assets/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background: linear-gradient(135deg, #3498db, #2980b9); /* azul */
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .hero {
            color: #fff;
            padding: 120px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.2rem;
            margin-top: 15px;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
            transition: transform .3s;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .btn-custom {
            border-radius: 30px;
            padding: 12px 30px;
            font-size: 1rem;
        }

        footer {
            background: #3498db
            color:color:  #fff;
            padding: 20px 0;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🌱 Seja bem vindo ao Portal de gestão de alimentos para Doações</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="btn btn-light btn-custom me-2"href="#sobre">Sobre</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-custom me-2" href="#como">Como Funciona</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-custom me-2" href="./public/login.php">Entrar</a></li>
                    <li class="nav-item"><a class="btn btn-light btn-custom me-2" href="./public/register.php">Cadastrar</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Carousel -->
    <div id="carouselDoacoes" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselDoacoes" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselDoacoes" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#carouselDoacoes" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#carouselDoacoes" data-bs-slide-to="3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/img/c543089be87afc6b580ddde9df36f739.jpg" class="d-block w-100" style="height:500px; object-fit:cover;">
            </div>
            <div class="carousel-item">
                <img src="assets/img/campanhas-Como-fazer-doacao-em-grupo-600x686.jpeg" class="d-block w-100" style="height:500px; object-fit:cover;">
            </div>
            <div class="carousel-item">
                <img src="assets/img/OIP.webp" class="d-block w-100" style="height:500px; object-fit:cover;">
            </div>
            <div class="carousel-item">
                <img src="assets/img/R.png" class="d-block w-100" style="height:500px; object-fit:cover;">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselDoacoes" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselDoacoes" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Transforme Alimentos em Solidariedade</h1>
            <p>Conectamos quem pode doar com quem precisa, promovendo sustentabilidade e impacto social.</p>
            <div class="mt-4">
                <a href="./public/register.php" class="btn btn-warning btn-custom me-2">Quero Doar</a>
                <a href="./public/register.php" class="btn btn-warning btn-custom me-2">Sou Instituição</a>
            </div>
        </div>
    </section>

    <!-- Cards Section -->
    <section class="container my-5" id="como">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card text-center p-4">
                    <i class="bi bi-box-seam display-4 text-success"></i>
                    <h5 class="mt-3">Cadastre Doações</h5>
                    <p>Registe alimentos disponíveis com validade e quantidade.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-4">
                    <i class="bi bi-building display-4 text-success"></i>
                    <h5 class="mt-3">Instituições Solicitam</h5>
                    <p>ONGs e abrigos solicitam doações de forma simples.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center p-4">
                    <i class="bi bi-truck display-4 text-success"></i>
                    <h5 class="mt-3">Entrega Rastreável</h5>
                    <p>Todo o processo é acompanhado e transparente.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-0">© <?php echo date('Y'); ?> Portal de Gestão de Alimentos para Doação</p>
            <small>Sustentabilidade • Solidariedade • Transparência / Produzido Pelo Grupo 4 Da Instituição</small>
        </div>
    </footer>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>