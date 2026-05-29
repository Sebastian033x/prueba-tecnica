Punto #6 - Para que sirve y como funciona la clausula LIKE?

La clausula LIKE se utiliza para buscar patrones dentro de un texto.

Se usa junto con:

* "%" = representa cualquier cantidad de caracteres.
* "_" = representa un solo caracter.

Ejemplo:

``` sql
SELECT * 
FROM Products
WHERE ProductName LIKE 'A%';
```
Esta consulta busca todos los productos cuyo nombre empieza por la letra "A".

---

Punto #7 - El operador OR despliega registros si todas las condiciones son verdaderas?

-Falso.

El operador "OR" devuelve registros cuando al menos una de las condiciones es verdadera.

Ejemplo:

```sql
SELECT *
FROM Clientes
WHERE Ciudad = 'Bogota'
OR Pias = 'Colombia';
```

---

Punto #8 - El operador AND despliega registros si cualquiera de las condiciones es verdadera?

- FALSO

El operador "AND" solamente devuelve registros cuando todas las condiciones son verdaderas.

Ejemplo:

```sql
SELECT *
FROM Clientes
WHERE Ciudad = 'Bogotá'
AND Pais = 'Colombia';
```

---

#Preguntas .NET

---

Punto #1 - Cuales son lenguajes del lado servidor en ASP.NET?

- C# y VB.NET

---

Punto #2 - Que tipos de variables existen en .NET?

- `int` = numeros enteros.
- `float` y `double` = numeros decimales.
- `decimal` = numeros decimales de alta precision.
- `string` = cadenas de texto.
- `bool` = valores verdadero o falso.
- `char` = caracteres individuales.
- `object` = objetos generales.

---

Punto #3 - Cual es el primer evento que se dispara en una pagina ASPX?

- "Page_Init()"

El evento "Page_Init()" ocurre antes de "Page_Load()" y se utiliza para inicializar controles y configuraciones de la pagina.

---

Punto #4 - Diferencia entre Array y Objeto

- Array:

Un array es una estructura que almacena múltiples datos del mismo tipo.

Ejemplo:

```csharp
int[] numeros = {1, 2, 3};
```

---

- Objeto:

Un objeto es una instancia de una clase y puede contener atributos y métodos.

### Ejemplo:

```csharp
Persona persona = new Persona();
```

---

Punto #5. Resultado del siguiente pseudocodigo

```c
float venta[] = {10, 5, 12, 1, 20};

prom = (venta[1] + venta[2] + venta[4]) / 3;
```

- Desarrollo del ejercicio:

```text
venta[1] = 5
venta[2] = 12
venta[4] = 20
```

```text
5 + 12 + 20 = 37
```

```text
37 / 3 = 12.3
```

### Respuesta:

**12.3**
