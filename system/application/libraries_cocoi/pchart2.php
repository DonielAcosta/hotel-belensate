<?php

include('pChart2/pBubble.php');
include('pChart2/pCharts.php');
include('pChart2/pColorGradient.php');
include('pChart2/pColor.php');
include('pChart2/pData.php');
include('pChart2/pDraw.php');
include('pChart2/pException.php');
include('pChart2/pIndicator.php');
include('pChart2/pPie.php');
include('pChart2/pPyramid.php');
include('pChart2/pRadar.php');
include('pChart2/pScatter.php');
include('pChart2/pSpring.php');
include('pChart2/pStock.php');
include('pChart2/pSurface.php');

use pChart\pColor;
use pChart\pDraw;
use pChart\pPie;
use pChart\pCharts;

class imgraf{

	function imgraf(){

	}

	function pie($valores=array(),$label=array(),$titulo=''){
		$_label = array();
		foreach($label as $la){
			$_label[] = (mb_strlen($la)>15)? mb_substr($la,0,14).'...' : $la;
		}

		$ColorBlack = new pChart\pColor(0,0,0,100);
		$ColorWhite = new pChart\pColor(255,255,255,100);

		$pic = new pDraw(300,200,TRUE);
		$pic->myData->addPoints($valores,'ScoreA');
		$pic->myData->setSerieDescription('ScoreA','A');
		$pic->myData->addPoints($_label,'Labels');
		$pic->myData->setAbscissa('Labels');
		if(!empty($titulo)){
			$pic->setFontProperties(['FontName'=>'system/fonts/Cairo-Regular.ttf','FontSize'=>8,'Color'=>new pColor(80)]);
			$pic->drawText(150,15,$titulo,['Color'=>$ColorBlack,'FontSize'=>9,'Align'=>TEXT_ALIGN_BOTTOMMIDDLE]);

		}

		$chart = new pPie($pic);
		$pic->setShadow(TRUE,['X'=>3,'Y'=>3,'Color'=>new pColor(255,255,255,10)]);
		$chart->draw3DPie(85,90,['WriteValues'=>TRUE, 'Radius'=>70,'DataGapAngle'=>12,'DataGapRadius'=>10, 'ValuePadding'=>10,'Border'=>TRUE, 'ValueColor'=>$ColorBlack, 'SkewFactor'=>.6, 'ValuePosition'=>PIE_VALUE_OUTSIDE, 'SliceHeight'=>15]);
		$chart->drawPieLegend(185,40,['Color'=>new pColor(200,200,200,20)]);

		return $pic->toBase64();
	}

	function bar($valores=array(),$label=array(),$titulo=''){
		$maxval=0; $om=1;
		if(count($valores)>0){
			$maxval = max($valores);
			while($maxval/$om>100) $om=$om*10;
		}

		if($om>1){
			foreach($valores as $ind=>$val){
				$valores[$ind] = round($valores[$ind]/$om,2);
			}
		}

		$pic = new pDraw(300,200, TRUE);
		$Palette = [
			new pColor(188,224,46), new pColor(224,100,46),
			new pColor(224,214,46), new pColor(46,151,224),
			new pColor(176,46,224), new pColor(224,46,117),
			new pColor(92,224,46) , new pColor(224,176,46)
		];

		$pic->myData->addPoints($valores,'Y');
		$pic->myData->setAxisName(0,'x'.number_format($om,0,',','.'));
		$pic->myData->addPoints($label,'X');
		$pic->myData->setAbscissa('X', ['Name' => '']);

		if(!empty($titulo)){
			$pic->setFontProperties(['FontName'=>'system/fonts/Cairo-Regular.ttf','FontSize'=>8,'Color'=>new pColor(80)]);
			$pic->drawText(150,15,$titulo,['Color'=> new pChart\pColor(0,0,0,100),'FontSize'=>9,'Align'=>TEXT_ALIGN_BOTTOMMIDDLE]);
		}

		$pic->setAntialias(FALSE);
		$pic->setFontProperties(['FontName'=>'system/fonts/Cairo-Regular.ttf','FontSize'=>7]);
		$pic->setGraphArea(40,30,290,180);

		$scaleSettings = ['GridColor'=>new pColor(200),'DrawSubTicks'=>TRUE,'CycleBackground'=>TRUE];
		$pic->drawScale($scaleSettings);

		$pic->setShadow(TRUE,['X'=>1,'Y'=>1,'Color'=>new pColor(0,0,0,10)]);

		(new pCharts($pic))->drawBarChart(['Surrounding'=>-30,'InnerSurrounding'=>30,'Interleave'=>0,'OverrideColors'=>$Palette]);

		return $pic->toBase64();
	}

	function line($valores=array(),$titulo='',$label=array()){
		$maxval=0; $om=1;
		if(count($valores)>0){
			$maxval = max($valores);
			while($maxval/$om>100) $om=$om*10;
		}

		if($om>1){
			foreach($valores as $ind=>$val){
				$valores[$ind] = round($valores[$ind]/$om,2);
			}
		}

		$pic = new pDraw(300,200,TRUE);
		$pic->myData->addPoints($valores,'Probe 1');
		$pic->myData->addPoints($label,'Labels');
		$pic->myData->setAxisName(0,'x'.number_format($om,0,',','.'));
		$pic->myData->setSerieDescription('Labels','Months');
		$pic->myData->setAbscissa('Labels');
		$pic->setAntialias(FALSE);

		if(!empty($titulo)){
			$pic->setFontProperties(['FontName'=>'system/fonts/Cairo-Regular.ttf','FontSize'=>8,'Color'=>new pColor(80)]);
			$pic->drawText(150,15,$titulo,['Color'=> new pChart\pColor(0,0,0,100),'FontSize'=>9,'Align'=>TEXT_ALIGN_BOTTOMMIDDLE]);
		}

		$pic->setFontProperties(['FontSize'=>7]);
		$pic->setGraphArea(40,15,290,180);
		$pic->drawScale(['XMargin'=>10,'YMargin'=>10,'Floating'=>TRUE,'GridColor'=>new pColor(200),'DrawSubTicks'=>TRUE,'CycleBackground'=>TRUE]);
		$pic->setAntialias(TRUE);

		(new pCharts($pic))->drawLineChart();
		return $pic->toBase64();
	}
}
