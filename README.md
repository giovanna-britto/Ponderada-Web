# Web + RDS Demo (AWS EC2 + RDS MySQL + PHP)

Aplicação PHP em EC2 integrada ao MySQL no Amazon RDS.

## Como rodar
1. Crie o RDS (MySQL) e anote o endpoint.
2. Suba Apache + PHP na EC2 (Amazon Linux 2023).
3. Copie `contacts.php` para `/var/www/html/` e crie `inc/dbinfo.inc` (baseado em `inc/dbinfo.example.inc`) com seu endpoint e senha.
4. Rode `schema.sql` no RDS (ou deixe que a página crie a tabela automaticamente na primeira execução).
5. Acesse `http://<EC2_PUBLIC_DNS>/contacts.php`.

## Tabela `contacts`
Campos: `id, name, email (unique), phone, birth_date, status (ENUM), credit_limit (DECIMAL), notes (TEXT), is_active, created_at, updated_at`.

## Vídeo (demonstração e deploy)
Adicione aqui a URL do vídeo.

## Segurança
- **Não** versione `inc/dbinfo.inc` (contém a senha). Use `inc/dbinfo.example.inc`.
