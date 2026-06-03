<?php
require_once 'config/conexao.php';

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

if ($busca !== '') {
    $sql = "SELECT * FROM produtos
            WHERE nome LIKE :busca OR categoria LIKE :busca
            ORDER BY id DESC";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([':busca' => "%$busca%"]);
} else {
    $stmt = $conexao->query("SELECT * FROM produtos ORDER BY id DESC");
}
$produtos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>CRUD de Produtos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="topo">
            <h1>Gerenciamento de Produtos</h1>
            <a href="cadastrar.php" class="btn btn-primary">+ Novo Produto</a>
        </header>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alerta"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <form method="get" class="form-busca">
            <input type="text" name="busca" placeholder="Pesquisar por nome ou categoria..."
                   value="<?= htmlspecialchars($busca) ?>">
            <button type="submit" class="btn">Pesquisar</button>
            <?php if ($busca !== ''): ?>
                <a href="index.php" class="btn btn-secundario">Limpar</a>
            <?php endif; ?>
        </form>

        <table class="tabela">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Quantidade</th>
                    <th>Preço</th>
                    <th>Data de cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($produtos) === 0): ?>
                    <tr><td colspan="7" class="vazio">Nenhum produto encontrado.</td></tr>
                <?php else: ?>
                    <?php foreach ($produtos as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['nome']) ?></td>
                            <td><?= htmlspecialchars($p['categoria']) ?></td>
                            <td><?= $p['quantidade'] ?></td>
                            <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
                            <td><?= date('d/m/Y', strtotime($p['data_cadastro'])) ?></td>
                            <td class="acoes">
                                <a href="editar.php?id=<?= $p['id'] ?>" class="btn btn-editar">Editar</a>
                                <a href="excluir.php?id=<?= $p['id'] ?>"
                                   class="btn btn-excluir"
                                   onclick="return confirmarExclusao();">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
