# Respuestas guardadas de Open-Meteo (modo sin red)

Con la variable de entorno `MODO_SIN_RED=1` la aplicación no llama a Open-Meteo: `OpenMeteo::descargar()` lee
de esta carpeta la respuesta **real** que se guardó para la misma URL. El nombre de cada fichero es el `md5()` de
la URL de la petición (si cambias los parámetros de la URL, ya no la encuentra).

Descargadas el 15/12/2026 (hora de los datos: 2026-12-15T13:30). Ábrelas para ver cómo es una respuesta: `current`
con el tiempo actual y `daily` con **columnas paralelas** (`time[i]`, `temperature_2m_max[i]`... son los datos del día `i`).

| Id | Concello | Fichero |
|---|---|---|
| `cangas` | Cangas | `9c95850afa1af52de7484899ddab598a.json` |
| `baiona` | Baiona | `52180b1442fe48b169bd309dd1c672df.json` |
| `fisterra` | Fisterra | `dbe2d27db948155d34ca3aa4a633cb07.json` |
| `santiago` | Santiago de Compostela | `d544b343419c114fa5ca7d0bd9e21ec2.json` |
| `allariz` | Allariz | `986753e73ddfb87ca0312bcb48fac845.json` |
| `folgoso` | Folgoso do Courel | `d4e7d4fa4aa073c6a4be4910b64fcd2e.json` |
| `cervantes` | Cervantes | `928e2d773db7ba4fb0188b14557726f1.json` |
| `ribadeo` | Ribadeo | (ninguno: sin red, «el servicio no responde») |

Para trabajar sin conexión:

```bash
# Linux / macOS / Git Bash
MODO_SIN_RED=1 php -S localhost:8000 -t public
```

```powershell
# PowerShell
$env:MODO_SIN_RED = '1'; php -S localhost:8000 -t public
```

Datos: [Open-Meteo.com](https://open-meteo.com/), licencia CC BY 4.0.
