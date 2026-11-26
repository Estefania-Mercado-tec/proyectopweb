# 💅 Mely Nails

## 1. Descripción del proyecto

Mely Nails es un sitio web desarrollado para un emprendimiento dedicado a los servicios de manicura y diseño de uñas.

El objetivo es dar a conocer el emprendimiento, mostrar los servicios disponibles, presentar trabajos realizados, informar sobre precios y promociones y facilitar el contacto con las personas interesadas en solicitar un turno.

El proyecto comenzó con HTML, CSS y JavaScript, y posteriormente evolucionó hacia PHP y MySQL, incorporando modularización, renderizado del lado del servidor (SSR), procesamiento de formularios, persistencia de datos, operaciones CRUD, autenticación de usuarios y comunicación asincrónica mediante APIs.

Se trata de un proyecto académico progresivo desarrollado en el marco de la materia Programación Web.

## 2. Tecnologías utilizadas

- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- PHP 8.x
- MySQL
- phpMyAdmin
- PDO (PHP Data Objects)
- XAMPP
- Fetch API
- JSON
- Git y GitHub
- Figma

## 3. Estructura del proyecto

El proyecto se organiza en diferentes carpetas y archivos para facilitar su mantenimiento y reutilización.

### Páginas principales

- `index.php`: página principal.
- `servicios.php`: información sobre los servicios.
- `manicura.php`: servicio de manicura clásica.
- `semipermanente.php`: servicio de esmaltado semipermanente.
- `unas-esculpidas.php`: servicio de uñas esculpidas.
- `galeria.php`: galería de trabajos.
- `precios.php`: información sobre precios.
- `promociones.php`: promociones disponibles.
- `sobre-nosotros.php`: información del emprendimiento.
- `opiniones.php`: opiniones de clientes.
- `preguntas-frecuentes.php`: preguntas frecuentes.
- `contacto.php`: formulario de contacto.
- `confirmacion.php`: mensaje de confirmación.

### Carpetas y archivos principales

- `includes/`: componentes compartidos del sitio.
  - `header.php`: encabezado y metadatos.
  - `nav.php`: menú de navegación.
  - `footer.php`: pie de página y archivos JavaScript.
- `config/`: configuración y conexión con la base de datos.
  - `conexion.php`: conexión PDO con MySQL.
- `admin/`: módulo de administración de servicios.
  - `index.php`: listado y búsqueda de servicios.
  - `crear.php`: creación de servicios.
  - `editar.php`: modificación de servicios.
  - `eliminar.php`: eliminación de servicios.
- `clase5/`: archivos correspondientes al procesamiento de formularios y seguridad web.
  - `contacto.php`
  - `procesar-contacto.php`
  - `busqueda.php`
- `Api/`: endpoints independientes para la comunicación asincrónica.
  - `buscar_servicios.php`: consulta y devuelve servicios en formato JSON.
- `css/`: hojas de estilo del proyecto.
- `js/`: archivos JavaScript.
  - `main.js`: funcionalidades generales.
  - `busqueda.js`: búsqueda asincrónica mediante Fetch API.
- `img/`: imágenes utilizadas en el sitio.
- `capturas/`: evidencias del desarrollo y funcionamiento.
- `.env`: variables de configuración locales.
- `.env.example`: plantilla de configuración.
- `.gitignore`: archivos y carpetas excluidos del control de versiones.
- `README.md`: documentación general del proyecto.

## 4. Diseño y prototipado en Figma

El diseño del sitio se realizó utilizando Figma, herramienta empleada para elaborar los wireframes y organizar visualmente las diferentes secciones de la aplicación.

El prototipo sirvió como referencia para desarrollar la estructura y la interfaz del sitio web.

Enlace al diseño:

[Ver diseño y wireframes en Figma] https://www.figma.com/design/RLMpepukivLeEbV8fChFHw/Untitled?node-id=0-1&t=xNig0ocHGfmBP7Ou-1

## 5. Modularización (SSI)

Se implementó la modularización mediante archivos PHP compartidos utilizando `require_once`.

Los componentes comunes del sitio se separaron en tres archivos:

- `header.php`
- `nav.php`
- `footer.php`

Esto permite reutilizar el código en todas las páginas, evitar repeticiones y facilitar el mantenimiento y las futuras actualizaciones.

## 6. Renderizado del lado del servidor (SSR)

Se incorporaron variables PHP para generar títulos y descripciones dinámicas en cada página.

También se implementó la identificación automática de la página actual para mostrar el elemento activo en el menú de navegación.

De esta manera, el contenido compartido se procesa desde el servidor y se adapta a cada sección del sitio.

