# Community Library 📚❤️ (PHP + MySQL, MVC simples)

Um mini sistema para **organizações comunitárias** registrarem livros doados e empréstimos (bem básico).  
O objetivo é ajudar a organizar doações e facilitar acesso a leitura.

## ✅ O que demonstra
- PHP 8+ com MVC simples (sem framework)
- MySQL via PDO (prepared statements)
- Rotas básicas e views
- CSRF token (simples)
- Docker Compose (MySQL + PHP Apache)

## 🚀 Rodar com Docker
```bash
cp .env.example .env
docker compose up -d --build
```

Abra: `http://localhost:8080`

### Rodar migração
Acesse no navegador:
- `http://localhost:8080/migrate`

Depois, use:
- `http://localhost:8080/books`
- `http://localhost:8080/donors`

## 🔐 Segurança (básica)
- Prepared statements (evita SQL injection)
- Escape nas views (`htmlspecialchars`)
- CSRF em formulários

> Isso é um projeto de portfólio, então está simples — mas com boas bases.
