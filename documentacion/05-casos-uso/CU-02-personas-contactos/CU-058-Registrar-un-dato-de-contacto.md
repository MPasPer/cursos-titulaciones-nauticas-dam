# CU-058 — Registrar un dato de contacto

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-058 — Registrar un dato de contacto |
| **Identificador** | CU-058 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Permite al Gestor autorizado conservar una Direccion, un Email o un Telefono con clasificación funcional para un único elemento asociado existente admitido, manteniendo datos anteriores e histórico sin duplicación contextual ni autorización automática de comunicación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-030 · CU-057 · CU-058 · DA-057 |
| **Dependencias** | RN-CON-001/002/003 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005 · RN-CFG-009 · RF-NOT-003 contextual · DOM-003 §3.7 Contacto transversal y §5.1 |
| **Palabras clave** | contacto, Direccion, Email, Telefono, elemento asociado único, Tipo, equivalencia contextual, conservación, histórico |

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

Conservar una instancia de Direccion, Email o Telefono para un elemento asociado existente admitido, con clasificación funcional principal y datos suficientes, manteniendo identidad, referencias anteriores y alcance interpretables.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-02-personas-contactos |
| Actor principal | Gestor bajo autorización específica de elemento asociado y actuación |
| Actores secundarios | Ninguno confirmado |
| Resultados | Dato nuevo o equivalente y alcance conservados; límites de conservación; registro impedido |

Selección en inventario §26.147 e inicio §26.148. RN-CON-001/002/003 y DOM-003 §3.7 Contacto transversal fundamentan pertenencia, multiplicidad, clasificación y elementos asociados extensibles. CU concreta registro ordinario de Gestor según CU-000 §9.5 bis; estas fuentes no detallan un procedimiento ni atribuyen expresamente un actor de registro. No RF-CON o PRC específico confirmado/inventado. RF-NOT-003 contextual delimita uso posterior; no es un requisito de registro de contacto. Decisión de cobertura funcional con trazabilidad de esa concreción.

## 2. Alcance y fronteras

**Unidad:** una propuesta de instancia nueva de Direccion, Email o Telefono, para exactamente un elemento asociado existente e inequívoco. Modalidades de un objetivo de registro, no mantenimiento universal, paquete obligatorio de tres contactos o registro masivo. No crear elemento asociado, Persona, Alumno, Instructor o Usuario para habilitarlo. Mecanismos con identidad propia; no clase DatoContacto, Contactable, intermediarios por elemento asociado o clasificaciones paralelas. No separar CU por modalidad, elemento asociado u hoja si no aporta objetivo/interacción diferente.

**Actor y autorización:** Gestor canónico bajo RN-SEG-001 para elemento asociado, actuación y ámbito real, incluidas Empresas cuando pertinentes. Información de elemento asociado/permiso esencial desconocida impide, sin inventar políticas. Consultar dato, coincidir con Persona o tener otro papel no autoriza cualquier registro o uso de canal. Persona, elemento asociado y propietario declarado de destino son sujetos, no Actores externos por su existencia. No Administrador obligatorio. Autoservicio de Usuario u otro agente requiere interacción propia sustentada y no se confirma aquí.

**Mecanismo y elemento asociado:** cada instancia pertenece a un elemento asociado y cada elemento asociado admitido dispone de cero/múltiples instancias del mecanismo pertinente. Direccion contempla Persona, Empresa, Centro, LugarExamen, LugarPractica, BuqueBase, Vehiculo, Remolque, Desplazamiento, instalaciones y otros conceptos con necesidad de localización. Email contempla Persona, Empresa, Centro, LugarExamen y LugarPractica; Telefono esos mismos elementos asociados y además Buque. Listas abiertas de conocidos según RN-CON-003, sin enumeración estructural cerrada o autorización para cualquier combinación. Admitir Direccion no habilita Email/Telefono por inferencia. Futuro elemento asociado requiere necesidad/contrato sustentados; no clase o persistencia anticipadas.

**Identidad y correspondencia:** comprobar elemento asociado, mecanismo, función y datos de propuesta contra contexto y contactos previos. No inferir identidad personal, del elemento asociado o del destino por nombre, dirección, correo o teléfono compartidos. Correspondencia refiere datos y pertenencia declarados suficientemente interpretables; no certifica propiedad real del correo/número o residencia. Ambigüedad/contradicción esencial impide sin fusionar, reparar o reasignar. Datos suficientes dependen del mecanismo/función, sin estructura postal, formato de identificador, normalización, geocodificación o clave técnica impuestos.