## 7. Variables de entorno y configuración

Se implementó un sistema de configuración para centralizar los datos generales de la aplicación.

Las variables utilizadas son:

- `APP_NAME`: nombre del emprendimiento.
- `SUPPORT_EMAIL`: correo electrónico de contacto.
- `APP_ENV`: entorno de ejecución.

Se incorporaron los archivos `.env`, `.env.example` y la configuración PHP correspondiente.

El archivo `.env` se encuentra excluido del repositorio mediante `.gitignore` para evitar publicar información de configuración local.

## 8. Trabajo Práctico N.º 5 – Procesamiento de formularios y seguridad web

En esta etapa se incorporó el procesamiento de formularios mediante PHP, utilizando los métodos POST y GET.

### 8.1. Formulario POST – Contacto

Se desarrolló un formulario de contacto que permite ingresar nombre, correo electrónico y mensaje.

El procesamiento se realiza en `procesar-contacto.php`.

Características:

- Recepción de datos mediante POST.
- Limpieza de entradas con `trim()`.
- Validación de campos obligatorios.
- Validación del formato del correo electrónico mediante `filter_var()`.
- Sanitización de las salidas con `htmlspecialchars()`.
- Mensajes de éxito y error.
- Conservación de los datos ingresados cuando existen errores.

### 8.2. Formulario GET – Búsqueda de servicios

Se desarrolló un buscador de servicios utilizando el método GET.

Características:

- Recepción del término de búsqueda mediante `$_GET`.
- Limpieza de entradas con `trim()`.
- Búsqueda inicial de coincidencias mediante `stripos()`.
- Posterior integración con MySQL mediante PDO y consultas preparadas.
- Visualización de resultados encontrados.
- Mensaje cuando no existen coincidencias.
- Protección de las salidas mediante `htmlspecialchars()`.

### 8.3. Buscador público integrado en la navegación

Se incorporó un campo de búsqueda en la barra de navegación principal para facilitar a los visitantes la búsqueda de servicios disponibles.

El buscador utiliza el método GET y envía el término ingresado a `clase5/busqueda.php`, donde se procesan los datos y se muestran los resultados correspondientes.

Posteriormente, esta funcionalidad fue mejorada mediante Fetch API para actualizar los resultados sin recargar la página.

### 8.4. Buscador del panel administrativo

Se incorporó un buscador en el módulo de administración de servicios.

Permite realizar búsquedas por nombre, descripción y categoría, consultando los registros almacenados en MySQL mediante PDO y consultas preparadas.

También se agregó la opción de limpiar la búsqueda y volver a visualizar todos los servicios.

### 8.5. Seguridad web – Protección XSS

Se utilizó `htmlspecialchars()` para evitar que el contenido ingresado por el usuario sea interpretado como código HTML o JavaScript ejecutable.

Se realizaron pruebas con código JavaScript en el formulario de contacto, verificando que no se ejecutara.

### 8.6. Estructura de la Clase 5

```text
clase5/
├── contacto.php
├── procesar-contacto.php
├── busqueda.php
└── capturas/
```

## 9. Trabajo Práctico N.º 6 – Diseño y creación de la base de datos

En esta etapa se trabajó con el diseño de la base de datos relacional del proyecto Mely Nails utilizando MySQL y phpMyAdmin.

Se incorporaron las estructuras necesarias para gestionar la información de los usuarios, roles, categorías y servicios.

Entre las entidades utilizadas se encuentran:

- Usuarios.
- Roles.
- Categorías.
- Servicios.

Se establecieron las relaciones necesarias para vincular los registros y organizar la información del emprendimiento.

La base de datos constituye el soporte para las funcionalidades dinámicas y administrativas del sitio.

## 10. Trabajo Práctico N.º 7 – Persistencia y conexión PHP-MySQL

Se implementó la conexión entre PHP y MySQL utilizando PDO (PHP Data Objects).

Se desarrolló un módulo CRUD integrado al sitio web para administrar los servicios de Mely Nails.

### Operaciones implementadas

**Create (Crear)**

Permite agregar nuevos servicios mediante un formulario que solicita nombre, descripción, categoría y precio.

**Read (Leer)**

Permite visualizar los servicios registrados en la base de datos mediante una tabla administrativa.

**Update (Actualizar)**

Permite modificar los datos de un servicio existente, incluyendo su categoría y precio.

**Delete (Eliminar)**

Permite eliminar servicios registrados en el sistema.

### Seguridad implementada

- Conexión a MySQL mediante PDO.
- Consultas preparadas (Prepared Statements).
- Validación de datos recibidos.
- Uso de `htmlspecialchars()` para proteger las salidas HTML.
- Manejo de errores de conexión mediante excepciones.

