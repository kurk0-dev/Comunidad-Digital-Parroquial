<?php
/**
 * Title: Página de Donaciones
 * Slug: cds/pagina-donaciones
 * Categories: cds-paginas
 * Description: Campaña de acopio de víveres con contador de avance, punto de entrega, registro de donación y QR.
 * Inserter: yes
 *
 * @package cds
 */

// Primera entrega (sábado 28 de noviembre de 2026). Fotos con permiso del grupo,
// sin datos de ubicación; el rostro del niño de la foto grupal va difuminado.
$cds_e     = static function ( $f ) {
	return esc_url( get_theme_file_uri( 'assets/img/entrega/' . $f ) );
};
$cds_video = esc_url( get_theme_file_uri( 'assets/video/primera-entrega.mp4' ) );

// Mosaico: el orden es el de la historia (lo lee así un lector de pantalla).
$cds_mosaico = array(
	array( 'entrega-preparar.webp', 'Bolsas y cajas con víveres, panetones y papel higiénico listas para llevar', 'Juntamos y ordenamos cada donación.' ),
	array( 'entrega-empacar.webp', 'Voluntarios acomodan botellas de aceite y conservas sobre una mesa de la capilla', 'Armamos los paquetes en la capilla.' ),
	array( 'entrega-orar.webp', 'Voluntarios y miembros del grupo oran de pie formando un círculo frente al mural', 'Antes de entregar, oramos juntos.' ),
	array( 'entrega-abrazo.webp', 'Un voluntario abraza con alegría a una señora del grupo', 'Y llegaron los abrazos.' ),
	array( 'entrega-sonrisa.webp', 'Una señora del grupo sonríe durante el encuentro', 'Gracias a cada persona que donó.' ),
);

// Más fotos, en carrusel.
$cds_mas = array(
	array( 'entrega-casa.webp', 'Voluntarios separan las donaciones en una sala antes de salir', 'Separando las donaciones' ),
	array( 'entrega-llegada.webp', 'Los cinco voluntarios esperan de pie junto a la mesa con las donaciones', 'Llegada a la capilla' ),
	array( 'entrega-bendicion.webp', 'Un servidor del grupo ora con las manos juntas', 'La oración del grupo' ),
	array( 'entrega-donativos.webp', 'Un voluntario entrega un paquete a un servidor y a una señora del grupo', 'La entrega' ),
	array( 'entrega-saludo.webp', 'Una voluntaria saluda con un beso a una señora del grupo', 'El saludo de la paz' ),
	array( 'entrega-encuentro.webp', 'Un voluntario abraza a una señora mientras el grupo conversa', 'Encuentro con el grupo' ),
	array( 'entrega-equipo.webp', 'Los cinco voluntarios posan frente a la puerta de madera de la iglesia', 'El equipo de voluntarios' ),
	array( 'entrega-altar.webp', 'Los voluntarios frente al altar adornado con flores', 'Al terminar, frente al altar' ),
);
?>
<!-- wp:paragraph {"className":"cds-sobretitulo"} -->
<p class="cds-sobretitulo">Solidaridad</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"is-style-con-filete"} -->
<h1 class="wp-block-heading is-style-con-filete">Campaña de acopio</h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Reunimos víveres, agua y papel higiénico para familias de bajos recursos de la comunidad. Aquí ves qué se necesita y cuánto falta para cada meta. <strong>Solo recibimos donaciones en especie: esta página nunca recibe ni pide dinero.</strong></p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[cds_donaciones]
<!-- /wp:shortcode -->

<!-- wp:group {"className":"is-style-tarjeta cds-aviso-entrega","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group is-style-tarjeta cds-aviso-entrega"><!-- wp:image {"width":"112px","sizeSlug":"full","linkDestination":"none","lightbox":{"enabled":false}} -->
<figure class="wp-block-image size-full is-resized"><img src="<?php echo $cds_e( 'entrega-grupo.webp' ); ?>" alt="" style="width:112px"/></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><strong>¡Ya hicimos la primera entrega!</strong> El sábado 28 de noviembre llevamos tus donaciones a la capilla.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"cds-aviso-entrega__enlace"} -->
<p class="cds-aviso-entrega__enlace"><a href="#primera-entrega">Ver fotos y video</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:heading {"className":"cds-seccion"} -->
<h2 class="wp-block-heading cds-seccion">Cómo donar</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"className":"is-style-tarjeta"} -->
<div class="wp-block-column is-style-tarjeta"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Dónde y cómo entregar</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Antes de venir, comunícate con el coordinador del grupo de oración al <strong><a href="tel:+51940580505">940 580 505</a></strong>. Él te espera en la iglesia para recibir tu donación. La jornada principal se realizará a más tardar el 15 de noviembre.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"linkTarget":"_blank","rel":"noreferrer noopener"} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://wa.me/51940580505?text=Hola%2C%20quiero%20coordinar%20la%20entrega%20de%20una%20donaci%C3%B3n%20para%20la%20campa%C3%B1a." target="_blank" rel="noreferrer noopener">Escribir por WhatsApp</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="tel:+51940580505">Llamar</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:shortcode -->
[cds_como_llegar]
<!-- /wp:shortcode --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"is-style-tarjeta"} -->
<div class="wp-block-column is-style-tarjeta"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Registra tu donación</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Cuéntenos qué va a traer y cuánto, para coordinar la entrega. Le pedimos nombre y celular solo para eso.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#donar">Llenar el formulario</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"className":"is-style-tarjeta cds-seccion cds-donar-tarjeta"} -->
<div class="wp-block-group is-style-tarjeta cds-seccion cds-donar-tarjeta"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Formulario de donación</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Marque lo que va a traer y escriba cuánto. Si se equivoca, desmarque y vuelva a marcar.</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[cds_donar]
<!-- /wp:shortcode -->

