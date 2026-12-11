# CU-059 — Mantener la base física de un Buque

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-059 — Mantener la base física de un Buque |
| **Identificador** | CU-059 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Permite al Gestor autorizado mantener la base física de un Buque mediante una propuesta temporal admisible, confirmada y revalidada, conservando aplicabilidad e histórico sin alterar Centro de referencia, asignaciones o utilizaciones anteriores. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-011 · CU-012 · CU-049 · CU-050 · CU-051 · CU-059 · DA-058 |
| **Dependencias** | RF-REC-004 · RN-REC-007 · RN-CEN-004/006 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005 · RN-CFG-009 · DOM-003 §9.4 |
| **Palabras clave** | Buque, BuqueBase, base física, temporalidad, Fecha, Tipo, confirmación, aplicabilidad, histórico |

---

## Índice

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

Conservar mediante BuqueBase la base física aplicable a un Buque por periodo y su evolución histórica, ante una propuesta acotada de establecimiento, cambio o finalización de aplicabilidad.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor bajo autorización específica de Buque, actuación y alcance |
| Actores secundarios | Ninguno confirmado |
| Resultados | Mantenimiento nuevo o equivalente y alcance conservados; límites de conservación; propuesta no confirmada; actuación impedida |

Selección en inventario §26.152 e inicio §26.153. RF-REC-004/RN-REC-007 y DOM-003 §9.4 fundamentan base física independiente del Centro y aplicabilidad temporal reconstruible. RN-CEN-004/006 conserva funciones distintas aunque coincidan físicamente. CU concreta procedimiento ordinario de Gestor según CU-000 §9.5 bis y confirmación/revalidación de propuesta; fuentes no detallan ese procedimiento ni Actor expreso. No PRC/aprobador inventados.

## 2. Alcance y fronteras

**Unidad y modalidades:** una propuesta conjunta acotada para un Buque existente e inequívoco. Establecer base, cambiar su aplicabilidad o finalizar un periodo sustentado son modalidades del objetivo de conservar base e histórico; no CRUD universal, alta masiva, borrado físico o edición libre de toda ubicación. Cambiar base no registra traslado efectivo. Finalizar aplicabilidad conserva antecedente sin crear sustituta obligatoria. Ausencia conocida de base difiere de información desconocida; no base activa obligatoria para todo Buque. No crear Buque, Empresa, Centro o lugar ficticios para continuar.

**Actor y ámbito:** Gestor canónico bajo RN-SEG-001, con facultad sobre Buque, actuación y alcance real, incluidas Empresas y referencias a ubicación cuando sean pertinentes. Acceso a Buque no autoriza todo uso de base o intervención en cualquier ámbito. Información esencial desconocida impide, sin permisos/políticas inventados. Buque, base, Centro y titular declarado son sujetos, no nuevos Actores; no Administrador obligatorio o propietario jurídico por mantener base.

**Relación y lugar:** cada BuqueBase pertenece a exactamente un Buque; este puede disponer de cero/múltiples bases a lo largo del tiempo. Base puede corresponder a puerto, marina, instalación, almacén, ubicación terrestre, Centro si coincide físicamente u otro lugar adecuado. No limitar a puerto o convertir toda ubicación en Centro. Buque puede carecer de Centro de referencia; relación organizativa opcional no sustituye base física ni cambia automáticamente al mantenerla. Coincidencia física no fusiona Centro, LugarPractica, LugarExamen o BuqueBase ni habilita sus funciones. No propiedad jurídica, actividad realizada o disponibilidad para actividad inferidas.

**Contexto y correspondencia:** recuperar identidad de Buque, bases y periodos relevantes, necesidad, localización, condiciones y referencias de usos afectados. Contrastar identidad/significado de base y ubicación, no sólo nombre, dirección, Centro coincidente o clave técnica. Ambigüedad/contradicción esencial impide sin fusión, reasignación del Buque o reparación automática. Datos suficientes según necesidad, sin coordenadas, geocodificación, puerto normalizado o dirección técnica obligatorios. No convertir base actual en lugar efectivo de hechos pasados.

