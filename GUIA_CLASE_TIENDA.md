# Guion completo de clase: Tienda

HTML, CSS, JavaScript, Python con Flask, Java y GitHub.

> Documento basado en los guiones compartidos para las seis horas. Se conserva el recorrido desde una carpeta vacia y se utiliza el nombre Tienda. Los retos se mantienen separados del trabajo principal.

## Contenido

- Hora 1: HTML.
- Hora 2: CSS.
- Hora 3: JavaScript.
- Hora 4: catalogo y pedidos con Python.
- Hora 5: cotizacion con Java.
- Hora 6: Git y GitHub.
- Soluciones de los retos.

## Cómo usar este guion
La tienda se construye en vivo y desde una carpeta vacía: usted escribe cada bloque proyectado y el curso lo escribe a la par. Nadie ve el resultado antes de programarlo. Cada bloque tiene la misma forma:
- Escribimos: dónde va el código y el código, corto (5 a 25 líneas).
- Qué explicar: las ideas para decir en voz alta mientras se escribe.
- Pregunta al curso: antes de guardar o ejecutar, que predigan qué va a pasar.
- Comprobación: qué debe verse en el navegador o en la terminal. Si alguien no lo ve, se arregla antes de seguir.
Al final de cada hora hay un Ahora ustedes: un reto corto para hacerlo solos. Las soluciones están al final del guion.

| Hora | Qué construimos | Resultado |
|---|---|---|
| 1 | HTML | Encabezado, catálogo con tres productos y carrito vacío. |
| 2 | CSS | Colores, cuadrícula y vista para celular. |
| 3 | JavaScript | Tarjetas desde datos, carrito, subtotal y buscador. |
| 4 | Python con Flask | Catálogo por API y compras que descuentan stock. |
| 5 | Java | Descuento, IVA y total. |
| 6 | Git y GitHub | Repositorio de cada estudiante. |

Si alguien se atrasa, en el zip hay una carpeta punto de control por hora con el código exacto de este guion al terminar esa hora. Puede copiarla y seguir con el grupo.
El caso de prueba es el mismo de la Clase 1: 3 Camisetas + 2 Zapatos → Subtotal $127.50 · Descuento (10 %) $12.75 · IVA $17.21 · Total $131.96.
Diapositivas para proyectar, una presentación por hora, con una diapositiva por bloque de este guion (el código a la izquierda, la explicación de cada parte a la derecha y la pregunta al curso; la comprobación va en las notas del orador):
- Hora 1 · HTML
- Hora 2 · CSS
- Hora 3 · JavaScript
- Hora 4 · Python con Flask
- Hora 5 · Java
- Hora 6 · Git y GitHub

## Antes de la clase

Instalen esto en las computadoras del laboratorio antes del día de la clase. Si falta algo, la Hora 4 o la 5 se detienen.

| Herramienta | Para qué | Comprobación |
|---|---|---|
| VS Code | Escribir código | Abre sin problemas. |
| Python 3.10 o superior | Hora 4 | `python --version` |
| Flask | Hora 4 | `pip install flask` termina correctamente; requiere Internet. |
| Java JDK 21 o superior | Hora 5 | `java -version` muestra 21 o superior. |
| Git | Hora 6 | `git --version` |
| Cuenta de GitHub | Hora 6 | Una por estudiante, preparada antes de clase. |

Para usted:
- Pruebe todo el recorrido una vez en una computadora del laboratorio, sobre todo java Cotizacion.java y git push. La primera vez, git push abre una ventana del navegador para iniciar sesión en GitHub.
- Tenga abiertos dos archivos de la Clase 1 para comparar: el catálogo y la función de descuento en Python. Se usan en las Horas 3 y 5.
- Proyecte VS Code con letra grande (Ctrl + +) y deje el navegador al lado.
Los estudiantes empiezan con una carpeta vacía llamada Tienda. Al final de la clase tendrá esta forma:
```text
Tienda/
├── frontend/
│   ├── index.html
│   ├── css/estilos.css
│   └── js/app.js
├── catalogo-python/
│   └── app.py
├── cotizacion-java/
│   └── Cotizacion.java
├── .gitignore
└── README.md
```

## Hora 1 · HTML: la estructura de la tienda

Objetivo: una página con encabezado, catálogo, buscador y carrito, todavía sin diseño ni programación. Antes de empezar, cada estudiante crea en VS Code la carpeta Tienda y dentro la carpeta frontend.

### 1.1 · La primera página

**Escribimos.** Crea el archivo frontend/index.html y escribe:

```html
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tienda</title>
</head>
<body>
  <h1>Hola, Tienda</h1>
</body>
</html>
```

**Qué explicar**

- `<head>` es información para el navegador (idioma, acentos, título de la pestaña); `<body>` es lo que se ve.
- Las etiquetas se abren `<h1>` y se cierran `</h1>`. La sangría no es obligatoria, pero ayuda a leer.
- En VS Code, escribir ! y presionar Tab genera el esqueleto: muéstrenlo después de escribirlo una vez a mano.

**Pregunta al curso:** ¿Qué texto creen que saldrá en la pestaña del navegador y cuál en la página?

**Comprobación:** Doble clic en index.html: la página dice «Hola, Tienda» y la pestaña dice «Tienda».

### 1.2 · El encabezado con su menú

**Escribimos.** Reemplaza la línea `<h1>`Hola, Tienda`</h1>` por:

```html
  <header class="encabezado">
    <h1>🛍️ Tienda</h1>
    <nav>
      <a href="#catalogo">Catálogo</a>
      <a href="#carrito">Carrito (<span id="contador">0</span>)</a>
    </nav>
  </header>
```

**Qué explicar**

- HTML semántico: header y nav dicen qué es cada parte. Lo usan los buscadores y los lectores de pantalla.
- class es para el diseño (Hora 2); id es un nombre único que usará JavaScript (Hora 3). El `<span id="contador">` será el número del carrito.
- href="#catalogo" salta a la parte de la página que tenga id="catalogo".

**Pregunta al curso:** Si hago clic en «Catálogo», ¿a dónde va? (Todavía a ningún lado: esa parte aún no existe.)

**Comprobación:** Se ve el título con el emoji y dos enlaces debajo.

### 1.3 · El catálogo con la primera tarjeta

**Escribimos.** Debajo de `</header>`, antes de `</body>`, escribe:

```html
  <main class="contenido">
    <section id="catalogo">
      <h2>Catálogo</h2>
      <div id="lista-productos" class="grilla">
        <article class="tarjeta">
          <div class="emoji">👕</div>
          <h3>Camiseta</h3>
          <p class="precio">$12.50</p>
          <p class="stock">Disponibles: 20</p>
          <button class="boton">Agregar</button>
        </article>
      </div>
    </section>
  </main>
```

**Qué explicar**

- main es el contenido principal; section es una parte con su propio título.
- Cada producto es un article: una pieza que tendría sentido sola.
- Los datos son los mismos del catálogo de la Clase 1 (código, nombre, precio, stock).

