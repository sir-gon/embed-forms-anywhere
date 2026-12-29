# Embed Forms Anywhere

Plugin de WordPress para mostrar los formularios de tu sitio en sitios externos.

Proveedores soportados:

| Proveedor | Requisito |
|---|---|
| Contact Form 7 | 6.2.4 o superior |
| Jetpack Forms | Formularios guardados (no los escritos dentro de una página) |

Probado en local con WordPress 7.2, Contact Form 7 6.2.7 y Jetpack 16.5.3 (modo sin conexión): envío desde otro origen y bloqueo de dominios no autorizados.

## Uso

1. Activar el plugin de formularios y este plugin.
2. En **Ajustes > Embed Forms**, indicar los dominios autorizados y habilitar el formulario.
3. Guardar y copiar el código en la otra página.

## Agregar un proveedor

Implementar `EMFA_Provider` (`embed-forms-anywhere/includes/providers/`) y registrarlo con el filtro `emfa_providers`.
El formulario debe guardarse como entrada de WordPress y poder renderizarse por su ID.

## Distribución

El plugin está completo en `embed-forms-anywhere/`: todo lo que hay dentro se distribuye.

- Local: `make zip` genera `dist/embed-forms-anywhere.zip`.
- GitLab: descargar los artefactos del job `package`.

## Desarrollo

En una instalación propia, enlazar `embed-forms-anywhere/` en `wp-content/plugins/`.

```bash
npx @wordpress/env start
composer install
composer lint
```

## Pendiente

- [ ] Probar con correo real, antispam (Akismet, reCAPTCHA) y un sitio con Jetpack conectado
- [ ] Pruebas con PHPUnit
- [ ] Plugin Check en CI
- [ ] Opciones de estilo (estilos del tema, CSS adicional)
- [ ] Archivo `.pot` en `languages/`
- [ ] Usuario de WordPress.org en `Contributors` (`readme.txt`)