**Clasificación funcional:** exactamente un Tipo principal por instancia según mecanismo, función y elemento asociado. RF-CFG-005/RN-CFG-009 exige apartado/rama, descripción general, agrupadores y hojas admitidas diferenciados; otros nodos con descendientes sólo cuando contrato permita. No profundidad o catálogo cerrado, ni clases por etiqueta. Hojas compatibles futuras por catálogo/reglas sin código por opción, sin crear capacidad funcional al añadir etiqueta. Etiquetas repetidas entre ramas mantienen identidad contextual; no duplicar misma opción en su ámbito. Nodo existente/disponible no acredita admisibilidad universal. Falta de clasificación/contrato esenciales impide registro completo, sin administrar Tipo aquí. RN-CON-002 difiere clasificación adicional interna de Direccion, por ejemplo tipo de vía; no segunda asociación obligatoria añadida en este CU.

**Admisibilidad y valor conservado:** valorar propuesta conjunta según elemento asociado/mecanismo admitido, clasificación, datos y condiciones pertinentes. Componente esencial incompatible o desconocido impide conjunto sin registrar sólo partes aceptables por defecto. Registrar Email/Telefono no acredita accesibilidad, verificación, pertenencia real, consentimiento, canal efectivo o éxito de envío; Direccion no acredita residencia, coordenadas o disponibilidad del lugar. No comprobación externa, correo/SMS/OTP o proveedor obligatorio. Si contrato exige una comprobación funcional, valorar sustento/límites sin inventar política universal. Registro no crea preferencias, autoriza comunicaciones o impone dato obligatorio a todo elemento asociado. Direccion conserva datos propios de localización; Enlace referencia ubicación/recurso, sin intercambio automático o Enlace universal por dirección.

**Equivalencia contextual:** comparar mismo elemento asociado y mecanismo, clasificación, datos y condiciones/alcance realmente conservados. Igual valor en otro elemento asociado no basta: mismo correo/número/dirección puede pertenecer a instancias distintas para elementos asociados distintos admisibles. No unicidad global ni compartir una instancia entre elementos asociados. Ante equivalente completo actual, conservar trazabilidad sin duplicado/cambio ficticio. Antecedente retirado, sustituido o indeterminado no se reactiva automáticamente. No normalización supuesta para fusionar, editar instancia incompleta para equivalencia o declarar principal/preferente por ser nueva. Corrección, retirada, sustitución, reasignación y preferencias son otros mantenimientos.

**Revalidación:** registro ordinario solicitado/precisado por Gestor, sin segunda confirmación humana o aprobador impuesto. Antes de crear, comprobar elemento asociado, mecanismo admitido, propuesta, Tipo/contrato, contactos previos, autorización y alcance actuales. Aparición de equivalente o cambio relevante/indeterminación impide aplicar propuesta anterior sin duplicar, sobrescribir o reasignar. Solicitud posterior se evalúa en su contexto propio; sin bucle, espera, bloqueo, transacción o rollback impuestos.

**Conservación e histórico:** conservar dato nuevo, elemento asociado único, mecanismo, clasificación y fundamento/alcance o trazabilidad exigibles, preservando contactos y referencias de usos anteriores independientemente de Auditoria. Nuevo dato no reinterpreta destinos, canales o Resultados de comunicaciones realizadas ni modifica preferencias; no reevaluación/envío masivos automáticos. Temporalidad y condiciones adicionales sólo si fuente funcional exige, con naturaleza/precisión/fundamento conocidos; no Fecha, caducidad, estado, preferencia o versionado universales para habilitar registro.

Propuesta, registro y conservación diferenciados. Comprobar resultado nuevo/equivalente y alcance realmente conservados. Parcialidad/fallo/indeterminación esenciales no acredita completitud. Comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de efectos, rollback o reparación. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Incidencia transversal de comunicación no elimina dato válido ni reinterpreta histórico.

