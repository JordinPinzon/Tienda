from flask import Flask, jsonify, request

app = Flask(__name__)

CATALOGO = [
    {"codigo": "P001", "nombre": "Camiseta", "precio": 12.50, "stock": 20, "emoji": "👕"},
    {"codigo": "P002", "nombre": "Gorra", "precio": 8.00, "stock": 15, "emoji": "🧢"},
    {"codigo": "P003", "nombre": "Zapatos", "precio": 45.00, "stock": 5, "emoji": "👟"},
    {"codigo": "P004", "nombre": "Mochila", "precio": 30.00, "stock": 8, "emoji": "🎒"},
    {"codigo": "P005", "nombre": "Medias", "precio": 3.50, "stock": 40, "emoji": "🧦"},
]

@app.after_request
def permitir_cors(respuesta):
    respuesta.headers["Access-Control-Allow-Origin"] = "*"
    respuesta.headers["Access-Control-Allow-Headers"] = "Content-Type"
    return respuesta 

@app.get("/")
def inicio():
    return jsonify({
        "servicio": "catalogo-python",
        "estado": "ok"
    })

@app.get("/api/productos")
def listar_productos():
    texto = request.args.get("buscar", "").lower()
    resultado = [p for p in CATALOGO if texto in p["nombre"].lower()]
    return jsonify(resultado)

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
    

if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000, debug=True)






