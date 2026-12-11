# CU-061 — Mantener la convocatoria y el lugar de Examen previstos de un Acta

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Construcción y contraste de los cambios en Visual Paradigm pendientes; se conserva el estado de la base ya consolidada.

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-061 — Mantener la convocatoria y el lugar de Examen previstos de un Acta |
| **Identificador** | CU-061 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-11-22 |
| **Descripción** | Permite al Gestor autorizado establecer, cambiar o retirar la convocatoria y el lugar de Examen previstos de un Acta, conjunta o separadamente, mediante una propuesta admisible, confirmada y revalidada. Conserva la previsión actual sin historial obligatorio de sus valores anteriores y sin alterar participaciones individuales ni Resultados. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-010 · CU-016 · CU-048 · CU-061 · DA-060 |
| **Dependencias** | RF-EVA-006 · RN-EVA-009 · DOM-003 §§8.24/8.25 · RN-SEG-001 · RN-AUD-001/002/003 · RF-EVA-001/005 y RN-EVA-006/007/010 contextuales · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | Acta, convocatoria prevista, TituloConvocatoriaExamen, planificación, previsión opcional, participación efectiva, confirmación, histórico |

---

## Índice


- [Ajuste de previsión de lugar y convocatoria — 2026-11-22](#ajuste-de-previsión-de-lugar-y-convocatoria--2026-11-22)
- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas y límites](#5-alternativas-y-límites)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión formal, global y primera consolidación](#9-revisión-formal-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Conservar la convocatoria oficial de Examen prevista como referencia de planificación de un Acta existente, mediante una propuesta acotada de establecimiento, cambio o retirada sustentados, sin alterar las participaciones individuales.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-05-actas |
| Actor principal | Gestor bajo autorización específica sobre Acta, actuación y alcance real; selección de convocatoria cuando proceda |
| Actores secundarios | Ninguno confirmado |
| Resultados | Previsión o ausencia conocida nuevas/equivalentes y alcance conservados; límites; propuesta no confirmada; mantenimiento impedido |

Selección en inventario §26.162 e inicio §26.163. RF-EVA-006, RN-EVA-009 y DOM-003 §§8.24/8.25 fundamentan previsión opcional y singular por Acta, distinta de participación efectiva. CU concreta propuesta, confirmación/revalidación y controles ordinarios como decisión de cobertura; no atribuye ese procedimiento detallado o Actor expreso a fuentes que no lo establecen. Gestor canónico según CU-000 §9.5 bis, sin PRC específico de mantenimiento inventado.

## 2. Alcance y fronteras

**Previsión de lugar y convocatoria:** El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio. Se puede modificar sólo el lugar, sólo la convocatoria o ambos; lo no incluido en la propuesta permanece igual. Si ambos se conocen, comprobar coherencia contextual. Registrar un nuevo lugar conserva el objetivo de CU-064, sin relación include automática.

**Unidad:** una propuesta conjunta acotada sobre Acta existente e identificable, con previsión anterior conocida o ausencia conocida. Establecer, cambiar o retirar son modalidades del mismo objetivo, no tres CU o gestión completa de Examen. Convocatoria propuesta existente e inequívoca cuando proceda, correspondiente al Titulo/Examen del Acta y admisible en su contexto. No alta masiva, creación de convocatoria ficticia, borrado de Acta/convocatoria, fusión o reparación de referencias contradictorias.

**Actor y ámbito:** Gestor canónico con autorización efectiva RN-SEG-001 para Acta, actuación y alcance real, incluidas Empresas/contextos pertinentes y selección de convocatoria cuando corresponda. Consultar la convocatoria no autoriza modificar cualquier Acta. Acta, Titulo y convocatoria son sujetos; organismo competente aporta información oficial sin interacción directa aquí, no Actor secundario automático. Sin Administrador obligatorio, autoservicio, segundo aprobador o permisos universales entre Empresas. Regla o autorización esenciales desconocidas impide mantenimiento ordinario, sin crear política ficticia.

**Previsión opcional y singular:** Acta conserva cero o una TituloConvocatoriaExamen prevista; una convocatoria puede ser prevista por múltiples Actas. Ausencia conocida legítima distinta de desconocimiento, multiplicidad contradictoria o referencia no interpretada. No imponer previsión a toda Acta ni Examen a todo Titulo; RF-EVA-001 exige atender condiciones aplicables. Retirar previsión conserva ausencia conocida sin eliminar convocatoria, Acta, participaciones o Resultados ni exigir sustituta. Si no existe candidata adecuada identificada, no crear otra ficticia o borrar referencia previa válida para continuar. Conservar ausencia sólo cuando sea conocida y admisible. Previsión o ausencia no acredita suficiencia de preparación global del Acta.

**Cobertura:** CU-009 conserva la consideración inicial de convocatoria adecuada u horizonte compatible dentro de crear/preparar una nueva Acta. Este caso atiende solicitud autónoma sobre Acta ya existente y no exige invocación desde CU-009. CU-016 gestiona AlumnoActaConvocatoria y utiliza previsión como contexto, sin mantenerla como resultado propio. CU-048 adapta condiciones organizativas/adicionales: su redacción general no acredita automáticamente mantenimiento específico de esta referencia. Aquí se modifica identidad de referencia prevista, no requisitos mínimos, condiciones generales/concretas o Normativa. Petición que también adapte condiciones o reprograme mantiene actuaciones responsables independientes; no ejecutarlas automáticamente o crear include/extend por precedencia/contexto. No cambia alcance de los casos consolidados.

**Contexto:** recuperar Acta, Titulo/Examen aplicable, previsión anterior o ausencia conocida, convocatoria propuesta cuando proceda, fundamento/alcance, planificación y condiciones pertinentes. Convocatoria oficial corresponde a un único Titulo y no se reduce a una Fecha de calendario. Nombre, año o Fecha coincidentes no prueban identidad. Contexto esencial ambiguo, desconocido o contradictorio impide sin inferir ausencia o reparar referencias. Identificar la necesidad de establecer/cambiar/retirar y sus efectos como conjunto; componente esencial incompatible o desconocido impide propuesta completa sin aplicar sólo partes aceptables.

**Admisibilidad temporal y oficial:** RF-EVA-005/RN-EVA-007 contextual para Fechas, Plazos, ámbito, Normativa, Documento y lugares cuando condicionan selección. No convertir automáticamente todas las exigencias de inscripción individual en precondiciones de una previsión del Acta. Distinguir finalidad y momento de actuación: Plazo cerrado no invalida por sí solo hechos históricos ni autoriza una previsión incompatible. No seleccionar automáticamente siguiente convocatoria o imponer horizonte numérico, alterar publicación oficial, crear Fecha de Examen independiente o corregir datos oficiales dentro de este caso. Si falta sustento esencial, impedir sin afirmar validez. Estado/cierre del Acta se valora según reglas reales, sin reapertura automática ni prohibición absoluta inventada de toda evolución.

**Tipo:** clasificaciones existentes sólo si afectan reglas del contexto. Cuando intervenga Tipo, RF-CFG-005/RN-CFG-009 exige apartado general, rama/anclaje y significado, agrupadores/hojas y otras opciones admitidas, sin lista cerrada o profundidad universal. Hojas compatibles futuras por catálogo/reglas sin código por opción; etiquetas repetidas entre ramas mantienen identidad contextual sin duplicar opción en mismo ámbito. Nodo disponible no acredita admisibilidad universal ni crea capacidad por etiqueta. Sin Tipo obligatorio de vínculo, clase ActaConvocatoriaPrevista, catálogo paralelo o administración de Tipo dentro del objetivo.

**Equivalencia:** misma Acta, misma convocatoria y mismo lugar previstos o ausencias conocidas, con alcance actual equivalente. Cambiar sólo el lugar constituye una modificación aunque la convocatoria permanezca igual. Una etiqueta coincidente no acredita identidad; no reactivar antecedentes para aparentar equivalencia.

**Confirmación y revalidación:** presentar propuesta nueva admisible con referencia anterior, resultado, diferencias, efectos y alcance. Gestor confirma o no confirma la propuesta concreta. No confirmación previa distinta de fallo/impedimento y de cancelación de cambios aplicados, sin reversión de previsión válida anterior. Revalidar Acta, referencia anterior/propuesta, convocatoria, correspondencia, reglas, autorización y alcance antes de aplicar. Cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Otra propuesta necesita valoración/confirmación propias. Sin bucle, espera, bloqueo, transacción, rollback o reintento técnico impuestos.

**Aplicación y conservación:** aplicar sólo establecimiento, cambio o retirada confirmados y todavía admisibles; resultado con cero o una previsión, sin fases intermedias técnicas o borrado general. Conservar previsión o ausencia conocida, fundamento/alcance/trazabilidad exigibles. Propuesta, confirmación, aplicación y conservación efectiva diferenciadas. Parcialidad/fallo/indeterminación esenciales no acredita completitud, ausencia absoluta de efectos o reversión. Comunicar límites no satisface obligación esencial ausente. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Incidencia transversal de comunicación no borra previsión válida ni reinterpreta pasado.

**Histórico e independencia:** La convocatoria y el lugar previstos son modificables sin historial obligatorio de sus valores anteriores. Se conserva la independencia de las participaciones, lugares individuales y Resultados. La previsión actual no prueba qué se realizó antes; Auditoria no sustituye los hechos académicos ni impone un historial funcional de esta previsión.

**Fronteras:** alta/edición de convocatoria oficial y condiciones, crear/preparar Acta CU-009, adaptar condiciones CU-048, reprogramar CU-010, participar individualmente CU-016, Resultados/revisiones, situación académica, lugares, recursos, cobros, comunicaciones automáticas, permisos/políticas ausentes, clases y persistencia. Compartir sujetos/contexto no genera include/extend o nuevos Actores. Otros mantenimientos de convocatorias/Acta siguen pendientes independientes; cierres anteriores conservados.

## 3. Disparador y precondiciones

Gestor solicita mantener la convocatoria de Examen prevista de un Acta existente y precisa resultado y alcance.

Referencia inicial de Acta/contexto permite identificar y verificar acceso. Autorización, previsión previa o ausencia, suficiencia/identidad, correspondencia con Titulo y admisibilidad se comprueban durante flujo. Convocatoria propuesta identificable cuando proceda, sin crear otra para habilitar actuación. No asumir Examen o previsión obligatorios, referencia inexistente o participación de todos los Alumnos.

## 4. Flujo principal

1. Gestor solicita mantenimiento; Sistema identifica Acta/ámbito y comprueba autorización específica.
2. Sistema recupera previsión anterior o ausencia conocida, Titulo/Examen, reglas y contexto; comprueba suficiencia esencial. Gestor precisa propuesta de establecimiento, cambio o retirada.
3. Sistema valora convocatoria y lugar, finalidad temporal, singularidad de cada referencia, alcance y efectos del conjunto; comprueba admisibilidad y equivalente completo actual. Ante equivalencia conserva trazabilidad sin cambio ficticio.
4. Ante propuesta nueva admisible, Sistema presenta diferencias/efectos/alcance. Gestor confirma o no confirma. Si confirma, Sistema revalida contexto y propuesta antes de aplicar; cambio esencial o indeterminación impide propuesta anterior.
5. Sistema aplica los componentes confirmados —convocatoria, lugar o ambos— y conserva la previsión actual o ausencias conocidas y su alcance. Reúne nuevo/equivalente, comprueba conservación y comunica alcance o límites. No confirmación e impedimento conservan motivo/trazabilidad y comunicación propios.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización específica | Impedir sin permisos universales |
| Ausencia conocida de previsión | Situación legítima; valorar establecimiento o equivalente sin cambio |
| Previsión desconocida/ambigua o múltiples referencias contradictorias | Impedir sin inferir ausencia o reparar automáticamente |
| Convocatoria incompatible con Titulo/Examen o contexto esencial desconocido | No admitir propuesta afirmativa |
| No existe candidata adecuada identificada | No crear convocatoria ficticia ni borrar previsión válida; ausencia sólo si conocida y admisible |
| Plazo de inscripción cerrado | Valorar finalidad/momento y reglas reales, sin invalidar todo histórico o equiparar previsión a inscripción |
| Misma convocatoria y mismo lugar, o ausencias conocidas, con alcance completo actual | Conservar trazabilidad sin mantenimiento ficticio |
| Retirada permitida | Conservar ausencia conocida sin eliminar participaciones |
| No confirmación | Mantener previsión previa sin aplicar propuesta ni revertir |
| Cambio esencial antes de aplicar | Impedir propuesta anterior sin sobrescribir/ampliar |
| Conservación parcial/fallida/indeterminada | Informar alcance/límites sin completitud o rollback presumidos |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, previsión nueva/equivalente o ausencia conocida, con como máximo una convocatoria y un lugar previstos, y fundamento/alcance actuales quedan interpretables. Previsión no equivale a participación, inscripción, admisión, lugar efectivo, Resultado o preparación global suficiente.

No confirmación conserva situación previa sin aplicar propuesta. Impedimento conserva motivo permitido sin reparación automática; límites informan lo conocido sin acreditar completitud, ausencia absoluta de efectos o reversión. No se exige historial de previsiones anteriores; se preservan participaciones y hechos académicos anteriores.

## 7. Fuentes y representación UML

RF-EVA-006/RN-EVA-009 y DOM-003 §§8.24/8.25 directas para previsión opcional/singular e independencia de participaciones. RN-EVA-006/010 contextual para participación y lugar efectivos; RF-EVA-005/RN-EVA-007 para condiciones oficiales cuando afectan selección. RF-EVA-001 recuerda no universalidad del Examen. RN-SEG-001/CU-000 §9.5 bis para autorización y Gestor; RN-AUD-001/002/003 para histórico/trazabilidad. RF-CFG-005/RN-CFG-009 sólo cuando clasificaciones existentes afecten el caso. CU-009/010/016/048 delimitan objetivos responsables. No PRC específico o Actor expreso de mantenimiento inventado; procedimiento concretado por CU con fuentes y decisión de cobertura trazables.

Actor **Gestor**, Use Case **Mantener la convocatoria y el lugar de Examen previstos de un Acta**, Association sin nombre. Sin Actores secundarios, include, extend o generalización confirmados. Códigos fuera de nombres/Documentation.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado establecer, cambiar o retirar la convocatoria y el lugar de Examen previstos de un Acta, conjunta o separadamente, mediante una propuesta admisible, confirmada y revalidada. Conserva la previsión actual sin historial obligatorio de sus valores anteriores y sin alterar participaciones individuales ni Resultados.

**Documentation exacta de la Association Gestor → Mantener la convocatoria y el lugar de Examen previstos de un Acta:**

> Gestor solicita y precisa cambios en la convocatoria prevista, el lugar previsto o ambos, confirma o no confirma la propuesta concreta y recibe su resultado bajo autorización específica, sin modificar participaciones individuales ni condiciones oficiales.

DA-060 justificado por referencia opcional, suficiencia/correspondencia, singularidad, equivalencia, confirmación/revalidación y conservación. Dos particiones Gestor/Sistema, no confirmación voluntaria diferenciada de fallo/impedimento.

DS evaluado según DS-000 §§5/6.1: contexto, propuesta/confirmación, revalidación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida ahora. No inventar agenda, proveedor o servicio de convocatorias para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante mensajes relevantes entre responsabilidades. Sin identificador reservado; UCD diferido a futura vista útil.

Fuente CU en CU-05-actas y DA en 02-gestion-academica; guías por tipo. Rutas en inventario §26.163. Carpetas existentes sin renumerar o cambiar paquetes/modelos Visual Paradigm.

## 8. Aceptación y estado

**Primera consolidación 2026-10-15:** CU-061, DA-060 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); criterio 25 conforme por no confirmación voluntaria diferenciada de fallos. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Otros mantenimientos de Acta/convocatorias y ajustes de otros diagramas conservan fronteras y seguimiento independientes.

