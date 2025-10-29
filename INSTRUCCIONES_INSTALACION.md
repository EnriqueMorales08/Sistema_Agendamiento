# 📅 Sistema de Agendamiento - Instrucciones de Instalación

## 🚀 Requisitos Previos

Antes de comenzar, asegúrate de tener instalado:

- **PHP 8.1 o superior** ([Descargar PHP](https://www.php.net/downloads))
- **Composer** ([Descargar Composer](https://getcomposer.org/download/))
- **MySQL 8.0 o superior** ([Descargar MySQL](https://dev.mysql.com/downloads/))
- **Node.js 16+ y NPM** ([Descargar Node.js](https://nodejs.org/))

## 📦 Pasos de Instalación

### 1. Instalar Dependencias de PHP

Abre PowerShell o CMD en la carpeta del proyecto y ejecuta:

```bash
composer install
```

### 2. Configurar Variables de Entorno

Copia el archivo de ejemplo y configúralo:

```bash
copy .env.example .env
```

Edita el archivo `.env` y configura tu base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistema_agendamiento
DB_USERNAME=root
DB_PASSWORD=tu_contraseña_mysql
```

### 3. Generar Clave de Aplicación

```bash
php artisan key:generate
```

### 4. Crear Base de Datos

Abre MySQL y crea la base de datos:

```sql
CREATE DATABASE sistema_agendamiento CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

O usa phpMyAdmin, MySQL Workbench, o cualquier cliente MySQL de tu preferencia.

### 5. Ejecutar Migraciones

Crea las tablas en la base de datos:

```bash
php artisan migrate
```

### 6. Instalar Dependencias de Frontend

```bash
npm install
```

### 7. Compilar Assets (CSS/JS)

Para desarrollo (con hot reload):

```bash
npm run dev
```

O para producción:

```bash
npm run build
```

### 8. Iniciar el Servidor

En una nueva terminal, ejecuta:

```bash
php artisan serve
```

La aplicación estará disponible en: **http://localhost:8000**

## 🎨 Características del Sistema

### ✅ Calendario Semanal Interactivo
- Vista de calendario con 7 días de la semana
- Franjas horarias de 8:00 AM a 8:00 PM
- Navegación entre semanas
- Indicador visual del día actual

### ✅ Gestión de Citas
- **Crear** nuevas citas haciendo clic en cualquier celda del calendario
- **Ver** detalles de citas existentes
- **Editar** información de citas
- **Eliminar** citas
- Validación de disponibilidad horaria

### ✅ Información de Citas
- Nombre del cliente
- Email y teléfono de contacto
- Tipo de servicio
- Fecha y horario (inicio/fin)
- Estado (Pendiente, Confirmada, Completada, Cancelada)
- Notas adicionales
- Código de color personalizable

### ✅ Dashboard con Estadísticas
- Citas del día actual
- Total de citas de la semana
- Citas confirmadas
- Citas pendientes

## 🎯 Uso del Sistema

### Crear una Nueva Cita

1. Haz clic en el botón **"Nueva Cita"** o directamente en una celda del calendario
2. Completa el formulario con la información del cliente
3. Selecciona el tipo de servicio
4. Elige fecha, hora de inicio y hora de fin
5. Opcionalmente, selecciona un color y agrega notas
6. Haz clic en **"Crear Cita"**

### Navegar por el Calendario

- Usa las flechas **← →** para moverte entre semanas
- Haz clic en **"Hoy"** para volver a la semana actual
- Las citas aparecen en las celdas correspondientes con su información

### Estados de Citas

- 🟡 **Pendiente**: Cita creada pero no confirmada
- 🟢 **Confirmada**: Cliente confirmó asistencia
- 🔵 **Completada**: Cita realizada exitosamente
- 🔴 **Cancelada**: Cita cancelada

## 🛠️ Comandos Útiles

### Limpiar caché de Laravel
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Ver rutas disponibles
```bash
php artisan route:list
```

### Crear datos de prueba (opcional)
Puedes crear un seeder para datos de ejemplo:
```bash
php artisan make:seeder AppointmentSeeder
php artisan db:seed --class=AppointmentSeeder
```

## 🎨 Personalización

### Colores del Sistema
Los colores se pueden personalizar en `tailwind.config.js`

### Horarios de Trabajo
Para cambiar las horas de trabajo (actualmente 8:00-20:00), edita el archivo:
`app/Http/Controllers/DashboardController.php` en la línea donde se generan los `$timeSlots`

### Tipos de Servicios
Edita la vista `resources/views/dashboard/calendar.blade.php` en la sección del formulario para agregar más tipos de servicios

## 🐛 Solución de Problemas

### Error: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Error de conexión a MySQL
- Verifica que MySQL esté corriendo
- Confirma las credenciales en el archivo `.env`
- Asegúrate de que la base de datos existe

### Error: "Class 'Carbon\Carbon' not found"
```bash
composer require nesbot/carbon
```

### Problemas con Vite/Assets
```bash
npm install
npm run build
```

## 📞 Soporte

Si encuentras algún problema, verifica:
1. Que todos los servicios (MySQL, PHP) estén corriendo
2. Que las migraciones se hayan ejecutado correctamente
3. Que los assets estén compilados (`npm run dev` o `npm run build`)

## 🎉 ¡Listo!

Tu sistema de agendamiento está configurado y listo para usar. Accede a **http://localhost:8000** y comienza a gestionar tus citas.
