<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="en">
  <head>
      <title>Vista inserimento Calendario</title>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

      <!--fine roba mia -->

      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="./libs/bootstrap/4.1.3/css/bootstrap.min.css" >
      <!-- Optional JavaScript -->
      <script src="./libs/jquery/3.5.0/jquery-3.5.0.js"></script>
      <!-- roba mia -->
      <link rel="stylesheet" href="./libs/jquery-ui/jquery-ui.css">
      <script src="./libs/jquery-ui/jquery-ui.js"></script> 
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->

      <script src="./libs/popper.js/1.14.3/umd/popper.min.js" ></script>
      <script src="./libs/bootstrap/4.1.3/js/bootstrap.min.js" ></script>

      <link href="./awesome5/css/all.css" rel="stylesheet"> <!--load all styles -->

      <!-- Favicons -->
      <link rel="apple-touch-icon" href="./image/favicon.ico" sizes="180x180">
      <link rel="icon" href="./image/favicon.ico" sizes="32x32" type="image/png">
      <link rel="icon" href="./image/favicon.ico" sizes="16x16" type="image/png">
      <link rel="manifest" href="./assets/img/favicons/manifest.json">
      <link rel="mask-icon" href="./assets/img/favicons/safari-pinned-tab.svg" color="#563d7c">
      <link rel="icon" href="./image/favicon.ico">
      <meta name="msapplication-config" content="./assets/img/favicons/browserconfig.xml">
      <meta name="theme-color" content="#563d7c">
      <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }
      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }

      /* classe per licona  edit di fa awesome */

      .edit {
      color: green ;
      }
      /* classe per licona  edit di fa awesome */
      .cancella{
      color:red ;
      }
      #datepicker {
      position: fixed;
      right: 10px;
      top: 61px;
      }


      </style>
      <!-- Custom styles for this template -->
      <link href="./libs/bootstrap/jumbotron.css" rel="stylesheet">
  </head>
    <body>

    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
          <a class="navbar-brand" href="#">Scommesse</a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarsExampleDefault">
          <ul class="navbar-nav mr-auto">   




          <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle " href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-home"></span> Eventi</a>
          <div class="dropdown-menu" aria-labelledby="dropdown01">
          <a class="dropdown-item" href="./index.php?/welcome/?filtraData=oggi"><i class="fas fa-calendar-day"></i> Oggi</a>
          <a class="dropdown-item" href="./index.php?/welcome/?filtraData=domani" ><i class="fas fa-birthday-cake"></i> Domani</a>
          <a class="dropdown-item" href="./index.php?/welcome/?filtraData=all" ><i class="fas fa-calendar-week"></i> Tutti/ All </a>
          </div>
          </li>



          <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> Squadre</a>
          <div class="dropdown-menu" aria-labelledby="dropdown02">

          <a target="_blank" class="dropdown-item" href="https://www.asianodds.com/en"><i class="fas fa-newspaper"></i> Analisi Extra</a>
          <a target="_blank" class="dropdown-item" href="./index.php?/Commenti"><i class="fas fa-newspaper"></i> Commenti</a>
          <a target="_blank" class="dropdown-item" href="./index.php?/Analisi" ><i class="fas fa-newspaper"></i> Analisi</a>
          <a target="_blank" class="dropdown-item" href="./index.php?/Squadre" ><i class="fas fa-newspaper"></i> Squadre</a>
          <a target="_blank" class="dropdown-item" href="./index.php?/Risultati" aria-hidden="true" > <span class="fa fa-table"></span> Risultati</a>


          <a target="_blank" class="dropdown-item" href="https://www.sofascore.com/it/" aria-hidden="true" target="_blank" > <span class="fa fa-table"></span> Ris. Sofascore.</a>


          <a target="_blank" href=" https://www.diretta.it/calcio/inghilterra/premier-league/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Premier League</a> 

          <a target="_blank" href="https://www.diretta.it/calcio/germania/bundesliga/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati BudenLiga</a> 
          <a target="_blank" href="https://www.diretta.it/calcio/spagna/laliga/risultati/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Liga Spagnola</a>   
          <a target="svenska" href="https://www.diretta.it/calcio/svezia/allsvenskan/risultati/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Svezia</a>   
          <a target="_blank"  href="https://www.diretta.it/calcio/austria/tipico-bundesliga/classifiche/?t=foCMES4l&ts=OCEZ9kid" class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span>  Austria Bundensliga</a>           


          <a target="_blank"  href="https://www.diretta.it/calcio/francia/ligue-1/" class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Francia liga1 </a>           

          <a  class="dropdown-item " href="https://www.diretta.it/serie-b/risultati/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie B</a>
          <a  class="dropdown-item " href="https://www.diretta.it/squadra/crotone/d8H0SxkJ/classifiche/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie B 19/20</a>



          <a  target="seriaa" class="dropdown-item" href="https://www.diretta.it/serie-a/risultati/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie A</a>   
          <a target="germania" class="dropdown-item " href="https://www.diretta.it/calcio/germania/bundesliga/"  aria-hidden="true" > <span class="fa fa-table"></span> Risultati BudenLiga</a>   
          <a target="germania" class="dropdown-item " href="https://www.diretta.it/calcio/giappone/j1-league/"  aria-hidden="true" > <span class="fa fa-table"></span> Risultati Giappone J1</a>  

          </div>
          </li>

          <li class="nav-item  ">  </li>

          <li class="nav-item">
          <a target="_dati" class="nav-link" href="./index.php?/welcome/formPdf" > <i class="fas fa-plus"></i> In.to Quote</a>
          </li>
          <li class="nav-item active ">
          <a target="_risultati" class="nav-link" href="./index.php?/welcome/risInsert"><i class="fas fa-plus"></i> In.to Risultati</a>
          </li>

   <li class="nav-item">
         <a target="_risultati" class="nav-link" href="./index.php?/calendario"><i class="fas fa-plus"></i> Calendario </a>
       </li>



          <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle " href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-calculator"></i> Scommesse</a>
          <div class="dropdown-menu" aria-labelledby="dropdown02">
          <a class="dropdown-item" href="./index.php?/scommesse/?like=scommesse&limit=15" >Tutti 15</a>
          <a class="dropdown-item" href="./index.php?/scommesse/?like=scommesse&limit=30" >Tutti 30</a>
          <a class="dropdown-item" href="./index.php?/scommesse/?like=scommesse30&limit=90" >Quelle scelte</a>

          <a class="dropdown-item" href="./index.php?/grafico/" >Grafico</a>

          </div>
          </li>



          <li class="nav-item">
          <a class="nav-link  "  href="./index.php?/welcome/BilanciamentoRiscio"><span class="fa fa-balance-scale"></span> Bilanciamento</a>
          </li>


          <li class="nav-item ">
          <a class="nav-link  " href="./index.php?/welcome/tools"><span class="fa fa-wrench" aria-hidden="true" ></span> Strumenti</a>
          </li>    



          </ul>
          <form class="form-inline my-2 my-lg-0">
          <input id="SearchTeamDataSquadra" class="form-control mr-sm-2" type="text" placeholder="Cerca Squadra" aria-label="Search">
          <button id="SearchTeamData"   class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
          </form>
          </div>
    </nav>
 <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#">Home</a></li>
      <li class="breadcrumb-item"><a href="#">Dati</a></li>
      <li class="breadcrumb-item active">Inserimento dati da Diretta.it</li>
    </ol>
  