Contraste material cerrado 2026-10-15 con imagen DA-060 — Mantener la convocatoria de Examen prevista de un Acta(1).jpg y fav(3).xmi de la entrega anterior: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes desde el primer XMI. La imagen nueva confirma nombre del paso 27 íntegro y recorridos conservados; no se afirma recepción de XMI nuevo. Gestor contiene 1/2/7/13/14; Sistema restantes. Revalidación 15/16 antes de aplicar 17; Merge 20 recibe 11/19 y Merge 26 cuatro impedimentos de 4/6/9/16. No confirmación 14 lleva a 24/25; cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada, Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Flujos sin nombre, sin diferencias, duplicados o elementos adicionales. Sin Fork/Join, bucle, espera o interrupción. Sin correcciones materiales pendientes en Visual Paradigm para este DA.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

RF-EVA-006/RN-EVA-009 y DOM-003 §§8.24/8.25 fundamentan directamente previsión de planificación opcional/singular por Acta. Acta tiene cero o una TituloConvocatoriaExamen prevista; una convocatoria puede ser prevista por múltiples Actas. Convocatoria oficial corresponde a un único Titulo y no es mera Fecha de calendario. RN-EVA-006/010 delimita participación individual y LugarExamen efectivo, independientes de previsión. RF-EVA-005/RN-EVA-007 contextual para condiciones oficiales pertinentes, no para imponer todos los requisitos de inscripción individual a una previsión. RF-EVA-001 recuerda que no todos los Titulos requieren Examen. CU concreta solicitud/propuesta/confirmación/revalidación y controles ordinarios, sin atribuir a fuentes un Actor expreso o procedimiento detallado que no establecen ni inventar PRC específico.