**Fronteras:** crear elemento asociado/Persona o identidad de acceso/especializaciones, consulta general, modificación personal, editar/retirar/sustituir/reasignar contactos, determinar principal/preferente, preferencias CU-030, Notificaciones/envíos/reintentos/Resultados, verificar externamente/geocodificar, administración de Tipo, permisos/políticas ausentes y persistencia. CU-057 conserva Enlace y CU-055/056 gestión documental; compartir información no impone include/extend o generalización de Actor. Cobertura de Personas/contactos permanece abierta, sin reabrir cierres anteriores. No clases, datos o implementación.

## 3. Disparador y precondiciones

Gestor solicita conservar un dato de contacto para un elemento asociado existente e indica mecanismo, función y datos propuestos.

Referencia y contexto permiten iniciar identificación/acceso. Existencia/admisión del elemento asociado, autorización, suficiencia, correspondencia, clasificación y contactos previos se comprueban en flujo; no asumir que falta contacto, hay canal autorizado o destino verificado. No crear elementos asociados/datos ficticios para continuar.

## 4. Flujo principal

1. Gestor solicita registro; Sistema identifica elemento asociado, mecanismo y ámbito y comprueba autorización específica.
2. Gestor precisa función y datos; Sistema recupera elemento asociado, contrato/mecanismos, clasificación y contactos previos y comprueba suficiencia esencial.
3. Sistema compara elemento asociado, datos y contactos anteriores; comprueba correspondencia inequívoca y valora admisibilidad conjunta de mecanismo/clasificación/datos frente a mantenimiento ajeno.
4. Sistema distingue equivalente completo actual; ante equivalencia conserva trazabilidad sin duplicación o reactivación de antecedentes.
5. Ante nuevo dato admisible, Sistema revalida elemento asociado, mecanismo, propuesta, clasificación, contactos previos, reglas y autorización antes de crear. Cambio relevante o indeterminación impide propuesta anterior.
6. Sistema registra instancia para elemento asociado único y conserva datos/función/fundamento e histórico exigibles. Reúne nuevo/equivalente, comprueba conservación y comunica alcance o límites. Impedimentos tienen motivo y comunicación propios.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización específica o ámbito esencial desconocido | Impedir sin permiso universal |
| Elemento asociado inexistente o mecanismo no admitido | No crear sujeto ni extender contrato por inferencia |
| Propuesta/reglas/clasificación esenciales insuficientes | Impedir sin inventar datos o catálogo |
| Mismo correo, teléfono o dirección compartidos | No prueba identidad personal o equivalencia global |
| Correspondencia ambigua o contradictoria | Impedir sin fusión o reparación |
| Instancia contextual equivalente completa | Conservar trazabilidad sin duplicación |
| Antecedente retirado/sustituido/indeterminado | No reactivar automáticamente |
| Propuesta exige editar, retirar o reasignar | Identificar mantenimiento ajeno al registro |
| Destino no verificado o inaccesible | Valorar contrato; no afirmar verificación o bloqueo universal |
| Equivalente aparece o contexto cambia antes de crear | Impedir propuesta anterior sin duplicar/sobrescribir |
| Conservación parcial, fallida o indeterminada | Informar alcance y límites sin completitud/reversión presumidas |

## 6. Postcondiciones e histórico

Ante conservación exigible acreditada, dato nuevo/equivalente y elemento asociado único, mecanismo, clasificación, datos y fundamento/alcance pertinentes quedan interpretables. Contactos previos y usos históricos preservados, sin autorizar canal, modificar preferencias o concluir residencia, propiedad o verificación del destino.

Impedimento conserva motivo permitido sin crear lo solicitado, reparar elemento asociado o modificar contacto previo. Límites informan lo conocido sin acreditar registro completo, ausencia absoluta de efectos o rollback. Histórico independiente de Auditoria; nuevo contacto no reescribe comunicaciones pasadas.

## 7. Fuentes y representación UML

RN-CON-001/002/003 y DOM-003 §3.7 Contacto transversal directas para pertenencia, multiplicidad, clasificación y elementos asociados. DOM-003 §5.1 contextual para identidad personal/funciones. RN-SEG-001 y CU-000 §9.5 bis para autorización y Gestor canónico; RN-AUD-001/002/003 para histórico/trazabilidad. RF-CFG-005/RN-CFG-009 para selección contextual ampliable. RF-NOT-003 y CU-030 §2 únicamente frontera de uso/preferencias: no requisitos de registro ni autorización por tener contacto. No RF-CON/PRC de registro confirmado; procedimiento ordinario concretado por CU como decisión trazable de cobertura. Estados de fuentes se conservan.

