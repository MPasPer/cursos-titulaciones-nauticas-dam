# CU-043 — Determinar el Resultado final de una comunicación a un destinatario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-043 — Determinar el Resultado final de una comunicación a un destinatario |
| **Identificador** | CU-043 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Usuario autorizado determinar y conservar el Resultado final individual cuando el recorrido haya concluido y existan fundamentos suficientes, diferenciando recorrido abierto, límites de conocimiento y límites de conservación sin realizar otro intento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · CU-040 · CU-041 · CU-042 · CU-043 · DA-042 |
| **Dependencias** | PRC-014 §§7.6/8.34–8.37/9.33–9.35 · RF-NOT-005/007 · RN-NOT-005/009/011 · DOM-003 §§10.10–10.11 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Resultado final, destinatario, conclusión, fundamentos, incertidumbre, histórico, Tipo |

---

## Índice

- [Revisión acotada de ámbito — 2026-11-19](#revisión-acotada-de-ámbito--2026-11-19)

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

Determinar y conservar el Resultado final individual de un recorrido concluido cuando los hechos y reglas permitan interpretarlo, o conservar el alcance de por qué todavía no puede determinarse sin inventar un resultado.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Usuario con autorización efectiva para determinar y conservar información en el ámbito correspondiente |
| Actores secundarios | Ninguno obligatorio confirmado en esta determinación solicitada |
| Resultados | Determinación y alcance conservados, con Resultado final sólo cuando esté sustentado; límites esenciales de conservación; determinación impedida |

Selección centralizada en inventario §26.79 e inicio §26.80. PRC-014 §§8.34/9.33 respalda expresamente Resultado final individual; RF-NOT-005/RN-NOT-005 y DOM-003 §10.11 aporta conservación individual. Usuario se deriva de actuaciones autorizadas de PRC-014 §7.6, sin atribuir al proceso una interfaz literal de solicitud manual. No se imponen Gestor, Administrador o proveedor externo como participantes obligatorios.

## 2. Alcance y fronteras

**Ámbito de Usuario:** la autorización efectiva debe cubrir la actuación concreta, la Empresa y el alcance solicitado. Habilitar una función en Configuracion no concede permiso ni extiende el acceso a otra Empresa. La participación en este objetivo no da acceso general al registro de Persona ni permite delimitar libremente mensajes o destinatarios; se mantienen las condiciones e indicaciones del Gestor y las reglas responsables. La condición de destinatario o titular tampoco sustituye la autorización.

Se determinan y conservan únicamente el Resultado y los fundamentos admisibles del contexto individual autorizado. Esta actuación no permite registrar hechos externos nuevos, elegir un Resultado sin fundamento o modificar contenido y destinatarios.

Incluye identificar Notificacion, contexto de NotificacionDestinatario y ámbito, comprobar autorización, recuperar antecedentes y reglas, valorar si el recorrido ha concluido, valorar suficiencia de hechos para interpretar el Resultado final, determinarlo cuando corresponda, conservar alcance y fundamentos e información individual exigible, histórico/trazabilidad y comunicar qué se determinó y conservó realmente.

Cada NotificacionDestinatario pertenece a una Notificacion y un único destinatario; referencia común sin identificación individual suficiente no acredita este contexto. Usuario, Persona y destinatario siguen diferenciados. Contexto individual no identificable suficientemente impide determinar; contexto identificable con lagunas de conocimiento puede permitir conservar sus límites sin un nuevo Resultado final.

**Conclusión del recorrido:** debe sustentarse en reglas y hechos pertinentes. La solicitud del Usuario, Fin de una solicitud anterior, devolución del último intento o último estado no demuestra que todo recorrido haya concluido. No se crea campo de cierre, clase Cierre, botón para forzar conclusión o obligación de cancelar comunicación pendiente. Distinguir: información suficiente para afirmar que el recorrido sigue abierto; información suficiente para afirmar que ha concluido; y conocimiento insuficiente para establecerlo. No concluirlo artificialmente para rellenar el resultado.

Podrán ser relevantes necesidad, obligaciones, plazos, intentos, reintentos y causas de detención según reglas; PRC-014 no establece un máximo universal ni una única condición de conclusión para todos los canales. Entrega, lectura y confirmación se consideran cuando consten y sean pertinentes/exigibles, sin exigirlas siempre juntas. No conocer lectura en un canal que no la permite no implica automáticamente fallo o imposibilidad permanente de concluir. Si una regla esencial de conclusión no puede interpretarse, conservar límite sin afirmar recorrido concluido o abierto por defecto. Una causa de detención puede aportar fundamento, pero no equivale por sí sola al mismo Resultado final en todas las comunicaciones.

**Suficiencia del Resultado:** cuando la conclusión esté acreditada, valorar canal y destino realmente utilizados, intentos, errores, reintentos, entrega, lectura, confirmación y demás hechos pertinentes conforme a PRC-014 §9.33. No usar sólo último intento, contador o etiqueta de estado si se necesita más histórico. Ausencia de dato no es inexistencia del hecho; fallo de un intento no significa entrega ni fallo final automático si otros hechos relevantes existen. No inferir éxito desde generación, programación, inicio o ausencia de error conocido.

Si el recorrido concluyó pero faltan fundamentos esenciales para afirmar un Resultado concreto, conservar límites de determinación sin inventar una hoja universal «indeterminado». Un valor final que exprese alcance incierto sólo puede determinarse si una regla responsable lo admite y está suficientemente sustentado. No confundir ese valor admisible con mera falta de conocimiento. Información contradictoria esencial sin aclarar limita la determinación; no sobrescribir hechos para hacerlos compatibles. Suficiencia se refiere al significado de la determinación, no exige evidencia inexistente o todos los hechos posibles en todos los canales.

**Información individual:** exactamente un Tipo como estado vigente y resultado vigente o consolidado opcional, clasificado mediante un Tipo cuando exista, conforme a RF-NOT-005/RN-NOT-005/DOM-003 §10.11. Hecho conocido, resultado de un intento, estado vigente y Resultado final permanecen diferenciados. No crear clase ResultadoFinal, Resultado, Dictamen o nueva entidad persistente obligatoria. No asignar valor ficticio al resultado opcional porque esta solicitud haya terminado.

Actualizar sólo información individual exigible según reglas y conservar fundamentos de la determinación. Recorrido abierto o conocimiento insuficiente no borra por sí solo un valor anterior válido; preservar por qué era interpretable y señalar límites actuales cuando corresponda. No presentar un resultado anterior como recién comprobado si no pudo verificarse. Determinación ya conservada con mismo fundamento y alcance no produce otro hecho, intento o resultado histórico ficticio; cambio relevante de contexto o conocimiento no se descarta sólo por coincidir una etiqueta. Conservar trazabilidad exigible de la solicitud y distinguir novedad real de reiteración.

Información posterior legítima conservada mediante CU-042 puede justificar nueva valoración conforme a reglas, manteniendo qué se determinó anteriormente y con qué conocimiento. «Final» no prohíbe conservar hechos válidos conocidos después ni autoriza sobrescritura silenciosa. Esta solicitud utiliza información disponible: no registra por sí sola nuevo hecho de entrega/lectura/confirmación ni obliga a invocar CU-042. No realiza o programa otro intento, reabre envío, evalúa procedencia de repetición o altera origen, contactos, preferencias o Configuracion.

**Histórico y Fechas:** conservar fundamentos, información individual relevante, contexto de canal/destino utilizados, antecedentes y Fechas funcionales pertinentes con precisión conocida. Distinguir Fecha del hecho, conclusión o determinación cuando sea necesario; no inventar precisión ni sustituir necesariamente Fecha/Tipo por tiempo técnico. Cambios actuales de contactos, plantilla, preferencias, Tipo, reglas o Configuracion no reinterpretan hechos anteriores. Cancelación pendiente no borra comunicación realizada o entrega y no define automáticamente el mismo resultado final. Auditoria complementa histórico funcional.

Tipo conserva apartados semánticos y hojas admisibles diferenciados para canales, estados, resultados y significados de Fecha. Opciones futuras compatibles podrán añadirse a selección sin código por cada hoja; una etiqueta nueva no inventa por sí sola regla de conclusión, capacidad técnica del canal o algoritmo interpretativo para significados nuevos. Valores deben ser admisibles en el apartado responsable, sin lista rígida de resultados introducida por este CU.

**Conservación y límites:** conservar alcance/fundamentos, consecuencias individuales esenciales e histórico como conjunto. Determinación sustentada fuera del registro no acredita conservación plena. Fallo, parcialidad o indeterminación esencial de conservación se comunica con alcance real sin borrar información válida o repetir comunicación. Una conclusión de «recorrido abierto» o límite de conocimiento suficientemente conservado puede ser información completa sobre lo que se sabe, sin acreditar un Resultado final. Incidencia posterior al informar no elimina información ya conservada; no se prescribe transacción, rollback o concurrencia técnica.

**Agregación fuera de alcance:** PRC-014 §§8.35/9.34 admite visión general cuando resulte necesaria, derivada de resultados individuales sin eliminarlos ni sustituirlos. Un éxito individual no es éxito total ni un fallo individual fallo total. RF-NOT-007/RN-NOT-011 y DOM-003 §10.10 mantiene estado general separado; este CU no impone algoritmo agregado o cambio general igual al individual. La agregación conserva objetivo por precisar y no se ejecuta como paso obligatorio aquí.

CU-040 1.1 realiza una actuación inicial o reintento solicitado; CU-041 evalúa procedencia; CU-042 registra información posterior. Ninguno se invoca obligatoriamente por preceder temporalmente a esta determinación. No añadir include/extend sólo por compartir contexto. Quedan fuera generación, programación, modificación/cancelación pendiente, coordinación automática de reintentos, consulta general, agregación y espera indefinida de evidencia futura.

## 3. Disparador y precondiciones

**Disparador:** Usuario solicita determinar Resultado final de una comunicación y destinatario identificables.

Referencia inicial y contexto de acceso permiten identificar ámbito. Autorización, contexto suficiente, conclusión y fundamentos se comprueban durante el flujo; no se presumen por solicitar. No se exige Resultado previo, entrega confirmada universal o conclusión como precondición que elimine las alternativas del recorrido.

## 4. Flujo principal

1. Usuario solicita determinación individual.
2. Sistema identifica comunicación individual y ámbito y comprueba autorización.
3. Sistema recupera contexto, antecedentes y reglas y comprueba suficiencia para iniciar valoración.
4. Sistema valora hechos y reglas de conclusión y comprueba si puede establecer si el recorrido ha concluido.
5. Si puede establecerlo, distingue recorrido concluido de recorrido todavía abierto; si no, precisa límites de conocimiento de conclusión.
6. Ante recorrido concluido, Sistema valora hechos y reglas del Resultado y comprueba si puede determinarlo suficientemente.
7. Sistema determina Resultado y fundamentos cuando proceda, o precisa límites de determinación; en recorrido abierto precisa su alcance sin nuevo Resultado final.
8. Sistema conserva alcance y fundamentos, actualiza información individual exigible según reglas y conserva antecedentes/histórico y trazabilidad.
9. Sistema comprueba conservación esencial del conjunto y comunica alcance conservado o límites, sin realizar otra actuación.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización o contexto esencial no identificable | Impedir determinación; conservar motivo y trazabilidad dentro del alcance permitido |
| No puede establecerse suficientemente si concluyó el recorrido | Precisar y conservar límites, sin afirmar conclusión o apertura por defecto |
| Recorrido suficientemente conocido como todavía abierto | Conservar alcance y motivo; no fabricar Resultado final ni borrar valor anterior válido |
| Conclusión acreditada e información esencial insuficiente para Resultado concreto | Conservar límites de determinación, sin inventar valor o inferir éxito/fallo |
| Regla admite resultado final de alcance incierto suficientemente sustentado | Determinar ese valor admisible, diferenciándolo de desconocimiento sin fundamento suficiente |
| Determinación ya conservada con mismo fundamento y alcance | No crear nuevo hecho ficticio; conservar información y trazabilidad exigibles de solicitud |
| Nuevo conocimiento relevante o revisión de antecedentes | Valorar con fundamentos actuales y preservar interpretación histórica, sin sobrescritura silenciosa |
| Fallo, parcialidad o indeterminación esencial de conservación | Comunicar límites reales del conjunto; no borrar datos válidos o ejecutar otro intento |

Un fallo anterior de comunicación y un fallo actual de conservar la determinación son distintos. La incertidumbre puede referirse a conclusión, interpretación del Resultado o conservación; cada alcance debe comunicarse de forma diferenciada.

## 6. Postcondiciones e histórico

**Determinación y alcance conservados:** Resultado final suficientemente sustentado queda conservado con información individual exigible e histórico; alternativamente se conserva que el recorrido sigue abierto o que la conclusión/Resultado no son suficientemente determinables, sin nuevo valor final ficticio. Distinguir información nueva y ya conservada; comunicar valor anterior sólo con alcance realmente verificado.

**Límites esenciales de conservación:** se comunica lo realmente conservado y sus límites sin afirmar integridad del conjunto o borrar antecedentes válidos.

**Determinación impedida:** no se determina ficticiamente Resultado; motivo y trazabilidad se conservan dentro del alcance permitido. Ausencia de evaluación no afirma inexistencia del hecho externo.

No se ha realizado otra comunicación, agregado resultados o concluido artificialmente el recorrido. Fundamentos, contexto y Fechas pertinentes permiten interpretar evolución de información y determinaciones anteriores.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| PRC-014 §§8.34/9.33 | Determinación individual al concluir recorrido y consideración integral de hechos pertinentes |
| PRC-014 §§8.35/9.34 | Frontera de agregación sin sustituir resultados individuales |
| PRC-014 §§8.36–8.37/9.35 | Información histórica de contenido, canal/destino y hechos individuales |
| PRC-014 §7.6 | Actor derivado de actuaciones autorizadas de Usuario |
| RF-NOT-005; RN-NOT-005/009; DOM-003 §10.11 | Resultado opcional, estado individual e histórico diferenciados |
| RF-NOT-007; RN-NOT-011; DOM-003 §10.10 | Estado general y clasificación distintos de resultado individual |
| RN-SEG-001; RN-AUD-001/002/003 | Autorización, histórico funcional y trazabilidad |
| CU-040/041/042 | Fronteras con realización, procedencia de repetición e información posterior |

DA-042 justificado por conclusión y conocimiento diferenciados antes de Resultado, conservación e impedimentos. DS evaluado conforme a DS-000 §§5/6.1: en esta solicitud no hay realización del canal ni participante externo confirmado o colaboración temporal adicional que aporte claridad suficiente sobre DA. Síntesis interna e histórico previo no imponen lifelines o espera abierta desde envío. No se crea ni reserva DS; reevaluar al precisar determinación automática, colaboración externa o diseño con interacción adicional justificada. UCD diferido a futura vista temática útil.

**Nombre UML:** Determinar el Resultado final de una comunicación a un destinatario.

**Documentation exacta del Use Case:**

> Permite al Usuario autorizado determinar y conservar el Resultado final individual cuando el recorrido haya concluido y existan fundamentos suficientes, diferenciando recorrido abierto, límites de conocimiento y límites de conservación sin realizar otro intento.

**Association Usuario → Determinar el Resultado final de una comunicación a un destinatario — Documentation exacta:**

> Usuario solicita y recibe el alcance de una determinación individual bajo autorización específica, sin que su solicitud concluya por sí misma el recorrido, acredite entrega o provoque otra actuación de comunicación.

## 8. Aceptación y estado

**Primera consolidación 2026-10-09:** CU-043, DA-042 y guía DA 1.0 Consolidados tras fase persistida En revisión, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables. DA: 43 criterios, 39 conformes y cuatro no aplicables. XMI corregido confirma 26 nodos, dos particiones y 31 flujos; Documentation del Merge subsanada. Imagen previa revisada como complemento visual. Sin cambios adicionales necesarios en Visual Paradigm. Guía CU 0.1 En elaboración con revisión documental completada y materialización futura pendiente. DS evaluado sin nuevo identificador.

Contraste material cerrado 2026-10-09 mediante fav(20261009-163254).xmi: 26 nodos, dos particiones, 31 Control Flows sin nombre, seis Decision Nodes, dos Merge Nodes y doce guardas. Nombres, tipos, pertenencias, extremos y Documentation de diagrama, particiones y nodos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Cuatro alcances confluyen antes de conservación; dos impedimentos previos confluyen al otro Merge. Tres comunicaciones finales alcanzan Fin. Imagen DA-042 — Determinar el Resultado final de una comunicación a un destinatario.jpg revisada junto a fav(10).xmi; la Documentation inicialmente vacía del Merge Reunir determinación y alcance individual quedó subsanada en el XMI actualizado. No se afirma disponer de imagen posterior. La revisión visual previa y el contraste estructural son complementarios; sin cambios adicionales necesarios en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-09 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. La fase 0.1 En revisión quedó persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuente/DA/guías, referencias, enlaces y rutas relativas, dependencias, terminología, pendientes, estado, versión, fecha y trazabilidad. Criterios literales y evidencias individuales se conservan a continuación.

PRC-014 §§8.34/9.33 fundamenta Resultado final individual cuando el recorrido correspondiente haya concluido, considerando canal, destino, intentos, errores, reintentos, entrega, lectura, confirmación y demás hechos pertinentes. RF-NOT-005, RN-NOT-005/009 y DOM-003 §10.11 aportan contexto y conservación individual. Usuario se deriva de actuaciones autorizadas de PRC-014 §7.6; la solicitud manual es una derivación expresamente declarada, sin atribuir al proceso una interfaz literal o intervención externa no confirmada.

Solicitud finalizada, último intento devuelto y último estado no prueban conclusión del recorrido. El contexto esencial debe ser identificable, pero las lagunas de conocimiento no se confunden con imposibilidad de identificarlo. Se distinguen conclusión sustentada, recorrido todavía abierto y desconocimiento suficiente para no afirmar ninguno. No se inventa un máximo universal, una causa única de cierre, campo de cierre o botón para forzarlo. Las reglas responsables pueden diferir según obligaciones, plazos y capacidades del canal; cuando falten fundamentos esenciales se conserva el límite, sin decidir por defecto.

Ante conclusión sustentada se valora significado del Resultado con hechos pertinentes del recorrido, sin reducirlo al último intento. Entrega, lectura y confirmación conservan significado propio y no se exigen universalmente juntas. Ausencia de dato no prueba ausencia de hecho; fallo de un intento no prueba entrega ni fallo final automático. Un valor de alcance incierto sólo se determina si una regla lo admite y los fundamentos son suficientes; no se inventa una hoja universal indeterminado para rellenar resultado opcional.

Estado individual exactamente un Tipo, resultado opcional clasificado mediante Tipo y estado general de Notificacion permanecen diferenciados. Tipo mantiene apartados semánticos y hojas admisibles diferenciados, extensibles sin código por cada opción futura compatible. Una nueva etiqueta de canal no implementa capacidad técnica; una etiqueta nueva de Resultado no aporta por sí sola reglas de interpretación nuevas. No se crea entidad obligatoria ResultadoFinal, Resultado, Dictamen o Cierre.

Conservar alcance y fundamentos, información individual exigible e histórico constituye el conjunto esencial comprobado antes de comunicar conservación suficiente. Un límite de conocimiento completamente conservado no acredita Resultado final, pero puede ser información íntegra sobre lo que se sabe. Fallo, parcialidad o indeterminación esencial se comunica con alcance real sin borrar información válida. Una reiteración del mismo fundamento y alcance no produce hecho ficticio; nuevo contexto relevante no se descarta por coincidir la etiqueta. Un resultado anterior sólo se comunica con el alcance realmente verificado, sin presentarlo como recién comprobado si no pudo verificarse.

RN-SEG-001 exige autorización específica. RN-AUD-001/002/003 y PRC-014 §§8.36–8.37/9.35 preservan fundamentos, hechos, canal/destino utilizados, Fechas pertinentes e interpretación histórica. Las Fechas funcionales conservan precisión conocida y significados diferenciados cuando importen, sin sustituirse obligatoriamente por tiempo técnico. Cambios actuales de contactos, preferencias, Plantilla, reglas, Tipo o Configuracion no reinterpretan los hechos previos. Cancelar pendiente no borra actuación anterior ni equivale universalmente al mismo Resultado final. Información posterior legítima puede justificar otra valoración sin borrar qué se determinó antes y con qué conocimiento; final no significa histórico inmutable o sobrescritura silenciosa.

CU-040 1.1 realiza actuación inicial o reintento solicitado; CU-041 evalúa procedencia y CU-042 registra conocimiento posterior. CU-043 utiliza antecedentes disponibles sin ejecutar otro intento, registrar por sí mismo hecho externo nuevo o imponer llamadas include/extend. Agregación conserva candidato propio conforme a PRC-014 §§8.35/9.34: deriva de resultados individuales sin sustituirlos, sin convertir éxito o fallo de uno en totalidad. RF-NOT-007, RN-NOT-011 y DOM-003 §10.10 no definen algoritmo agregado obligatorio. No se declara cerrado todo PRC-014 ni la coordinación automática de reintentos.

DA-042 aclara autorización, contexto, conocimiento de conclusión, recorrido concluido, Resultado y conservación. Guía de 26 pasos con Documentation junto al elemento y conexiones cuando existen extremos, nombrados por significado funcional. DS evaluado conforme a DS-000 §§5/6.1: sin colaboración temporal adicional confirmada que justifique otro diagrama en esta solicitud. No se realiza canal, incorpora participante externo o mantiene espera abierta desde envío. No se reserva identificador; reevaluar si automatización, colaboración externa o diseño aporta interacciones relevantes. Cierres previos permanecen.

RF-000 0.9 En revisión, DOM-002 0.9 En revisión y DOM-003 1.3 Consolidado conservan estados propios. No quedan pendientes esenciales del objetivo delimitado: la concreción futura de opciones y reglas compatibles no se presenta como algoritmo universal ya definido. Guía CU conserva únicamente materialización/contraste en futura vista temática; no se acredita creación del Use Case ni se inicia agrupamiento UCD, clases, datos o implementación.

Contraste material cerrado 2026-10-09 mediante fav(20261009-163254).xmi: 26 nodos, dos particiones, 31 Control Flows sin nombre, seis Decision Nodes, dos Merge Nodes y doce guardas. Nombres, tipos, pertenencias, extremos y Documentation de diagrama, particiones y nodos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Cuatro alcances confluyen antes de conservación; dos impedimentos previos confluyen al otro Merge. Tres comunicaciones finales alcanzan Fin. Imagen DA-042 — Determinar el Resultado final de una comunicación a un destinatario.jpg revisada junto a fav(10).xmi; la Documentation inicialmente vacía del Merge Reunir determinación y alcance individual quedó subsanada en el XMI actualizado. No se afirma disponer de imagen posterior. La revisión visual previa y el contraste estructural son complementarios; sin cambios adicionales necesarios en Visual Paradigm.

Esta revisión conserva comportamiento, Actor, nombres, Documentation y conexiones; añade criterios, evidencias, cierre y estados coordinados.
Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: determinar y conservar Resultado final sustentado o alcance de por qué no puede determinarse. |
| 2 | existe un actor externo justificable; | Conforme | Usuario externo derivado de actuaciones autorizadas de PRC-014 §7.6; derivación expresamente declarada. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario con autorización efectiva específica para determinar y conservar información del ámbito. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin secundarios obligatorios; no hay intervención externa directa confirmada en esta solicitud. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Valoración de reglas, antecedentes y conservación no se convierte en Actor. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 distingue Usuario, Persona, destinatario y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa síntesis final de actuación CU-040, evaluación CU-041 y registro posterior CU-042. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Un objetivo individual; no se crea caso por cada estado, canal o hecho valorado. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Agregación y coordinación automática quedan fuera, sin absorber toda comunicación. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita contexto, conclusión, fundamentos, conservación y límites. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Usuario solicita determinación individual; no se atribuye interfaz literal a PRC-014. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencia y acceso iniciales; autorización, conclusión y suficiencia se comprueban durante flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 ordena identificación, valoración de conclusión, Resultado, conservación y comunicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 representa apertura, conocimiento insuficiente, reiteración y nueva valoración sustentada. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 diferencia impedimento previo, límites de conocimiento y límites esenciales de conservación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue alcance conservado, conservación limitada y determinación impedida. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Cuatro alcances de determinación y tres comunicaciones finales comprensibles desde flujo y DA. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia RN-NOT-005/009/011, RN-SEG-001 y RN-AUD-001/002/003. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-005 sustenta determinación/conservación individual; RF-NOT-007 delimita estado general. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 §§8.34/9.33 sustenta síntesis final; proceso integral no se identifica con este CU. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | NotificacionDestinatario, Tipo y Fecha canónicos: estado uno, resultado opcional, contexto individual. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa antecedentes y no sustituye histórico funcional o fundamentos. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | Comunica determinación y alcance al Usuario; no realiza comunicación nueva al destinatario. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.79–26.80 y PRC-014 justifican objetivo seleccionado y alcance. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportaciones sin duplicar íntegramente procesos o requisitos responsables. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Fronteras con CU-040/041/042 no imponen relación UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No se ha definido relación include que requiera justificación. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No se ha definido relación extend que requiera justificación. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Resultado posterior a intentos no crea relación UML o interacción abierta desde su ejecución. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association con Usuario tiene participación externa; sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, endpoint, controlador, campo de cierre, transacción o mecanismo técnico impuesto. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No usa histórico como autoridad del comportamiento activo. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora automáticamente identificadores, participantes o comportamiento antiguos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Comprensible con fuentes vigentes sin consultar documentación histórica. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-042 justificado por conclusión/conocimiento, determinación y conservación diferenciados. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §§5/6.1: sin colaboración temporal adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | No se crea DS por correspondencia; reevaluar si colaboración o diseño aporta interacción relevante. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No transforma Resultado, Cierre o Dictamen en clases obligatorias ni exige otro campo persistente. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Actor Usuario canónico del paquete Actores. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía reutiliza el mismo Use Case y Association en futuras vistas, sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincide en guía; DA coincide con XMI corregido. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no hay cambio de CU previamente consolidado que propagar. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario coordinados con cierre 1.0; guía CU sólo pendiente de futura vista. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de primera versión 1.0 Consolidado. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Descripciones funcionales sin códigos auxiliares; Tipo con apartados y hojas admisibles diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes esenciales de esta determinación; algoritmos futuros no se inventan y límites son explícitos. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad e histórico conservados; compatible evolución de reglas/Tipo sin borrar determinaciones anteriores. |

Revisión global cerrada, sin pendientes esenciales de este objetivo.


## Revisión acotada de ámbito — 2026-11-19

Se revisan autorización, ámbito de Empresa, separación de Persona y límites de gestión. Precisión compatible del alcance ya autorizado: se conserva Consolidado. No cambian actor, objetivo, flujos ni Documentation UML; no se afirma un nuevo contraste material. La revisión no equivale al cierre global del bloque. Las vistas agrupadas mantienen sus identidades y asociaciones.