El módulo administrativo permite gestionar los servicios desde la interfaz del sitio y reflejar los cambios directamente en la base de datos.

## 11. Trabajo Práctico N.º 8 – Manejo de estado, sesiones y autenticación

Se desarrolló un sistema de registro, inicio y cierre de sesión conectado a MySQL.

El objetivo fue incorporar autenticación de usuarios y protección de las diferentes secciones del sistema mediante roles.

### 11.1. Registro de usuarios

Se implementó un formulario de registro que permite incorporar nuevos usuarios al sistema.

Características:

- Validación de los datos ingresados.
- Verificación de correo electrónico existente.
- Consultas preparadas mediante PDO.
- Cifrado de contraseñas utilizando `password_hash()` con `PASSWORD_BCRYPT`.

### 11.2. Inicio de sesión (Login)

Se implementó un sistema de autenticación mediante correo electrónico y contraseña.

Se utiliza `password_verify()` para comprobar las credenciales ingresadas con el hash almacenado en la base de datos.

Cuando el acceso es correcto:

- Se inicia la sesión mediante `session_start()`.
- Se regenera el identificador de sesión mediante `session_regenerate_id(true)`.
- Se almacenan los datos del usuario en `$_SESSION`.
- Se redirige al panel correspondiente.

### 11.3. Manejo de roles

Se incorporaron dos roles para controlar los permisos de acceso:

- **Administrador:** puede acceder al panel administrativo y gestionar los servicios.
- **Cliente:** puede acceder a su panel de usuario, pero no tiene permisos para ingresar al área administrativa.

### 11.4. Protección de rutas

Se incorporó un mecanismo de protección mediante `auth_guard.php`.

Este archivo permite comprobar si existe una sesión iniciada y controlar los permisos según el rol del usuario.

Se protegieron las vistas del sistema para impedir el acceso de usuarios no autenticados o sin autorización.

### 11.5. Cierre de sesión (Logout)

Se implementó el cierre de sesión mediante `logout.php`.

Se realizan las siguientes operaciones:

- Limpieza de las variables de sesión mediante `session_unset()`.
- Eliminación de la cookie de sesión.
- Destrucción de la sesión mediante `session_destroy()`.
- Redirección al inicio o al formulario de acceso.

### 11.6. Pruebas realizadas

Se realizaron pruebas funcionales con los dos roles:

- Registro de nuevos usuarios.
- Inicio de sesión como Cliente.
- Restricción del acceso al panel administrativo para Clientes.
- Inicio de sesión como Administrador.
- Acceso autorizado al panel de administración.
- Acceso al módulo de administración de servicios.
- Cierre de sesión.
- Bloqueo del acceso a las páginas protegidas cuando no existe una sesión activa.

Las pruebas permitieron comprobar el funcionamiento de la autenticación y el control de acceso por roles.

## 12. Trabajo Práctico N.º 9 – Comunicación asincrónica y APIs (AJAX y JSON)

**Estado: implementado y probado.**

En esta etapa se incorporó comunicación asincrónica entre el navegador y el servidor utilizando Fetch API y JSON, integrando la funcionalidad de búsqueda de servicios de Mely Nails con la base de datos MySQL.

### 12.1. Endpoint independiente en PHP

Se creó el archivo `Api/buscar_servicios.php`, encargado de recibir las solicitudes de búsqueda y consultar los servicios almacenados en MySQL.

Características:

- Configuración de respuestas con `Content-Type: application/json; charset=utf-8`.
- Recepción de solicitudes mediante el método GET.
- Validación del método HTTP permitido.
- Conexión a MySQL mediante PDO.
- Consultas preparadas (Prepared Statements).
- Búsqueda por nombre y descripción del servicio.
- Devolución de resultados en formato JSON.
- Manejo de errores mediante códigos HTTP 405 y 500.

### 12.2. Consumo de la API mediante Fetch API

Se creó el archivo `js/busqueda.js` para consumir el endpoint desde JavaScript.

Se implementaron:

- Uso de Fetch API para realizar solicitudes asincrónicas.
- Uso de `async/await` para gestionar las respuestas.
- Envío del término de búsqueda mediante parámetros GET.
- Verificación de respuestas HTTP.
- Manejo de errores de comunicación y consulta.
- Procesamiento de los datos recibidos en formato JSON.

### 12.3. Manipulación dinámica del DOM

Se modificó `clase5/busqueda.php` para integrar el formulario con JavaScript.

Los resultados se muestran dinámicamente dentro de la sección identificada como `resultados`, sin necesidad de recargar toda la página.

