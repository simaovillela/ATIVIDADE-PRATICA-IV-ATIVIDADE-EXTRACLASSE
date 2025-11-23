<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }

$usuario_id = $_SESSION['usuario_id'];
$acao = $_REQUEST['acao'] ?? '';

// Inserir nova tarefa
if ($acao === 'inserir' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS);
    $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);
    
    if($titulo) {
        $stmt = $pdo->prepare("INSERT INTO tarefas (usuario_id, titulo, descricao) VALUES (?, ?, ?)");
        $stmt->execute([$usuario_id, $titulo, $descricao]);
    }
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

// Marcar como concluída
if ($acao === 'concluir' && isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $stmt = $pdo->prepare("UPDATE tarefas SET concluida = 1 WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $usuario_id]);
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

// Remover tarefa
if ($acao === 'remover' && isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $usuario_id]);
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

// Editar tarefa
if ($acao === 'editar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $titulo = filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_SPECIAL_CHARS);
    $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_SPECIAL_CHARS);

    $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ? WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$titulo, $descricao, $id, $usuario_id]);
    header("Location: ../tasks.php");
    exit;
}
?>