# 🌐 Portafolio Personal - Jhon Cristhian Sacon Moreira

Portafolio web desarrollado con HTML5, CSS3, JavaScript y PHP. Incluye formulario de contacto con validación cliente-servidor, almacenamiento en base de datos MySQL.

---

## 📋 Descripción del Proyecto

Este proyecto es un portafolio personal dividido en 4 páginas HTML independientes:

1. **Inicio** - Presentación personal
2. **Acerca de mí** - Biografía, habilidades técnicas y servicios
3. **Pasatiempos** - Intereses y actividades personales
4. **Contacto** - Formulario funcional con validación y guardado en base de datos

---

## 📁 Estructura del Proyecto

```
portafolio-jhon-sacon/
└── 📁portafoliojs                  # Carpeta raíz del proyecto
   └── 📁config                     # Configuración de la base de datos
      ├── database.php         # Archivo de conexión a la base de datos
   └── 📁css                     # Hojas de estilos y scripts de tema
      ├── main.css               # Estilos principales del sitio
      ├── media.css              # Estilos responsivos (media queries)
      ├── reset.css              # Reset de estilos por defecto del navegador
      ├── theme-switcher.js      # Script para cambiar entre temas (oscuro/claro)
   └── 📁img                   # Imágenes del sitio
      └── 📁hero               # Imágenes de portada/presentación
         ├── jhon.png            # Imagen principal del autor
      └── 📁icons                # Iconos generales del sitio
         ├── arrow_up.svg     # Icono de flecha hacia arriba
         ├── close.svg        # Icono de cerrar
         ├── open.svg         # Icono de abrir
      └── 📁services            # Iconos de servicios ofrecidos
         ├── 01.svg
         ├── 02.svg
         ├── 03.svg
      └── 📁social_icons        # Iconos de redes sociales
         ├── github.svg
         ├── linkedin.svg
      └── 📁works               # Imágenes de proyectos realizados
         ├── 01.jpg
         ├── 02.jpg
         ├── 03.jpg
         ├── 04.jpg
      ├── favicon.png          # Icono de la pestaña del navegador
   └── 📁js                      # Scripts JavaScript del sitio
      ├── form.js              # Validación y envío del formulario de contacto
      ├── main.js              # Funcionalidad principal (menú, animaciones, etc.)
   └── 📁phpmailer               # Librería PHPMailer para envío de emails
      ├── Exception.php
      ├── PHPMailer.php
      ├── SMTP.php
   └── 📁sql                     # Scripts SQL para la base de datos
      ├── database.sql         # Script para crear la base de datos y tabla de contactos
   ├── acerca.html               # Página "Acerca de mí"
   ├── CONFIGURACION_RAPIDA.md   # Guía rápida de configuración
   ├── contacto.html             # Página de contacto con formulario
   ├── index.html                # Página principal (inicio)
   ├── NOTAS_IMPORTANTES.md      # Notas y advertencias importantes
   ├── pasatiempos.html          # Página de pasatiempos/intereses
   ├── process_form.php          # Script PHP para procesar el formulario de contacto
   └── README.md                 # Documentación principal del proyecto
```

---

## 🚀 Instalación en XAMPP (Local)

### Paso 1: Requisitos Previos
- **XAMPP** instalado (PHP 8.2.12+ y MySQL/MariaDB)
- Editor de código (VS Code.)

### Paso 2: Configurar el Proyecto

1. **Copiar archivos a htdocs:**
   ```bash
   # Copiar la carpeta del proyecto a:
   C:\xampp\htdocs\portafoliojs\
   ```

2. **Iniciar servicios de XAMPP:**
   - Abrir el Panel de Control de XAMPP
   - Iniciar **Apache** y **MySQL**

### Paso 3: Crear la Base de Datos

1. **Abrir phpMyAdmin:**
   ```
   http://localhost/phpmyadmin
   ```

2. **Ejecutar el script SQL:**
   - Ir a la pestaña "SQL"
   - Copiar y ejecutar el contenido de `sql/database.sql`
   - Esto creará la base de datos `mensajes_pjs` y la tabla `contactos`

3. **Verificar:**
   - Debe aparecer la base de datos `mensajes_pjs` en el panel izquierdo
   - La tabla `contactos` debe tener 7 columnas

### Paso 4: Configurar PHPMailer (Opcional pero recomendado)

1. **Abrir `process_form.php`**

2. **Configurar credenciales SMTP:**
   ```php
   $mail->Host       = 'smtp.gmail.com';
   $mail->Username   = 'tu_email@gmail.com';  // Cambiar esto
   $mail->Password   = 'tu_contraseña_app';   // Cambiar esto
   ```

