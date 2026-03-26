# Base de datos, migraciones y seeders

## Requisitos

- `DB_CONNECTION=sqlite` en `.env`
- Archivo `database/database.sqlite` existente (en este repo ya está versionado)

## Comandos de ejecución

- Recrear toda la base de datos desde cero (recomendado en desarrollo):

```bash
php artisan migrate:fresh --seed
```

- Ejecutar migraciones pendientes:

```bash
php artisan migrate
```

- Ejecutar solo seeders:

```bash
php artisan db:seed
```

## Qué datos se generan

- Usuarios:
  - 1 usuario fijo: `test@example.com` con contraseña `password`
  - 2 usuarios adicionales aleatorios
- Catálogo de ejercicios:
  - ejercicios globales (sin `user_id`)
  - ejercicios custom por usuario (2 por usuario)
- Rutinas:
  - 3 rutinas por usuario (empuje, tirón, pierna+core) con objetivos y orden
- Historial de entrenamientos:
  - sesiones en los últimos ~28 días por usuario
  - series coherentes con los objetivos de cada rutina

