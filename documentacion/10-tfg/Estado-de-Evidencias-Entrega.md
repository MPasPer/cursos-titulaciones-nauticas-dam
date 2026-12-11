# Estado de evidencias de la entrega académica

**Descripción:** Relación entre afirmaciones de la memoria, documentación disponible y evidencia pendiente, para evitar confundir diseño, construcción y funcionamiento.

**Versión:** 0.6 · **Estado:** En elaboración · **Fecha:** 2026-12-07.

## Índice

1. [Situación del corte](#1-situación-del-corte)
2. [Modelo y publicación de diagramas](#2-modelo-y-publicación-de-diagramas)
3. [Cierre de la versión académica](#3-cierre-de-la-versión-académica)

## 1. Situación del corte

### Comprobaciones comunicadas hasta el 5 de diciembre

| Recorrido | Entorno y resultado | Evidencia y seguimiento |
|---|---|---|
| Pruebas de funcionalidad | El responsable comunicó 168 pruebas superadas con Laravel y SQLite. | Guardar el resumen de ejecución junto con la fecha y la revisión del código que se comprima. |
| Consulta del curso | En el portátil, con Laravel y MySQL en 3316, el Gestor accedió a la empresa, abrió Buscar Actas, localizó CY-DIC-2026-MLG y consultó sus prácticas. | [Figuras 6.1 y 6.2 de la memoria](entrega-proyecto/memoria.md#del-directorio-a-la-ficha-del-acta). La figura 6.3 documenta el aviso por código interno duplicado. |
| Instalación en el segundo equipo | La apertura de la ficha requirió recuperar una vista y ajustar permisos de lectura. Tras la corrección se completó el recorrido anterior. | Repetir el arranque desde la copia de entrega y comprobar también la recuperación de un adjunto de muestra. |
| Adaptación de la interfaz | El acceso y los controles disponen de estilos para ventanas estrechas. | Registrar dispositivo, orientación y resultado al comprobar el recorrido en móvil y tableta. |

### Revisión del 7 de diciembre

El autor revisó el contenido y la duración de la presentación y los dio por correctos. La versión de la defensa se abre desde el [índice de entrega](entrega-proyecto/README.md).

Tras la revisión del capítulo 10, la memoria y el índice de entrega contienen 62 referencias locales a 23 archivos distintos. Los 23 enlaces a apartados apuntan a encabezados existentes. Hay además dos enlaces al mismo repositorio privado. Para 17 destinos locales se localizaron archivos en los bloques, copias o exportaciones disponibles. Los otros seis son los README de dominio, requisitos, procesos, casos de uso, arquitectura y diseño, cuyas rutas constan en el inventario de la copia de entrega.

Se comprobó la lectura del Gantt y del calendario académico de diciembre en los dos PDF aportados por el autor. También se localizó el índice HTML de Visual Paradigm. La entrega incorpora los dos PDF. La revisión de rutas se ha realizado sobre la copia destinada al tribunal. La ejecución de la instalación limpia en Windows requiere una comprobación independiente.


## 2. Modelo y publicación de diagramas

El [mapa de anexos](Mapa-de-Anexos.md) permite seguir la incorporación de un alumno desde el proceso PRC-003 hasta el caso de uso CU-008 y la actividad DA-007. Las fichas conservan su propio estado de revisión. Para examinar el modelo, la entrega incluye una copia navegable en [Visual Paradigm](../07-diseno/visual-paradigm/publicacion/index.html).

La comprobación local anterior a la incorporación de esos enlaces examinó 6.362 archivos y no registró incidencias en los enlaces de la memoria ni del mapa entonces disponible. En la exportación se identificaron referencias a posiciones internas ausentes en fichas de tablas y una imagen que falta en una vista auxiliar de CU-008. El diagrama DA-007 está disponible por separado. En la copia de entrega, las referencias a columnas sin ancla abren la ficha de la tabla. La vista auxiliar ofrece un enlace a DA-007. La comprobación interactiva en el portátil sigue pendiente.

## 3. Cierre de la versión académica

La memoria recoge las estimaciones del documento de avance del 4 de noviembre de 2026: 2.040 horas y 13,56 € mensuales asociados al dominio. Las figuras 6.1 a 6.3 documentan la búsqueda, la ficha con prácticas y la validación del código interno. La defensa incorpora el recorrido revisado por el autor.

| Elemento | Comprobación |
|---|---|
| Memoria | PDF con índice navegable, tres capturas de la aplicación y dos anexos gráficos incorporados. |
| Defensa | Presentación editable con notas. Primer bloque de 15 minutos de exposición y segundo bloque de 15 minutos en la aplicación. |
| Código y pruebas | Se han recuperado las pruebas funcionales de los bloques de implementación. El resultado histórico de 168 corresponde al portátil. |
| Instalación limpia | Se suministran el SQL de restauración, el acceso local de demostración y las consultas de comprobación. Pendiente de ensayo integral en Windows con MySQL 8.4 y PHP 8.6. |

[Memoria del proyecto](entrega-proyecto/memoria.md) · [Mapa de anexos](Mapa-de-Anexos.md).