**Pregunta al curso:** Ahora sí, ¿qué pasa al hacer clic en «Catálogo» del menú?

**Comprobación:** Aparece la Camiseta con su precio y el botón «Agregar» (que todavía no hace nada).

### 1.4 · Dos tarjetas más

**Escribimos.** Debajo del primer `</article>`, dentro del mismo `<div>`, escribe:

```html
        <article class="tarjeta">
          <div class="emoji">🧢</div>
          <h3>Gorra</h3>
          <p class="precio">$8.00</p>
          <p class="stock">Disponibles: 15</p>
          <button class="boton">Agregar</button>
        </article>
        <article class="tarjeta">
          <div class="emoji">👟</div>
          <h3>Zapatos</h3>
          <p class="precio">$45.00</p>
          <p class="stock">Disponibles: 5</p>
          <button class="boton">Agregar</button>
        </article>
```

**Qué explicar**

- Copien la primera tarjeta y cambien solo los datos: todas tienen la misma estructura.
- Dejen sembrada la pregunta: si la tienda tuviera 500 productos, ¿los escribiríamos a mano? Esa es la razón de la Hora 3.

**Pregunta al curso:** ¿Cuántas líneas tendríamos que escribir para 100 productos?

**Comprobación:** Se ven tres productos, uno debajo del otro.

### 1.5 · El buscador

**Escribimos.** Debajo de `<h2>`Catálogo`</h2>` escribe:

```html
      <label for="buscar">Buscar producto</label>
      <input id="buscar" type="search" placeholder="Ej.: camiseta">
```

**Qué explicar**

- label for="buscar" se une con el input que tiene id="buscar": al hacer clic en el texto, el cursor entra en la caja.
- input no tiene etiqueta de cierre.
- placeholder es el texto gris de ejemplo.

**Pregunta al curso:** Si escribo «gorra» en la caja, ¿se filtran los productos? (No: eso lo hará JavaScript.)

**Comprobación:** Hay una caja de texto debajo de «Catálogo».

### 1.6 · El carrito

**Escribimos.** Antes de `</main>` escribe:

```html
    <aside id="carrito" class="carrito">
      <h2>Tu carrito</h2>
      <ul id="lista-carrito">
        <li>El carrito está vacío</li>
      </ul>
      <div id="resumen"></div>
      <button id="btn-confirmar" class="boton">Confirmar compra</button>
      <p id="mensaje"></p>
    </aside>
```

**Qué explicar**

- aside es contenido al costado del principal.
- ul es una lista y cada li es un elemento: ahí irán los productos del carrito.
- resumen y mensaje están vacíos a propósito: los llenará JavaScript.

**Pregunta al curso:** ¿Dónde creen que aparecerá el carrito: al lado o debajo del catálogo? (Debajo: sin CSS todo va en una columna.)

**Comprobación:** El carrito aparece al final, debajo de los productos.

### 1.7 · El pie de página

**Escribimos.** Antes de `</body>` escribe:

```html
  <footer class="pie">
    <p>Programación Básica &amp; Desarrollo Web con MVC · Clase 2</p>
  </footer>
```

**Qué explicar**

- &amp; es la forma de escribir el símbolo & en HTML.
- Repaso de la estructura completa: header, main (con section y aside) y footer. Dibújenla en la pizarra como cajas.

**Pregunta al curso:** Si borro una etiqueta de cierre, ¿qué hace el navegador? (Pruébenlo: intenta adivinar, y a veces se equivoca.)

**Comprobación:** La página tiene todas sus partes, sin colores ni orden: queda lista para la Hora 2.

### Ahora ustedes (Hora 1)

Agreguen una cuarta tarjeta para la Mochila 🎒 ($30.00, 8 disponibles), copiando la estructura de las otras.

## Hora 2 · CSS: el diseño de la tienda

Objetivo: la misma página con colores, el encabezado en una fila, el catálogo y el carrito en dos columnas, las tarjetas en cuadrícula y una vista para celular. No se toca el contenido, solo el aspecto.

### 2.1 · Conectar la hoja de estilos

**Escribimos.** En index.html, debajo de `<title>`Tienda`</title>`, escribe:

```html
  <link rel="stylesheet" href="css/estilos.css">
```

Crea el archivo frontend/css/estilos.css y escribe:
```css
/* ===== 2.1 Colores y base ===== */
:root {
  --primario: #1f4e79;
  --acento: #f2a900;
  --fondo: #f4f6f9;
  --borde: #dde3ea;
  --suave: #667085;
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: system-ui, Arial, sans-serif;
  background: var(--fondo);
  color: #1d2939;
}
```

**Qué explicar**

- HTML es el contenido; CSS es el aspecto. Viven en archivos separados.
- Una regla CSS es: selector { propiedad: valor; }.
- Las variables (--primario) guardan un color en un solo lugar y se usan con var(--primario).
- box-sizing: border-box hace que el ancho incluya el relleno y el borde: así las medidas son predecibles.

**Pregunta al curso:** Si me equivoco en la ruta del href, ¿qué pasa? (Pruébenlo: no sale error, simplemente no hay estilos.)

**Comprobación:** Recargar: cambia la letra y el fondo se vuelve gris claro.

### 2.2 · Encabezado en una fila con flexbox

**Escribimos.** Al final de estilos.css escribe:

```css
/* ===== 2.2 Encabezado con flexbox ===== */
.encabezado {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 24px;
  background: var(--primario);
  color: white;
}

.encabezado h1 {
  margin: 0;
  font-size: 1.4rem;
}

.encabezado a {
  color: white;
  text-decoration: none;
  margin-left: 16px;
}
```

**Qué explicar**

- .encabezado (con punto) elige los elementos con class="encabezado".
- Flexbox pone a los hijos en una fila. justify-content: space-between los separa a los extremos; align-items: center los centra en vertical.
- .encabezado a elige solo los enlaces que están dentro del encabezado.

**Pregunta al curso:** ¿Qué pasa si cambio space-between por center? Pruébenlo en vivo y vuelvan a dejarlo.

**Comprobación:** El título queda a la izquierda y el menú a la derecha, sobre fondo azul.

### 2.3 · Catálogo y carrito en dos columnas con grid

**Escribimos.** Al final de estilos.css escribe:

```css
/* ===== 2.3 Página en dos columnas con grid ===== */
.contenido {
  display: grid;
  grid-template-columns: 1fr 300px;
  gap: 24px;
  max-width: 1100px;
  margin: 0 auto;
  padding: 24px;
}
```

**Qué explicar**

- Grid divide en columnas: 1fr 300px significa «el carrito mide 300 px y el catálogo ocupa el resto».
- gap es el espacio entre columnas.
- margin: 0 auto centra la página cuando la pantalla es muy ancha.

**Pregunta al curso:** ¿Qué pasa si escribo 1fr 1fr?

**Comprobación:** El carrito queda a la derecha del catálogo.

