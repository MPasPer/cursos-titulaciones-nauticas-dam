# CU-088 — Registrar un Buque

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-088 — Registrar un Buque |
| **Identificador** | CU-088 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-24 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Permite al Gestor autorizado registrar la identidad funcional reutilizable de un Buque o reconocer uno existente inequívoco admisible sin duplicarlo, conservando información y fundamento exigibles y comunicando el resultado real, sin acreditar disponibilidad o aptitud ni crear relaciones o usos automáticamente. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · CU-011 · CU-059 · CU-060 · CU-088 · DA-087 |
| **Dependencias** | RF-REC-008 · RN-REC-011 · RF-REC-001/002/003/004 · RN-REC-001/002/003/006/007 · RN-SEG-001 · RN-AUD-001/002/003 · RN-CFG-009 |
| **Palabras clave** | Buque, embarcación, alta, identidad, Gestor, Tipo, histórico, reconocimiento |

---

**Situación vigente — 2026-11-14:** coordinación de Configuracion en recursos cerrada. fav(1).xmi confirma un nombre y once comentarios modificados: **95 descripciones conformes en texto/HTML**, conexiones y guardas conservadas. Imagen DA-087 — Registrar un Buque(2).jpg conforme: nuevo nombre completo y ramas legibles. DA-087/DA-010 y guías **1.2 Consolidados**; CU-088 **1.2** y CU-011 **1.3 Consolidados**. Sin cambios adicionales de Visual Paradigm. Siguiente: condiciones económicas y delimitación del registro de combustible. Inventario §26.657; plan §183.

## Índice

