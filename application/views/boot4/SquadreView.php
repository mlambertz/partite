<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="en">
  <head>
    <title>11SGS -Risultati Squadre</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">


	<link href="https://fonts.googleapis.com/css?family=Alef" rel="stylesheet"> 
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
  <link href="./awesome5/css/all.css" rel="stylesheet"> <!--load all styles -->


  <link rel="stylesheet" type="text/css" href="css.css">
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
            <a class="nav-link dropdown-toggle active" href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-home"></span> Eventi</a>
            <div class="dropdown-menu" aria-labelledby="dropdown01">
              <a class="dropdown-item" href="./index.php?/welcome/?filtraData=oggi"><i class="fas fa-calendar-day"></i> Oggi</a>
              <a class="dropdown-item" href="./index.php?/welcome/?filtraData=domani" ><i class="fas fa-birthday-cake"></i> Domani</a>
              <a class="dropdown-item" href="./index.php?/welcome/?filtraData=all" ><i class="fas fa-calendar-week"></i> Tutti/ All </a>
            </div>
          </li>



          
         <li class="nav-item dropdown">
           <a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-spinner"></i>Squadre</a>
           <div class="dropdown-menu" aria-labelledby="dropdown02">

             <a class="dropdown-item" href="https://www.asianodds.com/en">Analis Extra</a>


             <a class="dropdown-item" href="./index.php?/Commenti">Commenti</a>
             <a class="dropdown-item" href="./index.php?/Analisi" >Analisi</a>
             <a class="dropdown-item" href="./index.php?/Squadre" ><i class="fas fa-spinner"></i>Squadre</a>
             <a class="dropdown-item" href="./index.php?/Risultati" aria-hidden="true" >  Risultati</a>


             <a class="dropdown-item" href="https://www.sofascore.com/it/" aria-hidden="true" target="_blank" > <span class="fa fa-table"></span> Ris. Sofascore.</a>


             <a target="_blank" href=" https://www.diretta.it/calcio/inghilterra/premier-league/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Premier League</a> 

             <a target="_blank" href="https://www.diretta.it/calcio/germania/bundesliga/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati BudenLiga</a> 
             <a target="_blank" href="https://www.diretta.it/calcio/spagna/laliga/risultati/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Liga Spagnola</a>   
             <a target="svenska" href="https://www.diretta.it/calcio/svezia/allsvenskan/risultati/"  class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span> Risultati Svezia</a>   
             <a target="_blank"  href="https://www.diretta.it/calcio/austria/tipico-bundesliga/classifiche/?t=foCMES4l&ts=OCEZ9kid" class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span>Austria Bundensliga</a>           


             <a target="_blank"  href="https://www.diretta.it/calcio/francia/ligue-1/" class="dropdown-item " aria-hidden="true" ><span class="fa fa-table"></span>Risultati Francia liga1 </a>           

             <a  class="dropdown-item " href="https://www.diretta.it/serie-b/risultati/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie B</a>
             <a  class="dropdown-item " href="https://www.diretta.it/squadra/crotone/d8H0SxkJ/classifiche/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie B 19/20</a>



             <a  target="seriaa" class="dropdown-item" href="https://www.diretta.it/serie-a/risultati/" aria-hidden="true" ><span class="fa fa-table"></span> Risultati Serie A</a>   
             <a target="germania" class="dropdown-item " href="https://www.diretta.it/calcio/germania/bundesliga/"  aria-hidden="true" > <span class="fa fa-table"></span> Risultati BudenLiga</a>   
           </div>
         </li>

          
          <li class="nav-item  ">  </li>
          <li class="nav-item">
            <a class="nav-link" href="./index.php?/welcome/formPdf" >In.to Quote</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="./index.php?/welcome/risInsert" > <span class="fa fa-bars"></span> In.to Risultati</a>
          </li>

          <li class="nav-item">
                <a target="_risultati" class="nav-link" href="./index.php?/calendario"><i class="fas fa-plus"></i> Calendario </a>
              </li>



          <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="dropdown02" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="fa fa-credit-card"></span> Scommesse</a>
                  <div class="dropdown-menu" aria-labelledby="dropdown02">
                      <a class="dropdown-item" href="./index.php?/scommesse/?like=scommesse&limit=15" >Tutti 15</a>
                    <a class="dropdown-item" href="./index.php?/scommesse/?like=scommesse&limit=30" >Tutti 30</a>
                    <a class="dropdown-item" href="./index.php?/scommesse/?like=scommesse30&limit=90" >Quelle scelte</a>
                    <a class="dropdown-item" href="./index.php?/grafico/" >Grafico</a>


                  </div>
                </li>


          
          <li class="nav-item">
            <a class="nav-link active "  href="./index.php?/welcome/BilanciamentoRiscio"><span class="fa fa-balance-scale"></span> Bilanciamento</a>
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


	<!-- fine Barra di navigazione  -->

    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#">Home</a></li>
      <li class="breadcrumb-item ">Analisi</li>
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
    <li><a class="nav-item nav-link " href="#tabs-1"><i class="fas fa-spinner"></i> Squadre</a></li>
    <li><a class="nav-item nav-link " href="#tabs-2"><i class="fas fa-plus"></i> Inserisci Squadra</a></li>  

    <li><a class="nav-item nav-link " href="#tabs-3"><i class="fas fa-list"></i> Serie A</a></li>
    <li><a class="nav-item nav-link " href="#tabs-4"><i class="fas fa-list"></i> Serie B</a></li>
    <li><a class="nav-item nav-link " href="#tabs-5"><i class="fas fa-list"></i> Svezia</a></li>
    <li><a class="nav-item nav-link " href="#tabs-8"><i class="fas fa-list"></i> Japan1</a></li>
    <li><a class="nav-item nav-link " href="#tabs-9"><i class="fas fa-list"></i> Bunden</a></li>
    <li><a class="nav-item nav-link " href="#tabs-10"><i class="fas fa-list"></i> Francia</a></li>



    <li><a class="nav-item nav-link " href="#tabs-6"><i class="far fa-gem"></i> Top Team</a></li>  
    <li><a class="nav-item nav-link " href="#tabs-7"><i class="fas fa-gem"></i> Top over 25 </a></li>  
  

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

        <img src="./image/Altre/SerieA.png" width="5%" height="5%">

          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite    <i class="fab fa-deezer"></i>  <?php echo $numeroSquadreA; ?><br>
        <?php echo $squadreA; ?>
          
        </div>


      </div>
  </div>

  
  <div id="tabs-4">
      <div>           
        <img src="./image/Altre/SerieB.png" width="6%" height="6%">

          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite     <i class="fab fa-deezer"></i> Serie B : <?php echo $numeroSquadreB; ?>       <br>

                   <?php echo $squadreSerieB; ?>                     
        </div>
      </div>
  </div>  
  
  <div id="tabs-5">
      <div>  
        
          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite   <i class="fab fa-deezer"></i>   <?php echo $numeroSvezia; ?>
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

        </p> <div >       Squadre gia inserite      Top Team <i class="fab fa-deezer"></i>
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
        <img src="https://www.diretta.it/res/image/data/Wl7emOgU-M7T8eC1n.png" width="100px" height="100px">
        
          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite     <i class="fab fa-deezer"></i> <?php echo $numeroSquadreJ1; ?>
