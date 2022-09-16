@extends('layouts.dashboard')
@section('section')

<style>label{font-weight: normal;font-size: 13px;}</style>
<form method="post" class="form-inline" name="form" enctype="multipart/form-data">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<center>
 <font size='5px'><b> Sales Report </b></font>
</center>

<?php //print_r($sales_data);
     
?>

<div class="userflex-container">

      

      <div>
      <input type="submit" id="submit" name="submit" class="btn btn-primary" value="Display">
      </div>

      <div>  
      <a href="{{url('/invoice/c_invoice_data')}}"  ><input type="button" name="submit" value="Clear Selection" id="login-button" class="btn btn-primary" ></a>
      </div>

</div>

<br>

<div class="userflex-container">
               
                

                <div>
                            <label > Party Name :&nbsp;</label>
                            <input list="p_name" name="p_name"  id='p_name1' class="form-control input-sm" value="{{ $pname }}"  > 
                            <datalist id="p_name" name="p_name"  >
                            <?php
                            
                              foreach ($sundry_data as $key => $value)
                              {
                                echo "<option value='".$sundry_data[$key]->party_name."' >".$sundry_data[$key]->party_name."</option>";
                              } 
                              ?>
                            </datalist>  

                  </div>

</div>  

<br>

<div class="tableFixHead"  style='width:99%;margin:0.5%;padding:0px;'>
      <table id='demo' >
    <thead>

    <tr>
      <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
        
      
        <th style='vertical-align:top;'><div style="width:100px">Party Name</div></th>
        <th style='vertical-align:top;'><div style='width:100px'>Cumulative Invoice Value</div></th>
        <th style='vertical-align:top;'><div style='width:100px'>Created At</div></th>
        <th style='vertical-align:top;'><div style='width:100px'>Updated At</div></th>
    </tr>     
    
    </thead>
  
    <tbody>
        <?php 
        if($sales_data)
        foreach($sales_data as $key=>$value)  { ?> 
        <tr>
            <td><?php echo $sales_data[$key]->party_name; ;?></td>
            <td><?php echo $sales_data[$key]->cumulative_invoice_value;?></td>
            <td><?php echo $sales_data[$key]->created_at ;?></td>
            <td><?php echo $sales_data[$key]->updated_at ;?></td>
           
        </tr>
        <?php } ?>
    </tbody>

</form>


@stop

@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>

@endsection
