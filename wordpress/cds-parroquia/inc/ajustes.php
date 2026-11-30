<?php
/**
 * Ajustes → Datos del sitio.
 *
 * Aquí el equipo del grupo cambia, sin tocar código, los datos que se repiten en
 * varias páginas: WhatsApp, formularios, ubicación, redes y la hoja de
 * donaciones. Cada dato se valida al guardarlo.
 *
 * @package cds
 */

defined( 'ABSPATH' ) || exit;

const CDS_OPCION = 'cds_ajustes';

/**
 * Valores por defecto. Los datos ya confirmados (ubicación de la
 * capilla) vienen llenos; lo pendiente queda vacío para que su botón no
 * aparezca o salga como "por configurar".
 *
 * @return array<string,string>
 */
function cds_ajustes_por_defecto() {
	return array(
		'whatsapp'               => '',
		'coordenadas'            => '-12.0405377,-76.925658',
		'etiqueta_mapa'          => 'Capilla Divino Niño',
		'direccion'              => 'Irlanda, Lima 15494 · Plus Code X35F+QPP',
		'facebook'               => 'https://www.facebook.com/grupo.divino.ninio.jesus/',
		'instagram'              => 'https://www.instagram.com/grupo.divinonino/',
		'correo'                 => 'diocesisdechosica.zona3@gmail.com',
		'form_contacto'          => 'https://forms.gle/11zNVewNfNEiNDNy7',
		'form_ayuda'             => 'https://forms.gle/rh3YaXiLw7xGCpEo9',
		'form_donacion'          => 'https://forms.gle/EGXjWFJLGKAVc9XB8',
		'csv_donaciones'         => 'https://docs.google.com/spreadsheets/d/e/2PACX-1vQcMX6-GG_eU9B0hpL6Jt0MCcqVrutV5ol-nOF2dgcVGjj3goSOWM2KpAwqvaJTob5LdBVXtaEz1TcO/pub?gid=0&single=true&output=csv',
		'necesidades'            => "Arroz | 30 | 0 | kilos\nAzúcar | 30 | 0 | kilos\nAceite | 20 | 0 | litros\nMenestras | 15 | 0 | kilos\nFideos | 15 | 0 | kilos\nLeche | 30 | 0 | tarros\nLatas de atún | 30 | 0 | latas\nPanetón | 20 | 0 | unidades\nAvena | 15 | 0 | bolsas\nSal | 25 | 0 | kilos\nPapel higiénico | 40 | 0 | rollos\nAgua | 30 | 0 | botellas",
		'metas'                  => "Arroz | 30\nAzúcar | 30\nAceite | 20\nMenestras | 15\nFideos | 15\nLeche | 30\nLatas de atún | 30\nPanetón | 20\nAvena | 15\nSal | 25\nPapel higiénico | 40\nAgua | 30",
		'necesidades_confirmadas' => '',
		'conteo'                 => "Arroz | 12 | 16 unidades\nAceite | 8.1 | 9 unidades\nLatas de atún | 14 | 1,96 kg\nAvena | 6 | 850 g\nFideos | 4.85 | 11 unidades\nLeche | 12 | 4,6 kg\nPapel higiénico | 48\nMenestras | 5.6 | 14 unidades",
		'privacidad'             => 'Tus datos solo los ve el equipo del grupo, se usan únicamente para responderte y no se comparten con nadie (Ley N.° 29733).',
		'bot_fallback'           => 'No estoy seguro de cómo responder eso. Si quieres, escríbenos por WhatsApp o desde la página Contacto.',
	);
}

/**
 * Un ajuste concreto, con su valor por defecto si nunca se guardó.
 *
 * @param string $clave Nombre del ajuste.
 * @return string
 */
function cds_ajuste( $clave ) {
	$guardados = get_option( CDS_OPCION, array() );
	$valores   = wp_parse_args( is_array( $guardados ) ? $guardados : array(), cds_ajustes_por_defecto() );
	return isset( $valores[ $clave ] ) ? (string) $valores[ $clave ] : '';
}

/**
 * Valida cada campo antes de guardarlo.
 *
 * @param mixed $entrada Datos enviados desde el formulario.
 * @return array<string,string>
 */