Gestor canónico según CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 sobre Acta, actuación, alcance y selección de convocatoria cuando corresponda, incluidas Empresas/contextos pertinentes. Identidad de acceso, papel funcional y autorización separados. Consultar convocatoria no autoriza modificar cualquier Acta o actuar entre Empresas. Sin Administrador obligatorio, segundo aprobador o autoservicio inventados. Acta, Titulo y convocatoria sujetos; organismo competente fuente de condiciones oficiales sin interacción externa directa en este objetivo. Falta de autorización o regla esencial desconocida impide mantenimiento ordinario sin política ficticia.

Una propuesta acotada de establecimiento, cambio o retirada en Acta existente. Convocatoria candidata existente e inequívoca cuando proceda y correspondiente a Titulo/Examen y contexto real. No alta masiva, creación de convocatoria ficticia, fusión, reparación de referencias contradictorias o borrado de sujetos. Ausencia conocida legítima distinta de desconocimiento, referencia no interpretada o multiplicidad contradictoria; no imponer previsión por existir Acta o Alumnos. Retirada no elimina Acta, convocatoria, participaciones o Resultados ni exige sustituta. Si no se identifica candidata adecuada, conservar ausencia sólo cuando conocida y admisible, sin borrar previsión válida anterior para continuar. Previsión o ausencia no acredita preparación global suficiente.