<br>

          <?php echo $squadreSerieJ1; ?>
       </div>


      </div>
  </div>


  
  <div id="tabs-9">
      <div>   
        
          <!-- fine   invio tutti i dati  -->

          <img src="https://www.diretta.it/res/image/data/Q1BvWoB7-KfVhu7bI.png" width="100px" height="100px">
         <div >       Squadre gia inserite   <i class="fab fa-deezer"></i> <?php echo $numeroSquadreDE; ?> 
         <br>

            <?php echo $squadreSerieDE; ?>
       </div>


      </div>
  </div>


  
  <div id="tabs-10">
      <div>   
        
          <!-- fine   invio tutti i dati  -->
         <div >       Squadre gia inserite    <i class="fab fa-deezer"><?php echo $numeroSquadreFR; ?>
           
<br>
           <?php echo $squadreSerieFR; ?>
         </div>  
        


      </div>
  </div>




</div> <!-- fine della tab   per i  -->



     <a href="https://www.diretta.it/classifiche/UqQ8LECO/WOO1nDO2/#table;overall" target="_blank" >Lista squadre inglesi </a>



   
   	<!-- Dialog history team -->
		
        <div id="HistoryTeam" title="Storico:">
	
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
  
    $(".cancella").html("<i class='fa fa-trash' aria-hidden='true'></i>");
$(".edit").html("<i class='far fa-edit' aria-hidden='true'></i>");
// init datatable  do si
$('#tableSquadre').DataTable( { "pageLength": 25});


       


$( "#SearchTeamData" ).on( "click", function(e) {
    //mk console.log("ci seiiiii22");
//./index.php?/welcome/ajax_squadra
    //invio
   var  va = $("#SearchTeamDataSquadra" ).val();    

    //var va = 'roma';
    $.get("./index.php?/welcome/ajax_squadra/?",{squadra: va}, function(result){
        //mk console.log(" coomento >" + result  );
              // converte da jason a ogetto jquery
              
              $("#TableRisutatiTeam").html(result);
             // updateListing(data[x]);
          } );      

        $( "#HistoryTeam" ).dialog( "open" );
        e.preventDefault();


      });});


  </script>

  <script>
  	$( function() {
  		$( "#tabs" ).tabs();
  	} );
  </script>
</html> 