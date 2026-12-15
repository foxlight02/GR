   <h2>  <?php echo $respuesta["form"]["title"]; ?></h2>
          <form action="<?= $respuesta["form"]["action"] ?>"
      method="POST"
      enctype="multipart/form-data">
              
              <div>
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" placeholder="Nombre del producto" value="<?= isset($respuesta["form"]["values"])
                 ? htmlspecialchars($respuesta["form"]["values"]->getNombre())
                 : "" ?>" autocomplete="off" />
                </div>

                <div>
                    <label for="imagen">Imagen</label>
                    <input type="file" name="imagen" id="imagen" accept="image/jpeg, image/png" />
                </div>

                <label>Categorias</label>
              <div>
    <label>
        <input type="checkbox" name="categoria[]" value="1">
        Pizzas
    </label>

    <label>
        <input type="checkbox" name="categoria[]" value="2">
        Bebidas
    </label>
</div>
                <div>
                    <label for="estado"></label>
                    <select name="estado" id="estado">
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
<div class="buttons"><button type="submit"><?php echo $respuesta["form"]["button"]; ?></button>
                <button type="button" onclick="window.location.href='<?= BASE_URL ?>'">
        Cancelar
    </button></div>
                

            </form>