**Temporalidad:** conservar información funcional suficiente para determinar qué base resultaba aplicable por periodo mediante Fecha y Tipo cuando corresponda, con significado, naturaleza, precisión y fundamento conocidos. No inventar extremos, duración, instante exacto o zona horaria universales. Periodo abierto sólo si información/reglas lo sustentan: ausencia conocida de final no equivale a dato desconocido; indeterminación esencial impide conservación completa. Propuesta futura, aplicabilidad para periodo considerado y hecho histórico diferenciados; registrar previsión no demuestra cambio ya efectivo ni impone evento automático o espera hasta fecha.

Valorar periodos y referencias afectados como conjunto, incluidos antecedentes cuando el cambio requiera delimitar aplicabilidad. No cerrar automáticamente todas las bases anteriores o sobrescribir pasado. Varias bases a lo largo del tiempo no autoriza simultaneidad por sí sola ni impone una única base universal. DOM-003 §9.4 condiciona concurrencia temporal a reglas funcionales: evaluar solapamientos/admisibilidad cuando sean pertinentes; si falta regla esencial para el caso, impedir propuesta sin inventar permiso/prohibición, cortar intervalos o eliminar contradicciones automáticamente. Concurrencia de periodos no es concurrencia de ejecución UML.

**Clasificación y referencias:** clasificación de base mediante Tipo cuando corresponda; naturaleza de Fecha funcional independiente de función de base. RF-CFG-005/RN-CFG-009 exige descripción general, rama/anclaje, agrupadores/hojas y otros nodos admitidos por reglas. Sin profundidad o catálogo cerrado; hojas compatibles futuras por catálogo/reglas sin código por opción, sin nueva capacidad por etiqueta. Etiquetas entre ramas conservan identidad contextual y no duplican misma opción en su ámbito. Nodo disponible no acredita validez universal. No clasificación obligatoria de base si fuente no la exige, ni lista de puertos o clases de Tipo paralelas. Direccion/Enlace pertinentes sólo si reglas/alcance los admiten; no registros obligatorios de contacto/localización para toda base.

**Admisibilidad y equivalencia:** comprobar propuesta completa y efectos sobre base, temporalidad, condiciones y referencias pertinentes; componente/regla esencial incompatible o desconocido impide conjunto sin aplicar sólo partes aceptables. Mantenimiento acotado no repara periodos contradictorios, reasigna base a otro Buque o cambia identidad física arbitrariamente. Equivalencia actual completa por mismo Buque, base/localización funcional, periodos, condiciones y alcance realmente conservados; mismo nombre o ubicación física no basta. Ante equivalente, conservar trazabilidad sin duplicar periodo/base o cambio ficticio. Antecedente finalizado/retirado/indeterminado no se reactiva automáticamente ni se edita para aparentar equivalencia.

**Confirmación y revalidación:** ante propuesta nueva admisible, presentar diferencias, periodos afectados, alcance e implicaciones históricas pertinentes. Gestor confirma esa propuesta o no la confirma. No confirmación es salida voluntaria previa, distinta de impedimento o fallo y no cancela cambios ya aplicados; no rollback o segundo aprobador. Antes de aplicar, revalidar Buque, base, propuesta/periodos afectados, reglas/Tipo, antecedentes, autorización y alcance actuales. Cambio relevante, aparición de equivalente o indeterminación impide aplicar propuesta anterior sin sobrescribir o ampliar silenciosamente. Propuesta modificada requeriría otra valoración/confirmación; no bucle o política de reintentos impuestos.