### 2.4 · Las tarjetas en cuadrícula

**Escribimos.** Al final de estilos.css escribe:

```css
/* ===== 2.4 Tarjetas de producto ===== */
.grilla {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 16px;
}

.tarjeta {
  background: white;
  border: 1px solid var(--borde);
  border-radius: 12px;
  padding: 16px;
  text-align: center;
}

.emoji {
  font-size: 3rem;
}

.precio {
  font-size: 1.2rem;
  font-weight: bold;
  color: var(--primario);
}

.stock {
  color: var(--suave);
}

.boton {
  background: var(--acento);
  border: none;
  border-radius: 8px;
  padding: 10px 16px;
  font-weight: bold;
  cursor: pointer;
}

.boton:hover {
  filter: brightness(0.9);
}

.boton:disabled {
  background: #d0d5dd;
  cursor: not-allowed;
}
```

**Qué explicar**

- repeat(auto-fill, minmax(180px, 1fr)): «caben tantas columnas como se pueda, de al menos 180 px». No hay que decir cuántas.
- border-radius redondea las esquinas.
- :hover es cuando el mouse está encima; :disabled es cuando el botón está desactivado (lo usaremos en la Hora 3).

**Pregunta al curso:** Si hago la ventana más angosta, ¿qué pasa con las tarjetas?

**Comprobación:** Las tres tarjetas salen lado a lado, blancas y con el botón amarillo.

### 2.5 · Buscador, carrito y mensajes

**Escribimos.** Al final de estilos.css escribe:

```css
/* ===== 2.5 Buscador, carrito y mensajes ===== */
#buscar {
  display: block;
  width: 100%;
  padding: 10px;
  margin: 8px 0 16px;
  border: 1px solid var(--borde);
  border-radius: 8px;
  font-size: 1rem;
}

.carrito {
  align-self: start;
  position: sticky;
  top: 16px;
  background: white;
  border: 1px solid var(--borde);
  border-radius: 12px;
  padding: 16px;
}

.carrito ul {
  list-style: none;
  padding: 0;
}

.carrito li {
  display: flex;
  justify-content: space-between;
  gap: 8px;
  padding: 8px 0;
  border-bottom: 1px solid var(--borde);
}

.total {
  font-size: 1.2rem;
  font-weight: bold;
}

.error {
  color: #b42318;
}

.ok {
  color: #067647;
}

.pie {
  text-align: center;
  padding: 24px;
  color: var(--suave);
}
```

**Qué explicar**

- #buscar (con numeral) elige por id; .carrito (con punto) elige por class.
- position: sticky hace que el carrito se quede visible al bajar por la página.
- .error y .ok todavía no se usan: JavaScript las pondrá en los mensajes.

**Pregunta al curso:** ¿Qué diferencia hay entre #buscar y .buscar?

**Comprobación:** El buscador ocupa todo el ancho y el carrito es una caja blanca.

### 2.6 · Vista para celular (responsive)

**Escribimos.** Al final de estilos.css escribe:

```css
/* ===== 2.6 Responsive: en el celular, una sola columna ===== */
@media (max-width: 800px) {
  .contenido {
    grid-template-columns: 1fr;
  }

  .carrito {
    position: static;
  }
}
```

**Qué explicar**

- @media (max-width: 800px) = «estas reglas solo valen si la pantalla mide 800 px o menos».
- En el celular la página pasa a una columna y el carrito baja debajo del catálogo.
- Muéstrenlo con F12 → ícono de celular (modo dispositivo).

**Pregunta al curso:** ¿Por qué quitamos el sticky en el celular?

**Comprobación:** Al achicar la ventana el carrito pasa abajo. En pantalla ancha vuelve a la derecha.

### Ahora ustedes (Hora 2)

1. Cambien el color --primario por el de su equipo favorito y vean cuántas partes cambian a la vez. 2) Hagan que una tarjeta se levante un poco cuando el mouse pasa por encima.

## Hora 3 · JavaScript: la tienda cobra vida

Objetivo: que las tarjetas salgan de una lista de datos, que el botón «Agregar» llene el carrito, que se calcule el subtotal y que el buscador filtre. Los productos todavía viven en el navegador.

### 3.1 · Borrar las tarjetas escritas a mano

**Escribimos.** En index.html, borra las tres tarjetas `<article>`. El `<div>` debe quedar vacío así:

```html
      <div id="lista-productos" class="grilla"></div>
```

Antes de `</body>` escribe:
```html
  <script src="js/app.js"></script>
```

**Qué explicar**

- Las tarjetas no se pierden: desde ahora las va a crear JavaScript a partir de una lista.
- El `<script>` va al final del body para que, cuando corra, la página ya exista.

**Pregunta al curso:** Si recargo ahora, ¿qué se ve en el catálogo?

**Comprobación:** El catálogo está vacío (y en F12 → Consola aparece un error porque js/app.js todavía no existe).

### 3.2 · Los datos en JavaScript

**Escribimos.** Crea el archivo frontend/js/app.js y escribe:

```javascript
// ===== 3.2 Datos: el mismo catálogo de la Clase 1, ahora en JavaScript =====
let productos = [
  { codigo: "P001", nombre: "Camiseta", precio: 12.5, stock: 20, emoji: "👕" },
  { codigo: "P002", nombre: "Gorra", precio: 8.0, stock: 15, emoji: "🧢" },
  { codigo: "P003", nombre: "Zapatos", precio: 45.0, stock: 5, emoji: "👟" },
  { codigo: "P004", nombre: "Mochila", precio: 30.0, stock: 8, emoji: "🎒" },
  { codigo: "P005", nombre: "Medias", precio: 3.5, stock: 40, emoji: "🧦" },
];
const carrito = {}; // { "P001": 3 } = 3 camisetas
console.log(productos);
```

**Qué explicar**

- Comparen con Python: el diccionario {} de Python es un objeto en JavaScript, y la lista [] es un arreglo.
- let es una variable que puede cambiar; const no se puede volver a asignar.
- El carrito es igual que en la Clase 1: código del producto → cantidad.
- console.log es el print de JavaScript: se ve en F12 → Consola.

**Pregunta al curso:** ¿Dónde va a aparecer lo que imprime console.log: en la página o en otro lado?

**Comprobación:** F12 → Consola muestra la lista de 5 productos (se puede desplegar).

### 3.3 · Dibujar las tarjetas desde la lista

**Escribimos.** Reemplaza la línea console.log(productos); por:

```javascript
// ===== 3.3 Dibujar las tarjetas =====
const listaProductos = document.querySelector("#lista-productos");

function dinero(valor) {
  return "$" + valor.toFixed(2);
}

function pintarProductos(lista) {
  listaProductos.innerHTML = "";
  for (const p of lista) {
    const disponibles = p.stock - (carrito[p.codigo] || 0);
    listaProductos.innerHTML += `
      <article class="tarjeta">
        <div class="emoji">${p.emoji}</div>
        <h3>${p.nombre}</h3>
        <p class="precio">${dinero(p.precio)}</p>
        <p class="stock">Disponibles: ${disponibles}</p>
        <button class="boton" onclick="agregar('${p.codigo}')" ${disponibles === 0 ? "disabled" : ""}>Agregar</button>
      </article>`;
  }
}
pintarProductos(productos);
```

