# Anime-ZI

Tienda en línea para la personalización y compra de camisetas temáticas de anime, desarrollada como proyecto de **Media Técnica**.

## Descripción

En la **Comuna 9 (sector Loreto)**, los residentes enfrentan dificultades para adquirir camisetas personalizadas, ya que deben desplazarse al centro u otras zonas, lo que resulta inconveniente y consume tiempo. Además, existe una demanda por opciones más accesibles y una mayor variedad de diseños, lo que limita la expresión personal de los jóvenes.

**Anime-ZI** busca cubrir esta necesidad local: una plataforma en línea que permite personalizar y comprar camisetas temáticas de anime sin salir de la comunidad, facilitando una compra segura y accesible desde casa.

## Funcionalidades

- **Personalización de productos:** elección de colores, agregar imágenes y texto a las camisetas.
- **Carrito de compras:** gestión de productos, aplicación de descuentos y finalización de la compra.
- **Entrega a domicilio:** logística pensada para entregas en la Comuna 9.
- **Catálogo y galería de productos:** visualización de camisetas disponibles.
- **Registro e inicio de sesión** de usuarios.
- **Panel/listas administrativas** (gestión de clientes y productos).

## Tecnologías utilizadas

- **Frontend:** HTML, CSS, JavaScript.
- **Backend:** PHP, MySQL (XAMPP) para la gestión de datos.
- **Otras herramientas:** Bootstrap, Font Awesome y la librería Swiper (galería).

## Requisitos

- [XAMPP](https://www.apachefriends.org/) (Apache + PHP + MySQL/MariaDB) o un entorno equivalente con PHP 8+ y MySQL.
- Navegador web.

## Instalación y ejecución

1. **Clonar o descargar** este repositorio.
2. **Base de datos**
   - Inicia MySQL.
   - Importa el script `bd/init_animezi.sql` (crea la base de datos `animezi` y sus tablas con datos de ejemplo).

   Ejemplo (PowerShell, ajustando la ruta de `mysql.exe`):
   ```powershell
   Get-Content ".\bd\init_animezi.sql" -Raw | & "C:\xampp\mysql\bin\mysql.exe" -u root -p
   ```
3. **Configurar la conexión**
   - Copia `php/conex.example.php` como `php/conex.php`.
   - Edita `php/conex.php` con tus credenciales de MySQL (`host`, usuario, contraseña, base de datos).
4. **Levantar el proyecto**
   - Opción A (XAMPP): coloca la carpeta del proyecto en `htdocs` y abre `http://localhost/animezi/`.
   - Opción B (servidor embebido de PHP):
     ```powershell
     php -S localhost:8000 -t .
     ```
     Luego abre `http://localhost:8000/index.php`.

## Estructura del proyecto

- `index.php` — página principal.
- `paginas_php/` — páginas de productos, galería, perfil, contacto, etc.
- `carrito/` y `carrito_galeria/` — carrito y flujo de compra.
- `php/` — conexión a BD y lógica de backend (login/registro, pedidos, etc.).
- `CRUD/` — operaciones de administración.
- `bd/` — scripts SQL (`animezi.sql`, `init_animezi.sql`).
- `css/`, `js/`, `img/` — recursos estáticos.

## Nota

Proyecto académico realizado como trabajo de Media Técnica.
