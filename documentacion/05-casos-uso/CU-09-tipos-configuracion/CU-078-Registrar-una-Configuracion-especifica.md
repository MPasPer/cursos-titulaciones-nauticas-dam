# CU-078 — Registrar una Configuracion específica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-078 — Registrar una Configuracion específica |
| **Identificador** | CU-078 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-20 |
| **Última revisión** | 2026-10-20 |
| **Descripción** | Permite al Administrador del Sistema autorizado registrar la identidad y el contenido inicial permitido de una Configuracion específica, comprobando correspondencia con perfiles existentes, origen propio y general, reglas y garantías, con confirmación, revalidación e histórico, sin asignarla automáticamente a Empresas ni modificar otros perfiles o particularizar opciones de Tipo. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-023 · CU-052 · CU-076 · CU-077 · CU-078 · DA-077 |
| **Dependencias** | RF-ORG-002 · RF-CFG-001/002/004 · RN-ORG-003/004 · RN-CFG-001/002/007/008 · RN-SEG-001/002 · RN-AUD-001/002/003 · DOM-003 §§7.10–7.12/12.1–12.3 |
| **Palabras clave** | Configuracion específica, valores propios, valores heredados, fallback, alcance compartido, por defecto, histórico |

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance, identidad y fronteras](#2-alcance-identidad-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Contraste XMI y pendientes materiales de DA-077](#9-contraste-xmi-y-pendientes-materiales-de-da-077)
  - [9.1. Corrección de Fin y cierre estructural](#91-corrección-de-fin-y-cierre-estructural)
- [10. Revisión formal y global](#10-revisión-formal-y-global)
  - [10.1. Criterios CU](#101-criterios-cu)
  - [10.2. Comprobaciones específicas](#102-comprobaciones-específicas)
  - [10.3. Revisión global de gobierno](#103-revisión-global-de-gobierno)
  - [10.4. Cierre material y primera consolidación](#104-cierre-material-y-primera-consolidación)

---

## 1. Objetivo y selección

Registrar la identidad y definición inicial permitida de una Configuracion específica, distinta de general 1 y preparada para su posterior utilización, con finalidad, origen y alcance interpretables. Selección y contraste de cobertura en inventario §26.275; inicio documental §26.276. La existencia de perfiles y la exclusión expresa de su creación en CU-023/CU-077 justifican concretar esta actuación administrativa; no se crea por completar una lista de operaciones.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-09-tipos-configuracion |
| Actor principal | Administrador del Sistema, bajo autorización específica para identidad, contenido inicial y alcance |
| Actores secundarios | Ninguno confirmado |
| Resultados | Nuevo perfil o correspondencia con perfil existente conservados; conservación limitada; registro no confirmado; registro impedido |

DOM-003 §12.2 admite perfiles distintos de general, reutilizables por cero o múltiples Empresas. RF-ORG-002 describe asignación; RF-CFG-001/002/004, resolución, histórico y disponibilidad permitida. No contienen literalmente este procedimiento de registro: el CU concreta solicitud, definición inicial, confirmación, revalidación y conservación dentro de sus límites. Actor administrativo expresamente atribuido conforme a CU-000 §9.5 bis; no autorización universal ni PRC obligatorio inventado.

## 2. Alcance, identidad y fronteras

**Perfil e identidad.** La propuesta debe justificar un perfil específico distinguible de general 1 y de otros perfiles. Identidad funcional, finalidad y ámbito deben poder interpretarse sin imponer campos físicos, formato de código o unicidad global de una etiqueta no establecida. Igualdad de nombre, contenido actual o valores efectivos no demuestra por sí sola la misma identidad; una evolución independiente puede justificar perfiles distintos. No fusionar, reutilizar o duplicar automáticamente. Correspondencia insuficiente no permite presumir una identidad nueva: conservar el límite y comunicarlo sin alta.

**Definición inicial.** Incluye el contenido propio permitido necesario para la finalidad delimitada, con significado, condiciones de variación, referencias y garantías conocidas por sus fuentes responsables. No existe editabilidad universal de propiedades ni obligación de copiar toda general o particularizar un número arbitrario de valores. La ausencia admitida se resuelve desde general pertinente; falso o cero válidos no son ausencia. El perfil inicial no necesita diferencias efectivas en todo momento para tener identidad independiente, pero sí una finalidad sustentada. No se aprueba un perfil incomprensible mediante un fallback supuesto.

**Contenido conjunto y límites.** Valorar propuesta como conjunto coherente, general pertinente y dependencias, no sólo validaciones aisladas. Una parte esencial incompatible impide aplicar sólo los componentes aceptables como si el alta estuviera completa. Si se necesita otra actuación aún no realizada, no presumirla satisfecha ni ejecutarla implícitamente. Una definición esencial desconocida impide acreditar admisibilidad; no se inventa un nuevo parámetro por rellenar el perfil.

**Opciones de Tipo.** CU-052 conserva anclajes, modos, reglas/excepciones, disponibilidad, restricciones, prioridades y propuestas de opciones de Tipo. No se reproduce su mantenimiento como parte de esta alta. Una nueva particularización necesaria conserva actuación y validación propias; el alta no la da por existente ni queda autorizada para duplicarla. Si esa condición es indispensable y aún no se cumple, la propuesta no puede presentarse como completa. Una referencia a Tipo sólo pertenece a este contenido inicial si su fuente la define como valor funcional y no como edición de oferta de clasificación.

**Origen y habilitación.** General 1 es origen común, no perfil a crear o clonar. Sólo se configura lo expresamente permitido; deshabilitar no satisface obligaciones, elimina historia, impide conservar hechos externos relevantes ni desactiva otras funciones implícitamente. Disponibilidad de Tipo, habilitación funcional y autorización de Usuario permanecen diferenciadas. La configuración efectiva es resultado conceptual, no una nueva entidad que se registra aquí.

**Valores por defecto.** Referencias a Instructor, Centro, recursos, Rol u otros conceptos deben cumplir existencia, aptitud y ámbito exigibles. No crean participación, reserva, UsuarioRol o PermisoRol. Cuando resulte pertinente Rol por defecto, preservar RN-SEG-002 sin concesión directa de Permisos o migración masiva. Un perfil sin Empresas asignadas no concede acceso a nadie; su creación no acredita todas las futuras asignaciones, que tendrán su validación propia.

**Asignaciones y efecto compartido.** Una Configuracion puede tener cero o múltiples Empresas; crearla no obliga a asignarla inmediatamente ni la hace exclusiva de la Empresa desde la que se solicitó. Cada Empresa conserva exactamente una asignación. CU-023 conserva el cambio posterior y su valoración de valores efectivos; asignación inicial de una Empresa sigue fuera. No alterar asignaciones para justificar que un alta produjo efecto funcional sobre Empresas.

**Confirmación y conservación.** Presentar identidad y definición inicial concretas antes de confirmar, revalidar contexto y correspondencias antes de crear. Si aparece un perfil que corresponde a la propuesta durante la preparación, impedir esa alta sin sobrescribirlo ni transformar silenciosamente la solicitud en mantenimiento o reutilización. La conservación limitada tras un intento no prueba que no exista efecto ni que se haya realizado rollback; comunicar lo conocido sin éxito ficticio.

**Otras fronteras.** CU-076 mantiene valores generales, CU-077 valores de perfiles existentes y CU-022/053/054 nodos y catálogo. Fuera creación de Empresa, clonación/importación de perfiles, eliminación, baja/reactivación de Configuracion, nuevas facultades configurables o reescritura de hechos anteriores. No se diseña todavía almacenamiento, clase, tabla, JSON, algoritmo, bloqueo o transacción.

## 3. Disparador y precondiciones

**Disparador:** necesidad sustentada de registrar un perfil específico para una finalidad funcional permitida.

**Precondiciones:** identidad y contexto administrativos verificables e información suficiente de la necesidad y ámbito para iniciar la comprobación. Autorización, general pertinente, novedad de identidad y admisibilidad de contenido se comprueban en el recorrido, no se presuponen resueltas. No se exige una Empresa ya asignada al perfil por crear.

## 4. Flujo principal

1. El Administrador solicita registrar una Configuracion específica e identifica necesidad, finalidad y ámbito.
2. El Sistema identifica el contexto y comprueba autorización específica para comenzar.
3. Recupera general y definiciones pertinentes, referencias, garantías y contexto de perfiles existentes; comprueba suficiencia esencial.
4. El Administrador precisa identidad funcional, finalidad y conjunto inicial permitido de valores propios o ausentes, con fundamento.
5. El Sistema valora propuesta completa, origen general pertinente, dependencias, aptitud de referencias, garantías y autorización del alcance real.
6. Comprueba admisibilidad sin modificar general o perfiles existentes ni duplicar particularización de opciones de Tipo.
7. Contrasta identidad y correspondencia: para continuar como alta debe estar sustentada una identidad nueva, no sólo un nombre o resultado efectivo diferente.
8. Presenta identidad, contenido inicial, origen y alcance de la propuesta, aclarando que el registro no asigna Empresas.
9. El Administrador confirma o no confirma la propuesta concreta.
10. Tras confirmación, el Sistema revalida identidad nueva, contenido, general pertinente, referencias, reglas, garantías y autorización; cambios relevantes impiden aplicar silenciosamente otra propuesta.
11. Registra únicamente el perfil nuevo y su definición inicial permitida, confirmada y aún admisible.
12. Conserva identidad, contenido propio/presencia/ausencia, origen, referencias, finalidad, fundamento, alcance e histórico exigible.
13. Comprueba conservación suficiente del resultado y comunica nuevo perfil o límites conocidos, sin afirmar cambios de asignación o concesiones efectivas.

## 5. Alternativas e impedimentos

| Situación | Tratamiento y resultado |
| --- | --- |
| Se identifica el mismo perfil específico ya registrado y su definición admisible | Conservar correspondencia suficiente y fundamento, comprobar resultado y comunicar perfil existente sin nueva alta ni edición |
| Mismo nombre o valores efectivos con identidad diferente justificada | No concluir identidad por esa coincidencia; valorar novedad y propuesta completa |
| Correspondencia esencial ambigua o contradictoria | No crear; conservar límite conocido y comunicar conservación limitada, sin declarar perfil nuevo o existente de forma concluyente |
| Falta de autorización, contexto esencial o propuesta admisible | Impedir registro, conservar motivo y comunicar dentro del acceso permitido |
| Propuesta no confirmada | Conservar respuesta y comunicar no confirmación sin ejecutar el alta |
| Perfil correspondiente aparece o cambia el contexto después de confirmar | Impedir esa nueva alta; no sobrescribir o transformar automáticamente en mantenimiento/reutilización |
| Conservación parcial o resultado indeterminado tras el intento | Comunicar límites conocidos; no afirmar éxito completo, ausencia de efectos o rollback automático |

La correspondencia existente no es autorización para editar ese perfil. La no confirmación es voluntaria, distinta de impedimento. Una nueva identidad no se presume porque no se haya podido comprobar la anterior.

## 6. Postcondiciones e histórico

En nuevo registro suficientemente conservado existe el perfil específico identificado con su definición inicial permitida, origen y fundamento. Las Empresas mantienen sus asignaciones y otros perfiles su contenido. En correspondencia suficientemente conservada se referencia el mismo perfil ya existente, sin nueva identidad o modificación ficticia. No confirmación e impedimento anteriores al alta no ejecutan la propuesta. Conservación limitada mantiene explícito qué se conoce y qué no puede acreditarse.

Conservar referencias y condiciones suficientes para interpretar resultado y antecedentes conforme a RF-CFG-002, RN-CFG-002, RN-ORG-004 y RN-AUD-001/002/003. Histórico funcional independiente de Auditoria; no copia íntegra obligatoria de general, perfiles o todas las resoluciones futuras. Cambios posteriores no reescriben significado de hechos previos. Crear perfil no aplica retroactivamente valores a Actas, Usuarios o hechos económicos.

## 7. Fuentes y representación UML

| Fuente | Aportación y límite |
| --- | --- |
| DOM-003 §§7.10–7.12/12.1–12.3 | Perfil específico distinto de general, contenido propio y fallback, asignación única y perfil compartible; referencias por defecto distintas de hechos |
| RF-ORG-002 / RN-ORG-003 | Asignación por Empresa; no procedimiento de alta ni asignación automática |
| RF-CFG-001/002/004 / RN-CFG-001/002/007/008 | Resolución, variación permitida, habilitación expresa e interpretación histórica |
| RN-SEG-001/002 | Autorización específica y garantías pertinentes del Rol por defecto |
| RN-ORG-004 / RN-AUD-001/002/003 | Histórico funcional, condiciones materializadas y trazabilidad |
| CU-023/052/076/077 | Fronteras de asignación, oferta de Tipo y mantenimiento de valores |
| ARQ-000 §13.7 / CU-000 §§4.5/9.5 bis | Configuracion funcional y concreción justificada del objetivo administrativo |

Selección y contraste histórico en inventario §26.275: H4-CFG-001 y ficha Clase 21 de Documentacion-Unificada sólo como apoyo, sin trasladar empresa_id opcional, JSON, métodos o multiplicidades antiguas. Sin PRC nuevo para completar una cadena documental.

Actor Administrador del Sistema reutilizado; Use Case Registrar una Configuracion específica y Association sin nombre. Sin Actores secundarios, include/extend o generalización confirmados. Empresa, Configuracion, Tipo y Auditoria no son Actores por ser sujetos o responsabilidades.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado registrar la identidad y el contenido inicial permitido de una Configuracion específica, comprobando correspondencia con perfiles existentes, origen propio y general, reglas y garantías, con confirmación, revalidación e histórico, sin asignarla automáticamente a Empresas ni modificar otros perfiles o particularizar opciones de Tipo.

**Documentation exacta de la Association:**

> Administrador del Sistema solicita y precisa el registro de una Configuracion específica bajo autorización para su identidad, contenido inicial y alcance, confirma o no confirma la propuesta y recibe nuevo perfil, correspondencia existente, límites o impedimento sin cambiar asignaciones.

[DA-077](../../07-diseno/DA-diagramas-actividad/04-tipos-y-configuracion/DA-077-Registrar-una-Configuracion-especifica.md) justificado por controles, identidad/correspondencia, confirmación/revalidación y conservación a nivel funcional o conceptual. DS evaluado conforme a DS-000 §§5/6.1: no se ha definido colaboración temporal adicional que aclare suficientemente este recorrido más allá del DA; no se crea otro DS por numeración. Ausencia de sistema externo no lo excluye. Reevaluar si se concreta colaboración que aporte valor. UCD diferido a futura vista temática útil con reutilización de identidades, sin UCD individual artificial.

## 8. Aceptación y estado

**Primera consolidación 2026-10-20 (§26.280):** CU-078, DA-077 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.279), contraste estructural cerrado (§26.278), revisión visual completada y dictamen formal/global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36); resueltos los pendientes 35/38/39. Veinte comprobaciones específicas y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática útil pendientes. DS evaluado sin nuevo identificador.

Sin pendientes esenciales de este objetivo. Sin cambio funcional o UML adicional durante este cierre. Los estados y pendientes anteriores quedan como histórico sustituido por este dictamen. CU-023 mantiene asignaciones, CU-052 opciones de Tipo y CU-076/077 valores de perfiles existentes; sus estados y contenidos no cambian. RF-000/DOM-002 siguen 0.9 En revisión. Sin clases, atributos, métodos, tablas, datos de carga o implementación; DC-031 pausado.


## 9. Contraste XMI y pendientes materiales de DA-077

**Contraste XMI 2026-10-20 (§26.277):** fav(8).xmi confirma 30 nodos, dos particiones, 36 Control Flows, siete decisiones, dos Merge y 14 guardas. Tipos, nombres, pertenencias, extremos semánticos/gráficos y guardas conformes. Documentation de diagrama, ambas particiones y 29 de 30 nodos conforme. Única omisión detectada en XMI: Documentation del Activity Final Node Fin (N30), ya definida en fuente y paso 30 de la guía. Contraste estructural pendiente de confirmar esa corrección.

La imagen adjunta DA-077 — Registrar una Configuracion específica.jpg no quedó disponible y no se ha leído. Revisión visual pendiente de recibirla; XMI no sustituye imagen. No se afirma legibilidad, distribución gráfica, visibilidad de guardas o ausencia de cruces ambiguos sin esa evidencia.

CU-078, DA-077 y guías mantienen 0.1 En elaboración. Pendientes corrección y recontraste XMI de Fin, revisión visual, revisión formal/global, fase En revisión y primera consolidación. Sin cambios funcionales, nodos o flujos nuevos; guía CU con futura vista temática independiente y DS evaluado sin nuevo identificador.


### 9.1. Corrección de Fin y cierre estructural

**Corrección XMI confirmada 2026-10-20 (§26.278):** fav(9).xmi incorpora la Documentation exacta de Fin (N30) y resuelve la omisión de §26.277. Recontrastados 30 nodos, dos particiones, 36 Control Flows, siete decisiones, dos Merge y 14 guardas: nombres, tipos, Documentation de diagrama, particiones y todos los nodos, pertenencias, extremos semánticos/gráficos y guardas conformes, sin diferencias estructurales pendientes.

Cerrado únicamente el contraste estructural XMI. La imagen DA-077 — Registrar una Configuracion específica.jpg no quedó disponible y no se ha leído; revisión visual pendiente. No se acredita legibilidad o distribución gráfica mediante el XMI. CU-078, DA-077 y guías conservan 0.1 En elaboración; pendientes revisión visual, revisión formal/global, fase En revisión y primera consolidación. Guía CU con futura vista temática independiente. No quedan correcciones de estructura o Documentation pendientes en el XMI revisado.


## 10. Revisión formal y global

**Primera consolidación 2026-10-20 (§26.280):** CU-078, DA-077 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.279), contraste estructural cerrado (§26.278), revisión visual completada y dictamen formal/global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36); resueltos los pendientes 35/38/39. Veinte comprobaciones específicas y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática útil pendientes. DS evaluado sin nuevo identificador.

Evaluación inicial §26.279: fase En revisión y tres criterios DA visuales abiertos. La matriz actual incorpora su resolución con la imagen y mantiene trazabilidad del cierre §26.280; el registro de la evaluación inicial permanece en el inventario.

Fuentes actuales contrastadas: CU-000 1.0 §25, DA-000 1.0 §19, DS-000 1.1 §§5/6.1; ARQ-000 1.1 En revisión §§13.7/21.18; NOM-001 1.5 §§14.4–14.6, NOM-002 1.0 §§24.8–24.9, NOM-004 1.2 §§10.3–10.4 y separación de fuente/guía/evidencia; DOM-003 1.9 §§7.10–7.12/12.1–12.3; RF-000 y DOM-002 0.9 En revisión: RF-ORG-002, RF-CFG-001/002/004, RN-ORG-003/004, RN-CFG-001/002/007/008, RN-SEG-001/002 y RN-AUD-001/002/003. La revisión no consolida esas fuentes ni modifica documentos ya consolidados.

Revisión actual con evidencia individual para esta unidad; no reutiliza matrices de otro caso como acreditación. Las reglas de asignación/resolución fundamentan el dominio; el procedimiento administrativo de alta es concreción explícita del CU. Sin contradicción funcional esencial detectada. N11 no y N12 permiten conservar correspondencia existente o incertidumbre conocida; N22 impide comunicarla como completa si no está acreditada. No nueva identidad por desconocimiento ni sobrescritura de perfil aparecido tras confirmar.

### 10.1. Criterios CU

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar identidad y definición inicial permitida de un perfil específico. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema solicita, precisa, confirma y recibe resultados desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1: Actor canónico administrativo con autorización específica de identidad, contenido y alcance. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin Actor secundario confirmado; Empresas de uso futuro no participan por su sola existencia. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Configuracion, Empresa, Tipo y Auditoria no se convierten en Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue Usuario, función administrativa, Rol, Permiso e identidad funcional del perfil. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | CU-023 asigna, CU-052 particulariza opciones, CU-076/077 mantiene valores; ninguno registra esta identidad nueva. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Un objetivo de registro; sin CU por valor, propiedad o Empresa. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Definición inicial dentro del alta; fuera asignación, mantenimiento, clonación y ciclo de vida completo. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita identidad, contenido permitido, general pertinente y responsabilidades ajenas. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: necesidad sustentada de registrar un perfil específico inicia solicitud e identificación. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto verificable previo; autorización, novedad y admisibilidad se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: contexto, propuesta inicial, admisibilidad, correspondencia, confirmación, revalidación y registro. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: mismo perfil ya registrado y no confirmación distintos de nueva alta. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: falta de contexto o autorización e inadmisibilidad impiden; incertidumbre de identidad no autoriza crear. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: nuevo perfil, referencia existente, no confirmación, impedimento y límites de conservación. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | N11/N12/N22 distinguen identidad nueva de correspondencia suficiente o límite conocido. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 refiere RN-CFG/ORG/SEG/AUD desde DOM-002 sin inventar normas físicas de identidad. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-ORG-002 asigna; RF-CFG-001/002/004 resuelve, conserva y limita. El CU concreta procedimiento administrativo. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | Sin PRC nuevo para completar una cadena ni proceso técnico confundido con objetivo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | DOM-003: general 1, perfil específico, cero o múltiples Empresas y fallback por ausencia. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: histórico funcional independiente de Auditoria; no Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | N23/N24/N26/N29 comunican resultados, sin envío de Notificacion automática impuesto. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.275–26.276 justifica selección por carencia y desarrollo independiente. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Referencias explican aportación y límite, sin duplicar íntegramente fuentes responsables. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Association de interacción distinta de asignación Empresa–Configuracion o dependencia funcional. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Asignación posterior y otros prerrequisitos no se convierten automáticamente en relación UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association administrativa tiene interacción externa real; sin enlaces decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin frameworks, tablas, endpoints, clases, códigos físicos o transacciones impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | H4-CFG-001 y ficha Clase 21 son apoyo histórico; prevalece DOM/RF/RN vigente. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Sin traslado de empresa_id, JSON, métodos o cardinalidades históricas al nuevo objetivo. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7 permiten comprender registro y resultados sin consultar versiones antiguas. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil, sin UCD individual artificial. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-077 justificado por identidad/correspondencia, controles, confirmación/revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS-000 §§5/6.1 reevaluado: sin colaboración temporal adicional suficientemente definida que aporte valor ahora. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | No DS automático; ausencia no fundamentada sólo en no existir sistema externo. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Sin nodo por parámetro o fragmento textual; controles con granularidad funcional. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU reutiliza Actor canónico Administrador del Sistema con Documentation exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU exige reutilizar Use Case/Association en futuras vistas, sin duplicarlos. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Textos CU/Association coinciden con guía; Documentation DA conforme en fav(9).xmi. Vista CU aún no acreditada. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera versión previa a consolidar; no mantenimiento de un CU ya consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU refleja CU-078 Consolidado y guía CU con futura vista temática independiente. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida en §26.279 antes de primera consolidación 1.0 en §26.280; NOM-001 y ARQ aplicados. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Configuracion específica, elemento asociado y por defecto; nombres funcionales sin referencias auxiliares visibles. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | No queda cuestión funcional esencial abierta; imagen pendiente es evidencia material, no regla aún inventada. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad documental y responsabilidades estables; futura evolución preserva origen, fundamento e histórico. |

### 10.2. Comprobaciones específicas

| Nº | Aspecto | Evaluación | Evidencia |
| --- | --- | --- | --- |
| 1 | Perfil específico | Conforme | N03/N08: identidad distinta de general 1 y finalidad sustentada. |
| 2 | Contexto inicial | Conforme | N05/N06: general, significado, reglas y referencias esenciales conocidos. |
| 3 | Definición permitida | Conforme | N07–N09: contenido inicial admitido sin editabilidad universal. |
| 4 | Ausencia y cero/falso | Conforme | CU §2/N08: ausencia admitida distinta de valores legítimos. |
| 5 | Sin copia íntegra | Conforme | N05/N07: no duplicar toda general o exigir cantidad arbitraria de valores propios. |
| 6 | Nueva identidad sustentada | Conforme | N10/N11: nombre o resultado efectivo no basta para identidad o duplicación. |
| 7 | Correspondencia existente | Conforme | N12/N22: sólo resultado suficiente referencia perfil existente sin editarlo. |
| 8 | Identidad incierta | Conforme | N11 no/N12/N22 no: no alta por desconocimiento, comunicar límite. |
| 9 | Cero Empresas | Conforme | DOM-003 §12.2/N18: no exige asignación inmediata o exclusividad. |
| 10 | Asignaciones independientes | Conforme | CU §2: no cambiar Empresas; CU-023 conserva su objetivo. |
| 11 | Opciones de Tipo | Conforme | CU-052 conserva mantenimiento contextual; sin clonación o invocación implícita. |
| 12 | Coherencia conjunta | Conforme | N08/N09: no aplicar sólo piezas aceptables de un conjunto incompatible. |
| 13 | Habilitación expresa | Conforme | RF-CFG-004/RN-CFG-008: no volver opcional todo el proyecto. |
| 14 | Valores por defecto | Conforme | N08/N18: referencias no crean relaciones funcionales o concesiones. |
| 15 | Garantía del Rol | Conforme | RN-SEG-002 pertinente, aptitud y garantía sin migración masiva. |
| 16 | Confirmación concreta | Conforme | N13–N15: identidad, contenido, origen y alcance antes de decidir. |
| 17 | Revalidación de novedad | Conforme | N16/N17: perfil aparecido tras confirmar impide esa alta; no sobrescritura. |
| 18 | Histórico funcional | Conforme | N19/N20: independiente de Auditoria y de resolver hoy general. |
| 19 | Resultados acreditados | Conforme | N22–N30: éxito, correspondencia, límites, no confirmación e impedimento diferenciados. |
| 20 | Contraste material completo | Conforme | Imagen (1) y fav(9).xmi contrastados conjuntamente, sin diferencias; Documentation de Fin acreditada por XMI, recorridos por imagen. |

### 10.3. Revisión global de gobierno

| Nº | Aspecto | Evaluación | Evidencia |
| --- | --- | --- | --- |
| 1 | Propósito | Conforme | Registro delimitado de identidad y definición inicial. |
| 2 | Alcance | Conforme | Sin asignación, edición de otros perfiles, clonación o ciclo de vida completo. |
| 3 | Estructura | Conforme | Cabeceras, índices y guías subordinadas completos. |
| 4 | Coherencia interna | Conforme | Identidad, propuesta, controles, alternativas y postcondiciones concordantes. |
| 5 | Coherencia externa | Conforme | DOM/RF/RN vigentes y fronteras CU-023/052/076/077 contrastadas. |
| 6 | Referencias | Conforme | Respaldo de resolución/asignación distinto de concreción del procedimiento de alta. |
| 7 | Enlaces y rutas | Conforme | Enlaces locales y anclas de fuentes/guías verificados; revisión circunscrita a esta unidad. |
| 8 | Dependencias | Conforme | Reglas esenciales desconocidas impiden alta; sin actuaciones externas presumidas. |
| 9 | Terminología | Conforme | Por defecto y nombres funcionales; referencias auxiliares sólo documentales. |
| 10 | Pendientes | Conforme | Material y revisión cerrados; futura vista CU conserva pendiente independiente. |
| 11 | Ejemplos | Conforme | Instructor/Centro/recursos/Rol son referencias, no hechos creados. |
| 12 | Estado | Conforme | CU/DA/guía DA 1.0 Consolidados; guía CU 0.1 En elaboración. |
| 13 | Versión | Conforme | Primera consolidación 1.0 tras fase En revisión diferenciada y revisión material completa. |
| 14 | Fecha de revisión | Conforme | 2026-10-20, creación preservada. |
| 15 | Trazabilidad | Conforme | §§26.275–26.280 trazan selección, desarrollo, contraste, corrección, revisión y cierre. |
| 16 | Adecuación normativa | Conforme | ARQ §21.18 y NOM/CU/DA/DS aplicados; criterios visuales 35/38/39 completados con imagen. |
| 17 | Estructura activa | Conforme | CU-09 y DA 04, guías por tipo; no nuevo paquete documental o UML. |


### 10.4. Cierre material y primera consolidación

**Primera consolidación 2026-10-20 (§26.280):** CU-078, DA-077 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.279), contraste estructural cerrado (§26.278), revisión visual completada y dictamen formal/global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36); resueltos los pendientes 35/38/39. Veinte comprobaciones específicas y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática útil pendientes. DS evaluado sin nuevo identificador.

**Contraste material completo:** revisada visualmente DA-077 — Registrar una Configuracion específica(1).jpg junto a fav(9).xmi. Imagen legible, acciones y decisiones identificables, guardas visibles, ramas de identidad nueva o correspondencia, no confirmación e impedimentos distinguibles. Cruces con puentes diferenciados de conexiones; dos convergencias y cuatro comunicaciones terminales hacia el mismo Fin se siguen sin ambigüedad relevante. Coincide con la fuente y estructura de 30 nodos, dos particiones, 36 flujos, siete decisiones, dos Merge y 14 guardas, sin ajustes pendientes.

La Documentation no tiene que aparecer dibujada en la imagen: la de Fin y la de los demás elementos queda comprobada en el XMI. La imagen acredita legibilidad y recorridos; el XMI acredita Documentation, tipos, pertenencias, extremos y guardas. La omisión de Fin de fav(8).xmi ya se resolvió en fav(9).xmi y no se vuelve a exigir esa corrección. El fallo previo de disponibilidad de la imagen queda superado al leer correctamente el archivo (1); el sufijo automático no constituye error documental.

Evidencias: imagen sha256 `35b0d960d8aa8dd6f53ededdbb4d061f8fc30b347a43e097a9d637c40afa9df8`; fav(9).xmi sha256 `fd633f2d365c6316fda4ab5174152169e619bfb9c3205b768a41e2cc57e4deed`. Contraste circunscrito a DA-077; no revisión integral de los restantes diagramas del XMI.

Sin cambio funcional o UML adicional durante este cierre. Los estados y pendientes anteriores quedan como histórico sustituido por este dictamen. CU-023 mantiene asignaciones, CU-052 opciones de Tipo y CU-076/077 valores de perfiles existentes; sus estados y contenidos no cambian. RF-000/DOM-002 siguen 0.9 En revisión. Sin clases, atributos, métodos, tablas, datos de carga o implementación; DC-031 pausado.
