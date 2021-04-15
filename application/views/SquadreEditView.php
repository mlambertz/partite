
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example8888</title>
  <meta charset="utf-8">
  
	
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./libs/jquery/3.2.1/jquery.min.js"></script> 
<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="./awesome/css/font-awesome.min.css"> 
<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

<link rel="stylesheet" type="text/css" href="css.css">
<style type="text/css">

	
	</style>


</head>



	<body> 
<div class="container">


<!-- Barra di navigazione  -->
	
	<nav class="navbar navbar-inverse">
  		<div class="container-fluid">
		<div class="navbar-header">
	  	<a  class="navbar-brand" href="./index.php?/welcome">Scommesse</a>
		</div>
		<ul class="nav navbar-nav">
				<li  ><a href="./index.php?/Welcome" class="fa fa-home" aria-hidden="true" >&nbsp;Home</a></li>
				<li class="active"><a href="./index.php?/Squadre" class="fa fa-list" aria-hidden="true">&nbsp;Squadre  </a></li>
				<li><a href="./index.php?/Commenti "class="fa fa-list" aria-hidden="true" >&nbsp;Commenti</a></li>
				<li><a href="./index.php?/Scommesse" class="fa fa-credit-card" aria-hidden="true" >&nbsp;Scommesse</a></li>
				<li><a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true"">&nbsp;In.to Quote</a></li>
				<li><a class="fa fa-balance-scale" aria-hidden="true"  href="./index.php?/welcome/BilanciamentoRiscio">&nbsp; B.mento</a></li>

				<li><a class="fa fa-wrench" aria-hidden="true"  href="./index.php?/welcome/tools">&nbsp; Strumenti</a></li>

		</ul>

		
		<form class="navbar-form navbar-left"  >
	  <div class="form-group">
		<input type="text" class="form-control" id="SearchTeamDataSquadra"  placeholder="Search">
	  </div>
	  <button type="button" id="SearchTeamData" class="btn btn-default">Cerca</button>
		</form>
  		</div>
	</nav>










	<!-- fine Barra di navigazione  -->

  <h3>Modifica elementi Squadre </h3>
  <p>Squadre Edit.</p>
</div>
<div class="container">

	<form  method='post' action='./index.php?/Squadre/save_update/' > 

    <?php echo validation_errors(); ?>

	<?php echo form_open('Squadre/save_update'); ?>

  
         <div class="form-group"><label>id</label> <input type="text" class="form-control"  name="id" value="<?php echo $idnew_table; ?>" ></div>


        <div class="form-group"><label>Squadra Nome</label> <input type="text" class="form-control"  name="squadra_nome" value="<?php echo $squadra_nome; ?>" >
        </div>
  
        <div class="form-group">
        	<label>Campionato Squadra</label><input type="text" class="form-control"  name="SquadraCampionato" value="<?php echo $squadra_campionato; ?>">

        </div>
  
        <div class="form-group"><label>Note:</label><input type="text" class="form-control"  name="squadra_note" value="<?php echo $squadra_note; ?>"></div>
  
        <div class="form-group"><label>Squadra:</label><input type="text" class="form-control"  name="squadra" value="<?php echo $squadra; ?>"></div>
  
        <div class="form-group"><label>Valore squadra</label><input type="number" min=-100 max=100 step=10 class="form-control"  name="squadra_valore" value="<?php echo $squadra_valore; ?>"> </div>
  
        <div class="form-group">
        	<label>Codice diretta it </label><input type="text" class="form-control"  name="SquadraCodDiretta" value="<?php echo $cod_diretta_it; ?>"> </div>
  
        <div class="form-group"><label>Squadra Scommessa></label><input type="text" class="form-control"  name="squadraScommessa" value="<?php echo $squadra_nome; ?>"> </div>
  
       <div class="form-group"><label>Tipologia Squadra </label><input type="text" class="form-control"  name="TipoSquadra" value="<?php echo $TipologiaSquadra; ?>"> </div>



       <div class="form-group"><label>Modulo Squadra </label>

       	
       	<input type="text" class="form-control"  name="squadra_modulo" value="<?php echo $squadra_modulo; ?>"> </div>



<div class="form-group">
					
	 <label for="inputEmail3" > Squadra Immagine</label>

	<input type="text" placeholder="immagine della squadra" id="squadra1" name="squadraImmagine" class="form-control" value="<?php echo $SquadraImmagine; ?>">	


			</div>


			<input type='reset' class="btn btn-primary" value='Reset'></input >	 	 	 
	
				       <button type="submit" class="btn btn-primary">Aggiorna</button>
		
			</form>
				       </div>


	</body> 
</html> 