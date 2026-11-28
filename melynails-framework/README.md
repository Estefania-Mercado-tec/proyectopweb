Mely Nails 💅

Descripción del proyecto

Mely Nails es un sitio web desarrollado para un emprendimiento dedicado a los servicios de manicura y diseño de uñas.

El objetivo es dar a conocer el emprendimiento, mostrar los servicios disponibles y facilitar el contacto con las personas interesadas en solicitar un turno.

El proyecto comenzó con HTML, CSS y JavaScript, y posteriormente fue migrado a PHP para incorporar modularización, reutilización de componentes y renderizado del lado del servidor (SSR).

Tecnologías utilizadas

- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- PHP 8.x
- XAMPP
- Git y GitHub
- Figma (diseño y wireframes)

Estructura del proyecto

- "index.php": página principal.
- "servicios.php": información sobre los servicios.
- "manicura.php": servicio de manicura clásica.
- "semipermanente.php": servicio de esmaltado semipermanente.
- "unas-esculpidas.php": servicio de uñas esculpidas.
- "galeria.php": galería de trabajos.
- "precios.php": información sobre precios.
- "promociones.php": promociones disponibles.
- "sobre-nosotros.php": información del emprendimiento.
- "opiniones.php": opiniones de clientes.
- "preguntas-frecuentes.php": preguntas frecuentes.
- "contacto.php": formulario de contacto.
- "confirmacion.php": mensaje de confirmación.
- "includes/": contiene los componentes compartidos del sitio.
  - "header.php": encabezado y metadatos.
  - "nav.php": menú de navegación.
  - "footer.php": pie de página y archivos JavaScript.
- "config.php": configuración de variables de entorno.
- ".env": variables de configuración locales.
- ".env.example": plantilla de configuración.
- "css/": hojas de estilo.
- "js/": archivos JavaScript.
- "img/": imágenes del sitio.

Modularización (SSI)

Se implementó la modularización mediante archivos PHP compartidos utilizando "require_once".

Los componentes comunes del sitio se separaron en tres archivos:

- "header.php"
- "nav.php"
- "footer.php"

Esto permite reutilizar el código en todas las páginas y facilita su mantenimiento y actualización.

Renderizado del lado del servidor (SSR)

Se incorporaron variables PHP para generar títulos y descripciones dinámicas en cada página.

También se implementó la identificación automática de la página actual para mostrar el elemento activo en el menú de navegación.

Variables de entorno

Se creó un sistema de configuración mediante los archivos ".env", ".env.example" y "config.php".

Las variables utilizadas son:

- "APP_NAME": nombre del emprendimiento.
- "SUPPORT_EMAIL": correo electrónico de contacto.
- "APP_ENV": entorno de ejecución.

El archivo ".env" está excluido del repositorio mediante ".gitignore" para proteger los datos de configuración personales.

Diseño en Figma