Actor **Gestor**, Use Case **Registrar un dato de contacto**, Association sin nombre. Sin Actores secundarios, include, extend o generalización confirmados. Referencias documentales fuera de nombres/Documentation.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado conservar una Direccion, un Email o un Telefono con clasificación funcional para un único elemento asociado existente admitido, manteniendo datos anteriores e histórico sin duplicación contextual ni autorización automática de comunicación.

**Documentation exacta de la Association Gestor → Registrar un dato de contacto:**

> Gestor solicita y precisa un dato de contacto para un elemento asociado existente bajo autorización específica y recibe el dato y alcance conservados o sus límites, sin crear elemento asociado, reasignar contactos anteriores o autorizar el uso de un canal.

DA-057 justificado por elemento asociado/mecanismo permitido, autorización, correspondencia, clasificación/equivalencia, revalidación y conservación. Dos particiones Gestor/Sistema. No segundo paso de confirmación impuesto.

DS evaluado según DS-000 §§5/6.1: solicitud/propuesta, comprobación contextual y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida ahora. No inventar validador de correo/teléfono, geocodificador o proveedor para crear lifelines. Ausencia de sistema externo no excluye DS; reevaluar si mensajes entre responsabilidades aportan claridad adicional. Sin identificador reservado. UCD diferido a futura vista útil.

Fuente CU en CU-02-personas-contactos; DA abre 10-personas-contactos. Rutas en guías e inventario §26.148. No renumerar grupos previos o trasladar modelos de Visual Paradigm.

## 8. Aceptación y estado

**Primera consolidación 2026-10-14:** CU-058, DA-057 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Registro de Persona y otros mantenimientos de contacto conservan sus candidatos/fronteras; CU-030 mantiene preferencias y CU-057 Enlace. Terminología de este DA confirmada sin extender cierre material a otros diagramas.

Contraste material cerrado 2026-10-14 con imagen DA-057 — Registrar un dato de contacto.jpg y fav(1).xmi de esta entrega: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres y Documentation con elemento asociado conformes, tipos, pertenencias, extremos y guardas sin diferencias. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 cinco impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones con guardas; recuperación hacia suficiencia sin guarda. Revisión visual legible y XMI conforme, sin correcciones pendientes en Visual Paradigm para este DA.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, rutas/enlaces, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura de CU.

RN-CON-001/002/003 y DOM-003 §3.7 Contacto transversal fundamentan pertenencia funcional única, cero/múltiples contactos por elemento asociado, exactamente un Tipo principal y elementos admitidos extensibles por mecanismo. CU concreta registro ordinario con controles como decisión trazable de cobertura; esas fuentes conceptuales no detallan procedimiento ni Actor expreso. No RF-CON o PRC específico de registro confirmado/inventado. RF-CFG-005/RN-CFG-009 contextual para clasificación; RF-NOT-003 contextual como límite de uso, sin atribuirle registro de contacto o envío dentro de este CU.

Gestor canónico conforme a CU-000 §9.5 bis bajo RN-SEG-001 para actuación, elemento asociado y ámbito real, incluidas Empresas pertinentes. Consultar un dato, coincidir con Persona o desempeñar otra función no concede permiso universal. Información esencial de ámbito/regla/autorización desconocida impide sin política ficticia. Persona, elemento asociado y propietario declarado del destino son sujetos, no Actores externos por su existencia. Sin Administrador obligatorio o autoservicio de Usuario no sustentado.

Una propuesta autónoma de Direccion, Email o Telefono para elemento existente admitido; modalidades de un registro, sin paquete obligatorio, operación masiva o mantenimiento universal. No crear Persona, Usuario, Alumno, Instructor u otro elemento para habilitarlo. Mecanismos conservan identidad propia sin DatoContacto, Contactable, intermediarios por elemento o clases por etiqueta. Se utilizan las denominaciones elemento asociado y proceso asociado conforme a DOM-001 y decisión de §26.149. Los nombres concretos se mantienen donde corresponda.

RN-CON-003 y DOM-003 reconoce elementos asociados abiertos por mecanismo. Direccion con necesidades de localización en Persona, Empresa, Centro, lugares y otros elementos admitidos; Email y Telefono con sus combinaciones propias, Telefono además Buque. Admitir un mecanismo no habilita los demás por inferencia. Extensión futura requiere necesidad/reglas sustentadas sin lista estructural cerrada o representación física anticipada. No obligatoriedad universal de contacto.

