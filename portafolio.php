<?php include("cabecera.php"); ?>
<?php include("conexion.php"); ?>
<?php
if($_POST){
  //print_r($_POST); // usar array para comprobar el tipo de dato que se esta enviande, en espesfico el nombre ya que por una mayuscula o minuscula puede generar un error
    $nombre=$_POST['nombre'];
    $Descripcion=$_POST['Descripcion'];
    $fecha= new DateTime();
        
    $imagen=$fecha->getTimestamp()."_".$_FILES['archivo']['name'];
    $imagen_temporal=$_FILES['archivo']['tmp_name'];
    move_uploaded_file($imagen_temporal,"imagenes/".$imagen);

    $objConexion = new conexion(); 
    $sql="INSERT INTO `proyectos` (`id`, `Nombre`, `Imagen`, `descripcion`) VALUES (NULL, '$nombre','$imagen','$Descripcion');";
    $objConexion->ejecutar($sql);
    header("location:portafolio.php");
}
 
if($_GET){
    $id=$_GET['borrar'];    
    $objConexion = new conexion(); 
    $imagen=$objConexion->consultar("SELECT imagen FROM `proyectos` WHERE id=".$id);

    unlink("imagenes/".$imagen[0]['imagen']);
    
    $sql="DELETE FROM `proyectos` WHERE `proyectos`.`id`=" .$id;
    $objConexion->ejecutar($sql);
    header("location:portafolio.php");
}

$objConexion = new conexion(); 
$proyectos=$objConexion->consultar("SELECT * FROM `proyectos`");

//print_r($proyectos);
?>

    </br>
    <div class="container">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
      <div class="card-header">
        Agregar nuevo proyecto
        </div>
        <div class="card-body">
           <form action="portafolio.php" method="post"encType="multipart/form-data">  
       
        Nombre del proyecto: <input required class="form-control" type="text" name="nombre" id="">
        <br/>
        
        Imagen del proyecto: <input required class="form-control" type="file" name="archivo" id="">
        <br/>
        Descripcion:
        <textarea required  class="form-control" name="Descripcion" rows="5" id=""></textarea>

        <br/>
        

        <input class="btn btn-success" type="submit" value="Enviar proyecto">
    </form>
        </div>
    </div>

        </div>
        <div class="col-md-6">
            <table class="table">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Imagen</th>
                    <th scope="col">Descripcion</th>
                    <th scope="col">acciones</th>

            
                </tr>
            </thead>
            <tbody> 
                <?php foreach($proyectos as $proyecto){   ?>
                    <tr>
                    <td><?php echo $proyecto ['id'];   ?></td>
                    <td><?php echo $proyecto ['nombre'] ;  ?></td>   
                    <td>
                    <img width="500" src="imagenes/<?php echo $proyecto ['imagen'];   ?>" alt="">

                    </td>
                    <td><?php echo $proyecto ['descripcion'];    ?></td>    
                    <td><a class="btn btn-danger"href="?borrar=<?php echo $proyecto['id']  ?>">Eliminar</a></td>
                    </tr>
                <?php }?>
                
            </tbody>
        </table>
    </div>

        </div>
  
  
<?php include("pie.php"); ?>