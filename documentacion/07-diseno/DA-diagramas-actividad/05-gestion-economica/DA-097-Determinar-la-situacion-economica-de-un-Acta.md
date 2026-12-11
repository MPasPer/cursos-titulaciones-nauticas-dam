# DA-097 — Determinar la situación económica de un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-097 — Determinar la situación económica de un Acta.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-097 — Determinar la situación económica de un Acta |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-11-10 |
| **Última revisión** | 2026-11-10 |
| **Descripción** | Representa la determinación autorizada de la situación económica conjunta de un Acta mediante delimitación del conjunto, interpretación de hechos propios y compartidos sin duplicación, valoración por circuitos, revalidación y conservación exigible, con síntesis fundada, límites o impedimento, sin nuevos movimientos o decisión académica, de rentabilidad o continuidad. |
| **Documentos relacionados** | CU-098 · DA-000 · CU-000 · DS-000 · NOM-002 · NOM-004 · RF-000 · DOM-002 · PRC-015 · DC-027 |
| **Dependencias** | CU-098 §§3/7–10/18–19; RF-ECO-004/005/009; RN-ECO-003–008; RN-SEG-001; RN-AUD-001/002 |

## Índice

- [1. Alcance y correspondencia funcional](#1-alcance-y-correspondencia-funcional)
- [2. Diagrama, actividad y particiones](#2-diagrama-actividad-y-particiones)
- [3. Nodos canónicos](#3-nodos-canónicos)
  - [01. Inicio](#01-inicio)
  - [02. Solicitar síntesis económica del Acta](#02-solicitar-síntesis-económica-del-acta)
  - [03. Comprobar contexto y autorización](#03-comprobar-contexto-y-autorización)
  - [04. ¿Está autorizada la consulta solicitada?](#04-está-autorizada-la-consulta-solicitada)
  - [05. Precisar Acta y alcance económico](#05-precisar-acta-y-alcance-económico)
  - [06. Recuperar Acta y delimitar consulta](#06-recuperar-acta-y-delimitar-consulta)
  - [07. ¿Son interpretables el Acta y el alcance?](#07-son-interpretables-el-acta-y-el-alcance)
  - [08. Identificar conjunto económico y fuentes](#08-identificar-conjunto-económico-y-fuentes)
  - [09. ¿Puede delimitarse el conjunto a interpretar?](#09-puede-delimitarse-el-conjunto-a-interpretar)
  - [10. Delimitar circuitos y correspondencias](#10-delimitar-circuitos-y-correspondencias)
  - [11. Reunir entrada a la siguiente unidad](#11-reunir-entrada-a-la-siguiente-unidad)
  - [12. ¿Quedan unidades económicas por interpretar?](#12-quedan-unidades-económicas-por-interpretar)
  - [13. Interpretar siguiente unidad económica](#13-interpretar-siguiente-unidad-económica)
  - [14. ¿Es suficientemente interpretable la unidad?](#14-es-suficientemente-interpretable-la-unidad)
  - [15. Incorporar interpretación fundada de la unidad](#15-incorporar-interpretación-fundada-de-la-unidad)
  - [16. Incorporar información y límites de la unidad](#16-incorporar-información-y-límites-de-la-unidad)
  - [17. Reunir interpretación de la unidad](#17-reunir-interpretación-de-la-unidad)
  - [18. Reunir y comprobar hechos atribuibles](#18-reunir-y-comprobar-hechos-atribuibles)
  - [19. Valorar cobertura y coherencia conjunta](#19-valorar-cobertura-y-coherencia-conjunta)
  - [20. ¿Puede fundamentarse la síntesis conjunta?](#20-puede-fundamentarse-la-síntesis-conjunta)
  - [21. Preparar síntesis y desglose fundados](#21-preparar-síntesis-y-desglose-fundados)
  - [22. Preparar síntesis conocida y límites](#22-preparar-síntesis-conocida-y-límites)
  - [23. Reunir síntesis y alcance de respuesta](#23-reunir-síntesis-y-alcance-de-respuesta)
  - [24. Delimitar información de la base insuficiente](#24-delimitar-información-de-la-base-insuficiente)
  - [25. Revalidar autorización y vigencia de respuesta](#25-revalidar-autorización-y-vigencia-de-respuesta)
  - [26. ¿Puede comunicarse una respuesta vigente y autorizada?](#26-puede-comunicarse-una-respuesta-vigente-y-autorizada)
  - [27. Conservar fundamento y trazabilidad exigibles](#27-conservar-fundamento-y-trazabilidad-exigibles)
  - [28. ¿Está satisfecha la conservación exigible?](#28-está-satisfecha-la-conservación-exigible)
  - [29. Comunicar síntesis y desglose autorizados](#29-comunicar-síntesis-y-desglose-autorizados)
  - [30. Comunicar límites de conservación](#30-comunicar-límites-de-conservación)
  - [31. Reunir finalización de la consulta](#31-reunir-finalización-de-la-consulta)
  - [32. Reunir impedimentos de consulta](#32-reunir-impedimentos-de-consulta)
  - [33. Comunicar consulta impedida](#33-comunicar-consulta-impedida)
  - [34. Fin](#34-fin)
- [4. Control Flows canónicos](#4-control-flows-canónicos)
- [5. Recorridos, resultados y trazabilidad](#5-recorridos-resultados-y-trazabilidad)
- [6. Construcción, comprobación y estado](#6-construcción-comprobación-y-estado)
- [7. Contraste y cierre material](#7-contraste-y-cierre-material)
- [8. Revisión formal y global](#8-revisión-formal-y-global)
- [9. Primera consolidación](#9-primera-consolidación)

## 1. Alcance y correspondencia funcional

Nivel **funcional o conceptual**. Fuente principal: [CU-098 — Determinar la situación económica de un Acta](../../../05-casos-uso/CU-10-economia/CU-098-Determinar-la-situacion-economica-de-un-Acta.md), §§3, 7–10 y 18–19. PRC-015, RF/RN y DC-027 se utilizan en el alcance trazado por el CU, sin importar fórmulas o políticas nuevas. DA-096 se ha consultado como precedente de estructura documental y construcción progresiva, no como fuente del comportamiento económico.

Una solicitud reúne hechos pertinentes de participaciones y los propios/compartidos atribuibles al Acta. La unidad funcional no equivale a AlumnoActa, apunte o nueva clase. Las aplicaciones y cantidades imputadas se interpretan una vez en su dimensión; los circuitos permanecen separados. Cobro completo no implica gasto pagado, beneficio o cambio académico.

El bucle sólo recorre unidades identificadas pendientes y avanza tras cada interpretación, fundada o limitada. Puede no iterar si el conjunto suficientemente delimitado es vacío. Aun entonces se comprueban cobertura y reglas antes de concluir ausencia de deuda; recuperación insuficiente toma el recorrido de límites y nunca acredita cero por sí sola.

La insuficiencia de una unidad se conserva y se propaga a la valoración conjunta. No se fabrican repartos, movimientos, conversiones o compensaciones para completar el total. La revalidación no obliga a recalcular en bucle. Conservación satisfecha incluye el supuesto de no existir exigencia adicional; su fallo no reescribe hechos económicos válidos.

## 2. Diagrama, actividad y particiones

Nombre del diagrama: **DA-097 — Determinar la situación económica de un Acta**. Actividad funcional: **Determinar la situación económica de un Acta**, representada por esta vista. Diagramar dentro del contenedor funcional ya utilizado para actividades; las particiones no crean clases o actores adicionales.

**Documentation exacta del diagrama:**

> Representa la determinación autorizada de la situación económica conjunta de un Acta mediante delimitación del conjunto, interpretación de hechos propios y compartidos sin duplicación, valoración por circuitos, revalidación y conservación exigible, con síntesis fundada, límites o impedimento, sin nuevos movimientos o decisión académica, de rentabilidad o continuidad.

**Activity Partition — Gestor:**

> Representa al Gestor que solicita la síntesis e identifica el Acta y alcance pertinente bajo autorización efectiva, sin facultad económica universal.

**Activity Partition — Sistema:**

> Representa las responsabilidades funcionales de delimitar e interpretar hechos, comprobar cobertura, revalidar, conservar lo exigible y comunicar alcance o impedimento; no es un Actor externo ni una clase nueva.

Gestor a la izquierda, Sistema a la derecha. Inicio, solicitud y precisión del alcance en Gestor; resto en Sistema. Conservar los nodos en el contenedor de actividades existente y la pertenencia gráfica a su partición; no crear una Activity independiente por esta instrucción. Las referencias auxiliares de las fichas no se incluyen en Name o Documentation.

## 3. Nodos canónicos

### 01. Inicio

| Campo | Valor |
| --- | --- |
| Tipo UML | Initial Node |
| Partición | Gestor |
| Nombre | Inicio |

**Documentation exacta:**

> Inicia una solicitud de síntesis económica de un Acta, sin presuponer autorización, hechos completos o cobro satisfecho.

### 02. Solicitar síntesis económica del Acta

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Solicitar síntesis económica del Acta |

**Documentation exacta:**

> El Gestor identifica el Acta y alcance inicial para conocer su situación económica conjunta, sin proponer un movimiento nuevo.

### 03. Comprobar contexto y autorización

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comprobar contexto y autorización |

**Documentation exacta:**

> Comprueba identidad, contexto y autorización efectiva para la actuación y ámbito económico solicitado, sin conceder acceso universal por el papel de Gestor.

### 04. ¿Está autorizada la consulta solicitada?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Está autorizada la consulta solicitada? |

**Documentation exacta:**

> Distingue autorización suficiente para continuar de impedimento de acceso, sin revelar hechos protegidos.

### 05. Precisar Acta y alcance económico

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Nombre | Precisar Acta y alcance económico |

**Documentation exacta:**

> El Gestor precisa el Acta y alcance contextual, temporal y económico pertinente, sin ampliar permisos por la vía de entrada.

### 06. Recuperar Acta y delimitar consulta

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Recuperar Acta y delimitar consulta |

**Documentation exacta:**

> Recupera Acta y contexto e interpreta la delimitación solicitada, sin sustituirlos silenciosamente por otro curso o ámbito.

### 07. ¿Son interpretables el Acta y el alcance?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Son interpretables el Acta y el alcance? |

**Documentation exacta:**

> Distingue identidad y delimitación esenciales interpretables de impedimento para establecer qué consulta se está solicitando.

### 08. Identificar conjunto económico y fuentes

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Identificar conjunto económico y fuentes |

**Documentation exacta:**

> Identifica participaciones, obligaciones y hechos propios o compartidos pertinentes, fuentes y reglas; valora cobertura sin incorporar todos los movimientos globales de personas o recursos relacionados.

### 09. ¿Puede delimitarse el conjunto a interpretar?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Puede delimitarse el conjunto a interpretar? |

**Documentation exacta:**

> Comprueba si puede identificarse suficientemente el conjunto de unidades económicas, que puede ser vacío con fundamento; la recuperación insuficiente no acredita ausencia de deuda.

### 10. Delimitar circuitos y correspondencias

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Delimitar circuitos y correspondencias |

**Documentation exacta:**

> Delimita unidades identificadas, circuitos, hechos y correspondencias para evitar duplicados. Distingue cobro del curso, tasas externas y obligaciones de pago, sin crear unidades persistentes o repartos nuevos.

### 11. Reunir entrada a la siguiente unidad

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir entrada a la siguiente unidad |

**Documentation exacta:**

> Reúne alternativamente la preparación inicial del conjunto o la finalización de una unidad antes de comprobar si quedan unidades identificadas por interpretar.

### 12. ¿Quedan unidades económicas por interpretar?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Quedan unidades económicas por interpretar? |

**Documentation exacta:**

> Distingue unidades identificadas todavía pendientes de recorrido completado; no exige una unidad por alumno o apunte ni fabrica hechos para efectuar una iteración.

### 13. Interpretar siguiente unidad económica

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Interpretar siguiente unidad económica |

**Documentation exacta:**

> Selecciona la siguiente unidad pendiente e interpreta obligaciones, aplicaciones, comprobación de Pagos, ajustes y demás efectos con contexto y reglas. Avanza el recorrido sin interpretar como disponible el total original ya aplicado ni duplicar hechos compartidos.

### 14. ¿Es suficientemente interpretable la unidad?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Es suficientemente interpretable la unidad? |

**Documentation exacta:**

> Distingue interpretación fundada de información parcial o efecto, pertenencia, moneda o atribución insuficientes, sin convertir incertidumbre en cero.

### 15. Incorporar interpretación fundada de la unidad

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Incorporar interpretación fundada de la unidad |

**Documentation exacta:**

> Incorpora una vez conclusión, cuantía atribuible y fundamento suficientes de la unidad en su dimensión y circuito, conservando identidad y relación con los hechos originales.

### 16. Incorporar información y límites de la unidad

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Incorporar información y límites de la unidad |

**Documentation exacta:**

> Incorpora parte conocida y límites de la unidad sin inventar importe, reparto, conversión o satisfacción; la limitación material se conserva para la valoración conjunta.

### 17. Reunir interpretación de la unidad

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir interpretación de la unidad |

**Documentation exacta:**

> Reúne alternativamente interpretación fundada o información limitada de la unidad ya recorrida, sin sincronización, antes de comprobar las siguientes unidades.

### 18. Reunir y comprobar hechos atribuibles

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Reunir y comprobar hechos atribuibles |

**Documentation exacta:**

> Reúne conclusiones y comprueba pertenencia, identidad, aplicaciones compartidas, repartos admitidos y compatibilidad de magnitudes; no suma Pago, aplicación y apunte como tres efectos independientes ni repite un hecho por rutas diferentes.

### 19. Valorar cobertura y coherencia conjunta

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Valorar cobertura y coherencia conjunta |

**Documentation exacta:**

> Valora cobertura y coherencia por circuito y alcance, incluidas limitaciones y conjuntos vacíos. Ausencia de deuda necesita fundamento; cobro completo no implica gasto pagado o beneficio ni compensa de oficio deudas entre participantes.

### 20. ¿Puede fundamentarse la síntesis conjunta?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Puede fundamentarse la síntesis conjunta? |

**Documentation exacta:**

> Distingue cobertura, reglas, hechos y atribuciones suficientes para la conclusión del alcance de una respuesta que debe conservar límites materiales.

### 21. Preparar síntesis y desglose fundados

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar síntesis y desglose fundados |

**Documentation exacta:**

> Prepara síntesis conjunta sustentada y desglose autorizado por obligación, aplicación y hecho pertinente, diferenciando circuitos; comunica ausencia fundada de deuda con su significado, sin inventar Pago.

### 22. Preparar síntesis conocida y límites

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Preparar síntesis conocida y límites |

**Documentation exacta:**

> Prepara información interpretable, desglose permitido y límites del conjunto o sus circuitos, sin presentar un subconjunto como total completo o declarar cobro por falta de datos.

### 23. Reunir síntesis y alcance de respuesta

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir síntesis y alcance de respuesta |

**Documentation exacta:**

> Reúne alternativamente síntesis fundada, síntesis limitada o base insuficiente delimitada antes de revalidar; sus alcances no se vuelven equivalentes por converger.

### 24. Delimitar información de la base insuficiente

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Delimitar información de la base insuficiente |

**Documentation exacta:**

> Delimita lo interpretable y las causas de insuficiencia de identificación del conjunto, sin fabricar unidades ni afirmar vacío, deuda cero o satisfacción; prepara sólo la respuesta permitida con esos límites.

### 25. Revalidar autorización y vigencia de respuesta

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Revalidar autorización y vigencia de respuesta |

**Documentation exacta:**

> Revalida autorización, contexto, alcance y vigencia suficiente de síntesis y desglose preparados, sin imponer instantánea física, bloqueo o bucle automático de recálculo.

### 26. ¿Puede comunicarse una respuesta vigente y autorizada?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Puede comunicarse una respuesta vigente y autorizada? |

**Documentation exacta:**

> Distingue respuesta suficientemente vigente y protegida de impedimento por cambio de autorización o contexto; no permite comunicar como actual una síntesis obsoleta o fuera de ámbito.

### 27. Conservar fundamento y trazabilidad exigibles

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Conservar fundamento y trazabilidad exigibles |

**Documentation exacta:**

> Conserva fundamento, alcance, referencias y trazabilidad realmente exigibles y valora su cumplimiento. Sin exigencia adicional no crea otro registro; no sustituye el histórico ni impone Auditoria recursiva.

### 28. ¿Está satisfecha la conservación exigible?

| Campo | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Nombre | ¿Está satisfecha la conservación exigible? |

**Documentation exacta:**

> Distingue conservación exigible satisfecha, incluida ausencia de exigencia adicional, de conservación incompleta o indeterminada que debe comunicarse como límite.

### 29. Comunicar síntesis y desglose autorizados

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar síntesis y desglose autorizados |

**Documentation exacta:**

> Comunica síntesis fundada o limitada y su desglose dentro del alcance vigente, con conservación exigible satisfecha; no afirma cobro completo, rentabilidad o situación académica por el mero recorrido.

### 30. Comunicar límites de conservación

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar límites de conservación |

**Documentation exacta:**

> Comunica alcance económico conocido y límite de conservación no satisfecha, sin anunciar finalización íntegra, crear movimientos, borrar hechos válidos o suponer rollback.

### 31. Reunir finalización de la consulta

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir finalización de la consulta |

**Documentation exacta:**

> Reúne alternativamente comunicación de síntesis, límites de conservación o impedimento; no iguala sus resultados ni sincroniza ejecuciones.

### 32. Reunir impedimentos de consulta

| Campo | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Nombre | Reunir impedimentos de consulta |

**Documentation exacta:**

> Reúne impedimentos de autorización inicial, identidad o delimitación esenciales y revalidación de respuesta antes de comunicar únicamente el motivo permitido.

### 33. Comunicar consulta impedida

| Campo | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Nombre | Comunicar consulta impedida |

**Documentation exacta:**

> Comunica impedimento y motivo permitido sin divulgar información económica protegida, seleccionar otra Acta o fabricar una síntesis; no modifica los hechos existentes.

### 34. Fin

| Campo | Valor |
| --- | --- |
| Tipo UML | Activity Final Node |
| Partición | Sistema |
| Nombre | Fin |

**Documentation exacta:**

> Finaliza la consulta con síntesis y desglose autorizados, límites o impedimento comunicados, sin crear hechos económicos ni cambiar situación académica, cierre o continuidad del Acta.

## 4. Control Flows canónicos

Control Flows sin nombre visible. Guard sí/no en la propiedad, sin corchetes literales; Sin guarda significa propiedad vacía. Los cinco Reunir son Merge Nodes, sin Fork/Join o concurrencia impuesta.

| Origen | Destino | Guarda |
| --- | --- | --- |
| Inicio | Solicitar síntesis económica del Acta | Sin guarda |
| Solicitar síntesis económica del Acta | Comprobar contexto y autorización | Sin guarda |
| Comprobar contexto y autorización | ¿Está autorizada la consulta solicitada? | Sin guarda |
| ¿Está autorizada la consulta solicitada? | Precisar Acta y alcance económico | sí |
| ¿Está autorizada la consulta solicitada? | Reunir impedimentos de consulta | no |
| Precisar Acta y alcance económico | Recuperar Acta y delimitar consulta | Sin guarda |
| Recuperar Acta y delimitar consulta | ¿Son interpretables el Acta y el alcance? | Sin guarda |
| ¿Son interpretables el Acta y el alcance? | Identificar conjunto económico y fuentes | sí |
| ¿Son interpretables el Acta y el alcance? | Reunir impedimentos de consulta | no |
| Identificar conjunto económico y fuentes | ¿Puede delimitarse el conjunto a interpretar? | Sin guarda |
| ¿Puede delimitarse el conjunto a interpretar? | Delimitar circuitos y correspondencias | sí |
| ¿Puede delimitarse el conjunto a interpretar? | Delimitar información de la base insuficiente | no |
| Delimitar circuitos y correspondencias | Reunir entrada a la siguiente unidad | Sin guarda |
| Reunir entrada a la siguiente unidad | ¿Quedan unidades económicas por interpretar? | Sin guarda |
| ¿Quedan unidades económicas por interpretar? | Interpretar siguiente unidad económica | sí |
| ¿Quedan unidades económicas por interpretar? | Reunir y comprobar hechos atribuibles | no |
| Interpretar siguiente unidad económica | ¿Es suficientemente interpretable la unidad? | Sin guarda |
| ¿Es suficientemente interpretable la unidad? | Incorporar interpretación fundada de la unidad | sí |
| ¿Es suficientemente interpretable la unidad? | Incorporar información y límites de la unidad | no |
| Incorporar interpretación fundada de la unidad | Reunir interpretación de la unidad | Sin guarda |
| Incorporar información y límites de la unidad | Reunir interpretación de la unidad | Sin guarda |
| Reunir interpretación de la unidad | Reunir entrada a la siguiente unidad | Sin guarda |
| Reunir y comprobar hechos atribuibles | Valorar cobertura y coherencia conjunta | Sin guarda |
| Valorar cobertura y coherencia conjunta | ¿Puede fundamentarse la síntesis conjunta? | Sin guarda |
| ¿Puede fundamentarse la síntesis conjunta? | Preparar síntesis y desglose fundados | sí |
| ¿Puede fundamentarse la síntesis conjunta? | Preparar síntesis conocida y límites | no |
| Preparar síntesis y desglose fundados | Reunir síntesis y alcance de respuesta | Sin guarda |
| Preparar síntesis conocida y límites | Reunir síntesis y alcance de respuesta | Sin guarda |
| Delimitar información de la base insuficiente | Reunir síntesis y alcance de respuesta | Sin guarda |
| Reunir síntesis y alcance de respuesta | Revalidar autorización y vigencia de respuesta | Sin guarda |
| Revalidar autorización y vigencia de respuesta | ¿Puede comunicarse una respuesta vigente y autorizada? | Sin guarda |
| ¿Puede comunicarse una respuesta vigente y autorizada? | Conservar fundamento y trazabilidad exigibles | sí |
| ¿Puede comunicarse una respuesta vigente y autorizada? | Reunir impedimentos de consulta | no |
| Conservar fundamento y trazabilidad exigibles | ¿Está satisfecha la conservación exigible? | Sin guarda |
| ¿Está satisfecha la conservación exigible? | Comunicar síntesis y desglose autorizados | sí |
| ¿Está satisfecha la conservación exigible? | Comunicar límites de conservación | no |
| Comunicar síntesis y desglose autorizados | Reunir finalización de la consulta | Sin guarda |
| Comunicar límites de conservación | Reunir finalización de la consulta | Sin guarda |
| Reunir impedimentos de consulta | Comunicar consulta impedida | Sin guarda |
| Comunicar consulta impedida | Reunir finalización de la consulta | Sin guarda |
| Reunir finalización de la consulta | Fin | Sin guarda |

## 5. Recorridos, resultados y trazabilidad

| Parte del CU-098 | Representación en el DA |
| --- | --- |
| Pasos 1–3; E1/E2 | Solicitud, autorización y delimitación de Acta/alcance; impedimentos convergen antes de comunicar. |
| Pasos 4–6; A1/A2 | Conjunto identificable o base insuficiente; recorrido por unidades con incorporación fundada o limitada. |
| A3/A4/A5; pasos 7–9 | Correspondencias, hechos atribuibles y cobertura por circuito; vacío fundado no sustituye la valoración conjunta. |
| Paso 10; E4 | Revalidación con respuesta permitida o impedimento, sin recálculo automático. |
| Pasos 11–12; A6/E5 | Conservación realmente exigible, comunicación de síntesis o de límite de conservación. |
| Postcondiciones | Síntesis fundada/limitada, impedimento y conservación limitada permanecen distintos al converger en finalización. |

Las acciones comunican a Gestor; su partición expresa responsabilidad del Sistema, no recepción acreditada o envío externo. No se registra Pago, obligación, aplicación, ajuste o compensación ni se modifica la situación académica o el cierre. Auditoria no sustituye el fundamento y su consulta no se concede a Gestor por este recorrido.

## 6. Construcción, comprobación y estado

34 nodos, dos particiones, 41 Control Flows, ocho Decision Nodes, cinco Merge Nodes y 16 guardas. Fuente y guía DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-097-Implementacion-Visual-Paradigm.md`) **1.0 — Consolidado**. Construir según la guía secuencial; las descripciones exactas acompañan cada elemento. Disponer el bucle en zona central, base insuficiente por lateral hacia reunión de respuesta e impedimentos por otro lateral. Diferenciar cruces y conexiones; nombres completos y guardas legibles.

Comprobación documental estructural: extremos existentes, alcanzabilidad de todos los nodos desde Inicio y hacia Fin, una entrada/salida por Action, decisiones con una entrada y dos salidas sí/no, Merge con varias entradas y una salida, flujos únicos. No simulación de cálculos ni prueba ejecutable del sistema.

Revisión formal/global completada en §8 y fase En revisión guardada; primera consolidación en §9. No se declara materializado o Consolidado por disponer de estas fichas. CU-098 alcanza 1.0 Consolidado; sin DS adicional justificado en el alcance actual.

## 7. Contraste y cierre material

**Evidencias leídas:** imagen **DA-097 — Determinar la situación económica de un Acta.jpg** y **fav(2).xmi**, SHA-256 **fd14c6e4eebcd55068af17e655a8727f169e02b53e9e84a3555cac39e5abee30**. Adjuntos originales sólo leídos, sin modificar. Contraste contra CU-098, fuente y guía DA-097 0.1 vigentes.

| Comprobación material | Resultado |
| --- | --- |
| Elementos y tipos | 34 nodos: 19 Action, ocho Decision, cinco Merge, Inicio y Activity Final; dos particiones Gestor/Sistema. |
| Nombres y pertenencias | Nombres completos conformes; Inicio, solicitud y precisión en Gestor, resto en Sistema. Contención gráfica y contenedor exportado comprobados. |
| Flujos y guardas | 41 flujos únicos y 16 guardas sí/no conformes; extremos semánticos y gráficos coinciden. Sin flujos inesperados o faltantes. |
| Documentation | Diagrama, dos particiones y 34 nodos conformes; texto y HTML normalizado de elementos, HTML del diagrama, sin diferencias. |
| Lectura visual | Bucle central y retorno identificables; base insuficiente alcanza reunión de respuesta; impedimentos convergen por lateral; tres comunicaciones se reúnen antes de Fin. Cruces con puentes diferenciados de conexiones, nombres y guardas legibles. |
| Fronteras | Sin Fork/Join, sincronización, movimiento económico nuevo o cambio académico. Base insuficiente no equivale a deuda cero; cero iteraciones pasa por cobertura conjunta. |

**Precisión de representación, sin reparación del modelo:** el exportador conserva los nodos bajo el contenedor existente **DiagramasActividad** y sus flujos en su representación de actividad, con la pertenencia gráfica a Gestor/Sistema en la vista. No expone una Activity independiente nombrada y documentada como exigían literalmente las instrucciones iniciales. Se corrige esa exigencia documental: la responsabilidad de la actividad se expresa mediante la vista y su documentación, sin pedir una Activity adicional, mover nodos o reconstruir elementos conformes. No se afirma haber contrastado una Activity independiente inexistente.

**Cierre material:** no hay diferencia de comportamiento, texto canónico, nodos, particiones, conexiones o guardas pendiente de corrección en Visual Paradigm. Fuente y guía se alinean con la representación comprobada. Esto no acredita revisión formal/global, ejecución de cálculos, controles monetarios o persistencia. Se mantiene **0.1 — En elaboración** hasta completar las fases documentales correspondientes; futura materialización de vista CU independiente.

## 8. Revisión formal y global

**DA-000 §19: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26, 36).**

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama | Conforme en el alcance | CU-098 §18 y DA §1: conjunto propio, hechos compartidos y límites justifican actividad. |
| 2 | dispone de una fuente principal identificada | Conforme en el alcance | DA §1: CU-098 fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas | Conforme en el alcance | DA §1/5 y CU §§11–13: PRC/RF/RN y DC-027 identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables | Conforme en el alcance | DA §1: DA-096 sólo precedente documental; no comportamiento académico importado. |
| 5 | su nivel de representación está declarado | Conforme en el alcance | DA §1: funcional/conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes | Conforme en el alcance | Contratos de consulta definidos sin diseño técnico prematuro. |
| 7 | las actividades tienen un significado claro | Conforme en el alcance | §3: 19 acciones con significado y Documentation claros. |
| 8 | la granularidad resulta coherente | Conforme en el alcance | Una solicitud y unidades funcionales, no acción por clase/tabla. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado | Conforme en el alcance | 34 nodos y 37 bloques canónicos contrastados en §7. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación | Conforme en el alcance | Guía §2: Documentation en cada paso; XMI confirma conservación. |
| 11 | las decisiones representan condiciones reales del comportamiento | Conforme en el alcance | Ocho decisiones de permiso, contexto, base, unidades, suficiencia, conjunto, revalidación y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables | Conforme en el alcance | §5: correspondencia CU pasos 1–12 y A/E. |
| 13 | las guardas expresan condiciones semánticas y comprensibles | Conforme en el alcance | 16 guardas sí/no, pares completos y coherentes con cada pregunta. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional | Conforme en el alcance | Name y Documentation funcionales, sin referencias de paso en nombres UML. |
| 15 | las alternativas relevantes están representadas | Conforme en el alcance | Base insuficiente, unidad limitada, conjunto limitado e impedimentos representados. |
| 16 | los `Merge Node` representan convergencia de alternativas | Conforme en el alcance | Cinco Merge convergen alternativas, sin sincronización. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real | No aplica | No Fork/Join ni concurrencia funcional nueva en esta consulta. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones | Conforme en el alcance | Merge diferenciados de Join en fuente, guía y XMI. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación | Conforme en el alcance | Sin mecanismos técnicos de concurrencia impuestos. |
| 20 | las particiones aportan claridad sobre responsabilidades | Conforme en el alcance | Gestor solicita/precisa; Sistema interpreta/comprueba/comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes | Conforme en el alcance | Particiones no crean Actor Sistema ni clases nuevas. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto | Conforme en el alcance | Gestor canónico mantenido; sin participantes inventados. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación | Conforme en el alcance | Sin servicio contable, banco o agregado persistente nuevo. |
| 24 | las excepciones significativas están correctamente representadas | Conforme en el alcance | Impedimentos inicial, de alcance y de revalidación convergen antes de comunicar. |
| 25 | las cancelaciones se diferencian de los fallos | No aplica | No cancelación especificada para este recorrido. |
| 26 | las interrupciones se diferencian de la finalización ordinaria | No aplica | No interrupción funcional especificada. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido | Conforme en el alcance | Síntesis fundada/limitada y límites de conservación derivables del recorrido. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio | Conforme en el alcance | Solicitud no implica autorización, hecho completo o cobro satisfecho. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación | Conforme en el alcance | Consulta no modifica estado efectivo; respuesta preparada se revalida antes de comunicar. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado | Conforme en el alcance | Conservación limitada no borra hechos o impone rollback. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama | Conforme en el alcance | Sin motor, cuenta, SQL, transacción o transferencia. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente | Conforme en el alcance | §5 traza pasos, alternativas y resultados de CU-098. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica | Conforme en el alcance | Guía §2: cada ficha y conexión sólo con extremos disponibles. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques | Conforme en el alcance | Bloques de comprobación de guía, todos los flujos una vez. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes | Conforme en el alcance | Imagen inspeccionada: bucle, laterales, guardas y final legibles, cruces diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente | No aplica | No nota UML nueva; ninguna que sustituya comportamiento. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor | Conforme en el alcance | §7: XMI verifica nodos, tipos, textos, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual | Conforme en el alcance | §7: inspección visual independiente del contraste XML. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento | Conforme en el alcance | §7: imagen y XMI conformes al comportamiento de fuente/guía. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica | Conforme en el alcance | Evidencias identificadas por nombre y SHA; adjuntos sólo leídos. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual | Conforme en el alcance | Unidad/conjunto, revalidación y conservación visibles con sus alternativas. |
| 42 | su identificador y nombre permiten localizarlo de forma estable | Conforme en el alcance | DA-097, nombre completo y carpeta responsable inequívocos. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado | Conforme en el alcance | Índice DA y candidato económico actualizados al estado real. |

Revisión global de 17 aspectos registrada en [CU-098 §21](../../../05-casos-uso/CU-10-economia/CU-098-Determinar-la-situacion-economica-de-un-Acta.md#21-revisión-formal-y-global), aplicable al conjunto coordinado. Contraste material §7 preservado, sin nuevas diferencias o cambios gráficos. Fuente y guía DA pasan a **0.1 En revisión**, fase diferenciada guardada antes de primera consolidación. La guía CU conserva pendiente de vista propio.

## 9. Primera consolidación

**2026-11-10 — 1.0 Consolidado**, después de fase 0.1 En revisión guardada y comprobación final sin diferencias nuevas. Cierre material §7: 34 nodos, dos particiones, 41 flujos, ocho decisiones, cinco Merge, 16 guardas y 37 descripciones conformes. Revisión §8: 43 criterios, 39 conformes y cuatro no aplicables; revisión global coordinada en CU-098 §21.

Fuente y guía DA consolidadas. No cambios gráficos o nueva exportación necesarios; futura vista CU y contratos de datos/ejecución conservan sus pendientes independientes.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
