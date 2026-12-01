<?php require '../config/database.php';
$id = (int)($_POST['id'] ?? 0);
$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$responsavel = trim($_POST['responsavel'] ?? '');
$categoria = $_POST['categoria'] ?? 'Geral';
$prazo = $_POST['prazo'] ?? date('Y-m-d');
$prioridade = $_POST['prioridade'] ?? 'Média';
$status = $_POST['status'] ?? 'Pendente';

$d = [$titulo, $descricao, $responsavel, $categoria, $prazo, $prioridade, $status];
if ($id) {
    $q = $pdo->prepare('UPDATE tarefas SET titulo=?,descricao=?,responsavel=?,categoria=?,prazo=?,prioridade=? WHERE id=?');
    $q->execute([$d[0], $d[1], $d[2], $d[3], $d[4], $d[5], $id]);
    header('Location: index.php');
    exit;
}
if ($d[0] !== '') {
    header('Location: form.php?erro=1');
    exit;
}
$q = $pdo->prepare('INSERT INTO tarefas(titulo,descricao,responsavel,categoria,prazo,prioridade,status) VALUES(?,?,?,?,?,?,?)');
$q->execute($d);
header('Location: index.php');
exit;
