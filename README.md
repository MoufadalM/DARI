# DARI

DARI est une plateforme Laravel d’annonces immobilières et de signalements citoyens pour le Maroc.

## Installation locale

1. Copier `.env.example` vers `.env` et renseigner les accès de la base MySQL (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Créer la base `dari` dans MySQL.
2. Lancer `php artisan key:generate` puis `php artisan migrate --seed`.
3. Lancer l’application avec `php artisan serve`.

Le seeder ajoute les 12 régions et les villes incluses dans `RegionSeeder`. Pour initialiser un compte administrateur, renseigner `DARI_ADMIN_NAME`, `DARI_ADMIN_EMAIL` et un mot de passe fort dans le `.env` local avant `php artisan db:seed`. Pour charger également trois annonces de démonstration, renseigner `DARI_DEMO_SELLER_EMAIL` et `DARI_DEMO_SELLER_PASSWORD`. Ces annonces sont clairement identifiées comme exemples.

Les photos sont écrites avec le disque Laravel `public` sous `public/storage`. Les liens de réinitialisation de mot de passe sont envoyés via le transport défini par `MAIL_*`; le `.env.example` est configuré sur le journal Laravel pour le développement.

## Fonctionnalités

- Recherche d’annonces disponibles à la vente, en location ou terrains, avec filtres région/ville/prix et pagination.
- Comptes acheteur, vendeur et administrateur, avec validation de rôle et politiques de propriété.
- Publication et gestion des annonces et photos multiples, géolocalisation Leaflet, et suivi des réclamations citoyennes.
- Administration des utilisateurs, annonces, statuts de réclamation, régions et villes.

## Vérifications

Les tests de fonctionnalités sont dans `tests/Feature/MarketplaceTest.php`. Exécuter `php artisan test` après installation des dépendances. Utiliser une base de test distincte de la base de développement.

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
