# CU-064 — Registrar un LugarExamen

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Se conserva el estado de la base; no se acredita una nueva ejecución SQL ni una revisión material del modelo.

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-064 — Registrar un LugarExamen |
| **Identificador** | CU-064 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-11-22 |
| **Descripción** | Permite al Gestor autorizado registrar una identidad funcional reutilizable de lugar de examen, con información y alcance suficientes, sin duplicar lugares existentes, confundirla con Centro o lugar de práctica ni acreditar aptitud universal o asignación a una convocatoria o alumno. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · DOM-001 · DOM-002 · DOM-003 · RF-000 · CU-016 · CU-055 · CU-056 · CU-057 · CU-058 · CU-062 · CU-063 · CU-064 · DA-063 |
| **Dependencias** | DOM-001 LugarExamen/§5.6 · DOM-003 §§8.27/9.13 · RN-CEN-004/006 · RF-CEN-005/RN-CEN-005 como frontera de adecuación contextual · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | LugarExamen, identidad funcional, localización, reutilización, equivalencia, alcance, histórico |

---

## Índice


- [Trazabilidad con LugarExamen y su persistencia — 2026-11-22](#trazabilidad-con-lugarexamen-y-su-persistencia--2026-11-22)
- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas y límites](#5-alternativas-y-límites)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión formal y global y primera consolidación](#9-revisión-formal-y-global-y-primera-consolidación)
  - [9.1. Criterios de CU-000 §25](#91-criterios-de-cu-000-25)

---

## 1. Objetivo y selección

Conservar una identidad funcional reutilizable de LugarExamen con información suficiente para distinguirla, localizarla o referenciarla e interpretar su función y alcance, mediante registro autónomo de un lugar nuevo o reconocimiento de un equivalente completo ya conservado.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor bajo autorización específica de registro y alcance real |
| Actores secundarios | Ninguno confirmado |
| Resultados | Lugar nuevo o equivalente completo y alcance conservados; límites de conservación; registro impedido |

Selección en inventario §26.176 e inicio §26.177. DOM-001 y DOM-003 definen identidad funcional reutilizable; CU-062/CU-063 excluyen alta de lugares. El procedimiento de registro es concreción trazable de cobertura, no una secuencia ni Actor expresamente establecidos por esas fuentes. RF-CEN-005 regula adecuación para una actividad concreta, no impone por sí solo el alta. Sin RF o PRC específico inventado. Gestor canónico conforme a CU-000 §9.5 bis.

## 2. Alcance y fronteras

Una propuesta de alta de un LugarExamen en un alcance verificable. Información suficiente sobre identidad funcional, localización o referencias significativas y contexto, con procedencia y condiciones conocidas cuando sean pertinentes. No se exige convocatoria, Acta o AlumnoActa previos para registrar autónomamente la identidad reutilizable.

Centro, LugarPractica y LugarExamen son funciones diferentes aunque compartan espacio físico. No crear un LugarExamen por cada convocatoria o alumno, ni convertir automáticamente Centro o LugarPractica en lugar de examen. No imponer una clase genérica Lugar, jerarquía edificio/sala, código global, coordenadas, aforo, domicilio postal o conjunto universal de campos. El detalle necesario depende del lugar y su contexto, sin admitir una identidad esencialmente indeterminada.

Coincidencia de nombre o dirección no acredita equivalencia completa; lugares homónimos o diferentes dentro de una misma localización deben distinguirse. Equivalencia requiere identidad funcional, contexto, referencias significativas y alcance realmente conservados. No deduplicar globalmente por etiqueta ni fusionar funciones distintas por coincidencia física. Identidad ya existente con información incompleta, antigua o diferente remite a mantenimiento responsable; no duplicar, completar o corregir silenciosamente dentro del alta. Ausencia conocida no equivale a información desconocida.

Empresa y Centro intervienen sólo cuando correspondan al alcance y fuentes reales. Autorización se valora para actuación y contexto concretos, incluidas Empresas pertinentes; no titularidad obligatoria, dependencia universal, acceso entre todas las Empresas ni propiedad jurídica inferidos. Los registros sólo se consultan o comunican en el alcance permitido; no revelar información ajena para justificar equivalencia.

Registro no acredita oficialidad, autorización, disponibilidad, capacidad suficiente o adecuación para cualquier Examen. RF-CEN-005/RN-CEN-005 mantiene la comprobación para la actividad concreta, con organismo, convocatoria, clasificación del Examen, ámbito y demás condiciones aplicables. Conservar una condición conocida no demuestra su satisfacción para usos futuros. No se exige esa validación completa de uso al alta autónoma ni se afirma aptitud por omisión de información. Clasificación del Examen mediante Tipo no se convierte en clasificación obligatoria de LugarExamen.

Direcciones, teléfonos y correos múltiples podrán asociarse conforme al modelo transversal; no se impone uno único ni los tres tipos en cada lugar. Este CU no incorpora el registro autónomo de contacto (CU-058), Documento/relación documental (CU-055/CU-056) o Enlace (CU-057). Referencias ya pertinentes pueden apoyar identificación y procedencia sin absorber esos objetivos. Contacto no acredita verificación, consentimiento ni autorización para comunicar.

Tipo sólo si alguna clasificación realmente procede: significado general, rama/anclaje y opciones admitidas según RF-CFG-005/RN-CFG-009, con agrupadores, hojas u otros nodos cuando el contexto los admita. Opciones compatibles ampliables por catálogo/reglas sin código por opción; etiquetas repetidas en ramas distintas mantienen identidad contextual y no duplican opción dentro del mismo ámbito de selección. Sin catálogo fijo de clases de lugar, profundidad universal o nuevas capacidades por añadir una etiqueta.

Fuera actualización, baja, sustitución o fusión de lugares existentes; designación/cambio de lugares oficiales de convocatoria (CU-062/CU-063); lugar previsto de Acta; lugar asignado/efectivo de participación individual (CU-016); adecuación completa para actividad concreta; reservas, ocupación, disponibilidad, asignación de recursos y desplazamientos; alta de Centro/LugarPractica; permisos/políticas ausentes, comunicaciones, clases y persistencia. Registro no cambia usos anteriores, convocatorias, participaciones o Resultados. No include/extend por contexto compartido. Resto del candidato «Gestionar lugar de examen» conserva seguimiento independiente.

## 3. Disparador y precondiciones

Gestor solicita registrar un LugarExamen y precisa su identidad funcional, localización/referencias, contexto e información pertinente al alcance.

La propuesta identifica un lugar candidato y un ámbito que permitan iniciar comprobaciones. Autorización, suficiencia, identidad, admisibilidad y equivalencia se verifican en flujo, no se presuponen por aportar nombre o dirección. Referencias o condiciones esenciales desconocidas no se fabrican para habilitar recorrido. No se exige una convocatoria o participante concretos ni la acreditación universal de futuros usos.

## 4. Flujo principal

1. Gestor solicita registro. Sistema identifica ámbito y contexto y comprueba autorización específica.
2. Gestor precisa lugar, localización/referencias y alcance. Sistema recupera reglas, referencias y lugares existentes en el alcance permitido y comprueba suficiencia esencial.
3. Sistema contrasta identidad funcional y antecedentes; diferencia homónimos, lugares en la misma localización y coincidencia física con otras funciones. Comprueba identidad inequívoca y valora admisibilidad conjunta como alta nueva o equivalente completo, sin completar/corregir un registro existente ni acreditar aptitud para uso concreto.
4. Si existe equivalente completo conservado, conserva trazabilidad sin duplicación. Si propuesta nueva admisible, revalida identidad, información, antecedentes, autorización y alcance antes de crear; aparición de equivalente, cambio esencial o indeterminación impide propuesta anterior sin duplicar, sobrescribir o ampliar alcance.
5. Sistema registra identidad funcional nueva, conserva información/procedencia y alcance exigibles y preserva antecedentes e histórico. Reúne nuevo/equivalente, comprueba conservación y comunica identidad y alcance o sus límites. Impedimento conserva motivo permitido y se comunica sin alta ficticia ni modificación silenciosa de registros anteriores.

La solicitud y precisión expresan voluntad de alta dentro de la propuesta valorada. No se añade confirmación independiente: no se sustituye información de identidad existente ni se decide asignación o autorización de uso. Una propuesta distinta tras cambio esencial requiere valoración propia; no queda autorizada por la solicitud anterior. Sin bucle, espera o cancelación posteriores definidos.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Autorización ausente o indeterminada | Impedir y comunicar sólo información permitida |
| Identidad, localización/referencia o alcance esenciales insuficientes | No registrar identidad ficticia ni suponer ausencia conocida |
| Mismo nombre o dirección con identidad funcional diferente | Distinguir por contexto y referencias suficientes; sin fusión por etiqueta |
| Mismo espacio físico como Centro o LugarPractica | Mantener diferencia funcional sin conversión o equivalencia automática |
| Mismo LugarExamen usado por varias convocatorias | Reutilizar identidad, sin otro registro por convocatoria o alumno |
| Equivalente completo ya conservado | Conservar trazabilidad y comunicar alcance permitido sin duplicación |
| Identidad existente con datos incompletos o distintos | Remitir al objetivo de mantenimiento, sin alta duplicada o corrección silenciosa |
| No hay uso académico concreto | Alta autónoma posible si identidad, información y alcance son suficientes; no aptitud universal inferida |
| Cambio esencial o equivalente surgido antes de crear | Impedir propuesta anterior sin duplicar, ampliar o sobrescribir |
| Conservación parcial, fallida o indeterminada | Comunicar alcance conocido y límites sin afirmar completitud o reversión automática |

## 6. Postcondiciones e histórico

Con conservación exigible acreditada, queda identificado LugarExamen nuevo o equivalente completo con información, procedencia, alcance e histórico/trazabilidad exigibles. No se deducen oficialidad, aptitud universal, reserva o asignación a convocatoria, Acta o alumno.

Impedimento conserva motivo permitido sin completar, modificar, fusionar o reparar registros existentes. Parcialidad/fallo/indeterminación esenciales no acreditan registro completo, ausencia absoluta de efectos o rollback. Se conserva lo válido conocido y se comunican límites; un fallo de comunicación no borra una conservación válida. Histórico funcional independiente de Auditoria; no modificar usos previos o sus fundamentos desde la información actual.

## 7. Fuentes y representación UML

DOM-001, LugarExamen y §5.6, y DOM-003 §§8.27/9.13 fundamentan identidad funcional, reutilización y separación de previsión/uso oficial/participación. RN-CEN-004/006 para coincidencia física sin fusión funcional. RF-CEN-005/RN-CEN-005 delimitan adecuación contextual de uso, no se citan como mandato expreso de alta. DOM-003 §3.7 para contacto transversal. RN-SEG-001/CU-000 §9.5 bis para autorización y Gestor; RN-AUD-001/002/003 para histórico/trazabilidad. RF-CFG-005/RN-CFG-009 sólo cuando Tipo proceda. CU-016/055/056/057/058/062/063 delimitan participación, documentación/contacto y condiciones de convocatoria. No Actor expreso, PRC o integración externa de registro inventados.

Actor **Gestor**, Use Case **Registrar un LugarExamen**, Association sin nombre. Sin Actores secundarios, include, extend o generalización confirmados. Códigos documentales fuera de nombres/Documentation funcionales.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado registrar una identidad funcional reutilizable de lugar de examen, con información y alcance suficientes, sin duplicar lugares existentes, confundirla con Centro o lugar de práctica ni acreditar aptitud universal o asignación a una convocatoria o alumno.

**Documentation exacta de la Association Gestor → Registrar un LugarExamen:**

> Gestor solicita y precisa el registro de un lugar de examen bajo autorización específica y recibe la identidad y alcance conservados o sus límites, sin adquirir autorización general de uso ni asignar el lugar a una convocatoria o alumno.

DA-063 útil por suficiencia, contraste de identidad funcional, admisibilidad/equivalencia, revalidación y conservación efectiva. Dos particiones Gestor/Sistema, sin concurrencia, espera o cancelación definida.

DS evaluado según DS-000 §§5/6.1: solicitud/precisión, controles y conservación quedan ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No se ejecuta validación de uso ni asignación a convocatorias desde este registro; no inventar servicio geográfico, organismo, proveedor o portal para lifelines. Ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin identificador reservado; UCD diferido a futura vista temática útil.

Fuente CU en CU-08-recursos-logistica y DA en 03-planificacion-y-recursos por registro de ubicación funcional reutilizable; no conserva actuación académica particular. Guías por tipo. Rutas en inventario §26.177; carpetas existentes sin renumerar ni cambiar paquetes/modelos de Visual Paradigm.

## 8. Aceptación y estado

Comprobar autorización y alcance; identidad funcional y localización/referencias suficientes; diferencia de Centro/LugarPractica, homónimos y registros reutilizables; admisibilidad como alta sin eludir mantenimiento; equivalencia completa y revalidación antes de crear; información/procedencia, alcance e histórico realmente conservados. Sin aptitud universal, asignación de uso o alteración de antecedentes inferidas.

**Primera consolidación 2026-10-15:** CU-064, DA-063 y guía DA pasan a **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU: revisión documental completada, **0.1 — En elaboración**, con materialización/contraste en futura vista temática pendientes. Contraste material previo cerrado; sin correcciones pendientes en Visual Paradigm para DA-063 y sin nuevo DS.

## 9. Revisión formal y global y primera consolidación

Revisión formal y global completada el 2026-10-15 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. CU-064, DA-063 y guía DA se guardaron previamente en 0.1 En revisión, diferenciando esta fase de la primera consolidación.

Se contrastaron propósito, alcance, estructura, coherencia interna y entre fuentes/guías, dominio, requisitos y reglas, referencias, rutas y enlaces afectados, terminología, fechas, versiones, estados, trazabilidad y pendientes. DOM-001 LugarExamen/§5.6, DOM-003 §§3.7/8.27/9.13 y RN-CEN-004/006 sustentan identidad reutilizable y diferenciación funcional. RF-CEN-005/RN-CEN-005 regula adecuación para actividad concreta y no se presenta como requisito expreso de alta. RN-SEG-001 y RN-AUD-001/002/003 fundamentan autorización e histórico. RF-CFG-005/RN-CFG-009 sólo cuando una clasificación proceda; sin rama o lista universal de tipos de lugar inventada.

Se conserva separación frente a CU-016/062/063 y CU-055/056/057/058: alta autónoma distinta de participación, condiciones de convocatoria y registro autónomo de Documento, relación, Enlace o contacto. No se obliga a invocar otros casos por compartir contexto. Equivalencia exige identidad, contexto, información y alcance realmente conservados; identidad existente que requiere mantenimiento no se duplica ni corrige mediante alta. Revalidación precede creación; registro no acredita aptitud universal, designación oficial, reserva o asignación. Histórico funcional independiente de Auditoria; conservación parcial no acredita completitud ni reversión automática.

El cierre material de §26.180 y DA-063 §4.3 se conserva como evidencia de la fase anterior: 26 nodos, dos particiones, 32 flujos, siete decisiones, dos Merge y catorce guardas. Esta revisión no modifica nombres, Documentation, tipos, pertenencias, extremos o guardas, ni afirma un nuevo contraste de adjuntos. Se corrigen el orden del índice de DA y su guía y la repetición del resumen de estado. Las revisiones materiales anteriores quedan como antecedentes, sustituidos en sus pendientes por §4.3 y este cierre.

DS reevaluado sin colaboración temporal adicional suficientemente definida que aporte claridad ahora; sin nuevo identificador. La ausencia de sistemas externos no excluye por sí sola un DS. Se reevaluará si aparecen mensajes relevantes entre responsabilidades. Guía CU revisada documentalmente, con Gestor y Documentation canónicos: continúa 0.1 En elaboración porque la materialización y contraste de Use Case y Association en futura vista temática útil siguen pendientes. No se acredita esa realización ni se crea UCD individual aislado.

Sin pendientes esenciales que impidan la primera consolidación del CU, DA y guía DA. El mantenimiento restante de lugares, la adecuación contextual y los usos posteriores conservan objetivos propios. Fuentes normativas mantienen sus estados actuales; no se inicia modelo de clases, datos o implementación.

### 9.1. Criterios de CU-000 §25

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: alta autónoma de identidad funcional reutilizable. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3: Gestor externo solicita y precisa el registro. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 y CU-000 §9.5 bis: Gestor bajo autorización específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §§1/7: sin actores secundarios; lugares, organismos y referencias son sujetos o fuentes. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7 y guía CU: sólo Actor Gestor; sin actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§2/3: papel de gestión y autorización efectiva diferenciados; RN-SEG-001. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §§2/7: CU-016/062/063 gestionan participación o convocatoria; CU-055 a CU-058 conservan objetivos transversales. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §§1/2: registro autónomo reutilizable, no paso trivial extraído de participación. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: mantenimiento, adecuación y asignación conservan objetivos propios. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: una propuesta de alta, con fronteras explícitas. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA N01/N02: solicitud inicia el registro. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: candidato y ámbito iniciales; autorización y suficiencia se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: solicitud, precisión, contraste, revalidación y conservación ordenados. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: equivalente completo reutilizado sin duplicación. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: insuficiencia, ambigüedad, inadmisibilidad y cambio esencial impiden; conservación parcial comunica límites. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: nuevo/equivalente, impedimento y límites acordes con lo conservado. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados completos, limitados e impedidos distinguibles. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-CEN-004/005/006, RN-SEG-001 y RN-AUD-001/002/003 contrastadas en DOM-002. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §§1/7: RF-CEN-005 contextual, no mandato expreso de alta; RF-CFG-005 sólo si Tipo procede. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: sin PRC específico inventado; procedimiento presentado como concreción trazable. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §§2/7: DOM-001 y DOM-003 distinguen LugarExamen de Centro/LugarPractica y de usos concretos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: histórico funcional independiente de Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §§4–6 y DA N21/N22/N25: comunicación de alcance, límites o impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.176 e inicio §26.177, dominio y fronteras explican cobertura. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias puntuales, sin copiar íntegramente fuentes normativas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §§2/7: compartir contexto no crea relación UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §7: no se define relación include. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no se define relación extend. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2: registro y uso posterior no se convierten en dependencia UML obligatoria. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: Association Gestor–Use Case suficiente; sin enlaces decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin frameworks, clases técnicas o persistencia anticipados. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §§1/7: revisión fundamentada en fuentes activas; ninguna regla importada del histórico. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: Actor canónico vigente, sin incorporar identificadores históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: objetivo autosuficiente con fuentes activas. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil, sin UCD individual artificial. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA justificado por decisiones, revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS reevaluado según DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: ausencia actual de DS justificada por valor adicional insuficiente. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: texto funcional no implica Actor o clase por cada concepto. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: reutilizar Gestor canónico; materialización futura no acreditada. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: crear o reutilizar Use Case y Association sin duplicación; contraste futuro pendiente. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU pasos 1–3: Documentation funcional coincidente y Actor canónico conservado. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | README CU: fila CU-064 e informe de cierre actualizados. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Cabecera y registro de revisión: 0.1 En revisión guardada antes de 1.0 Consolidado. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §§2/7: nomenclatura LugarExamen, Gestor, Tipo e histórico coherente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial; materialización CU futura expresamente separada. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§6/7: identidad y responsabilidad conservadas para evolución posterior. |

## Trazabilidad con LugarExamen y su persistencia — 2026-11-22

| Persistencia | Elemento de origen | Fuente responsable |
|---|---|---|
| lugares_examen | Clase LugarExamen; perfil vigente de 25 atributos, con cinco colecciones derivadas | DC-020 §16 |
| lugares_examen_equipamientos | Asociación equipamientoDeclarado entre LugarExamen y Tipo, N:M | DC-020; no clase nueva |
| alumnos_acta_convocatorias.lugar_examen_id | Asociación lugarExamen entre AlumnoActaConvocatoria y LugarExamen | DC-020/DC-012 |
| actas.lugar_examen_previsto_id | Asociación lugarExamenPrevisto entre Acta y LugarExamen | Decisión funcional de 22/11/2026; ampliación DC-020 |

Las referencias de navegación clase–ERD y ERD–clase representan la misma correspondencia. No duplican asociaciones UML ni claves externas. CU-064 y DA-063 justifican el registro y la reutilización; CU-009 la previsión inicial; CU-061/DA-060 su mantenimiento; CU-016/PRC-006 la participación individual.

El registro autónomo y la reutilización ya forman parte del recorrido. La creación de las tablas no añade nodos o flujos, no requiere un DA por tabla ni justifica una nueva clase de equipamientos. Las características y el equipamiento declarados se conservan dentro de la información del lugar según DC-020; no certifican disponibilidad o adecuación. Las decisiones de previsión y participación corresponden a sus casos propios. No se exige un catálogo previo exhaustivo.