Se incorporaron mensajes para los siguientes casos:

- Búsqueda con resultados encontrados.
- Búsqueda sin coincidencias.
- Error durante la consulta.

### 12.4. Pruebas realizadas

Se verificó el funcionamiento de la API y de la búsqueda asincrónica.

- Consulta directa al endpoint y recepción de datos JSON.
- Búsqueda de servicios existentes.
- Búsqueda sin coincidencias.
- Actualización dinámica de los resultados.
- Verificación de la consola del navegador sin errores.

### 12.5. Estructura de archivos

```text
Api/
└── buscar_servicios.php

js/
└── busqueda.js

clase5/
└── busqueda.php
```

## 13. Control de versiones con Git y GitHub

Durante el desarrollo del proyecto se utilizó Git y GitHub para administrar los cambios y mantener un historial de trabajo.

Se trabajó con ramas de desarrollo y posteriormente se integraron los cambios a la rama principal `main` mediante Pull Requests y Merge.

Entre las ramas utilizadas se encuentra:

- `feature/procesaniennto-formularios-seguridad`

Se realizaron commits descriptivos para registrar los avances de los diferentes trabajos prácticos.

Repositorio público:

[Ver repositorio Mely Nails en GitHub](https://github.com/Estefania-Mercado-tec/proyectopweb)

## 14. Instalación y ejecución local

Para ejecutar el proyecto se necesita contar con XAMPP y PHP 8.x.

### Pasos para la instalación

1. Instalar XAMPP.
2. Iniciar los servicios Apache y MySQL.
3. Clonar el repositorio de GitHub o copiar el proyecto dentro de la carpeta `htdocs`.
4. Crear y configurar la base de datos MySQL desde phpMyAdmin.
5. Configurar los datos de conexión en `config/conexion.php`.
6. Preparar los archivos de configuración locales utilizando `.env.example` como referencia.
7. Abrir el navegador y acceder a:

```text
http://localhost/xampp/proyectopweb/
```

Para utilizar las funcionalidades administrativas, de autenticación y búsqueda de servicios es necesario contar con la base de datos configurada correctamente.

## 15. Capturas de pantalla y evidencias

Las siguientes capturas documentan distintas etapas del desarrollo y el funcionamiento del proyecto.

### 15.1. Sitio funcionando en XAMPP

- Sitio funcionando.

### 15.2. Modularización SSI

- Header.
- Nav.
- Footer.

### 15.3. Renderizado del lado del servidor (SSR)

- SSR.

### 15.4. Variables de entorno y configuración

- Variables de entorno.
- Configuración PHP.

### 15.5. TP5 – Procesamiento de formularios y búsquedas

- Formulario POST – Contacto.
- Envío exitoso.
- Validación de correo electrónico.
- Prueba de seguridad XSS.
- Formulario GET – Búsqueda con resultados.
- Formulario GET – Búsqueda sin resultados.
- Buscador público integrado en la navegación.
- Buscador del panel administrativo.

### 15.6. TP7 – Administración de servicios

El módulo CRUD permite listar, crear, editar y eliminar servicios desde el panel administrativo.

### 15.7. TP8 – Autenticación y sesiones

El sistema incorpora registro, inicio y cierre de sesión, paneles diferenciados por rol y protección de rutas.

### 15.8. TP9 – Comunicación asincrónica y APIs

Se documenta la implementación de Fetch API y JSON mediante las siguientes evidencias:

- Respuesta JSON del endpoint `Api/buscar_servicios.php`.
- Búsqueda de servicios con resultados.
- Búsqueda sin coincidencias.
- Resultados actualizados dinámicamente sin recargar la página.
- Consola del navegador sin errores.

## 16. Objetivo académico

Mely Nails es un proyecto integrador que permite aplicar progresivamente los conocimientos adquiridos en la materia Programación Web.

A través de sus diferentes etapas se trabaja con diseño y maquetación web, HTML semántico, CSS, Bootstrap, JavaScript, PHP, modularización, renderizado del lado del servidor, variables de configuración, procesamiento de formularios, seguridad web, bases de datos relacionales, consultas SQL, operaciones CRUD, autenticación, sesiones, comunicación asincrónica, APIs, JSON y control de versiones.

El proyecto continúa evolucionando mediante la incorporación de nuevas tecnologías y arquitecturas de desarrollo web.

## 17. Autoría

Proyecto académico individual desarrollado para el emprendimiento Mely Nails.

**Carrera:** Tecnicatura Superior en Análisis de Sistemas y Desarrollo de Software.

**Institución:** Instituto de Educación Superior N.º 6001 "Gral. Manuel Belgrano".

**Asignatura:** Programación Web.