<div id="datepicker"></div>
<main role="main">     
  <!-- Main jumbotron for a primary marketing message or call to action -->
  <div class="jumbotron">

      <div class="container">
   <h2>Inserimento dati del  Calendario  Calcio</h2>
          <p> Per aumentare il tempo necessario all'analisi dei dati è cosa buona e giusta inserire prima le partite per avere tempo per l'analisi dei dati visto che i campionati sono molti e anche il tempo per analizzare. Visto che questo è un attivti propedeutica<br>
  Con i calendari già inseriti  dobbiamo verificare comunque le quote anche se potrei staccarci direttamentee fare un analisi  comparata <br> </p>
        <p><a class="btn btn-primary btn-lg" href="#" role="button">Learn more &raquo;</a></p>
      </div>
  </div>
  <div class="container">
    <!-- Example row of columns -->
        <div class="row">
           <div class="col-md-3">
                  <h5></h5>
                 
                <img src="./image/Calendario1.png"  alt="foto 2018/2019" class="img-thumbnail" > 
          </div>
          <div class="col-md-9">
            <h5>Squadre Italiane  </h5>
         
             Vengono aggiunti i calendari, cercandodi massimizzare il numero di eventi da inserire , quindi +"add" li aggiunge e "insert" li mette in blocco.                 <a href="./image/Calendario1.png">dettaglio</a>

              
                      </div>
        </div>
      </div> <!-- /container -->
