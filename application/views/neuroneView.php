<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Software Gestione Scommesse</title>
	
	
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./libs/jquery/3.2.1/jquery.min.js"></script> 
<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="./awesome/css/font-awesome.min.css"> 
<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

<link rel="stylesheet" type="text/css" href="css.css">

<style type="text/css">

		
		.white {
			font-family: 'Alef', sans-serif;
			font-size: 15px;
			background-color: white ;
		}
		.TotaleVincita {
			color: red ;
			font-size: 15px ;
		}
		.lightgrey {
			
			font-family: 'Alef', sans-serif;
			font-size: 15px;
			background-color: lightgrey;
		}
		.evidenzia {
			background: #e9e9e9;
			/* font-family: comic; */
			color: black;
			width: auto;
			border: red;
			border: ;
			padding: 14px;
			/* margin-left: 10px; */
			font-size: 15px;
		}
		.red {
			background: red;
			color: yellow;
		}
		p.footer {
			text-align: right;
			font-size: 11px;
			border-top: 1px solid #D0D0D0;
			line-height: 32px;
			padding: 0 10px 0 10px;
			margin: 20px 0 0 0;
		}
		#container {

			color: #333333;
			margin: 10px;
			border: 1px solid #D0D0D0;
			box-shadow: 0 0 8px #D0D0D0;
		}
		.evi {
			background:#F9F609;
			/*background: #72ff00; */
			color: black;

		}
		#NoGolSbagliato {
			background:red ;
			/*background: #72ff00; */
			color: black;
			
		}
		#NoGolGiusto {
			background:green;
			/*background: #72ff00; */
			color: black;
			
		}
</style>
</head>
<body>					<h1>Vecchia versione </h1>

	<div id="container">
		
		<nav class="navbar navbar-inverse">
			<div class="container-fluid">
				<div class="navbar-header">
					<a  class="navbar-brand" href="./index.php?/welcome">Scommesse</a>
				</div>
				<ul class="nav navbar-nav">
					<li  ><a href="./index.php?/Welcome" class="fa fa-home" aria-hidden="true" >&nbsp;Home</a></li>
					<li ><a href="./index.php?/Squadre" class="fa fa-list" aria-hidden="true">&nbsp;Squadre  </a></li>
					<li><a href="./index.php?/Commenti "class="fa fa-list" aria-hidden="true" >&nbsp;Commenti</a></li>
					<li class="active"><a href="./index.php?/Analisi" class="fa fa-list" aria-hidden="true" >&nbsp;Analisi</a></li>
					<li><a href="./index.php?/Scommesse" class="fa fa-credit-card" aria-hidden="true" >&nbsp;Scommesse</a></li>
					<li><a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true"">&nbsp;In.to Quote</a></li>
					
					<li><a class="fa fa-balance-scale" aria-hidden="true"  href="./index.php?/welcome/BilanciamentoRiscio">&nbsp; B.mento</a></li>
					<!-- 	<li><a class="fa fa-wrench" aria-hidden="true"  href="./index.php?/welcome/tools">&nbsp; Strumenti</a></li> -->
				</ul>
				
				<form class="navbar-form navbar-left"  >
					<div class="form-group">
						<input type="text" class="form-control" id="SearchTeamDataSquadra"  placeholder="Search">
					</div>
					<button type="button" id="SearchTeamData" class="btn btn-default">Cerca</button>
				</form>
			</div>
		</nav>
		<ol class="breadcrumb">
			<li class="breadcrumb-item"><a href="#">Home</a></li>
			<li class="breadcrumb-item active">Analisi</li>
		</ol>
		<div id="body">
			<h4>Risultati partite</h4>


			<!--Calendario-->
			<div class="calendar">	<?php echo $calendar; ?></div>
			
		</code>
		<br>
		
	</div>
	
	<div>
		<ul>
			<li><a href="http://www.diretta.it" class="fa fa-link" aria-hidden="true" target="_blank">&nbsp;Diretta it </a></li>
			<li><a href="https://www.stanleybet.it/sport.jsp"   class="fa fa-link" target="_blank">&nbsp;Stanley Bet </a></li>
			<li><a href="https://www.diretta.it/calcio/italia/serie-a/">Serie A </a> </li>
			<li><a href="https://www.diretta.it/calcio/italia/serie-b/">Serie B </a> </li> 
		</ul>
		<form  id="search" action="./index.php?/Analisi/" method="POST">
			Ricerca , evento , partita 	<input type="text" name="like"  id="searchtext" length=20></input>
			Filtra elementi<select name="like">
				
				<option value="">Tutti</option>
				<option value="ITALIA 0 I DIVISIONE">Serie A </option>
				<option value="ITALIA 0 II DIVISIONE">Serie B </option>
				<option value="GERMANIA 0 I DIVISIONE">Germania</option>
				<option value="SPAGNA 0 I DIVISIONE">Spagna Liga</option>
				<option value="FRANCIA 0 I DIVISIONE">Francia liga</option>
				<option value="EUROPA 0 CHAMPIONS LEAGUE">Champion Legue</option>
				<option value="EUROPA 0 EUROPA LEAGUE">Europa Leage</option>
				<option value="AUSTRIA 0 I DIVISIONE">Austria Leage</option>
				<option value="MONDO 0QUALIFICAZIONI MONDIAL">Mondo qualf</option>
				<option value="assenti">Mancanti</option>
				
				
			</select>
			
			<input type="submit" name=""   length=20>
		</br>
		<input type="reset" name=""   length=20>
	</form>
	<h3><?php echo $neu ; ?></h3>
	
	<code><?php echo $Commenti; ?> </code>	