Clasificación principal por mecanismo, función y elemento asociado con descripción general, apartado/rama, agrupadores y hojas disponibles; otros nodos con descendientes sólo cuando contrato lo permita. Extensiones compatibles por catálogo/reglas sin código por opción; etiqueta entre ramas conserva identidad/contexto distinto y no duplica misma opción en ámbito. Disponibilidad no acredita admisibilidad universal o capacidad nueva por etiqueta. RN-CON-002 difiere clasificación adicional interna de Direccion, como tipo de vía; no segunda asociación obligatoria impuesta aquí.

Datos y correspondencia suficientes según modalidad; compartir dirección, correo o teléfono no identifica Persona/elemento o demuestra duplicación global. Mismo valor puede conservarse en instancias distintas para elementos distintos admisibles, sin instancia compartida o unicidad global. No normalización, formato postal/técnico, geocodificación o clave física impuestos. Ambigüedad/contradicción esencial impide sin fusión, reparación o reasignación. Correspondencia contextual no certifica residencia o propiedad real del destino.

Admisibilidad conjunta por elemento y mecanismo permitidos, Tipo principal, datos y condiciones pertinentes; componente esencial incompatible/desconocido impide conjunto sin registrar sólo partes aceptables. Equivalencia completa actual compara mismo elemento/mecanismo, clasificación, datos y condiciones/alcance realmente conservados. Otro elemento, texto parecido o antecedente retirado/sustituido/indeterminado no basta. No reactivar, editar o declarar preferente para aparentar equivalencia; edición, retirada, sustitución y reasignación mantienen otros objetivos.

Registrar no verifica propiedad, residencia, accesibilidad, consentimiento o canal efectivo, ni acredita éxito de comunicación. No correo/SMS/OTP, proveedor externo o comprobación remota universal obligatorios. Si regla contextual exige comprobación funcional, valorar sustento y límites sin inventar política universal. Registro no modifica PreferenciaComunicacion o Configuracion, autoriza uso del canal ni crea Notificacion. Direccion y Enlace mantienen significados distintos, sin Enlace universal por dirección. CU-030 §2 excluye mantener contactos; CU-057 conserva localización de recurso. No include/extend por uso posterior o datos compartidos.

Solicitud/propuesta ordinaria de Gestor sin segunda confirmación o aprobador impuesto. Revalidar elemento, mecanismo admitido, propuesta, Tipo/reglas, contactos previos, autorización y alcance antes de crear. Aparición de equivalente, cambio relevante o indeterminación impide propuesta anterior sin duplicar/sobrescribir/reasignar. Sin bucle, espera, bloqueo, transacción o rollback impuestos; solicitud posterior se evalúa en su contexto.

Propuesta, creación y conservación diferenciadas. Conservar instancia, datos, función, fundamento/alcance e histórico o trazabilidad exigibles; comprobar resultado nuevo/equivalente realmente conservado. Parcialidad/fallo/indeterminación no acredita completitud. Comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de efectos, reversión o reparación. Conservar lo válido e identificar otras actuaciones sin ejecutarlas. Contactos y usos históricos preservados independientemente de Auditoria; nuevo dato no reinterpreta destinatarios, destinos, canales o Resultados de comunicaciones realizadas, cambia preferencias o provoca envíos/reevaluaciones masivos. Temporalidad sólo según necesidad funcional, sin Fecha/caducidad/estado/versionado universal para habilitarlo.

DA-057 y guía mantienen 26 pasos, Documentation junto al elemento y 32 conexiones al existir extremos por referencia auxiliar/nombre completo; códigos fuera de nombres/descripciones. Siete decisiones y dos Merge de alternativas; sin concurrencia, cancelación/no confirmación independiente, interrupción o notas UML: criterios DA 17/25/26/36 no aplicables por esos motivos. Revalidación previa y conservación posterior separadas, tres resultados terminales y rutas al Fin completas. Terminología actualizada contrastada en esta unidad; no se atribuye cierre textual a otros diagramas del ajuste general.

DS reevaluado según DS-000 §§5/6.1: solicitud/propuesta, comprobación contextual, revalidación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar verificador, geocodificador o proveedor para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. UCD diferido a futura vista útil; guía CU con revisión documental cerrada, Actor Gestor/Use Case/Association y Documentation coincidentes sin acreditar su materialización.

