    <h2>Alta De Productos</h2>
            <form action="alta_producto.php" method="post" enctype="multipart/form-data">
                <div>
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" placeholder="Nombre del producto" autocomplete="off" />
                </div>

                <div>
                    <label for="imagen">Imagen</label>
                    <input type="file" name="imagen" id="imagen" accept="image/jpeg, image/png" />
                </div>

                <label>Categorias</label>
                <div>
                    <label> <input type="checkbox" name="categoria[]" value="pizza" /> Pizzas </label>

                    <label> <input type="checkbox" name="categoria[]" value="bebidas" /> Bebidas </label>
                </div>
                <div>
                    <label for="estado"></label>
                    <select name="estado" id="estado">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
<div class="buttons"><button type="submit">Agregar Producto</button>
                <button type="button" onclick="window.location.href='<?= BASE_URL ?>'">
        Cancelar
    </button></div>
                
            </form>