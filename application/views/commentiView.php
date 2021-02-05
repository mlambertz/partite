<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>SGS - Commenti</title>
	
  	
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


		<!-- Barra di navigazione  -->
	
	<nav class="navbar navbar-inverse">
  		<div class="container-fluid">
		<div class="navbar-header">
	  	<span class="navbar-brand" href="./index.php?/welcome">Scommesse  </span >
		</div>
		<ul class="nav navbar-nav">
				<li ><a href="./index.php?/Welcome" class="fa fa-home" aria-hidden="true" >&nbsp;Home</a></li>


	<li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle fa fa-table" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Squadre
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
       <a href="./index.php?/Commenti"class="fa fa-table dropdown-item " aria-hidden="true" >&nbsp;Commenti</a>


       <a href="./index.php?/Analisi" class="dropdown-item  fa fa-table " aria-hidden="true" >&nbsp;Analisi</a>
          <div class="dropdown-divider"></div>
         <a href="./index.php?/Squadre" class="dropdown-item fa fa-table" aria-hidden="true">&nbsp;Squadre  </a>

         <a href="./index.php?/Risultati" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati</a>

           <a href="https://www.diretta.it/serie-b/risultati/" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Serie B</a>


        </div>
      </li>
			

				<li ><a href="./index.php?/Scommesse" class="fa fa-credit-card" aria-hidden="true" >&nbsp;Scommesse</a></li>
				<li  ><a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true">&nbsp;In.to Dati</a></li>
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
  <li class="breadcrumb-item"><a href="#">Home</a></li>
  <li class="breadcrumb-item active">Commenti</li>
</ol>
			<div id="body">
			<h4>Commenti</h4>
					<ul>
						<li><a href="http://www.diretta.it" class="fa fa-link" aria-hidden="true" target="_blank">&nbsp;Diretta it </a></li>
				<li><a href="https://www.stanleybet.it/sport.jsp"   class="fa fa-link" target="_blank">&nbsp;Stanley Bet </a></li>
				</ul>
			
	
		<code>
		<table>
			
			<tr><td>Valore </td><td>Segno </td></tr>


	
<tr> <td>1	 </td>  <td>Super Vittoria</td></tr>
<tr> <td>1,3</td>  	 <td>Segno 1-1-x</td></tr>
<tr> <td>1,9</td>  	 <td>Segno 1-x</td></tr>
<tr> <td>2,1</td>  	 <td>Segno 1-2</td></tr>
<tr> <td>4	 </td>  <td>Segno X-X </td></tr>
<tr> <td>5	 </td>  <td>segno X-2 </td></tr>


		</table>
			

		</code>
	<!--Calendario-->
			<div class="calendar">	<?php echo $calendar; ?></div>
			<p> <a class="btn btn-primary" href="./index.php?/commenti/new">Nuovo Commenti</a>  </p>


		

			
		</div>

		<div>		
			<h3><?php echo $Commentitesto; ?></h3>
			
			<code><?php echo $Commenti; ?> </code>	

		</div>

		

		<!-- Dialog history team -->
		
		<div id="HistoryTeam" hidden="false" title="Lista Storico "> 
	

			<table id="TableRisutatiTeam" ></table>
		
				
		</div>



<div>		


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
$('#tablecommenti').DataTable( { "pageLength": 50});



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
		
		var va = $("#SearchTeamDataSquadra" ).val(); 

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
</html> 