<?php
require 'config/db.php';
require 'includes/auth.php';
require 'includes/header.php';
require 'includes/navbar.php';

$usuario_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tarefas WHERE usuario_id = ? AND concluida = 0");
$stmt->execute([$usuario_id]);
$pendentes_count = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM tarefas WHERE usuario_id = ? AND concluida = 1");
$stmt->execute([$usuario_id]);
$concluidas_count = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT id, titulo, descricao, data_criacao FROM tarefas WHERE usuario_id = ? AND concluida = 0 ORDER BY data_criacao ASC");
$stmt->execute([$usuario_id]);
$tarefas_pendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="row mb-5">
        <div class="col-md-6 offset-md-3 text-center">
            <h3>Progresso das Tarefas</h3>
            <canvas id="tasksChart"></canvas>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tarefas Pendentes</h5>
                    <a href="tasks.php" class="btn btn-sm btn-dark">Gerenciar Todas</a>
                </div>
                <div class="card-body">
                    <?php if(count($tarefas_pendentes) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Título</th>
                                        <th>Descrição</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($tarefas_pendentes as $tarefa): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($tarefa['titulo']) ?></td>
                                            <td><?= htmlspecialchars($tarefa['descricao']) ?></td>
                                            <td>
                                                <a href="actions/task_actions.php?acao=concluir&id=<?= $tarefa['id'] ?>" class="btn btn-success btn-sm">Concluir</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center my-3">Nenhuma tarefa pendente! Bom trabalho.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('tasksChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pendentes', 'Concluídas'],
            datasets: [{
                data: [<?= $pendentes_count ?>, <?= $concluidas_count ?>],
                backgroundColor: ['#ffc107', '#198754'],
                borderWidth: 1
            }]
        },
        options: { responsive: true }
    });
</script>

<?php require 'includes/footer.php'; ?>