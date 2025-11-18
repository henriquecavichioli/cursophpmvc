<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Usuários</h2>
    <a href="/usuarios/criar" class="btn btn-primary">+ Novo</a>
</div>

<?php if (!empty($usuarios)): ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Nascimento</th>
                    <th>Ativo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nome']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['telefone']) ?></td>
                        <td><?= date('d/m/Y', strtotime($u['data_nascimento'])) ?></td>
                        <td><?= $u['ativo'] ? 'Sim' : 'Não' ?></td>
                        <td>
                            <a href="/usuarios/editar?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                            <form action="/usuarios/excluir" method="POST" class="d-inline">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Excluir este usuário?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p class="text-muted">Nenhum usuário cadastrado.</p>
<?php endif; ?>
