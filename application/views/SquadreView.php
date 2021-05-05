<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
  
  <meta charset="utf-8">
<title>Inserimento Squadre </title>

	
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./libs/jquery/3.2.1/jquery.min.js"></script> 
<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="./awesome/css/font-awesome.min.css"> 
<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

<link rel="stylesheet" type="text/css" href="css.css">

	
</head>
<body>
	<div id="container">

		<!-- Barra di navigazione  -->

	<nav class="navbar navbar-inverse">
			<div class="container-fluid">
  			<div class="navbar-header"><span   class="navbar-brand" >Scommesse</span></div>
      			<ul class="nav navbar-nav">
          			<li ><a href="./index.php?/Welcome" class="fa fa-home" aria-hidden="true" >&nbsp;Home</a></li>

          			<li  class="nav-item dropdown">
              			<a class="nav-link dropdown-toggle fa fa-table" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Squadre</a>
                			<div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    			<a href="./index.php?/Commenti" class="fa fa-table dropdown-item " aria-hidden="true" >&nbsp;Commenti</a>
                    			<a href="./index.php?/Analisi" class="dropdown-item  fa fa-table " aria-hidden="true" >&nbsp;Analisi</a>
                    			<div class="dropdown-divider"></div>
                    			<a href="./index.php?/Squadre" class="dropdown-item fa fa-table" aria-hidden="true">&nbsp;Squadre  </a>
                    			<a href="./index.php?/Risultati" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati</a>
                    			<a href="https://www.diretta.it/serie-b/risultati/" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Serie B</a>
                    			<a href="https://www.diretta.it/serie-a/risultati/" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Serie A</a>
            			   </div>
          			</li>

          				<li><a href="./index.php?/Scommesse" class="fa fa-credit-card" aria-hidden="true" >&nbsp;Scommesse</a></li>
          				<li><a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true">&nbsp;In.to Quote</a></li>
          				<li><a class="fa fa-list" aria-hidden="true"  href="./index.php?/welcome/risInsert">&nbsp;In.to Risultati</a></li>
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

<ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="./index.php?/Welcome">Home</a></li>
  <li class="breadcrumb-item active">Squadre- team</li>
</ol>
		
<div id="body">
	<h4>Squadre</h4>
		<h6>
		Questa tabella sono le squadre che in contesto internazionale hanno un nome diverso
		Monaco citta di Monaco in Francia e non Bayer Monaco <br>

		Questo tipo esempio ma c e ne sono altre in Italia  Chievo Verona e Hella Verona. <br>			
		</h6>
	<!--Calendario-->		
			