"Ver diseño y wireframes en Figma" (https://www.figma.com/design/RLMpepukivLeEbV8fChFHw/Untitled?node-id=0-1&t=6PWvYZjJNtCqQijX-1)

Instalación y ejecución local

1. Instalar XAMPP.

2. Iniciar los servicios Apache.

3. Copiar el proyecto dentro de la carpeta "htdocs".

4. Crear el archivo ".env" tomando como referencia ".env.example".

5. Configurar las variables de entorno.

6. Abrir el navegador y acceder a:
   
   "http://localhost/xampp/proyectopweb/"

Se requiere PHP 8.x para ejecutar el proyecto.

Objetivo académico

Este proyecto forma parte de los trabajos prácticos de la materia Programación Web y tiene como finalidad aplicar conocimientos de maquetación web, HTML semántico, estilos, accesibilidad, PHP, modularización, renderizado del lado del servidor, variables de entorno y control de versiones con Git y GitHub.

Autoría

Proyecto académico desarrollado para el emprendimiento Mely Nails.
## Capturas de pantalla

### 1. Sitio funcionando en XAMPP
## Capturas de pantalla

### 1. Sitio funcionando en XAMPP
![Sitio funcionando](capturas/sitio%20funcionando.jpeg)

### 2. Modularización SSI

![Header](capturas/incluides%20header.jpeg)

![Nav](capturas/incluides%20nav.jpeg)

![Footer](capturas/incluides%20footer.jpeg)

### 3. Renderizado del lado del servidor (SSR)
![SSR](capturas/SSR.jpeg)

### 4. Variables de entorno
![Variables de entorno](capturas/variables%20de%20entorno.jpeg)

![Configuración PHP](capturas/configuracion%20php.jpeg)

---

# Clase 5 – Procesamiento de Formularios y Seguridad Web

## Descripción

En esta etapa se incorporó el procesamiento de formularios mediante PHP, utilizando los métodos POST y GET. También se implementaron validaciones del lado del servidor y medidas de seguridad para prevenir ataques Cross-Site Scripting (XSS).

## Formularios implementados

### 1. Formulario POST – Contacto

Se desarrolló un formulario de contacto que permite ingresar nombre, correo electrónico y mensaje.

El procesamiento se realiza en `procesar-contacto.php`.

Características:
- Recepción de datos mediante POST.
- Limpieza de entradas con `trim()`.
- Validación de campos obligatorios.
- Validación del formato del correo electrónico mediante `filter_var()`.
- Sanitización de la salida con `htmlspecialchars()`.
- Mensajes de éxito y error.
- Conservación de los datos ingresados cuando existen errores.

### 2. Formulario GET – Búsqueda de servicios

Se desarrolló un buscador de servicios utilizando el método GET.

Características:
- Recepción del término de búsqueda mediante `$_GET`.
- Limpieza de entradas con `trim()`.
- Búsqueda de coincidencias mediante `stripos()`.
- Visualización de resultados encontrados.
- Mensaje cuando no existen coincidencias.
- Protección de la salida mediante `htmlspecialchars()`.

## Seguridad Web – Protección XSS

Se utilizó `htmlspecialchars()` para evitar que el contenido ingresado por el usuario sea interpretado como código HTML o JavaScript ejecutable.

Se realizaron pruebas con código JavaScript en el formulario de contacto, verificando que no se ejecutara.

## Estructura de la Clase 5

```text
clase5/
├── contacto.php
├── procesar-contacto.php
├── busqueda.php
└── capturas/
```

## Capturas de pantalla

Las siguientes imágenes muestran las pruebas realizadas:

## Capturas de pantalla

### 1. Formulario POST – Contacto
![Formulario de contacto](clase5/capturas/formulariosecontacto.jpeg)

### 2. Envío exitoso
![Envío exitoso](clase5/capturas/envioexitoso.jpeg)

### 3. Validación de correo electrónico
![Correo inválido](clase5/capturas/correo%20inv%C3%A1lido.jpeg)

### 4. Prueba de seguridad XSS
![Prueba XSS](clase5/capturas/prueba%20XSS.jpeg)

### 5. Formulario GET – Búsqueda con resultados
![Búsqueda GET con resultado](clase5/capturas/getverde.jpeg)

### 6. Formulario GET – Búsqueda sin resultados
![Búsqueda GET sin resultados](clase5/capturas/getmensajeamarillo.jpeg)

---

# Trabajo Práctico N.º 6 – Diseño y normalización de base de datos

## Descripción

En esta etapa se trabajó en el diseño y la organización de la base de datos relacional del proyecto Mely Nails, utilizando MySQL.

Se definieron las entidades necesarias para representar la información del emprendimiento y se establecieron sus relaciones para evitar la duplicación de datos y mejorar la organización de la información.

## Base de datos

Se trabajó con la base de datos `mely_nails`, compuesta por seis tablas principales:

- `roles`: almacena los roles de los usuarios.
- `usuarios`: contiene la información de los usuarios registrados.
- `categorias`: almacena las categorías de los servicios.
- `servicios`: contiene los servicios ofrecidos por Mely Nails.
- `estados_turno`: almacena los estados posibles de los turnos.
- `turnos`: registra los turnos solicitados.

## Normalización

Se realizó el proceso de normalización de la base de datos para organizar la información y establecer relaciones entre las distintas tablas.

Se definieron claves primarias y claves foráneas para mantener la integridad referencial.

## Consultas SQL

Se desarrollaron y probaron consultas para trabajar con la información de la base de datos:

- `INSERT`: insertar registros.
- `SELECT`: consultar información.
- `WHERE`: filtrar registros.
- `ORDER BY`: ordenar resultados.
- `INNER JOIN`: relacionar información de distintas tablas.
- `UPDATE`: modificar registros.
- `DELETE`: eliminar registros.

## Archivos del TP6

```text
tp6/
├── NORMALIZACION.md
├── schema.sql
└── consultas.sql
```

---

# Trabajo Práctico N.º 7 – Conexión PHP-MySQL y operaciones CRUD

## Descripción

En esta etapa se implementó la conexión entre PHP y MySQL utilizando PDO (PHP Data Objects).

El objetivo fue incorporar operaciones CRUD al proyecto Mely Nails para administrar los servicios almacenados en la base de datos.

CRUD representa las cuatro operaciones principales de gestión de datos:

- **Create:** crear registros.
- **Read:** consultar registros.
- **Update:** actualizar registros.
- **Delete:** eliminar registros.

## Conexión a la base de datos

Se creó el archivo `config/conexion.php`, encargado de establecer la conexión con la base de datos `mely_nails` mediante PDO.

Se configuraron las opciones de conexión para utilizar excepciones ante errores, resultados asociativos y consultas preparadas.

## Operaciones implementadas

### 1. Crear servicios (Create)

Permite registrar nuevos servicios ingresando sus datos, como nombre, descripción, categoría y precio.

### 2. Listar servicios (Read)

Permite consultar los servicios registrados y visualizar su información.

### 3. Editar servicios (Update)

Permite modificar los datos de un servicio existente.

### 4. Eliminar servicios (Delete)

Permite eliminar un servicio de la base de datos.

## Seguridad y buenas prácticas

- Conexión a MySQL mediante PDO.
- Uso de Prepared Statements para las consultas SQL.
- Manejo de errores mediante `try-catch` y `PDOException`.
- Protección de la información mostrada mediante `htmlspecialchars()`.
- Validación de los datos ingresados.

## Archivos principales

```text
config/
└── conexion.php

admin/
├── index.php
├── crear.php
├── editar.php
└── eliminar.php
```

---

# Trabajo Práctico N.º 8 – Manejo de sesiones y autenticación de usuarios

## Descripción

Se incorporó un sistema de autenticación para permitir el registro, inicio y cierre de sesión de los usuarios de Mely Nails.

El objetivo fue implementar el manejo de estado mediante sesiones PHP y controlar el acceso a las distintas secciones del sistema.

## Funcionalidades implementadas

### 1. Registro de usuarios

Se desarrolló un formulario de registro para incorporar nuevos usuarios al sistema.

Se utilizaron mecanismos de protección para almacenar las contraseñas de forma segura.

### 2. Inicio de sesión (Login)

Se implementó un formulario de acceso mediante correo electrónico y contraseña.

Se incorporó la verificación de credenciales y el inicio de sesión utilizando sesiones PHP.

### 3. Manejo de sesiones

Se utilizó `session_start()` para iniciar y administrar las sesiones de los usuarios.

También se incorporó `session_regenerate_id(true)` para renovar el identificador de sesión después de la autenticación.

### 4. Control de acceso

Se incorporó la diferenciación de usuarios según sus permisos:

- **Administrador:** acceso al panel administrativo.
- **Cliente:** acceso a las funcionalidades correspondientes a su cuenta.

### 5. Cierre de sesión (Logout)

Se implementó el cierre de sesión para finalizar el acceso del usuario y destruir la sesión activa.

## Archivos principales

```text
registro.php
login.php
logout.php
dashboard.php
admin_panel.php
```

---

# Trabajo Práctico N.º 9 – Comunicación asincrónica, Fetch API y JSON

## Descripción

En esta etapa se incorporó la comunicación asincrónica entre el navegador y el servidor utilizando Fetch API y JSON.

El objetivo fue desarrollar un buscador de servicios que permita consultar información de la base de datos sin necesidad de recargar toda la página.

## API desarrollada en PHP

Se creó un endpoint independiente:

`Api/buscar_servicios.php`

Este archivo recibe solicitudes HTTP mediante el método GET, consulta la base de datos y devuelve los resultados en formato JSON.

### Características

- Recepción del término de búsqueda.
- Consulta de servicios por nombre o descripción.
- Conexión a MySQL mediante PDO.
- Uso de consultas preparadas (Prepared Statements).
- Respuestas estructuradas en formato JSON.
- Manejo de códigos de estado HTTP.
- Control de métodos no permitidos mediante el código 405.
- Manejo de errores internos mediante el código 500.

## Consumo de la API mediante Fetch API

Se desarrolló el archivo:

`js/busqueda.js`

Se utilizó Fetch API junto con `async/await` para realizar solicitudes al servidor y procesar las respuestas.

### Características

- Envío de solicitudes GET.
- Recepción y procesamiento de datos JSON.
- Manejo de respuestas HTTP.
- Visualización dinámica de resultados.
- Mensaje cuando no se encuentran coincidencias.
- Manejo de errores de conexión y del servidor.
- Actualización del contenido sin recargar la página.

Para mostrar los resultados se utilizó `textContent`, evitando interpretar los datos recibidos como código HTML.

## Interfaz de búsqueda

Se utilizó la página:

`clase5/busqueda.php`

Desde esta interfaz se puede ingresar un término de búsqueda y visualizar dinámicamente los servicios encontrados.

## Estructura de archivos

```text
Api/
└── buscar_servicios.php

js/
└── busqueda.js

clase5/
└── busqueda.php
```

## Tecnologías utilizadas

- PHP.
- MySQL.
- PDO.
- JavaScript.
- Fetch API.
- Async/await.
- JSON.
- HTTP.

---

# Trabajo Práctico N.º 10 – Refactorización MVC e implementación con Framework

## Descripción

En esta etapa se realizó una refactorización del proyecto aplicando el patrón de arquitectura MVC (Modelo-Vista-Controlador) y se incorporó Laravel para desarrollar un módulo adicional.

El objetivo fue organizar el código, separar las responsabilidades de cada componente y utilizar un framework para implementar una funcionalidad adicional.

## Parte A – Refactorización MVC con PHP nativo

Se reorganizó el módulo de servicios utilizando el patrón MVC.

Esta arquitectura divide la aplicación en tres componentes:

### 1. Modelo (Model)

Se encarga de interactuar con la base de datos y realizar las consultas SQL.

Archivo:

`app/Models/Servicio.php`

Se utiliza PDO y consultas preparadas para obtener los servicios registrados.

### 2. Controlador (Controller)

Se encarga de recibir las solicitudes, comunicarse con el modelo y enviar los datos a la vista.

Archivo:

`app/Controllers/ServicioController.php`

### 3. Vista (View)

Se encarga de presentar los datos obtenidos mediante una tabla HTML.

Archivo:

`app/Views/servicios.php`

### Archivo principal

`servicios_mvc.php`

Este archivo conecta la configuración de la base de datos con el controlador y ejecuta el método correspondiente.

### Estructura MVC

```text
app/
├── Controllers/
│   └── ServicioController.php
├── Models/
│   └── Servicio.php
└── Views/
    └── servicios.php

config/
└── conexion.php

servicios_mvc.php
```

## Parte B – Implementación con Laravel

Se incorporó Laravel como framework PHP para desarrollar un módulo independiente de reportes de servicios.

El proyecto Laravel se encuentra dentro de la carpeta:

`melynails-framework/`

### 1. Modelo Eloquent

Archivo:

`app/Models/Servicio.php`

Se utiliza Eloquent ORM para interactuar con la tabla `servicios` de la base de datos MySQL.

Se configuraron la tabla y la clave primaria correspondiente.

### 2. Controlador

Archivo:

`app/Http/Controllers/ReporteServicioController.php`

Se encarga de obtener los servicios registrados, ordenarlos por nombre y enviar los datos a la vista.

### 3. Rutas

Archivo:

`routes/web.php`

Se definió la siguiente ruta:

`GET /reportes/servicios`

Nombre de la ruta:

`reportes.servicios`

### 4. Vista Blade

Archivo:

`resources/views/reportes/servicios.blade.php`

Se desarrolló una vista que muestra los servicios registrados en una tabla con:

- Nombre.
- Descripción.
- Precio.

También se incorporó un mensaje para indicar cuando no existen servicios registrados.

## Conexión con la base de datos

Laravel se configuró para conectarse a la misma base de datos MySQL utilizada por el proyecto:

`mely_nails`

De esta manera, ambos módulos pueden consultar los servicios almacenados en la tabla `servicios`.

## Pruebas realizadas

Se verificó el funcionamiento de ambos módulos:

**PHP nativo MVC:**

`http://localhost/xampp/proyectopweb/servicios_mvc.php`

**Laravel:**

`http://127.0.0.1:8000/reportes/servicios`

Se realizaron las siguientes comprobaciones:

- Sintaxis de los archivos PHP.
- Conexión con la base de datos.
- Funcionamiento del modelo.
- Ejecución del controlador.
- Registro de la ruta en Laravel.
- Visualización de los servicios en ambas páginas.

Ambos módulos muestran correctamente los servicios registrados en la base de datos.

## Tecnologías utilizadas

- PHP.
- MySQL.
- PDO.
- Laravel.
- Eloquent ORM.
- Blade.
- HTML.
- CSS.

---

# Conclusión general del proyecto

A lo largo de los diez trabajos prácticos se desarrolló progresivamente el sitio web Mely Nails, incorporando diferentes tecnologías y funcionalidades.

El proyecto comenzó con el diseño y la maquetación de un sitio web y evolucionó hacia una aplicación con procesamiento del lado del servidor, conexión a bases de datos, operaciones CRUD, autenticación de usuarios, manejo de sesiones, comunicación asincrónica mediante APIs y una arquitectura MVC.

Los trabajos permitieron aplicar conocimientos de Frontend y Backend, seguridad web, bases de datos, programación PHP y utilización de frameworks.

El resultado es un proyecto académico que integra las distintas etapas del desarrollo de una aplicación web, desde su planificación y diseño hasta la organización de su lógica y conexión con una base de datos.
## 📸 Capturas de pantalla del proyecto

### 1. Sitio funcionando

![Sitio funcionando](capturas/sitio%20funcionando.jpeg)

### 2. Configuración PHP

![Configuración PHP](capturas/configuracion%20php.jpeg)

### 3. Modularización SSI

**Header**

![Includes Header](capturas/includes%20header.jpeg)

**Navegación**

![Includes Nav](capturas/includes%20nav.jpeg)

**Footer**

![Includes Footer](capturas/includes%20footer.jpeg)

### 4. Renderizado del lado del servidor (SSR)

![SSR](capturas/SSR.jpeg)

### 5. Variables de entorno

![Variables de entorno](capturas/variables%20de%20entorno.jpeg)

### 6. Búsquedas

**Búsqueda administrativa**

![Búsqueda administrativa](capturas/busqueda%20administrativa.png)

**Búsqueda pública**

![Búsqueda pública](capturas/busqueda%20publica.png)