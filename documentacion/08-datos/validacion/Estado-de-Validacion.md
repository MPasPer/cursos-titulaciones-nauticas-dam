# Estado de validación del modelo

**Descripción:** Evidencias y límites de la línea base del 24-11-2026. Estado: En revisión.

| Comprobación | Estado y alcance |
|---|---|
| Ejecución incremental | Responsable confirma pasos y resultados esperados hasta auditoría. |
| Revisión conjunta | Responsable confirma 00–04; en 05 las siete tablas del núcleo consultadas están vacías y Tipo no tiene datos. |
| Volcado recibido | 132 CREATE TABLE, 1.984 columnas, 362 FK, dos triggers de auditoría y cero sentencias INSERT. Se conservan todas sus definiciones estructurales. |
| Instalación consolidada nueva | Preparada y contrastada estáticamente; pendiente de ejecución real en una base vacía de MySQL 8.4. |
| Restauración del respaldo | Pendiente. Leer el volcado no equivale a probar su restauración. |
| Carga inicial | Pendiente. No contiene empresa, títulos, usuarios o actas de demostración inventados. |
| Aplicación y publicación | Pendientes. No se acredita todavía creación de Acta por interfaz, permisos efectivos ni despliegue remoto. |

La revisión conjunta no prueba todas las expresiones CHECK, defaults y reglas contextuales de escritura. Los diagnósticos de FK no validan referencias polimórficas, temporales o textuales.

El ERD de preferencias de comunicación debe conservar 0..1 por Persona. La correspondencia ApunteContable–RectificacionEconomica debe ser 0..1 en ambos extremos: el JPG «Apuntes contables y causantes» fue corregido; queda por acreditar la corrección equivalente en la otra vista económica. La reorganización conserva las imágenes recibidas sin modificarlas.

No se han recibido los modelos editables de Visual Paradigm en este ZIP. Su ausencia es intencionada y no implica eliminación ni falta de trabajo realizado.
