# �️ Aplicação Laravel

## 📌 Sobre o projeto

Aplicação web desenvolvida em Laravel 12 com autenticação, gerenciamento de usuários, cadastro de carros e clientes, além de uma API REST para consumo por clientes externos.

## 🎯 Objetivo (MVP)

* Cadastro e autenticação de usuários
* Gestão de perfil de usuário
* CRUD de carros
* Cadastro e consulta de clientes
* API REST com autenticação via Laravel Sanctum

## 🚀 Tecnologias utilizadas

* PHP 8.2
* Laravel 12
* Laravel Sanctum
* Laravel Breeze
* Tailwind CSS
* Vite
* Axios
* Blade

## 📲 Funcionalidades

* Login e registro de usuários
* Edição de perfil
* Telas web com Blade e Tailwind
* Endpoints API para carros e clientes
* Autenticação de API por token
* Suporte a CRUD e pesquisas via API

## ⚙️ Como executar o projeto

```bash
# Clonar repositório
git clone <URL do repositório>

# Acessar pasta
cd web

# Instalar dependências PHP
composer install

# Copiar arquivo de ambiente
copy .env.example .env

# Gerar chave de aplicativo
php artisan key:generate

# Instalar dependências Node
npm install

# Compilar assets
npm run dev

# Iniciar servidor Laravel
php artisan serve
```

A aplicação será acessível em:

```bash
http://127.0.0.1:8000
```

## 🔌 API REST

A API está disponível em `/api` e inclui os seguintes endpoints:

* `GET /api/user` - retorna o usuário autenticado (middleware `auth:sanctum`)
* `GET /api/teste`
* `GET /api/soma`
* `POST /api/cadastro_de_usuario`
* `POST|GET /api/login_novo`
* `GET /api/testa_email/{id_usuario}`
* `GET /api/busca_usuario` (protected)
* `GET /api/verperfil` (protected)
* `PUT /api/editar_usuario` (protected)
* `POST /api/salva_carro`
* `POST|PUT /api/alterar_carro`
* `POST|DELETE /api/deletar_carro`
* `GET /api/vem_carros`
* `GET /api/todos_carros`
* `POST /api/salva_cliente`
* `GET /api/exibe_cliente/{id}`
* `GET /api/todos_clientes`
* `POST /api/renova_cache`

> Use o Postman para importar as coleções e o ambiente do diretório `postman/`.

## 📬 Postman

Importe os arquivos:

* `postman/motogp-api.postman_collection.json`
* `postman/motogp-local.postman_environment.json`

O ambiente usa `http://127.0.0.1:8000` como `base_url`.

## 📂 Estrutura do projeto

```
app/          - lógica da aplicação, controllers, models, jobs, mail
bootstrap/    - bootstrap do framework
config/       - arquivos de configuração
database/     - migrations, seeders, factories
public/       - arquivos públicos do site
resources/    - views Blade, CSS e assets JS
routes/       - rotas web e api
storage/      - logs, cache e arquivos gerados
tests/        - testes automatizados
vendor/       - dependências do Composer
```

## 👨‍💻 Autor

Seu nome aqui

---

## 📌 Observações

* Este repositório é uma aplicação Laravel com front-end em Blade e API REST, não um app React Native.
* Se você quiser usar esta API com um app móvel, basta consumir os endpoints acima e autenticar com Sanctum.
