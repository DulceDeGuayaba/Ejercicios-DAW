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
    <div class="closet-container">
        <div class="closet-avatar">
            <img id="avatar-preview" src="img/nudediva.png" alt="Avatar" class="avatar-preview">
        </div>

        <div class="closet-controls">
            <div class="mb-3">
                <button class="btn-custom" onclick="mostrarCategoria('tops')">Tops</button>
                <button class="btn-custom" onclick="mostrarCategoria('bottoms')">Bottoms</button>
            </div>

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
            </div>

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
            </div>

            <button class="btn-guardar mt-4" onclick="guardarLook()">Guardar Look</button>
        </div>
    </div>

    <script>
        function cambiarImagen(ruta) {
            document.getElementById('protagonist').src = ruta;
        }
        // funciones del CLOSET !!!!!!
        let topActual = null;
        let bottomActual = null;

        function mostrarCategoria(tipo) {
            document.getElementById('opciones-tops').classList.add('d-none');
            document.getElementById('opciones-bottoms').classList.add('d-none');

            if (tipo === 'tops') {
                document.getElementById('opciones-tops').classList.remove('d-none');
            } else {
                document.getElementById('opciones-bottoms').classList.remove('d-none');
            }
        }

        function elegirPrenda(tipo, ruta) {
            if (tipo === 'top') {
                topActual = ruta;
            } else if (tipo === 'bottom') {
                bottomActual = ruta;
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

                if (topActual) {
                    const topImg = new Image();
                    topImg.src = topActual;
                    topImg.onload = () => {
                        ctx.drawImage(topImg, 0, 0);
                        if (bottomActual) {
                            const bottomImg = new Image();
                            bottomImg.src = bottomActual;
                            bottomImg.onload = () => {
                                ctx.drawImage(bottomImg, 0, 0);
                                document.getElementById('avatar-preview').src = canvas.toDataURL();
                            };
                        } else {
                            document.getElementById('avatar-preview').src = canvas.toDataURL();
                        }
                    };
                } else if (bottomActual) {
                    const bottomImg = new Image();
                    bottomImg.src = bottomActual;
                    bottomImg.onload = () => {
                        ctx.drawImage(bottomImg, 0, 0);
                        document.getElementById('avatar-preview').src = canvas.toDataURL();
                    };
                } else {
                    document.getElementById('avatar-preview').src = canvas.toDataURL();
                }
            };
        }

        function guardarLook() {
            document.getElementById('protagonist').src = document.getElementById('avatar-preview').src;
        }
    </script>
</body>

</html>