- [1. Propósito](#1-propósito)
- [2. Identificación funcional](#2-identificación-funcional)
- [3. Alcance](#3-alcance)
- [4. Actores](#4-actores)
- [5. Disparador](#5-disparador)
- [6. Precondiciones](#6-precondiciones)
- [7. Flujo principal](#7-flujo-principal)
- [8. Flujos alternativos](#8-flujos-alternativos)
- [9. Excepciones](#9-excepciones)
- [10. Postcondiciones](#10-postcondiciones)
- [11. Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
- [12. Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
- [13. Procesos relacionados](#13-procesos-relacionados)
- [14. Auditoría y trazabilidad](#14-auditoría-y-trazabilidad)
- [15. Comunicaciones y resultados](#15-comunicaciones-y-resultados)
- [16. Conceptos del dominio relacionados](#16-conceptos-del-dominio-relacionados)
- [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
- [18. Representación UML canónica](#18-representación-uml-canónica)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Revisión formal y global](#21-revisión-formal-y-global)

---

## 1. Propósito

Disponer de la identidad funcional reutilizable de una embarcación en el Sistema, mediante alta nueva controlada o reconocimiento de un Buque existente admisible. Independiente de solicitar base física, Centro de referencia o asignación a una actividad.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-REC-008 |
| Regla nuclear | RN-REC-011 |
| Proceso específico | Sin PRC propio confirmado |
| Resultado | Alta nueva conservada, Buque existente reconocido, no confirmación, impedimento previo o conservación limitada |

Selección §26.345; inicio §26.346.

## 3. Alcance

**Consumo de Configuracion por Empresa.** Resolver `funcionalidad.buques_habilitada` en el contexto real de la actuación, mediante el contrato central de [DC-002 §14.3.1](../../07-diseno/DC-diagramas-clases/DC-002-Organizacion-y-Configuracion.md). Habilitación y Roles/Permisos son comprobaciones independientes. La ausencia o invalidez de configuración esencial no significa habilitación; no se modifica Configuracion desde este objetivo. Aplicar la misma condición en pantallas, llamadas directas, tareas y conservación, sin exigir datos exclusivos de usos no aplicables. Conservar las condiciones aplicadas cuando sean necesarias para interpretar el hecho y su histórico.

Si el control de Buques está deshabilitado, no se ofrece el alta o reconocimiento ordinario por este recorrido; una solicitud directa se impide antes de pedir características. Esto no declara inexistente una identidad conservada ni elimina su histórico; el acceso histórico autorizado conserva su finalidad propia. No se inventa titularidad o asociación estructural Empresa-Buque para resolver el contexto.

Una propuesta de identidad de embarcación, con información suficiente para identificarla y describir las características pertinentes conforme a fuentes responsables. El registro funcional no es inscripción oficial, homologación, declaración de propiedad, reserva o autorización de uso. No se impone matrícula, propietario, documento, Centro, base, Acta, contacto o asignación universales sin fuente responsable.

Contrastar antecedentes autorizados para distinguir identidad nueva de Buque existente inequívoco. Nombre, categoría, ubicación o titular declarado coincidentes no bastan; antecedentes incompletos o identidad conflictiva no autorizan alta duplicada, fusión, sustitución o modificación silenciosa. Buque existente puede reconocerse sólo con información y alcance suficientes y sin completar o corregir sus datos desde esta solicitud. Una necesidad de mantenimiento conserva actuación propia.

Tipo se interpreta mediante apartados semánticos y reglas aplicables: naturaleza estructural, finalidad descriptiva, propulsión, equipamiento o situación operativa cuando proceda. DOM-004 §§12.7/13.5 es catálogo inicial contextual adaptable, no lista cerrada ni obligación de todos sus apartados. Las etiquetas históricas de equipamiento obligatorio no hacen obligatoria cada opción. No profundidad fija, atributos técnicos o inventario físico generado por seleccionar categorías. Una clasificación no crea capacidades, disponibilidad o aptitud; situación declarada y validación de uso concreto permanecen distintas.

El ámbito de Empresa y referencias se valora donde corresponda sin inventar asociación estructural, mismo propietario o autorización universal entre Empresas. No se exige titularidad del Gestor sobre el Buque. La identidad es independiente de Centro organizativo y BuqueBase: ninguno se crea o asigna por registrar la embarcación.

Fuera: mantenimiento/baja/reactivación del Buque existente, fusión, inscripción oficial, base CU-059, Centro de referencia CU-060, contacto, Documento/Enlace, propiedad, asignación CU-011, Desplazamiento CU-012, uso efectivo, validación para toda actividad, mantenimiento técnico, carga masiva o implementación. Características y situación conservadas no sustituyen RF-REC-003 ni otras comprobaciones del contexto.

## 4. Actores

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, con facultad específica de registro y ámbito real, incluidas referencias y Empresas pertinentes. Su condición, titularidad declarada o acceso a una actividad no conceden permiso universal. Buque, Centro, propietario o proveedor no se convierten en Actores por ser información de la propuesta.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

No propietario, capitán, Administrador o proveedor obligatorios. No servicio externo de identificación o validación confirmado.

## 5. Disparador

El Gestor solicita registrar una embarcación como Buque reutilizable y aporta referencias y contexto iniciales. Una necesidad futura de uso puede motivar el alta sin que esa actividad deba existir o completarse en esta actuación.

## 6. Precondiciones

1. Identidad de acceso y contexto identificables.
2. Referencias iniciales suficientes para precisar la embarcación propuesta y comenzar contraste.
3. Fuentes responsables identificables para valorar información y alcance.

No exigir Buque inexistente como precondición: identidad, autorización, antecedentes y admisibilidad se comprueban durante el flujo. Tampoco se presume Centro, base o disponibilidad.

## 7. Flujo principal

1. El Gestor solicita registrar un Buque con referencias y contexto iniciales.
2. El Sistema determina contexto, identidad de acceso y autorización de actuación y ámbito; resuelve la Configuracion efectiva de la Empresa y comprueba separadamente que el control de Buques está habilitado antes de pedir información específica.
3. Recupera antecedentes y reglas permitidos, contrasta la embarcación y comprueba identidad y correspondencia suficientes.
4. El Gestor precisa propuesta, características, fundamento y alcance pertinentes.
5. El Sistema valora conjuntamente información, clasificación, identidad y admisibilidad.
6. Distingue identidad nueva de Buque existente inequívoco admisible; si es existente, sigue reconocimiento A1.
7. Para identidad nueva, presenta propuesta y alcance para confirmación.
8. El Gestor confirma la propuesta concreta de alta.
9. El Sistema revalida autorización, habilitación y Configuracion efectivas, identidad, antecedentes, información, reglas y propuesta antes de registrar.
10. Registra identidad nueva e información admitida y conserva fundamento, alcance, actor/origen y Fechas e histórico exigibles.
11. Comprueba alcance real de conservación.
12. Comunica identidad registrada y alcance sin acreditar disponibilidad, aptitud, asignación o uso.

## 8. Flujos alternativos

**A1 — Buque existente (paso 6):** revalidar identidad, autorización, habilitación de este recorrido ordinario, admisibilidad y trazabilidad exigible antes de comunicar referencia existente. No alta duplicada, edición, reactivación o nuevo hecho ficticio. Reconocer existencia no demuestra que pueda utilizarse en una actividad.

**A2 — No confirmación (paso 8):** comunicar propuesta nueva no aplicada, sin alta por esa propuesta. Distinta de fallo posterior, baja o reversión.

**A3 — Nueva propuesta:** cambios sustanciales exigen otra valoración/confirmación en nueva solicitud, sin repetición automática.

**A4 — Necesidad contextual:** el alta puede servir de antecedente a otro objetivo; disponer del Buque no completa base, relación organizativa, documento o asignación y no concede facultad para continuarlos.

## 9. Excepciones

**E1:** facultad insuficiente, control de Buques deshabilitado o configuración esencial no resoluble: impedir el recorrido ordinario antes de pedir información específica, diferenciando la causa sin recuperar o mostrar información protegida.

**E2:** información inicial, antecedentes o correspondencia no interpretables: no convertir desconocimiento en identidad nueva ni seleccionar otra embarcación por semejanza.

**E3:** propuesta insuficiente/inadmisible, identidad ambigua o clasificación incompatible: impedir sin duplicar, fusionar o corregir otro Buque.

**E4:** cambio esencial antes de registrar o reconocer, incluido existente surgido después de confirmar: impedir propuesta anterior; no cambiar silenciosamente a alta, edición o reconocimiento no revalidado.

**E5:** conservación parcial/fallida/indeterminada: delimitar hechos y obligaciones no satisfechas, comunicar límites sin alta íntegra ficticia, ausencia de efectos, reintento o rollback supuestos. Fallo de respuesta no prueba recepción ni revierte registro válido.

## 10. Postcondiciones

**Alta nueva conservada:** identidad inequívoca, información admitida, alcance y obligaciones exigibles comprobados; Buque reutilizable sin relaciones o uso automáticos.

**Existente reconocido:** referencia existente y alcance suficientemente sustentados bajo autorización vigente, sin alta nueva o modificación.

**No confirmación/impedimento previo:** no se crea el Buque por esta propuesta.

**Conservación limitada:** hechos conocidos y límites comunicados sin garantizar ausencia de efectos o reversión. Ningún desenlace acredita por sí solo disponibilidad, adecuación, propiedad, inscripción oficial o uso.

## 11. Reglas de negocio relacionadas

RN-CFG-001/002/008: resolución central, condiciones históricas y habilitación separada de autorización. RF-CFG-001/002/004 precisa su consumo; catálogo y precedencia en DC-002 §§14.2.2/14.3.1.

RN-REC-011 nuclear. RN-REC-001/002/003/006/007 conserva contexto de recurso, adecuación/disponibilidad para uso y base física independiente. RN-SEG-001 autoriza actuación; RN-AUD-001/002/003 preserva histórico y trazabilidad; RN-CFG-009 aplica a clasificación contextual. No obligaciones de equipamiento o matrícula inventadas.

## 12. Requisitos funcionales relacionados

RF-REC-008 nuclear. RF-REC-001/002/003/004 delimita recurso, asignación/uso y base, sin atribuirles procedimiento completo de alta previo. RF-CFG-005 contextual para selección mediante Tipo; Fechas funcionales conforme a fuentes responsables cuando sean exigibles. No nuevas RN/RF en esta fase.

## 13. Procesos relacionados

Sin PRC propio confirmado. La necesidad de preparar un recurso no absorbe procesos de actividad, validación o asignación. La selección §26.345 concreta el alta desde identidad independiente y fronteras de CU-059/CU-060, sin Actor o procedimiento de registro expresos atribuidos al histórico.

## 14. Auditoría y trazabilidad

Conservar identidad, información admitida, fundamento, alcance, actor/origen y Fechas e histórico exigibles. Reconocimiento sólo con trazabilidad aplicable; sin registro adicional universal por cada paso. Auditoria complementa, no sustituye información funcional; su consulta continúa exclusivamente administrativa. No versionado físico universal, copia íntegra, borrado o reparación automáticos.

## 15. Comunicaciones y resultados

Respuesta al Gestor distingue alta nueva, existente reconocido, no confirmación, impedimento y conservación limitada. Emitir respuesta no acredita recepción. No notificación externa, verificación registral, sincronización de inventarios o habilitación automática por registrar.

## 16. Conceptos del dominio relacionados

Buque como embarcación independiente y reutilizable; Tipo, características, contexto, Fecha e histórico. Centro de referencia, BuqueBase, previsión, disponibilidad, asignación y uso mantienen significado distinto según DOM-003 §§9.1–9.4. Sin superclase Recurso, atributos, tablas o nuevos conceptos por aparecer en este flujo.

## 17. Relaciones con otros casos de uso

CU-059 mantiene base física y CU-060 referencia organizativa de Buque existente; CU-088 no los ejecuta automáticamente. CU-011 asigna recurso y CU-012 conserva Desplazamiento; alta no representa esas actuaciones. Contactos, Documentos y Enlaces mantienen objetivos propios. No include/extend/generalización por compartir Buque, orden temporal o entrada contextual; casos consolidados conservan Actores y comportamiento.

## 18. Representación UML canónica

**Use Case — Name:** Registrar un Buque

**Documentation exacta:**

> Permite al Gestor autorizado registrar la identidad funcional reutilizable de un Buque o reconocer uno existente inequívoco admisible sin duplicarlo, conservando información y fundamento exigibles y comunicando el resultado real, sin acreditar disponibilidad o aptitud ni crear relaciones o usos automáticamente.

**Actor:** Gestor canónico de §4.

**Association:** Gestor — Registrar un Buque, sin nombre visible.

**Documentation exacta:**

> El Gestor solicita registrar un Buque, precisa información, características y alcance pertinentes, confirma o descarta la propuesta de identidad nueva y recibe la identidad conservada o reconocida, los impedimentos o los límites conocidos.

[DA-087](../../07-diseno/DA-diagramas-actividad/03-planificacion-y-recursos/DA-087-Registrar-un-Buque.md) justificado por facultad, identidad, admisibilidad, reconocimiento/alta nueva, confirmación, revalidación y conservación. DS evaluado según DS-000 §§5/6.1: no colaboración temporal adicional suficiente frente al CU/DA; no proveedor registral, verificador o servicio inventado. Sin nuevo DS reservado; reevaluar si aparece interacción responsable nueva.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-088-Implementacion-Visual-Paradigm.md`). Futura vista temática útil, sin UCD individual obligatorio.

## 19. Criterios de aceptación

**Coordinación de Configuracion confirmada:** deshabilitado o valor esencial inválido impiden sin alta; permiso no habilita el uso; revalidación detecta cambios antes de conservar; reconocimiento sin duplicado e histórico preservado. DA-087 y guía 1.2 Consolidados: un nombre y seis comentarios confirmados en XMI e imagen, sin otro cambio de modelo.

1. Gestor canónico con facultad específica de actuación y ámbito.
2. Identidad independiente de actividad, Centro, base o propietario.
3. Contraste de antecedentes sin duplicación, fusión o identidad por semejanza.
4. Existente reconocido sin alta, edición o reactivación implícitas.
5. Identidad nueva con propuesta confirmada y revalidada.
6. Tipo contextual adaptable sin obligaciones o capacidades por etiqueta.
7. Información e histórico exigibles conservados antes de alta completa.
8. No confirmación/impedimento previo distintos de conservación limitada posterior.
9. Sin disponibilidad, aptitud, asignación, inscripción oficial o uso inferidos.
10. Fuentes y guías coordinadas; contraste material cerrado §26.348 y revisión formal/global completada §26.349; fase En revisión previa a primera consolidación.

## 20. Cuestiones abiertas y estado funcional

**Coordinación vigente 1.2:** contrato y ampliación DA-087 cerrados tras contraste material y revisión compatible; primera consolidación 1.0 conservada como antecedente.

**Estado vigente: 1.2 — Consolidado.** Coordinación de Configuracion cerrada; DA-087 y guía 1.2 conformes en XMI e imagen. Sin modificación adicional de Visual Paradigm; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.348. Sin pendientes esenciales conocidos; esta fase se guarda antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste (estados de fases anteriores):**

**Primer contraste material 2026-10-24 (§26.347): una guarda por corregir.** Inspeccionados visualmente **DA-087 — Registrar un Buque.jpg** y estructuralmente **fav(1).xmi** aportados para este diagrama. Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas presentes**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama/particiones/27 nodos —incluido Fin— y extremos semánticos/gráficos conformes. Una de las guardas tiene valor incorrecto; no falta un flujo o elemento.

**Único ajuste en Visual Paradigm:** cambiar de **sí** a **no** el valor de Guard del Control Flow desde **N12 — ¿Confirma la propuesta presentada?** hasta **N23 — Comunicar propuesta no confirmada**. Mantener **sí** en la rama de N12 hacia **N13 — Revalidar propuesta, identidad y autorización**. La rama de no confirmación muestra sí tanto en imagen como en XMI; las dos alternativas de la decisión deben ser excluyentes. No crear otro flujo o cambiar extremos.

La imagen muestra nombres completos y permite seguir alta nueva, reconocimiento de existente, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos y cinco comunicaciones terminales llegan al mismo Fin. Actions con una entrada y una salida; puentes distinguen cruces de conexiones, sin bucle o sincronización impuestos. No otros ajustes materiales detectados.

CU-088, DA-087 y ambas guías mantienen **0.1 — En elaboración**. Contraste material abierto hasta comprobar en imagen/XMI el valor **no** de la guarda corregida; revisión formal/global y primera consolidación posteriores. Sin cambio de fuente funcional o Documentation. Futura vista CU independiente; sin DS adicional reservado. El nombre fav(1).xmi identifica esta aportación concreta, no exportaciones anteriores de igual nombre.

**Contraste material cerrado 2026-10-24 (§26.348):** inspeccionados visualmente **DA-087 — Registrar un Buque(1).jpg** y estructuralmente **fav(2).xmi** aportados para este diagrama. La guarda de **N12 — ¿Confirma la propuesta presentada? → N23 — Comunicar propuesta no confirmada** es ahora **no**, tanto en imagen como en XMI; la rama hacia N13 conserva **sí**. Resuelto el único ajuste de §26.347.

Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama/particiones/27 nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

La imagen permite seguir alta nueva, reconocimiento de existente, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos y cinco comunicaciones terminales llegan al mismo Fin. Nombres completos, guardas legibles y cruces con puentes diferenciados de conexiones; Actions con una entrada y una salida, sin bucles o sincronización impuestos. El registro no acredita disponibilidad o aptitud ni crea automáticamente base, Centro o asignación.

CU-088, DA-087 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. Futura materialización y contraste de vista CU independientes, no acreditados por el DA. Sin DS adicional reservado. El nombre fav(2).xmi identifica esta aportación concreta, no exportaciones anteriores de igual nombre.

**0.1 — En elaboración.** Contraste material cerrado (§26.348), sin diferencias pendientes en Visual Paradigm. Revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y primera consolidación pendientes; esta última requiere fase En revisión guardada. Futura vista CU y contraste independientes.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: identidad funcional reutilizable y Gestor canónico con facultad específica. Buque, titular y Centro son información, sin Actores obligatorios por existir; identidad de acceso y permisos diferenciados. |
| 7–10 | Conforme | CU §§2–3/17: alta distinta de base CU-059, Centro CU-060 y asignación CU-011. No macrogestión de recursos, mantenimiento o validación universal ni CU por característica. |
| 11–17 | Conforme | CU §§5–10: disparador/precondiciones coherentes, sin Buque inexistente o Centro previos obligatorios. Cuatro alternativas y cinco excepciones; cinco desenlaces con postcondiciones diferenciadas. |
| 18–21 | Conforme | RN-REC-011/RF-REC-008 nucleares, fuentes REC/SEG/AUD/CFG y DOM-003 §§9.1–9.4. DOM-004 §§12.7/13.5 contextual; sin PRC de alta inventado. |
| 22–25 | Conforme | CU §§11–16: histórico independiente de Auditoria y consulta administrativa exclusiva; respuesta no acredita recepción, disponibilidad o reversión. Fuentes referenciadas sin duplicación íntegra. |
| 26 | Conforme | CU §17 diferencia fronteras funcionales y relaciones UML; uso posterior del Buque no obliga a ejecutar base, asignación o validación al registrarlo. |
| 27–28 | No aplicable | Sin include/extend confirmados; compartir Buque o secuencia no los justifica. |
| 29–34 | Conforme | Sin relaciones ornamentales, verificación externa o tecnología impuestas. Histórico Clase 19 sólo apoyo contrastado en §26.345; no importar centro de amarre, campos, niveles o constraints. |
| 35–39 | Conforme | CU §18 evalúa futura vista temática, DA por decisiones/desenlaces y DS sin colaboración temporal adicional suficiente; no correspondencia textual uno a uno obligatoria. |
| 40–42 | Conforme en alcance documental | Gestor, Use Case y Association con extremos/Documentation cotejados con guía. Materialización y contraste de futura vista CU pendientes explícitos, no acreditados por el DA. |
| 43 | No aplicable | Caso nuevo antes de primera consolidación; no se altera un CU consolidado o sus derivados. |
| 44–48 | Conforme | Nombres, identificadores, índices, enlaces, términos, versión y estado coordinados; sin pendiente esencial conocido en el alcance revisado y evolución trazable. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Fuentes contrastadas:** RN-REC-011/RF-REC-008; RN-REC-001/002/003/006/007, RF-REC-001/002/003/004; RN-SEG-001, RN-AUD-001/002/003, RN-CFG-009 y RF-CFG-005; Fechas funcionales según fuentes cuando proceda. DOM-003 §§9.1–9.4 y DOM-004 §§12.7/13.5. Fronteras CU-059/CU-060 y contraste histórico Relaciones_Unificadas, Clase 19 §§11.1–11.6, realizados en selección §26.345, sin importación de diseño antiguo o atribución de procedimiento/Actor de alta expreso. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevo PRC/RN/RF o consolidación global de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: facultad insuficiente, identidad ambigua, antecedentes desconocidos, propuesta inadmisible, existente reconocido/no reconocible, nueva identidad confirmada/no confirmada, cambio esencial o existente surgido antes de registrar, conservación completa/parcial/fallida/indeterminada, clasificación contextual y uso posterior independiente. Sin contradicción esencial conocida; no revisión universal de enlaces históricos o externos ajenos al conjunto.

**Revisión formal y global 2026-10-24 (§26.349):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.348; sin cambios de nombres, Documentation, guardas o conexiones.

CU-088, DA-087 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-24 (§26.350):** CU-088, DA-087 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.349), contraste material cerrado (§26.348) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36), con criterio 25 conforme por no confirmación diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** con facultad específica de registro y ámbito real. Identidad nueva de embarcación o Buque existente inequívoco reconocido sin duplicación. Cinco desenlaces: alta nueva conservada, existente reconocido, no confirmación, impedimento previo y conservación limitada. Se mantienen **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Sin cambios de nombres, Documentation, guardas o conexiones respecto de la imagen corregida y fav(2).xmi de esta aportación; guarda no N12 → N23 y Documentation de Fin conformes.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. Registrar no acredita propiedad, inscripción oficial, homologación, disponibilidad, aptitud o uso, ni crea automáticamente base, Centro, contactos, Documentos o asignación. Tipo contextual adaptable no impone obligaciones o capacidades por etiquetas. CU-059/CU-060 y demás objetivos consolidados conservan sus fronteras. Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RN-REC-011/RF-REC-008; RN-REC-001/002/003/006/007, RF-REC-001/002/003/004, RN-SEG-001, RN-AUD-001/002/003, RN-CFG-009, RF-CFG-005 y Fechas pertinentes; DOM-003 §§9.1–9.4 y DOM-004 §§12.7/13.5 permanecen compatibles. Fronteras CU-059/CU-060, asignación y uso preservadas. Contraste de antecedentes y propuesta suficiente sin identidad por semejanza o ausencia por desconocimiento. Reconocimiento revalidado sin edición/reactivación; identidad nueva confirmada y revalidada antes de registrar, incluido control de existente surgido. No confirmación e impedimento previo no crean Buque por esa propuesta; conservación parcial/fallida/indeterminada no es alta completa, ausencia de efectos o rollback confirmado. Histórico independiente de Auditoria; sin validaciones técnicas antiguas o relación Centro/amarre importadas. Sin contradicción esencial conocida; fuente, cabeceras, guías e índices coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.
