# BiblioTech Simples

Projeto didático de biblioteca escolar em PHP + MySQL + HTML/CSS/JavaScript.

## Ambiente
- XAMPP: Apache + MySQL
- PHP 8.x
- MySQL
- VS Code
- Git/GitHub

## Instalação
1. Coloque a pasta do projeto em `C:\xampp\htdocs\biblotech-main`.
2. Inicie Apache e MySQL no XAMPP.
3. Abra `http://localhost/phpmyadmin`.
4. Se for uma instalação nova, importe `database/bibliotech_simples.sql`. Esse arquivo recria as tabelas, por isso use-o somente em um banco sem dados que você precise manter.
5. Confira `database/conexao.php`.
6. Se precisar criar o primeiro administrador, siga o passo abaixo. Depois acesse `http://localhost/biblotech-main/`.

## Primeiro administrador

Se você já tem um administrador, use a conta existente. Em uma instalação nova, abra o terminal PowerShell do VS Code. Troque `SENHA_LOCAL_AQUI` por uma senha de teste e rode:

```powershell
& 'C:\xampp\php\php.exe' -r 'echo password_hash($argv[1], PASSWORD_DEFAULT), PHP_EOL;' 'SENHA_LOCAL_AQUI'
```

No phpMyAdmin, selecione o banco `bibliotech_simples` e abra a aba **SQL**. Substitua `COLE_O_HASH_AQUI` pelo texto que saiu no terminal e execute:

```sql
INSERT INTO usuarios (nome, email, senha, tipo, status)
VALUES ('Administrador', 'admin@bibliotech.local', 'COLE_O_HASH_AQUI', 'admin', 'ativo');
```

Entre com `admin@bibliotech.local` e a senha de teste escolhida.
