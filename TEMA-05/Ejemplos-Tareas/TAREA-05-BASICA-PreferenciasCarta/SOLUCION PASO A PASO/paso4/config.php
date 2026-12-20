<?php
/*
 * >>> PASO 4 de 4 (ÚLTIMO): SOLUCIÓN COMPLETA <<<
 *
 * TAREA-05 BÁSICA: Preferencias de la carta del Bar Baio
 *  - config.php: los datos (la carta, los textos de la interfaz en tres idiomas), las listas blancas de las
 *    preferencias con su valor por defecto y las constantes de las cookies (y la zona horaria de las fechas).
 */
declare(strict_types=1);

// preferencias: valores permitidos de cada una (lista blanca) y valor por defecto
const LISTA_BLANCA = [
    'idioma'    => ['gl', 'es', 'en'],
    'tema'      => ['claro', 'oscuro', 'contraste'],
    'letra'     => ['pequena', 'normal', 'grande'],
    'alergenos' => ['si', 'no'],
];
const POR_DEFECTO = [
    'idioma'    => 'gl',
    'tema'      => 'claro',
    'letra'     => 'normal',
    'alergenos' => 'si',
];

// cookies: días que se recuerdan las preferencias si se marca "Recordar"
const DIAS_RECORDAR = 30;
// cookies: todas las de la carta (para restablecer), días del contador de visitas, zona horaria y locales
const COOKIES_CARTA = ['idioma', 'tema', 'letra', 'alergenos', 'recordar', 'visitas', 'ultima_visita'];
const DIAS_VISITAS = 365;
const LOCALES = ['gl' => 'gl_ES', 'es' => 'es_ES', 'en' => 'en_GB'];   // para IntlDateFormatter
date_default_timezone_set('Europe/Madrid');

// categorías de la carta (en el orden en que se muestran) y alérgenos, en los tres idiomas
const CATEGORIAS = [
    'tapas'    => ['gl' => 'Tapas', 'es' => 'Tapas', 'en' => 'Tapas'],
    'raciones' => ['gl' => 'Racións', 'es' => 'Raciones', 'en' => 'Sharing plates'],
    'postres'  => ['gl' => 'Sobremesas', 'es' => 'Postres', 'en' => 'Desserts'],
    'bebidas'  => ['gl' => 'Bebidas', 'es' => 'Bebidas', 'en' => 'Drinks'],
];
const ALERGENOS = [
    'gluten'       => ['gl' => 'glute', 'es' => 'gluten', 'en' => 'gluten'],
    'lacteos'      => ['gl' => 'lácteos', 'es' => 'lácteos', 'en' => 'milk'],
    'huevo'        => ['gl' => 'ovo', 'es' => 'huevo', 'en' => 'egg'],
    'pescado'      => ['gl' => 'peixe', 'es' => 'pescado', 'en' => 'fish'],
    'moluscos'     => ['gl' => 'moluscos', 'es' => 'moluscos', 'en' => 'molluscs'],
    'frutos_secos' => ['gl' => 'froitos de casca', 'es' => 'frutos de cáscara', 'en' => 'tree nuts'],
    'sulfitos'     => ['gl' => 'sulfitos', 'es' => 'sulfitos', 'en' => 'sulphites'],
];

