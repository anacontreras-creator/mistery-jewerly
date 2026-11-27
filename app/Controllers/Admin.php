<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductoModel;

class Admin extends BaseController
{
    // VERIFICAR QUE EL USUARIO SEA ADMINISTRADOR
    private function verificarAdmin()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        if (session()->get('role') !== 'admin') {
            return redirect()->to('/')->with(
                'mensaje',
                'No tenés permiso para acceder a esta sección.'
            );
        }

        return null;
    }

    // MOSTRAR PANEL DE ADMINISTRADOR
    public function index()
    {
        $acceso = $this->verificarAdmin();

        if ($acceso !== null) {
            return $acceso;
        }

        $db = \Config\Database::connect();

        $categorias = $db->table('categorias')
            ->get()
            ->getResultArray();

        $productoModel = new ProductoModel();

        $productos = $productoModel
            ->orderBy('id_productos', 'DESC')
            ->findAll();

        return view('admin/index', [
            'categorias' => $categorias,
            'productos' => $productos
        ]);
    }

    // GUARDAR UN PRODUCTO NUEVO
    public function guardar()
    {
        $acceso = $this->verificarAdmin();

        if ($acceso !== null) {
            return $acceso;
        }

        $reglas = [
            'nombre' => 'required|min_length[2]',
            'precio' => 'required|numeric|greater_than_equal_to[0]',
            'stock' => 'required|integer|greater_than_equal_to[0]',
            'id_categoria' => 'required|integer',
            'imagen' => 'uploaded[imagen]|is_image[imagen]|max_size[imagen,4096]'
        ];

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $imagen = $this->request->getFile('imagen');

        if (!$imagen->isValid()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'No se pudo cargar la imagen.');
        }

        $nombreImagen = $imagen->getRandomName();

        $carpeta = FCPATH . 'img/productos/';

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $imagen->move($carpeta, $nombreImagen);

        $productoModel = new ProductoModel();

        $productoModel->insert([
            'nombre' => $this->request->getPost('nombre'),
            'precio' => $this->request->getPost('precio'),
            'stock' => $this->request->getPost('stock'),
            'id_categoria' => $this->request->getPost('id_categoria'),
            'imagen' => $nombreImagen
        ]);

        return redirect()->to('/admin')
            ->with('exito', '¡Producto cargado correctamente!');
    }

    // MOSTRAR FORMULARIO PARA EDITAR
    public function editar($id)
    {
        $acceso = $this->verificarAdmin();

        if ($acceso !== null) {
            return $acceso;
        }

        $productoModel = new ProductoModel();

        $producto = $productoModel->find($id);

        if (!$producto) {
            return redirect()->to('/admin')
                ->with('error', 'El producto no existe.');
        }

        $db = \Config\Database::connect();

        $categorias = $db->table('categorias')
            ->get()
            ->getResultArray();

        return view('admin/editar', [
            'producto' => $producto,
            'categorias' => $categorias
        ]);
    }

    // ACTUALIZAR UN PRODUCTO
    public function actualizar($id)
    {
        $acceso = $this->verificarAdmin();

        if ($acceso !== null) {
            return $acceso;
        }

        $productoModel = new ProductoModel();

        $producto = $productoModel->find($id);

        if (!$producto) {
            return redirect()->to('/admin')
                ->with('error', 'El producto no existe.');
        }

        $imagen = $this->request->getFile('imagen');

        $subioImagen = $imagen &&
            $imagen->getError() !== UPLOAD_ERR_NO_FILE;

        $reglas = [
            'nombre' => 'required|min_length[2]',
            'precio' => 'required|numeric|greater_than_equal_to[0]',
            'stock' => 'required|integer|greater_than_equal_to[0]',
            'id_categoria' => 'required|integer'
        ];

        if ($subioImagen) {
            $reglas['imagen'] = 'is_image[imagen]|max_size[imagen,4096]';
        }

        if (!$this->validate($reglas)) {
            return redirect()->back()
                ->withInput()
                ->with('errores', $this->validator->getErrors());
        }

        $datos = [
            'nombre' => $this->request->getPost('nombre'),
            'precio' => $this->request->getPost('precio'),
            'stock' => $this->request->getPost('stock'),
            'id_categoria' => $this->request->getPost('id_categoria')
        ];

        // CAMBIAR IMAGEN SI SE SELECCIONÓ UNA NUEVA
        if ($subioImagen) {
            if (!$imagen->isValid() || !$imagen->isImage()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'La imagen seleccionada no es válida.');
            }

            $nombreImagen = $imagen->getRandomName();

            $carpeta = FCPATH . 'img/productos/';

            if (!is_dir($carpeta)) {
                mkdir($carpeta, 0777, true);
            }

            $imagen->move($carpeta, $nombreImagen);

            $datos['imagen'] = $nombreImagen;
        }

        $productoModel->update($id, $datos);

        return redirect()->to('/admin')
            ->with('exito', '¡Producto actualizado correctamente!');
    }

    // ELIMINAR UN PRODUCTO
    public function eliminar($id)
    {
        $acceso = $this->verificarAdmin();

        if ($acceso !== null) {
            return $acceso;
        }

        $productoModel = new ProductoModel();

        $producto = $productoModel->find($id);

        if (!$producto) {
            return redirect()->to('/admin')
                ->with('error', 'El producto no existe.');
        }

        $db = \Config\Database::connect();

        // COMPROBAR SI EL PRODUCTO ESTÁ EN ALGÚN CARRITO
        if ($db->tableExists('carrito')) {
            $enCarrito = $db->table('carrito')
                ->where('id_productos', $id)
                ->countAllResults();

            if ($enCarrito > 0) {
                return redirect()->to('/admin')
                    ->with(
                        'error',
                        'No se puede eliminar este producto porque está en un carrito.'
                    );
            }
        }

        // GUARDAR NOMBRE DE LA IMAGEN
        $imagen = $producto['imagen'] ?? null;

        // ELIMINAR PRODUCTO DE LA BASE DE DATOS
        $productoModel->delete($id);

        // ELIMINAR ARCHIVO DE IMAGEN
        if (!empty($imagen)) {
            $rutaImagen = FCPATH . 'img/productos/' . basename($imagen);

            if (is_file($rutaImagen)) {
                unlink($rutaImagen);
            }
        }

        return redirect()->to('/admin')
            ->with('exito', '¡Producto eliminado correctamente!');
    }
}
