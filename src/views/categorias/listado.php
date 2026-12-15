  <div class="header">
    <h2>Listado De Categorias</h2>
    <a href="categorias/new">
        Agregar categoria
    </a>
</div>
           
  <table>
    <thead>
        <tr>
            <th>Categoria</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        <?php foreach ($respuesta["categorias"] as $c): ?>

            <tr>
                <td>
                    <?php echo $c->getNombre(); ?>
                </td>
                
                <td>
               <a href="/GR/categorias/<?php echo $c->getIdCategoria(); ?>/editar">  Editar </a>

<a href="/GR/categorias/<?php echo $c->getIdCategoria(); ?>/delete">  Eliminar </a>
  </td>
            </tr>

        <?php endforeach; ?>

    </tbody>
</table>