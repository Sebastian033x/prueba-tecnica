# Prueba tecnica.

La prueba incluye:

* Consultas SQL.
* Conexion entre PHP y MySQL.
* Respuestas a las preguntas sobre bases de datos y .NET.
* Base de datos exportada para facilitar la ejecucion del proyecto.

---

# Tecnologias utilizadas

* PHP
* MySQL
* XAMPP
* phpMyAdmin

---

# Estructura del proyecto

```text
bd_prueba/
│
├── conexion.php
├── preguntas.md
├── README.md
│
├── consultas/
│   ├── punto1.php
│   ├── punto2.php
│   ├── punto3.php
│   ├── punto4.php
│   └── punto5.php
│
└── bd_prueba.sql
```

---

# Descripcion de los puntos practicos

### Punto #1

Se hace la consulta de:

- OrderID
- UnitPrice
- ProductName

Utilizando 'INNER JOIN'.

---

### Punto #2

Se hace la consulta de ordenes que no contienen registros en 'OrderDetails'.

Utilizando 'LEFT JOIN' y 'IS NULL'.

---

### Punto #3

Se inserta un nuevo producto en la tabla de 'Products'.

Utilizando 'INSERT INTO'.

---

### Punto #4

Se actualiza un producto que ya existe en la tabla 'Products'.

Utilizando 'UPDATE'.

---

### Punto #5

Consulta la cantidad de ordenes agrupadas por ciudad.

Utilizando:

* 'GROUP BY'
* 'COUNT'
* 'HAVING'

---

# Para ejecutar:

### 1. Inicias XAMPP

Se debe activar:

* Apache
* MySQL

---

### 2. Importas la base de datos

1. Abre phpMyAdmin.
2. Creas la base de datos llamada: 'bd_prueba'
3. Importas el archivo: 'bd_prueba.sql'

---

### 3. Ejecuta las consultas

Abres en el navegador: http://localhost/bd_prueba/consultas/punto1.php

Y cambias el archivo segun el punto que desees ejecutar.

---

# Resto de preguntas de la prueba

Las preguntas de respuesta libre y de seleccion multiple estan en el archivo: 'preguntas.md'