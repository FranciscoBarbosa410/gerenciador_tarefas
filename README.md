# 📝 Gerenciador de Tarefas

## Este é um projeto simples de gerenciamento de tarefas desenvolvido em **PHP**, utilizando **Bootstrap** para o front-end e **MySQL** como banco de dados. Ele permite cadastrar, editar, listar e remover tarefas com campos como nome, descrição, prazo, prioridade e status de conclusão.

### 📦 Estrutura do Projeto

- ├── banco.php
- ├── editar.php
- ├── formulario.php
- ├── helper.php
- ├── index.php
- ├── remover.php
- ├── tabela.php
- ├── tarefas.php
- └── tarefas.sql


### 🚀 Funcionalidades
- ✅ Cadastrar novas tarefas

- ✏️ Editar tarefas existentes

- 🗑️ Remover tarefas

- 📋 Listar todas as tarefas em uma tabela

- 📅 Formatar datas para exibição e armazenamento

- 🔽 Definir prioridade (Baixa, Média, Alta)

- ✔️ Marcar tarefas como concluídas

### 🛠️ Tecnologias Utilizadas
- **PHP**: Lógica de backend e manipulação de dados

- **MySQL**: Armazenamento das tarefas

- **Bootstrap 5.3.8**: Estilização e responsividade

- **HTML**: Estrutura da interface

- **phpMyAdmin**: Interface gráfica utilizada para criar e gerenciar o banco de dados

### 🗃️ Banco de Dados
#### O banco de dados foi criado utilizando o phpMyAdmin, uma ferramenta web para administração do MySQL.

#### Como criar o banco via phpMyAdmin
Acesse o phpMyAdmin pelo navegador (geralmente em http://localhost/phpmyadmin).

Crie um banco de dados chamado "**tarefas**".

Selecione o banco criado e vá até a aba **SQL**.

#### Cole o seguinte código para criar a tabela:

``` sql
CREATE TABLE tarefas (
    id INTEGER AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(20) NOT NULL,
    descricao TEXT,
    prazo DATE,
    prioridade INTEGER(1),
    concluida BOOLEAN
);
```

#### Execute o comando e verifique se a tabela foi criada corretamente.

### ⚙️ Configuração
#### Clone o repositório ou copie os arquivos para seu servidor local.

#### Configure o acesso ao banco de dados em banco.php:

```php
$bdServidor = 'localhost';
$bdUsuario = 'root';
$bdSenha = '';
$bdBanco = 'tarefas';
```

#### Acesse **tarefas.php** no navegador para começar a usar.

### 📂 Arquivos Principais

| Arquivo |	Descrição |
|---------|-----------|
|**index.php**|	Página principal que carrega o formulário e a tabela|
|**tarefas.php**|	Controlador principal para cadastro e listagem|
|**editar.php**|	Controlador para edição de tarefas|
|**remover.php**|	Controlador para exclusão de tarefas|
|**formulario.php**|	Formulário HTML para cadastro/edição|
|**tabela.php**|	Tabela que exibe as tarefas cadastradas|
|**helper.php**|	Funções auxiliares para formatação de dados|
|**banco.php**|	Conexão e funções de acesso ao banco de dados|

### 📷 Interface
#### A interface é simples e responsiva, com botões para editar e remover tarefas diretamente na tabela.