**Qué explicar**

- document.querySelector("#lista-productos") busca en la página el elemento con ese id: es el puente entre JavaScript y el HTML.
- for (const p of lista) es el for p in lista de Python.
- Las comillas invertidas ` permiten escribir HTML en varias líneas y meter valores con ${...} (como los f-strings de Python).
- disponibles = stock menos lo que ya está en el carrito. Si llega a 0, el botón sale desactivado (condición ? "disabled" : "" es un if en una sola línea).

**Pregunta al curso:** Si hago clic en «Agregar», ¿qué pasa? (Sale un error en la consola: agregar is not defined. Léanlo juntos: la función todavía no existe.)

**Comprobación:** Aparecen las 5 tarjetas, aunque en el HTML no hay ninguna.

### 3.4 · Agregar al carrito

**Escribimos.** Borra la última línea pintarProductos(productos); y en su lugar escribe:

```javascript
// ===== 3.4 Agregar al carrito =====
const listaCarrito = document.querySelector("#lista-carrito");
const contador = document.querySelector("#contador");
const mensaje = document.querySelector("#mensaje");

function buscarProducto(codigo) {
  return productos.find((p) => p.codigo === codigo);
}

function mostrarMensaje(texto, tipo) {
  mensaje.textContent = texto;
  mensaje.className = tipo;
}

function agregar(codigo) {
  const producto = buscarProducto(codigo);
  const cantidad = carrito[codigo] || 0;
  if (cantidad >= producto.stock) {
    mostrarMensaje("No hay más stock de " + producto.nombre, "error");
    return;
  }
  carrito[codigo] = cantidad + 1;
  mostrarMensaje("", "");
  actualizar();
}

function pintarCarrito() {
  listaCarrito.innerHTML = "";
  let unidades = 0;
  for (const codigo in carrito) {
    const p = buscarProducto(codigo);
    const cantidad = carrito[codigo];
    unidades += cantidad;
    listaCarrito.innerHTML += `
      <li>
        <span>${cantidad} × ${p.nombre}</span>
        <span>${dinero(p.precio * cantidad)}</span>
      </li>`;
  }
  if (unidades === 0) {
    listaCarrito.innerHTML = "<li>El carrito está vacío</li>";
  }
  contador.textContent = unidades;
}

function actualizar() {
  pintarProductos(productos);
  pintarCarrito();
}

actualizar();
```

**Qué explicar**

- agregar es la misma lógica de la Clase 1: revisar el stock antes de sumar. El if es una segunda protección: el botón gris ya impide pasarse, pero nunca está de más validar.
- find devuelve el primer producto que cumple la condición (como recorrer la lista con un if).
- for (const codigo in carrito) recorre las claves del objeto, igual que for codigo in carrito en Python.
- actualizar() vuelve a dibujar todo: así lo que se ve siempre coincide con los datos.

**Pregunta al curso:** Hay 5 Zapatos: ¿qué debería pasar con el botón cuando ya estén los 5 en el carrito?

**Comprobación:** Al hacer clic, el producto aparece en el carrito, sube el contador del menú y bajan los disponibles. Al quinto par de Zapatos los disponibles llegan a 0 y el botón queda gris.

### 3.5 · Subtotal y botón para quitar

**Escribimos.** Antes de function actualizar() { escribe:

```javascript
// ===== 3.5 Subtotal y quitar productos =====
const resumen = document.querySelector("#resumen");
const botonConfirmar = document.querySelector("#btn-confirmar");

function calcularSubtotal() {
  let subtotal = 0;
  for (const codigo in carrito) {
    subtotal += buscarProducto(codigo).precio * carrito[codigo];
  }
  return subtotal;
}

function mostrarResumen() {
  const subtotal = calcularSubtotal();
  resumen.innerHTML = `<p class="total">Subtotal: ${dinero(subtotal)}</p>`;
  botonConfirmar.disabled = subtotal === 0;
}

function quitar(codigo) {
  delete carrito[codigo];
  actualizar();
}
```

Dentro de actualizar(), debajo de pintarCarrito();, agrega:
```javascript
  mostrarResumen();
```

En pintarCarrito(), debajo de la línea del precio `<span>`${dinero(p.precio * cantidad)}`</span>`, agrega el botón:
```html
        <button class="quitar" onclick="quitar('${codigo}')">✕</button>
```

Al final de estilos.css agrega el estilo del botón:
```css
/* ===== 3.5 Botón para quitar del carrito ===== */
.quitar {
  background: none;
  border: none;
  color: var(--suave);
  cursor: pointer;
}
```

**Qué explicar**

- calcularSubtotal es precio × cantidad, sumado: la misma función de la Clase 1.
- delete carrito[codigo] borra esa clave del objeto (como del carrito[codigo] en Python).
- botonConfirmar.disabled = subtotal === 0: el botón se apaga solo cuando el carrito está vacío. Aquí se usa el estilo :disabled de la Hora 2.

**Pregunta al curso:** Con 3 Camisetas y 2 Zapatos, ¿cuánto debe dar el subtotal? (Que lo calculen a mano antes de hacer clic.)

**Comprobación:** 3 Camisetas + 2 Zapatos → Subtotal: $127.50. La ✕ quita el producto y el subtotal se actualiza.

### 3.6 · El buscador en vivo

**Escribimos.** Antes de la última línea actualizar(); escribe:

```javascript
// ===== 3.6 Buscador en vivo =====
const campoBuscar = document.querySelector("#buscar");

function filtrar() {
  const texto = campoBuscar.value.toLowerCase();
  return productos.filter((p) => p.nombre.toLowerCase().includes(texto));
}

campoBuscar.addEventListener("input", actualizar);
```

Dentro de actualizar(), cambia pintarProductos(productos); por:
```javascript
  pintarProductos(filtrar());
