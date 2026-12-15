<div class="header">
    <h2>Listado De Productos</h2>
    <a href="/GR/productos/new">Agregar productos</a>
</div>

<table>
    <thead>
        <tr>
            <th>Imagen</th>
            <th>Nomsbre</th>
            <th>Categoria</th>
            <th>Fecha Alta</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

<tbody>
<?php foreach ($respuesta["productos"] as $p): ?>

    <tr>
        <td>
            <?php echo $p->getImagen(); ?>
        </td>
    

     
        <td>
            <?php echo $p->getNombre(); ?>
        </td>
        
        <td>
            <?php echo $p->getCategoria(); ?>
        </td>
        
        <td><?php echo $p->getCreatedAt(); ?> </td>
        <td><?php echo $p->getEstado(); ?></td>
     <td>
         
         
         
         
     <a href="/GR/productos/<?php echo $p->getIdProducto(); ?>/editar">  Editar </a>
<a href="/GR/productos/<?php echo $p->getIdProducto(); ?>/delete">  Eliminar </a>
  </td>
        
    </tr>

    
<?php endforeach; ?>
</tbody>

</table>