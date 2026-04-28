<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="page-title-meta">Anime Hub Dinámico</title>
    <style>
        /* Importamos las fuentes desde Google Fonts */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Roboto:wght@400;700&family=Outfit:wght@400;700&display=swap');

        /* =========================================
   1. REGLAS BÁSICAS (RESET)
   ========================================= */
        /* El asterisco (*) aplica a TODOS los elementos de la página */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            /* Evita que el padding aumente el tamaño de las cajas */
        }

        /* Estilos principales para toda la página (cuerpo) */
        body {
            font-family: 'Inter', sans-serif;
            /* Fuente por defecto */
            background-color: #ffffff;
            /* Fondo blanco */
            color: #2f3542;
            /* Texto oscuro grisáceo */
            transition: all 0.3s ease;
            /* Efecto suave para las animaciones */
            line-height: 1.6;
            display: flex;
            /* Colocar la barra lateral junto al contenido */
        }

        /* =========================================
   2. ESTRUCTURA PRINCIPAL
   ========================================= */
        /* Contenedor que agrupa todo */
        .dashboard-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            /* Ocupa al menos el 100% del alto de la pantalla */
        }

        /* Barra lateral de configuración (Aside) */
        .settings-sidebar {
            width: 300px;
            background-color: #f1f2f6;
            /* Color gris clarito */
            border-right: 1px solid #dfe4ea;
            /* Línea divisoria gris */
            padding: 20px;
            position: fixed;
            /* Se queda fija al hacer scroll */
            height: 100vh;
            overflow-y: auto;
            /* Permite hacer scroll dentro de la barra si hay mucho contenido */
            transition: all 0.3s ease;
            z-index: 100;
        }

        /* Título de la barra lateral */
        .settings-sidebar h3 {
            margin-bottom: 20px;
            color: #ff4757;
            /* Color rojo principal */
            border-bottom: 2px solid #ff4757;
            padding-bottom: 10px;
        }

        /* Formularios de la barra lateral */
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #dfe4ea;
            border-radius: 4px;
            background-color: #ffffff;
            color: #2f3542;
            font-family: 'Inter', sans-serif;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        /* Área de contenido principal (<main>) */
        .main-content {
            flex-grow: 1;
            /* Ocupa el espacio restante al lado de la barra lateral */
            margin-left: 300px;
            /* Deja el hueco para la barra lateral */
            padding: 20px 40px;
            transition: all 0.3s ease;
        }

        /* =========================================
   3. ENCABEZADO Y NAVEGACIÓN (HEADER/NAV)
   ========================================= */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #dfe4ea;
            margin-bottom: 30px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-container img {
            max-height: 50px;
        }

        .logo-container h1 {
            color: #ff4757;
            font-size: 2rem;
        }

        .nav-controls {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* Lista de enlaces de navegación */
        .menu-links {
            display: flex;
            gap: 20px;
            list-style: none;
            /* Quita los puntos viñeta */
        }

        .menu-links a {
            text-decoration: none;
            /* Quita el subrayado */
            color: #2f3542;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .menu-links a:hover {
            color: #ff4757;
            /* Cambia a rojo al pasar el ratón */
        }

        /* =========================================
   4. BOTONES Y TEMAS
   ========================================= */
        .btn {
            padding: 10px 20px;
            background-color: #ff4757;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            opacity: 0.9;
        }

        /* Botón de tema oscuro/claro */
        #theme-toggle {
            background: none;
            border: 1px solid #dfe4ea;
            color: #2f3542;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* =========================================
   5. SECCIONES, TARJETAS DE ANIME Y GALERÍA
   ========================================= */
        section {
            margin-bottom: 50px;
            padding-top: 20px;
        }

        section h2 {
            color: #ff4757;
            margin-bottom: 20px;
            font-size: 2rem;
            border-bottom: 2px solid #ff4757;
            display: inline-block;
            padding-bottom: 5px;
        }

        /* Clase para ocultar elementos fácilmente */
        .hidden {
            display: none !important;
        }

        /* Cuadrícula de tarjetas de personajes */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }

        /* Diseño de cada tarjeta */
        .card {
            background-color: #f1f2f6;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            border: 1px solid #dfe4ea;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-bottom: 3px solid #ff4757;
        }

        .card-info {
            padding: 15px;
        }

        .card-info h3 {
            margin-bottom: 10px;
            color: #ff4757;
        }

        /* Cuadrícula para la Galería de Fotos */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        /* Diseño de cada elemento de la galería (<article>) */
        .gallery-item {
            text-align: center;
            background-color: #f1f2f6;
            border-radius: 8px;
            border: 2px solid #ff4757;
            overflow: hidden;
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            /* Evita que quede un espacio en blanco debajo de la foto */
        }

        /* Texto de la imagen */
        .gallery-item .gallery-caption {
            padding: 10px;
            font-weight: 600;
            color: #2f3542;
        }

        /* =========================================
   6. FORMULARIO DE CONTACTO
   ========================================= */
        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            max-width: 500px;
        }

        .contact-form input,
        .contact-form textarea {
            padding: 10px;
            border: 1px solid #dfe4ea;
            border-radius: 5px;
            background-color: #f1f2f6;
            color: #2f3542;
        }

        /* =========================================
   7. DISEÑO ADAPTABLE (MÓVILES)
   ========================================= */
        .hamburger {
            cursor: pointer;
            display: none;
            flex-direction: column;
            gap: 5px;
        }

        .hamburger span {
            display: block;
            width: 25px;
            height: 3px;
            background-color: #2f3542;
        }

        @media (max-width: 900px) {
            .settings-sidebar {
                transform: translateX(-100%);
            }

            .settings-sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .hamburger {
                display: flex;
            }

            .menu-links {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                background-color: #f1f2f6;
                flex-direction: column;
                align-items: center;
                padding: 20px 0;
                z-index: 50;
            }

            .menu-links.active {
                display: flex;
            }

            .gallery-grid {
                grid-template-columns: repeat(1, 1fr);
            }
        }

        /* =========================================
   8. MODO OSCURO (Clase Simple)
   ========================================= */
        /* Ahora, en lugar de variables raras, cuando la etiqueta <body> tenga la clase "modo-oscuro", cambiamos los colores a mano */
        body.modo-oscuro {
            background-color: #1e272e;
            color: #d2dae2;
        }

        body.modo-oscuro .settings-sidebar,
        body.modo-oscuro .card,
        body.modo-oscuro .contact-form input,
        body.modo-oscuro .contact-form textarea,
        body.modo-oscuro .menu-links {
            background-color: #2f3640;
        }

        body.modo-oscuro .settings-sidebar,
        body.modo-oscuro .navbar,
        body.modo-oscuro .card,
        body.modo-oscuro .contact-form input,
        body.modo-oscuro .contact-form textarea {
            border-color: #485460;
        }

        body.modo-oscuro .menu-links a,
        body.modo-oscuro #theme-toggle {
            color: #d2dae2;
        }

        body.modo-oscuro .hamburger span {
            background-color: #d2dae2;
        }

        /* =========================================
   9. PIE DE PÁGINA (FOOTER)
   ========================================= */
        .pie-pagina {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid #dfe4ea;
            margin-top: 40px;
        }

        .redes-sociales {
            margin-bottom: 15px;
            /* Espacio entre los iconos y el texto */
        }

        .redes-sociales a {
            color: #2f3542;
            /* Color de los iconos */
            font-size: 1.5rem;
            /* Tamaño grande para los iconos */
            margin: 0 10px;
            /* Separación entre ellos */
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .redes-sociales a:hover {
            color: #ff4757;
            /* Cambian a rojo al pasar el ratón */
        }

        /* Modo oscuro para el footer */
        body.modo-oscuro .pie-pagina {
            border-color: #485460;
        }

        body.modo-oscuro .redes-sociales a {
            color: #d2dae2;
        }

        body.modo-oscuro .redes-sociales a:hover {
            color: #ff4757;
        }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="dashboard-container">
        <!-- Sidebar: Settings Panel -->
        <aside class="settings-sidebar" id="sidebar">
            <h3><i class="fas fa-cog"></i> Configuración</h3>

            <div class="form-group">
                <label for="input-title">Título de la Web</label>
                <input type="text" id="input-title" value="ANIME HUB" placeholder="Ej: Mi Web Anime">
            </div>

            <div class="form-group">
                <label for="input-logo">URL del Logo</label>
                <input type="url" id="input-logo" placeholder="URL de la imagen (Opcional)">
            </div>

            <div class="form-group">
                <label for="input-about">Descripción (Quiénes Somos)</label>
                <textarea
                    id="input-about">Somos apasionados del anime.Aquí encontrarás información sobre tus series favoritas como One Piece,DBZ y Naruto.</textarea>
            </div>

            <div class="form-group">
                <label>Secciones Visibles</label>
                <div class="checkbox-group">
                    <input type="checkbox" id="check-about" checked>
                    <label for="check-about">Quiénes Somos</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="check-gallery" checked>
                    <label for="check-gallery">Galería de Fotos</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="check-contact" checked>
                    <label for="check-contact">Contacto</label>
                </div>
            </div>

            <div class="form-group">
                <label for="input-color">Color Principal</label>
                <input type="color" id="input-color" value="#ff4757">
            </div>

            <div class="form-group">
                <label for="input-font">Tipografía</label>
                <select id="input-font">
                    <option value="'Inter', sans-serif">Inter</option>
                    <option value="'Roboto', sans-serif">Roboto</option>
                    <option value="'Outfit', sans-serif">Outfit</option>
                </select>
            </div>

            <button class="btn" id="btn-close-sidebar" style="width: 100%; margin-top: 15px; display: none;">Cerrar
                Panel</button>
        </aside>

        <!-- FIN BARRA LATERAL -->

        <!-- CONTENIDO PRINCIPAL: La etiqueta <main> engloba el contenido principal de la página -->
        <main class="main-content" id="main-content">

            <!-- ENCABEZADO: La etiqueta <header> agrupa el logotipo y la navegación superior -->
            <header class="navbar">
                <div class="logo-container">
                    <img id="display-logo"
                        src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/70/Dragon_Ball_Z_logo.svg/1200px-Dragon_Ball_Z_logo.svg.png"
                        alt="Logo" style="display: none;">
                    <h1 id="display-title">ANIME HUB</h1>
                </div>

                <!-- NAVEGACIÓN: La etiqueta <nav> se usa para menús de navegación -->
                <nav class="nav-controls">
                    <ul class="menu-links" id="menu-links">
                        <li><a href="#one-piece">One Piece</a></li>
                        <li><a href="#naruto">Naruto</a></li>
                        <li><a href="#dbz">Dragon Ball Z</a></li>
                        <li id="nav-about"><a href="#about-us">Quiénes Somos</a></li>
                        <li id="nav-gallery"><a href="#gallery">Galería</a></li>
                        <li id="nav-contact"><a href="#contact">Contacto</a></li>
                    </ul>

                    <button id="theme-toggle" title="Cambiar modo">
                        <i class="fas fa-moon"></i> <span>Oscuro</span>
                    </button>

                    <!-- Menú hamburguesa para móviles -->
                    <div class="hamburger" id="hamburger-menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </nav>
            </header>

            <!-- SECCIONES: La etiqueta <section> separa temáticamente el contenido de la web -->
            <!-- Selector Section -->
            <section id="content-selector"
                style="text-align: center; background-color: var(--card-bg); padding: 30px; border-radius: 10px; margin-bottom: 40px; border: 1px solid var(--border-color);">
                <h2>¿Qué quieres ver?</h2>
                <div
                    style="display: flex; justify-content: center; gap: 15px; margin-top: 20px; align-items: center; flex-wrap: wrap;">
                    <select id="select-content"
                        style="padding: 10px; font-size: 1.1rem; border-radius: 5px; border: 1px solid var(--border-color); background-color: var(--bg-color); color: var(--text-color);">
                        <option value="all">Ver Todo</option>
                        <option value="one-piece">One Piece</option>
                        <option value="naruto">Naruto</option>
                        <option value="dbz">Dragon Ball Z</option>
                        <option value="gallery">Galería de Fotos</option>
                    </select>
                    <button id="btn-show-content" class="btn"
                        style="font-size: 1.1rem; padding: 10px 25px;">Mostrar</button>
                </div>
            </section>

            <!-- Dynamic Sections -->

            <!-- One Piece Section -->
            <section id="one-piece" class="content-section">
                <h2>One Piece</h2>
                <img src="image_proxy.php?file=onepiece_banner_1777015140997.png" alt="One Piece Banner"
                    style="width: 100%; height: auto; aspect-ratio: 16/9; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); border: 2px solid var(--main-color);">
                <div class="cards-grid" id="one-piece-cards">
                    <!-- JS will inject cards here -->
                </div>
            </section>

            <!-- Naruto Section -->
            <section id="naruto" class="content-section">
                <h2>Naruto</h2>
                <img src="image_proxy.php?file=naruto_banner_1777015235287.png" alt="Naruto Banner"
                    style="width: 100%; height: auto; aspect-ratio: 16/9; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); border: 2px solid var(--main-color);">
                <div class="cards-grid" id="naruto-cards">
                    <!-- JS will inject cards here -->
                </div>
            </section>

            <!-- DBZ Section -->
            <section id="dbz" class="content-section">
                <h2>Dragon Ball Z</h2>
                <div class="cards-grid">

                    <!-- ARTÍCULO: Mantenemos <article> porque es correcto semánticamente, pero usamos <img> y <div> dentro para mayor simplicidad -->
                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-1986.jpg" alt="Dragon Ball 1986">
                        <div class="card-info">
                            <h3>Dragon Ball <br>1986</h3>
                            <p>La serie que lo inició todo. Acompaña a Goku desde su infancia mientras entrena artes
                                marciales, busca las Esferas del Dragón y enfrenta poderosos enemigos.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-1989(1).jpg" alt="Dragon Ball Z Saga Saiyajin">
                        <div class="card-info">
                            <h3>Dragon Ball Z <br>Saga Saiyajin</h3>
                            <p>La llegada de los guerreros del espacio revela el origen de Goku.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-1989(2).jpg" alt="Dragon Ball Z Saga Freezer">
                        <div class="card-info">
                            <h3>Dragon Ball Z <br>Saga Freezer</h3>
                            <p>En Namek, la lucha contra el tirano intergaláctico alcanza niveles históricos.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-1989(3).jpg" alt="Dragon Ball Z Saga Cell">
                        <div class="card-info">
                            <h3>Dragon Ball Z <br>Saga Cell</h3>
                            <p>Un enemigo perfecto pone a prueba el poder de los Guerreros Z.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-1989(4).jpg" alt="Dragon Ball Z Saga Majjin Bu">
                        <div class="card-info">
                            <h3>Dragon Ball Z <br>Saga Majjin Bu</h3>
                            <p>Magia, destrucción y la batalla final por el destino del universo.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-2013.jpg" alt="Dragon Ball La Batalla de los dioses">
                        <div class="card-info">
                            <h3>Dragon Ball <br>La Batalla de los dioses</h3>
                            <p>Un nuevo nivel de poder despierta con la llegada del Dios de la Destrucción, Bills. Goku
                                alcanza la fase de Super Saiyajin Dios en una batalla que redefine el universo.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-2015.jpg" alt="Dragon Ball La resurreción de Freezer">
                        <div class="card-info">
                            <h3>Dragon Ball <br>La resurreción de Freezer</h3>
                            <p>Freezer regresa más poderoso que nunca en busca de venganza. Goku y Vegeta deberán
                                superar sus límites para proteger la Tierra una vez más.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-2015-2018.jpg" alt="Dragon Ball Super">
                        <div class="card-info">
                            <h3>Dragon Ball <br>Super</h3>
                            <p>La aventura continúa tras la derrota de Majin Buu. Nuevos universos, dioses y torneos
                                expanden la historia hacia dimensiones jamás vistas.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-2018.jpg" alt="Dragon Ball Super: Broly">
                        <div class="card-info">
                            <h3>Dragon Ball <br>Super: Broly</h3>
                            <p>Broly, el Saiyajin legendario, hace su aparición en una batalla espectacular que explora
                                el pasado de los Saiyajin.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-2022.jpg" alt="Dragon Ball Super Hero">
                        <div class="card-info">
                            <h3>Dragon Ball <br>Super Hero</h3>
                            <p>La Red Ribbon renace con nuevos androides. Gohan y Piccolo toman el protagonismo en una
                                historia llena de acción.</p>
                        </div>
                    </article>

                    <article class="card">
                        <img src="img/DBZ FOTOS/DBZ-2024.jpg" alt="Dragon Ball Daima">
                        <div class="card-info">
                            <h3>Dragon Ball <br>Daima</h3>
                            <p>Una nueva aventura donde Goku y sus amigos son transformados en versiones más jóvenes.
                            </p>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Toggleable Sections -->

            <!-- Who We Are -->
            <section id="about-us">
                <h2>Quiénes Somos</h2>
                <p id="display-about" style="font-size: 1.1rem;">Somos apasionados del anime...</p>
            </section>

            <!-- Gallery -->
            <section id="gallery" class="content-section">
                <h2>Galería de Fotos</h2>
                <div class="gallery-grid">

                    <!-- FOTO 1: Usamos la etiqueta <article> para elementos independientes -->
                    <!-- Y un <div> sencillo para el texto inferior -->
                    <article class="gallery-item">
                        <img src="img/anime_japan.png" alt="Japón Tradicional">
                        <div class="gallery-caption">Japón Tradicional</div>
                    </article>

                    <!-- FOTO 2 -->
                    <article class="gallery-item">
                        <img src="img/anime_culture.png" alt="Cultura Anime">
                        <div class="gallery-caption">Cultura Anime</div>
                    </article>

                    <!-- FOTO 3 -->
                    <article class="gallery-item">
                        <img src="img/anime_lifestyle.png" alt="Estilo de Vida">
                        <div class="gallery-caption">Estilo de Vida</div>
                    </article>

                    <!-- FOTO 4 -->
                    <article class="gallery-item">
                        <img src="img/anime_shibuya.png" alt="Cruce de Shibuya">
                        <div class="gallery-caption">Cruce de Shibuya</div>
                    </article>

                    <!-- FOTO 5 -->
                    <article class="gallery-item">
                        <img src="img/anime_akihabara.png" alt="Akihabara">
                        <div class="gallery-caption">Akihabara (Ciudad Otaku)</div>
                    </article>

                    <!-- FOTO 6 -->
                    <article class="gallery-item">
                        <img src="img/anime_osaka.png" alt="Castillo de Osaka">
                        <div class="gallery-caption">Castillo de Osaka</div>
                    </article>

                </div>
            </section>

            <!-- Contact -->
            <section id="contact">
                <h2>Contacto</h2>
                <form class="contact-form">
                    <input type="text" placeholder="Tu Nombre" required>
                    <input type="email" placeholder="Tu Email" required>
                    <textarea rows="4" placeholder="Mensaje" required></textarea>
                    <button type="button" class="btn">Enviar Mensaje</button>
                </form>
            </section>

            <!-- PIE DE PÁGINA (FOOTER) -->
            <footer class="pie-pagina">
                <div class="redes-sociales">
                    <!-- Iconos de redes usando Font Awesome -->
                    <a href="#" title="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
                <p>&copy; 2024 Anime Hub. Todos los derechos reservados.</p>
            </footer>

        </main>
    </div>

    <!-- Main JS File -->
    <script>
        // main.js

        // Esperamos a que la página cargue completamente antes de ejecutar nuestro código
        document.addEventListener('DOMContentLoaded', function () {

            // --- 1. CONFIGURACIÓN Y FORMULARIOS ---

            // Obtenemos los elementos de texto e imagen usando querySelector
            let inputTitle = document.querySelector('#input-title');
            let inputLogo = document.querySelector('#input-logo');
            let inputAbout = document.querySelector('#input-about');
            let inputColor = document.querySelector('#input-color');
            let inputFont = document.querySelector('#input-font');

            let displayTitle = document.querySelector('#display-title');
            let displayLogo = document.querySelector('#display-logo');
            let displayAbout = document.querySelector('#display-about');

            // Obtenemos las cajas de selección (checkboxes)
            let checkAbout = document.querySelector('#check-about');
            let checkGallery = document.querySelector('#check-gallery');
            let checkContact = document.querySelector('#check-contact');

            // Obtenemos las secciones principales de la página
            let sectionAbout = document.querySelector('#about-us');
            let sectionGallery = document.querySelector('#gallery');
            let sectionContact = document.querySelector('#contact');

            // Obtenemos los enlaces del menú de navegación
            let navAbout = document.querySelector('#nav-about');
            let navGallery = document.querySelector('#nav-gallery');
            let navContact = document.querySelector('#nav-contact');

            // Eventos: Cuando escribimos en los inputs, cambiamos la página en vivo
            inputTitle.addEventListener('input', function (evento) {
                let nuevoTitulo = evento.target.value;
                if (nuevoTitulo === '') {
                    nuevoTitulo = 'ANIME HUB'; // Título por defecto si está vacío
                }
                displayTitle.textContent = nuevoTitulo;
                document.querySelector('#page-title-meta').textContent = nuevoTitulo;
            });

            inputLogo.addEventListener('input', function (evento) {
                let urlLogo = evento.target.value.trim();
                if (urlLogo !== '') {
                    displayLogo.src = urlLogo;
                    displayLogo.style.display = 'block'; // Mostramos la imagen
                } else {
                    displayLogo.style.display = 'none'; // Ocultamos la imagen si no hay URL
                }
            });

            inputAbout.addEventListener('input', function (evento) {
                displayAbout.textContent = evento.target.value;
            });

            inputColor.addEventListener('input', function (evento) {
                // Cambiamos el color a mano en los elementos principales
                let nuevoColor = evento.target.value;

                let titulos = document.querySelectorAll('h1, h2, h3');
                for (let i = 0; i < titulos.length; i++) {
                    titulos[i].style.color = nuevoColor;
                }

                let botones = document.querySelectorAll('.btn');
                for (let i = 0; i < botones.length; i++) {
                    botones[i].style.backgroundColor = nuevoColor;
                }

                let bordes = document.querySelectorAll('.card img, section h2, .gallery-grid img');
                for (let i = 0; i < bordes.length; i++) {
                    bordes[i].style.borderColor = nuevoColor;
                }
            });

            inputFont.addEventListener('change', function (evento) {
                // Cambiamos la fuente en el cuerpo y los inputs
                let nuevaFuente = evento.target.value;
                document.body.style.fontFamily = nuevaFuente;

                let camposFormulario = document.querySelectorAll('input, select, textarea');
                for (let i = 0; i < camposFormulario.length; i++) {
                    camposFormulario[i].style.fontFamily = nuevaFuente;
                }
            });

            // Función sencilla para ocultar o mostrar una sección
            function alternarSeccion(checkbox, seccion, enlaceNavegacion) {
                if (checkbox.checked === true) {
                    seccion.classList.remove('hidden');
                    enlaceNavegacion.classList.remove('hidden');
                } else {
                    seccion.classList.add('hidden');
                    enlaceNavegacion.classList.add('hidden');
                }
            }

            checkAbout.addEventListener('change', function () {
                alternarSeccion(checkAbout, sectionAbout, navAbout);
            });

            checkGallery.addEventListener('change', function () {
                alternarSeccion(checkGallery, sectionGallery, navGallery);
            });

            checkContact.addEventListener('change', function () {
                alternarSeccion(checkContact, sectionContact, navContact);
            });

            // --- 2. MODO CLARO / OSCURO ---
            let themeToggleBtn = document.querySelector('#theme-toggle');
            let themeIcon = themeToggleBtn.querySelector('i');
            let themeText = themeToggleBtn.querySelector('span');

            themeToggleBtn.addEventListener('click', function () {
                // Comprobamos si el cuerpo tiene la clase 'modo-oscuro'
                let esOscuro = document.body.classList.contains('modo-oscuro');

                if (esOscuro === true) {
                    // Si es oscuro, se la quitamos para volver al claro
                    document.body.classList.remove('modo-oscuro');
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                    themeText.textContent = 'Oscuro';
                } else {
                    // Si es claro, le añadimos la clase para ponerlo oscuro
                    document.body.classList.add('modo-oscuro');
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                    themeText.textContent = 'Claro';
                }
            });

            // --- 3. MENÚ HAMBURGUESA Y BARRA LATERAL EN MÓVILES ---
            let hamburgerMenu = document.querySelector('#hamburger-menu');
            let menuLinks = document.querySelector('#menu-links');
            let sidebar = document.querySelector('#sidebar');
            let btnCloseSidebar = document.querySelector('#btn-close-sidebar');

            hamburgerMenu.addEventListener('click', function () {
                menuLinks.classList.toggle('active');

                // Comportamiento de la barra lateral en móviles
                if (window.innerWidth <= 900) {
                    sidebar.classList.toggle('active');
                    if (sidebar.classList.contains('active')) {
                        btnCloseSidebar.style.display = 'block';
                    }
                }
            });

            btnCloseSidebar.addEventListener('click', function () {
                sidebar.classList.remove('active');
            });

            // Cerrar el menú móvil cuando se hace clic en un enlace
            let enlaces = menuLinks.querySelectorAll('a');
            for (let i = 0; i < enlaces.length; i++) {
                enlaces[i].addEventListener('click', function () {
                    if (window.innerWidth <= 900) {
                        menuLinks.classList.remove('active');
                    }
                });
            }

            // --- 4. LÓGICA DEL SELECTOR DE CONTENIDO ---
            let btnShowContent = document.querySelector('#btn-show-content');
            let selectContent = document.querySelector('#select-content');
            let allContentSections = document.querySelectorAll('.content-section');

            // Ocultamos todas las secciones de anime al inicio usando un bucle for normal
            for (let i = 0; i < allContentSections.length; i++) {
                allContentSections[i].style.display = 'none';
            }

            btnShowContent.addEventListener('click', function () {
                let idSeleccionado = selectContent.value;

                if (idSeleccionado === 'all') {
                    // Si elige "Ver Todo", mostramos todas
                    for (let i = 0; i < allContentSections.length; i++) {
                        allContentSections[i].style.display = 'block';
                    }
                } else {
                    // Si no, mostramos solo la elegida
                    for (let i = 0; i < allContentSections.length; i++) {
                        let seccionActual = allContentSections[i];

                        if (seccionActual.id === idSeleccionado) {
                            seccionActual.style.display = 'block';
                            // Nos desplazamos suavemente hacia esa sección
                            seccionActual.scrollIntoView({ behavior: 'smooth' });
                        } else {
                            seccionActual.style.display = 'none';
                        }
                    }
                }
            });

            // --- 5. TARJETAS DINÁMICAS DE PERSONAJES ---

            // Lista (Array) de personajes de One Piece
            let datosOnePiece = [
                {
                    nombre: "Monkey D. Luffy",
                    imagen: "image_proxy.php?file=luffy_1777015258624.png",
                    descripcion: "El capitán de los Piratas de Sombrero de Paja. Su sueño es convertirse en el Rey de los Piratas."
                },
                {
                    nombre: "Roronoa Zoro",
                    imagen: "image_proxy.php?file=zoro_1777015289603.png",
                    descripcion: "El espadachín del grupo que usa el estilo de tres espadas. Su meta es convertirse en el mejor espadachín."
                },
                {
                    nombre: "Nami",
                    imagen: "image_proxy.php?file=nami_1777015306569.png",
                    descripcion: "La navegante de la tripulación. Es una ladrona experta y su sueño es dibujar un mapa de todo el mundo."
                },
                {
                    nombre: "Sanji",
                    imagen: "image_proxy.php?file=sanji_1777015336349.png",
                    descripcion: "El cocinero del barco. Su objetivo es encontrar el legendario mar All Blue."
                }
            ];

            // Lista (Array) de personajes de Naruto
            let datosNaruto = [
                {
                    nombre: "Naruto Uzumaki",
                    imagen: "image_proxy.php?file=naruto_1777015162905.png",
                    descripcion: "Un ninja hiperactivo y cabeza hueca cuyo sueño es convertirse en Hokage."
                },
                {
                    nombre: "Sasuke Uchiha",
                    imagen: "image_proxy.php?file=sasuke_1777015180293.png",
                    descripcion: "El rival de Naruto y uno de los últimos miembros supervivientes del clan Uchiha."
                },
                {
                    nombre: "Sakura Haruno",
                    imagen: "image_proxy.php?file=sakura_1777015196054.png",
                    descripcion: "Miembro del Equipo 7. Es conocida por su excepcional control del chakra."
                },
                {
                    nombre: "Kakashi Hatake",
                    imagen: "image_proxy.php?file=kakashi_1777015211846.png",
                    descripcion: "El líder del Equipo 7. Conocido como el 'Ninja Copia' por su uso del Sharingan."
                }
            ];

            // Función para crear las tarjetas HTML a partir de los datos
            function crearTarjetas(idContenedor, datosPersonajes) {
                let contenedor = document.querySelector('#' + idContenedor);
                if (contenedor === null) {
                    return; // Si no existe el contenedor, no hacemos nada
                }

                let codigoHtml = ''; // Variable de texto vacía

                // Recorremos la lista de personajes uno por uno usando un bucle for tradicional
                for (let i = 0; i < datosPersonajes.length; i++) {
                    let personaje = datosPersonajes[i];

                    codigoHtml = codigoHtml + `
                <article class="card">
                    <img src="${personaje.imagen}" alt="${personaje.nombre}">
                    <div class="card-info">
                        <h3>${personaje.nombre}</h3>
                        <p>${personaje.descripcion}</p>
                        <button class="btn" style="margin-top: 15px; width: 100%;">Ver Perfil</button>
                    </div>
                </article>
            `;
                }

                // Insertamos todo el HTML generado dentro del contenedor
                contenedor.innerHTML = codigoHtml;
            }

            // Llamamos a la función para pintar ambas secciones de tarjetas
            crearTarjetas('one-piece-cards', datosOnePiece);
            crearTarjetas('naruto-cards', datosNaruto);

        });

    </script>
</body>

</html>