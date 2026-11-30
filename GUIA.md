# Guía de los 10 ejercicios de POO en PHP

Esta guía explica qué hace cada archivo, cómo se obtiene su salida y qué concepto o principio de programación orientada a objetos (POO) se puede explicar con él.

## Cómo leer los ejercicios

- Una **clase** define los datos y las operaciones que pueden tener sus objetos. Un **objeto** es una instancia concreta de esa clase, creada con `new`.
- Un **atributo** o **propiedad** guarda un dato del objeto. Un **método** es una función definida dentro de la clase. Se llama desde fuera con `->`, por ejemplo, `$persona->mostrar()`.
- Dentro de un método, **`$this`** se refiere al objeto que recibió la llamada. En `$this->edad`, el método consulta la edad de ese objeto en particular.
- La **abstracción** consiste en representar lo esencial para un propósito y exponer operaciones con un significado claro. El **encapsulamiento** reúne datos y operaciones en una unidad y permite controlar el acceso a los datos. En estos ejemplos hay agrupación, pero las propiedades se declaran `public`, así que se pueden consultar y modificar directamente desde fuera de la clase.
- `echo` imprime un resultado. Los métodos de estos archivos muestran sus resultados en pantalla mediante `echo`. Los archivos son ejercicios independientes y cada uno crea su propio objeto.

## `1.php` · Mostrar un saludo

**Funcionamiento**

1. Se declara la clase `Saludo` con un método público llamado `mostrar()`.
2. `new Saludo()` crea una instancia y la guarda en `$objeto`. En ese momento todavía no se imprime el saludo.
3. `$objeto->mostrar()` ejecuta el método. Su instrucción `echo` imprime el texto fijo.

**Salida** · `Hola mundo`

**POO aplicada · Clase, objeto y método.** `Saludo` define el comportamiento y `$objeto` es la instancia que lo ejecuta. La llamada a `mostrar()` abstrae la impresión del saludo detrás de una operación con nombre propio. La clase funciona sin propiedades porque el mensaje siempre es el mismo.

## `2.php` · Mostrar el nombre y la edad de una persona

**Funcionamiento**

1. La clase `Persona` define dos propiedades públicas, `$nombre` con el valor inicial `"Carlos"` y `$edad` con el valor inicial `20`.
2. `new Persona()` crea el objeto y lo guarda en `$persona`. La llamada `$persona->mostrar()` ejecuta el método sobre esa instancia.
3. `mostrar()` lee el nombre y la edad mediante `$this->nombre` y `$this->edad`. El operador `.` concatena esos valores con los fragmentos de texto y `echo` imprime la frase.

**Salida** · `Carlos tiene 20 años`

**POO aplicada · Encapsulamiento básico.** `Persona` reúne los datos de una persona y la operación que los presenta. El método consulta el estado de la instancia desde la que se invoca. Si se cambia `$persona->edad` antes de llamar al método, la frase refleja el valor nuevo porque la propiedad es pública y se lee en cada llamada.

## `3.php` · Calcular el área de un rectángulo

**Funcionamiento**

1. La clase `Rectangulo` define las propiedades públicas `$base` y `$altura` con valores iniciales `10` y `5`. `new Rectangulo()` crea la instancia `$rectangulo`.
2. `$rectangulo->calcular()` llama al método, que toma las dos medidas del objeto con `$this->base` y `$this->altura`.
3. El método aplica la fórmula `base × altura` e imprime el producto con `echo`. Las medidas conservan sus valores tras el cálculo.

**Salida** · `50`

**POO aplicada · Abstracción.** La clase representa el rectángulo con los datos necesarios para calcular su área. El método `calcular()` permite pedir el resultado mediante una llamada y contiene la fórmula que realiza la operación. Como lee las propiedades en cada llamada, el cálculo depende de las medidas actuales del objeto.

## `4.php` · Verificar la mayoría de edad

**Funcionamiento**

1. La clase `Usuario` define la propiedad pública `$edad` con el valor inicial `20`. `new Usuario()` crea la instancia `$usuario`.
2. `$usuario->verificar()` evalúa la condición `$this->edad >= 18`. El operador `>=` incluye el valor límite de `18`.
3. Si se cumple la condición, el método imprime `Mayor de edad`. Si la edad es menor que `18`, la rama `else` imprime `Menor de edad`.

**Salida con el valor inicial** · `Mayor de edad`

**POO aplicada · Abstracción de una regla.** `verificar()` representa la acción de clasificar al usuario según su edad. La comparación está dentro del método y se aplica al dato de la instancia. El `if/else` es la estructura de control que implementa esa decisión.

## `5.php` · Convertir Celsius a Fahrenheit

**Funcionamiento**

1. La clase `Temperatura` define la propiedad pública `$celsius` con el valor inicial `30`. `new Temperatura()` crea la instancia `$temperatura`.
2. `$temperatura->convertir()` lee `$this->celsius` y aplica la fórmula `F = (C × 9 / 5) + 32`.
3. Con el valor inicial, `30 × 9 / 5` da `54` y `54 + 32` da `86`. `echo` imprime el número. La propiedad `$celsius` sigue valiendo `30` porque el método solo la consulta.

**Salida** · `86`, que corresponde a 86 °F. El programa imprime solo el número.

**POO aplicada · Abstracción de una conversión.** `convertir()` ofrece una operación sobre el dato que guarda el objeto. La llamada expresa qué se quiere hacer y la fórmula queda definida en el método, donde puede reutilizarse con otro valor de la propiedad.

## `6.php` · Encender una lámpara

