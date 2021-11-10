<style>
.page-break {
    page-break-after: always;
}
</style>
<?php
if($finalpdf1 != "")
{
echo"<div class='page-break'>";

	echo $finalpdf1;


echo"</div>";
}
if($finalpdf2 != "")
{
echo"<div class='page-break'>";

	echo $finalpdf2;

echo"</div>";
}
if($finalpdf3 != "")
{
echo"<div class='page-break'>";

	echo $finalpdf3;


echo"</div>";
}
if($final_tc != "")
{

  echo"<div class='page-break'>";

  	echo $final_tc;

  echo"</div>";
}
if($r_tc != "")
{

  echo"<div class='page-break'>";

  	echo $r_tc;

  echo"</div>";
}
if($final_pack != "")
{
  echo"<div class='page-break' >";
  echo"<table align='center'>";
  echo"<tr>";
  echo"<td>";
  echo $final_pack;
  echo"</td>";
  echo"</tr>";
  echo"</table>";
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
if($final_env != "")
{
  echo"<div class='page-break'>";
  echo"<table align='left' style='transform: rotate(-90deg);margin-top:30%;margin-left:10%;'>";
  echo"<tr>";
  echo"<td>";
  echo"<br>";
  echo"<br>";
  echo"<br>";
  echo"<br>";
  echo"<br>";
  echo"<br>";
	echo $final_env;
  echo"</td>";
  echo"</tr>";
  echo"</table>";
  echo"</div>";
}
if($finaltrans != "")
{
  echo"<div class='page-break'>";
    //echo "transporter list";
  echo $finaltrans;
  echo"</div>";
}
?>
