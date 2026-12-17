<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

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


## Datos de prueba
Comando: `php artisan migrate:fresh --seed`

| Usuario               | Rol             | Contraseña |
|-----------------------|-----------------|------------|
| admin@posta.test      | administrador   | password   |
| medico@posta.test     | personal_medico | password   |
| recepcion@posta.test  | recepcion       | password   |



### Guía 05 · Autenticación y control de acceso por roles
- Inicio y cierre de sesión seguro (`SesionController`, regeneración de sesión, `throttle:5,1`).
- Protección de rutas mediante middleware `auth`, `guest` y middleware personalizado `rol`.
- Vista personalizada de acceso denegado (`403`) y adaptación de interfaz según rol (`administrador`, `personal_medico`, `recepcion`).
- Módulo CRUD administrativo de usuarios (`UsuarioController`) con protección de cuenta propia.





## Módulo Citas y Agenda (Guía 06)

### Matriz de permisos de citas
| Acción | Administrador | Personal médico | Recepción | RF / RN |
|--------|---------------|-----------------|-----------|---------|
| Ver citas (listado y ficha) | ✔ todas | ✔ solo las suyas | ✔ todas | RF13 |
| Programar y editar citas | ✔ | ✖ | ✔ | RF10, RN02–RN04, RN06 |
| Confirmar o cancelar | ✔ | ✔ solo las suyas | ✔ | RF12 |
| Consultar la agenda del día | ✔ cualquier profesional | ✔ la suya | ✔ cualquier profesional | RF13 |

### Reglas de negocio implementadas
- **RN02**: Turnos fijos de 30 minutos (`08:00` a `11:30`), cálculo automático de `fecha_hora_fin` y validación de cruces con desigualdades estrictas (`<` y `>`).
- **RN03**: Bloqueo de programación en fechas y horas pasadas usando zona horaria `America/Lima`.
- **RN04**: Solo se permite asignar personal médico activo (`activo = true`).
- **RN06**: Ciclo de vida controlado (`pendiente` → `confirmada` / `cancelada`) y bloqueo de edición para citas atendidas o canceladas.