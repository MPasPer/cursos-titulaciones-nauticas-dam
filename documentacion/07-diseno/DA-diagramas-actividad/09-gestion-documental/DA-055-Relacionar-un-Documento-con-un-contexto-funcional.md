# DA-055 — Relacionar un Documento con un contexto funcional

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-055 — Relacionar un Documento con un contexto funcional.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-055 — Relacionar un Documento con un contexto funcional |
| **Identificador** | DA-055 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa la relación autónoma de un Documento existente con un contexto funcional, diferenciando autorización de alcance, identidades de ambos extremos, admisibilidad contextual, equivalencia, revalidación y conservación de relación, fundamento e histórico exigibles. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-013 · CU-055 · CU-056 · DA-055 |
| **Dependencias** | RF-DOC-001/002/007/008/009 · RN-DOC-001/002/010/011/014/015/016 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005 · RN-CFG-009 · DOM-003 §§10.5/10.6 y cierre D14 |
| **Palabras clave** | Documento, identidad documental, clasificación, soporte, Enlace, contexto, Fecha, conservación, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión material y Documentation pendiente](#41-revisión-material-y-documentation-pendiente)
  - [4.2. Corrección confirmada y cierre material](#42-corrección-confirmada-y-cierre-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-056](../../../05-casos-uso/CU-16-gestion-documental/CU-056-Relacionar-un-Documento-con-un-contexto-funcional.md).

**Documentation exacta del diagrama:**

> Representa la relación autónoma de un Documento existente con un contexto funcional, diferenciando autorización de alcance, identidades de ambos extremos, admisibilidad contextual, equivalencia, revalidación y conservación de relación, fundamento e histórico exigibles.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa una relación documental autónoma bajo contexto de gestión y autorización específicos sobre Documento, contexto y alcance real.

**Partición Sistema — Documentation exacta:**

> Representa identificación de extremos, recuperación de reglas/relaciones, comparación de identidades, admisibilidad contextual, equivalencia/revalidación y conservación de vínculo, fundamento e histórico sin ejecutar acreditación.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una actuación autónoma de relación documental bajo contexto de gestión verificable. | N02 — Solicitar relación de Documento con contexto funcional |
| N02 | Gestor · Action | Solicitar relación de Documento con contexto funcional | Solicita añadir relación de Documento existente con contexto existente por necesidad documental propia sin duplicar identidad o concluir acreditación. | N03 — Identificar necesidad y extremos de la relación |
| N03 | Sistema · Action | Identificar necesidad y extremos de la relación | Identifica Documento, contexto y finalidad inicial para comprobar alcance de acceso sobre ambos, sin crear sujetos o asumir vínculo inexistente. | N04 — ¿Está autorizada la relación documental en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizada la relación documental en su alcance? | Comprueba facultad para asociar ambos extremos y alcance real; acceso aislado a uno no concede uso universal, tampoco entre Empresas. | [sí] N05 — Precisar finalidad y propuesta de relación documental; [no] N23 — Reunir impedimentos de relación documental |
| N05 | Gestor · Action | Precisar finalidad y propuesta de relación documental | Precisa finalidad, identidades, contexto y condiciones pertinentes de la relación autónoma, sin editar Documento o reemplazar asociaciones anteriores. | N06 — Recuperar contexto, reglas y relaciones documentales |
| N06 | Sistema · Action | Recuperar contexto, reglas y relaciones documentales | Recupera identidades, reglas y relaciones previas, clasificación/soporte e información temporal cuando pertinentes, sin inventar política o información esencial. | N07 — ¿Es suficiente el contexto de la relación? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de la relación? | Comprueba propuesta, finalidad, extremos y reglas esenciales interpretables, sin universalizar permisos o efectos probatorios. | [sí] N08 — Comparar identidades y relación documental previa; [no] N23 — Reunir impedimentos de relación documental |
| N08 | Sistema · Action | Comparar identidades y relación documental previa | Contrasta identidades/significado de Documento y contexto y relación previa; igual etiqueta, fichero, ruta o uso en otro contexto no acredita correspondencia o equivalencia. | N09 — ¿Son inequívocos los extremos y la correspondencia documental? |
| N09 | Sistema · Decision Node | ¿Son inequívocos los extremos y la correspondencia documental? | Comprueba Documento y contexto identificables sin contradicción esencial; ambigüedad impide relación afirmativa sin fusión, creación o reparación automática. | [sí] N10 — Valorar admisibilidad contextual de la relación; [no] N23 — Reunir impedimentos de relación documental |
| N10 | Sistema · Action | Valorar admisibilidad contextual de la relación | Valora finalidad/uso y condiciones pertinentes de ambos extremos, soporte/temporalidad cuando exigibles, y frontera con modificación, retirada o sustitución de vínculo previo. | N11 — ¿Es admisible la propuesta como relación documental? |
| N11 | Sistema · Decision Node | ¿Es admisible la propuesta como relación documental? | Comprueba adición conjunta sustentada sin modificar asociaciones previas; condición esencial incompatible/desconocida o mantenimiento ajeno impide aplicación. | [sí] N12 — ¿Ya está conservada la relación equivalente completa?; [no] N23 — Reunir impedimentos de relación documental |
| N12 | Sistema · Decision Node | ¿Ya está conservada la relación equivalente completa? | Comprueba mismos extremos, finalidad/condiciones y alcance actual exigible; antecedente histórico, uso en otro contexto o relación declarada no basta. | [sí] N13 — Conservar trazabilidad de relación equivalente; [no] N14 — Revalidar extremos y condiciones antes de relacionar |
| N13 | Sistema · Action | Conservar trazabilidad de relación equivalente | Conserva solicitud y relación equivalente completa verificada sin duplicar vínculo, reactivar antecedente automáticamente o producir cambio ficticio. | N19 — Reunir relación documental nueva o equivalente |
| N14 | Sistema · Action | Revalidar extremos y condiciones antes de relacionar | Antes de aplicar, comprueba Documento, contexto, propuesta/finalidad, reglas, relaciones previas y autorización actuales, sin ampliar o sobrescribir cambios intervenidos. | N15 — ¿Sigue siendo admisible la nueva relación propuesta? |
| N15 | Sistema · Decision Node | ¿Sigue siendo admisible la nueva relación propuesta? | Comprueba continuidad de adición sustentada; aparición de vínculo previo, cambio relevante o indeterminación impide propuesta anterior sin duplicar o sustituir silenciosamente. | [sí] N16 — Conservar nueva relación documental admitida; [no] N23 — Reunir impedimentos de relación documental |
| N16 | Sistema · Action | Conservar nueva relación documental admitida | Aplica vínculo nuevo permitido entre identidades existentes sin crear otro Documento, trasladar elementos asociados de Enlace o retirar asociaciones anteriores. | N17 — Conservar finalidad y fundamento de la relación |
| N17 | Sistema · Action | Conservar finalidad y fundamento de la relación | Conserva finalidad, contexto, condiciones y alcance pertinentes del vínculo, distinguiendo mera propuesta de relación completa realmente conservada. | N18 — Preservar identidad, relaciones previas e histórico documental |
| N18 | Sistema · Action | Preservar identidad, relaciones previas e histórico documental | Preserva identidad y asociaciones previas y referencias históricas exigibles independientes de Auditoria, sin reescribir evidencia usada o generar acreditación/cumplimiento. | N19 — Reunir relación documental nueva o equivalente |
| N19 | Sistema · Merge Node | Reunir relación documental nueva o equivalente | Reúne relación nueva o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N20 — ¿Se ha conservado el alcance de relación exigible? |
| N20 | Sistema · Decision Node | ¿Se ha conservado el alcance de relación exigible? | Comprueba vínculo, finalidad/fundamento, alcance e histórico o trazabilidad exigibles, distinguiendo completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N21 — Comunicar relación documental y alcance conservados; [no] N22 — Comunicar límites de conservación de la relación |
| N21 | Sistema · Action | Comunicar relación documental y alcance conservados | Comunica relación nueva o equivalente y alcance realmente conservados sin afirmar aceptación, validez, acreditación, reconocimiento o cumplimiento automáticos. | N26 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación de la relación | Comunica alcance conocido y límites esenciales sin afirmar relación completa, ausencia absoluta de cambios, rollback o reparación automática. | N26 — Fin |
| N23 | Sistema · Merge Node | Reunir impedimentos de relación documental | Reúne falta de autorización, contexto insuficiente, extremos/correspondencia ambiguos, propuesta inadmisible o pérdida de sustento antes de aplicar como alternativas. | N24 — Conservar motivo de relación documental impedida |
| N24 | Sistema · Action | Conservar motivo de relación documental impedida | Conserva motivo y trazabilidad permitidos sin relacionar, crear sujetos, reparar contexto o ejecutar otro mantenimiento/acreditación automáticamente. | N25 — Comunicar relación documental impedida |
| N25 | Sistema · Action | Comunicar relación documental impedida | Comunica impedimento y límites permitidos sin atribuir vínculo nuevo conservado o decisiones probatorias no realizadas. | N26 — Fin |
| N26 | Sistema · Activity Final Node | Fin | Finaliza con relación y alcance conservados, límites de conservación o relación impedida sin extender resultado a acreditación u otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización de alcance, suficiencia, identidad/correspondencia, admisibilidad contextual, equivalencia completa, continuidad antes de aplicar y conservación exigible. Acceso a un extremo no autoriza asociar ambos. Relación no concluye aceptación/acreditación. Registro ordinario de vínculo sin segundo paso de confirmación impuesto.

Gestor contiene Inicio, solicitud y precisión 1/2/5; Sistema restantes. Revalida 14/15 antes de aplicar vínculo 16. Merge 19 recibe nueva/equivalente desde 13/18; Merge 23 reúne cinco impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 alcanzan Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera o cancelación independiente.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-14:** CU-056, DA-055 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Otras relaciones, edición/retirada documental y Enlaces mantienen sus fronteras/pendientes; registro CU-055 y acreditación CU-013 conservan cobertura.


### 4.1. Revisión material y Documentation pendiente

**Revisión material 2026-10-14:** imagen DA-055 — Relacionar un Documento con un contexto funcional.jpg y fav(20261014-150915).xmi de esta entrega. Confirmados 26 nodos, dos particiones y 32 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, pertenencias, extremos, guardas, Documentation de diagrama/particiones y las restantes descripciones coinciden con fuente y guía. Flujos sin nombre y sin elementos adicionales o duplicados.

**Única corrección pendiente:** Documentation vacía en Action Comunicar relación documental impedida, paso 25 de la guía. Añadir el texto canónico ya definido en fuente y guía:

> Comunica impedimento y límites permitidos sin atribuir vínculo nuevo conservado o decisiones probatorias no realizadas.

Mantener nombre, tipo, partición Sistema y conexiones: Conservar motivo de relación documental impedida (24) → Comunicar relación documental impedida (25) → Fin (26), ambas sin nombre ni guarda. No se modifica comportamiento o contenido canónico para acomodar omisión en la herramienta. El texto no contiene códigos auxiliares.

Gestor contiene Inicio, solicitud y precisión en 1/2/5 tanto visualmente como por pertenencia real en XMI; Sistema restantes. Revalidación 14/15 previa a vínculo 16. Merge 19 recibe 13/18 y Merge 23 cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al mismo Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen salidas guardadas; recuperación de contexto hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o cancelación independiente.

Imagen legible, nombres completos, guardas visibles y cruces diferenciados de convergencias; recorridos identificables. Sin correcciones gráficas o estructurales adicionales. La omisión de Documentation no es visible en la imagen y se comprueba en XMI; revisión visual no sustituye el contraste interno. Resto del contenido mantiene identidad y relación contextual, autorización de ambos extremos, equivalencia actual y conservación sin acreditación automática.

Contraste material completo todavía abierto, pendiente trasladar Documentation de paso 25 y confirmar con XMI actualizado. Imagen actual conserva revisión de distribución si no se cambia estructura o nombres. CU, fuente DA y guía DA mantienen 0.1 En elaboración; revisión formal/global, fase En revisión y primera consolidación pendientes. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS evaluado sin nuevo identificador; omisión documental no añade colaboración temporal. Fuentes y rutas CU-16/DA09 conservadas, sin modificar imagen/XMI aportados.


### 4.2. Corrección confirmada y cierre material

**Cierre del contraste material 2026-10-14:** fav(20261014-151245).xmi confirma la Documentation de Comunicar relación documental impedida, paso 25, coincidente con el texto canónico:

> Comunica impedimento y límites permitidos sin atribuir vínculo nuevo conservado o decisiones probatorias no realizadas.

Recontrastados 26 nodos, dos particiones y 32 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation de diagrama, particiones y todos los nodos, pertenencias, extremos y guardas conformes, sin diferencias pendientes. Flujos sin nombre y sin elementos adicionales o duplicados. Se conservan Conservar motivo de relación documental impedida (24) → Comunicar relación documental impedida (25) → Fin (26), sin nombre ni guarda.

Gestor contiene Inicio, solicitud y precisión 1/2/5; Sistema restantes. Revalidación 14/15 antes de vínculo 16. Merge 19 recibe 13/18; Merge 23 reúne cinco impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al mismo Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo salidas de Decision Nodes tienen guarda; recuperación de contexto hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o cancelación independiente.

La imagen DA-055 — Relacionar un Documento con un contexto funcional.jpg de la entrega anterior mantiene la revisión visual registrada: distribución legible, nombres completos, guardas visibles y cruces diferenciados. La nueva exportación confirma la descripción corregida y toda la estructura interna; no se afirma recepción de una imagen actualizada. No se requieren cambios adicionales en Visual Paradigm.

Este cierre sustituye el pendiente de Documentation de la revisión anterior; su registro permanece como antecedente. Contenido funcional, nombres, particiones, conexiones y rutas se conservan. CU, fuente DA y guía DA mantienen 0.1 En elaboración; revisión formal/global, fase En revisión persistida y primera consolidación pendientes. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin nuevo identificador: la corrección documental no añade colaboración temporal. Imagen y XMI aportados no se modifican.


**Cierre formal 2026-10-14:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental diferenciada de materialización futura de CU.

RF-DOC-002/008, RN-DOC-002/010/011 y DOM-003 §10.5/D14 fundamenta relación contextual de una identidad documental existente y reutilizable. CU concreta solicitud/propuesta de Gestor y controles de relación ordinaria; no procedimiento ya detallado atribuido al RF. Necesidad documental autónoma de adición posterior, aun sin acreditación en curso. CU-055 conserva identidad nueva y relaciones iniciales pertinentes; CU-013 §2.1 conserva relación evidencia/requisito dentro de acreditación. Esos pasos no se separan automáticamente, no se exige include/precondición entre casos ni se crea AcreditacionEvidencia genérica por asociar Documento. No reabrir o trasladar esos cierres por compartir contexto.

Gestor canónico conforme a CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 sobre Documento, contexto y alcance real. Acceso a uno no concede facultad de relacionar ambos; transversalidad no permite todo uso entre Empresas. Valorar ámbitos/reglas pertinentes sin inventar política de compartición si falta sustento esencial. Documento, contexto, Empresa o emisor son sujetos, no Actores externos por su existencia. No PRC, aprobador, Administrador obligatorio o servicio de compartición inventados.

Una propuesta entre identidades existentes, con finalidad/fundamento y datos exigibles, sin crear sujetos, asociación masiva, cambio de propietario o reemplazo de relaciones previas. Contextos heterogéneos según contratos, no limitados universalmente a Persona, Acta o requisito. Identidad/correspondencia inequívoca por significado y referencia funcional, no nombre, fichero, contenido aparente, etiqueta o ruta/URL. Ambigüedad/contradicción o indeterminación esencial impide sin fusión, recodificación o reparación. No atributo de función o Tipo universal de vínculo impuestos. Representación física heterogénea, claves e índices aplazados; sin DocumentoContexto o Documentable.

Admisibilidad por coherencia de finalidad/uso y reglas de ambos extremos. Clasificación/restricciones pertinentes desde contratos existentes sin editar tipoDocumento, emitir Documento o inventar catálogo. RF-CFG-005/RN-CFG-009 distingue apartados/ramas, agrupadores y hojas, otros nodos sólo cuando admitidos, sin profundidad universal o actividad como validez global. Hojas compatibles futuras por catálogo/reglas sin código por opción; etiqueta igual entre ramas conserva identidad/contexto propios. Componente/regla esencial incompatible o desconocido impide conjunto sin conservar sólo partes aceptables. Modificar, retirar o sustituir relación previa tiene frontera distinta de adición; no mantenimiento implícito.

Misma identidad documental utilizable en varios contextos sin duplicación de Documento/soporte. Preservar asociaciones y referencias históricas, sin trasladar hechos de otros elementos asociados, retirar usos o sustituir evidencia utilizada al añadir otra relación. No exclusividad universal o igualdad de permisos/decisiones. Equivalencia actual completa exige mismos extremos, finalidad/condiciones y alcance realmente conservados. Uso en otro contexto, etiqueta o relación declarada no basta. Antecedente retirado/sustituido/condicionado no demuestra disponibilidad actual ni se reactiva automáticamente. Relación previa insuficiente/diferente no se reescribe como equivalente; no estados/versiones técnicos universales.

RN-DOC-010/016 y D14 conserva identidad independientemente de soporte/localización. Cambio/pérdida/inaccesibilidad no elimina Documento o asociaciones históricas. Cuando contexto exige soporte/disponibilidad, valorar suficiencia y límites: inaccesibilidad no bloquea todo vínculo universalmente ni acredita admisibilidad cuando falta soporte exigible. No descarga, comprobación remota o PDF obligatorios. Relacionar no crea Enlace obligatorio ni cambia elemento asociado de uno previo. Documento/Acreditacion con Fechas funcionales independientes; no heredar al contexto o imponer Fecha universal de vínculo/caducidad/timestamp. Si regla exige información temporal, conservar naturaleza/precisión pertinentes sin reconstruir pasado desde reglas actuales.

Gestor solicita/precisa vínculo ordinario sin segundo paso de confirmación impuesto. Revalidar Documento, contexto, finalidad/propuesta, reglas/ámbito, vínculos previos y autorización antes de aplicar. Aparición de relación anterior, cambio relevante o indeterminación impide propuesta previa sin duplicar, ampliar, sustituir o sobrescribir silenciosamente. Sin bucle, espera, bloqueo, transacción o rollback impuestos. Propuesta, aplicación y conservación diferenciadas; comprobar vínculo/fundamento/alcance e histórico o trazabilidad exigibles. Parcialidad/fallo/indeterminación no acredita completitud. Informar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. Conservar lo válido e identificar otras actuaciones sin ejecutarlas.

RN-DOC-011/014/015 y RN-AUD-001/002/003 mantiene identidad, relaciones previas y evidencia efectivamente usada independientes de Auditoria, soporte actual o vínculo vigente, sin copia/versionado íntegros obligatorios. Relación documental no concluye aceptación, validez, vigencia, acreditación, reconocimiento, cumplimiento o Resultado académico/económico, ni fabrica participación de evidencia en comprobación o emite Documento oficial. Incidencia de comunicación no retira relación válida o reinterpreta pasado. Decisiones probatorias pertenecen al elemento asociado/CU-013.

DA-055 conserva siete decisiones, dos Merge y tres resultados terminales. Guía de 26 pasos con Documentation junto al elemento y 32 conexiones al existir extremos por referencia auxiliar/nombre completo; códigos fuera de textos UML. Sin concurrencia, cancelación/no confirmación independiente, interrupción o notas UML que evaluar: criterios DA 17/25/26/36 no aplicables por esos motivos. Omisión inicial de Documentation de paso 25 corregida en XMI actualizado; fuente/guía conservan texto canónico. Contraste material cerrado; no se modifica comportamiento para acomodar omisión de herramienta.

DS reevaluado según DS-000 §§5/6.1: solicitud/propuesta, comparación de extremos/relación, revalidación y conservación ordenadas en DA; sin colaboración temporal adicional suficientemente definida. No inventar repositorio, servicio de compartición, almacenamiento o comprobación externa para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante aportantes directos o mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU con revisión documental cerrada: Gestor, Use Case, Association y Documentation coincidentes, sin acreditar materialización futura.

Rutas verificadas: CU-16-gestion-documental, DA 09-gestion-documental y guías por tipo. Índices/panel coordinados: 55 DA en nueve grupos, dos en gestión documental. Sin nueva carpeta, renumeración o cambios de paquetes/modelos UML. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres previos conservados. Fuera registro CU-055, incorporación de evidencia dentro de CU-013, acreditación/decisiones del elemento asociado, Enlaces, edición/renovación/sustitución, retirada/desvinculación, sujetos, permisos/políticas ausentes y almacenamiento técnico. Sin agrupamientos, clases, datos o implementación. Ningún pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-055 — Relacionar un Documento con un contexto funcional.jpg de la primera entrega y fav(20261014-151245).xmi corregido: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes, incluida descripción de Comunicar relación documental impedida (paso 25). Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de vínculo 16. Merge 19 recibe 13/18; Merge 23 impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen salidas guardadas; recuperación hacia suficiencia sin guarda. Imagen previa aporta revisión visual; nuevo XMI confirma corrección documental y estructura sin afirmar imagen actualizada. Sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de la unidad; registros materiales y corrección permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **43 criterios: 39 conformes y cuatro no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Alcance de ambos extremos, correspondencia, equivalencia y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-056 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-056 §7 identifica RF/RN/DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Análisis coherente con D14 sin mecanismo de almacenamiento impuesto. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen precisar finalidad, comparar extremos, revalidar, relacionar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 26 nodos; no acción por cada Documento/contexto o modalidad de vínculo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation completa conforme en XMI corregido, incluido paso 25. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto al elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización de alcance, suficiencia, correspondencia, admisibilidad, equivalencia, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-056 §2 concreta controles respaldados por RF-DOC-002/008 y RN-DOC-002/010/011. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no conformes; recuperación de contexto no lleva guarda. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation legibles sin códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Registro nuevo/equivalente, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 19 recibe 13/18; Merge 23 cinco impedimentos de 4/7/9/11/15. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join: no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge como convergencias alternativas sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia, bloqueo o transacción técnica anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor contiene Inicio/solicitud/precisión 1/2/5; Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor canónico reutilizado en guía; sin Actor específico por objetivo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Documento/contexto/Empresa/emisor son sujetos, no Actores nuevos. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Extremos ambiguos, insuficiencia, mantenimiento ajeno o cambio previo impiden relación afirmativa. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación o no confirmación independiente definida que evaluar. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; tres comunicaciones llegan al Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados derivados de identidad, admisibilidad y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud/aplicación de vínculo no acredita conservación completa o requisito satisfecho. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta, vínculo previo/actual y aplicación/conservación diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido o reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin DocumentoContexto, tabla polimórfica, compartición técnica o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 26 pasos, Documentation junto al elemento y 32 conexiones por nombre de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto, identidad/admisibilidad y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible, guardas visibles, cruces diferenciados y tres llegadas al Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(20261014-151245).xmi comprueba estructura y Documentation de paso 25 corregida. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen previa aporta revisión visual; nuevo XMI confirma texto/estructura sin afirmar imagen nueva. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente/modelo coinciden tras corrección documental: 26 nodos, dos particiones y 32 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen/fav(20261014-150915).xmi y XMI corregido identificados en §§4.1/4.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara autorización de ambos extremos, equivalencia actual y adición sin acreditación automática. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-055 estable en 09-gestion-documental con identidad propia. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA/inventario coordinados: 55 DA, nueve grupos y dos en gestión documental. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
