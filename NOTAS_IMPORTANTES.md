# ⚠️ NOTAS IMPORTANTES - JHON SACON

## 🔴 CONFIGURACIONES QUE DEBES HACER OBLIGATORIAMENTE

### 1. CONFIGURAR EMAIL EN process_form.php

**ANTES DE PROBAR EL FORMULARIO**, debes abrir `process_form.php` y cambiar:

**Líneas 88-91:**
```php
$mail->Host       = 'smtp.gmail.com';
$mail->Username   = 'TU_EMAIL@gmail.com';  // ← CAMBIA ESTO
$mail->Password   = 'tu_contraseña_app';   // ← Y ESTO
```

**Líneas 95-96:**
```php
$mail->setFrom('TU_EMAIL@gmail.com', 'Portafolio Jhon Sacon');
$mail->addAddress('TU_EMAIL@gmail.com', 'Jhon Sacon');
```

### 🔑 CÓMO OBTENER LA CONTRASEÑA DE APLICACIÓN DE GMAIL

1. Ve a: https://myaccount.google.com/security
2. Activa "Verificación en 2 pasos" (si no la tienes)
3. Busca "Contraseñas de aplicaciones"
4. Selecciona "Correo" y tu dispositivo
5. Gmail te dará una contraseña de 16 caracteres
6. **Copia esa contraseña** (sin espacios)
7. Pégala en `process_form.php` en lugar de 'tu_contraseña_app'

⚠️ **IMPORTANTE:** Usa la contraseña de aplicación.

---

## 🗂️ ARCHIVOS QUE DEBE TENER LA CARPETA img/

### Estructura requerida:
```
img/
├── hero/
│   └── jhon.png          # Tu foto personal 
├── icons/
│   ├── arrow_up.svg      # Ícono flecha arriba
│   ├── close.svg         # Ícono cerrar menú
│   └── open.svg          # Ícono abrir menú (hamburguesa)
├── services/
│   ├── 01.svg            # Ícono programación
│   ├── 02.svg            # Ícono electrónica
│   └── 03.svg            # Ícono telecomunicaciones
├── social_icons/
│   ├── github.svg        # Logo GitHub
│   └── linkedin.svg      # Logo LinkedIn
├── works/
│   ├── 01.jpg            # Imagen investigación
│   ├── 02.jpg            # Imagen música
│   ├── 03.jpg            # Imagen viajes
│   └── 04.jpg            # Imagen autoeducación
└── favicon.png           # Icono del sitio (32x32px o 64x64px)
```
## 🎯 ANTES DE PROBAR EN LOCAL (XAMPP)

### Checklist de instalación:

- [ ] XAMPP instalado
- [ ] Apache iniciado
- [ ] MySQL iniciado
- [ ] Carpeta copiada a `C:\xampp\htdocs\`
- [ ] Base de datos creada ejecutando `sql/database.sql`
- [ ] Email configurado en `process_form.php`
- [ ] Imágenes agregadas a carpeta `img/`
- [ ] Probado en: `http://localhost/portafolio-jhon-sacon/`

---

## 🌐 ANTES DE SUBIR AL HOSTING

### Checklist para hosting:

- [ ] Cuenta creada en InfinityFree (o similar)
- [ ] Base de datos creada en el panel del hosting
- [ ] `config/database.php` actualizado con credenciales del hosting
- [ ] Script `sql/database.sql` ejecutado en phpMyAdmin del hosting
- [ ] Archivos subidos vía FTP o File Manager
- [ ] Probado formulario en línea
- [ ] URL del hosting funcionando

### ⚠️ Modificar config/database.php para hosting:

**Comenta las líneas 9-12 (local) y descomenta 15-20 (hosting):**

```php
// COMENTAR ESTO:
// define('DB_HOST', 'localhost');
// define('DB_USER', 'root');
// define('DB_PASS', '');
// define('DB_NAME', 'portafolio_db');

// DESCOMENTAR Y CONFIGURAR ESTO:
define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_USER', 'epiz_XXXXXXX');
define('DB_PASS', 'tu_contraseña_mysql');
define('DB_NAME', 'epiz_XXXXXXX_portafolio');
```

---

## 🔧 SI ALGO NO FUNCIONA

### El formulario no envía mensajes:

1. Abre la consola del navegador (F12)
2. Ve a la pestaña "Console"
3. Recarga la página
4. Llena y envía el formulario
5. Mira si hay errores en rojo
6. Comparte esos errores para ayudarte mejor

### Error "Cannot connect to database":

- Verifica que MySQL esté iniciado en XAMPP
- Verifica que la base de datos `mensajes_pjs` exista
- Revisa las credenciales en `config/database.php`

### El email no llega:

- Verifica que usaste la contraseña de aplicación de Gmail
- Revisa la configuración en `process_form.php`
- **El mensaje SE GUARDA en la base de datos aunque falle el email**

---

## 💾 RESPALDO

### Antes de hacer cambios importantes:

1. Haz copia de `config/database.php`
2. Haz copia de `process_form.php`
3. Ten un backup de la carpeta completa

---