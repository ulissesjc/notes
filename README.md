# 📒 Notes

Aplicação web de bloco de notas desenvolvida com Laravel, permitindo ao usuário criar, editar e excluir notas de forma simples.

## 🚀 Funcionalidades

- Autenticação de usuários (login e cadastro)
- CRUD completo de notas
- Validação de formulários
- Autorização (usuário só acessa suas próprias notas)
- Listagem paginada

## 🛠️ Tecnologias

- **PHP 8.2**
- **Laravel 12**
- **SQLite** (desenvolvimento)
- **PostgreSQL** (produção)
- **Docker + Apache**
- **Blade, HTML, CSS, JavaScript e Bootstrap**

## 📦 Como executar

### Pré-requisitos

- [Docker](https://www.docker.com/get-started)

###  💻 Desenvolvimento

```bash
docker-compose -f docker-compose.yml -f docker-compose.dev.yml up -d
```

Acesse: [http://localhost:8080](http://localhost:8080)

✔ Hot reload ativo (alterações refletem automaticamente)

### 🧪 Testes

```bash
docker-compose exec app php artisan test
```

Cobertura:

- Autenticação 
- CRUD de notas
- Validações
- Regras de autorização

### 🌍 Produção

```bash
docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

Rodar migrations 
```bash
docker-compose exec app php artisan migrate --force
```

Acesse: [http://localhost:8080](http://localhost:8080)

✔ Dados persistidos no volume

## 📸 Screenshots

### 🔐 Login
![Login](docs/images/login.png)

### 📝 Registro
![Registro](docs/images/register.png)

### 🏠 Tela principal
![Tela principal](docs/images/home.png)

### 📋 Visualização de notas
![Visualização de notas](docs/images/view_notes.png)

### ➕ Criar nota
![Criar nota](docs/images/create_note.png)

### ✏️ Editar nota
![Editar nota](docs/images/update_note.png)

### 🗑️ Remoção de nota
![Remoção de nota](docs/images/remove_note.png)
