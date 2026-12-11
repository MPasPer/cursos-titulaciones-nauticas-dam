# CU-054 — Provisionar el catálogo base de Tipo en una instalación

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-054 — Provisionar el catálogo base de Tipo en una instalación |
| **Identificador** | CU-054 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-13 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Permite al Administrador del Sistema autorizado dotar a una instalación del catálogo base inicial de Tipo desde una definición reproducible, comprobando necesidad inicial, identidad y compatibilidad con contenido existente, sin duplicar estándares, destruir extensiones válidas o reinterpretar referencias históricas. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-022 · CU-023 · CU-052 · CU-053 · CU-054 · DA-053 |
| **Dependencias** | RF-CFG-005/006/007 · RN-CFG-001/002/009/010/011/012/013/014 · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§12.5.2–12.5.7 |
| **Palabras clave** | Tipo, catálogo base, provisión inicial, identidad funcional, ramas, duplicidad contextual, extensiones, elemento asociado, histórico |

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

Dotar a una instalación identificada del catálogo base inicial de Tipo requerido por sus elementos asociados activos desde una definición vigente reproducible, conservando identidad, estructura, significado y reglas pertinentes.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-09-tipos-configuracion |
| Actor principal | Administrador del Sistema bajo autorización específica para provisión inicial y alcance real |
| Actores secundarios | Ninguno confirmado |
| Resultados | Catálogo inicial provisionado o equivalente y alcance conservados; límites de conservación; propuesta no confirmada; provisión impedida |

Selección en inventario §26.130 e inicio §26.131. RF-CFG-007 reconoce provisión y RN-CFG-011 exige catálogo inicial reproducible derivado de elementos asociados vigentes. CU-000 §9.5 bis respalda atribución expresa al Administrador por alcance de inicialización administrativa; sin Gestor administrador por defecto. El CU concreta solicitud manual, comparación, propuesta, confirmación y revalidación: las fuentes no contienen ya todo ese procedimiento. No PRC, aprobador externo o mecanismo técnico inventados.

## 2. Alcance y fronteras

**Actuación y contexto:** una propuesta coherente de provisión del conjunto base inicial requerido por los elementos asociados activos de una instalación identificada. Contexto administrativo verificable que permite realizar la actuación; no instalar el propio Sistema, crear el primer Usuario o bootstrap de permisos. No basta la identidad administrativa: comprobar autorización para alcance real y efectos pertinentes. Instalación es contexto funcional, sin nueva clase, Actor, servidor o proceso de despliegue impuesto.

**Definición suficiente:** identificar referencia y contenido reproducible vigente derivados de necesidades actuales. Clasificaciones generales y descripciones, anclajes de rama, identidades estándar, nombre y significado, padre, orden cuando proceda, origen/protección, agrupadores, hojas y otros nodos seleccionables expresamente admitidos, elementos asociados/campos, restricciones y política de extensión pertinentes. Conjunto inicial y dependencias coherentes; no declarar provisión completa por crear un subconjunto que omite componentes esenciales. No copiar automáticamente taxonomía histórica, inventar política o contrato, ni completar ahora el catálogo documental P2. Esa definición sigue como tarea independiente: el CU exige suficiencia para el conjunto solicitado, sin inventarla para permitir el recorrido. Seleccionar definición no implica escoger archivo, formato, importación o herramienta.

**Necesidad inicial y estado existente:** recuperar qué contenido existe realmente y el fundamento que permite reconocer esta actuación como provisión inicial o repetición de esa misma provisión. Ausencia conocida de base no es información desconocida. Instalación identificada no demuestra árbol vacío ni ausencia de hechos. Si no está establecido el conjunto inicial, admitir propuesta sólo con definición y estado interpretables que permitan obtenerlo sin reemplazar destructivamente contenido existente.

Un contenido parcial conocido de la misma provisión puede completarse únicamente si conserva identidades y significado, cumple políticas/contratos y permite determinar qué falta del conjunto inicial. Las diferencias propuestas incorporan lo necesario aún ausente; no corrigen silenciosamente nodos previos incompatibles. Comparar el estado real, sin acreditar continuidad o completitud por declaración previa de éxito. No borrar lo ya existente para empezar de cero, fusionar por etiqueta o convertir cualquier catálogo antiguo en una provisión incompleta.

