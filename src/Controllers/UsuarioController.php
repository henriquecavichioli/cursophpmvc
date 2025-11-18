<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function index()
    {
        $model = new Usuario();
        $usuarios = $model->all();
        $this->view('usuarios/index', compact('usuarios'));
    }

    public function create()
    {
        $this->view('usuarios/create');
    }

    public function store()
    {
        $model = new Usuario();
        $model->create($_POST);
        header('Location: /usuarios');
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        $model = new Usuario();
        $usuario = $model->find($id);
        $this->view('usuarios/edit', compact('usuario'));
    }

    public function update()
    {
        $model = new Usuario();
        $model->update($_POST);
        header('Location: /usuarios');
        exit;
    }

    public function delete()
    {
        $model = new Usuario();
        $model->delete($_POST['id']);
        header('Location: /usuarios');
        exit;
    }
}
