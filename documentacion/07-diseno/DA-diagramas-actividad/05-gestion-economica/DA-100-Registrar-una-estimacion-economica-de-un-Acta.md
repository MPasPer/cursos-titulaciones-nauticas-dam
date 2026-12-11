# DA-100 — Registrar una estimación económica de un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-100 — Registrar una estimación económica de un Acta.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-100 — Registrar una estimación económica de un Acta |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Coordinación de Configuracion** | Cerrada — contraste XMI y revisión compatible conformes; disposición gráfica conservada |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-11-14 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Representa el registro autorizado de una primera estimación económica de un Acta o una revisión, con comprobación de la petición, configuración aplicada, propuesta y confirmación, conservación coherente y resultados diferenciados, manteniendo versiones anteriores y hechos reales sin decidir la realización, continuidad o cierre del curso. |
| **Documentos relacionados** | CU-101 · DA-000 · CU-000 · RF-000 · DOM-002 · DC-002 · DC-027 · NOM-002/004 |
| **Dependencias** | CU-101 §§3/7–10/18–19 y RF-ECO-011; integridad y conservación DC-027 §§13.24–13.25 |

**Situación vigente — 2026-11-14:** IVA/gastos fijos y política de cálculo en valoración/estimación cerrados: once comentarios confirmados mediante fav(3).xmi; **91 descripciones conformes**, texto/HTML de nodos y particiones coincidentes y comentarios de diagramas conformes. CU-100/CU-101, DA-099/100 y guías DA **1.2 Consolidados**. Nombres, tipos, particiones, conexiones, guardas y disposición gráfica conservados; no nuevas imágenes o modificaciones requeridas. Pagos y recursos siguen cerrados. Siguiente: delimitar el registro funcional de combustible. Inventario §26.661; plan §187.

## Índice

