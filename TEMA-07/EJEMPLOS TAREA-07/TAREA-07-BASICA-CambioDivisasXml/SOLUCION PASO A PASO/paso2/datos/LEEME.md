# Copia guardada de los cambios del Banco Central Europeo

`eurofxref-daily.xml` es la respuesta, tal cual, de
<https://www.ecb.europa.eu/stats/eurofxref/eurofxref-daily.xml>
descargada el 15/12/2026: cambios de referencia del euro del día 2026-12-14 (29 monedas más el euro).

La aplicación la usa:

- siempre que exista la variable de entorno `MODO_SIN_RED=1` (así se hacen las pruebas: los resultados no cambian
  de un día para otro);
- sin esa variable, solo si no se puede descargar el XML del día (sin red, el BCE no responde...).

Las descargas se guardan en `cache/eurofxref-hoy.xml` (se crea sola) y valen hasta que cambia el día, para no pedir
el mismo fichero al BCE en cada visita: lo publica una vez al día, hacia las 16:00 (hora de Fráncfort), los días laborables.

Fuente: Banco Central Europeo, tipos de cambio de referencia del euro
(<https://www.ecb.europa.eu/stats/policy_and_exchange_rates/euro_reference_exchange_rates/html/index.es.html>).
Son cambios orientativos, publicados solo a título informativo.