**Conservación e histórico:** aplicar sólo conjunto confirmado todavía admisible y conservar base/periodos o finalización, significado, condiciones/fundamento y referencias históricas exigibles. Preservar valores/referencias necesarios para reconstruir qué base correspondía, independientemente de Auditoria y ubicación actual, sin copia íntegra/versionado universal. Cambio posterior no reescribe Actas, prácticas, lugares efectivos, Buques usados, asignaciones, Desplazamientos o Resultados anteriores; base no demuestra que el Buque estuviera disponible, adecuado, asignado o utilizado en una actividad.

Propuesta, confirmación, aplicación y conservación diferenciadas. Comprobar mantenimiento nuevo/equivalente y alcance realmente conservados. Parcialidad/fallo/indeterminación esenciales no acredita completitud. Informar límite no satisface obligación esencial ni demuestra ausencia absoluta de efectos, rollback o reparación. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Incidencia transversal de comunicación no borra mantenimiento válido o reinterpreta histórico. No bloqueos, transacciones, agenda técnica o ejecución automática impuestos.

**Fronteras:** identidad de Buque, Centro de referencia, propiedad jurídica, crear lugares/contactos, asignar Recurso CU-011, Desplazamiento CU-012, actividad efectiva, validación de Buque para uso, preferencias/comunicaciones, administración de Tipo, permisos/políticas ausentes y persistencia. CU-011 §12.3 usa RF-REC-004 como contexto y excluye gestionar completamente BuqueBase. CU-049/050/051 conservan funciones de Centro, no base del Buque. No include/extend por uso posterior de contexto. Sin clases nuevas, datos o implementación; cierres anteriores conservados.

## 3. Disparador y precondiciones

Gestor solicita mantener la base física de un Buque existente y precisa propuesta y alcance temporal.

Referencia de Buque/necesidad permite iniciar identificación y acceso. Autorización, bases previas, suficiencia/correspondencia, reglas temporales y admisibilidad se comprueban en flujo; no asumir base activa existente, ausencia de solapamientos, final obligatorio o disponibilidad para actividad. Ausencia conocida de base puede permitir establecimiento si sustentado, distinta de datos esenciales desconocidos.

## 4. Flujo principal

1. Gestor solicita mantenimiento; Sistema identifica Buque/ámbito y comprueba autorización específica.
2. Gestor precisa base, modalidad, periodo y alcance; Sistema recupera referencias, periodos y reglas pertinentes y comprueba suficiencia esencial.
3. Sistema contrasta Buque/base/localización y temporalidad; comprueba correspondencia inequívoca. Valora admisibilidad conjunta de efectos/periodos, solapamientos cuando pertinentes y preservación histórica.
4. Sistema distingue situación equivalente completa; ante equivalencia conserva trazabilidad sin nuevo cambio.
5. Ante propuesta nueva admisible, Sistema presenta diferencias, periodos y alcance; Gestor confirma o no confirma. Si confirma, Sistema revalida contexto/propuesta y autorización actuales antes de aplicar.
6. Sistema aplica mantenimiento permitido, conserva base/periodos y fundamento e histórico exigibles. Reúne nuevo/equivalente, comprueba conservación completa y comunica alcance o límites. No confirmación e impedimento conservan motivo/trazabilidad y comunicación propios.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Autorización o ámbito esencial insuficientes | Impedir sin permiso universal |
| Sin base previa conocida | Valorar establecimiento, sin inventar base anterior |
| Bases/reglas/datos esenciales desconocidos | Impedir propuesta afirmativa sin reconstrucción supuesta |
| Correspondencia ambigua o mismo lugar con otras funciones | No fusionar identidades o funciones |
| Periodo abierto sustentado | Conservar significado sin final ficticio |
| Solapamiento con reglas suficientes | Valorar según esas reglas, sin unicidad/concurrencia universales |
| Solapamiento cuya admisibilidad esencial no puede determinarse | Impedir sin recorte o permiso inventados |
| Finalización de aplicabilidad admitida | Conservar antecedente y periodo, sin borrar o crear sustituta obligatoria |
| Equivalente completo actual | Conservar trazabilidad sin cambio ficticio |
| Propuesta no confirmada | Conservar situación previa y no confirmación, sin rollback |
| Cambio relevante antes de aplicar | Impedir propuesta anterior sin sobrescribir o ampliar |
| Conservación parcial/fallida/indeterminada | Comunicar alcance y límites sin completitud o reversión presumidas |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, mantenimiento nuevo/equivalente de base/periodos o finalización y alcance/fundamento e histórico quedan interpretables. No cambia Centro de referencia, propiedad, asignación, disponibilidad o uso efectivo; hechos pasados conservan sus bases/referencias contextualizadas.

