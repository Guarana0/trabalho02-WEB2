# CEFETUR

Projeto MVC em PHP para gerenciamento de pacotes de viagem.

## Como executar no XAMPP

1. Coloque a pasta em `htdocs/trabalho02-WEB2`.
2. Inicie Apache e MySQL.
3. Importe `database/banco.sql` pelo phpMyAdmin.
4. Abra `http://localhost/trabalho02-WEB2/`.

O banco usado é `agencia_viagens` e o usuário padrão do MySQL é `root` sem senha. Para outro servidor, altere `config/conexao.php`.

## Usuários de teste

Administrador: `admin@agencia.com` / `admin123`

Cliente: `ana@agencia.com` / `cliente123`

## Extra opcional

Para URLs amigáveis, habilite `mod_rewrite` no Apache e use um arquivo `.htaccess`. O sistema continua usando as URLs `index.php?acao=...`.