Rutas verificadas: CU-02-personas-contactos, DA 10-personas-contactos y guías por tipo. Índices/panel coordinados: 57 DA en diez grupos, uno en personas/contactos. Sin renumerar anteriores o cambiar paquetes/modelos UML. RF/DOM/NOM y cierres previos conservan estados. Pendientes de otros contactos, registro personal, preferencias, uso de canal, verificación, permisos/políticas ausentes y persistencia no se ejecutan aquí. Sin agrupamientos, clases, datos o implementación; ningún pendiente esencial del registro delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-057 — Registrar un dato de contacto.jpg y fav(1).xmi de esta entrega: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres y Documentation con elemento asociado conformes, tipos, pertenencias, extremos y guardas sin diferencias. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 cinco impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones con guardas; recuperación hacia suficiencia sin guarda. Revisión visual legible y XMI conforme, sin correcciones pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; contraste material y ajuste terminológico permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Sin reconstrucción de diagrama o nuevas correcciones materiales.

Evaluados **48 criterios: 45 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar Direccion, Email o Telefono para un elemento asociado existente admitido. |
| 2 | existe un actor externo justificable; | Conforme | Gestor externo canónico según CU-000 §9.5 bis. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1/7 atribuye registro ordinario a Gestor autorizado sobre elemento asociado y actuación. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin participantes externos secundarios confirmados; Persona y propietario declarado son sujetos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Correspondencia, clasificación y conservación son responsabilidades, no Actores internos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2 distingue Actor, identidad de acceso y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 distingue contacto de identidad personal, Enlace CU-057 y preferencias CU-030. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una instancia de contacto con modalidades; no CU por mecanismo, elemento asociado u hoja. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Excluye edición/reasignación, verificación externa, registro personal y comunicación. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Elemento asociado único, mecanismo admitido, función, datos y alcance delimitados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Gestor solicita dato de contacto para elemento existente. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencias iniciales; existencia, autorización, correspondencia y suficiencia se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena propuesta, contexto/correspondencia, admisibilidad, equivalencia, revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 contempla modalidades y equivalente completo actual sin duplicación contextual. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa insuficiencia/ambigüedad y mantenimiento ajeno de conservación limitada. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia contacto nuevo/equivalente conservado, límites e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Tres resultados derivan de admisibilidad, equivalencia y conservación real. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | RN-CON-001/002/003 directas, SEG/AUD y CFG contextuales, desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-CFG-005 y RF-NOT-003 contextuales; sin RF-CON de registro inventado o envío atribuido al CU. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | No PRC específico confirmado; registro ordinario concretado por CU sin inventarlo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Direccion, Email y Telefono conservan identidad; contacto no equivale a Persona, Usuario, Enlace o preferencia. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Histórico independiente de Auditoria; sin Actor Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/6 comunica referencia, alcance o motivo sin Notificacion automática. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.147–26.150 registra selección, inicio, terminología y cierre material. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Fuentes referidas por aportación sin duplicar catálogos completos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Pertenencia del dato distinta de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe include definido que evaluar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe extend definido que evaluar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Uso posterior de contacto no genera include con preferencias o comunicaciones. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association justificada por solicitud, precisión de función/datos y recepción de resultado. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin normalización, geocodificación, OTP, validación remota o almacenamiento impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; histórico sólo como eventual apoyo, sin copia automática. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores, Actores o soluciones históricas automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensión por fuentes actuales sin reconstruir documentación antigua. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-057 justificado por mecanismo admitido, clasificación, equivalencia y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado y reevaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA explicita recorrido; sin colaboración temporal adicional suficientemente definida. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Contacto, mecanismo, clasificación o elemento asociado no se convierte automáticamente en Actor/clase. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Gestor con Documentation canónica exacta. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Use Case y Association se crean/reutilizan en futuras vistas sin duplicación. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation fuente/guía coincide; modelo DA conforme. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado; futura materialización diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 0.1 En revisión persistida antes de 1.0 conforme a ARQ/NOM. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Elemento asociado conforme al glosario; Direccion/Email/Telefono/Tipo canónicos y textos sin códigos. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Información esencial insuficiente impide; sin pendiente esencial del registro delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, contactos previos y usos históricos conservan trazabilidad y responsabilidad. |