Revisada granularidad frente a CU-009/016/048/010. CU-009 incluye consideración inicial de convocatoria adecuada u horizonte compatible al preparar nueva Acta; no se extrae ese paso como invocación obligatoria. CU-061 responde a mantenimiento autónomo posterior de referencia de un Acta existente. CU-016 conserva participación individual en AlumnoActaConvocatoria y usa previsión como contexto, no como resultado de su mantenimiento. CU-048 adapta condiciones organizativas/adicionales dentro del margen permitido; su amplitud textual no demuestra cobertura específica de RF-EVA-006. Este caso conserva referencia prevista sin cambiar mínimos, condiciones generales/concretas o Normativa. Peticiones que también adapten condiciones o reprogramen mantienen objetivos/control propios; no se ejecutan automáticamente o crean include/extend por compartir contexto. No se modifica alcance de los casos consolidados.

Recuperar Acta, Titulo/Examen, previsión o ausencia, candidata cuando proceda, fundamento/alcance y reglas/contexto pertinentes. Nombre, año o Fecha coincidentes no prueban identidad. Valorar correspondencia, finalidad temporal, ámbito, Normativa, planificación y condiciones oficiales cuando afecten selección; componente esencial incompatible/desconocido impide conjunto sin aplicar sólo partes aceptables. Plazo de inscripción cerrado no invalida automáticamente hechos históricos ni autoriza una previsión incompatible: finalidad, momento y reglas reales determinan interpretación. Sin elección automática de siguiente convocatoria, horizonte numérico universal o inscripción de todos los Alumnos. Cierre/Estado del Acta se valora con reglas reales, sin reapertura automática ni prohibición absoluta inventada de toda evolución. Indeterminación esencial representa impedimento explícito, no permiso provisional.

