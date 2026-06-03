<?php
require_once 'config/conexao.php';

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conexao->prepare("DELETE FROM produtos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: index.php?msg=Produto excluído com sucesso!');
    exit;
}

header('Location: index.php');
exit;