Si el conjunto inicial ya está completo y corresponde a esa misma definición y contexto, reconocer equivalencia sin recrear estándares o cambio ficticio. Si la necesidad exige alterar un catálogo ya establecido a otra definición, pertenece a actualización posterior CU-053 y se impide su ejecución como provisión; identificar frontera sin iniciar ese CU automáticamente. Una sustitución solicitada bajo nombre de provisión no queda admitida por renombrarla como complemento. Fundamento indeterminado de necesidad inicial, contradicción o estado desconocido esencial impide actuación afirmativa.

**Identidad y duplicidad contextual:** Tipo único y autorreferenciado, sin Grupo/Subgrupo activos. DOM-003 §12.5.3 adopta codigo como identidad funcional estable distinta de clave técnica, profundidad, orden y ruta. Comparar nodo concreto, rama y significado; no parsing de codigo o formato definitivo, correspondencia por texto o reparación automática. Identidades ambiguas, referencias estándar duplicadas o significado contradictorio impiden propuesta coherente. La provisión no autoriza recodificar o reutilizar identidades para otro significado.

El texto visible no exige unicidad global. «Pendiente» puede ser hoja distinta de Estados de Inscripción, Estados de pago y Estados de Factura, con identidad, significado y elementos asociados propios. En cada uno de esos ámbitos no habrá dos opciones que dupliquen la misma opción. Coincidencia entre ramas no es duplicación global ni motivo de fusión. Grupo en ejemplos expresa rama, sin clase Grupo. Descripciones explicativas suficientes aunque compartan palabras; ejemplos no declaran creadas esas ramas o cerrado catálogo de Estados. No fijar restricción física por nombre/padre: ámbito funcional según rama y elemento asociado, sin índice técnico anticipado.

**Admisibilidad conjunta:** RF-CFG-005/006 y RN-CFG-009/010/013/014 distingue política de rama, origen, protección, editabilidad, disponibilidad y validez contextual. Extensibilidad no habilita cualquier operación; nodo disponible no es válido para todo elemento asociado. Agrupadores diferenciados de hojas; otros nodos seleccionables sólo cuando contrato lo admita, sin profundidad universal. Valorar dependencias dentro y fuera del alcance cuando sean esenciales, referencias actuales/históricas, extensiones legítimas y particularizaciones pertinentes. Componente o dependencia esencial incompatible o desconocido impide aplicar propuesta; no provisionar sólo partes aceptables por defecto. Describir límites no acredita admisibilidad del conjunto.

Preservar extensiones válidas de instalación/Empresa y contenido compatible ya existente, sin sobrescribir por omisión en definición estándar. No cambiar asignaciones o contenido de Configuracion como consecuencia de provisionar. Añadir catálogo no concede permisos, disponibilidad de todas las funcionalidades o validez de cualquier selección. Tampoco acredita preparación integral de la instalación para operar: otras condiciones de cada funcionalidad conservan su responsabilidad.

**Adaptación:** descripción general de cada clasificación/rama/elemento asociado diferenciada de agrupadores y opciones seleccionables. Hojas compatibles futuras incorporables mediante catálogo/reglas declaradas a selecciones sin modificar código por cada opción; opciones iniciales no enumeración cerrada. Nueva etiqueta no implementa otra regla, permiso o capacidad. Añadir descendientes a hoja utilizada exige valorar futuras selecciones sin reinterpretar referencias anteriores. No hacer seleccionable todo nodo nuevo ni destruir extensiones válidas al completar base inicial.

**Equivalencia:** verificar conjunto inicial completo por definición y contexto aplicables, identidades, significado, estructura y propiedades pertinentes. Etiqueta igual, misma cantidad de nodos, coincidencia parcial o resultado previo declarado no basta. Equivalencia conserva trazabilidad de solicitud y resultado verificado sin recreación. Complemento admisible incorpora diferencias aún necesarias sin duplicar referencias existentes; los límites de conservación posterior no se presentan como conjunto inicial completo. No identificador técnico de ejecución, historial completo de versiones o algoritmo de reanudación universal impuestos.

