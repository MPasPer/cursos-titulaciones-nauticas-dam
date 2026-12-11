# CU-077 — Modificar valores de una Configuracion específica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-077 — Modificar valores de una Configuracion específica |
| **Identificador** | CU-077 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-20 |
| **Última revisión** | 2026-10-20 |
| **Descripción** | Permite al Administrador del Sistema autorizado conservar una propuesta coherente de valores funcionales permitidos de una Configuracion específica existente, diferenciando contenido propio, valores heredados de general y alcance empresarial compartido, con confirmación, revalidación e histórico, sin mantener la selección de opciones de Tipo, modificar general o cambiar asignaciones. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-022 · CU-023 · CU-052 · CU-076 · CU-077 · DA-076 |
| **Dependencias** | RF-CFG-001/002/004 · RN-CFG-001/002/007/008 · RN-ORG-004 · RN-SEG-001/002 · RN-AUD-001/002/003 · DOM-003 §§7.10–7.12/12.1–12.3 |
| **Palabras clave** | Configuracion específica, valores propios, valores heredados, fallback, alcance compartido, por defecto, histórico |

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance, origen y fronteras](#2-alcance-origen-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Contraste material de DA-076](#9-contraste-material-de-da-076)
- [10. Revisión formal y global y primera consolidación](#10-revisión-formal-y-global-y-primera-consolidación)
  - [10.1. Criterios CU](#101-criterios-cu)
  - [10.2. Criterios específicos](#102-criterios-específicos)
  - [10.3. Revisión global de gobierno](#103-revisión-global-de-gobierno)

---

## 1. Objetivo y selección

Conservar una propuesta coherente de valores funcionales permitidos de una Configuracion específica existente, diferenciando contenido propio y valores ausentes resueltos desde general. Introducir, modificar o retirar contenido son modalidades del objetivo, no casos por propiedad. Selección independiente §26.270 e inicio §26.271 del inventario; la ampliación retirada de CU-052 no se reactiva.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-09-tipos-configuracion |
| Actor principal | Administrador del Sistema bajo autorización específica para contenido y alcance real |
| Actores secundarios | Ninguno confirmado |
| Resultados | Valores modificados o equivalentes y alcance conservados; conservación limitada; propuesta no confirmada; cambio impedido |

DOM-003 §§7.10–7.12/12.2–12.3 define valores propios, general para ausentes, perfiles compartidos y consecuencias de modificarlos. RF-CFG-001/002/004 respalda resolución, límites y conservación; no constituye literalmente un procedimiento administrativo completo. Este CU concreta propuesta, valoración, confirmación/revalidación y conservación para ese objetivo. Actor expresamente atribuido por alcance administrativo del perfil compartido conforme a CU-000 §9.5 bis; no facultad universal ni PRC obligatorio inventado.

## 2. Alcance, origen y fronteras

**Perfil existente y valores definidos.** Identificar inequívocamente perfil específico existente, usos y ámbito de la propuesta. Comprobar carácter específico, sin inferirlo de una identidad desconocida. No crear o eliminar perfiles, cambiar identidad o editar general. Cada valor necesita significado, referencias, condiciones de variación y garantías conocidos por sus fuentes responsables. No existe editabilidad universal por aparecer un dato en Configuracion; tampoco se define aquí un catálogo físico de parámetros, indicadores por CU o formatos de almacenamiento.

**Propuesta acotada.** Introducir, modificar o retirar valores permitidos de esta responsabilidad sin exigir tocar todos los ámbitos. Valorar conjunto, referencias y dependencias; incompatibilidad de un componente esencial impide aplicar la propuesta, sin ejecutar sólo piezas aceptables por defecto. Compartir perfil o controles no convierte objetivos independientes en este caso. Si una condición depende de una actuación fuera de alcance aún no realizada, no darla por satisfecha ni declarar realizado el conjunto. El caso no ejecuta automáticamente esa actuación; una referencia posterior deberá revalidarse cuando corresponda.

**Frontera con opciones de Tipo.** CU-052/DA-051 conserva su objetivo de particularizar opciones de Tipo: anclaje, modo de selección, reglas/excepciones contextuales y disponibilidad, restricciones, prioridades o propuestas de opciones. Este CU no mantiene esos contenidos. La frontera es funcional, no el tipo técnico del dato: una referencia a Tipo podría ser un valor configurado si su fuente lo define así, pero eso no autoriza editar la oferta de clasificación ni duplicar lo cubierto por CU-052. Si la solicitud corresponde a esa responsabilidad o mezcla un cambio indispensable de ella, identificar el límite y no aplicar aquí la propuesta como si lo incluyera. Sin include/extend por compartir contexto.

**Origen y retirada.** Cada Empresa conserva una sola Configuracion asignada; la consulta de general 1 para ausentes no es segunda asignación o entidad persistente adicional. Valores expresos válidos del perfil prevalecen; para ausentes se consulta general pertinente. Falso/cero legítimos no son ausencia. No copiar toda general al perfil por defecto. Retirar un expreso puede recuperar un valor general, no significa necesariamente deshabilitar ni inexistencia de valor efectivo. Valorar significado, referencias y condiciones resultantes; falta esencial o contradicción no se repara inventando sustituto, eligiendo la primera opción o suponiendo un fallback no sustentado.

**Alcance compartido.** Recuperar Empresas que comparten el perfil, usos y dependencias pertinentes. Solicitud desde una Empresa no implica efecto exclusivo. Presentar y valorar alcance completo del contenido propuesto; autorización debe cubrirlo. Si exclusividad no es obtenible con ese contenido o falta alcance esencial, impedir esa aplicación sin crear otro perfil o reasignar Empresas. Una referencia compartida no cambia asignaciones ni concede autoridad universal a futuras Empresas.

**Habilitación funcional.** RF-CFG-004/RN-CFG-008 sólo admite habilitar/deshabilitar funcionalidades expresamente configurables por su ámbito. Deshabilitar no satisface obligaciones, borra historia, elimina hechos externos relevantes o desactiva otros ámbitos implícitamente. Configurar disponibilidad de funcionalidad, disponer de un Tipo y autorizar un Usuario son responsabilidades distintas. No se declara opcional todo FAVM por esta capacidad administrativa.

**Valores por defecto y garantías.** Referencias a Instructor, Centro, recursos u otros conceptos siguen sus condiciones de existencia, aptitud y ámbito; no crean participaciones, reservas u otras relaciones efectivas. Rol por defecto sigue RN-SEG-002: existencia, aptitud y garantía preservada; Configuracion no sustituye UsuarioRol, otorga Permisos directamente ni migra masivamente Usuarios. Garantía esencial no preservable impide aplicar. Otros valores de acceso, comunicación, planificación o economía requieren sus fuentes responsables; una mención no crea automatismos ni nuevas reglas.

**Equivalencia completa.** Comparar perfil, usos, contenido/presencia/ausencia, significado, referencias, reglas, origen, fundamento y alcance pertinentes. Expreso igual al general y retirada de ese expreso pueden alterar dependencia y evolución futura aunque hoy coincida el resultado; no son reiteración automática. Tampoco basta igual etiqueta o valor observado en una Empresa. Equivalencia completa conserva solicitud y trazabilidad sin modificación ficticia; novedad sustentada sigue presentación y confirmación.

**Confirmación y revalidación.** Presentar propuesta y referencia concreta, diferencias de contenido/origen y efectos conocidos sobre Empresas y usos afectados. Administrador confirma o no confirma ese conjunto y alcance. No confirmar no ejecuta ni revierte contenido aplicado. Confirmar no aplica todavía o elude reglas. Antes de aplicar revalidar perfil, valores, general pertinente, referencias, condiciones, dependencias, asignaciones/alcance y autorización actuales. Cambios relevantes o indeterminación esencial impiden aplicar lo confirmado sin sobrescribir, ampliar o sustituir la propuesta silenciosamente. No se impone transacción, bloqueo o espera futura.

**Conservación.** Aplicar únicamente conjunto permitido confirmado y aún admisible; conservar contenido o equivalencia, presencia/ausencia, referencias, origen, fundamento, alcance e información histórica exigible. Fechas pertinentes mantienen naturaleza/precisión, sin timestamp universal. Histórico independiente de Auditoria y de resolver hoy perfil/general; sin copia o versionado íntegros obligatorios si bastan valores/referencias. Parcialidad, fallo o indeterminación esenciales no son completitud. Comunicar un límite no satisface garantía esencial ni demuestra ausencia absoluta de efectos, rollback o reparación automática. Conservar información válida conocida, sin reinterpretar hechos anteriores.

**Otras fronteras.** CU-076 cambia general; CU-023 asignación; CU-022 administra nodos; CU-053/054 actualiza/provisiona catálogo. Fuera alta/baja de perfiles, preferencias personales, concesión/revocación de Roles/Permisos, credenciales, materialización automática de relaciones, ejecución/envío de comunicaciones y cambio de hechos académicos/económicos. La gestión completa de Configuracion no queda cerrada; ciclo de vida de perfiles permanece independiente. Sin clases, atributos, métodos, almacenamiento o carga de datos.

## 3. Disparador y precondiciones

Administrador del Sistema solicita cambiar valores permitidos de un perfil específico existente por una necesidad funcional sustentada. Identidad/contexto verificables y referencia al perfil/ámbito permiten iniciar identificación y acceso. Existencia, carácter específico, autorización, suficiencia, validez y alcance real se comprueban en el recorrido; no se presuponen como resultados ya obtenidos.

## 4. Flujo principal

1. Administrador solicita cambio; Sistema identifica perfil específico y ámbito y comprueba autorización inicial.
2. Sistema recupera contenido propio, presencia/ausencia y general pertinente, reglas y referencias; comprueba suficiencia esencial.
3. Administrador precisa propuesta conjunta, usos, fundamento y alcance pretendido dentro de esta responsabilidad.
4. Sistema valora compatibilidad de valores y garantías; solicitudes de mantenimiento de opciones de Tipo quedan fuera de este objetivo.
5. Sistema identifica Empresas y usos que comparten el perfil y sus dependencias afectadas.
6. Sistema resuelve origen propio/heredado y efectos conjuntos, incluida retirada; comprueba admisibilidad y autorización del alcance real.
7. Sistema distingue equivalencia completa y conserva trazabilidad de reiteración sin cambio ficticio.
8. Ante novedad admisible presenta propuesta, diferencias y alcance; Administrador confirma o no confirma.
9. Si confirma, Sistema revalida perfil, contenido, general pertinente, dependencias y autorización antes de aplicar. Pérdida de sustento impide esa aplicación.
10. Sistema aplica conjunto aún admisible y conserva valores, origen, fundamento e histórico. Reúne situación modificada/equivalente y comprueba conservación exigible para comunicar alcance conservado o límites; no confirmación e impedimento tienen conservación y comunicación propias.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Perfil ausente/ambiguo o no acreditado como específico | Impedir cambio; no crear otro o editar general |
| Autorización o contexto esencial insuficiente | Conservar motivo permitido e impedir aplicación |
| Propiedad sin variación permitida definida | No convertirla en editable por su presencia en Configuracion |
| Solicitud de mantenimiento de selección de opciones de Tipo | Fuera de este objetivo; conservar frontera CU-052 sin duplicarlo |
| Perfil compartido y efecto exclusivo no sustentado | Impedir aplicación como individual; no crear aislamiento o reasignación implícita |
| Falso/cero válido | Contenido expreso válido, no ausencia |
| Retirada de expreso | Resolver general pertinente y valorar condiciones; no asumir deshabilitación |
| Expreso igual al general o retirada con mismo resultado actual | Comparar contenido/origen y dependencia futura, sin equivalencia automática |
| Condición necesaria fuera de alcance aún no satisfecha | No aplicar como si fuera viable el conjunto; no ejecutar otra actuación automáticamente |
| Habilitación no definida como configurable | No deshabilitar arbitrariamente ni reducir obligaciones |
| Referencia no apta o garantía de Rol por defecto no preservable | Impedir conjunto sin inventar referencia, conceder permisos o migrar Usuarios |
| Equivalencia completa | Conservar trazabilidad sin modificación ficticia |
| No confirmación | Conservar respuesta sin ejecutar propuesta |
| Cambio relevante tras confirmar | Impedir aplicación sin sobrescribir o sustituir silenciosamente |
| Conservación limitada | Comunicar alcance conocido sin afirmar completitud o rollback |

## 6. Postcondiciones e histórico

Si conservación exigible está acreditada, contenido específico modificado o equivalente, presencia/ausencia, origen, referencias, fundamento y alcance quedan interpretables. General y asignaciones de Empresa permanecen; selección particularizada de opciones de Tipo no se modifica por este caso. Referencias por defecto no se convierten en hechos efectivos y el histórico se conserva independientemente de Auditoria o de resolver hoy los perfiles.

No confirmación no ejecuta propuesta. Impedimento previo conserva motivo permitido sin aplicar conjunto solicitado. Conservación limitada informa lo conocido sin afirmar modificación completa, ausencia absoluta de efectos o reversión automática. Comunicar resultado no acredita por sí solo cumplimiento de garantía esencial.

## 7. Fuentes y representación UML

DOM-003 §§7.10–7.12/12.1–12.3 y RF-CFG-001/002 respaldan valores, precedencia, perfiles compartidos y conservación; RF-CFG-004/RN-CFG-008 delimita habilitación expresa. RN-CFG-001/002/007, RN-ORG-004, RN-SEG-001/002 y RN-AUD-001/002/003 preservan límites, origen, autorización, garantías e histórico. CU-000 fundamenta Actor y granularidad. Selección y contraste histórico delimitado en inventario §26.270; sin trasladar empresa_id, JSON, cardinalidades o métodos antiguos. CU-052 es frontera de selección de opciones de Tipo, no objeto de ampliación; CU-076 mantiene general. RF de resolución no se presenta como procedimiento administrativo literal ya completo.

Actor Administrador del Sistema reutilizado; Use Case Modificar valores de una Configuracion específica; Association sin nombre. No actores secundarios, include, extend o generalización confirmados. Configuracion, Empresa, Tipo y Auditoria no son Actores por ser sujetos/responsabilidades.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado conservar una propuesta coherente de valores funcionales permitidos de una Configuracion específica existente, diferenciando contenido propio, valores heredados de general y alcance empresarial compartido, con confirmación, revalidación e histórico, sin mantener la selección de opciones de Tipo, modificar general o cambiar asignaciones.

**Documentation exacta de la Association:**

> Administrador del Sistema solicita y precisa valores particulares permitidos, confirma o no confirma la propuesta y su alcance compartido bajo autorización específica y recibe contenido conservado, equivalencia, límites o impedimento, sin intervenir aquí en la particularización de opciones de Tipo.

DA-076 justificado por controles, origen propio/heredado, alcance compartido, equivalencia y conservación a nivel funcional/conceptual. DS evaluado según DS-000 §§5/6.1: el orden de recuperación, resolución, confirmación/revalidación y conservación queda explícito en DA; no colaboración temporal adicional suficientemente definida para otro diagrama ahora. Ausencia de sistema externo no lo excluye. Sin nuevo DS reservado. UCD diferido a futura vista temática útil, sin UCD individual artificial.

## 8. Aceptación y estado

**Primera consolidación 2026-10-20 (§26.274):** CU-077, DA-076 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.273), contraste material cerrado (§26.272) y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática pendientes. DS evaluado sin nuevo identificador.

Sin pendientes esenciales de este objetivo. CU-052/DA-051 conserva opciones de Tipo; no se cierra la gestión completa ni el ciclo de vida de Configuracion. Sin clases o implementación; DC-031 pausado.


## 9. Contraste material de DA-076

**Cierre material 2026-10-20 (§26.272):** leídas correctamente la imagen DA-076 — Modificar valores de una Configuracion específica.jpg y fav(7).xmi. Confirmados 32 nodos, dos particiones, 39 Control Flows, ocho decisiones, dos Merge y 16 guardas. Nombres, tipos, Documentation de diagrama, ambas particiones y los 32 nodos, pertenencias, extremos semánticos/gráficos y guardas coinciden con fuente y guía, sin diferencias pendientes.

Confirmadas las cuatro conexiones terminales sin nombre y sin guarda desde Comunicar valores específicos y alcance conservados (25), Comunicar límites de conservación de valores específicos (26), Comunicar cambio específico no confirmado (28) y Comunicar cambio específico impedido (31) al Fin existente (32). No faltan conexiones ni se han añadido nodos o relaciones funcionales duplicados.

N01/N02/N07/N16/N17 pertenecen realmente a Administrador del Sistema; los otros 27 nodos a Sistema. N10 identifica Empresas y usos compartidos; N11 resuelve origen y efectos sin bifurcación excluyente propio/heredado. N15 presenta, N18/N19 revalidan y N20 aplica. Merge N23 recibe N14/N22 y N29 los cinco impedimentos N04/N06/N09/N12/N19. No confirmación N27/N28 diferenciada de impedimento. Acciones con una entrada y una salida, Inicio sin entrada y Fin sin salida; sin Fork/Join, bucle o espera futura.

Imagen legible con nombres completos, guardas visibles, cruces diferenciados de conexiones y recorridos finales identificables. No se detectan ajustes gráficos, estructurales o de Documentation pendientes. No se modifica la fuente para acomodar la herramienta: el modelo entregado coincide con lo previsto.

CU-077, DA-076 y guía DA conservan 0.1 En elaboración. Pendientes revisión formal/global con fuentes vigentes, fase En revisión y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin nueva colaboración temporal adicional suficientemente definida, sin nuevo identificador. CU-052/DA-051 mantiene su alcance y sus elementos; este contraste no lo amplía ni revisa automáticamente otros diagramas del XMI completo.


**Fase En revisión 2026-10-20 (§26.273):** 0.1 En revisión antes de primera consolidación conforme a ARQ-000 §21.18. Contraste material cerrado §26.272; se abre revisión formal/global de la unidad, fuentes, guías, referencias y fronteras. Registros previos conservan estados históricos; guía CU sigue En elaboración con materialización futura independiente. CU-052/DA-051 no se modifican.


## 10. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-20 (§26.274):** CU-077, DA-076 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.273), contraste material cerrado (§26.272) y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática pendientes. DS evaluado sin nuevo identificador.

Fuentes vigentes contrastadas: CU-000 1.0 §25; DA-000 1.0 §19; DS-000 1.1 §§5/6.1; ARQ-000 1.1 En revisión §21.18; NOM-001 1.5 §§14.4–14.6; NOM-002 1.0 §§24.8–24.9; NOM-004 1.2 §§10/12–16/19; DOM-003 1.9 §§7.10–7.12/12.1–12.3; RF-000 y DOM-002 0.9 En revisión, RF-CFG-001/002/004, RN-CFG-001/002/007/008, RN-ORG-004, RN-SEG-001/002 y RN-AUD-001/002/003. Se conservan los estados de las fuentes. DOM-004 1.1 y CU-052/DA-051 mantienen su responsabilidad sobre Tipo; este cierre no amplía sus objetivos.

Revisión actual de la unidad completa, con evidencia individual para este caso. No se hereda una matriz de CU-076 ni el contraste de DA-051/075. El procedimiento administrativo concreta las reglas de resolución y variación; no se atribuye literalmente esa secuencia a RF-CFG-001/004.

### 10.1. Criterios CU

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar una propuesta coherente de valores permitidos de un perfil específico existente. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema solicita, precisa, confirma y recibe el resultado desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1: Actor administrativo canónico con autorización específica para contenido y alcance compartido. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin Actor secundario confirmado; las Empresas afectadas no intervienen como Actores por ese motivo. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Configuracion, Empresa y Auditoria no se representan como Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: Rol por defecto, UsuarioRol, Permiso y habilitación funcional mantienen significados distintos. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | CU-052 conserva opciones de Tipo; CU-076 valores generales; CU-023 asignación y CU-022 nodos. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Introducir, modificar y retirar contenido son modalidades del mismo objetivo, sin CU por propiedad. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Perfil específico existente y propuesta acotada; no gestión completa ni ciclo de vida de Configuracion. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita significado permitido, dependencias y exclusiones; no editor universal. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: necesidad sustentada de modificar contenido propio inicia solicitud e identificación. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: referencia y contexto previos; autorización y suficiencia se comprueban durante el recorrido. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: identificar, recuperar, proponer, valorar, resolver efectos, comparar, confirmar y conservar. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: equivalencia y no confirmación diferenciadas; retirar contenido puede revelar general. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: falta de contexto, incompatibilidad o alcance inadmisible impiden aplicar; límites separados. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: contenido conservado, equivalencia, no confirmación, impedimento y conservación limitada. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: solicitar o confirmar no acredita conservación completa; N24 comprueba el alcance exigible. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite RN-CFG-001/002/007/008, RN-SEG y RN-ORG/AUD a sus fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CFG-001/002/004 sustentan resolución, historia y disponibilidad; la secuencia administrativa la concreta el CU. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Sin PRC obligatorio inventado ni proceso técnico confundido con este objetivo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003: perfil específico compartible, asignación única, precedencia propia y fallback por ausencia. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §2: histórico funcional independiente de Auditoria, sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | N25/N26/N28/N31 comunican resultados sin imponer Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.269–26.271 justifica corrección, selección independiente y desarrollo. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referenciadas con efectos concretos, sin reproducir íntegramente catálogos o reglas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: Association Actor–Use Case distinta de asignación Empresa–Configuracion y relaciones de dominio. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin relación include definida. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin relación extend definida. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Prerrequisito de otro objetivo no se presume realizado ni se convierte automáticamente en relación UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association administrativa justificada por interacción, sin enlaces decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, tablas, endpoints, clases o transacciones impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | La ampliación histórica retirada de CU-052 no se usa como fuente vigente del nuevo alcance. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Identificadores nuevos comprobados antes de reservar; sin traslado automático de modelos antiguos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7 explican el comportamiento sin consultar versiones anteriores. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil; sin UCD individual artificial ni duplicación conceptual. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-076 justificado por origen propio/heredado, alcance compartido, controles y resultados. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS-000 §§5/6.1 reevaluado: sin nueva colaboración temporal suficientemente definida que añadir ahora. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Sin DS automático por numeración; decisión no basada únicamente en ausencia de sistemas externos. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Sin nodo o caso por Empresa, parámetro o párrafo; granularidad funcional. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU reutiliza Actor canónico Administrador del Sistema y su Documentation exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU exige reutilizar Use Case y Association en otras vistas sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincide con guía; fuente/guía DA y XMI conformes. Futura vista CU aún no acreditada. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de un CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU refleja CU-077 Consolidado y mantiene trazable su futura vista temática. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida §26.273 antes de primera consolidación 1.0, conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Configuracion específica, elemento asociado y por defecto; nombres funcionales descriptivos. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin cuestión esencial abierta; desconocimiento de una regla indispensable impide aplicar la propuesta. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad y responsabilidad documental estables; origen, fundamento, alcance e histórico conservables. |

### 10.2. Criterios específicos

| Nº | Aspecto | Evaluación | Evidencia |
| --- | --- | --- | --- |
| 1 | Perfil existente | Conforme | N03/N06: específico identificable, distinto de general; sin creación implícita. |
| 2 | Variación permitida | Conforme | N08/N09: significado, reglas, referencias y garantías conocidos. |
| 3 | Propuesta conjunta | Conforme | N07/N20: no aplicar sólo piezas aceptables de una propuesta incoherente. |
| 4 | Contenido propio | Conforme | N05/N11: valor expreso válido prevalece sobre general. |
| 5 | Ausencia real | Conforme | N05/N11: falso y cero válidos no se tratan como ausencia. |
| 6 | Retirada de contenido | Conforme | N11/N12: puede revelar general; no equivale a deshabilitar. |
| 7 | Origen y dependencia futura | Conforme | N13: expreso igual a general no implica equivalencia por sí solo. |
| 8 | Perfil compartido | Conforme | N10: identificar Empresas/usos afectados sin fingir efecto exclusivo. |
| 9 | Autorización real | Conforme | N04/N12: cubre contenido y alcance, no autoridad universal del Actor. |
| 10 | Frontera de Tipo | Conforme | CU §2: opciones, anclajes, modos, restricciones y prioridades permanecen en CU-052. |
| 11 | Prerrequisitos externos | Conforme | CU §2: no presumirlos realizados ni invocar otro objetivo automáticamente. |
| 12 | Habilitación expresa | Conforme | N08: sólo funcionalidad declarada configurable, sin borrar obligaciones o histórico. |
| 13 | Referencias por defecto | Conforme | N11/N20: no crean participaciones, reservas o asignaciones efectivas. |
| 14 | Rol por defecto | Conforme | RN-SEG-002: existente y apto; sin Permiso directo o migración masiva. |
| 15 | Equivalencia contextual | Conforme | N13/N14: presencia, origen, significado, reglas, fundamento y alcance. |
| 16 | Confirmación concreta | Conforme | N15–N17: presentar propuesta, origen y alcance antes de decidir. |
| 17 | Revalidación | Conforme | N18/N19: perfil, general, referencias, dependencias, asignaciones y autorización actuales. |
| 18 | Histórico funcional | Conforme | N21/N22: independiente de Auditoria, sin copia íntegra obligatoria. |
| 19 | Resultados y límites | Conforme | N24–N32: conservación limitada, no confirmación e impedimento diferenciados. |
| 20 | Materialización | Conforme | 32 nodos, 39 flujos y 16 guardas conformes, cuatro comunicaciones llegan a Fin. |

### 10.3. Revisión global de gobierno

| Nº | Aspecto | Evaluación | Evidencia |
| --- | --- | --- | --- |
| 1 | Propósito | Conforme | Cambio permitido de valores de un perfil específico existente. |
| 2 | Alcance | Conforme | Contenido propio, general pertinente y efecto compartido; opciones de Tipo excluidas. |
| 3 | Estructura | Conforme | Cabeceras, índices, fuente CU/DA y guías subordinadas completas. |
| 4 | Coherencia interna | Conforme | Propuesta, controles, alternativas y resultados concordantes. |
| 5 | Coherencia externa | Conforme | DOM/RF/RN vigentes y fronteras CU-052/076/022/023 contrastadas. |
| 6 | Referencias | Conforme | Respaldo funcional diferenciado de concreción administrativa. |
| 7 | Enlaces y rutas | Conforme | Fuentes, guías, índices y anclas locales verificados. |
| 8 | Dependencias | Conforme | Reglas esenciales desconocidas impiden aplicar; sin ejecución implícita de otros objetivos. |
| 9 | Terminología | Conforme | Elemento asociado, por defecto y nombres funcionales. |
| 10 | Pendientes | Conforme | Material y revisión cerrados; futura vista CU independiente. |
| 11 | Ejemplos | Conforme | Instructor/Centro/recursos/Rol por defecto no materializan hechos. |
| 12 | Estado | Conforme | En revisión persistido antes de primera consolidación; guía CU sigue En elaboración. |
| 13 | Versión | Conforme | CU/DA/guía DA pasan de 0.1 a 1.0 sin cambiar identidad. |
| 14 | Fecha de revisión | Conforme | 2026-10-20; fecha de creación conservada. |
| 15 | Trazabilidad | Conforme | Inventario §§26.269–26.274: corrección, selección, desarrollo, contraste, revisión y cierre. |
| 16 | Adecuación normativa | Conforme | ARQ §21.18, NOM-001/002/004, CU-000, DA-000 y DS-000 aplicados. |
| 17 | Estructura activa | Conforme | CU-09 y DA 04; guías por tipo, sin paquetes o carpetas adicionales. |

Este cierre sustituye los estados y pendientes previos de esta unidad, conservados como histórico. Sin correcciones funcionales o UML durante esta revisión; el contraste §26.272 conserva validez. La futura vista CU es independiente y no queda materialmente acreditada por el DA. DS reevaluado sin nueva colaboración temporal suficientemente definida; su ausencia no se fundamenta sólo en no existir un sistema externo.
