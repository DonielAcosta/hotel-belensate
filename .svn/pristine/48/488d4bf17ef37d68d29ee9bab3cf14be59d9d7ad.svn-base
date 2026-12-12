<?php
class Dashboard extends Controller {
	var $cant;

	function __constuct(){
		parent::__constuct();
		$this->load->library('svggraf');
		$this->cant=10;
	}

	function index(){
		$this->load->library('rapyd');
		$salida = '
<div class="wrapper">
	<div class="menu">
		<a href="#" class="active">Profile</a>
		<a href="#">Notifications</a>
		<a href="#">Payments</a>
		<a href="#">Settings</a>
	</div>
</div>
<div class="container">
	<div class="quote">
		<p>“The success combination in business is: Do what you do better... and: do more of what you do.”</p>
		<span>- David J. Schwartz</span>
	</div>
	<div class="quote">
		<p>“Give out what you most want to come back.”</p>
		<span>- Robin Sharma</span>
	</div>
	<div class="quote">
		<p>“You don\'t have to be great at something to start, but you have to start to be great at something.”</p>
		<span>- Zig Ziglar</span>
	</div>
</div>';
		
	
		$style = '
<style>
	* {box-sizing: border-box; }
	body { margin: 0;}
	#main {display: flex;min-height: calc(100vh - 20vh);}
	#main > article {flex: 1;}
	#main > nav, #main > aside {
		flex: 0 0 10vw;
		background: beige;
	}
	#main > nav {order: -1;}
	header, footer, article, nav, aside {
		padding: 1em;
	}
	header, footer {
		background: yellowgreen;
		height: 5vh;
	}
</style>
';


		$salida = '
	<header>Header</header>
	<div id="main">
		<article>Article</article>
		<nav>Nav</nav>
		<aside>Aside</aside>
	</div>
	<footer>Footer</footer>

';

/*
		$style = '
<style>
.container {
	display: flex;
}

.quote {
  margin: 10px;
  padding: 1.5rem;
  background-color: #DBEAFE;
  border-radius: 10px;
}
.quote p {
  margin: 0 0 0.5rem;
  font-family: serif;
  font-style: italic;
  font-size: 1.2rem;
  color: #333;
}
.quote span {
  font-size: 0.9rem;
  color: #787878;
}

.wrapper {
  padding: 3rem;
  text-align: center;
  color: #333;
  background-color: #DDD6FE;
}

.menu {
  background-color: white;
  padding: 0.5rem;
  border-radius: 2rem;
}

.menu a {
  background-color: #EFF6FF;
  padding: 0.6rem 1.5rem;
  border-radius: 2rem;
  color: black;
  text-decoration: none;
  font-size: 0.9rem;
}

.menu a.active {
  background-color: #3B82F6;
  color: white;
}

/* Generic Styles End * /

.menu {
  display: flex;
  justify-content: space-between;
}

</style>';
*/
		$data['head']    = $this->rapyd->get_head().script("jquery.js");
		$data['content'] = $salida;
		$data['style']   = $style;
		//$data['script']  = $script;
		$this->load->view('view_ventanas', $data);


	}

	function ufactura(){
		$mSQL="SELECT fecha,nombre,totals FROM sfac ORDER BY fecha DESC LIMIT $this->cant ";
		$row=array();
		$query = $this->db->query($mSQL);
		foreach ($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}

	function ucompra() { //scst
		$mSQL="
			SELECT fecha,recep,numero,nombre,montonet,vence,credito 
			FROM scst 
			ORDER BY fecha DESC 
			LIMIT $this->cant ";
		$row=array();
		$query= $this->db->query($mSQL);
		foreach($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}

	function ulogusu(){ //logusu
		$mSQL="SELECT usuario,fecha,hora,modulo FROM logusu ORDER BY fecha DESC LIMIT $this->cant ";
		$row=array();
		$query= $this->db->query($mSQL);
		foreach($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}

	function ustra(){  //stra
		$mSQL="SELECT numero,fecha,envia,recibe,observ1,observ2,totalg,usuario,hora,transac FROM stra ORDER BY fecha DESC LIMIT $this->cant ";
		$row=array();
		$query= $this->db->query($mSQL);
		foreach($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}
	
	function uscliente(){ //scli
		$mSQL="SELECT cliente,nombre,contacto,grupo,gr_desc,formap,tipo,dire11,dire12,ciudad1,dire21,ciudad2,telefono,telefon2,zona,cuenta,repre,comisio,rifci,tiva,nomfis,riffis FROM scli ORDER BY cliente DESC LIMIT $this->cant ";
		$row=array();
		$query= $this->db->query($mSQL);
		foreach($query->result_array() as $row)
			$retorna[]=$row;
		echo json_encode($retorna);
		$query->free_result();
	}
}
?>
