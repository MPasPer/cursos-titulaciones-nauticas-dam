# DA-098 — Consultar el extracto económico de un elemento

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-098 — Consultar el extracto económico de un elemento.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-098 — Consultar el extracto económico de un elemento |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-11-12 |
| **Última revisión** | 2026-11-13 |
| **Descripción** | Representa la consulta autorizada del extracto económico de un elemento admitido mediante recuperación de movimientos sin duplicación, valoración de cobertura, interpretación de funciones y atribución, detalle y magnitudes opcionales con límites independientes, revalidación y conservación exigible; distingue ausencia fundada, información limitada e impedimento sin crear hechos o determinar satisfacción o rentabilidad. |
| **Documentos relacionados** | CU-099 · DA-000 · CU-000 · DS-000 · NOM-002 · NOM-004 · RF-000 · DOM-002 · PRC-015 · DC-027 |
| **Dependencias** | CU-099 §§3/7–10/18–19; RF-ECO-002/002A/009; RN-ECO-002/002A/004/008; RN-SEG-001; RN-AUD-001/002 |

## Índice

- [1. Alcance y correspondencia funcional](#1-alcance-y-correspondencia-funcional)
- [2. Diagrama y particiones](#2-diagrama-y-particiones)
- [3. Nodos canónicos](#3-nodos-canónicos)
  - [01. Inicio](#01-inicio)
  - [02. Solicitar extracto económico del elemento](#02-solicitar-extracto-económico-del-elemento)
  - [03. Comprobar contexto y autorización](#03-comprobar-contexto-y-autorización)
  - [04. ¿Está autorizada la consulta solicitada?](#04-está-autorizada-la-consulta-solicitada)
  - [05. Precisar elemento y alcance de consulta](#05-precisar-elemento-y-alcance-de-consulta)
  - [06. Resolver elemento y delimitar consulta](#06-resolver-elemento-y-delimitar-consulta)
  - [07. ¿Son admisibles el elemento y el alcance?](#07-son-admisibles-el-elemento-y-el-alcance)
  - [08. Recuperar movimientos y comprobar correspondencias](#08-recuperar-movimientos-y-comprobar-correspondencias)
  - [09. Valorar cobertura y coincidencias](#09-valorar-cobertura-y-coincidencias)
  - [10. ¿Está fundada la ausencia de movimientos?](#10-está-fundada-la-ausencia-de-movimientos)
  - [11. Preparar ausencia fundada del alcance](#11-preparar-ausencia-fundada-del-alcance)
  - [12. Interpretar movimientos y funciones conocidos](#12-interpretar-movimientos-y-funciones-conocidos)
  - [13. ¿Se ha solicitado detalle?](#13-se-ha-solicitado-detalle)
  - [14. Comprobar pertinencia y permiso del detalle](#14-comprobar-pertinencia-y-permiso-del-detalle)
  - [15. ¿Puede fundamentarse el detalle solicitado?](#15-puede-fundamentarse-el-detalle-solicitado)
  - [16. Preparar detalle autorizado y fundado](#16-preparar-detalle-autorizado-y-fundado)
  - [17. Preparar información y límites del detalle](#17-preparar-información-y-límites-del-detalle)
  - [18. Reunir alcance del detalle](#18-reunir-alcance-del-detalle)
  - [19. ¿Se han solicitado magnitudes?](#19-se-han-solicitado-magnitudes)
  - [20. Valorar fundamento de las magnitudes](#20-valorar-fundamento-de-las-magnitudes)
  - [21. ¿Pueden fundamentarse las magnitudes solicitadas?](#21-pueden-fundamentarse-las-magnitudes-solicitadas)
  - [22. Preparar magnitudes fundamentadas](#22-preparar-magnitudes-fundamentadas)
  - [23. Preparar magnitudes conocidas y sus límites](#23-preparar-magnitudes-conocidas-y-sus-límites)
  - [24. Reunir alcance de las magnitudes](#24-reunir-alcance-de-las-magnitudes)
  - [25. Reunir preparación de la respuesta](#25-reunir-preparación-de-la-respuesta)
  - [26. Reunir extracto y límites diferenciados](#26-reunir-extracto-y-límites-diferenciados)
  - [27. Revalidar autorización y vigencia de respuesta](#27-revalidar-autorización-y-vigencia-de-respuesta)
  - [28. ¿Puede comunicarse una respuesta vigente y autorizada?](#28-puede-comunicarse-una-respuesta-vigente-y-autorizada)
  - [29. Conservar fundamento y trazabilidad exigibles](#29-conservar-fundamento-y-trazabilidad-exigibles)
  - [30. ¿Está satisfecha la conservación exigible?](#30-está-satisfecha-la-conservación-exigible)
  - [31. Comunicar extracto y alcance autorizados](#31-comunicar-extracto-y-alcance-autorizados)
  - [32. Comunicar límites de conservación](#32-comunicar-límites-de-conservación)
  - [33. Reunir finalización de la consulta](#33-reunir-finalización-de-la-consulta)
  - [34. Reunir impedimentos de consulta](#34-reunir-impedimentos-de-consulta)
  - [35. Comunicar consulta impedida](#35-comunicar-consulta-impedida)
  - [36. Fin](#36-fin)
- [4. Control Flows canónicos](#4-control-flows-canónicos)
- [5. Recorridos, resultados y trazabilidad](#5-recorridos-resultados-y-trazabilidad)
- [6. Construcción, comprobación y estado](#6-construcción-comprobación-y-estado)
- [7. Contraste y cierre material — 2026-11-13](#7-contraste-y-cierre-material--2026-11-13)
- [8. Revisión formal y global](#8-revisión-formal-y-global)
- [9. Primera consolidación](#9-primera-consolidación)

## 1. Alcance y correspondencia funcional

Nivel **funcional o conceptual**. Fuente principal: [CU-099 — Consultar el extracto económico de un elemento](../../../05-casos-uso/CU-10-economia/CU-099-Consultar-el-extracto-economico-de-un-elemento.md), §§3, 7–10 y 18–19. RF/RN, PRC-015 y DC-027 se aplican dentro de la trazabilidad del CU; no incorporan por esta vista fórmulas o políticas nuevas. DA-097 sirve como precedente documental y de construcción, no como fuente del recorrido: la síntesis conjunta de un Acta y el extracto de un elemento son objetivos distintos.

Una solicitud identifica concepto admitido y elemento concreto, alcance y acceso permitido, incluido el histórico cuando corresponda. Recuperar y comprobar correspondencias no exige cargar todos los movimientos antes de un detalle identificado; se recupera lo pertinente al alcance. No bucle obligatorio por cada fila, pantalla o paginación impuesta.

La decisión de ausencia sólo toma sí bajo cobertura suficiente. No incluye información parcial, recuperación fallida o restricción de acceso. Esos casos toman no e interpretan lo conocido, que puede carecer de movimientos recuperables, conservando límites sin afirmar vacío. Ausencia fundada continúa a preparación de respuesta, revalidación y conservación; no fabrica detalle ni magnitudes.

Detalle y magnitudes son opcionales y limitables por separado. Un detalle restringido no elimina el extracto permitido, y un total indeterminado no elimina la lista o detalle interpretable. Principal, pagador, beneficiario, recurso y contexto no implican imputación del 100 %. Cada apunte figura una vez aunque existan varias funciones/rutas; los repartos alternativos no se suman.

Los resultados conservan significado propio al converger: respuesta fundada, ausencia fundada, información limitada, impedimento o conservación limitada. La consulta no crea movimientos, corrige causantes o satisface obligaciones; tampoco decide rentabilidad, situación académica o continuidad de un Acta. Pago externo sin apunte no genera contabilidad interna artificial.

## 2. Diagrama y particiones

Diagrama a crear: **DA-098 — Consultar el extracto económico de un elemento**. Reutilizar el contenedor de actividades existente. Conservar la representación de Visual Paradigm sin exigir una Activity independiente adicional ni reconstruir elementos conformes.

**Documentation exacta del diagrama:**

> Representa la consulta autorizada del extracto económico de un elemento admitido mediante recuperación de movimientos sin duplicación, valoración de cobertura, interpretación de funciones y atribución, detalle y magnitudes opcionales con límites independientes, revalidación y conservación exigible; distingue ausencia fundada, información limitada e impedimento sin crear hechos o determinar satisfacción o rentabilidad.

**Activity Partition — Gestor:**

> Representa al Gestor que solicita el extracto o detalle, identifica el elemento y precisa alcance y magnitudes pertinentes bajo autorización efectiva, sin acceso económico universal.

**Activity Partition — Sistema:**

> Representa las responsabilidades funcionales de resolver el elemento, recuperar e interpretar movimientos, valorar detalle y magnitudes, revalidar, conservar lo exigible y comunicar respuesta o límites; no es un Actor externo ni una clase nueva.

Gestor a la izquierda y Sistema a la derecha. Inicio, solicitud y precisión del alcance en Gestor; resto en Sistema. Nodos en el contenedor de actividades existente, con pertenencia a su partición. Los números de ficha son referencias documentales y no forman parte de Name o Documentation.

## 3. Nodos canónicos

### 01. Inicio

| Campo | Valor |
| --- | --- |
| Tipo UML | Initial Node |
| Partición | Gestor |
| Nombre | Inicio |

**Documentation exacta:**

> Inicia una solicitud de extracto o detalle económico de un elemento, sin presuponer autorización, movimientos existentes o magnitudes calculables.

### 02. Solicitar extracto económico del elemento

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Solicitar extracto económico del elemento |

**Documentation exacta:**

> El Gestor identifica el elemento y alcance inicial de la consulta de movimientos relacionados, sin proponer un hecho económico nuevo.

### 03. Comprobar contexto y autorización

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comprobar contexto y autorización |

**Documentation exacta:**

> Comprueba identidad, contexto y autorización de acceso a la actuación y ámbito económico solicitados; el papel de Gestor no concede acceso universal.

### 04. ¿Está autorizada la consulta solicitada?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Está autorizada la consulta solicitada? |

**Documentation exacta:**

> Distingue autorización suficiente para continuar de impedimento de acceso sin revelar movimientos o relaciones protegidos.

### 05. Precisar elemento y alcance de consulta

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Precisar elemento y alcance de consulta |

**Documentation exacta:**

> El Gestor precisa concepto y elemento concreto, alcance contextual y temporal, funciones pertinentes y, cuando corresponda, detalle o magnitudes solicitados. No impone todos estos criterios como filtros obligatorios.

### 06. Resolver elemento y delimitar consulta

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Resolver elemento y delimitar consulta |

**Documentation exacta:**

> Resuelve de forma controlada el concepto admitido y elemento concreto, interpreta alcance y autorización de la propuesta y distingue disponibilidad ordinaria de acceso histórico permitido. No selecciona otra clase o registro por coincidencia de nombre o identificador.

### 07. ¿Son admisibles el elemento y el alcance?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Son admisibles el elemento y el alcance? |

**Documentation exacta:**

> Comprueba identidad, admisión, alcance esencial y autorización de la referencia concreta. Un elemento fuera de disponibilidad ordinaria puede ser consultable históricamente si el contexto y permiso lo admiten, sin restaurarlo.

### 08. Recuperar movimientos y comprobar correspondencias

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Recuperar movimientos y comprobar correspondencias |

**Documentation exacta:**

> Recupera ApunteContable, ApunteCausante y antecedentes pertinentes al alcance permitido y comprueba identidad y correspondencias para presentar cada apunte una vez aunque existan varias funciones o rutas. Una petición de detalle identificado no exige cargar previamente todo el extracto.

### 09. Valorar cobertura y coincidencias

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Valorar cobertura y coincidencias |

**Documentation exacta:**

> Valora suficiencia de recuperación, coincidencias y significado de los hechos y relaciones. Distingue ausencia suficientemente fundada de información conocida con límites; recuperación fallida o acceso limitado no acreditan un conjunto vacío.

### 10. ¿Está fundada la ausencia de movimientos?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Está fundada la ausencia de movimientos? |

**Documentation exacta:**

> Distingue ausencia de coincidencias bajo cobertura suficiente del alcance de movimientos conocidos o recuperación insuficiente. La rama no no afirma que existan movimientos ni que la recuperación esté completa.

### 11. Preparar ausencia fundada del alcance

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar ausencia fundada del alcance |

**Contraste confirmado — 2026-11-13:** la Documentation de esta Action ya consta en fav(5).xmi y coincide con el bloque siguiente; sin cambios pendientes.

**Documentation exacta:**

> Prepara ausencia de movimientos pertinentes para el elemento y alcance bajo cobertura suficiente. No equivale a ausencia global de hechos, deuda cero, Pago o satisfacción y no fabrica detalle o magnitudes para completar la respuesta.

### 12. Interpretar movimientos y funciones conocidos

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Interpretar movimientos y funciones conocidos |

**Documentation exacta:**

> Interpreta la información recuperada pertinente y sus límites, distinguiendo funciones de relación, importe total y cuantía atribuible con base, conjunto y fundamento suficientes. Principal, pagador, beneficiario, recurso o contexto no implican imputación íntegra; no suma repartos alternativos ni repite importes por varias rutas.

### 13. ¿Se ha solicitado detalle?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Se ha solicitado detalle? |

**Documentation exacta:**

> Distingue detalle solicitado dentro de este objetivo de consulta sin detalle; no obliga a recuperar todos los causantes ni a una pantalla o selección posterior.

### 14. Comprobar pertinencia y permiso del detalle

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comprobar pertinencia y permiso del detalle |

**Documentation exacta:**

> Comprueba correspondencia del movimiento y relaciones solicitados con elemento, alcance y autorización, así como información suficiente para el detalle. No divulga relaciones ajenas por disponer de acceso al elemento o al listado.

### 15. ¿Puede fundamentarse el detalle solicitado?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Puede fundamentarse el detalle solicitado? |

**Documentation exacta:**

> Distingue detalle pertinente, autorizado y suficientemente interpretable de restricción, falta de correspondencia o información insuficiente. Limitar el detalle no elimina el extracto permitido.

### 16. Preparar detalle autorizado y fundado

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar detalle autorizado y fundado |

**Documentation exacta:**

> Prepara el detalle pertinente del movimiento y sus relaciones bajo autorización y fundamento suficientes, diferenciando funciones y atribución sin ampliar el conjunto solicitado.

### 17. Preparar información y límites del detalle

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar información y límites del detalle |

**Documentation exacta:**

> Prepara sólo el detalle interpretable y permitido, o explica su impedimento dentro de lo comunicable. Conserva el listado autorizado y sus límites sin revelar datos protegidos ni presentar restricción como ausencia global.

### 18. Reunir alcance del detalle

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir alcance del detalle |

**Documentation exacta:**

> Reúne alternativamente detalle fundado, detalle limitado o continuación sin detalle solicitado, conservando sus diferencias; no sincroniza ramas.

### 19. ¿Se han solicitado magnitudes?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Se han solicitado magnitudes? |

**Documentation exacta:**

> Distingue magnitudes solicitadas del recorrido sin totalización. Una lista o detalle puede tener valor sin saldo, ingresos o gastos agregados.

### 20. Valorar fundamento de las magnitudes

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Valorar fundamento de las magnitudes |

**Documentation exacta:**

> Valora cobertura, periodo, monedas, efectos, correspondencias y criterios de atribución del alcance solicitado. No aplica conversión, redondeo, compensación o fórmula universal supuestos ni suma importe total e imputado como efectos distintos.

### 21. ¿Pueden fundamentarse las magnitudes solicitadas?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Pueden fundamentarse las magnitudes solicitadas? |

**Documentation exacta:**

> Distingue fundamento suficiente para las magnitudes solicitadas de insuficiencia o incompatibilidad material. El límite de una magnitud no invalida otras partes interpretables de la respuesta.

### 22. Preparar magnitudes fundamentadas

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar magnitudes fundamentadas |

**Documentation exacta:**

> Prepara únicamente magnitudes sustentadas por cobertura y criterios suficientes, con su significado, moneda, periodo, base y límites. No determina satisfacción de obligaciones o rentabilidad por obtener un agregado.

### 23. Preparar magnitudes conocidas y sus límites

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar magnitudes conocidas y sus límites |

**Documentation exacta:**

> Conserva sólo las magnitudes fundamentables y expresa las limitadas o indeterminadas, sin cero, conversión o imputación ficticios. Mantiene extracto y detalle interpretables aunque no pueda obtenerse el total solicitado.

### 24. Reunir alcance de las magnitudes

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir alcance de las magnitudes |

**Documentation exacta:**

> Reúne alternativamente magnitudes fundamentadas, magnitudes limitadas o continuación sin magnitudes solicitadas, conservando sus diferencias sin sincronización.

### 25. Reunir preparación de la respuesta

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir preparación de la respuesta |

**Documentation exacta:**

> Reúne alternativamente ausencia fundada o información interpretada con detalle y magnitudes según solicitud. La convergencia no convierte información insuficiente en ausencia de movimientos.

### 26. Reunir extracto y límites diferenciados

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Reunir extracto y límites diferenciados |

**Documentation exacta:**

> Reúne extracto o detalle pertinente, magnitudes solicitadas cuando procedan, fundamento, referencias y límites diferenciados. Una parte fundada no acredita completitud de las demás; Pago externo sin apunte no se convierte en movimiento interno para completar el extracto.

### 27. Revalidar autorización y vigencia de respuesta

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Revalidar autorización y vigencia de respuesta |

**Documentation exacta:**

> Revalida autorización, alcance, contexto y vigencia suficiente del contenido antes de comunicarlo, sin imponer bloqueo, instantánea física o recálculo automático en bucle.

### 28. ¿Puede comunicarse una respuesta vigente y autorizada?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Puede comunicarse una respuesta vigente y autorizada? |

**Documentation exacta:**

> Distingue respuesta suficientemente vigente y autorizada de impedimento por cambio de contexto o permiso. No comunica como actual un extracto obsoleto ni amplía su alcance.

### 29. Conservar fundamento y trazabilidad exigibles

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Conservar fundamento y trazabilidad exigibles |

**Documentation exacta:**

> Conserva alcance, fundamento, referencias y trazabilidad realmente exigibles y comprueba su cumplimiento. Sin exigencia adicional no crea otro registro; no impone copia íntegra del histórico, instantánea o Auditoria universal.

### 30. ¿Está satisfecha la conservación exigible?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Está satisfecha la conservación exigible? |

**Documentation exacta:**

> Distingue conservación exigible satisfecha, incluida ausencia de exigencia adicional, de conservación incompleta o indeterminada que debe comunicarse como límite.

### 31. Comunicar extracto y alcance autorizados

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar extracto y alcance autorizados |

**Documentation exacta:**

> Comunica extracto, detalle, magnitudes fundamentadas, ausencia fundada o información limitada según recorrido y autorización, con conservación exigible satisfecha. Distingue relacionado de atribuible y no certifica pago completo, rentabilidad o situación académica.

### 32. Comunicar límites de conservación

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar límites de conservación |

**Documentation exacta:**

> Comunica sólo el alcance permitido y el límite de conservación no satisfecha, sin éxito íntegro ficticio ni borrar hechos, repetir la actuación o suponer rollback.

### 33. Reunir finalización de la consulta

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir finalización de la consulta |

**Documentation exacta:**

> Reúne alternativamente comunicación del extracto y alcance, límites de conservación o impedimento. No iguala resultados ni sincroniza ramas.

### 34. Reunir impedimentos de consulta

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir impedimentos de consulta |

**Documentation exacta:**

> Reúne impedimentos de autorización inicial, referencia o alcance esenciales y revalidación antes de comunicar únicamente el motivo permitido.

### 35. Comunicar consulta impedida

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar consulta impedida |

**Documentation exacta:**

> Comunica impedimento y motivo permitido sin divulgar información protegida, consultar otro elemento o fabricar ausencia de movimientos. Los límites particulares de detalle o magnitudes siguen sus propias ramas y no impiden por sí solos el listado permitido.

### 36. Fin

| Campo | Valor |
| --- | --- |
| Tipo UML | Activity Final Node |
| Partición | Sistema |
| Nombre | Fin |

**Documentation exacta:**

> Finaliza la consulta con respuesta autorizada, límites o impedimento comunicados, sin crear apuntes, causantes, repartos, pagos o decisiones económicas o académicas.

## 4. Control Flows canónicos

Control Flows sin nombre visible; Guard sí/no en la propiedad, sin corchetes literales. Sin guarda significa propiedad vacía. Los cinco Reunir son Merge Nodes de alternativas, sin Fork/Join ni concurrencia.

| Origen | Destino | Guarda |
| --- | --- | --- |
| Inicio | Solicitar extracto económico del elemento | Sin guarda |
| Solicitar extracto económico del elemento | Comprobar contexto y autorización | Sin guarda |
| Comprobar contexto y autorización | ¿Está autorizada la consulta solicitada? | Sin guarda |
| ¿Está autorizada la consulta solicitada? | Precisar elemento y alcance de consulta | sí |
| ¿Está autorizada la consulta solicitada? | Reunir impedimentos de consulta | no |
| Precisar elemento y alcance de consulta | Resolver elemento y delimitar consulta | Sin guarda |
| Resolver elemento y delimitar consulta | ¿Son admisibles el elemento y el alcance? | Sin guarda |
| ¿Son admisibles el elemento y el alcance? | Recuperar movimientos y comprobar correspondencias | sí |
| ¿Son admisibles el elemento y el alcance? | Reunir impedimentos de consulta | no |
| Recuperar movimientos y comprobar correspondencias | Valorar cobertura y coincidencias | Sin guarda |
| Valorar cobertura y coincidencias | ¿Está fundada la ausencia de movimientos? | Sin guarda |
| ¿Está fundada la ausencia de movimientos? | Preparar ausencia fundada del alcance | sí |
| ¿Está fundada la ausencia de movimientos? | Interpretar movimientos y funciones conocidos | no |
| Preparar ausencia fundada del alcance | Reunir preparación de la respuesta | Sin guarda |
| Interpretar movimientos y funciones conocidos | ¿Se ha solicitado detalle? | Sin guarda |
| ¿Se ha solicitado detalle? | Comprobar pertinencia y permiso del detalle | sí |
| ¿Se ha solicitado detalle? | Reunir alcance del detalle | no |
| Comprobar pertinencia y permiso del detalle | ¿Puede fundamentarse el detalle solicitado? | Sin guarda |
| ¿Puede fundamentarse el detalle solicitado? | Preparar detalle autorizado y fundado | sí |
| ¿Puede fundamentarse el detalle solicitado? | Preparar información y límites del detalle | no |
| Preparar detalle autorizado y fundado | Reunir alcance del detalle | Sin guarda |
| Preparar información y límites del detalle | Reunir alcance del detalle | Sin guarda |
| Reunir alcance del detalle | ¿Se han solicitado magnitudes? | Sin guarda |
| ¿Se han solicitado magnitudes? | Valorar fundamento de las magnitudes | sí |
| ¿Se han solicitado magnitudes? | Reunir alcance de las magnitudes | no |
| Valorar fundamento de las magnitudes | ¿Pueden fundamentarse las magnitudes solicitadas? | Sin guarda |
| ¿Pueden fundamentarse las magnitudes solicitadas? | Preparar magnitudes fundamentadas | sí |
| ¿Pueden fundamentarse las magnitudes solicitadas? | Preparar magnitudes conocidas y sus límites | no |
| Preparar magnitudes fundamentadas | Reunir alcance de las magnitudes | Sin guarda |
| Preparar magnitudes conocidas y sus límites | Reunir alcance de las magnitudes | Sin guarda |
| Reunir alcance de las magnitudes | Reunir preparación de la respuesta | Sin guarda |
| Reunir preparación de la respuesta | Reunir extracto y límites diferenciados | Sin guarda |
| Reunir extracto y límites diferenciados | Revalidar autorización y vigencia de respuesta | Sin guarda |
| Revalidar autorización y vigencia de respuesta | ¿Puede comunicarse una respuesta vigente y autorizada? | Sin guarda |
| ¿Puede comunicarse una respuesta vigente y autorizada? | Conservar fundamento y trazabilidad exigibles | sí |
| ¿Puede comunicarse una respuesta vigente y autorizada? | Reunir impedimentos de consulta | no |
| Conservar fundamento y trazabilidad exigibles | ¿Está satisfecha la conservación exigible? | Sin guarda |
| ¿Está satisfecha la conservación exigible? | Comunicar extracto y alcance autorizados | sí |
| ¿Está satisfecha la conservación exigible? | Comunicar límites de conservación | no |
| Comunicar extracto y alcance autorizados | Reunir finalización de la consulta | Sin guarda |
| Comunicar límites de conservación | Reunir finalización de la consulta | Sin guarda |
| Reunir finalización de la consulta | Fin | Sin guarda |
| Reunir impedimentos de consulta | Comunicar consulta impedida | Sin guarda |
| Comunicar consulta impedida | Reunir finalización de la consulta | Sin guarda |

## 5. Recorridos, resultados y trazabilidad

| Fuente CU-099 | Representación y continuidad |
| --- | --- |
| Pasos 1–4; E1/E2; A6 | Solicitud, autorización, precisión y resolución del concepto/elemento; acceso histórico permitido no restaura disponibilidad ordinaria. Impedimentos esenciales a Reunir impedimentos de consulta. |
| Pasos 5–6; A1/A2/A3 | Recuperación pertinente y correspondencias; cobertura; ausencia fundada o interpretación de información conocida, sin duplicar apuntes por funciones/rutas. |
| Paso 7; E3; criterios 2–4 | Funciones e importes total/atribuible con base y fundamento, conservando límites sin 100 % supuesto. |
| Paso 8; A4/E4; criterios 5–6 | Detalle solicitado, pertinencia y permiso; preparación fundada o limitada. Sin detalle, bypass hacia Reunir alcance del detalle. |
| Paso 9; A5/E5; criterios 7–8 | Magnitudes solicitadas y fundamento; preparación fundada o limitada. Sin magnitudes, bypass hacia Reunir alcance de las magnitudes. |
| Paso 10; A1; postcondiciones | Ausencia fundada e información conocida convergen; reunión con límites diferenciados de listado, detalle y magnitudes. |
| Paso 11; E6 | Revalidación; respuesta vigente/autorizada o impedimento, sin recálculo automático. |
| Pasos 12–13; A7/E7 | Conservación realmente exigible, incluyendo ausencia de exigencia adicional; comunicación autorizada o límites de conservación. |

La ausencia suficientemente fundada corresponde sólo al alcance consultado y no determina deuda cero o satisfacción. Recuperación parcial o totales insuficientes no se presentan como completitud. La respuesta al Gestor no acredita recepción ni envío externo. No se consulta Auditoria por el mero permiso de gestión económica; se conserva únicamente lo exigible.

## 6. Construcción, comprobación y estado

36 nodos, dos particiones, 44 Control Flows, nueve Decision Nodes, cinco Merge Nodes y 18 guardas. Fuente y guía secuencial DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-098-Implementacion-Visual-Paradigm.md`) **1.0 — Consolidado**. Descripciones exactas junto a cada elemento e índice al principio. Construcción progresiva en la guía, con flujos sólo cuando existan ambos extremos.

Comprobación documental estructural realizada: extremos existentes, flujos únicos, todos los nodos alcanzables desde Inicio y hacia Fin; cada Action con una entrada y una salida; cada Decision con una entrada y dos salidas sí/no; Merge con varias entradas y una salida. Comprobadas continuidad del listado tras límite de detalle/magnitudes y exclusión del vacío ficticio. Esto no prueba permisos, recuperación, cálculos o persistencia ejecutables.

Construcción y contraste material cerrados: imagen previa y fav(5).xmi conformes, incluida la descripción de Preparar ausencia fundada del alcance. Revisión formal/global completada en §8. Fuente CU/DA y guía DA en 1.0 Consolidado tras fase 0.1 En revisión guardada; primera consolidación en §9. Guía CU 0.1 En elaboración por futura vista independiente. DS evaluado sin interacción adicional justificada y sin número reservado.

No hay diagrama de clases que modificar por este recorrido. DC-027 — Economía, pagos y trazabilidad contable conserva su alcance y cierre; las representaciones técnicas y políticas pendientes siguen en sus fuentes responsables.

## 7. Contraste y cierre material — 2026-11-13

Imagen **DA-098 — Consultar el extracto económico de un elemento.jpg** y **fav(3).xmi**, aportados el 2026-11-13. SHA-256 del XMI: **a0d7c6d93c45b2590affdf26bef561bec5928380828dfebdf32a3cec67d278c1**. Originales sólo leídos. Esta primera exportación permitió detectar la omisión documental posteriormente resuelta.

**Confirmación y cierre:** **fav(5).xmi**, aportado el 2026-11-13, SHA-256 **361e33e7a22c5c3924dccb430c6770f7aa6092d5a88fc030d80cfb00c788cd64**, contiene la descripción de Preparar ausencia fundada del alcance y conserva la estructura. Imagen previa conforme, sin cambio gráfico pendiente; no se requiere nueva imagen para esta corrección documental. Archivos originales sólo leídos.

| Comprobación | Resultado |
| --- | --- |
| Imagen | Recorridos, nombres, guardas y particiones legibles; ausencia fundada, detalle/magnitudes opcionales, impedimentos y finales concordantes. Sin cambio gráfico necesario. |
| Estructura XMI | 36 nodos: 20 Action, nueve Decision Nodes, cinco Merge Nodes, Inicio y Fin; dos particiones, 44 Control Flows y 18 guardas. Sin faltas, duplicados o diferencias de extremos, nombres y tipos representados. |
| Contenedores y conexiones | Contenedor de actividades existente, particiones concordantes; extremos gráficos y semánticos coincidentes. Sin Activity independiente adicional exigible. |
| Documentation | Diagrama, dos particiones y 36 nodos coinciden en contenido normalizado plano/enriquecido: 39 de 39 bloques conformes en fav(5).xmi. |
| Corrección concreta | Resuelta: Documentation canónica de Preparar ausencia fundada del alcance presente y conforme. No cambios pendientes en Name, tipo, partición o flujos. |
| Estado | Contraste material cerrado y revisión formal/global completada en §8; primera consolidación 1.0 tras En revisión guardada (§9). |

La comprobación documental y material no prueba recuperación de datos, cálculos, permisos o persistencia del Sistema. Las diferencias propias de representación del exportador de Visual Paradigm no requieren reconstruir elementos conformes.

## 8. Revisión formal y global

Registro de la revisión previa, realizada en fase 0.1 En revisión.

**DA-000 §19: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26, 36).**

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama | Conforme en el alcance | CU §18/DA §1: ausencia fundada, opciones y límites independientes justifican claridad adicional del DA. |
| 2 | dispone de una fuente principal identificada | Conforme en el alcance | DA §1: CU-099 es la fuente principal identificada. |
| 3 | las fuentes directas y contextuales relevantes están identificadas | Conforme en el alcance | DA §1/5 y CU §§11–13: RF/RN, PRC-015 y DC-027 con alcance trazado. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables | Conforme en el alcance | DA §1: DA-097 es sólo precedente documental; no se importa su bucle de síntesis por unidades. |
| 5 | su nivel de representación está declarado | Conforme en el alcance | DA §1: nivel funcional o conceptual explícito. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes | Conforme en el alcance | Recorrido de consulta definido sin arquitectura o mecanismos técnicos prematuros. |
| 7 | las actividades tienen un significado claro | Conforme en el alcance | DA §3: veinte Action con significado y Documentation específicos. |
| 8 | la granularidad resulta coherente | Conforme en el alcance | Una solicitud, detalle y magnitudes opcionales; no acción por tabla ni bucle obligatorio por fila. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado | Conforme en el alcance | DA §7: 36 nodos y 39 bloques canónicos materialmente conformes. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación | Conforme en el alcance | Guía §2: descripción junto a cada elemento; omisión del paso 11 resuelta y confirmada. |
| 11 | las decisiones representan condiciones reales del comportamiento | Conforme en el alcance | Nueve decisiones reales: acceso, referencia, ausencia, solicitud/fundamento de detalle y magnitudes, revalidación y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables | Conforme en el alcance | DA §5: correspondencia con pasos 1–13 y A1–A7/E1–E7 del CU. |
| 13 | las guardas expresan condiciones semánticas y comprensibles | Conforme en el alcance | Dieciocho guardas sí/no coherentes; la salida no de ausencia incluye recuperación insuficiente, sin afirmar coincidencias. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional | Conforme en el alcance | Nombres y Documentation funcionales; números de paso fuera de Name y sin identificadores internos. |
| 15 | las alternativas relevantes están representadas | Conforme en el alcance | Ausencia fundada, recuperación parcial y límites independientes de detalle/magnitudes representados. |
| 16 | los `Merge Node` representan convergencia de alternativas | Conforme en el alcance | Cinco Merge Nodes reúnen alternativas, sin sincronización. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real | No aplica | No Fork/Join ni concurrencia funcional nueva. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones | Conforme en el alcance | Fuente/guía y XMI diferencian Merge de Join. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación | Conforme en el alcance | Sin transacciones, locks, instantánea o recálculo en bucle impuestos. |
| 20 | las particiones aportan claridad sobre responsabilidades | Conforme en el alcance | Gestor solicita/precisa; Sistema resuelve, interpreta, revalida y comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes | Conforme en el alcance | Particiones no crean Actor Sistema ni nuevas clases. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto | Conforme en el alcance | Gestor canónico mantenido; no sujeto del movimiento convertido en participante externo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación | Conforme en el alcance | No banco, servicio contable, cuenta o extracto persistente inventados. |
| 24 | las excepciones significativas están correctamente representadas | Conforme en el alcance | Impedimentos esenciales a su Merge; detalle y magnitudes limitados conservan el listado autorizado. |
| 25 | las cancelaciones se diferencian de los fallos | No aplica | No cancelación especificada para este recorrido. |
| 26 | las interrupciones se diferencian de la finalización ordinaria | No aplica | No interrupción funcional especificada. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido | Conforme en el alcance | Resultados fundados, ausencia, información limitada, impedimento y conservación limitada derivables de recorridos. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio | Conforme en el alcance | Solicitar consulta no acredita autorización, coincidencias, imputación íntegra o totales suficientes. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación | Conforme en el alcance | Consulta sin modificación de hechos; contenido preparado se revalida antes de comunicar. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado | Conforme en el alcance | Conservación incompleta no reescribe hechos ni supone rollback; comunicación no demuestra recepción. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama | Conforme en el alcance | Sin motor, SQL, exportación, transacción o integración externa anticipados. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente | Conforme en el alcance | DA §5 y CU §§11–13: trazabilidad de pasos, alternativas, reglas y resultados suficiente. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica | Conforme en el alcance | Guía §2: fichas completas y conexiones entre extremos ya disponibles. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques | Conforme en el alcance | Guía: comprobaciones por bloques y 44 flujos indicados una sola vez. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes | Conforme en el alcance | DA §7: imagen legible, ramas opcionales y ausencia por lateral, finales e impedimentos diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente | No aplica | No notas UML nuevas que sustituyan comportamiento estructural. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor | Conforme en el alcance | DA §7: fav(5).xmi comprueba tipos representados, nombres, textos, contenedores, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual | Conforme en el alcance | Imagen inspeccionada separadamente del XML; corrección exclusivamente documental no exige redibujar. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento | Conforme en el alcance | DA §7: imagen y XMI confirmado coinciden con fuente y guía. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica | Conforme en el alcance | Aportaciones identificadas por nombre/fecha y SHA; originales sólo leídos. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual | Conforme en el alcance | Condiciones de ausencia, opciones y límites se leen sin confundir sus resultados. |
| 42 | su identificador y nombre permiten localizarlo de forma estable | Conforme en el alcance | DA-098, nombre legible y carpeta 05-gestion-economica estables. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado | Conforme en el alcance | Índice DA y seguimiento reflejan existencia, contraste cerrado y estado de esta fase. |

Revisión global de 17 aspectos y doce criterios de aceptación documental en [CU-099 §21](../../../05-casos-uso/CU-10-economia/CU-099-Consultar-el-extracto-economico-de-un-elemento.md#21-revisión-formal-y-global), aplicable al conjunto coordinado. Cierre material §7 conservado, sin cambios gráficos o de Documentation. Fuente y guía DA utilizaron **0.1 En revisión**, fase guardada antes de la primera consolidación registrada en §9. Guía CU conserva su pendiente de vista propio.

## 9. Primera consolidación

**2026-11-13 — 1.0 Consolidado**, tras fase 0.1 En revisión guardada y comprobación final sin diferencias nuevas. Cierre material §7: 36 nodos, dos particiones, 44 Control Flows, nueve decisiones, cinco Merge Nodes, 18 guardas y 39 bloques de Documentation conformes. Revisión §8: 43 criterios, 39 conformes y cuatro no aplicables; revisión global coordinada en CU-099 §21.

Fuente y guía DA consolidadas. Sin cambios gráficos o nueva exportación necesarios; futura vista CU y decisiones técnicas mantienen sus pendientes propios. Revisiones posteriores en 1.x.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
