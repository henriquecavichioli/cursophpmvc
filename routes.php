<?php

use App\Controllers\UsuarioController;

return [
    ['GET', '/', [UsuarioController::class, 'index']],
    ['GET', '/usuarios', [UsuarioController::class, 'index']],
    ['GET', '/usuarios/criar', [UsuarioController::class, 'create']],
    ['POST', '/usuarios/salvar', [UsuarioController::class, 'store']],
    ['GET', '/usuarios/editar', [UsuarioController::class, 'edit']],
    ['POST', '/usuarios/atualizar', [UsuarioController::class, 'update']],
    ['POST', '/usuarios/excluir', [UsuarioController::class, 'delete']],
];