No confirmación conserva situación previa y trazabilidad sin aplicar propuesta. Impedimento conserva motivo permitido sin reparación automática. Límites informan lo conocido sin acreditar completitud, ausencia absoluta de efectos o rollback. Histórico funcional independiente de Auditoria y base actual.

## 7. Fuentes y representación UML

RF-REC-004/RN-REC-007 y DOM-003 §9.4 directas para BuqueBase, Buque único por base, multiplicidad histórica, aplicabilidad y límites de simultaneidad. RN-CEN-004/006 para funciones distintas pese a coincidencia física. RN-SEG-001/CU-000 §9.5 bis para autorización y Gestor canónico. RN-AUD-001/002/003 para histórico/trazabilidad; RF-CFG-005/RN-CFG-009 contextual para Tipo cuando corresponda. CU-011 §12.3 delimita contexto frente a mantenimiento; CU-012 y CU-049/050/051 fronteras. No PRC específico confirmado o inventado; CU concreta procedimiento ordinario. Estados de fuentes conservados.

Actor **Gestor**, Use Case **Mantener la base física de un Buque**, Association sin nombre. Sin Actores secundarios, include, extend o generalización confirmados; códigos fuera de nombres/Documentation.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado mantener la base física de un Buque mediante una propuesta temporal admisible, confirmada y revalidada, conservando aplicabilidad e histórico sin alterar Centro de referencia, asignaciones o utilizaciones anteriores.

**Documentation exacta de la Association Gestor → Mantener la base física de un Buque:**

> Gestor solicita y precisa el mantenimiento de base física de un Buque, confirma o no confirma la propuesta temporal concreta y recibe el alcance conservado o sus límites bajo autorización específica, sin propiedad o disponibilidad universales inferidas.

DA-058 justificado por temporalidad, efectos conjuntos, equivalencia/confirmación, revalidación y conservación. Dos particiones Gestor/Sistema; no confirmación voluntaria diferenciada de impedimento o fallo.

DS evaluado según DS-000 §§5/6.1: propuesta, comprobación contextual, confirmación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida ahora. Un periodo de aplicabilidad no representa espera de interacción; simultaneidad de bases no es Fork/Join de ejecución. No inventar geocodificador, proveedor o servicio de agenda para lifelines. Ausencia de sistema externo no excluye DS; reevaluar si mensajes entre responsabilidades aportan claridad. Sin identificador reservado; UCD diferido a futura vista útil.

Fuente CU en CU-08-recursos-logistica, DA en 03-planificacion-y-recursos y guías por tipo; rutas completas en guías/inventario §26.153. Carpetas existentes sin renumeración o cambios de paquetes/modelos Visual Paradigm.

## 8. Aceptación y estado

**Primera consolidación 2026-10-15:** CU-059, DA-058 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); no confirmación voluntaria separada de fallos evaluada en criterio 25. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Resto de gestión de Buque, Centro, recursos y ajustes de otros diagramas mantiene fronteras/pendientes independientes.

