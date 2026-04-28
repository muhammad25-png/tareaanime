<?php
// index.php
// This is a dynamic PHP application that uses JavaScript for real-time updates and section toggling.
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="page-title-meta">Anime Hub Dinámico</title>
    <link rel="stylesheet" href="css/styles.css">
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
    <script src="js/main.js"></script>
</body>

</html>