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



</style>
</head>
<body>
	<div id="container">



		<!-- Barra di navigazione  -->

		<nav class="navbar navbar-inverse">
			<div class="container-fluid">
				<div class="navbar-header">
					<a  class="navbar-brand" href="./index.php?/welcome">Scommesse</a>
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
  <a href="https://www.diretta.it/serie-a/risultati/" class="dropdown-item fa fa-table" aria-hidden="true" >&nbsp;Risultati Serie A</a>

		</div>
	  </li>
			


					<li class="active"><a href="./index.php?/Scommesse" class="fa fa-credit-card" aria-hidden="true" >&nbsp;Scommesse</a></li>
					<li  ><a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true">&nbsp;In.to Quote</a></li>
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
			<li class="breadcrumb-item">Analisi</li>
			<li class="breadcrumb-item active">Scommesse</li>
		</ol>
		<div id="body">
			<!--Calendario-->
			
			
<a href="./index.php?/Scommesse/?like=passato" class="btn btn-primary">Eventi: passati</a> 


<a href="./index.php?/Scommesse/?like=ieri" class="btn btn-primary">Eventi: Ieri</a> 
<a href="./index.php?/scommesse/?like=scommesse&limit=12" class="btn btn-primary">Eventi: 12</a> <br>




			Sono eventi passati e analizzati in automatico dal programma con una data dall' inizio del campionato, circa Settembre ad un giorno prima
		

<p>
	
	REGOLA 1<br>
	La regola [1] uno è relativa al fatto che l elemento X e al di sotto di 3 punti , questo di solito è indice di pareggio. O squadre che ormai hanno ottenuto i punti necessari e non fanno grosse  vittorie e scontri. Stanley Bet mette dei valori quando è certa del pareggio. Su  tre eventi, forse più il  pareggio ha dato questo risultato.


</p>

<p>
	
	REGOLA 2<br>
	La regola [2] uno è relativa al fatto che l elemento X e al di sotto di 3 punti , questo di solito è indice di pareggio. O squadre che ormai hanno ottenuto i punti necessari e non fanno grosse  vittorie e scontri. Stanley Bet mette dei valori quando è certa del pareggio. Su  tre eventi, forse più il  pareggio ha dato questo risultato.


</p>
<p>	
	REGOLA 3<br>
	con sq1 maggiore 4 e segno 2 minore di 1.81
	La regola [2] uno è relativa al fatto che l elemento X e al di sotto di 3 punti , questo di solito è indice di pareggio. O squadre che ormai hanno ottenuto i punti necessari e non fanno grosse  vittorie e scontri. Stanley Bet mette dei valori quando è certa del pareggio. Su  tre eventi, forse più il  pareggio ha dato questo risultato.
</p>



<div id="GraficoChartjs" hidden="true" title="Grafico"> 

<div style="width:60%">
		<canvas id="canvas"></canvas>
	</div>
	<div id="MenuLaterale">doppio Click per eseguire<br>
		<button id="addDataset">Aggiungi Squadra</button>
		<button id="removeDataset">Rimuovi Squadra</button>
		<button id="addData">Aggiungi Campi </button>
		<button id="removeData">Rimuovi Campi</button>
		<input type="text" id="htmlSqA" value="Lazio" >
		<input type="text" id="htmlSqB" value="Roma">
		<input type="text" id="htmlSqC" value="Atalanta"> 
		<input type="text" id="htmlSqD" value="Atalanta"> 

	</div>



</div>


