# 🛒 Tienda Online en PHP

Una tienda online completa desarrollada en PHP con MySQL, que incluye todas las funcionalidades esenciales para un e-commerce moderno.

## ✨ Características

- 🏠 **Página de inicio** con productos destacados
- 🛍️ **Catálogo de productos** con búsqueda y filtros
- 🛒 **Carrito de compras** funcional
- 💳 **Proceso de checkout** completo
- 👤 **Sistema de usuarios** y autenticación
- 📱 **Diseño responsive** para móviles y tablets
- 🔒 **Seguridad** con tokens CSRF y validaciones
- 📊 **Panel de administración** (básico)
- 🎨 **Interfaz moderna** con CSS3 y JavaScript

## 🚀 Instalación

### Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache/Nginx con mod_rewrite habilitado
- Extensiones PHP: PDO, PDO_MySQL, mbstring, json

### Pasos de Instalación

1. **Clonar o descargar el proyecto**
   ```bash
   git clone [URL_DEL_REPOSITORIO]
   cd tienda-online-php
   ```

2. **Configurar la base de datos**
   - Crear una base de datos MySQL llamada `tienda_online`
   - Importar el archivo `database/schema.sql`
   ```sql
   mysql -u root -p tienda_online < database/schema.sql
   ```

3. **Configurar la conexión a la base de datos**
   - Editar el archivo `config/database.php`
   - Actualizar las credenciales de la base de datos:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'tienda_online');
   define('DB_USER', 'tu_usuario');
   define('DB_PASS', 'tu_contraseña');
   ```

4. **Configurar la URL del sitio**
   - En `config/database.php`, actualizar:
   ```php
   define('SITE_URL', 'http://localhost/tu-proyecto');
   ```

5. **Configurar permisos de archivos**
   ```bash
   chmod 755 assets/images/
   chmod 644 config/database.php
   ```

6. **Subir imágenes de productos**
   - Colocar las imágenes de productos en `assets/images/`
   - Usar los nombres de archivo especificados en la base de datos

## 📁 Estructura del Proyecto

```
tienda-online-php/
├── assets/
│   ├── css/
│   │   └── style.css          # Estilos principales
│   ├── js/
│   │   └── main.js           # JavaScript principal
│   └── images/               # Imágenes de productos
├── config/
│   └── database.php          # Configuración de BD
├── database/
│   └── schema.sql            # Estructura de la BD
├── includes/
│   ├── functions.php         # Funciones auxiliares
│   ├── header.php           # Cabecera común
│   └── footer.php           # Pie de página común
├── pages/                   # Páginas adicionales
├── admin/                   # Panel de administración
├── index.php               # Página principal
├── products.php            # Catálogo de productos
├── cart.php               # Carrito de compras
├── checkout.php           # Proceso de pago
├── add-to-cart.php        # Agregar al carrito
├── .htaccess             # Configuración Apache
└── README.md            # Este archivo
```

## 🎯 Funcionalidades Principales

### Para Clientes
- **Navegación de productos**: Ver catálogo completo con paginación
- **Búsqueda**: Buscar productos por nombre o descripción
- **Filtros**: Filtrar por categorías
- **Carrito**: Agregar, modificar y eliminar productos
- **Checkout**: Proceso de compra con formulario de envío
- **Responsive**: Funciona en dispositivos móviles

### Para Administradores
- **Gestión de productos**: CRUD completo de productos
- **Gestión de pedidos**: Ver y actualizar estado de pedidos
- **Gestión de usuarios**: Administrar cuentas de usuarios
- **Configuración**: Ajustar configuraciones del sitio

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Base de datos**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript ES6
- **Librerías**: Font Awesome (iconos)
- **Patrones**: MVC básico, PDO para BD

## 🔧 Configuración Avanzada

### Variables de Entorno
Para mayor seguridad, puedes crear un archivo `.env`:

```env
DB_HOST=localhost
DB_NAME=tienda_online
DB_USER=tu_usuario
DB_PASS=tu_contraseña
SITE_URL=http://localhost/tu-proyecto
ADMIN_EMAIL=admin@tudominio.com
```

### Configuración de Email
Para notificaciones por email, configurar SMTP en `config/email.php`:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu_email@gmail.com');
define('SMTP_PASS', 'tu_contraseña_app');
```

### Configuración de Pagos
Integrar pasarelas de pago como PayPal, Stripe, etc. en `includes/payment.php`.

## 🚀 Despliegue en Producción

1. **Configurar servidor web** (Apache/Nginx)
2. **Configurar SSL** para HTTPS
3. **Optimizar base de datos** con índices
4. **Configurar caché** (Redis/Memcached)
5. **Configurar backup** automático de BD
6. **Monitoreo** de errores y rendimiento

## 🔒 Seguridad

- ✅ Tokens CSRF en formularios
- ✅ Validación de entrada de datos
- ✅ Sanitización de output
- ✅ Protección contra SQL injection (PDO)
- ✅ Headers de seguridad HTTP
- ✅ Protección de archivos sensibles

## 📈 Mejoras Futuras

- [ ] Sistema de autenticación completo
- [ ] Panel de administración avanzado
- [ ] Integración con pasarelas de pago
- [ ] Sistema de reseñas y calificaciones
- [ ] Wishlist de productos
- [ ] Cupones de descuento
- [ ] Notificaciones por email
- [ ] API REST para móviles
- [ ] Cache de productos
- [ ] Optimización de imágenes

## 🤝 Contribuir

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📝 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 📞 Soporte

Si tienes preguntas o necesitas ayuda:

- 📧 Email: admin@mitienda.com
- 🐛 Issues: [GitHub Issues](https://github.com/tu-usuario/tienda-online-php/issues)
- 📖 Documentación: [Wiki del proyecto](https://github.com/tu-usuario/tienda-online-php/wiki)

## 🙏 Agradecimientos

- Font Awesome por los iconos
- Comunidad PHP por las mejores prácticas
- Todos los contribuidores del proyecto

---

**¡Gracias por usar nuestra tienda online! 🛒✨**
