# Pruebas funcionales · Guía 05: Autenticación y roles

## 1. Inicio y cierre de sesión (RF01)
- **Credenciales válidas** (`admin@posta.test` / `password`): inicia sesión, regenera ID de sesión y redirige a `/`.
- **Credenciales inválidas**: muestra mensaje de error genérico sin revelar si el correo existe.
- **Límite de intentos (`throttle:5,1`)**: bloquea tras 5 intentos fallidos en 1 minuto.
- **Cierre de sesión (`POST /logout`)**: invalida la sesión y redirige a `/login`.

## 2. Protección de rutas (`auth` y `guest`)
- Usuario sin sesión intentando entrar a `/pacientes` es redirigido a `/login` y devuelto a `/pacientes` tras autenticarse (`intended()`).
- Usuario autenticado intentando entrar a `/login` es redirigido a `/`.

## 3. Control de acceso por rol (RF03)
- **Administrador (`admin@posta.test`)**: acceso total a Pacientes, Personal médico y Usuarios.
- **Recepción (`recepcion@posta.test`)**: puede listar, ver, crear y editar pacientes; recibe error `403` al intentar eliminar pacientes o ingresar a `/personal-medico` y `/usuarios`.
- **Personal médico (`medico@posta.test`)**: puede listar y ver pacientes; recibe error `403` al intentar crear, editar o eliminar pacientes, o ingresar a `/personal-medico` y `/usuarios`.

## 4. Gestión de usuarios (RF02)
- Solo el rol `administrador` visualiza el enlace **Usuarios** y gestiona cuentas.
- Creación, edición (manteniendo contraseña si se deja vacía) y eliminación operativas.
- Protecciones activas: impide que el administrador en sesión cambie su propio rol o elimine su propia cuenta.