@guest

@else
@extends('layouts.dashboard')

@section('section')
<!-- display uts test record for selected workorder -->
<form method="post" action="{{action('uts_testController@wo_uts_rcd')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">
<!--<div class="container">

--><div class="float-right">
      <input type="submit"  name='submit' id="login-button" class="btn btn-primary" style="color: white" value='Back'></button>
</div>
  <center><h2>Record of Selected WO</h2></center>
  
<div class="tableFixHead" style='overflow-x:scroll;margin:0.5%;padding:0px;'>
    <table  class='table table-bordered table-condensed' style='padding:0px;margin-left:0px;word-wrap:break-word;border:1px solid #ccc;vertical-align:top;' id='potable'>
       <thead>
      <tr>
          <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align: middle">
              Wo No.
            </th>

          <th style="vertical-align: middle">
              Bundle No
              </th>
          <th style="vertical-align: middle">
            Composition
            </th>
          <th style="vertical-align: middle">
              Semi Final Size
            </th>
          <th style="vertical-align: middle">
            Final Size
            </th>
          <th style="vertical-align: middle">
              Bundle WT
            </th>
          <th style="vertical-align: middle">
            Max Load
            </th>
          <th style="vertical-align: middle">
            Max Elogation
            </th>
          <th style="vertical-align: middle">
            Break Load
            </th>
          <th style="vertical-align: middle">
                Break Elogation
            </th>
          <th style="vertical-align: middle">
              UTS
              </th>


      </tr>
      </thead>
        </nav>
      <tbody>

        <?php
        $c = count($wo_list);
						//echo $c;
				$total=0;
				$final_total = 0;
        foreach($wo_list AS $wokey => $wovalue)
      {
        $qty=0;
        $fmin_u = 0;
        $fmax_u = 0;
        $fmin_e = 0;
        $fmax_e = 0;
        //comparing the wo no with the value of work order wo_|id
        foreach($work_orders AS $key => $value)
        {
          if($wovalue == $work_orders[$key]->id)
          {
            foreach($bun_data AS $ukey => $uvalue)
            {
              //if it is same then the data of testing is diplayed from the uts_test array
              if($bun_data[$ukey]->wo_id == $wovalue)
              {
                echo "<tr class='normalRow'>";
                  $round_wo = $bun_data[$ukey]->wo_id % 1000;
                  echo "<td><font color='RED'><b>".$round_wo."</b></font></td>";
                  echo "<td><font color='RED'><b>".$bun_data[$ukey]->bundle_no."</b></font></td>";
                  echo "<td><font color='RED'><b>".$work_orders[$key]->Composition."</b></font></td>";
                  echo "<td><font color='RED'><b>".$work_orders[$key]->semi_final."</b></font></td>";
                  echo "<td><font color='RED'><b>".$bun_data[$ukey]->f_size."</b></font></td>";
                  echo "<td><font color='RED'><b>".$bun_data[$ukey]->net_wt."</b></font></td>";
                  $qty=$qty+$bun_data[$ukey]->net_wt;
                  $final_total = $final_total + $bun_data[$ukey]->net_wt;
                  echo "<td><font color='RED'><b>".$bun_data[$ukey]->max_load."</b></font></td>";
                  echo "<td><font color='RED'><b>".$bun_data[$ukey]->max_elog."</b></font></td>";
                  echo "<td><font color='RED'><b>".$bun_data[$ukey]->break_load."</b></font></td>";
                  echo "<td><font color='RED'><b>".$bun_data[$ukey]->break_elog."</b></font></td>";
                  echo "<td><font color='RED'><b>".$bun_data[$ukey]->uts."</b></font></td>";


                  //maximun-minimun finding of uts

                  if($bun_data[$ukey]->uts != "0" && $bun_data[$ukey]->max_elog != "0")
                  {
                    if($fmin_u == 0)
                    {
                      $fmin_u = $bun_data[$ukey]->uts;
                    }
                    if($fmin_u > $bun_data[$ukey]->uts)
                    {
                      $fmin_u = $bun_data[$ukey]->uts;
                    }
                    if($fmax_u == 0)
                    {
                      $fmax_u = $bun_data[$ukey]->uts;
                    }
                    if($fmax_u < $bun_data[$ukey]->uts)
                    {
                      $fmax_u = $bun_data[$ukey]->uts;
                    }
                    //maximun-minimun of  elogation
                    if($fmin_e == 0)
                    {
                      $fmin_e = $bun_data[$ukey]->max_elog;
                    }
                    if($fmin_e > $bun_data[$ukey]->max_elog)
                    {
                      $fmin_e = $bun_data[$ukey]->max_elog;
                    }
                    if($fmax_e == 0)
                    {
                      $fmax_e = $bun_data[$ukey]->max_elog;
                    }
                    if($fmax_e < $bun_data[$ukey]->max_elog)
                    {
                      $fmax_e = $bun_data[$ukey]->max_elog;
                    }
                  }

                echo "</tr>";

              }
            }
          }
        }
        //total qty calculating of that wo
        if($qty !=0 )
        {
          if($total < $c)
          {
            echo "<tr>";
              echo "<td></td>";
              echo "<td></td>";
              echo "<td></td>";
              echo "<td></td>";
              echo "<td><font color='RED'><b>WO Total</b></font></td>";

              echo "<td><font color='RED'><b>".$qty."</b></font></td>";
              echo "<td></td>";
              echo "<td>Min = ".$fmin_e."<br>Max = ".$fmax_e." </td>";

              echo "<td></td>";
              echo "<td></td>";
              echo "<td>Min = ".$fmin_u."<br>Max = ".$fmax_u." </td>";
            echo "</tr>";

          }
          $total++;
        }
        else
        {
          echo "<tr>";
          echo "<td colspan='4' ></td>";
          //if testing is not done then a blue colored error shown that testing not done
          echo "<td colspan='2' ><font color='BLUE'><b>WO no. ".$wovalue." Testing not available</b></font></td>";
          echo "<td colspan='5' ></td>";


            echo "</tr>";

        }
      }
      echo "<tr>";
            echo "<td></td>";
            echo "<td></td>";
            echo "<td></td>";
            echo "<td></td>";
            echo "<td><font color='RED'><b>Final Total</b></font></td>";
            echo "<td><font color='RED'><b>".$final_total."</b></font></td>";
            echo "<td></td>";
            echo "<td></td>";
            echo "<td></td>";
            echo "<td></td>";
            echo "<td></td>";

      echo "</tr>";

         ?>
        </tbody>

    </table>
    </div>
  </form>
@endguest
@stop
</div>
