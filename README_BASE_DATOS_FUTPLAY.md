# FutPlay: conexión con `base_futplay`

## Qué se corrigió

- El registro y el inicio de sesión usan la tabla existente `personas` (ya no consultan una tabla `usuarios`).
- El teléfono se guarda en la tabla `telefono`, relacionado por `id_persona`.
- Se guarda el hash de la contraseña en `personas.password` y el código del rol en `personas.rol`.
- El formulario de registro solicita los campos que exige la estructura SQL: tipo y número de documento, nombres, apellidos, correo y teléfono.
- El CRUD de personas y el reporte consultan `personas` y `telefono`.
- Se corrigieron los identificadores para que las tablas con clave primaria simple puedan generar IDs automáticamente.
- Se retiró la migración que creaba una tabla `usuarios` que no existe en el SQL suministrado.

## Instalación en XAMPP

1. Haz una copia de seguridad de tu base de datos actual.
2. En phpMyAdmin importa `Base_FutPlay_corregida.zip` (o extrae e importa el archivo SQL incluido).
   - Si ya tienes `base_futplay` con datos, no vuelvas a importar encima de ella. Conserva los datos y ejecuta el paso de migración indicado abajo.
3. En el proyecto Laravel, revisa el archivo `.env` y configura:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=base_futplay
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Ajusta usuario y contraseña si tu MySQL usa otros datos.
4. Abre una terminal en la carpeta del proyecto (`FutPlay`) y ejecuta:

   ```bash
   php artisan optimize:clear
   php artisan migrate
   ```

   La migración `prepare_personas_for_auth` agrega `password` y `rol` si faltan y habilita AUTO_INCREMENT en las claves principales.
5. Inicia el servidor:

   ```bash
   php artisan serve
   ```

6. Abre `http://127.0.0.1:8000/registro`, registra una persona y verifica en phpMyAdmin:
   - `personas`: debe aparecer la persona, con contraseña cifrada y rol.
   - `telefono`: debe aparecer el número relacionado con el `id_persona`.
7. Cierra sesión e inicia sesión con el correo y contraseña que acabas de registrar.

## Importante sobre los paneles

Esta corrección conecta el registro, inicio de sesión, CRUD de personas y reporte con MySQL. Los formularios internos de los paneles (por ejemplo, creación de torneos, equipos, entrenamientos y tarifas) todavía tienen partes que guardan información en `localStorage` o solo muestran mensajes; no se deben considerar conectados a MySQL hasta implementar sus controladores y relaciones específicos. El SQL entregado tampoco contiene una tabla de tarifas.

No ejecutes `php artisan migrate:fresh`: ese comando puede borrar las tablas y datos existentes.