<!-- wp:shortcode -->
[cds_privacidad]
<!-- /wp:shortcode --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"primera-entrega","className":"cds-seccion cds-entrega"} -->
<div id="primera-entrega" class="wp-block-group cds-seccion cds-entrega"><!-- wp:paragraph {"className":"cds-sobretitulo"} -->
<p class="cds-sobretitulo">Sábado 28 de noviembre · Capilla Divino Niño</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"is-style-con-filete"} -->
<h2 class="wp-block-heading is-style-con-filete">Así llegó la primera entrega</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"cds-entrega__intro"} -->
<p class="cds-entrega__intro">Un grupo de voluntarios llevó a la capilla los víveres, panetones y artículos de aseo que reunimos entre todos. Los recibimos juntos, con una oración y muchos abrazos. ¡Gracias por hacerlo posible!</p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"cds-entrega__portada"} -->
<figure class="wp-block-image size-full cds-entrega__portada"><img src="<?php echo $cds_e( 'entrega-grupo.webp' ); ?>" alt="Los cinco voluntarios agachados delante y, detrás, los miembros del grupo de oración junto a la mesa llena de donaciones, frente al mural de la capilla"/><figcaption class="wp-element-caption">Voluntarios y miembros del grupo de oración con las donaciones.</figcaption></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Cómo fue</h3>
<!-- /wp:heading -->

<!-- wp:gallery {"linkTo":"none","sizeSlug":"large","className":"cds-mosaico"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped cds-mosaico"><?php foreach ( $cds_mosaico as $cds_m ) : ?><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $cds_e( $cds_m[0] ); ?>" alt="<?php echo esc_attr( $cds_m[1] ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html( $cds_m[2] ); ?></figcaption></figure>
<!-- /wp:image -->

<?php endforeach; ?></figure>
<!-- /wp:gallery -->

<!-- wp:group {"className":"is-style-tarjeta cds-entrega__video"} -->
<div class="wp-block-group is-style-tarjeta cds-entrega__video"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Míralo en video</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Dura 37 segundos y tiene sonido: la oración, la entrega y los abrazos.</p>
<!-- /wp:paragraph -->

<!-- wp:video -->
<figure class="wp-block-video"><video controls poster="<?php echo $cds_e( 'entrega-video.webp' ); ?>" preload="none" src="<?php echo $cds_video; ?>" playsinline></video></figure>
<!-- /wp:video --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Más fotos</h3>
<!-- /wp:heading -->

<!-- wp:gallery {"linkTo":"none","sizeSlug":"large","className":"is-style-carrusel"} -->
<figure class="wp-block-gallery has-nested-images columns-default is-cropped is-style-carrusel"><?php foreach ( $cds_mas as $cds_f ) : ?><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $cds_e( $cds_f[0] ); ?>" alt="<?php echo esc_attr( $cds_f[1] ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html( $cds_f[2] ); ?></figcaption></figure>
<!-- /wp:image -->

<?php endforeach; ?></figure>
<!-- /wp:gallery -->

<!-- wp:group {"className":"cds-entrega__cierre","layout":{"type":"constrained"}} -->
<div class="wp-block-group cds-entrega__cierre"><!-- wp:paragraph -->
<p><strong>Vienen más entregas.</strong> Si quieres sumarte a la próxima, cuéntanos qué puedes traer.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#donar">Llenar el formulario</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:columns {"verticalAlignment":"center","className":"is-style-tarjeta cds-seccion"} -->
<div class="wp-block-columns are-vertically-aligned-center is-style-tarjeta cds-seccion"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Comparte la campaña</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Este código abre esta página: imprímelo en los volantes o muéstralo para que más personas se sumen.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"200px"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:200px"><!-- wp:shortcode -->
[cds_qr]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
