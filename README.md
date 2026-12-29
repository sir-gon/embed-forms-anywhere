# Embed Forms for Contact Form 7

Plugin de WordPress para mostrar formularios de Contact Form 7 en sitios externos.

**Estado:** 0.1.0, esqueleto inicial sin probar en un WordPress real.

## Uso

1. Instalar y activar Contact Form 7 (6.2.4 o superior) y este plugin.
2. En **Contacto > Embed**, indicar los dominios autorizados y habilitar el formulario.
3. Guardar y copiar el código en la otra página.

## Desarrollo

```bash
npx @wordpress/env start
composer install
composer lint
```

## Pendiente

- [ ] Probar el flujo completo entre dos dominios
- [ ] Archivo `LICENSE` con el texto de la GPL v2
- [ ] Pruebas con PHPUnit
- [ ] Plugin Check en CI
- [ ] Opciones de estilo (estilos del tema, CSS adicional)
- [ ] Archivo `.pot` en `languages/`
- [ ] Usuario de WordPress.org en `Contributors` (`readme.txt`)
