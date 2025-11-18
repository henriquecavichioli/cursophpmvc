<h2>Editar Usuário</h2>

<form action="/usuarios/atualizar" method="POST" class="mt-3">
    <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

    <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($usuario['nome']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($usuario['email']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Telefone</label>
        <input type="text" name="telefone" class="form-control" value="<?= htmlspecialchars($usuario['telefone']) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Data de Nascimento</label>
        <input type="date" name="data_nascimento" class="form-control" value="<?= $usuario['data_nascimento'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nova Senha (opcional)</label>
        <input type="password" name="senha" class="form-control">
    </div>

    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="ativo" id="ativo" <?= $usuario['ativo'] ? 'checked' : '' ?>>
        <label class="form-check-label" for="ativo">Ativo</label>
    </div>

    <button class="btn btn-success">Atualizar</button>
    <a href="/usuarios" class="btn btn-secondary">Cancelar</a>
</form>
