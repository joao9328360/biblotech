<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../database/conexao.php';

exigirPerfil(['admin', 'professor']);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$editando = $id !== null && $id !== false;
$professor = ehProfessor();
$titulo = $editando ? 'Editar usuário' : 'Novo usuário';

$usuario = [
    'nome' => '',
    'email' => '',
    'tipo' => 'aluno',
    'status' => 'ativo'
];

$mensagem = '';
$tipoMensagem = '';
$mostrarFormulario = $id !== false;

if (!$mostrarFormulario) {
    $mensagem = 'ID do usuário inválido.';
    $tipoMensagem = 'error';
} elseif ($editando) {
    $stmt = $pdo->prepare(
        'SELECT nome, email, tipo, status FROM usuarios WHERE id = :id'
    );
    $stmt->execute(['id' => $id]);
    $encontrado = $stmt->fetch();

    if (!$encontrado) {
        $mostrarFormulario = false;
        $mensagem = 'Usuário não encontrado.';
        $tipoMensagem = 'error';
    } else {
        if ($professor && $encontrado['tipo'] !== 'aluno') {
            negarAcesso();
        }
        $usuario = $encontrado;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $mostrarFormulario) {
    $usuario = [
        'nome' => trim($_POST['nome'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'tipo' => $professor ? 'aluno' : ($_POST['tipo'] ?? 'aluno'),
        'status' => $_POST['status'] ?? 'ativo'
    ];
    $senha = $_POST['senha'] ?? '';
    $tipoMensagem = 'error';

    if ($usuario['nome'] === '' || $usuario['email'] === '' || (!$editando && $senha === '')) {
        $mensagem = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($usuario['email'], FILTER_VALIDATE_EMAIL)) {
        $mensagem = 'Informe um endereço de e-mail válido.';
    } elseif (!in_array($usuario['tipo'], ['aluno', 'professor', 'admin'], true)) {
        $mensagem = 'Tipo de usuário inválido.';
    } elseif (!in_array($usuario['status'], ['ativo', 'bloqueado'], true)) {
        $mensagem = 'Status de usuário inválido.';
    } else {
        $dados = $usuario;
        if ($senha !== '') {
            $dados['senha'] = password_hash($senha, PASSWORD_DEFAULT);
        }

        if ($editando) {
            $sql = 'UPDATE usuarios
                    SET nome = :nome, email = :email, tipo = :tipo, status = :status';
            if ($senha !== '') {
                $sql .= ', senha = :senha';
            }
            $sql .= ' WHERE id = :id';
            if ($professor) {
                $sql .= " AND tipo = 'aluno'";
            }
            $dados['id'] = $id;
        } else {
            $sql = 'INSERT INTO usuarios (nome, email, senha, tipo, status)
                    VALUES (:nome, :email, :senha, :tipo, :status)';
        }

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($dados);
            $mensagem = $editando ? 'Usuário atualizado com sucesso!' : 'Usuário cadastrado com sucesso!';
            $tipoMensagem = '';
        } catch (PDOException $erro) {
            // O índice único garante que dois cadastros não usem o mesmo e-mail.
            if (($erro->errorInfo[1] ?? null) !== 1062) {
                throw $erro;
            }
            $mensagem = 'Este e-mail já está cadastrado.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $titulo ?> — BiblioTech</title>

    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>

<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<main class="container">

    <div class="card">

        <h1><?= $titulo ?></h1>

        <?php if (!empty($mensagem)): ?>
            <div class="alert <?= htmlspecialchars($tipoMensagem) ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <?php if ($mostrarFormulario): ?>

            <form method="post">

                <label for="nome">Nome</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?= htmlspecialchars($usuario['nome']) ?>"
                    required
                >

                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($usuario['email']) ?>"
                    required
                >

                <label for="senha"><?= $editando ? 'Nova senha' : 'Senha' ?></label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    <?php if ($editando): ?>
                        placeholder="Deixe em branco para manter a senha atual"
                    <?php else: ?>
                        required
                    <?php endif; ?>
                >

                <?php if (!$professor): ?>
                    <label for="tipo">Tipo</label>
                    <select id="tipo" name="tipo">

                        <option value="aluno"
                            <?= $usuario['tipo'] === 'aluno' ? 'selected' : '' ?>>
                            Aluno
                        </option>

                        <option value="professor"
                            <?= $usuario['tipo'] === 'professor' ? 'selected' : '' ?>>
                            Professor
                        </option>

                        <option value="admin"
                            <?= $usuario['tipo'] === 'admin' ? 'selected' : '' ?>>
                            Administrador
                        </option>

                    </select>

                <?php else: ?>
                    <p>Tipo de usuário: aluno</p>
                <?php endif; ?>

                <label for="status">Status</label>
                <select id="status" name="status">

                    <option value="ativo"
                        <?= $usuario['status'] === 'ativo' ? 'selected' : '' ?>>
                        Ativo
                    </option>

                    <option value="bloqueado"
                        <?= $usuario['status'] === 'bloqueado' ? 'selected' : '' ?>>
                        Bloqueado
                    </option>

                </select>

                <button type="submit"><?= $editando ? 'Salvar alterações' : 'Cadastrar usuário' ?></button>

            </form>

        <?php endif; ?>

    </div>

</main>

</body>
</html>
