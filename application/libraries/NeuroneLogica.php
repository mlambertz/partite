<?php


class Neuronelogica extends Squadra
{
	
	 public function __construct($params)
        {
                // Do something with $params

        	 // Assign the CodeIgniter super-object
                $this->CI =& get_instance();
        }

	public function Main  ($value='')
	{
		
		
	}


	 function SquadraA($nome ) {
		$a = new Squadra($nome );
		echo ">" . $a->nomeSquadra ; 

		 

	}
	 function SquadraB($nome ) {
		$b = new Squadra($nome );
	}
	 function NeuroneBias(){
	}
}


class Squadra 
{
	
	public   $nomeSquadra = "" ;
	
	public $giornate = 6 ; // ultime 6 giornate 
	public $partiteVinte  =0 ;
	public $partitePerse = 0 ;
	public $partitePareggiate = 0 ;
	
	public $golfatti =0 ;
	public $golsubiti =0 ;
	
	public function __construct( $nome  )
	{
		# code...
		$this->nomeSquadra = $nome ; 
		echo $this->nomeSquadra ; 

	}
	
	function setNome($nome){
		$this->nomeSquadra = $nome ;		
	}

	 function getNome()
	{
		

		return $this->nomeSquadra ;
	}
	function  getCalcolo(){
		$ret = $this->partiteVinte * $this->golfatti * $this->golsubiti ; 	
		return $ret ;
	}
	function set_partiteVinte ($d ) {
		$this->partiteVinte = $d  ;
	}
	function set_partitePerse ($d ) {
		$this->partitePerse =$d ;
	}
	function set_partitePareggiate ($d ) {
		$this->partitePareggiate =$d  ;
	}
	function set_golfatti($d ) {
		$this->golfatti =$d ;
	}
	function set_golsubiti($d ) {
		$this->golsubiti =$d ;
	}
	function get_partiteVinte (){
		return $this->partiteVinte  ;
	}
	function get_partitePerse (){
		return $this->partitePerse  ;
	}
	function get_partitePareggiate (){
		return $this->partitePareggiate  ;
	}
	function get_golfatti(){
		return $this->golfatti ;
	}
	function get_golsubiti(){
		return $this->golsubiti ;
	}
}
