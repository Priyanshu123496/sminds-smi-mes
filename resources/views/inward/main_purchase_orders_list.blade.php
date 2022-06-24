<!-- Anjali Omkar : 23-06-2022 : SMI-149 : List Main purchase order -->
@extends ('layouts.dashboard')
@section('section')

<form method="post" action="{{action('InwardController@main_purchase_orders_list')}}"  class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center><font size='5%'><b>Main Purchase Order List &nbsp;&nbsp;</b></font></center><br>

<div class="userflex-container">
      <div>
      <a onclick="printDiv();"
         class="btn btn-primary" >Print</a>
      </div>
      
      <div>
      <a href='#' class="btn btn-primary" >Clear Selection</a>
      </div>

      <div>
         <label for="searchstatus">From Date:&nbsp;</label>
         <input  id="searchdate" placeholder="From Date" name="fromdate"
         type="date" id="fromdate"    value='<?php  echo $fromdate;?>'   class="form-control input-sm " />
      </div>

      <div>
         <label for="searchstatus">To Date:&nbsp;</label>
         <input  id="todate" placeholder="To Date" name="todate"
         type="date"   value='<?php  echo $todate;?>'   class="form-control input-sm " />
      </div>

      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Display'>
      </div>
      
      <div>
      <input type="submit" id="submit" name='submit' class="btn btn-primary"  value='Delete' onclick="return confirm('Are you sure ?');">
      </div>


      
     
  </div>
</div>

<?php //print_r($main_purchase_orders);?>


<div class="tableFixHead" style='overflow-x:scroll;width:99%;margin:0.5%;padding:0px;'>
    <table  class='table table-bordered' style='padding:0px;margin-left:0px;word-wrap:break-word;border:1px solid #ccc' id='sotable'>
       <thead>
      <tr>
           
             <th style='vertical-align:top' >
                <div style='width:45px;text-align:left;vertical-align:top'> मेन प.आ.न.</div>
              </th>

             <th style='vertical-align:top' >
                <div style="vertical-align:top">तारीख़</div>
            </th>
            
             <th style='vertical-align:top'  >
            <div style='width: 175px;vertical-align:top'>पार्टी नाम</div>
            </th>
              
             <th style='vertical-align:top' >
            <div style='width: 50px;vertical-align:top'>आयटम</div>
            </th>  
           
             <th style='vertical-align:top'  class='numericvalcol'>
            <div style='width:50px;vertical-align:top' >  रेट</div>
            </th>

            <th style='vertical-align:top'  class='numericvalcol'>
            <div style='width:50px;vertical-align:top' > क्वांटिटी </div>
            </th>

             <th style='vertical-align:top'  style='vertical-align:top'><div style='width:40px;text-align:center'>डिलीट</div></th>

        </tr>
        </thead>

        <tbody>
                  <?php foreach($main_purchase_orders as $mp_order)  {?>
                  <tr>
                      
                       @php
                        if($mp_order->status != 'reviewed')
                        {
                        @endphp  
                        <th style="vertical-align:top ;" ><div style='width:60px; word-wrap: break-word'><a class="btn btn-primary" title="Edit" href="{{url('Inward/main_purchase_orders_update/'.$mp_order->id)}}">
                              {{ $mp_order->id  }} </div></a>&nbsp;&nbsp;&nbsp;&nbsp;</th>

                              @php
                        }

                           else
                           {
                        @endphp
                              <th style="vertical-align:top ;"><div style='width: 40px; word-wrap: break-word;'>{!! Form::label("id",$mp_order->id,["class"=>"form-control btn-sm",'id'=>'focus','readonly', "style"=>"font-size:14px"]) !!}</div></th>
                           @php
                           }
                  @endphp
                       
                       
                      
                       <th>{{ $mp_order->date }} </th>
                       <th>{{ $mp_order->party_name }} </th>
                       <th>{{ $mp_order->item}}</th>
                       <th>{{ $mp_order->item_qty }}</th>
                       <th>{{ $mp_order->item_rate }} </th>
                       <th>
                       <?php if($mp_order->status == 'pending') { ?>
                        <input type='checkbox' name='chklistdel[]' id='chklistdel' class="chklistdel"  value= "{{$mp_order->id }} "    >
                        <?php } ?>
                       </th>

                  </tr>
                  <?php } ?>
       </tbody>   

</table>       



</form>

@endsection