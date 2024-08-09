@guest

@else
@extends('layouts.dashboard')
@section('css')
<!-- showing work order status -->
    <style>
        .loading {
            background: lightgrey;
            padding: 15px;
            position: fixed;
            border-radius: 4px;
            left: 50%;
            top: 50%;
            text-align: center;
            margin: -40px 0 0 -50px;
            z-index: 2000;
            display: none;
        }

        a, a:hover {
            color: white;
        }

        .form-group.required label:after {
            content: " *";
            color: red;
            font-weight: bold;
        }
    </style>
@endsection
@section('section')
<style>


label {
   font-weight: normal;
   font-size: 13px;
  
}


</style>


<?php 
 //print_r($temparr);
?>

<form method="post" action="{{action('work_orderController@status')}}" class="form-inline" style='min-height:1500px'>

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5px'><b>Work Order Status</b></font><br><br>

<div class='userflex-container'>

<div>
      <label style='font-weight: normal;font-size: 13px;'>Composition :&nbsp;</label>
      <input list="compo"onfocus='this.select()' name="compo" id="compo1" value='<?php echo $compo?>' onfocusout='compovalidation();' class="form-control input-sm">
      <datalist id="compo" name="compo">
          <?php
          foreach ($compo_data as $key => $value)
          {
            echo "<option value='".$compo_data[$key]->compo_name."' >".$compo_data[$key]->compo_name."</option>";
          }
          ?>
      </datalist>

  </div>

  <div>
  <label style='font-weight: normal;font-size: 13px;'>Size :&nbsp;</label>
  <input list="size" onfocus='this.select()' name="size" id="size1" value='<?php echo $size?>' onfocusout='sizevalidation();' class="form-control input-sm">
        <datalist id="size" name="size">

          <?php
          foreach ($so_data as $key => $value)
          {
            echo "<option value='".$so_data[$key]->Size."' >".$so_data[$key]->Size."</option>";
          }

          ?>
        </datalist>
  </div>

  <div>
                            <label style='font-weight: normal;font-size: 13px;'> Party Name :&nbsp;</label>
                            <input onfocus='this.select()' list="party_name" name="party_name" id="party_name1" value='<?php echo $party?>' onfocusout='companyvalidation();' class="form-control input-sm"  >
                            <datalist  id="party_name" name="party_name" >
                            <?php
                                foreach ($sundry as $key => $value)
                                {
                                  echo "<option value='".$sundry[$key]->party_name."' >".$sundry[$key]->party_name."</option>";
                                }
                                ?>
                            </datalist>  

        </div>


  <!-- Anjali Omkar : 13-06-2022 : SMI-144 : Add status cmb  -->
  <div>
  <label style='font-weight: normal;font-size: 13px;'>Status :&nbsp;</label>   
  <select name="status" id="status"  class="form-control input-sn">
  <option value=''>Select</option>

  <option value='ready' <?php if($status == 'ready') { ?> selected ="selected" <?php } ?> >Ready</option>
  <option value='draw_planned' <?php if($status == 'draw_planned') { ?> selected ="selected" <?php } ?> >Draw-Planned</option>
  <option value='draw_started' <?php if($status == 'draw_started') { ?> selected ="selected" <?php } ?>>Draw-Started</option>
  <option value='draw_finished' <?php if($status == 'draw_finished') { ?> selected ="selected" <?php } ?>>Draw-Finished</option>
  <option value='annealing' <?php if($status == 'annealing') { ?> selected ="selected" <?php } ?>>Annealing</option>
  <option value='invoice_gen' <?php if($status == 'invoice_gen') { ?> selected ="selected" <?php } ?>>Invoice- Generated</option>
  </select>  
  </div>     

<div><button type="submit" id="login-button" class="btn btn-primary" style="margin-top:0px">Submit</button></div>

<div><input type="submit" id="submit" name='submit' class="btn btn-primary" style="margin-top:0px" value='Clear Selection'></div>
     
  


</div>

<br>

<?php
      //  print_r($temparr);
       //echo $status ;
    // print_r($drawarr);
     // foreach($drawarr as $key=>$value)
       // {
         //  echo $key;
         /*  print_r($value['Machine_no'][0]);  echo '<br>';
          echo count($value['Machine_no']);

          print_r($value['planning_status'][0]);  echo '<br>';
          echo count($value['planning_status']); */
         
        //}   

     // print_r($work_orders); //exit;
     // print_r($MAXDRAWIDQRY2);    echo '<br>';
     /*echo count($drawarr); echo '<br>';

      foreach($drawarr as $key=>$value)
        {
          echo $key;  echo '<br>';
          echo $value[WT] ;
        }  


       //print_r($annealingarr);

        /* foreach($annealingarr as $key=>$value)
        {
          echo $key;  echo '<br>';
          echo $value[WO] ; echo '<br>';
          echo $value[size] ; echo '<br>';
          echo $value[WT] ; echo '<br>';         
        }  */

        /* foreach($work_orders as $key => $value)
        {
         echo $value->tempwoid  ; echo '<br>';
        } */
        
        
     