Contraste material cerrado 2026-10-15 con imagen DA-058 — Mantener la base física de un Buque.jpg de la entrega inicial y fav(3).xmi corregido: 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes, incluida decisión del paso 16. Gestor contiene 1/2/5/15/16; Sistema restantes. Revalida 17/18 antes de aplicación 19. Merge 22 recibe 13/21; Merge 28 cinco impedimentos de 4/7/9/11/18. No confirmación 16 conduce a 26/27. Cuatro comunicaciones 24/25/27/30 llegan a Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Imagen previa conserva revisión visual, nuevo XMI confirma texto y estructura sin afirmar recepción de imagen nueva. Sin correcciones pendientes en Visual Paradigm para este DA.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

RF-REC-004/RN-REC-007 y DOM-003 §9.4 fundamentan BuqueBase con aplicabilidad por periodo e histórico reconstruibles. RN-CEN-004/006 mantiene funciones distintas pese a coincidencia física. CU concreta solicitud, propuesta, confirmación/revalidación y controles ordinarios; fuentes no detallan ese procedimiento ni Actor expreso. Gestor canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001 sobre Buque, actuación y alcance real, incluidas Empresas/referencias de ubicación pertinentes. Sin PRC, segundo aprobador o Administrador obligatorio inventados. Buque, base, Centro y titular declarado sujetos, no nuevos Actores o permiso universal.

Una propuesta conjunta acotada para un Buque existente: establecer, cambiar o finalizar aplicabilidad de base, sin CRUD universal, alta masiva, borrado físico o creación de sujetos/lugares ficticios. Ausencia conocida de base distinta de datos desconocidos; no base activa universal obligatoria. Finalización conserva antecedente sin sustituta automática; cambio no registra movimiento efectivo. Una base pertenece a un Buque y este puede disponer de cero/múltiples bases históricas. Base puede ser puerto, marina, instalación, almacén, ubicación terrestre, Centro si coincide físicamente u otro lugar adecuado; no puerto universal o propiedad jurídica inferida. Centro de referencia opcional e independiente, no cambiado por mantenimiento físico.

Contexto y correspondencia de identidad/significado de Buque, base/localización, periodos, condiciones y referencias de usos afectados sustentados, sin inferir por nombre, dirección o Centro coincidente. Ambigüedad/contradicción esencial impide sin fusión, reasignación o reparación. Localización suficiente según necesidad sin coordenadas, geocodificación, formato técnico o clase nueva impuestos. Base actual no demuestra lugar efectivo o Buque utilizado en hechos anteriores.

Temporalidad funcional suficiente para reconstruir qué base correspondía en cada periodo, con Fecha/Tipo cuando proceda y naturaleza/precisión/fundamento conocidos. Sin extremos, duración, instante exacto o zona horaria universales inventados. Periodo abierto sustentado distinto de fin desconocido. Propuesta futura, aplicabilidad en periodo considerado y hecho histórico diferenciados; registrar previsión no demuestra efecto ya realizado ni impone ejecución automática o espera de interacción. Efectos sobre bases/periodos y referencias valorados como conjunto sin cerrar todos los antecedentes o reemplazar pasado.

DOM-003 §9.4 condiciona simultaneidad de bases a reglas funcionales: cardinalidad histórica múltiple no autoriza concurrencia temporal por sí sola ni impone exclusividad universal. Evaluar solapamientos cuando sean pertinentes con las reglas existentes; falta de sustento esencial impide afirmación sin inventar permiso/prohibición, recortar intervalos o reparar contradicciones. Concurrencia temporal no es Fork/Join de ejecución. Este límite de información es un recorrido de impedimento explícito, no una regla provisional presentada como definitiva.

Clasificación de base por Tipo sólo cuando corresponda, independiente de naturaleza de Fecha. RF-CFG-005/RN-CFG-009 para descripción general, rama/anclaje, agrupadores, hojas y otros nodos admitidos. Extensiones compatibles por catálogo/reglas sin código por opción; etiquetas entre ramas conservan identidad contextual, sin lista cerrada, profundidad universal o capacidad nueva por etiqueta. Disponibilidad no acredita admisibilidad universal. No clase de Tipo paralela, catálogo de puertos obligatorio o clasificación de base impuesta donde fuente no la exige. Direccion/Enlace pertinentes sólo por necesidad/reglas/alcance; sin crear contacto o localización obligatorios para toda base.