**Confirmación y revalidación:** ante incorporación admisible, presentar definición/referencia, propuesta concreta, contenido previo que se conserva, diferencias pendientes, efectos y alcance de elementos asociados/extensiones pertinente. Administrador confirma o no confirma esa propuesta. Confirmar no aplica todavía ni elude políticas y autorización. No confirmación conserva respuesta sin ejecutar, distinta de fallo o reversión. Antes de aplicar, revalidar instalación, necesidad inicial, definición, estado, identidades, políticas/contratos, dependencias, referencias/extensiones pertinentes y autorización. Cambio relevante o indeterminación esencial impide aplicar lo confirmado; no convertirlo en actualización, ampliar alcance o sobrescribir cambios intervenidos silenciosamente. Sin espera indefinida, transacción, bloqueo o atomicidad física impuestos.

**Conservación:** incorporar únicamente contenido inicial todavía necesario, permitido y confirmado. Conservar catálogo resultante, identidad, definición/fundamento y alcance, contenido compatible y extensiones legítimas, más referencias/valores históricos cuando existan y sean exigibles. RN-CFG-002/012/013/014 y RN-AUD-001/002/003 conserva interpretación funcional independiente de Auditoria y catálogo actual. No inventar hechos pasados para instalación sin ellos ni destruir los existentes. Conservar referencia/valor suficiente sin copia íntegra o versionado completo obligatorios. Fechas pertinentes con naturaleza/precisión conocidas sin timestamp universal.

Definición, propuesta, confirmación, aplicación y conservación diferenciadas. Comprobar completitud del conjunto inicial realmente conservado, su identidad y protección exigibles. Parcialidad, fallo o indeterminación esenciales no acredita provisión completa; comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. Conservar información válida conocida e identificar necesidad de otra actuación sin ejecutarla. No borrar, recalcular o reetiquetar hechos anteriores.

**Fronteras:** actualización posterior CU-053, nodo individual CU-022, particularización CU-052 y asignación CU-023 mantienen sus objetivos; compartir contexto no impone include/extend. Fuera instalación técnica/despliegue, identidad inicial/Empresa/Configuracion, políticas ausentes, catálogo documental completo P2, permisos o capacidades nuevos y hechos académicos/económicos. RF-CFG-007 y DOM-003 §12.5.5 difiere seeds, migraciones, importación, sincronización, almacenamiento y algoritmos a diseño/implementación. No iniciar ahora clases, datos o implementación técnica.

## 3. Disparador y precondiciones

Administrador del Sistema solicita dotar a una instalación del catálogo base inicial requerido mediante una definición reproducible sustentada.

Contexto administrativo verificable y referencias a instalación/definición permiten iniciar identificación. Autorización, suficiencia, necesidad inicial, contenido previo, identidad y admisibilidad se comprueban durante flujo; no se presuponen base vacía, ausencia de histórico o un catálogo ya definido sólo por identidad administrativa. Solicitud posterior de actualización o estado esencial desconocido no se trata como provisión afirmativa.

## 4. Flujo principal

