# CU-065 — Registrar un LugarPractica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-065 — Registrar un LugarPractica |
| **Identificador** | CU-065 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Permite al Gestor autorizado registrar una identidad funcional reutilizable de lugar de práctica con información y alcance suficientes, sin duplicar lugares existentes, crear localizaciones específicas innecesarias cuando basta el Centro ni acreditar aptitud universal, asignación o utilización efectiva. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-004 · PRC-011 · CU-009 · CU-011 · CU-014 · CU-055 · CU-056 · CU-057 · CU-058 · CU-064 · CU-065 · DA-064 · DC-022 |
| **Dependencias** | DOM-001 LugarPractica/§5.6 · DOM-003 §§3.7/9.11/9.12 · RF-CEN-004/RN-CEN-004/006 · RN-PRA-018 · RF-CEN-005/RN-CEN-005 como frontera de adecuación contextual · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | LugarPractica, localización específica, Centro, identidad funcional, reutilización, equivalencia, histórico |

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
- [9. Revisión formal y global y primera consolidación](#9-revisión-formal-y-global-y-primera-consolidación)
  - [9.1. Criterios de CU-000 §25](#91-criterios-de-cu-000-25)

---

## 1. Objetivo y selección

Conservar una identidad funcional reutilizable de LugarPractica con información suficiente para distinguirla, localizarla o referenciarla e interpretar su función y alcance. El registro autónomo permite crear un lugar nuevo admisible o identificar un equivalente completo ya conservado, sin duplicarlo.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor bajo autorización específica de registro y alcance real |
| Actores secundarios | Ninguno confirmado |
| Resultados | Identidad nueva o equivalente completo y alcance conservados; límites de conservación; registro impedido |

Selección y delimitación en inventario §26.182; inicio de esta unidad en §26.183. DOM-001, DOM-003 y DC-022 confirman identidad reutilizable y contextos de utilización. CU-014/PRC-004 gestiona realización y ubicación aplicables; CU-011/PRC-011 asigna recursos. Ninguno asume por ello el alta autónoma general de la identidad del lugar. Procedimiento y Actor son concreción trazable de cobertura, no una secuencia de alta ni Actor expresamente establecidos por esas fuentes. Gestor canónico según CU-000 §9.5 bis; sin RF, RN o PRC específicos inventados.

## 2. Alcance y fronteras

Una propuesta de alta de LugarPractica en un alcance verificable. Precisa identidad funcional, localización o referencias significativas, contexto e información suficiente para interpretar su función específica, con procedencia y condiciones conocidas cuando sean pertinentes. No exige Acta, ActaPractica, TramoActaPractica o AlumnoActa previos. Registrar una identidad no crea ninguno de esos contextos.

El Centro aplicable al Acta constituye la referencia habitual de ubicación del curso. No procede fabricar LugarPractica para descomponer un Centro en aulas, salas o espacios internos elegidos operativamente cuando esa referencia ya basta. El alta requiere una necesidad funcional de localización propia distinguible; puede prepararse autónomamente para usos posteriores, sin exigir una realización concreta ni convertir esa necesidad en aptitud acreditada para una actividad.

LugarPractica, Centro, LugarExamen y BuqueBase conservan funciones distintas aunque compartan espacio físico. No convertir automáticamente una función en otra ni crear lugar por cada práctica, alumno o realización. Son admisibles localizaciones marítimas, portuarias, terrestres, temporales, externas u otras sustentadas por contexto; no se impone una dirección postal, coordenadas, aforo, código global, jerarquía edificio/sala o conjunto universal de campos. El detalle debe bastar para interpretar esta identidad sin indeterminación esencial.

Coincidencia de nombre, dirección o espacio no prueba equivalencia funcional completa. Diferenciar homónimos y lugares distintos en una misma localización mediante contexto y referencias suficientes. Equivalencia exige misma identidad, información y alcance realmente conservados; no deduplicar globalmente por etiqueta. Identidad existente con datos incompletos, antiguos o distintos requiere mantenimiento responsable; no duplicar para completarla, corregirla, reactivarla o fusionarla silenciosamente. Ausencia conocida no equivale a desconocimiento.

Empresa y Centro intervienen cuando correspondan al contexto real, sin pertenencia organizativa ni titularidad jurídica universales. Autorización se comprueba para actuación y alcance concretos; ser Gestor no concede acceso global entre Empresas. Consultar y comunicar sólo lo permitido, sin revelar información ajena para justificar equivalencia.

RF-CEN-005/RN-CEN-005 mantiene adecuación para actividad concreta: clasificación de Practica, periodo, capacidad, disponibilidad, restricciones, instalaciones, recursos, seguridad y autorizaciones cuando sean pertinentes. Alta no demuestra satisfacción de esas condiciones ni exige una comprobación universal de usos futuros. Conservar una condición conocida no acredita aptitud universal. Tampoco registra reserva, asignación, comunicación administrativa previa o utilización efectiva.

Tipo clasifica la naturaleza únicamente cuando proceda. RF-CFG-005/RN-CFG-009 exige significado general, rama/anclaje y opciones admitidas según reglas aplicables al elemento asociado, con agrupadores, hojas u otros nodos cuando estén admitidos. No se recuperan ramas, códigos, niveles u obligatoriedades históricas fijas. Opciones compatibles pueden ampliarse por catálogo/reglas sin código por etiqueta. Etiquetas repetidas en ramas distintas conservan identidad contextual; no duplicar opciones del mismo ámbito. Añadir un nodo no crea capacidades nuevas ni vuelve toda opción seleccionable.

Direccion, Email y Telefono múltiples pueden asociarse conforme al modelo transversal sin imponer contacto único o los tres mecanismos. Este caso no absorbe el registro autónomo de contacto CU-058, Documento CU-055, relación documental CU-056 o Enlace CU-057. Referencias pertinentes pueden apoyar identidad/procedencia sin ejecutar todos esos objetivos. Contacto conservado no prueba verificación, consentimiento o autorización de comunicación.

Fuera mantenimiento, retirada, sustitución o fusión de identidades existentes; gestión general de Centro/LugarExamen/BuqueBase; previsión en plantilla/Acta; adecuación completa para actividad concreta; disponibilidad, reserva y asignación CU-011; realización y localización efectiva CU-014; creación de tramos; comunicaciones administrativas, acreditación, permisos o políticas ausentes, datos e implementación. Registro no cambia planificaciones, ActaPractica, TramoActaPractica, participaciones o Resultados anteriores. No recupera ActaLugarPractica ni altera multiplicidades de DOM-003/DC-022. No include/extend por contexto compartido; mantenimiento restante conserva seguimiento propio.

## 3. Disparador y precondiciones

Gestor solicita registrar una identidad funcional de LugarPractica y precisa su localización o referencias, contexto y alcance.

Lugar candidato y ámbito permiten iniciar comprobaciones. Autorización, suficiencia, identidad, necesidad funcional del registro específico, admisibilidad y equivalencia se verifican durante el flujo; no se presuponen por indicar nombre, dirección o función de gestión. No se fabrican referencias, una práctica concreta o condiciones esenciales para continuar. Centro suficiente no obliga a registrar una identidad específica innecesaria.

## 4. Flujo principal

1. Gestor solicita registro. Sistema identifica ámbito y contexto del lugar y comprueba autorización específica.
2. Gestor precisa identidad, localización/referencias, función específica y alcance. Sistema recupera reglas, referencias y lugares existentes en el alcance permitido y comprueba suficiencia esencial.
3. Sistema contrasta identidad funcional y antecedentes, distinguiendo homónimos y coincidencia física con otras funciones. Comprueba identidad inequívoca y valora admisibilidad conjunta como alta nueva o equivalente completo, incluida la necesidad funcional de localización propia frente a una subdivisión interna innecesaria del Centro.
4. Ante equivalente completo conservado, Sistema conserva trazabilidad sin duplicación. Ante propuesta nueva admisible, revalida identidad, información, necesidad específica, antecedentes, autorización y alcance antes de crear. Cambio esencial, indeterminación o equivalente surgido impide aplicar la propuesta anterior.
5. Sistema registra nueva identidad funcional reutilizable, conserva información, procedencia y alcance exigibles y preserva identidades/usos anteriores. Reúne nuevo/equivalente, comprueba conservación y comunica identidad/alcance o límites. Impedimento conserva motivo permitido y se comunica sin alta ficticia o modificación silenciosa de lugares anteriores.

Solicitud y precisión expresan voluntad de alta dentro de la propuesta valorada. No se añade confirmación independiente por simetría con mantenimientos: no se sustituye identidad conservada ni se decide asignación o autorización de uso. Una propuesta distinta tras cambio esencial requiere valoración propia, sin ampliar silenciosamente la solicitud. No se define bucle, espera, cancelación o reversión posterior.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Autorización ausente o indeterminada | Impedir y comunicar sólo información permitida |
| Identidad, localización/referencias o alcance esenciales insuficientes | No registrar una identidad ficticia ni suplir desconocimiento con supuesta ausencia |
| Propuesta sólo identifica una subdivisión interna innecesaria del Centro | Impedir ese registro específico; no afirmar ausencia de ubicación ni modificar Centro |
| Necesidad autónoma de lugar específico antes de una realización | Registro posible si identidad, información y alcance son suficientes, sin inventar Acta o práctica concreta |
| Homónimo o misma localización con identidad funcional distinta | Distinguir por contexto; no fusionar por etiqueta o dirección |
| Coincidencia física con Centro, LugarExamen o BuqueBase | Conservar diferenciación funcional, sin conversión automática |
| Equivalente completo realmente conservado | Conservar trazabilidad y comunicar alcance permitido sin duplicación |
| Identidad existente con datos incompletos o distintos | Identificar mantenimiento responsable; no completar o corregir silenciosamente en el alta |
| Cambio esencial o equivalente surgido antes de crear | Impedir propuesta anterior sin duplicar, sobrescribir o ampliar alcance |
| Conservación parcial, fallida o indeterminada | Comunicar alcance conocido y límites sin afirmar completitud o reversión automática |

## 6. Postcondiciones e histórico

Con conservación exigible acreditada, identidad nueva o equivalente completo queda interpretable con información, referencias, procedencia, alcance e histórico/trazabilidad exigibles. No se deducen aptitud universal, disponibilidad, reserva, comunicación administrativa, asignación o uso efectivo.

Impedimento conserva motivo permitido sin crear localización innecesaria, completar, modificar, reactivar o fusionar lugares existentes. Parcialidad/fallo/indeterminación esenciales no acreditan registro completo, ausencia absoluta de efectos o rollback. Conservar lo válido conocido y comunicar límites no subsana un componente esencial ausente. Un fallo de comunicación no borra conservación válida. Histórico funcional independiente de Auditoria; información actual no reescribe usos anteriores.

## 7. Fuentes y representación UML

DOM-001 LugarPractica/§5.6, DOM-003 §§9.11/9.12 y DC-022 sustentan identidad reutilizable y función específica. RF-CEN-004/RN-CEN-004/006 diferencia funciones físicas coincidentes; RF-CEN-005/RN-CEN-005 contextual para uso, no mandato expreso de alta. RN-PRA-018 y PRC-004 §§7.9/8.8 conserva Centro suficiente y separa previsión, comunicación, asignación y uso efectivo. CU-009 prepara Acta, CU-011/PRC-011 asigna y CU-014 conserva realización: no se extraen sus pasos como CU obligatorios. RN-SEG-001 y CU-000 §9.5 bis fundamentan autorización/Gestor; RN-AUD-001/002/003 histórico/trazabilidad; DOM-003 §3.7 contacto transversal y RF-CFG-005/RN-CFG-009 clasificación contextual cuando proceda.

IFH-FAVM §§10.7/10.8 y fuentes H2 03-INVENTARIO-CLASES.md, 05-RELACIONES-PRINCIPALES.md §9.4 y Relaciones_Unificadas.md, bajo 99-historico/migracion-v2/, apoyan intención histórica de reutilización. No se recuperan ActaLugarPractica, claves, índices, ramas o obligatoriedades fijas; DC-022 §7.8 confirma evolución actual a contextos más precisos. Histórico como contraste, no autoridad. Sin nuevas reglas territoriales o técnicas derivadas de este alta.

Actor **Gestor**, Use Case **Registrar un LugarPractica**, Association sin nombre. No actores secundarios, include, extend o generalización confirmados. Referencias documentales fuera de nombres y Documentation funcionales.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado registrar una identidad funcional reutilizable de lugar de práctica con información y alcance suficientes, sin duplicar lugares existentes, crear localizaciones específicas innecesarias cuando basta el Centro ni acreditar aptitud universal, asignación o utilización efectiva.

**Documentation exacta de la Association Gestor → Registrar un LugarPractica:**

> Gestor solicita y precisa el registro de un lugar de práctica bajo autorización específica y recibe la identidad y alcance conservados o sus límites, sin asignarlo a una actividad ni acreditar su adecuación o utilización efectiva.

DA-064 útil por suficiencia, identidad, admisibilidad del registro específico, equivalencia, revalidación y conservación. Dos particiones Gestor/Sistema, sin concurrencia, espera o cancelación definida.

DS evaluado según DS-000 §§5/6.1: solicitud/precisión, controles y conservación quedan ordenados en DA sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar servicio geográfico, proveedor, organismo o portal para lifelines. Ausencia de sistema externo no excluye DS; reevaluar si aparecen mensajes relevantes entre responsabilidades. Sin identificador DS reservado. Elementos CU se materializarán en futura vista temática útil, sin UCD individual aislado.

Fuente CU en CU-08-recursos-logistica y DA en 03-planificacion-y-recursos; guías por tipo. Registro de localización reutilizable, no hecho académico particular. Carpetas existentes, sin renumerar o mover paquetes/modelos UML. Rutas completas en inventario §26.183 y guías.

## 8. Aceptación y estado

Comprobar autorización/alcance; identidad, localización/referencias y función específicas suficientes; Centro como referencia habitual sin lugares ficticios; diferenciación de Centro/LugarExamen/BuqueBase y homónimos; admisibilidad como alta sin eludir mantenimiento; equivalencia completa y revalidación antes de crear; información, procedencia, alcance e histórico realmente conservados. Sin aptitud universal, asignación, uso o alteración de antecedentes inferidos.

**Primera consolidación 2026-10-15:** CU-065, DA-064 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste en futura vista temática pendientes. Sin correcciones materiales pendientes en DA-064 ni nuevo DS.

## 9. Revisión formal y global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. CU-065, DA-064 y guía DA se guardaron previamente en 0.1 En revisión, diferenciando esta fase de la primera consolidación. Criterios literales con evidencia individual; no se presenta la revisión documental del CU como materialización futura ya realizada.

Comprobados propósito, alcance, estructura, coherencia interna y entre CU/DA/guías, fuentes responsables, referencias, rutas y enlaces afectados, dependencias, terminología, ejemplos, fechas, versiones, estados, trazabilidad y pendientes. Identidad específica reutilizable fundamentada en DOM-001 LugarPractica/§5.6, DOM-003 §§9.11/9.12 y DC-022. RF-CEN-004/RN-CEN-004/006 separa funciones físicas coincidentes; RF-CEN-005/RN-CEN-005 regula adecuación de uso y no se presenta como requisito expreso de alta. RN-PRA-018 y PRC-004 §§7.9/8.8 mantiene Centro como referencia habitual. RF-000 y DOM-002 conservan su estado 0.9 En revisión; la consolidación de esta unidad no modifica sus estados ni cierra globalmente esas familias.

Una propuesta de identidad funcional específica con información, localización o referencias, función y alcance suficientes. El registro autónomo puede preceder a Acta, ActaPractica o TramoActaPractica concretos. Centro suficiente no obliga a crear aulas/salas o identidades ficticias; una localización propia exige necesidad funcional distinguible. No pertenencia organizativa, titularidad jurídica, dirección postal, coordenadas, aforo, código global o conjunto universal de campos inferidos. Son posibles naturalezas marítimas, portuarias, terrestres, temporales o externas sustentadas por contexto, sin lista cerrada ni subclases anticipadas.

Gestor canónico bajo RN-SEG-001 para actuación y alcance real; papel de gestión no concede permiso universal o acceso entre todas las Empresas. Lugares, Centro, Practica, Buque o Administración son sujetos/fuentes sin interacción externa directa representada. Información sólo consultada o comunicada dentro del ámbito permitido. No segundo aprobador, Administrador obligatorio, servicio geográfico, proveedor o portal inventados.

Información esencial suficiente antes de contrastar identidad; nombre, dirección o coincidencia física no prueban identidad funcional. Equivalencia completa requiere identidad, contexto, información/referencias y alcance realmente conservados. Identidad existente incompleta, antigua o distinta requiere mantenimiento responsable, sin duplicación, corrección, reactivación o fusión silenciosas. Revalidación N14/N15 precede creación N16: cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir ni ampliar alcance.

Tipo sólo cuando proceda conforme a RF-CFG-005/RN-CFG-009: significado general, rama/anclaje y opciones admitidas, agrupadores/hojas según reglas aplicables al elemento asociado. Sin ramas, códigos, niveles, obligatoriedad o catálogo histórico fijos. Etiquetas iguales entre ramas conservan identidad contextual; opciones compatibles ampliables por catálogo/reglas sin código por etiqueta. No nueva capacidad funcional por añadir una denominación. Catálogo documental completo y políticas generales mantienen seguimiento independiente.

CU-009 conserva preparación, CU-011/PRC-011 asignación y CU-014/PRC-004 realización y ubicación aplicables. Registrar no extrae ni sustituye sus pasos ni les impone include/extend universal. CU-064 conserva lugar de examen y CU-055/056/057/058 sus objetivos documentales, localización y contacto autónomos. Contactos múltiples mediante modelo transversal, sin imponer contacto único o los tres mecanismos; datos conservados no acreditan consentimiento o autorización de comunicación. El registro no decide disponibilidad, reserva, asignación, comunicación administrativa o utilización efectiva ni sustituye validación para una actividad concreta.

DOM-003 §9.12, RN-PRA-018 y DC-022 preserva ActaPractica con cero o un LugarPractica específico y TramoActaPractica opcional cuando hay identidad/histórico internos necesarios. No convertir relación ordinaria en N:M ni imponer tramos. IFH §§10.7/10.8 y fuentes H2 de migracion-v2 conservan intención histórica de reutilización como apoyo. DC-022 §7.8 confirma que no se recupera ActaLugarPractica. No importar claves, índices, actores o ramas históricas como autoridad. El comportamiento activo se comprende sin reconstruir aquellos documentos.

Solicitud/precisión expresa voluntad de alta; no se añade confirmación independiente porque no se sustituye identidad conservada ni se decide asignación o uso. La ausencia de ese recorrido no elimina controles o revalidación. No cancelación, no confirmación, bucle, espera o interrupción definidos. Propuesta, registro y conservación efectiva diferenciados. Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión; comunicar límites no suple una obligación esencial. Conservar lo válido conocido y un fallo de comunicación no borra conservación válida. RN-AUD-001/002 mantiene histórico funcional independiente de Auditoria y RN-AUD-003 trazabilidad pertinente; usos anteriores y Resultados no se reescriben.

DA-064 y guía coinciden en 26 nodos, dos particiones, 32 flujos y catorce guardas. Gestor 1/2/5; Sistema restantes. Necesidad/admisibilidad N10/N11 y revalidación N14/N15 antes de N16. Merge N19 recibe N13/N18 y Merge N23 cinco impedimentos; comunicaciones N21/N22/N25 alcanzan Fin N26. Fuente/guía con Documentation exacta junto a cada elemento y conexiones creadas con extremos disponibles, identificados por código auxiliar y nombre completo. Sólo decisiones tienen guardas; precisión hacia recuperación y recuperación hacia suficiencia sin guarda. Sin Fork/Join o sincronización artificial.

Se conserva el contraste material cerrado en §26.185 y DA-064 §4.2 con imagen DA-064 — Registrar un LugarPractica(1).jpg y fav(7).xmi, revisados de forma independiente. Incluye las dos conexiones terminales corregidas, las restantes conexiones y todos los nombres/Documentation, tipos y pertenencias, sin diferencias pendientes. Esta revisión formal no modifica el comportamiento ni los textos UML y no exige reconstruir el diagrama o aportar nuevos adjuntos. Conformidad limitada a esta unidad, sin extenderla al resto del XMI.

DS reevaluado según DS-000 §§5/6.1: controles y conservación ya ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. Ausencia de sistema externo no excluye DS; reevaluar cuando existan mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente, Gestor/Use Case/Association y Documentation conformes; materialización y contraste en futura vista temática siguen pendientes, sin UCD individual aislado.

Rutas CU-08-recursos-logistica y DA 03-planificacion-y-recursos verificadas, guías por tipo e índices coordinados: 65 CU y 64 DA, diez grupos DA y seis en planificación/recursos. Sin cambio de carpetas o paquetes/modelos UML por consolidar. Ningún pendiente esencial impide comprender el objetivo delimitado. Mantenimiento restante de lugares, catálogo completo de Tipo, ajustes terminológicos de otros diagramas, materialización futura CU y pausa de DC-031 conservan seguimiento propio. No se inicia implementación técnica.

### 9.1. Criterios de CU-000 §25

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registro autónomo de una identidad funcional específica y reutilizable de LugarPractica. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3: Gestor externo solicita y precisa el registro. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 y CU-000 §9.5 bis: Gestor bajo autorización específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §§1/7: sin actores secundarios; lugares, organismos y referencias son sujetos o fuentes. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7 y guía CU: sólo Actor Gestor; sin actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§2/3: papel de gestión y autorización efectiva diferenciados; RN-SEG-001. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §§1/2/7: CU-009 prepara, CU-011 asigna, CU-014 conserva realización y CU-064 registra lugar de examen; CU-055 a CU-058 mantiene objetivos transversales. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §§1/2: alta autónoma reutilizable para usos posteriores, no paso extraído de una realización concreta. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: mantenimiento, adecuación y asignación conservan objetivos propios. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: una propuesta de identidad específica; Centro suficiente evita altas innecesarias. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA N01/N02: solicitud inicia el registro. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: candidato y ámbito iniciales; autorización, necesidad funcional y suficiencia se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: solicitud, precisión, contraste, necesidad/admisibilidad, equivalencia, revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: equivalente completo reutilizado sin duplicación. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: insuficiencia, ambigüedad, inadmisibilidad y cambio esencial impiden; conservación parcial comunica límites. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: nuevo/equivalente, impedimento y límites acordes con lo conservado. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados completos, limitados e impedidos distinguibles. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-CEN-004/005/006, RN-PRA-018, RN-SEG-001 y RN-AUD-001/002/003 contrastadas en DOM-002. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §§1/7: RF-CEN-004 separa funciones; RF-CEN-005 contextual para uso, no mandato expreso de alta; RF-CFG-005 cuando Tipo procede. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-004/011 relacionados con realización/asignación, sin PRC de alta inventado. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §§2/7: DOM-001/003 y DC-022 conserva identidad específica, Centro habitual y contextos de localización. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: histórico funcional independiente de Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §§4–6 y DA N21/N22/N25: comunicación de alcance, límites o impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.182 e inicio §26.183; dominio, cobertura e intención histórica contrastados. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias puntuales, sin copiar íntegramente fuentes normativas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §§2/7: compartir contexto no crea relación UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §7: no se define relación include. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no se define relación extend. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §§2/7: registrar antes de un uso posterior no crea include/extend ni precondición universal entre casos. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: Association Gestor–Use Case suficiente; sin enlaces decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin frameworks, clases técnicas o persistencia anticipados. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: IFH §§10.7/10.8 y fuentes H2 de migracion-v2 como contraste; DC-022 §7.8 confirma evolución actual. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §§2/7: no se recuperan ActaLugarPractica, actores, claves, índices o ramas históricas fijas. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: objetivo autosuficiente desde documentación activa; histórico aporta procedencia sin decidir el comportamiento vigente. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil, sin UCD individual artificial. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-064 justificado por identidad específica, admisibilidad, equivalencia y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS reevaluado según DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: ausencia actual de DS justificada por valor adicional insuficiente. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: texto funcional no implica Actor o clase por cada concepto. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: reutilizar Gestor canónico; materialización futura no acreditada. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: crear o reutilizar Use Case y Association sin duplicación; contraste futuro pendiente. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU pasos 1–3: Use Case/Association coincidentes, Gestor con Documentation canónica general. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | README CU: fila CU-064 e informe de cierre actualizados. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Cabecera y registro de revisión: 0.1 En revisión guardada antes de 1.0 Consolidado. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §§2/7: LugarPractica, Centro, Tipo y elemento asociado coherentes con nomenclatura vigente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial; futura materialización CU y mantenimiento restante separados. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§6/7: identidad y responsabilidad conservadas para evolución posterior. |
