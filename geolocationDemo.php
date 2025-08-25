<?php                  

define("ROOTPATH", $_SERVER['DOCUMENT_ROOT']);

include_once(ROOTPATH.'db/oracledbobject.class.php');
include_once(ROOTPATH.'db/oracle_db.class.php');
include_once(ROOTPATH.'classes/fus_conn_feasibility.class.php');
include_once(ROOTPATH.'classes/fus_geo_ststus.class.php');

$query="select *
  from (select ROWNUM rnum,
               FUS_CRONE_ROW_COUNT,
               fcf_feasibility_id,
               FCRC_ID,a.fcf_city,
               a.fcf_state,a.fcf_address1,
               a.fcf_address2,
               a.fcf_address3,
               a.FCF_AREA_NAME,
               to_char(upper(TRUNC(fcf_created_on))) created_on
          from fus_conn_feasibility a, CRONE_SETTINGS c
         where (TRUNC(a.FCF_CREATED_ON)) >= to_date('07-NOV-20')
           and FCF_GEO_LATITUDE IS NULL
           and FCF_GEO_LONGITUDE IS NULL
		   and fcf_Feasibility_id not in
   (select distinct fus_feasibility_id from FUS_GEO_STSTUS)
           and fcf_status = 'Y' and ((nvl(a.fcf_flow_status,'50') <> 40) or (nvl(a.fcf_status_fiber,'50') <> 40) 
   or (nvl(a.fcf_status_ll,'50') <> 40)) 
) f where rnum BETWEEN 0 AND 1000";

$values =DB::ExecuteQuery($query);print_r($values);
$errorcount=0;
foreach($values as $val){
	
    $address=$val['FCF_ADDRESS1'].",".$val['FCF_ADDRESS2'].",".$val['FCF_ADDRESS3'].",".$val['FCF_AREA_NAME'].",".$val['FCF_CITY'].",".$val['FCF_STATE'];

    $feasibilityid=$val['FCF_FEASIBILITY_ID'];
	//echo remove_bs($address)."<br>";
 echo $address;exit;
    geocode(remove_bs($address),$feasibilityid);

}
function remove_bs($Str) {  
  $StrArr = str_split($Str); $NewStr = '';
  foreach ($StrArr as $Char) {    
    $CharNo = ord($Char);
    //if ($CharNo == 163) { $NewStr .= $Char; continue; } // keep £ 
    //if ($CharNo > 31 && $CharNo < 127) {
	if ( ($CharNo > 31 && $CharNo < 59) || ($CharNo > 63 && $CharNo < 91) || ($CharNo > 96 && $CharNo < 123) ) {
      $NewStr .= $Char;    
    }
  }  
  return $NewStr;
}
//exit;
function geocode($address,$fcffeasibilityid){
   
   $up_date = " TO_TIMESTAMP(SYSDATE || TO_CHAR(SYSDATE,':HH24:MI:SS'),'DD-MON-YY:HH24:MI:SS')";
   $fus_conn_feasibility= new FUS_CONN_FEASIBILITY();
   $fus_geo_code= new FUS_GEO_STSTUS();
   $address = urlencode($address);
  
    $url = "https://maps.googleapis.com/maps/api/geocode/json?address=".$address."&key=AIzaSyDwotqULGFE_txMUSRkGQvfZPDbapjmgWo";
echo $url;
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    
    $auth = curl_exec($curl);
   
    $resp = json_decode($auth, true);
	print_r($resp); exit;

    if($resp['status']=='OK'){
 
        $lati = isset($resp['results'][0]['geometry']['location']['lat']) ? $resp['results'][0]['geometry']['location']['lat'] : "";
        $longi = isset($resp['results'][0]['geometry']['location']['lng']) ? $resp['results'][0]['geometry']['location']['lng'] : "";

        $fields = array(				
            "FCF_GEO_LATITUDE"	=>"'$lati'",
            "FCF_GEO_LONGITUDE"	=>"'$longi'",
            "FCF_GEO_DATE"		=>$up_date,
            "FCF_GEO_MESS"		=>"'Sucess'"            
                );			
                
             $res = $fus_conn_feasibility->UpdateRecordCustom($fields,$fields,"fcf_feasibility_id='".$fcffeasibilityid."'");      

    }
    else{
        
        $errorcount=$errorcount + 1;
		$fields = array(
            "FCF_GEO_DATE"		=>$up_date,
            "FCF_GEO_MESS"		=>"'Faild'"            
                );	  		
                
		$res = $fus_conn_feasibility->UpdateRecordCustom($fields,$fields,"fcf_feasibility_id='".$fcffeasibilityid."'"); 
		
		
		
    }
    $fus_geo_code->FUS_STATUS_CODE=$resp['results'][0]['error']['code'];
    $fus_geo_code->FUS_DATE=$fus_geo_code->sysdate();
    $fus_geo_code->FUS_FEASIBILITY_ID=$fcffeasibilityid;
    $fus_geo_code->FUS_MESSAGE=$resp['results'][0]['error']['message'];
    $fus_geo_code->FUS_STATUS=$resp['status'];
    $fus_geo_code->FUS_CREATED_BY='Fusion support';
    $fus_geo_code->insert();  


if($errorcount>1){
$message = '<html><body>';
$message.='<p>Dear Team,</p>';
$message.='<table style="font-size:9pt;font-family:Arial,Verdana;border:1px solid #cccccc;color:#333333;" cellpadding="2" width="200px;" cellspacing="2" border="0">';
$message.='<tr>';
$message.='<td width= "150px" style="font-weight:bold;background-color:#BCC6CC;">There are total</td>';
$message.='</tr>';
$message.='<tr>';
$message.='<td width="150px" style="height:20px;">' .$fcffeasibilityid.' Processed  </td>';
$message.='</tr>';
$message.='<tr>';
$message.='<td width= "150px" style="font-weight:bold;background-color:#BCC6CC;">Error </td>';
$message.='</tr>';
$message.='<tr>';
$message.='<td width="150px" style="height:20px;">'.$errorcount.'</td>';
$message.='</tr>';
$message.='</table>';
$message.='</body></html>';
    $subject = "GEO Location Status";
    $to = "godwin.thomas@sifycorp.com,prabu.narayanasamy@sifycorp.com";
    $headers ="From: SFA Alerts <sifyapp.alerts@sifycorp.com>\r\n"; 
    $headers.="Reply-To:  Fusion Support <fusion.support@sifycorp.com>\r\n";
    //$headers.="MIME-Version: 1.0rn"; 
    //$headers.="Content-Type: text/html; charset=ISO-8859-1rn"; 
	$headers .= "MIME-Version: 1.0\r\n"; 
	$headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n"; 
if (mail($to, $subject, $message, $headers))
{
        echo "Mail sent successfully";
    }
    else
    {
        echo "Mail Not Sent <br>";
    }
}
}
?>