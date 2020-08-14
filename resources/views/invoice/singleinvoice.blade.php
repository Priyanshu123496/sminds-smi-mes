<style>
.page-break {
    page-break-after: always;
}
</style>
<?php
if($test_inv != "")
{
echo"<div class='page-break'>";

	echo $test_inv_header1.$test_inv;


echo"</div>";
echo"<div class='page-break'>";

	echo $test_inv_header2.$test_inv;


echo"</div>";
echo"<div class='page-break'>";

	echo $test_inv_header3.$test_inv;


echo"</div>";
}
if($r_tc != "")
{

  echo"<div class='page-break'>";

  	echo $r_tc;

  echo"</div>";
}

if($pack_hed1 != "")
{
  echo"<div class='page-break' >";
  echo"<table align='center'>";
  echo"<tr>";
  echo"<td>";
  echo $pack_hed1;
  echo"</td>";
  echo"</tr>";
  echo"</table>";
  echo"</div>";
}




?>