<div id="tabs" role="tablist">
  <ul>
    <li><a class="nav-item nav-link " href="#tabs-1">Squadre</a></li>
    <li><a class="nav-item nav-link " href="#tabs-2">Inserisci Squadra</a></li>  

    <li><a class="nav-item nav-link " href="#tabs-3">Sq SeriaA</a></li>
    <li><a class="nav-item nav-link " href="#tabs-4">Sq SerieB</a></li>
    <li><a class="nav-item nav-link " href="#tabs-5">Svezia</a></li>
    <li><a class="nav-item nav-link " href="#tabs-8">Japan1</a></li>


    <li><a class="nav-item nav-link " href="#tabs-6">Top Team</a></li>  
    <li><a class="nav-item nav-link " href="#tabs-7">Top over 25 </a></li>  


  </ul>



 
  <div id="tabs-1">
      <div>   
        
          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite      <?php echo $numero; ?>
        <?php echo $squadre; ?></div>


      </div>
  </div>

  <div id="tabs-2">  <!-- primo tab dei tabs -->
      <div>   
       <div class="container">
       	<!--  invio tutti i dati  -->
       	<form  method='POST' action='./index.php?/Squadre/insertSquadreDeboli/' > 

       		<div class="form-group row">

       			<label for="inputEmail3" class="col-sm-2 col-form-label"> Tipologia della squadre:</label>

       			<div class="col-sm-10"> 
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

       			<div class="col-sm-10"><input type="text" placeholder="" id="squadra1" name="SquadraNome" class="form-control"></div>

       		</div>
       		<div class="form-group row">

       			<label for="inputEmail3" class="col-sm-2 col-form-label"> Squadra Campionato</label>

       			<div class="col-sm-10">
       				<select id="squadra1" name="SquadraCampionato" class="form-control">

       					<?php  echo $tipologia_squadre; ?>

       				</select>				

       			</div>
       		</div>



       		<div class="form-group row">

       			<label for="inputEmail3" class="col-sm-2 col-form-label">  Codice Diretta it</label>

       			<div class="col-sm-10"><input type="text" placeholder="" id="squadra1" name="SquadraCodDiretta" class="form-control"></div>

       		</div>


       		<div class="form-group row">

       			<label for="inputEmail3" class="col-sm-2 col-form-label">  Squadra Valore</label>

       			<div class="col-sm-10"><input type="numeric" placeholder="" id="squadra1" name="SquadraValore" class="form-control"></div>

       		</div>


       		<div class="form-group row">

       			<label for="inputEmail3" class="col-sm-2 col-form-label">  Squadra Immagine</label>

       			<div class="col-sm-10"><input type="text" placeholder="" id="squadra1" name="squadraImmagine" class="form-control"></div>

       		</div>


       		<div class="form-group row">

       			<label for="inputEmail3" class="col-sm-2 col-form-label">  Commento</label>

       			<div class="col-sm-10"><TEXTAREA NAME='squadra_note' ROWS='10' COLS='100' WRAP='OFF'></TEXTAREA></div>

       		</div>
       		<div class="form-group row">					
       			<label for="inputEmail3" class="col-sm-2 col-form-label"> Squadra Modulo</label>
       			<div class="col-sm-10">
       				<select type="text" placeholder="" id="squadra1" name="SquadraModulo" class="form-control">
       					<option>4-3-3</option>
       					<option>4-3-2-1</option>
       					<option>2-2-4</option>
                <option>5-4-1</option>
                    
       				</select>
       				<option>
       				</div>					
       			</div>
       			<div class="form-group row">
       				<button type='reset' value='Reset' class="btn btn-default">	Cancella	 </button>
       				<button type="submit" value="" class="btn btn-primary">Inserisci</button>
       			</div>		
       		</form>
       	</div>	



      </div>
  </div><!--Fine del  tab 2 -->





  
  <div id="tabs-3">
      <div>   
        <img 
          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite      <?php echo $numeroSquadreA; ?><br>
        <?php echo $squadreA; ?>
          
        </div>


      </div>
  </div>

  
  <div id="tabs-4">
      <div>           
          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite      Serie B : <?php echo $numeroSquadreB; ?>       <br>

                   <?php echo $squadreSerieB; ?>
                     
        </div>

      </div>
  </div>

  
  
  <div id="tabs-5">
      <div>   
        
          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite      <?php echo $numeroSvezia; ?>
        <?php echo $squadreSvezia; ?></div>


      </div>
  </div>


  <div id="tabs-6">
      <div>   
        Questa tabella creata con una 'Vista' -> View  del database,  delle squadre <b> Top Team</b>, viene generata tutte le volte dal comando di procedura database,START  quello che si trova in Tools
        e viene cancellata e ricreata ogni volta.
        <br>

      <p>  La voce che sta sotto a Last5  indica i Punti che sono stati vinti nelle ultime 5 competizioni  se sono 5 vittorie di seguito
          
           abbiamo il massimo  5vitttore per 3 punti = 15 punti, quindi il Massimo per 10 competizioni 3 * 10 partite=30 punti.
          <!-- fine   invio tutti i dati  -->       

        </p> <div >       Squadre gia inserite      Top Team
        <?php echo $TopTeam; ?></div>


      </div>
  </div>



  <div id="tabs-7">
      <div>   
        Questa tabella creata con una 'Vista' -> View  del database,  delle squadre <b> Top over25 </b>, viene generata tutte le volte dal comando di procedura database,START  quello che si trova in Tools
        e viene cancellata e ricreata ogni volta.
        <br>

      <p>  La voce che sta sotto a Last5  indica i Punti che sono stati vinti nelle ultime 5 competizioni  se sono 5 vittorie di seguito
          
           abbiamo il massimo  5vitttore per 3 punti = 15 punti, quindi il Massimo per 10 competizioni 3 * 10 partite=30 punti.
          <!-- fine   invio tutti i dati  -->       

        </p> <div >       Squadre gia inserite      Top Team
        <?php echo $TopOver25; ?></div>


      </div>
  </div>


  
  <div id="tabs-8">
      <div>   
        
          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite      <?php echo $squadreSerieJ1; ?>
        <?php echo $numeroSquadreJ1; ?></div>


      </div>
  </div>




</div> <!-- fine della tab   per i  -->










     <a href="https://www.diretta.it/classifiche/UqQ8LECO/WOO1nDO2/#table;overall" target="_blank" >Lista squadre inglesi </a>



   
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
 <script src="./libs/datatable/jquery.dataTables.min.js"></script>
	 <script>
  $( function() {
  
    $(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
$(".edit").html("<i class='fa fa-pencil-square-o' aria-hidden='true'></i>");
// init datatable  do si
$('#tableSquadre').DataTable( { "pageLength": 25});


	$( "#HistoryTeam").dialog({
	  autoOpen: false,
	  width: 700,
		height: 500,
		modal: false ,
	  show: {
		effect: "blind",
		duration: 250
	  },
	  hide: {
		effect: "explode",
		duration: 250
	  }
	});
 $( "#SearchTeamData" ).on( "click", function() {
		//mk console.log("ci seiiiii22");
//./index.php?/welcome/ajax_squadra
		//invio
		var va = $("#SearchTeamDataSquadra" ).val(); 
		//var va = 'roma';
					$.get("./index.php?/welcome/ajax_squadra/?",{squadra: va}, function(result){
				//mk console.log(" coomento >" + result  );
							// converte da jason a ogetto jquery
						
							$("#TableRisutatiTeam").html(result);
					   // updateListing(data[x]);
					} ); 
					
			   
						
					
				//    $("span").html(result);
			
 	$( "#HistoryTeam" ).dialog( "open" );
 
});
});
  </script>

  <script>
  	$( function() {
  		$( "#tabs" ).tabs();
  	} );
  </script>
</html> 