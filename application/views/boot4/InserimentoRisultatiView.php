<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="en">
  <head>
  <title>Risultati SGS boot4 </title>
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
   <h2>Inserimento risultati di Calcio</h2>
          <p> I dati calcistici vengono aggiornati dal sito di Diretta.it che ha la situazione di tutte le partite al mondo.<br>
  A noi ci servono come Storico e come Analisi, per analizzare alcuni eventi futuri.<br> Il sito di Diretta.it Italia c'e tutto  estrapolo solo qualche dato. I dati vengono copiati e incollati direttamente  dalla pagina risultati di Diretta it, possono essere incollati tra loro anche piu eventi.<br> Questa foto spiega come  questo esempio e del campionato tedesco e indica l'area che viene copiata.  </p>
        <p><a class="btn btn-primary btn-lg" href="#" role="button">Learn more &raquo;</a></p>
      </div>
  </div>
  <div class="container">
    <!-- Example row of columns -->
        <div class="row">
           <div class="col-md-3">
                  <h5>Foto 1</h5>
                 
                <img src="./image/cutTedCampionato.png"  alt="foto 2018/2019"class="img-thumbnail" > 
                
          </div>
          <div class="col-md-9">
            <h5>Risultati: 1 </h5>
         
              Sono cambiati i campi e a destra sono comparsi i primi tempi delle partite ! prima era più semplice,ora i campi sono sul centrale e a destra c'e il primo tempo. 
              
              Nota:<br>
              Un strano comportamento e' quando i dati vengono correttamente inseriti nel database e quello che viene restituito  e' una query vuota.
              <br>
              Codeigniter intercetta  l'evento prima  e restituisce un errore che pero non e  "query empty";
            </div>
        </div>
      </div> <!-- /container -->
<hr>
  <div class="container">
    <!-- Example row of columns -->
    <div class="row">
       <div class="col-md-3">
              <h5>Foto 2</h5>
        <img  src="./image/CampionatoSpagnolo.png" class="img-thumbnail" alt="foto 2020" >  
            
      </div>
      <div class="col-md-9">
        <h5>Risultati: 2 </h5>     
          Sono cambiati i campi e a destra sono comparsi i primi tempi delle partite ! prima era più semplice,ora i campi sono sul centrale e a destra c'e il primo tempo. <br>
          
          Nota:<br>
          Un strano comportamento e' quando i dati vengono correttamente inseriti nel database e quello che viene restituito  e' una query vuota.
          <br>
          Codeigniter intercetta  l'evento prima  e restituisce un errore che pero non e  "query empty";<br>
            Roma 20 June 2020 (Saturday) Si da il caso che quando la query che  viene costruita, anche molto lunga , insert int table values(xx,xx);
          ogni insert viene così accorpata e separata dal ";"  .  Hai praticamente separato le istruzioni SQL   con il separatore di php  Array Explode(";") in questo modo veniva cancellato valore ;  e l'inserimento falliva.
        </div>
    </div>  
  </div> <!-- /container -->

 <hr>

 <div class="container">
    <!-- Example row of columns -->
    <div class="row">
      
      <div class="col-md-12">
        <h2>Filtra gli elementi </h2> 
            <form   method="POST"  action="index.php?/Welcome/risInsert/777">       
               Filtra elementi
            <select name="campionato">
                <?php  echo $tipologia_squadre; ?>
              </select>
              <input type="submit" name="invia">
            </form>
      Ti ricorda gli ultimi elementi inseriti in   quella campionato      <?php  echo $sqlresult; ?>
  

  <?php  echo $ultimiElementiINseriti ;  ?>


  

      </div>
    </div>
    <hr>
  </div> <!-- /container -->

 <div class="container">
    <!-- Example row of columns -->
    <div class="row">
      <div class="col-md-12">
        <h2>Inserimento Risultati: </h2>

              
          <form    method="POST"  action="index.php?/Welcome/GetFromDirettaForm">
              Per comprendere quali giornate sono state già inserite nel software.
              <select id="campionato" name="campionato">
              <?php  echo $tipologia_squadre; ?>
              </select>

              <select id="EventoDataAnno"   name="EventoDataAnno" >
                <option value="2017" >2017</option>
                <option value="2018" >2018</option>
                <option value="2019" >2019</option>
                <option value="2020" selected="selected" >2020</option>
                <option value="2021" >2021</option>
                <option value="2022" >2022</option>
              </select>
              Giornata:<input type="number" id="Giornata"  min=1 max =50 name="Giornata" class="Giornata" size=3>
                  
              <table>
                <thead>  
                  <tr>
                    <td> Giorno  </td>
                    <td> ora  </td>
                    <td> Squadra A </td>
                    <td> Squadra B</td>
                    <td> Risultato </td>
                  </tr>
                </thead>
              </table>

              <TEXTAREA id="pdftable"  NAME='pdftable' ROWS='10' COLS='70' WRAP='OFF'></TEXTAREA><br>             
              <TEXTAREA hidden=true NAME='pdfTableprima' ROWS='20' COLS='70' WRAP='OFF'><?php echo $pdfTableprima; ?></TEXTAREA>
              
              <input id="Prepara" type='submit' value="Prepara" class="btn btn-primary"   >

                  
          </form>
      </div>
  
      <?php  echo $NumeriEventiInGioranta ;  ?>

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
$(".Giornata").on( "click", function(e) {
		var  va= null ;       
		va = $(this).val();
		va++; // prepara per la successiva
		localStorage.setItem("Giornata",va );
		var CampionatoOdiero  =       $("#campionato").val();
		var Anno = $("#EventoDataAnno").val();
		localStorage.setItem("CampionatoOdiero",CampionatoOdiero );
		localStorage.setItem("Anno",Anno );
		console.info("Registrato gioranata " + va);
  });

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
