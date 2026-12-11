# CU-024 — Aplicar un Pago a una ObligacionEconomica

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-024 — Aplicar un Pago a una ObligacionEconomica |
| **Identificador** | CU-024 |
| **Versión** | 1.4 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Permite aplicar total o parcialmente un Pago ya registrado a una ObligacionEconomica existente, comprobando autorización, contexto, validez e importes cuando correspondan y conservando PagoObligacion e histórico sin deducir satisfacción completa, movimiento contable o cambio académico por la mera aplicación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-024 · DA-023 |
| **Dependencias** | PRC-015 §§1.3–1.5/7.4–7.7/8.17–8.22 · RF-ECO-004/005 · RN-ECO-005/006/007 · DOM-003 §§11.5/11.5.1 |
| **Palabras clave** | Pago, ObligacionEconomica, PagoObligacion, importe aplicado, histórico |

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

Conservar una aplicación válida de un Pago ya registrado a una ObligacionEconomica existente mediante PagoObligacion, con la información necesaria para interpretar su alcance económico.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-10-economia |
| Actor principal | Gestor bajo contexto de gestión y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultado | Aplicación registrada y alcance económico comunicado, o aplicación no realizada con motivo |

Gestor se utiliza conforme a CU-000 §9.5 bis como actor ordinario de gestión. No representa un permiso ni se crea Responsable contable sin participación externa justificada. El pago material puede haberlo efectuado otra Persona o un tercero sin convertirse por ello en actor interactivo de este caso.

RF-ECO-004 y PRC-015 distinguen explícitamente Pago, aplicación y obligación. Se selecciona una actuación concreta de esa cobertura: una aplicación de un Pago existente a una obligación existente. La selección no cubre íntegramente Registrar Pago ni el macroproceso económico. Persona mantiene su necesidad de delimitar fuentes; configuración conserva objetivos propios distintos de los ya cerrados. Se elige por respaldo y alcance, no por numeración.

## 2. Alcance y fronteras

**Configuracion efectiva de Empresa.** Resolver `funcionalidad.control_economico_habilitado` para la Empresa del contexto y, cuando el circuito lo necesite, `funcionalidad.contabilidad_habilitada`, conforme a [DC-002 §§14.2.2/14.3.1](../../07-diseno/DC-diagramas-clases/DC-002-Organizacion-y-Configuracion.md). Habilitación y Roles/Permisos se comprueban separadamente. Control económico deshabilitado o configuración esencial ausente, inválida o no resoluble impiden la nueva actuación ordinaria antes de pedir datos específicos. No borran ni convierten en inexistentes Pagos, obligaciones, aplicaciones o apuntes históricos. No modificar Configuracion desde este objetivo; mantener la condición en pantallas, llamadas directas, tareas y conservación, sin exigir datos exclusivos de funciones no aplicables. Los datos comunes exigibles para un hecho que sí se registra conservan su obligatoriedad contextual.

Contabilidad deshabilitada no impide por sí sola aplicar un Pago externo válido si el circuito admite esa aplicación sin nuevo ApunteContable. La aplicación conserva su frontera propia: no registra otro Pago ni genera contabilidad automáticamente.

Revalidar autorización, habilitación y condiciones relevantes inmediatamente antes de conservar. Los valores de precisión o redondeo que resulten necesarios proceden de Configuracion conforme a su contrato de unidad y fase; no alteran de nuevo importes históricos ni sustituyen una regla económica ausente. IVA o gastos fijos configurados no crean por sí solos un Pago, obligación, aplicación o apunte.

Comprende identificar Pago, obligación y ámbito; comprobar acceso; precisar aplicación e importe cuando sea necesario; recuperar hechos y reglas económicas; valorar compatibilidad, suficiencia y conservación histórica; registrar PagoObligacion e interpretar el efecto derivado con sus límites.

Una aplicación relaciona exactamente un Pago y una ObligacionEconomica. Un Pago puede aplicarse a varias obligaciones y una obligación satisfacerse mediante varios Pagos; este caso representa una actuación concreta, no obliga a distribuir todo un Pago en una sola sesión ni a ejecutarla mediante un bucle. Los importes existentes y propuestos se examinan conjuntamente cuando corresponda.

