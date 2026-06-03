<?php
require_once 'config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $descricao     = trim($_POST['descricao'] ?? '');
    $categoria     = trim($_POST['categoria'] ?? '');
    $quantidade    = (int)($_POST['quantidade'] ?? 0);
    $preco         = str_replace(',', '.', $_POST['preco'] ?? '0');
    $data_cadastro = $_POST['data_cadastro'] ?? date('Y-m-d');

    if ($nome && $descricao && $categoria && $data_cadastro) {
        $sql = "INSERT INTO produtos (nome, descricao, categoria, quantidade, preco, data_cadastro)
                VALUES (:nome, :descricao, :categoria, :quantidade, :preco, :data_cadastro)";
        $stmt = $conexao->prepare($sql);
        $stmt->execute([
            ':nome'          => $nome,
            ':descricao'     => $descricao,
            ':categoria'     => $categoria,
            ':quantidade'    => $quantidade,
            ':preco'         => $preco,
            ':data_cadastro' => $data_cadastro,
        ]);
        header('Location: index.php?msg=Produto cadastrado com sucesso!');
        exit;
    } else {
        $erro = 'Preencha todos os campos obrigatórios.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="topo">
            <h1>Cadastrar Produto</h1>
            <a href="index.php" class="btn btn-secundario">← Voltar</a>
        </header>

        <?php if (!empty($erro)): ?>
            <div class="alerta erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="post" class="form-produto" onsubmit="return validarFormulario(this);">
            <label>Nome do produto *
                <input type="text" name="nome" required maxlength="150">
            </label>

            <label>Descrição *
                <textarea name="descricao" rows="3" required></textarea>
            </label>

            <label>Categoria *
                <input type="text" name="categoria" required maxlength="100">
            </label>

            <div class="linha">
                <label>Quantidade *
                    <input type="number" name="quantidade" min="0" value="0" required>
                </label>

                <label>Preço (R$) *
                    <input type="number" step="0.01" min="0" name="preco" value="0.00" required>
                </label>

                <label>Data de cadastro *
                    <input type="date" name="data_cadastro" value="<?= date('Y-m-d') ?>" required>
                </label>
            </div>

            <button type="submit" class="btn btn-primary">Salvar</button>
        </form>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
