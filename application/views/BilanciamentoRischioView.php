<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>SGS - Bilanciamento Rischio</title>

	
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="./bootstrap/3.3.7/css/bootstrap.min.css">
<script src="./libs/jquery/3.2.1/jquery.min.js"></script> 
<script src="./bootstrap/3.3.7/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="./awesome/css/font-awesome.min.css">     
<link rel="stylesheet" type="text/css" href="css.css">



<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 

 <style type="text/css">

		
		/* classe per licona  edit di fa awesome */
		.cancella {
			color: black ;
		}
		.edit {
			color: green ;

		}

		/* classe per licona  edit di fa awesome */
		.cancella{

			color:red ;
		}

		h1 {

			font-family: 'Alef', sans-serif;
			font-size: 1.125em;
			line-height: 1.428571429;
			color: #333333;
			background-color: transparent;
			border-bottom: 1px solid #D0D0D0;
			font-size: 19px;
			font-weight: normal;
			margin: 0 0 14px 0;
			padding: 14px 15px 10px 15px;
		}

	
		thead {
			background: black;
			color: white;
		}


		h3 {

			font-size: 19px;
			border: 1px;
			font-weight: bolder;
			font-style: oblique;
		}
	

	
		
</style>


</head>
<body>
	<h1>Vecchia versione </h1>

	<div id="container">

	<!-- Barra di navigazione  -->
	
	<nav class="navbar navbar-inverse">
  		<div class="container-fluid">
		<div class="navbar-header">
	  	<span class="navbar-brand" href="./index.php?/welcome">Scommesse  </span >
		</div>
		<ul class="nav navbar-nav">
			<li  ><a href="./index.php?/Welcome" class="fa fa-home" aria-hidden="true" >&nbsp;Home</a></li>
			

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
			


			
			<li><a href="./index.php?/Scommesse" class="fa fa-credit-card" aria-hidden="true" >&nbsp;Scommesse</a></li>
			<li><a href="./index.php?/welcome/formPdf" class="fa fa-table" aria-hidden="true">&nbsp;In.to Quote</a></li>	
			<li><a class="fa fa-list" aria-hidden="true"  href="./index.php?/welcome/risInsert">&nbsp;In.to Risultati</a></li>
			<li class="active"><a class="fa fa-balance-scale" aria-hidden="true"  href="./index.php?/welcome/BilanciamentoRiscio">&nbsp; B.mento</a></li>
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









<!--  inzio bread crumb Barra di navigazione  -->





		<ol class="breadcrumb">
  <li class="breadcrumb-item"><a href="#">Home</a></li>
  <li class="breadcrumb-item ">Analisi</li>
    <li class="breadcrumb-item active">Bilanciamento Scommesse</li>

</ol>

		<div id="body">

			<h4>Bilanciamento Partite</h4>

		<code>
			Con una piccolo rischio  spesa  grandi entrate
			suddivisione del rischio max 5 squadre

			<h5>Se va in crisi per un risultato  NON tutti gli altri vengono danneggiati</h5>
			<h5>Bisogna valutare di non mettere tutti i match buoni in un punto solo. E non tutti il risultato, se dividi per 3 e una va in errore cmq ti rimane il 66% della scommessa e non zero.</h5>	
			<h5>Per 8 squadre vengono divisi in due gruppi, per 15 squadre  sono 3 gruppi da 5 fino ad un max di 18 eventi. Di solito sono 7 o 8 </h5>
			</code>	
			

		
	<!--Calendario-->
			<div class="calendar">	<?php echo $calendar; ?></div>
		
</code>
<br>

			
					</div>
		

		<div>
				<ul>
						<li><a href="http://www.diretta.it" class="fa fa-link" aria-hidden="true" target="_blank">&nbsp;Diretta it </a></li>
				<li><a href="https://www.stanleybet.it/sport.jsp"   class="fa fa-link" target="_blank">&nbsp;Stanley Bet </a></li>
				</ul>

		

			<h3><?php echo $RischioTesto; ?></h3>
			
			<code><?php echo $Rischio; ?> </code>	


				<h3><?php echo $RischioTesto; ?></h3>
			
			<code><?php echo $Rischio1; ?> </code>	

				<h3><?php echo $RischioTesto; ?></h3>
			
			<code><?php echo $Rischio2; ?> </code>	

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
		</div>


		<!-- Dialog history team -->
		
		<div id="HistoryTeam" hidden="false" title="Lista Storico "> 
	

			<table id="TableRisutatiTeam" ></table>
		
				
		</div>

		<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
	</div>


   <link rel="stylesheet" href="./libs/jquery/jquery-ui.css">
 <script src="./libs/jquery/jquery-1.12.4.js"></script>
  <script src="./libs/jquery/jquery-ui.js"></script>
 <script src="./libs/datatable/jquery.dataTables.min.js"></script>

  		<link rel="stylesheet" href="./libs/datatable/jquery.dataTables.min.css">



  <script>
$( function() {


$(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
$(".edit").html("<i class='fa fa-pencil-square-o' aria-hidden='true'></i>");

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
			$.post("./index.php?/analisi/ajax_segni_scelti/", {id: va}, function(result){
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
						  $("span[mk='"+va+"']").append(' aggiunto ');  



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
				 $("span[mk='"+va+"']").append(' deleted ');  

		 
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


 	
  } );
  </script>

</html> 