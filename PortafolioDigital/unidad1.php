<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Card con Información - Unidad 01</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="styles/unidad1.css">
</head>
<body class="bg-gradient-to-br from-slate-900 via-emerald-900 to-gray-900 min-h-screen flex items-center justify-center p-6">
    
    <div class="max-w-2xl w-full">
        <div class="bg-gradient-to-br from-white to-emerald-50 rounded-3xl shadow-2xl overflow-hidden card-hover border border-emerald-300/50">
            
            <!-- Header mejorado -->
            <div class="bg-gradient-to-r from-emerald-500 via-emerald-600 to-green-700 p-8 shine-effect relative">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <span class="bg-white/30 backdrop-blur-lg px-4 py-2 rounded-full text-white text-sm font-bold border border-white/40 shadow-lg">
                            UNIDAD 01
                        </span>
                        <span class="text-6xl icon-float">🌐</span>
                    </div>
                    <h2 class="text-3xl font-black text-white mt-4 leading-tight drop-shadow-lg">
                        Introducción al Desarrollo Web Orientado a Servicios
                    </h2>
                    <div class="flex gap-2 mt-4">
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-white text-xs font-semibold">SOA</span>
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-white text-xs font-semibold">REST</span>
                        <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-white text-xs font-semibold">SOAP</span>
                    </div>
                </div>
            </div>

            <!-- Imagen principal con overlay -->
            <div class="image-overlay">
                <img 
                    src="https://images.unsplash.com/photo-1526378722484-bd91ca387e72"
                    alt="Arquitectura de servicios"
                    class="w-full h-56 object-cover"
                >
            </div>

            <!-- Contenido mejorado -->
            <div class="p-8">
                <!-- Introducción destacada -->
                <div class="bg-gradient-to-r from-emerald-50 to-green-100 border-l-4 border-emerald-700 rounded-r-xl p-6 mb-6 shadow-sm">
                    <h3 class="font-black text-emerald-900 mb-3 text-lg flex items-center gap-2">
                        <span class="text-2xl">💡</span> Concepto general
                    </h3>
                    <p class="text-gray-800 leading-relaxed">
                        El <strong class="text-emerald-700">Desarrollo Web Orientado a Servicios</strong> es un enfoque arquitectónico que
                        permite construir aplicaciones distribuidas mediante la integración de
                        <strong class="text-emerald-700">servicios independientes</strong>, los cuales se comunican a través de la red
                        utilizando protocolos y formatos estandarizados.
                    </p>
                </div>

                <!-- SOA destacado -->
                <div class="mb-6">
                    <h4 class="font-black text-gray-900 mb-3 text-lg flex items-center gap-2">
                        <span class="text-2xl">⚙️</span> Arquitectura Orientada a Servicios (SOA)
                    </h4>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        <strong class="text-emerald-700">SOA (Service-Oriented Architecture)</strong> es el modelo que sustenta este paradigma.
                        Su objetivo principal es lograr un <strong class="text-emerald-700">bajo acoplamiento</strong> entre los componentes
                        del sistema, permitiendo que cada servicio sea reutilizable, escalable y mantenible
                        de manera independiente.
                    </p>
                </div>

                <!-- Imagen SOA con diseño mejorado -->
                <div class="mb-6 rounded-xl overflow-hidden shadow-lg image-overlay">
                    <img 
                        src="https://cdn-de-05.visual-paradigm.com/node/on/w/bttirgtq/rest/diagrams/shares/diagram/24d0914a-355b-4445-9433-db0114637dd9/preview?p=1"
                        alt="Diagrama SOA"
                        class="w-full h-44 object-cover"
                    >
                </div>

                <!-- Comunicación entre servicios -->
                <div class="mb-6">
                    <h4 class="font-black text-gray-900 mb-3 text-lg flex items-center gap-2">
                        <span class="text-2xl">🔄</span> Comunicación entre servicios
                    </h4>
                    <p class="text-gray-700 leading-relaxed mb-4">
                        Los servicios web se comunican principalmente mediante el protocolo
                        <strong class="text-emerald-700">HTTP/HTTPS</strong>, empleando estilos arquitectónicos como
                        <strong class="text-emerald-700">REST</strong> y <strong class="text-emerald-700">SOAP</strong>.  
                        El intercambio de datos se realiza usando formatos estructurados como
                        <strong class="text-emerald-700">JSON</strong> y <strong class="text-emerald-700">XML</strong>.
                    </p>
                    
                    <!-- Grid de protocolos -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="bg-emerald-100 rounded-lg p-3 text-center border-2 border-emerald-200">
                            <div class="font-black text-emerald-900 text-sm">HTTP</div>
                            <div class="text-xs text-emerald-700">Protocolo</div>
                        </div>
                        <div class="bg-emerald-200 rounded-lg p-3 text-center border-2 border-emerald-300">
                            <div class="font-black text-emerald-900 text-sm">REST</div>
                            <div class="text-xs text-emerald-800">Estilo</div>
                        </div>
                        <div class="bg-emerald-300 rounded-lg p-3 text-center border-2 border-emerald-400">
                            <div class="font-black text-emerald-900 text-sm">JSON</div>
                            <div class="text-xs text-emerald-800">Formato</div>
                        </div>
                        <div class="bg-emerald-600 rounded-lg p-3 text-center border-2 border-emerald-700">
                            <div class="font-black text-white text-sm">XML</div>
                            <div class="text-xs text-emerald-100">Formato</div>
                        </div>
                    </div>
                </div>

                <!-- Imagen Cliente Servidor -->
                <div class="mb-6 rounded-xl overflow-hidden shadow-lg image-overlay">
                    <img 
                        src="https://www.astera.com/wp-content/uploads/2020/01/rest.png"
                        alt="Cliente Servidor API"
                        class="w-full h-44 object-cover"
                    >
                </div>

                <!-- Componentes fundamentales -->
                <div class="mb-6">
                    <h4 class="font-black text-gray-900 mb-4 text-lg flex items-center gap-2">
                        <span class="text-2xl">🎯</span> Componentes fundamentales
                    </h4>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-emerald-100 hover:border-emerald-300 transition-all">
                            <div class="bg-emerald-500 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">1</div>
                            <span class="text-gray-700 font-medium">Servicios web desacoplados y reutilizables</span>
                        </div>
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-emerald-100 hover:border-emerald-300 transition-all">
                            <div class="bg-emerald-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">2</div>
                            <span class="text-gray-700 font-medium">APIs RESTful y servicios SOAP</span>
                        </div>
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-emerald-100 hover:border-emerald-300 transition-all">
                            <div class="bg-emerald-700 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">3</div>
                            <span class="text-gray-700 font-medium">Contratos de servicio bien definidos</span>
                        </div>
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-emerald-100 hover:border-emerald-300 transition-all">
                            <div class="bg-green-700 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">4</div>
                            <span class="text-gray-700 font-medium">Interoperabilidad entre plataformas</span>
                        </div>
                        <div class="flex items-start gap-3 bg-white rounded-lg p-3 border-2 border-emerald-100 hover:border-emerald-300 transition-all">
                            <div class="bg-green-800 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold flex-shrink-0">5</div>
                            <span class="text-gray-700 font-medium">Integración con arquitecturas de microservicios</span>
                        </div>
                    </div>
                </div>

                <!-- Beneficios del enfoque -->
                <div class="bg-gradient-to-br from-emerald-500 to-green-700 rounded-2xl p-6 mb-6 text-white shadow-xl">
                    <div class="flex gap-4 mb-4">
                        <div class="text-4xl flex-shrink-0">🚀</div>
                        <div>
                            <h4 class="font-black mb-2 text-lg">Beneficios del enfoque</h4>
                            <p class="text-sm leading-relaxed text-emerald-50 mb-4">
                                El desarrollo orientado a servicios ofrece ventajas significativas para la construcción de sistemas empresariales modernos.
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3 border border-white/30">
                            <div class="font-black text-lg">📈</div>
                            <div class="text-sm font-semibold mt-1">Escalabilidad</div>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3 border border-white/30">
                            <div class="font-black text-lg">♻️</div>
                            <div class="text-sm font-semibold mt-1">Reutilización</div>
                        </div>
                        <div class="bg-white/20 backdrop-blur-sm rounded-lg p-3 border border-white/30">
                            <div class="font-black text-lg">🔗</div>
                            <div class="text-sm font-semibold mt-1">Interoperabilidad</div>
                        </div>
                    </div>
                </div>

                <!-- Enfoque de ingeniería -->
                <div class="bg-emerald-50 rounded-xl p-6 border-2 border-emerald-200 mb-6">
                    <h5 class="font-black text-emerald-900 mb-3 flex items-center gap-2 text-lg">
                        <span class="text-2xl">🎓</span> Enfoque de ingeniería
                    </h5>
                    <p class="text-gray-700 leading-relaxed">
                        Este paradigma constituye la base de los sistemas empresariales modernos,
                        permitiendo el desarrollo de aplicaciones web escalables, seguras y orientadas
                        a la integración con plataformas en la nube y ecosistemas distribuidos.
                    </p>
                </div>

                <!-- Tecnologías -->
                <div class="flex flex-wrap gap-2 mb-6">
                    <span class="bg-emerald-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">SOA</span>
                    <span class="bg-emerald-700 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">REST</span>
                    <span class="bg-green-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">SOAP</span>
                    <span class="bg-green-700 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">HTTP</span>
                    <span class="bg-emerald-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">JSON</span>
                    <span class="bg-green-800 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">XML</span>
                </div>

                <!-- Botón mejorado -->
                <a href="portafolio.php" class="block bg-gradient-to-r from-emerald-600 via-green-600 to-green-700 text-white text-center px-8 py-4 rounded-xl font-black text-lg hover:from-emerald-700 hover:via-green-700 hover:to-green-800 transition-all shadow-xl hover:shadow-2xl shine-effect transform hover:scale-105">
                    ← Regresar al Portafolio
                </a>
            </div>

            <!-- Footer mejorado -->
            <div class="bg-gradient-to-r from-emerald-50 to-green-100 px-8 py-5 border-t-2 border-emerald-200">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="flex items-center gap-6">
                        <div class="text-center">
                            <div class="text-2xl font-black gradient-text">01</div>
                            <div class="text-xs text-gray-600 font-semibold">Unidad</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-black gradient-text">🌐</div>
                            <div class="text-xs text-gray-600 font-semibold">Web Services</div>
                        </div>
                    </div>
                    <div class="text-center sm:text-right">
                        <div class="text-sm font-bold text-gray-900">Nivel: Tecnico Superior Universitario</div>
                        <div class="text-xs text-gray-600">SOA & Servicios Web</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>