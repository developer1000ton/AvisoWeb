# AvisoWeb

AvisoWeb es un portal web de anuncios de ventas, productos y servicios. El proyecto comienza con una base organizada para facilitar su evolución y mantenimiento.

## Tecnologías

- PHP 8.4 nativo
- MariaDB
- HTML5
- CSS3
- JavaScript

No se incorporan frameworks ni dependencias externas en esta etapa.

## Estructura

```text
app/
  Config/       Configuración de la aplicación
  Controllers/  Controladores y coordinación de solicitudes
  Models/       Acceso y representación de datos
  Views/        Plantillas de presentación
  Services/     Lógica de aplicación reutilizable
  Support/      Utilidades compartidas
database/
  migrations/   Cambios versionados del esquema
  seeds/        Datos iniciales opcionales
docs/           Documentación del proyecto
public/
  assets/
    css/        Hojas de estilo
    images/     Imágenes públicas
    js/         JavaScript del navegador
  index.php     Punto de entrada web
```

## Objetivos iniciales

- Mantener separadas la configuración, la lógica, las vistas y los recursos públicos.
- Preparar un lugar claro para los scripts SQL.
- Servir el sitio desde `public/`, manteniendo el código de aplicación fuera de la raíz web.
- Permitir que el proyecto crezca sin introducir dependencias innecesarias.

Esta estructura es solo una base: todavía no incluye funcionalidades de negocio.