</div>
<div>		
	<!-- Dialog Forti debogli -->
	<div id="commento" hidden="false" title="Tuo commento personale">
		<form  id="FormCommenti" >
			<input type="hidden" id="idanalisi" name="idanalisi" value="" >
			
			<div class="form-group row">
				
				<div class="col-sm-10">
					<input type="hidden" class="form-control"  id="commentoid" name="id" > 
				</div>
				
			</div>
			<div class="form-group row">			
				<label for="commentoTesto" class="col-sm-2 col-form-label">Commento</label>
				<div class="col-sm-10"> <input type="text" id="commentoTesto" value="" name="commento" class="form-control"></div>
				
			</div>
			<div class="form-group row">
				
				<label for="inputEmail3" class="col-sm-2 col-form-label">Valore</label>
				<div class="col-sm-10"><input type="number" placeholder="" id="commentovaloreTesto" name="valore" class="form-control"></div>
				
			</div>
			<div class="form-group row">
				
				<label for="inputEmail3" class="col-sm-2 col-form-label">Match</label>
				<div class="col-sm-10"> <input type="text" id="commentodireta" name="CmtDirettaLnk" placeholder="Linkdiretta.it" class="form-control" >					</div>
				<a id="commentodiretaLink"   href="" target="_blank"><i class="fa fa-anchor" aria-hidden="true"></i>link	</a> 
			</div>
			
			
			<div class="form-group row">
				
				<label for="inputEmail3" class="col-sm-2 col-form-label">Segno</label>
				<div class="col-sm-10"><input type="text"  placeholder="" id="segno" name="segno" class="form-control"></div>
				
			</div>
			<div class="form-group row">
				
				<label for="inputEmail3" class="col-sm-2 col-form-label">Val squ1</label>
				<div class="col-sm-10"><input type="text" placeholder="" id="squadra1" name="squadra1" class="form-control"></div>
				
			</div>
			<div class="form-group row">
				
				<label for="inputEmail3" class="col-sm-2 col-form-label">val sq2</label>
				<div class="col-sm-10"><input type="text" placeholder="" id="squadra2" name="squadra2" class="form-control"></div>
				
			</div>
			
			<button id="CancellaComment" mk="" >Elimina Nota</button> 
			
			<input type="button" id="btn_submit" value="Aggiorna">
			<div id="divAlert"  class="alert alert-danger" >
				<strong>Danger!</strong> <span id="divAlertTxt">comment xxx cancellato</span> .
			</div>
		</form>
	</div>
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
<link rel="stylesheet" href="./libs/datatable/jquery.dataTables.min.css">
<script>
	$( function() {
//  	$( ".delentries" ).append( "<i class="fa fa-trash" aria-hidden="true"></i>" );
	 //$("a['Elimina']").append('fff<i class="fa fa-trash" aria-hidden="true"></i>'); 
//$('a#a_tbnotesverbergen').text('');
//$("#coglione").html("<i class='fa fa-trash' aria-hidden='true'></i>"); 
/*
$('#tableRisultati').DataTable({ "pageLength": 100 ,
        "order": [[ 1, "asc" ]],
    
"search": {
    "regex": true
  }
} );
*/
$("#SearchTeamDataSquadra" ).bind("paste", function(e){
    // access the clipboard using the api
    var pastedData = e.originalEvent.clipboardData.getData('text');    
		//var va = 'roma';
		$.get("./index.php?/welcome/ajax_squadra/?",{squadra: pastedData}, function(result){
				//mk console.log(" coomento >" + result  );
							// converte da jason a ogetto jquery
							
							$("#TableRisutatiTeam").html(result);
					   // updateListing(data[x]);
					} ); 
		
		
		
		
				//    $("span").html(result);
				
				$( "#HistoryTeam" ).dialog( "open" );
				
			} );
// tasto f1
$("input#save").click(function(){
	console.log('input');
	
//var dati = $("#FormCommenti").serialize(); //recupera tutti i valori del form automaticamente
//form invio dati post ajax
//questo alert potete levarlo, serve solo per farvi capire come vengono passati i dati
//mk console.log(dati);
var va = $(this).attr("mk");
	 	//"numero sq1"
	 	
	 	var s1 ="#"+ va+"sq1";
	 	var s2 = "#"+va + "sq2" ;
	 	var psq1 = $(s1).val();
	 	var psq2 = $(s2).val();
	 	$.post("./index.php?/analisi/insert_risultati", {sq1:psq1 , sq2:psq2 , id:va }, function(result){
	 		
	 		console.log(" coomento >" + result  );
		    	            // converte da jason a ogetto jquery

		    	            
		    	            msg = "elemento inserito  "+va  ;
				//$("#divAlertTxt").html(msg);
				$("input[mk='"+va+"']").toggleClass("red")	;
				console.log( msg);
			});
	 	
	 	
});//bottone click
$('evento' ).on( "dblclick", function()  {
	var va = $(this).attr("mk");
	var ajaxtxt = "./index.php?/welcome/ajax_remove?"+va ;
			//invio
			$.ajax({
				type: "GET",
				url: "./index.php?/welcome/ajax_remove?",
				data: va,
	//dataType: "js",
	success: function(msg)
	{
		console.info('cancellato '+msg);
		$("span[mk='"+msg+"']").append(' deleted ');  

	},
	error: function()
	{
		alert("Chiamata fallita, si prega di riprovare...");
	}
	
});//ajax
/*
		var ajaxtxt = "./index.php?/welcome/ajax_remove?"+va ;
			$.get(ajaxtxt, function(result){		    
		  //   	var txt = va.split("&");   // i due fied id e segno
		  //   	var txt2  = txt[0].split("=");
			// //mk console.log("valore1 " + txt2[1]);
		  //   	var msg = "elemento inserito "+ txt2[1];
		  //   				//$("#divAlertTxt").html(msg);
							console.info('cancellato '+result);
				 $("span[mk='"+result+"']").append(' deleted ');         
				//    $("span").html(result);
			});
			*/
			
		});
$( "#ModalWindow1" ).on( "click", function() {
	
	$( "#FortiDeboli" ).dialog( "open" ); 
});
$( "#ModalWindow2" ).on( "click", function() {
	
	$( "#FortiDeboli" ).dialog( "open" ); 
}
);
$( "#ModalWindow" ).on( "click", function() {
    	//mk console.log("ci seiiiii");
    	$( "#Eventi" ).dialog( "open" );
    }
    );
   /* init all inizio del caricamento dell pagina carica tutti icommenti e  tutti i 
	
   */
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

		va.trimLeft();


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

} );
</script>
</html> 