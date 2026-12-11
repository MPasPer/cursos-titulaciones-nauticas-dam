# DA-099 — Valorar la rentabilidad de un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-099 — Valorar la rentabilidad de un Acta.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-099 — Valorar la rentabilidad de un Acta |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Coordinación de Configuracion** | Cerrada — contraste XMI y revisión compatible conformes; disposición gráfica conservada |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-11-13 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Representa la valoración autorizada de rentabilidad de un Acta mediante interpretación de previsión, seguimiento y resultado según alcance, hechos y estimaciones sin duplicación, cobertura y atribución suficientes, margen opcional y limitable, revalidación y conservación exigible, con conclusiones fundadas o límites sin crear presupuestos, hechos o decisiones de realización, continuidad o cierre. |
| **Documentos relacionados** | CU-100 · DA-000 · CU-000 · DS-000 · NOM-002/004 · RF-000 · DOM-002 · PRC-002/015 · DC-027 |
| **Dependencias** | CU-100 §§3/7–10/18–19; DC-027 §§13.13–13.14; RF-ACT-007 y RF-ECO-002/002A/009; RN-ACT-009/010 y reglas económicas/SEG/AUD trazadas en CU |

**Situación vigente — 2026-11-14:** IVA/gastos fijos y política de cálculo en valoración/estimación cerrados: once comentarios confirmados mediante fav(3).xmi; **91 descripciones conformes**, texto/HTML de nodos y particiones coincidentes y comentarios de diagramas conformes. CU-100/CU-101, DA-099/100 y guías DA **1.2 Consolidados**. Nombres, tipos, particiones, conexiones, guardas y disposición gráfica conservados; no nuevas imágenes o modificaciones requeridas. Pagos y recursos siguen cerrados. Siguiente: delimitar el registro funcional de combustible. Inventario §26.661; plan §187.

## Índice

