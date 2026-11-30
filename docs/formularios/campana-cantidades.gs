// Campaña de Navidad por CANTIDADES (reemplaza a la lista de casillas de campana-avance.gs).
// Se ejecuta una vez desde Apps Script con la cuenta diocesisdechosica.zona3@gmail.com.
// Se puede volver a ejecutar: borra y rehace las preguntas de productos y la pestaña Avance.
//
// Qué hace campanaPorCantidades():
//   1. En el formulario de donación cambia "¿Qué va a traer?" (casillas) y "¿En qué
//      cantidades?" por una pregunta de número por producto: "Arroz (kilos)",
//      "Sal (kilos)"… Solo acepta números enteros; en blanco = no lo trae.
//      Google Forms no puede mostrar una pregunta solo si se marca una casilla, por eso
//      van todas a la vista y se deja en blanco lo que no se trae.
//   2. La pestaña "Avance" suma, por producto, las cantidades de las filas con
//      "¿Llegó?" marcado. Busca las columnas por su título (MATCH) y usa columnas
//      completas: ya no se descuadra cuando Forms inserta filas o columnas
//      (ese era el error: la fórmula había pasado a empezar en la fila 3).
//   3. La hoja pública (solo la tabla, sin datos personales) copia Avance con IMPORTRANGE.

var FORM_ID = '10TIQ4HZs80oyacAgaHpoq2-7I5umzvWoyEBA4WuW-ZQ';
var PUBLICO_ID = '1Etjbyv-KlXfLrg4m_fEYmxH6yMNUCX9VzA9mOeKn0vU';

// [nombre en la web, meta, unidad] (metas bajadas el 29/11/2026)
var PRODUCTOS = [
  ['Arroz', 30, 'kilos'], ['Azúcar', 30, 'kilos'], ['Aceite', 20, 'litros'],
  ['Menestras', 15, 'kilos'], ['Fideos', 15, 'kilos'], ['Leche', 30, 'tarros'],
  ['Latas de atún', 30, 'latas'], ['Panetón', 20, 'unidades'], ['Avena', 15, 'bolsas'],
  ['Sal', 25, 'kilos'], ['Papel higiénico', 40, 'rollos'], ['Agua', 30, 'botellas']
];

// 29/11/2026: la hoja se dejó igual que la web (cuaderno del conteo en la capilla).
// No se cambió lo que anotó cada donante: ajustarAlConteo() agrega UNA fila
// "Ajuste: conteo en la capilla" con la diferencia, marcada como llegada, y pone
// las metas de PRODUCTOS en la pestaña Avance. Si ya cuadra, no agrega nada.
var CONTEO = { 'Arroz': 12, 'Aceite': 8.1, 'Latas de atún': 14, 'Avena': 6, 'Fideos': 4.85,
  'Leche': 12, 'Papel higiénico': 48, 'Menestras': 5.6 };

function ajustarAlConteo() {
  var METAS = {};
  PRODUCTOS.forEach(function (p) { METAS[p[0]] = p[1]; });
  var form = FormApp.openById(FORM_ID);
  var libro = SpreadsheetApp.openById(form.getDestinationId());
  var resp = libro.getSheets().filter(function (h) { return h.getFormUrl(); })[0];
  var avance = libro.getSheetByName('Avance');
  SpreadsheetApp.flush();
  var filas = avance.getRange(2, 1, avance.getLastRow() - 1, 5).getValues();
  var cab = resp.getRange(1, 1, 1, resp.getLastColumn()).getValues()[0];
  var fila = cab.map(function () { return ''; });
  var cambios = 0;
  filas.forEach(function (f, i) {
    var item = f[0];
    if (METAS[item] !== undefined && f[1] !== METAS[item]) avance.getRange(i + 2, 2).setValue(METAS[item]);
    if (CONTEO[item] === undefined) return;
    var col = cab.indexOf(f[4]);
    var diferencia = Math.round((CONTEO[item] - Number(f[3])) * 100) / 100;
    Logger.log(item + ': hoja ' + f[3] + ' -> conteo ' + CONTEO[item] + ' (ajuste ' + diferencia + ')');
    if (col < 0) throw new Error('No encuentro la columna ' + f[4]);
    if (diferencia !== 0) { fila[col] = diferencia; cambios++; }
  });
  if (cambios) {
    var cNombre = cab.findIndex(function (t) { return /nombre/i.test(t); });
    var cOtro = cab.indexOf(TITULO_OTRO);
    var cLlego = cab.indexOf('¿Llegó?');
    if (cLlego < 0) throw new Error('No encuentro la columna ¿Llegó?');
    fila[0] = new Date();
    if (cNombre >= 0) fila[cNombre] = 'Ajuste: conteo en la capilla';
    if (cOtro >= 0) fila[cOtro] = 'Ajuste para que el total sea igual al cuaderno del conteo (29/11/2026). No es una donación.';
    fila[cLlego] = true;
    resp.appendRow(fila);
    resp.getRange(resp.getLastRow(), cLlego + 1).insertCheckboxes().setValue(true);
  }
  SpreadsheetApp.flush();
  Logger.log('AVANCE: ' + JSON.stringify(avance.getRange(1, 1, filas.length + 1, 4).getDisplayValues()));
}

