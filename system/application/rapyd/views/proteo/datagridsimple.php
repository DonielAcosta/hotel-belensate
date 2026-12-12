<?php 
// Datagrid para Simple  
//
?>
<div class="mainbackground" style="padding:2px;clear:both;">
	<table id="simpletabla" class="simpletabla">
		<tr>
<?php 
//table-header
foreach ($headers as $column){
	if(!isset($column["attributes"])) $column["attributes"]='align="right" style="font-size:10px;"';
	if (in_array($column["type"], array("orderby","detail"))){
		echo '<td>'.$column["label"].'</td>';
	} elseif ($column["type"] == "clean"){
		echo '<td class="simplehead" '.$column["attributes"].'>'.$column["label"].'</td>';
	} elseif (in_array($column["type"], array("normal"))){
		echo '<td class="simplehead" '.$column["attributes"].'>'.$column["label"].'</td>';
	} 
};

// End table-header 
echo '</tr>';
//table-rows
if (count($rows)>0){
	$rowcount=0;
	foreach ($rows as $row){
		$rowcount++;
		if($rowcount % 2){ 
			echo '<tr class="odd">';
		}else{ 
			echo '<tr class="even">';
		} 
		foreach ($row as $cell){ 
			if ($cell["type"] == "detail"){
				echo '<td class="simplerow" '.$cell["attributes"].' >';
				echo '	<a  href="'.$cell["link"].'">'.$cell["field"];
				echo '		<img src="'.$this->rapyd->get_elements_path('elenco.gif').'" width="16" height="16" border="0" align="absmiddle" />';
				echo '	</a>';
				echo '</td>';
			} elseif ($cell["type"]=="clean") {
				echo '<td class="simplerow" '.$cell["attributes"].'>'.$cell["field"].'</td>';
			} else {
				echo '<td class="simplerow" '.$cell["attributes"].'>'.$cell["field"].'&nbsp;</td>';
			}
		}
	echo '</tr>';
	} // endforeach;
} //table-rows?>
	</table>
