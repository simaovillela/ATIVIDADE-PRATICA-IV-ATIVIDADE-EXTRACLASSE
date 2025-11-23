<?php
require 'config/db.php';
require 'includes/auth.php';
require 'includes/header.php';
require 'includes/navbar.php';

$usuario_id = $_SESSION['usuario_id'];

$busca = filter_input(INPUT_GET, 'busca', FILTER_SANITIZE_SPECIAL_CHARS);
$status = filter_input(INPUT_GET, 'status', FILTER_SANITIZE_SPECIAL_CHARS);

$sql = "SELECT * FROM tarefas WHERE usuario_id = ?";
$params = [$usuario_id];

if (!empty($busca)) {
    $sql .= " AND descricao LIKE CONCAT('%', ?, '%')";
    $params[] = $busca;
}

if ($status === '0' || $status === '1') {
    $sql .= " AND concluida = ?";
    $params[] = $status;
}

$sql .= " ORDER BY data_criacao DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="mb-4 pb-2 border-bottom">Gerenciar Tarefas</h3>
            
            <form action="actions/task_actions.php" method="POST" class="row g-3 bg-white p-3 border rounded shadow-sm mb-4">
                <input type="hidden" name="acao" value="inserir">
                <div class="col-md-4">
                    <input type="text" name="titulo" class="form-control" placeholder="Título da Tarefa" required>
                </div>
                <div class="col-md-6">
                    <input type="text" name="descricao" class="form-control" placeholder="Descrição detalhada">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Adicionar</button>
                </div>
            </form>

            <form method="GET" class="row g-2 align-items-center mb-3">
                <div class="col-auto">
                    <input type="text" name="busca" class="form-control" placeholder="Buscar descrição..." value="<?= $busca ?>">
                </div>
                <div class="col-auto">
                    <select name="status" class="form-select">
                        <option value="">Todos os status</option>
                        <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Pendentes</option>
                        <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Concluídas</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-secondary">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Status</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tarefas as $t): ?>
                    <tr>
                        <td>
                            <?php if($t['concluida']): ?>
                                <span class="badge bg-success">Concluída</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Pendente</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($t['titulo']) ?></td>
                        <td><?= htmlspecialchars($t['descricao']) ?></td>
                        <td>
                            <?php if(!$t['concluida']): ?>
                                <a href="actions/task_actions.php?acao=concluir&id=<?= $t['id'] ?>" class="btn btn-sm btn-success" title="Concluir">✓</a>
                            <?php endif; ?>
                            <a href="edit_task.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-primary" title="Editar">✎</a>
                            <a href="actions/task_actions.php?acao=remover&id=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')" title="Remover">✕</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'includes/footer.php'; ?>