function cds_sanear_ajustes( $entrada ) {
	$entrada = is_array( $entrada ) ? $entrada : array();
	$salida  = cds_ajustes_por_defecto();

	$salida['whatsapp'] = cds_solo_digitos( $entrada['whatsapp'] ?? '' );

	$coords = preg_replace( '/\s+/', '', (string) ( $entrada['coordenadas'] ?? '' ) );
	if ( preg_match( '/^-?\d{1,2}(\.\d+)?,-?\d{1,3}(\.\d+)?$/', $coords ) ) {
		$salida['coordenadas'] = $coords;
	} elseif ( '' !== $coords ) {
		add_settings_error( CDS_OPCION, 'coords', 'Las coordenadas deben tener la forma -12.0365691,-76.928581. Se conservó el valor anterior.' );
		$salida['coordenadas'] = cds_ajuste( 'coordenadas' );
	}

	$correo           = sanitize_email( (string) ( $entrada['correo'] ?? '' ) );
	$salida['correo'] = is_email( $correo ) ? $correo : '';

	foreach ( array( 'etiqueta_mapa', 'direccion' ) as $clave ) {
		$salida[ $clave ] = sanitize_text_field( $entrada[ $clave ] ?? '' );
	}

	foreach ( array( 'facebook', 'instagram', 'form_contacto', 'form_ayuda', 'form_donacion' ) as $clave ) {
		$salida[ $clave ] = cds_url_segura( $entrada[ $clave ] ?? '' );
	}

	// Solo se aceptan hojas de Google publicadas: es lo que lee el contador.
	$csv = cds_url_segura( $entrada['csv_donaciones'] ?? '' );
	if ( $csv && 0 !== strpos( $csv, 'https://docs.google.com/spreadsheets/' ) ) {
		add_settings_error( CDS_OPCION, 'csv', 'El enlace del avance de donaciones debe ser una hoja de Google publicada como CSV (empieza por https://docs.google.com/spreadsheets/).' );
		$csv = '';
	}
	$salida['csv_donaciones'] = $csv;
	delete_transient( 'cds_csv_donaciones' );

	$salida['necesidades']             = sanitize_textarea_field( $entrada['necesidades'] ?? '' );
	$salida['necesidades_confirmadas'] = empty( $entrada['necesidades_confirmadas'] ) ? '' : '1';
	$salida['conteo']                  = sanitize_textarea_field( $entrada['conteo'] ?? '' );
	$salida['metas']                   = sanitize_textarea_field( $entrada['metas'] ?? '' );
	$salida['privacidad']              = sanitize_text_field( $entrada['privacidad'] ?? '' );
	$salida['bot_fallback']            = sanitize_text_field( $entrada['bot_fallback'] ?? '' );

	return $salida;
}

add_action(
	'admin_init',
	static function () {
		register_setting(
			'cds_grupo',
			CDS_OPCION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'cds_sanear_ajustes',
				'default'           => cds_ajustes_por_defecto(),
			)
		);
	}
);

add_action(
	'admin_menu',
	static function () {
		add_options_page( 'Datos del sitio', 'Datos del sitio', 'manage_options', 'cds-ajustes', 'cds_pagina_ajustes' );
	}
);

/**
 * Dibuja un campo de texto de la página de ajustes.
 *
 * @param string $clave  Nombre del ajuste.
 * @param string $titulo Etiqueta visible.
 * @param string $ayuda  Texto de ayuda debajo del campo.
 * @param string $tipo   text|url|textarea|checkbox.
 */
function cds_campo( $clave, $titulo, $ayuda = '', $tipo = 'text' ) {
	$id     = 'cds-' . $clave;
	$nombre = CDS_OPCION . '[' . $clave . ']';
	$valor  = cds_ajuste( $clave );
	echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $titulo ) . '</label></th><td>';
	if ( 'textarea' === $tipo ) {
		echo '<textarea class="large-text code" rows="5" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '">' . esc_textarea( $valor ) . '</textarea>';
	} elseif ( 'checkbox' === $tipo ) {
		echo '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="1" ' . checked( '1', $valor, false ) . '>';
	} else {
		echo '<input class="regular-text" type="' . esc_attr( $tipo ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $nombre ) . '" value="' . esc_attr( $valor ) . '">';
	}
	if ( $ayuda ) {
		echo '<p class="description">' . esc_html( $ayuda ) . '</p>';
	}
	echo '</td></tr>';
}

