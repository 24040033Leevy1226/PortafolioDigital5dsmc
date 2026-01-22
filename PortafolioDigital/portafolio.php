<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio - Desarrollo Web Orientado a Servicios</title>
    <link rel="stylesheet" href="../styles/portafolio.css">
    <script src="https://cdn.tailwindcss.com"></script>
<style>
    /* Custom Styles */
    .gradient-text {
        background: linear-gradient(90deg, #10b981, #22c55e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .glass-effect {
        backdrop-filter: blur(10px);
        background-color: rgba(255, 255, 255, 0.6);
    }
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }
    .card-shine {
        position: relative;
        overflow: hidden;
    }
    .card-shine::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(120deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0) 60%);
        transform: rotate(25deg);
        transition: all 0.5s ease;
    }
    .card-shine:hover::before {
        top: -20%;
        left: -20%;
    }
    .pulse-glow {
        animation: pulseGlow 2s infinite;
    }
    @keyframes pulseGlow {
        0%, 100% {
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.6), 0 0 20px rgba(16, 185, 129, 0.4);
        }
        50% {
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.8), 0 0 30px rgba(16, 185, 129, 0.6);
        }
    }
    </style>
</head>
<body class="bg-white">
    <?php
    // Información del proyecto
    $proyecto = [
        'nombre' => 'Portafolio de Desarrollo Web',
        'alumno' => 'Felix Tadeo y Alexis Gael',
        'carrera' => 'Tecnico Superior en Desarrollo de Software MUltiplataforma',
        'grupo' => '5 DSM C',
        'materia' => 'Desarrollo Web Orientado a Servicios',
        'universidad' => 'Universidad Tecnológica de Coahuila',
        'cuatrimestre' => ' Quinto Cuatrimestre',
        'año' => date('Y')
    ];
    
    // Unidades del curso
    $unidades = [
        [
            'numero' => '01',
            'titulo' => 'Introducción al Desarrollo Web Orientado a Servicios',
            'descripcion' => 'Conoce los fundamentos de SOA, servicios en la nube, y arquitecturas orientadas a servicios con estándares como XML, SOAP, REST y WSDL.',
            'icono' => '🌐',
            'color' => 'from-emerald-400 to-green-600',
            'enlace' => 'unidad1.php'
        ],
        [
            'numero' => '02',
            'titulo' => 'Implementación de Interfaz de Programación de Aplicaciones (API)',
            'descripcion' => 'Aprende a implementar APIs REST y SOAP, integrando servicios web y gestionando autenticación de manera segura.',
            'icono' => '🔌',
            'color' => 'from-green-500 to-emerald-700',
            'enlace' => 'unidad2.php'
        ],
        [
            'numero' => '03',
            'titulo' => 'Desarrollo de una Interfaz de Programación de Aplicaciones (API)',
            'descripcion' => 'Desarrolla APIs robustas y escalables con endpoints seguros, documentación completa y buenas prácticas de desarrollo.',
            'icono' => '⚙️',
            'color' => 'from-emerald-500 to-teal-600',
            'enlace' => 'unidad3.php'
        ],
        [
            'numero' => '04',
            'titulo' => 'Implementación',
            'descripcion' => 'Despliega aplicaciones web orientadas a servicios en entornos de producción con técnicas de DevOps y monitoreo.',
            'icono' => '🚀',
            'color' => 'from-green-600 to-emerald-800',
            'enlace' => 'unidad4.php'
        ]
    ];
    ?>

    <!-- Header -->
    <header class="glass-effect border-b border-emerald-100 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-6">
            <div class="flex flex-col lg:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-500 to-green-700 flex items-center justify-center text-white font-black text-2xl shadow-lg pulse-glow">
                        W
                    </div>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-black gradient-text"><?php echo $proyecto['nombre']; ?></h1>
                        <p class="text-sm text-gray-600 font-semibold"><?php echo $proyecto['alumno']; ?> | <?php echo $proyecto['carrera']; ?></p>
                        <p class="text-xs text-emerald-600 font-semibold"><?php echo $proyecto['grupo']; ?> - <?php echo $proyecto['materia']; ?></p>
                    </div>
                </div>
                
                <!-- Navigation Menu -->
                <nav class="hidden lg:flex items-center gap-2">
                    <a href="#inicio" class="px-5 py-2 rounded-lg text-gray-700 hover:text-emerald-600 font-semibold hover:bg-emerald-50 transition">Inicio</a>
                    <a href="#unidades" class="px-5 py-2 rounded-lg text-gray-700 hover:text-emerald-600 font-semibold hover:bg-emerald-50 transition">Unidades</a>
                    <a href="#sobre" class="px-5 py-2 rounded-lg text-gray-700 hover:text-emerald-600 font-semibold hover:bg-emerald-50 transition">Acerca de</a>
                    <a href="#contacto" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-green-700 text-white font-bold shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all">
                        Contacto
                    </a>
                </nav>
                
                <button id="mobileMenuBtn" class="lg:hidden text-emerald-600 p-2">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden lg:hidden mt-4 pt-4 border-t border-emerald-100">
                <div class="space-y-2">
                    <a href="#inicio" class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-emerald-50 font-semibold">Inicio</a>
                    <a href="#unidades" class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-emerald-50 font-semibold">Unidades</a>
                    <a href="#sobre" class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-emerald-50 font-semibold">Acerca de</a>
                    <a href="#contacto" class="block px-4 py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-green-700 text-white font-bold text-center">Contacto</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Welcome Section -->
    <section id="inicio" class="py-20 px-6 lg:px-8 bg-pattern">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <div class="inline-block bg-gradient-to-r from-emerald-500 to-green-700 text-white px-6 py-3 rounded-full font-bold mb-6 shadow-lg pulse-glow">
                    🎓 Portafolio Académico
                </div>
                <h2 class="text-5xl lg:text-7xl font-black text-gray-900 mb-6 leading-tight">
                    Desarrollo Web<br/>
                    <span class="gradient-text">Orientado a Servicios</span>
                </h2>
                <p class="text-xl lg:text-2xl text-gray-600 max-w-4xl mx-auto leading-relaxed mb-8">
                    Este portafolio presenta las evidencias del desarrollo de una aplicación web orientada a servicios, 
                    aplicando conceptos de <strong>arquitectura SOA</strong>, uso de <strong>APIs</strong>, y estándares 
                    como <strong>REST</strong>, <strong>SOAP</strong>, y <strong>XML</strong>.
                </p>
                
                <div class="grid md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                    <div class="bg-white rounded-2xl p-6 shadow-xl border-2 border-emerald-200 hover-lift">
                        <div class="text-5xl mb-4">🎯</div>
                        <h3 class="font-black text-gray-900 mb-2">Propósito</h3>
                        <p class="text-gray-600">Demostrar competencias en desarrollo web orientado a servicios</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-xl border-2 border-emerald-200 hover-lift">
                        <div class="text-5xl mb-4">📚</div>
                        <h3 class="font-black text-gray-900 mb-2">Contenido</h3>
                        <p class="text-gray-600">4 unidades con teoría, práctica y proyectos implementados</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-xl border-2 border-emerald-200 hover-lift">
                        <div class="text-5xl mb-4">🚀</div>
                        <h3 class="font-black text-gray-900 mb-2">Objetivo</h3>
                        <p class="text-gray-600">Crear aplicaciones web robustas con arquitectura SOA</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Units Section -->
    <section id="unidades" class="py-24 px-6 lg:px-8 bg-gradient-to-br from-gray-50 to-emerald-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-20">
                <div class="inline-block bg-emerald-100 text-emerald-700 px-6 py-3 rounded-full font-bold mb-6">
                    📖 CONTENIDO DEL CURSO
                </div>
                <h2 class="text-5xl lg:text-6xl font-black text-gray-900 mb-6">
                    Unidades de <span class="gradient-text">Aprendizaje</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Explora cada unidad para descubrir los conceptos, prácticas y proyectos desarrollados
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-8">
                <?php foreach ($unidades as $unidad): ?>
                <div class="group bg-white rounded-3xl overflow-hidden shadow-xl hover-lift card-shine border-4 border-transparent hover:border-emerald-300 transition-all">
                    <div class="bg-gradient-to-br <?php echo $unidad['color']; ?> p-8 relative">
                        <div class="absolute top-4 right-4 text-8xl opacity-20"><?php echo $unidad['icono']; ?></div>
                        <div class="text-6xl mb-4 relative z-10"><?php echo $unidad['icono']; ?></div>
                        <div class="text-white font-black text-xl mb-2 relative z-10">UNIDAD <?php echo $unidad['numero']; ?></div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-black text-gray-900 mb-4 group-hover:text-emerald-600 transition">
                            <?php echo $unidad['titulo']; ?>
                        </h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            <?php echo $unidad['descripcion']; ?>
                        </p>
                        <a href="<?php echo $unidad['enlace']; ?>" class="inline-flex items-center gap-2 px-8 py-4 rounded-xl bg-gradient-to-r <?php echo $unidad['color']; ?> text-white font-bold shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all">
                            Explorar Unidad
                            <svg class="w-5 h-5 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="sobre" class="py-24 px-6 lg:px-8 bg-white">
        <div class="max-w-5xl mx-auto">
            <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-3xl p-12 border-4 border-emerald-200 shadow-2xl">
                <div class="text-center mb-12">
                    <div class="text-6xl mb-4">👨‍💻</div>
                    <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-4">
                        Acerca de <span class="gradient-text">Este Portafolio</span>
                    </h2>
                </div>
                
                <div class="grid md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h3 class="font-black text-emerald-700 mb-4 text-xl">📋 Información del Proyecto</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3">
                                <span class="text-emerald-500 font-bold">•</span>
                                <span><strong>Alumno:</strong> <?php echo $proyecto['alumno']; ?></span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-emerald-500 font-bold">•</span>
                                <span><strong>Carrera:</strong> <?php echo $proyecto['carrera']; ?></span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-emerald-500 font-bold">•</span>
                                <span><strong>Grupo:</strong> <?php echo $proyecto['grupo']; ?></span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-emerald-500 font-bold">•</span>
                                <span><strong>Materia:</strong> <?php echo $proyecto['materia']; ?></span>
                            </li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="font-black text-emerald-700 mb-4 text-xl">🎯 Objetivos de Aprendizaje</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start gap-3">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Dominar arquitecturas SOA</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Implementar APIs REST y SOAP</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Desarrollar aplicaciones web híbridas</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Desplegar servicios en producción</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 border-2 border-emerald-200">
                    <p class="text-gray-700 leading-relaxed text-center">
                        <strong class="text-emerald-700">💡 Nota:</strong> Este portafolio documenta el proceso de aprendizaje 
                        y aplicación práctica de conceptos de desarrollo web orientado a servicios, incluyendo teoría, 
                        ejercicios prácticos y proyectos reales implementados durante el curso.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contacto" class="py-24 px-6 lg:px-8 bg-gradient-to-br from-emerald-600 via-green-700 to-emerald-800">
        <div class="max-w-4xl mx-auto text-center">
            <div class="text-6xl mb-6">📬</div>
            <h2 class="text-5xl lg:text-6xl font-black text-white mb-6">
                ¿Tienes alguna <span class="text-emerald-200">Pregunta?</span>
            </h2>
            <p class="text-xl text-emerald-100 mb-12 max-w-2xl mx-auto">
                Si deseas conocer más sobre este proyecto o tienes dudas sobre el contenido, no dudes en contactarme
            </p>
            
            <div class="bg-white rounded-3xl p-10 shadow-2xl">
                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div class="flex items-center gap-4 p-6 bg-emerald-50 rounded-2xl border-2 border-emerald-200">
                        <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-green-700 rounded-xl flex items-center justify-center text-2xl shadow-lg">
                            📧
                        </div>
                        <div class="text-left">
                            <div class="font-bold text-gray-600 text-sm">Email</div>
                            <a href="mailto:willest@universidad.edu" class="text-emerald-600 font-black hover:text-emerald-700">willest@universidad.edu</a>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 p-6 bg-emerald-50 rounded-2xl border-2 border-emerald-200">
                        <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-green-700 rounded-xl flex items-center justify-center text-2xl shadow-lg">
                            🐱
                        </div>
                        <div class="text-left">
                            <div class="font-bold text-gray-600 text-sm">GitHub</div>
                            <a href="#" class="text-emerald-600 font-black hover:text-emerald-700">github.com/willest</a>
                        </div>
                    </div>
                </div>
                
                <a href="mailto:willest@universidad.edu" class="inline-block px-10 py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-green-700 text-white font-black text-lg shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all">
                    Enviar Mensaje 📨
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-green-700 flex items-center justify-center text-white font-black text-xl shadow-lg">
                            W
                        </div>
                        <span class="text-2xl font-black gradient-text"><?php echo $proyecto['alumno']; ?></span>
                    </div>
                    <p class="text-gray-400">
                        <?php echo $proyecto['carrera']; ?><br/>
                        <?php echo $proyecto['grupo']; ?>
                    </p>
                </div>
                
                <div>
                    <h4 class="font-black text-emerald-400 mb-4">Universidad</h4>
                    <p class="text-gray-400">
                        <?php echo $proyecto['universidad']; ?><br/>
                        <?php echo $proyecto['cuatrimestre']; ?>
                    </p>
                </div>
                
                <div>
                    <h4 class="font-black text-emerald-400 mb-4">Materia</h4>
                    <p class="text-gray-400">
                        <?php echo $proyecto['materia']; ?>
                    </p>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-400">
                    © <?php echo $proyecto['año']; ?> <span class="gradient-text font-black"><?php echo $proyecto['alumno']; ?></span> - 
                    Todos los derechos reservados
                </p>
                <p class="text-gray-500 mt-2 text-sm">
                    Portafolio Académico | <?php echo $proyecto['materia']; ?>
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    mobileMenu.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>