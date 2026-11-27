<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar producto | Mystery Jewelry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@400;500&display=swap"
          rel="stylesheet">

    <style>
        body {
            background: #f8f7f4;
            font-family: 'DM Sans', sans-serif;
            color: #191919;
        }

        .encabezado {
            background: white;
            padding: 22px 7%;
            border-bottom: 1px solid #e9e6e1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .marca {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            letter-spacing: 3px;
            color: #191919;
            text-decoration: none;
        }

        .volver {
            color: #191919;
            font-size: 12px;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .contenedor {
            max-width: 850px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .titulo {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin-bottom: 8px;
        }

        .subtitulo {
            color: #777570;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .formulario {
            background: white;
            padding: 40px;
            border: 1px solid #e9e6e1;
        }

        .form-label {
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            border: 1px solid #d7d4cf;
            border-radius: 0;
            padding: 12px;
            font-size: 13px;
            background-color: #fff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #777570;
            box-shadow: none;
        }

        .campo {
            margin-bottom: 23px;
        }

        .imagen-actual {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border: 1px solid #e9e6e1;
            margin-bottom: 12px;
        }

        .ayuda {
            font-size: 11px;
            color: #999;
            margin-top: 7px;
        }

        .boton {
            background: #191919;
            color: white;
            border: 1px solid #191919;
            padding: 13px 28px;
            font-size: 11px;
            letter-spacing: 1.5px;
            transition: .3s;
        }

        .boton:hover {
            background: white;
            color: #191919;
        }

        .cancelar {
            color: #777570;
            text-decoration: none;
            font-size: 12px;
            margin-left: 20px;
        }

        .alert {
            border-radius: 0;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .formulario {
                padding: 25px 18px;
            }

            .titulo {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<header class="encabezado">
    <a href="<?= base_url('/admin') ?>" class="marca">
        MYSTERY JEWELRY
    </a>

    <a href="<?= base_url('/admin') ?>" class="volver">
        VOLVER AL PANEL
    </a>
</header>

<main class="contenedor">

    <h1 class="titulo">Editar producto</h1>

    <p class="subtitulo">
        Modificá la información del producto seleccionado.
    </p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errores')): ?>
        <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('errores') as $error): ?>
                <div><?= esc($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="formulario"
          action="<?= base_url('admin/actualizar/' . $producto['id_productos']) ?>"
          method="POST"
          enctype="multipart/form-data">

        <?= csrf_field() ?>

        <div class="campo">
            <label class="form-label">ID DEL PRODUCTO</label>

            <input type="text"
                   class="form-control"
                   value="<?= esc($producto['id_productos']) ?>"
                   disabled>
        </div>

        <div class="campo">
            <label class="form-label">NOMBRE DEL PRODUCTO</label>

            <input type="text"
                   name="nombre"
                   class="form-control"
                   value="<?= esc(old('nombre', $producto['nombre'])) ?>"
                   required>
        </div>

        <div class="campo">
            <label class="form-label">PRECIO</label>

            <input type="number"
                   name="precio"
                   class="form-control"
                   min="0"
                   step="0.01"
                   value="<?= esc(old('precio', $producto['precio'])) ?>"
                   required>
        </div>

        <div class="campo">
            <label class="form-label">STOCK DISPONIBLE</label>

            <input type="number"
                   name="stock"
                   class="form-control"
                   min="0"
                   step="1"
                   value="<?= esc(old('stock', $producto['stock'])) ?>"
                   required>
        </div>

        <div class="campo">
            <label class="form-label">CATEGORÍA</label>

            <select name="id_categoria" class="form-select" required>
                <option value="">Seleccionar categoría</option>

                <?php foreach ($categorias as $categoria): ?>
                    <option
                        value="<?= esc($categoria['id_categoria']) ?>"
                        <?= old('id_categoria', $producto['id_categoria']) == $categoria['id_categoria'] ? 'selected' : '' ?>>
                        <?= esc($categoria['nombre']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="campo">
            <label class="form-label">IMAGEN ACTUAL</label>
            <br>

            <?php if (!empty($producto['imagen'])): ?>
                <img
                    src="<?= base_url('img/productos/' . $producto['imagen']) ?>"
                    class="imagen-actual"
                    alt="Imagen del producto">
            <?php else: ?>
                <p class="ayuda">Este producto no tiene imagen.</p>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label class="form-label">CAMBIAR IMAGEN (OPCIONAL)</label>

            <input type="file"
                   name="imagen"
                   class="form-control"
                   accept="image/*">

            <p class="ayuda">
                Si no seleccionás otra imagen, se conservará la actual.
                Tamaño máximo: 4 MB.
            </p>
        </div>

        <div class="mt-4">
            <button type="submit" class="boton">
                GUARDAR CAMBIOS
            </button>

            <a href="<?= base_url('/admin') ?>" class="cancelar">
                CANCELAR
            </a>
        </div>

    </form>

</main>

</body>
</html>
