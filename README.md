# Taller de Fullstack - Reservas de Canchas (Laravel 12)

Este proyecto corresponde al taller de Fullstack enfocado en rutas, controladores y vistas Blade en Laravel 12.

## Descripcion

Mini sistema navegable para gestionar canchas y reservas sin base de datos (datos simulados con arreglos en controladores).

## Funcionalidades del taller

- Pagina de inicio.
- Lista y detalle de canchas.
- Formulario simulado para crear cancha.
- Lista y detalle de reservas.
- Formulario simulado para crear reserva.
- Reporte mensual con parametro opcional (`/reportes/{mes?}`).

## Evidencias (capturas)

### Captura 1
![Captura 1](evidencia/Screenshot_1.png)

### Captura 2
![Captura 2](evidencia/Screenshot_2.png)

### Captura 3
![Captura 3](evidencia/Screenshot_3.png)

### Captura 4
![Captura 4](evidencia/Screenshot_4.png)

### Captura 5
![Captura 5](evidencia/Screenshot_5.png)

## Ejecucion del proyecto

1. Instalar dependencias:
```bash
composer install
```

2. Configurar entorno:
```bash
cp .env.example .env
php artisan key:generate
```

3. Levantar servidor:
```bash
php artisan serve
```

4. Abrir en navegador:
`http://127.0.0.1:8000`