1. Administrador solicita provisión inicial; Sistema identifica instalación, definición y alcance y comprueba autorización.
2. Sistema recupera definición, estado y contexto de elementos asociados pertinentes y comprueba suficiencia esencial.
3. Administrador precisa conjunto inicial requerido y fundamento; Sistema valora necesidad inicial y contenido existente. Determina si corresponde a provisión nueva, complemento compatible de la misma o reiteración equivalente; actualización posterior o indeterminación impide este recorrido.
4. Sistema compara identidades y diferencias y comprueba coherencia y ausencia de duplicidad contextual; valora conjuntamente políticas, dependencias, elementos asociados, protección, extensiones e histórico pertinente y comprueba admisibilidad.
5. Sistema distingue conjunto inicial completo equivalente; conserva trazabilidad sin recreación cuando corresponda.
6. Ante diferencias iniciales admisibles, Sistema presenta propuesta/efectos; Administrador confirma o no confirma.
7. Si confirma, Sistema revalida necesidad inicial, referencia y condiciones antes de aplicar; pérdida de sustento impide esa aplicación.
8. Sistema provisiona contenido inicial aún necesario y conserva catálogo/fundamento, contenido compatible, extensiones e histórico exigible. Reúne resultado nuevo/equivalente, comprueba conservación completa y comunica alcance o límites; no confirmación e impedimento tienen comunicaciones propias.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Autorización ausente o indeterminada | Impedir aplicación; no permiso universal |
| Definición o estado esencial insuficientes | No inventar catálogo, política o vacío inicial |
| Ausencia inicial conocida y conjunto sustentado | Proponer provisión coherente preservando contenido compatible pertinente |
| Contenido parcial conocido de la misma provisión | Valorar complemento sustentado sin sustituir nodos previos incompatibles |
| Catálogo inicial completo equivalente | Conservar trazabilidad sin recrear estándares |
| Catálogo establecido que requiere otra definición | Impedir como provisión; identificar actualización posterior sin ejecutarla |
| Etiqueta igual en ramas distintas | Mantener nodos distintos según identidad/significado/contexto |
| Duplicación de la misma opción dentro de su ámbito o identidad ambigua | Impedir propuesta incoherente sin fusionar/recodificar automáticamente |
| Extensión válida fuera de definición estándar | Preservarla; omisión no autoriza borrado |
| Componente esencial incompatible o desconocido | No aplicar sólo la parte aceptable por defecto |
| No confirmación | Conservar respuesta sin ejecutar; no reversión |
| Necesidad, definición, estado o condiciones cambian tras confirmar | Impedir esa aplicación sin convertirla silenciosamente en actualización |
| Conservación parcial, fallida o indeterminada | Informar alcance conocido y límites sin provisión completa o rollback presumidos |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, catálogo inicial provisionado o equivalente, identidades, definición/fundamento, alcance, contenido compatible, extensiones y referencias históricas pertinentes quedan interpretables. Repetir no recrea estándares; etiquetas iguales entre ramas no se fusionan. No se acredita preparación integral de instalación, autorización universal o ejecución de otros objetivos.

No confirmación conserva respuesta sin ejecutar propuesta. Impedimento conserva motivo permitido sin aplicar lo solicitado ni reparar contexto automáticamente. Límite informa lo conocido sin acreditar completitud, ausencia absoluta de efectos o reversión. Conservar históricos cuando existan, sin inventarlos y sin depender exclusivamente de Auditoria o catálogo actual.

## 7. Fuentes y representación UML

RF-CFG-007 y RN-CFG-011 respalda provisión inicial reproducible. RF-CFG-005/006 y RN-CFG-009/010 delimita política/elemento asociado; RN-CFG-002/012/013/014 conservación y protección cuando exista contenido previo; RN-SEG-001 autorización; RN-AUD-001/002/003 histórico/trazabilidad. DOM-003 §§12.5.2–12.5.7 para extensibilidad, identidad, metadatos, catálogo y fronteras. CU-000 §9.5 bis para Actor; CU-022/023/052/053 como fronteras. Precisión del usuario sobre etiquetas repetidas conservada. Estados de fuentes responsables se mantienen.

Actor principal **Administrador del Sistema**, Use Case **Provisionar el catálogo base de Tipo en una instalación** y Association sin nombre. Referencia documental fuera de nombre y Documentation. Sin Actores secundarios, include, extend o generalización confirmados. Tipo, catálogo, definición, instalación, Empresa, Configuracion y elemento asociado son sujetos/contexto, no Actores.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado dotar a una instalación del catálogo base inicial de Tipo desde una definición reproducible, comprobando necesidad inicial, identidad y compatibilidad con contenido existente, sin duplicar estándares, destruir extensiones válidas o reinterpretar referencias históricas.

**Documentation exacta de la Association Administrador del Sistema → Provisionar el catálogo base de Tipo en una instalación:**

> Administrador del Sistema solicita y precisa la provisión inicial del catálogo base de Tipo, confirma o no confirma la propuesta concreta bajo autorización específica y recibe el resultado conservado o sus límites, sin convertir la actuación en actualización posterior o despliegue técnico.

DA-053 distingue necesidad inicial de actualización posterior, identidad/contexto, admisibilidad conjunta, equivalencia, confirmación, revalidación y conservación. Dos particiones Administrador del Sistema/Sistema. Sin bucle por cada nodo ni algoritmo técnico.

