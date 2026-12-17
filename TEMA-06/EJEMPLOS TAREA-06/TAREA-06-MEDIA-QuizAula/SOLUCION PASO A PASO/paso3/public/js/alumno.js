/*
 * js/alumno.js: la pantalla del alumno (alumno.php). Pide al servidor el estado de la partida y envía las respuestas.
 * Los botones de las opciones los crea el servidor (vistas/alumno-pregunta.php): por eso se escucha el clic en el
 * documento. Qué pregunta está abierta, si todavía se puede responder y los puntos los decide el servidor.
 */
// TODO: al cargar, pedir el estado de la partida (el servidor rellena #pregunta y #marcador)

// TODO: clic en una opción: responder a la pregunta de ese número (data-numero) con esa opción (data-opcion)

// TODO: botón Salir: dejar la partida

// TODO: sondeo: cada 2 segundos se pregunta al servidor; detenerSondeo() la llama el servidor cuando termina la partida