?>

   <div class="tableFixHead" style='padding:0px;margin:0px;border:1px solid #ddd'>  
  <table  class='table table-bordered' id='demo' style="word-wrap:break-word;padding:0px;margin:0px;">
    <thead >

    <tr>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align:top;width:45px;">
              Sales_Order<br> No
            </th>
        <th style="vertical-align: top;width:45px;">
              Work_Order <br>No
            </th>
        <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        <th style="vertical-align:top" >
              Party_Name
              </th>
      <th  style="vertical-align:top;width:50px;text-align:left">
                    Composition
                    </th>
      <th style="vertical-align:top;width:44px;">
                          Wo_size
                          </th>
      <th style="vertical-align:top;width:43px;">
         Die_Size
        </th>
      <th style="vertical-align:top;width:43px;">
          WO_QTY
                        </th>
      <th style="vertical-align:top;width:75px;">Actual_QTY
      </th>

      <th style="vertical-align:top;width:55px;">
                WO_Status
      </th>
        <th style="vertical-align:top;width:55px;">
                      Inv_no
        </th>
        <th style="vertical-align:top;width:90px;">
              Inv_Date
        </th>
        <th style="vertical-align:top;width:55px;">
                  inv_Qty
        </th>


          </tr>
    </thead>
      

    <tbody>

      <?php
       
      if(empty($work_orders[0]))
      {
        echo "<tr><td colspan='12'><center><br><br><br><font color='red'><h2><b>No Data Found</b></h2></font></center></td></tr>";
      }
       ?>
     
        <?php
        $total= 0;
        $i    = 0;
        foreach($work_orders as $final_data)
        {
          ?>
           <tr>
          <td style="vertical-align: top" align="center">{{$final_data->so_id}}</td>
          <td style="vertical-align: top" align="center">{{$final_data->id % 1000}}</td>
          <td style="vertical-align: top;text-align:left" >{{$final_data->party_name}}</td>
          <td style="vertical-align: top;text-align:left" >{{$final_data->Composition}}</td>
          <td style="vertical-align: top" align="center">{{$final_data->Size}}</td>
         <!--  @if($final_data->Die_size != '')
          <td style="vertical-align: top" align="center">{{$final_data->Die_size}}</td>
          @else
            <td style="vertical-align: top" align="center">{{$final_data->Size}}</td>
          @endif -->
     
          <td style="vertical-align: top" align="center">{{$final_data->WO_process_size}}</td>
          



          <td style="vertical-align: top" align="center">{{$final_data->Quantity}}</td>

          <?php
           if($final_data->WO_process_status == 'ready'  && $temparr[$i] > 0  )  
                {
                  ?>
                  <td style="vertical-align: top;text-align:left"><font color='Green'><b>{{$temparr[$i].' kgs  Ready to Dispatch '}}</b></font></td>
                  <?php
                }    

          elseif($final_data->WO_process_status == 'draw')
                {
                 
                        ?>
                        <td style="vertical-align: top;text-align:left" >
                        <?php

                       
                         foreach($drawarr as $key=>$value)
                         {//foreach starts
                                  if((count($value[Started]) > 0  && $key == $final_data->tempwoid ) || ($status == 'draw_started' && $key == $final_data->tempwoid))
                                  {?>
                                        <P style="color:blue"><b>It is running in Draw Machine No 
                                        <?php
                                         $value[Started] = array_unique($value[Started]);
                                        for($counter = 0 ; $counter < count($value[Started]) ; $counter++)
                                        {  
                                            $temp = '';
                                            if($counter > 0)
                                            {
                                              $temp.= ' , ';
                                            }
                                            echo  $temp.= $value[Started][$counter];
                                        }
                                        ?>
                                        </b></P> 
                                    <?php
                                  }
                                  

                                  elseif((count($value[planned]) > 0  &&  count($value[Started]) <= 0  && $key == $final_data->tempwoid) || ($status == 'draw_planned' && $key == $final_data->tempwoid))
                                  {?>
                                        <p style="color:orange" ><b>It is planned in Draw Machine No 
                                        <?php
                                         $value[planned] = array_unique($value[planned]);
                                        for($counter = 0 ; $counter < count($value[planned]) ; $counter++)
                                        {
                                          $temp = '';
                                          if($counter > 0)
                                          {
                                            $temp.= ' , ';
                                          }
                                          echo  $temp.= $value[planned][$counter];
                                        }
                                        ?>
                                        </b></p> 
                                    <?php
                                  }

                                  elseif((count($value[finished]) > 0  &&  count($value[planned]) <=0 && count($value[Started]) <= 0 && $key == $final_data->tempwoid) || ($status == 'draw_finished' && $key == $final_data->tempwoid))
                                  {?>
                                        <p style="color:brown" ><b>It is finished in Draw Machine No 
                                        <?php
                                        $value[finished] = array_unique($value[finished]);
                                        for($counter = 0 ; $counter < count($value[finished]) ; $counter++)
                                        {
                                          $temp = '';
                                          if($counter > 0)
                                          {
                                            $temp.= ' , ';
                                          }
                                          echo  $temp.=  $value[finished][$counter];
                                        }
                                        ?>
                                        </b></p> 
                                    <?php
                                  }
                                  
                        
                        }//foreach ends
                        ?>
                        </td>
                        <?php                         
                           
                     
                }
          else if($final_data->WO_process_status == 'annealing')     
                {
                  
                   foreach($annealingarr as $key=>$value)
                     {
                        if($final_data->tempwoid == $value[WO] && $value[status] == 'started')
                         {
                           ?>
                           <td style="vertical-align: top;text-align:left" ><font color='orange'><b>Annealing: {{$value[WT]}} Kgs running in size {{ $value[size] }} mm  </b></font></td> 
                           <?php
                         }
                         if($final_data->tempwoid == $value[WO] && $value[status] == 'completed')
                         {
                           ?>
                           <td style="vertical-align: top;text-align:left" ><font color='orange'><b>Annealing: {{$value[WT]}} Kgs finished in size {{ $value[size] }} mm  g</b></font></td> 
                           <?php
                         }   
                     } 
                }  

         
            else   
                {
                  ?>
                  <td style="vertical-align: top;text-align:left" ><font color='RED'><b>{{'Not In Process'}}</b></font></td>
                  <?php
                } 


                
                if($final_data->WO_status == 'pending')    
                {
                  ?>
                  <td style="vertical-align: top" align="center"><font color='BLUE'><b>{{$final_data->WO_status}}</b></font></td>
                  <?php
                } 
                else
                {
                  ?>
                   <td style="vertical-align: top" align="center"><font color='Green'><b>{{$final_data->WO_status}}</b></font></td>
                  <?php
                }

                if($final_data->inv_no > 0) 
                {
                
                   ?>
                   <td style="vertical-align: top" align="center"><font color='GREEN'><b>{{$final_data->inv_no}}</b></td>
                   <td style="vertical-align: top" align="center"><font color='GREEN'><b>{{ date('d-m-Y',strtotime($final_data->invdate))}}</b></td>
                   <td style="vertical-align: top" align="center"><font color='GREEN'><b>{{$final_data->final_qty}}</b></td>
                  <?php
                }
                else
                {
                   ?>
                    <td style="vertical-align: top;text-align:left"  colspan="3"><font color='RED'><b>Invoice is Not Generated</b></font></td>
                   <?php

                }
                /* if($final_data->date != '')
                {   
                   ?>
                   <td style="vertical-align: top;text-align:left"  colspan="3"><font color='RED'><b>Invoice is Not Generated</b></font></td>
                   <?php

                } */
                /* if($final_data->final_qty != '')
                {
                  ?>
                   <td style="vertical-align: top" align="center"><font color='GREEN'><b>{{$final_data->final_qty}}</b></td>
                  <?php

                }
               */
                $total=$total + $final_data->Quantity;
                $i++;
                ?>
                </tr>
                <?php
        }
      
        ?>
     
      <tr>
      <td style="vertical-align: middle" align="center"><b>WO_TOTAL<b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b>{{$total}}<b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>
      <td style="vertical-align: middle" align="center"><b><b></td>

      <tr>
    </tbody>

 </table>
 </div>