Quedan fuera registrar o modificar el Pago, acreditar o validar evidencias, crear o cambiar la obligación, corregir aplicaciones históricas, transferir dinero, cobrar, generar devoluciones o compensaciones, editar clasificaciones de Tipo, diseñar contabilidad y gestionar retribuciones. La aplicación no crea automáticamente ApunteContable ni duplica movimientos existentes: sus consecuencias se identifican conforme al circuito responsable, fuera de una contabilización nueva implícita.

No se inventan reglas universales de moneda, redondeo, tolerancia, exceso, importes mínimos, cancelación o devolución. Si una regla económica necesaria no está definida o el contexto no permite aplicarla, no se realiza esta aplicación. La satisfacción puede admitir exceso u otras situaciones según fuentes responsables; no se presume que todo exceso sea rechazado ni permitido. No se prescriben tablas, clases técnicas, algoritmos ni transacciones.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita aplicar un Pago registrado a una ObligacionEconomica existente.

**Precondiciones:** identidad y contexto de gestión verificables y referencias suficientes al Pago, obligación y ámbito para iniciar el acceso. La existencia y suficiencia efectivas se contrastan durante el recorrido. No se exige como precondición una autorización o aplicación ya válida. Tampoco se presupone que el Pago implique satisfacción ni que esté acreditado por un único mecanismo universal.

## 4. Flujo principal

1. Gestor solicita la aplicación e identifica Pago, obligación y ámbito.
2. Sistema comprueba separadamente autorización efectiva y habilitación del control económico en la Configuracion de la Empresa de contexto, antes de pedir la propuesta específica.
3. Gestor precisa la aplicación propuesta, importe cuando corresponda y contexto funcional necesario.
4. Sistema recupera Pago, obligación, validación o acreditación exigible, aplicaciones previas, ajustes, devoluciones, compensaciones, reglas, Configuracion aplicable y antecedentes pertinentes. Distingue obligado, pagador efectivo y destinatario; contabilidad deshabilitada no vuelve inexistente un Pago externo ni exige un apunte ajeno a esta aplicación.
5. Comprueba que la información permite valorar esta aplicación; no asigna artificialmente importes desconocidos ni inventa políticas económicas ausentes.
6. Valora compatibilidad entre Pago y obligación, ámbito de la propuesta, validación exigible, importes y aplicaciones acumuladas, duplicidad e histórico; revalida autorización, habilitación y condiciones efectivas antes de conservar, sin inventar políticas ni modificar Configuracion.
7. Comprueba la validez de la aplicación propuesta. Un intento repetido no justifica duplicar automáticamente el mismo hecho; tampoco se declara que toda pareja Pago–obligación deba ser única, porque las fuentes admiten hechos diferenciables.
8. Registra únicamente la aplicación válida como PagoObligacion, conservando el importe aplicado, Fecha, Estado, observaciones u otros datos cuando correspondan.
9. Conserva origen, referencias, fundamento, autor, contexto y condiciones de Configuracion aplicadas cuando sean necesarias para interpretar la aplicación sin sustituir Pago ni obligación por el Estado resultante; cambios posteriores no reescriben el hecho.
10. Interpreta el alcance económico a partir del conjunto de hechos aplicables: satisfacción total, parcial, pendiente u otra situación permitida, o límites de interpretación si no cabe una conclusión suficiente. La insuficiencia para una conclusión agregada no invalida automáticamente una aplicación válida ya registrada.
11. Conserva el fundamento y límites de esa interpretación diferenciados del hecho registrado y de la situación académica.
12. Comunica aplicación registrada y alcance conocido, sin afirmar automáticamente satisfacción completa, ingreso interno o cambio académico.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Aplicación parcial permitida | Registra el importe aplicable y mantiene la parte o condición pendiente que pueda determinarse |
| Pago ya aplicado a otras obligaciones | Valora la nueva aplicación junto a las previas según reglas de sumas y destino; no exige consumir todo el Pago |
| Obligación con otros Pagos, ajustes o devoluciones | Interpreta el conjunto de hechos; no deduce situación de este Pago aislado |
| Pago externo válido para el destino propuesto | Puede conservar la aplicación sin inventar movimiento de caja o ApunteContable interno |
| Control económico deshabilitado o Configuracion esencial no resoluble | Impedir la nueva actuación ordinaria antes de pedir datos específicos, sin alterar hechos anteriores |
| Autorización denegada | No registra la aplicación; conserva y comunica motivo dentro del acceso permitido |
| Contexto, importe necesario o regla insuficientes | No registra una aplicación basada en suposiciones |
| Ámbito, destinatario, validación, importes, duplicidad funcional o condiciones incompatibles | No registra la propuesta; no la convierte automáticamente en ajuste, devolución o acreditación |

