

$( function() {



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
			width: 650,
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
			modal: true ,
			 buttons: [
			  {
			    text: "Chiudi",
			    click: function() {
			      $( this ).dialog( "close" );
			    }
			  }
			 
			],  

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
			height: 600,
			modal: true ,
			 buttons: [
			  {
			    text: "Chiudi",
			    click: function() {
			      $( this ).dialog( "close" );
			    }
			  }
			 
			],  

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
    height:500,
    width: 750,
    modal: true ,
     buttons: [
      
      {
        text: "Chiudi",
        click: function() {
          $( this ).dialog( "close" );
        }
      }
    ],  

    show: {
      effect: "blind",
      duration: 250
    },
    hide: {
      effect: "explode",
      duration: 550
    }
  });

/*

	Roma      this/06/2020
	TODO:		Questa e la funzione per l apertura dei grafici

	Commento php

*/



// esempio <GraficButton>grafico</GraficButton>

$("GraficButton").click(function(){	

	//$("GraficoChartjs").attr("hidden","false");
	$("#GraficoChartjs" ).dialog( "open" ); 


})



$("#UltimiUguali").on("click",function(){	

		var va = $("#UltimiScontri").val();
		var sq = va.split("-");
		var sqa = sq[0].trim() ;
		var sqb = sq[1].trim() ;
		

		var sqa = sqa.replace(/\//g, "-"); 

		var sqb = sqb.replace(/\//g, "-"); 

	 //	$.post("./index.php?/welcome/matchTeamUguali/", {squadraA:sqa , squadraB:sqb  }, function(result){
	 
	var 	ajaxtxt ="./index.php?/welcome/matchTeamUguali/";
	var  dt = "squadraA=" + sqa  +"&squadraB=" + sqb + "";
		//invio
		$.ajax({
		    type: "POST",
		    url: ajaxtxt ,
		    dataType: "html",
		    data : dt ,
		    success: function(msg)
		    {

		        console.log(msg);
		        $("#HistoryTeam").html(msg);		     
		        $("#htmlSqA").val(sqa) ; // preparo il grafico
		         $("#htmlSqB").val(sqb) ;		          
		         $("#HistoryTeam" ).dialog( "open" ); 

		    },
		    error: function()
		    {
		        alert("Chiamata fallita, si prega di riprovare...");
		        
		    }

		});//ajax

})




/*

	Roma      this/06/2020
	TODO:		Ultimi eventi scontri tra le due squadre 
	di solito history e la storia di una squadra

	Commento php

*/




$("#UltimiScontri").on("dblclick",function(){	

		var va = $("#UltimiScontri").val();
		var sq = va.split("-");
		var sqa = sq[0].trim() ;
		var sqb = sq[1].trim() ;		

		var sqa = sqa.replace(/\//g, "-"); 

		var sqb = sqb.replace(/\//g, "-"); 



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



// pagina scommesse view
$('#AbilitaDataTable').on( 'click', function (e) {

		var table = $('#tableScommesse').DataTable({
			"scrollCollapse": false,
			"paging":         true,
			"pageLength": 5
		});		

	});



	// pagina Scommesse View 
// nasconde colonne a  dataatabale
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
$(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
//$(".edit").html("<i class='fa fa-pencil-square-o' aria-hidden='true'></i>");
$(".edit").html("<i class='far fa-edit' aria-hidden='true'></i>");


/* se nella pagina non ci sono queste tabelle non deve caricare il datatabel
	probbilemtne stati inalla pagine    Bilanciamento

	08 September 2020 (Tuesday) 11:01
*/
if($("#squadreScelte").length > 1) {
// init datatable  do si
$('#squadreScelte').DataTable({ "pageLength": 20} );
// table gol
$('#tableGol').DataTable({ "pageLength": 100} );
// table No gola datatable

}



$('a.toggle-vis').on( 'click', function (e) {

	var table = $('#squadreScelte').DataTable( );

	e.preventDefault();
		// Get the column API object
		var column =table.column( $(this).attr('data-column') );

// Get the column API object
	//	var column = table.column( 2  );

		// Toggle the visibility
		column.visible( ! column.visible() );
	} );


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

				   			$("evento[mk='"+va+"']").addClass("evi"); //append('<i class="fa fa-commenting" aria-hidden="true"></i>');         

		
					}  					
			});


			}




function rinfresca(){
	// sostituisce tutti i cancella con l icona trash 
	$(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
	$(".edit").html("<i class='fa fa-pencil-square-o' aria-hidden='true'></i>");

	};

// calendario
$( "#EventoData" ).datepicker( "option", "defaultDate", +1 );
$( "#EventoData" ).datepicker({ dateFormat: "yymmdd" });



$("#SearchTeamDataSquadra").keyup(function(e){
if(e.keyCode == 13)
{
  $(this).trigger("Ricerca");
}
});



$("#SearchTeamData").on( "click", function(e) {	
	var va = $("#SearchTeamDataSquadra" ).val();
	$("#TableRisutatiTeam").html("<span></span>");	

	va = va.trimLeft();		
	console.log("squadra " +  va );	

	 //	$.post("./index.php?/welcome/matchTeamUguali/", {squadraA:sqa , squadraB:sqb  }, function(result){
	 
//	var 	ajaxtxt ="./index.php?/welcome/matchTeamUguali/";
	var ajaxtxt = "./index.php?/welcome/ajax_squadra/";
	var  dt = "squadra=" + va  +"";
		//invio
		$.ajax({
		    type: "POST",
		    url: ajaxtxt ,
		    dataType: "html",
		    data : dt ,
		    success: function(msg)
		    {

		        $("#HistoryTeam").html(msg);		     
		         $("#HistoryTeam" ).dialog( "open" ); 

		    },
		    error: function(msg)
		    {
		        alert("Chiamata fallita, si prega di riprovare...");
		        console.log("errore : " + msg);
		        
		    }

		});//ajax



	});


$( "#ModalWindow0" ).on( "click", function() {
	$( "#FortiDeboli" ).dialog( "open" ); 

 });


// scommesse view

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



/*

	con il doppio click si togli
*/

$('evento').on( "click", function(event)  {

var conta =	$( "input:checked" ).length;

if ( conta ==0){

	console.log("ABILITA");
	return 0 ;
}
	var va = $(this).attr("mk");	
	console.info(va );
	var ajaxtxt = "./index.php?/welcome/ajax_remove?"+va ;	
	$.ajax({
		type: "GET",
		url: "./index.php?/welcome/ajax_remove?",
		data: va,
		 delay: 350,
	
	success: function(msg)
	{
		

		if ( eval(msg) > 0 ) {
			$("evento[mk='"+va+"']").removeClass()	;
			$("evento[mk='"+va+"']").val("");  
			$("evento[mk='"+va+"']").addClass("evigreen");          



		}
	

	},
	error: function()
	{
		alert("Chiamata fallita, si prega di riprovare...");
	}

	});



});

/*tutti i tag evento sono tag propri speciali non html  */
$('evento' ).on( "dblclick", function() {

	var conta =	$( "input:checked" ).length;

	if ( conta ==0){
		console.log("ABILITA");
		return 0 ;
	}
	var va = $(this).attr("mk");	
	var ajaxtxt = "./index.php?/welcome/add?"+va ;
	console.info(va );
	$.ajax({
		type: "GET",
		url: ajaxtxt,
		data: va,
		delay: 120,
	
	success: function(msg)
	{
		console.info('inserito '+va);	
		$("evento[mk='"+va+"']").toggleClass("evi")	;
	//	$("evento[mk='"+va+"']").addClass("evigreen");          


	},
	error: function()
	{
		alert("Chiamata fallita, si prega di riprovare...");
	}

	});
 });





/*
	Questa funzione carica tutti i span che hanno attributo 
	mk e legge il loro valore , chiama il db e prende le info riguardanti le squadre
	*/
$('span.edit').on( "dblclick", function() {
		var va = $(this).attr("mk"); 
		console.log(  "valore> " +  va     );
	// prendi i dati dai commenti e mettili nella dialog
	var numero = 0;
	var content = "";
	var calcolo =0;


	var idanalisi =0 ;


		$("span[mk='"+va+"']").html('<i class="fa fa-check " aria-hidden="true"></i>');         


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

		console.log(data);
		for (var x = 0; x < data.length; x++) {
		content += data[x].commento;
		content += " ";
		content += " " ;      //data[x].Name;
		direttalink = data[x].direttaMatch;
		calcolo = data[x].calcolo;

		// la cancellazione avvieve solo per id 
				//idanalisi = data[x].idanalisi;
				
	//            $(content).appendTo("#commentoTesto");
			   // updateListing(data[x]);
			}  
			
		   //  //mk console.log(content);
	// cambio gli attributi 
 //   $('span:"mk="va).attr("mk2","!!!!");	
//   
console.log("mk3 >"+ calcolo);
if (numero > 0 ){


	console.log( content);

	$("#commentoTesto").val( content  );   
	$("#commentoid" ).val( va ); 
	// inseirsce il codice per poter cancelare il commento 
	// per fare lupdate con lo stesso 
	$("#CancellaComment" ).attr("mk", idanalisi ); 
	// link alla diretta del macche di diretta .it 
	$("#commentovaloreTesto" ).val(calcolo); 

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

			$("#commentovaloreTesto" ).val(""); 
			// ripulisco da prima 
			$("#commentoTesto" ).val("") ;		
			$("#commentodireta" ).val ( "diretta.it link " ); 
			$("#commentodireta" ).val( "diretta.it link " );   
			$("#CancellaComment" ).attr("mk", idanalisi ); 
	//		$("#idanalisi" ).val( idanalisi  );   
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


	/*
	da pulsante posso cancellare il commento nella dialogbox
	*/
$( "#CancellaComment2" ).on( "click", function() {
	//mk console.log("cancella");
	var va = $("#commentoid").val();
	var numero = 0;
	var content = "";			
	var result = "";

//sq.concat(va);
var dati= "delid='"+ va+"'" ; 
console.log(dati);

var send ="./index.php?/analisi/ajax_analisi_del/" ;

$.get("./index.php?/analisi/ajax_analisi_del/", {delid: va}, function(result){
	//mk console.log(" coomento >" + result  );
				// converte da jason a ogetto jquery
	$("#divAlertTxt").html(result);
	$( "#divAlert" ).removeClass( "alert-danger" );
	$("#divAlert").toggleClass("alert-success")	;
	$("span[mk='"+va+"']").append(''); 

});

});


	/*
	da pulsante posso cancellare il commento nella dialogbox
	*/
$( "#CancellaComment" ).on( "click", function() {
	//mk console.log("cancella");
	var va = $("#commentoid").val();


	var numero = 0;
	var content = "";			
	var result = "";
//sq.concat(va);
var dati= "delid="+ va+"" ; 
console.log(dati);

var send ="./index.php?/analisi/ajax_analisi_del/"+va ;

$.ajax({
	type: "POST",
	url: send ,
	dataType: "html",
	delay: 120,

	success: function(msg)
	{	

		console.log(msg);
		$("#divAlertTxt").html(msg);
		$( "#divAlert" ).removeClass( "alert-danger" );
		$("#divAlert").toggleClass("alert-success")	;
		$("span[mk='"+va+"']").append(''); 


	},
	error: function()
	{
		alert("Chiamata fallita, si prega di riprovare...");
		//$("#divAlertTxt").html("Attenzione non inserito");
	//	$( "#divAlert" ).removeClass( "alert-success" );
	//	$("#divAlert").toggleClass("alert-danger")	;

	}

	});//ajax

});







$("#UltimiScontri" ).bind("copy", function(e){

	    var pastedData = e.originalEvent.clipboardData.getData('text');    
	    console.log(e);

	$("#UltimiScontri").val(pastedData);

});


$("#pulisciUltimiScontri").click( "click", function(e) {

	$("#UltimiScontri").val(""); // sopra e sotto

	$("#UltimiScontri1").val("");

});





$("#SearchTeamDataSquadra" ).bind("paste", function(e){
    // access the clipboard using the api
    var pastedData = e.originalEvent.clipboardData.getData('text');    


    	var va = $("#SearchTeamDataSquadra" ).val();
    	$("#TableRisutatiTeam").html("<span></span>");	

    	va = pastedData.trimLeft();		
    	console.log("squadra " +  va );	


		
	$.get("./index.php?/welcome/ajax_squadra/?",{squadra: va}, function(result){
				//mk console.log(" coomento >" + result  );
							// converte da jason a ogetto jquery

							$("#TableRisutatiTeam").html(result);
					   // updateListing(data[x]);
					} ); 
				

				$( "#HistoryTeam" ).dialog( "open" );



			} );
// tasto f1


// scommesse view 


$("#btn_submit").click(function(){
var dati = $("#FormCommenti").serialize(); //recupera tutti i valori del form automaticamente
//form invio dati post ajax
//questo alert potete levarlo, serve solo per farvi capire come vengono passati i dati
 console.log(dati);
var va = $("#commentoid").val();
//invio
$.ajax({
	type: "POST",
	url: "./index.php?/welcome/ajax_add/",
	data: dati,
	dataType: "html",
	success: function(msg)
	{
		//msg = "elemento inserito "  ;

		$("#divAlertTxt").html(msg);
		$( "#divAlert" ).removeClass( "alert-danger" );
		$("#divAlert").toggleClass("alert-success")	;
		$("span[mk='"+va+"']").after('<i class="fa fa-commenting " aria-hidden="true"></i>');         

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


// fine scommesse view 


$( "#ModalWindow1" ).on( "click", function() {
	$( "#FortiDeboli" ).dialog( "open" ); 
});
$( "#ModalWindow2" ).on( "click", function() {

	$( "#FortiDeboli" ).dialog( "open" ); 
}
);


   /* init all inizio del caricamento dell pagina carica tutti icommenti e  tutti i 
	
   */

   $(document).ready(function () {




   	function getBrowserName() {
   	  var browserNames = ["Chrome", "Firefox", "MSIE", "Opera", "Safari"];
   	  for(var i in browserNames) {
   	  if (window.navigator.userAgent.indexOf(browserNames[i]) > -1) break
   	  }
   	  return browserNames[i];
   	}

var x = getBrowserName();

console.info(x );

   	var numero = 0;
   	var content = "";
   	var va=0;
			//var txt = $("input").val();
		/*
				il processo di post  e piu lento del processo di inseimento dati 
				che viene dopo quindi ..... i dati ajax arrivano dopo che soono
				stati inseriti i dati nel field attributo 
				*/
				$.post("./index.php?/analisi/ajaxanalisi", {id: va}, function(result){
				console.log(" coomento >" + result  );
							// converte da jason a ogetto jquery

							if (result != ""){

								

							
							var data = jQuery.parseJSON(result);
							//mk console.log ( "elementi " + data.length);
							numero  = data.length;
							content = " ";
							for (var x = 0; x < data.length; x++) {
								va = data[x].note;
								$("span[mk='"+va+"']").append('<i class="fa fa-commenting" aria-hidden="true"></i>');         

			//            $(content).appendTo("#commentoTesto");
					   // updateListing(data[x]);
					}  }
					


					
				//    $("span").html(result);
			});


			});


} );