Tipo sólo para clasificaciones existentes que afecten contexto, sin clasificación obligatoria de vínculo o clase artificial ActaConvocatoriaPrevista. RF-CFG-005/RN-CFG-009 exige significado/apartado general, rama/anclaje, agrupadores/hojas y otras opciones admitidas por contexto. Extensiones compatibles por catálogo/reglas sin código por opción, sin lista cerrada, profundidad universal o capacidad nueva por etiqueta. Etiquetas pueden repetirse en ramas distintas con identidad contextual, sin duplicar opción del mismo ámbito. Nodo disponible no demuestra admisibilidad universal. No administrar Tipo o completar políticas ausentes dentro de este mantenimiento.

Equivalencia completa por misma Acta, misma convocatoria prevista o ausencia conocida y condiciones/fundamento/alcance realmente conservados. Nombre, año, Fecha o antecedente retirado/histórico/desconocido no demuestra equivalencia actual ni reactiva previsión. Conservar trazabilidad sin duplicar, cambiar ficticiamente o reparar silenciosamente. Propuesta nueva admisible presentada con referencia anterior, resultado, diferencias, efectos y alcance. Gestor confirma o no confirma esa propuesta concreta. No confirmación previa distinta de fallo/impedimento y de cancelación posterior, sin revertir previsión válida anterior.

