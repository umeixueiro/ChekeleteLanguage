Proyecto Chekelete – Versión Web
(Transcribe cualquier texto al “lenguaje inclusivo de la Doctora Chekelete” desde el navegador)

📌 Índice
Sección
Enlace
1. Visión general
#qué-es-chekelete
2. Requisitos
#requisitos
3. Instalación
#instalación
4. Estructura del proyecto
#estructura-del-proyecto
5. Uso rápido (frontend)
#uso-rápido
6. Desarrollo
#desarrollo
7. Licencia
#licencia
8. Contribuir
#contribuir

1. ¿Qué es Chekelete?
Chekelete es una librería PHP que transforma cualquier cadena de texto en español al “lenguaje inclusivo” de la Doctora Chekelete.
El algoritmo sustituye patrones de pronunciación y vocales por sus equivalentes “chekeletizados” (ej. ca → ke, é → é, a → e, …).

⚠️ Nota de mantenimiento
El código original contiene varios fallos de sintaxis (switch con case in_array(...)).
Si lo quieres usar tal cual, corrige esos errores o usa la versión de la librería que ya los haya arreglado. 

2. Requisitos
Requisito
Versión mínima
PHP
8.0+
Composer
2.5+ (opcional, para autoload)
Web server
Apache / Nginx (con soporte PHP)

Si solo quieres la versión “stand‑alone” sin Composer, simplemente copia el archivo chekelete.php en tu proyecto. 

3. Instalación
Opción 1 – Copiar manualmente
Descarga chekelete.php y colócalo en la carpeta src/app/inclusive/.
Crea un archivo classLoader.php con la siguiente implementación (o usa Composer).
php

Collapse
Save
Copy
1
2
3
4
5
6
7
8
9
10
11
12
13
14
15
16
17
⌄
⌄
⌄
<?php
spl_autoload_register(function ($class) {
    $prefix = 'app\\inclusive\\';
    $baseDir = __DIR__ . '/src/app/inclusive/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
Opción 2 – Composer (recomendado)
bash

Collapse
Save
Copy
1
composer require app/inclusive:dev-main
Si la librería aún no está en Packagist, puedes crear tu propio paquete y publicarlo localmente. 

4. Estructura del proyecto

Collapse
Save
Copy
1
2
3
4
5
6
7
8
9
10
11
12
13
14
15
chekelete/
├─ src/
│  └─ app/
│     └─ inclusive/
│        └─ chekelete.php   # La clase
├─ public/
│  ├─ index.php            # Página web
│  ├─ classLoader.php      # Autoloader (si no usas Composer)
│  ├─ css/
│  │   └─ styles.css       # Estilos opcionales
│  └─ js/
│      └─ main.js          # JS opcional (p.ej. validación)
├─ vendor/                 # Composer
├─ composer.json
└─ README.md
El index.php es el archivo que mostrará el formulario de entrada y la traducción resultante. 

5. Uso rápido – Frontend
5.1 index.php
php

Collapse
Save
Copy
1
2
3
4
5
6
7
8
9
10
11
12
13
14
15
16
17
18
19
20
21
22
23
24
25
26
27
28
29
30
31
32
33
34
35
36
37
38
⌄
⌄
⌄
⌄
⌄
<?php
use app\inclusive\chekelete;

// Cargar autoloader (Composer o tu propio classLoader.php)
require __DIR__ . '/classLoader.php';

$chekelete = new chekelete();
$original   = $_POST['text'] ?? '';
$translation = $chekelete->translate($original);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Chekelete Translator</title>
    <meta name="description" content="Traduce cualquier texto al lenguaje inclusivo de la Doctora Chekelete">
    <link rel="stylesheet" href="css/styles.css?v=1.0">
</head>
<body>
    <div class="main">
        <form action="" method="post">
            <label for="text">Escribe aquí lo que quieras traducir al lenguaje inclusivo de la Doctora Chekelete</label>
            <br>
            <textarea id="text" name="text" rows="10" cols="100"><?php echo htmlspecialchars($original); ?></textarea>
            <br>
            <button type="submit">Traduce</button>
        </form>

        <h3>Texto original:</h3>
        <p><?php echo nl2br(htmlspecialchars($original)); ?></p>

        <h3>Traducción inclusiva:</h3>
        <p><?php echo nl2br(htmlspecialchars($translation)); ?></p>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
5.2 styles.css (opcional)
css

Collapse
Save
Copy
1
2
3
4
body {font-family: Arial, sans-serif; margin: 20px;}
.main {max-width: 800px; margin: auto;}
textarea {width: 100%; font-size: 1rem;}
button {margin-top: 10px; padding: 5px 10px;}
5.3 main.js (opcional)
js

Collapse
Save
Copy
1
2
3
4
5
6
7
8
⌄
⌄
// Por ejemplo, evita que se envíe el formulario con texto vacío
document.querySelector('form').addEventListener('submit', function (e) {
    const textarea = document.getElementById('text');
    if (!textarea.value.trim()) {
        alert('Por favor, escribe algo antes de traducir.');
        e.preventDefault();
    }
});
Resultado: Cuando el usuario escribe en el <textarea> y pulsa “Traduce”, el servidor ejecuta chekelete->translate() y devuelve la versión traducida en la misma página. 

6. Desarrollo
Corrección de errores
Cambia los switch/case in_array() por lógica de if o un mapa asociativo.
Añade tests con PHPUnit (ver sección Pruebas del README original).
Refactor
Extrae la lógica de sustitución en un array de mapeo para simplificar.
Añade métodos privados replaceCombinations() y replaceVocals() para mantener el código limpio.
Extensión
Añade soporte para otras combinaciones (s, z, ll, etc.).
Implementa una API REST que acepte POST /translate y devuelva JSON.
Docker (opcional)
Añade un Dockerfile con PHP 8.2 y Apache para pruebas rápidas.
7. Licencia
MIT – Consulta el archivo LICENSE para más información.

8. Contribuir
Haz un fork.
Crea una rama feature/xyz.
Ejecuta composer install.
Añade tus cambios y escribe pruebas.
Haz un pull‑request.
Asegúrate de que el código sigue PSR‑12 y de que todos los tests pasan (vendor/bin/phpunit). 
