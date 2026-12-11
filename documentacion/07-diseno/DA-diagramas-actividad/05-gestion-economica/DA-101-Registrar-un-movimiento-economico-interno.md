# DA-101 — Registrar un movimiento económico interno

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-101 — Registrar un movimiento económico interno.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Registrar un movimiento económico interno |
| **Identificador** | DA-101 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-11-15 |
| **Última revisión** | 2026-11-15 |
| **Descripción** | Representa el registro manual autorizado de un movimiento económico interno, con identidad y causantes, comprobación de duplicidad, propuesta confirmada, revalidación y conservación comprobable, sin crear automáticamente Pago u obligación ni controlar consumo de combustible. |
| **Fuente principal** | CU-102 §§3/7–10/18–20 |
| **Marco** | DA-000 · NOM-002/004 · DC-002/027 |
| **Dependencias** | CU-102; habilitación y autorización efectivas; representación económica y causantes de DC-027 |

## Índice

- [1. Alcance y correspondencia](#1-alcance-y-correspondencia)
- [2. Diagrama y particiones](#2-diagrama-y-particiones)
- [3. Nodos canónicos](#3-nodos-canónicos)
- [4. Flujos canónicos](#4-flujos-canónicos)
- [5. Resultados y trazabilidad](#5-resultados-y-trazabilidad)
- [6. Comprobación documental y estado](#6-comprobación-documental-y-estado)
- [7. Revisión formal y global y primera consolidación](#7-revisión-formal-y-global-y-primera-consolidación)

## 1. Alcance y correspondencia

Deriva de [CU-102](../../../05-casos-uso/CU-10-economia/CU-102-Registrar-un-movimiento-economico-interno.md). Justificado por decisiones de acceso, correspondencia, suficiencia, confirmación y conservación. No incorpora otro objetivo económico ni decide el modelo físico. Gasto de combustible opcional, sin cantidades consumidas; habilitación no impone gasto por traslado. Sin nuevos actores, clases, RF o relaciones include/extend.

## 2. Diagrama y particiones

**Activity Diagram — Name:** DA-101 — Registrar un movimiento económico interno

**Documentation exacta:**

> Representa el registro manual autorizado de un movimiento económico interno, con identidad y causantes, comprobación de duplicidad, propuesta confirmada, revalidación y conservación comprobable, sin crear automáticamente Pago u obligación ni controlar consumo de combustible.

**Activity Partition — Gestor:**

> Representa al Gestor autorizado que solicita el registro, precisa el movimiento y sus causantes y confirma o descarta la propuesta concreta.

**Activity Partition — Sistema:**

> Representa responsabilidades funcionales de contexto, habilitación, autorización, recuperación, comprobación, presentación, conservación y comunicación protegida; no es un Actor externo ni una clase nueva.

Gestor a la izquierda y Sistema a la derecha. Representación funcional; no fork/join, concurrencia o transacción inferida. Decision Node y Merge Node son tipos distintos aunque compartan rombo. El nivel funcional admite la responsabilidad Sistema sin crear una clase técnica.

## 3. Nodos canónicos

### 01. Inicio

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Initial Node |
| Partición | Gestor |
| Name | Inicio |

**Documentation exacta:**

> Inicia una solicitud manual de movimiento económico interno; no presupone autorización, gasto obligatorio o pago realizado.

### 02. Solicitar registro de movimiento

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Name | Solicitar registro de movimiento |

**Documentation exacta:**

> El Gestor identifica ámbito y hecho inicial y solicita su registro manual. Un traslado o una función habilitada no generan esta solicitud por sí solos.

### 03. Determinar contexto, habilitación y autorización

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Determinar contexto, habilitación y autorización |

**Documentation exacta:**

> Identifica Empresa y contexto, comprueba autorización efectiva y resuelve habilitación económica y contable. Para gasto de combustible del traslado comprueba además su opción aplicable, sin activar funciones, conceder permisos o exigir gasto por traslado. No pide datos específicos de un ámbito deshabilitado.

### 04. ¿Puede iniciarse el registro solicitado?

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Name | ¿Puede iniciarse el registro solicitado? |

**Documentation exacta:**

> Permite precisar la propuesta sólo cuando contexto, permiso y habilitaciones esenciales resultan suficientes. Una condición ausente, inválida o no resoluble no se sustituye por una habilitación ficticia.

### 05. Precisar movimiento y causantes

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Name | Precisar movimiento y causantes |

**Documentation exacta:**

> El Gestor aporta naturaleza y concepto, importes, moneda, finalidad, procedencia, Fechas pertinentes y causantes con funciones y atribución cuando proceda. Puede indicar gasto realizado de combustible sin litros, consumo, repostajes o vehículo consumidor obligatorio.

### 06. Recuperar antecedentes y determinar correspondencia

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Recuperar antecedentes y determinar correspondencia |

**Documentation exacta:**

> Recupera antecedentes autorizados y reglas; determina pertenencia al circuito interno, identidad y duplicidad del hecho y si corresponde a un objetivo especializado. No comunica datos protegidos ni presume identidad por semejanza.

### 07. ¿Qué correspondencia tiene el hecho?

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Name | ¿Qué correspondencia tiene el hecho? |

**Documentation exacta:**

> Distingue movimiento interno nuevo, mismo hecho existente comprobado, objetivo especializado, contexto no admisible y conflicto de identidad. Las salidas son excluyentes; un existente inequívoco no se confunde con duplicidad conflictiva.

### 08. Reunir movimiento existente

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Name | Reunir movimiento existente |

**Documentation exacta:**

> Reúne el mismo hecho existente reconocido inicialmente o durante revalidación, sin sincronización o nueva escritura.

### 09. Recuperar movimiento existente

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Recuperar movimiento existente |

**Documentation exacta:**

> Recupera la identidad y alcance comprobados del mismo movimiento ya registrado, incluidos antecedentes pertinentes de una petición cuyo resultado se ha reconocido. No crea otro apunte, edita, reactiva o atribuye nueva validez al existente.

### 10. Revalidar acceso al movimiento existente

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Revalidar acceso al movimiento existente |

**Documentation exacta:**

> Comprueba correspondencia y autorización vigente para comunicar el movimiento existente. Reconocerlo no permite revelar datos fuera del ámbito autorizado.

### 11. ¿Puede comunicarse el movimiento existente?

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Name | ¿Puede comunicarse el movimiento existente? |

**Documentation exacta:**

> Distingue referencia y alcance comunicables de un resultado cuyo acceso no puede acreditarse; ninguna salida crea una nueva escritura.

### 12. Comunicar movimiento existente

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Comunicar movimiento existente |

**Documentation exacta:**

> Comunica referencia legible y alcance permitido del movimiento reconocido, indicando que no se ha creado otro por el mismo hecho. No acredita Pago o satisfacción por la mera existencia del apunte.

### 13. Comprobar datos, principalidad y atribución

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Comprobar datos, principalidad y atribución |

**Documentation exacta:**

> Comprueba naturaleza y concepto diferenciados mediante Tipo, importes y componentes, moneda, fuentes y Fechas exigibles. Exige al menos un causante y exactamente uno principal; cada referencia identifica un elemento concreto. Valida atribución y reparto cuando procedan sin asignar el importe íntegro a cada contexto, inventar tasas o tomar cero como dato ausente.

### 14. ¿Es admisible la propuesta nueva?

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Name | ¿Es admisible la propuesta nueva? |

**Documentation exacta:**

> Sólo admite un conjunto interno identificable, con datos esenciales suficientes, causantes y atribución coherentes. Falta de información esencial, condición inválida o reparto incompatible impiden conservar la propuesta; no se crea un hecho completo ficticio.

### 15. Presentar movimiento y alcance propuestos

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Presentar movimiento y alcance propuestos |

**Documentation exacta:**

> Presenta importes, moneda, causantes, atribución, contexto y condiciones relevantes del conjunto que se conservaría. No presenta gasto como Pago ni crea una obligación para justificarlo.

### 16. Confirmar o descartar la propuesta

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Gestor |
| Name | Confirmar o descartar la propuesta |

**Documentation exacta:**

> El Gestor confirma la propuesta concreta presentada o la descarta antes de su conservación. Descartar no anula movimientos anteriores.

### 17. ¿Confirma el Gestor la propuesta?

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Name | ¿Confirma el Gestor la propuesta? |

**Documentation exacta:**

> Continúa únicamente con confirmación de la propuesta concreta. La no confirmación termina sin registrar esa propuesta y se distingue de un fallo posterior a escritura.

### 18. Revalidar condiciones antes de conservar

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Revalidar condiciones antes de conservar |

**Documentation exacta:**

> Revalida autorización, habilitación, identidad, antecedentes, reglas, condiciones aplicadas y correspondencia con la propuesta confirmada. Reconoce si el mismo hecho ya ha quedado registrado; un cambio esencial impide aplicar silenciosamente la propuesta anterior.

### 19. ¿Qué resultado tiene la revalidación?

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Name | ¿Qué resultado tiene la revalidación? |

**Documentation exacta:**

> Distingue condiciones válidas para conservar, mismo hecho existente comprobado, impedimento previo y conflicto de identidad o propuesta. No sobrescribe hechos ni actualiza una propuesta confirmada sin nueva intervención.

### 20. Conservar movimiento y comprobar resultado

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Conservar movimiento y comprobar resultado |

**Documentation exacta:**

> Conserva conjuntamente ApunteContable, sus causantes y fundamento exigibles, con Fechas y condiciones aplicadas necesarias. Comprueba el resultado realmente conservado y recuperable. No crea Pago, obligación o aplicación automáticamente; no fija transacción, bloqueo o mecanismo técnico de reintento.

### 21. ¿Qué conservación puede comprobarse?

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Name | ¿Qué conservación puede comprobarse? |

**Documentation exacta:**

> Distingue conjunto íntegro comprobado, rechazo comprobado sin incorporación, conjunto no íntegro o resultado no verificable y conflicto. Sólo un rechazo comprobado permite afirmar que la propuesta no se incorporó. No presume reversión o ausencia de efectos ante fallo o respuesta perdida.

### 22. Revalidar acceso al resultado conservado

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Revalidar acceso al resultado conservado |

**Documentation exacta:**

> Revalida autorización vigente sobre el movimiento conservado antes de comunicar sus datos. Una limitación de acceso posterior no borra ni convierte en fallido el registro comprobado.

### 23. ¿Puede comunicarse el resultado conservado?

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Decision Node |
| Partición | Sistema |
| Name | ¿Puede comunicarse el resultado conservado? |

**Documentation exacta:**

> Permite comunicar el alcance efectivamente conservado sólo dentro de acceso vigente suficiente; de lo contrario informa el límite permitido sin negar la existencia del resultado.

### 24. Comunicar movimiento registrado

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Comunicar movimiento registrado |

**Documentation exacta:**

> Comunica referencia, importes y alcance realmente conservados y autorizados. El registro no demuestra pago material, obligación satisfecha, rentabilidad o cobertura completa de costes.

### 25. Reunir límites de acceso

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Name | Reunir límites de acceso |

**Documentation exacta:**

> Reúne límites de comunicación del existente o del resultado conservado, manteniendo las garantías de cada origen y sin sincronizar recorridos.

### 26. Comunicar límite de acceso al resultado

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Comunicar límite de acceso al resultado |

**Documentation exacta:**

> Comunica el límite permitido de acceso al resultado existente o conservado, sin revelar contenido protegido, repetir una escritura o afirmar ausencia de registro.

### 27. Comunicar propuesta no registrada

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Comunicar propuesta no registrada |

**Documentation exacta:**

> Comunica que la propuesta no confirmada no se ha incorporado. No modifica, elimina o anula ningún movimiento anterior.

### 28. Reunir impedimentos comprobados

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Name | Reunir impedimentos comprobados |

**Documentation exacta:**

> Reúne impedimentos anteriores a conservación y rechazo de escritura comprobado sin incorporación. No admite aquí un resultado parcial o no verificable como si no hubiera efectos.

### 29. Comunicar registro impedido

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Comunicar registro impedido |

**Documentation exacta:**

> Comunica el motivo permitido del impedimento o rechazo comprobado y que la propuesta no se incorporó, sin revelar antecedentes protegidos o crear hechos sustitutos.

### 30. Delimitar objetivo económico responsable

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Delimitar objetivo económico responsable |

**Documentation exacta:**

> Identifica si el hecho requiere registrar Pago, obligación fundada, ajuste, devolución o compensación según el objetivo real. No ejecuta ese caso automáticamente, fabrica una obligación o registra de nuevo una consecuencia ya representada.

### 31. Comunicar recorrido económico aplicable

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Comunicar recorrido económico aplicable |

**Documentation exacta:**

> Explica el recorrido pertinente dentro de permisos y contexto. Este intento no incorpora un movimiento sustituto ni crea una relación include o extend por compartir información.

### 32. Reunir conflictos del registro

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Name | Reunir conflictos del registro |

**Documentation exacta:**

> Reúne conflictos comprobados de identidad, propuesta o conservación que impiden afirmar un registro nuevo coherente. No declara ausencia de efectos cuando no está acreditada.

### 33. Comunicar conflicto sin sobrescritura

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Comunicar conflicto sin sobrescritura |

**Documentation exacta:**

> Comunica el conflicto y alcance conocido permitido, manteniendo identidades y antecedentes. No sobrescribe, fusiona, reintenta o revierte automáticamente; si hay efectos inciertos, declara ese límite.

### 34. Delimitar conservación y límites conocidos

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Delimitar conservación y límites conocidos |

**Documentation exacta:**

> Determina las partes conocidas, faltas o indeterminaciones del conjunto exigible. Conserva el fundamento disponible según sus reglas; no afirma éxito íntegro, inexistencia del movimiento o reversión ante incertidumbre, ni repite una escritura sin reconocer su resultado.

### 35. Comunicar resultado limitado o no verificable

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Action |
| Partición | Sistema |
| Name | Comunicar resultado limitado o no verificable |

**Documentation exacta:**

> Comunica sólo lo comprobado y autorizado sobre conservación parcial, fallida o no verificable, indicando sus límites. No presenta una respuesta perdida como rechazo o ausencia segura de efectos.

### 36. Reunir finalización del registro

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Merge Node |
| Partición | Sistema |
| Name | Reunir finalización del registro |

**Documentation exacta:**

> Reúne desenlaces alternativos ya comunicados; no sincroniza recorridos, convierte límites en éxito ni modifica hechos conservados.

### 37. Fin

| Propiedad | Valor |
| --- | --- |
| Tipo UML | Activity Final Node |
| Partición | Sistema |
| Name | Fin |

**Documentation exacta:**

> Termina la solicitud con su resultado propio y garantías conocidas, sin generar gasto, Pago u obligación adicionales.

## 4. Flujos canónicos

Control Flows sin Name visible. Guard se introduce sin corchetes literales; «vacía» indica propiedad sin contenido. Numeración sólo documental. Documentation de Control Flow vacía: los extremos y la guarda expresan su significado sin descripción adicional.

| N.º | Origen | Destino | Guard |
| --- | --- | --- | --- |
| 01 | 01 — Inicio | 02 — Solicitar registro de movimiento | vacía |
| 02 | 02 — Solicitar registro de movimiento | 03 — Determinar contexto, habilitación y autorización | vacía |
| 03 | 03 — Determinar contexto, habilitación y autorización | 04 — ¿Puede iniciarse el registro solicitado? | vacía |
| 04 | 05 — Precisar movimiento y causantes | 06 — Recuperar antecedentes y determinar correspondencia | vacía |
| 05 | 06 — Recuperar antecedentes y determinar correspondencia | 07 — ¿Qué correspondencia tiene el hecho? | vacía |
| 06 | 09 — Recuperar movimiento existente | 10 — Revalidar acceso al movimiento existente | vacía |
| 07 | 10 — Revalidar acceso al movimiento existente | 11 — ¿Puede comunicarse el movimiento existente? | vacía |
| 08 | 13 — Comprobar datos, principalidad y atribución | 14 — ¿Es admisible la propuesta nueva? | vacía |
| 09 | 15 — Presentar movimiento y alcance propuestos | 16 — Confirmar o descartar la propuesta | vacía |
| 10 | 16 — Confirmar o descartar la propuesta | 17 — ¿Confirma el Gestor la propuesta? | vacía |
| 11 | 18 — Revalidar condiciones antes de conservar | 19 — ¿Qué resultado tiene la revalidación? | vacía |
| 12 | 20 — Conservar movimiento y comprobar resultado | 21 — ¿Qué conservación puede comprobarse? | vacía |
| 13 | 22 — Revalidar acceso al resultado conservado | 23 — ¿Puede comunicarse el resultado conservado? | vacía |
| 14 | 28 — Reunir impedimentos comprobados | 29 — Comunicar registro impedido | vacía |
| 15 | 30 — Delimitar objetivo económico responsable | 31 — Comunicar recorrido económico aplicable | vacía |
| 16 | 32 — Reunir conflictos del registro | 33 — Comunicar conflicto sin sobrescritura | vacía |
| 17 | 34 — Delimitar conservación y límites conocidos | 35 — Comunicar resultado limitado o no verificable | vacía |
| 18 | 36 — Reunir finalización del registro | 37 — Fin | vacía |
| 19 | 04 — ¿Puede iniciarse el registro solicitado? | 05 — Precisar movimiento y causantes | sí |
| 20 | 04 — ¿Puede iniciarse el registro solicitado? | 28 — Reunir impedimentos comprobados | no |
| 21 | 07 — ¿Qué correspondencia tiene el hecho? | 13 — Comprobar datos, principalidad y atribución | interno nuevo |
| 22 | 07 — ¿Qué correspondencia tiene el hecho? | 08 — Reunir movimiento existente | existente comprobado |
| 23 | 07 — ¿Qué correspondencia tiene el hecho? | 30 — Delimitar objetivo económico responsable | otro objetivo |
| 24 | 07 — ¿Qué correspondencia tiene el hecho? | 28 — Reunir impedimentos comprobados | no admisible |
| 25 | 07 — ¿Qué correspondencia tiene el hecho? | 32 — Reunir conflictos del registro | conflicto |
| 26 | 11 — ¿Puede comunicarse el movimiento existente? | 12 — Comunicar movimiento existente | sí |
| 27 | 11 — ¿Puede comunicarse el movimiento existente? | 25 — Reunir límites de acceso | no |
| 28 | 14 — ¿Es admisible la propuesta nueva? | 15 — Presentar movimiento y alcance propuestos | sí |
| 29 | 14 — ¿Es admisible la propuesta nueva? | 28 — Reunir impedimentos comprobados | no |
| 30 | 17 — ¿Confirma el Gestor la propuesta? | 18 — Revalidar condiciones antes de conservar | sí |
| 31 | 17 — ¿Confirma el Gestor la propuesta? | 27 — Comunicar propuesta no registrada | no |
| 32 | 19 — ¿Qué resultado tiene la revalidación? | 20 — Conservar movimiento y comprobar resultado | condiciones válidas |
| 33 | 19 — ¿Qué resultado tiene la revalidación? | 08 — Reunir movimiento existente | existente comprobado |
| 34 | 19 — ¿Qué resultado tiene la revalidación? | 28 — Reunir impedimentos comprobados | impedimento |
| 35 | 19 — ¿Qué resultado tiene la revalidación? | 32 — Reunir conflictos del registro | conflicto |
| 36 | 21 — ¿Qué conservación puede comprobarse? | 22 — Revalidar acceso al resultado conservado | íntegra comprobada |
| 37 | 21 — ¿Qué conservación puede comprobarse? | 28 — Reunir impedimentos comprobados | rechazo comprobado |
| 38 | 21 — ¿Qué conservación puede comprobarse? | 34 — Delimitar conservación y límites conocidos | no íntegra o no verificable |
| 39 | 21 — ¿Qué conservación puede comprobarse? | 32 — Reunir conflictos del registro | conflicto |
| 40 | 23 — ¿Puede comunicarse el resultado conservado? | 24 — Comunicar movimiento registrado | sí |
| 41 | 23 — ¿Puede comunicarse el resultado conservado? | 25 — Reunir límites de acceso | no |
| 42 | 12 — Comunicar movimiento existente | 36 — Reunir finalización del registro | vacía |
| 43 | 24 — Comunicar movimiento registrado | 36 — Reunir finalización del registro | vacía |
| 44 | 26 — Comunicar límite de acceso al resultado | 36 — Reunir finalización del registro | vacía |
| 45 | 27 — Comunicar propuesta no registrada | 36 — Reunir finalización del registro | vacía |
| 46 | 29 — Comunicar registro impedido | 36 — Reunir finalización del registro | vacía |
| 47 | 31 — Comunicar recorrido económico aplicable | 36 — Reunir finalización del registro | vacía |
| 48 | 33 — Comunicar conflicto sin sobrescritura | 36 — Reunir finalización del registro | vacía |
| 49 | 35 — Comunicar resultado limitado o no verificable | 36 — Reunir finalización del registro | vacía |
| 50 | 08 — Reunir movimiento existente | 09 — Recuperar movimiento existente | vacía |
| 51 | 25 — Reunir límites de acceso | 26 — Comunicar límite de acceso al resultado | vacía |

## 5. Resultados y trazabilidad

| Fuente CU-102 | Desarrollo de actividad |
| --- | --- |
| §7 pasos 1–4; A1/A5 | Contexto, propuesta y correspondencia; existente protegido y objetivo especializado separados |
| §7 pasos 5–8; E2–E4/A4 | Datos, principalidad/atribución, presentación y confirmación |
| §7 pasos 9–12; E5/E6 | Revalidación; conservación íntegra, rechazo comprobado, conflicto o límite |
| §§10/14/15 | Cada resultado mantiene sus garantías; comunicación protegida e histórico funcional según reglas |

Conservar fundamento funcional exigible no depende de crear Auditoria; ésta sólo se usa conforme a política y habilitación. Comunicación no implica Notificacion o envío a terceros. La ausencia de gasto no demuestra cero o cobertura completa; atribuir varios contextos no duplica importes. Ajustes siguen su procedimiento responsable.

## 6. Comprobación documental y estado

Preparación documental: **37 nodos, dos particiones, 51 Control Flows y 23 guardas**, con origen/destino, responsabilidades y Documentation. Comprobados accesibilidad desde Inicio, llegada a Fin, decisiones con guardas distintas y conexiones construibles al existir ambos extremos. No concurrencia: las convergencias son Merge.

**Contraste material cerrado — 2026-11-15.** fav(6).xmi confirma Guard **íntegra comprobada** desde **¿Qué conservación puede comprobarse?** hasta **Revalidar acceso al resultado conservado**. Coinciden los 37 nodos, sus tipos y particiones, las 51 conexiones en extremos semánticos/gráficos y las 23 guardas. Los 40 bloques de Documentation son conformes: diagrama, dos particiones y 37 nodos; comentarios de nodos/particiones en texto y HTML. Control Flows sin Name y sin Documentation adicional, según fuente.

El contraste entre fav(5).xmi y fav(6).xmi acredita una única guarda corregida, con identidades, geometría, tipos y extremos conservados. DA-101 — Registrar un movimiento económico interno(1).jpg inspeccionada: guarda corregida visible, figuras completas, finales y convergencias legibles. No corrección adicional o reconstrucción requerida. Los originales sólo se han leído.

XMI SHA-256: `b545043e456244fcc81db5d1e2123c8d1b7acea2b99f683dd642eb3079cfa2c6`. Imagen SHA-256: `5acc5e7a2e5c55840e0aa8fc07def1c481beed637a8dc1793713eb0f6d1a6b9d`.

**1.0 Consolidado — 2026-11-15.** Primera consolidación tras fase 0.3 En revisión guardada y revisión formal/global de §7. Construcción y contraste material cerrados; sin correcciones adicionales de Visual Paradigm. La futura vista temática CU mantiene su fase independiente.

## 7. Revisión formal y global y primera consolidación

Criterios de DA-000 §19 revisados individualmente; fuente CU-102 y guía DA coordinadas. La revisión global del conjunto se registra una sola vez en [CU-102 §21](../../../05-casos-uso/CU-10-economia/CU-102-Registrar-un-movimiento-economico-interno.md#21-revisión-formal-y-global-y-primera-consolidación). Fase En revisión guardada en Inventario §26.667 antes de esta primera consolidación.

| Nº | Criterio | Resultado | Evidencia |
| ---: | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama | Conforme en el alcance | DA §1/CU §18: acceso, duplicidad, confirmación y desenlaces justifican diagrama. |
| 2 | dispone de una fuente principal identificada | Conforme en el alcance | DA §1: CU-102 es fuente principal explícita. |
| 3 | las fuentes directas y contextuales relevantes están identificadas | Conforme en el alcance | Cabecera/§§1/5: CU, configuración, economía y marcos identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables | Conforme en el alcance | Base vigente; no recorrido histórico importado automáticamente. |
| 5 | su nivel de representación está declarado | Conforme en el alcance | DA §2: representación funcional declarada. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes | Conforme en el alcance | Flujo funcional sin comprometer arquitectura de conservación. |
| 7 | las actividades tienen un significado claro | Conforme en el alcance | DA §3: acciones con Name y significado específicos. |
| 8 | la granularidad resulta coherente | Conforme en el alcance | Un registro manual con decisiones pertinentes, no acción por campo o entidad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado | Conforme en el alcance | 37 nodos y dos particiones documentados; 40 bloques contando diagrama, conformes con XMI. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación | Conforme en el alcance | Guía §2: Documentation exacta junto al paso de creación de cada nodo. |
| 11 | las decisiones representan condiciones reales del comportamiento | Conforme en el alcance | Ocho decisiones: inicio, correspondencia, propuesta, confirmación, revalidación, conservación y dos accesos. |
| 12 | las decisiones están justificadas por fuentes responsables | Conforme en el alcance | DA §5 remite a CU §§7–10, alternativas y excepciones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles | Conforme en el alcance | 23 guardas semánticas excluyentes; existente inequívoco separado de conflicto. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional | Conforme en el alcance | Names funcionales; números sólo documentales. Identificadores técnicos no se copian al dibujo. |
| 15 | las alternativas relevantes están representadas | Conforme en el alcance | Existente, otro objetivo, impedimento, no confirmación, conflicto y límites representados. |
| 16 | los `Merge Node` representan convergencia de alternativas | Conforme en el alcance | Cinco Merge reúnen existente, límites de acceso, impedimentos, conflictos y finalización. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real | No aplica | No concurrencia funcional; no Fork/Join presentes. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones | Conforme en el alcance | Marcadores Merge y Decision confirmados en XMI; no Join implícito por varias entradas a Action. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación | Conforme en el alcance | No concurrencia, bloqueo o transacción inferidos por disposición gráfica. |
| 20 | las particiones aportan claridad sobre responsabilidades | Conforme en el alcance | Gestor solicita, precisa y confirma; Sistema comprueba, conserva y comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes | Conforme en el alcance | Sistema expresa responsabilidad funcional, no clase o Actor externo. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto | Conforme en el alcance | Gestor mantiene papel canónico; la partición no crea otro Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación | Conforme en el alcance | No clases, servicios, componentes o actores nuevos para completar el flujo. |
| 24 | las excepciones significativas están correctamente representadas | Conforme en el alcance | Impedimento, conflicto y conservación limitada tienen desenlaces separados. |
| 25 | las cancelaciones se diferencian de los fallos | Conforme en el alcance | No confirmación antes de escritura se diferencia de rechazo comprobado y efectos inciertos. |
| 26 | las interrupciones se diferencian de la finalización ordinaria | No aplica | No región interruptible o interrupción funcional adicional justificada; finalización ordinaria explícita. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido | Conforme en el alcance | DA §5 y conexiones: todos los desenlaces proceden de decisiones y llegan al final. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio | Conforme en el alcance | Conservar y comprobar resultado preceden a comunicar registro íntegro. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación | Conforme en el alcance | Identidad existente y propuesta nueva diferenciadas; revalidación antes de escritura. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado | Conforme en el alcance | Límite posterior de acceso no niega un registro ya conservado. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama | Conforme en el alcance | No servicio, transacción, protocolo de reintento o rollback ficticio. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente | Conforme en el alcance | DA §§1/5, CU §§11–13 y DC-027 justifican comportamiento y fronteras. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica | Conforme en el alcance | Guía §2: nodos con tipo, nombre, partición y Documentation; flujos con extremos/Guard. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques | Conforme en el alcance | 37 pasos progresivos, conexiones sólo cuando existen extremos; contraste por estructura, texto y vista. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes | Conforme en el alcance | Imagen actualizada inspeccionada: figuras completas, ramas/guardas y convergencias legibles. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente | No aplica | No notas UML nuevas; no se sustituye comportamiento por una nota. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor | Conforme en el alcance | fav(6).xmi: nombres/tipos, pertenencia, extremos, guardas y comentarios contrastados. |
| 38 | la revisión mediante XMI no sustituye la revisión visual | Conforme en el alcance | JPG inspeccionada separadamente; XMI no sustituye su lectura visual. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento | Conforme en el alcance | 37 nodos, dos particiones, 51 flujos, 23 guardas y 40 Documentation conformes. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica | Conforme en el alcance | DA §6 identifica evidencias y SHA-256; originales sólo leídos. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual | Conforme en el alcance | Permite seguir sin escritura la no confirmación y el existente; incertidumbre separada del rechazo. |
| 42 | su identificador y nombre permiten localizarlo de forma estable | Conforme en el alcance | DA-101 y nombre estable en 05-gestion-economica. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado | Conforme en el alcance | Índice DA actualizado a existencia y estado final de esta revisión. |

**Resultado:** 1.0 Consolidado dentro del nivel funcional. Conservación técnica, referencias e integridad deben realizarse y probarse antes de ejecución; no nuevos servicios, clases o DS por rutina.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
