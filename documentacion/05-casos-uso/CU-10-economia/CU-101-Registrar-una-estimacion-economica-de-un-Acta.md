# CU-101 — Registrar una estimación económica de un Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Registrar una estimación económica de un Acta |
| **Identificador** | `CU-101` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-11-14 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Define el registro de una primera estimación o revisión económica del Acta, con versiones, supuestos, configuración aplicada y límites, separado de los hechos económicos y de la decisión del curso. |
| **Documentos relacionados** | CU-000 · CU-009 · CU-100 · RF-000 · DOM-002 · DC-002 · DC-027 |
| **Dependencias** | RF-ECO-011; delimitación del estudio DC-027 §31; contratos DC-027 §§13.24–13.25 |
| **Palabras clave** | estimación, Acta, revisión, escenario, Gestor, Configuracion, histórico, conservación |

**Situación vigente — 2026-11-14:** IVA/gastos fijos y política de cálculo en valoración/estimación cerrados: once comentarios confirmados mediante fav(3).xmi; **91 descripciones conformes**, texto/HTML de nodos y particiones coincidentes y comentarios de diagramas conformes. CU-100/CU-101, DA-099/100 y guías DA **1.2 Consolidados**. Nombres, tipos, particiones, conexiones, guardas y disposición gráfica conservados; no nuevas imágenes o modificaciones requeridas. Pagos y recursos siguen cerrados. Siguiente: delimitar el registro funcional de combustible. Inventario §26.661; plan §187.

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
- [21. Revisión formal y global](#21-revisión-formal-y-global)

## 1. Propósito

Permitir al Gestor autorizado conservar una estimación económica inicial o una nueva revisión de un Acta concreta, con contenido y cobertura interpretables, manteniendo versiones anteriores y comunicando el resultado real del registro.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo funcional | CU-10-economia |
| Actor principal | Gestor autorizado por actuación, Acta/Empresa y contenido |
| Actores secundarios | No identificados |
| Prioridad | Alta por dependencia de las valoraciones previstas y revisadas |
| Proceso principal | No identificado con cobertura completa del mantenimiento posterior; no se crea PRC por obligación documental |
| Requisito directo | RF-ECO-011 |
| Variantes | Primera estimación y revisión de una estimación conservada |
| Resultado | Versión conservada en cobertura declarada, resultado existente recuperado, cancelación, impedimento, conflicto o conservación no verificable |

## 3. Alcance

**Aplicación de Configuracion a IVA y gastos fijos.** Resolver para la Empresa del contexto el control económico y los usos de IVA/gastos fijos conforme a [DC-002 §§14.2.2/14.3.1](../../07-diseno/DC-diagramas-clases/DC-002-Organizacion-y-Configuracion.md). Habilitación, autorización y suficiencia económica son comprobaciones distintas. Control económico deshabilitado o habilitación esencial no resoluble impiden la nueva actuación ordinaria; no borran resultados conservados ni convierten el acceso histórico autorizado en una nueva valoración o revisión.

| Componente utilizada | Condiciones de interpretación |
| --- | --- |
| IVA | Utilizar porcentaje y tratamiento específicos del hecho cuando existan. El porcentaje por defecto sólo propone una condición en un uso que lo admita; distinguir importe con o sin IVA antes de calcular, aplicando una sola vez el tratamiento fundado. No sustituir información histórica por la configuración actual ni interpretar deshabilitación como exención o impuesto cero. No se crea un motor fiscal o una regla legal por esta configuración. |
| Gastos fijos por importe | Resolver importe de referencia por Acta y moneda. Es contribución estimada dentro del escenario/valoración admitidos; no una bolsa mensual cargada íntegramente a cada Acta ni un gasto real creado por configurar su valor. No exigir porcentaje/base propios del otro modo. |
| Gastos fijos por porcentaje | Resolver porcentaje por cien y selección de base. La magnitud base debe ser conocida y compatible en criterio, horizonte, moneda y cobertura: ingresos o gastos directos según modalidad admitida, excluyendo la propia imputación para evitar circularidad. Aplicar sólo con regla suficiente para esa base; no exigir el importe fijo del otro modo ni suponer base cero. |
| Hechos e imputaciones ya conocidos | Comprobar correspondencias antes de agregar: no sumar otra contribución configurada que represente el mismo coste y cobertura ya incorporados. Un hecho puede sustituir una previsión compatible sólo con fundamento; no restar automáticamente realizado de previsto ni asumir que todo el remanente conserva el importe inicial. Si no puede separarse la cobertura, declarar el límite. |
| Función deshabilitada | No pedir ni exigir sus parámetros exclusivos o generar nuevas componentes configuradas de ese uso. Conservar los hechos conocidos y su tratamiento histórico; desactivar no prueba que no existan impuestos o costes. Indicar el perímetro y las limitaciones cuando la valoración no cubra un componente necesario para su conclusión. |
| Precisión y conservación | Resolver la política de cálculo desde Configuracion conforme a DC-027 §§13.21/13.23: unidad, fase, posiciones intermedias, quantum compatible y operador. Cero explícito es valor, no ausencia. No imponer dos decimales, moneda, conversión o redondeo de pantalla ni volver a cuantizar hechos conservados. Preservar valores, procedencia y condiciones efectivamente aplicadas cuando sean necesarios para interpretar el resultado. |

Configuración o información insuficiente de una componente no equivale a cero ni obliga a descartar otras partes interpretables. La consulta comunica límites; el registro sólo admite cobertura limitada si cumple su propio contrato, manteniendo identidad, autorización e integridad exigibles. No declarar beneficio, margen o resultado completo sobre una base insuficiente. Las condiciones confirmadas se revalidan antes de comunicar o conservar según el recorrido; no incorporar un cambio relevante silenciosamente. La recuperación de una petición ya conservada utiliza su resultado y condiciones, sin recalcular con valores actuales.

La misma aplicabilidad rige pantallas, llamadas directas, tareas y conservación; ocultar un campo no basta. No se edita Configuracion desde estos objetivos, ni se crean obligaciones, Pagos, aplicaciones o apuntes por calcular una previsión. Registrar una estimación no decide realizar el curso; valorar rentabilidad tampoco sustituye la decisión del Gestor.

Incluye identificar Acta/contexto, escenario, criterio y horizonte; aportar partidas previstas, cantidades/importes, fuentes, supuestos y límites; relacionar su cobertura con hechos conocidos sin editarlos; resolver Configuracion; presentar propuesta y diferencias; confirmar y conservar una nueva versión o recuperar el resultado de la misma solicitud anterior.

La primera estimación no exige antecedente. Una revisión exige identificar el antecedente pertinente y conservar su relación, sin cambiar el contenido anterior. Las alternativas de escenario se distinguen de las revisiones de una misma serie. Se pueden conservar límites económicos admisibles; los datos esenciales de identidad, autorización e integridad siguen siendo exigibles.

Quedan fuera el registro/corrección de hechos económicos, edición paralela de Configuracion, aprobación por tercero, importación masiva, actualización programada, borrado de versiones y publicación externa. No se decide realizar o cancelar el curso, ni se modifica su preparación o situación académica. Beneficio positivo, estimación completa y una fase concreta de vida del Acta no son condiciones universales; las reglas responsables determinan disponibilidad y alcance de escritura en cada contexto.

## 4. Actores

**Gestor — Documentation canónica de CU-000 §9.5 bis:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

No se incorporan actores secundarios externos confirmados. Sistema, Configuracion, Auditoria, entidades o servicios internos no son actores de este caso. La identidad Usuario y el contexto administrativo del Administrador del Sistema conservan sus responsabilidades propias.

## 5. Disparador

El Gestor solicita conservar una primera estimación o una revisión económica de un Acta. Consultar su rentabilidad, cambiar Configuracion o recibir un Pago no inicia automáticamente el registro de una nueva versión.

## 6. Precondiciones

Existe un contexto de acceso que permite solicitar la actuación y el Gestor puede identificar Acta y alcance inicial para comenzar. Existencia/admisibilidad del Acta, permiso concreto, validez de la propuesta y condiciones necesarias se comprueban dentro del recorrido; no se dan por satisfechas para excluir sus alternativas.

No se exige una versión previa a la primera estimación, hechos realizados o beneficio positivo. Para conservar una revisión debe poder resolverse su antecedente; no se presume por seleccionar la fila más reciente.

## 7. Flujo principal

1. El Gestor solicita registrar una estimación e identifica Acta y alcance inicial.
2. El Sistema comprueba contexto, autorización inicial y disponibilidad de la actuación.
3. El Gestor precisa escenario, criterio y horizonte pertinentes e indica si es primera estimación o revisión; en esta última identifica el antecedente.
4. El Sistema recupera Acta/contexto, serie y antecedente pertinentes, fuentes y Configuracion efectiva. Para IVA/gastos fijos utilizados resuelve modalidad y parámetros exclusivamente aplicables, procedencia y política de cálculo según §3, distinguiendo datos específicos del hecho de propuestas por defecto.
5. El Gestor aporta la propuesta y fundamento, diferenciando partidas previstas, hechos conocidos y alcance pendiente.
6. El Sistema comprueba identidad, procedencia, unidades, condiciones, correspondencias y cobertura. IVA/gastos fijos requieren tratamiento, modalidad y base/moneda suficientes en su uso admitido, sin circularidad o doble cobertura. Distingue límite admisible de condición propia imprescindible ausente.
7. El Sistema prepara interpretación, contribuciones estimadas y diferencias con el antecedente conforme a §3, sin duplicar IVA/costes ya cubiertos ni restar automáticamente realizado de previsto. No crea hechos económicos o convierte información desconocida en cero.
8. El Sistema presenta al Gestor propuesta, configuración aplicable relevante, diferencias y cobertura que se conservarían.
9. El Gestor confirma esa propuesta para su registro.
10. El Sistema revalida autorización, disponibilidad, valores efectivos de Configuracion, condiciones, cobertura y antecedente respecto de lo presentado. Un cambio relevante de modalidad, porcentaje, base, moneda o política no se incorpora silenciosamente; se trata como conflicto o impedimento según el caso.
11. El Sistema conserva conjuntamente la versión y el fundamento/relaciones exigibles, con condiciones aplicadas e histórico suficientes, y comprueba el resultado recuperable.
12. El Sistema comunica al Gestor la versión conservada y su cobertura, con nombres/contexto legibles y los límites pertinentes.

La confirmación del paso 9 sólo solicita el registro de esa estimación: no aprueba realizar el curso. Para comunicar un resultado ya conservado se comprueba el acceso actual; un límite posterior de acceso no elimina la versión ni significa que el registro no ocurrió. La conservación debe proteger el conjunto y no publicar una cabecera incompleta como versión válida. Los mecanismos técnicos de identidad/repetición y confirmación se rigen por DC-027 §13.25; este CU no fija una transacción física.

## 8. Flujos alternativos

| Alternativa y origen | Recorrido y continuidad |
| --- | --- |
| A1 — Primera estimación, pasos 3–4 | No recuperar antecedente inexistente; comprobar contexto de serie/escenario y continuar al paso 5. |
| A2 — Revisión, pasos 3–5 | Recuperar versión y procedencia autorizadas; el Gestor aporta variaciones/fundamento; continuar a comprobaciones del paso 6. No editar la versión conservada. |
| A3 — Escenario distinto, pasos 3–6 | Distinguirlo expresamente de la sucesión anterior y comprobar contexto propio. Si es admisible, continuar al paso 7; si no puede identificarse correctamente, E2. |
| A4 — Cobertura limitada admisible, pasos 6–8 | Preparar sólo resultados fundamentables y límites explícitos. Continuar a confirmación y conservación de esa cobertura; no exigir completitud ficticia. |
| A5 — Cancelación, antes del paso 11 | Si el Gestor cancela antes de la conservación, finalizar sin nueva versión. Anteriores y hechos existentes permanecen intactos. |
| A6 — Misma solicitud ya conservada, antes de nueva escritura | Comprobar identidad/equivalencia y autorización actual. Recuperar su resultado y comunicarlo como existente; finalizar sin otra versión o recálculo con Configuracion actual. |
| A7 — Pérdida prevista o finalidad institucional, pasos 7–9 | Mantener resultado y fundamento sin cambiar su signo; continuar si las condiciones propias se cumplen. No decidir realización/cancelación del curso. |
| A8 — Acceso a resultado conservado limitado, paso 12 | Comunicar sólo el límite permitido, manteniendo la versión ya conservada; no llevarlo al resultado de registro no realizado. Finalizar sin divulgar datos protegidos. |

No se impone un ciclo de edición o número de reintentos. Una nueva propuesta tras conflicto debe distinguirse de la repetición de una solicitud ya conservada y volver a su evaluación responsable.

## 9. Excepciones

| Excepción y origen | Tratamiento y finalización |
| --- | --- |
| E1 — Autorización/disponibilidad insuficientes, pasos 2/10 | Impedir nueva escritura y comunicar sólo lo permitido; no mostrar contenido protegido ni conceder permisos. |
| E2 — Acta, serie, escenario o antecedente esenciales no resolubles, pasos 3–6 | No registrar sustituyendo identidades. Comunicar impedimento; no elegir otra versión por nombre/posición. |
| E3 — Propuesta estructuralmente inválida o dato propio imprescindible ausente, paso 6 | No confundirlo con cobertura económica limitada admisible. Comunicar impedimento de registro, sin versión válida ficticia. |
| E4 — Configuracion, regla, unidad o correspondencia imprescindibles incompatibles, pasos 4/6–7 | No usar literales de pantalla, conversión o cobertura supuestos. Conservar sólo una propuesta limitada si su propio contrato realmente lo permite (A4); en otro caso finalizar con impedimento. |
| E5 — Revisión o condiciones cambiaron de forma relevante, paso 10 | Comunicar conflicto; no sobrescribir, confirmar otra propuesta o cambiar silenciosamente el antecedente. No nueva versión anunciada como válida. |
| E6 — Misma identidad de solicitud con otra intención | Comunicar conflicto sin sustituir resultado anterior. Un contenido distinto requiere su actuación responsable. |
| E7 — Fallo durante conservación, paso 11 | Determinar el resultado real cuando sea posible; no anunciar conjunto completo si falta una pieza imprescindible. Comunicar rechazo comprobado o resultado no verificable, según evidencia, sin borrar versiones anteriores para ocultarlo. |
| E8 — Respuesta perdida/interrumpida, paso 12 | Una versión confirmada permanece; recuperar con la misma identidad y autorización actual. No afirmar inexistencia ni duplicar escritura a ciegas. |

El CU exige integridad y comunicación fiel del resultado; no impone rollback, bloqueo, almacenamiento offline, entrega garantizada o reparación automática. Una cancelación posterior no elimina una versión ya conservada.

## 10. Postcondiciones

| Resultado | Garantía |
| --- | --- |
| Registro válido | Versión recuperable con alcance/cobertura, datos aplicados, fundamento y antecedente pertinentes; anteriores intactas. |
| Resultado existente recuperado | Misma actuación identificada, sin nueva versión o efectos adicionales. |
| Cancelación/impedimento comprobados antes de conservar | No nueva versión de la propuesta; no modificación de hechos o versiones anteriores. |
| Conflicto | No sobrescritura o sucesión silenciosa; resultado comunicado dentro de autorización. |
| Resultado no verificable | No éxito o fracaso definitivo inventados; recuperación/reconciliación responsable de la misma solicitud. |

En todos los resultados se mantienen independientes Pagos, obligaciones, aplicaciones, apuntes, rectificaciones, asignaciones reales y situación académica. Una respuesta comunicada no prueba recepción, y una rentabilidad prevista no acredita cobro.

## 11. Reglas de negocio relacionadas

RN-CFG-001/002/008: resolución central, datos condicionales, habilitación e histórico. RF-CFG-001/002/004 y DC-002 §§14.2.2/14.3.1 definen el contrato de los valores utilizados; no son hechos económicos o permisos. DC-027 §§13.21–13.24 conserva política monetaria, correspondencias y cobertura.

| Regla | Aplicación y límite |
| --- | --- |
| RN-SEG-001 | Autorización efectiva del Usuario por Roles/Permisos; ser Gestor no concede escritura universal. |
| RN-AUD-001/002 | Condiciones e histórico funcional interpretables aunque cambie Configuracion y sin depender sólo de Auditoria. |
| RN-ACT-009/010 | Contexto de preparación/decisión distinto de impedimentos obligatorios. No se les atribuye el recorrido de revisión posterior. |

Fuente responsable: [DOM-002](../../02-dominio/DOM-002-Reglas-Negocio-Dominio.md). La nueva responsabilidad de registro se expresa en RF-ECO-011; no se inventan códigos RN para repetir este CU.

## 12. Requisitos funcionales relacionados

**Requisito directo:** [RF-ECO-011 — Registrar estimaciones económicas y sus revisiones para un Acta](../../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md#2211-rf-eco-011--registrar-estimaciones-económicas-y-sus-revisiones-para-un-acta).

RF-ACT-007 aporta contexto inicial, sin absorber este mantenimiento. RF-CFG-001/002 aportan resolución y conservación de Configuracion; no permiten un editor paralelo de parámetros. La definición de parámetros y valores pertenece a DC-002 §§14.2.1/14.3. No se utiliza RF-ECO-009 de pagos externos como requisito de registro de estimaciones.

## 13. Procesos relacionados

PRC-002 — Crear y preparar un Acta contextualiza la estimación inicial. PRC-015 — Gestionar obligaciones económicas y pagos contextualiza la separación de hechos reales, situaciones e histórico. No se declara que alguno contenga íntegramente este recorrido posterior, ni se crea PRC nuevo por correspondencia uno a uno.

## 14. Auditoría

La actuación y su resultado se auditan cuando lo exijan ámbito y política aplicables, respetando Configuracion y DC-029. El histórico de versiones, contenido y condiciones aplicadas no depende de esa opción. El Gestor no obtiene acceso administrativo a Auditoria ni altera sus reglas al registrar una estimación.

## 15. Notificaciones y comunicaciones

Respuesta al Gestor sobre versión, cobertura, conflicto, impedimento o incertidumbre reales. No Notificacion automática, exportación, publicación externa o envío a terceros por este objetivo. La necesidad de comunicar una incidencia se atenderá por las reglas transversales cuando corresponda; comunicarla no acredita que se resolvió.

## 16. Conceptos del dominio implicados

Acta, Empresa, Configuracion y fuentes económicas/contextuales pertinentes. Estimación, escenario, partida prevista, revisión y cobertura expresan responsabilidades de información; no se añade por ello una clase Presupuesto, Rentabilidad, Estado, tabla, firma de método o rama de Tipo. Los hechos referenciados mantienen identidad y procedimientos propios. Diseño técnico de representación y conservación: DC-027 §§13.24–13.25.

## 17. Relaciones con otros casos de uso

| Caso | Relación funcional | Decisión UML |
| --- | --- | --- |
| CU-009 | Prepara y decide inicialmente, con estimación pertinente | Sin include/extend confirmado. No debe repetirse para cada revisión. |
| CU-100 | Consulta rentabilidad desde fuentes disponibles | No editor ni paso incluido obligatorio por presentar la propuesta. |
| CU-024–029 | Registran o aplican hechos reales | No se invocan para completar una previsión ni se ejecutan por conservarla. |
| CU-077/078 | Mantenimiento responsable de configuración según su alcance | No se concede su autorización ni se incorpora un editor de parámetros a este CU. |

Compartir datos o soporte técnico no crea include, extend, generalización o secuencia obligatoria. Primera estimación y revisión permanecen como variantes del mismo objetivo de conservación.

## 18. Correspondencia UML canónica

**Use Case — Name:** Registrar una estimación económica de un Acta

**Documentation exacta:**

> Permite al Gestor autorizado registrar una primera estimación económica de un Acta o una nueva revisión, conservando alcance, escenario, criterio, partidas, fuentes, supuestos, condiciones aplicadas, cobertura y antecedente pertinentes, sin sobrescribir versiones previas, modificar hechos económicos realizados o decidir la realización, continuidad o cierre del curso.

**Actor:** Gestor canónico de §4; reutilizar su identidad.

**Association:** Gestor — Registrar una estimación económica de un Acta, sin nombre visible.

**Documentation exacta:**

> El Gestor identifica el Acta y el alcance de la estimación, aporta la propuesta inicial o revisada y su fundamento, confirma o cancela antes de conservar y recibe la versión registrada, el resultado existente recuperado o los límites, impedimento o conflicto correspondientes dentro de su autorización.

**[DA-100 — Registrar una estimación económica de un Acta](../../07-diseno/DA-diagramas-actividad/05-gestion-economica/DA-100-Registrar-una-estimacion-economica-de-un-Acta.md), fuente/guía 1.2 Consolidadas:** coordinación cerrada mediante fav(3).xmi, 47 descripciones conformes y 5 comentarios modificados confirmados. Nombres, tipos, particiones, conexiones, guardas y apariencia conservados; sin otra modificación de modelo, diagrama de clases o imagen requerida. Evidencia y revisión compatible centralizadas en Inventario §26.661.

**DS evaluado conforme a DS-000 §§5/6.1:** el DA ya aclara decisiones, responsables y resultados. No se ha concretado una colaboración temporal entre responsabilidades que aporte detalle adicional suficiente para otro diagrama, interna o externa. Reevaluar al definirla; los mecanismos internos de conservación no son actores externos.

Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-101-Implementacion-Visual-Paradigm.md`) para futura vista temática útil; no UCD individual obligatorio ni pasos de herramienta en esta fuente funcional.

## 19. Criterios de aceptación

**Coordinación comprobada documentalmente:** IVA incluido/excluido aplicado una vez, porcentaje del hecho preservado, cero explícito distinto de ausencia; gastos fijos por importe o porcentaje con datos propios y base sin circularidad; coste ya cubierto no duplicado; función deshabilitada sin datos ficticios; insuficiencia con límite propio; condiciones cambiadas antes de comunicar/conservar tratadas; histórico y resultado de petición conservados sin recalcular con configuración actual. No pruebas de software ejecutadas.

| Escenario previsto | Resultado exigido |
| --- | --- |
| Primera estimación sin antecedente ni hechos reales | Admitir si cumple su contrato, sin fabricar versión previa o Pago. |
| Primera propuesta ya aporta alcance incompleto admisible | Conservar su cobertura limitada, no declararla completa. |
| Revisión legítima de una versión anterior | Nueva versión con fundamento y antecedente; anterior intacta. |
| Propuesta corresponde a otro escenario | Distinguir escenario/serie; no sobrescribir una alternativa con la otra. |
| Cambio sustancial de significado de una partida | No reutilizar su identidad para otra partida; conservar procedencia. |
| Realización parcial a coste distinto del previsto | Mantener hecho y pendiente interpretables; no restar automáticamente el gasto al presupuesto original. |
| Cambio de factor configurable | Resolver por Configuracion y conservar lo aplicado, sin editor paralelo. |
| Gestor carece de permiso para cambiar la configuración | No concederlo por registrar estimaciones; aplicar valor resuelto o comunicar impedimento propio. |
| Pérdida estimada con finalidad institucional | Conservar pérdida y contexto, sin bloqueo económico o beneficio ficticio. |
| Acta en fase avanzada o finalizada | Comprobar las reglas responsables de revisión; no reabrir preparación o situación académica por el registro. |
| Otra revisión aparece antes de confirmar | Conflicto o nueva evaluación explícita; no sobrescritura silenciosa. |
| Misma petición ya conservada | Recuperar su resultado, sin crear otra versión. |
| Cancelación antes de conservar | No nueva versión; anteriores intactas. |
| Respuesta perdida tras una conservación confirmada | Recuperación de la misma actuación; no duplicación o eliminación automática. |
| Propuesta intenta modificar un Pago o eliminar una obligación | Mantener frontera; esos hechos requieren su procedimiento propio. |
| Auditoria deshabilitada | Mantener versiones e histórico funcional sin generar Auditoria ficticia. |

Son escenarios documentales para orientar pruebas futuras, no pruebas de software ejecutadas. La conservación íntegra se comprueba respecto del propio contrato, sin exigir un resultado rentable o información completa universal.

## 20. Cuestiones abiertas y estado funcional

**1.2 — Consolidado.** Coordinación de IVA/gastos fijos cerrada con fav(3).xmi: comentarios fuente/guía conformes y estructura gráfica conservada, revisión compatible completada. No otra modificación o imagen requerida; futuras vistas CU conservan su fase propia. Las evidencias de primera consolidación siguientes mantienen su alcance histórico.

**Antecedente consolidado:**

**1.0 — Consolidado.** Primera consolidación después de guardar la fase **0.5 En revisión**, completar la revisión formal/global de §21 y confirmar el contraste material de DA-100 §9. Fuente/guía DA 1.0 Consolidadas. No quedan pendientes esenciales conocidos para comprender este recorrido.

Guía CU **0.3 En elaboración** por futura vista temática y contraste independientes. RF-000 y DOM-002 conservan revisión global propia. Datos/reglas por uso, diseño de datos, recuperación, ejecución y pruebas no se consideran realizados por este cierre documental. No se requiere modificación de Visual Paradigm.

## 21. Revisión formal y global

**CU-000 §25: 48 criterios, 45 conformes en el alcance y tres no aplicables (27, 28, 43).** La revisión documental no acredita materialización del Use Case en una futura vista temática. Tres bloques canónicos idénticos a la guía CU; no cambian las descripciones aprobadas.

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible | Conforme en el alcance | §1/2: conservar primera estimación o revisión económica del Acta es un objetivo reconocible. |
| 2 | existe un actor externo justificable | Conforme en el alcance | §4: Gestor canónico externo, sujeto a autorización concreta. |
| 3 | el actor principal está correctamente identificado | Conforme en el alcance | §2/4: Gestor principal, sin permisos universales. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real | Conforme en el alcance | §2/4: sin actores secundarios externos confirmados. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos | Conforme en el alcance | §4: Sistema, Configuracion y Auditoria no son actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados | Conforme en el alcance | §4/11: identidad Usuario y Roles/Permisos separados del papel Gestor. |
| 7 | no existen duplicados funcionales con denominaciones diferentes | Conforme en el alcance | §3/17: CU-009 prepara y CU-100 consulta; ninguno cubre el registro posterior como este objetivo. |
| 8 | la granularidad no convierte pasos triviales en casos independientes | Conforme en el alcance | §7: comprobar, interpretar y conservar son pasos del objetivo, sin CU trivial por cada paso. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso | Conforme en el alcance | §3/17: fuera hechos reales, edición de Configuracion y decisión académica del curso. |
| 10 | el alcance está suficientemente delimitado | Conforme en el alcance | §3: Acta, escenario, criterio, horizonte, cobertura y revisiones delimitados. |
| 11 | el disparador es coherente con el comienzo del comportamiento | Conforme en el alcance | §5: solicitud del Gestor; consultar, cambiar parámetros o recibir Pago no registran automáticamente estimaciones. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo | Conforme en el alcance | §6: acceso/contexto iniciales; admisibilidad y autorización se comprueban dentro del recorrido. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente | Conforme en el alcance | §7: doce pasos desde solicitud hasta comunicación de la versión conservada. |
| 14 | los flujos alternativos representan recorridos funcionales válidos | Conforme en el alcance | §8: A1–A8 con origen, continuidad y límites; primera estimación y revisión como variantes. |
| 15 | las excepciones están diferenciadas de las alternativas | Conforme en el alcance | §9: E1–E8 diferenciadas de cobertura limitada admisible y cancelación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles | Conforme en el alcance | §10: versión válida, existente, cancelación/impedimento, conflicto e incertidumbre con garantías propias. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados | Conforme en el alcance | §7–10 y DA §5: resultados derivados de condiciones y recorridos identificables. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable | Conforme en el alcance | §11: RN-SEG-001, RN-AUD-001/002 y contexto RN-ACT-009/010 remitidos a DOM-002. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso | Conforme en el alcance | §12: RF-ECO-011 directo; RF-ACT-007 y RF-CFG-001/002 contextuales, sin usar RF-ECO-009 para otro fin. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso | Conforme en el alcance | §13: PRC-002/015 contextualizan; no se afirma cobertura íntegra del mantenimiento posterior. |
| 21 | los conceptos del dominio conservan su significado canónico | Conforme en el alcance | §16: estimación no es Pago, obligación, aplicación o apunte; no nueva clase Presupuesto. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional | Conforme en el alcance | §14: Auditoria complementaria cuando corresponde; versiones independientes de su habilitación. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento | Conforme en el alcance | §15: respuesta al Gestor sin Notificacion, envío externo o recepción garantizada supuestos. |
| 24 | la trazabilidad permite comprender por qué existe el caso | Conforme en el alcance | §12/18: RF-ECO-011, contratos DC-027 y DA-100 identifican por qué existe y cómo se representa. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes | Conforme en el alcance | §11–13: aportaciones y enlaces; no repetición íntegra de contratos técnicos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML | Conforme en el alcance | §17: compartir datos y contexto no crea relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente | No aplica | No include propuesto; no relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente | No aplica | No extend propuesto; no relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML | Conforme en el alcance | §17: no secuencia obligatoria entre preparación, consulta y registro de hechos. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos | Conforme en el alcance | §18/guía CU: Association Gestor–objetivo; sin enlaces decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas | Conforme en el alcance | §3/16/20: sin framework, endpoint, motor, transacción o esquema físico impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste | Conforme en el alcance | DC-027 y estudio previo conservan contraste histórico; responsabilidad actual en RF-ECO-011 y este CU. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo | Conforme en el alcance | Actor e identidad actuales; no códigos o comportamientos históricos importados automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior | Conforme en el alcance | §1–20 permiten comprender el caso desde las fuentes activas. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram | Conforme en el alcance | §18/guía CU: futura vista temática evaluada; no UCD individual obligatorio. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000` | Conforme en el alcance | §18/DA §1: decisiones y resultados justifican Activity Diagram ya contrastado. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000` | Conforme en el alcance | §18: DS evaluado conforme a DS-000 §§5/6.1; sin colaboración temporal adicional suficiente. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente | Conforme en el alcance | §18: ausencia de DS admitida; sin reserva por numeración o rutina. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML | Conforme en el alcance | §18: correspondencia textual no convierte cada frase en elemento UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto | Conforme en el alcance | Guía CU paso 1 prescribe reutilizar Gestor; materialización en futura vista pendiente independiente. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales | Conforme en el alcance | Guía CU paso 2 prescribe localizar/reutilizar mismo Use Case entre vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable | Conforme en el alcance | Tres bloques CU/guía idénticos; 47 bloques DA/guía conformes con XMI confirmado. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real | No aplica | Unidad nueva; no modificación de un CU ya consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados | Conforme en el alcance | Índice CU actualizado a la fase guardada, sin consolidación por arrastre. |
| 45 | el estado y versión documental son coherentes con `NOM-001` | Conforme en el alcance | Fase En revisión diferenciada antes de 1.0; guía CU mantiene En elaboración por su vista futura. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes | Conforme en el alcance | §3/16: supuesto, hecho, pendiente, revisión y escenario diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento | Conforme en el alcance | §20: sin pendiente esencial para interpretar este recorrido; ejecución y vista CU separados. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental | Conforme en el alcance | Identidad del CU estable, versiones conservadas y fuentes responsables trazadas. |

**Revisión global — ARQ-000 §21.18: 17 aspectos.**

| Aspecto | Comprobación |
| --- | --- |
| Propósito | Registrar una primera estimación o revisión para un Acta concreta. |
| Alcance | No registra hechos reales ni decide realizar, continuar o cerrar el curso. |
| Estructura | Veinte apartados CU; fichas/guía DA secuenciales e índice inicial; revisión registrada sin reescribir bloques conservados. |
| Coherencia interna | Revisión exige antecedente; primera no. Cobertura limitada admisible distinta de invalidez esencial. |
| Coherencia con otros documentos | CU-009 prepara, CU-100 consulta, CU-024–029 conservan hechos y DC-002 resuelve Configuracion. |
| Referencias | RF-ECO-011 directo y RN/PRC contextuales contrastados; remisiones antiguas actualizadas en RF-000 y DC-027. |
| Enlaces y rutas relativas | Rutas principales y anclas revisadas; 35 enlaces JPG de clases preservados. |
| Dependencias | Datos/reglas por uso, almacenamiento, recuperación y pruebas conservan su fase previa a ejecución. |
| Terminología | Hecho/previsión, supuesto, pendiente, escenario/revisión y confirmación/decisión diferenciados. |
| Pendientes | Sin pendiente esencial conocido para comprender CU/DA; futura vista CU mantiene contraste independiente. |
| Ejemplos | Dieciséis escenarios de aceptación revisados documentalmente; sin ejecutar cálculo o registro económico. |
| Estado | Fuentes CU/DA y guía DA en fase En revisión guardada; guía CU En elaboración por vista futura. |
| Versión | Primera consolidación 1.0 sólo después de esta fase; documentos ya consolidados conservan 1.x. |
| Fecha de revisión | 2026-11-14; evidencia JPG/XMI identificada en DA §9. |
| Trazabilidad relevante | 48 criterios CU, 43 DA, 17 aspectos globales y dieciséis escenarios de aceptación. |
| Normas aplicables | CU-000 §25, DA-000 §19, ARQ-000 §21.18, NOM-001/004; DS-000 §§5/6.1 para evaluar necesidad. |
| Estructura activa del repositorio | CU-10-economia, DA 05-gestion-economica y guías propias; sin mover documentos por uniformidad. |

**Dieciséis escenarios de §19 — revisión documental.**

| Nº | Escenario de §19 | Comprobación documental |
| ---: | --- | --- |
| 1 | Primera estimación sin antecedente ni hechos reales | Conforme: CU A1; DA Preparar contexto de primera estimación y comprobación posterior, sin antecedente ficticio. |
| 2 | Primera propuesta ya aporta alcance incompleto admisible | Conforme: CU A4; DA Comprobar admisibilidad y cobertura admite límite declarado, no versión completa ficticia. |
| 3 | Revisión legítima de una versión anterior | Conforme: CU A2; DA Recuperar antecedente de revisión y conservar nueva versión bajo revalidación. |
| 4 | Propuesta corresponde a otro escenario | Conforme: CU A3; DA resolución/comprobación de contexto y serie distingue escenarios. |
| 5 | Cambio sustancial de significado de una partida | Conforme: CU paso 6 y DA admisibilidad verifican identidad y procedencia; soporte DC-027 §13.24.1. |
| 6 | Realización parcial a coste distinto del previsto | Conforme: CU pasos 5–7 y DA interpretación separan realizado y pendiente; contrato DC-027 §13.24.3. |
| 7 | Cambio de factor configurable | Conforme: CU pasos 4/8/11 y DA recuperar/presentar/conservar mantienen lo aplicado desde Configuracion. |
| 8 | Gestor carece de permiso para cambiar la configuración | Conforme: CU §3/E4: no permiso para editar Configuracion; aplicar resolución suficiente o impedimento. |
| 9 | Pérdida estimada con finalidad institucional | Conforme: CU A7 y DA admisibilidad/interpretación no exigen beneficio positivo. |
| 10 | Acta en fase avanzada o finalizada | Conforme: CU §3/A2 y DA resolver/admisibilidad comprueban reglas sin reabrir situación académica. |
| 11 | Otra revisión aparece antes de confirmar | Conforme: CU E5 y DA revalidación/conflicto mantienen antecedente y propuesta sin sobrescritura. |
| 12 | Misma petición ya conservada | Conforme: CU A6; DA resultado conservado recuperado evita aportación y nueva escritura. |
| 13 | Cancelación antes de conservar | Conforme: CU A5; DA cancelaciones convergen en respuesta sin nuevo registro. |
| 14 | Respuesta perdida tras una conservación confirmada | Conforme: CU E8/A6; DA conservación o recuperación y resultado comprobable sin duplicación automática. |
| 15 | Propuesta intenta modificar un Pago o eliminar una obligación | Conforme: CU §3/16 y DA aportación/comprobación no modifican hechos reales por registrar previsión. |
| 16 | Auditoria deshabilitada | Conforme: CU §14 y DA §7: versiones/histórico propios aunque no corresponda Auditoria. |

Son comprobaciones documentales, no pruebas ejecutadas de cálculo, autorización, persistencia o concurrencia. Fase En revisión anterior a primera consolidación.

**Cierre de primera consolidación — 2026-11-14:** guardada previamente la fase 0.5 En revisión; fuentes CU/DA y guía DA pasan a 1.0. Los estados descritos en las matrices registran aquella fase de revisión; el estado vigente es el de la cabecera. Sin cambios en los tres bloques canónicos CU o en los 47 del DA.