<hr>
  <div class="container">
    <!-- Example row of columns -->
    <div class="row">
       <div class="col-md-3">
              <h5></h5>
        <img src="./image/Calendario2.png"  alt="foto 2018/2019" class="img-thumbnail" >             
      </div>
      <div class="col-md-9">
        <h5>Squadre Giapponesi</h5>     
  le squadre Giapponesi hanno un nome G-Osaka che viene cambiato in auto 

  <a href="./image/Calendario2.png">GOsaka.</a>
        </div>
    </div>  
  </div> <!-- /container -->

  <div class="container">
    <!-- Example row of columns -->
    <div class="row">
       <div class="col-md-3">
              <h5></h5>
        <img src="./image/Calendario3.png"  alt="foto 2018/2019" class="img-thumbnail" >             
      </div>
      <div class="col-md-9">
        <h5>Passaggio 1</h5>     

  le squadre Giapponesi hanno un nome G-Osaka che viene cambiato in auto 

  <a href="./image/Calendario3.png">Dettaglio.</a>
        </div>
    </div>  
  </div> <!-- /container -->

  <div class="container">
    <!-- Example row of columns -->
    <div class="row">
       <div class="col-md-3">
        <img src="./image/Calendario4.png"  alt="foto 2018/2019" class="img-thumbnail" >             
      </div>
      <div class="col-md-9">
        <h5>Passaggio 2</h5>
  vengono inserite tutti gli insert che ci servono da mettere nel datbase, siccome per 
  inserrili con il lock in lock out e per vedere problemi.  

  <a href="./image/Calendario4.png">Dettaglio.</a>
        </div>
    </div>  
  </div> <!-- /container -->

 <hr>

 <div class="container">
    <!-- Example row of columns -->
  
    <hr>
  </div> <!-- /container -->

 <div class="container">
    <!-- Example row of columns -->
    <div class="row">
      <div class="col-md-12">
        <h2>Inserimento Risultati: </h2>

              
          <form    method="POST"  action="index.php?/Calendario/add/">
              Per comprendere quali giornate sono state già inserite nel software.
              <select id="campionato" name="campionato">
              <?php  echo $tipologia_squadre; ?>
              </select>

              <select id="EventoDataAnno"   name="EventoDataAnno" >
                <option value="2017" >2017</option>
                <option value="2018" >2018</option>
                <option value="2019" >2019</option>
                <option value="2020" >2020</option>
                <option value="2021" selected >2021</option>
                <option value="2022" >2022</option>
              </select>
              Giornata:<input type="number" id="Giornata"  min=1 max =50 name="partitaId" class="Giornata" size=3>
              Attenzione , quando premi il tasto prepara viene incrementato di 1 la giornata.
                  
              <table>
                <thead>  
                  <tr>
                    <td> Giornata  </td>
                    <td> Squara A  </td>
                    <td> Squadra B </td>
                    <td> Orario</td>
                    <td> - </td>
                  </tr>
                </thead>
              </table>
         <TEXTAREA id="SquadraADD"  NAME='SquadraADD' ROWS='10' COLS='70' WRAP='OFF'></TEXTAREA>
         
              
          <input id="Prepara" type='button' value="Prepara" class="btn btn-primary"   >

                  
          </form>



          <form    method="POST"  action="index.php?/Calendario/inserisci/">

          <TEXTAREA value="" id='SquadreCalendarioInsert' name='SquadreCalendarioInsert'ROWS='20' COLS='120' WRAP='OFF'></TEXTAREA>


          </form>

      </div>
  

   </div>
    <hr>
  </div> <!-- /container -->


</main>
        <!-- Dialog history success -->   
        <!-- Dialog history team -->
        
        <div id="HistoryTeam" title="Storico:">           
          <table id="TableRisutatiTeam" ></table>
          
          
        </div>


  <link rel="stylesheet" type="text/css" href="css.css"> 

  <footer class="container">
    <p>&copy; Michael Lambertz 2017-2021</p>
    <p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
  </footer>
</body>
 <script>
