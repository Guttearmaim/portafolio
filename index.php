<?php include("cabecera.php"); ?>
<?php include("conexion.php"); ?>
<?php

$objConexion = new conexion(); 
$proyectos=$objConexion->consultar("SELECT * FROM `proyectos`");



?>

<div class="p-5 bg-light">
    <div class="container">
        <h1 class="display-4">Bienvenido a mi Portafolio</h1>
        <p class="lead">Hola matteo soy tu portafolio, aqui puedes agregar tus proyectos y mostrar tus habilidades. ¡Buena suerte!</p>
        <hr class="my-2">
        <p>Explora mis proyectos y habilidades para conocer más sobre mi trabajo.</p>
    </div>   

  
 
 <div class="row row-cols-1 row-cols-md-3 g-4">

 <?php foreach($proyectos as $proyecto){   ?>
<div class="col">
    <div class="card h-100">
      <img src= "imagenes/<?php echo $proyecto ['imagen'];?>"class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title"><?php echo $proyecto ['nombre'] ;  ?></h5>
        <p class="card-text"><?php echo $proyecto ['descripcion'];    ?>.</p>
      </div>
      <div class="card-footer">
        <small class="text-body-secondary">Last updated 3 mins ago</small>
      </div>
    </div>
  </div>
 <?php } ?>
  

  

<?php include("pie.php"); ?>