// la carta: nombre en los tres idiomas, precio, categoría y alérgenos de cada plato
const PLATOS = [
    ['nombre' => ['gl' => 'Pementos de Padrón', 'es' => 'Pimientos de Padrón', 'en' => 'Padrón peppers'],
     'precio' => 6.50, 'categoria' => 'tapas', 'alergenos' => []],
    ['nombre' => ['gl' => 'Croquetas caseiras de lacón', 'es' => 'Croquetas caseras de lacón', 'en' => 'Homemade ham croquettes'],
     'precio' => 7.00, 'categoria' => 'tapas', 'alergenos' => ['gluten', 'lacteos', 'huevo']],
    ['nombre' => ['gl' => 'Mexillóns ao vapor', 'es' => 'Mejillones al vapor', 'en' => 'Steamed mussels'],
     'precio' => 8.00, 'categoria' => 'tapas', 'alergenos' => ['moluscos']],
    ['nombre' => ['gl' => 'Polbo á feira', 'es' => 'Pulpo a la gallega', 'en' => 'Galician-style octopus'],
     'precio' => 14.50, 'categoria' => 'raciones', 'alergenos' => ['moluscos']],
    ['nombre' => ['gl' => 'Zamburiñas á grella', 'es' => 'Zamburiñas a la plancha', 'en' => 'Grilled queen scallops'],
     'precio' => 12.00, 'categoria' => 'raciones', 'alergenos' => ['moluscos']],
    ['nombre' => ['gl' => 'Empanada de xoubas', 'es' => 'Empanada de sardinillas', 'en' => 'Sardine pie'],
     'precio' => 9.00, 'categoria' => 'raciones', 'alergenos' => ['gluten', 'pescado', 'huevo']],
    ['nombre' => ['gl' => 'Raxo con patacas', 'es' => 'Raxo con patatas', 'en' => 'Pork strips with chips'],
     'precio' => 11.00, 'categoria' => 'raciones', 'alergenos' => []],
    ['nombre' => ['gl' => 'Torta de Santiago', 'es' => 'Tarta de Santiago', 'en' => 'Santiago almond cake'],
     'precio' => 5.00, 'categoria' => 'postres', 'alergenos' => ['frutos_secos', 'huevo']],
    ['nombre' => ['gl' => 'Filloas con mel', 'es' => 'Filloas con miel', 'en' => 'Galician crêpes with honey'],
     'precio' => 4.50, 'categoria' => 'postres', 'alergenos' => ['gluten', 'lacteos', 'huevo']],
    ['nombre' => ['gl' => 'Albariño Rías Baixas (copa)', 'es' => 'Albariño Rías Baixas (copa)', 'en' => 'Albariño Rías Baixas (glass)'],
     'precio' => 3.50, 'categoria' => 'bebidas', 'alergenos' => ['sulfitos']],
    ['nombre' => ['gl' => 'Auga mineral', 'es' => 'Agua mineral', 'en' => 'Mineral water'],
     'precio' => 1.80, 'categoria' => 'bebidas', 'alergenos' => []],
];