3. **Para Gmail, obtener contraseña de aplicación:**
   - Ir a: https://myaccount.google.com/security
   - Activar verificación en 2 pasos
   - Ir a "Contraseñas de aplicaciones"
   - Generar una nueva para "Correo"
   - Usar esa contraseña en `process_form.php`

### Paso 5: Probar en Local

1. **Abrir en navegador:**
   ```
   http://localhost/portafoliojs/
   ```

2. **Probar el formulario:**
   - Ir a la página de "Contacto"
   - Llenar el formulario
   - Enviar
   - Verificar mensaje de confirmación
   - Revisar en phpMyAdmin que se guardó el mensaje

---

## 🌍 Despliegue en Hosting Gratuito

### Hostings Recomendados
- **InfinityFree** - https://infinityfree.net/ (Recomendado)
- **000webhost** - https://www.000webhost.com/
- **FreeHosting** - https://www.freehosting.com/

### Pasos para Subir a InfinityFree

#### 1. Crear Cuenta
- Ir a https://infinityfree.net/
- Registrarse con email
- Crear un sitio web (elegir subdominio gratis)

#### 2. Obtener Credenciales
Después de crear el sitio, anotar:
- **Host MySQL:** (ej: sqlXXX.infinityfree.com)
- **Usuario MySQL:** (ej: epiz_XXXXXXX)
- **Contraseña MySQL:** (la que creaste)
- **Nombre de BD:** (ej: epiz_XXXXXXX_portafolio)

#### 3. Modificar Configuración

**Editar `config/database.php`:**
```php
// Descomentar y configurar para hosting:
define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_USER', 'epiz_XXXXXXX');
define('DB_PASS', 'tu_contraseña_mysql');
define('DB_NAME', 'epiz_XXXXXXX_portafolio');
```

#### 4. Crear Base de Datos en Hosting

1. Ir al panel de control del hosting
2. Buscar "MySQL Databases" o "PhpMyAdmin"
3. Crear una nueva base de datos
4. Abrir phpMyAdmin
5. Ejecutar el contenido de `sql/database.sql`

#### 5. Subir Archivos

**Opción A: FileZilla (Recomendado)**
1. Descargar FileZilla Client
2. Conectar usando credenciales FTP del hosting
3. Subir todos los archivos a `htdocs/` o `public_html/`

**Opción B: File Manager del Hosting**
1. Ir al File Manager
2. Subir archivos a `htdocs/` o `public_html/`
3. Descomprimir si subiste un .zip

#### 6. Verificar Funcionamiento

```
http://jcsacon.free.nf/
```

Probar todas las páginas y el formulario de contacto.

---

## 🧪 Pruebas de Validación

### Mensajes de Confirmación
- ✅ **Éxito:** "¡Mensaje enviado correctamente! Te contactaré pronto."
- ❌ **Error:** Lista de errores específicos
- ⏳ **Cargando:** "Enviando mensaje, por favor espera..."

---

## 📊 Base de Datos

### Tabla: `contactos`

| Campo       | Tipo         | Descripción                    |
|-------------|--------------|--------------------------------|
| id          | INT(11)      | ID autoincremental (PK)        |
| nombre      | VARCHAR(100) | Nombre del remitente           |
| email       | VARCHAR(100) | Email del remitente            |
| mensaje     | TEXT         | Contenido del mensaje          |
| fecha_envio | TIMESTAMP    | Fecha y hora del envío         |
| ip_address  | VARCHAR(45)  | Dirección IP del remitente     |
| user_agent  | VARCHAR(255) | Navegador y sistema operativo  |

### Consultas Útiles

**Ver todos los mensajes:**
```sql
SELECT * FROM contactos ORDER BY fecha_envio DESC;
```

**Contar mensajes por día:**
```sql
SELECT DATE(fecha_envio) as fecha, COUNT(*) as total 
FROM contactos 
GROUP BY DATE(fecha_envio);
```

**Buscar por email:**
```sql
SELECT * FROM contactos WHERE email = 'ejemplo@correo.com';
```

---

## 👤 Autor

**Jhon Cristhian Sacon Moreira**
- 📧 Email: Contacto disponible en el sitio web
- 🔗 LinkedIn: [jhon-cristhian-sacon-moreira](https://www.linkedin.com/in/jhon-cristhian-sacon-moreira-812572167/)
- 💻 GitHub: [jcsacon](https://github.com/jcsacon)
- 🎓 Universidad Técnica Particular de Loja

---

## 📝 Licencia

Este proyecto es de código abierto y está disponible en:
https://github.com/jcsacon/5TO-DW-APB1-30

## 📝 Hosting

El proyecto se encuentra subido en el hosting:
https://jcsacon.free.nf/index.html 

---

**Última actualización:** Noviembre 2025
**Versión:** 1.0.0
**Curso:** Desarrollo Web - 5to Semestre