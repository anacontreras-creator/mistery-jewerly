<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mistery Box | Mystery Jewelry</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f8f7f4;
            color: #191919;
            font-family: 'DM Sans', sans-serif;
            overflow-x: hidden;
        }

        /* =================================
           ENCABEZADO
        ================================= */

        .navbar {
            min-height: 60px;
            background: #f8f7f4;
            border-bottom: 1px solid #e5e2de;
            padding: 8px 0;
        }

        .marca {
            color: #191919;
            font-size: 16px;
            letter-spacing: 5px;
            font-weight: 400;
            white-space: nowrap;
        }

        .estrella-logo {
            font-size: 25px;
            margin-right: 10px;
        }

        .navbar .nav-link {
            color: #191919;
            font-size: 10px;
            letter-spacing: 1px;
            padding: 10px 13px !important;
        }

        .navbar .nav-link:hover {
            color: #777570;
        }

        .icono-nav {
            color: #191919;
            font-size: 18px;
            margin-left: 15px;
            text-decoration: none;
        }

        .icono-nav:hover {
            color: #777570;
        }

        .navbar-icons {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* BUSCADOR */

        .search-box {
            display: flex;
            align-items: center;
        }

        .search-box form {
            width: 0;
            opacity: 0;
            overflow: hidden;
            transition: width .4s ease, opacity .3s ease;
        }

        .search-box.active form {
            width: 350px;
            opacity: 1;
        }

        .search-input-container {
            position: relative;
            width: 100%;
        }

        .search-box input {
            width: 100%;
            border: none;
            border-bottom: 1px solid #aaa;
            outline: none;
            box-shadow: none;
            background: transparent;
            padding: 7px 30px 7px 4px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 300;
            letter-spacing: .5px;
        }

        .search-box input::placeholder {
            color: #999;
            font-weight: 300;
            letter-spacing: .7px;
        }

        .search-box .search-toggle {
            border: none;
            background: transparent;
            padding: 0;
            margin: 0;
            cursor: pointer;
        }

        /* CERRAR SESIÓN */

        .cerrar-sesion {
            color: #191919;
            text-decoration: none !important;
            font-size: 8px;
            font-weight: 400;
            letter-spacing: 1px;
            margin-left: 18px;
            white-space: nowrap;
            transition: opacity .3s ease;
        }

        .cerrar-sesion:hover {
            color: #191919;
            opacity: .6;
        }

        /* RESPONSIVE HEADER */

        @media (max-width: 991px) {

            .marca {
                font-size: 14px;
                letter-spacing: 3px;
            }

            .navbar .nav-link {
                padding: 9px 0 !important;
            }

            .icono-nav {
                margin: 10px 12px 10px 0;
            }

            .search-box.active form {
                width: 120px;
            }
        }

        @media (max-width: 575px) {

            .navbar {
                padding: 8px 0;
            }

            .marca {
                font-size: 12px;
                letter-spacing: 2px;
            }

            .estrella-logo {
                font-size: 21px;
                margin-right: 6px;
            }
        }

        /* =================================
           PORTADA MISTERY BOX
        ================================= */

        .mistery-hero {
            width: 100%;
            height: 830px;
            min-height: 830px;
            position: relative;
            background: #f8f7f4;
            overflow: hidden;
        }

        /* TEXTO GIGANTE */

        .titulo-fondo {
            position: absolute;
            top: 35%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: clamp(75px, 13vw, 190px);
            font-weight: 400;
            letter-spacing: 8px;
            line-height: 1;
            color: #111;
            white-space: nowrap;
            z-index: 1;
        }

        /* PULSERA CENTRAL */

        .pulsera-central {
            position: absolute;
            width: min(48vw, 650px);
            height: auto;
            max-height: 540px;
            object-fit: contain;
            top: 19%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
            mix-blend-mode: multiply;
        }

        /* BOTÓN */

        .boton-experiencia {
            position: absolute;
            left: 5%;
            bottom: 9%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding: 22px 40px;
            min-width: 460px;
            background: #202020;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            letter-spacing: 2px;
            font-weight: 400;
            transition: background .3s;
            z-index: 4;
        }

        .boton-experiencia:hover {
            background: #55514d;
            color: white;
        }

        .boton-experiencia span {
            font-size: 25px;
        }

        /* DESCRIPCIÓN */

        .descripcion {
            position: absolute;
            right: 5%;
            bottom: 10%;
            width: 440px;
            text-align: right;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-style: italic;
            line-height: 1.5;
            color: #292929;
            z-index: 4;
        }

        /* =================================
           SECCIÓN EXPLICATIVA
        ================================= */

        .seccion-mystery {
            width: 100%;
            min-height: 600px;
            padding: 35px 8% 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 80px;
            background: #f8f7f4;
        }

        /* TEXTO IZQUIERDO */

        .mystery-texto {
            width: 55%;
            text-align: left;
        }

        .linea-decorativa {
            width: 100%;
            height: 1px;
            background: #c9c5be;
            margin-bottom: 30px;
        }

        .mystery-texto p {
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 300;
            line-height: 2;
            letter-spacing: .3px;
            color: #55514d;
            margin-bottom: 22px;
        }

        .mystery-texto .frase-mystery {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-style: italic;
            line-height: 1.7;
            color: #191919;
            margin-top: 35px;
        }

        /* IMAGEN DERECHA */

        .mystery-imagen {
            width: 45%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .mystery-imagen img {
            width: 100%;
            max-width: 560px;
            height: auto;
            object-fit: contain;
        }

        /* =================================
           RESPONSIVE
        ================================= */

        @media (max-width: 768px) {

            .mistery-hero {
                height: 720px;
                min-height: 720px;
            }

            .titulo-fondo {
                top: 32%;
                font-size: 17vw;
                letter-spacing: -5px;
                white-space: normal;
            }

            .pulsera-central {
                width: 90%;
                top: 18%;
            }

            .boton-experiencia {
                left: 5%;
                right: 5%;
                bottom: 22%;
                min-width: 0;
                padding: 18px 12px;
                font-size: 12px;
                gap: 10px;
            }

            .descripcion {
                width: 90%;
                right: 5%;
                bottom: 7%;
                font-size: 19px;
                text-align: center;
            }

            .seccion-mystery {
                flex-direction: column;
                padding: 35px 7% 60px;
                gap: 35px;
            }

            .mystery-texto,
            .mystery-imagen {
                width: 100%;
            }

            .mystery-texto p {
                font-size: 14px;
            }

            .mystery-texto .frase-mystery {
                font-size: 19px;
            }

            .mystery-imagen img {
                max-width: 450px;
            }
        }

    </style>
</head>

<body>

    <!-- HEADER COMPARTIDO -->
    <?= $this->include('templates/header') ?>

    <!-- PORTADA MISTERY BOX -->
    <main class="mistery-hero">

        <h1 class="titulo-fondo">
            mistery box
        </h1>

        <img
            src="<?= base_url('img/productos/mb.png') ?>"
            alt="Pulsera Mystery Jewelry"
            class="pulsera-central"
        >

        <a href="#experiencia" class="boton-experiencia">
            ACCEDÉ A LA MISTERY BOX
            <span>→</span>
        </a>

        <p class="descripcion">
            Una experiencia sorpresa donde vas a descubrir
            accesorios únicos y llenos de estilo.
        </p>

    </main>

    <!-- SECCIÓN EXPLICATIVA -->

    <section class="seccion-mystery" id="experiencia">

        <!-- TEXTO IZQUIERDO -->

        <div class="mystery-texto">

            <div class="linea-decorativa"></div>

            <p>
                La Mystery Box es una propuesta pensada para quienes
                aman las joyas, disfrutan de los detalles y se dejan
                sorprender por lo inesperado.
            </p>

            <p>
                Se trata de una caja sorpresa que reúne una selección
                especial de accesorios, elegidos cuidadosamente para
                crear una experiencia diferente. En lugar de elegir
                cada pieza por separado, te invitamos a descubrir
                una combinación de joyas cuyo contenido se convierte
                en parte de la sorpresa.
            </p>

            <p>
                Cada caja representa la oportunidad de encontrar
                nuevos accesorios, incorporar piezas diferentes
                a tu colección y descubrir detalles que quizás no
                hubieras elegido por tu cuenta.
            </p>

            <p>
                Queremos que abrir tu Mystery Box sea mucho más
                que recibir una compra: que sea un momento especial,
                lleno de expectativa y emoción.
            </p>

            <p>
                Nuestra propuesta combina elegancia, estilo y misterio
                en una presentación cuidada hasta el último detalle.
                Porque creemos que las joyas no son solamente
                accesorios, sino pequeñas formas de expresar
                tu personalidad y completar tu estilo.
            </p>

            <p class="frase-mystery">
                No sabés exactamente qué vas a encontrar.
                Esa es justamente la magia de la Mystery Box.
            </p>

        </div>

        <!-- IMAGEN DERECHA -->

        <div class="mystery-imagen">

            <img
                src="<?= base_url('img\productos\ftmb.png') ?>"
                alt="Caja sorpresa Mystery Jewelry"
            >

        </div>

    </section>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
