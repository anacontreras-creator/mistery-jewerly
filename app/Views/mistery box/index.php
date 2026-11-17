
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mystery Box | Mystery Jewelry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --blanco: #f8f7f4;
            --beige: #e9e6e1;
            --gris: #d7d4cf;
            --gris-texto: #777570;
            --negro: #191919;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--blanco);
            color: var(--negro);
            font-family: 'DM Sans', sans-serif;
        }

        /* ENCABEZADO */

        .navbar {
            min-height: 75px;
            background: var(--blanco);
            padding: 15px 6%;
            border-bottom: 1px solid #e8e5df;
        }

        .navbar-brand {
            color: var(--negro);
            font-size: 17px;
            letter-spacing: 5px;
            font-weight: 500;
            text-decoration: none;
        }

        .estrella {
            font-size: 23px;
            margin-right: 10px;
        }

        /* CONTENEDOR PRINCIPAL */

        .mystery-container {
            min-height: calc(100vh - 75px);
            padding: 55px 7%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mystery-content {
            width: 100%;
            max-width: 1250px;
            min-height: 570px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #eeece7;
            overflow: hidden;
        }

        /* IMAGEN */

        .imagen-box {
            position: relative;
            min-height: 570px;
            overflow: hidden;
        }

        .imagen-box img {
            width: 100%;
            height: 100%;
            position: absolute;
            object-fit: cover;
            object-position: center;
        }

        /* INFORMACIÓN */

        .informacion-box {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            background: linear-gradient(
                145deg,
                #eeece7,
                #e4e0d9
            );
        }

        .subtitulo {
            font-size: 11px;
            letter-spacing: 5px;
            color: var(--gris-texto);
            margin-bottom: 22px;
        }

        .titulo {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 4vw, 58px);
            font-weight: 400;
            line-height: 1.15;
            margin-bottom: 25px;
        }

        .descripcion {
            font-size: 14px;
            line-height: 2;
            color: #66635e;
            max-width: 430px;
            margin-bottom: 25px;
        }

        .detalle {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-style: italic;
            color: #77736d;
            margin-bottom: 35px;
        }

        /* BOTÓN */

        .btn-experiencia {
            display: inline-block;
            padding: 17px 38px;
            background: var(--negro);
            color: white;
            text-decoration: none;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            transition: .3s;
            border: 1px solid var(--negro);
        }

        .btn-experiencia:hover {
            background: transparent;
            color: var(--negro);
        }

        .nota {
            position: absolute;
            bottom: 30px;
            right: 35px;
            font-size: 11px;
            color: white;
            letter-spacing: 1px;
            text-align: right;
            max-width: 220px;
            text-shadow: 0 1px 5px rgba(0,0,0,.5);
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .mystery-container {
                padding: 25px 15px;
            }

            .mystery-content {
                grid-template-columns: 1fr;
            }

            .imagen-box {
                min-height: 380px;
            }

            .informacion-box {
                padding: 45px 30px;
            }

            .titulo {
                font-size: 42px;
            }

            .nota {
                bottom: 20px;
                right: 20px;
            }
        }

    </style>
</head>

<body>

    <!-- ENCABEZADO -->

    <nav class="navbar">
        <a class="navbar-brand d-flex align-items-center"
           href="<?= site_url('/') ?>">
            <span class="estrella">✦</span>
            MYSTERY JEWELRY
        </a>
    </nav>


    <!-- MYSTERY BOX -->

    <main class="mystery-container">

        <section class="mystery-content">

            <!-- IMAGEN DE LA MYSTERY BOX -->

            <div class="imagen-box">

                <img src="<?= base_url('img/mysterybox.png') ?>"
                     alt="Mystery Box Mystery Jewelry">

                <div class="nota">
                    Una sorpresa especial,
                    elegida para vos.
                </div>

            </div>


            <!-- INFORMACIÓN -->

            <div class="informacion-box">

                <p class="subtitulo">
                    MYSTERY JEWELRY EXPERIENCE
                </p>

                <h1 class="titulo">
                    A little mystery,<br>
                    a lot of magic.
                </h1>

                <p class="descripcion">
                    Descubrí una experiencia diferente con nuestra
                    Mystery Box. Una selección sorpresa de accesorios
                    elegidos especialmente para vos.

                    Cada caja es una oportunidad para descubrir
                    nuevas piezas, sorprenderte y encontrar
                    algo que te encante.
                </p>

                <p class="detalle">
                    ¿Estás lista para descubrir tu sorpresa?
                </p>

                <a href="<?= site_url('mysterybox/experiencia') ?>"
                   class="btn-experiencia">
                    DESCUBRIR MI MYSTERY BOX
                </a>

            </div>

        </section>

    </main>

</body>
</html>
