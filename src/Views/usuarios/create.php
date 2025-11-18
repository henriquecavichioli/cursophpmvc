<h2>Novo Usuário</h2>

<form action="/usuarios/salvar" method="POST" class="mt-3">
    <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Telefone</label>
        <input type="text" name="telefone" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Data de Nascimento</label>
        <input type="date" name="data_nascimento" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Senha</label>
        <input type="password" name="senha" class="form-control" required>
    </div>

    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="ativo" id="ativo" checked>
        <label class="form-check-label" for="ativo">Ativo</label>
    </div>

    <button class="btn btn-success">Salvar</button>
    <a href="/usuarios" class="btn btn-secondary">Cancelar</a>
</form>
