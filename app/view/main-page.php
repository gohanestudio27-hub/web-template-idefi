<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tu-negocio</title>
    <meta name="description" content="Presentación y contacto del negocio.">
    <link rel="stylesheet" href="ASSETS/CSS/main-style.css">
    <link rel="stylesheet" href="ASSETS/CSS/mobile-style.css">
</head>
<body>
    <header id="main_header">
        <div class="page_container header_space">
            <a id="business_name" class="brand_name" href="#home_section">Nombre del negocio</a>
            <nav class="navigation_space" aria-label="Navegación principal">
                <a href="#about_section">Nosotros</a>
                <a href="#offers_section">Qué ofrecemos</a>
                <a href="#contact_section">Contacto</a>
                <a href="#address_section">Direccion</a>
            </nav>
        </div>
    </header>

    <main>
        <section id="home_section" class="page_container hero_space">
            <div>
                <p class="section_label">Bienvenidos</p>
                <h1 id="business_title">Una frase que represente a tu negocio</h1>
                <p id="business_summary">Una presentación breve de los productos o servicios que ofreces y de lo que tus clientes pueden encontrar aquí.</p>
                <a id="btn_contact" class="main_button" href="#contact_section">Contactar</a>
            </div>
            <!-- Replace this placeholder with an img using class="business_image". -->
            <div class="image_placeholder hero_image">Imagen principal del negocio</div>
        </section>

        <section id="about_section" class="page_container content_section">
            <p class="section_label">Conócenos</p>
            <h2>Sobre el negocio</h2>
            <!-- Keep this ID when connecting the future administrator. -->
            <p id="business_description">Descripción del negocio: qué hace, a quién atiende y qué lo caracteriza.</p>
        </section>

        <!-- Optional: rename this section to Products, Services or Packages in Spanish. -->
        <section id="offers_section" class="page_container content_section">
            <div class="section_heading">
                <p class="section_label">Nuestra propuesta</p>
                <h2 id="offers_title">Productos o servicios</h2>
            </div>
            <div class="cards_space">
                <article class="content_card">
                    <h3 id="offer_1_title">Producto o servicio 1</h3>
                    <p id="offer_1_description">Descripción breve de lo que se ofrece.</p>
                </article>
                <article class="content_card">
                    <h3 id="offer_2_title">Producto o servicio 2</h3>
                    <p id="offer_2_description">Descripción breve de lo que se ofrece.</p>
                </article>
                <article class="content_card">
                    <h3 id="offer_3_title">Producto o servicio 3</h3>
                    <p id="offer_3_description">Descripción breve de lo que se ofrece.</p>
                </article>
            </div>
        </section>

        <section id="gallery_section" class="page_container content_section">
            <div class="section_heading">
                <p class="section_label">Nuestro trabajo</p>
                <h2>Imágenes del negocio</h2>
            </div>
            <!-- Replace each placeholder with an img and a descriptive Spanish alt. -->
            <div class="gallery_space">
                <div class="image_placeholder">Imagen 1</div>
                <div class="image_placeholder">Imagen 2</div>
                <div class="image_placeholder">Imagen 3</div>
            </div>
        </section>

        <section id="contact_section" class="page_container content_section">
            <div class="section_heading">
                <p class="section_label">Encuéntranos</p>
                <h2>Ubicación y contacto</h2>
            </div>
            <div class="contact_space">
                <div class="content_card">
                    <h3>Hablemos</h3>
                    <!-- Editable text; add tel, mailto and WhatsApp links with real data later. -->
                    <ul class="contact_list">
                        <li id="business_phone">Teléfono: por definir</li>
                        <li id="business_whatsapp">WhatsApp: por definir</li>
                        <li id="business_email">Correo: por definir</li>
                        <li id="business_social">Redes sociales: por definir</li>
                    </ul>
                </div>
                <div id="hours_card" class="content_card">
                  <h3 class="hours_title">Horario de atención</h3>
                   <div id="current_time"></div>
                    <p class="local_time_label">Hora local del negocio</p>
                    <p id="business_hours">
                   Días y horas de atención del negocio.</p>
                </div>
            </div>
           
        </section>
        <section id="address_section" class="page_container content_section address_space">

      <div id="address_map" class="content_card where_space">
        <h2>Dónde estamos</h2>
        <p id="business_address">Región, comuna, calle</p>

        <!-- Remplace this if store not have image in google street view -->
              <!-- <img
                 class="map_size location_image"
                 src="ASSETS/IMG/business_facade.jpg"
                 alt="Fachada del negocio"> -->

        <div id="location_space">
            <div id="street_view_space">
                <iframe
                    class="map_size"
                    src="https://maps.app.goo.gl/uNtQy8Em2N1MXeoZ8"
                    title="Vista del negocio"
                    loading="lazy"
                    allowfullscreen>
                </iframe>
            </div>
            <div id="map_space">
                <iframe
                    class="map_size"
                    src="https://maps.google.com/maps?q=Plaza+de+Armas+Santa+Cruz+Chile&z=17&output=embed"
                    title="Ubicación del negocio"
                    loading="lazy"
                    allowfullscreen>
                </iframe>
                </div>
        </div>
        <a id="btn_directions" class="main_button"
           href="URL_GOOGLE_MAPS_DIRECTIONS"
           target="_blank"
           rel="noopener noreferrer">
            Cómo llegar
        </a>
      </div>

       </section>
    </main>

    <footer id="main_footer">
        <div class="page_container footer_space">
            <p>Nombre del negocio</p>
            <a href="#home_section">Volver al inicio ↑</a>
        </div>
    </footer>
    <script src="ASSETS/JS/hours_card.js"></script>
</body>
</html>