DS evaluado según DS-000 §§5/6.1: solicitud, presentación, confirmación y resultado con valoración funcional del conjunto y conservación ordenadas en DA. No colaboración temporal adicional suficientemente definida que justifique otro diagrama ahora; no inventar servicio de instalación, importador o lifeline técnica. Ausencia de sistema externo no excluye DS; reevaluar al concretar mensajes entre responsabilidades o continuidad parcial con valor temporal adicional. Sin nuevo identificador reservado. UCD diferido a futura vista temática útil.

Fuente CU en CU-09-tipos-configuracion, DA en 04-tipos-y-configuracion y guías por tipo; rutas completas en preparación de guías e inventario §26.131. No nueva carpeta o reorganización del modelo UML.

## 8. Aceptación y estado

**Primera consolidación 2026-10-14:** CU-054, DA-053 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Catálogo documental completo y restantes objetivos de configuración mantienen pendientes independientes.

Contraste material cerrado 2026-10-14 con imagen DA-053 — Provisionar el catálogo base de Tipo en una instalación.jpg y fav(10).xmi: 33 nodos, dos particiones, 41 Control Flows, nueve decisiones, dos Merge y dieciocho guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Administrador contiene 1/2/7/17/18; confirmación/decisión realmente asignadas a su partición. Sistema presenta 16, revalida 19/20 y provisiona 21. Necesidad inicial en 8/9, identidad en 10/11 y admisibilidad conjunta en 12/13. Merge 24 recibe 15/23; Merge 30 impedimentos de 4/6/9/11/13/20. No confirmación sigue 28/29; cuatro comunicaciones 26/27/29/32 llegan al Fin 33. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin correcciones pendientes en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces y rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental diferenciada de materialización futura de CU.

RF-CFG-007 y RN-CFG-011 respalda provisión inicial reproducible requerida por elementos asociados activos. Se concreta procedimiento administrativo de solicitud, comparación, propuesta, confirmación y revalidación, sin atribuir esos pasos completos al RF. Catálogo documental P2 sigue pendiente: el recorrido exige definición suficiente para conjunto inicial y dependencias, no la inventa ni declara completo el catálogo documental general. No copia automática de taxonomías históricas. Provisión funcional no inicia despliegue, bootstrap de Usuario/permisos, seeds, migraciones, importación o algoritmo; DOM-003 §12.5.5 difiere mecanismos técnicos.

Administrador del Sistema canónico bajo autorización específica RN-SEG-001 para alcance real, con responsabilidad expresa conforme a CU-000 §9.5 bis. Instalación, catálogo, definición, Tipo, Empresa, Configuracion y elementos asociados son contexto/sujetos; sin nuevo Actor, PRC o aprobador externo. Contexto administrativo verificable permite iniciar comprobaciones sin presumir permiso o árbol vacío. CU-022 administra nodo, CU-023 asignación, CU-052 particularización y CU-053 actualización posterior. No include/extend por contexto ni ejecución automática de esos objetivos.

Necesidad inicial se valora separadamente de identidad y admisibilidad. Ausencia conocida no es estado desconocido; instalación identificada no demuestra falta de contenido o histórico. Provisión nueva requiere conjunto inicial sustentado. Contenido parcial de esa misma provisión admite complemento únicamente con identidad, significado, compatibilidad y alcance faltante interpretables; no reemplazar nodos incompatibles, borrar para empezar de cero o afirmar continuidad por éxito anterior declarado. Catálogo inicial completo equivalente conserva trazabilidad sin recreación. Alterar catálogo establecido a otra definición pertenece a actualización CU-053, no se ejecuta renombrándolo como provisión. Fundamento incierto, contradicción o indeterminación esencial impide esta actuación.

Tipo único jerárquico autorreferenciado sin Grupo/Subgrupo activos. DOM-003 §12.5.3 diferencia codigo funcional de clave técnica, profundidad, orden y ruta; no parsing o formato definitivo impuestos. Comparación por identidad y significado, sin correspondencia automática por etiquetas. Identidades ambiguas, referencia estándar duplicada o significado contradictorio impide propuesta coherente, sin recodificar, fusionar o reparar automáticamente. Precisión del usuario: «Pendiente» puede ser hoja distinta en Estados de Inscripción, Estados de pago y Estados de Factura. Cada nodo tiene identidad/contexto/elemento asociado propios; etiqueta entre ramas no es duplicación global. Dentro de cada ámbito no habrá dos opciones que dupliquen la misma opción. Ejemplos no declaran catálogo creado ni unicidad física por nombre/padre. NOM-002 exige reutilizar el mismo concepto UML, no fusionar conceptos distintos por su etiqueta.

