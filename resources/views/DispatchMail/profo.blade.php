<!-- pdf formatting for proforma invoice -->
<style>
.page-break {
    page-break-after: always;
}
</style>
<?php
if($profo_inv != "")
{
echo"<div class='page-break'>";
echo $profo_inv;
echo"</div>";
}




?>
