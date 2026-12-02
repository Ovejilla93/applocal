# AppLocal

Interfaz web estática en HTML, CSS y JavaScript, con el diseño de referencia de `index.php`.

## Abrir la página

La versión publicada está en <https://ovejilla93.github.io/applocal/>.

## Funciones

- Agregar, editar, buscar y eliminar usuarios.
- Guardar los datos en `localStorage` del navegador actual. No se comparten entre navegadores ni dispositivos.
- Abrir un correo preparado para el usuario seleccionado.

Esta versión no necesita PHP, Composer ni una base de datos. El botón de correo abre el programa de correo del usuario; GitHub Pages no puede enviar correos SMTP directamente. Para enviar mensajes automáticamente se necesita un servicio de correo con backend, y no se deben incluir contraseñas SMTP en JavaScript o HTML público.
