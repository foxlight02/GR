            <h2>Alta De Categoria</h2>
            <form action="alta_producto.php" method="post" enctype="multipart/form-data">
                <div>
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" placeholder="Nombre del producto" autocomplete="off" />
                </div>

             <div class="buttons"><button type="submit">Agregar Categoria</button>
                <button type="button" onclick="window.location.href='index.php?entidad=categorias'">Cancelar</button></div>
                
            </form>