// 29/11/2026: cambio de 5 productos SIN perder lo ya recibido. Se renombran las
// preguntas (no se borran): el formulario de la web sigue enviando al mismo
// "entry", y la columna de respuestas y sus "¿Llegó?" siguen sumando.
// [nombre viejo, unidad vieja, nombre nuevo, unidad nueva]
var CAMBIOS = [
  ['Conservas', 'latas', 'Latas de atún', 'latas'],
  ['Chocolate para taza', 'tabletas', 'Avena', 'bolsas'],
  ['Juguetes nuevos', 'juguetes', 'Sal', 'kilos'],
  ['Ropa de abrigo', 'prendas', 'Papel higiénico', 'rollos'],
  ['Útiles de aseo', 'unidades', 'Agua', 'botellas']
];

function cambiarProductos() {
  var form = FormApp.openById(FORM_ID);
  var libro = SpreadsheetApp.openById(form.getDestinationId());
  var resp = libro.getSheets().filter(function (h) { return h.getFormUrl(); })[0];
  var avance = libro.getSheetByName('Avance');
  var filas = avance.getRange(1, 1, avance.getLastRow(), 5).getValues();
  CAMBIOS.forEach(function (c) {
    var viejo = c[0] + ' (' + c[1] + ')';
    var nuevo = c[2] + ' (' + c[3] + ')';
    form.getItems().forEach(function (it) { if (it.getTitle() === viejo) it.setTitle(nuevo); });
    // Forms suele renombrar la columna solo; si no, se hace aquí (la columna es la misma).
    var cab = resp.getRange(1, 1, 1, resp.getLastColumn()).getValues()[0];
    var col = cab.indexOf(viejo);
    if (col >= 0 && cab.indexOf(nuevo) < 0) resp.getRange(1, col + 1).setValue(nuevo);
    for (var r = 1; r < filas.length; r++) {
      if (filas[r][0] === c[0]) {
        avance.getRange(r + 1, 1).setValue(c[2]);
        avance.getRange(r + 1, 3).setValue(c[3]);
        avance.getRange(r + 1, 5).setValue(nuevo);
      }
    }
  });
  // La ayuda de la sección ya no habla de juguetes.
  form.getItems(FormApp.ItemType.SECTION_HEADER).forEach(function (it) {
    if (it.getTitle() === TITULO_SECCION) {
      it.asSectionHeaderItem().setHelpText(
        'Escriba solo el número en lo que va a traer. Deje en blanco lo que no va a traer.\n' +
        'Ejemplo: si trae 5 kilos de arroz, escriba 5 en "Arroz (kilos)".');
    }
  });
  SpreadsheetApp.flush();
  revisar();
}

var TITULO_SECCION = '¿Qué va a traer y cuánto?';
var TITULO_OTRO = '¿Trae otra cosa?';

