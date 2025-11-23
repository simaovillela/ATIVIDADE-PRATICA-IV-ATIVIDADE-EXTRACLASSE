<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">To-Do App</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="tasks.php">Minhas Tarefas</a></li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item"><span class="nav-link">Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></span></li>
                <li class="nav-item"><a class="nav-link btn btn-danger text-white btn-sm ms-2" href="logout.php">Sair</a></li>
            </ul>
        </div>
    </div>
</nav>