/** Página Ajustes → Datos del sitio. */
function cds_pagina_ajustes() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Datos del sitio</h1>';
	echo '<p>Estos datos se usan en varias páginas a la vez. Si un campo queda vacío, su botón no aparece o se muestra como "por configurar".</p>';
	settings_errors( CDS_OPCION );
	echo '<form method="post" action="options.php">';
	settings_fields( 'cds_grupo' );

	echo '<h2>Contacto</h2><table class="form-table" role="presentation">';
	cds_campo( 'correo', 'Correo del grupo', 'Aparece en el bloque de redes y en el pie. Déjalo vacío para ocultarlo.', 'email' );
	cds_campo( 'whatsapp', 'WhatsApp del coordinador', 'Código de país + número, sin + ni espacios. Perú: 51987654321.' );
	cds_campo( 'form_contacto', 'Formulario de contacto (Google Forms)', 'Enlace de "Enviar" del formulario.', 'url' );
	cds_campo( 'form_ayuda', 'Formulario de solicitud de ayuda', 'El nombre debe ser opcional y "Recopilar correos" debe estar desactivado: la página promete anonimato.', 'url' );
	cds_campo( 'privacidad', 'Aviso de privacidad (letra pequeña)' );
	echo '</table>';

	echo '<h2>Ubicación y redes</h2><table class="form-table" role="presentation">';
	cds_campo( 'coordenadas', 'Coordenadas del templo', 'En Google Maps: clic derecho sobre el templo y pulsar las dos cifras. No uses enlaces cortos maps.app.goo.gl: caducan.' );
	cds_campo( 'etiqueta_mapa', 'Nombre en el mapa' );
	cds_campo( 'direccion', 'Dirección' );
	cds_campo( 'facebook', 'Facebook', '', 'url' );
	cds_campo( 'instagram', 'Instagram', 'Dirección del perfil, por ejemplo https://www.instagram.com/usuario/. Vacío: el enlace no aparece.', 'url' );
	echo '</table>';

	echo '<h2>Campaña de donaciones</h2><table class="form-table" role="presentation">';
	cds_campo( 'form_donacion', 'Formulario para registrar una donación', 'Este formulario NO es anónimo: se pide nombre y teléfono para coordinar la entrega.', 'url' );
	cds_campo( 'csv_donaciones', 'Hoja de avance publicada como CSV', 'Opcional. Si la llenas, el contador se actualiza solo desde Google Sheets (pestaña "Avance": item, meta, unidad, actual).', 'url' );
	cds_campo( 'necesidades', 'Lista de necesidades (si no hay hoja)', 'Una por línea: producto | meta | recibido | unidad. Ejemplo: Arroz | 50 | 32 | kg', 'textarea' );
	cds_campo( 'conteo', 'Conteo real (manda sobre la hoja)', 'Lo que el equipo contó en la capilla. Una por línea: producto | recibido | detalle (opcional). El nombre debe ser igual al de la lista. Estos números se muestran siempre, aunque la hoja diga otra cosa; los productos que no estén aquí siguen saliendo de la hoja. Ejemplo: Arroz | 12 | 16 unidades', 'textarea' );
	cds_campo( 'metas', 'Metas (mandan sobre la hoja)', 'Una por línea: producto | meta. El nombre debe ser igual al de la lista. Los productos que no estén aquí usan la meta de la hoja. Ejemplo: Arroz | 30', 'textarea' );
	cds_campo( 'necesidades_confirmadas', 'Lista confirmada por pastoral social', 'Mientras no esté marcada, la página muestra la etiqueta "Ejemplo / Por confirmar".', 'checkbox' );
	echo '</table>';

	echo '<h2>Bot de preguntas frecuentes</h2><table class="form-table" role="presentation">';
	cds_campo( 'bot_fallback', 'Respuesta cuando el bot no entiende' );
	echo '</table><p>Las preguntas y respuestas del bot se editan en el menú <strong>Preguntas del bot</strong>.</p>';

	submit_button( 'Guardar cambios' );
	echo '</form>';
	if ( function_exists( 'cds_ig_panel' ) ) {
		cds_ig_panel(); // Formulario aparte: el token nunca viaja con el resto de ajustes.
	}
	echo '</div>';
}
