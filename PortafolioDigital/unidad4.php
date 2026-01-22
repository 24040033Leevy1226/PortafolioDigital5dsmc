<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unidad 04 - Implementación de APIs</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="styles/unidad4.css">
</head>

<body class="bg-gradient-to-br from-[#0f2027] via-[#203a43] to-[#2c5364] min-h-screen flex items-center justify-center p-6">

<div class="max-w-4xl w-full animate-fade-in">
<div class="bg-white rounded-3xl shadow-2xl overflow-hidden card-hover border-4 border-emerald-300">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-emerald-600 via-green-600 to-emerald-700 p-10 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="relative z-10">
            <div class="flex justify-between items-center">
                <span class="bg-white/30 backdrop-blur-sm px-5 py-2 rounded-full text-white font-bold text-sm tracking-wider">
                    UNIDAD 04
                </span>
                <span class="text-7xl drop-shadow-lg">⚙️</span>
            </div>
            <h2 class="text-4xl font-black text-white mt-6 drop-shadow-lg">
                Implementación de una API
            </h2>
            <p class="text-emerald-50 mt-2 text-sm">Transformando diseño en código funcional</p>
        </div>
    </div>

    <!-- IMAGEN PRINCIPAL -->
    <div class="p-6 bg-gradient-to-br from-emerald-50 to-green-50">
        <div class="image-container">
            <img 
                src="https://www.dongee.com/tutoriales/content/images/2023/11/image-47.png"
                alt="Implementación de API"
                class="w-full h-72 object-contain rounded-2xl bg-white p-6 shadow-lg"
            >
        </div>
    </div>

    <!-- CONTENIDO -->
    <div class="p-10">

        <!-- DEFINICIÓN -->
        <div class="bg-gradient-to-r from-emerald-50 to-green-50 border-l-4 border-emerald-600 rounded-r-2xl p-6 mb-8 shadow-md hover:shadow-lg transition-shadow">
            <h3 class="font-black text-emerald-900 mb-3 text-xl flex items-center gap-2">
                📘 <span class="gradient-text">¿Qué es la implementación?</span>
            </h3>
            <p class="text-gray-800 leading-relaxed text-base">
                La <strong>implementación de una API</strong> consiste en convertir el diseño
                previamente definido en código funcional, estableciendo endpoints,
                controladores, reglas de negocio y acceso a datos. Esta etapa garantiza
                que la API responda correctamente a las solicitudes del cliente.
            </p>
        </div>

        <!-- ARQUITECTURA -->
        <h3 class="font-black text-gray-900 mb-4 text-2xl flex items-center gap-2">
            🏗️ <span>Arquitectura de la implementación</span>
        </h3>

        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 mb-8 shadow-md">
            <div class="image-container">
                <img 
                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR3bqjJBe98QcMXZ80yNnCd4gf_flbGRx88Pw&s"
                    alt="Arquitectura API REST"
                    class="w-full h-64 object-contain bg-white rounded-xl p-6 shadow-sm"
                >
            </div>
        </div>

        <p class="text-gray-700 leading-relaxed mb-8 text-base">
            Durante la implementación se suele emplear una arquitectura
            <strong>REST</strong> o <strong>basada en microservicios</strong>, donde cada
            endpoint representa un recurso específico. El servidor procesa las
            solicitudes y devuelve respuestas estructuradas.
        </p>

        <!-- LENGUAJES Y FRAMEWORKS -->
        <h3 class="font-black text-gray-900 mb-4 text-2xl flex items-center gap-2">
            💻 <span>Tecnologías utilizadas</span>
        </h3>

        <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl p-6 mb-8 shadow-md">
            <div class="image-container">
                <img 
                    src="https://media.licdn.com/dms/image/v2/C4E12AQGy8EYOJpp2Ug/article-cover_image-shrink_600_2000/article-cover_image-shrink_600_2000/0/1603985636847?e=2147483647&v=beta&t=oDIMZ17q6eV3HFroT9x2aPoZHtdtsF2CHNQmseZq47s"
                    alt="Backend API"
                    class="w-full h-60 object-contain bg-white rounded-xl p-6 shadow-sm"
                >
            </div>
        </div>

        <p class="text-gray-700 leading-relaxed mb-8 text-base">
            Las APIs pueden implementarse usando lenguajes y frameworks como
            <strong>PHP (Laravel)</strong>, <strong>Node.js (Express)</strong>,
            <strong>Java (Spring Boot)</strong> o <strong>Python (FastAPI)</strong>.
            Estas herramientas facilitan la creación de rutas, validación de datos
            y manejo de respuestas HTTP.
        </p>

        <!-- PASOS -->
        <h4 class="font-black text-gray-900 mb-4 text-2xl flex items-center gap-2">
            🧩 <span>Pasos de implementación</span>
        </h4>
        <ul class="space-y-3 text-gray-700 mb-8">
            <li class="step-item flex items-start gap-3 bg-emerald-50 p-4 rounded-xl">
                <span class="text-emerald-600 font-bold text-lg">1.</span>
                <span class="text-base">Configuración del entorno de desarrollo</span>
            </li>
            <li class="step-item flex items-start gap-3 bg-emerald-50 p-4 rounded-xl">
                <span class="text-emerald-600 font-bold text-lg">2.</span>
                <span class="text-base">Creación de endpoints y controladores</span>
            </li>
            <li class="step-item flex items-start gap-3 bg-emerald-50 p-4 rounded-xl">
                <span class="text-emerald-600 font-bold text-lg">3.</span>
                <span class="text-base">Conexión a bases de datos</span>
            </li>
            <li class="step-item flex items-start gap-3 bg-emerald-50 p-4 rounded-xl">
                <span class="text-emerald-600 font-bold text-lg">4.</span>
                <span class="text-base">Validación y manejo de errores</span>
            </li>
            <li class="step-item flex items-start gap-3 bg-emerald-50 p-4 rounded-xl">
                <span class="text-emerald-600 font-bold text-lg">5.</span>
                <span class="text-base">Pruebas con herramientas como Postman</span>
            </li>
        </ul>

        <!-- ENFOQUE INGENIERÍA -->
        <div class="bg-gradient-to-r from-emerald-600 via-green-600 to-emerald-700 rounded-2xl p-8 text-white mb-8 shadow-xl hover:shadow-2xl transition-shadow">
            <h4 class="font-black mb-3 text-2xl flex items-center gap-2">
                🎓 <span>Enfoque de Ingeniería</span>
            </h4>
            <p class="leading-relaxed text-base text-emerald-50">
                En ingeniería de software, la implementación de APIs debe seguir
                principios como <strong>seguridad</strong>, <strong>escalabilidad</strong>,
                <strong>mantenibilidad</strong> y <strong>documentación</strong>,
                asegurando su correcto funcionamiento en entornos productivos.
            </p>
        </div>

        <!-- BOTÓN -->
        <a href="portafolio.php"
           class="block bg-gradient-to-r from-emerald-600 via-green-600 to-emerald-700 text-white text-center py-5 rounded-2xl font-black text-lg hover:scale-105 hover:shadow-2xl transition-all duration-300 shadow-lg">
            ← Regresar al Portafolio
        </a>

    </div>

    <!-- FOOTER -->
    <div class="bg-gradient-to-r from-emerald-50 to-green-50 px-10 py-5 border-t-2 border-emerald-200 flex justify-between text-sm text-gray-700 font-semibold">
        <span><strong>Nivel:</strong> Tecnico Superior Universitarios</span>
        <span><strong>Tema:</strong> Implementación de APIs</span>
    </div>

</div>
</div>

</body>
</html>