<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finalizar compra | Mystery Jewelry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8f7f4;
            color: #292724;
            font-family: 'DM Sans', sans-serif;
        }

        .encabezado {
            padding: 20px 5%;
            border-bottom: 1px solid #e5e2de;
        }

        .marca {
            color: #222;
            text-decoration: none;
            font-size: 15px;
            letter-spacing: 4px;
        }

        .contenedor {
            max-width: 1100px;
            margin: 55px auto;
            padding: 0 25px;
        }

        h1, h2 {
            font-family: 'Playfair Display', serif;
        }

        h1 {
            font-size: 34px;
            margin-bottom: 35px;
        }

        h2 {
            font-size: 23px;
            margin-bottom: 25px;
        }

        .formulario, .resumen {
            background: #fff;
            padding: 30px;
        }

        .form-control {
            border: 1px solid #d7d4cf;
            border-radius: 0;
            background: #fff;
            padding: 12px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: #777570;
            box-shadow: none;
        }

        label {
            font-size: 12px;
            margin-bottom: 7px;
        }

        .campo {
            margin-bottom: 18px;
        }

        .resumen {
            background: #e9e6e1;
        }

        .producto {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #d7d4cf;
            font-size: 13px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            padding-top: 20px;
            margin-top: 15px;
            border-top: 1px solid #c9c3bb;
            font-weight: 600;
            font-size: 17px;
        }

        .boton-pago {
            display: block;
            width: 100%;
            margin-top: 28px;
            padding: 15px;
            background: #292724;
            color: white;
            border: none;
            font-size: 12px;
            letter-spacing: 1.5px;
        }

        .boton-pago:hover {
            background: #756456;
        }

        .volver {
            color: #756456;
            text-decoration: none;
            font-size: 13px;
        }

        @media(max-width: 768px) {
            .resumen {
                margin-top: 25px;
            }
        }
    </style>
</head>

<body>

<header class="encabezado">
    <a href="<?= site_url('/') ?>" class="marca">
        ✦ MYSTERY JEWELRY
    </a>
</header>

<main class="contenedor">

    <a href="<?= site_url('carrito') ?>" class="volver">
        ← Volver al carrito
    </a>

    <h1>Finalizar compra</h1>

    <?php if (session()->has('errores')): ?>
        <div class="alert alert-danger">
            <?php foreach (session('errores') as $error): ?>
                <p class="mb-1"><?= esc($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <div class="col-lg-7">

            <form action="<?= site_url('checkout/procesar') ?>"
                  method="POST"
                  class="formulario">

                <?= csrf_field() ?>

                <h2>Datos personales</h2>

                <div class="row">

                    <div class="col-md-6 campo">
                        <label>Nombre *</label>
                        <input type="text" name="nombre"
                               class="form-control"
                               value="<?= esc(old('nombre')) ?>" required>
                    </div>

                    <div class="col-md-6 campo">
                        <label>Apellido *</label>
                        <input type="text" name="apellido"
                               class="form-control"
                               value="<?= esc(old('apellido')) ?>" required>
                    </div>

                    <div class="col-md-6 campo">
                        <label>Email *</label>
                        <input type="email" name="email"
                               class="form-control"
                               value="<?= esc(old('email')) ?>" required>
                    </div>

                    <div class="col-md-6 campo">
                        <label>Teléfono *</label>
                        <input type="tel" name="telefono"
                               class="form-control"
                               value="<?= esc(old('telefono')) ?>" required>
                    </div>

                </div>

                <h2 class="mt-4">Datos de envío</h2>

                <div class="row">

                    <div class="col-md-8 campo">
                        <label>Calle *</label>
                        <input type="text" name="calle"
                               class="form-control"
                               value="<?= esc(old('calle')) ?>" required>
                    </div>

                    <div class="col-md-4 campo">
                        <label>Número *</label>
                        <input type="text" name="numero"
                               class="form-control"
                               value="<?= esc(old('numero')) ?>" required>
                    </div>

                    <div class="col-md-12 campo">
                        <label>Piso y departamento (opcional)</label>
                        <input type="text" name="piso_departamento"
                               class="form-control"
                               value="<?= esc(old('piso_departamento')) ?>">
                    </div>

                    <div class="col-md-6 campo">
                        <label>Ciudad *</label>
                        <input type="text" name="ciudad"
                               class="form-control"
                               value="<?= esc(old('ciudad')) ?>" required>
                    </div>

                    <div class="col-md-6 campo">
                        <label>Provincia *</label>
                        <input type="text" name="provincia"
                               class="form-control"
                               value="<?= esc(old('provincia')) ?>" required>
                    </div>

                    <div class="col-md-6 campo">
                        <label>Código postal *</label>
                        <input type="text" name="codigo_postal"
                               class="form-control"
                               value="<?= esc(old('codigo_postal')) ?>" required>
                    </div>

                </div>

                <button type="submit" class="boton-pago">
                    CONTINUAR CON MERCADO PAGO →
                </button>

            </form>

        </div>

        <div class="col-lg-5">

            <aside class="resumen">

                <h2>Resumen de tu pedido</h2>

                <?php foreach ($productos as $producto): ?>

                    <div class="producto">

                        <span>
                            <?= esc($producto['nombre']) ?>
                            × <?= $producto['cantidad'] ?>
                        </span>

                        <span>
                            $<?= number_format(
                                $producto['precio'] * $producto['cantidad'],
                                0, ',', '.'
                            ) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

                <div class="producto">
                    <span>Envío</span>
                    <span>A calcular</span>
                </div>

                <div class="total">
                    <span>Total</span>
                    <span>
                        $<?= number_format($total, 0, ',', '.') ?>
                    </span>
                </div>

                <p class="text-muted mt-3 mb-0"
                   style="font-size:11px;">
                    El costo de envío se coordinará por separado.
                </p>

            </aside>

        </div>

    </div>

</main>

</body>
</html>