```

**Qué explicar**

- Un evento es algo que pasa en la página: input ocurre cada vez que se escribe una letra.
- addEventListener("input", actualizar) = «cada vez que escriban, ejecuta actualizar».
- filter devuelve una lista nueva solo con los que cumplen la condición; toLowerCase hace que no importen las mayúsculas.
- El carrito no se borra al buscar: solo se ocultan tarjetas.

**Pregunta al curso:** Si recargo la página con productos en el carrito, ¿qué pasa con el carrito y con el stock? (Se pierde todo: los datos viven en el navegador. Esa es la razón de la Hora 4.)

**Comprobación:** Al escribir «za» quedan solo los Zapatos. Al borrar el texto vuelven todos, y el carrito sigue igual.

### Ahora ustedes (Hora 3)

1. Agreguen un sexto producto a la lista, por ejemplo una Chompa 🧥 de $25.00 con 10 disponibles, sin tocar el HTML. 2) Si el buscador no encuentra nada, que el catálogo diga «Sin resultados».

## Hora 4 · Primer microservicio: el catálogo en Python con Flask

Objetivo: sacar los productos del navegador y ponerlos en un servidor. La tienda los pedirá por HTTP y, al confirmar la compra, Python descontará el stock. Desde aquí se trabaja con dos terminales.

### 4.1 · Preparar Python

**Escribimos.** En la carpeta Tienda, crea la carpeta catalogo-python y en una terminal escribe:

```powershell
cd catalogo-python
python -m venv venv
venv\Scripts\activate          # en Mac o Linux: source venv/bin/activate
pip install flask
```

**Qué explicar**

- El entorno virtual (venv) es una caja con las librerías de este proyecto, separada de las de otros proyectos.
- Flask es una librería para crear servidores web con Python.
- Si la terminal muestra (venv) al inicio, el entorno está activo.

**Pregunta al curso:** ¿Para qué necesitamos un servidor, si la tienda ya funciona en el navegador? (Recuerden lo que pasó al recargar.)

**Comprobación:** pip install flask termina sin errores y la terminal muestra (venv).

### 4.2 · Hola, servidor

**Escribimos.** Crea el archivo catalogo-python/app.py y escribe:

```python
from flask import Flask, jsonify

app = Flask(__name__)

@app.get("/")
def inicio():
    return jsonify({"servicio": "catalogo-python", "estado": "ok"})

if __name__ == "__main__":
    app.run(port=5000, debug=True)
```

En la terminal (dentro de catalogo-python) escribe:
```powershell
python app.py
```

**Qué explicar**

- @app.get("/") dice: «cuando alguien pida la dirección /, ejecuta esta función».
- jsonify convierte un diccionario de Python en JSON, el formato con el que se hablan los programas.
- Puerto 5000: es la «puerta» por la que escucha este servidor.
- debug=True reinicia el servidor solo cada vez que guardamos.

**Pregunta al curso:** ¿Qué creen que se verá en http://localhost:5000: una página bonita o texto?

**Comprobación:** http://localhost:5000 muestra {"estado": "ok", "servicio": "catalogo-python"}.

### 4.3 · La API de productos

**Escribimos.** Debajo de app = Flask(__name__) escribe:

```python
CATALOGO = [
    {"codigo": "P001", "nombre": "Camiseta", "precio": 12.50, "stock": 20, "emoji": "👕"},
    {"codigo": "P002", "nombre": "Gorra", "precio": 8.00, "stock": 15, "emoji": "🧢"},
    {"codigo": "P003", "nombre": "Zapatos", "precio": 45.00, "stock": 5, "emoji": "👟"},
    {"codigo": "P004", "nombre": "Mochila", "precio": 30.00, "stock": 8, "emoji": "🎒"},
    {"codigo": "P005", "nombre": "Medias", "precio": 3.50, "stock": 40, "emoji": "🧦"},
]
```

Antes de if __name__ == "__main__": escribe:
```python
@app.get("/api/productos")
def listar_productos():
    texto = request.args.get("buscar", "").lower()
    resultado = [p for p in CATALOGO if texto in p["nombre"].lower()]
    return jsonify(resultado)
```

Y en la primera línea agrega request:
```python
from flask import Flask, jsonify, request
```

**Qué explicar**

- Es la misma lista de la Hora 3, pero ahora en Python y en el servidor.
- Una API es una dirección que devuelve datos en lugar de una página.
- request.args.get("buscar", "") lee lo que viene después del ? en la dirección. Si no viene nada, usa "", y como "" está dentro de cualquier texto, devuelve todos.
- La lista por comprensión es la misma de la Clase 1.

**Pregunta al curso:** ¿Qué devolverá http://localhost:5000/api/productos?buscar=ZA?

**Comprobación:** http://localhost:5000/api/productos muestra los 5 productos; con ?buscar=cami solo la Camiseta.

### 4.4 · La tienda pide los productos a Python

**Escribimos.** En app.js, reemplaza toda la lista let productos = [ ... ]; (las 7 líneas) por:

```javascript
const API_CATALOGO = "http://localhost:5000";
let productos = []; // ahora llegan del microservicio de Python
```

Borra la última línea actualizar(); y en su lugar escribe:
```javascript
// ===== 4.4 Pedir los productos a Python =====
async function cargarProductos() {
  try {
    const respuesta = await fetch(API_CATALOGO + "/api/productos");
    productos = await respuesta.json();
    actualizar();
  } catch (error) {
    mostrarMensaje("No se pudo conectar con el catálogo (Python, puerto 5000)", "error");
  }
}

cargarProductos();
```

Abre una segunda terminal y sirve la página (desde aquí ya no sirve el doble clic):
```powershell
cd frontend
python -m http.server 8000
```

**Qué explicar**

- fetch hace una petición HTTP, igual que cuando escribimos la dirección en el navegador.
- await espera la respuesta sin congelar la página; por eso la función es async.
- try / catch es el try / except de Python: si Python está apagado, mostramos un mensaje en vez de quedarnos en blanco.

**Pregunta al curso:** Abran http://localhost:8000. ¿Aparecen los productos? (No. Abran F12 → Consola y lean el error rojo que menciona CORS.)

**Comprobación:** La página carga, pero el catálogo está vacío y aparece el mensaje rojo. Es lo esperado: se arregla en el bloque 4.5.

### 4.5 · Dar permiso al navegador: CORS

**Escribimos.** En app.py, antes de @app.get("/"), escribe:

```python
@app.after_request
def permitir_cors(respuesta):
    # La página está en el puerto 8000 y la API en el 5000: el navegador pide permiso
    respuesta.headers["Access-Control-Allow-Origin"] = "*"
    respuesta.headers["Access-Control-Allow-Headers"] = "Content-Type"
    return respuesta
```

**Qué explicar**

- Para el navegador, localhost:8000 y localhost:5000 son sitios distintos. Por seguridad, no deja que una página lea datos de otro sitio sin permiso.
- after_request agrega ese permiso a todas las respuestas de Python.
- * significa «cualquier sitio». Para clase está bien; en una tienda real se pone la dirección exacta.

**Pregunta al curso:** ¿Por qué la dirección http://localhost:5000/api/productos sí funcionaba directo en el navegador y desde la tienda no?

**Comprobación:** Recargar http://localhost:8000: aparecen los 5 productos, que ahora vienen de Python. El buscador y el carrito siguen funcionando.

### 4.6 · Confirmar la compra en Python (POST)

**Escribimos.** En app.py, antes de if __name__ == "__main__": escribe:

```python
def buscar_producto(codigo):
    for p in CATALOGO:
        if p["codigo"] == codigo:
            return p
    return None

pedidos = []