</form>
@endguest
@stop
<!-- composition validation -->
<script type='text/javascript'>
function compovalidation()
{
  var compo = document.getElementById('compo1').value;
  //alert(compo);
  var compoarray = <?php echo $compo_data;?>;
  //console.log(compoarray);
  var compo_flag = 0;
  for(var i=0; i < compoarray.length; i++)
  {
    if(compoarray[i].compo_name == compo)
    {
      compo_flag = 1;
      break;
    }
    else
    {
      compo_flag = 0;
    }

  }
  if(compo_flag == 0 && compo != '')
  {
    alert('Please Select Valid Composition');
    $('#compo1').val('');
    $('#compo1').focus();
  }
}
</script>
<!-- size validation -->
<script type='text/javascript'>
function sizevalidation()
{
  var size = document.getElementById('size1').value;
  //alert(company);
  var sizearray = <?php echo$so_data;?>;
  var size_flag = 0;
  for(var i=0; i < sizearray.length; i++)
  {
    if(sizearray[i].Size == size)
    {
      size_flag = 1;
      break;
    }
    else
    {
      size_flag = 0;
    }

  }
  if(size_flag == 0 && size != '')
  {
    alert('Please Select Valid Size');
    $('#size1').val('');
    $('#size1').focus();
  }
}
</script>
<!-- company validation -->
<script type='text/javascript'>
function companyvalidation()
{
  var company = document.getElementById('party_name1').value;
  //alert(company);
  var companyarray = <?php echo$sundry;?>;
  var company_flag = 0;
  for(var i=0; i < companyarray.length; i++)
  {
    if(companyarray[i].party_name == company)
    {
      company_flag = 1;
      break;
    }
    else
    {
      company_flag = 0;
    }

  }
  if(company_flag == 0 && company != '')
  {
    alert('Please Select Valid Party Name');
    $('#party_name1').val('');
    $('#party_name1').focus();
  }
}
</script>