Revalidar Acta, referencia previa/propuesta, convocatoria, correspondencia, reglas, autorización y alcance antes de aplicar. Cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Otra propuesta requiere valoración y confirmación propias; sin bucle, espera, bloqueo, transacción, rollback o reintento técnico impuestos. Aplicación limitada al mantenimiento confirmado y todavía admisible, con cero o una previsión, sin estados intermedios técnicos o borrado general.

Propuesta, confirmación, aplicación y conservación efectiva diferenciadas. Conservar previsión o ausencia conocida, fundamento/alcance e histórico/trazabilidad exigibles. Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión; comunicar límites no satisface obligación esencial ausente. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Fallo transversal de comunicación no borra previsión válida ni reinterpreta pasado. Histórico funcional RN-AUD-001/002 independiente de activación de Auditoria; RN-AUD-003 aporta trazabilidad de acciones relevantes. Valores/referencias suficientes sin copia/versionado íntegros universales.

Mantener previsión no modifica convocatoria oficial, sus condiciones o Fechas de Examen, ni AlumnoActaConvocatoria pasadas/presentes, inscripciones, admisiones, presentación, lugares asignados/efectivos, Resultados o situación académica. No transfiere participaciones ni realiza comunicaciones, reprogramaciones o cobros automáticamente. No Fecha independiente contradictoria con convocatoria o periodo universal de vínculo; información temporal sólo según necesidad, con naturaleza/precisión/fundamento pertinentes. Previsión actual no prueba lo previsto o realizado antes. Alta/edición de convocatoria, preparación global, adaptación de condiciones, reprogramación, participación, Resultados y demás mantenimiento conservan sus fronteras. Cierres anteriores y estados de fuentes preservados.

