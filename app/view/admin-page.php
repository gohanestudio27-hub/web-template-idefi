<?php

include 'index.php';

$business = $store[0] ?? [];
$products = $store[1]['product_service'] ?? [];
$gallery = $store[2] ?? [];
$contact = $store[3] ?? [];
$location = $store[4] ?? [];

$escape = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

// Escape a JSON Pointer segment (RFC 6901).
$pointer = static fn ($key): string => str_replace(['~', '/'], ['~0', '~1'], (string) $key);


session_start();

$_SESSION['admin_is_log'] = false;

if($_SESSION['admin_is_log'] == false){
$action = "login";
}




?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $escape($business['store_name'] ?? '') ?></title>
    <meta name="description" content="<?= $escape($business['description'] ?? '') ?>">

    <link rel="stylesheet" href="/ASSETS/CSS/admin-style.css">
    <link rel="stylesheet" href="/ASSETS/CSS/admin-mobile-style.css">

    <script src="/ASSETS/JS/edit_elements.js" defer></script>
</head>
<body>
    <header id="main_header">
        <div class="page_container header_space">
            <span id="business_name" class="brand_name"
                  data-edit="/0/store_name"
                  data-edit-type="text">

                <?= $escape($business['store_name'] ?? '') ?>

            </span>

            <nav class="navigation_space" aria-label="Navegación principal">
                <a href="#about_section">Nosotros</a>
                <a href="#offers_section">Qué ofrecemos</a>
                <a href="#contact_section">Contacto</a>
                <a href="#address_section">Dirección</a>
            </nav>
        </div>
    </header>

    <main>
        <section id="home_section" class="page_container hero_space">
            <div>
                <div id="top_store_information" class="editable_group">

                    <h1 id="business_title"
                        data-edit="/0/store_name_page"
                        data-edit-type="text">

                        <?= $escape($business['store_name_page'] ?? '') ?>

                    </h1>

                    <p id="business_summary"
                       data-edit="/0/description"
                       data-edit-type="textarea">

                        <?= $escape($business['description'] ?? '') ?>

                    </p>

                </div>

                <a id="btn_contact" class="main_button" href="#contact_section">
                    Contactar
                </a>
            </div>

            <div class="image_placeholder hero_image">
                Imagen principal del negocio
            </div>
        </section>

        <section id="about_section" class="page_container content_section">
            <h2>Más información sobre tu negocio</h2>

            <p id="business_description"
               data-edit="/0/more_information"
               data-edit-type="textarea">
        

                <?= $escape($store[0]['more_information'] ?? '') ?>

            </p>
        </section>

        <section id="offers_section" class="page_container content_section">
            <div class="section_heading">
                <h2 id="offers_title" class="title_section">
                    Productos o servicios
                </h2>
            </div>

            <div class="cards_space">
                <?php foreach ($products as $index => $product): ?>

                    <?php
                    $number = $index + 1;
                    $title = $product["product_service_title_$number"] ?? '';
                    $description = $product["product_service_description_$number"] ?? '';
                    $image = $product["product_service_img_$number"] ?? '';
                    ?>

                    <article class="content_card">

                        <h3 id="offer_<?= $number ?>_title"
                            class="offer_title"
                            data-edit="/1/product_service/<?= $escape($pointer($index)) ?>/product_service_title_<?= $number ?>"
                            data-edit-type="text">

                            <?= $escape($title) ?>

                        </h3>

                        <?php if ($image !== ''): ?>

                            <img class="offer_image"
                                 data-edit="/1/product_service/<?= $escape($pointer($index)) ?>/product_service_img_<?= $number ?>"
                                 data-edit-type="img"
                                 src="<?= $escape($image) ?>"
                                 alt="<?= $escape($title) ?>"
                                 loading="lazy">

                        <?php else: ?>

                            <div class="image_placeholder"
                                 data-edit="/1/product_service/<?= $escape($pointer($index)) ?>/product_service_img_<?= $number ?>"
                                 data-edit-type="img">

                                Imagen del producto

                            </div>

                        <?php endif; ?>

                        <p id="offer_<?= $number ?>_description"
                           data-edit="/1/product_service/<?= $escape($pointer($index)) ?>/product_service_description_<?= $number ?>"
                           data-edit-type="textarea">

                            <?= $escape($description) ?>

                        </p>

                    </article>

                <?php endforeach; ?>
            </div>
        </section>

        <section id="gallery_section" class="page_container content_section">
            <div class="section_heading">
                <h2 class="title_section">Imágenes del negocio</h2>
            </div>

            <div class="gallery_space">
                <?php $image_number = 0; ?>

                <?php foreach ($gallery as $key => $image): ?>

                    <?php $image_number++; ?>

                    <?php if ($image !== ''): ?>

                        <img class="business_image"
                             data-edit="/2/<?= $escape($pointer($key)) ?>"
                             data-edit-type="img"
                             src="<?= $escape($image) ?>"
                             alt="Imagen <?= $image_number ?> del negocio"
                             loading="lazy">

                    <?php else: ?>

                        <div class="image_placeholder"
                             data-edit="/2/<?= $escape($pointer($key)) ?>"
                             data-edit-type="img">

                            Imagen <?= $image_number ?>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>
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

                    <ul class="contact_list">

                        <li id="business_phone">
                            Teléfono:
                            <span data-edit="/3/phone_number"
                                  data-edit-type="tel">

                                <?= $escape($contact['phone_number'] ?? '') ?>

                            </span>
                        </li>

                        <li id="business_whatsapp">
                            WhatsApp:
                            <span data-edit="/3/whatsapp"
                                  data-edit-type="tel">

                                <?= $escape($contact['whatsapp'] ?? '') ?>

                            </span>
                        </li>

                        <li id="business_email">
                            Correo:
                            <span data-edit="/3/gmail"
                                  data-edit-type="email">

                                <?= $escape($contact['gmail'] ?? '') ?>

                            </span>
                        </li>

                        <li id="business_social">
                            Redes sociales:
                            <span data-edit="/3/social_media"
                                  data-edit-type="text">

                                <?= $escape($contact['social_media'] ?? '') ?>

                            </span>
                        </li>

                    </ul>
                </div>

                <div id="hours_card" class="content_card">
                    <h3 class="hours_title">Horario de atención</h3>

                    <div id="current_time"></div>

                    <p class="local_time_label">Hora local del negocio</p>

                    <p id="business_hours"
                       data-edit="/3/schedule_days"
                       data-edit-type="textarea">

                        <?= $escape($contact['schedule_days'] ?? '') ?>

                    </p>
                </div>
            </div>
        </section>

        <section id="address_section" class="page_container content_section address_space">

            <div id="address_map" class="content_card where_space">
                <h2>Dónde estamos</h2>

                <p id="business_address"
                   data-edit="/3/Region_commune_street"
                   data-edit-type="text">

                    <?= $escape($contact['Region_commune_street'] ?? '') ?>

                </p>

                <div id="location_space">

                    <div id="street_view_space"
                         data-edit="/4/google_street_view"
                         data-edit-type="url"
                         data-edit-mode="map">

                        <?php if (!empty($location['google_street_view'])): ?>

                            <iframe class="map_size"
                                    src="<?= $escape($location['google_street_view']) ?>"
                                    title="Vista de la calle del negocio"
                                    loading="lazy"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen></iframe>

                        <?php endif; ?>

                    </div>

                    <div id="map_space"
                         data-edit="/4/google_maps"
                         data-edit-type="url"
                         data-edit-mode="map">

                        <?php if (!empty($location['google_maps'])): ?>

                            <iframe class="map_size"
                                    src="<?= $escape($location['google_maps']) ?>"
                                    title="Ubicación del negocio"
                                    loading="lazy"
                                    allowfullscreen></iframe>

                        <?php endif; ?>

                    </div>

                </div>

                <?php if (!empty($location['google_directions'])): ?>

                    <a id="btn_directions"
                       class="main_button"
                       data-edit="/4/google_directions"
                       data-edit-type="url"
                       data-edit-mode="map"
                       href="<?= $escape($location['google_directions']) ?>"
                       target="_blank"
                       rel="noopener noreferrer">

                        Cómo llegar

                    </a>

                <?php endif; ?>

            </div>
        </section>
    </main>

    <footer id="main_footer">
        <div class="page_container footer_space">

            <p data-edit="/0/store_name"
               data-edit-type="text">

                <?= $escape($business['store_name'] ?? '') ?>

            </p>

            <a href="#home_section">Volver al inicio ↑</a>

        </div>
    </footer>

    <script src="/ASSETS/JS/hours_card.js"></script>
</body>
</html>
