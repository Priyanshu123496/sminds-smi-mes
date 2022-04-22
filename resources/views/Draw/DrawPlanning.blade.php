@guest

@else
@extends('layouts.header')
@section('css')


@endsection
@section('content')

<form method="post" action="{{action('DrawController@drawplanning')}}" class="form">

<center>
 <font size='5px'><b>Draw Planning</b></font><br>
</center>

<hr/>

<center>
  		<br><br>

          <?php  echo $drawPlanning_data ;?>

          <br>

          <?php //echo $CounterQry ; ?>

  			<table border='1' height='20%' width='70%' cellspacing='0' cellpadding='4'>
            <thead>
  			    <tr>
                    <th>(मशीन न.)<br>Machine No</th>
                    <th>(वर्क आर्डर न.)<br>Wo No</th>
                    <th>(स्टार्ट साइज)tempCounter<br>Inlet wire Size</th>
                    <th>(डाई साइज)MWoCounter<br>Die Size</th>
                    <th>(स्टेटस)<br>Status</th>
  			    </tr>
            </thead>
            <tbody>         
              
                @foreach($drawPlanning_data as $index => $temp)
                <?php $count = "3"; ?>
                     
                    <tr>
                        <td rowspan ="$count">
                        {{$temp->MachineNo }} 
                        </td>
                      
                        <td>  </td>
                        <td> </td>
                        <td> {{$temp->WO[0]->WO_Status }} </td>
                    </tr>
                    @for( $i=1; $i< $count; $i++ )
                    <tr
                        <td> </td>
                        <td> </td>
                        <td> {{$temp->WO[$i]->WO_Status }} </td>
                    </tr>
                    @endfor
                @endforeach
               
                </table>
            
            <br><br>

            <div style='float:left;width:45%;margin-left:5%'>
            <select name="draw" style="width:250px; font-size:40;"  required >
        						<option value="no">Select Draw</option>
        						<option value="1">Draw 1</option>
        						<option value="2">Draw 2</option>
        						<option value="3">Draw 3</option>
        						<option value="4">Draw 4</option>
        						<option value="5">Draw 5</option>
                                <option value="6">Draw 6</option>
        						<option value="7">Draw 7</option>
        	 </select>
             </div>

             <div style='float:left;width:45%;text-align:left'>
                   <button>Add work Order</button>
             </div>

</center>
</form>

@endguest