@app.post("/api/pedidos")
def crear_pedido():
    items = request.get_json().get("items", [])
    if not items:
        return jsonify({"error": "El carrito está vacío"}), 400

    # 1. Revisar TODO el pedido antes de tocar el stock
    for item in items:
        producto = buscar_producto(item["codigo"])
        if producto is None:
            return jsonify({"error": "No existe el producto " + item["codigo"]}), 404
        if item["cantidad"] > producto["stock"]:
            return jsonify({"error": "No hay suficiente stock de " + producto["nombre"]}), 409

    # 2. Si todo está bien, descontar el stock
    for item in items:
        buscar_producto(item["codigo"])["stock"] -= item["cantidad"]

    pedidos.append(items)
    return jsonify({"pedido": len(pedidos)}), 201
```

**Qué explicar**

- GET pide datos; POST envía datos. La tienda enviará: {"items": [{"codigo": "P001", "cantidad": 3}]}.
- El número después de la coma es el código de respuesta: 201 = creado, 400 = pedido mal hecho, 404 = no existe, 409 = conflicto (no hay stock).
- Primero se revisa todo y después se descuenta: si un producto falla, el stock no queda a medias.
- Una ruta POST no se puede probar escribiendo la dirección en el navegador: la probaremos desde la tienda.

**Pregunta al curso:** Si alguien pide 3 Camisetas y 99 Zapatos, ¿se descuentan las Camisetas?

**Comprobación:** El servidor se reinicia solo y no muestra errores en la terminal.

### 4.7 · El botón «Confirmar compra»

**Escribimos.** En app.js, antes de la última línea cargarProductos();, escribe:

```javascript
// ===== 4.7 Confirmar la compra: Python descuenta el stock =====
async function confirmarCompra() {
  const items = [];
  for (const codigo in carrito) {
    items.push({ codigo: codigo, cantidad: carrito[codigo] });
  }
  const respuesta = await fetch(API_CATALOGO + "/api/pedidos", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ items: items }),
  });
  const datos = await respuesta.json();
  if (respuesta.ok) {
    for (const codigo in carrito) {
      delete carrito[codigo];
    }
    await cargarProductos();
    mostrarMensaje("¡Pedido #" + datos.pedido + " confirmado!", "ok");
  } else {
    mostrarMensaje(datos.error, "error");
  }
}

botonConfirmar.addEventListener("click", confirmarCompra);
```

**Qué explicar**

- JSON.stringify convierte el objeto de JavaScript en texto JSON para enviarlo.
- respuesta.ok es verdadero si el código fue 200 a 299.
- Después de confirmar, se vuelven a pedir los productos a Python para ver el stock nuevo.
- En F12 → Red se ve la petición POST: qué se envió y qué respondió Python.

**Pregunta al curso:** Si confirmo 2 Zapatos y recargo la página, ¿cuántos Zapatos quedan? (Ahora el stock vive en el servidor.)

**Comprobación:** 3 Camisetas + 2 Zapatos → «¡Pedido #1 confirmado!» y los Zapatos quedan con 3 disponibles, aunque se recargue la página. Prueba extra: abran la tienda en dos pestañas, agreguen 3 Zapatos en las dos, confirmen en una y luego en la otra → «No hay suficiente stock de Zapatos».

### Ahora ustedes (Hora 4)

Creen la ruta /api/productos/`<codigo>` que devuelva un solo producto, o un error 404 si no existe. Pruébenla en el navegador con P003 y con P999.

## Hora 5 · Segundo microservicio: la cotización en Java, desde cero

Objetivo: escribir en Java las reglas de la Clase 1 (descuento, IVA y total), convertirlas en un servidor y que la tienda le pida el total. Es un solo archivo y no necesita librerías. Se necesita Java 21 (java -version) y una tercera terminal.

### 5.1 · Hola, Java

**Escribimos.** En Tienda, crea la carpeta cotizacion-java y dentro el archivo Cotizacion.java:

```java
public class Cotizacion {

    public static void main(String[] args) {
        System.out.println("Hola desde Java");
    }
}
```

En una tercera terminal:
```powershell
cd cotizacion-java
java Cotizacion.java
```

**Qué explicar**

- En Java todo vive dentro de una clase. El archivo se llama igual que la clase: Cotizacion.java.
- main es por donde empieza el programa. System.out.println es el print de Python.
- Cada instrucción termina en ; y los bloques van entre llaves { } en vez de sangría con dos puntos.
- java Cotizacion.java compila y ejecuta en un solo paso.

**Pregunta al curso:** ¿Qué pasa si borro un ;? (Pruébenlo: Java no ejecuta nada y dice en qué línea está el error. Lean juntos el mensaje.)

**Comprobación:** La terminal imprime Hola desde Java.

### 5.2 · La regla del descuento

**Escribimos.** Antes de public static void main escribe:

```java
    static final double IVA = 0.15;

    static double porcentajeDescuento(double subtotal) {
        if (subtotal >= 100) {
            return 0.10;
        } else if (subtotal >= 50) {
            return 0.05;
        } else {
            return 0;
        }
    }
```

Dentro de main, reemplaza el println de «Hola» por:
```java
        System.out.println(porcentajeDescuento(127.50));
        System.out.println(porcentajeDescuento(75));
        System.out.println(porcentajeDescuento(30));
```

**Qué explicar**

- Pongan al lado la función de Python de la Clase 1 y comparen línea por línea: def → tipo de lo que devuelve (double); elif → else if.
- double es un número con decimales; en Java hay que decir el tipo de cada dato.
- final significa que no se puede cambiar: es una constante.
- static permite usar la función sin crear un objeto (lo veremos en otra clase).

**Pregunta al curso:** ¿Qué imprimirá cada línea?

**Comprobación:** Imprime 0.1, 0.05 y 0.0.

### 5.3 · La cotización completa

**Escribimos.** Antes de public static void main escribe:

```java
    static double redondear(double valor) {
        return Math.round(valor * 100) / 100.0;
    }

    static String cotizar(double subtotal) {
        double porcentaje = porcentajeDescuento(subtotal);
        double descuento = redondear(subtotal * porcentaje);
        double base = subtotal - descuento;
        double iva = redondear(base * IVA);
        double total = redondear(base + iva);
        return String.format(Locale.US,
            "{\"subtotal\": %.2f, \"porcentaje\": %d, \"descuento\": %.2f, \"iva\": %.2f, \"total\": %.2f}",
            subtotal, Math.round(porcentaje * 100), descuento, iva, total);
    }
```

Reemplaza las tres líneas println de main por una sola:
```java
        System.out.println(cotizar(127.50));
