# Coordinación entre FAV y Cursos

**Descripción:** Regla de conservación y actualización de documentos y modelos comunes de `federacion-vela/` y `cursos-titulaciones-nauticas/`.

**Versión:** 1.1 · **Estado:** En revisión · **Fecha:** 2026-11-19.

## Índice

1. [Responsabilidad de las copias](#1-responsabilidad-de-las-copias)
2. [Modelo editable](#2-modelo-editable)
3. [Documentación compartida](#3-documentación-compartida)
4. [Entrega provisional](#4-entrega-provisional)

## 1. Responsabilidad de las copias

FAV conserva el modelo general, la documentación común y el material de trabajo. Cursos conserva la documentación y modelo seleccionados para la entrega y posterior publicación. Preparar una entrega no elimina ni deja fuera de FAV documentos comunes creados durante ese trabajo. La correspondencia se registra en el inventario de pares de este bloque.

Los documentos funcionales comunes deben reflejar la misma decisión en ambos proyectos. Las guías internas de construcción y el histórico de trabajo pueden permanecer en FAV. Los títulos, portada, memoria y organización de entrega pueden ser específicos de Cursos; sus originales o copias identificadas deben conservarse también como material de preparación en FAV. No es necesario que todos los archivos tengan idénticos bytes: las adaptaciones de presentación y enlaces se identifican y no cambian el significado funcional.

## 2. Modelo editable

Mientras el modelo sea común, el archivo de trabajo principal será `fav.vpp`. `cursos.vpp` se obtiene como copia para cada corte de entrega. No editar alternativamente los dos como si fueran modelos independientes.

El responsable confirma el 19 de noviembre de 2026 que ha pasado el VPP actualizado desde Cursos a FAV. Desde ahora crea y modifica los diagramas únicamente en `fav.vpp`. Esta confirmación registra la operación realizada por el responsable; no equivale a una comparación binaria de ambos archivos por esta revisión.

Desde ese momento, realizar los cambios generales en FAV y copiar el modelo a Cursos cuando se prepare una entrega. Si comienza una adaptación exclusivamente académica o de despliegue de Cursos, registrar la diferencia y el modelo del que procede antes de modificar; una copia posterior de FAV no debe sobrescribir esa adaptación sin conciliación.

Las nuevas imágenes se exportan desde el modelo principal `fav.vpp` y se incorporan a las carpetas de imágenes de Cursos. No trasladar el resto de JPG históricos de FAV. Al preparar una entrega, actualizar también `cursos.vpp` desde la misma versión de FAV para mantener correspondencia con las exportaciones. Conservar la documentación común y los registros de contraste en ambos proyectos.

## 3. Documentación compartida

Cada bloque identifica archivos añadidos, sustituidos, origen, destino y adaptaciones. Los documentos comunes nuevos se incluyen en ambos proyectos, o se registra expresamente la copia general equivalente. El cambio de actor, regla o relación se propaga a la documentación común afectada; una revisión pendiente se señala y no impide publicar el material provisional ya disponible.

No sustituir una ficha consolidada por otra antigua ni alterar su estado solo por trasladarla. Las referencias de implementación permanecen identificadas como material de trabajo. Las vistas agrupadas no sustituyen las fichas funcionales individuales; no se construyen diagramas individuales de casos de uso.

## 4. Entrega provisional

Se comparte documentación no definitiva para revisión del tutor Gabriel. La incorporación de fichas no acredita desarrollo ejecutable, pruebas realizadas o cierre de todos los diagramas. El código del proyecto se conserva en GitHub, fuera de memoria y anexos. No se ha enviado un mensaje al tutor ni se ha publicado mediante este paquete.

[Registro de contraste y siguiente bloque](../registros/Registro-Contraste-y-Entrega-2026-11-19.md).


## Ubicación documental de las imágenes

Las imágenes se conservan en `documentacion/07-diseno/imagenes/`, con las carpetas `diagramas-clase`, `diagramas-casos-uso`, `diagramas-actividad` y `diagramas-secuencia`. Se exportan desde fav.vpp a estas rutas; no dependen de conservar la carpeta de la aplicación de autoría en la entrega. El futuro ERD se documentará en `documentacion/08-datos/imagenes/`. VPP y XMI se conservan como material de trabajo separado.

[Aplicación de la migración](../registros/Migracion-Imagenes-a-Documentacion.md).
