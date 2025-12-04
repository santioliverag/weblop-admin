# Weblop Admin Panel

Panel de administración para el sistema Weblop CMS. Aplicación Symfony que consume la API de Weblop para gestionar empresas, usuarios, sucursales, novedades y propiedades.

## Requisitos

- PHP 8.3 o superior
- Composer
- Symfony CLI
- Acceso a la API de Weblop (corriendo en puerto 8002)

## Instalación

1. **Clonar el repositorio:**
```bash
git clone <repository-url>
cd weblop-admin
```

2. **Instalar dependencias:**
```bash
composer install
```

3. **Configurar variables de entorno:**
```bash
cp .env .env.local
```

Editar `.env.local` y configurar:
```env
API_BASE_URL=http://127.0.0.1:8002/api
```

4. **Iniciar el servidor:**
```bash
symfony serve --port=8003
```

El admin estará disponible en: http://127.0.0.1:8003

## Características

- **Autenticación JWT**: Login mediante API con tokens JWT
- **Gestión de Empresas**: CRUD completo de empresas
- **Gestión de Usuarios**: Administración de usuarios del sistema
- **Gestión de Sucursales**: CRUD de sucursales por empresa
- **Gestión de Novedades**: Publicación y edición de noticias
- **Gestión de Propiedades**: Administración de propiedades inmobiliarias
- **Interfaz moderna**: Bootstrap 5 con diseño responsive

## Credenciales de Prueba

- **Email**: admin@weblop.pro
- **Contraseña**: 123456
- **Rol**: ROLE_SUPER_ADMIN

## Arquitectura

Este admin es un **cliente API puro** - no tiene base de datos propia. Toda la lógica de negocio y persistencia está en la API de Weblop.

### Componentes principales:

- **ApiClient Service**: Servicio para comunicación HTTP con la API
- **Controllers**: Controladores para cada módulo (Company, User, Branch, News, Property)
- **Templates**: Vistas Twig con Bootstrap 5
- **Security**: Autenticación basada en sesiones con JWT tokens

## Desarrollo

### Limpiar caché:
```bash
php bin/console cache:clear
```

### Ver logs del servidor:
```bash
symfony server:log
```

### Detener el servidor:
```bash
symfony server:stop
```

## Notas Importantes

- El admin requiere que la API esté corriendo en `http://127.0.0.1:8002`
- No usar Doctrine - este proyecto no tiene base de datos
- Las sesiones se guardan en `var/cache/dev/sessions/`
- Los datos de usuario se extraen del JWT token después del login

## Estructura del Proyecto

```
admin/
├── config/          # Configuración de Symfony
├── public/          # Punto de entrada web
├── src/
│   ├── Controller/  # Controladores
│   └── Service/     # Servicios (ApiClient)
├── templates/       # Vistas Twig
└── var/            # Caché y logs
```

## Licencia

Propietario - Weblop
