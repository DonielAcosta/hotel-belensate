<?php
/*
SELECT `a`.`tipo`, `a`.`id`, `a`.`codigo`, `a`.`descrip`,
	`a`.`precio1` AS precio, `a`.`precio2` AS precio2, `a`.`precio3` AS precio3,
	`a`.`barras`, `b`.`nom_grup`, `b`.`grupo` AS grupoid, `c`.`descrip` AS nom_linea,
	`c`.`linea`, `d`.`descrip` AS nom_depto, `d`.`depto` AS depto, `a`.`pfecha1` AS cfecha, `a`.`iva`
FROM (`sinv` AS a)
JOIN `grup` AS b ON `a`.`grupo`=`b`.`grupo`
JOIN `line` AS c ON `b`.`linea`=`c`.`linea`
JOIN `dpto` AS d ON `c`.`depto`=`d`.`depto`
*/

$titulo1 = $this->datasis->traevalor('TITULO1');
$rif     = $this->datasis->traevalor('RIF');

$cant = $this->input->post('cant');
$mSQL = $this->input->post('consul');
$query= $this->db->query($mSQL);
$rows = $query->result();
foreach($rows as $items){
    $precio   = floatval($items->precio);
    $base     = round($precio*100/(100+$items->iva),2);
    $impuesto = $precio-$base;

?>
N
q392
Q248,24+0
S3
D8
ZT
TTh:m
TDy2.mn.dd
O
A3,3,0,1,1,2,R,"<?php echo addslashes($titulo1); ?>"
A3,30,0,1,1,1,N,"<?php echo addslashes($rif); ?>"
A6,55,0,2,1,1,N,"<?php echo addslashes(substr(trim($items->descrip),0,28)); ?>"
A110,200,0,1,2,2,N,"<?php echo nformat($precio);   ?>"
A100,160,0,1,2,2,N,"<?php echo nformat($impuesto); ?>"
A100,120,0,1,2,2,N,"<?php echo nformat($base);     ?>"
A6,160,0,1,1,3,N,"IVA <?php echo intval($items->iva); ?>%: "
A6,120,0,1,1,3,N,"PMVP Bs: "
A10,80,0,3,1,1,N,"<?php echo addslashes($items->codigo); ?>"
A6,200,0,1,1,3,N,"TOTAL Bs: "
A6,80,0,3,1,1,N,"COD: "
A370,170,3,1,1,1,N,"FECHA MARCAJE: "
A380,170,3,1,1,1,N,"<?php echo date('d/m/Y'); ?>"
P<?php echo $cant; ?>
<?php } ?>