```

Y en la primera línea del archivo, antes de public class, agrega:
```java
import java.util.Locale;
```

**Qué explicar**

- Son los mismos pasos de la Clase 1: descuento, base, IVA sobre la base y total.
- redondear deja dos decimales, como round(valor, 2) en Python.
- String.format arma el texto JSON: %.2f es un número con 2 decimales y %d un entero. Las comillas dentro del texto se escriben \".
- Locale.US asegura el punto decimal (en una computadora en español saldría coma y el JSON quedaría mal).

**Pregunta al curso:** Con un subtotal de 127.50, ¿cuál debe ser el total? (El de la Clase 1.)

**Comprobación:** Imprime {"subtotal": 127.50, "porcentaje": 10, "descuento": 12.75, "iva": 17.21, "total": 131.96}.

### 5.4 · Convertirlo en un servidor

**Escribimos.** Debajo de import java.util.Locale; agrega:

```java
import com.sun.net.httpserver.HttpServer;
import java.net.InetSocketAddress;
import java.nio.charset.StandardCharsets;
```

Reemplaza todo el método main por:
```java
    public static void main(String[] args) throws Exception {
        HttpServer servidor = HttpServer.create(new InetSocketAddress(8080), 0);

        servidor.createContext("/api/cotizacion", intercambio -> {
            // La dirección llega así: /api/cotizacion?subtotal=127.5
            String consulta = intercambio.getRequestURI().getQuery(); // "subtotal=127.5"
            double subtotal = Double.parseDouble(consulta.split("=")[1]);

            byte[] respuesta = cotizar(subtotal).getBytes(StandardCharsets.UTF_8);
            intercambio.getResponseHeaders().add("Content-Type", "application/json");
            intercambio.getResponseHeaders().add("Access-Control-Allow-Origin", "*");
            intercambio.sendResponseHeaders(200, respuesta.length);
            intercambio.getResponseBody().write(respuesta);
            intercambio.close();
        });

        servidor.start();
        System.out.println("Servidor listo: http://localhost:8080/api/cotizacion?subtotal=127.50");
    }
```

Detén el programa anterior si sigue abierto (Ctrl + C) y vuelve a ejecutar:
```powershell
java Cotizacion.java
```

**Qué explicar**

- Java ya trae un servidor web pequeño (HttpServer): no hay que instalar nada.
- createContext("/api/cotizacion", ...) es el @app.get("/api/cotizacion") de Flask.
- split("=") parte el texto subtotal=127.5 en dos y [1] toma lo de la derecha.
- Access-Control-Allow-Origin es el mismo permiso CORS de la Hora 4: ya saben por qué hace falta.
- Este servidor no se reinicia solo como Flask: después de cada cambio hay que detenerlo (Ctrl + C) y volver a ejecutarlo.

**Pregunta al curso:** ¿Qué pasará si abro la dirección sin ?subtotal=? (Pruébenlo: el navegador no recibe respuesta. Queda como reto opcional manejar ese error.)

**Comprobación:** http://localhost:8080/api/cotizacion?subtotal=127.50 muestra el JSON con "total": 131.96. Prueben también con 75 y con 30.

### 5.5 · La tienda pide el total a Java

**Escribimos.** En app.js, debajo de const API_CATALOGO = ..., agrega:

```javascript
const API_COTIZACION = "http://localhost:8080";
```

Reemplaza toda la función mostrarResumen() por:
```javascript
async function mostrarResumen() {
  const subtotal = calcularSubtotal();
  botonConfirmar.disabled = subtotal === 0;
  if (subtotal === 0) {
    resumen.innerHTML = "";
    return;
  }
  try {
    const respuesta = await fetch(API_COTIZACION + "/api/cotizacion?subtotal=" + subtotal);
    const c = await respuesta.json();
    resumen.innerHTML = `
      <p>Subtotal: ${dinero(c.subtotal)}</p>
      <p>Descuento (${c.porcentaje} %): -${dinero(c.descuento)}</p>
      <p>IVA 15 %: ${dinero(c.iva)}</p>
      <p class="total">Total: ${dinero(c.total)}</p>`;
  } catch (error) {
    resumen.innerHTML = `
      <p>Subtotal: ${dinero(subtotal)}</p>
      <p class="error">No se pudo calcular el total: ¿está encendido Java (puerto 8080)?</p>`;
  }
}
```

**Qué explicar**

- La tienda ahora habla con dos microservicios: los productos a Python (5000) y el total a Java (8080). Ninguno de los dos sabe que el otro existe.
- El cálculo salió del navegador: aunque alguien cambie el JavaScript en su computadora, el total lo decide el servidor.
- Dibujen el diagrama: navegador en el centro, Python a un lado y Java al otro, con flechas de fetch.

**Pregunta al curso:** Si apago Java con Ctrl + C, ¿se cae toda la tienda? (Pruébenlo: los productos siguen y solo el total avisa que falta Java.)

**Comprobación:** 3 Camisetas + 2 Zapatos → Subtotal $127.50 · Descuento (10 %) -$12.75 · IVA 15 % $17.21 · Total $131.96.

### Ahora ustedes (Hora 5)

La gerencia pide un nuevo tramo: compras de $200 o más tienen 15 % de descuento. Cámbienlo solo en Java, reinicien el servidor y prueben con 5 Zapatos ($225). ¿Tuvieron que tocar el JavaScript? (Si ya compraron Zapatos en la Hora 4, reinicien también Python: el stock vuelve a 5 porque vive en la memoria del servidor.)

## Hora 6 · Git y GitHub: subir el proyecto al repositorio

Objetivo: que cada estudiante tenga su tienda en su propio repositorio de GitHub y sepa el ciclo que va a repetir siempre: cambiar, add, commit, push. En la próxima clase seguirán trabajando sobre ese mismo repositorio.

### 6.1 · Decirle a Git qué no se sube

**Escribimos.** En la carpeta Tienda, crea el archivo .gitignore y escribe:

```gitignore
# Python
venv/
__pycache__/

# Editores y sistema
.vscode/
.DS_Store
```

Y crea README.md con una explicación corta del proyecto:

```markdown
# Tienda

Tienda en línea hecha en la Clase 2 de Programación Básica & Desarrollo Web con MVC.

- `frontend/`: la página (HTML, CSS y JavaScript), en el puerto 8000
- `catalogo-python/`: microservicio de productos y stock (Flask), en el puerto 5000
- `cotizacion-java/`: microservicio de descuento, IVA y total (Java 21), en el puerto 8080

## Cómo encenderla

1. `cd catalogo-python` → `python -m venv venv` → activar → `pip install flask` → `python app.py`
2. `cd cotizacion-java` → `java Cotizacion.java`
3. `cd frontend` → `python -m http.server 8000` y abrir http://localhost:8000
```

**Qué explicar**

- venv pesa mucho y cada uno lo puede volver a crear con pip install: no se sube.
- El README.md es la portada del repositorio: es lo primero que se ve en GitHub.

**Pregunta al curso:** ¿Por qué no subimos la carpeta venv?

**Comprobación:** En la carpeta hay .gitignore y README.md junto a frontend, catalogo-python y cotizacion-java.

### 6.2 · El primer commit

**Escribimos.** En una terminal, dentro de Tienda. Las dos primeras líneas se hacen una sola vez por computadora:

```powershell
git config --global user.name "Tu Nombre"
git config --global user.email "tu-correo@ejemplo.com"

