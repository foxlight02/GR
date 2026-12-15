<h2><?= $respuesta["form"]["title"] ?></h2>

<form action="<?= $respuesta["form"]["action"] ?>"
      method="POST"
      enctype="multipart/form-data">

    <div>
        <label for="nombre">Nombre</label>

        <input type="text"
               name="nombre"
               id="nombre"
               placeholder="Nombre de la categoría"
             value="<?= isset($respuesta["form"]["values"])
                 ? htmlspecialchars($respuesta["form"]["values"]->getNombre())
                 : "" ?>"
autocomplete="off" />
    </div>

    <div class="buttons">

        <button type="submit">
            <?= $respuesta["form"]["button"] ?>
        </button>

        <button type="button"
                onclick="window.location.href='<?= BASE_URL ?>categorias'">
            Cancelar
        </button>

    </div>

</form>