- [1. Alcance y correspondencia funcional](#1-alcance-y-correspondencia-funcional)
- [2. Diagrama y particiones](#2-diagrama-y-particiones)
- [3. Nodos canónicos](#3-nodos-canónicos)
  - [01. Inicio](#01-inicio)
  - [02. Solicitar valoración de rentabilidad](#02-solicitar-valoración-de-rentabilidad)
  - [03. Comprobar contexto y autorización](#03-comprobar-contexto-y-autorización)
  - [04. ¿Está autorizada la consulta solicitada?](#04-está-autorizada-la-consulta-solicitada)
  - [05. Precisar Acta y alcance de valoración](#05-precisar-acta-y-alcance-de-valoración)
  - [06. Resolver Acta y delimitar contexto](#06-resolver-acta-y-delimitar-contexto)
  - [07. Identificar fuentes y criterio del alcance](#07-identificar-fuentes-y-criterio-del-alcance)
  - [08. ¿Son admisibles el Acta y el alcance?](#08-son-admisibles-el-acta-y-el-alcance)
  - [09. Recuperar hechos y estimaciones pertinentes](#09-recuperar-hechos-y-estimaciones-pertinentes)
  - [10. Comprobar correspondencias y atribución](#10-comprobar-correspondencias-y-atribución)
  - [11. ¿Incluye el alcance una previsión?](#11-incluye-el-alcance-una-previsión)
  - [12. Interpretar previsión y supuestos](#12-interpretar-previsión-y-supuestos)
  - [13. Reunir alcance de la previsión](#13-reunir-alcance-de-la-previsión)
  - [14. ¿Incluye el alcance un seguimiento?](#14-incluye-el-alcance-un-seguimiento)
  - [15. Interpretar resultado conocido y estimación restante](#15-interpretar-resultado-conocido-y-estimación-restante)
  - [16. Reunir alcance del seguimiento](#16-reunir-alcance-del-seguimiento)
  - [17. ¿Incluye el alcance un resultado final o revisado?](#17-incluye-el-alcance-un-resultado-final-o-revisado)
  - [18. Interpretar resultado y antecedentes de revisión](#18-interpretar-resultado-y-antecedentes-de-revisión)
  - [19. Reunir alcance del resultado](#19-reunir-alcance-del-resultado)
  - [20. Valorar cobertura y coherencia económica](#20-valorar-cobertura-y-coherencia-económica)
  - [21. ¿Pueden fundamentarse las conclusiones del alcance?](#21-pueden-fundamentarse-las-conclusiones-del-alcance)
  - [22. Preparar valoración o estimación fundamentadas](#22-preparar-valoración-o-estimación-fundamentadas)
  - [23. Preparar información conocida y límites](#23-preparar-información-conocida-y-límites)
  - [24. Reunir valoración y alcance conocido](#24-reunir-valoración-y-alcance-conocido)
  - [25. ¿Se ha solicitado margen?](#25-se-ha-solicitado-margen)
  - [26. Comprobar regla y base del margen](#26-comprobar-regla-y-base-del-margen)
  - [27. ¿Puede fundamentarse el margen solicitado?](#27-puede-fundamentarse-el-margen-solicitado)
  - [28. Preparar margen fundamentado](#28-preparar-margen-fundamentado)
  - [29. Preparar límites del margen](#29-preparar-límites-del-margen)
  - [30. Reunir alcance del margen](#30-reunir-alcance-del-margen)
  - [31. Reunir valoración y límites diferenciados](#31-reunir-valoración-y-límites-diferenciados)
  - [32. Revalidar autorización y vigencia de respuesta](#32-revalidar-autorización-y-vigencia-de-respuesta)
  - [33. ¿Puede comunicarse una respuesta vigente y autorizada?](#33-puede-comunicarse-una-respuesta-vigente-y-autorizada)
  - [34. Conservar fundamento y trazabilidad exigibles](#34-conservar-fundamento-y-trazabilidad-exigibles)
  - [35. ¿Está satisfecha la conservación exigible?](#35-está-satisfecha-la-conservación-exigible)
  - [36. Comunicar valoración y alcance autorizados](#36-comunicar-valoración-y-alcance-autorizados)
  - [37. Comunicar límites de conservación](#37-comunicar-límites-de-conservación)
  - [38. Reunir finalización de la consulta](#38-reunir-finalización-de-la-consulta)
  - [39. Reunir impedimentos de consulta](#39-reunir-impedimentos-de-consulta)
  - [40. Comunicar consulta impedida](#40-comunicar-consulta-impedida)
  - [41. Fin](#41-fin)
- [4. Control Flows canónicos](#4-control-flows-canónicos)
- [5. Recorridos, resultados y trazabilidad](#5-recorridos-resultados-y-trazabilidad)
- [6. Construcción, comprobación y estado](#6-construcción-comprobación-y-estado)
- [7. Contraste y cierre material — 2026-11-13](#7-contraste-y-cierre-material--2026-11-13)
- [8. Revisión formal y global](#8-revisión-formal-y-global)
- [9. Primera consolidación](#9-primera-consolidación)

## 1. Alcance y correspondencia funcional

Nivel **funcional o conceptual**. Fuente principal: [CU-100 — Valorar la rentabilidad de un Acta](../../../05-casos-uso/CU-10-economia/CU-100-Valorar-la-rentabilidad-de-un-Acta.md), §§3, 7–10 y 18–19. DC-027, RF/RN y PRC se utilizan dentro de la aportación y fronteras trazadas por el CU; no se adoptan fórmulas o políticas nuevas. DA-098 sirve como precedente documental, sin copiar su objetivo de listado/detalle; DA-097 no impone un bucle de síntesis de unidades a esta valoración.

El alcance interpretable incluye al menos una modalidad pertinente, sin obligar a seleccionarla como filtro explícito universal. Las tres decisiones de inclusión permiten una o varias modalidades sin exigirlas todas. Sus bloques se recorren sólo cuando forman parte del alcance; no son tres cálculos obligatorios, ejecuciones paralelas o fases forzosas del curso. Un alcance sin modalidad interpretable es una delimitación esencial no resuelta, no una valoración vacía válida.

La previsión puede fundamentarse sin hechos realizados. Seguimiento distingue resultado conocido y estimación restante; el resultado final/revisado conserva correcciones y antecedentes sin afirmar cierre académico o completitud por su nombre. La falta de estimaciones o criterio suficientes se conserva como límite; no crea presupuesto, movimiento o fuente de datos. Ninguna rama obliga a un formulario de estimaciones.

La suficiencia se valora con límites por modalidad y parte de la respuesta. Si alguna conclusión solicitada no puede fundamentarse, Preparar información conocida y límites conserva las demás partes fundadas. El margen opcional tiene su propia comprobación: indeterminación del margen no elimina la valoración interpretable. No se inventa fórmula, conversión, imputación íntegra o rentabilidad cero por falta de datos.

La finalidad institucional no modifica el signo económico ni obliga a beneficio positivo. La valoración informa al Gestor, sin realizar, continuar, cancelar o cerrar el curso ni neutralizar condiciones obligatorias. Satisfacción de obligaciones, cobro/pago y rentabilidad conservan objetivos distintos. La conservación sólo se exige en su alcance real, preservando antecedente cuando corresponda y sin instantánea o Auditoria universal.

## 2. Diagrama y particiones

Diagrama a crear: **DA-099 — Valorar la rentabilidad de un Acta**. Reutilizar el contenedor de actividades existente y la representación de Visual Paradigm; no crear una Activity independiente adicional ni recrear elementos conformes.

**Documentation exacta del diagrama:**

> Representa la valoración autorizada de rentabilidad de un Acta mediante interpretación de previsión, seguimiento y resultado según alcance, hechos y estimaciones sin duplicación, cobertura y atribución suficientes, margen opcional y limitable, revalidación y conservación exigible, con conclusiones fundadas o límites sin crear presupuestos, hechos o decisiones de realización, continuidad o cierre.

**Activity Partition — Gestor:**

> Representa al Gestor que solicita la valoración e identifica Acta, alcance, modalidades y margen pertinentes bajo autorización efectiva, sin acceso económico universal.

**Activity Partition — Sistema:**

> Representa las responsabilidades funcionales de resolver contexto, recuperar e interpretar información económica, valorar modalidades y margen, revalidar, conservar lo exigible y comunicar respuesta o límites; no es un Actor externo ni una clase nueva.

Gestor a la izquierda y Sistema a la derecha. Inicio, solicitud y precisión del alcance en Gestor; resto en Sistema. Nodos en el contenedor de actividades existente, con su partición. Los números de ficha no forman parte de Name o Documentation.

## 3. Nodos canónicos

### 01. Inicio

| Campo | Valor |
| --- | --- |
| Tipo UML | Initial Node |
| Partición | Gestor |
| Nombre | Inicio |

**Documentation exacta:**

> Inicia una solicitud de valoración de rentabilidad de un Acta sin presuponer autorización, información suficiente o beneficio positivo.

### 02. Solicitar valoración de rentabilidad

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Solicitar valoración de rentabilidad |

**Corrección confirmada — 2026-11-13:** Name **Solicitar valoración de rentabilidad** conforme en imagen y fav(7).xmi. Documentation y conexiones conservadas; sin cambios pendientes.

**Documentation exacta:**

> El Gestor identifica el Acta y alcance inicial para conocer su valoración económica, sin proponer un movimiento o decidir por este recorrido la realización o continuidad del curso.

### 03. Comprobar contexto y autorización

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comprobar contexto y autorización |

**Documentation exacta:**

> Comprueba identidad, contexto y autorización de acceso a la actuación y ámbito solicitado. El papel de Gestor no concede acceso económico universal.

### 04. ¿Está autorizada la consulta solicitada?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Está autorizada la consulta solicitada? |

**Documentation exacta:**

> Distingue autorización suficiente para continuar de impedimento inicial, sin revelar información económica protegida.

### 05. Precisar Acta y alcance de valoración

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Precisar Acta y alcance de valoración |

**Documentation exacta:**

> El Gestor precisa Acta y alcance pertinente, con periodo o momento de corte, modalidad, criterio y margen solicitado cuando corresponda. No exige todos estos filtros ni todas las modalidades como entradas universales.

### 06. Resolver Acta y delimitar contexto

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Resolver Acta y delimitar contexto |

**Documentation exacta:**

> Resuelve el Acta y contexto, interpreta alcance y autorización de la propuesta y distingue disponibilidad ordinaria de acceso histórico permitido. No sustituye Acta, periodo o criterio silenciosamente ni restaura el Acta para consultar su historia.

### 07. Identificar fuentes y criterio del alcance

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Identificar fuentes y criterio del alcance |

**Documentation exacta:**

> Identifica fuentes, criterio, periodos, monedas y antecedentes autorizados y resuelve Configuracion efectiva de Empresa: control económico y, para los usos aplicables, IVA, gastos fijos y política de cálculo. Distingue habilitación esencial no resoluble de parámetros o información de una componente económica insuficientes, que pueden comunicarse como límite. No exige datos exclusivos de funciones no utilizadas ni sustituye condiciones históricas del hecho por valores actuales.

### 08. ¿Son admisibles el Acta y el alcance?

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Son admisibles el Acta y el alcance? |

**Documentation exacta:**

> Comprueba identidad, autorización de la propuesta, habilitación de la actuación ordinaria y significado esencial del alcance y sus modalidades. Control económico deshabilitado o habilitación esencial no resoluble impiden esta nueva valoración ordinaria, sin borrar resultados anteriores. La insuficiencia económica de una componente permite información limitada si el alcance sigue siendo admisible; no se convierte en cero o habilitación supuesta.

### 09. Recuperar hechos y estimaciones pertinentes

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Recuperar hechos y estimaciones pertinentes |

**Documentation exacta:**

> Recupera únicamente hechos, estimaciones y antecedentes disponibles y autorizados con procedencia y contexto histórico. No fabrica datos, un presupuesto o una fuente de estimaciones inexistente para completar la valoración.

### 10. Comprobar correspondencias y atribución

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comprobar correspondencias y atribución |

**Documentation exacta:**

> Comprueba identidad, correspondencias y atribución sin duplicar hechos por varias rutas ni sumar Pago, aplicación y apunte como efectos nuevos. Distingue importe total e imputado, base y conjunto de reparto, previsión y realización. Antes de agregar gastos fijos configurados comprueba qué coste y cobertura ya representan los hechos conocidos; no suma dos veces la misma contribución ni resta automáticamente realizado de previsto sin correspondencia suficiente.

### 11. ¿Incluye el alcance una previsión?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Incluye el alcance una previsión? |

**Documentation exacta:**

> Distingue modalidad prevista incluida en el alcance interpretado de continuación sin ella. No obliga a producir una previsión por solicitar otra modalidad.

### 12. Interpretar previsión y supuestos

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Interpretar previsión y supuestos |

**Documentation exacta:**

> Interpreta ingresos esperados y costes o gastos estimados con procedencia, supuestos y criterio disponibles. Una previsión puede ser fundada sin hechos realizados; la falta de estimaciones se conserva como límite y no genera presupuesto o movimientos ficticios.

### 13. Reunir alcance de la previsión

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir alcance de la previsión |

**Documentation exacta:**

> Reúne alternativamente interpretación de previsión, con sus posibles límites, o continuación sin modalidad prevista. No sincroniza ramas ni convierte estimaciones en hechos.

### 14. ¿Incluye el alcance un seguimiento?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Incluye el alcance un seguimiento? |

**Documentation exacta:**

> Distingue seguimiento incluido en el alcance de continuación sin él, sin exigir resultado definitivo o previsión final para toda consulta.

### 15. Interpretar resultado conocido y estimación restante

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Interpretar resultado conocido y estimación restante |

**Documentation exacta:**

> Interpreta hechos conocidos e importes pendientes según criterio y estimación restante cuando exista fundamento. Separa resultado a la fecha de previsión final revisada; una parte restante indeterminada no elimina el resultado conocido, y pendiente de cobro no es dinero recibido.

### 16. Reunir alcance del seguimiento

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir alcance del seguimiento |

**Documentation exacta:**

> Reúne alternativamente interpretación de seguimiento o continuación sin esta modalidad, conservando diferencias entre conocido, pendiente, estimado y limitado, sin sincronización.

### 17. ¿Incluye el alcance un resultado final o revisado?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Incluye el alcance un resultado final o revisado? |

**Documentation exacta:**

> Distingue resultado final o revisado incluido en el alcance de continuación sin él. Denominar final a la modalidad no demuestra cobertura completa o cierre académico.

### 18. Interpretar resultado y antecedentes de revisión

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Interpretar resultado y antecedentes de revisión |

**Documentation exacta:**

> Interpreta ingresos, costes o gastos, correcciones y antecedentes atribuibles al alcance y periodo. Conserva procedencia y límites; un ajuste posterior puede explicar una variación sin reconstruir supuestos históricos ausentes o sobrescribir una valoración anterior.

### 19. Reunir alcance del resultado

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir alcance del resultado |

**Documentation exacta:**

> Reúne alternativamente interpretación de resultado final o revisado o continuación sin esa modalidad. No iguala resultado económico a estimación ni sincroniza ramas.

### 20. Valorar cobertura y coherencia económica

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Valorar cobertura y coherencia económica |

**Documentation exacta:**

> Valora cobertura, criterio, periodos, monedas e ingresos y costes de cada modalidad. IVA utilizado distingue importes con o sin IVA y porcentaje específico del hecho frente a propuesta por defecto admitida, sin aplicarlo dos veces. Gastos fijos configurados aportan estimación identificada sólo en usos admitidos: importe por Acta con moneda o porcentaje sobre base conocida compatible, excluyendo la propia imputación. Función deshabilitada no prueba ausencia real de impuestos o costes; reglas, base o parámetros insuficientes limitan la componente y la conclusión conjunta sin borrar las partes interpretables ni crear hechos.

### 21. ¿Pueden fundamentarse las conclusiones del alcance?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Pueden fundamentarse las conclusiones del alcance? |

**Documentation exacta:**

> Distingue fundamento suficiente de conclusiones solicitadas de información parcial o indeterminada. La insuficiencia de una modalidad no invalida partes fundadas de otras; las estimaciones permanecen identificadas incluso cuando son suficientes.

### 22. Preparar valoración o estimación fundamentadas

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar valoración o estimación fundamentadas |

**Documentation exacta:**

> Prepara las conclusiones económicas suficientemente sustentadas y su desglose, identificando estimaciones y supuestos. Beneficio, pérdida y eventual cuantía nula requieren criterio y cobertura suficientes; la finalidad institucional no cambia el signo económico ni decide la realización del curso.

### 23. Preparar información conocida y límites

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar información conocida y límites |

**Documentation exacta:**

> Prepara las partes interpretables y sus conclusiones fundadas, si existen, con límites por modalidad, cobertura, criterio o atribución. No presenta un subconjunto como completo ni la falta de datos como ingresos o costes cero, equilibrio o ganancia.

### 24. Reunir valoración y alcance conocido

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir valoración y alcance conocido |

**Documentation exacta:**

> Reúne alternativamente valoración o estimación suficientemente fundamentadas e información con límites, manteniendo el significado de cada parte sin sincronizar o igualar resultados.

### 25. ¿Se ha solicitado margen?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Se ha solicitado margen? |

**Documentation exacta:**

> Distingue margen solicitado del recorrido sin margen; la valoración no obliga a presentar un porcentaje o fórmula de margen.

### 26. Comprobar regla y base del margen

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comprobar regla y base del margen |

**Documentation exacta:**

> Comprueba si existe regla definida y base económica, cobertura, periodo y moneda suficientes para el margen solicitado. No impone porcentaje, denominador, fórmula universal o criterio alternativo no solicitado.

### 27. ¿Puede fundamentarse el margen solicitado?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Puede fundamentarse el margen solicitado? |

**Documentation exacta:**

> Distingue margen fundamentable en su base declarada de margen limitado o indeterminado. Un margen no determinable no elimina otras conclusiones económicas interpretables.

### 28. Preparar margen fundamentado

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar margen fundamentado |

**Documentation exacta:**

> Prepara sólo el margen sustentado por regla y base suficientes, con fundamento y alcance explícitos. No convierte una magnitud parcial en valoración completa del Acta.

### 29. Preparar límites del margen

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar límites del margen |

**Corrección confirmada — 2026-11-13:** Guard **no** del flujo **¿Puede fundamentarse el margen solicitado? → Preparar límites del margen** conforme en imagen y fav(7).xmi. Action, Documentation y extremos conservados; sin cambios pendientes.

**Documentation exacta:**

> Expresa el límite del margen solicitado sin inventar una regla, valor cero o porcentaje. Conserva valoración, estimación y desglose interpretables con sus límites propios.

### 30. Reunir alcance del margen

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir alcance del margen |

**Documentation exacta:**

> Reúne alternativamente margen fundamentado, límites del margen o continuación sin margen solicitado, sin sincronización ni cambio de significado de la valoración.

### 31. Reunir valoración y límites diferenciados

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Reunir valoración y límites diferenciados |

**Documentation exacta:**

> Reúne valoración, desglose, procedencia, supuestos y límites diferenciados de modalidades y margen. Distingue reconocido, cobrado o pagado y previsto; tasas externas no son ingreso propio automático, ni rentabilidad acredita obligaciones satisfechas.

### 32. Revalidar autorización y vigencia de respuesta

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Revalidar autorización y vigencia de respuesta |

**Documentation exacta:**

> Revalida autorización, habilitación, contexto, alcance, condiciones de Configuracion aplicadas y vigencia suficiente del contenido antes de comunicarlo. Un cambio relevante no se incorpora silenciosamente ni permite presentar como vigente un resultado calculado con otras condiciones; comunica el impedimento o límite permitido, sin bloqueo, instantánea física o recálculo automático en bucle.

### 33. ¿Puede comunicarse una respuesta vigente y autorizada?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Puede comunicarse una respuesta vigente y autorizada? |

**Documentation exacta:**

> Distingue respuesta suficientemente vigente y autorizada de impedimento por contexto, permiso o vigencia insuficientes. No comunica como actual o permitido contenido obsoleto o fuera de alcance.

### 34. Conservar fundamento y trazabilidad exigibles

**Documentation confirmada — 2026-11-14:** comentario de este elemento conforme en texto/HTML del XMI. Nombre, tipo, partición, conexiones, guardas y geometría conservados; sin modificación adicional.

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Conservar fundamento y trazabilidad exigibles |

**Documentation exacta:**

> Conserva fundamento, alcance, referencias, supuestos, límites y condiciones de Configuracion efectivamente aplicadas, incluida la política de cálculo cuando sea necesaria, conforme a la exigencia real. Una revisión mantiene antecedente sin sobrescribir la valoración previa; cambios posteriores no recalculan el histórico. Sin exigencia adicional no crea otro registro ni impone Auditoria universal.

### 35. ¿Está satisfecha la conservación exigible?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Está satisfecha la conservación exigible? |

**Documentation exacta:**

> Distingue conservación exigible satisfecha, incluida ausencia de exigencia adicional, de conservación incompleta o indeterminada que debe comunicarse como límite.

### 36. Comunicar valoración y alcance autorizados

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar valoración y alcance autorizados |

**Documentation exacta:**

> Comunica valoración o estimación fundadas, información conocida y límites permitidos según recorrido, con conservación exigible satisfecha. No decide realizar, continuar, cancelar o cerrar el curso ni neutraliza condiciones obligatorias por el interés institucional.

### 37. Comunicar límites de conservación

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar límites de conservación |

**Documentation exacta:**

> Comunica únicamente alcance permitido y límite de conservación no satisfecha, sin éxito íntegro ficticio, repetir consulta, borrar hechos o suponer rollback.

### 38. Reunir finalización de la consulta

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir finalización de la consulta |

**Documentation exacta:**

> Reúne alternativamente comunicación de valoración, límites de conservación o impedimento. No iguala resultados ni sincroniza ramas.

### 39. Reunir impedimentos de consulta

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir impedimentos de consulta |

**Documentation exacta:**

> Reúne impedimentos de autorización inicial, Acta o alcance esenciales y revalidación. La falta de información económica o de margen suficiente sigue sus ramas de límites y no impide por sí sola toda la consulta.

### 40. Comunicar consulta impedida

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar consulta impedida |

**Documentation exacta:**

> Comunica impedimento y motivo permitido sin revelar información protegida, valorar otra Acta o fabricar una conclusión económica. No modifica los hechos existentes.

### 41. Fin

| Campo | Valor |
| --- | --- |
| Tipo UML | Activity Final Node |
| Partición | Sistema |
| Nombre | Fin |

**Documentation exacta:**

> Finaliza la consulta con valoración, estimación, información limitada, impedimento o límites de conservación comunicados, sin crear presupuesto, hecho económico o decisión de realización, continuidad o cierre.

## 4. Control Flows canónicos

Control Flows sin nombre visible. Introducir sí/no en Guard sin corchetes literales; Sin guarda corresponde a propiedad vacía. Los siete Reunir son Merge Nodes de alternativas; no Fork/Join, bucles o concurrencia impuesta.

| Origen | Destino | Guarda |
| --- | --- | --- |
| Inicio | Solicitar valoración de rentabilidad | Sin guarda |
| Solicitar valoración de rentabilidad | Comprobar contexto y autorización | Sin guarda |
| Comprobar contexto y autorización | ¿Está autorizada la consulta solicitada? | Sin guarda |
| ¿Está autorizada la consulta solicitada? | Precisar Acta y alcance de valoración | sí |
| ¿Está autorizada la consulta solicitada? | Reunir impedimentos de consulta | no |
| Precisar Acta y alcance de valoración | Resolver Acta y delimitar contexto | Sin guarda |
| Resolver Acta y delimitar contexto | Identificar fuentes y criterio del alcance | Sin guarda |
| Identificar fuentes y criterio del alcance | ¿Son admisibles el Acta y el alcance? | Sin guarda |
| ¿Son admisibles el Acta y el alcance? | Recuperar hechos y estimaciones pertinentes | sí |
| ¿Son admisibles el Acta y el alcance? | Reunir impedimentos de consulta | no |
| Recuperar hechos y estimaciones pertinentes | Comprobar correspondencias y atribución | Sin guarda |
| Comprobar correspondencias y atribución | ¿Incluye el alcance una previsión? | Sin guarda |
| ¿Incluye el alcance una previsión? | Interpretar previsión y supuestos | sí |
| ¿Incluye el alcance una previsión? | Reunir alcance de la previsión | no |
| Interpretar previsión y supuestos | Reunir alcance de la previsión | Sin guarda |
| Reunir alcance de la previsión | ¿Incluye el alcance un seguimiento? | Sin guarda |
| ¿Incluye el alcance un seguimiento? | Interpretar resultado conocido y estimación restante | sí |
| ¿Incluye el alcance un seguimiento? | Reunir alcance del seguimiento | no |
| Interpretar resultado conocido y estimación restante | Reunir alcance del seguimiento | Sin guarda |
| Reunir alcance del seguimiento | ¿Incluye el alcance un resultado final o revisado? | Sin guarda |
| ¿Incluye el alcance un resultado final o revisado? | Interpretar resultado y antecedentes de revisión | sí |
| ¿Incluye el alcance un resultado final o revisado? | Reunir alcance del resultado | no |
| Interpretar resultado y antecedentes de revisión | Reunir alcance del resultado | Sin guarda |
| Reunir alcance del resultado | Valorar cobertura y coherencia económica | Sin guarda |
| Valorar cobertura y coherencia económica | ¿Pueden fundamentarse las conclusiones del alcance? | Sin guarda |
| ¿Pueden fundamentarse las conclusiones del alcance? | Preparar valoración o estimación fundamentadas | sí |
| ¿Pueden fundamentarse las conclusiones del alcance? | Preparar información conocida y límites | no |
| Preparar valoración o estimación fundamentadas | Reunir valoración y alcance conocido | Sin guarda |
| Preparar información conocida y límites | Reunir valoración y alcance conocido | Sin guarda |
| Reunir valoración y alcance conocido | ¿Se ha solicitado margen? | Sin guarda |
| ¿Se ha solicitado margen? | Comprobar regla y base del margen | sí |
| ¿Se ha solicitado margen? | Reunir alcance del margen | no |
| Comprobar regla y base del margen | ¿Puede fundamentarse el margen solicitado? | Sin guarda |
| ¿Puede fundamentarse el margen solicitado? | Preparar margen fundamentado | sí |
| ¿Puede fundamentarse el margen solicitado? | Preparar límites del margen | no |
| Preparar margen fundamentado | Reunir alcance del margen | Sin guarda |
| Preparar límites del margen | Reunir alcance del margen | Sin guarda |
| Reunir alcance del margen | Reunir valoración y límites diferenciados | Sin guarda |
| Reunir valoración y límites diferenciados | Revalidar autorización y vigencia de respuesta | Sin guarda |
| Revalidar autorización y vigencia de respuesta | ¿Puede comunicarse una respuesta vigente y autorizada? | Sin guarda |
| ¿Puede comunicarse una respuesta vigente y autorizada? | Conservar fundamento y trazabilidad exigibles | sí |
| ¿Puede comunicarse una respuesta vigente y autorizada? | Reunir impedimentos de consulta | no |
| Conservar fundamento y trazabilidad exigibles | ¿Está satisfecha la conservación exigible? | Sin guarda |
| ¿Está satisfecha la conservación exigible? | Comunicar valoración y alcance autorizados | sí |
| ¿Está satisfecha la conservación exigible? | Comunicar límites de conservación | no |
| Comunicar valoración y alcance autorizados | Reunir finalización de la consulta | Sin guarda |
| Comunicar límites de conservación | Reunir finalización de la consulta | Sin guarda |
| Reunir finalización de la consulta | Fin | Sin guarda |
| Reunir impedimentos de consulta | Comunicar consulta impedida | Sin guarda |
| Comunicar consulta impedida | Reunir finalización de la consulta | Sin guarda |

## 5. Recorridos, resultados y trazabilidad

| Fuente CU-100 | Representación y continuidad |
| --- | --- |
| Pasos 1–5; E1/E2; A7 | Solicitud, acceso, precisión, resolución e identificación del alcance/fuentes; impedimentos esenciales a su Merge. Histórico autorizado no restaura Acta. |
| Pasos 6–7; E3/E4; criterios 5–7/13 | Recuperación y correspondencias: hechos/estimaciones, total/imputado y efectos sin duplicación, con límites de información o atribución. |
| Paso 8; A1 | Inclusión de previsión e interpretación de supuestos sin exigir realización. |
| Paso 8; A2 | Inclusión de seguimiento; conocido y restante diferenciados, aun si una parte es limitada. |
| Paso 8; A3 | Inclusión de resultado final/revisado con procedencia, correcciones y antecedentes. |
| Paso 9; A4/A5; E3/E4 | Cobertura por modalidad; valoración o estimación fundadas o información conocida con límites. Pérdida no es impedimento y ausencia requiere fundamento. |
| Paso 10; A6/E5 | Margen solicitado, regla/base suficientes, preparación fundada o limitada; sin margen, continuación a su Merge. |
| Paso 11 | Reunión de contenido, procedencia, supuestos y límites diferenciados. |
| Paso 12; E6 | Revalidación; respuesta vigente/autorizada o impedimento, sin recálculo automático. |
| Pasos 13–14; A8/E7 | Conservación realmente exigible y antecedente pertinente; respuesta, límites de conservación o impedimento comunicados. |

Los tres bloques de modalidad pueden combinarse dentro de una solicitud, sin sumar hecho realizado y previsión del mismo efecto sin correspondencia justificada. La rama de información limitada puede conservar conclusiones suficientes de otras modalidades; la convergencia no iguala sus resultados. La consulta no registra hechos para completar entradas, ni comunica por sí sola una decisión del Gestor o recepción acreditada.

## 6. Construcción, comprobación y estado

**Coordinación cerrada — 2026-11-14:** 6 comentarios confirmados, 44 descripciones conformes, 50 flujos y 20 guardas conservados. 1.2 Consolidado tras revisión compatible. No otra modificación o imagen requerida; evidencia y límites en Inventario §26.661. El contraste anterior mantiene su alcance histórico.

**Antecedente material anterior:**

41 nodos, dos particiones, 50 Control Flows, diez Decision Nodes, siete Merge Nodes y 20 guardas. Fuente y guía secuencial DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-099-Implementacion-Visual-Paradigm.md`) **1.0 — Consolidado**. Descripciones exactas junto a cada elemento e índice al principio. La guía indica conexiones sólo cuando existen ambos extremos.

Comprobación documental estructural realizada: extremos existentes, flujos únicos, alcanzabilidad de todos los nodos desde Inicio y hacia Fin, una entrada y salida por Action, decisiones con una entrada y dos salidas sí/no, Merge con varias entradas y una salida. Comprobadas continuidades de modalidades opcionales, información limitada y margen no fundamentable. No prueba ejecutable de cálculos, permisos, recuperación o persistencia.

Construcción y contraste material cerrados con imagen actualizada y fav(7).xmi conformes, incluidos Name del paso 2 y Guard del paso 29. Revisión formal/global completada en §8. Fuente CU/DA y guía DA en 1.0 Consolidado tras fase 0.1 En revisión guardada; primera consolidación en §9. Guía CU 0.1 En elaboración por futura vista independiente. No DS adicional justificado o numerado por este recorrido.

No hay diagrama de clases que modificar. DC-027 — Economía, pagos y trazabilidad contable conserva su perfil y cierre. Previsiones/versiones, fuentes, reglas monetarias e integridad ejecutables mantienen sus pendientes antes de implementación.

## 7. Contraste y cierre material — 2026-11-13

Imagen **DA-099 — Valorar la rentabilidad de un Acta.jpg** y **fav(6).xmi**, aportados el 2026-11-13; SHA-256 del XMI **d495eb33b64912c715ba101d0a7c4a621ea32a9f21667dd7cca76fafd3e1e05c**. Originales sólo leídos. Esta primera aportación permitió detectar las dos diferencias posteriormente resueltas.

**Confirmación y cierre — 2026-11-13:** imagen **DA-099 — Valorar la rentabilidad de un Acta(1).jpg** y **fav(7).xmi**, SHA-256 del XMI **e42c18401e9ebe905e6e312c5214977e41224e96fc77648cc6f49bf521ee3f40**. La imagen muestra el nombre de solicitud completo y la guarda no hacia Preparar límites del margen; el XMI confirma ambos y conserva el resto de estructura y Documentation. Originales sólo leídos; los sufijos identifican estas aportaciones y no son errores de nomenclatura.

| Comprobación | Resultado |
| --- | --- |
| Estructura | 41 nodos: 22 Action, diez Decision Nodes, siete Merge Nodes, Inicio y Fin; dos particiones y 50 Control Flows. Sin faltas o duplicados; tipos representados, pertenencias y extremos gráficos/semánticos conformes. |
| Nombres | Todos los nombres conformes. Name de Solicitar valoración de rentabilidad corregido y confirmado en imagen/fav(7).xmi, sin recrear el elemento. |
| Documentation | Los 44 bloques coinciden en texto normalizado plano/enriquecido: diagrama, dos particiones y 41 nodos. La descripción del nodo cuyo Name se corrigió permanece conservada. |
| Guardas | 20 de 20 presentes y conformes. Guard no hacia Preparar límites del margen corregida y confirmada, sin cambiar los extremos del flujo. |
| Imagen | Imagen actualizada legible: nombre inicial completo, salida de margen limitada con guarda no, modalidades, margen, impedimentos y final concordantes. |
| Estado | Contraste material cerrado; sin cambios pendientes en Visual Paradigm. Revisión formal/global completada en §8 y primera consolidación 1.0 tras En revisión guardada (§9). |

No reconstruir el diagrama, sus nodos o conexiones. No se modifica el comportamiento canónico. Este contraste no prueba recuperación de datos, cálculos, permisos o persistencia del Sistema.

## 8. Revisión formal y global

Registro de la revisión previa, realizada en fase 0.1 En revisión.

**DA-000 §19: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26, 36).**

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama | Conforme en el alcance | CU §18/DA §1: modalidades, suficiencia, margen opcional y límites justifican claridad adicional. |
| 2 | dispone de una fuente principal identificada | Conforme en el alcance | DA §1: CU-100 fuente principal identificada. |
| 3 | las fuentes directas y contextuales relevantes están identificadas | Conforme en el alcance | DA §1/5 y CU §§11–13: DC-027, RF/RN y PRC con aportación y límites. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables | Conforme en el alcance | DA §1: DA-098 es precedente documental; no se importa su listado o el bucle de DA-097. |
| 5 | su nivel de representación está declarado | Conforme en el alcance | DA §1: nivel funcional/conceptual declarado. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes | Conforme en el alcance | Recorrido y resultados definidos sin diseño técnico de previsiones o cálculo prematuro. |
| 7 | las actividades tienen un significado claro | Conforme en el alcance | §3: 22 Action con significado y Documentation específicos. |
| 8 | la granularidad resulta coherente | Conforme en el alcance | Una solicitud con modalidades pertinentes y margen; sin acción por tabla o fila. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado | Conforme en el alcance | §7: 41 nodos y 44 bloques canónicos conformes, incluidos los pasos 2/29 corregidos. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación | Conforme en el alcance | Guía §2: descripción junto a cada elemento y conservación confirmada en XMI. |
| 11 | las decisiones representan condiciones reales del comportamiento | Conforme en el alcance | Diez decisiones: acceso, admisibilidad, tres modalidades, suficiencia, solicitud/fundamento de margen, revalidación y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables | Conforme en el alcance | §5: correspondencia con pasos 1–14, ocho alternativas y siete excepciones del CU. |
| 13 | las guardas expresan condiciones semánticas y comprensibles | Conforme en el alcance | Veinte guardas sí/no coherentes; admisibilidad exige alguna modalidad interpretable sin imponerlas todas. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional | Conforme en el alcance | Nombres y Documentation funcionales, sin números de paso o identificadores internos en Name. |
| 15 | las alternativas relevantes están representadas | Conforme en el alcance | Modalidades omitidas, previsión sin hechos, información limitada, margen limitado e impedimentos representados. |
| 16 | los `Merge Node` representan convergencia de alternativas | Conforme en el alcance | Siete Merge Nodes reúnen alternativas sin sincronizarlas. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real | No aplica | No Fork/Join ni concurrencia funcional nueva en esta consulta. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones | Conforme en el alcance | Merge diferenciados de Join en fuente, guía y representación exportada. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación | Conforme en el alcance | Sin bloqueo, transacción, instantánea o recálculo automático en bucle impuestos. |
| 20 | las particiones aportan claridad sobre responsabilidades | Conforme en el alcance | Gestor solicita/precisa; Sistema interpreta, valora, revalida y comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes | Conforme en el alcance | Particiones no crean Actor Sistema o clases nuevas. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto | Conforme en el alcance | Gestor canónico mantenido, sin participantes externos inventados. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación | Conforme en el alcance | Sin banco, motor contable, servicio de previsiones o clase Rentabilidad nueva. |
| 24 | las excepciones significativas están correctamente representadas | Conforme en el alcance | Impedimentos esenciales separados de insuficiencia económica o del margen, que conserva lo interpretable. |
| 25 | las cancelaciones se diferencian de los fallos | No aplica | No cancelación funcional especificada en este recorrido. |
| 26 | las interrupciones se diferencian de la finalización ordinaria | No aplica | No interrupción funcional especificada en este recorrido. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido | Conforme en el alcance | Valoración, estimación, límites e impedimentos se derivan de las ramas seguidas. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio | Conforme en el alcance | Solicitud no acredita información completa, beneficio positivo o realización futura. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación | Conforme en el alcance | Consulta sin cambio de hechos; revalidación del contenido preparado antes de comunicar. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado | Conforme en el alcance | Conservación limitada no sobrescribe valoración previa, borra hechos o supone rollback. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama | Conforme en el alcance | Sin SQL, presupuesto persistente, integración externa o transferencia anticipados. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente | Conforme en el alcance | §5 y CU §§11–13: pasos, reglas y resultados trazados sin ampliar otras fuentes. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica | Conforme en el alcance | Guía §2: fichas completas y conexiones sólo cuando existen ambos extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques | Conforme en el alcance | Guía: comprobaciones por bloques; los 50 flujos se indican una vez en orden de construcción. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes | Conforme en el alcance | §7: imagen actualizada legible, nombre y guarda corregidos, modalidades, margen y finales diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente | No aplica | Sin nota UML nueva que sustituya comportamiento estructural. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor | Conforme en el alcance | §7: fav(7).xmi comprueba nodos, tipos representados, textos, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual | Conforme en el alcance | Imagen inspeccionada independientemente del XML; ambas correcciones visibles y confirmadas. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento | Conforme en el alcance | §7: fuente/guía, imagen actualizada y XMI representan el mismo comportamiento. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica | Conforme en el alcance | Evidencias identificadas por nombre, fecha y SHA; originales sólo leídos. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual | Conforme en el alcance | DA diferencia opciones y límites sin convertir estimación en hecho o pérdida en bloqueo. |
| 42 | su identificador y nombre permiten localizarlo de forma estable | Conforme en el alcance | DA-099, nombre legible y carpeta responsable 05-gestion-economica estables. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado | Conforme en el alcance | Índice DA actualizado a existencia, contraste cerrado y estado real de esta fase. |

Revisión global de 17 aspectos y catorce criterios de aceptación documental en [CU-100 §21](../../../05-casos-uso/CU-10-economia/CU-100-Valorar-la-rentabilidad-de-un-Acta.md#21-revisión-formal-y-global), aplicable al conjunto coordinado. Cierre material §7 conservado, sin diferencias o cambios nuevos. Fuente y guía DA utilizaron **0.1 En revisión**, fase guardada antes de primera consolidación (§9). Guía CU conserva pendiente de vista propio.

## 9. Primera consolidación

**2026-11-13 — 1.0 Consolidado**, tras fase 0.1 En revisión guardada y comprobación final sin diferencias nuevas. Cierre material §7: 41 nodos, dos particiones, 50 Control Flows, diez decisiones, siete Merge Nodes, 20 guardas y 44 bloques de Documentation conformes. Revisión §8: 43 criterios, 39 conformes y cuatro no aplicables; revisión global coordinada en CU-100 §21.

Fuente y guía DA consolidadas. Sin cambios gráficos o nueva exportación necesarios; futura vista CU y decisiones técnicas conservan sus pendientes propios. Revisiones posteriores en 1.x.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
