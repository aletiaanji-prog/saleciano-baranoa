# Centro Educativo Salesiano de Baranoa — Confirmación de Cupo

Este proyecto contiene un formulario para confirmar continuidad de estudiantes y un panel administrativo para ver los registros.

Importante: el formulario y el panel requieren PHP para funcionar; GitHub Pages es estático y no ejecuta PHP.

## Publicación en GitHub Pages (vista demo)
GitHub Pages sirve solo archivos estáticos (HTML, CSS, JS). Para mostrar una versión demo:

1. Crea un repositorio nuevo en GitHub (p.ej., `usuario/colegio-cupo`).
2. Copia estos archivos al repositorio: `index.html`, `estilos.css`, `estilos.theme.css`, `imagenes/` y `README.md`.
   - No subas `guardar.php`, `admin.php` ni `estudiantes.txt` porque no funcionarán en Pages y podrían exponer datos.
3. En GitHub, ve a Settings → Pages → Build and deployment → Source: `Deploy from a branch`.
4. Selecciona la rama (p.ej., `main`) y la carpeta `/root`.
5. Guarda. Tu sitio quedará disponible en `https://<tu-usuario>.github.io/<repo>/`.

Nota: En GitHub Pages el formulario no enviará datos. Añadimos una detección en `index.html` que muestra un aviso y bloquea el `submit` cuando corre en `*.github.io`.

## Despliegue con backend (recomendado)
Para producción (con PHP):

- Usa un hosting con soporte PHP (Apache/Nginx). Sube todos los archivos incluyendo `guardar.php` y `admin.php`.
- Asegúrate que la carpeta tenga permisos de escritura para crear/actualizar `estudiantes.txt`.

### AppServ / XAMPP (local)
- Ubica la carpeta del proyecto dentro de `www` (AppServ) o `htdocs` (XAMPP).
- Accede a `http://localhost/paginas/index.html`.

## Seguridad y privacidad
- No subas `estudiantes.txt` al repositorio público.
- No publiques `admin.php` ni `guardar.php` en GitHub Pages.

## Estructura sugerida
```
/imagenes/
index.html
estilos.css
estilos.theme.css
README.md
```

Para entorno con PHP:
```
/imagenes/
index.html
admin.php
guardar.php
estilos.css
estilos.theme.css
(estudiantes.txt)  # se genera automáticamente
```