Las modalidades válidas se distinguen de los impedimentos. No se añade cancelación ni operación masiva sin fuente responsable. Una futura aplicación diferenciable o corrección requiere su contexto propio; no se borran hechos anteriores.

## 6. Postcondiciones e histórico

Conservar las condiciones de Configuracion aplicadas cuando sean necesarias para interpretar el hecho. Deshabilitación posterior no elimina ni reescribe históricos; su consulta autorizada conserva finalidad propia. Un impedimento anterior a la conservación no equivale a Pago o aplicación inexistentes fuera de esta propuesta.

En aplicación registrada existe una PagoObligacion que identifica un Pago y una ObligacionEconomica y conserva la información funcional exigible. Pago y obligación conservan identidad propia y los hechos previos mantienen su interpretación.

En aplicación no realizada no se incorpora el hecho propuesto ni se modifica silenciosamente la obligación, el Pago o sus aplicaciones anteriores. Registrar un motivo de impedimento no equivale a aplicación económica.

La situación económica es una conclusión derivada de hechos, no su sustituto. No se cambia la situación académica por la mera aplicación; solo una dependencia funcional expresa podría establecer consecuencias adicionales fuera de este automatismo. Auditoria complementa el histórico, sin ser su único soporte.

La forma de pago, validación de Pago y Estados de obligación o aplicación son clasificaciones distintas cuando corresponda conforme a RF-ECO-002A. Las opciones admitidas de cada elemento asociado proceden de su rama y reglas de Tipo, extensibles mediante catálogo sin programar una enumeración cerrada para añadir opciones legítimas. No se inventan aquí hojas, secciones o Estados base ni se convierte cualquier opción existente en válida. La definición completa del catálogo permanece en el inventario.

## 7. Fuentes y representación UML

| Fuente | Aportación y frontera |
| --- | --- |
| RF-CFG-001/002/004; RN-CFG-001/002/008; DC-002 §§14.2.2/14.3.1 | Habilitación por Empresa, datos condicionales, resolución central y conservación de condiciones aplicadas, separadas de permisos y de necesidad contable |
| PRC-015 §§1.3–1.5/7.4–7.7/8.17–8.22 | Aplicación, importe y derivación de situación; no cubre todo el proceso |
| RF-ECO-004; RN-ECO-005; DOM-003 §§11.5/11.5.1 | PagoObligacion entre Pago y obligación, aplicaciones múltiples e importe cuando corresponda |
| RF-ECO-005; RN-ECO-006/007 | Situación derivada, parcialidad e independencia académica |
| RF-ECO-001/003; RN-ECO-003/004/011; DOM-003 §§11.2–11.6 | Circuito interno distinto de Pago externo y tasa oficial |
| RF-ECO-002A; RN-ECO-002A; RF-CFG-003/005; RN-CFG-005/009/011 | Clasificaciones económicas independientes y contrato extensible de cada elemento asociado |
| RN-ECO-008; RN-AUD-001/002 | Conservación de antecedentes y fundamento funcional independiente de Auditoria |
| RF-SEG-001; RN-SEG-001/002/003; CU-000 §9.5 bis | Autorización específica y actor ordinario de gestión |

**Documentation exacta del Use Case:**

> Permite aplicar total o parcialmente un Pago ya registrado a una ObligacionEconomica existente, comprobando autorización, contexto, validez e importes cuando correspondan y conservando PagoObligacion e histórico sin deducir satisfacción completa, movimiento contable o cambio académico por la mera aplicación.

**Documentation exacta de la Association Gestor — Aplicar un Pago a una ObligacionEconomica:**

> Gestor solicita y precisa una aplicación de Pago a una ObligacionEconomica bajo contexto de gestión y autorización efectiva específicos, sin que su condición implique permiso universal ni satisfacción económica automática.