RF-CFG-005/006, RN-CFG-009/010/013/014 y DOM-003 §§12.5.2–12.5.7 conserva políticas, protección, origen, editabilidad, disponibilidad y validez contextual diferenciados. Agrupadores y hojas, otros nodos seleccionables sólo cuando contrato lo admita y sin profundidad universal. Clasificaciones/ramas/elementos asociados con descripción general distinta de agrupadores/opciones. Propuesta conjunta considera dependencias esenciales dentro/fuera del alcance, extensiones y referencias pertinentes. Componente esencial incompatible o desconocido impide aplicación del conjunto, sin ejecutar partes aceptables por defecto. Conservar contenido compatible y extensiones legítimas sin sobrescribir por omisión; provisión no edita Configuracion o asignaciones.

Opciones iniciales abiertas a hojas compatibles futuras por catálogo/reglas declaradas sin código por opción; etiqueta nueva no implementa regla, permiso o capacidad. Añadir descendientes a hoja utilizada exige valorar selección futura conservando pasado. Disponibilidad no concede selección universal, autorización o preparación integral de instalación. Comprobar conjunto inicial completo por definición/contexto, identidad, significado, estructura y propiedades pertinentes; etiqueta, cantidad, coincidencia parcial o declaración anterior no acredita equivalencia. Repetición conserva trazabilidad sin recrear estándares.

Presentar propuesta concreta, contenido previo a conservar, diferencias iniciales, efectos y alcance. Administrador confirma o no confirma; confirmar no aplica todavía, no confirmación conserva respuesta sin ejecutar y se diferencia de fallo/reversión. Revalidar instalación/necesidad inicial, definición, estado, identidad, políticas/contratos, dependencias, referencias/extensiones y autorización antes de aplicar. Cambio relevante o indeterminación impide esa aplicación, sin ampliarla, sobrescribir o convertirla silenciosamente en actualización. No bucle por nodo, bloqueo, transacción o atomicidad física impuestos.

RN-CFG-002/012/013/014 y RN-AUD-001/002/003 contextualiza conservación/protección cuando existe contenido previo. Preservar extensiones y referencias históricas exigibles independientemente de Auditoria y catálogo actual; no inventar hechos históricos en instalación sin ellos ni destruir los existentes. Valores/referencias suficientes sin copia/versionado íntegros obligatorios. Fechas con naturaleza y precisión pertinentes, sin timestamp universal. Definición, propuesta, confirmación, provisión y conservación diferenciadas. Parcialidad/fallo/indeterminación no acredita conjunto inicial completo; comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. Identificar otras actuaciones sin ejecutarlas; no borrar, recalcular o reetiquetar hechos anteriores.

DA-053 justificado por necesidad inicial, identidad/contexto, admisibilidad, equivalencia, confirmación/revalidación y conservación, con nueve decisiones, dos Merge y cuatro comunicaciones terminales. Guía de 33 pasos con Documentation exacta junto al elemento y 41 conexiones al existir extremos por referencia auxiliar/nombre completo; códigos fuera de nombres/descripciones UML. Criterio DA 25 conforme por no confirmación voluntaria distinta de fallo/impedimento, sin reversión. Sin Fork/Join, interrupción o notas UML que evaluar. Contraste visual y XMI cerrados sin ajustes.

DS reevaluado según DS-000 §§5/6.1: solicitud, presentación, confirmación y resultado con valoración funcional del conjunto y conservación ordenadas en DA. Sin colaboración temporal adicional suficientemente definida; no inventar instalador/importador o lifelines técnicas. Ausencia de sistema externo no excluye DS; reevaluar al concretar responsabilidades/mensajes o continuidad parcial con explicación temporal adicional. Sin nuevo identificador. Guía CU revisada documentalmente: Actor, Use Case, Association y Documentation conformes sin acreditar materialización futura.

