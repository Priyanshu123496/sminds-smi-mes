<form method="POST" action="{{action('uts_testController@grosswt')}}">
    {{ csrf_field() }}
<?php
echo"</br>";


echo "<div class='table-responsive'><table  class='table table-bordered' cellpadding='5' cellspacing='5'>";
echo "<tr class='success'>";
echo "<td>Bundle No</td>";
echo "<td>Net WT</td>";
echo "<td>Gross WT</td>";
echo "</tr>";

$i = 1;
foreach($uts_tests AS $key => $value)
{
    $grosswt_ctrlid = 'sensor_gross_wt'.$i;
    echo "<tr>";
      echo "<td>".$uts_tests[$key]->bundle_no."</td>";
      echo "<td>".$uts_tests[$key]->net_wt."</td>";
      //Priyanshu : commenting till new weight module is installed.
      
      echo "<td><input type='hidden' name='sensor_gross_wt[]' id='".$grosswt_ctrlid."' /><input type='number'  step='any' name='wt[]' value='".$uts_tests[$key]->gross_weight."' style='width:100px; font-size:20; height:30px; align:center;' onfocus='weight(this, $i);'></td>";
      //echo "<td><input type='number' step='0.001' name='wt[]' value='".$uts_tests[$key]->gross_weight."' style='width:100px; font-size:20; height:30px; align:center;'></td>";
      echo "<input type='hidden' name='wo_id[]' value='".$uts_tests[$key]->bundle_no."'>";
        echo "<input type='hidden' name='id[]' value='".$uts_tests[$key]->wo_id."'>";
    echo "</tr>";
    $i++;
}

echo "<tr>";

echo "<td></td>";
echo "<td><input type='submit' name='submit' value='submit'></td>";
echo "<td></td>";
echo "</tr>";
echo "</table></div>";
echo "</form>";
?>