$( function() {



  /*Questa funziona ti permette di salvare le ultime partie  nella memoria
  locale
  Anno , Campioanto 
  */
  $("#Prepara").on( "click", function(e) {
  var k,  va  , rwhitespace ,CalendarioUnisci ,vatrim0, vatrim1 ,vaxsplit ,calendario_insert;       
  va = $("#SquadraADD").val();

  var AnnoPartita = $("#EventoDataAnno").val();
  var Campionato  = $("#campionato").val() ;
  var partitaId  = $(".Giornata").val() ;   


   if ( Campionato== null  ){
    alert("scegli campionato");
    console.log("scegli campionato");
    exit  ;
   }


  var vatrim2 = va.replace("G-Osaka" , "GOsaka");

  var vatrim3 = vatrim2.replace("C-Osaka" , "COsaka");

      

      vatrim0 = vatrim3.trim();
      vatrim1 = vatrim0.trimLeft();

    

//      rwhitespace = new RegExp( whitespace + "+", "g" ),

       vaxsplit = vatrim1.split("-");
       console.log(vaxsplit);

       var caledarioId ="" ;

       /*
          dinamico ci sono campionati diversi con partite  anche 4 o 5 , 10
          per l'italia
       */

       if (vaxsplit.length>11){

        console.log(vaxsplit[12]);

        vaxsplit.pop();

        console.log("Errore negli elementi nel array + elementi caratteri spuri ");
             }

      for (var i = 0; i < vaxsplit.length; i++) {


     
     k =   vaxsplit[i].split("\n\n"); // 2 tab invisibile

      k[2]= k[2].replace("\n" , "");
      k[0]= k[0].replace("\n" , "");
      k[0]= AnnoPartita +","+  k[0].replace(".", ",")  ;
     k[0]= k[0].replace(".","");
     k[0]= k[0].replace(":",",");


  //  esempio k[0]= "STR_TO_DATE("2017,8,12 10,40,10", "%Y,%d,%m %H,%i,%s")";

 k[0] = 'STR_TO_DATE("'  + k[0] + '"  , "%Y,%d,%m %H,%i" )';

        console.log(k[0]);

          calendario_insert ="  insert INTO `schedine`.`Calendario` (`data`,`giornata`,`squadraA`,`squadraB`,`campionato`)VALUES   " ;


    var    bb =    calendario_insert.concat( "(" + k[0] + "");
    var    b =   bb.concat( ",'" + partitaId + "'");
    var    c =   b.concat( ",'" + k[1] + "'");
    var   d =    c.concat (   ",'" + k[2] + "'");
    var   e =    d.concat (   ",'" + Campionato + "'");
    var    z=   e.concat(  ") ; \n" );

        console.info(z);

        caledarioId = caledarioId +z ;

      }


     var xx =  $("#SquadreCalendarioInsert").val() ;

     console.log(caledarioId);

      $("#SquadreCalendarioInsert").html( caledarioId+xx) ;

      setData();

      $("#SquadraADD").val("");
      
    });



  

/*Questa funziona ti permette di salvare le ultime partie  nella memoria
locale
Anno , Campioanto 
*/
$(".Giornata").on( "click", function(e) {

    // setData();
		
  });


function setData(){


  var  va= null ;       
  va = $(".Giornata").val();
  va++; // prepara per la successiva
  localStorage.setItem("Giornata",va );
  var CampionatoOdiero  =       $("#campionato").val();
  var Anno = $("#EventoDataAnno").val();
  localStorage.setItem("CampionatoOdiero",CampionatoOdiero );
  localStorage.setItem("Anno",Anno );
  console.info("Registrato gioranata " + va);
  $(".Giornata").val(va);

}

function aggiornaDati() {
    var campinato =  localStorage.getItem("CampionatoOdiero");
    var anno =            localStorage.getItem("Anno" );
    var Giornata  =            localStorage.getItem("Giornata" );

    $("#campionato").val(campinato );
    document.getElementById('campionato').value = campinato;
    document.getElementById('EventoDataAnno').value = anno;
    document.getElementById('Giornata').value = Giornata;

    console.info(campinato);
    console.info(anno);
    console.info(Giornata);

}

aggiornaDati();
$( "#datepicker" ).datepicker( $.datepicker.regional[ "it" ] );

$(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
$(".edit").html("<i class='fa fa-pencil-square-o' aria-hidden='true'></i>");
        
 $( "#HistoryTeam").dialog({
    autoOpen: false,
    height:500,
    width: 750,
    modal: true ,
     buttons: [
      {
        text: "Ok",
        click: function() {
          $( this ).dialog( "close" );
        }
      },
      {
        text: "Cancel",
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




/*Funzione per ottenere il tipo di  Browser

  se  è chrome non si possono inserire i dati
  troppi elementi \n  
12 February 2021 (Friday)
*/
function getBrowserName() {
        var browserNames = ["Chrome", "Firefox", "MSIE", "Opera", "Safari"];
        for(var i in browserNames) {
        if (window.navigator.userAgent.indexOf(browserNames[i]) > -1) break
        }
        return browserNames[i];
      }
  var ret =   getBrowserName();
  if (ret =="Chromexx"){

    $("#pdftable").html("ATTENZIONE \n********************* \n Questo Browser non puo essere utilizzato per inserire i risultati vengono caricati molti spazi bianchi \n ************************* \n ATTENZIONE"); 

    $("#Prepara").attr("disabled",true   );

  
  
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
               
  $( "#HistoryTeam" ).dialog( "open" );
   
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
      $.post("./index.php?/analisi/ajax_segni_scelti/", {id: va}, function(result){
        //mk console.log(" coomento >" + result  );
              // converte da jason a ogetto jquery
              var data = jQuery.parseJSON(result);
              //mk console.log ( "elementi " + data.length);
              numero  = data.length;
               content = " ";
        for (var x = 0; x < data.length; x++) {
            va = data[x].seg;  
           $("evento[mk='"+va+"']").addClass("evi"); 
          }
      });
    
}

$( "#SearchTeamData" ).on( "click", function(e) {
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
        $( "#HistoryTeam" ).dialog( "open" );
        e.preventDefault();

      });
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
          
      
  $( "#HistoryTeam" ).dialog( "open" );
          e.preventDefault();
   
} );
 

});
</script>
</html>
