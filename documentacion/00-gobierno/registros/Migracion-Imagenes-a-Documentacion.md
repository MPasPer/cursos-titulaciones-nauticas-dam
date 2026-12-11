# Migración de imágenes a la documentación

**Descripción:** Aplicación del paquete de reorganización sin borrados automáticos, conservando las imágenes y el material editable.

**Fecha:** 2026-11-19 · **Estado:** En revisión.

## Índice

1. [Aplicar el paquete](#1-aplicar-el-paquete)
2. [Comprobar antes de retirar copias](#2-comprobar-antes-de-retirar-copias)
3. [Ubicaciones y alcance](#3-ubicaciones-y-alcance)
4. [Diferencias conservadas](#4-diferencias-conservadas)

## 1. Aplicar el paquete

Extraer el ZIP dentro de `Proyectos/`, combinando `federacion-vela/` y `cursos-titulaciones-nauticas/`. Aplicarlo después del traslado integral ya descargado. Integra el bloque de contraste que se detuvo antes de entregar; no hace falta aplicar aquel borrador.

El paquete copia imágenes a su nueva ubicación y actualiza documentos e índices. No contiene instrucciones ejecutables de borrado ni modifica VPP o XMI. Si has cambiado algún documento local después de la última copia compartida, conserva esa versión y concilia la diferencia antes de reemplazarlo.

## 2. Comprobar antes de retirar copias

1. Abrir [el catálogo de imágenes](../../07-diseno/imagenes/README.md) y comprobar sus cuatro índices: 35 clases, 25 vistas agrupadas, siete actividades y una secuencia.
2. Abrir imágenes desde los índices y desde las fichas. Conservar los nombres exactos y las carpetas al subir a GitHub.
3. Consultar [la relación de archivos](Migracion-Imagenes-Archivos.csv): indica para este proyecto cada origen y destino y sus huellas SHA-256. Las imágenes trasladadas mantienen sus bytes; los índices se actualizan para sus nuevas rutas.
4. Solo después de comprobar cada destino, retirar las copias antiguas enumeradas. Si la carpeta antigua contiene archivos adicionales que no figuran en la relación, conservarlos; no borrar la carpeta completa hasta haberlos identificado y trasladado si corresponde.
5. Conservar `fav.vpp`, `cursos.vpp`, XMI, respaldos y cualquier otro archivo fuera de esa relación. No borrar `visual-paradigm/` ni `modelo/` completos.

## 3. Ubicaciones y alcance

Origen conocido: `visual-paradigm/modelo/documentacion/imagenes/`. Destino: `documentacion/07-diseno/imagenes/`, con las mismas subcarpetas de clases, casos de uso agrupados, actividad y secuencia. La relación CSV es la lista exacta de archivos antiguos retirables tras comprobarlos; no supone que otras carpetas locales estén vacías.

Las imágenes de cada proyecto se trasladan dentro de su propio proyecto. Además, las ocho exportaciones nuevas de Cursos se conservan también en FAV. No se incorporan a Cursos imágenes históricas DA/DS de FAV. Ninguna imagen se ha vuelto a generar ni alterado.

VPP y XMI son material de autoría separado; la documentación publicada se puede consultar sin Visual Paradigm. El modelo principal continúa siendo fav.vpp. Las siguientes exportaciones se guardarán directamente en las nuevas carpetas documentales. El ERD futuro tendrá su lugar en documentacion/08-datos/imagenes/.

## 4. Diferencias conservadas

Hay cuatro imágenes de clases cuyo contenido difiere entre las copias actuales de FAV y Cursos. Esta reorganización conserva íntegra la versión de cada proyecto, sin decidir cuál sustituye a la otra ni declarar una nueva validación:

- DC-000 — General Completo.jpg
- DC-004 — Requisitos, cumplimiento y reconocimiento.jpg
- DC-012 — Convocatorias y participación en Examen.jpg
- DC-027 — Economía, pagos y trazabilidad contable.jpg

Estas diferencias no bloquean el cambio de ubicación; deberán mantenerse identificadas al preparar el siguiente corte del modelo. El contraste de las ocho imágenes de comunicaciones sí está registrado con cursos(9).xmi.