**Funcionamiento**

1. `new Lampara()` crea el objeto `$lampara` con la propiedad pública `$estado` inicializada en `"Apagada"`.
2. `$lampara->encender()` ejecuta la asignación `$this->estado = "Encendida"`. Esa asignación modifica la propiedad de la instancia.
3. `echo $this->estado` imprime el valor actualizado. Si se consulta la propiedad después de la llamada, su valor sigue siendo `"Encendida"`.

**Salida** · `Encendida`

**POO aplicada · Estado y encapsulamiento básico.** El estado es el conjunto de valores que guarda un objeto en un momento dado. En este caso lo representa `$estado`. La clase agrupa ese dato con `encender()`, que expresa una acción y realiza el cambio. Como la propiedad es pública, el acceso externo sigue permitido.

## `7.php` · Mostrar la tabla de multiplicar

**Funcionamiento**

1. La clase `Tabla` define la propiedad pública `$numero` con el valor inicial `5`. `new Tabla()` crea el objeto `$tabla`.
2. `$tabla->mostrar()` inicia un `for` con `$i = 1`. El ciclo sigue mientras `$i <= 10` e incrementa `$i` con `$i++` después de cada vuelta.
3. En cada vuelta imprime el producto `$this->numero * $i` y después la etiqueta `<br>`. `$i` es una variable local del método, mientras que `$numero` pertenece al objeto.

**Salida visible en el navegador** · `5`, `10`, `15`, `20`, `25`, `30`, `35`, `40`, `45` y `50`, cada uno en su propia línea. El código imprime los productos sin escribir expresiones como `5 × 1 = 5`.

**POO aplicada · Abstracción de una operación repetitiva.** `mostrar()` reúne en una sola operación los pasos para mostrar la tabla del número guardado en el objeto. El `for` implementa la repetición. El método conserva el valor de `$numero` durante todo el recorrido.

## `8.php` · Determinar si un número es par o impar

**Funcionamiento**

1. La clase `Numero` define la propiedad pública `$valor` con el valor inicial `8`. `new Numero()` crea el objeto `$numero`.
2. `$numero->verificar()` aplica `% 2` a `$this->valor`. `%` es el operador módulo y obtiene el resto de la división entera.
3. Si el resto es igual a `0`, el método imprime `Par`. Si el resto es distinto de `0`, imprime `Impar`. Con `8`, el resto es `0`.

**Salida** · `Par`

**POO aplicada · Abstracción de una regla matemática.** `Numero` asocia el valor del objeto con el comportamiento de verificar su paridad. Quien llama a `verificar()` solicita la clasificación y el método aplica la regla del resto internamente. El operador `%` y el condicional implementan la regla.

## `9.php` · Mostrar una lista de frutas

**Funcionamiento**

1. La clase `Frutas` define la propiedad pública `$lista` con el arreglo `["Manzana", "Pera", "Mango"]`. `new Frutas()` crea la instancia `$frutas`.
2. `$frutas->mostrar()` ejecuta `foreach ($this->lista as $fruta)`. En cada vuelta, `$fruta` recibe el valor del elemento que se está recorriendo, en el orden del arreglo.
3. `echo $fruta . "<br>"` imprime el valor seguido de la etiqueta de salto de línea. El método recorre el arreglo sin modificarlo.

**Salida visible en el navegador** · `Manzana`, `Pera` y `Mango`, cada fruta en su propia línea.

**POO aplicada · Encapsulamiento básico de una colección.** La clase reúne el arreglo y el método que lo recorre y lo presenta. `mostrar()` utiliza la lista que guarda la instancia. `foreach` es la estructura de control que visita los elementos del arreglo.

## `10.php` · Incrementar un contador

**Funcionamiento**

1. `new Contador()` crea una sola instancia, `$contador`, con la propiedad pública `$valor` inicializada en `0`.
2. En cada llamada a `$contador->aumentar()`, la instrucción `$this->valor++` suma `1` a la propiedad. La instrucción siguiente lee el valor actualizado y lo imprime seguido de `<br>`.
3. Las tres llamadas se hacen sobre la misma instancia. La primera cambia `0` a `1`, la segunda cambia `1` a `2` y la tercera cambia `2` a `3`. Si se creara otra instancia, su propiedad empezaría en `0`.

**Salida visible en el navegador** · `1`, `2` y `3`, cada valor en su propia línea.

**POO aplicada · Estado de instancia y encapsulamiento básico.** El valor acumulado forma parte del estado del objeto y sigue disponible entre llamadas. La clase agrupa ese dato con `aumentar()`, la operación que lo cambia. Cada instancia tiene su propio valor y la propiedad es de acceso público.

## Ideas para la exposición

- Empieza por la clase y el objeto que se crea. Luego identifica qué lee el método mediante `$this`, qué operación realiza y qué imprime.
- Compara `3.php`, que consulta las propiedades para calcular un resultado, con `6.php` y `10.php`, que modifican una propiedad. El contador es el ejemplo más directo de cómo se conserva el estado entre llamadas al mismo objeto.
- En `7.php`, `9.php` y `10.php`, `<br>` es una etiqueta HTML que el navegador interpreta como salto de línea. Al ejecutar los archivos en una terminal, verás la etiqueta como texto.
- En el conjunto aparecen clases, objetos, propiedades, métodos, abstracción y agrupación de datos con su comportamiento. Cada archivo introduce una clase independiente, por lo que estos ejemplos quedan centrados en las instancias individuales. La herencia entre clases y el polimorfismo quedan fuera del código de estos diez ejercicios.