<button>	<GraficButton>Grafico</GraficButton> 	</button><input type="text"  id="UltimiScontri"></input>

			
			<code>
				<a href="./index.php?/Scommesse/?like=tutti">Tutti</a> <br>

				Registra i risultati dentro al <b>database</b> con il codice del evento stesso automatico 1 , 2 , x,</code>




			</div>

			<table id="squadreScelte"   width="100%"><tr><td>No data </td><tr></table> 

	<form  id="search" action="./index.php?/Scommesse/" method="POST">


					Ricerca , evento , partita 	<input type="text" name="like"  id="searchtext" length=20>
					<input class="btn btn-primary" type="submit" name=""   length=20>
				<br>
				<input class="btn btn-primary" type="reset" name=""   length=20>
			</form>
			Nascondi conne che non servono 
			<a class="toggle-vis" data-column="3">1 </a>
			<a class="toggle-vis" data-column="4">x</a>
			<a class="toggle-vis" data-column="5">2</a>
			<a class="toggle-vis" data-column="6">No Goal </a>
			<a class="toggle-vis" data-column="7">Goal</a>
			<a class="toggle-vis" data-column="8">Over25</a>
			<a class="toggle-vis" data-column="9">Under25</a>
			<a class="toggle-vis" data-column="10">DCX1</a>
			<a class="toggle-vis" data-column="11">DX2</a>
			<a class="toggle-vis" data-column="12">DC12</a>


			<br>
			<a id="AbilitaDataTable" class="btn btn-primary">Abilita Magic data table</a>



			<h3><?php echo $Scommessetesto; ?></h3>
			


			<?php echo $Scommesse; ?> 	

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
						<div class="col-sm-10"> <input type="text" name="CmtDirettaLnk" id="commentodireta" name="CmtDirettaLnk" placeholder="Linkdiretta.it" class="form-control" >					</div>
						<a id="commentodiretaLink"  href="" target="_blank"><i class="fa fa-anchor" aria-hidden="true"></i>link	</a> 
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
			</div> <!--fine commenti -->
			<!-- Dialog history team -->

			<div id="HistoryTeam" hidden="false" title="Lista Storico"> 

				<table id="TableRisutatiTeam" ></table>

				
			</div>
			<div>		
				<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
			</div>

<!--   <link rel="stylesheet" href="/resources/demos/style.css">
-->  

 <link rel="stylesheet" href="./libs/jquery-ui/jquery-ui.css">
    <script src="./libs/jquery-ui/jquery-ui.js"></script>
 
<link rel="stylesheet" href="./libs/datatable/jquery.dataTables.min.css">

<script src="./libs/datatable/jquery.dataTables.min.js"></script>


