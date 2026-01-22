<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Card con Información - Unidad 02</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="styles/unidad2.css">
</head>
<body class="bg-gradient-to-br from-slate-900 via-green-900 to-gray-900 min-h-screen flex items-center justify-center p-6">
    
    <div class="max-w-2xl w-full">
        <div class="bg-gradient-to-br from-white to-green-50 rounded-3xl shadow-2xl overflow-hidden card-hover border border-green-300/50">
            
            <!-- Header mejorado -->
            <div class="bg-gradient-to-r from-green-500 via-green-600 to-green-700 p-8 shine-effect relative">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <span class="bg-white/30 backdrop-blur-lg px-4 py-2 rounded-full text-white text-sm font-bold border border-white/40 shadow-lg">
                            UNIDAD 02
                        </span>
                        <span class="text-6xl icon-float">🔗</span>
                    </div>
                    <h3 class="text-3xl font-black text-white mt-4 leading-tight drop-shadow-lg">
                        Implementación de Interfaces de Programación de Aplicaciones (API)
                    </h3>
                    <div class="flex gap-2 mt-4">
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-white text-xs font-semibold">REST</span>
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-white text-xs font-semibold">HTTP</span>
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-white text-xs font-semibold">JSON</span>
                    </div>
                </div>
            </div>

            <!-- Imagen principal con overlay -->
            <div class="image-overlay">
                <img 
                    src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=80"
                    alt="API Development"
                    class="w-full h-56 object-cover"
                >
            </div>

            <!-- Contenido mejorado -->
            <div class="p-8">
                <!-- Introducción destacada -->
                <div class="bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-700 rounded-r-xl p-6 mb-6 shadow-sm">
                    <h4 class="font-black text-green-900 mb-3 text-lg flex items-center gap-2">
                        <span class="text-2xl">🎯</span> ¿Qué es una API?
                    </h4>
                    <p class="text-gray-800 leading-relaxed">
                        La implementación de una <strong class="text-green-700">API</strong> es un componente esencial en el desarrollo
                        de aplicaciones modernas, ya que permite la comunicación estructurada entre sistemas
                        distribuidos. Una API define contratos claros que especifican cómo los clientes pueden
                        consumir recursos y servicios de manera segura y eficiente.
                    </p>
                </div>

                <!-- Arquitectura REST -->
                <div class="mb-6">
                    <h4 class="font-black text-gray-900 mb-3 text-lg flex items-center gap-2">
                        <span class="text-2xl">⚡</span> Arquitectura REST
                    </h4>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        En entornos web, las APIs suelen implementarse bajo el estilo arquitectónico
                        <strong class="text-green-700">REST</strong>, utilizando el protocolo <strong class="text-green-700">HTTP</strong> y métodos estándar
                        como <strong class="text-green-700">GET</strong>, <strong class="text-green-700">POST</strong>, <strong class="text-green-700">PUT</strong> y
                        <strong class="text-green-700">DELETE</strong>. Los datos se intercambian principalmente en formato
                        <strong class="text-green-700">JSON</strong>, lo que facilita la interoperabilidad y el rendimiento.
                    </p>
                    
                    <!-- Grid de métodos HTTP -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="bg-green-100 rounded-lg p-3 text-center border-2 border-green-200">
                            <div class="font-black text-green-900 text-sm">GET</div>
                            <div class="text-xs text-green-700">Leer</div>
                        </div>
                        <div class="bg-green-200 rounded-lg p-3 text-center border-2 border-green-300">
                            <div class="font-black text-green-900 text-sm">POST</div>
                            <div class="text-xs text-green-800">Crear</div>
                        </div>
                        <div class="bg-green-300 rounded-lg p-3 text-center border-2 border-green-400">
                            <div class="font-black text-green-900 text-sm">PUT</div>
                            <div class="text-xs text-green-800">Actualizar</div>
                        </div>
                        <div class="bg-green-600 rounded-lg p-3 text-center border-2 border-green-700">
                            <div class="font-black text-white text-sm">DELETE</div>
                            <div class="text-xs text-green-100">Eliminar</div>
                        </div>
                    </div>
                </div>

                <!-- Segunda imagen con mejor diseño -->
                <div class="mb-6 rounded-xl overflow-hidden shadow-lg image-overlay">
                    <img 
                        src="https://images.unsplash.com/photo-1587620962725-abab7fe55159?auto=format&fit=crop&w=1200&q=80"
                        alt="REST API Architecture"
                        class="w-full h-48 object-cover"
                    >
                </div>

                <!-- Perspectiva técnica -->
                <div class="mb-6">
                    <h4 class="font-black text-gray-900 mb-3 text-lg flex items-center gap-2">
                        <span class="text-2xl">🔧</span> Perspectiva de Ingeniería
                    </h4>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        Desde una perspectiva de ingeniería de software, la implementación de APIs requiere
                        un diseño cuidadoso de los <strong class="text-green-700">endpoints</strong>, la correcta gestión de los
                        <strong class="text-green-700">códigos de estado HTTP</strong> y la validación estricta de los datos de entrada
                        y salida. Estos elementos aseguran la confiabilidad, seguridad y mantenibilidad del
                        sistema.
                    </p>
                    <p class="text-gray-700 leading-relaxed">
                        Asimismo, una API bien diseñada debe considerar aspectos como el
                        <strong class="text-green-700">versionamiento</strong>, la documentación clara para los consumidores y la
                        implementación de mecanismos de <strong class="text-green-700">autenticación y autorización</strong>, tales
                        como tokens JWT o API Keys, garantizando el control de acceso a los recursos.
                    </p>
                </div>

                <!-- Elementos clave con números -->
                <div class="mb-6">
                    <h4 class="font-black text-gray-900 mb-4 text-lg flex items-center gap-2">
                        <span class="text-2xl">📋</span> Elementos clave de una API
                    </h4>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-green-100 hover:border-green-300 transition-all">
                            <div class="bg-green-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">1</div>
                            <span class="text-gray-700 font-medium">Diseño de endpoints y recursos bien definidos</span>
                        </div>
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-green-100 hover:border-green-300 transition-all">
                            <div class="bg-green-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">2</div>
                            <span class="text-gray-700 font-medium">Manejo correcto de códigos de estado HTTP</span>
                        </div>
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-green-100 hover:border-green-300 transition-all">
                            <div class="bg-green-700 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">3</div>
                            <span class="text-gray-700 font-medium">Serialización y validación de datos</span>
                        </div>
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-green-100 hover:border-green-300 transition-all">
                            <div class="bg-green-700 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">4</div>
                            <span class="text-gray-700 font-medium">Autenticación y autorización segura</span>
                        </div>
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-green-100 hover:border-green-300 transition-all">
                            <div class="bg-green-800 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">5</div>
                            <span class="text-gray-700 font-medium">Versionamiento y documentación técnica</span>
                        </div>
                    </div>
                </div>

                <!-- Visión de ingeniería mejorada -->
                <div class="bg-gradient-to-br from-green-500 to-green-700 rounded-2xl p-6 mb-6 text-white shadow-xl">
                    <div class="flex gap-4">
                        <div class="text-4xl flex-shrink-0">🛠️</div>
                        <div>
                            <h5 class="font-black mb-2 text-lg">Visión de ingeniería</h5>
                            <p class="text-sm leading-relaxed text-green-50">
                                Las APIs constituyen la base de arquitecturas orientadas a servicios
                                y microservicios, permitiendo sistemas escalables, desacoplados y
                                preparados para entornos cloud y aplicaciones empresariales.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tecnologías con mejor diseño -->
                <div class="flex flex-wrap gap-2 mb-6">
                    <span class="bg-green-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">API</span>
                    <span class="bg-green-700 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">REST</span>
                    <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">HTTP</span>
                    <span class="bg-green-800 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">JSON</span>
                    <span class="bg-green-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">Microservicios</span>
                </div>

                <!-- Botón mejorado -->
                <a href="portafolio.php" class="block bg-gradient-to-r from-green-600 via-green-700 to-green-800 text-white text-center px-8 py-4 rounded-xl font-black text-lg hover:from-green-700 hover:via-green-800 hover:to-green-900 transition-all shadow-xl hover:shadow-2xl shine-effect transform hover:scale-105">
                    ← Regresar al Portafolio
                </a>
            </div>

            <!-- Footer mejorado -->
            <div class="bg-gradient-to-r from-green-50 to-green-100 px-8 py-5 border-t-2 border-green-200">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="flex items-center gap-6">
                        <div class="text-center">
                            <div class="text-2xl font-black gradient-text">02</div>
                            <div class="text-xs text-gray-600 font-semibold">Unidad</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-black gradient-text">🔗</div>
                            <div class="text-xs text-gray-600 font-semibold">APIs REST</div>
                        </div>
                    </div>
                    <div class="text-center sm:text-right">
                        <div class="text-sm font-bold text-gray-900">Nivel: Tecnico Superior Universitario</div>
                        <div class="text-xs text-gray-600">Implementación de APIs</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>