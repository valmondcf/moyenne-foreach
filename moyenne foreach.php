<?php
$resultat =[
	['mat'=>'prog' , 'coeff'=>1, 'note'=>11.5],
	['mat'=>'CEJM' , 'coeff'=>3, 'note'=>15],
	['mat'=>'reseau' , 'coeff'=>1, 'note'=>20],
	['mat'=>'fondamentaux' , 'coeff'=>1, 'note'=>14.5],
	['mat'=>'BDD' , 'coeff'=>1, 'note'=>17],
	['mat'=>'cybersecu1' , 'coeff'=>2, 'note'=>12.5],
	['mat'=>'cybersecu2' , 'coeff'=>2, 'note'=>14.5]
];
$sum=0;
$total=0;
foreach($resultat as $toto)
{
	$sum=$sum + $toto['note']*$toto['coeff'];
	$total=$total + $toto['coeff'];
};
$moyenne=$sum/$total;
	if ($moyenne>10)
		echo 'Bravo !';
	if ($moyenne==10)
		echo 'Juste';
	if ($moyenne<10)
		echo 'faut bosser';
	echo ' votre moyenne :'.$moyenne;
?>