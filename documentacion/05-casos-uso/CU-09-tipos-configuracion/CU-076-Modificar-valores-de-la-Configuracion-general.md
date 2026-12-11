# CU-076 — Modificar valores de la Configuracion general

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-076 — Modificar valores de la Configuracion general |
| **Identificador** | CU-076 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-19 |
| **Última revisión** | 2026-10-20 |
| **Descripción** | Permite al Administrador del Sistema autorizado conservar una propuesta coherente de valores funcionales permitidos en la Configuracion general existente, valorando efectos sobre Empresas que la utilizan directamente y perfiles específicos que heredan valores, con confirmación, revalidación y conservación histórica, sin cambiar asignaciones ni crear hechos o permisos por defecto. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · DOM-004 · CU-022 · CU-023 · CU-052 · CU-053 · CU-054 · CU-076 · DA-075 |
| **Dependencias** | RF-CFG-001/002/004/005/006/009 · RN-CFG-001/002/007/008/009/010/015 · RN-ORG-004 · RN-SEG-001/002 · RN-AUD-001/002/003 · DOM-003 §§7.10–7.12/12.1–12.3/12.5.2/12.5.7 · DOM-004 §§10.5–10.6/14/15 |
| **Palabras clave** | Configuracion general, valores por defecto, alcance compartido, fallback, origen, propuesta conjunta, histórico |

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y condiciones](#2-alcance-y-condiciones)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Contraste inicial de DA-075](#9-contraste-inicial-de-da-075)
  - [9.1. Cierre material tras completar conexiones](#91-cierre-material-tras-completar-conexiones)
- [10. Revisión formal y global y primera consolidación](#10-revisión-formal-y-global-y-primera-consolidación)
  - [10.1. Criterios CU](#101-criterios-cu)
  - [10.2. Criterios específicos](#102-criterios-específicos)
  - [10.3. Revisión global de gobierno](#103-revisión-global-de-gobierno)

---

## 1. Objetivo y selección

Conservar una propuesta coherente de valores funcionales permitidos en la Configuracion general existente de código 1, valorando su alcance directo y por fallback. Introducir, modificar o retirar valores son modalidades del mismo objetivo, no casos separados por propiedad.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-09-tipos-configuracion |
| Actor principal | Administrador del Sistema bajo autorización específica para contenido y alcance real |
| Actores secundarios | Ninguno confirmado |
| Resultados | Valores modificados o equivalentes y alcance conservados; conservación limitada; propuesta no confirmada; cambio impedido |

Selección y contraste de cobertura en inventario §26.261; inicio documental §26.262. DOM-003 §§7.10–7.12/12.1–12.3 explicita valores comunes y efectos de su modificación. RF-CFG-001/002/004/009 respalda resolución, variación permitida y preservación histórica; no contiene literalmente todo este procedimiento administrativo. El CU concreta propuesta, confirmación, revalidación y conservación dentro de esa responsabilidad. Actor atribuido expresamente por impacto sobre origen común de múltiples Empresas conforme a CU-000 §9.5 bis, sin facultad universal ni nuevo PRC obligatorio.

## 2. Alcance y condiciones

**General existente y contenido permitido.** Identificar inequívocamente general 1 y los usos de la propuesta. No crear, eliminar o cambiar identidad de Configuracion. Cada valor necesita significado, referencias y condiciones de variación documentados por su ámbito. La existencia de una propiedad no la hace editable. Una actuación propone un conjunto coherente; no exige modificar todos los ámbitos ni habilita un editor arbitrario de reglas. Referencia ausente o ambigua impide esta modificación, sin crear otra general.

**Ámbito directo y heredado.** Identificar Empresas que tienen asignada directamente la general y perfiles específicos que consultan valores ausentes, con usos y dependencias afectados. Una Empresa mantiene una sola Configuracion asignada; consultar general no crea otra asignación o entidad efectiva. Perfiles específicos conservan precedencia de sus valores expresos válidos. Un valor legítimo falso o cero no es ausencia. Definir expresamente un valor en un perfil puede evitar el efecto de ese componente general, sin aislar al perfil de otras dependencias de la propuesta. No afirmar efecto sobre todas las Empresas indiscriminadamente, ausencia de efecto por una sola particularización o exclusividad por iniciar la solicitud desde una Empresa. El alcance esencial desconocido impide presentar la propuesta como admisible. La autorización debe cubrir el alcance real, no sólo el contexto de entrada.

**Propuesta conjunta.** Valorar referencias y condiciones cruzadas del conjunto, incluso sus efectos sobre valores específicos ya definidos. Un componente esencial incompatible impide aplicar la propuesta; no ejecutar sólo partes aceptables por defecto, eliminar restricciones silenciosamente o copiar valores generales a todos los perfiles. No es necesario enumerar todos los valores imaginables: sólo actuar sobre contenidos respaldados por su definición responsable y contexto suficiente.

**Selección de Tipo cuando intervenga.** RF-CFG-005/006/009 y DOM-004 §§10.5–10.6 exigen anclaje y ámbito por relaciones padre–hijo, función contextual de agrupador/valor y reglas de rama/excepciones, modo y opciones admitidos. No deducir jerarquía o función por prefijo, longitud o nombre. Jerarquía pertinente acíclica, cero o un padre, sin autopadre y con raíces múltiples admitidas. Valores finales requieren nodo terminal con función de valor, pertenencia y disponibilidad; agrupador vacío no es valor final. Agrupaciones/mixto y selección del anclaje o nodos con descendientes sólo cuando el uso lo admite. Un cambio de entrada obliga a valorar restricciones, excepciones y valores propuestos fuera de la nueva rama. Falta esencial no permite ofrecer todo el catálogo o reparar contradicción mediante fallback supuesto. Cambiar referencia general no mueve, recodifica o retira nodos; CU-022 conserva esa responsabilidad. CU-052 particulariza selección en perfiles específicos, no esta general.

**Habilitación funcional cuando intervenga.** RF-CFG-004/RN-CFG-008 sólo admite habilitar o deshabilitar funcionalidades expresamente configurables. No se declara opcional todo FAVM ni se define un indicador físico por CU. Deshabilitar no satisface obligaciones, borra hechos, elimina capacidad de registrar hechos externos relevantes o desactiva otras funcionalidades implícitamente. Deben conocerse las condiciones responsables del ámbito. Disponibilidad de Tipo, funcionalidad habilitada y autorización de Usuario permanecen distintas.

**Referencias y valores por defecto.** Comprobar existencia, aptitud y ámbito de referencias según su definición. Instructor, Centro, recurso o valor por defecto no crea una participación en Acta, reserva u otro hecho. Rol por defecto sigue RN-SEG-002: existente y apto, garantía preservada, sin conceder directamente Permisos, sustituir UsuarioRol o migrar masivamente Usuarios. Si la garantía esencial no puede preservarse, la propuesta no es admisible. Otros valores por defecto de acceso, comunicación, planificación o economía requieren sus reglas responsables; mencionarlos no crea automatismos o reglas nuevas.

**Retirada y suficiencia.** La general no consulta una general superior. Retirar contenido sólo es admisible si las reglas del uso y las resoluciones afectadas siguen sustentadas. No inventar sustituto, escoger primera hoja, materializar una referencia ficticia o conservar ausencia esencial como cambio completo. La eventual posibilidad de ausencia debe venir de la responsabilidad del valor. Desconocer una regla no acredita libertad para modificarla.

**Equivalencia.** Comparar contenido, presencia/ausencia, significado, referencias, condiciones, fundamento y alcance pertinentes; misma etiqueta o valor efectivo observado en una Empresa no prueba equivalencia. Reiteración completa conserva solicitud y trazabilidad sin cambio ficticio. Una propuesta diferente sustentada sigue presentación/confirmación. No descartar cambios sólo porque un perfil particularizado oculte su efecto inmediato.

**Confirmación y revalidación.** Presentar referencia, propuesta concreta y efectos conocidos sobre usos directos y por fallback. Administrador confirma o no confirma ese conjunto y alcance. No confirmar no ejecuta propuesta ni revierte una actuación aplicada. Confirmar no aplica todavía o elude obligaciones. Antes de aplicar revalidar contenido, referencias, reglas, asignaciones, valores específicos pertinentes, dependencias y autorización. Un cambio relevante o indeterminación esencial impide aplicar lo confirmado sin sustituirlo, ampliarlo o sobrescribir contenido intervenido. No se prescribe bloqueo, transacción o espera futura.

**Conservación y resultados.** Aplicar únicamente el conjunto confirmado y aún admisible. Conservar valores/referencias, presencia/ausencia, fundamento, alcance e información histórica exigible, con Fechas de naturaleza y precisión pertinentes sin timestamp universal. Interpretación histórica independiente de Auditoria y de resolver hoy general/específica. No copia/versionado íntegros obligatorios si bastan referencias/valores suficientes. Comprobar contenido modificado o equivalente realmente conservado: parcialidad, fallo o indeterminación esencial no son completitud. Comunicar límites no satisface obligación esencial ni demuestra ausencia absoluta de efectos, rollback o reparación automática. Preservar información válida conocida; no reescribir hechos o asignaciones históricas.

**Fronteras.** Fuera alta/baja de perfiles, edición de perfiles específicos, asignación de Configuracion a Empresa (CU-023), administración de nodos (CU-022), provisión/actualización de catálogo (CU-054/053), preferencias personales, concesión/revocación de Roles/Permisos, credenciales, materialización automática de relaciones y generación/envío automático de comunicaciones. No cierra la gestión completa de Configuracion ni define atributos, clases, métodos, almacenamiento o datos de carga. Otros valores específicos y ciclo de vida del perfil mantienen delimitación independiente.

## 3. Disparador y precondiciones

El Administrador del Sistema solicita modificar valores generales por una necesidad funcional sustentada. Identidad/contexto administrativo verificables y referencia al ámbito que permite iniciar identificación y acceso. Existencia de la general, autorización, suficiencia, validez y alcance real se comprueban en el recorrido; no se presuponen como resultados ya obtenidos.

## 4. Flujo principal

1. Administrador solicita cambio; Sistema identifica general 1 y ámbito y comprueba autorización específica.
2. Sistema recupera contenido, significado, reglas y referencias generales y comprueba suficiencia esencial.
3. Administrador precisa propuesta conjunta, usos, fundamento y alcance pretendido.
4. Sistema valora compatibilidad de todos los componentes con reglas y obligaciones de sus usos.
5. Sistema identifica Empresas/perfiles y dependencias afectados, diferenciando uso directo, valores expresos específicos y fallback para ausentes.
6. Sistema resuelve efectos conjuntos y comprueba alcance autorizado y garantías preservables. Si falta sustento esencial, impide aplicación.
7. Sistema comprueba equivalencia completa; conserva trazabilidad de una reiteración sin cambio ficticio.
8. Para novedad admisible presenta diferencias, efectos y alcance; Administrador confirma o no confirma.
9. Si confirma, Sistema revalida contexto, contenido, dependencias y autorización antes de aplicar; pérdida de sustento impide esa aplicación.
10. Sistema aplica el conjunto aún admisible y conserva contenido, fundamento e histórico. Reúne situación modificada/equivalente, comprueba conservación exigible y comunica resultado y alcance o límites. No confirmación e impedimento tienen conservación/comunicación propias.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| General ausente/ambigua, autorización o contexto esencial insuficientes | Impedir cambio; no crear otra general ni inventar regla |
| Propiedad existente sin variación permitida documentada | No convertirla en configurable por aparecer en el perfil |
| Valor expreso válido de un perfil específico | Mantener precedencia para ese valor; comprobar otras dependencias afectadas |
| Falso/cero válido | No tratarlo como ausencia |
| Retirada sin resolución necesaria sustentada | Impedir conjunto; no fallback general superior ficticio |
| Selección de Tipo incompatible o contexto esencial desconocido | Impedir aplicación; no abrir todo el catálogo |
| Funcionalidad sin admisión expresa de deshabilitación | No deshabilitar por decisión administrativa universal |
| Rol por defecto inválido o garantía no preservable | Impedir propuesta; no conceder permisos o migrar Usuarios automáticamente |
| Efectos o alcance común desconocidos/incompatibles | Impedir aplicación; no tratar cambio como exclusivo de una Empresa |
| Equivalencia completa | Conservar trazabilidad sin modificación ficticia |
| No confirmación | Conservar respuesta sin ejecutar propuesta |
| Contexto cambia tras confirmar | Impedir aplicación de lo confirmado sin sobrescribir o sustituir silenciosamente |
| Conservación limitada | Comunicar lo conocido sin afirmar completitud o rollback |

## 6. Postcondiciones e histórico

Si conservación exigible está acreditada, valores generales modificados o equivalentes, fundamento, referencias y alcance quedan interpretables. Empresas conservan asignación; perfiles específicos y nodos comunes no se modifican por esta actuación. Los valores por defecto no son relaciones materializadas. El histórico se conserva independientemente de Auditoria y configuración actual.

No confirmación no ejecuta propuesta. Impedimento previo no aplica conjunto solicitado y conserva motivo permitido. Conservación limitada informa alcance conocido sin declarar modificación completa o ausencia absoluta de efectos. La comunicación no acredita por sí sola el cumplimiento de una garantía esencial.

## 7. Fuentes y representación UML

DOM-003 §§7.10–7.12/12.1–12.3 y RF-CFG-001/002 respaldan origen general, alcance y conservación; RF-CFG-004/RN-CFG-008 habilitación definida. RF-CFG-005/006/009, RN-CFG-009/010/015 y DOM-004 §§10.5–10.6/14/15 delimitan selección de Tipo cuando intervenga. RN-CFG-001/002/007 y RN-ORG-004 preservan límites/resolución/histórico; RN-SEG-001/002 autorización y Rol por defecto; RN-AUD-001/002/003 información funcional independiente y trazabilidad. CU-000 justifica Actor y granularidad. El histórico se usa sólo como apoyo según inventario §26.261, sin trasladar empresa_id, JSON, cardinalidades provisionales o métodos antiguos.

Actor Administrador del Sistema reutilizado, Use Case Modificar valores de la Configuracion general y Association sin nombre entre ambos. Sin actores secundarios, include, extend o generalización confirmados. Tipo, Configuracion, Empresa y Auditoria no son Actores por ser sujetos o responsabilidades.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado conservar una propuesta coherente de valores funcionales permitidos en la Configuracion general existente, valorando efectos sobre Empresas que la utilizan directamente y perfiles específicos que heredan valores, con confirmación, revalidación y conservación histórica, sin cambiar asignaciones ni crear hechos o permisos por defecto.

**Documentation exacta de la Association:**

> Administrador del Sistema solicita y precisa una propuesta conjunta de valores generales, confirma o no confirma su contenido y alcance directo y por fallback bajo autorización específica y recibe el resultado conservado, sus límites o el impedimento.

DA-075 representa controles y resultados a nivel funcional/conceptual. DS evaluado según DS-000 §§5/6.1: alcance directo y por fallback requiere orden explícito de valoración, representado en DA; sin nueva colaboración temporal suficientemente definida que aporte valor adicional ahora. No se excluye por falta de sistema externo. Sin nuevo DS reservado. UCD diferido a futura vista temática útil, reutilizando elementos sin UCD individual artificial.

## 8. Aceptación y estado

**Primera consolidación 2026-10-20 (§26.266):** CU-076, DA-075 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.265), contraste material cerrado (§26.264) y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste en futura vista temática pendientes. DS evaluado sin nuevo identificador.

Sin pendientes esenciales de este objetivo. El alcance no cierra la gestión completa de Configuracion. Referencias y hechos efectivos diferenciados; fuente general y perfiles específicos conservan sus responsabilidades. RF-000/DOM-002 mantienen En revisión. Sin clases o implementación; DC-031 pausado.


## 9. Contraste inicial de DA-075

**Revisión material 2026-10-20 (§26.263):** leídas correctamente la imagen DA-075 — Modificar valores de la Configuracion general.jpg y fav(5).xmi. Confirmados 32 nodos, dos particiones, ocho decisiones, dos Merge y 16 guardas. Nombres, tipos, Documentation de diagrama, particiones y todos los nodos, pertenencias y los 36 flujos existentes con sus extremos/guardas coinciden con la fuente. Faltan tres de los 39 Control Flows previstos; no hay flujos adicionales o elementos funcionales duplicados.

Pendientes los flujos desde pasos 26/28/31 al Fin 32, todos sin nombre ni guarda. Detalle operativo en DA-075 §4.1 y guía DA §3.1. No se modifican nombres, textos o controles del CU por esta omisión de construcción. 0.1 En elaboración; revisión formal/global y primera consolidación pendientes.


### 9.1. Cierre material tras completar conexiones

**Cierre material 2026-10-20 (§26.264):** contrastados la imagen DA-075 — Modificar valores de la Configuracion general(1).jpg y fav(6).xmi. Confirmados 32 nodos, dos particiones, 39 Control Flows, ocho decisiones, dos Merge y 16 guardas. Nombres, tipos, Documentation de diagrama, ambas particiones y todos los nodos, pertenencias, extremos semánticos/gráficos y guardas coinciden con fuente y guía, sin diferencias pendientes.

Confirmados los Control Flows sin nombre ni guarda desde Comunicar límites de conservación de valores generales (26), Comunicar cambio general no confirmado (28) y Comunicar cambio general impedido (31) al Fin existente (32). Se conserva la conexión desde Comunicar valores generales y alcance conservados (25). Las cuatro comunicaciones alcanzan el mismo Activity Final Node; no se han añadido nodos o convergencias.

N01/N02/N07/N16/N17 pertenecen realmente a Administrador del Sistema; los otros 27 nodos a Sistema. N10 identifica alcance directo y por fallback y N11 resuelve efectos conjuntos. N15 presenta, N18/N19 revalidan y N20 aplica. Merge N23 recibe N14/N22; N29 recibe cinco impedimentos de N04/N06/N09/N12/N19. No confirmación N27/N28 diferenciada de impedimento. Acciones con una entrada y una salida, Inicio sin entrada y Fin sin salida. Sin Fork/Join, bucle o espera futura.

La Documentation del diagrama coincide en su representación HTML exportada; un atributo resumido vacío no se considera ausencia del texto. Imagen legible, nombres completos, guardas visibles, cruces diferenciados de conexiones y cuatro recorridos finales identificables. Sin otros ajustes materiales o gráficos necesarios. Los sufijos de los adjuntos no se consideran errores documentales.

Este cierre sustituye los pendientes materiales de la revisión anterior; se conserva su registro histórico. CU-076, DA-075 y guía DA permanecen 0.1 En elaboración. Pendientes revisión formal/global con fuentes vigentes, fase En revisión y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin nuevo identificador; las conexiones completan la finalización ya prevista, sin nueva colaboración temporal.


**Fase En revisión 2026-10-20 (§26.265):** 0.1 En revisión antes de primera consolidación conforme a ARQ-000 §21.18. Contraste material cerrado en §26.264; comienza revisión formal/global de coherencia, claridad, trazabilidad, referencias y compatibilidad con fuentes actuales. Registros anteriores conservan sus estados históricos; guía CU sigue En elaboración con materialización futura independiente.


## 10. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-20 (§26.266):** CU-076, DA-075 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.265), contraste material cerrado (§26.264) y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste en futura vista temática pendientes. DS evaluado sin nuevo identificador.

Fuentes vigentes contrastadas: CU-000 1.0 §25; DA-000 1.0 §19; DS-000 1.1 §§5/6.1; ARQ-000 1.1 En revisión §21.18; NOM-001 1.5 §§14.4–14.6; NOM-002 1.0 §§24.8/24.9; NOM-004 1.2 §§10/12–16/19; DOM-003 1.9 §§7.10–7.12/12.1–12.3/12.5.2/12.5.7; DOM-004 1.1 §§10.5–10.6/14/15; RF-000/DOM-002 0.9 En revisión, RF-CFG-001/002/004/005/006/009, RN-CFG-001/002/007/008/009/010/015, RN-ORG-004, RN-SEG-001/002 y RN-AUD-001/002/003. Se conservan estados de las fuentes; la revisión no las consolida automáticamente.

Revisión actual de la unidad completa con evidencia individual. Modelo conforme a la fuente mediante imagen (1) y fav(6).xmi; las tres conexiones terminales fueron completadas sin alterar decisiones o Documentation. No se utiliza una matriz anterior como prueba del nuevo caso. El procedimiento administrativo concreta reglas de resolución y variación; no se atribuye literalmente a RF-CFG-001/004 un procedimiento que no contienen. Los datos esenciales desconocidos generan impedimento definido, no una propuesta funcional pendiente de inventar.

### 10.1. Criterios CU

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar cambio permitido de valores generales con alcance directo/por fallback. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema solicita, precisa, confirma y recibe resultados; interacción externa real. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1: Actor administrativo canónico atribuido por impacto sobre origen común, con autorización específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin participación externa secundaria confirmada; Empresa afectada no se convierte en Actor. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: Configuracion, Tipo, Empresa y Auditoria son sujetos/responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: Rol por defecto no sustituye UsuarioRol ni concede Permisos; habilitación distinta de autorización. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | Fronteras con CU-022 nodos, CU-023 asignación, CU-052 selección específica y CU-053/054 catálogo. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una propuesta coherente, sin CU por valor, Empresa, familia o validación. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | General existente y propuesta acotada; no gestión completa de Configuracion ni edición de perfiles específicos. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 precisa variación permitida, garantías, alcance y exclusiones; no editor universal de propiedades. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: necesidad sustentada de cambiar valores generales inicia identificación y autorización. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: referencia y contexto para comenzar; autorización/existencia/suficiencia se comprueban en recorrido. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: recuperar, proponer, valorar, identificar alcance, resolver efectos, comparar, confirmar y conservar. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: equivalencia, precedencia específica, retirada y no confirmación tienen tratamiento explícito. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: contexto, efectos o garantías insuficientes impiden aplicar; conservación limitada diferenciada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: resultados conservados, no confirmación, impedimento y límites concordantes con finales DA. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: solicitud o confirmación no prueban aplicación completa; resultados dependen de conservación exigible. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia RN-CFG, RN-ORG-004, RN-SEG-001/002 y RN-AUD desde sus fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CFG-001/002/004/009 fundamentan resolución/variación; procedimiento administrativo es concreción del CU. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Sin PRC nuevo obligatorio ni proceso técnico confundido con este objetivo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003: general 1, asignación única, precedencia y valores como propuestas; DOM-004: Tipo contextual. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §2: histórico funcional independiente de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | DA N25/N26/N28/N31 comunica resultados permitidos; sin generación/envío de Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.261–26.264 identifica selección, desarrollo, omisión material y corrección. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Referencias RF/RN/DOM explican efectos particulares sin duplicar catálogo o políticas completas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: Association Actor–Use Case distinta de asignación Empresa–Configuracion y referencias del dominio. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | CU-022/023/052/053/054 son fronteras; compartir contexto no genera relación UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association administrativa justificada por interacción; sin relaciones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin tablas, endpoints, frameworks, clases técnicas, estructura JSON o transacción impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Histórico de §26.261 se usa como apoyo, subordinado a DOM/RF/RN vigentes. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No traslado automático de empresa_id, cardinalidades, clases, métodos o identificadores históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7 permiten comprender recorrido sin consultar versiones antiguas. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: UCD individual no necesario; futura vista temática útil y reutilización mediante guía CU. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-075 justificado por compatibilidad, alcance heredado, efectos, confirmación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS-000 §§5/6.1 reevaluado: sin nueva colaboración temporal suficientemente definida. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Sin DS obligatorio por CU o numeración; ausencia no se justifica sólo por no haber sistema externo. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No elemento UML por parámetro, Empresa o Tipo; controles mantienen granularidad funcional. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1 reutiliza Actor canónico Administrador del Sistema con Documentation exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2–3 exige reutilizar Use Case/Association en distintas vistas sin duplicarlos. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincide con guía; fuente/guía DA y modelo conformes. UCD aún no acreditado. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no mantenimiento de un CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU refleja CU-076 Consolidado, objetivo, Actor, grupo y futura vista CU independiente. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida §26.265 antes de primera consolidación 1.0 conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Configuracion general, elemento asociado, por defecto y nombres descriptivos; sin identificadores auxiliares UML. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin cuestión esencial abierta del comportamiento; datos o reglas esenciales desconocidos tienen impedimento definido. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Contenido, referencias, fundamento, alcance e histórico interpretables, sin identidad común reescrita. |

### 10.2. Criterios específicos

| Nº | Aspecto | Evaluación | Evidencia |
| --- | --- | --- | --- |
| 1 | General existente | Conforme | CU §2/N03/N06: general 1 inequívoca; no crear otra ante ausencia. |
| 2 | Variación permitida | Conforme | CU §2/N08/N09: significado y condiciones responsables conocidos, no editor universal. |
| 3 | Propuesta conjunta | Conforme | N07/N08/N09/N20: no aplicar sólo piezas aceptables de un conjunto incoherente. |
| 4 | Alcance directo | Conforme | N10: Empresas con general asignada identificadas según impacto. |
| 5 | Alcance por fallback | Conforme | N10/N11: perfiles específicos y usos/dependencias de valores ausentes identificados. |
| 6 | Precedencia específica | Conforme | N11: valores expresos válidos no sustituidos por cambio general. |
| 7 | Falso y cero | Conforme | CU §2/N11: valores válidos, no ausencia. |
| 8 | Dependencias entre valores | Conforme | CU §2/N10/N11: una particularización no aísla de todos los efectos. |
| 9 | Retirada sin general superior | Conforme | CU §2/N11/N12: ninguna sustitución ficticia de valor esencial. |
| 10 | Selección de Tipo | Conforme | CU §2/N08/N09: anclaje, función, modo, pertenencia y opciones según DOM-004. |
| 11 | Habilitación funcional | Conforme | CU §2/N08: sólo configurabilidad expresamente admitida, sin cumplir obligaciones por deshabilitar. |
| 12 | Referencia por defecto | Conforme | CU §2/N11/N20: no crea participación, reserva u otra relación efectiva. |
| 13 | Rol por defecto | Conforme | CU §2/N08/N12: existencia/aptitud/garantía; sin permisos directos o migración masiva. |
| 14 | Autorización del alcance real | Conforme | N04 inicial y N11/N12 con alcance completo; indeterminación impide aplicar. |
| 15 | Equivalencia completa | Conforme | N13: contenido/presencia/ausencia/significado/referencias/reglas/fundamento/alcance. |
| 16 | Confirmación concreta | Conforme | N15/N16/N17: referencia y efectos presentados antes de respuesta. |
| 17 | Revalidación | Conforme | N18/N19: dependencias, asignaciones y valores específicos pertinentes actuales. |
| 18 | Histórico independiente | Conforme | N21/N22/N24: condiciones/referencias conservadas, sin copia íntegra obligatoria. |
| 19 | Resultados y límites | Conforme | N24–N32: no confirmación, impedimento y parcialidad diferenciados, sin rollback supuesto. |
| 20 | Fronteras y materialización | Conforme | CU-022/023/052/053/054 separados; modelo 32/39/16 contrastado sin diferencias. |

### 10.3. Revisión global de gobierno

| Nº | Aspecto | Evaluación | Evidencia |
| --- | --- | --- | --- |
| 1 | Propósito | Conforme | Mantenimiento de propuesta acotada en general existente, no gestión completa. |
| 2 | Alcance | Conforme | Contenido permitido, origen común e impacto directo/heredado delimitados. |
| 3 | Estructura | Conforme | Cabeceras completas, índices, fuente CU, DA y guías separadas. |
| 4 | Coherencia interna | Conforme | Propuesta, controles, alternativas y postcondiciones concordantes. |
| 5 | Coherencia con otros documentos | Conforme | DOM-003/004 y RF/RN vigentes, fronteras CU y marcos contrastados. |
| 6 | Referencias | Conforme | Respaldo funcional distinto de concreción administrativa; evidencias identificadas. |
| 7 | Enlaces y rutas | Conforme | CU↔DA y guías→fuentes, índices y anclas verificados. |
| 8 | Dependencias | Conforme | Reglas esenciales por uso necesarias; desconocimiento tiene impedimento definido. |
| 9 | Terminología | Conforme | Elemento asociado y por defecto; referencias auxiliares sólo documentales. |
| 10 | Pendientes | Conforme | Material y revisión formal cerrados; futura vista CU y otras capacidades independientes. |
| 11 | Ejemplos | Conforme | Instructor/Centro/Rol son referencias; no hechos efectivos creados. |
| 12 | Estado | Conforme | Fase En revisión persistida antes de 1.0; guía CU sigue En elaboración. |
| 13 | Versión | Conforme | Primera consolidación 1.0 de CU/DA/guía DA, sin cambio de identidad. |
| 14 | Fecha de revisión | Conforme | 2026-10-20; creación 2026-10-19 conservada y fases trazadas. |
| 15 | Trazabilidad relevante | Conforme | §§26.261–26.266 enlazan selección, desarrollo, material, revisión y cierre. |
| 16 | Adecuación normativa | Conforme | ARQ §21.18, NOM-001/002/004, CU-000, DA-000 y DS-000 aplicados. |
| 17 | Estructura activa | Conforme | CU-09 y DA 04; guías por tipo, sin nuevo paquete o carpeta. |

El cierre sustituye estados y pendientes previos de esta unidad, conservados como histórico. No modifica contenido UML, por lo que el contraste §26.264 sigue acreditando el modelo actual. Gestión de perfiles específicos no cubierta por CU-052 y ciclo de vida de Configuracion siguen pendientes independientes; no bloquean este objetivo acotado. DS reevaluado sin nueva colaboración temporal que aporte valor suficiente ahora; no se descarta por ausencia de sistema externo. Sin implementación anticipada.
