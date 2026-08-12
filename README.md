# API Cinema (Equipamentos)

Projeto de Web Service REST desenvolvido como requisito da prova de suficiência. 

A aplicação foi construída em **PHP 8** utilizando o framework **Laravel 11**, com um banco de dados relacional (SQLite). A regra de negócio está separada em uma camada de "Services" e os endpoints possuem autenticação utilizando JWT (JSON Web Tokens).

---

## 🚀 Como Executar o Projeto Localmente

### 1. Requisitos Prévios
- Ter o **PHP 8.2+** instalado.
- Ter o **Composer** instalado.

### 2. Passo a Passo de Inicialização
No terminal do seu sistema operacional (dentro da pasta do projeto), execute os comandos abaixo em sequência:

```bash
# 1. Instale as dependências da aplicação
composer install

# 2. Crie o arquivo de ambiente (apenas se o .env ainda não existir)
cp .env.example .env

# 3. Gere a chave da aplicação
php artisan key:generate

# 4. Crie as tabelas estruturais no banco de dados
php artisan migrate:fresh

# 5. Inicie o Servidor Local
php artisan serve
```
Após o último comando, a API estará rodando ininterruptamente no endereço: `http://localhost:8000`.

---

## 💾 Como Inspecionar o Banco de Dados

Como estamos utilizando o **SQLite**, todos os dados estão condensados em um arquivo portátil. Não é necessário instalar nenhum SGBD complexo como MySQL ou Postgres.

Você pode visualizar as persistências de dados no banco de duas maneiras muito fáceis:

1. **Via VS Code**: Caso utilize o Visual Studio Code, instale a extensão "SQLite Viewer". Em seguida, basta clicar no arquivo `database/database.sqlite` dentro do seu editor de texto, e ele mostrará as tabelas (users, equipamentos, tipos) de forma visual.
