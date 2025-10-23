<?php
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
    <link href="style.css" rel="stylesheet">

</head>

<body>
    <h1 class="logo">VIDA DIVA ✨</h1>
    <div class="contenido-flex">
        <!-- ================== NAVEGACIÓN DE PESTAÑAS ================== -->
        <ul class="nav nav-tabs" id="divaTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="habitacion-tab" data-bs-toggle="tab" data-bs-target="#habitacion" type="button" role="tab">Mi habitación</button>
            </li>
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
        <div class="container-fluid">
            <!-- CONTENEDOR PRINCIPAL -->
            <div class="main-wrapper">

                <div class="tab-content mt-3" id="divaTabsContent">
                    <!-- ================== INICIO PESTAÑA MI HABITACIÓN ================== -->
                    <div class="tab-pane fade" id="habitacion" role="tabpanel">
                        <div class="contenido-tab sin-padding position-relative" style="overflow: hidden;">
                            <!-- Imagen de la habitación -->
                            <img id="img-habitacion" src="img/background.png" alt="Mi habitación"
                                style="width: 100%; transition: 0.4s;">

                            <!-- Zona interactiva del armario -->
                            <div id="zona-armario"
                                style="position: absolute; top: 17%; left: 31.5%; width: 14%; height: 45%; cursor: pointer;"
                                title="Mi armario">
                            </div>
                        </div>
                    </div>


                    <!-- ================== INICIO PESTAÑA JUEGO ================== -->
                    <div class="tab-pane fade show active juego-tab" id="juego" role="tabpanel">
                        <div class="contenido-tab sin-padding position-relative">
                            <div id="selector-capitulos" class="capitulos-grid">
                                <div class="capitulo-card" onclick="iniciarCapitulo(1)">
                                    <h3>Capítulo 1</h3>
                                    <p>Miradas en la uni</p>
                                </div>

                                <div class="capitulo-card bloqueado" onclick="iniciarCapitulo(2)">
                                    <h3>Capítulo 2</h3>
                                    <p> Cartel de fiesta </p>
                                    <div class="candado">🔒</div>
                                </div>

                                <div class="capitulo-card bloqueado" onclick="iniciarCapitulo(3)">
                                    <h3>Capítulo 3</h3>
                                    <p> Ir de compras </p>
                                    <div class="candado">🔒</div>
                                </div>

                                <div class="capitulo-card bloqueado" onclick="iniciarCapitulo(4)">
                                    <h3>Capítulo 4</h3>
                                    <p>Ir a la fiesta</p>
                                    <div class="candado">🔒</div>
                                </div>
                            </div>

                            <div id="escena-juego" class="imagen-juego d-none"></div>
                        </div>
                    </div>


                    <!-- ================== INICIO PESTAÑA CLOSET ================== -->
                    <div class="tab-pane fade" id="closet" role="tabpanel">
                        <div class="contenido-tab fondo-blanco closet-container">

                            <!-- Vista del avatar -->
                            <div class="closet-avatar">
                                <img id="avatar-preview" src="img/cnudediva1.png" alt="Avatar" class="avatar-preview">
                            </div>

                            <!-- Controles para vestir -->
                            <div class="closet-controls">
                                <div class="mb-3">
                                    <button class="btn-custom" onclick="mostrarCategoria('tops')">Tops</button>
                                    <button class="btn-custom" onclick="mostrarCategoria('bottoms')">Bottoms</button>
                                    <button class="btn-custom" onclick="mostrarCategoria('shoes')">Zapatos</button>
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
                                    <!-- Tops 5-10 bloqueados -->
                                    <button class="btn-ropa locked" data-top="img/top5.png">
                                        <img src="img/top5.png" alt="Top 5">
                                    </button>
                                    <button class="btn-ropa locked" data-top="img/top6.png">
                                        <img src="img/top6.png" alt="Top 6">
                                    </button>
                                    <button class="btn-ropa locked" data-top="img/top7.png">
                                        <img src="img/top7.png" alt="Top 7">
                                    </button>
                                    <button class="btn-ropa locked" data-top="img/top8.png">
                                        <img src="img/top8.png" alt="Top 8">
                                    </button>
                                    <button class="btn-ropa locked" data-top="img/top9.png">
                                        <img src="img/top9.png" alt="Top 9">
                                    </button>
                                    <button class="btn-ropa locked" data-top="img/top10.png">
                                        <img src="img/top10.png" alt="Top 10">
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
                                    <button class="btn-ropa btn-bottom bottom-locked" data-bottom="img/bottom5.png">
                                        <img src="img/bottom5.png" alt="Bottom 5">
                                    </button>
                                    <button class="btn-ropa btn-bottom bottom-locked" data-bottom="img/bottom6.png">
                                        <img src="img/bottom6.png" alt="Bottom 6">
                                    </button>
                                    <button class="btn-ropa btn-bottom bottom-locked" data-bottom="img/bottom7.png">
                                        <img src="img/bottom7.png" alt="Bottom 7">
                                    </button>
                                    <button class="btn-ropa btn-bottom bottom-locked" data-bottom="img/bottom8.png">
                                        <img src="img/bottom8.png" alt="Bottom 8">
                                    </button>
                                    <button class="btn-ropa btn-bottom bottom-locked" data-bottom="img/bottom9.png">
                                        <img src="img/bottom9.png" alt="Bottom 9">
                                    </button>
                                    <button class="btn-ropa btn-bottom bottom-locked" data-bottom="img/bottom10.png">
                                        <img src="img/bottom10.png" alt="Bottom 10">
                                    </button>
                                </div>

                                <!-- Opciones de zapatos -->
                                <div id="opciones-shoes" class="opciones-ropa d-none">
                                    <button class="btn-ropa" onclick="elegirPrenda('shoes', 'img/shoes.png')">
                                        <img src="img/shoes.png" alt="Zapato 1">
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
        </div>

        <!-- ================== PROTAGONISTA ================== -->
        <img id="protagonist" src="img/estandar.gif" alt="Protagonista" class="protagonist-img">

        <!-- ================== AUDIO ================== -->
        <audio id="musicPlayer" preload="auto"></audio>

        <!-- ================== PUBLICIDAD ================== -->
        <div class="publicidad-banner">
            <img src="img/pub4.png" alt="Publicidad" class="img-publicidad">
        </div>

        <!-- ================== FOOTER ================== -->
        <footer>
            &copy; 2025 Vida Diva | Todos los derechos reservados.
        </footer>


        <!-- ================== SCRIPTS ================== -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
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
                    nombre: "Independent Woman - Destiny's Child",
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
                }
            ];

            let indiceActual = 0;
            const player = document.getElementById("musicPlayer");
            const volumenInput = document.querySelector('input[type="range"]');
            const nombreCancion = document.getElementById("nombreCancion");

            window.addEventListener("DOMContentLoaded", () => {
                if (localStorage.getItem("ropaTiendaDesbloqueada") === "true") {
                    desbloquearTopsTienda();
                    desbloquearBottomsTienda();
                }
                desbloquearCapitulosDesdeStorage();
                cargarCancion(indiceActual);
                player.volume = volumenInput.value / 100;
                player.play();
                player.addEventListener("ended", nextSong);
            });
            desbloquearCapitulosDesdeStorage();

            volumenInput.addEventListener("input", () => {
                player.volume = volumenInput.value / 100;
            });

            function cargarCancion(indice) {
                player.src = canciones[indice].ruta;
                nombreCancion.textContent = canciones[indice].nombre;
            }

            function togglePlay() {
                if (player.paused) player.play();
                else player.pause();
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
            if (localStorage.getItem("ropaTiendaDesbloqueada") === "true") {
                desbloquearTopsTienda();
                desbloquearBottomsTienda();
            }
            // ==================== CLOSET ====================
            // Funciones del CLOSET
            let topActual = null;
            let bottomActual = null;
            let shoesActual = null;

            function mostrarCategoria(tipo) {
                // Ocultar todos
                const categorias = ['opciones-tops', 'opciones-bottoms', 'opciones-shoes'];
                categorias.forEach(id => {
                    document.getElementById(id).classList.add('d-none');
                });

                // Mostrar solo la seleccionada
                if (tipo === 'tops') {
                    document.getElementById('opciones-tops').classList.remove('d-none');
                } else if (tipo === 'bottoms') {
                    document.getElementById('opciones-bottoms').classList.remove('d-none');
                } else if (tipo === 'shoes') {
                    document.getElementById('opciones-shoes').classList.remove('d-none');
                }
            }

            function elegirPrenda(tipo, ruta) {
                console.log("Elegir prenda:", tipo, ruta);
                if (tipo === 'top') {
                    topActual = ruta;
                } else if (tipo === 'bottom') {
                    bottomActual = ruta;
                } else if (tipo === 'shoes') {
                    shoesActual = ruta;
                }
                actualizarAvatarPreview();
            }

            function actualizarAvatarPreview() {
                const base = 'img/cnudediva1.png'; // Base sin ropa
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const baseImg = new Image();
                baseImg.src = base;

                baseImg.onload = () => {
                    canvas.width = baseImg.width;
                    canvas.height = baseImg.height;
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(baseImg, 0, 0);

                    // Lista ordenada de prendas que se van a dibujar
                    const prendas = [];

                    if (shoesActual) prendas.push(shoesActual);
                    if (bottomActual) prendas.push(bottomActual);
                    if (topActual) prendas.push(topActual);

                    let i = 0;

                    function cargarPrenda() {
                        if (i >= prendas.length) {
                            document.getElementById('avatar-preview').src = canvas.toDataURL();
                            return;
                        }

                        const prendaImg = new Image();
                        prendaImg.src = prendas[i];
                        prendaImg.onload = () => {
                            ctx.drawImage(prendaImg, 0, 0);
                            i++;
                            cargarPrenda();
                        };
                    }

                    cargarPrenda();
                };
            }

            function guardarLook() {
                const imagenFinal = document.getElementById('avatar-preview').src;
                document.getElementById('protagonist').src = imagenFinal;
            }


            // Guarda el look final y lo aplica al personaje principal
            function guardarLook() {
                const preview = document.getElementById('avatar-preview').src;
                document.getElementById('protagonist').src = preview;
            }

            // ✅ Eliminado el código que ocultaba la protagonista en el closet

            // Armario: abrir/cerrar
            const zonaArmario = document.getElementById("zona-armario");
            const imagenHabitacion = document.getElementById("img-habitacion");

            zonaArmario.addEventListener("mouseenter", () => {
                imagenHabitacion.src = "img/habitacion_armario_abierto.png"; // imagen del armario abierto
            });

            zonaArmario.addEventListener("mouseleave", () => {
                imagenHabitacion.src = "img/background.png"; // vuelve al armario cerrado
            });

            zonaArmario.addEventListener("click", () => {
                const tabCloset = new bootstrap.Tab(document.querySelector('#closet-tab'));
                tabCloset.show();
            });

            function desbloquearTopsTienda() {
                const botones = document.querySelectorAll('.btn-ropa.locked');

                botones.forEach(btn => {
                    btn.classList.remove('locked');
                    btn.style.opacity = "1";
                    btn.style.pointerEvents = "auto";

                    // Asegura que el click funcione tras desbloquear
                    btn.addEventListener('click', () => {
                        const ruta = btn.dataset.top;
                        elegirPrenda('top', ruta);
                    });
                });
            }

            function desbloquearBottomsTienda() {
                const botonesBottom = document.querySelectorAll('.btn-bottom.bottom-locked');

                botonesBottom.forEach(btn => {
                    const ruta = btn.dataset.bottom;
                    btn.classList.remove("bottom-locked");
                    btn.style.opacity = "1";
                    btn.style.pointerEvents = "auto";
                    btn.onclick = () => elegirPrenda("bottom", ruta);
                });
            }

            // ==================== JUEGO ====================
            let escenas = [];
            let escenaActual = 0;
            let puntos = 0;
            let capituloActual = 1;

            function iniciarCapitulo(num) {
                capituloActual = num;
                document.getElementById("selector-capitulos").classList.add("d-none");
                document.getElementById("escena-juego").classList.remove("d-none");

                if (num === 1) cargarCapitulo(escenasCap1, "img/uni.png");
                if (num === 2) cargarCapitulo(escenasCap2, "img/anunciofiesta.png");
                if (num === 3) cargarCapitulo(escenasCap3, "img/mall.png");
                if (num === 4) cargarCapitulo(escenasCap4, "img/fiesta-final.png");
            }

            function cargarCapitulo(escenasCap, fondo) {
                escenas = escenasCap;
                escenaActual = 0;
                const escenaDiv = document.getElementById("escena-juego");
                escenaDiv.innerHTML = `
 <img id="fondo-escena" src="${fondo}" class="fondo-escena" alt="Fondo">
 <div class="personajes" id="personajes-container"></div>
 <div class='puntos-display' id='contadorPuntos'>Puntos: ${puntos}</div>
 <div class='cuadro-dialogo-estilo'>
 <div class='dialogo-burbuja'>
 <img src='img/Divafrontal.gif' class='cara-redonda' alt='Protagonista'>
 </div>
 <div class='dialogo-texto'>
 <p id='texto-dialogo'></p>
 <div class='opciones' id='opciones-dialogo'></div>
 </div>
 </div>`;
                mostrarEscena();
            }

            function mostrarEscena() {
                const escena = escenas[escenaActual];
                if (escena.fondo) {
                    document.getElementById("fondo-escena").src = escena.fondo;
                }
                document.getElementById("texto-dialogo").innerHTML = `<strong>${escena.quien}:</strong> ${escena.texto}`;
                const contenedor = document.getElementById("personajes-container");
                contenedor.innerHTML = "";

                if (escena.quien === "Jennyfer") contenedor.innerHTML = "<img src='img/JennyferFrontal.png' class='personaje-jennyfer'>";
                if (escena.quien === "Axel") contenedor.innerHTML = "<img src='img/axel.png' class='personaje-axel'>";

                const opcionesDiv = document.getElementById("opciones-dialogo");
                opcionesDiv.innerHTML = "";
                escena.opciones.forEach((op, i) => {
                    const btn = document.createElement("button");
                    btn.className = "btn btn-custom";
                    btn.textContent = op.texto;
                    btn.onclick = () => elegirOpcion(i);
                    opcionesDiv.appendChild(btn);
                });
            }
            let volverDelCloset = false;
            const puntosMinimosPorCapitulo = {
                1: 5,
                2: 10,
                3: 15,
                4: 20
            };

            function elegirOpcion(indice) {
                const opcion = escenas[escenaActual].opciones[indice];
                puntos += opcion.puntos;
                document.getElementById("contadorPuntos").textContent = `Puntos: ${puntos}`;
                // 👉 Si esta opción desbloquea tops tienda
                if (opcion.desbloquearTienda) {
                    localStorage.setItem("ropaTiendaDesbloqueada", true);
                    desbloquearTopsTienda();
                    desbloquearBottomsTienda();

                }
                // Si hay que ir al closet, lo marcamos y cambiamos de pestaña
                if (opcion.irAlCloset) {
                    desbloquearTopsTienda();
                    desbloquearBottomsTienda();
                    volverDelCloset = true; // 🔁 marcar que tenemos que volver
                    const tabCloset = new bootstrap.Tab(document.querySelector('#closet-tab'));
                    tabCloset.show();
                    return; // ⛔ detenemos por ahora
                }

                escenaActual++;
                if (escenaActual < escenas.length) {
                    mostrarEscena();
                } else {
                    const puntosMinimos = puntosMinimosPorCapitulo[capituloActual];
                    if (puntos >= puntosMinimos) {

                        const siguiente = capituloActual + 1;
                        localStorage.setItem("puntosAcumulados", puntos);
                        localStorage.setItem(`capitulo${siguiente}_desbloqueado`, true);
                        if (siguiente <= 4) localStorage.setItem(`capitulo${siguiente}_desbloqueado`, true);
                        fetch("actualizar_progreso.php", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/x-www-form-urlencoded"
                            },
                            body: `nivel=${siguiente}&puntos=${puntos}`
                        });
                        if (capituloActual === 4) {
                            // Mostrar pantalla final solo si estamos en el capítulo 4
                            document.getElementById("escena-juego").innerHTML = `
 <div style="
 background-image: url('img/corazonmorado.jpg'); 
 background-size: cover; 
 background-position: center;
 width: 100%;
 height: 600px;
 display: flex;
 flex-direction: column;
 justify-content: center;
 align-items: center;
 text-align: center;
 color: #fff;
 font-family: 'Berkshire Swash', cursive;
 padding: 30px;
 box-shadow: inset 0 0 200px rgba(0,0,0,0.6);
 ">
 <div style="background-color: rgba(0,0,0,0.6); padding: 30px; border-radius: 20px;">
 <h2 style="font-size: 2.5rem;">✨ ¡Fin del juego! ✨</h2>
 <p style="font-size: 1.5rem;">Has experimentado la <strong>vida diva</strong> 💖</p>
 <button class="btn btn-custom mt-3" onclick="location.reload()">Volver al menú</button>
 </div>
 </div>
 `;
                        } else {
                            document.getElementById("escena-juego").innerHTML = `
 <div class='puntos-display'>Total puntos: ${puntos}</div>
 <div class='cuadro-dialogo-estilo'>
 <p><strong>¡Nivel ${capituloActual} superado! 💖</strong><br>¡Vamos al siguiente capítulo!</p>
 <button class='btn btn-custom' onclick='iniciarCapitulo(${siguiente})'>Siguiente capítulo</button>
 <button class='btn btn-custom' onclick='location.reload()'>Volver al menú</button>
 </div>`;
                        }

                    } else {
                        document.getElementById("escena-juego").innerHTML = `
 <div class='puntos-display'>Total puntos: ${puntos}</div>
 <div class='cuadro-dialogo-estilo'>
 <p><strong>No has llegado al total de puntos suficientes 😢</strong><br>
 Inténtalo otra vez con más confianza 💋</p>
 <button class='btn btn-custom' onclick='location.reload()'>Intentar de nuevo</button>
 </div>`;
                    }
                }
            }

            const escenasCap1 = [{
                    texto: "Último día de clase. Estoy agotada, pero algo me dice que este verano va a ser distinto.",
                    quien: "Diva",
                    opciones: [{
                            texto: "Me lo voy a tomar con calma. Me lo merezco.",
                            puntos: 1
                        },
                        {
                            texto: "Ugh, ya quiero irme de aquí.",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "¿Viste a Axel hoy? Estaba increíble con esa chaqueta negra.",
                    quien: "Jennyfer",
                    opciones: [{
                            texto: "No lo he mirado mucho… bueno sí.",
                            puntos: 2
                        },
                        {
                            texto: "No me interesa ese tipo.",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "¡Axel se cruza por el pasillo y te mira fijamente por unos segundos!",
                    quien: "Axel",
                    opciones: [{
                            texto: "Le devuelvo la mirada y sonrío.",
                            puntos: 2
                        },
                        {
                            texto: "Me hago la que estoy viendo el móvil.",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "Ven un cartel: “¡Fiesta de fin de exámenes!”",
                    quien: "Diva",
                    fondo: "img/anunciofiesta.png", // 👈 nueva propiedad
                    opciones: [{
                            texto: "Ni loca me la pierdo.",
                            puntos: 2
                        },
                        {
                            texto: "Hmm... No es mi estilo.",
                            puntos: 0
                        }
                    ]
                }
            ];

            const escenasCap2 = [{
                    texto: "¡Tenemos que ir a esa fiesta, Además... he oído que Axel irá.",
                    quien: "Jennyfer",
                    opciones: [{
                            texto: "¿De verdad? Bueno... puede ser divertido.",
                            puntos: 2
                        },
                        {
                            texto: "No creo que sea buena idea.",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "No sé si me siento lista para eso.",
                    quien: "Diva",
                    opciones: [{
                            texto: "Pero tal vez me viene bien despejarme.",
                            puntos: 2
                        },
                        {
                            texto: "Prefiero quedarme en casa.",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "¡Vamos! Quiero que brilles. Te lo mereces.",
                    quien: "Jennyfer",
                    opciones: [{
                            texto: "Gracias amiga, eres la mejor.",
                            puntos: 2
                        },
                        {
                            texto: "Tampoco es para tanto...",
                            puntos: 0
                        }
                    ]
                }
            ];

            const escenasCap3 = [{
                    texto: "Hoy es el gran día. Jennyfer y yo vinimos al mall a buscar el outfit perfecto.",
                    quien: "Diva",
                    opciones: [{
                            texto: "Quiero que mi look diga: 'llegué para brillar'.",
                            puntos: 2
                        },
                        {
                            texto: "Solo quiero pasar desapercibida.",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "¡Mira esta tienda! Tiene ropa muy diva.",
                    quien: "Jennyfer",
                    fondo: "img/tiendadiva.png",
                    opciones: [{
                            texto: "¡Lo amo! Vamos a ver qué ropa tienen.",
                            puntos: 2,
                            irAlCloset: true,
                            desbloquearTienda: true
                        },
                        {
                            texto: "Demasiado rosa... paso.",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "Axel aparece entre la gente. Jennyfer te empuja con una sonrisa.",
                    quien: "Narradora",
                    fondo: "img/mall2.png",
                    opciones: [{
                            texto: "¡Hola Axel! Qué sorpresa verte aquí.",
                            puntos: 2
                        },
                        {
                            texto: "*te haces la que no lo ves*",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "Hola chicas, ¡qué coincidencia! ¿Vendréis a la fiesta mañana?",
                    quien: "Axel",
                    fondo: "img/mall2.png",
                    opciones: [{
                            texto: "¡Seguro que sí, lo pasaremos bomba!",
                            puntos: 2
                        },
                        {
                            texto: "No sé… no estoy segura.",
                            puntos: 0
                        }
                    ]
                }
            ];


            const escenasCap4 = [{
                    texto: "La música retumba. Las luces te ciegan. Axel te busca con la mirada.",
                    quien: "Narradora",
                    opciones: [{
                            texto: "Camino hacia él, segura y brillante.",
                            puntos: 2
                        },
                        {
                            texto: "Me escondo tras una planta.",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "Axel: Me alegra que vinieras.",
                    quien: "Axel",
                    opciones: [{
                            texto: "No podía perdérmelo. Quería verte.",
                            puntos: 2
                        },
                        {
                            texto: "Vine por mi amiga, la verdad.",
                            puntos: 0
                        }
                    ]
                },
                {
                    texto: "Bailáis juntos bajo las luces, como en una escena de película.",
                    quien: "Narradora",
                    fondo: "img/disco.png",
                    opciones: [{
                            texto: "Esto es un sueño hecho realidad.",
                            puntos: 2
                        },
                        {
                            texto: "Seguro esto es solo un juego.",
                            puntos: 0
                        }
                    ]
                }
            ];

            function desbloquearCapitulosDesdeStorage() {
                for (let i = 2; i <= 4; i++) {
                    if (localStorage.getItem(`capitulo${i}_desbloqueado`)) {
                        const card = document.querySelector(`[onclick="iniciarCapitulo(${i})"]`);
                        if (card) {
                            card.classList.remove("bloqueado");
                            const candado = card.querySelector(".candado");
                            if (candado) candado.remove();
                        }
                    }
                }
            }
            window.addEventListener("DOMContentLoaded", desbloquearCapitulosDesdeStorage);


            document.querySelector('#juego-tab').addEventListener('click', () => {
                if (volverDelCloset) {
                    volverDelCloset = false;
                    escenaActual++;
                    if (escenaActual < escenas.length) {
                        mostrarEscena();
                    } else {
                        finalizarCapitulo(); // si no tienes esta función, puedes poner mostrar mensaje de fin
                    }
                }
            });
        </script>

</body>

</html>