git init
git status
git add .
git status
git commit -m "Tienda con catálogo en Python y cotización en Java"
git log --oneline
```

**Qué explicar**

- Git guarda la historia del proyecto en tu computadora; GitHub es un sitio donde se guarda una copia en internet.
- git init empieza a vigilar la carpeta.
- git add . elige qué cambios entran en la próxima foto; git commit toma la foto con un mensaje.
- Comparen los dos git status: antes de add los archivos están en rojo, después en verde.

**Pregunta al curso:** ¿Aparece venv en git status? (No: lo ignora gracias al .gitignore.)

**Comprobación:** git log --oneline muestra un commit con el mensaje.

### 6.3 · Subirlo a GitHub

**Escribimos.** En github.com: New repository → nombre Tienda → sin README → Create repository. Luego, en la terminal (cambia USUARIO por tu usuario):

```powershell
git branch -M main
git remote add origin https://github.com/USUARIO/Tienda.git
git push -u origin main
```

**Qué explicar**

- remote add origin le dice a Git dónde está la copia en internet.
- push sube los commits. La primera vez Windows abre una ventana del navegador para iniciar sesión en GitHub.
- -u recuerda la dirección: las próximas veces basta con git push.

**Pregunta al curso:** Si alguien borra la carpeta de su computadora, ¿pierde la tienda?

**Comprobación:** Recargar la página del repositorio en GitHub: aparecen las carpetas y el README se muestra como portada.

### 6.4 · El ciclo de todos los días: cambiar y subir

**Escribimos.** Hagamos un cambio juntos: en app.py, agrega un producto a CATALOGO, debajo de las Medias:

```text
    {"codigo": "P006", "nombre": "Chompa", "precio": 25.00, "stock": 10, "emoji": "🧥"},
```

Comprueben en la tienda que aparece la Chompa, y súbanlo:
```powershell
git status
git diff
git add .
git commit -m "Agrega la Chompa al catálogo"
git push
```

**Qué explicar**

- git diff muestra exactamente qué líneas cambiaron.
- Este es el ciclo que van a repetir siempre: cambiar → probar → add → commit → push.
- En GitHub, la pestaña Commits muestra la historia; al abrir un commit se ve qué cambió.

**Pregunta al curso:** ¿Hace falta tocar el HTML o el JavaScript para que aparezca la Chompa? (No: la tienda lee lo que manda Python.)

**Comprobación:** En GitHub hay 2 commits y app.py ya tiene la Chompa.

### 6.5 · Seguir en otra computadora

**Escribimos.** Para llevarse el proyecto a otra computadora (o retomarlo en la próxima clase):

```powershell
# La primera vez, en una computadora nueva
git clone https://github.com/USUARIO/Tienda.git
cd Tienda

# Las siguientes veces, para traer lo último
git pull
```

**Qué explicar**

- clone descarga el repositorio completo, con toda su historia.
- pull trae los cambios nuevos que se subieron desde otra computadora.
- Después de clonar hay que volver a crear el venv e instalar Flask: por eso no lo subimos.
- Cierre: repasen el recorrido completo (HTML → CSS → JavaScript → Python → Java → GitHub) con el diagrama en la pizarra.

**Pregunta al curso:** ¿Qué pasos del README tendría que seguir un compañero que clona su repositorio?

**Comprobación:** Cada estudiante tiene el enlace de su repositorio. Pídanles que lo envíen como entrega de la clase.

### Ahora ustedes (Hora 6)

Cambien el pie de página para que diga su nombre, y súbanlo con add, commit y push. Luego compartan el enlace de su repositorio con un compañero y que él lo descargue con git clone.

## Soluciones de los retos «Ahora ustedes»

### Hora 1 · La cuarta tarjeta

```html
        <article class="tarjeta">
          <div class="emoji">🎒</div>
          <h3>Mochila</h3>
          <p class="precio">$30.00</p>
          <p class="stock">Disponibles: 8</p>
          <button class="boton">Agregar</button>
        </article>
```

### Hora 2 · Color propio y tarjeta que se levanta

Cambien el valor de --primario en :root (por ejemplo #7a1f3d): el encabezado y los precios cambian a la vez. Para la tarjeta, al final de estilos.css:
```css
.tarjeta {
  transition: transform 0.2s;
}

.tarjeta:hover {
  transform: translateY(-4px);
}
```

### Hora 3 · Sexto producto y «Sin resultados»

En la lista productos de app.js, una línea más:
```javascript
  { codigo: "P006", nombre: "Chompa", precio: 25.0, stock: 10, emoji: "🧥" },
```

Y en pintarProductos(lista), después del for:
```javascript
  if (lista.length === 0) {
    listaProductos.innerHTML = "<p>Sin resultados</p>";
  }
```

### Hora 4 · Un solo producto o 404

En app.py, debajo de buscar_producto (la función ya existe desde el bloque 4.6):
```python
@app.get("/api/productos/<codigo>")
def obtener_producto(codigo):
    producto = buscar_producto(codigo.upper())
    if producto is None:
        return jsonify({"error": "No existe el producto " + codigo}), 404
    return jsonify(producto)
```

/api/productos/P003 devuelve los Zapatos; /api/productos/P999 devuelve el error con código 404 (se ve en F12 → Red).

### Hora 5 · Tramo de 15 % desde $200

En porcentajeDescuento, el tramo nuevo va primero:
```java
        if (subtotal >= 200) {
            return 0.15;
        } else if (subtotal >= 100) {
            return 0.10;
        } else if (subtotal >= 50) {
            return 0.05;
        } else {
            return 0;
        }
```

5 Zapatos ($225) → Descuento (15 %) -$33.75 · IVA $28.69 · Total $219.94. No se toca el JavaScript: la regla vive solo en el microservicio. Pregunta para cerrar: ¿qué pasa si el if de 200 se pone después del de 100? (Nunca llega a ejecutarse.)
Reto opcional de Java: que la dirección sin ?subtotal= responda un error 400 en vez de quedarse sin respuesta. Dentro del bloque intercambio -> { ... }, justo debajo de la línea String consulta = ...:
```java
            if (consulta == null || !consulta.startsWith("subtotal=")) {
                byte[] error = "{\"error\": \"Falta el subtotal\"}".getBytes(StandardCharsets.UTF_8);
                intercambio.getResponseHeaders().add("Access-Control-Allow-Origin", "*");
                intercambio.sendResponseHeaders(400, error.length);
                intercambio.getResponseBody().write(error);
                intercambio.close();
                return;
            }
```

### Hora 6 · Nombre en el pie y git clone

En index.html, dentro del `<footer>`, una línea como `<p>`Hecho por Ana Pérez`</p>`. Luego git add ., git commit -m "Mi nombre en el pie" y git push. El compañero ejecuta git clone con el enlace y debe ver el cambio.
