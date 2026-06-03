<?php
require_once 'config/conexao.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $descricao     = trim($_POST['descricao'] ?? '');
    $categoria     = trim($_POST['categoria'] ?? '');
    $quantidade    = (int)($_POST['quantidade'] ?? 0);
    $preco         = str_replace(',', '.', $_POST['preco'] ?? '0');
    $data_cadastro = $_POST['data_cadastro'] ?? date('Y-m-d');

    if ($nome && $descricao && $categoria && $data_cadastro) {
        $sql = "UPDATE produtos
                   SET nome = :nome,
                       descricao = :descricao,
                       categoria = :categoria,
                       quantidade = :quantidade,
                       preco = :preco,
                       data_cadastro = :data_cadastro
                 WHERE id = :id";
        $stmt = $conexao->prepare($sql);
        $stmt->execute([
            ':nome'          => $nome,
            ':descricao'     => $descricao,
            ':categoria'     => $categoria,
            ':quantidade'    => $quantidade,
            ':preco'         => $preco,
            ':data_cadastro' => $data_cadastro,
            ':id'            => $id,
        ]);
        header('Location: index.php?msg=Produto atualizado com sucesso!');
        exit;
    } else {
        $erro = 'Preencha todos os campos obrigatórios.';
    }
}

$stmt = $conexao->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute([':id' => $id]);
$produto = $stmt->fetch();

if (!$produto) {
    header('Location: index.php?msg=Produto não encontrado.');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="topo">
            <h1>Editar Produto #<?= $produto['id'] ?></h1>
            <a href="index.php" class="btn btn-secundario">← Voltar</a>
        </header>

        <?php if (!empty($erro)): ?>
            <div class="alerta erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="post" class="form-produto" onsubmit="return validarFormulario(this);">
            <input type="hidden" name="id" value="<?= $produto['id'] ?>">

            <label>Nome do produto *
                <input type="text" name="nome" required maxlength="150"
                       value="<?= htmlspecialchars($produto['nome']) ?>">
            </label>

            <label>Descrição *
                <textarea name="descricao" rows="3" required><?= htmlspecialchars($produto['descricao']) ?></textarea>
            </label>

            <label>Categoria *
                <input type="text" name="categoria" required maxlength="100"
                       value="<?= htmlspecialchars($produto['categoria']) ?>">
            </label>

            <div class="linha">
                <label>Quantidade *
                    <input type="number" name="quantidade" min="0" required
                           value="<?= $produto['quantidade'] ?>">
                </label>

                <label>Preço (R$) *
                    <input type="number" step="0.01" min="0" name="preco" required
                           value="<?= $produto['preco'] ?>">
                </label>

                <label>Data de cadastro *
                    <input type="date" name="data_cadastro" required
                           value="<?= $produto['data_cadastro'] ?>">
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Atualizar</button>
        </form>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