Una Association entre Gestor y el Use Case, sin include/extend/generalización artificiales. Reutilizar el actor y sus descripciones canónicas. [DA-023](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-023-Aplicar-un-Pago-a-una-ObligacionEconomica.md) representa los controles y resultados. DS evaluado conforme a DS-000 §5: no se justifica por ahora una colaboración temporal adicional; el DA hace visibles las responsabilidades y no se reserva identificador. Reconsiderar cuando una acreditación o circuito responsable requiera colaboración específica. Use Case y Association se representarán en futura vista temática; no se inicia UCD aislado.

## 8. Aceptación y estado

**Coordinación vigente — 1.4 Consolidado:** contrato y ampliación DA-023 cerrados tras XMI e imagen conformes y revisión compatible completada. Una decisión renombrada y 6 comentarios confirmados; sin modificación adicional de Visual Paradigm. Actor, Use Case y Association conservan sus descripciones; las evidencias de primera consolidación siguientes mantienen su alcance histórico. Detalle central en Inventario §26.659 y DC-002 §14.3.2.

**Antecedente de consolidación y contraste anterior:**

Versión 1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. Contraste material DA-023 cerrado mediante imagen y fav(3).xmi: 18 nodos, dos particiones y 20 flujos, sin diferencias. No quedan pendientes funcionales esenciales del caso.

Guía CU 0.1 En elaboración, revisión documental cerrada; pendiente únicamente materialización y contraste de Use Case y Association en futura vista temática. Registrar Pago, acreditación, correcciones, contabilización y gestión de obligaciones conservan sus fronteras y pendientes. El catálogo de Tipo permanece centralizado en el inventario. No se inicia implementación.

## 9. Revisión global y primera consolidación

Fuentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-015 (1.1 Consolidado, revisión guardada 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión), NOM-001 §§13/14.4 (1.3), NOM-002 (1.0) y NOM-004 (1.1). Las fuentes En revisión conservan ese estado y no se presenta una nueva consolidación de ellas.

Contrastados RF-ECO-001/002A/003/004/005, RN-ECO-002A/003/004/005/006/007/008/011, RF-CFG-003/005 y RN-CFG-005/009/011 para clasificaciones, RF-SEG-001 y RN-SEG-001/002/003, RN-AUD-001/002, DOM-003 §§11.2–11.6 y PRC-015 §§1.3–1.5/7.4–7.7/8.17–8.22. Actor conforme a CU-000 §9.5 bis. No se amplía la cobertura a registro/acreditación del Pago ni contabilidad, ajustes o gestión de obligaciones.