// textos de la interfaz en los tres idiomas (t('clave') busca aquí el del idioma elegido)
const TEXTOS = [
    'gl' => [
        'titulo'              => 'A carta do Bar Baio',
        'subtitulo'           => 'Rúa do Porto · Tapas, racións e viños da ría',
        'ir_preferencias'     => 'Preferencias',
        'lista_alergenos'     => 'Alérxenos',
        'sin_alergenos'       => 'ningún',
        'iva'                 => 'Prezos en euros, IVE incluído.',
        'titulo_preferencias' => 'Preferencias da carta',
        'explicacion'         => 'Escolle como queres ver a carta. As preferencias gárdanse en cookies deste navegador.',
        'idioma'              => 'Idioma',
        'tema'                => 'Tema de cor',
        'letra'               => 'Tamaño da letra',
        'alergenos'           => 'Mostrar alérxenos',
        'idioma_gl'           => 'Galego',
        'idioma_es'           => 'Español',
        'idioma_en'           => 'English',
        'tema_claro'          => 'Claro',
        'tema_oscuro'         => 'Escuro',
        'tema_contraste'      => 'Alto contraste',
        'letra_pequena'       => 'Pequena',
        'letra_normal'        => 'Normal',
        'letra_grande'        => 'Grande',
        'alergenos_si'        => 'Si',
        'alergenos_no'        => 'Non',
        'guardar'             => 'Gardar',
        'volver'              => 'Volver á carta',
        'error_valor'         => 'Escolle unha opción válida en «%s».',
        'guardado'            => 'Preferencias gardadas.',
        'recordar'            => 'Recordar neste navegador durante %d días',
        'restablecer'         => 'Restablecer',
        'restablecido'        => 'Preferencias restablecidas: borráronse as cookies da carta.',
        'primera_visita'      => 'Benvida ou benvido ao Bar Baio! É a túa primeira visita.',
        'visita_numero'       => 'Esta é a túa visita número %d.',
        'visita_anterior'     => 'A túa visita anterior foi o %s.',
        'formato_fecha'       => "d 'de' MMMM 'de' y, HH:mm",
    ],
    'es' => [
        'titulo'              => 'La carta del Bar Baio',
        'subtitulo'           => 'Rúa do Porto · Tapas, raciones y vinos de la ría',
        'ir_preferencias'     => 'Preferencias',
        'lista_alergenos'     => 'Alérgenos',
        'sin_alergenos'       => 'ninguno',
        'iva'                 => 'Precios en euros, IVA incluido.',
        'titulo_preferencias' => 'Preferencias de la carta',
        'explicacion'         => 'Elige cómo quieres ver la carta. Las preferencias se guardan en cookies de este navegador.',
        'idioma'              => 'Idioma',
        'tema'                => 'Tema de color',
        'letra'               => 'Tamaño de letra',
        'alergenos'           => 'Mostrar alérgenos',
        'idioma_gl'           => 'Galego',
        'idioma_es'           => 'Español',
        'idioma_en'           => 'English',
        'tema_claro'          => 'Claro',
        'tema_oscuro'         => 'Oscuro',
        'tema_contraste'      => 'Alto contraste',
        'letra_pequena'       => 'Pequeña',
        'letra_normal'        => 'Normal',
        'letra_grande'        => 'Grande',
        'alergenos_si'        => 'Sí',
        'alergenos_no'        => 'No',
        'guardar'             => 'Guardar',
        'volver'              => 'Volver a la carta',
        'error_valor'         => 'Elige una opción válida en «%s».',
        'guardado'            => 'Preferencias guardadas.',
        'recordar'            => 'Recordar en este navegador durante %d días',
        'restablecer'         => 'Restablecer',
        'restablecido'        => 'Preferencias restablecidas: se han borrado las cookies de la carta.',
        'primera_visita'      => '¡Bienvenida o bienvenido al Bar Baio! Es tu primera visita.',
        'visita_numero'       => 'Esta es tu visita número %d.',
        'visita_anterior'     => 'Tu visita anterior fue el %s.',
        'formato_fecha'       => "d 'de' MMMM 'de' y, HH:mm",
    ],
    'en' => [
        'titulo'              => 'Bar Baio menu',
        'subtitulo'           => 'Rúa do Porto · Tapas, sharing plates and local wines',
        'ir_preferencias'     => 'Preferences',
        'lista_alergenos'     => 'Allergens',
        'sin_alergenos'       => 'none',
        'iva'                 => 'Prices in euros, VAT included.',
        'titulo_preferencias' => 'Menu preferences',
        'explicacion'         => 'Choose how you want to see the menu. Your preferences are stored in cookies in this browser.',
        'idioma'              => 'Language',
        'tema'                => 'Colour theme',
        'letra'               => 'Text size',
        'alergenos'           => 'Show allergens',
        'idioma_gl'           => 'Galego',
        'idioma_es'           => 'Español',
        'idioma_en'           => 'English',
        'tema_claro'          => 'Light',
        'tema_oscuro'         => 'Dark',
        'tema_contraste'      => 'High contrast',
        'letra_pequena'       => 'Small',
        'letra_normal'        => 'Normal',
        'letra_grande'        => 'Large',
        'alergenos_si'        => 'Yes',
        'alergenos_no'        => 'No',
        'guardar'             => 'Save',
        'volver'              => 'Back to the menu',
        'error_valor'         => 'Choose a valid option for «%s».',
        'guardado'            => 'Preferences saved.',
        'recordar'            => 'Remember in this browser for %d days',
        'restablecer'         => 'Reset',
        'restablecido'        => 'Preferences reset: the menu cookies have been deleted.',
        'primera_visita'      => 'Welcome to Bar Baio! This is your first visit.',
        'visita_numero'       => 'This is your visit number %d.',
        'visita_anterior'     => 'Your previous visit was on %s.',
        'formato_fecha'       => 'd MMMM y, HH:mm',
    ],
];
