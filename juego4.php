<?
// este codigo de rabab en 23-04-2025
// ================== INICIO: CONFIGURACIÓN Y CONEXIÓN ==================
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "novela_visual");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$usuario = $_SESSION["usuario"];
$nivel = 1;
$puntos = 0;
$tiempo = 0;

$sql = "SELECT nivel, puntos, tiempo_jugado FROM progreso_juego WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($nivel, $puntos, $tiempo);
    $stmt->fetch();
}

$stmt->close();
$conn->close();
// ================== FIN: CONFIGURACIÓN Y CONEXIÓN ==================
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Vida Diva - Juego</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Berkshire+Swash&display=swap" rel="stylesheet">
    <link href="style2.css" rel="stylesheet">

</head>

<body>
    <h1 class="logo">VIDA DIVA ✨</h1>
    <div class="contenido-flex">

        <!-- CONTENEDOR PRINCIPAL -->
        <div class="main-wrapper">


            <!-- ================== NAVEGACIÓN DE PESTAÑAS ================== -->
            <ul class="nav nav-tabs" id="divaTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="juego-tab" data-bs-toggle="tab" data-bs-target="#juego" type="button" role="tab">Juego</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="closet-tab" data-bs-toggle="tab" data-bs-target="#closet" type="button" role="tab">Closet</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="ajustes-tab" data-bs-toggle="tab" data-bs-target="#ajustes" type="button" role="tab">Ajustes</button>
                </li>
            </ul>

            <div class="tab-content mt-3" id="divaTabsContent">
                <!-- ================== INICIO PESTAÑA JUEGO ================== -->
                <!-- ================== INICIO PESTAÑA JUEGO ================== -->
                <div class="tab-pane fade show active" id="juego" role="tabpanel">
                    <div class="contenido-tab sin-padding">
                        <div class="imagen-juego" id="escena-juego">
                            <!-- La escena se renderiza aquí -->
                        </div>
                    </div>
                </div>


                <!-- ================== INICIO PESTAÑA CLOSET ================== -->
                <div class="tab-pane fade" id="closet" role="tabpanel">
                    <div class="contenido-tab fondo-blanco closet-container">

                        <!-- Vista del avatar -->
                        <div class="closet-avatar" style="position: relative;">
                            <img id="avatar-preview" src="img/nudediva.png" alt="Avatar" class="avatar-preview">
                            <img id="avatar-zapatos" src="" alt="Zapatos" class="avatar-preview d-none" style="position: absolute; top: 0; left: 0;">
                        </div>

                        <!-- Controles para vestir -->
                        <div class="closet-controls">
                            <div class="mb-3">
                                <button class="btn-custom" onclick="mostrarCategoria('tops')">Tops</button>
                                <button class="btn-custom" onclick="mostrarCategoria('bottoms')">Bottoms</button>
                                <button class="btn-custom" onclick="mostrarCategoria('zapatos')">Zapatos</button>
                            </div>

                            <!-- Opciones de tops -->
                            <div id="opciones-tops" class="opciones-ropa d-none">
                                <button class="btn-ropa" onclick="elegirPrenda('top', 'img/top1.png')">
                                    <img src="img/top1.png" alt="Top 1">
                                </button>
                                <button class="btn-ropa" onclick="elegirPrenda('top', 'img/top2.png')">
                                    <img src="img/top2.png" alt="Top 2">
                                </button>
                                <button class="btn-ropa" onclick="elegirPrenda('top', 'img/top3.png')">
                                    <img src="img/top3.png" alt="Top 3">
                                </button>
                                <button class="btn-ropa" onclick="elegirPrenda('top', 'img/top4.png')">
                                    <img src="img/top4.png" alt="Top 4">
                                </button>
                                <button class="btn-ropa" onclick="elegirPrenda('top', 'img/top5.png')">
                                    <img src="img/top5.png" alt="Top 5">
                                </button>
                            </div>

                            <!-- Opciones de bottoms -->
                            <div id="opciones-bottoms" class="opciones-ropa d-none">
                                <button class="btn-ropa" onclick="elegirPrenda('bottom', 'img/bottom1.png')">
                                    <img src="img/bottom1.png" alt="Bottom 1">
                                </button>
                                <button class="btn-ropa" onclick="elegirPrenda('bottom', 'img/bottom2.png')">
                                    <img src="img/bottom2.png" alt="Bottom 2">
                                </button>
                                <button class="btn-ropa" onclick="elegirPrenda('bottom', 'img/bottom3.png')">
                                    <img src="img/bottom3.png" alt="Bottom 3">
                                </button>
                                <button class="btn-ropa" onclick="elegirPrenda('bottom', 'img/bottom4.png')">
                                    <img src="img/bottom4.png" alt="Bottom 4">
                                </button>
                                <button class="btn-ropa" onclick="elegirPrenda('bottom', 'img/bottom5.png')">
                                    <img src="img/bottom5.png" alt="Bottom 5">
                                </button>
                            </div>

                            <!-- Opciones de Zapatos -->
                            <div id="opciones-zapatos" class="opciones-ropa d-none">
                                <button class="btn-ropa" onclick="elegirPrenda('zapatos', 'img/shoes.png')">
                                    <img src="img/shoes.png" alt="Zapatos 1">
                                </button>
                            </div>

                            <!-- Botón guardar -->
                            <button class="btn-guardar mt-4" onclick="guardarLook()">Guardar Look</button>
                        </div>
                    </div>
                </div>


                <!-- ================== INICIO PESTAÑA AJUSTES ================== -->
                <div class="tab-pane fade" id="ajustes" role="tabpanel">
                    <div class="contenido-tab fondo-blanco">
                        <p>Usuario: <strong><?php echo htmlspecialchars($usuario); ?></strong></p>
                        <p>Nivel: <strong><?php echo $nivel; ?></strong></p>
                        <p>Puntos: <strong><?php echo $puntos; ?></strong></p>
                        <p>Tiempo jugado: <strong><?php echo $tiempo; ?></strong> segundos</p>

                        <p>Volumen:</p>
                        <input type="range" class="form-range mb-3" min="0" max="100">

                        <p class="mt-4">Reproduciendo: <strong id="nombreCancion">...</strong></p>
                        <div class="mt-4">
                            <p><strong>Controles de música:</strong></p>
                            <div class="d-flex gap-2">
                                <button class="btn btn-custom" onclick="prevSong()">⏮ Anterior</button>
                                <button class="btn btn-custom" onclick="togglePlay()">⏯ Play / Pausa</button>
                                <button class="btn btn-custom" onclick="nextSong()">⏭ Siguiente</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================== PROTAGONISTA ================== -->
        <img id="protagonist" src="img/nudediva.png" alt="Protagonista" class="protagonist-img">

        <!-- ================== AUDIO ================== -->
        <audio id="musicPlayer" preload="auto"></audio>

        <!-- ================== DIV FINAL PUBLICIDAD ================== -->
        <div class="extra-content">
            <img src="img/publi2.webp" alt="Publicidad">
        </div>

        <!-- ================== FOOTER ================== -->
        <footer>
            &copy; 2025 Vida Diva ✨ | Todos los derechos reservados.
        </footer>


        <!-- ================== SCRIPTS ================== -->
        <!-- bootstrap script -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // FUNCIONES DE AJUSTES, CANCIONES Y MUSICA
            const canciones = [{
                    nombre: "Gimme More - Britney Spears",
                    ruta: "music/cancion1.mp3"
                },
                {
                    nombre: "Crazy In Love - Beyoncé",
                    ruta: "music/cancion2.mp3"
                },
                {
                    nombre: "Dontcha - Pussycat Dolls",
                    ruta: "music/cancion3.mp3"
                },
                {
                    nombre: "Fallin' - Alicia Keys",
                    ruta: "music/cancion4.mp3"
                },
                {
                    nombre: "Independent Woman  - Destiny's Child",
                    ruta: "music/cancion5.mp3"
                },
                {
                    nombre: "Lady Marmalade - Christina Aguilera, P!nk, Lil Kim",
                    ruta: "music/cancion6.mp3"
                },
                {
                    nombre: "Try Again - Aaliyah",
                    ruta: "music/cancion7.mp3"
                },
                {
                    nombre: "No Scrubs - TLC",
                    ruta: "music/cancion8.mp3"
                },
                {
                    nombre: "The Boy is Mine - Brandy & Monica",
                    ruta: "music/cancion9.mp3"
                },
            ];

            let indiceActual = 0;
            const player = document.getElementById("musicPlayer");
            const volumenInput = document.querySelector('input[type="range"]');
            const nombreCancion = document.getElementById("nombreCancion");

            window.addEventListener("DOMContentLoaded", () => {
                cargarCancion(indiceActual);
                player.volume = volumenInput.value / 100;
                player.play();
                player.addEventListener("ended", nextSong);
            });

            volumenInput.addEventListener("input", () => {
                player.volume = volumenInput.value / 100;
            });

            function cargarCancion(indice) {
                player.src = canciones[indice].ruta;
                nombreCancion.textContent = canciones[indice].nombre;
            }

            function togglePlay() {
                if (player.paused) {
                    player.play();
                } else {
                    player.pause();
                }
            }

            function nextSong() {
                indiceActual = (indiceActual + 1) % canciones.length;
                cargarCancion(indiceActual);
                player.play();
            }

            function prevSong() {
                indiceActual = (indiceActual - 1 + canciones.length) % canciones.length;
                cargarCancion(indiceActual);
                player.play();
            }
            // funciones del CLOSET !!!!!! CLOSET ROPA FUNCIONES ===================================
            function cambiarImagen(ruta) {
                document.getElementById('protagonist').src = ruta;
            }

            let topActual = null;
            let bottomActual = null;
            let zapatosActual = null;

            function mostrarCategoria(tipo) {
                document.getElementById('opciones-tops').classList.add('d-none');
                document.getElementById('opciones-bottoms').classList.add('d-none');
                document.getElementById('opciones-zapatos').classList.add('d-none');

                if (tipo === 'tops') {
                    document.getElementById('opciones-tops').classList.remove('d-none');
                } else if (tipo === 'bottoms') {
                    document.getElementById('opciones-bottoms').classList.remove('d-none');
                } else if (tipo === 'zapatos') {
                    document.getElementById('opciones-zapatos').classList.remove('d-none');
                }
            }

            function elegirPrenda(tipo, ruta) {
                if (tipo === 'top') {
                    topActual = ruta;
                } else if (tipo === 'bottom') {
                    bottomActual = ruta;
                } else if (tipo === 'zapatos') {
                    zapatosActual = ruta;
                }
                actualizarAvatarPreview();
            }

            function actualizarAvatarPreview() {
                const base = 'img/nudediva.png';
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');

                const baseImg = new Image();
                baseImg.src = base;
                baseImg.onload = () => {
                    canvas.width = baseImg.width;
                    canvas.height = baseImg.height;
                    ctx.drawImage(baseImg, 0, 0);

                    const imagesToLoad = [];

                    if (topActual) {
                        imagesToLoad.push(topActual);
                    }
                    if (bottomActual) {
                        imagesToLoad.push(bottomActual);
                    }
                    if (zapatosActual) {
                        imagesToLoad.push(zapatosActual);
                    }

                    cargarImagenes(imagesToLoad, ctx, () => {
                        document.getElementById('avatar-preview').src = canvas.toDataURL();
                    });
                };
            }

            function cargarImagenes(rutas, ctx, callback) {
                let cargadas = 0;

                rutas.forEach(ruta => {
                    const img = new Image();
                    img.src = ruta;
                    img.onload = () => {
                        ctx.drawImage(img, 0, 0);
                        cargadas++;
                        if (cargadas === rutas.length) {
                            callback();
                        }
                    };
                });
            }

            function guardarLook() {
                document.getElementById('protagonist').src = document.getElementById('avatar-preview').src;
            }

            // Asegura que solo una imagen esté visible
            const tabs = document.querySelectorAll('.nav-link');
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const isCloset = tab.getAttribute('data-bs-target') === '#closet';
                    document.getElementById('protagonist').style.display = isCloset ? 'none' : 'block';
                });
            });

            // SCRIPTS DE JUEGOOOO PESTAÑA JUEGO AQUI!!!!!!!!!!!!!!!!!!!!
            // JUEGO AQUI !!!!!!!!!!! !!!!!!!!! !!!!!!!!!!!!!!

            // sonido de los botones del cuadro de dialogo
            const sonidoBoton = new Audio('music/sonidoBoton2.mp3');
            sonidoBoton.volume = 1; // Asegúrate de que el volumen sea máximo

            document.addEventListener('DOMContentLoaded', function() {
                const botonesDialogo = document.querySelectorAll('.boton-dialogo');

                botonesDialogo.forEach(boton => {
                    boton.addEventListener('click', () => {
                        sonidoBoton.play();
                    });
                });
            });

            // 1er script
            const escenas = [{
                    fondo: "img/room.jpg",
                    personajes: [{
                        src: "img/DivaFrontal.png",
                        posicion: "centro"
                    }],
                    dialogo: "Diva: ¡Otro día para salir a devorar! Mmmm, me falta ropa ¿A dónde voy hoy a conseguirla?",
                    opciones: [{
                            texto: "Tiendas del barrio",
                            siguiente: 1
                        },
                        {
                            texto: "Centro comercial",
                            siguiente: null
                        } // futuro
                    ]
                },
                {
                    fondo: "img/tiendasDelBarrio.jpg",
                    personajes: [{
                        src: "img/DivaFrontal.png",
                        posicion: "izquierda"
                    }],
                    dialogo: "...",
                    opciones: [{
                        texto: "Continuar",
                        siguiente: 2
                    }]
                },
                {
                    fondo: "img/tiendasDelBarrio.jpg",
                    personajes: [{
                            src: "img/DivaFrontal.png",
                            posicion: "izquierda"
                        },
                        {
                            src: "img/JennyferFrontal.png",
                            posicion: "derecha"
                        }
                    ],
                    dialogo: `Jennyfer: OMG!!! Hola bestieee 😘<br>
              Diva: Omg holiiii!! 😘😘<br>
              Jennyfer: Holiii!!! uwu`,
                    opciones: [{
                        texto: "Ir de compras",
                        siguiente: 3
                    }]
                },
                {
                    fondo: "img/adentroTiendaBarrio.webp",
                    personajes: [{
                            src: "img/DivaFrontal.png",
                            posicion: "izquierda"
                        },
                        {
                            src: "img/JennyferFrontal.png",
                            posicion: "derecha"
                        }
                    ],
                    dialogo: "Estás dentro de la tienda. Aquí podrás elegir ropa nueva...",
                    opciones: [{
                        texto: "Abrir closet",
                        accion: () => document.querySelector('#closet-tab').click()
                    }]
                }
            ];

            let escenaActual = 0;

            function mostrarEscena(indice) {
                const escena = escenas[indice];
                escenaActual = indice;

                const contenedor = document.getElementById("escena-juego");
                // AQUI LOS BOTONES DEL DIALOGO, Y TODO EN GENERAL DENTRO DE "JUEGO"
                contenedor.innerHTML = `
    <img src="${escena.fondo}" class="fondo-escena">
    <div class="personajes">
        ${escena.personajes.map(p => `<img src="${p.src}" class="personaje ${p.posicion}">`).join("")}
    </div>
    <div class="cuadro-dialogo">
        <p>${escena.dialogo}</p>
        <div class="opciones">
        ${escena.opciones.map((op, i) => 
            //AQUI AGREGAMOS boton-dialogo PARA Q SUENE EL CLICK DEL BOTON
            `<button class="btn btn-custom boton-dialogo" onclick="manejarOpcion(${i})">${op.texto}</button>`
        ).join("")}
        </div>
    </div>
    `;
            }

            // función para manejar la opción seleccionada
            function manejarOpcion(indiceOpcion) {
                const opcion = escenas[escenaActual].opciones[indiceOpcion];
                if (opcion.siguiente !== null && opcion.siguiente !== undefined) {
                    mostrarEscena(opcion.siguiente);
                } else if (opcion.accion) {
                    opcion.accion();
                }
            }

            // al cargar la página, mostrar la primera escena
            document.addEventListener('DOMContentLoaded', () => {
                mostrarEscena(escenaActual);
            });
        </script>
</body>

</html>