<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Administración | Mystery Jewelry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f8f7f4;
            color: #191919;
            font-family: 'DM Sans', sans-serif;
        }

        .barra-superior {
            background: #fff;
            border-bottom: 1px solid #e9e6e1;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .marca {
            font-family: 'Playfair Display', serif;
            letter-spacing: 3px;
            font-size: 20px;
        }

        .volver {
            color: #191919;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1px;
        }

        .contenedor {
            max-width: 1150px;
            margin: 55px auto;
            padding: 0 25px;
        }

        .encabezado {
            margin-bottom: 35px;
        }

        .encabezado small {
            color: #88857f;
            letter-spacing: 3px;
            font-size: 10px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: 400;
            margin-top: 10px;
        }

        .subtitulo {
            color: #777570;
            font-size: 13px;
        }

        .panel {
            background: #fff;
            padding: 35px;
            border: 1px solid #e9e6e1;
            margin-bottom: 35px;
        }

        .titulo-panel {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin-bottom: 8px;
        }

        .ayuda {
            color: #898680;
            font-size: 12px;
            margin-bottom: 28px;
        }

        label {
            font-size: 12px;
            margin-bottom: 9px;
            color: #55534f;
        }

        .form-control, .form-select {
            border: 1px solid #dedbd5;
            border-radius: 0;
            padding: 12px 13px;
            font-size: 13px;
            background-color: #fff;
        }

        .form-control:focus, .form-select:focus {
            border-color: #777570;
            box-shadow: none;
        }

        .btn-guardar {
            background: #191919;
            color: #fff;
            border: 1px solid #191919;
            padding: 13px 28px;
            font-size: 11px;
            letter-spacing: 1.5px;
            transition: .2s;
        }

        .btn-guardar:hover {
            background: #777570;
            border-color: #777570;
            color: #fff;
        }

        .tabla-productos {
            background: #fff;
            border: 1px solid #e9e6e1;
            padding: 30px;
        }

        .tabla-productos table {
            font-size: 13px;
            vertical-align: middle;
        }

        .tabla-productos th {
            color: #777570;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 15px 10px;
        }

        .tabla-productos td {
            padding: 13px 10px;
        }

        .foto-producto {
            width: 55px;
            height: 55px;
            object-fit: cover;
            background: #f8f7f4;
        }

        .acciones-producto {
            display: flex;
            align-items: center;
            gap: 15px;
            white-space: nowrap;
        }

        .btn-editar {
            color: #191919;
            font-size: 11px;
            text-decoration: none;
            letter-spacing: 1px;
            border-bottom: 1px solid #191919;
            padding-bottom: 3px;
        }

        .btn-editar:hover {
            color: #777570;
            border-color: #777570;
        }

        .form-eliminar {
            display: inline;
            margin: 0;
        }

        .btn-eliminar {
            background: transparent;
            border: none;
            color: #999;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            letter-spacing: 1px;
            cursor: pointer;
            padding: 0 0 3px;
            border-bottom: 1px solid transparent;
        }

        .btn-eliminar:hover {
            color: #191919;
            border-bottom: 1px solid #191919;
        }

        .alert {
            border-radius: 0;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .contenedor {
                margin: 35px auto;
            }

            .panel, .tabla-productos {
                padding: 22px;
            }

            h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<header class="barra-superior">
    <div class="marca">MYSTERY JEWELRY</div>
    <a href="<?= base_url('/') ?>" class="volver">VOLVER A LA TIENDA</a>
</header>

<main class="contenedor">

    <div class="encabezado">
        <small>PANEL DE ADMINISTRACIÓN</small>
        <h1>Gestión de productos</h1>
        <p class="subtitulo">
            Desde aquí podés agregar y consultar los productos de tu tienda.
        </p>
    </div>

    <?php if (session()->getFlashdata('exito')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('exito')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errores')): ?>
        <div class="alert alert-danger">
            <strong>Revisá los siguientes campos:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach (session()->getFlashdata('errores') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <section class="panel">

        <h2 class="titulo-panel">Agregar nuevo producto</h2>

        <p class="ayuda">
            Completá los datos para que el producto aparezca en tu tienda.
        </p>

        <form action="<?= base_url('admin/productos/guardar') ?>"
              method="post"
              enctype="multipart/form-data">

            <?= csrf_field() ?>

            <div class="row g-4">

                <div class="col-md-6">
                    <label for="nombre">Nombre del producto</label>
                    <input
                        type="text"
                        class="form-control"
                        id="nombre"
                        name="nombre"
                        placeholder="Ej. Anillo plateado"
                        value="<?= old('nombre') ?>"
                        required>
                </div>

                <div class="col-md-6">
                    <label for="precio">Precio</label>
                    <input
                        type="number"
                        class="form-control"
                        id="precio"
                        name="precio"
                        placeholder="Ej. 25000"
                        min="0"
                        step="0.01"
                        value="<?= old('precio') ?>"
                        required>
                </div>

                <div class="col-md-6">
                    <label for="stock">Stock disponible</label>
                    <input
                        type="number"
                        class="form-control"
                        id="stock"
                        name="stock"
                        placeholder="Cantidad de unidades"
                        min="0"
                        value="<?= old('stock') ?>"
                        required>
                </div>

                <div class="col-md-6">
                    <label for="id_categoria">Categoría</label>

                    <select
                        class="form-select"
                        id="id_categoria"
                        name="id_categoria"
                        required>

                        <option value="">Seleccioná una categoría</option>

                        <?php foreach ($categorias as $categoria): ?>
                            <option
                                value="<?= esc($categoria['id_categoria']) ?>"
                                <?= old('id_categoria') == $categoria['id_categoria'] ? 'selected' : '' ?>>
                                <?= esc($categoria['nombre']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-12">
                    <label for="imagen">Imagen del producto</label>

                    <input
                        type="file"
                        class="form-control"
                        id="imagen"
                        name="imagen"
                        accept="image/*"
                        required>

                    <small class="text-secondary">
                        Seleccioná una imagen JPG, PNG o WEBP de hasta 4 MB.
                    </small>
                </div>

            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-guardar">
                    GUARDAR PRODUCTO
                </button>
            </div>

        </form>
    </section>

    <section class="tabla-productos">

        <h2 class="titulo-panel mb-4">Productos cargados</h2>

        <?php if (empty($productos)): ?>

            <p class="subtitulo">Todavía no hay productos cargados.</p>

        <?php else: ?>

            <div class="table-responsive">
                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($productos as $producto): ?>

                            <tr>
                                <td>
                                    <img
                                        src="<?= base_url('img/productos/' . $producto['imagen']) ?>"
                                        class="foto-producto"
                                        alt="<?= esc($producto['nombre']) ?>">
                                </td>

                                <td>
                                    <?= esc($producto['id_productos']) ?>
                                </td>

                                <td>
                                    <?= esc($producto['nombre']) ?>
                                </td>

                                <td>
                                    $<?= number_format((float) $producto['precio'], 2, ',', '.') ?>
                                </td>

                                <td>
                                    <?= esc($producto['stock']) ?>
                                </td>

                                <td>
                                    <div class="acciones-producto">

                                        <a
                                            href="<?= base_url('admin/editar/' . $producto['id_productos']) ?>"
                                            class="btn-editar">
                                            EDITAR
                                        </a>

                                        <form
                                            action="<?= base_url('admin/eliminar/' . $producto['id_productos']) ?>"
                                            method="POST"
                                            class="form-eliminar"
                                            onsubmit="return confirm('¿Estás segura de que querés eliminar este producto? Esta acción no se puede deshacer.');">

                                            <?= csrf_field() ?>

                                            <button type="submit" class="btn-eliminar">
                                                ELIMINAR
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>
            </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
