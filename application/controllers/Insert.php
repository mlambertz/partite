<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** 
 * A Insert class
 *
 * 
 * @return = string  
 */

class Insert extends CI_Controller {

    /** 
     * A Insert class
     *
     * 
     *  @return = string  
     */

    public function index()
    {
        $this->load->library('table');
        $this->load->database();
        $query = $this->db->query("SELECT * FROM pronostici where data >=  now() and segno1 < '1.25' or   segno2 < '1.25'");
        $this->load->view('insertView');
    }
}