<script>
$( function() {



		//  	$( ".delentries" ).append( "<i class="fa fa-trash" aria-hidden="true"></i>" );
			 //$("a['Elimina']").append('fff<i class="fa fa-trash" aria-hidden="true"></i>'); 
		//$('a#a_tbnotesverbergen').text('');
		//$("#coglione").html("<i class='fa fa-trash' aria-hidden='true'></i>"); 
		$(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
		$(".edit").html("<i class='fa fa-pencil-square-o' aria-hidden='true'></i>");
		// tutte le dialogon init
		//$("span").html("<i class='fa fa-trash' aria-hidden='true'></i>");
		$( "#conferma" ).dialog({
			autoOpen: false,
			top:500,
			width: 400,
			height: 450,
			modal: false ,
			show: {
				effect: "blind",
				duration: 500
			},
			hide: {
				effect: "explode",
				duration: 1000
			}
		});
		$( "#commento" ).dialog({
			autoOpen: false,
			top:500,
			width: 400,
			height: 500,
			modal: false ,
			show: {
				effect: "blind",
				duration: 100
			},
			hide: {
				effect: "explode",
				duration: 250
			}
		});
		$( "#Eventi" ).dialog({
			autoOpen: false,
			width: 1200,
			height: 700,
			modal: false ,
			show: {
				effect: "blind",
				duration: 500
			},
			hide: {
				effect: "explode",
				duration: 500
			}
		});
		$( "#FortiDeboli" ).dialog({
			autoOpen: false,
			width: 900,
			height: 700,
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





		$("#UltimiScontri").on("dblclick",function(){	

				var va = $(this).val();
				var sq = va.split("-");
				var sqa = sq[0].trim();
				var sqb = sq[1].trim();
				
			 	$.post("./index.php?/welcome/ajax_matchTeam5/", {squadraA:sqa , squadraB:sqb  }, function(result){
			 	console.log(" coomento >" + result  );
				$("#HistoryTeam").html(result);		
				}); 	

			 	$("#htmlSqA").val(sqa) ; // preparo il grafico
			 	 $("#htmlSqB").val(sqb) ;
			 	  	 $("#htmlSqC").val("") ;
			 	 $("#htmlSqD").val("") ;
				$("#HistoryTeam" ).dialog( "open" ); 
		})




		$("#SearchTeamDataSquadra" ).bind("paste", function(e){
		// access the clipboard using the api
		var pastedData = e.originalEvent.clipboardData.getData('text');

			$.get("./index.php?/welcome/ajax_squadra/?",{squadra: pastedData}, function(result){
				$("#TableRisutatiTeam").html(result);
			} ); 
			$( "#HistoryTeam" ).dialog( "open" );

		} );



		$( "#CancellaComment" ).on( "click", function() {
				//mk console.log("cancella");
				var va = $("#commentoid").val();

		//		var va =	$("#CancellaComment" ).attr("mk" ); 

				var numero = 0;
				var content = "";
				var result = "";


					var dati = "delid="+va; //post
					//invio
					$.ajax({
						type: "POST",
						url: "./index.php?/analisi/ajax_analisi_del/",
						data: dati,
						dataType: "html",
						success: function(msg)
						{
							console.info(msg);


									$("#divAlertTxt").html("elemento cancellato");
											$("#divAlert").toggleClass("alert-success")	;

											$("span[mk='"+va+"']").append(''); 

							
							   //  	 $( "#HistoryTeam" ).dialog( "close" );


						},
						error: function()
						{
							console.info("errore");
						}

					});//ajax

		evidenzia();


		});


		/*

			Roma      this/06/2020
			TODO:		//recupera tutti i valori del form automaticamente

		//questo alert potete levarlo, serve solo per farvi capire come vengono passati i dati
		//mk console.log(dati);

			Commento php

		*/



		$("#btn_submit").click(function(){
		var dati = $("#FormCommenti").serialize();  //ottimo
		var va = $("#commentoid").val();

		//invio
		$.ajax({
			type: "POST",
			url: "./index.php?/welcome/ajax_add/",
			data: dati,
			dataType: "html",
			success: function(msg)
			{
				

				$("#divAlertTxt").html(msg);
				$( "#divAlert" ).removeClass( "alert-danger" );
				$("#divAlert").toggleClass("alert-success")	;
				$("span[mk='"+va+"']").append('<i class="fa fa-commenting" aria-hidden="true"></i>'); 

				
			
				

			},
			error: function()
			{
				alert("Chiamata fallita, si prega di riprovare...");
				$("#divAlertTxt").html("Attenzione non inserito");
				$( "#divAlert" ).removeClass( "alert-success" );
				$("#divAlert").toggleClass("alert-danger")	;
			}

		});//ajax
		});//bottone click
				

		evidenzia();


		function evidenzia(){

					var numero = 0;
					var content = "";
					var va=0;
					//var txt = $("input").val();
				/*
						il processo di post  e piu lento del processo di inseimento dati 
						che viene dopo quindi ..... i dati ajax arrivano dopo che soono
						stati inseriti i dati nel field attributo 
						*/
						$.post("./index.php?/analisi/ajax_segni_scelti", {id: va}, function(result){
						//mk console.log(" coomento >" + result  );
									// converte da jason a ogetto jquery
									var data = jQuery.parseJSON(result);
									//mk console.log ( "elementi " + data.length);
									numero  = data.length;
									content = " ";
									for (var x = 0; x < data.length; x++) {
										va = data[x].seg;
					   //        		            $("evento[mk='"+va+"']").prev("td").css( "background-color", "red" ); ;  //append('<i class="fa fa-commenting" aria-hidden="true"></i>');        
						   $("evento[mk='"+va+"']").addClass("evi"); //append('<i class="fa fa-commenting" aria-hidden="true"></i>');         

					//            $(content).appendTo("#commentoTesto");
							   // updateListing(data[x]);
							}  
							

							
						//    $("span").html(result);
					});

					}
					/*tutti i tag evento sono tag propri speciali non html  */
		/*tutti i tag evento sono tag propri speciali non html  */
		$('evento' ).on( "dblclick", function() {


			var va = $(this).attr("mk");	
			var ajaxtxt = "./index.php?/welcome/add?"+va ;

			console.info(va );
			$.ajax({
				type: "GET",
				url: ajaxtxt,
				data: va,
				 delay: 350,
			
			success: function(msg)
			{
				console.info('inserito '+va);
			
				$("evento[mk='"+va+"']").toggleClass("evi")	;

			},
			error: function()
			{
				alert("Chiamata fallita, si prega di riprovare...");
			}

			});
		 });



		aggiornaTabellaScelte();



		function aggiornaTabellaScelte(){
		//aggiorna tabella squadre in alto
		$.ajax({
			type: "GET",
			url: "./index.php?/welcome/ajax_squadrescelte/",
			//data: dati,
			//dataType: "html",
			success: function(msg)
			{
				$("#squadreScelte").html(msg);  
				rinfresca();

			},
			error: function()
			{
			alert("Chiamata fallita, si prega di riprovare..576.");
			}

		});//ajax
		}


		function rinfresca(){
				// sostituisce tutti i cancella con l icona trash 
				$(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
				$(".edit").html("<i class='fa fa-pencil-square-o' aria-hidden='true'></i>");
			};
			

		$("input#save").click(function(){
				console.log('input');
				var va = $(this).attr("mk");
				
				var s1 ="#"+ va+"sq1";
				var s2 = "#"+va + "sq2" ;
				var psq1 = $(s1).val();
				var psq2 = $(s2).val();
				$.post("./index.php?/analisi/insert_risultati", {sq1:psq1 , sq2:psq2 , id:va }, function(result){

					console.log(" coomento >" + result  );
						msg = "elemento inserito  "+va  ;				
						$("input[mk='"+va+"']").toggleClass("red")	;
					});


		});//bottone click

		$('#AbilitaDataTable').on( 'click', function (e) {
			$('#tableScommesse').dataTable();
			e.preventDefault();


			});


		/*

			Roma      this/06/2020
			TODO:		this

			Commento // nasconde colonne a  dataatabale

		*/
		$('a.toggle-vis').on( 'click', function (e) {

			var table = $('#tableScommesse').DataTable( );
			e.preventDefault();

				// Get the column API object
				var column =table.column( $(this).attr('data-column') );

		// Get the column API object
			//	var column = table.column( 2  );
				// Toggle the visibility
				column.visible( ! column.visible() );
			} );
		/*
			Questa funzione carica tutti i span che hanno attributo 
			mk e legge il loro valore , chiama il db e prende le info riguardanti le squadre
			*/
			$('span.edit').on( "click", function() {
				var va = $(this).attr("mk"); 
				console.log(  "valore> " +  va     );
			// prendi i dati dai commenti e mettili nella dialog
			var numero = 0;
			var content = "";
			//var txt = $("input").val();
		/*
				il processo di post  e piu lento del processo di inseimento dati 
				che viene dopo quindi ..... i dati ajax arrivano dopo che soono
				stati inseriti i dati nel field attributo 
				*/
				$.post("./index.php?/analisi/ajaxcommento", {id: va}, function(result){
				//mk console.log(" coomento >" + result  );
							// converte da jason a ogetto jquery
							var data = jQuery.parseJSON(result);
							//mk console.log ( "elementi " + data.length);
							numero  = data.length;
							content = " ";
							for (var x = 0; x < data.length; x++) {
								content += data[x].commento;
								content += " ";
						content += " " ;      //data[x].Name;
						direttalink = data[x].direttaMatch;
						// la cancellazione avvieve solo per id 
						idanalisi = data[x].idanalisi;
						
			//            $(content).appendTo("#commentoTesto");
					   // updateListing(data[x]);
					}  
					
				   //  //mk console.log(content);
			// cambio gli attributi 
		 //   $('span:"mk="va).attr("mk2","!!!!");	
		//   
		console.log("mk3 >"+ numero);
		if (numero > 0 ){


			console.log( content);
			$("#commentoTesto").val( content  );   
			$("#commentoid" ).val( va ); 
			// inseirsce il codice per poter cancelare il commento 
			// per fare lupdate con lo stesso 
			$("#CancellaComment" ).attr("mk", idanalisi ); 
			$("#idanalisi" ).val( idanalisi  );   
			// link alla diretta del macche di diretta .it 
			$("#commentodireta" ).val(  direttalink ); 
			$("#commentodiretaLink" ).attr("href", direttalink ); 
			$("#commento" ).dialog( "open" ); 

			// se questo elemento ha un commento lo faccio di colore diverso
			//$("span,mk=7397" ).append("<li>ciao </li>");
			// $("span[mk='"+va+"']").append('<i class="fa fa-star" aria-hidden="true"></i>'); 
				} else {
				content = "";		
				console.log("zero elementi trovati");
				$("#commentoid" ).val( va ); 
				$("#CancellaComment" ).attr("mk", "0" ); 
				$("#idanalisi" ).val( "0"  ); 
				$("#commentovaloreTesto" ).val(""); 
				// ripulisco da prima 
				$("#commentoTesto" ).val(" ") ;
				// ripulisco da prima 				
				// inseirsce il codice per poter cancelare il commento 
				// per fare lupdate con lo stesso 
				$("#commentodireta" ).val ( "diretta.it link " ); 
				$("#commentodireta" ).val( "diretta.it link " );   

				$("#CancellaComment" ).attr("mk", idanalisi ); 
				$("#idanalisi" ).val( idanalisi  );   
				// ripulisco da prima 
				$("#commentodireta" ).val("diretta.it link " ); 
				$("#commentodiretaLink" ).attr("href", "diretta.it link" );
				$("#commentoTesto").val("  ");
				$("#commentovaloreTesto").val(" ");
				$("#commentodireta").val("  ");
				$("#segno").val("  ");
				$("#squadra1").val("  ");
				$("#squadra2").val("  ");
				$("#commento" ).dialog( "open" ); 			
				}
				//    $("span").html(result);
			});

		 //$( "#FortiDeboli" ).dialog( "open" ); 
		}
		);

			
		$( "#SearchTeamData" ).on( "click", function() {
				
			var va = $("#SearchTeamDataSquadra" ).val(); 
				//var va = 'roma';
			$.get("./index.php?/welcome/ajax_squadra/?",{squadra: va}, function(result){	
			$("#TableRisutatiTeam").html(result);
			} ); 
			$( "#HistoryTeam" ).dialog( "open" );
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
		$(document).ready(function () {	
			var numero = 0;
			var content = "";
			var va=0;

					$("#divAlertTxt").html(" ");

			//var txt = $("input").val();
			/*
			il processo di post  e piu lento del processo di inseimento dati 
			che viene dopo quindi ..... i dati ajax arrivano dopo che soono
			stati inseriti i dati nel field attributo 
			*/
			$.post("./index.php?/analisi/ajaxanalisi", {id: va}, function(result){
			
				var data = jQuery.parseJSON(result);
				numero  = data.length;
				content = " ";
				for (var x = 0; x < data.length; x++) {
				va = data[x].note;
				$("span[mk='"+va+"']").append('<i class="fa fa-commenting" aria-hidden="true"></i>');      
			
				}  		
			//    $("span").html(result);
			});
			});


  } );
 </script>

<script src="./application/javascript/Chartjs/chart.min.js"></script>
<script src="./application/javascript/Chartjs/utils.js"></script>
<script src="./application/javascript/grafico.js"></script>
</html> 