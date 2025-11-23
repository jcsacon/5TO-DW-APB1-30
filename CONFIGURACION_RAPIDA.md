# ⚡ GUÍA RÁPIDA DE CONFIGURACIÓN
## Portafolio Jhon Sacon

### 🚀 INSTALACIÓN EN 5 PASOS

#### PASO 1: Copiar Archivos
```
Copiar carpeta 'portafolio-jhon-sacon' a:
C:\xampp\htdocs\
```

#### PASO 2: Iniciar XAMPP
```
Abrir Panel de Control XAMPP
✅ Start Apache
✅ Start MySQL
```

#### PASO 3: Crear Base de Datos
```
1. Ir a: http://localhost/phpmyadmin
2. Clic en "SQL"
3. Copiar todo el contenido de: sql/database.sql
4. Clic en "Ejecutar"
```

#### PASO 4: Configurar Email (IMPORTANTE)
```
Abrir archivo: process_form.php

Buscar líneas 88-91 y cambiar:

$mail->Username = 'TU_EMAIL@gmail.com';
$mail->Password = 'TU_CONTRASEÑA_APP';

Y en líneas 95-96:

$mail->setFrom('TU_EMAIL@gmail.com', 'Portafolio Jhon Sacon');
$mail->addAddress('TU_EMAIL@gmail.com', 'Jhon Sacon');
```

**Obtener contraseña de aplicación de Gmail:**
1. Ir a: https://myaccount.google.com/security
2. Activar "Verificación en 2 pasos"
3. Buscar "Contraseñas de aplicaciones"
4. Generar nueva para "Correo"
5. Copiar esa contraseña (sin espacios)

#### PASO 5: Abrir en Navegador
```
http://localhost/portafolio-jhon-sacon/
```

---

### ✅ VERIFICAR QUE TODO FUNCIONA

1. **Página de Inicio** - Debe cargar con foto y redes sociales
2. **Página Acerca de mí** - Barras de habilidades deben animarse
3. **Página Pasatiempos** - Imágenes con efecto hover
4. **Página Contacto** - Formulario funcional

**Probar formulario:**
- Llenar todos los campos
- Clic en "Enviar mensaje"
- Debe aparecer: "¡Mensaje enviado correctamente!"
- Verificar en phpMyAdmin > portafolio_db > contactos
- Si configuraste email, revisar tu bandeja de entrada

---

### 📦 SUBIR A HOSTING GRATUITO (InfinityFree)

#### 1. Crear cuenta
```
https://infinityfree.net/
Registrarse > Crear sitio web > Elegir subdominio
```

#### 2. Obtener credenciales MySQL
```
En panel de control anotar:
- MySQL Host: sqlXXX.infinityfree.com
- MySQL User: epiz_XXXXXXX
- MySQL Password: (la que creaste)
- Database Name: epiz_XXXXXXX_portafolio
```

#### 3. Modificar config/database.php
```php
// Cambiar líneas 9-12:
define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_USER', 'epiz_XXXXXXX');
define('DB_PASS', 'tu_contraseña');
define('DB_NAME', 'epiz_XXXXXXX_portafolio');
```

#### 4. Crear BD en hosting
```
Panel > MySQL Databases > Create Database
Abrir phpMyAdmin
Ejecutar contenido de sql/database.sql
```

#### 5. Subir archivos
```
FileZilla, WinSCP o File Manager del hosting
Subir a: htdocs/ o public_html/
```

#### 6. Probar
```
http://tu-sitio.infinityfreeapp.com/
```

---

### 🔧 SOLUCIONES

**❌ Error de conexión a BD:**
```
- Verificar que MySQL está iniciado
- Revisar config/database.php
- Verificar que la BD 'mensajes_pjs' existe
```

**❌ Email no llega:**
```
- Verificar Username y Password en process_form.php
- Usar contraseña de aplicación de Gmail (NO tu contraseña normal)
- El mensaje SE GUARDA en BD aunque falle el email
```

---

### 🎓 INFORMACIÓN DEL PROYECTO

**Asignatura:** Desarrollo Web - 5to Semestre
**Universidad:** Universidad Técnica Particular de Loja
**Autor:** Jhon Cristhian Sacon Moreira
**Fecha:** Noviembre 2025

---

## ⚠️ IMPORTANTE ANTES DE SUBIR AL HOSTING

1. **Cambiar credenciales en `config/database.php`**
2. **Verificar configuración de email en `process_form.php`**
3. **Crear base de datos en el hosting**
4. **Probar formulario en el hosting**