Admisibilidad de conjunto por propuesta, temporalidad, condiciones y efectos; componente/regla esencial incompatible/desconocido impide sin aplicar sólo partes aceptables. Equivalencia completa exige mismo Buque, base y ubicación funcional, periodos, condiciones y alcance realmente conservados, no etiqueta o lugar coincidente. Antecedente finalizado/retirado/indeterminado no se reactiva o modifica para aparentar equivalencia. Reiteración conserva trazabilidad sin duplicación o cambio ficticio. Reparación de periodos y reasignación de Buque mantienen fronteras ajenas.

Propuesta nueva admisible presentada con diferencias, periodos afectados, alcance e implicaciones históricas; Gestor confirma o no confirma esa propuesta concreta. No confirmación voluntaria previa separada de impedimento/fallo y de cancelación de cambios aplicados, sin rollback o segundo aprobador. Revalidar propuesta confirmada, Buque, base, periodos afectados, reglas/Tipo, antecedentes, autorización y alcance antes de aplicar. Cambio relevante, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Propuesta modificada necesitaría nueva valoración/confirmación, sin bucle, espera, bloqueo, transacción o reintentos técnicos impuestos.

Propuesta, confirmación, aplicación y conservación diferenciadas. Conservar base/periodos o finalización, significado, condiciones, fundamento/alcance e histórico o trazabilidad exigibles. Parcialidad/fallo/indeterminación esenciales no acredita completitud, ausencia absoluta de efectos o reversión. Informar límite no sustituye obligación esencial; conservar lo válido e identificar otras actuaciones sin ejecutarlas. Incidencia de comunicación no borra mantenimiento válido. Histórico funcional independiente de Auditoria y base actual, mediante referencias/valores suficientes sin copia o versionado íntegros universales.

Cambio posterior no reescribe Actas, prácticas, lugares efectivos, Buques usados, asignaciones, Desplazamientos o Resultados anteriores. Base no acredita disponibilidad/adecuación para actividad, asignación o utilización efectiva. CU-011 §12.3 usa RF-REC-004 como contexto y excluye mantenimiento completo de BuqueBase; CU-012 conserva desplazamiento. CU-049/050/051 mantiene funciones de Centro. Compartir contexto no crea include/extend. Fuera identidad Buque, Centro de referencia, propiedad, crear lugares/contactos, uso de recursos, actividades/comunicaciones, administración de Tipo, permisos/políticas ausentes y persistencia. Cierres previos preservados.

DA-058 y guía conservan 31 pasos y 38 conexiones al existir extremos con nombre completo y referencia auxiliar; Documentation junto a cada elemento, códigos fuera de textos UML. Ocho decisiones, dos Merge y cuatro comunicaciones terminales. No confirmación voluntaria distinta de fallo/impedimento: criterio DA 25 conforme. Sin concurrencia de ejecución, interrupciones o notas UML: criterios 17/26/36 no aplicables. Omisión de Documentation del paso 16 corregida en fav(3).xmi; texto canónico y comportamiento no alterados para acomodar herramienta. Contraste completo cerrado; imagen previa conserva revisión visual sin afirmar imagen nueva.

DS reevaluado según DS-000 §§5/6.1: propuesta, comprobación contextual, confirmación/revalidación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. Periodo no representa espera y simultaneidad de bases no implica interacción concurrente. No inventar geocodificador, proveedor o agenda para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante mensajes relevantes. Sin nuevo identificador. Guía CU revisada documentalmente: Gestor, Use Case, Association y Documentation coincidentes; materialización futura en vista temática útil pendiente, sin acreditarla.

