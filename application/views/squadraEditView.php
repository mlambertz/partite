
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="utf-8">
  <title>Inserimento squadre forti deboli </title>
  
	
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
	<div id="container">
	

	<nav class="navbar navbar-inverse">
  		<div class="container-fluid">
		<div class="navbar-header">
	  	<a  class="navbar-brand" href="./index.php?/welcome">Scommesse</a>
		</div>
		<ul class="nav navbar-nav">
				<li ><a href="./index.php?/Welcome" class="fa fa-home" aria-hidden="true" >&nbsp;Home</a></li>
				<li class="active" ><a href="./index.php?/Squadre" class="fa fa-list" aria-hidden="true">&nbsp;Sq.re  </a></li>
				<li><a href="./index.php?/Commenti "class="fa fa-list" aria-hidden="true" >&nbsp;Commenti</a></li>
				<li><a href="./index.php?/Analisi" class="fa fa-list" aria-hidden="true" >&nbsp;Analisi</a></li>
				<li><a href="./index.php?/Scommesse" class="fa fa-credit-card" aria-hidden="true" >&nbsp;Scommesse</a></li>
				<li><a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true"">&nbsp;In.to Quote</a></li>
			
				<li><a class="fa fa-balance-scale" aria-hidden="true"  href="./index.php?/welcome/BilanciamentoRiscio">&nbsp; B.mento</a></li>

				<li><a class="fa fa-wrench" aria-hidden="true"  href="./index.php?/welcome/tools">&nbsp; Tools</a></li> 

		</ul>

		
		<form class="navbar-form navbar-left"  >
	  <div class="form-group">
		<input type="text" class="form-control" id="SearchTeamDataSquadra"  placeholder="Search">
	  </div>
	  <button type="button" id="SearchTeamData" class="btn btn-default">Aggiorna</button>
		</form>
  		</div>
	</nav> 

	<!-- fine Barra di navigazione  -->



<ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="#">Home</a></li>
  <li class="breadcrumb-item ">Squadre- team</li>
  <li class="breadcrumb-item active">Squadre- Edit </li>
</ol>
		<div id="body">
			<h4>Squadre</h4>	
			<p> <a href="user_guide/">User Guide</a>.</p>
		</div>
			

		<!--  invio tutti i dati  -->
<form  method='POST' action='./index.php?/Squadre/insertSquadreDeboli/' > 


	<div class="form-group row">					
		<label for="inputEmail3" class="col-sm-2 col-form-label"> Tipologia della squadre:</label>
			<div class="col-sm-4">  
				<select  name="TipoSquadra">							
				<option value="perdente" >Perdente</option>
				<option value="vincente">Vincente</option>
				<option value="Non definita">Non definita(NON appare)</option>			
				</select>
			</div>
					
	</div>

	<br>

	<div class="form-group row">
		<label for="inputEmail3" class="col-sm-2 col-form-label"> Nome della Squadra</label>
			<div class="col-sm-4">
				<input type="text" placeholder="" id="squadra1" name="SquadraNome" class="form-control">
			</div>					
	</div>



	<div class="form-group row">					
		<label for="inputEmail3" class="col-sm-2 col-form-label"> Squadra Campionato</label>
			<div class="col-sm-10"><input type="text" placeholder="" id="squadra1" name="SquadraCampionato" class="form-control">
			</div>					
	</div>




	<div class="form-group row">					
		<label for="inputEmail3" class="col-sm-2 col-form-label"> Squadra Modulo</label>
			<div class="col-sm-10"><input type="text" placeholder="" id="squadra1" name="SquadraModulo" class="form-control">
			</div>					
	</div>




	<div class="form-group row">					
		<label for="inputEmail3" class="col-sm-2 col-form-label">  Codice Diretta it</label>
		<div class="col-sm-10"><input type="text" placeholder="" id="squadra1" name="SquadraCodDiretta" class="form-control">
	</div>
					
			</div>


<div class="form-group row">
					
					  <label for="inputEmail3" class="col-sm-2 col-form-label">  Squadra Valore</label>

				<div class="col-sm-10"><input type="numeric"  min=0 max=100 placeholder="Val squadra 0 100" id="squadra1" name="SquadraValore" class="form-control"></div>
					
			</div>


<div class="form-group row">
					
					  <label for="inputEmail3" class="col-sm-2 col-form-label">  Squadra Immagine</label>

				<div class="col-sm-10"><input type="text" placeholder="" id="squadra1" name="squadraImmagine" class="form-control"></div>
					
			</div>


<div class="form-group row">
					
					  <label for="inputEmail3" class="col-sm-2 col-form-label">  Commento</label>

				<div class="col-sm-10"><TEXTAREA NAME='squadra_note' ROWS='10' COLS='100' WRAP='OFF'></TEXTAREA></div>
					
			</div>

            

			
			<input class="btn btn-primary"  type='reset' value='Reset'></input >	 	 	 
					       <button type="submit" class="btn btn-primary">Aggiorna</button></div>
		
     </form>

     <!-- fine   invio tutti i dati  -->
    <div align="center">       Squadre gia inserite      <?php echo $numero; ?>
   <?php echo $squadre; ?></div>
   
   	<!-- Dialog history team -->
		
		<div id="HistoryTeam" hidden="false" title="Lista Storico "> 
	
			<table id="TableRisutatiTeam" ></table>
		
				
		</div>
		<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
	</div>
   <link rel="stylesheet" href="./libs/jquery/jquery-ui.css">
<!--   <link rel="stylesheet" href="/resources/demos/style.css">
 -->  <script src="./libs/jquery/jquery-1.12.4.js"></script>
  <script src="./libs/jquery/jquery-ui.js"></script>
	
</html> 