# CU-079 — Definir y mantener un ProgramaTeorico

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-079 — Definir y mantener un ProgramaTeorico |
| **Identificador** | CU-079 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-20 |
| **Última revisión** | 2026-10-21 |
| **Descripción** | Permite al Gestor autorizado definir o revisar un ProgramaTeorico de un Titulo y organizar sus ContenidoTeorico, distinguiendo contenido oficial y preparación adicional de la Empresa, comprobando coherencia y aplicación y conservando la interpretación histórica sin actualizar automáticamente actividades existentes ni acreditar impartición o cumplimiento individual. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-019 · CU-009 · CU-045 · CU-079 · DA-078 |
| **Dependencias** | RF-FOR-005 · RN-FOR-001/002/006 · RN-TIT-002/004 · RN-NOR-001/002/004/006 · RN-AUD-001 · DOM-003 §6.11 |
| **Palabras clave** | ProgramaTeorico, ContenidoTeorico, Titulo, formación, contenido oficial, preparación adicional, histórico |

---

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
- [14. Auditoría](#14-auditoría)
- [15. Notificaciones y comunicaciones](#15-notificaciones-y-comunicaciones)
- [16. Conceptos del dominio implicados](#16-conceptos-del-dominio-implicados)
- [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
- [18. Correspondencia UML canónica](#18-correspondencia-uml-canónica)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Revisión formal y global](#21-revisión-formal-y-global)

---

## 1. Propósito

Disponer de un ProgramaTeorico interpretable y reutilizable para organizar la formación de un Titulo, junto con sus ContenidoTeorico. Definición inicial y revisión comparten objetivo; no se crea un caso por operación o categoría de contenido.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo funcional | CU-04-titulos |
| Actor principal | Gestor bajo autorización efectiva para el programa y su ámbito |
| Actores secundarios | Ninguno confirmado |
| Prioridad | P2, inventario §16.6 |
| Proceso principal | No se ha identificado un PRC específico de mantenimiento de programas |
| Requisito nuclear | RF-FOR-005 |
| Resultado | Programa definido o revisado y contexto conservados; no confirmación; impedimento; límites de conservación |

Selección desarrollada en inventario §26.293 y creación en §26.294. Ubicación por pertenencia conceptual a Titulo según DOM-003 §6.11, aunque sus usos docentes posteriores afecten a Actas.

## 3. Alcance

Incluye identificar Titulo y objetivo inicial o de revisión, recuperar contexto y programa cuando exista, precisar finalidad, procedencia y aplicación, definir contenidos y su organización, comprobar coherencia, obligaciones pertinentes y conservación histórica, presentar propuesta, confirmar, revalidar y conservar el resultado.

Cada ProgramaTeorico pertenece a exactamente un Titulo. La estructura de ContenidoTeorico puede tener profundidad variable y padre opcional. No se exige jerarquía, número positivo de contenidos o detalle universal que DOM-003 no imponga; el contenido necesario depende de la finalidad declarada. La coherencia impide ciclos de pertenencia jerárquica o referencias incompatibles. No se imponen códigos, nombres únicos globales, estados nuevos o almacenamiento físico.

Cuando una parte proceda de fuente oficial se distingue de la organización docente o preparación adicional de la Empresa. Las fuentes se exigen según la naturaleza del contenido; no se inventa una Normativa para toda decisión organizativa. No se modifica una exigencia oficial por discreción de la Empresa, ni se deduce obligatoriedad de asistir a un curso por existir temario. Los contenidos no se convierten automáticamente en módulos o materias de Examen.

La evolución conserva información suficiente para interpretar actividades y hechos anteriores según el programa utilizado. No sobrescribe silenciosamente ese contexto ni actualiza actividades existentes. Tampoco impone copiar todo el programa en cada actividad o una técnica física de versionado.

Fuera de alcance: alta del Titulo, condiciones generales de obtención (CU-019), mantenimiento de previsiones de plantilla, preparación de Acta (CU-009), planificación concreta, reservas, impartición (CU-045), participación, acreditación, reconocimiento, Resultados y obtención de Titulo. No se cambia Normativa como autoridad externa, ni se ejecuta carga inicial o diseño de clases.

## 4. Actores

**Gestor:** responsabilidad ordinaria de gestión conforme a CU-000 §9.5 bis, con autorización específica para la actuación y ámbito.

**Documentation canónica del Actor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

Sin actores secundarios confirmados. Titulo, ProgramaTeorico, Normativa, ContenidoTeorico y Auditoria no son actores externos.

## 5. Disparador

El Gestor necesita definir por primera vez, completar o revisar un ProgramaTeorico correspondiente a un Titulo.

## 6. Precondiciones

Existe Titulo identificable e identidad/contexto del Gestor verificables. Para revisión existe una definición anterior recuperable. Autorización, suficiencia de fuentes y contexto, coherencia y admisibilidad de la propuesta se comprueban en el flujo; no se presumen satisfechas por las precondiciones.

## 7. Flujo principal

1. Gestor solicita definir o revisar un programa e identifica Titulo y actuación pretendida.
2. Sistema identifica contexto y comprueba autorización efectiva.
3. Sistema recupera fuentes y contexto pertinentes y comprueba su suficiencia.
4. Sistema distingue primera definición de revisión; prepara definición inicial o recupera programa existente.
5. Gestor precisa finalidad, procedencia, aplicación y contenidos y su organización cuando corresponda, distinguiendo contenido oficial y preparación adicional.
6. Sistema valora coherencia, pertenencia y jerarquía, obligaciones aplicables e interpretación histórica y determina admisibilidad.
7. Sistema presenta la propuesta comprobada y su alcance; Gestor confirma.
8. Sistema revalida propuesta, contexto anterior, fuentes y autorización antes de conservar; si cambian condiciones esenciales no aplica silenciosamente otra propuesta.
9. Sistema conserva programa, contenidos y evolución necesaria sin modificar automáticamente actividades o hechos anteriores.
10. Sistema comprueba el resultado esencial exigible y comunica programa y alcance conservados.

No hay bucle de repetición automática. Una propuesta diferente requiere valoración y confirmación propias. La revalidación es funcional, sin bloqueo, transacción o mecanismo técnico impuesto.

## 8. Flujos alternativos

| ID | Origen y recorrido |
| --- | --- |
| A1 | Paso 4, primera definición: preparar contexto inicial sin antecedentes ficticios; continuar en 5. |
| A2 | Paso 4, revisión: recuperar programa y contexto anterior; continuar en 5 y preservar evolución en 9. |
| A3 | Paso 5, jerarquía o detalle no necesarios: no imponerlos; continuar en 6 con suficiencia según finalidad. |
| A4 | Paso 5, preparación adicional de Empresa: identificarla como tal; no presentarla como obligación oficial; continuar en 6. |
| A5 | Paso 3 o 5, cambio de fuente aplicable: precisar repercusión y aplicación sin reinterpretar hechos anteriores; continuar con propuesta comprobada. |
| A6 | Paso 7, no confirmación: comunicar finalización sin aplicar propuesta; termina el caso. |

## 9. Excepciones

| ID | Origen, motivo y efecto |
| --- | --- |
| E1 | Paso 2: autorización insuficiente; conservar motivo permitido y comunicar impedimento sin modificación. |
| E2 | Paso 3: contexto o fuente necesaria insuficientes; no fabricar fundamento, programa anterior o aplicación; comunicar impedimento. |
| E3 | Paso 6: incoherencia, pertenencia incorrecta, jerarquía cíclica, contradicción obligatoria o pérdida de interpretación histórica; impedir propuesta. |
| E4 | Paso 8: cambio esencial o indeterminación del contexto revalidado; impedir la propuesta confirmada sin sustituirla silenciosamente. |
| E5 | Pasos 9–10: conservación parcial, fallida o indeterminada de un componente esencial; comunicar alcance y límites sin afirmar éxito completo ni ausencia absoluta de efectos. |

Los impedimentos previos conservan antecedentes válidos. Un fallo de conservación no supone rollback automático. Fallar la comunicación no borra información válidamente conservada ni acredita entrega.

## 10. Postcondiciones

**Éxito:** programa y contenidos pertinentes asociados al Titulo con finalidad, procedencia, aplicación y evolución suficientes para interpretarlos y mantener contexto histórico.

**No confirmación o impedimento anterior a conservar:** no se aplica la propuesta; definición válida anterior preservada.

**Límites de conservación:** se distingue información conocida conservada de aquello que no puede afirmarse; no se comunica resultado completo ni se repite automáticamente la modificación.

Ningún resultado acredita impartición, asistencia, evaluación o cumplimiento individual ni actualiza automáticamente actividades existentes.

## 11. Reglas de negocio relacionadas

| Reglas | Aplicación |
| --- | --- |
| RN-FOR-001/002/006 | Temario, naturaleza de la formación y estructura de Examen diferenciados |
| RN-TIT-002/004 | Categorías y evolución de condiciones oficiales, sin cambios discrecionales |
| RN-NOR-001/002/004/006 | Fuente y aplicación, no retroactividad y obligaciones pertinentes |
| RN-AUD-001 | Histórico funcional suficiente e independiente de Auditoria |

No se crean reglas duplicadas para repetir las fuentes responsables.

## 12. Requisitos funcionales relacionados

RF-FOR-005 es el requisito nuclear. RF-FOR-001 aporta la naturaleza contextual de la formación. RF-FOR-006 delimita previsiones reutilizables de plantilla como otro objetivo; RF-FOR-002/003 delimitan realización y participación, sin afirmarlas satisfechas por definir el programa.

## 13. Procesos relacionados

PRC-001 gobierna condiciones de obtención del Titulo y aporta una frontera contextual, sin convertirse en proceso principal de mantenimiento de programas. No se inventa un PRC docente ni una correspondencia obligatoria uno a uno.

## 14. Auditoría

Conservar actuación, responsable, fundamento, aplicación y evolución necesarios según las fuentes responsables. Auditoria complementa el histórico funcional; no basta un registro técnico para reconstruir el programa aplicable a hechos anteriores. No se imponen campos físicos ni activación universal de auditoría.

## 15. Notificaciones y comunicaciones

Comunicar al Gestor el programa y alcance conservados, la no confirmación, el impedimento o los límites conocidos. No se confirma destinatario externo ni envío automático de notificaciones. Comunicación no equivale a conservación y su fallo no revierte hechos válidos.

## 16. Conceptos del dominio implicados

Titulo, ProgramaTeorico, ContenidoTeorico, Normativa y Fecha cuando procedan, Empresa y ActividadTeorica como contexto de organización e histórico. DOM-003 §6.11 es fuente conceptual; no se añaden clases, atributos, métodos o tablas.

## 17. Relaciones con otros casos de uso

| Caso | Relación funcional | Relación UML |
| --- | --- | --- |
| CU-019 | Condiciones generales de obtención distintas de organización docente | Sin include/extend confirmado |
| CU-009 | Utilización posterior durante preparación del contexto docente de Acta | Sin include/extend confirmado |
| CU-045 | Hecho de impartición distinto de programa y contenidos definidos | Sin include/extend confirmado |

Dependencia de información y orden temporal no crean relaciones UML. El segundo objetivo de §26.293 sigue sin CU/DA reservado.

## 18. Correspondencia UML canónica

**Use Case:** Definir y mantener un ProgramaTeorico.

**Documentation exacta:**

> Permite al Gestor autorizado definir o revisar un ProgramaTeorico de un Titulo y organizar sus ContenidoTeorico, distinguiendo contenido oficial y preparación adicional de la Empresa, comprobando coherencia y aplicación y conservando la interpretación histórica sin actualizar automáticamente actividades existentes ni acreditar impartición o cumplimiento individual.

**Actor:** Gestor reutilizado, con Documentation de §4.

**Association:** Gestor — Definir y mantener un ProgramaTeorico; sin nombre visible.

**Documentation exacta:**

> El Gestor solicita la definición o revisión del programa, aporta finalidad, procedencia, aplicación y contenidos, confirma o no confirma la propuesta comprobada y recibe el resultado dentro de su autorización efectiva.

Sin include, extend o generalización confirmados. Vista UCD temática futura cuando aporte utilidad; no se exige UCD individual. [DA-078](../../07-diseno/DA-diagramas-actividad/02-gestion-academica/DA-078-Definir-y-mantener-un-ProgramaTeorico.md) justificado por definición/revisión, autorización, admisibilidad, confirmación e histórico. DS evaluado según CU-000 §19 y DS-000: no se ha identificado colaboración temporal adicional que aporte valor frente a CU y DA; sin nuevo DS reservado. Reconsiderar si aparecen participantes o intercambios necesarios.

Guía operativa separada: CU-079-Implementacion-Visual-Paradigm.md (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-079-Implementacion-Visual-Paradigm.md`).

## 19. Criterios de aceptación

1. Un programa corresponde a exactamente un Titulo y la revisión recupera su identidad anterior.
2. Contenidos y jerarquía son coherentes sin imponer detalle o profundidad universal.
3. Contenido oficial y preparación adicional se distinguen; definir programa no modifica obligaciones oficiales.
4. Se comprueba autorización y suficiencia antes de presentar una propuesta admisible.
5. Confirmación afecta a la propuesta concreta, revalidada antes de conservar.
6. No confirmación e impedimento previo no aplican la propuesta.
7. Programa y evolución conservan interpretación de hechos históricos sin propagación automática.
8. Conservación incompleta o indeterminada se comunica como límite, sin éxito ficticio o repetición automática.
9. No se afirma impartición, asistencia, evaluación, cumplimiento ni obtención de Titulo.
10. Fuente, guía, DA e índices conservan nombres, Documentation, rutas y estado coherentes.

## 20. Cuestiones abiertas y estado funcional

**Estado vigente: 1.0 — Consolidado.** Cierre de alcance y revisión global final §26.297, tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales del documento. La futura vista temática CU mantiene su tratamiento independiente.

**Histórico de preparación y contraste:**

**0.1 — En revisión.** Revisión formal/global completada en §21 y fase diferenciada pendiente de guardar antes de decidir primera consolidación. Contraste material del DA cerrado (§26.295). Sin cuestiones funcionales o materiales esenciales abiertas; guía CU con futura vista temática pendiente de forma independiente.

**Evidencia de la fase material anterior:**

**Contraste material cerrado 2026-10-21 (§26.295):** revisados visualmente **DA-078 — Definir y mantener un ProgramaTeorico.jpg** y estructuralmente **fav(10).xmi** frente a fuente y guía. Coinciden **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge Nodes y catorce guardas**. Tipos UML y marcadores de decisión/convergencia, nombres, Documentation de diagrama/particiones/nodos, pertenencia a particiones, extremos semánticos y gráficos y guardas conformes. Incluida Documentation de Fin comprobada en XMI, sin exigir que sea visible en imagen.

Imagen legible: primera definición/revisión, no confirmación, impedimentos y límites de conservación distinguibles; nombres completos y guardas visibles. Cruces con puentes diferenciados de conexiones; convergencias y las cuatro comunicaciones terminales hacia Fin se siguen sin ambigüedad relevante. Cada Action conserva una entrada y una salida, sin sincronización o repetición automática. Sin diferencias materiales o ajustes pendientes en Visual Paradigm.

CU-079, DA-078 y guía DA mantienen **0.1 En elaboración**. Pendientes revisión formal CU-000 §25/DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión antes de primera consolidación. Guía CU **0.1 En elaboración** con materialización/contraste en futura vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association. DS sin nuevo identificador.

## 21. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo único; Gestor externo canónico con autorización específica; sin actor secundario artificial ni confusión con Usuario, Rol o elementos internos. |
| 7–10 | Conforme | CU §§1–3/17: distinto de CU-019/009/045 y del mantenimiento de previsiones; definición inicial/revisión entregan el mismo resultado. |
| 11–17 | Conforme | CU §§5–10: precondiciones previas, controles en flujo, alternativas válidas, excepciones, cuatro resultados y preservación histórica compatibles. |
| 18–21 | Conforme | CU §§11–13/16; RF-FOR-005, RN-FOR, RN-TIT, RN-NOR y DOM-003 §6.11 contrastados. PRC-001 contextual; no PRC docente inventado. |
| 22–25 | Conforme | CU §§14–15: Auditoria no sustituye histórico; comunicación del alcance real sin envíos automáticos; referencias sin copiar íntegramente fuentes. |
| 26 | Conforme | CU §17 distingue utilización funcional posterior de relaciones UML. |
| 27–28 | No aplicable | No hay include ni extend confirmados; decisión de ausencia justificada en CU §§17–18. |
| 29–34 | Conforme | Sin relaciones por orden temporal, tecnología o importación automática histórica; documento autocontenido con fuentes activas. |
| 35–39 | Conforme | CU §18: UCD temático diferido, DA útil y contrastado, DS reevaluado sin colaboración adicional; no transformación mecánica de todo texto a UML. |
| 40–42 | Conforme en alcance documental | Actor canónico, Use Case y Association coinciden con guía CU. Reutilización y contraste materiales en futura vista pendientes expresamente; no se declaran realizados por el DA. |
| 43 | No aplicable | Primera consolidación; no se está modificando un CU previamente consolidado. |
| 44–48 | Conforme | Índices y estado coordinados, vocabulario y responsabilidad estables, sin cuestiones funcionales esenciales abiertas; ciclo En revisión previo a 1.0. |

**Balance:** 48 criterios, 45 conformes y tres no aplicables (27/28/43).

**Contraste transversal actual:** RF-FOR-005 y fronteras RF-FOR-001/002/003/006; RN-FOR-001/002/006, RN-TIT-002/004, RN-NOR-001/002/004/006 y RN-AUD-001/002/003; DOM-003 §§6.11–6.13; PRC-001 como frontera contextual; CU-019/009/045; CU-000 §§9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002 y NOM-004 §§10–10.4; ARQ-000 §21.18. Sin modificación de sus fuentes ni consolidación global implícita de DOM-002/RF-000.

**Revisión global de gobierno:** comprobados los 17 aspectos de ARQ-000 §21.18: propósito, alcance, estructura, coherencia interna, coherencia con otras fuentes, referencias, enlaces y rutas locales del conjunto, dependencias, terminología, pendientes, ejemplos o escenarios, estado, versión, fecha de revisión, trazabilidad, normas aplicables, ubicaciones activas. Escenarios revisados: definición inicial, revisión, preparación adicional, jerarquía no necesaria, cambio de fuente, no confirmación, impedimento y conservación limitada. Sin ejemplos que se presenten como datos oficiales o carga ejecutada. Se comprobaron enlaces locales de los cuatro documentos y las entradas nuevas de índices/inventario; no se declara verificación universal de enlaces web o rutas históricas del repositorio.

**Revisión formal y global 2026-10-21 (§26.296):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.295, sin cambios funcionales o UML adicionales.

CU-079, DA-078 y guía DA pasan a **0.1 En revisión** para guardar la fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 En elaboración**: revisión documental completada, materialización/contraste en futura vista temática útil pendientes de manera independiente. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-21 (§26.297):** CU-079, DA-078 y guía DA alcanzan **1.0 — Consolidado** tras fase **0.1 En revisión guardada** (§26.296), contraste material cerrado (§26.295) y revisión global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno conformes, sin pendientes esenciales conocidos para el alcance consolidado.

Guía CU mantiene **0.1 — En elaboración** por materialización/contraste en futura vista temática útil pendientes; revisión documental cerrada. No se requiere un UCD individual ni otro DS por este cierre. Sin modificaciones funcionales, de nombres, Documentation, guardas o conexiones del modelo material contrastado.

**Revisión global de gobierno:** comprobados los 17 aspectos de ARQ-000 §21.18: propósito, alcance, estructura, coherencia interna, coherencia con otras fuentes, referencias, enlaces y rutas locales del conjunto, dependencias, terminología, pendientes, ejemplos o escenarios, estado, versión, fecha de revisión, trazabilidad, normas aplicables, ubicaciones activas. Escenarios revisados: definición inicial, revisión, preparación adicional, jerarquía no necesaria, cambio de fuente, no confirmación, impedimento y conservación limitada. Sin ejemplos que se presenten como datos oficiales o carga ejecutada. Se comprobaron enlaces locales de los cuatro documentos y las entradas nuevas de índices/inventario; no se declara verificación universal de enlaces web o rutas históricas del repositorio.

Dictamen final: propósito, responsabilidad, fronteras, fuentes y aplicación, comportamiento y resultados, preservación histórica, terminología, estructura, guías y rutas coordinados. La revisión formal no requiere cambiar el modelo material contrastado. Consolidar estos documentos no consolida globalmente RF-000 o DOM-002.