function campanaPorCantidades() {
  var form = FormApp.openById(FORM_ID);
  var titulos = PRODUCTOS.map(pregunta);
  var quitar = ['¿Qué va a traer?', '¿En qué cantidades?', TITULO_SECCION, TITULO_OTRO].concat(titulos);

  // 1. Formulario
  form.getItems().forEach(function (it) {
    if (quitar.indexOf(it.getTitle()) >= 0) form.deleteItem(it);
  });
  // Las preguntas de productos van justo después del celular.
  var pos = form.getItems().filter(function (it) { return /celular/i.test(it.getTitle()); })[0].getIndex() + 1;
  var seccion = form.addSectionHeaderItem().setTitle(TITULO_SECCION).setHelpText(
    'Escriba solo el número en lo que va a traer. Deje en blanco lo que no va a traer.\n' +
    'Ejemplo: si trae 5 kilos de arroz, escriba 5 en "Arroz (kilos)".'
  );
  form.moveItem(seccion.getIndex(), pos);
  var validacion = FormApp.createTextValidation()
    .setHelpText('Escriba solo el número, sin letras. Por ejemplo: 5')
    .requireWholeNumber()
    .build();
  PRODUCTOS.forEach(function (p, i) {
    var item = form.addTextItem().setTitle(pregunta(p)).setRequired(false).setValidation(validacion);
    form.moveItem(item.getIndex(), pos + 1 + i);
  });
  var otro = form.addTextItem().setTitle(TITULO_OTRO).setRequired(false)
    .setHelpText('Escriba qué y cuánto. Por ejemplo: 3 paquetes de galletas.');
  form.moveItem(otro.getIndex(), pos + 1 + PRODUCTOS.length);

  // 2. Avance (en la hoja de respuestas, privada)
  var libro = SpreadsheetApp.openById(form.getDestinationId());
  var resp = libro.getSheets().filter(function (h) { return h.getFormUrl(); })[0];
  if (resp.getMaxColumns() < 78) resp.insertColumnsAfter(resp.getMaxColumns(), 78 - resp.getMaxColumns());
  var h = "'" + resp.getName() + "'!";
  var datos = h + '$A:$BZ';
  var cabecera = h + '$1:$1';
  var llego = 'INDEX(' + datos + ',0,MATCH("¿Llegó?",' + cabecera + ',0))';
  var avance = libro.getSheetByName('Avance') || libro.insertSheet('Avance');
  avance.clear();
  var filas = [['item', 'meta', 'unidad', 'actual', 'pregunta del formulario']];
  PRODUCTOS.forEach(function (p, i) {
    var f = i + 2;
    filas.push([p[0], p[1], p[2],
      '=IFERROR(SUMIFS(INDEX(' + datos + ',0,MATCH($E' + f + ',' + cabecera + ',0)),' + llego + ',TRUE),0)',
      pregunta(p)]);
  });
  avance.getRange(1, 1, filas.length, 5).setValues(filas);
  avance.getRange(1, 1, 1, 5).setFontWeight('bold').setBackground('#FDF3D2');
  avance.setFrozenRows(1);
  avance.getRange(filas.length + 2, 1).setValue(
    'Las metas (columna B) son de ejemplo: cámbielas cuando pastoral las confirme. ' +
    'La columna "actual" se llena sola con lo que tiene marcado "¿Llegó?". ' +
    'Si cambia un producto, cambie también su pregunta en el formulario (columna E).');

  // 3. Hoja pública: solo item, meta, unidad, actual
  var publico = SpreadsheetApp.openById(PUBLICO_ID).getSheets()[0];
  publico.clear();
  publico.getRange('A1').setFormula('=IMPORTRANGE("' + libro.getUrl() + '","Avance!A1:D' + filas.length + '")');

  SpreadsheetApp.flush();
  revisar();
}

function pregunta(p) {
  return p[0] + ' (' + p[2] + ')';
}

function revisar() {
  var form = FormApp.openById(FORM_ID);
  form.getItems().forEach(function (it, i) { Logger.log('PREGUNTA ' + i + ' [' + it.getType() + '] ' + it.getTitle()); });
  var libro = SpreadsheetApp.openById(form.getDestinationId());
  var resp = libro.getSheets().filter(function (h) { return h.getFormUrl(); })[0];
  Logger.log('CABECERA: ' + resp.getRange(1, 1, 1, resp.getLastColumn()).getValues()[0].join(' | '));
  Logger.log('AVANCE: ' + JSON.stringify(libro.getSheetByName('Avance').getRange(1, 1, PRODUCTOS.length + 1, 4).getDisplayValues()));
  Logger.log('PUBLICA: ' + JSON.stringify(SpreadsheetApp.openById(PUBLICO_ID).getSheets()[0].getRange(1, 1, 4, 4).getDisplayValues()));
}
