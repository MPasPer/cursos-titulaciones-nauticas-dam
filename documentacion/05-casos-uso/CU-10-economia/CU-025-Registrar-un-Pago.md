# CU-025 — Registrar un Pago

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-025 — Registrar un Pago |
| **Identificador** | CU-025 |
| **Versión** | 1.4 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Permite conservar un Pago bajo contexto y autorización específicos, comprobando el hecho informado, los datos y la acreditación exigibles y el efecto sobre el circuito económico interno, sin confundir registro con satisfacción de obligaciones, validación completa o cambio académico. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-025 · DA-024 |
| **Dependencias** | PRC-015 §§7.2/7.20–7.23/8.12–8.16/8.23–8.29/9.7–9.9 · RF-ECO-001/002/002A · RN-ECO-001/002/002A/011 · DOM-003 §§11.5–11.7 |
| **Palabras clave** | Pago, acreditación, circuito económico, ApunteContable, histórico |

**Situación vigente — 2026-11-14:** coordinación de Configuracion en pagos cerrada: dos nombres y trece comentarios confirmados mediante fav(2).xmi; **45 descripciones conformes en texto/HTML**, conexiones y guardas conservadas. Imágenes DA-023/024 aportadas conformes, con decisiones completas y ramas legibles. CU-024/CU-025 **1.4 Consolidados**; DA-023 fuente **1.3**, guía **1.2**; DA-024 y guía **1.2 Consolidados**. Sin modificaciones adicionales de Visual Paradigm. Siguiente: IVA/gastos fijos en valoración y estimación, y delimitación del registro de combustible. Inventario §26.659; plan §185.

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión global y primera consolidación](#9-revisión-global-y-primera-consolidación)
- [10. Compleción documental de la Association](#10-compleción-documental-de-la-association)

---

## 1. Objetivo y selección

Registrar un Pago como hecho funcional propio o como registro con situación de comprobación expresamente admitida por su contexto, conservando la información económica necesaria y su consecuencia contable interna cuando corresponda.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor bajo contexto de gestión y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | Pago registrado con alcance y situación de comprobación comunicados; o registro no realizado con motivo |

El actor ordinario Gestor responde a CU-000 §9.5 bis. No se crea Responsable contable, banco, administración ni pagador como actor por su mera presencia en el contexto económico. Una Persona puede ser pagador efectivo sin interactuar en este recorrido.

PRC-015 §§8.12–8.16 identifica explícitamente el registro del Pago y §§8.23–8.29 su tratamiento contable condicionado. DOM-003 §11.5 define su identidad. RF-ECO-001/002/002A sustentan consecuencias y clasificación; no se presentan como un requisito específico que ya detalle íntegramente este procedimiento. Se selecciona desde el candidato Registrar pago del inventario por respaldo y frontera, no por orden numérico.

## 2. Alcance y fronteras

**Configuracion efectiva de Empresa.** Resolver `funcionalidad.control_economico_habilitado` para la Empresa del contexto y, cuando el circuito lo necesite, `funcionalidad.contabilidad_habilitada`, conforme a [DC-002 §§14.2.2/14.3.1](../../07-diseno/DC-diagramas-clases/DC-002-Organizacion-y-Configuracion.md). Habilitación y Roles/Permisos se comprueban separadamente. Control económico deshabilitado o configuración esencial ausente, inválida o no resoluble impiden la nueva actuación ordinaria antes de pedir datos específicos. No borran ni convierten en inexistentes Pagos, obligaciones, aplicaciones o apuntes históricos. No modificar Configuracion desde este objetivo; mantener la condición en pantallas, llamadas directas, tareas y conservación, sin exigir datos exclusivos de funciones no aplicables. Los datos comunes exigibles para un hecho que sí se registra conservan su obligatoriedad contextual.

La necesidad contable procede del hecho y su circuito, no de la mera habilitación de la función. Si la propuesta exige un ApunteContable y la contabilidad está deshabilitada o su condición esencial no es resoluble, impedir el registro completo antes de crear el Pago. No omitir el apunte, anunciar una conservación completa parcial ni activar contabilidad automáticamente. Si el circuito no exige movimiento interno, el Pago puede registrarse con fundamento de esa ausencia aunque contabilidad esté deshabilitada.

Revalidar autorización, habilitación y condiciones relevantes inmediatamente antes de conservar. Los valores de precisión o redondeo que resulten necesarios proceden de Configuracion conforme a su contrato de unidad y fase; no alteran de nuevo importes históricos ni sustituyen una regla económica ausente. IVA o gastos fijos configurados no crean por sí solos un Pago, obligación, aplicación o apunte.

Comprende solicitud manual de registro, acceso, propuesta, comprobación de identidad del hecho y datos exigibles, origen interno/externo, necesidad y situación de acreditación, suficiencia y validez, conservación del Pago, movimiento contable correspondiente cuando sea necesario e histórico y comunicación.

Cada actuación se refiere a un Pago, sin lote o transferencia bancaria implícitos. Una referencia, justificante o declaración no determina por sí sola un Pago validado. El contexto podrá admitir conservar información con acreditación pendiente conforme a PRC-015 §9.8; no se declara todo Pago registrado válido para cualquier uso ni se inventa un Estado base. Si faltan datos o reglas imprescindibles incluso para ese registro, no se conserva el Pago propuesto como hecho confirmado.

La consecuencia contable interna no es otro objetivo manual de mantenimiento: se representa dentro de este registro solo cuando el hecho exige ApunteContable. Puede generarse el movimiento correspondiente o relacionarse uno ya existente que represente exactamente el mismo hecho, sin duplicarlo ni editar silenciosamente antecedentes. Debe conservar sus ApunteCausante pertinentes, al menos uno y exactamente uno principal. No se asume que todo Pago externo esté fuera del circuito interno: se comprueba su efecto real.

Quedan fuera ejecutar el pago material, iniciar cobros o transferencias, crear o modificar obligaciones, aplicar el Pago mediante PagoObligacion, resolver el proceso especializado de acreditación, registrar ajustes/devoluciones/compensaciones, cambiar antecedentes y mantener libremente la contabilidad. CU-024 cubre una aplicación posterior independiente; no se añade include ni se obliga a que todo Pago tenga obligación previa.

No se prescriben moneda, tolerancias, redondeos, importes mínimos, topes, algoritmos, tablas, clases técnicas ni transacciones. Las reglas necesarias proceden del contexto responsable; su ausencia no se resuelve con valores inventados.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita registrar información de un Pago producido o cuya acreditación deba conservarse.

**Precondiciones:** identidad y contexto de gestión verificables y referencia mínima al ámbito y hecho informado. El Pago nuevo no tiene que existir ya en el Sistema. Autorización, suficiencia, acreditación y validez son comprobaciones del recorrido, no resultados supuestos como precondiciones.

## 4. Flujo principal

1. Gestor solicita el registro e identifica ámbito y hecho informado.
2. Sistema comprueba separadamente autorización efectiva y habilitación del control económico en la Configuracion de la Empresa de contexto, antes de pedir datos específicos.
3. Gestor precisa importe, Fecha funcional, forma de pago, obligado, pagador efectivo, destinatario, referencia, justificante, observaciones y demás información cuando sea exigible; no todos los datos son obligatorios en todo contexto.
4. Sistema recupera antecedentes, posibles registros del mismo hecho, contexto económico, reglas, Configuracion aplicable, acreditación y necesidad contable. Determina la consecuencia exigible por el circuito independientemente de la habilitación; si requiere movimiento interno obtiene fundamento, naturaleza, concepto, causantes y datos necesarios sin duplicidad.
5. Comprueba que el contexto permite valorar el registro y sus consecuencias. Falta de obligación previa no es insuficiencia por sí sola si el recorrido admite Pago independiente.
6. Valora hecho, datos, ámbito, acreditación exigible o pendiente expresamente permitido, duplicidad, consecuencia contable e histórico. Revalida autorización, habilitación y Configuracion antes de conservar; si el registro exige contabilidad deshabilitada impide la propuesta completa antes de crear el Pago.
7. Decide si el registro completo es válido. Una acreditación pendiente solo se admite si las reglas permiten conservar ese registro y determinar su consecuencia contable; no se confunde con hecho acreditado ni habilita usos que exijan validación completa.
8. Registra el Pago con identidad propia e información exigible.
9. Conserva situación de comprobación, fundamento y evidencias o referencias pertinentes, distinguiendo Pago informado, acreditado y efectivamente conservado. No ejecuta ni simula el procedimiento especializado de PRC-013.
10. Si requiere registro contable interno, registra o vincula el ApunteContable correspondiente con sus datos y ApunteCausante necesarios. Los causantes múltiples no generan movimientos duplicados y no se vuelve a contabilizar un movimiento ya conservado del mismo hecho.
11. Si no requiere movimiento interno, conserva el fundamento de esa ausencia y la información externa necesaria, sin inventar caja o ingreso de Empresa, Centro o Instructor.
12. Reúne ambas alternativas y conserva referencias, fundamento, origen, autor, condiciones de Configuracion aplicadas cuando sean necesarias y resultado del registro; cambios posteriores no reescriben el hecho.
13. Comunica Pago registrado y situación de comprobación y alcance contable conocidos, sin afirmar aplicación a obligaciones, satisfacción completa ni cambio académico.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Pago sin obligación previa admitido | Conserva Pago independiente; no crea PagoObligacion ni obligación ficticia |
| Pago externo sin efecto económico interno | Conserva Pago o información acreditativa pertinente y fundamento de ausencia de ApunteContable |
| Pago con efecto interno que exige contabilidad | Conserva o vincula movimiento correspondiente y causantes; no duplica un movimiento del mismo hecho |
| Registro con acreditación pendiente expresamente permitido | Conserva situación y límites; no declara acreditación completa ni uso válido para todos los objetivos |
| Control económico deshabilitado o Configuracion esencial no resoluble | Impedir la nueva actuación ordinaria antes de pedir datos específicos, sin alterar hechos anteriores |
| Consecuencia contable exigible con contabilidad deshabilitada | Impedir el registro completo antes de crear el Pago; no omitir ApunteContable ni desviar artificialmente a ausencia de movimiento |
| Falta de autorización efectiva | Registro no realizado, motivo y comunicación dentro del acceso permitido |
| Datos, importe necesario, evidencia o reglas imprescindibles insuficientes | Registro no realizado; no se inventan datos ni se transforma declaración en hecho confirmado |
| Duplicidad funcional o propuesta incompatible | Registro no realizado; no modifica el Pago existente ni corrige contabilidad histórica |
| Falta de fundamento contable obligatorio o conservación histórica | Registro no realizado; no se anuncia un registro completo omitiendo una consecuencia exigible |

No se impone unicidad por una referencia aislada ni se considera que toda semejanza represente el mismo Pago. Determinar duplicidad requiere contexto suficiente. No se añade cancelación o reparación automática sin fuente responsable. Si la acreditación especializada es imprescindible y no está resuelta ni se admite registro pendiente, se comunica el impedimento.

## 6. Postcondiciones e histórico

Conservar las condiciones de Configuracion aplicadas cuando sean necesarias para interpretar el hecho. Deshabilitación posterior no elimina ni reescribe históricos; su consulta autorizada conserva finalidad propia. Un impedimento anterior a la conservación no equivale a Pago o aplicación inexistentes fuera de esta propuesta.

En registro realizado existe un Pago con identidad propia, información exigible y fundamento de su situación de comprobación. Cuando exige contabilidad interna, el movimiento y causantes correspondientes están conservados o vinculados sin duplicar el mismo hecho; en ausencia justificada no se crea movimiento ficticio.

En registro no realizado no se crea el Pago propuesto ni movimiento contable por esa propuesta. Los registros históricos existentes mantienen su interpretación. Un motivo de impedimento no equivale a Pago producido o conservado. El orden del DA es conceptual y no prescribe ejecución técnica parcial, rollback ni transacción.

Pago, acreditación, aplicación, ApunteContable y situación económica conservan responsabilidades distintas. El registro no crea PagoObligacion, no determina por sí solo satisfacción completa y no modifica automáticamente la situación académica. Auditoria complementa el fundamento funcional, sin sustituirlo.

Forma de pago y estado de validación de Pago, naturaleza y concepto de ApunteContable y función/motivo de ApunteCausante son clasificaciones distintas conforme a RF-ECO-002A y RN-ECO-002A. Cada elemento asociado utiliza su rama, opciones y reglas de Tipo; nuevas opciones legítimas se incorporan por catálogo a selecciones futuras sin cambios de código para añadirlas. No se inventan hojas, secciones, Estados base ni una enumeración cerrada; definición completa del catálogo pendiente en el inventario.

## 7. Fuentes y representación UML

| Fuente vigente | Aportación y frontera |
| --- | --- |
| RF-CFG-001/002/004; RN-CFG-001/002/008; DC-002 §§14.2.2/14.3.1 | Habilitación por Empresa, datos condicionales, resolución central y conservación de condiciones aplicadas, separadas de permisos y de necesidad contable |
| PRC-015 §§7.2/7.20–7.23/8.12–8.16/9.7–9.9; DOM-003 §11.5 | Identidad y registro, participantes económicos, referencia, acreditación y situación de comprobación |
| PRC-015 §§8.23–8.29; RF-ECO-001/002; RN-ECO-001/002/011; DOM-003 §§11.6/11.7 | Consecuencia contable interna, Pago externo y causantes sin duplicidad |
| RF-ECO-003/004/005; RN-ECO-003/004/005/006/007 | Tasa distinta de ingreso propio; registro distinto de aplicación, satisfacción e independencia académica |
| RF-ECO-002A; RN-ECO-002A; RF-CFG-003/005; RN-CFG-005/009/011 | Clasificaciones distintas y extensibilidad por elemento asociado |
| RN-ECO-008; RN-AUD-001/002 | Conservación de antecedentes e histórico independiente de Auditoria |
| RF-SEG-001; RN-SEG-001/002/003; CU-000 §9.5 bis | Autorización efectiva y actor ordinario Gestor |

PRC-013 solo identifica la frontera especializada de acreditación desde PRC-015; no se importa ni se define su recorrido en este CU. PRC-015 es una fuente directa del registro y no equivale íntegramente al caso. RF-ECO-004 y CU-024 aportan frontera de aplicación, no una obligación de aplicar durante el registro.

**Documentation exacta del Use Case:**

> Permite conservar un Pago bajo contexto y autorización específicos, comprobando el hecho informado, los datos y la acreditación exigibles y el efecto sobre el circuito económico interno, sin confundir registro con satisfacción de obligaciones, validación completa o cambio académico.

**Documentation exacta de la Association Gestor — Registrar un Pago:**

> Gestor solicita y precisa el registro de un Pago bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni que el registro equivalga a validación completa, aplicación o satisfacción de obligaciones.

Una Association entre Gestor y el caso; sin include/extend/generalización artificiales. [DA-024](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-024-Registrar-un-Pago.md) representa controles y alternativa contable. DS evaluado conforme a DS-000 §5: no se han identificado participantes externos ni colaboración temporal adicional dentro de esta frontera; no se reserva identificador. Reconsiderar si una acreditación o integración real aporta interacción específica. Materializar Use Case y Association en futura vista temática útil, sin UCD individual aislado.

## 8. Aceptación y estado

**Coordinación vigente — 1.4 Consolidado:** contrato y ampliación DA-024 cerrados tras XMI e imagen conformes y revisión compatible completada. Una decisión renombrada y 7 comentarios confirmados; sin modificación adicional de Visual Paradigm. Actor, Use Case y Association conservan sus descripciones; las evidencias de primera consolidación siguientes mantienen su alcance histórico. Detalle central en Inventario §26.659 y DC-002 §14.3.2.

**Antecedente de consolidación y contraste anterior:**

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. DA-024 y guía DA también 1.0 Consolidados; contraste de imagen y fav(5).xmi conforme: 21 nodos, dos particiones y 24 flujos, sin diferencias ni cambios necesarios en Visual Paradigm.

Guía CU 0.1 En elaboración con revisión documental cerrada; pendientes únicamente materialización y contraste de Use Case y Association en futura vista temática. No quedan pendientes funcionales esenciales del caso. Catálogo completo de Tipo, acreditación especializada, obligaciones, correcciones y mantenimiento contable conservan cobertura y pendientes propios. Aplicación a obligación sigue en CU-024. No se inicia implementación.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0, revisión guardada 8), DA-000 §19 (1.0, 13), DS-000 §5, PRC-015 (1.1 Consolidado, 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión, 3), NOM-001 §§13/14.4 (1.3, 4), NOM-002 (1.0, 6) y NOM-004 §§8–10 (1.1, 7). Las fuentes En revisión mantienen ese estado; este cierre no las consolida.

Contrastados PRC-015 §§8.12–8.16/8.23–8.29/9.7–9.9 y DOM-003 §§11.5–11.7 para registro, comprobación y consecuencia contable; RF-ECO-001/002/002A y RN-ECO-001/002/002A/011 para circuito interno y causantes. RN-ECO-005/006/007/008 y RF-ECO-003/004/005 preservan fronteras de aplicación, satisfacción, tasas, histórico y dimensión académica. Seguridad, Auditoria y clasificación extensible conforme a las fuentes referenciadas en CU-025 §7. La ausencia de un RF que describa íntegramente el registro no se sustituye atribuyendo ese contenido a RF-ECO-001: PRC-015 es la fuente directa.

Evaluados individualmente **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia o motivo. No se añaden relaciones UML para forzar aplicabilidad.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar un Pago como hecho funcional propio y conservar su situación de comprobación y consecuencias exigibles. |
| 2 | existe un actor externo justificable; | Conforme | Gestor solicita y precisa una actuación de gestión desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 y CU-000 §9.5 bis: Gestor bajo contexto y autorización efectiva específicos. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: sin actores secundarios confirmados; pagador y destinatario no implican interacción externa. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Gestor no es una clase, servicio ni Permiso; Sistema expresa responsabilidad interna. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1/3/4: identidad, Persona, papel funcional y autorización de la propuesta distintos. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | Registro de Pago distinto de aplicación CU-024, acreditación especializada y mantenimiento contable. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Datos, controles, comprobación y consecuencia contable son pasos del registro, no CU triviales. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: un Pago; no abarca cobro material, obligaciones, aplicaciones, ajustes ni contabilidad libre. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: registro manual delimitado con consecuencia interna únicamente cuando exigible. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud de registro coherente con Inicio y Solicitar registro de Pago. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto mínimo previo; autorización, suficiencia y validez se comprueban en el recorrido. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: acceso, información, antecedentes, valoración, registro, comprobación, tratamiento contable e histórico. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: Pago independiente, externo sin efecto interno o pendiente admitido bajo reglas expresas. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: denegación, insuficiencia e incompatibilidad son impedimentos, no modalidades de registro válido. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: Pago conservado con consecuencia exigible o propuesta no registrada, sin alterar antecedentes. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultado registrado o no realizado, con situación de comprobación y alcance comunicados. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 identifica RN económicas, autorización, histórico y clasificación en fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-ECO-001/002/002A sustentan consecuencias; PRC-015 es fuente directa del registro, sin atribuir procedimiento íntegro al RF. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-015 §§8.12–8.16/8.23–8.29/9.7–9.9 aportan recorrido sin absorber todo el proceso económico. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Pago, acreditación, PagoObligacion, ApunteContable y ApunteCausante mantienen significados distintos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: Auditoria complementa histórico funcional, no sustituye fundamento ni se convierte en actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA: comunica registro o impedimento y límites de acreditación y alcance contable. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección desde inventario respaldada por PRC-015 y DOM-003 §11.5. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Síntesis y referencias, sin copiar íntegramente procesos, RF o reglas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relación económica y consecuencia contable distintas de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación a justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación a justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Aplicación posterior CU-024 no impone include ni relación UML temporal artificial. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7 y guía: una Association Gestor–Registrar un Pago, sin conectores decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin frameworks, tablas, endpoints, controladores, algoritmo o transacción técnica. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Fuentes vigentes; no se utiliza histórico antiguo como autoridad del caso. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Identidad nueva y Gestor vigente, sin importar automáticamente elementos de versiones anteriores. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Caso comprensible con fuentes actuales sin consulta histórica obligatoria. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7 y guía: futura vista temática útil, sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-024 justificado por controles y alternativa contable excluyente. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS-000 §5 aplicado; sin colaboración temporal adicional identificada dentro de esta frontera. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS motivada; se reconsiderará si una integración o acreditación real lo justifica. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Referencia, justificante, pagador y otros conceptos textuales no se convierten automáticamente en elementos UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía paso 1 prescribe reutilizar Gestor y su Documentation canónica, sin redefinir el Actor. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía paso 2 prescribe un único Use Case reutilizable; materialización en futura vista pendiente explícitamente. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | CU y guía coinciden literalmente; DA y XMI conformes. No se afirma contraste material del Use Case pendiente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación, no modificación de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a Consolidado con nombre, actor, grupo y ruta estables. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de 1.0 Consolidado; guía CU conserva pendiente material propio. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Pago, Fecha, Tipo, acreditación, movimiento interno y causantes coherentes con DOM y NOM. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes esenciales del recorrido: datos, acreditación o reglas imprescindibles insuficientes impiden registrar; no se inventan políticas. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, fuentes y fronteras conservadas; catálogo y objetivos ajenos mantienen pendientes centrales. |

La revisión no modifica Documentation del actor, del caso ni de los elementos de DA-024. Se conservan las fronteras entre registro, acreditación, aplicación y contabilidad, sin fabricar movimientos, obligaciones ni validación completa. Una situación pendiente solo es registrable bajo reglas responsables; insuficiencia esencial impide la actuación. Primera consolidación 1.0 conforme a NOM-001 §14.4 después de la fase requerida por ARQ-000 §21.18.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

## 10. Compleción documental de la Association

**Corrección 2026-10-28 (§26.450): CU-025 1.2 — Consolidado.** Se completa la Documentation exacta de la Association ya definida en la guía, resolviendo la omisión registrada en §26.449. Actor, Name, tipo y extremos conservados.

**Revisión compatible del cambio:** comprobados Gestor, facultad específica, objetivo y alcance de la participación frente a la fuente, Actor general de CU-000 §9.5 bis y guía existente. La nueva cita reproduce literalmente la guía; no introduce otra relación, extremo, permiso, regla o comportamiento. CU-000 §§17/25 (correspondencia documental del criterio 42), NOM-001 §14.5 y ARQ-000 §21.18 aplicados al cambio: propósito/alcance conservados; estructura, coherencia interna y transversal, referencias, rutas, dependencias, terminología, ejemplos, pendientes, estado/versión, fecha, trazabilidad y ubicación activa revisados. La matriz funcional de la consolidación anterior se conserva con su alcance; no se afirma una nueva reevaluación integral de los 48 criterios.

No se modifican DA/DS o sus guías: la omisión está en el texto canónico de la Association del caso. La asociación sólo se materializará cuando una vista justificada lo necesite, reutilizando identidades; no se exige Use Case Diagram individual ni convertir todo CU ausente del XMI en trabajo obligatorio.
