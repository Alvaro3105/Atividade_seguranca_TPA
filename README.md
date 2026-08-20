# 🔐 Atividade de Segurança em Laravel

Projeto acadêmico desenvolvido em **Laravel** para praticar conceitos de **autenticação, autorização e proteção de rotas** em uma aplicação web.

O sistema possui recursos de álbuns, músicas, posts e comentários, além de rotas protegidas por middleware de autenticação.

## 🎯 Objetivo

Aplicar na prática conceitos de segurança em aplicações web, especialmente o controle de acesso a funcionalidades que não devem ficar disponíveis para usuários não autenticados.

## 🛠️ Tecnologias

- PHP
- Laravel
- Blade
- Composer
- Banco de dados relacional
- Middleware de autenticação
- Git e GitHub

## 🔒 Segurança e autenticação

O projeto utiliza o middleware `auth` do Laravel para restringir partes da aplicação.

Entre as rotas protegidas estão:

- criação e exclusão de comentários;
- CRUD de posts;
- dashboard;
- edição, atualização e exclusão do perfil do usuário.

Essa estrutura permite praticar a diferença entre recursos públicos e recursos que exigem autenticação.

## 📚 Funcionalidades presentes

- CRUD de álbuns;
- CRUD de músicas;
- CRUD de posts;
- criação e exclusão de comentários autenticados;
- autenticação de usuários;
- dashboard protegido;
- gerenciamento de perfil;
- organização de rotas com middleware.

## 📂 Rotas principais

```php
Route::resource('albuns', AlbumController::class);
Route::resource('musicas', MusicaController::class);

Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class);
    Route::post('/comentarios', [ComentarioController::class, 'store']);
    Route::delete('/comentarios/{comentario}', [ComentarioController::class, 'destroy']);
});
```

## ▶️ Como executar

```bash
git clone https://github.com/Alvaro3105/Atividade_seguranca_TPA.git
cd Atividade_seguranca_TPA
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Se o projeto possuir dependências de frontend, execute também:

```bash
npm install
npm run dev
```

Configure o banco de dados no arquivo `.env` antes das migrations.

## 🎓 Contexto

Projeto acadêmico desenvolvido durante minha formação técnica em TI no COTEMIG para consolidar conhecimentos de Laravel e segurança de aplicações web.

---

**Álvaro Pires de Souza**  
[GitHub](https://github.com/Alvaro3105) • [LinkedIn](https://www.linkedin.com/in/alvaro-pires-de-souza/)
