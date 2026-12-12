<?php
class xlsordc extends Controller {

	function __construct(){
		parent::__construct();
	}

	function index(){
	}

	function ver($numero=''){
		$this->load->library('XLSencabezadodetalle');
		if(!empty($numero) && ($numero!='')){
			$dbnumero = $this->db->escape($numero);
			$row      = $this->datasis->damerow("SELECT a.fecha,a.numero,a.peso,a.arribo,a.proveed,
	a.nombre,a.condi,
	a.montotot AS totals,
	a.montoiva AS iva,
	a.montonet AS totalg,
	b.direc1 AS direccion,
	b.rif,
	CONCAT_WS('',TRIM(a.condi1),TRIM(a.condi2),TRIM(a.condi3)) AS obs
	FROM ordc AS a
	JOIN sprv AS b ON a.proveed=b.proveed
	 WHERE numero=${dbnumero}");
				$mSQL_2   = "SELECT a.codigo, b.alterno, a.descrip AS desca, a.cantidad AS cana, a.costo AS preca, a.importe,
				b.tdecimal, a.recibido, (a.cantidad/IF(COALESCE(b.fracci,1)>0,COALESCE(b.fracci,1),1)) AS divi
			FROM itordc AS a
			JOIN sinv AS b ON a.codigo=b.codigo WHERE numero=${dbnumero}";


			if(!empty($row)){
				$numero    =$row['numero'];
				$fecha     =$row['fecha'];
				$proveed   =$row['proveed'];
				$rifci     =$row['rif'];
				$direccion =$row['direccion'];
				$nombre    =$row['nombre'];
				$peso      =$row['peso'];
				$pestotalgo=$row['iva'];
				$totalg    =$row['totalg'];
				$totals    =$row['totals'];
				//$vd        =$row['vd'];
				//$vd        =$vd.' '.$this->datasis->dameval('SELECT nombre FROM vend WHERE vendedor='.$this->db->escape($vd));
				$iva       =$row['iva'];
				//$inicial   =$row['inicial'];

				$xls = new XLSencabezadodetalle($mSQL_2);
				$xls->setHeadValores('TITULO1');
				$xls->setSubHeadValores('TITULO2','TITULO3');
				$xls->setTitle1('Orden De Compra');

				$xls->AddCol('codigo'   ,10  ,'Codigo'      ,'L' ,8);
				$xls->AddCol('desca'    ,40  ,'Descripcion' ,'L' ,8);
				$xls->AddCol('cana'     ,10  ,'Cantidad'    ,'C' ,8);
				$xls->AddCol('preca'    ,10  ,'Precio'      ,'R' ,8);
				$xls->AddCol('importe'  ,10  ,'Importe'     ,'R' ,8);
				//$xls->tcols();//escribe todas la columnas

				$xls->Header();

				//$xls->setTitle3("Encabezado");

				$selrow=array(
					'Proveedor'      =>$proveed,
					'RIF/CI'       =>$rifci,
					'Nombre'       =>$nombre,
					'Direccion'    =>$direccion
				);
				$xls->setTitle2('Encabezado');
				$xls->encabezado($selrow);
				//$xls->encabezado($row);//escribe todo los campos de la consulta

				$selrow=array(
					'Numero'       =>$numero,
					'Fecha'        =>$fecha,
					'Peso'         =>$peso,
				);
				$xls->encabezado($selrow,2,3,7);//encabezado(array,ColumnaEtiqueta,ColumnaValor,Fila)

				$xls->setTitle2('Detalle');
				$xls->detalle();

				$selrow=array(
					'IVA'       =>$iva,
					
					'Subtotal'  =>$totals,
					'Total'     =>$totalg
				);
				$xls->setTitle2('Totales');
				$xls->encabezado($selrow);

				$xls->Footer();
				$xls->Output();
			}
		}
	}
	function verd($numero=''){
		$this->load->library('XLSencabezadodetalle');
		if(!empty($numero) && ($numero!='')){
			$dbnumero = $this->db->escape($numero);
			$row      = $this->datasis->damerow("SELECT a.fecha,a.numero,a.peso,a.arribo,a.proveed,
				a.nombre,a.condi,
				a.montototd AS totalsd,
				a.montoivad AS ivad,
				a.montonetd AS totalgd,
				b.direc1 AS direccion,
				b.rif,
				CONCAT_WS( '',TRIM(a.condi1),TRIM(a.condi2),TRIM(a.condi3)) AS obs
				FROM ordc AS a
				JOIN sprv AS b ON a.proveed=b.proveed WHERE numero=${dbnumero}");
						$mSQL_2   = "SELECT a.codigo, b.alterno, a.descrip AS desca, a.cantidad AS cana, a.costod AS precad, a.imported,
					b.tdecimal, a.recibido, (a.cantidad/IF(COALESCE(b.fracci,1)>0,COALESCE(b.fracci,1),1)) AS divi
				FROM itordc AS a
				JOIN sinv AS b ON a.codigo=b.codigo WHERE numero=${dbnumero}";

			if(!empty($row)){
				$numero    =$row['numero'];
				$fecha     =$row['fecha'];
				$proveed   =$row['proveed'];
				$rifci     =$row['rif'];
				$direccion =$row['direccion'];
				$nombre    =$row['nombre'];
				$peso      =$row['peso'];
				$pestotalgo=$row['ivad'];
				$totalg    =$row['totalgd'];
				$totals    =$row['totalsd'];
				//$vd        =$row['vd'];
				//$vd        =$vd.' '.$this->datasis->dameval('SELECT nombre FROM vend WHERE vendedor='.$this->db->escape($vd));
				$iva       =$row['ivad'];
				//$inicial   =$row['iniciald'];

				$xls = new XLSencabezadodetalle($mSQL_2);
				$xls->setHeadValores('TITULO1');
				$xls->setSubHeadValores('TITULO2','TITULO3');
				$xls->setTitle1('Presupuesto');

				$xls->AddCol('codigo'   ,10  ,'Codigo'      ,'L' ,8);
				$xls->AddCol('desca'    ,40  ,'Descripcion' ,'L' ,8);
				$xls->AddCol('cana'     ,10  ,'Cantidad'    ,'C' ,8);
				$xls->AddCol('precad'    ,10  ,'Precio'      ,'R' ,8);
				$xls->AddCol('imported'  ,10  ,'Importe'     ,'R' ,8);
				//$xls->tcols();//escribe todas la columnas

				$xls->Header();

				//$xls->setTitle3("Encabezado");

				$selrow=array(
					'Proveedor'      =>$proveed,
					'RIF/CI'       =>$rifci,
					'Nombre'       =>$nombre,
					'Direccion'    =>$direccion
				);
				$xls->setTitle2('Encabezado');
				$xls->encabezado($selrow);
				//$xls->encabezado($row);//escribe todo los campos de la consulta

				$selrow=array(
					'Numero'       =>$numero,
					'Fecha'        =>$fecha,
					'Peso'         =>$peso,
				);
				$xls->encabezado($selrow,2,3,7);//encabezado(array,ColumnaEtiqueta,ColumnaValor,Fila)

				$xls->setTitle2('Detalle');
				$xls->detalle();

				$selrow=array(
					'IVA'       =>$iva,
					
					'Subtotal'  =>$totals,
					'Total'     =>$totalg
				);
				$xls->setTitle2('Totales');
				$xls->encabezado($selrow);

				$xls->Footer();
				$xls->Output();
			}
		}
	}
}
