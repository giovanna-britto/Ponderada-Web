# Web + RDS Demo (AWS EC2 + RDS MySQL + PHP)

Aplicação **PHP** rodando em uma instância **Amazon EC2**, integrada a um banco de dados **MySQL no Amazon RDS**. Este projeto foi desenvolvido como atividade ponderada de programação!


## Arquitetura da Solução

- **EC2 (Amazon Linux 2023)**  
  Hospeda o servidor web Apache + PHP, servindo a aplicação.  

- **RDS (MySQL)**  
  Instância de banco de dados relacional que armazena as informações de contatos.  

- **VPC padrão**  
  Ambos os serviços estão dentro da mesma VPC, permitindo comunicação interna segura.  

Fluxo simplificado:

```

Usuário → Navegador → EC2 (Apache+PHP) → RDS (MySQL)

```


## Estrutura do Repositório

```

web-rds-demo/
│
├── contacts.php              # Página principal da aplicação (CRUD de contatos)
├── schema.sql                # Script SQL para criar a base de dados e a tabela contacts
│
├── inc/
│   ├── dbinfo.example.inc    # Exemplo de configuração do banco (sem senha real)
│   └── dbinfo.inc            # (não versionado) Arquivo real com endpoint, usuário e senha
│
├── .gitignore                # Ignora credenciais e arquivos sensíveis
└── README.md                 # Este documento

````


## Código da Aplicação

### `contacts.php`
- Implementado em **PHP + PDO**, com conexão ao RDS.  
- Cria automaticamente a tabela `contacts` caso ela não exista.  
- Permite **criação** e **listagem** de registros.  
- Inclui validação de campos (nome, email, limite de crédito).  
- Front-end estilizado com **Tailwind CSS (via CDN)**:
  - Formulário para adicionar novos contatos.  
  - Tabela com listagem de contatos.  
  - Filtros de busca por nome/email/telefone.  
  - Badges coloridas para status (`novo`, `ativo`, `inativo`).  

### `schema.sql`
Cria o banco `appdb` e a tabela `contacts` com campos variados:

- `id` (INT, PK, auto increment)  
- `name` (VARCHAR)  
- `email` (VARCHAR, único)  
- `phone` (VARCHAR)  
- `birth_date` (DATE)  
- `status` (ENUM: `novo|ativo|inativo`)  
- `credit_limit` (DECIMAL)  
- `notes` (TEXT)  
- `is_active` (TINYINT)  
- `created_at`, `updated_at` (TIMESTAMP)  

### `inc/dbinfo.example.inc`
Exemplo de arquivo de configuração:
```php
<?php
define('DB_SERVER',   'SEU_ENDPOINT_RDS');
define('DB_USERNAME', 'admin');
define('DB_PASSWORD', 'SUA_SENHA');
define('DB_DATABASE', 'appdb');
?>
````

> O arquivo real `inc/dbinfo.inc` **não deve ser versionado** (está no `.gitignore`).


## Passo a Passo para Executar

1. **Clonar o repositório** na sua instância EC2:

   ```bash
   git clone https://github.com/<usuario>/web-rds-demo.git
   cd web-rds-demo
   ```

2. **Instalar dependências** (Apache, PHP e cliente MySQL):

   ```bash
   sudo dnf install -y httpd php php-mysqlnd php-fpm mariadb105
   sudo systemctl enable --now httpd php-fpm
   ```

3. **Copiar os arquivos** para o docroot:

   ```bash
   sudo cp contacts.php /var/www/html/
   sudo mkdir -p /var/www/inc
   sudo cp inc/dbinfo.inc /var/www/inc/   # editar com credenciais reais
   ```

4. **Configurar credenciais** no `dbinfo.inc`:

   ```php
   define('DB_SERVER',   'SEU_ENDPOINT_RDS');
   define('DB_USERNAME', 'admin');
   define('DB_PASSWORD', 'SUA_SENHA');
   define('DB_DATABASE', 'appdb');
   ```

5. **Criar a base e tabela** (opcional, se não deixar o PHP criar automaticamente):

   ```bash
   mysql -h <RDS_ENDPOINT> -u admin -p < schema.sql
   ```

6. **Acessar no navegador**:

   ```
   http://<EC2_PUBLIC_DNS>/contacts.php
   ```

## Demonstração em Vídeo

[URL do vídeo aqui](https://drive.google.com/file/d/1unrZHXiH57JGJXG5w0yyQq9Rya72xym9/view?usp=sharing)

O vídeo mostra:

* Instâncias EC2 e RDS no console da AWS.
* Deploy do código no Apache.
* Conexão e criação automática da tabela.
* Cadastro e listagem de contatos via navegador.

## O que foi feito além do tutorial

* Tabela extra (`contacts`) com **10 campos** e múltiplos tipos de dados.
* Página customizada com **Tailwind CSS** para melhor UX.
* Funções extras: filtro de busca, validação de formulário, badges de status.
* Estrutura de projeto organizada para fácil deploy em qualquer EC2.
* Documentação  + vídeo de demonstração.