Evaluados individualmente **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia o motivo. No se incorporan relaciones UML para forzar aplicabilidad.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar una aplicación de Pago existente a obligación existente mediante PagoObligacion. |
| 2 | existe un actor externo justificable; | Conforme | Gestor actúa externamente y solicita/precisa una actuación de gestión. |
| 3 | el actor principal está correctamente identificado; | Conforme | §1 y CU-000 §9.5 bis: actor ordinario Gestor bajo contexto específico. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | No hay actores secundarios confirmados; pagador y destinatario son contexto, no interacción externa asumida. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Gestor no representa clases, componentes ni Permisos; Sistema es responsabilidad interna. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1/3/4: papel de gestión distinto de identidad, Rol y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | Catálogo sin otro objetivo de aplicación; registrar Pago y configurar Empresa son distintos. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Importe, validación e interpretación son pasos del objetivo, no nuevos CU triviales. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2 excluye registrar Pago, acreditar, contabilizar, ajustar y crear obligación; no macroproceso. |
| 10 | el alcance está suficientemente delimitado; | Conforme | Una aplicación concreta, Pago y obligación existentes, ámbito y controles delimitados. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 solicitud coherente con Inicio y Solicitar aplicación de Pago. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Identidad y referencias mínimas previas; acceso y validez se comprueban durante el recorrido. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: acceso, propuesta, hechos, validación, aplicación, histórico, interpretación y comunicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: parcialidad, aplicaciones anteriores y Pago externo válidos bajo reglas responsables. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: denegación, insuficiencia e incompatibilidad diferenciadas de modalidades válidas. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: aplicación registrada o no incorporada; identidad y antecedentes conservados. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados comprensibles, con alcance económico o límites comunicados. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia RN económicas, seguridad, histórico y clasificaciones responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-ECO-004 directo; RF-ECO-005 para interpretación; fuentes contables contextuales no absorben contabilidad. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7 delimitan PRC-015, especialmente aplicación e interpretación, sin cubrir todo el proceso. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Pago, obligación y aplicación independientes; Estado no sustituye hechos ni implica situación académica. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §6: Auditoria complementa fundamento funcional; no es actor ni único soporte histórico. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA: se comunican aplicación registrada o impedimento y límites conocidos. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §7: RF-ECO-004, PRC-015, RN-ECO-005 y DOM-003 justifican existencia y recorrido. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Referencias y síntesis del objetivo; no duplicación íntegra del proceso económico. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Relación económica Pago–obligación distinta de Association Actor–Use Case. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No se define include; no existe relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No se define extend; no existe relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Que el Pago ya exista no impone include con Registrar Pago ni relación temporal artificial. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7 y guía: una Association con Gestor; sin conectores decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin framework, tablas, endpoints, controladores ni mecanismos de implementación. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No se utiliza histórico antiguo como autoridad del caso; fuentes vigentes identificadas. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Numeración comprobada y actor canónico vigente; no incorporaciones automáticas de antecedentes. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Caso entendible con fuentes activas sin consulta histórica obligatoria. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil; no UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-023 justificado por autorización, suficiencia, validez y resultados. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS-000 §5 aplicado; no se identifica colaboración temporal adicional en este alcance. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS motivada; DA aporta controles y resultados sin inventar servicios. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Conceptos económicos no se convierten automáticamente en actores o CU independientes. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía paso 1 reutiliza Gestor y su Documentation canónica general. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía paso 2 crea o reutiliza un único Use Case para futuras vistas, sin duplicados. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/guía literal; DA material conforme; contraste gráfico del CU permanece pendiente explícito. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación de CU-024: no se trata de modificar un CU ya consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | README CU actualizado con estado Consolidado, identidad y ruta vigentes. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de 1.0 Consolidado; guía CU mantiene pendiente propio. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | PagoObligacion, ámbito, Fecha, Estado y clasificación coherentes con dominio y nomenclatura. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes esenciales del objetivo; políticas económicas no inventadas: insuficiencia impide aplicación. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad estable, fuentes responsables e inventario conservan evolución y tareas fuera del alcance. |

La revisión no modifica Documentation del Use Case, del actor ni el recorrido material de DA-023. La aplicación parcial no implica satisfacción completa; los importes acumulados obedecen reglas responsables sin topes inventados; Pago externo, histórico, interpretación y situación académica mantienen su significado. Primera consolidación 1.0 conforme a NOM-001 §14.4 después de ARQ-000 §21.18.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

## 10. Compleción documental de la Association

**Corrección 2026-10-28 (§26.450): CU-024 1.2 — Consolidado.** Se completa la Documentation exacta de la Association ya definida en la guía, resolviendo la omisión registrada en §26.449. Actor, Name, tipo y extremos conservados.

**Revisión compatible del cambio:** comprobados Gestor, facultad específica, objetivo y alcance de la participación frente a la fuente, Actor general de CU-000 §9.5 bis y guía existente. La nueva cita reproduce literalmente la guía; no introduce otra relación, extremo, permiso, regla o comportamiento. CU-000 §§17/25 (correspondencia documental del criterio 42), NOM-001 §14.5 y ARQ-000 §21.18 aplicados al cambio: propósito/alcance conservados; estructura, coherencia interna y transversal, referencias, rutas, dependencias, terminología, ejemplos, pendientes, estado/versión, fecha, trazabilidad y ubicación activa revisados. La matriz funcional de la consolidación anterior se conserva con su alcance; no se afirma una nueva reevaluación integral de los 48 criterios.

No se modifican DA/DS o sus guías: la omisión está en el texto canónico de la Association del caso. La asociación sólo se materializará cuando una vista justificada lo necesite, reutilizando identidades; no se exige Use Case Diagram individual ni convertir todo CU ausente del XMI en trabajo obligatorio.
