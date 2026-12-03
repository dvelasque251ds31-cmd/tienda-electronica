# Pruebas de autenticación y roles (Guía 05 · Tienda Electrónica)

Fecha: 03/12/2026 · Responsable: Dino Velasque Peralta

| Caso | Acción | Resultado esperado | Resultado |
|------|--------|--------------------|-----------|
| CP01 | Ingresar como `admin` (`123456`) | Inicio con «Administrador» y botón Salir | OK |
| CP02 | Contraseña equivocada | Mensaje único y conserva usuario/correo | OK |
| CP03 | Usuario/correo que no existe | Mismo mensaje del CP02 | OK |
| CP04 | Enviar formulario `/login` vacío | Mensajes de campo obligatorio | OK |
| CP05 | Seis intentos fallidos seguidos | `429 Too Many Requests` | OK |
| CP06 | Sin sesión, abrir `/productos` | Redirige a `/login` y vuelve a `/productos` | OK |
| CP07 | Con sesión, abrir `/login` | Redirige al inicio (`/`) | OK |
| CP08 | Pulsar Salir y abrir `/productos` | Pide iniciar sesión otra vez | OK |
| CP09 | Vendedor: abrir `/productos` y `/categorias` | Consulta sin botones Crear, Editar ni Eliminar | OK |
| CP10 | Vendedor: abrir `/productos/create` o `/usuarios` | Página `403 · Acceso denegado` | OK |
| CP11 | Admin: crear usuario con clave corta (< 6) | Mensaje «al menos 6 caracteres» | OK |
| CP12 | Admin: crear usuario y entrar por nombre o correo | Ingresa y ve solo permisos de su rol | OK |
| CP13 | Admin: editar usuario dejando clave vacía | Conserva la contraseña anterior | OK |
| CP14 | Admin: cambiar su propio rol o eliminarse | Error «No puedes…» / sin botón Eliminar | OK |
| CP15 | `route:list -v --path=productos` | `RolMiddleware:administrador` en rutas protegidas | OK |