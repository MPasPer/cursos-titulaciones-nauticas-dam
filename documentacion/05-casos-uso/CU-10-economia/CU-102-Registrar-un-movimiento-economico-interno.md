# CU-102 — Registrar un movimiento económico interno

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Registrar un movimiento económico interno |
| **Identificador** | CU-102 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-11-15 |
| **Última revisión** | 2026-11-15 |
| **Descripción** | Permite al Gestor registrar manualmente un hecho económico del circuito interno mediante un ApunteContable y sus causantes, con propuesta confirmada, controles de duplicidad y conservación histórica, sin crear automáticamente Pago u obligación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · DC-002 · DC-027 · CU-012/024/025/026/027/099/100 · PRC-015 · RF-000 · DOM-002/003/004 · NOM-001/004 · ARQ-000 |
| **Dependencias** | RF-ECO-001/002/002A; RN-ECO-001/002/002A/008; PRC-015 §§8.25–8.31/13.7; DC-027 §§7.4–7.6/13; Configuracion y autorización efectivas |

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
- [21. Revisión formal y global y primera consolidación](#21-revisión-formal-y-global-y-primera-consolidación)

## 1. Propósito

Conservar manualmente un movimiento económico interno inicial suficientemente identificado, con su naturaleza, concepto, importes, moneda, Fechas y causantes pertinentes. El objetivo procede de la incorporación manual ya admitida por DC-027 §7.4; no crea un nuevo tipo de hecho o clase.

El gasto de combustible que el Gestor decide indicar es un ejemplo, junto a otros gastos o movimientos internos admitidos por sus reglas. No se exige informar gasto en cada traslado, controlar consumo o crear un Pago para poder expresar un movimiento interno que no acredita un pago.

## 2. Identificación funcional

| Elemento | Definición |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor autorizado por actuación, Empresa y contenido |
| Actores secundarios | Ninguno confirmado |
| Fuente del objetivo manual | DC-027 §§7.4–7.6 y DOM-003 §11.6; RF-ECO-001/002 |
| Proceso de contexto | PRC-015 §§8.25–8.31/13.7; no equivale al proceso completo |
| Resultados | Movimiento nuevo conservado; hecho ya registrado identificado; propuesta no confirmada; impedimento previo; conservación limitada/no verificable |

El catálogo de casos existente cubre Pago, obligación, ajuste, devolución y compensación, pero no este registro inicial manual por sí mismo. CU-027 exige un ajuste: no se utiliza como alta inicial sin antecedente. Selección y contraste de cobertura en Inventario §26.664.

## 3. Alcance

Una solicitud corresponde a un movimiento interno propuesto y su conjunto de causantes. Comprende contexto, habilitación/autorización, identificación del hecho, antecedentes, datos, clasificación, atribución, propuesta, confirmación, revalidación y conservación comprobable. No es editor libre de contabilidad existente ni procedimiento de pago material, facturación o doble partida.

**Configuracion.** Resolver control económico y contabilidad de la Empresa según DC-002 §§14.2.2/14.3.1, con facultad específica del Gestor. Esta actuación crea representación contable interna y requiere ambas habilitaciones; deshabilitación o condición esencial no resoluble impiden la nueva escritura. No activar funciones para continuar. Esto no bloquea otros objetivos económicos cuyos contratos admitan operar sin contabilidad ni borra históricos. Cuando el ámbito particular sea gasto de combustible del traslado, comprobar también su opción aplicable; habilitarla no hace obligatorio registrar ese gasto.

**Datos y coherencia.** Aplicar el perfil de ApunteContable de DC-027: naturaleza y concepto económicos distintos mediante Tipo; importes/componentes y moneda suficientes, finalidad y contexto, fuentes y Fechas funcionales pertinentes. No inventar signo, tasa, moneda, importe cero, regla de redondeo o documentación obligatoria universal. La política configurable de cálculo se aplica sólo cuando el uso la requiere; no recalcular otro hecho para completar una propuesta. Si la naturaleza informada requiere un objetivo especializado de Pago, ajuste, devolución o compensación, este recorrido no lo sustituye.

**Causantes.** Al menos un ApunteCausante y exactamente uno principal. Cada uno identifica un elemento o participación concretos y su función; referencias contextuales no son nuevas partidas. Si hay reparto, base/conjunto, cuantía atribuida y condiciones deben ser interpretables conforme a DC-027. No atribuir el cien por cien a todos los causantes, asumir reparto igual o sumar varias veces por varias rutas. Identificar los elementos por nombre y contexto legibles; su referencia técnica no es la identificación principal mostrada al Gestor.

**Combustible.** Recoger el gasto realizado que el Gestor decida indicar, con su importe/moneda y el Desplazamiento pertinente; recurso, Acta o justificante sólo cuando procedan. No litros, repostajes, depósito, rendimiento o precio por unidad. Que se registre un gasto no acredita pago: si se informa un pago real, CU-025 conserva su objetivo y vincula el movimiento correspondiente cuando proceda, evitando duplicación. Tampoco crear una obligación artificial para poder registrar el gasto.

**Fuera:** modificar hechos consolidados, corregir mediante sobrescritura, ejecutar cobros/pagos, crear obligaciones o aplicaciones, acreditar una evidencia, resolver ajustes/devoluciones/compensaciones, mantener Configuracion o forzar un resultado rentable. El registro no altera la realización del Desplazamiento ni la situación académica.

## 4. Actores

Gestor canónico conforme a CU-000 §9.5 bis, con autorización efectiva para la actuación y ámbito. Empresa, Persona, Vehiculo, Desplazamiento y responsables internos no se convierten en actores por ser causantes o referencias. Administrador del Sistema no se incorpora como actor ordinario.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita incorporar un movimiento económico interno y aporta el ámbito y referencias iniciales. El Desplazamiento, su finalización, una configuración habilitada o la mera existencia de un justificante no generan automáticamente la solicitud.

## 6. Precondiciones

Identidad de acceso y contexto inicial identificables, con referencia suficiente para iniciar la determinación del ámbito y del hecho propuesto. Autorización, habilitación, correspondencia, importes y validez se comprueban durante el recorrido. No exigir Pago, obligación o ajuste previo ni un apunte nuevo ya existente.

## 7. Flujo principal

1. El Gestor solicita registrar el movimiento e identifica ámbito y hecho inicial.
2. El Sistema determina Empresa/contexto, comprueba autorización efectiva y resuelve habilitación económica/contable y del uso particular cuando proceda, antes de solicitar la propuesta específica.
3. El Gestor precisa naturaleza, concepto, datos económicos y Fechas pertinentes, finalidad, procedencia y causantes con sus funciones y atribución cuando corresponda.
4. El Sistema recupera antecedentes autorizados y reglas pertinentes, determina si el hecho pertenece al circuito interno y contrasta si ya está registrado o procede de un objetivo especializado.
5. El Sistema comprueba identidad, importes/componentes, moneda, clasificación contextual, fuentes necesarias y condiciones de cálculo aplicables; comprueba al menos un causante y exactamente uno principal, referencias y reparto coherentes sin duplicar contribuciones.
6. Determina que la propuesta nueva y el conjunto que debe conservarse son admisibles. No completa condiciones esenciales ausentes con valores o relaciones ficticios.
7. Presenta al Gestor el movimiento, alcance, causantes, atribución y condiciones relevantes que se conservarían, con importes/contexto legibles.
8. El Gestor confirma la propuesta concreta o la descarta.
9. El Sistema revalida autorización, habilitación, identidad del hecho, antecedentes, reglas, valores aplicados y propuesta confirmada antes de escribir; un cambio esencial impide aplicar la propuesta anterior.
10. Conserva conjuntamente el ApunteContable y sus causantes/fundamento exigibles, con Fechas y condiciones efectivamente aplicadas cuando sean necesarias para interpretar el hecho. No crea Pago, obligación o aplicación por esta actuación.
11. Comprueba el resultado realmente conservado y recuperable, delimitando cualquier falta o indeterminación del conjunto.
12. Comunica el movimiento y su alcance realmente conservados, o el resultado limitado permitido. El registro no acredita por sí solo pago material, satisfacción o rentabilidad.

## 8. Flujos alternativos

| Alternativa | Tratamiento |
| --- | --- |
| A1 — El mismo hecho ya está registrado, paso 4 | Identificar el existente sólo dentro de autorización suficiente, sin crear otra identidad, editarlo o confirmar pago/validez para otro uso. Revalidar acceso y correspondencia antes de comunicar referencia y alcance. |
| A2 — Varios causantes del mismo movimiento | Conservar un apunte con referencias y funciones diferenciadas; cuantificar sólo las imputaciones cuyo contrato lo exija, sin duplicar el importe. |
| A3 — Gasto de combustible voluntario | Registrar sólo si el Gestor lo solicita y se cumplen las condiciones; asociar el traslado sin medir consumo o requerir vehículo por rutina. |
| A4 — No confirmación, paso 8 | Finalizar sin incorporar la propuesta. No equivale a anulación de un hecho anterior o fallo posterior a conservación. |
| A5 — El dato informado corresponde a pago u otro objetivo especializado | Explicar la frontera y el recorrido aplicable dentro de permisos, sin ejecutarlo automáticamente, crear hecho sustituto o usar include por compartir información. |

## 9. Excepciones

| Excepción | Resultado |
| --- | --- |
| E1 — Permiso/habilitación esenciales insuficientes | Impedir la nueva escritura antes de pedir datos específicos; comunicar motivo permitido sin acceso a antecedentes protegidos. |
| E2 — Hecho, ámbito, referencia, clasificación o moneda no interpretables | No registrar por semejanza ni inventar referencias o condiciones. |
| E3 — Importe/componente esencial o información exigible insuficientes | No conservar un apunte completo ficticio; no usar cero o una estimación como gasto realizado. |
| E4 — Causantes, principalidad, atribución o reparto incompatibles | No registrar el conjunto; no tomar el primero por principal ni imputar todo a cada elemento. |
| E5 — Duplicidad conflictiva o cambio esencial antes de conservar | Impedir la propuesta anterior; no sobrescribir ni sustituir identidad, configuración o alcance silenciosamente. |
| E6 — Conservación parcial, fallida o no verificable | Determinar hechos conocidos, partes no satisfechas y límites; no anunciar éxito íntegro, ausencia de efectos, reversión o reintento automático. |

Una respuesta perdida no demuestra que no hubo registro. Antes de repetir una escritura se debe poder reconocer su resultado o comunicar incertidumbre; no se fija aquí un mecanismo técnico de idempotencia, bloqueo o transacción.

## 10. Postcondiciones

Movimiento nuevo conservado: un apunte y conjunto exigible recuperables, con identidad, datos, referencias, principalidad, condiciones e histórico suficientes. Existente identificado: no otro apunte por el mismo hecho ni modificación. No confirmación/impedimento previo: no se conserva la propuesta nueva. Conservación limitada: hechos y límites conocidos comunicados sin finalización íntegra ficticia.

En todos los resultados se mantienen independientes Pago, obligación, aplicación, rectificación, traslado y situación académica. Una asignación contextual no demuestra pago ni que todo el gasto pertenezca íntegramente a cada Acta.

## 11. Reglas de negocio relacionadas

RN-ECO-001/002 para circuito interno y causantes; RN-ECO-002A para clasificaciones diferenciadas; RN-ECO-008 para antecedentes sin reescritura. RN-SEG-001 para facultad efectiva; RN-CFG-001/002/008 para valores, habilitación y datos aplicables; RN-AUD-001/002 para histórico funcional. Fuentes responsables: DOM-002 y contratos de DC-027. No regla nueva de contabilización, pago, impuestos o reparto inferida de este CU.

## 12. Requisitos funcionales relacionados

RF-ECO-001 sustenta representación de hechos del circuito interno; RF-ECO-002/002A, causantes y clasificaciones. DC-027 §§7.4–7.6 justifica la incorporación manual específica que este CU desarrolla. RF-CFG-001/002/004 y RF-SEG-001 aportan condiciones transversales. No se crea RF por el ejemplo de combustible ni se atribuye a RF-ECO-001 un procedimiento manual íntegro ya escrito.

## 13. Procesos relacionados

PRC-015 §§8.25–8.31 aporta determinación contable, datos y causantes; §13.7 separa traslado y consecuencia económica. PRC-012 conserva hechos operativos, sin convertirse en contabilidad. No se ejecuta de nuevo un traslado para registrar su gasto ni se crea otro PRC por correspondencia con este CU.

## 14. Auditoría

Conservar fundamento e histórico funcional exigibles de la actuación y sus límites. Auditoria se genera sólo según ámbito, política y Configuracion aplicables; no es el único soporte de los causantes ni de la identidad económica. El Gestor no obtiene acceso administrativo a Auditoria. No auditoría ficticia cuando esté deshabilitada.

## 15. Notificaciones y comunicaciones

Respuesta al Gestor con referencia legible, alcance e importes permitidos o impedimento/límite. No envío a terceros, Notificacion, exportación o recepción garantizada por este registro. El fallo de respuesta no elimina un movimiento conservado.

## 16. Conceptos del dominio implicados

ApunteContable y ApunteCausante existentes; Empresa, Tipo, Fecha y referencias responsables de fuentes/causantes. Documento/Enlace cuando procedan. Desplazamiento, Vehiculo, Acta, práctica o Persona pueden aportar contexto según reglas, sin nueva superclase económica o clase Combustible. Manual y derivado comparten clase; el nuevo CU no modifica su estructura.

## 17. Relaciones con otros casos de uso

| Caso | Frontera |
| --- | --- |
| CU-012 | Gestiona traslado; ofrece contexto del gasto voluntario sin ejecutar contabilidad automáticamente. |
| CU-025 | Registra Pago y su consecuencia exigible. Si ya existe el movimiento correspondiente, se vincula sin registrar de nuevo este hecho. |
| CU-026 | Registra obligación cuando existe su fundamento; no se fabrica para admitir el gasto manual. |
| CU-027/028/029 | Ajuste, devolución y compensación conservan identidad, antecedentes y procedimiento propios. |
| CU-099/100 | Consultan movimientos o valoración; no crean hechos faltantes para completar sus resultados. |

No include, extend, generalización o secuencia automática por compartir datos o permitir navegación contextual.

## 18. Correspondencia UML canónica

**Use Case — Name:** Registrar un movimiento económico interno

**Documentation exacta:**

> Permite al Gestor autorizado registrar manualmente un movimiento económico interno mediante un ApunteContable y sus causantes, comprobando habilitación, identidad, datos, atribución y ausencia de duplicidad, con propuesta confirmada y conservación exigible, sin crear automáticamente Pago u obligación ni modificar hechos anteriores.

**Actor:** Gestor canónico de §4, reutilizado.

**Association:** Gestor — Registrar un movimiento económico interno, sin nombre visible.

**Documentation exacta:**

> El Gestor solicita registrar el movimiento, precisa datos y causantes pertinentes, confirma o descarta la propuesta presentada y recibe el resultado conservado, la referencia existente o los impedimentos y límites permitidos, dentro de su autorización efectiva.

**Activity Diagram:** [DA-101 — Registrar un movimiento económico interno](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-101-Registrar-un-movimiento-economico-interno.md) y guía 1.0 Consolidados: contraste material cerrado con fav(6).xmi e imagen actualizada, 37 nodos, dos particiones, 51 flujos, 23 guardas y 40 Documentation conformes. Desarrollan §§7–10; revisión formal/global completada en §21 y DA §7.

**Sequence Diagram:** evaluado conforme a DS-000 §§5/6.1; no colaboración temporal adicional concretada con detalle suficiente más allá de las responsabilidades y alternativas previstas para el DA. Reevaluar si el diseño de conservación/identidad aporta un intercambio relevante, interno o externo; no DS por rutina.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-102-Implementacion-Visual-Paradigm.md`) para una futura vista temática útil. No UCD individual obligatorio ni nuevo Actor o relación caso–caso.

## 19. Criterios de aceptación

| Escenario | Resultado documental esperado |
| --- | --- |
| Gasto de combustible aportado voluntariamente | Se registra bajo condiciones suficientes y con traslado pertinente, sin cantidades físicas o Pago ficticio. |
| No se informa gasto en un traslado | Este CU no se ejecuta ni bloquea la gestión operativa por esa omisión. |
| Movimiento inicial sin Pago u obligación | Admisible si pertenece al circuito interno y cumple su propio contrato. |
| Mismo hecho ya conservado | No otro apunte ni edición silenciosa. |
| Movimiento ya derivado de Pago/obligación | Reconocer antecedente y evitar doble registro del mismo efecto. |
| Varios causantes | Un apunte; al menos un causante y exactamente uno principal. |
| Atribución parcial o varias perspectivas | No sumar importes íntegros por cada relación ni mezclar repartos incompatibles. |
| Contabilidad/control económico deshabilitados | Impedir esta escritura interna, sin activar opciones o borrar históricos. |
| Propuesta requiere ajustar un hecho anterior | Mantener procedimiento de rectificación; no alta manual sustitutiva. |
| No confirmación o cambio esencial previo | No conservar la propuesta anterior. |
| Conservación parcial/no verificable | Comunicar límites reales, sin éxito íntegro o rollback supuestos. |
| Auditoria deshabilitada | Mantener identidad y fundamento funcional sin crear Auditoria ficticia. |

Escenarios documentales; no pruebas de aplicación ejecutadas.

## 20. Cuestiones abiertas y estado funcional

**1.0 — Consolidado — 2026-11-15.** Primera consolidación tras fase 0.4 En revisión guardada, contraste material de DA-101 y revisión formal/global de §21. No quedan cuestiones esenciales conocidas que impidan comprender el recorrido. Referencias, integridad, condiciones monetarias y pruebas de ejecución conservan sus contratos responsables antes de implementación; no capacidad operativa acreditada por esta documentación.

Guía CU 0.3 En elaboración para futura vista temática independiente. DC-024/DC-027 no requieren otra clase por este objetivo; importes, referencias e integridad se mantienen según sus contratos responsables antes de ejecución. No implementación, datos de arranque o capacidad habilitada acreditados por crear esta especificación.


## 21. Revisión formal y global y primera consolidación

**2026-11-15.** Criterios de CU-000 §25 comprobados individualmente. Fase En revisión 0.4 guardada en Inventario §26.667; contraste DA cerrado con fav(6).xmi e imagen. Resultado: primera consolidación **1.0** de este ámbito, sin consolidación por arrastre de la futura vista CU, RF/DOM o implementación.

### 21.1. Criterios de casos de uso

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible | Conforme en el alcance | §§1–2: conservar manualmente un movimiento interno inicial es un objetivo reconocible. |
| 2 | existe un actor externo justificable | Conforme en el alcance | §4: Gestor funcional externo, con autorización concreta. |
| 3 | el actor principal está correctamente identificado | Conforme en el alcance | §§2/4: Gestor principal, sin autorización universal. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real | Conforme en el alcance | §4: no secundarios externos confirmados; causantes no son actores interactivos. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos | Conforme en el alcance | §4: Sistema, Configuracion y conceptos económicos no se presentan como actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados | Conforme en el alcance | §§3/4/11: identidad, función del Gestor y facultades de Usuario/Roles/Permisos diferenciadas. |
| 7 | no existen duplicados funcionales con denominaciones diferentes | Conforme en el alcance | §§2/17: CU-025 registra Pago, CU-026 obligación y CU-027 ajuste; ninguno sustituye el alta manual inicial. |
| 8 | la granularidad no convierte pasos triviales en casos independientes | Conforme en el alcance | §7: comprobaciones y confirmación son pasos, sin CU por campo o acción trivial. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso | Conforme en el alcance | §§3/17: no agrupa registro de Pago, obligación, ajuste o gestión de traslado. |
| 10 | el alcance está suficientemente delimitado | Conforme en el alcance | §3: una propuesta interna, sus causantes, fundamento y resultado; fuera ejecución material y corrección histórica. |
| 11 | el disparador es coherente con el comienzo del comportamiento | Conforme en el alcance | §5: solicitud voluntaria; ni finalización del traslado ni parámetro habilitado la generan. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo | Conforme en el alcance | §6: contexto/identidad iniciales; permiso, suficiencia y admisibilidad se comprueban durante flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente | Conforme en el alcance | §7: doce pasos de solicitud, comprobación, propuesta/confirmación, revalidación, conservación y respuesta. |
| 14 | los flujos alternativos representan recorridos funcionales válidos | Conforme en el alcance | §8: existente, varios causantes, combustible, no confirmación y objetivo especializado con tratamiento propio. |
| 15 | las excepciones están diferenciadas de las alternativas | Conforme en el alcance | §9: E1–E6; insuficiencia y conflicto separados del existente inequívoco y de no confirmación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles | Conforme en el alcance | §10: garantías distintas de conservado, existente, impedimento/no confirmación y resultado limitado. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados | Conforme en el alcance | §§7–10 y DA §5: desenlaces derivados del recorrido; intento no implica registro completo. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable | Conforme en el alcance | §11: RN-ECO-001/002/002A/008, SEG, CFG e histórico remitidos a DOM-002, sin regla fiscal nueva. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso | Conforme en el alcance | §12: RF-ECO-001/002/002A sustentan hechos internos y causantes; CFG/SEG son condiciones transversales. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso | Conforme en el alcance | §13: PRC-015 contextualiza determinación contable; PRC-012 conserva traslado, no son este CU íntegro. |
| 21 | los conceptos del dominio conservan su significado canónico | Conforme en el alcance | §16 y DC-027 §§7.4–7.6: ApunteContable manual/derivado es la misma clase; causantes no duplican el hecho. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional | Conforme en el alcance | §14: Auditoria condicionada por política; fundamento e histórico económico independientes. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento | Conforme en el alcance | §15: respuesta al Gestor; no Notificacion o envío a terceros supuestos. |
| 24 | la trazabilidad permite comprender por qué existe el caso | Conforme en el alcance | §§2/12/18: respaldo manual de DC-027, requisitos económicos y DA-101 identificados. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes | Conforme en el alcance | §§11–13: referencias y aportaciones concretas, sin reproducir íntegramente RF/RN/PRC. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML | Conforme en el alcance | §17: navegación/contexto y relación UML diferenciados. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente | No aplica | No include propuesto; no relación aplicable que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente | No aplica | No extend propuesto; no relación aplicable que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML | Conforme en el alcance | §17: no secuencia automática Pago–obligación–movimiento. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos | Conforme en el alcance | §18 y guía CU: sólo Association Gestor–Use Case, sin enlace decorativo. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas | Conforme en el alcance | §§3/9/20: no framework, transacción, bloqueo, endpoint o persistencia impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste | Conforme en el alcance | Base vigente contrastada; no fuente histórica sustituye su autoridad. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo | Conforme en el alcance | §§2/4/18: identidades activas; no arrastre automático de elementos antiguos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior | Conforme en el alcance | §§1–20 describen el objetivo con las fuentes activas responsables. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram | Conforme en el alcance | §18: futura vista temática útil; guía CU preparada, materialización independiente. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000` | Conforme en el alcance | §18 y DA §1: decisiones y resultados justifican DA-101, materialmente conforme. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000` | Conforme en el alcance | §18: DS-000 §§5/6.1 evaluados; sin colaboración temporal adicional suficientemente concretada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente | Conforme en el alcance | §18: DS no creado por rutina; reevaluable para conservación/identidad interna o externa. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML | Conforme en el alcance | §18: no transformación uno a uno de párrafos o campos en UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto | Conforme en el alcance | Guía CU paso 1: reutilización de Gestor; futura vista material pendiente, sin cierre de esa vista por arrastre. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales | Conforme en el alcance | Guía CU paso 2: crear sólo si falta la misma identidad, reutilizar en vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable | Conforme en el alcance | Tres bloques CU/guía idénticos; 40 bloques DA conformes con fav(6).xmi. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real | No aplica | Primera consolidación de este CU; no modificación de un consolidado anterior. |
| 44 | el índice general refleja correctamente los casos consolidados | Conforme en el alcance | Índice CU actualizado a 1.0 al cerrar esta unidad, con guía CU pendiente independiente. |
| 45 | el estado y versión documental son coherentes con `NOM-001` | Conforme en el alcance | En revisión 0.4 guardado y contrastado antes de primera consolidación 1.0. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes | Conforme en el alcance | §§3/10/16: gasto, Pago, obligación, apunte, atribución y consumo diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento | Conforme en el alcance | §20: sin pendiente esencial para comprender el objetivo; integridad/ejecución y vista CU conservan su fase. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental | Conforme en el alcance | Identidad CU-102 y fuentes responsables conservadas; futura evolución sin sobrescritura histórica. |

### 21.2. Revisión global del conjunto

| Aspecto | Comprobación |
| --- | --- |
| Propósito | Registrar manualmente un movimiento económico interno inicial, no efectuar un Pago. |
| Alcance | Una propuesta y causantes; consumo, pago material, obligaciones artificiales y rectificación histórica excluidos. |
| Estructura | Descripción e índice iniciales, veinte apartados funcionales CU y definición/guía DA secuenciales. |
| Coherencia interna | Confirmación antes de escritura; existente y conflicto distintos; rechazo comprobado distinto de incertidumbre. |
| Coherencia con otras fuentes | DC-027 §§7.4–7.6 y RF-ECO-001/002/002A respaldan registro; CU-025/026/027 conservan sus objetivos. |
| Referencias | RN-ECO/CFG/AUD/SEG y RF/PRC remitidos a sus fuentes; no regla fiscal o de reparto nueva. |
| Enlaces y rutas | Remisiones CU/DA/guías e índices revisadas; anclas nuevas válidas, ubicación económica mantenida. |
| Dependencias | Habilitación y permiso efectivos; integridad/referencias/cálculo y ejecución conservan contratos responsables. |
| Terminología | Gasto no acredita Pago; un apunte con varios causantes no es varios gastos; cantidad consumida fuera de alcance. |
| Pendientes | Sin pendiente esencial conocido para comprender el flujo; futura vista CU y realización técnica independientes. |
| Ejemplos | Doce escenarios de §19 revisados documentalmente; no pruebas de aplicación o importes reales generados. |
| Estado | En revisión previamente guardado: CU 0.4, DA/guía DA 0.3. Primera consolidación tras esta revisión; guía CU en elaboración. |
| Versión | Fuentes CU/DA y guía DA pasan a 1.0; documentos ya consolidados conservan 1.x. |
| Fecha | 2026-11-15; evidencias materialmente confirmadas fav(6).xmi e imagen actualizada. |
| Trazabilidad | 48 criterios CU, 43 DA, 17 aspectos globales y doce escenarios, cada uno con evidencia específica. |
| Normas | CU-000 §25, DA-000 §19, ARQ-000 §21.18, NOM-001/004; DS-000 §§5/6.1 para valorar colaboración adicional. |
| Estructura activa | CU-10-economia y DA 05-gestion-economica; guías en implementación, sin mover fuentes. |

### 21.3. Escenarios de aceptación

| Nº | Escenario | Comprobación documental |
| ---: | --- | --- |
| 1 | Gasto de combustible aportado voluntariamente | Conforme: CU §3/A3 y DA Precisar movimiento/Comprobar datos: gasto indicado y traslado, sin consumo/Pago ficticio. |
| 2 | No se informa gasto en un traslado | Conforme: CU §5: sin solicitud voluntaria no se inicia; no cambia la gestión del traslado. |
| 3 | Movimiento inicial sin Pago u obligación | Conforme: CU §§3/6 y DA correspondencia: no exige Pago/obligación previos si cumple contrato interno. |
| 4 | Mismo hecho ya conservado | Conforme: DA Reunir/Recuperar movimiento existente y revalidar acceso, sin camino a nueva conservación. |
| 5 | Movimiento ya derivado de Pago/obligación | Conforme: CU A1 y DA correspondencia/revalidación reconocen el mismo hecho antes de crear otra identidad. |
| 6 | Varios causantes | Conforme: CU §3/paso 5 y DA Comprobar datos: al menos uno y exactamente uno principal; no elegir por orden. |
| 7 | Atribución parcial o varias perspectivas | Conforme: CU §3/A2 y DA comprobación: alcance y reparto coherentes sin importe íntegro por cada referencia. |
| 8 | Contabilidad/control económico deshabilitados | Conforme: DA Determinar contexto y decisión inicial: no solicita propuesta específica ni activa funciones para seguir. |
| 9 | Propuesta requiere ajustar un hecho anterior | Conforme: CU §3/A5 y DA objetivo responsable: dirige al objetivo especializado sin ejecutar ajuste como alta libre. |
| 10 | No confirmación o cambio esencial previo | Conforme: DA confirmar/revalidar: no confirmación sin escritura; cambio esencial impide propuesta anterior. |
| 11 | Conservación parcial/no verificable | Conforme: DA conservación: no íntegra/no verificable pasa por delimitación y comunicación limitada, no rechazo ficticio. |
| 12 | Auditoria deshabilitada | Conforme: CU §14/DA §5: fundamento funcional independiente de Auditoria; no registro de auditoría ficticio. |

Escenarios revisados sobre la especificación y el grafo; no pruebas ejecutables de una aplicación. Los tres bloques canónicos de Actor/Use Case/Association coinciden con la guía CU. El DA y guía mantienen sus 40 textos conformes y estructura material contrastada.
