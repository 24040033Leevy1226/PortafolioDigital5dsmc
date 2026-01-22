<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unidad 03 - Desarrollo de APIs</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="styles/unidad3.css">
</head>

<body class="bg-gradient-to-br from-slate-900 via-emerald-900 to-gray-900 min-h-screen flex items-center justify-center p-6">

<div class="max-w-2xl w-full fade-in">
<div class="bg-gradient-to-br from-white to-emerald-50 rounded-3xl shadow-2xl overflow-hidden card-hover border border-emerald-300/50">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-emerald-600 via-green-600 to-teal-700 p-10 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-emerald-300/20 rounded-full blur-2xl"></div>
        
        <div class="flex justify-between items-center relative z-10">
            <span class="bg-white/90 px-5 py-2.5 rounded-full text-emerald-700 font-black text-sm shadow-lg">
                UNIDAD 03
            </span>
            <span class="text-7xl floating">🔗</span>
        </div>
        <h2 class="text-4xl font-black text-white mt-6 leading-tight drop-shadow-lg">
            Desarrollo de una Interfaz de Programación de Aplicaciones (API)
        </h2>
        <div class="mt-4 h-1 w-32 bg-white/50 rounded-full"></div>
    </div>

    <!-- IMAGEN PRINCIPAL -->
    <div class="p-6 bg-gradient-to-br from-emerald-50 to-green-50">
        <div class="bg-white rounded-2xl p-6 shadow-lg">
            <img 
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTqz597X2LpP38NNaRPBveo5K8HnpvqRET2jw&s"
                alt="Arquitectura de una API"
                class="w-full h-72 object-contain image-hover"
            >
        </div>
    </div>

    <!-- CONTENIDO -->
    <div class="p-10">

        <!-- INTRODUCCIÓN -->
        <div class="bg-gradient-to-r from-emerald-50 to-green-50 border-l-8 border-emerald-600 rounded-r-2xl p-8 mb-8 shadow-md shine">
            <h3 class="font-black text-emerald-900 mb-3 text-2xl gradient-text flex items-center gap-2">
                📘 Introducción
            </h3>
            <p class="text-gray-800 leading-relaxed text-lg">
                El desarrollo de una <strong class="text-emerald-700">API</strong> consiste en diseñar e implementar
                interfaces que permitan a diferentes aplicaciones intercambiar información
                de forma controlada. Las APIs actúan como la capa de acceso a los recursos
                del sistema, desacoplando el cliente del servidor y facilitando la
                integración entre plataformas web, móviles y servicios externos.
            </p>
        </div>

        <!-- DISEÑO DE API -->
        <h3 class="font-black text-gray-900 mb-4 text-2xl flex items-center gap-2">
            <span class="text-3xl">🧠</span> Diseño de una API
        </h3>
        <p class="text-gray-700 leading-relaxed mb-8 text-lg">
            El diseño de una API implica definir correctamente los <strong class="text-emerald-700">endpoints</strong>,
            los métodos HTTP, los formatos de respuesta y los mecanismos de seguridad.
            Un diseño adecuado mejora el rendimiento, la escalabilidad y la mantenibilidad
            del sistema.
        </p>

        <!-- MÉTODOS HTTP -->
        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 mb-8 shadow-lg">
            <div class="bg-white rounded-xl p-6 shadow-inner">
                <img 
                    src="https://media.licdn.com/dms/image/v2/D4E12AQHui_JvLcKlpg/article-cover_image-shrink_720_1280/article-cover_image-shrink_720_1280/0/1702182447296?e=2147483647&v=beta&t=VrSRNyaxujlW00ndbsRhP101HGr8q180cz2Xb9yx8j8"
                    alt="Métodos HTTP"
                    class="w-full h-64 object-contain image-hover"
                >
            </div>
        </div>

        <p class="text-gray-700 leading-relaxed mb-8 text-lg bg-white/50 p-6 rounded-xl">
            En las APIs REST, los métodos HTTP representan operaciones sobre recursos:
            <strong class="text-emerald-700">GET</strong> para consultar datos, <strong class="text-blue-700">POST</strong> para crear nuevos
            recursos, <strong class="text-amber-700">PUT/PATCH</strong> para actualizarlos y <strong class="text-red-700">DELETE</strong>
            para eliminarlos. Cada respuesta incluye un <strong class="text-emerald-700">código de estado HTTP</strong>
            que indica el resultado de la operación.
        </p>

        <!-- FORMATO DE DATOS -->
        <h3 class="font-black text-gray-900 mb-4 text-2xl flex items-center gap-2">
            <span class="text-3xl">📦</span> Intercambio de datos
        </h3>

        <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl p-6 mb-8 shadow-lg">
            <div class="bg-white rounded-xl p-6 shadow-inner">
                <img 
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSQ23_cdJLJn-2sMH5X88pS1F7wsLpZmGlz9g&s"
                    alt="JSON y XML"
                    class="w-full h-60 object-contain image-hover"
                >
            </div>
        </div>

        <p class="text-gray-700 leading-relaxed mb-8 text-lg bg-white/50 p-6 rounded-xl">
            Las APIs utilizan formatos estructurados como <strong class="text-emerald-700">JSON</strong> y
            <strong class="text-orange-700">XML</strong> para el intercambio de información. JSON es el formato
            más utilizado actualmente debido a su ligereza, legibilidad y compatibilidad
            con aplicaciones web modernas.
        </p>

        <!-- COMPONENTES -->
        <h4 class="font-black text-gray-900 mb-4 text-2xl flex items-center gap-2">
            <span class="text-3xl">🧩</span> Componentes fundamentales de una API
        </h4>
        <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl p-8 mb-8 shadow-lg">
            <ul class="space-y-3 text-gray-800 text-lg">
                <li class="flex items-start gap-3 p-3 bg-white rounded-lg hover:shadow-md transition">
                    <span class="text-emerald-600 font-bold">•</span>
                    <span>Definición de rutas y endpoints</span>
                </li>
                <li class="flex items-start gap-3 p-3 bg-white rounded-lg hover:shadow-md transition">
                    <span class="text-emerald-600 font-bold">•</span>
                    <span>Métodos HTTP y códigos de estado</span>
                </li>
                <li class="flex items-start gap-3 p-3 bg-white rounded-lg hover:shadow-md transition">
                    <span class="text-emerald-600 font-bold">•</span>
                    <span>Validación de solicitudes y respuestas</span>
                </li>
                <li class="flex items-start gap-3 p-3 bg-white rounded-lg hover:shadow-md transition">
                    <span class="text-emerald-600 font-bold">•</span>
                    <span>Autenticación y autorización (JWT, OAuth)</span>
                </li>
                <li class="flex items-start gap-3 p-3 bg-white rounded-lg hover:shadow-md transition">
                    <span class="text-emerald-600 font-bold">•</span>
                    <span>Versionamiento y documentación técnica</span>
                </li>
            </ul>
        </div>

        <!-- ENFOQUE INGENIERÍA -->
        <div class="bg-gradient-to-r from-emerald-600 via-green-600 to-teal-700 rounded-2xl p-8 text-white mb-8 shadow-2xl relative overflow-hidden shine">
            <div class="absolute top-0 right-0 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
            <h4 class="font-black mb-3 text-2xl relative z-10 flex items-center gap-2">
                🎓 Enfoque de Ingeniería
            </h4>
            <p class="leading-relaxed text-white/95 relative z-10 text-lg">
                El desarrollo de APIs es una competencia clave en la ingeniería de software,
                ya que soporta arquitecturas basadas en <strong>microservicios</strong>,
                <strong>computación en la nube</strong> e integración de sistemas distribuidos.
                Una API bien diseñada incrementa la seguridad, reutilización y escalabilidad
                de las aplicaciones.
            </p>
        </div>

        <!-- BOTÓN -->
        <a href="portafolio.php"
           class="block bg-gradient-to-r from-emerald-600 via-green-600 to-teal-700 text-white text-center py-5 rounded-2xl font-black text-xl hover:scale-105 hover:shadow-2xl transition-all duration-300 shine">
            ← Regresar al Portafolio
        </a>

    </div>

    <!-- FOOTER -->
    <div class="bg-gradient-to-r from-emerald-50 to-green-50 px-10 py-5 border-t-2 border-emerald-200 flex justify-between text-base text-gray-700 font-semibold">
        <span><strong class="text-emerald-700">Nivel:</strong> Tecnico SUperior Universitario</span>
        <span><strong class="text-emerald-700">Tema:</strong> Desarrollo de APIs REST</span>
    </div>

</div>
</div>

</body>
</html>