DA-060 y guía mantienen 29 pasos y 35 conexiones al existir ambos extremos con nombre completo y código sólo auxiliar fuera de textos UML; Documentation junto a diagrama, particiones y cada nodo, incluidas decisiones y Merge. Siete decisiones, dos Merge y cuatro comunicaciones terminales. No confirmación voluntaria diferenciada de fallo: criterio DA 25 conforme. Sin concurrencia de ejecución, interrupciones o notas UML: criterios 17/26/36 no aplicables. XMI inicial completo conforme, única incidencia visual de nombre recortado en paso 27 resuelta con imagen nueva. No se exige nueva exportación XMI por cambio de tamaño ni se afirma recepción de otra. Revisión visual y estructural independientes; registro anterior se conserva como antecedente, sin cambios semánticos para acomodar herramienta.

DS reevaluado según DS-000 §§5/6.1: contexto, propuesta/confirmación, revalidación y conservación suficientemente ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar agenda, proveedor o servicio de convocatorias para lifelines; ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente: Actor Gestor, Use Case, Association y Documentation coincidentes; materialización/contraste futuros en vista temática útil permanecen pendientes sin acreditarlos. No UCD individual aislado.

Rutas verificadas: CU-05-actas, DA 02-gestion-academica y guías por tipo. Índices/panel coordinados: 60 DA en diez grupos, veinte en gestión académica. Carpetas existentes, sin renumeración o cambios de paquetes/modelos UML. Terminología vigente preservada, sin códigos internos en textos funcionales. Contraste limitado a este DA, sin declarar actualizados otros diagramas del XMI o ajustes terminológicos independientes. Sin agrupamientos, clases, datos o implementación y ningún pendiente esencial que impida comprender el objetivo delimitado. Evolución posterior conserva identidad, trazabilidad y responsabilidad documental.