- [1. Alcance y correspondencia funcional](#1-alcance-y-correspondencia-funcional)
- [2. Diagrama y particiones](#2-diagrama-y-particiones)
- [3. Nodos canónicos](#3-nodos-canónicos)
  - [01. Inicio](#01-inicio)
  - [02. Solicitar registro de estimación](#02-solicitar-registro-de-estimación)
  - [03. Comprobar contexto y autorización](#03-comprobar-contexto-y-autorización)
  - [04. ¿Está autorizada la actuación solicitada?](#04-está-autorizada-la-actuación-solicitada)
  - [05. Precisar contexto o cancelar la solicitud](#05-precisar-contexto-o-cancelar-la-solicitud)
  - [06. ¿Continúa el Gestor con la solicitud?](#06-continúa-el-gestor-con-la-solicitud)
  - [07. Resolver Acta y alcance del registro](#07-resolver-acta-y-alcance-del-registro)
  - [08. ¿Son admisibles el Acta y el alcance?](#08-son-admisibles-el-acta-y-el-alcance)
  - [09. Comprobar identidad y resultado de la solicitud](#09-comprobar-identidad-y-resultado-de-la-solicitud)
  - [10. ¿Qué situación tiene la solicitud?](#10-qué-situación-tiene-la-solicitud)
  - [11. Recuperar resultado ya conservado](#11-recuperar-resultado-ya-conservado)
  - [12. ¿Se solicita una revisión?](#12-se-solicita-una-revisión)
  - [13. Recuperar antecedente de revisión](#13-recuperar-antecedente-de-revisión)
  - [14. Preparar contexto de primera estimación](#14-preparar-contexto-de-primera-estimación)
  - [15. Reunir contexto de estimación](#15-reunir-contexto-de-estimación)
  - [16. Recuperar fuentes y resolver Configuracion](#16-recuperar-fuentes-y-resolver-configuracion)
  - [17. ¿Puede continuar la aportación?](#17-puede-continuar-la-aportación)
  - [18. Aportar propuesta o cancelar](#18-aportar-propuesta-o-cancelar)
  - [19. ¿Se aporta la propuesta para continuar?](#19-se-aporta-la-propuesta-para-continuar)
  - [20. Comprobar admisibilidad y cobertura](#20-comprobar-admisibilidad-y-cobertura)
  - [21. ¿Es admisible la propuesta?](#21-es-admisible-la-propuesta)
  - [22. Preparar interpretación y diferencias](#22-preparar-interpretación-y-diferencias)
  - [23. Presentar propuesta y cobertura](#23-presentar-propuesta-y-cobertura)
  - [24. Confirmar propuesta o cancelar](#24-confirmar-propuesta-o-cancelar)
  - [25. ¿Confirma el Gestor el registro?](#25-confirma-el-gestor-el-registro)
  - [26. Revalidar condiciones antes de conservar](#26-revalidar-condiciones-antes-de-conservar)
  - [27. ¿Qué resultado tiene la revalidación?](#27-qué-resultado-tiene-la-revalidación)
  - [28. Conservar o recuperar resultado de la petición](#28-conservar-o-recuperar-resultado-de-la-petición)
  - [29. ¿Qué resultado puede comprobarse?](#29-qué-resultado-puede-comprobarse)
  - [30. Reunir resultado conservado](#30-reunir-resultado-conservado)
  - [31. Revalidar acceso al resultado](#31-revalidar-acceso-al-resultado)
  - [32. ¿Puede comunicarse el resultado?](#32-puede-comunicarse-el-resultado)
  - [33. Comunicar versión y cobertura conservadas](#33-comunicar-versión-y-cobertura-conservadas)
  - [34. Comunicar límite de acceso al resultado](#34-comunicar-límite-de-acceso-al-resultado)
  - [35. Reunir cancelaciones previas](#35-reunir-cancelaciones-previas)
  - [36. Comunicar cancelación sin nuevo registro](#36-comunicar-cancelación-sin-nuevo-registro)
  - [37. Reunir impedimentos de registro](#37-reunir-impedimentos-de-registro)
  - [38. Comunicar registro impedido](#38-comunicar-registro-impedido)
  - [39. Reunir conflictos de registro](#39-reunir-conflictos-de-registro)
  - [40. Comunicar conflicto sin sobrescritura](#40-comunicar-conflicto-sin-sobrescritura)
  - [41. Reunir situaciones no verificables](#41-reunir-situaciones-no-verificables)
  - [42. Comunicar conservación no verificable](#42-comunicar-conservación-no-verificable)
  - [43. Reunir finalización del registro](#43-reunir-finalización-del-registro)
  - [44. Fin](#44-fin)
- [4. Control Flows y guardas](#4-control-flows-y-guardas)
- [5. Decisiones y resultados](#5-decisiones-y-resultados)
- [6. Trazabilidad con el caso de uso](#6-trazabilidad-con-el-caso-de-uso)
- [7. Correspondencia con el modelo y límites](#7-correspondencia-con-el-modelo-y-límites)
- [8. Validación documental y contraste material](#8-validación-documental-y-contraste-material)
- [9. Estado y siguiente actuación](#9-estado-y-siguiente-actuación)
- [10. Revisión formal y global](#10-revisión-formal-y-global)

## 1. Alcance y correspondencia funcional

Nivel funcional o conceptual. Fuente responsable: [CU-101](../../../05-casos-uso/CU-10-economia/CU-101-Registrar-una-estimacion-economica-de-un-Acta.md), §§3 y 7–10/18–19; requisito RF-ECO-011. Distingue primera estimación y revisión sin exigir antecedente a la primera. Configuracion aporta parámetros; fuentes y hechos conservan sus procedimientos propios. La cobertura limitada puede ser admisible, pero una propuesta estructuralmente inválida no se conserva como válida por llamarla incompleta.

La comprobación inicial de identidad de petición evita volver a preparar o calcular una solicitud ya conservada. La conservación vuelve a comprobar el resultado que realmente puede acreditarse, incluida una repetición detectada entonces; no contradice la comprobación inicial ni garantiza por sí sola un bloqueo implementado. La presentación de la propuesta no es un alta de hechos económicos o una decisión del curso.

La cancelación se encauza en intercambios con el Gestor y se vuelve a comprobar si se comunicó antes de conservar. Una cancelación anterior verificada sin nuevo registro sigue su resultado propio; una versión confirmada no se borra por una cancelación posterior. Cancelación, rechazo comprobado, conflicto y resultado no verificable son distintos.

Una versión nueva o existente ya conservada converge antes de revalidar acceso a su comunicación. Un límite posterior de acceso no se conecta a la rama de registro no realizado. Las respuestas pendientes/no verificables conservan su identidad para recuperación; el diagrama no introduce un bucle automático de reintento. Excepciones funcionales se resuelven dentro de la responsabilidad correspondiente; no se fija mecanismo transaccional, interfaz, importador o proveedor externo.

## 2. Diagrama y particiones

Activity Diagram **DA-100 — Registrar una estimación económica de un Acta**, en el contenedor de actividades existente. No crear una Activity independiente adicional por rutina.

**Documentation exacta del diagrama:**

> Representa el registro autorizado de una primera estimación económica de un Acta o una revisión, con comprobación de la petición, configuración aplicada, propuesta y confirmación, conservación coherente y resultados diferenciados, manteniendo versiones anteriores y hechos reales sin decidir la realización, continuidad o cierre del curso.

**Activity Partition — Gestor:**

> Representa al Gestor que solicita el registro, precisa contexto, aporta la propuesta y confirma o cancela antes de conservar, bajo autorización efectiva y sin decidir por este recorrido la realización del curso.

**Activity Partition — Sistema:**

> Representa las responsabilidades funcionales de autorización, resolución de contexto, recuperación, Configuracion, comprobación, presentación, conservación o recuperación del resultado y comunicación protegida; no es un Actor externo ni una clase nueva.

Gestor a la izquierda, Sistema a la derecha. Inicio y las acciones del Gestor conservan su partición; decisiones, comprobaciones y comunicaciones están en Sistema. Los números de ficha sólo ordenan este documento: no forman parte de Name o Documentation.

## 3. Nodos canónicos

### 01. Inicio

| Campo | Valor |
| --- | --- |
| Tipo UML | Initial Node |
| Partición | Gestor |
| Nombre | Inicio |
| Entradas | Ninguna |
| Salidas | Solicitar registro de estimación |

**Documentation exacta:**

> Inicia una solicitud de registro de estimación económica, sin presuponer autorización, antecedente, cobertura completa o beneficio positivo.

### 02. Solicitar registro de estimación

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Solicitar registro de estimación |
| Entradas | Inicio |
| Salidas | Comprobar contexto y autorización |

**Documentation exacta:**

> El Gestor identifica Acta y alcance inicial y solicita conservar una primera estimación o revisión. La petición no registra hechos económicos ni decide la realización del curso.

### 03. Comprobar contexto y autorización

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comprobar contexto y autorización |
| Entradas | Solicitar registro de estimación |
| Salidas | ¿Está autorizada la actuación solicitada? |

**Documentation exacta:**

> Comprueba identidad de acceso, contexto de gestión, autorización inicial y disponibilidad de la actuación. Ser Gestor no concede escritura económica universal.

### 04. ¿Está autorizada la actuación solicitada?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Está autorizada la actuación solicitada? |
| Entradas | Comprobar contexto y autorización |
| Salidas | Precisar contexto o cancelar la solicitud [sí]; Reunir impedimentos de registro [no] |

**Documentation exacta:**

> Distingue autorización suficiente para continuar de impedimento inicial, sin revelar información protegida ni afirmar que una solicitud anterior nunca existió.

### 05. Precisar contexto o cancelar la solicitud

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Precisar contexto o cancelar la solicitud |
| Entradas | ¿Está autorizada la actuación solicitada? [sí] |
| Salidas | ¿Continúa el Gestor con la solicitud? |

**Documentation exacta:**

> El Gestor precisa escenario, criterio, horizonte y variante inicial o revisión, con antecedente cuando corresponda, o comunica cancelación antes del registro.

### 06. ¿Continúa el Gestor con la solicitud?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Continúa el Gestor con la solicitud? |
| Entradas | Precisar contexto o cancelar la solicitud |
| Salidas | Resolver Acta y alcance del registro [continúa]; Reunir cancelaciones previas [cancela] |

**Documentation exacta:**

> Encauza la decisión comunicada por el Gestor de continuar o cancelar. No confunde cancelación voluntaria con impedimento del Sistema.

### 07. Resolver Acta y alcance del registro

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Resolver Acta y alcance del registro |
| Entradas | ¿Continúa el Gestor con la solicitud? [continúa] |
| Salidas | ¿Son admisibles el Acta y el alcance? |

**Documentation exacta:**

> Resuelve Acta, Empresa, alcance e identidad de solicitud. Comprueba el contexto de escritura admitido sin elegir otra Acta, reabrir preparación o cambiar la situación académica.

### 08. ¿Son admisibles el Acta y el alcance?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Son admisibles el Acta y el alcance? |
| Entradas | Resolver Acta y alcance del registro |
| Salidas | Comprobar identidad y resultado de la solicitud [sí]; Reunir impedimentos de registro [no] |

**Documentation exacta:**

> Comprueba identidad, contexto y admisibilidad esenciales para continuar. La fase de vida del Acta no se convierte por sí sola en permiso o prohibición universal.

### 09. Comprobar identidad y resultado de la solicitud

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comprobar identidad y resultado de la solicitud |
| Entradas | ¿Son admisibles el Acta y el alcance? [sí] |
| Salidas | ¿Qué situación tiene la solicitud? |

**Documentation exacta:**

> Contrasta la identidad de petición y su intención con información conservada. Distingue nueva solicitud, resultado ya conservado, conflicto de intención y situación pendiente o no verificable; no deduce equivalencia sólo de importes iguales.

### 10. ¿Qué situación tiene la solicitud?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Qué situación tiene la solicitud? |
| Entradas | Comprobar identidad y resultado de la solicitud |
| Salidas | ¿Se solicita una revisión? [solicitud nueva]; Recuperar resultado ya conservado [resultado conservado]; Reunir conflictos de registro [conflicto de intención]; Reunir situaciones no verificables [pendiente o no verificable] |

**Documentation exacta:**

> Selecciona una sola situación comprobada de la petición. Un resultado no verificable no equivale a solicitud nueva y no autoriza otra escritura a ciegas.

### 11. Recuperar resultado ya conservado

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Recuperar resultado ya conservado |
| Entradas | ¿Qué situación tiene la solicitud? [resultado conservado] |
| Salidas | Reunir resultado conservado |

**Documentation exacta:**

> Recupera la identidad, versión y cobertura del resultado existente dentro del acceso permitido, sin crear otra versión o recalcularla con Configuracion actual. La comunicación requiere revalidación de acceso.

### 12. ¿Se solicita una revisión?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Se solicita una revisión? |
| Entradas | ¿Qué situación tiene la solicitud? [solicitud nueva] |
| Salidas | Recuperar antecedente de revisión [sí]; Preparar contexto de primera estimación [no] |

**Documentation exacta:**

> Distingue la variante de revisión indicada por el Gestor de primera estimación. No exige antecedente a una primera versión ni confunde otro escenario con una revisión de la misma serie.

### 13. Recuperar antecedente de revisión

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Recuperar antecedente de revisión |
| Entradas | ¿Se solicita una revisión? [sí] |
| Salidas | Reunir contexto de estimación |

**Documentation exacta:**

> Intenta recuperar el antecedente identificado, sus partidas y procedencia autorizadas. La comprobación posterior determina si existe y pertenece a la serie y escenario pertinentes; no se da por válido por su nombre o posición.

### 14. Preparar contexto de primera estimación

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar contexto de primera estimación |
| Entradas | ¿Se solicita una revisión? [no] |
| Salidas | Reunir contexto de estimación |

**Documentation exacta:**

> Prepara el contexto de trabajo de una primera estimación, sin inventar una versión anterior o publicar todavía una serie o cabecera conservadas. Escenario y criterio deben ser identificables.

### 15. Reunir contexto de estimación

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir contexto de estimación |
| Entradas | Recuperar antecedente de revisión; Preparar contexto de primera estimación |
| Salidas | Recuperar fuentes y resolver Configuracion |

**Documentation exacta:**

> Reúne alternativamente el contexto inicial o la recuperación de antecedente para continuar sus comprobaciones. No sincroniza ramas ni afirma que el antecedente sea válido.

### 16. Recuperar fuentes y resolver Configuracion

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Recuperar fuentes y resolver Configuracion |
| Entradas | Reunir contexto de estimación |
| Salidas | ¿Puede continuar la aportación? |

**Documentation exacta:**

> Recupera fuentes y valores efectivos de Configuracion de Empresa, con procedencia propia o general, y contexto/antecedente de la variante. Para usos admitidos resuelve habilitación y modalidad de IVA o gastos fijos y sólo sus parámetros exigibles: porcentaje y tratamiento de importe, o importe por Acta con moneda, o porcentaje con base compatible; resuelve política de cálculo cuando proceda. No sustituye datos específicos del hecho, no exige datos de modos no utilizados ni convierte configuración esencial inválida en ausencia o cero; distingue impedimento de límites económicos admisibles.

### 17. ¿Puede continuar la aportación?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Puede continuar la aportación? |
| Entradas | Recuperar fuentes y resolver Configuracion |
| Salidas | Aportar propuesta o cancelar [sí]; Reunir impedimentos de registro [no] |

**Documentation exacta:**

> Distingue contexto y datos esenciales suficientes para aportar propuesta de impedimento propio. Una revisión sin antecedente recuperable no continúa como si fuese primera estimación; la falta de cobertura económica completa no es por sí sola un impedimento universal.

### 18. Aportar propuesta o cancelar

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Aportar propuesta o cancelar |
| Entradas | ¿Puede continuar la aportación? [sí] |
| Salidas | ¿Se aporta la propuesta para continuar? |

**Documentation exacta:**

> El Gestor aporta partidas previstas, cantidades o importes, fuentes, supuestos y fundamento de variaciones, diferenciando hechos conocidos y pendiente, o cancela antes de conservar. No modifica hechos reales o parámetros sin su procedimiento.

### 19. ¿Se aporta la propuesta para continuar?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Se aporta la propuesta para continuar? |
| Entradas | Aportar propuesta o cancelar |
| Salidas | Comprobar admisibilidad y cobertura [aporta propuesta]; Reunir cancelaciones previas [cancela] |

**Documentation exacta:**

> Distingue aportación para comprobar de cancelación comunicada por el Gestor. No acepta una propuesta inválida como cancelada ni exige información ficticia para poder cancelar.

### 20. Comprobar admisibilidad y cobertura

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comprobar admisibilidad y cobertura |
| Entradas | ¿Se aporta la propuesta para continuar? [aporta propuesta] |
| Salidas | ¿Es admisible la propuesta? |

**Documentation exacta:**

> Comprueba identidad de partidas, procedencia, unidades, reglas, configuración, correspondencias y cobertura. IVA requiere tratamiento de importe y porcentaje suficientes para su uso admitido; gastos fijos requieren modalidad, parámetros y base/moneda compatibles, sin base circular que incluya la propia imputación. Deshabilitar no prueba ausencia de costes o impuestos históricos. Distingue componente limitada admisible de propuesta estructuralmente inválida o condición indispensable ausente; no exige beneficio positivo ni datos exclusivos no aplicables.

### 21. ¿Es admisible la propuesta?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Es admisible la propuesta? |
| Entradas | Comprobar admisibilidad y cobertura |
| Salidas | Preparar interpretación y diferencias [sí]; Reunir impedimentos de registro [no] |

**Documentation exacta:**

> Permite continuar una propuesta íntegra en su cobertura declarada, completa o limitada cuando sea admisible. Un defecto propio imprescindible conduce a impedimento, sin versión válida ficticia.

### 22. Preparar interpretación y diferencias

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar interpretación y diferencias |
| Entradas | ¿Es admisible la propuesta? [sí] |
| Salidas | Presentar propuesta y cobertura |

**Documentation exacta:**

> Prepara resultados sustentados, supuestos, límites y diferencias con el antecedente. Identifica toda contribución estimada de IVA o gastos fijos configurados, aplica una sola vez el tratamiento admitido y comprueba su cobertura respecto de hechos conocidos para evitar duplicados. Separa realizado y estimación pendiente sin restarlos automáticamente; conserva criterio, horizonte, moneda y política de cálculo. No crea Pagos o apuntes, no altera impuestos históricos ni convierte pérdidas o desconocidos en beneficios o ceros.

### 23. Presentar propuesta y cobertura

**Corrección confirmada — 2026-11-14:** Documentation de esta acción conforme al bloque de esta ficha en texto y HTML del XMI actualizado. No requiere modificación adicional del diagrama.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Presentar propuesta y cobertura |
| Entradas | Preparar interpretación y diferencias |
| Salidas | Confirmar propuesta o cancelar |

**Documentation exacta:**

> Presenta al Gestor la propuesta que se conservaría, configuración aplicada relevante, diferencias y límites. No impone una fórmula de margen o resultado rentable ni amplía el alcance silenciosamente.

### 24. Confirmar propuesta o cancelar

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Confirmar propuesta o cancelar |
| Entradas | Presentar propuesta y cobertura |
| Salidas | ¿Confirma el Gestor el registro? |

**Documentation exacta:**

> El Gestor confirma el registro de la propuesta presentada o cancela antes de conservarla. La confirmación sólo solicita esta versión, no aprueba realizar, continuar o cancelar el curso.

### 25. ¿Confirma el Gestor el registro?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Confirma el Gestor el registro? |
| Entradas | Confirmar propuesta o cancelar |
| Salidas | Revalidar condiciones antes de conservar [sí]; Reunir cancelaciones previas [no] |

**Documentation exacta:**

> Encauza la confirmación de esa propuesta o su cancelación, sin atribuir al Sistema una decisión del Gestor ni eliminar una versión ya conservada.

### 26. Revalidar condiciones antes de conservar

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Revalidar condiciones antes de conservar |
| Entradas | ¿Confirma el Gestor el registro? [sí] |
| Salidas | ¿Qué resultado tiene la revalidación? |

**Documentation exacta:**

> Revalida permiso, disponibilidad, valores efectivos de Configuracion y condiciones aplicadas, cobertura y antecedente respecto de la propuesta presentada, y atiende cancelación comunicada antes de conservar. Cambios relevantes de habilitación, porcentaje, modalidad, base, moneda o política de cálculo no se aceptan silenciosamente: requieren el tratamiento de conflicto o impedimento correspondiente, sin confirmar otra propuesta o recalcular a espaldas del Gestor.

### 27. ¿Qué resultado tiene la revalidación?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Qué resultado tiene la revalidación? |
| Entradas | Revalidar condiciones antes de conservar |
| Salidas | Conservar o recuperar resultado de la petición [condiciones válidas]; Reunir cancelaciones previas [cancelación comunicada]; Reunir conflictos de registro [conflicto]; Reunir impedimentos de registro [impedimento] |

**Documentation exacta:**

> Distingue condiciones válidas, cancelación previa, conflicto por cambio relevante o impedimento de autorización y contexto. No confunde revocación de permiso con revisión concurrente.

### 28. Conservar o recuperar resultado de la petición

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Conservar o recuperar resultado de la petición |
| Entradas | ¿Qué resultado tiene la revalidación? [condiciones válidas] |
| Salidas | ¿Qué resultado puede comprobarse? |

**Documentation exacta:**

> Conserva conjuntamente versión, partidas, fundamento, cobertura y condiciones efectivamente aplicadas, incluidos parámetros de IVA/gastos fijos y política de cálculo cuando sean necesarios, o recupera el resultado de la misma petición ya conservada antes de nueva escritura. Recuperar no recalcula con Configuracion actual ni genera otra versión. Comprueba resultado real e integridad; atiende cancelación verificada antes del registro sin borrar versión confirmada o sobrescribir antecedentes.

### 29. ¿Qué resultado puede comprobarse?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Qué resultado puede comprobarse? |
| Entradas | Conservar o recuperar resultado de la petición |
| Salidas | Reunir resultado conservado [resultado conservado]; Reunir cancelaciones previas [cancelada sin nuevo registro]; Reunir conflictos de registro [conflicto]; Reunir impedimentos de registro [rechazo comprobado]; Reunir situaciones no verificables [no verificable] |

**Documentation exacta:**

> Distingue resultado conservado nuevo o existente, cancelación comprobada sin nuevo registro, conflicto, rechazo comprobado o conservación no verificable. Una respuesta perdida no prueba fracaso y una cabecera parcial no prueba éxito.

### 30. Reunir resultado conservado

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir resultado conservado |
| Entradas | Recuperar resultado ya conservado; ¿Qué resultado puede comprobarse? [resultado conservado] |
| Salidas | Revalidar acceso al resultado |

**Documentation exacta:**

> Reúne resultado existente recuperado al inicio o resultado nuevo o existente comprobado al conservar. Mantiene su identidad y diferencia de origen; no crea otra versión o sincroniza ejecuciones.

### 31. Revalidar acceso al resultado

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Revalidar acceso al resultado |
| Entradas | Reunir resultado conservado |
| Salidas | ¿Puede comunicarse el resultado? |

**Documentation exacta:**

> Comprueba autorización actual para comunicar el contenido del resultado conservado. Si cambió el acceso, mantiene el hecho registrado y limita la respuesta; no reinterpreta el registro como inexistente.

### 32. ¿Puede comunicarse el resultado?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Puede comunicarse el resultado? |
| Entradas | Revalidar acceso al resultado |
| Salidas | Comunicar versión y cobertura conservadas [sí]; Comunicar límite de acceso al resultado [no] |

**Documentation exacta:**

> Distingue comunicación autorizada del resultado de límite actual de acceso. La rama de límite no significa fallo de una conservación ya comprobada.

### 33. Comunicar versión y cobertura conservadas

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar versión y cobertura conservadas |
| Entradas | ¿Puede comunicarse el resultado? [sí] |
| Salidas | Reunir finalización del registro |

**Documentation exacta:**

> Comunica versión, contexto y cobertura permitidos, indicando si se registró ahora o se recuperó el resultado de la misma petición. No acredita recepción garantizada, cobro o decisión sobre el curso.

### 34. Comunicar límite de acceso al resultado

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar límite de acceso al resultado |
| Entradas | ¿Puede comunicarse el resultado? [no] |
| Salidas | Reunir finalización del registro |

**Documentation exacta:**

> Comunica únicamente el límite permitido de acceso o comunicación de un resultado conservado, sin divulgar contenido protegido, negar su conservación o eliminar la versión.

### 35. Reunir cancelaciones previas

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir cancelaciones previas |
| Entradas | ¿Continúa el Gestor con la solicitud? [cancela]; ¿Se aporta la propuesta para continuar? [cancela]; ¿Confirma el Gestor el registro? [no]; ¿Qué resultado tiene la revalidación? [cancelación comunicada]; ¿Qué resultado puede comprobarse? [cancelada sin nuevo registro] |
| Salidas | Comunicar cancelación sin nuevo registro |

**Documentation exacta:**

> Reúne cancelaciones comunicadas y comprobadas antes de una nueva conservación. No incluye una petición de borrar una versión ya registrada ni sincroniza ramas.

### 36. Comunicar cancelación sin nuevo registro

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar cancelación sin nuevo registro |
| Entradas | Reunir cancelaciones previas |
| Salidas | Reunir finalización del registro |

**Documentation exacta:**

> Comunica la cancelación anterior a conservar, sin nueva versión de la propuesta. Versiones anteriores y hechos reales permanecen intactos.

### 37. Reunir impedimentos de registro

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir impedimentos de registro |
| Entradas | ¿Está autorizada la actuación solicitada? [no]; ¿Son admisibles el Acta y el alcance? [no]; ¿Puede continuar la aportación? [no]; ¿Es admisible la propuesta? [no]; ¿Qué resultado tiene la revalidación? [impedimento]; ¿Qué resultado puede comprobarse? [rechazo comprobado] |
| Salidas | Comunicar registro impedido |

**Documentation exacta:**

> Reúne impedimentos de autorización, identidad, contexto o validez propia, y rechazo comprobado sin nueva operación. No incluye pérdida prevista, cobertura limitada admisible o conservación incierta como fracasos automáticos.

### 38. Comunicar registro impedido

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar registro impedido |
| Entradas | Reunir impedimentos de registro |
| Salidas | Reunir finalización del registro |

**Documentation exacta:**

> Comunica el impedimento o rechazo comprobado dentro del acceso permitido, sin anunciar la propuesta como nueva versión válida. No niega resultados anteriores ni altera hechos o versiones existentes.

### 39. Reunir conflictos de registro

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir conflictos de registro |
| Entradas | ¿Qué situación tiene la solicitud? [conflicto de intención]; ¿Qué resultado tiene la revalidación? [conflicto]; ¿Qué resultado puede comprobarse? [conflicto] |
| Salidas | Comunicar conflicto sin sobrescritura |

**Documentation exacta:**

> Reúne intención incompatible para una misma identidad o cambio relevante de antecedente y condiciones. No resuelve el conflicto por sobrescritura o nueva identidad automática.

### 40. Comunicar conflicto sin sobrescritura

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar conflicto sin sobrescritura |
| Entradas | Reunir conflictos de registro |
| Salidas | Reunir finalización del registro |

**Documentation exacta:**

> Comunica el conflicto con alcance permitido y mantiene versiones anteriores. No confirma otra propuesta, elige otro antecedente silenciosamente o ejecuta reintentos automáticos.

### 41. Reunir situaciones no verificables

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir situaciones no verificables |
| Entradas | ¿Qué situación tiene la solicitud? [pendiente o no verificable]; ¿Qué resultado puede comprobarse? [no verificable] |
| Salidas | Comunicar conservación no verificable |

**Documentation exacta:**

> Reúne petición pendiente o resultado no verificable inicial y conservación cuyo resultado no puede acreditarse. No los interpreta como fracaso definitivo o permiso para repetir a ciegas.

### 42. Comunicar conservación no verificable

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar conservación no verificable |
| Entradas | Reunir situaciones no verificables |
| Salidas | Reunir finalización del registro |

**Documentation exacta:**

> Comunica incertidumbre o situación pendiente dentro del acceso permitido y conserva la identidad necesaria para recuperación responsable. No inventa éxito, fracaso definitivo o otra versión por repetir la solicitud.

### 43. Reunir finalización del registro

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir finalización del registro |
| Entradas | Comunicar versión y cobertura conservadas; Comunicar límite de acceso al resultado; Comunicar cancelación sin nuevo registro; Comunicar registro impedido; Comunicar conflicto sin sobrescritura; Comunicar conservación no verificable |
| Salidas | Fin |

**Documentation exacta:**

> Reúne alternativamente resultado conservado comunicado, límite de acceso, cancelación, impedimento, conflicto o incertidumbre. Mantiene distintos significados y no sincroniza ramas.

### 44. Fin

| Campo | Valor |
| --- | --- |
| Tipo UML | Activity Final Node |
| Partición | Sistema |
| Nombre | Fin |
| Entradas | Reunir finalización del registro |
| Salidas | Ninguna |

**Documentation exacta:**

> Finaliza con el resultado de registro comunicado en su alcance real, preservando versiones anteriores, hechos económicos y situación académica, sin decidir realizar o cancelar el curso.

## 4. Control Flows y guardas

| Origen | Destino | Guarda |
| --- | --- | --- |
| Inicio | Solicitar registro de estimación | Sin guarda |
| Solicitar registro de estimación | Comprobar contexto y autorización | Sin guarda |
| Comprobar contexto y autorización | ¿Está autorizada la actuación solicitada? | Sin guarda |
| ¿Está autorizada la actuación solicitada? | Precisar contexto o cancelar la solicitud | sí |
| ¿Está autorizada la actuación solicitada? | Reunir impedimentos de registro | no |
| Precisar contexto o cancelar la solicitud | ¿Continúa el Gestor con la solicitud? | Sin guarda |
| ¿Continúa el Gestor con la solicitud? | Resolver Acta y alcance del registro | continúa |
| ¿Continúa el Gestor con la solicitud? | Reunir cancelaciones previas | cancela |
| Resolver Acta y alcance del registro | ¿Son admisibles el Acta y el alcance? | Sin guarda |
| ¿Son admisibles el Acta y el alcance? | Comprobar identidad y resultado de la solicitud | sí |
| ¿Son admisibles el Acta y el alcance? | Reunir impedimentos de registro | no |
| Comprobar identidad y resultado de la solicitud | ¿Qué situación tiene la solicitud? | Sin guarda |
| ¿Qué situación tiene la solicitud? | ¿Se solicita una revisión? | solicitud nueva |
| ¿Qué situación tiene la solicitud? | Recuperar resultado ya conservado | resultado conservado |
| ¿Qué situación tiene la solicitud? | Reunir conflictos de registro | conflicto de intención |
| ¿Qué situación tiene la solicitud? | Reunir situaciones no verificables | pendiente o no verificable |
| Recuperar resultado ya conservado | Reunir resultado conservado | Sin guarda |
| ¿Se solicita una revisión? | Recuperar antecedente de revisión | sí |
| ¿Se solicita una revisión? | Preparar contexto de primera estimación | no |
| Recuperar antecedente de revisión | Reunir contexto de estimación | Sin guarda |
| Preparar contexto de primera estimación | Reunir contexto de estimación | Sin guarda |
| Reunir contexto de estimación | Recuperar fuentes y resolver Configuracion | Sin guarda |
| Recuperar fuentes y resolver Configuracion | ¿Puede continuar la aportación? | Sin guarda |
| ¿Puede continuar la aportación? | Aportar propuesta o cancelar | sí |
| ¿Puede continuar la aportación? | Reunir impedimentos de registro | no |
| Aportar propuesta o cancelar | ¿Se aporta la propuesta para continuar? | Sin guarda |
| ¿Se aporta la propuesta para continuar? | Comprobar admisibilidad y cobertura | aporta propuesta |
| ¿Se aporta la propuesta para continuar? | Reunir cancelaciones previas | cancela |
| Comprobar admisibilidad y cobertura | ¿Es admisible la propuesta? | Sin guarda |
| ¿Es admisible la propuesta? | Preparar interpretación y diferencias | sí |
| ¿Es admisible la propuesta? | Reunir impedimentos de registro | no |
| Preparar interpretación y diferencias | Presentar propuesta y cobertura | Sin guarda |
| Presentar propuesta y cobertura | Confirmar propuesta o cancelar | Sin guarda |
| Confirmar propuesta o cancelar | ¿Confirma el Gestor el registro? | Sin guarda |
| ¿Confirma el Gestor el registro? | Revalidar condiciones antes de conservar | sí |
| ¿Confirma el Gestor el registro? | Reunir cancelaciones previas | no |
| Revalidar condiciones antes de conservar | ¿Qué resultado tiene la revalidación? | Sin guarda |
| ¿Qué resultado tiene la revalidación? | Conservar o recuperar resultado de la petición | condiciones válidas |
| ¿Qué resultado tiene la revalidación? | Reunir cancelaciones previas | cancelación comunicada |
| ¿Qué resultado tiene la revalidación? | Reunir conflictos de registro | conflicto |
| ¿Qué resultado tiene la revalidación? | Reunir impedimentos de registro | impedimento |
| Conservar o recuperar resultado de la petición | ¿Qué resultado puede comprobarse? | Sin guarda |
| ¿Qué resultado puede comprobarse? | Reunir resultado conservado | resultado conservado |
| ¿Qué resultado puede comprobarse? | Reunir cancelaciones previas | cancelada sin nuevo registro |
| ¿Qué resultado puede comprobarse? | Reunir conflictos de registro | conflicto |
| ¿Qué resultado puede comprobarse? | Reunir impedimentos de registro | rechazo comprobado |
| ¿Qué resultado puede comprobarse? | Reunir situaciones no verificables | no verificable |
| Reunir resultado conservado | Revalidar acceso al resultado | Sin guarda |
| Revalidar acceso al resultado | ¿Puede comunicarse el resultado? | Sin guarda |
| ¿Puede comunicarse el resultado? | Comunicar versión y cobertura conservadas | sí |
| ¿Puede comunicarse el resultado? | Comunicar límite de acceso al resultado | no |
| Comunicar versión y cobertura conservadas | Reunir finalización del registro | Sin guarda |
| Comunicar límite de acceso al resultado | Reunir finalización del registro | Sin guarda |
| Reunir cancelaciones previas | Comunicar cancelación sin nuevo registro | Sin guarda |
| Comunicar cancelación sin nuevo registro | Reunir finalización del registro | Sin guarda |
| Reunir impedimentos de registro | Comunicar registro impedido | Sin guarda |
| Comunicar registro impedido | Reunir finalización del registro | Sin guarda |
| Reunir conflictos de registro | Comunicar conflicto sin sobrescritura | Sin guarda |
| Comunicar conflicto sin sobrescritura | Reunir finalización del registro | Sin guarda |
| Reunir situaciones no verificables | Comunicar conservación no verificable | Sin guarda |
| Comunicar conservación no verificable | Reunir finalización del registro | Sin guarda |
| Reunir finalización del registro | Fin | Sin guarda |

Las guardas son textos de la propiedad Guard; los corchetes de presentación no forman parte del valor literal. Sin guarda significa propiedad vacía. Control Flows sin nombre visible. No se asocian condiciones a salidas de Merge o Action para sustituir decisiones explícitas.

## 5. Decisiones y resultados

Repetición conservada evita la preparación y nueva escritura; una situación incierta no se trata como nueva. Revisión recupera antecedente y primera estimación prepara sólo contexto de trabajo, con convergencia antes de las comprobaciones comunes. Cobertura limitada admisible sigue confirmación/conservación, sin beneficio positivo universal.

Los siete nodos Reunir son Merge Nodes; no Join ni sincronización. Las cinco salidas de comprobación de conservación distinguen resultado conservado, cancelación sin nuevo registro, conflicto, rechazo y resultado no verificable. La rama conservada mantiene si es nueva o existente y revalida su comunicación. Las cuatro salidas de revalidación previa distinguen validez, cancelación, conflicto e impedimento.

## 6. Trazabilidad con el caso de uso

| Parte del CU-101 | Representación |
| --- | --- |
| Solicitud, autorización y delimitación, pasos 1–4 | Inicio hasta comprobación de identidad de solicitud; actor precisa contexto o cancela. |
| A1/A2/A3 y recuperación de configuración | Revisión/primera estimación, contexto reunido y fuentes; escenario debe ser compatible y su selección no escribe otra versión por sí sola. |
| Aportación, comprobación y presentación, pasos 5–8 | Propuesta o cancelación, admisibilidad, interpretación y diferencias, presentación. A4 admite límites declarados; A7 no transforma pérdida en impedimento. |
| Confirmación y revalidación, pasos 9–10 | Confirmación/cancelación y resultados de revalidación. |
| Conservación y respuesta, pasos 11–12 | Conservar o recuperar petición, clasificar resultado y comunicar dentro del acceso actual. |
| A5/A6 y E1–E8 | Cancelaciones, repetición, impedimentos, conflictos, incertidumbre y recuperación sin bucle automático; respuesta perdida no revierte la versión. |

## 7. Correspondencia con el modelo y límites

No se añaden clases, operaciones o estados de dominio. Auditoria complementa sólo cuando corresponde y está habilitada; las versiones/histórico funcional no dependen de ella. No se modifican pagos, obligaciones, aplicaciones, apuntes, situación académica o decisión de realizar el Acta. DS no justificado por una interacción externa adicional en este alcance.

## 8. Validación documental y contraste material

44 nodos, dos particiones, 62 Control Flows, doce Decision Nodes, siete Merge Nodes y 31 guardas. Comprobados estructura y accesibilidad del grafo: una entrada/salida por Action, decisiones con una entrada y guardas no vacías/excluyentes por significado, Merge con varias entradas y una salida, Inicio sin entrada y Fin sin salida. Todos los nodos son alcanzables desde Inicio y pueden alcanzar Fin, sin bucles o Fork/Join. Documentación idéntica a la guía en diagrama, dos particiones y 44 nodos: 47 bloques.

Son comprobaciones documentales del grafo, no pruebas de ejecución, confirmación transaccional o solicitudes concurrentes. Nombres y significado no se abreviarán para ajustar figuras; se adaptará la disposición gráfica.

## 9. Estado y siguiente actuación

**Coordinación cerrada — 2026-11-14:** 5 comentarios confirmados, 47 descripciones conformes, 62 flujos y 31 guardas conservados. 1.2 Consolidado tras revisión compatible. No otra modificación o imagen requerida; evidencia y límites en Inventario §26.661. El contraste anterior mantiene su alcance histórico.

**Antecedente material anterior:**

**1.0 — Consolidado.** Contraste material cerrado: diagrama, dos particiones y 44 nodos tienen sus 47 Documentation conformes en texto y HTML. Nombres, tipos/marcadores, propietarios, particiones, 44 nodos, 62 flujos y 31 guardas conformes; sin duplicados, faltantes o conexiones inesperadas. Corrección de Presentar propuesta y cobertura confirmada junto a §3, ficha 23.

**Evidencia leída sin modificar:** fav(20261114-173623).xmi, SHA-256 9ce025d16e4a5f3dc551f692d13ebdb08d937b6f71e1d407e8a09914e4f156fc; inspección gráfica previa de DA-100 — Registrar una estimación económica de un Acta.jpg, SHA-256 636da8081c2bf58d17f09c2b64415149933b3b2c01995442846c01ef9304acca.

Revisión formal/global completada en §10 y fase 0.4 En revisión guardada antes de esta primera consolidación 1.0. El cierre material y documental no acredita ejecución de software o pruebas de concurrencia.

## 10. Revisión formal y global

**DA-000 §19: 43 criterios, 40 conformes en el alcance y tres no aplicables (17, 26, 36).**

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama | Conforme en el alcance | DA §1/CU §18: primera/revisión, repetición y resultados alternativos justifican claridad adicional. |
| 2 | dispone de una fuente principal identificada | Conforme en el alcance | DA §1: CU-101 identificado como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas | Conforme en el alcance | DA §1/6 y CU §§11–13: requisito, reglas, procesos y diseño con sus límites. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables | Conforme en el alcance | DA §1: precedentes sólo de forma documental; no se trasplanta el recorrido de consulta de rentabilidad. |
| 5 | su nivel de representación está declarado | Conforme en el alcance | DA §1: nivel funcional o conceptual declarado. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes | Conforme en el alcance | Representa comportamiento definido sin anticipar almacenamiento o motor. |
| 7 | las actividades tienen un significado claro | Conforme en el alcance | DA §3: acciones con significado y Documentation específicos. |
| 8 | la granularidad resulta coherente | Conforme en el alcance | Una solicitud de registro; no acción por campo, tabla o concepto económico. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado | Conforme en el alcance | DA §3/8: 44 nodos documentados; 47 bloques con diagrama y particiones. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación | Conforme en el alcance | Guía §2: texto junto a cada elemento; corrección puntual de Presentar propuesta y cobertura confirmada. |
| 11 | las decisiones representan condiciones reales del comportamiento | Conforme en el alcance | Doce decisiones sobre autorización, contexto, petición, variante, aportación, confirmación, conservación y acceso. |
| 12 | las decisiones están justificadas por fuentes responsables | Conforme en el alcance | DA §6: origen en doce pasos CU, A1–A8 y E1–E8. |
| 13 | las guardas expresan condiciones semánticas y comprensibles | Conforme en el alcance | 31 guardas con significado; cuatro situaciones iniciales, cuatro revalidaciones y cinco resultados de conservación. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional | Conforme en el alcance | Nombres legibles y significado funcional; números de pasos fuera de Name. |
| 15 | las alternativas relevantes están representadas | Conforme en el alcance | Primera/revisión, cobertura limitada, repetición, cancelación, conflicto y límite de acceso representados. |
| 16 | los `Merge Node` representan convergencia de alternativas | Conforme en el alcance | Siete Merge reúnen alternativas sin sincronizarlas. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real | No aplica | No concurrencia funcional; no Fork/Join que validar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones | Conforme en el alcance | Tipos Merge y marcadores conformes, diferenciados de Join. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación | Conforme en el alcance | No mecanismo transaccional, bloqueo o reintento concurrente impuesto por el DA. |
| 20 | las particiones aportan claridad sobre responsabilidades | Conforme en el alcance | Gestor solicita/aporta/confirma; Sistema comprueba/resuelve/conserva/comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes | Conforme en el alcance | Sistema es partición de responsabilidad; no nuevo Actor o clase. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto | Conforme en el alcance | Gestor representa el mismo papel canónico; la partición no recrea el Actor UML. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación | Conforme en el alcance | No actores, clases, servicios o componentes nuevos. |
| 24 | las excepciones significativas están correctamente representadas | Conforme en el alcance | Impedimento, conflicto y no verificable tienen convergencias/comunicaciones distintas. |
| 25 | las cancelaciones se diferencian de los fallos | Conforme en el alcance | Cancelación previa diferenciada de rechazo comprobado e incertidumbre. |
| 26 | las interrupciones se diferencian de la finalización ordinaria | No aplica | Respuesta perdida se trata en recuperación/no verificable; sin región de interrupción funcional nueva. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido | Conforme en el alcance | DA §5: resultados se derivan de ramas explícitas. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio | Conforme en el alcance | Solicitar o confirmar no acredita conservación; se comprueba el conjunto y resultado. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación | Conforme en el alcance | Propuesta, versión conservada y resultado existente diferenciados; revalidación antes de conservar. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado | Conforme en el alcance | Límite posterior de acceso comunica sin negar la versión conservada. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama | Conforme en el alcance | Sin infraestructura, transacción o procedimiento de reparación anticipados. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente | Conforme en el alcance | DA §6/CU §§11–13: trazabilidad suficiente de pasos, variantes y reglas. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica | Conforme en el alcance | Guía §2: 47 textos junto a elementos y 62 conexiones cuando existen sus extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques | Conforme en el alcance | Guía: comprobación por bloques; conexiones listadas una vez. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes | Conforme en el alcance | Inspección JPG registrada: nombres completos, ramas, puentes y convergencias legibles. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente | No aplica | Sin notas UML nuevas que sustituyan comportamiento. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor | Conforme en el alcance | XMI confirmado comprueba tipos/marcadores, propietarios, textos, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual | Conforme en el alcance | Inspección JPG separada; XMI corregido conserva definición gráfica salvo fecha técnica. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento | Conforme en el alcance | Fuente/guía y modelo DA representan el mismo recorrido, con 47 textos conformes. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica | Conforme en el alcance | Aportaciones identificadas por nombre y SHA; originales sólo leídos. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual | Conforme en el alcance | Se leen petición existente, conflicto, cancelación, conservación incierta y acceso limitado sin confundirlos. |
| 42 | su identificador y nombre permiten localizarlo de forma estable | Conforme en el alcance | DA-100 y nombre estable; ubicación 05-gestion-economica. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado | Conforme en el alcance | Índice DA refleja existencia, contraste y estado de la fase. |

Revisión global de 17 aspectos y dieciséis escenarios de aceptación en [CU-101 §21](../../../05-casos-uso/CU-10-economia/CU-101-Registrar-una-estimacion-economica-de-un-Acta.md#21-revisión-formal-y-global). Contraste material §9 conservado; sin cambios de Documentation o conexiones. Fuente y guía DA **1.0 Consolidadas**, después de guardar la fase 0.4 En revisión y cerrar la revisión global. Los estados de aquella fase descritos en las matrices son evidencia del proceso, no el estado vigente. Guía CU conserva vista futura independiente.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
