<?php 
/*echo 'aaa';
$dateString = '04:48:34.040';
$dateParts = date_parse( $dateString );
$timeString = $dateParts['hour'] . ':' . $dateParts['minute'] . ':' . $dateParts['second'];
echo  floatval($dateParts['fraction']) +$dateParts['minute'];*/

$d = new DateTime("00:"."49:34.2");
$d2 =new DateTime("00:"."48:33.1");
print_r($d2->diff($d));
$t= $d2->diff($d,true);
echo "<br/>";


echo $t->format("%H:%I:%S.%F");

?>