Contraste material cerrado 2026-10-15 con imagen DA-060 — Mantener la convocatoria de Examen prevista de un Acta(1).jpg y fav(3).xmi de la entrega anterior: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes desde el primer XMI. La imagen nueva confirma nombre del paso 27 íntegro y recorridos conservados; no se afirma recepción de XMI nuevo. Gestor contiene 1/2/7/13/14; Sistema restantes. Revalidación 15/16 antes de aplicar 17; Merge 20 recibe 11/19 y Merge 26 cuatro impedimentos de 4/6/9/16. No confirmación 14 lleva a 24/25; cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada, Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Flujos sin nombre, sin diferencias, duplicados o elementos adicionales. Sin Fork/Join, bucle, espera o interrupción. Sin correcciones materiales pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; ajuste gráfico y corrección permanecen como antecedentes. Sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: mantener convocatoria de Examen prevista de un Acta como referencia de planificación opcional. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 concreta Gestor bajo autorización sobre Acta, actuación y selección de convocatoria pertinente. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin participación externa directa adicional; Acta/Titulo/convocatoria sujetos y organismo fuente oficial. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Valoración, correspondencia, revalidación y conservación son responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 diferencia Actor funcional, identidad de acceso y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 distingue preparación inicial CU-009, participación CU-016, adaptación de condiciones CU-048 y reprogramación CU-010. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una propuesta acotada; establecer, cambiar o retirar previsión son modalidades del mismo objetivo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No agrupa alta de convocatoria oficial, preparación completa, inscripción, Resultados o situación académica. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Acta existente y previsión/ausencia conocidas; convocatoria candidata existente cuando procede. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita mantener convocatoria prevista de Acta existente. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Contexto inicial identificable; autorización, suficiencia y correspondencia se comprueban durante flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena contexto, correspondencia/admisibilidad, equivalencia, confirmación/revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: ausencia conocida, equivalente completo, retirada, temporalidad contextual y no confirmación. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Ambigüedad, contradicción, incompatibilidad con Titulo o cambio previo distintos de conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia previsión/ausencia nuevas o equivalentes, límites, no confirmación e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Cuatro resultados derivados de admisibilidad, confirmación y conservación efectiva. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | RF-EVA-006/RN-EVA-009/DOM directas; SEG/AUD y EVA/CFG contextuales desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-EVA-006 directo; RF-EVA-005/001 contextual sin imponer inscripción individual o Examen universal. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Procedimiento concretado por CU; preparación inicial y participación son objetivos distintos, sin PRC específico inventado. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Previsión, convocatoria oficial, participación individual, lugar efectivo y Resultado mantienen significados distintos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico funcional independiente de Auditoria, sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica previsión/ausencia y alcance, límites, no confirmación o motivo sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.162–26.165 traza selección, inicio, ajuste visual y cierre material. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación sin duplicar íntegramente sus catálogos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Referencia Acta–convocatoria prevista distinta de Association Gestor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Compartir Acta o contexto de Examen no genera include/extend por secuencia temporal. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association responde a solicitud/propuesta, confirmación y recepción del resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin agenda, proveedor, servicio de convocatorias, columnas, transacción o rollback impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o soluciones históricas automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales sin reconstruir documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-060 justificado por correspondencia/singularidad, equivalencia, confirmación/revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado según DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explicita recorrido; sin colaboración temporal adicional suficientemente definida ahora. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Acta/Titulo/convocatoria no son Actores por ser sujetos; no clase ActaConvocatoriaPrevista impuesta. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía prevé reutilizar Use Case en futuras vistas sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincide; XMI conforme y ajuste gráfico del paso 27 confirmado por imagen nueva. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación, no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado; futura materialización diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 según ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | TituloConvocatoriaExamen, AlumnoActaConvocatoria y Tipo canónicos; textos UML sin códigos internos. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Desconocimiento esencial impide propuesta; sin pendiente esencial del objetivo delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Acta, convocatoria e histórico de previsión mantienen identidad sin reescribir participaciones o Resultados. |

## Ajuste de previsión de lugar y convocatoria — 2026-11-22

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

Nombre visible vigente: **Mantener la convocatoria y el lugar de Examen previstos de un Acta**. Se conserva el identificador y el nombre del archivo para no romper enlaces. Actualizar el Use Case existente en todas sus presentaciones, sin duplicarlo.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado establecer, cambiar o retirar la convocatoria y el lugar de Examen previstos de un Acta, conjunta o separadamente, mediante una propuesta admisible, confirmada y revalidada. Conserva la previsión actual sin historial obligatorio de sus valores anteriores y sin alterar participaciones individuales ni Resultados.

**Documentation exacta de la Association:**

> Gestor solicita y precisa cambios en la convocatoria prevista, el lugar previsto o ambos, confirma o no confirma la propuesta concreta y recibe su resultado bajo autorización específica, sin modificar participaciones individuales ni condiciones oficiales.

DA-060 y su guía contienen el recorrido actualizado. Las revisiones previas conservan su valor histórico; la modificación de nombre y Documentation requiere contraste XMI/JPG.