Rutas verificadas: CU-08-recursos-logistica, DA 03-planificacion-y-recursos y guías por tipo. Índices/panel coordinados: 58 DA en diez grupos, cuatro en planificación/recursos. Sin carpetas nuevas, renumeración o cambios de paquetes/modelos UML. Terminología vigente elemento asociado/proceso asociado preservada. Otros ajustes textuales mantienen su seguimiento independiente; cierre material de este DA no acredita otros diagramas. Fuentes RF/DOM/NOM conservan sus estados. Sin agrupamientos, clases, datos o implementación y ningún pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-15 con imagen DA-058 — Mantener la base física de un Buque.jpg de la entrega inicial y fav(3).xmi corregido: 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes, incluida decisión del paso 16. Gestor contiene 1/2/5/15/16; Sistema restantes. Revalida 17/18 antes de aplicación 19. Merge 22 recibe 13/21; Merge 28 cinco impedimentos de 4/7/9/11/18. No confirmación 16 conduce a 26/27. Cuatro comunicaciones 24/25/27/30 llegan a Fin 31. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Imagen previa conserva revisión visual, nuevo XMI confirma texto y estructura sin afirmar recepción de imagen nueva. Sin correcciones pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; omisión y corrección material permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar base física aplicable por periodo y evolución histórica de un Buque. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 atribuye mantenimiento ordinario a Gestor con autorización sobre Buque y alcance. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin otros participantes externos confirmados; Buque, base, Centro y titular son sujetos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Contexto temporal, admisibilidad y conservación son responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue Actor, identidad de acceso y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 distingue BuqueBase de Centro, asignación CU-011 y Desplazamiento CU-012. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una propuesta conjunta acotada; modalidades de establecimiento/cambio/finalización sin CU por campo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Excluye CRUD universal, identidad Buque, Centro de referencia, propiedad y actividad efectiva. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Buque existente, base/localización y alcance temporal delimitados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud de mantenimiento de base física de Buque por Gestor. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencia inicial; autorización, suficiencia temporal y reglas se comprueban durante flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena propuesta/contexto, correspondencia/admisibilidad, equivalencia, confirmación, revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 distingue ausencia conocida, periodo abierto, finalización y equivalente completo. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | Ambigüedad, reglas/solapamientos esenciales desconocidos y cambio previo distintos de conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia nuevo/equivalente conservado, límites, no confirmación e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Cuatro resultados derivan de admisibilidad, confirmación y conservación efectiva. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | RF-REC-004, RN-REC-007, RN-CEN-004/006, SEG/AUD y CFG desde sus fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-REC-004 directo para base temporal; RF-CFG-005 contextual cuando Tipo corresponda. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Procedimiento concretado por CU sin PRC/aprobador específico inventados. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | BuqueBase, Centro, lugar, Fecha y actividad conservan significados distintos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico independiente de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica base/alcance, no confirmación o motivo sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.152–26.155 registra selección, inicio, omisión y corrección material. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación sin duplicar catálogos completos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Pertenencia de base a Buque distinta de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Uso de base como contexto no genera include con asignación o Desplazamiento. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association justificada por solicitud/propuesta, confirmación y recepción de resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin geocodificador, agenda técnica, columnas, transacción o rollback impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o soluciones históricas automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales sin reconstruir documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-058 justificado por periodos/efectos, confirmación, revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explicita recorrido; sin colaboración temporal adicional suficientemente definida. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Base, periodo, ubicación o titular no se convierte automáticamente en Actor/clase independiente. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Use Case y Association se crean/reutilizan en futuras vistas sin duplicación. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincide; modelo DA conforme. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado; futura materialización diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | BuqueBase/Fecha/Tipo y elemento asociado canónicos; textos UML sin códigos internos. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Regla esencial insuficiente impide propuesta; sin pendiente esencial del objetivo delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Buque/base, periodos y referencias anteriores preservan identidad e histórico. |