Rutas verificadas: CU-09-tipos-configuracion, DA 04-tipos-y-configuracion y guías por tipo. Índices/panel coordinados: 53 DA en ocho grupos, cinco en tipos/configuración. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres anteriores conservados. Fuera catálogo documental completo P2, políticas ausentes, instalación técnica, creación de identidad/Empresa/Configuracion, actualización posterior, permisos/capacidades nuevos y hechos académicos/económicos. Sin nueva carpeta, renumeración, agrupamientos, clases, datos o implementación. No pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-053 — Provisionar el catálogo base de Tipo en una instalación.jpg y fav(10).xmi: 33 nodos, dos particiones, 41 Control Flows, nueve decisiones, dos Merge y dieciocho guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Administrador contiene 1/2/7/17/18; confirmación/decisión realmente asignadas a su partición. Sistema presenta 16, revalida 19/20 y provisiona 21. Necesidad inicial en 8/9, identidad en 10/11 y admisibilidad conjunta en 12/13. Merge 24 recibe 15/23; Merge 30 impedimentos de 4/6/9/11/13/20. No confirmación sigue 28/29; cuatro comunicaciones 26/27/29/32 llegan al Fin 33. Cada Action una entrada; Inicio ninguna y Fin sin salida. Imagen legible y XMI sin diferencias; sin correcciones pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de la unidad; registros materiales permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: dotar a instalación de catálogo inicial reproducible requerido por elementos asociados. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema externo canónico, responsabilidad administrativa expresa. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 identifica Administrador autorizado para provisión y alcance real. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | No otros participantes externos confirmados; catálogo/definición/instalación son contexto. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Comparación y conservación son responsabilidades de Sistema, no Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue identidad administrativa, autorización y sujetos del dominio. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa provisión de actualización CU-053, nodo CU-022 y perfiles CU-023/052. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Contenido inicial como conjunto coherente, sin CU por nodo o propiedad. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Excluye despliegue, actualización posterior, catálogo documental completo y bootstrap. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Instalación, definición, necesidad inicial y conjunto/dependencias delimitados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud administrativa de catálogo inicial sustentado. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencias iniciales; autorización, suficiencia y necesidad se verifican en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena contexto, necesidad inicial, identidades, admisibilidad, confirmación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla provisión nueva, complemento compatible y equivalencia completa. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 distingue actualización ajena, incompatibilidad, no confirmación y conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia conjunto inicial conservado, límites, no confirmación e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Resultados derivados de controles, confirmación y conservación real. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 identifica RN-CFG-002/009/010/011/012/013/014, RN-SEG-001 y RN-AUD-001/002/003. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CFG-007 sustenta provisión; RN-CFG-011 define catálogo reproducible y RF-CFG-005/006 delimita política/elemento asociado. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Sin PRC artificial o procedimiento completo atribuido literalmente al RF. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Tipo único autorreferenciado; codigo funcional no es etiqueta/ruta o clave técnica. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico independiente de Auditoria; conservar cuando exista, sin inventar hechos. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica alcance/motivo permitido sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.130–26.132 registra selección, inicio y contraste material. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación sin duplicar catálogos completos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relación padre y referencias del catálogo distintas de Association UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe relación include definida que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe relación extend definida que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Provisión antes de otras actuaciones no crea relaciones UML automáticas. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association justificada por solicitud, precisión, confirmación y resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, tabla, importación, algoritmo, bloqueo o despliegue impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes actuales; histórico sólo apoyo sin copiar taxonomía. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No traslado automático de actores, identificadores o diseños históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales y ejemplos contextualizados. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-053 justificado por necesidad inicial, contenido previo y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado según DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explica recorrido; sin colaboración temporal adicional definida ahora. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No cada nodo, elemento asociado o propiedad se transforma en UML separado. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Actor canónico con Documentation exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Use Case y Association se crean/reutilizan en futura vista sin duplicados. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincidente; DA material conforme. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación, sin modificación de CU ya consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado; futura materialización diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Tipo, rama, identidad y contexto canónicos; sin códigos auxiliares en textos UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Necesidad/contexto indeterminado impide; catálogo documental P2 independiente del recorrido. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, definición, fundamento, contenido compatible y referencias conservados para evolución. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
