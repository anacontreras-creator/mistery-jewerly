<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mistery Box | Mystery Jewelry</title>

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

       
/* ENCABEZADO MYSTERY JEWELRY */

.navbar {
    min-height: 60px;
    background: #f8f7f4;
    border-bottom: 1px solid #e5e2de;
}

.marca {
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
    font-size: 18px;
    margin-left: 15px;
}

.navbar-icons {
    display: flex;
    align-items: center;
    gap: 15px;
}

.search-toggle {
    background: none;
    border: none;
    color: #191919;
    cursor: pointer;
    padding: 0;
}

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


        /* PORTADA MISTERY BOX */

        .mistery-hero {
            min-height: calc(100vh - 93px);
            height: 830px;
            max-height: 950px;
            position: relative;
            background: #f8f7f4;
            overflow: hidden;
        }

        /* TEXTO GIGANTE DEL FONDO */

        .titulo-fondo {
            position: absolute;
            top: 35%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            text-align: center;
            font-size: clamp(75px, 13vw, 190px);
            font-weight: 500;
            letter-spacing: -10px;
            line-height: 1;
            color: #111;
            white-space: nowrap;
            z-index: 1;
        }

        /* PULSERA CENTRAL */

        .pulsera-central {
            position: absolute;
            width: min(48vw, 690px);
            height: auto;
            max-height: 560px;
            object-fit: contain;
            top: 13%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;

            /* Integra el fondo blanco de la foto */
            mix-blend-mode: multiply;
        }

        /* BOTÓN INFERIOR IZQUIERDO */

        .boton-experiencia {
            position: absolute;
            left: 5%;
            bottom: 11%;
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

        /* DESCRIPCIÓN INFERIOR DERECHA */

        .descripcion {
            position: absolute;
            right: 5%;
            bottom: 12%;
            width: 440px;
            text-align: right;
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-style: italic;
            line-height: 1.5;
            color: #292929;
            z-index: 4;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .navbar {
                height: auto;
                min-height: 80px;
                padding: 20px 5%;
                flex-direction: column;
                gap: 18px;
            }

            .marca {
                font-size: 15px;
                letter-spacing: 4px;
            }

            .menu {
                gap: 20px;
            }

            .menu a {
                font-size: 10px;
            }

            .mistery-hero {
                height: 720px;
                min-height: 720px;
            }

            .titulo-fondo {
                top: 32%;
                font-size: 17vw;
                letter-spacing: -5px;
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
        }
    </style>
</head>

<body>
    <?= $this->include('templates/header') ?>


    <!-- PORTADA -->
    <main class="mistery-hero">

        <!-- TEXTO DE FONDO -->
        <h1 class="titulo-fondo">
            mistery box
        </h1>

        <!-- IMAGEN DE LA PULSERA -->

<img
    src="<?= base_url('img/pulsera-mysterybox.png') ?>"
    alt="Pulsera Mystery Jewelry"
    class="pulsera-central"
>
        <!-- BOTÓN DE ACCESO -->
        <a href="#experiencia" class="boton-experiencia">
            ACCEDÉ A LA MISTERY BOX
            <span>→</span>
        </a>

        <!-- DESCRIPCIÓN -->
        <p class="descripcion">
            Una experiencia sorpresa donde vas a descubrir
            accesorios únicos y llenos de estilo.
        </p>

    </main>

</body>
</html>
