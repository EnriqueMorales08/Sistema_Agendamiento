# 🚀 Inicio Rápido - Sistema de Agendamiento

## Comandos para Ejecutar el Proyecto

### 1️⃣ Primera vez (Instalación Completa)

Ejecuta estos comandos en orden en PowerShell o CMD:

```bash
# 1. Instalar dependencias PHP
composer install

# 2. Copiar archivo de configuración
copy .env.example .env

# 3. Generar clave de aplicación
php artisan key:generate

# 4. Crear la base de datos en MySQL
# Abre MySQL y ejecuta: CREATE DATABASE sistema_agendamiento;

# 5. Configurar .env con tus credenciales de MySQL
# Edita el archivo .env y configura:
# DB_DATABASE=sistema_agendamiento
# DB_USERNAME=root
# DB_PASSWORD=tu_contraseña

# 6. Ejecutar migraciones
php artisan migrate

# 7. (OPCIONAL) Crear datos de ejemplo
php artisan db:seed

# 8. Instalar dependencias de Node.js
npm install

# 9. Compilar assets
npm run build
```

### 2️⃣ Iniciar el Servidor (Cada vez que trabajes)

**Opción A: Desarrollo con Hot Reload**

Abre DOS terminales:

**Terminal 1 - Servidor Laravel:**
```bash
php artisan serve
```

**Terminal 2 - Vite (Hot Reload):**
```bash
npm run dev
```

**Opción B: Producción**

Solo necesitas una terminal:
```bash
# Compilar assets
npm run build

# Iniciar servidor
php artisan serve
```

### 3️⃣ Acceder al Sistema

Abre tu navegador y ve a:
```
http://localhost:8000
```

## 📋 Checklist de Verificación

Antes de iniciar, verifica que tengas:

- [ ] PHP 8.1+ instalado (`php -v`)
- [ ] Composer instalado (`composer -V`)
- [ ] MySQL corriendo
- [ ] Node.js y NPM instalados (`node -v` y `npm -v`)
- [ ] Base de datos `sistema_agendamiento` creada
- [ ] Archivo `.env` configurado

## 🎯 Comandos Útiles

### Limpiar todo y empezar de nuevo
```bash
# Eliminar todas las tablas y recrearlas
php artisan migrate:fresh

# Recrear tablas Y agregar datos de ejemplo
php artisan migrate:fresh --seed
```

### Ver las rutas disponibles
```bash
php artisan route:list
```

### Limpiar caché
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Compilar assets para producción
```bash
npm run build
```

## ❌ Solución Rápida de Errores

### Error: "No application encryption key"
```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000] [1049] Unknown database"
```bash
# Crear la base de datos en MySQL:
CREATE DATABASE sistema_agendamiento;
```

### Error: "Class 'Carbon\Carbon' not found"
```bash
composer require nesbot/carbon
```

### Error: Assets no se cargan
```bash
npm install
npm run build
```

### Puerto 8000 ocupado
```bash
# Usar otro puerto
php artisan serve --port=8080
```

## 🎉 ¡Todo Listo!

Si todo está correcto, deberías ver el calendario funcionando en `http://localhost:8000`

### Características Disponibles:
✅ Calendario semanal interactivo  
✅ Crear nuevas citas  
✅ Ver citas existentes  
✅ Editar y eliminar citas  
✅ Estadísticas en tiempo real  
✅ Navegación entre semanas  
✅ Diseño moderno y responsivo  

---

**¿Necesitas ayuda?** Revisa el archivo `INSTRUCCIONES_INSTALACION.md` para más detalles.
