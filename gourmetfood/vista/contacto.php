<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Contacto - GourmetFood</title>

    <!-- Bootstrap (no tocar) -->
    <link rel="stylesheet" href="./bootstrap-5.0.2-dist/css/bootstrap.min.css">

    <!-- CSS Paleta E personalizado -->
    <link rel="stylesheet" href="./css/contacto.css">
</head>
<body class="gf-body">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg gf-navbar">
        <div class="container">
            <a class="navbar-brand gf-brand" href="../index.php">
                <!-- Marca textual (GourmetFood) para evitar depender de imagen -->
                <span class="gf-brand-name">GourmetFood</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gf-navlinks">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="./menu.php">Menú</a></li>
                    <li class="nav-item"><a class="nav-link" href="./sobre.php">Sobre nosotros</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Contacto</a></li>
                    <li class="nav-item"><a class="nav-link" href="./reservas.php">Reservas</a></li>
                    <li class="nav-item"><a class="nav-link" href="./Inicio.php">Ordena Online</a></li>
                    <li class="nav-item"><a class="nav-link" href="./Inicio_sesion.php">Inicio de sesión</a></li>
                    <li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTACT FORM -->
    <main class="gf-main">
        <section class="gf-contact-wrap container">
            <div class="gf-card">
                <h2 class="gf-title">Formulario de Contacto</h2>

                <form class="gf-form" novalidate>
                    <div class="mb-3">
                        <label for="nombre" class="form-label gf-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control gf-input" placeholder="Ingrese su nombre" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label gf-label">Correo</label>
                        <input type="email" id="email" name="email" class="form-control gf-input" placeholder="Ingrese su correo" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label gf-label">Contraseña</label>
                        <input type="password" id="password" name="password" class="form-control gf-input" placeholder="Ingrese su contraseña" required>
                    </div>

                    <div class="mb-3">
                        <label for="mensaje" class="form-label gf-label">Mensaje</label>
                        <textarea id="mensaje" name="mensaje" rows="5" class="form-control gf-input" placeholder="Escribe tu mensaje aquí..." required></textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input gf-checkbox" type="checkbox" id="rememberMe">
                        <label class="form-check-label gf-label" for="rememberMe">Recordarme</label>
                    </div>

                    <button type="submit" class="btn gf-btn-primary w-100">Enviar</button>
                </form>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="gf-footer text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-4 footer-col">
                    <h4>Contacto</h4>
                    <p>
                        <strong>Correo:</strong> donkamaronmariscos@restaurante.com<br><br>
                        <strong>Celular:</strong> 316 4020478<br><br>
                        <strong>Teléfono:</strong> (061) 01001 678594
                    </p>
                </div>

                <div class="col-md-4 footer-col">
                    <h4>Punto de venta</h4>
                    <p>
                        <strong>Bogotá</strong> Cra. 7 #158 - 03<br><br>
                        <strong>Lun - Vie:</strong> 7am - 4pm<br><br>
                        <strong>Sáb:</strong> 7am - 2pm
                    </p>
                </div>

                <div class="col-md-4 footer-col">
                    <h4>Nuestras redes</h4>
                    <ul class="list-inline gf-social-list">
                        <li class="list-inline-item"><img src="./img/feis.png" alt="facebook" class="gf-social"></li>
                        <li class="list-inline-item"><img src="./img/insta.png" alt="instagram" class="gf-social"></li>
                        <li class="list-inline-item"><img src="./img/wasat.png" alt="whatsapp" class="gf-social"></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS (no tocar) -->
    <script src="./bootstrap-5.0.2-dist/js/bootstrap.bundle.js"></script>
</body>
</html>
