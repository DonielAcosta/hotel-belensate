<?php

/**
 * ProteoERP
 *
 * @autor    Andres Hocevar
 * @license  GNU GPL v3
*/

class Persdoc extends Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->library('rapyd');
		//$this->modulo=741;
	}
	
	function principal() {
		$pers = $this->datasis->damereg('SELECT * FROM pers WHERE id='.$this->uri->segment(4));
		$this->db->query("INSERT IGNORE INTO itcdoc (documento,codigo,entregado) SELECT id, '".$pers['codigo']."', 'N' FROM cdoc");	
		$data['content'] = '<h1>'.$pers['nombre'].' '.$pers['apellido']. '  ' .$pers ['codigo'] . '  '.  '</h1>';

		//$this->datasis->modulo_id($this->modulo,1);
		$this->rapyd->load('datagrid','dataform','fields');
		$control = $this->uri->segment(4);

		function descheck($entregado, $id){
			$entregado;
			$data = array(
				'name'    => 'consigna'.$id,
				'id'      => 'consigna'.$id,
				'value'   => $entregado,
				'title'   => 'Documentos Consignados',
				'checked' => $entregado=='S' ? true:false,
				'onchange'=> 'consigna('.$id .')',
			);

			return form_checkbox($data);
		}

		$grid = new DataGrid('Documentos consignados');
		$grid->use_function('descheck');
		$grid->db->select('b.descrip, b.status, a.codigo, a.entregado entrego, a.documento, a.id');
		$grid->db->from('itcdoc AS a');
		$grid->db->join('cdoc   AS b', 'a.documento = b.id  ');
		$grid->db->where("a.codigo = '".$pers['codigo']."'");
		$grid->db->orderby('a.id');

		
		$grid->column('Doc' , '<#documento#>');
		$grid->column('Nombre' ,    '<#descrip#>');
		$grid->column('Entregado'   ,"<descheck><#entrego#>|<#id#></descheck>","align=center");
		$grid->build();

		$data['script'] ='<script type="text/javascript">
			function consigna(id){
				$.post("'.site_url('nomina/persdoc/gconsigna').'/"+id);
			};
		</script>';

		
		$data['script'] .= script('jquery.js');
		$data['script'] .= script('jquery-ui.js');
		$data['content'] .= $grid->output;// ."<input type=button value='' onclick='traeid();'>";
		$data['head']    = $this->rapyd->get_head().'<style type="text/css">#reglastabla tr:hover { background-color: #ffff99; }</style>';
		$data['title']   = heading('Documentos Consignados');
		$this->load->view('view_ventanas', $data);
		
	}

/*******************************************
//Funcion para cambiar el estado
//
 */
	function gconsigna(){
		$id = $this->uri->segment(4);
		
		$mSQL="UPDATE itcdoc SET entregado=IF(entregado='N','S','N') WHERE id=".$this->db->escape($id) ;
			
		$this->db->query($mSQL);
			
		echo $mSQL;
	}
	
}
