<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, SEB 11 2009
# UPDATED BY   : PRABU N
# UPDATED DATE : 17TH NOV 2015
# DESCRIPTION  : COMMON FUNCTION
############################################################################

//$req = $_SERVER['REQUEST_URI'];
//$cadena = explode("?", $req);
//$mi_url = $cadena[0];
//$resto = $cadena[1];
//
//// here you can put your suspicions chains at your will. Just be careful of
//// possible coincidences with your URL's variables and parameters
//$inyecc='/script|http|<|>|%3c|%3e|SELECT|UNION|UPDATE|AND|exe|exec|INSERT|tmp/i';
//
////  detecting
//if (preg_match($inyecc, $resto)) {
//
//   // make something, in example send an e-mail alert to administrator
//   $ip = $HTTP_SERVER_VARS["HTTP_CLIENT_IP"];
//   $forwarded = $HTTP_SERVER_VARS["HTTP_X_FORWARDED_FOR"];
//   $remoteaddress = $HTTP_SERVER_VARS["REMOTE_ADDR"];
//
//   $message = "attack injection in $mi_url nnchain: $resto nn
//   from: (ip-forw-RA):- $ip - $forwarded - $remoteaddressnn
//   --------- end --------------------";
//
//   mail("youremail@email.com", "Attack injection", $message,
//   "From: host@{$_SERVER['SERVER_NAME']}", "-fwebmaster@{$_SERVER['SERVER_NAME']}");
//
//   // message and kill execution
//   echo 'illegal url';
//   die();
//}
if (!defined("MAIL_DOMAIN")) define("MAIL_DOMAIN",'@sifycorp.com');

class jTimer
{
	var $starttime;
	var $stoptime;

	var $running = false;
	public function debug()
	{
		$stopt = $this->stoptime;
		$startt = $this->starttime;

		$stime = $stopt - $startt;
		echo("<table>");
		echo("<tr><td>Start Time: </td><td>$startt</td></tr>");
		echo("<tr><td>Stop Time: </td><td>$stopt</td></tr>");
		echo("<tr><td>Time: </td><td>$stime</td></tr>");
		echo("</table>");
	}

	public function start()
	{
		$running = true;
		$timeparts = explode(" ",microtime());


		$this->starttime = $timeparts[1].substr($timeparts[0],1);
	}

	public function gettime()
	{
		$stopt = $this->stoptime;
		$startt = $this->starttime;

		$utime = $stopt - $startt;;
		return $utime;
	}

	public function stop()
	{
		$running = false;

		$timeparts = explode(" ",microtime());
		$this->stoptime = $timeparts[1].substr($timeparts[0],1);
	}

	public function returntime()
	{
		$stopt = $this->stoptime;
		$startt = $this->starttime;

		$utime = $stopt - $startt;;
		echo $utime;
	}

}
######################################################INCLUDE TABLE CLASSES END ################
//COMMON DEBUG FUNCTION - KARU
function print_a( $TheArray )
{ // Note: the function is recursive
	echo "<table border=1>";

	$Keys = array_keys( $TheArray );
	foreach( $Keys as $OneKey )
	{
		echo "<tr>";
		echo "<td bgcolor='#ffcc66' width='20px'>";
		echo "";
		echo "</td> ";
		$Limit = 0;
		foreach( $TheArray[$OneKey] as $k =>$value )
		{
			if($OneKey == 0){
				echo "<td bgcolor='#ffcc66' width='400px'>";
				echo "$k";
				echo "</td> ";
			}


		}
		echo "</tr>";
		echo "<tr bgcolor='#eeeeee'>";
		echo "<td bgcolor='#ffcc66' width='20px'>";
		echo "<B>" . $OneKey . "</B>";
		echo "</td> ";

		//		echo "<td bgcolor='#C4C2A6' width='400px'>";
		if (is_array($TheArray[$OneKey]) ){

			foreach( $TheArray[$OneKey] as $k =>$value )
			{
				echo "<td bgcolor='#eeeeee' width='15%'>";
				echo "$value";
				echo "</td> ";

			}

			//			print_r($TheArray[$OneKey]);

		}

		echo "</tr> ";
	}
	echo "</table> ";
}

function print_pre($array){
	echo "<pre>";
	print_r($array);
	echo "</pre>";

}


function oracleaddslashes($str){

	$val1 =  str_replace("'", "''", $str);
	$val2 =  str_replace('"', '"', $val1);
	$val3 =  str_replace('`', '', $val2);

	return  $val3;
}

function oracleRemoveSlashes($str){

	$val1 =  str_replace("'", "", $str);
	$val2 =  str_replace('"', '', $val1);
	$val3 =  str_replace('`', '', $val2);

	return  $val3;
}

function strtono($str){
      return preg_replace('/[^0-9]/', '', $str);
}




######################################################INCLUDE TABLE CLASSES END ################
//ERROR HANDLING - KARUPPAIAH.R

//set_error_handler('errorHandler');

function StackTraceErrorHandler($errno, $errstr, $errfile,$errline, $errcontext) {
	$error_msg = " $errstr occured in <b>$errfile</b> on line $errline [" . date("Y-m-d H:i:s") . ']';
	$halt_script = true;
	switch($errno){
		case 2048: return; //depricated we have lots of these ignore them
		case E_USER_NOTICE:
		case E_NOTICE:
			$halt_script = false;
			$type = 'Notice';
			break;
		case E_USER_WARNING:
		case E_COMPILE_WARNING:
		case E_CORE_WARNING:
		case E_WARNING:

			$halt_script = false;
			$type = "Warning";
			break;

		case E_USER_ERROR:
		case E_COMPILE_ERROR:
		case E_CORE_ERROR:
		case E_ERROR:

			$type = "Fatal Error";
			break;

		case E_PARSE:

			$type = "Parse Error";
			break;

		default:
			//don't know what it is might not be so bad
			$halt_script = false;
			$type = "Unknown Error ($errno)";
			break;
	}
	$error_msg = '<b>'.$type.'</b>:' . $error_msg;
	echo $error_msg;
	//display_stack_trace();
	if($halt_script){
		exit -1;
	}

}

function clean_sp($str) {
//$st = preg_replace('/[^a-zA-Z0-9']/', '_', $str);
$st =    preg_replace('/[^A-Za-z0-9-]/', '', $str); 
return $st;
 }


function DateFormat($dateFormat){

	if($dateFormat != ''){
		
		$dateval = strtotime($dateFormat);
		return date('j-M-y',$dateval);
		
	}else{
		
		return null;
	}

}

function DateFormatDMMY($dateFormat){

	if($dateFormat != ''){
		
		$dateval = strtotime($dateFormat);
		return date('d-M-y',$dateval);
		
	}else{
		
		return null;
	}

}

function timestampToDate($timestampToDate){

	if($timestampToDate != ''){
		$date = explode(" ",$timestampToDate);
		return date("d-M-Y",strtotime($date[0]));
	
	}else{
		return null;
	}

}


function DateTimeFormat($dateFormat){
	if($dateFormat!=""){
				
		$dateval = strtotime($dateFormat);
		return date('j-M-y',$dateval)." ".date('h:i:s A');
	}else{
		return null;
	}
}

// M.B.JOHN
function DateFromYear($date,$year){
	if($date!=""){
		$dateval = strtotime($date);
		$dateFromYear = strtotime(date("j-M-y", $dateval) . " +$year Years");
		return date("j-M-y",$dateFromYear)." ".date('h:i:s A');
	}else{
		return null;
	}
}

function ListValuesInArrayFormat($arr_key){ 
	global $array_declaration;

	if(array_key_exists($arr_key,$array_declaration)){ 
	    $arr_value = $array_declaration[$arr_key];

        $result_arr = explode("~",$arr_value);
		return $result_arr;
	}else{ 
		return null;
	}
}

function DateDisplayFormat($dateFormat,$typ=''){ // $typ => 1 for displaying time and 2 for displaying date alone
	if($dateFormat!=""){
		list($date, $time) = explode(" ",$dateFormat);
		
		list($day, $month, $year) = explode('-', $date);
		list($hour, $min, $sec, $rst) = explode('.', $time);

		for($i=1;$i<=12;$i++){
			if(strtolower(date("M", mktime(0, 0, 0, $i, 1, 0))) == strtolower($month)){
				$month_number = $i;
				break;
			}
		}
		//echo $month_number;
		if($typ==1){
			$timestamp = mktime($hour, $min, $sec, $month_number, $day, $year);
			return date("d-M-Y H:i:s",$timestamp);
		}else{		
			$timestamp = mktime(date("H"), date("i"), date("s"), $month_number, $day, $year);
			return date("d-M-Y",$timestamp);
		}
	}else{
		return null;
	}
}

function no_to_words($no){ // Convert number to character representation for rupees

	$words = array('0'=> '' ,'1'=> 'one' ,'2'=> 'two' ,'3' => 'three','4' => 'four','5' => 'five','6' => 'six','7' => 'seven','8' => 'eight','9' => 'nine','10' => 'ten','11' => 'eleven','12' => 'twelve','13' => 'thirteen','14' => 'fouteen','15' => 'fifteen','16' => 'sixteen','17' => 'seventeen','18' => 'eighteen','19' => 'nineteen','20' => 'twenty','30' => 'thirty','40' => 'fourty','50' => 'fifty','60' => 'sixty','70' => 'seventy','80' => 'eighty','90' => 'ninty','100' => 'hundred &','1000' => 'thousand','100000' => 'lakh','10000000' => 'crore');
	
	if($no == 0){
		return ' ';
	} else {
		$novalue='';
		$highno=$no;
		$remainno=0;
		$value=100;
		$value1=1000;

		while($no>=100) {

			if(($value <= $no) &&($no < $value1)) {
				$novalue=$words["$value"];
				$highno = (int)($no/$value);
				$remainno = $no % $value;
				break;
			}

			$value= $value1;
			$value1 = $value * 100;

		}

		if(array_key_exists("$highno",$words)){
			return $words["$highno"]." ".$novalue." ".no_to_words($remainno);
		} else {
			$unit=$highno%10;
			$ten =(int)($highno/10)*10;
			return $words["$ten"]." ".$words["$unit"]." ".$novalue." ".no_to_words($remainno);
		}
	}
}

##########################################################################################################################################

//Date Diff Function added by Murali.Ravindran

function DateDiff($start_date, $end_date){
	$dateDiff = $end_date - $start_date;
	$fullDays = floor($dateDiff/(60*60*24));
	return $fullDays; 
}

##########################################################################################################################################
//Finding File extension
function file_extension($filename)
{
    $path_info = pathinfo($filename);
    return $path_info['extension'];
}
##########################################################################################################################################
//YUI Version 2 Paging 

function initArray($total, $data){
	if($total==0) {
		return array();
	}	
	
	if($total) {
		array_splice($data, $total);
	}

	return $data;
}

function returnData($total, $data, $results, $startIndex, $sort, $dir, $sort_dir) {

    // All records
    $allRecords = initArray($total, $data);

    // Need to sort records
    if(!is_null($sort)) {

        // Obtain a list of columns
        foreach ($allRecords as $key => $row) {
            $sortByCol[$key] = $row[$sort];
        }

        // Valid sort value
        if(count($sortByCol) > 0) {
            // Sort the original data
            // Add $allRecords as the last parameter, to sort by the common key
            array_multisort($sortByCol, $sort_dir, $allRecords);
        }
    }

    // Invalid start value
    if(is_null($startIndex) || !is_numeric($startIndex) || ($startIndex < 0) || ($startIndex > count($allRecords))) {
        // Default is zero
        $startIndex = 0;
    }
    // Valid start value
    else {
        // Convert to number
        $startIndex += 0;
    }

    // Invalid results value
    if(is_null($results) || !is_numeric($results) ||
            ($results < 1) || ($results >= count($allRecords))) {
        // Default is all
        $results = count($allRecords);
    }
    // Valid results value
    else {
        // Convert to number
        $results += 0;
    }

    // Iterate through records and return from start index
    $data = array();
    $lastIndex = $startIndex+$results;
    if($lastIndex > count($allRecords)) {
        $lastIndex = count($allRecords);
    }
    for($i=$startIndex; $i<($lastIndex); $i++) {
        $data[] = $allRecords[$i];
    }

    // Create return value
    $returnValue = array(
        'recordsReturned'=>count($data),
        'totalRecords'=>count($allRecords),
        'startIndex'=>$startIndex,
        'sort'=>$sort,
        'dir'=>$dir,
        'pageSize'=>$results,
        'records'=>$data
    );

    
    echo (json_encode($returnValue)); // Instead of json_encode
}

##########################################################################################################################################



##########################################################################################################################################

function SendMailByDB($subject,$toMail,$frmMail, $mail_result,$ccMail=null){
	
	//$sql_hello  = 'BEGIN FUS_EMAIL_SEND(:FEN_SUBJECT,:FEN_TO_EMAIL_ID,:FEN_FROM_EMAIL_ID,:FEN_CC_EMAIL_ID,:MESSAGE_DATA,:FEN_SENT_FLAG); END;';
	$sql_hello  = 'BEGIN FUSION_SEND_MAIL(:FEN_SUBJECT,:FEN_TO_EMAIL_ID,:FEN_FROM_EMAIL_ID,:FEN_CC_EMAIL_ID,:MESSAGE_DATA,:FEN_SENT_FLAG); END;';
	$conn = DB::OpenConnection();
	$stmt = ociparse($conn, $sql_hello);
	##########################################################################################################################################
	$out_v = 0;
	##########################################################################################################################################

	ocibindbyname($stmt, ":FEN_SUBJECT", $subject);
	ocibindbyname($stmt, ":FEN_TO_EMAIL_ID", $toMail);
	ocibindbyname($stmt, ":FEN_FROM_EMAIL_ID", $frmMail);
	ocibindbyname($stmt, ":FEN_CC_EMAIL_ID", $ccMail);
	ocibindbyname($stmt, ":MESSAGE_DATA", $mail_result);

	##########################################################################################################################################
	ocibindbyname($stmt, ":FEN_SENT_FLAG", $out_v  ,100);
	##########################################################################################################################################
	$sp_exec = ociexecute($stmt); 
	oci_close($conn);	 
	#######################################################
	$error = ocierror($stmt);	
	if($error) return  false;
	else return true;
	#######################################################

}

function RemarksContent($remarks){ //echo "in"; 
	
	$spl = explode("^||^",$remarks);
	$str =$spl[count($spl)-2];
	$view = explode(" | ",$str);
	$result = $view[1];

	############################################### TEST ################################################
	/* echo "<br/>############<br/>ORG REM=>".$remarks."<br/>";
	echo "count=>".count($spl)."<br/>";
	echo "SPL=>".(count($spl)-2)."<br/>";
	echo "SPL VAL=>".$spl[(count($spl)-2)]."<br/>";
	echo "STR=>".$str.",,,, REM=>".$view[0]." & ".$view[1].", RES=>".$result."<br/>############<br/>"; */
	#####################################################################################################
	//wordwrap($text, 100, '<br />', true)
	return wordwrap($result, 100, '<br />&nbsp;&nbsp;', true);

}

#################################################################################################
/* Common View for RSDE PO Request & Commercial PO Details created by K.Sathish Kumar on 07 DEC 2011. Supported LastMile Type are Leased Line/Nailed ISDN, VSAT, Fiber, Metro/Ethernet/Metro Ethernet, 3G Datacard */
function viewPODetails($fciId=null,$refId=null){

	$connCOPOObj = $res = $connObjView = $ConnResObj = $resVendor = array();
	$LM_TYPE = $SWAP_LM_TYPE = $ACTIVITY = $SWAP_ACTIVITY = $LASTMILETYPE = $PO_VENDOR_NAME = $PO_VENDOR_NAME_RSDE = $PO_VENDOR_NAME_COMM = $PO_BSO_MODEM = $PO_BSO_QUOTE = $PO_BSO_LM_BW_SPEED = $PO_BSO_LM_BW_SPEED_UNIT = $PO_A_END_ADDR_TYPE = $PO_POP_NAME = $PO_BSTN_NAME = $PO_A_END_ADDR = $PO_REMARKS = $COPO_PO_NO = $COPO_PO_DATE = $COPO_VENDOR_NAME = $COPO_LM_SPEED = $COPO_LM_SPEED_UNIT = $COPO_OTC_AMOUNT = $COPO_ARC_AMOUNT = $COPO_HW_TYPE = $COPO_CIRCUIT_ID = $COPO_HW_NO = $COPO_VENDOR_QUOTE = $COPO_HW_AMOUNT = $COPO_VENDOR_PO = $COPO_A_END_ADDR = $COPO_REMARKS = $COPO_B_END_ADDR = $tblName = $poStatus = $poField = $refField = $actField = $prefix = $PO_VENDOR_NAME_FIELD = $COPO_SWAP_ACTIVITY = $COPO_REF_LM_TYPE = $COPO_ACTIVITY = $CUR_LM = $CUR_ACT = $COPO_ELM_SPEED = $COPO_ELM_SPEED_UNIT = $COPO_EA_END_ADDR = $COPO_EB_END_ADDR = "";
	$not_lm_type = 0;
	
	if(trim($fciId)!=null){

		####################################################################

		$connObjView			=	new FUS_CONN_IMPL_PMO($fciId); 
		//$poStatus				=	$connObjView->FCI_PO_FLOW_STATUS;
		$SWAP_LM_TYPE			=	$connObjView->FCI_SWAP_LM_TYPE;
		//$SWAP_ACTIVITY			=	$connObjView->FCI_SWAP_ACTIVITY;



		if(trim($connObjView->FCI_LINKID)!="" && trim($connObjView->FCI_HEADER_ID)!=""){ //echo "111";
			$ConnResObj			=	$connObjView->VIEW_RESULT($connObjView->FCI_LINKID,$connObjView->FCI_HEADER_ID);
			//$COPO_B_END_ADDR	=	$ConnResObj->CUSTOMER_ADDRESS;
			$LM_TYPE			=	$ConnResObj->LINK_LAST_MILE;
			$ACTIVITY			=	$ConnResObj->ACTIVITY;
			//echo $LM_TYPE;
			
			//print_pre($ConnResObj);

			if(($LM_TYPE == "Leased Line") || ($LM_TYPE == "Nailed ISDN") || ($LM_TYPE == "4G LTE")|| ($LM_TYPE == "BSO Wireline")){ //echo "L";
				$LASTMILETYPE	=	"Leased Line";
				$prefix			=	"FCIL";
				$tblName		=	"FUS_CONN_IMPL_LEASEDLINE";
			}elseif(strtoupper($LM_TYPE) == "FIBER"){ //echo "F";
				$LASTMILETYPE	=	"FIBER";
				$prefix			=	"FCIF";
				$tblName		=	"FUS_CONN_IMPL_FIBER";
			}elseif($LM_TYPE == "VSAT"){ //echo "V";
				$LASTMILETYPE	=	"VSAT";
				$prefix			=	"FCIV";
				$tblName		=	"FUS_CONN_IMPL_VSAT";
			}elseif(($LM_TYPE == "Ethernet") || ($LM_TYPE == "Metro") || ($LM_TYPE == "Metro Ethernet")){ //echo "M";
				$LASTMILETYPE	=	"Metro";	
				$prefix			=	"FCIM";
				$tblName		=	"FUS_CONN_IMPL_METRO";
			}elseif($LM_TYPE == "3G Datacard" || $LM_TYPE == "4G Datacard"){ //echo "3";
				$LASTMILETYPE	=	"3G Datacard";
				$prefix			=	"FCI3G";
				$tblName		=	"FUS_CONN_IMPL_3GDATACARD";
			}else{ //echo "OUT";
				$not_lm_type	=	1;
			}
			
			if($not_lm_type==0){
				
				####################################################################
				
				$connCOPOObj		=	new $tblName();
				$refField			=	$prefix."_ID";
				$actField			=	$prefix."_ACTIVE_STATUS";
				$res				=	$connCOPOObj->SelectRows("","FCI_ID='".$fciId."' and ".$refField."='".$refId."' and ".$actField."='Y'");	
				
				if($res[0][$prefix.'_ID']!='')
				{ 
								
					$connCOPOObj			=	new $tblName($res[0][$prefix.'_ID']);
					$poField				=	$prefix."_PO_FLOW_STATUS";
					$poStatus				=	$connCOPOObj->$poField;
										
					if(trim($poStatus)>=3){

						########################### INITIALIZATION ########################
						
						if($LASTMILETYPE == "Leased Line"){
							$PO_VENDOR_NAME_RSDE	=	$prefix."_PRO_NAME";
						}elseif($LASTMILETYPE == "VSAT"){
							$PO_VENDOR_NAME_RSDE		=	$prefix."_PRO_NAME";
						}elseif($LASTMILETYPE == "3G Datacard" || $LASTMILETYPE == "4G Datacard"){
							$PO_VENDOR_NAME_RSDE		=	$prefix."_PRO_NAME";						
						}elseif($LASTMILETYPE == "FIBER"){
							$PO_VENDOR_NAME_RSDE		=	$prefix."_PROVIDER";
						}elseif($LASTMILETYPE == "Metro"){
							$PO_VENDOR_NAME_RSDE		=	$prefix."_BSO_NAME";
						}
												
						$PO_VENDOR_NAME_COMM	= 	$prefix."_VENDOR_NAME";
						//echo "<BR/>".$PO_VENDOR_NAME_RSDE."@@@=>".$PO_VENDOR_NAME_COMM;
						//echo "<BR/>".trim($connCOPOObj->$PO_VENDOR_NAME_RSDE)."@@@=>".trim($connCOPOObj->$PO_VENDOR_NAME_COMM);
						$PO_VENDOR_NAME_FIELD		=	(trim($connCOPOObj->$PO_VENDOR_NAME_COMM)!='') ? $PO_VENDOR_NAME_COMM : $PO_VENDOR_NAME_RSDE;
						//echo "<BR/>".$PO_VENDOR_NAME_FIELD;

						$resVendor		=	$connCOPOObj->getVendorName($tblName, $PO_VENDOR_NAME_FIELD, $refField,$refId);
						if(count($resVendor)>0){
							$PO_VENDOR_NAME	=	$resVendor[0]["FSP_SPROVIDER_NAME"];
						}else{
							$PO_VENDOR_NAME	=	"Nil";
						}
						
						
						if($LASTMILETYPE == "Leased Line"){
							$PO_BSO_MODEM		=	$prefix."_PO_BSO_MODEM";
						}elseif($LASTMILETYPE == "FIBER"){
							$PO_BSO_MODEM		=	$prefix."_PO_BSO_CONVERTER";
						}elseif($LASTMILETYPE == "3G Datacard" || $LASTMILETYPE == "4G Datacard"){
							$PO_BSO_MODEM		=	$prefix."_PO_DATA_CARDS";
						}else{
							$PO_BSO_MODEM		=	"";
						}

						$PO_BSO_QUOTE		=	$prefix."_PO_BSO_QUOTE";
						$PO_BSO_LM_BW_SPEED	=	$prefix."_BSO_BANDWIDTH";
						$PO_BSO_LM_BW_SPEED_UNIT	=	$prefix."_BSO_BANDWIDTH_TYPE";
						$PO_A_END_ADDR_TYPE	=	$prefix."_PO_A_END_ADDR_TYPE";
						//$PO_POP_NAME		=	$prefix."_POP_NAME";
						$PO_BSTN_NAME		=	$prefix."_BSTN_NAME";
						$PO_A_END_ADDR		=	$prefix."_A_END_ADDR";
						$PO_REMARKS			=	$prefix."_PO_REMARKS";
						$PO_CREATED_BY		=	$prefix."_PO_MODIFIED_BY";
						$PO_CREATED_ON		=	$prefix."_PO_MODIFIED_ON";
						
						if($LASTMILETYPE != "3G Datacard" && $LASTMILETYPE != "4G Datacard"){
						//$popName			=	$connCOPOObj->LoadByPopName($connCOPOObj->$PO_POP_NAME);
						$baseStation		=	$connCOPOObj->LoadByBasName($connCOPOObj->$PO_BSTN_NAME);
						}
						
						############################## TEST ##############################

						/*echo "#################### PO Details ####################<br/>";
						//print_pre($connCOPOObj);
						echo "PO_VENDOR_NAME=>".$PO_VENDOR_NAME."<br/>";
						if(($LASTMILETYPE != "Metro") && ($LASTMILETYPE != "VSAT")){
						echo "PO_BSO_MODEM=>".$connCOPOObj->$PO_BSO_MODEM."<br/>";
						}
						echo "PO_BSO_QUOTE=>".$connCOPOObj->$PO_BSO_QUOTE."<br/>";
						echo "PO_BSO_LM_BW_SPEED=>".$connCOPOObj->$PO_BSO_LM_BW_SPEED."<br/>";
						if($LASTMILETYPE != "FIBER"){
						echo "PO_BSO_LM_BW_SPEED_UNIT=>".$connCOPOObj->$PO_BSO_LM_BW_SPEED_UNIT."<br/>"; 
						}
						if($LASTMILETYPE != "3G Datacard"){
						echo "PO_A_END_ADDR_TYPE=>".$connCOPOObj->$PO_A_END_ADDR_TYPE."<br/>"; 
						echo "PO_POP_DET=>".$baseStation[0]['NODE_NAME']."<br/>";
						echo "PO_NODE_DET=>".$baseStation[0]['NODE_NAME']."<br/>"; 
						echo "PO_A_END_ADDR=>".$connCOPOObj->$PO_A_END_ADDR."<br/>";
						}
						echo "PO_REMARKS=>".$connCOPOObj->$PO_REMARKS."<br/>"; 
						echo "PO_CREATED_BY=>".$connCOPOObj->$PO_CREATED_BY."<br/>";
						echo "PO_CREATED_ON=>".$connCOPOObj->$PO_CREATED_ON."<br/>";
						echo "####################################################<br/>";*/ 

						########################### DECLARATION #########################
						
						FUSIONPAGE::assign("PO_VENDOR_NAME",$PO_VENDOR_NAME);
						if(($LASTMILETYPE != "Metro") && ($LASTMILETYPE != "VSAT")){ 
						FUSIONPAGE::assign("PO_BSO_MODEM",$connCOPOObj->$PO_BSO_MODEM); // not metro, vsat
						}
						FUSIONPAGE::assign("PO_BSO_QUOTE",$connCOPOObj->$PO_BSO_QUOTE);
						FUSIONPAGE::assign("PO_BSO_LM_BW_SPEED",$connCOPOObj->$PO_BSO_LM_BW_SPEED);
						if($LASTMILETYPE != "FIBER"){ 			  
						FUSIONPAGE::assign("PO_BSO_LM_BW_SPEED_UNIT",$connCOPOObj->$PO_BSO_LM_BW_SPEED_UNIT); // not fiber
						}
						if($LASTMILETYPE != "3G Datacard" && $LASTMILETYPE != "4G Datacard"){ 
						FUSIONPAGE::assign("PO_A_END_ADDR_TYPE",$connCOPOObj->$PO_A_END_ADDR_TYPE); // not 3g
						FUSIONPAGE::assign("PO_POP_DET",$baseStation[0]['NODE_NAME']); // not 3g
						FUSIONPAGE::assign("PO_NODE_DET",$baseStation[0]['NODE_NAME']); // not 3g
						FUSIONPAGE::assign("PO_A_END_ADDR",$connCOPOObj->$PO_A_END_ADDR); // not 3g
						}
						FUSIONPAGE::assign("PO_REMARKS",RemarksContent($connCOPOObj->$PO_REMARKS));
						FUSIONPAGE::assign("PO_CREATED_BY",$connCOPOObj->$PO_CREATED_BY);
						FUSIONPAGE::assign("PO_CREATED_ON",timestampToDate($connCOPOObj->$PO_CREATED_ON));
						FUSIONPAGE::assign("PO_VENDOR_NAME_RSDE",$connCOPOObj->$PO_VENDOR_NAME_RSDE);
						##################################################################

						// Order Commercial Details View
						//orderCommercialView(trim($ConnResObj->ORDER_NO),trim($ConnResObj->LINK_ID));

					}

					if(trim($poStatus)>=10){ 

						########################### INITIALIZATION ########################
							
						$COPO_PO_NO				=	$prefix."_SIFY_PO_NO";
						$COPO_PO_DATE			=	$prefix."_SIFY_PO_DATE";
						$COPO_VENDOR_NAME		=	$prefix."_VENDOR_NAME";						
						$COPO_OTC_AMOUNT		=	$prefix."_OTC_AMOUNT";
						$COPO_ARC_AMOUNT		=	$prefix."_ARC_AMOUNT";
						$COPO_HW_TYPE			=	$prefix."_HW_TYPE";
						$COPO_CIRCUIT_ID		=	$prefix."_COMM_CIRCUIT_ID";
						$COPO_HW_NO				=	$prefix."_HW_NO";
						$COPO_VENDOR_QUOTE		=	$prefix."_VENDOR_QUOTE";
						$COPO_HW_AMOUNT			=	$prefix."_HW_AMOUNT";
						$COPO_VENDOR_PO			=	$prefix."_VENDOR_PO";						
						$COPO_REMARKS			=	$prefix."_COMM_REMARKS";
						$COPO_INTERFACE			=	$prefix."_INTERFACE";
						$COPO_CREATED_BY		=	$prefix."_COMM_CREATED_BY";
						$COPO_CREATED_ON		=	$prefix."_COMM_CREATED_ON";
						$COPO_SWAP_ACTIVITY		=	$prefix."_SWAP_ACTIVITY";
						$COPO_REF_LM_TYPE		=	$prefix."_SWAP_LM_TYPE";
						
						$COPO_LM_SPEED			=	$prefix."_BSO_LM_BW_SPEED";
						$COPO_LM_SPEED_UNIT		=	$prefix."_BSO_LM_BW_SPEED_UNIT";
						$COPO_ELM_SPEED			=	$prefix."_EBSO_LM_BW_SPEED";
						$COPO_ELM_SPEED_UNIT	=	$prefix."_EBSO_LM_BW_SPEED_UNIT";
						$COPO_A_END_ADDR		=	$prefix."_A_END_ADDR";
						$COPO_B_END_ADDR		=	$prefix."_B_END_ADDR";
						$COPO_EA_END_ADDR		=	$prefix."_EA_END_ADDR";
						$COPO_EB_END_ADDR		=	$prefix."_EB_END_ADDR";						
						
						
						############################## TEST ##############################
						
						/*echo "#################### COPO Details ####################<br/>";
						//print_pre($connCOPOObj);
						echo "COPO_PO_NO=>".$connCOPOObj->$COPO_PO_NO."<br/>";
						echo "COPO_PO_DATE=>".$connCOPOObj->$COPO_PO_DATE."<br/>";
						echo "COPO_VENDOR_NAME=>".$connCOPOObj->$COPO_VENDOR_NAME."<br/>";
						echo "COPO_LM_SPEED=>".$connCOPOObj->$COPO_LM_SPEED."<br/>";
						echo "COPO_LM_SPEED_UNIT=>".$connCOPOObj->$COPO_LM_SPEED_UNIT."<br/>";
						echo "COPO_OTC_AMOUNT=>".$connCOPOObj->$COPO_OTC_AMOUNT."<br/>";
						echo "COPO_ARC_AMOUNT=>".$connCOPOObj->$COPO_ARC_AMOUNT."<br/>";
						echo "COPO_HW_TYPE=>".$connCOPOObj->$COPO_HW_TYPE."<br/>";
						echo "COPO_CIRCUIT_ID=>".$connCOPOObj->$COPO_CIRCUIT_ID."<br/>";
						echo "COPO_HW_NO=>".$connCOPOObj->$COPO_HW_NO."<br/>";
						echo "COPO_VENDOR_QUOTE=>".$connCOPOObj->$COPO_VENDOR_QUOTE."<br/>";
						echo "COPO_HW_AMOUNT=>".$connCOPOObj->$COPO_HW_AMOUNT."<br/>";
						echo "COPO_VENDOR_PO=>".$connCOPOObj->$COPO_VENDOR_PO."<br/>";
						echo "COPO_A_END_ADDR=>".$connCOPOObj->$COPO_A_END_ADDR."<br/>";
						echo "COPO_REMARKS=>".$connCOPOObj->$COPO_REMARKS."<br/>";
						echo "COPO_B_END_ADDR=>".$COPO_B_END_ADDR."<br/>";
						echo "COPO_INTERFACE=>".$connCOPOObj->$COPO_INTERFACE."<br/>";
						echo "COPO_CREATED_BY=>".$connCOPOObj->$COPO_CREATED_BY."<br/>";
						echo "COPO_CREATED_ON=>".$connCOPOObj->$COPO_CREATED_ON."<br/>";
						echo "######################################################<br/>";*/
						
						########################### DECLARATION #########################
															
						//FUSIONPAGE::assign('connCOPOObj',$connCOPOObj);		
						FUSIONPAGE::assign("COPO_PO_NO",$connCOPOObj->$COPO_PO_NO);
						FUSIONPAGE::assign("COPO_PO_DATE",timestampToDate($connCOPOObj->$COPO_PO_DATE));
						FUSIONPAGE::assign("COPO_VENDOR_NAME",$connCOPOObj->$COPO_VENDOR_NAME);
						
						FUSIONPAGE::assign("COPO_OTC_AMOUNT",$connCOPOObj->$COPO_OTC_AMOUNT);
						FUSIONPAGE::assign("COPO_ARC_AMOUNT",$connCOPOObj->$COPO_ARC_AMOUNT);
						FUSIONPAGE::assign("COPO_HW_TYPE",$connCOPOObj->$COPO_HW_TYPE);
						FUSIONPAGE::assign("COPO_CIRCUIT_ID",$connCOPOObj->$COPO_CIRCUIT_ID);
						FUSIONPAGE::assign("COPO_HW_NO",$connCOPOObj->$COPO_HW_NO);
						FUSIONPAGE::assign("COPO_VENDOR_QUOTE",$connCOPOObj->$COPO_VENDOR_QUOTE);
						FUSIONPAGE::assign("COPO_HW_AMOUNT",$connCOPOObj->$COPO_HW_AMOUNT);
						FUSIONPAGE::assign("COPO_VENDOR_PO",$connCOPOObj->$COPO_VENDOR_PO);
						
						FUSIONPAGE::assign("COPO_REMARKS",RemarksContent($connCOPOObj->$COPO_REMARKS));
						FUSIONPAGE::assign("COPO_INTERFACE",$connCOPOObj->$COPO_INTERFACE);
						FUSIONPAGE::assign("COPO_CREATED_BY",$connCOPOObj->$COPO_CREATED_BY);
						FUSIONPAGE::assign("COPO_CREATED_ON",timestampToDate($connCOPOObj->$COPO_CREATED_ON));
						FUSIONPAGE::assign("COPO_SWAP_ACTIVITY",$connCOPOObj->$COPO_SWAP_ACTIVITY);
						FUSIONPAGE::assign("COPO_REF_LM_TYPE",$connCOPOObj->$COPO_REF_LM_TYPE);
						
						FUSIONPAGE::assign("COPO_LM_SPEED",$connCOPOObj->$COPO_LM_SPEED);
						FUSIONPAGE::assign("COPO_LM_SPEED_UNIT",$connCOPOObj->$COPO_LM_SPEED_UNIT);
						FUSIONPAGE::assign("COPO_ELM_SPEED",$connCOPOObj->$COPO_ELM_SPEED);
						FUSIONPAGE::assign("COPO_ELM_SPEED_UNIT",$connCOPOObj->$COPO_ELM_SPEED_UNIT);
						FUSIONPAGE::assign("COPO_A_END_ADDR",$connCOPOObj->$COPO_A_END_ADDR);
						FUSIONPAGE::assign("COPO_B_END_ADDR",$connCOPOObj->$COPO_B_END_ADDR);
						FUSIONPAGE::assign("COPO_EA_END_ADDR",$connCOPOObj->$COPO_EA_END_ADDR);
						FUSIONPAGE::assign("COPO_EB_END_ADDR",$connCOPOObj->$COPO_EB_END_ADDR);
						
						##################################################################

					}

					############################## TEST ##############################
					
					/*echo "#################### Basic Details ####################<br/>";
					echo "FCI_ID=>".$fciId."<br/>";
					echo "PREFIX=>".$prefix."_ID <br/>";
					echo "TABLE=>".$tblName." <br/>";
					echo "PO STATUS=>".$poStatus." <br/>";
					echo "LASTMILETYPE=>".$LASTMILETYPE." <br/>";
					echo "FTE_ID=>".$res[0][$prefix.'_ID']."<br/>";
					echo "#######################################################<br/>";*/

					$CUR_LM		= (trim($SWAP_LM_TYPE)!='') ? trim($SWAP_LM_TYPE) : trim($LM_TYPE); 
					//$CUR_ACT	= (trim($SWAP_ACTIVITY)!='') ? trim($SWAP_ACTIVITY) : trim($ACTIVITY); 

					########################### DECLARATION #########################					 
					FUSIONPAGE::assign("COPO_FTE_ID",$res[0][$prefix.'_ID']);
					FUSIONPAGE::assign("COPO_PO_STATUS",$poStatus);
					FUSIONPAGE::assign("COPO_LASTMILETYPE",$LASTMILETYPE);
					FUSIONPAGE::assign("COPO_SWAP_LM_TYPE",$CUR_LM);
					FUSIONPAGE::assign("COPO_LM_TYPE",$LM_TYPE);
					FUSIONPAGE::assign("COPO_ACTIVITY",$ACTIVITY);
					##################################################################

				} 
			}
			
			########################### DECLARATION #########################

			FUSIONPAGE::assign("COPO_FCI_ID",$fciId);
			FUSIONPAGE::assign("COPO_LINKPATH",LINK_PATH);
			FUSIONPAGE::assign("COPO_NOT_LM_TYPE",$not_lm_type);

			########################### DECLARATION #########################
		}

	} 

}

#################################################################################################
#################################################################################################

/* Common View for RSDE PO Request & Commercial PO Details created by K.Sathish Kumar on 07 DEC 2011. Supported LastMile Type are WIRELESS,ISDN,PSTN */
function viewPODetails1($fciId=null,$refId=null){
	
	$connCOPOObj = $res = $connObjView = $ConnResObj = $resVendor = array();
	$LM_TYPE = $SWAP_LM_TYPE = $ACTIVITY = $SWAP_ACTIVITY = $LASTMILETYPE = $PO_VENDOR_NAME = $PO_VENDOR_NAME_RSDE = $PO_VENDOR_NAME_COMM = $PO_BSO_MODEM = $PO_BSO_QUOTE = $PO_BSO_LM_BW_SPEED = $PO_BSO_LM_BW_SPEED_UNIT = $PO_A_END_ADDR_TYPE = $PO_POP_NAME = $PO_BSTN_NAME = $PO_A_END_ADDR = $PO_REMARKS = $COPO_PO_NO = $COPO_PO_DATE = $COPO_VENDOR_NAME = $COPO_LM_SPEED = $COPO_LM_SPEED_UNIT = $COPO_OTC_AMOUNT = $COPO_ARC_AMOUNT = $COPO_HW_TYPE = $COPO_CIRCUIT_ID = $COPO_HW_NO = $COPO_VENDOR_QUOTE = $COPO_HW_AMOUNT = $COPO_VENDOR_PO = $COPO_A_END_ADDR = $COPO_REMARKS = $COPO_B_END_ADDR = $tblName = $poStatus = $prefix = $PO_VENDOR_NAME_FIELD = $COPO_SWAP_ACTIVITY = $COPO_REF_LM_TYPE = $COPO_ACTIVITY = $CUR_LM = $CUR_ACT = $COPO_ELM_SPEED = $COPO_ELM_SPEED_UNIT = $COPO_EA_END_ADDR = $COPO_EB_END_ADDR = "";
	//$not_lm_type = 0;

	if(trim($fciId)!=null){

		####################################################################

		$connObjView			=	new FUS_CONN_IMPL_PMO($fciId);
		//$poStatus				=	$connObjView->FCI_PO_FLOW_STATUS;
		$SWAP_LM_TYPE			=	$connObjView->FCI_SWAP_LM_TYPE;
		//$SWAP_ACTIVITY			=	$connObjView->FCI_SWAP_ACTIVITY;
		
		if(trim($connObjView->FCI_LINKID)!="" && trim($connObjView->FCI_HEADER_ID)!=""){ //echo "111";
			$ConnResObj			=	$connObjView->VIEW_RESULT($connObjView->FCI_LINKID,$connObjView->FCI_HEADER_ID);
			//$COPO_B_END_ADDR	=	$ConnResObj->CUSTOMER_ADDRESS;
			$LM_TYPE			=	$ConnResObj->LINK_LAST_MILE;
			$ACTIVITY			=	$ConnResObj->ACTIVITY;
				
				
			//if($not_lm_type==0){

			####################################################################
				
			$connCOPOObj		=	new FUS_CONN_IMPL_COMM();
			$res				=	$connCOPOObj->SelectRows("","FCI_ID='".$fciId."' and FCIC_ID='".$refId."' and FCIC_PO_ACTIVE_STATUS='Y'");
			
			if($res[0]['FCIC_ID']!='')
			{
				
					$connCOPOObj			=	new FUS_CONN_IMPL_COMM($res[0]['FCIC_ID']);
					$poStatus				=	$connCOPOObj->FCIC_PO_FLOW_STATUS;

					if(trim($poStatus)>=3){

						$PO_VENDOR_NAME_RSDE	=	"FCIC_PO_VENDOR_NAME";
						$PO_VENDOR_NAME_COMM	= 	"FCIC_COMM_VENDOR_NAME";
					//echo "<BR/>".$PO_VENDOR_NAME_RSDE."@@@=>".$PO_VENDOR_NAME_COMM;
					//echo "<BR/>".trim($connCOPOObj->$PO_VENDOR_NAME_RSDE)."@@@=>".trim($connCOPOObj->$PO_VENDOR_NAME_COMM);
					$PO_VENDOR_NAME_FIELD		=	(trim($connCOPOObj->$PO_VENDOR_NAME_COMM)!='') ? $PO_VENDOR_NAME_COMM : $PO_VENDOR_NAME_RSDE;
					//echo "<BR/>".$PO_VENDOR_NAME_FIELD;

					########################### INITIALIZATION ########################

					$resVendor		=	$connCOPOObj->getVendorName("FUS_CONN_IMPL_COMM","FCIC_PO_VENDOR_NAME", "FCIC_ID", $refId);
						
					if(count($resVendor)>0){
						$PO_VENDOR_NAME	=	$resVendor[0]["FSP_SPROVIDER_NAME"];
					}else{
						$PO_VENDOR_NAME	=	"Nil";
					}
						
					$PO_BSO_MODEM				=	"FCIC_PO_BSO_MODEM";
					$PO_BSO_QUOTE				=	"FCIC_PO_BSO_QUOTE";
					$PO_BSO_LM_BW_SPEED			=	"FCIC_PO_BSO_BANDWIDTH";
					$PO_BSO_LM_BW_SPEED_UNIT	=	"FCIC_PO_BSO_BANDWIDTH_TYPE";
					$PO_A_END_ADDR_TYPE			=	"FCIC_PO_A_END_ADDR_TYPE";
					$PO_BSTN_NAME				=	"FCIC_PO_BSTN_NAME";
					$PO_A_END_ADDR				=	"FCIC_PO_A_END_ADDR";
					$PO_REMARKS					=	"FCIC_PO_REMARKS";
					$PO_CREATED_BY				=	"FCIC_PO_MODIFIED_BY";
					$PO_CREATED_ON				=	"FCIC_PO_MODIFIED_ON";
			
					$baseStation				=	$connCOPOObj->LoadByBasName($connCOPOObj->$PO_BSTN_NAME);
								
								
					############################## TEST ##############################

					/*echo "#################### PO Details ####################<br/>";
					//print_pre($connCOPOObj);
					echo "PO_VENDOR_NAME=>".$PO_VENDOR_NAME."<br/>";
					if(($LASTMILETYPE != "Metro") && ($LASTMILETYPE != "VSAT")){
					echo "PO_BSO_MODEM=>".$connCOPOObj->$PO_BSO_MODEM."<br/>";
					}
					echo "PO_BSO_QUOTE=>".$connCOPOObj->$PO_BSO_QUOTE."<br/>";
					echo "PO_BSO_LM_BW_SPEED=>".$connCOPOObj->$PO_BSO_LM_BW_SPEED."<br/>";
					if($LASTMILETYPE != "FIBER"){
					echo "PO_BSO_LM_BW_SPEED_UNIT=>".$connCOPOObj->$PO_BSO_LM_BW_SPEED_UNIT."<br/>";
					}
					if($LASTMILETYPE != "3G Datacard"){
					echo "PO_A_END_ADDR_TYPE=>".$connCOPOObj->$PO_A_END_ADDR_TYPE."<br/>";
					echo "PO_POP_DET=>".$baseStation[0]['NODE_NAME']."<br/>";
					echo "PO_NODE_DET=>".$baseStation[0]['NODE_NAME']."<br/>";
					echo "PO_A_END_ADDR=>".$connCOPOObj->$PO_A_END_ADDR."<br/>";
					}
					echo "PO_REMARKS=>".$connCOPOObj->$PO_REMARKS."<br/>";
					echo "PO_CREATED_BY=>".$connCOPOObj->$PO_CREATED_BY."<br/>";
					echo "PO_CREATED_ON=>".$connCOPOObj->$PO_CREATED_ON."<br/>";
					echo "####################################################<br/>";*/

					########################### DECLARATION #########################
			
					FUSIONPAGE::assign("PO_VENDOR_NAME",$PO_VENDOR_NAME);
					FUSIONPAGE::assign("PO_VENDOR_NAME_RSDE",$connCOPOObj->$PO_VENDOR_NAME_RSDE);
					FUSIONPAGE::assign("PO_BSO_MODEM",$connCOPOObj->$PO_BSO_MODEM);
					FUSIONPAGE::assign("PO_BSO_QUOTE",$connCOPOObj->$PO_BSO_QUOTE);
					FUSIONPAGE::assign("PO_BSO_LM_BW_SPEED",$connCOPOObj->$PO_BSO_LM_BW_SPEED);
					FUSIONPAGE::assign("PO_BSO_LM_BW_SPEED_UNIT",$connCOPOObj->$PO_BSO_LM_BW_SPEED_UNIT);
					FUSIONPAGE::assign("PO_A_END_ADDR_TYPE",$connCOPOObj->$PO_A_END_ADDR_TYPE);
					FUSIONPAGE::assign("PO_POP_DET",$baseStation[0]['NODE_NAME']);
					FUSIONPAGE::assign("PO_NODE_DET",$baseStation[0]['NODE_NAME']);
					FUSIONPAGE::assign("PO_A_END_ADDR",$connCOPOObj->$PO_A_END_ADDR);
					FUSIONPAGE::assign("PO_REMARKS",RemarksContent($connCOPOObj->$PO_REMARKS));
					FUSIONPAGE::assign("PO_CREATED_BY",$connCOPOObj->$PO_CREATED_BY);
					FUSIONPAGE::assign("PO_CREATED_ON",timestampToDate($connCOPOObj->$PO_CREATED_ON));
										
					##################################################################

									}

					if(trim($poStatus)>=10){

					########################### INITIALIZATION ########################

					$COPO_PO_NO				=	"FCIC_COMM_PO_NUMBER";
					$COPO_PO_DATE			=	"FCIC_COMM_PO_DATE";
					$COPO_VENDOR_NAME		=	"FCIC_COMM_VENDOR_NAME";
					//$COPO_LM_SPEED			=	"FCIC_COMM_BSO_BANDWIDTH";
					//$COPO_LM_SPEED_UNIT		=	"FCIC_COMM_BSO_BANDWIDTH_TYPE";
					$COPO_OTC_AMOUNT		=	"FCIC_COMM_OTC_AMOUNT";
					$COPO_ARC_AMOUNT		=	"FCIC_COMM_ARC_AMOUNT";
					$COPO_HW_AMOUNT			=	"FCIC_COMM_HW_AMOUNT";
					$COPO_HW_TYPE			=	"FCIC_COMM_HW_TYPE";
					$COPO_HW_NO				=	"FCIC_COMM_HW_NO";
					$COPO_CIRCUIT_ID		=	"FCIC_COMM_CIRCUIT_ID";
					$COPO_VENDOR_QUOTE		=	"FCIC_COMM_BSO_QUOTE";
					$COPO_VENDOR_PO			=	"FCIC_COMM_PO_QUOTE";
					//$COPO_A_END_ADDR		=	"FCIC_COMM_A_END_ADDR";
					$COPO_REMARKS			=	"FCIC_COMM_REMARKS";
					$COPO_INTERFACE			=	"FCIC_COMM_INTERFACE";
					$COPO_CREATED_BY		=	"FCIC_COMM_MODIFIED_BY";
					$COPO_CREATED_ON		=	"FCIC_COMM_MODIFIED_ON";
					$COPO_SWAP_ACTIVITY		=	"FCIC_SWAP_ACTIVITY";
					$COPO_REF_LM_TYPE		=	"FCIC_SWAP_LM_TYPE";
					
					$COPO_LM_SPEED			=	"FCIC_COMM_BSO_BANDWIDTH";
					$COPO_LM_SPEED_UNIT		=	"FCIC_COMM_BSO_BANDWIDTH_TYPE";
					$COPO_ELM_SPEED			=	"FCIC_EBSO_LM_BW_SPEED";
					$COPO_ELM_SPEED_UNIT	=	"FCIC_EBSO_LM_BW_SPEED_UNIT";
					$COPO_A_END_ADDR		=	"FCIC_COMM_A_END_ADDR";
					$COPO_B_END_ADDR		=	"FCIC_B_END_ADDR";
					$COPO_EA_END_ADDR		=	"FCIC_EA_END_ADDR";
					$COPO_EB_END_ADDR		=	"FCIC_EB_END_ADDR";
					
					############################## TEST ##############################
						
					/*echo "#################### COPO Details ####################<br/>";
					//print_pre($connCOPOObj);
					echo "COPO_PO_NO=>".$connCOPOObj->$COPO_PO_NO."<br/>";
					echo "COPO_PO_DATE=>".$connCOPOObj->$COPO_PO_DATE."<br/>";
					echo "COPO_VENDOR_NAME=>".$connCOPOObj->$COPO_VENDOR_NAME."<br/>";
					echo "COPO_LM_SPEED=>".$connCOPOObj->$COPO_LM_SPEED."<br/>";
					echo "COPO_LM_SPEED_UNIT=>".$connCOPOObj->$COPO_LM_SPEED_UNIT."<br/>";
					echo "COPO_OTC_AMOUNT=>".$connCOPOObj->$COPO_OTC_AMOUNT."<br/>";
					echo "COPO_ARC_AMOUNT=>".$connCOPOObj->$COPO_ARC_AMOUNT."<br/>";
					echo "COPO_HW_TYPE=>".$connCOPOObj->$COPO_HW_TYPE."<br/>";
					echo "COPO_CIRCUIT_ID=>".$connCOPOObj->$COPO_CIRCUIT_ID."<br/>";
					echo "COPO_HW_NO=>".$connCOPOObj->$COPO_HW_NO."<br/>";
					echo "COPO_VENDOR_QUOTE=>".$connCOPOObj->$COPO_VENDOR_QUOTE."<br/>";
					echo "COPO_HW_AMOUNT=>".$connCOPOObj->$COPO_HW_AMOUNT."<br/>";
					echo "COPO_VENDOR_PO=>".$connCOPOObj->$COPO_VENDOR_PO."<br/>";
					echo "COPO_A_END_ADDR=>".$connCOPOObj->$COPO_A_END_ADDR."<br/>";
					echo "COPO_REMARKS=>".$connCOPOObj->$COPO_REMARKS."<br/>";
					echo "COPO_B_END_ADDR=>".$COPO_B_END_ADDR."<br/>";
					echo "COPO_INTERFACE=>".$connCOPOObj->$COPO_INTERFACE."<br/>";
					echo "COPO_CREATED_BY=>".$connCOPOObj->$COPO_CREATED_BY."<br/>";
					echo "COPO_CREATED_ON=>".$connCOPOObj->$COPO_CREATED_ON."<br/>";
					echo "######################################################<br/>";*/
						
					########################### DECLARATION #########################

					//FUSIONPAGE::assign('connCOPOObj',$connCOPOObj);
					FUSIONPAGE::assign("COPO_PO_NO",$connCOPOObj->$COPO_PO_NO);
					FUSIONPAGE::assign("COPO_PO_DATE",timestampToDate($connCOPOObj->$COPO_PO_DATE));
					FUSIONPAGE::assign("COPO_VENDOR_NAME",$connCOPOObj->$COPO_VENDOR_NAME);
					//FUSIONPAGE::assign("COPO_LM_SPEED",$connCOPOObj->$COPO_LM_SPEED);
					//FUSIONPAGE::assign("COPO_LM_SPEED_UNIT",$connCOPOObj->$COPO_LM_SPEED_UNIT);
					FUSIONPAGE::assign("COPO_OTC_AMOUNT",$connCOPOObj->$COPO_OTC_AMOUNT);
					FUSIONPAGE::assign("COPO_ARC_AMOUNT",$connCOPOObj->$COPO_ARC_AMOUNT);
					FUSIONPAGE::assign("COPO_HW_TYPE",$connCOPOObj->$COPO_HW_TYPE);
					FUSIONPAGE::assign("COPO_CIRCUIT_ID",$connCOPOObj->$COPO_CIRCUIT_ID);
					FUSIONPAGE::assign("COPO_HW_NO",$connCOPOObj->$COPO_HW_NO);
					FUSIONPAGE::assign("COPO_VENDOR_QUOTE",$connCOPOObj->$COPO_VENDOR_QUOTE);
					FUSIONPAGE::assign("COPO_HW_AMOUNT",$connCOPOObj->$COPO_HW_AMOUNT);
					FUSIONPAGE::assign("COPO_VENDOR_PO",$connCOPOObj->$COPO_VENDOR_PO);
					//FUSIONPAGE::assign("COPO_A_END_ADDR",$connCOPOObj->$COPO_A_END_ADDR);
					FUSIONPAGE::assign("COPO_REMARKS",RemarksContent($connCOPOObj->$COPO_REMARKS));
					FUSIONPAGE::assign("COPO_INTERFACE",$connCOPOObj->$COPO_INTERFACE);
					FUSIONPAGE::assign("COPO_CREATED_BY",$connCOPOObj->$COPO_CREATED_BY);
					FUSIONPAGE::assign("COPO_CREATED_ON",timestampToDate($connCOPOObj->$COPO_CREATED_ON));
					FUSIONPAGE::assign("COPO_SWAP_ACTIVITY",$connCOPOObj->$COPO_SWAP_ACTIVITY);
					FUSIONPAGE::assign("COPO_REF_LM_TYPE",$connCOPOObj->$COPO_REF_LM_TYPE);
					//FUSIONPAGE::assign("COPO_B_END_ADDR",$COPO_B_END_ADDR);
					
					FUSIONPAGE::assign("COPO_LM_SPEED",$connCOPOObj->$COPO_LM_SPEED);
					FUSIONPAGE::assign("COPO_LM_SPEED_UNIT",$connCOPOObj->$COPO_LM_SPEED_UNIT);
					FUSIONPAGE::assign("COPO_ELM_SPEED",$connCOPOObj->$COPO_ELM_SPEED);
					FUSIONPAGE::assign("COPO_ELM_SPEED_UNIT",$connCOPOObj->$COPO_ELM_SPEED_UNIT);
					FUSIONPAGE::assign("COPO_A_END_ADDR",$connCOPOObj->$COPO_A_END_ADDR);
					FUSIONPAGE::assign("COPO_B_END_ADDR",$connCOPOObj->$COPO_B_END_ADDR);
					FUSIONPAGE::assign("COPO_EA_END_ADDR",$connCOPOObj->$COPO_EA_END_ADDR);
					FUSIONPAGE::assign("COPO_EB_END_ADDR",$connCOPOObj->$COPO_EB_END_ADDR);

					##################################################################

					}

					############################## TEST ##############################

					/*echo "#################### Basic Details ####################<br/>";
					echo "FCI_ID=>".$fciId."<br/>";
					echo "PREFIX=>"."_ID <br/>";
					echo "TABLE=>".$tblName." <br/>";
					echo "PO STATUS=>".$poStatus." <br/>";
					echo "LASTMILETYPE=>".$LASTMILETYPE." <br/>";
					echo "FTE_ID=>".$res[0]['_ID']."<br/>";
					echo "#######################################################<br/>";*/

					$CUR_LM		= (trim($SWAP_LM_TYPE)!='') ? trim($SWAP_LM_TYPE) : trim($LM_TYPE);
					//$CUR_ACT	= (trim($SWAP_ACTIVITY)!='') ? trim($SWAP_ACTIVITY) : trim($ACTIVITY);

					########################### DECLARATION #########################
	
					FUSIONPAGE::assign("COPO_FTE_ID",$res[0]['FCIC_ID']);
					FUSIONPAGE::assign("COPO_PO_STATUS",$poStatus);
					FUSIONPAGE::assign("COPO_LASTMILETYPE",$LASTMILETYPE);
					FUSIONPAGE::assign("COPO_SWAP_LM_TYPE",$CUR_LM);
					FUSIONPAGE::assign("COPO_LM_TYPE",$LM_TYPE);
					FUSIONPAGE::assign("COPO_ACTIVITY",$ACTIVITY);
					##################################################################

		}
		//}
			
		########################### DECLARATION #########################

			FUSIONPAGE::assign("COPO_FCI_ID",$fciId);
			FUSIONPAGE::assign("COPO_LINKPATH",LINK_PATH);
			FUSIONPAGE::assign("COPO_NOT_LM_TYPE","0");

			########################### DECLARATION #########################
		}

	}

}


/* Common View for Commercial PO Details - PDF Generation [containing Current link & Previous link details] created by K.Sathish Kumar on 20 DEC 2011. Supported LastMile Type are Leased Line/Nailed ISDN, VSAT, Fiber, Metro/Ethernet/Metro Ethernet, 3G Datacard */
/*function viewLinkDetails($linkId=null,$prefix=null,$refId=null){

	$curQuery = $oldQuery = $tblName = '';
	$not_lm_type = 0;
	$LINK_RESULT = $curResult = $oldResult = array();

	if($prefix=="FCIL"){ //echo "L";
		$tblName		=	"FUS_CONN_IMPL_LEASEDLINE";
	}elseif($prefix=="FCIF"){ //echo "F";
		$tblName		=	"FUS_CONN_IMPL_FIBER";
	}elseif($prefix=="FCIV"){ //echo "V";
		$tblName		=	"FUS_CONN_IMPL_VSAT";
	}elseif($prefix=="FCIM"){ //echo "M";
		$tblName		=	"FUS_CONN_IMPL_METRO";
	}elseif($prefix=="FCI3G"){ //echo "3";
		$tblName		=	"FUS_CONN_IMPL_3GDATACARD";
	}else{ //echo "OUT";
		$not_lm_type	=	1;
	}
	
			
	if($not_lm_type==0){
	
		if(trim($linkId)!=null){

			####################################################################
		
			$curQuery	= "select A.LINK_ID,A.LINK_LAST_MILE,A.ACTIVITY,A.BOOKED_DATE,A.CUSTOMER_NAME,A.CUSTOMER_NO,A.CUSTOMER_ADDRESS,B.FCI_ID,C.".$prefix."_SWAP_LM_TYPE,C.".$prefix."_SWAP_ACTIVITY,C.".$prefix."_ID,C.".$prefix."_A_END_ADDR,C.".$prefix."_BSO_LM_BW_SPEED,C.".$prefix."_BSO_LM_BW_SPEED_UNIT,C.".$prefix."_COMM_REMARKS,C.".$prefix."_OTC_AMOUNT,C.".$prefix."_ARC_AMOUNT,C.".$prefix."_HW_AMOUNT,C.".$prefix."_SIFY_PO_NO,C.".$prefix."_SIFY_PO_DATE,C.".$prefix."_INTERFACE,C.".$prefix."_COMM_CIRCUIT_ID,(select count(LINK_ID) from FUS_LINK_CONNECTIVITY where LINK_ID = '".$linkId."')
			as LINK_CNT from FUS_LINK_CONNECTIVITY A,FUS_CONN_IMPL B, 
			".$tblName." C where A.LINK_ID = B.FCI_LINKID(+) AND A.HEADER_ID = B.FCI_HEADER_ID(+) 
			AND B.FCI_ID = C.FCI_ID(+) AND B.FCI_ACTIVE_STATUS='Y' AND A.LINK_ID = '".$linkId."' AND C.".$prefix."_ID='".$refId."' ORDER BY A.BOOKED_DATE DESC";		
		
			$curResult	= DB::ExecuteQuery($curQuery);
			
			if(count($curResult) > 0){	
			
				$LINK_RESULT["CUR_FCI_ID"]			=	$curResult[0]['FCI_ID'];
				$LINK_RESULT["CUR_CUSTOMER_NAME"]	=	$curResult[0]['CUSTOMER_NAME'];
				$LINK_RESULT["CUR_CUSTOMER_NO"]		=	$curResult[0]['CUSTOMER_NO'];
				

				if(trim($curResult[0][$prefix.'_ID'])!=''){

				$LINK_RESULT["CUR_LINK_LAST_MILE"]	=	$curResult[0]['LINK_LAST_MILE'];
				$LINK_RESULT["CUR_ACTIVITY"]		=	$curResult[0]['ACTIVITY'];
				$LINK_RESULT["CUR_SWAP_LM_TYPE"]	=	$curResult[0][$prefix.'_SWAP_LM_TYPE'];
				$LINK_RESULT["CUR_SWAP_ACTIVITY"]	=	$curResult[0][$prefix.'_SWAP_ACTIVITY'];
				$LINK_RESULT["CUR_LINK_SPEED"]		=	$curResult[0][$prefix.'_BSO_LM_BW_SPEED'];
				$LINK_RESULT["CUR_LINK_SPEED_UNIT"]	=	$curResult[0][$prefix.'_BSO_LM_BW_SPEED_UNIT'];
				$LINK_RESULT["CUR_A_END_ADDR"]		=	$curResult[0][$prefix.'_A_END_ADDR'];
				$LINK_RESULT["CUR_REF_ID"]			=	$curResult[0][$prefix.'_ID'];

				########################### SPECIALLY FOR ACTIVE LINK ID #########################
				$LINK_RESULT["CUR_SIFY_PO_NO"]		=	$curResult[0][$prefix.'_SIFY_PO_NO'];
				$LINK_RESULT["CUR_SIFY_PO_DATE"]	=	$curResult[0][$prefix.'_SIFY_PO_DATE'];
				$LINK_RESULT["CUR_REMARKS"]			=	RemarksContent($curResult[0][$prefix.'_COMM_REMARKS']);
				$LINK_RESULT["CUR_OTC_AMOUNT"]		=	$curResult[0][$prefix.'_OTC_AMOUNT'];
				$LINK_RESULT["CUR_ARC_AMOUNT"]		=	$curResult[0][$prefix.'_ARC_AMOUNT'];
				$LINK_RESULT["CUR_HW_AMOUNT"]		=	$curResult[0][$prefix.'_HW_AMOUNT'];	
				$LINK_RESULT["CUR_INTERFACE"]		=	$curResult[0][$prefix.'_INTERFACE'];
				$LINK_RESULT["CUR_CIRCUIT_ID"]		=	$curResult[0][$prefix.'_COMM_CIRCUIT_ID'];
				##################################################################################
				
				######################### RANDOM PO SEQUENCE FOR LINK ID #########################
				//$countQuery		= "select ROWNUM as poCount, ".$prefix."_id as idenId from ".$tblName." where FCI_ID='".trim($curResult[0]['FCI_ID'])."' and ".$prefix."_PO_FLOW_STATUS='10' and ".$prefix."_ACTIVE_STATUS='Y' order by ".$prefix."_id desc";
				$countQuery		= "with pos as (select ROWNUM as incval,a.".$prefix."_ID from ".$tblName." a where a.FCI_ID='".trim($curResult[0]['FCI_ID'])."' and a.FCIF_ACTIVE_STATUS='Y' order by a.".$prefix."_ID asc) select incval from pos where ".$prefix."_ID='".trim($curResult[0][$prefix.'_ID'])."'";
				// with pos as (select ROWNUM as incval,a.FCIF_ID from FUS_CONN_IMPL_FIBER a where a.FCI_ID='90964' and a.FCIF_ACTIVE_STATUS='Y' order by a.fcif_id asc) select incval from pos where fcif_id='15505'
				$countResult	= DB::ExecuteQuery($countQuery);
				
				//print_pre($countResult);
				
				$LINK_RESULT["PO_SEQ"]				=   $curResult[0][$prefix.'_SIFY_PO_NO']."-".$countResult[0]['INCVAL'];
				##################################################################################

				}

				$LINK_RESULT["CUR_B_END_ADDR"]		=	$curResult[0]['CUSTOMER_ADDRESS'];

				if(trim($curResult[0]['LINK_CNT'])>1){

					$oldQuery	= "select A.LINK_ID,A.LINK_LAST_MILE,A.ACTIVITY,A.BOOKED_DATE,A.CUSTOMER_ADDRESS,B.FCI_ID,C.".$prefix."_ID,C.".$prefix."_A_END_ADDR,C.".$prefix."_BSO_LM_BW_SPEED,C.".$prefix."_BSO_LM_BW_SPEED_UNIT from FUS_LINK_CONNECTIVITY A,FUS_CONN_IMPL B,
					".$tblName." C WHERE A.LINK_ID = B.FCI_LINKID(+) AND A.HEADER_ID = B.FCI_HEADER_ID(+) 
					AND B.FCI_ID = C.FCI_ID(+) AND B.FCI_ACTIVE_STATUS!='Y' AND A.LINK_ID = '".$linkId."' 
					AND BOOKED_DATE < '".$curResult[0]['BOOKED_DATE']."' ORDER BY A.BOOKED_DATE DESC";

					$oldResult	= DB::ExecuteQuery($oldQuery);

					 if(count($oldResult) <= 0){	
						
						$oldQuery = "SELECT * FROM FUS_CCOSS_MIG WHERE LINK_ID='".$linkId."' AND BOOKED_DATE < '".$curResult[0]['BOOKED_DATE']."' ORDER BY BOOKED_DATE DESC";
						$oldResult = DB::ExecuteQuery($query);

						echo "Inner Old Query => ".$oldQuery."<br/>";
						echo "Inner Old Query Count => ".count($oldQuery)."<br/><br/>";

					} 

					if(trim($oldResult[0][$prefix.'_ID'])!=''){
					$LINK_RESULT["OLD_LINK_LAST_MILE"]	=	$oldResult[0]['LINK_LAST_MILE'];
					$LINK_RESULT["OLD_ACTIVITY"]		=	$oldResult[0]['ACTIVITY'];
					$LINK_RESULT["OLD_LINK_SPEED"]		=	$oldResult[0][$prefix.'_BSO_LM_BW_SPEED'];
					$LINK_RESULT["OLD_LINK_SPEED_UNIT"]	=	$oldResult[0][$prefix.'_BSO_LM_BW_SPEED_UNIT'];
					$LINK_RESULT["OLD_A_END_ADDR"]		=	$oldResult[0][$prefix.'_A_END_ADDR'];
					}

					$LINK_RESULT["OLD_B_END_ADDR"]		=	$oldResult[0]['CUSTOMER_ADDRESS'];

				}
				
				##################################################################

				######################################## TEST ###########################################
				echo "<br/>CURRENT LINK DETAILS FOR LINK ID => ".$linkId.", PREFIX => ".$prefix.", TABLE NAME => ".$tblName." <br/>";
				print_pre($curResult);
				echo "<br/>OLD LINK DETAILS FOR LINK ID => ".$linkId." <br/>";
				print_pre($oldResult);
				echo "<br/>RESULT ARRAY FOR LINK ID => ".$linkId." <br/>";
				print_pre($LINK_RESULT); 
				###########################################################################################			
				return $LINK_RESULT;

			}

		}

	}

} 
*/

/* Common View for Commercial PO Details(Others) - PDF Generation [containing Current link & Previous link details] created by K.Sathish Kumar on 20 DEC 2011. Supported LastMile Type are WIRELESS,ISDN,PSTN */
/*function viewLinkDetailsPO($linkId=null,$prefix=null,$refId=null){

	$curQuery = $oldQuery = '';
	$LINK_RESULT = $curResult = $oldResult = array();

	if(trim($linkId)!=null){

		####################################################################

		$curQuery	= "select A.LINK_ID,A.LINK_LAST_MILE,A.ACTIVITY,A.BOOKED_DATE,A.CUSTOMER_NAME,A.CUSTOMER_NO,A.CUSTOMER_ADDRESS,B.FCI_ID,C.FCI_SWAP_LM_TYPE,C.FCI_SWAP_ACTIVITY,C.FCIC_ID,C.FCIC_COMM_A_END_ADDR,C.FCIC_COMM_BSO_BANDWIDTH,C.FCIC_COMM_BSO_BANDWIDTH_TYPE,C.FCIC_COMM_REMARKS,C.FCIC_COMM_OTC_AMOUNT,C.FCIC_COMM_ARC_AMOUNT,C.FCIC_COMM_HW_AMOUNT,C.FCIC_COMM_PO_NUMBER,C.FCIC_COMM_PO_DATE,C.FCIC_COMM_INTERFACE,C.FCIC_COMM_CIRCUIT_ID,(select count(LINK_ID) from FUS_LINK_CONNECTIVITY where LINK_ID = '".$linkId."')
		as LINK_CNT from FUS_LINK_CONNECTIVITY A,FUS_CONN_IMPL B,
		FUS_CONN_IMPL_COMM C where A.LINK_ID = B.FCI_LINKID(+) AND A.HEADER_ID = B.FCI_HEADER_ID(+)
		AND B.FCI_ID = C.FCI_ID(+) AND B.FCI_ACTIVE_STATUS='Y' AND A.LINK_ID = '".$linkId."' AND C.FCIC_ID='".$refId."'ORDER BY A.BOOKED_DATE DESC";

		$curResult	= DB::ExecuteQuery($curQuery);

		if(count($curResult) > 0){

			$LINK_RESULT["CUR_FCI_ID"]			=	$curResult[0]['FCI_ID'];
			$LINK_RESULT["CUR_CUSTOMER_NAME"]	=	$curResult[0]['CUSTOMER_NAME'];
			$LINK_RESULT["CUR_CUSTOMER_NO"]		=	$curResult[0]['CUSTOMER_NO'];
				

			if(trim($curResult[0]['FCIC_ID'])!=''){

				$LINK_RESULT["CUR_LINK_LAST_MILE"]	=	$curResult[0]['LINK_LAST_MILE'];
				$LINK_RESULT["CUR_ACTIVITY"]		=	$curResult[0]['ACTIVITY'];
				$LINK_RESULT["CUR_SWAP_LM_TYPE"]	=	$curResult[0]['FCIC_SWAP_LM_TYPE'];
				$LINK_RESULT["CUR_SWAP_ACTIVITY"]	=	$curResult[0]['FCIC_SWAP_ACTIVITY'];
				$LINK_RESULT["CUR_LINK_SPEED"]		=	$curResult[0]['FCIC_COMM_BSO_BANDWIDTH'];
				$LINK_RESULT["CUR_LINK_SPEED_UNIT"]	=	$curResult[0]['FCIC_COMM_BSO_BANDWIDTH_TYPE'];
				$LINK_RESULT["CUR_A_END_ADDR"]		=	$curResult[0]['FCIC_COMM_A_END_ADDR'];
				$LINK_RESULT["CUR_REF_ID"]			=	$curResult[0]['FCIC_ID'];

				########################### SPECIALLY FOR ACTIVE LINK ID #########################
				$LINK_RESULT["CUR_SIFY_PO_NO"]		=	$curResult[0]['FCIC_COMM_PO_NUMBER'];
				$LINK_RESULT["CUR_SIFY_PO_DATE"]	=	$curResult[0]['FCIC_COMM_PO_DATE'];
				$LINK_RESULT["CUR_REMARKS"]			=	RemarksContent($curResult[0]['FCIC_COMM_REMARKS']);
				$LINK_RESULT["CUR_OTC_AMOUNT"]		=	$curResult[0]['FCIC_COMM_OTC_AMOUNT'];
				$LINK_RESULT["CUR_ARC_AMOUNT"]		=	$curResult[0]['FCIC_COMM_ARC_AMOUNT'];
				$LINK_RESULT["CUR_HW_AMOUNT"]		=	$curResult[0]['FCIC_COMM_HW_AMOUNT'];
				$LINK_RESULT["CUR_INTERFACE"]		=	$curResult[0]['FCIC_COMM_INTERFACE'];
				$LINK_RESULT["CUR_CIRCUIT_ID"]		=	$curResult[0]['FCIC_COMM_CIRCUIT_ID'];
				##################################################################################
				
				######################### RANDOM PO SEQUENCE FOR LINK ID #########################
				//$countQuery		= "select ROWNUM as poCount from FUS_CONN_IMPL_COMM where FCI_ID='".trim($curResult[0]['FCI_ID'])."' and FCIC_PO_FLOW_STATUS='10'and FCIC_ACTIVE_STATUS='Y' order by FCIC_ID desc";
				$countQuery		= "with pos as (select ROWNUM as incval,a.FCIC_ID from FUS_CONN_IMPL_COMM a where a.FCI_ID='".trim($curResult[0]['FCI_ID'])."' and a.FCIF_ACTIVE_STATUS='Y' order by a.FCIC_ID asc) select incval from pos where FCIC_ID='".trim($curResult[0][$prefix.'_ID'])."'";
				$countResult	= DB::ExecuteQuery($countQuery);
				
				$LINK_RESULT["PO_SEQ"]				=   $curResult[0][$prefix.'_SIFY_PO_NO']."-".$countResult[0]['POCOUNT'];
				##################################################################################

			}

			$LINK_RESULT["CUR_B_END_ADDR"]		=	$curResult[0]['CUSTOMER_ADDRESS'];

			if(trim($curResult[0]['LINK_CNT'])>1){

				$oldQuery	= "select A.LINK_ID,A.LINK_LAST_MILE,A.ACTIVITY,A.BOOKED_DATE,A.CUSTOMER_ADDRESS,B.FCI_ID,C.FCIC_ID,C.FCIC_COMM_A_END_ADDR,C.FCIC_COMM_BSO_BANDWIDTH,C.FCIC_COMM_BSO_BANDWIDTH_TYPE from FUS_LINK_CONNECTIVITY A,FUS_CONN_IMPL B,
				FUS_CONN_IMPL_COMM C WHERE A.LINK_ID = B.FCI_LINKID(+) AND A.HEADER_ID = B.FCI_HEADER_ID(+)
				AND B.FCI_ID = C.FCI_ID(+) AND B.FCI_ACTIVE_STATUS!='Y' AND A.LINK_ID = '".$linkId."'
				AND BOOKED_DATE < '".$curResult[0]['BOOKED_DATE']."' ORDER BY A.BOOKED_DATE DESC";

				$oldResult	= DB::ExecuteQuery($oldQuery);

					

				if(trim($oldResult[0][$prefix.'_ID'])!=''){
					$LINK_RESULT["OLD_LINK_LAST_MILE"]	=	$oldResult[0]['LINK_LAST_MILE'];
					$LINK_RESULT["OLD_ACTIVITY"]		=	$oldResult[0]['ACTIVITY'];
					$LINK_RESULT["OLD_LINK_SPEED"]		=	$oldResult[0]['FCIC_COMM_BSO_BANDWIDTH'];
					$LINK_RESULT["OLD_LINK_SPEED_UNIT"]	=	$oldResult[0]['FCIC_COMM_BSO_BANDWIDTH_TYPE'];
					$LINK_RESULT["OLD_A_END_ADDR"]		=	$oldResult[0]['FCIC_COMM_A_END_ADDR'];
				}

				$LINK_RESULT["OLD_B_END_ADDR"]		=	$oldResult[0]['CUSTOMER_ADDRESS'];

			}

			##################################################################

			######################################## TEST ###########################################
			echo "<br/>CURRENT LINK DETAILS FOR LINK ID => ".$linkId;
			//.", PREFIX => ".$prefix.", TABLE NAME => ".$tblName." <br/>";
			print_pre($curResult);
			echo "<br/>OLD LINK DETAILS FOR LINK ID => ".$linkId." <br/>";
			print_pre($oldResult);
			echo "<br/>RESULT ARRAY FOR LINK ID => ".$linkId." <br/>";
			print_pre($LINK_RESULT); 
			###########################################################################################
			return $LINK_RESULT;

		}

	}

}
*/
/* Common View for Commercial PO Details - PDF Generation [containing Current link & Previous link details] created by K.Sathish Kumar on 20 DEC 2011. Supported for All LastMile Types */
function viewLinkDetails2($linkId=null,$refId=null){	

	if(trim($linkId)!=null){
		
		$refCond = (trim($refId)!=null) ? " AND CUR_REF_ID = '".trim($refId)."'": "";

		####################################################################

		$curQuery	= "SELECT * FROM FUS_COMMON_RSDE_PO_VIEW WHERE CUR_LINK_ID='".trim($linkId)."'$refCond";

		$curResult	= DB::ExecuteQuery($curQuery);
		
			if(count($curResult) > 0){
				
				//print_pre($curResult);

				foreach($curResult[0] as $i => $val){
					$LINK_RESULT[$i] = $val;
				}
				
				//print_pre($LINK_RESULT);
				return $LINK_RESULT;

			}

	}		

}

#################### FUNCTION TO VIEW PO HISTORY DETAILS STARTS HERE ###################
function poHistoryDetails($primId=null){

	if($primId!=null){

		$poQuery = "SELECT CUR_LINK_ID,CUR_REF_ID,CUR_SWAP_LM_TYPE,CUR_LINK_LAST_MILE,CUR_SWAP_ACTIVITY,CUR_ACTIVITY,CUR_FCI_ID,CUR_PO_FILE,CUR_BSO_FILE,CUR_BSO_FILE_PATH,NVL(CUR_COMM_DATE,SYSDATE), CASE WHEN CUR_PO_FLOW_STATUS = '20' THEN 'Commercial PO Cancelled' WHEN CUR_PO_FILE IS NOT NULL AND CUR_PO_FLOW_STATUS='10' THEN 'Commercial Completed' WHEN CUR_PO_FILE IS NULL AND CUR_PO_FLOW_STATUS='10' THEN 'Pending for PO Upload' WHEN CUR_PO_FLOW_STATUS IN ('3','5') THEN 'Pending with Commercial' WHEN CUR_PO_FLOW_STATUS='2' THEN 'Rejected By Commercial' ELSE NULL END AS CUR_PO_STATUS,CUR_RSDE_VENDOR,CUR_COMM_VENDOR,CUR_LINK_SPEED,CUR_LINK_SPEED_UNIT,CUR_SFA_BW,CUR_SFA_BW_UNIT,CUR_PO_RAND FROM FUS_COMMON_RSDE_PO_VIEW WHERE CUR_FCI_ID='".trim($primId)."' ORDER BY NVL(CUR_COMM_DATE,SYSDATE) ASC";
		$poHistoryDetails =  DB::ExecuteQuery($poQuery);
		//echo $poQuery;
		//print_pre($poHistoryDetails);
		FUSIONPAGE::assign("poHistoryDetails",$poHistoryDetails);
	}

}
#################### FUNCTION TO VIEW PO HISTORY DETAILS ENDS HERE #####################

/*function getRandomNo($tblName=null,$prefix=null,$fciId=null,$refId=null){
	//echo $tblName."=".$prefix."=".$fciId."=".$refId;
	if($tblName!=null && $prefix!=null && $fciId!=null && $refId!=null){ 
		######################### RANDOM PO SEQUENCE FOR LINK ID #########################
		$countQuery		= "with pos as (select ROWNUM as incval,a.".$prefix."_ID, NVL(a.".$prefix."_comm_created_on,SYSDATE) from ".$tblName." a where a.FCI_ID='".trim($fciId)."' order by NVL(a.".$prefix."_comm_created_on,SYSDATE) asc) select incval from pos where ".$prefix."_ID='".trim($refId)."'";
		$countResult	= DB::ExecuteQuery($countQuery);
		
		return  $countResult[0]['INCVAL'];
		##################################################################################
	}
	
}*/


/* Common Date Format View created by K.Sathish Kumar on 20 DEC 2011 */
function DateFormatView($dte){ 

	$dte_on  = explode(" ",$dte);
	$dte_res = $dte_on[0]." ".str_replace(".",":",substr($dte_on[1], 0, 8))." ".$dte_on[2];
	return $dte_res;

}

###################### FUNCTION TO VIEW PRE DOC DETAILS STARTS HERE #################################
function preDocView($salesId,$levelId){ //echo "<br/>inside Document View<br/>";

	$FUS_MITS_PRE_DOC =	new FUS_MITS_PRE_DOC();
	$docSQL			=	"SELECT * FROM FUS_MITS_PRE_DOC WHERE FMS_ID='".$salesId."' AND FMLM_ID='".$levelId."' AND FMPD_ACTIVE_STATUS='Y'";
		$docRes			=	DB::ExecuteQuery($docSQL);
		$docResCnt	=	count($docRes);
		//print_pre($docRes);

		$newdocRes  =	array();
		foreach($docRes as $ind => $val){
			$subdocSQL	=	"SELECT FMDM_NAME FROM FUS_MITS_DOCUMENT_MASTER WHERE FMDM_ID='".$val["FMPD_NAME"]."' AND FMDM_ACTIVE_STATUS='Y'";
			$subdocRes	=	DB::ExecuteQuery($subdocSQL);
			$subdocRescnt = count($subdocRes);

			if($subdocRescnt > 0 && trim($subdocRes[0]["FMDM_NAME"])!=''){
				$newdocRes[$ind]["NEW_ID"]			=	trim($val["FMPD_ID"]);
				$newdocRes[$ind]["NEW_NAME"]		=	trim($subdocRes[0]["FMDM_NAME"]);
				$newdocRes[$ind]["NEW_FILENAME"]	=	trim($val["FMPD_FILENAME"]);
				$newdocRes[$ind]["NEW_REMARKS"]		=	RemarksContent(trim($val["FMPD_REMARKS"]));
				//print_pre($newdocRes);
			}
			
		}

		return $newdocRes;

}
###################### FUNCTION TO VIEW PRE DOC DETAILS ENDS HERE #################################

function isNumber($val){ //echo "inside=>".$val;

	$cnt = $output = '';
	$cnt = strlen($val);
	
	for($i=0;$i<$cnt;$i++){
		$char = '';
		$char = substr($val,$i,1);

		if(is_numeric($char)==TRUE){
			$output .= $char;
		}else{
			$output .= "999";
		}

	}

	return $output;

}

###################### FUNCTION TO VIEW PRE DOC DETAILS @ POST ORDER IMPLEMENTATION STARTS HERE #################################
function preOrderDocuments($fmsId){ //echo "FMS=>".$fmsId;

	$objSalesInfo = $objSubscri = $objPredocInfo = array();
	$newSubscriCnt = $newdocResCnt = 0;

	$objSalesInfo		= new FUS_MITS_SALES($fmsId);
	$remarks			= $objSalesInfo->FMS_REMARKS;
	$remarks1			= str_replace('^||^',',',$remarks);
	//print_pre($remarks1);
	FUSIONPAGE::assign("objSalesInfo",$objSalesInfo);
	FUSIONPAGE::assign("remarks1",$remarks1);
	
	$objSubscri			= new FUS_MITS_SUBSCRIP_DET();
	$objSubscriInfo		= $objSubscri->fetchSSInfo($fmsId);
	$newSubscriCnt		= count($objSubscriInfo);

	if($newSubscriCnt > 0){ //echo "0";
		FUSIONPAGE::assign("objSubscriInfo",$objSubscriInfo);
	}else{ //echo "1";
		FUSIONPAGE::assign("objSubscriInfo",array());
	}

	FUSIONPAGE::assign("newSubscriCnt",$newSubscriCnt);
	
	$objPredocInfo		= preDocView($fmsId,1);
	$newdocResCnt		= count($objPredocInfo);
	
	if($newdocResCnt > 0){ //echo "2";
		FUSIONPAGE::assign("objPredocInfo",$objPredocInfo);
	}else{ //echo "3";
		FUSIONPAGE::assign("objPredocInfo",array());
	}
	//print_pre($objPredocInfo);
	//print_pre($newdocResCnt);
	FUSIONPAGE::assign("newdocResCnt",$newdocResCnt);	

}
###################### FUNCTION TO VIEW PRE DOC DETAILS @ POST ORDER IMPLEMENTATION ENDS HERE #################################

############ FUNCTION TO GET QUESTIONNAIRE COUNT IMPLEMENTATION STARTS HERE ############
function poolCountITPOST($orderNo){

	$FUS_MITSPOST_MSFS_USE = $FUS_MITS_WINDOWS = $FUS_MITS_LINUX = $FUS_MITS_BACKUP = $FUS_MITS_DATABASE = $FUS_MITS_DATABASE_QRY = $FUS_MITS_BACKUP_QRY = $FUS_MITS_LINUX_QRY = $FUS_MITS_WINDOWS_QRY = $FUS_MITSPOST_MSFS_USE_QRY = array();

	######################## MSFS QUESTIONNAIRE  ########################

	$FUS_MITSPOST_MSFS_USE	=	new FUS_MITSPOST_MSFS_USE();

	$FUS_MITSPOST_MSFS_USE_QRY = $FUS_MITSPOST_MSFS_USE->SelectRows("COUNT(DISTINCT(FMMU_ITER)) AS POOL_CNT1","FMI_ORDER_NO='".$orderNo."' and FMMU_ACTIVE_STATUS='Y' AND FMMU_ITER IS NOT NULL");
	//print_pre($FUS_MITSPOST_MSFS_USE_QRY);
		
	if(count($FUS_MITSPOST_MSFS_USE_QRY)>0){
		FUSIONPAGE::assign("POOL_CNT1",$FUS_MITSPOST_MSFS_USE_QRY[0]["POOL_CNT1"]);
	}else{
		FUSIONPAGE::assign("POOL_CNT1","0");
	}

	######################## MSFS QUESTIONNAIRE  ########################

	######################## WINDOWS QUESTIONNAIRE  ########################

	$FUS_MITS_WINDOWS		=	new FUS_MITS_WINDOWS();

	$FUS_MITS_WINDOWS_QRY	=	$FUS_MITS_WINDOWS->SelectRows("COUNT(1) AS POOL_CNT2","FMI_ORDER_NO='".$orderNo."' and FMW_ACTIVE_STATUS='Y'");
	//print_pre($FUS_MITS_WINDOWS_QRY);
	
	if(count($FUS_MITS_WINDOWS_QRY)>0){
		FUSIONPAGE::assign("POOL_CNT2",$FUS_MITS_WINDOWS_QRY[0]["POOL_CNT2"]);
	}else{
		FUSIONPAGE::assign("POOL_CNT2","0");
	}

	######################## WINDOWS QUESTIONNAIRE  ########################

	######################## LINUX QUESTIONNAIRE  ########################
	
	$FUS_MITS_LINUX			=	new FUS_MITS_LINUX();

	$FUS_MITS_LINUX_QRY		=	$FUS_MITS_LINUX->SelectRows("COUNT(1) AS POOL_CNT3","FMI_ORDER_NO='".$orderNo."' and FML_ACTIVE_STATUS='Y'");
	//print_pre($FUS_MITS_LINUX_QRY);
	
	if(count($FUS_MITS_LINUX_QRY)>0){
		FUSIONPAGE::assign("POOL_CNT3",$FUS_MITS_LINUX_QRY[0]["POOL_CNT3"]);
	}else{
		FUSIONPAGE::assign("POOL_CNT3","0");
	}

	######################## LINUX QUESTIONNAIRE  ########################

	######################## BACKUP QUESTIONNAIRE  ########################

	$FUS_MITS_BACKUP		=	new FUS_MITS_BACKUP();

	$FUS_MITS_BACKUP_QRY	=	$FUS_MITS_BACKUP->SelectRows("COUNT(DISTINCT(FMB_ITER)) AS POOL_CNT4","FMI_ORDER_NO='".$orderNo."' and FMB_ACTIVE_STATUS='Y' AND FMB_ITER IS NOT NULL");
	//print_pre($FUS_MITS_BACKUP_QRY);
	
	if(count($FUS_MITS_BACKUP_QRY)>0){
		FUSIONPAGE::assign("POOL_CNT4",$FUS_MITS_BACKUP_QRY[0]["POOL_CNT4"]);
	}else{
		FUSIONPAGE::assign("POOL_CNT4","0");
	}

	######################## BACKUP QUESTIONNAIRE  ########################

	######################## DATABASE QUESTIONNAIRE  ########################

	$FUS_MITS_DATABASE		=	new FUS_MITS_DATABASE();

	$FUS_MITS_DATABASE_QRY	=	$FUS_MITS_DATABASE->SelectRows("COUNT(1) AS POOL_CNT5","FMI_ORDER_NO='".$orderNo."' and FMD_ACTIVE_STATUS='Y'");
	//print_pre($FUS_MITS_DATABASE_QRY);
	
	if(count($FUS_MITS_DATABASE_QRY)>0){
		FUSIONPAGE::assign("POOL_CNT5",$FUS_MITS_DATABASE_QRY[0]["POOL_CNT5"]);
	}else{
		FUSIONPAGE::assign("POOL_CNT5","0");
	}

	######################## DATABASE QUESTIONNAIRE  ########################
}
############ FUNCTION TO GET QUESTIONNAIRE COUNT IMPLEMENTATION ENDS HERE ############

###################### FUNCTION TO VIEW IT-SERVICES POST ORDER DETAILS STARTS HERE #####################
function OrderDetailsITPOST($orderNo,$typ=''){ //echo "in";

	$ITPOST_ORD_DET = array();

	//$query			= "select * from fus_link_itservices where order_no='".$orderNo."'";
	$query = "SELECT DISTINCT ORDER_NO,HEADER_ID,CUSTOMER_NO,CUSTOMER_NAME,CITY,REGION_NAME,ACTIVITY,BILLING_ADDRESS,CUSTOMER_ADDRESS,FMS_ID,TECH_NAME,TECH_CONTACT_NO,COMM_NAME,COMM_CONTACT_NO,BOOKED_DATE,PO_NO,BUSINESS_LINE FROM FUS_LINK_ITSERVICES WHERE ORDER_NO='".$orderNo."' ";
	$ITPOST_ORD_DET	= DB::ExecuteQuery($query);
	//echo $query;
	if($typ==1){ //echo "1";
		//print_pre($ITPOST_ORD_DET);
		FUSIONPAGE::assign("ITPOST_ORD_DET",$ITPOST_ORD_DET);
	}else{ //echo "2";
		return $ITPOST_ORD_DET;
	}

}
###################### FUNCTION TO VIEW IT-SERVICES POST ORDER DETAILS ENDS HERE #######################

#################### FUNCTION TO VIEW IT-SERVICES POST ORDER LOG DETAILS STARTS HERE ###################
function ITPostLog($orderNo,$usersession,$team,$typ){ 
}
function ITPostLog1($orderNo,$usersession,$team,$typ){ 
	//echo "<br/> ORDER=>".$orderNo.", SESSION=>".strtolower($usersession->UserLogin).", TEAM=>".$team.", TYP=>".$typ."<br/>";

	$FUS_MITSPOST_LOG = $FUS_MITSPOST_LOG_CNT = $FUS_MITSPOST_USER_CNT = $fieldValueArray = $FUS_MITSPOST_LOG_CHECK = array();
	$whereCondition = '';

	$FUS_MITSPOST_LOG = new FUS_MITSPOST_LOG();

	$FUS_MITSPOST_LOG_CNT = $FUS_MITSPOST_LOG->SelectRows("FML_ID","FMI_ORDER_NO='".$orderNo."' AND UPPER(FML_TEAM)='".strtoupper($team)."' AND FML_ACTIVE_STATUS='Y'");
	//print_pre($FUS_MITSPOST_LOG_CNT);
	//echo "<br>".count($FUS_MITSPOST_LOG_CNT);
	if(count($FUS_MITSPOST_LOG_CNT)==0 && trim($FUS_MITSPOST_LOG_CNT[0]["FML_ID"])==''){ //echo "<br/>new order<br/>";
		
		$FUS_MITSPOST_USER_CNT = $FUS_MITSPOST_LOG->SelectRows("FML_ID","FMI_ORDER_NO='".$orderNo."' AND UPPER(FML_TEAM)='".strtoupper($team)."' AND LOWER(FML_USER_NAME)='".strtolower($usersession->UserLogin)."' AND FML_ACTIVE_STATUS='Y'");

		if(count($FUS_MITSPOST_USER_CNT)==0 && trim($FUS_MITSPOST_USER_CNT[0]["FML_ID"])==''){ 
			//echo "<br>  new count";
			
			if($typ!=2){ //echo "<br>  new typ!=2";

				$FUS_MITSPOST_LOG->FMI_ORDER_NO			=	$orderNo;
				$FUS_MITSPOST_LOG->FML_TEAM				=	$team;
				$FUS_MITSPOST_LOG->FML_USER_NAME		=	strtolower($usersession->UserLogin);
				$FUS_MITSPOST_LOG->FML_ACTIVE_STATUS	=	'Y';
				$FUS_MITSPOST_LOG->FML_START_DATE		=	$FUS_MITSPOST_LOG->timeStamp();
				//print_pre($FUS_MITSPOST_LOG);
				$FUS_MITSPOST_LOG->Insert();	
			
			}

		}
	
	}elseif(count($FUS_MITSPOST_LOG_CNT)>0 && trim($FUS_MITSPOST_LOG_CNT[0]["FML_ID"])!=''){ //echo "<br/>existing order<br/>";

		$FUS_MITSPOST_USER_CNT = $FUS_MITSPOST_LOG->SelectRows("FML_ID","FMI_ORDER_NO='".$orderNo."' AND UPPER(FML_TEAM)='".strtoupper($team)."' AND LOWER(FML_USER_NAME)='".strtolower($usersession->UserLogin)."' AND FML_ACTIVE_STATUS='Y' AND FML_END_DATE IS NULL");
		//print_pre($FUS_MITSPOST_USER_CNT);
		//echo "<br>".count($FUS_MITSPOST_USER_CNT);
		if(count($FUS_MITSPOST_USER_CNT)==0 && trim($FUS_MITSPOST_USER_CNT[0]["FML_ID"])==''){ //echo "<br/>new user<br/>";

		$FUS_MITSPOST_LOG_CHECK = new FUS_MITSPOST_LOG(trim($FUS_MITSPOST_LOG_CNT[0]["FML_ID"]));

		if(trim($FUS_MITSPOST_LOG_CHECK->FML_USER_NAME)==trim(strtolower($usersession->UserLogin))){ //echo "<br/> re-entry";
				$FUS_MITSPOST_LOG->FMI_ORDER_NO			=	$orderNo;
				$FUS_MITSPOST_LOG->FML_TEAM				=	$team;
				$FUS_MITSPOST_LOG->FML_USER_NAME		=	strtolower($usersession->UserLogin);
				$FUS_MITSPOST_LOG->FML_ACTIVE_STATUS	=	'Y';
				$FUS_MITSPOST_LOG->FML_START_DATE		=	$FUS_MITSPOST_LOG->timeStamp();
				//print_pre($FUS_MITSPOST_LOG);
				$FUS_MITSPOST_LOG->Insert();
		}else{ //echo "<br/> alert";

			  echo '<SCRIPT LANGUAGE="javascript">
						alert("This order no is already in-progress by another person.");
					</SCRIPT>
					<HTML>
					<HEAD>
					<script language="JavaScript">window.history.back();</script>
					</HEAD>
					</HTML>';/**/

		}

		}elseif(count($FUS_MITSPOST_USER_CNT)>0 && trim($FUS_MITSPOST_USER_CNT[0]["FML_ID"])!=''){ //echo "<br/>existing user<br/>";

			if($typ!=1){ //echo "<br>  old typ!=1";
				$fieldValueArray = array('FML_END_DATE'	=> $FUS_MITSPOST_LOG->timeStamp());
				$whereCondition  = "FML_ID='".trim($FUS_MITSPOST_USER_CNT[0]["FML_ID"])."' AND FML_ACTIVE_STATUS='Y'";
				//print_pre($fieldValueArray);
				$FUS_MITSPOST_LOG->UpdateRecord($fieldValueArray, $fieldValueArray,$whereCondition);
			}elseif($typ==1){ //echo "<br>  user re-entry";
				$FUS_MITSPOST_LOG->FMI_ORDER_NO			=	$orderNo;
				$FUS_MITSPOST_LOG->FML_TEAM				=	$team;
				$FUS_MITSPOST_LOG->FML_USER_NAME		=	strtolower($usersession->UserLogin);
				$FUS_MITSPOST_LOG->FML_ACTIVE_STATUS	=	'Y';
				$FUS_MITSPOST_LOG->FML_START_DATE		=	$FUS_MITSPOST_LOG->timeStamp();
				//print_pre($FUS_MITSPOST_LOG);
				$FUS_MITSPOST_LOG->Insert();
			}

		}
	
	}

}

function preorderSFA($orderNo){

	$PRE_SFA = array();

	$query = "select distinct product_name,order_no,customer_job,link_id,item_name,product_desc,ordered_quantity,unit_selling_price,remarks,ord_description from 
 (select fli.order_no,fli.customer_job,fli.link_id,
       case
         when fmpm.fmpm_ora_cat_name is not null then
          upper(fmpm.fmpm_name)
         else
          'N/A'
       end as product_name,
       case
         when fmpm.fmpm_ora_cat_name is not null then
          upper(fmpm.fmpm_ora_cat_name)
         else
          fli.ordered_item
       end as item_name,
       case
         when fmpm.fmpm_ora_cat_name is not null then
          fmpm.fmpm_desc
         else
          'N/A'
       end as product_desc,
       fli.ordered_quantity,
       fli.unit_selling_price,
	   fli.remarks,fli.ord_description
   FROM fus_mits_product_mapping fmpm, fus_link_itservices fli
   where 1 = 1 and fmpm.fmpm_active_status = 'Y'
   and upper(fli.ordered_item) = upper(fmpm.fmpm_ora_cat_name(+))
   and fli.order_no = '".$orderNo."' order by fli.link_id asc) order by item_name asc";
	$PRE_SFA = DB::ExecuteQuery($query);
	//echo $query;
	
	//print_pre($PRE_SFA);
		FUSIONPAGE::assign("PRE_SFA",$PRE_SFA);

}

function preorderSFAService($orderNo,$typ=''){ // New - SFA

	$PRE_SFA = array();

	$query = "select distinct  product_name,
                order_no,
                customer_job,
                line_id,
                item_name,
                product_desc,
                ordered_quantity,
                unit_selling_price,
                fmpm_type,ord_description
  from (select fli.order_no,
               fli.customer_job,
               fli.line_id,
               case
                 when fmpm.fmpm_ora_cat_name is not null then
                  upper(fmpm.fmpm_name)
                 else
                  'N/A'
               end as product_name,
               case
                 when fmpm.fmpm_ora_cat_name is not null then
                  upper(fmpm.fmpm_ora_cat_name)
                 else
                  fli.ordered_item
               end as item_name,
               case
                 when fmpm.fmpm_ora_cat_name is not null then
                  fmpm.fmpm_desc
                 else
                  'N/A'
               end as product_desc,
               fli.ordered_quantity,
               fli.unit_selling_price,
               fmpm.fmpm_type,fli.ord_description/*,
               max(line_id) over(partition by upper(fmpm.fmpm_ora_cat_name)) last_line_id*/
          FROM fus_mits_product_mapping fmpm, fus_link_itservices fli
         where 1 = 1 and fmpm.fmpm_active_status = 'Y'
           and upper(fli.ordered_item) = upper(fmpm.fmpm_ora_cat_name(+))
           and fli.order_no = '".$orderNo."'
           and fmpm.fmpm_type = 'Service')  order by item_name asc
           ";
	$PRE_SFA = DB::ExecuteQuery($query);
	//echo $query;
	
	//print_pre($PRE_SFA);
	//FUSIONPAGE::assign("PRE_SFA",$PRE_SFA);

	if($typ==1){ //echo "1";
		return $PRE_SFA;
	}else{ //echo "2";
		FUSIONPAGE::assign("PRE_SFA",$PRE_SFA);
	}

}

function preorderProducts($fmsId){

	$PRE_PROD = array();

	$query = "SELECT A.FMSD_QTY,A.FMSD_COST,CASE WHEN A.FMPM_ID=12 THEN A.FMSD_OTHERS ELSE B.FMPM_NAME END AS PROD_NAME,CASE WHEN A.FMPM_ID=12 THEN '' ELSE B.FMPM_DESC END AS PROD_DESC FROM FUS_MITS_SUBSCRIP_DET A, FUS_MITS_PRODUCT_MAPPING B WHERE A.FMS_ID='".$fmsId."' AND FMSD_ACTIVE_STATUS = 'Y' AND A.FMPM_ID = B.FMPM_ID";	
	$res =  DB::ExecuteQuery($query);

	foreach($res as $i => $val){
		// Transiton Team
		$PRE_PROD[$i]["PROD_NAME"]				= $val["PROD_NAME"];
		$PRE_PROD[$i]["PROD_DESC"]				= $val["PROD_DESC"];
		$PRE_PROD[$i]["FMSD_QTY"]				= $val["FMSD_QTY"];
		$PRE_PROD[$i]["FMSD_COST"]				= $val["FMSD_COST"];
						
	}
	
	//print_pre($PRE_PROD);
	FUSIONPAGE::assign("PRE_PROD",$PRE_PROD);

}

function spocViewTeamStatus($orderNo){

	$spocView = array();

	$query = "with fms as
				(select fmi_id,fmso_active_status,upper(fmso_team_name) as fmso_team_name
								 from fus_mitspost_spoc_op),
				ms as (select fmi_id,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'NETWORK') 
						then 1 else 0 end networkCnt,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'CLOUD') 
						then 1 else 0 end cloudCnt,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'STORAGE') 
						then 1 else 0 end storageCnt,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'OS - WINDOWS') 
						then 1 else 0 end windowsCnt,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'OS - LINUX') 
						then 1 else 0 end linuxCnt,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'BACKUP') 
						then 1 else 0 end backupCnt,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'DATABASE') 
						then 1 else 0 end dbCnt,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'SECURITY') 
						then 1 else 0 end securityCnt,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'DC') 
						then 1 else 0 end dcCnt,
				   case when (fmso_active_status = 'Y' and  fmso_team_name = 'NETOPS') 
						then 1 else 0 end noCnt
				   from fms)
				select case
					when fmi_network_flow_status = '3' then
					'Completed'
					when fmi_network_flow_status = '5' then
					'In-progress'
					when fmi_network_flow_status = '2' then
					'Re-assigned'
					when fmi_network_flow_status = '1' then
					'Clarification'
					when fmi_network_flow_status is null and networkCount = 1 then
					'Assigned'
					when fmi_network_flow_status is null and networkCount > 1 then
					'Duplicate'				
					else
					'Not Assigned'
					end as network_op,
					case
					when fmi_cloud_flow_status = '3' then
					'Completed'
					when fmi_cloud_flow_status = '5' then
					'In-progress'
					when fmi_cloud_flow_status = '2' then
					'Re-assigned'
					when fmi_cloud_flow_status = '1' then
					'Clarification'
					when fmi_cloud_flow_status is null and cloudCount = 1 then
					'Assigned'
					when fmi_cloud_flow_status is null and cloudCount > 1 then
					'Duplicate'				
					else
					'Not Assigned'
					end as cloud_op,
					case
					when fmi_storage_flow_status = '3' then
					'Completed'
					when fmi_storage_flow_status = '5' then
					'In-progress'
					when fmi_storage_flow_status = '2' then
					'Re-assigned'
					when fmi_storage_flow_status = '1' then
					'Clarification'
					when fmi_storage_flow_status is null and storageCount = 1 then
					'Assigned'
					when fmi_storage_flow_status is null and storageCount > 1 then
					'Duplicate'				
					else
					'Not Assigned'
					end as storage_op,
					case
					when fmi_windows_flow_status = '3' then
					'Completed'
					when fmi_windows_flow_status = '5' then
					'In-progress'
					when fmi_windows_flow_status = '2' then
					'Re-assigned'
					when fmi_windows_flow_status = '1' then
					'Clarification'
					when fmi_windows_flow_status is null and windowsCount = 1 then
					'Assigned'
					when fmi_windows_flow_status is null and windowsCount > 1 then
					'Duplicate'				
					else
					'Not Assigned'
					end as windows_op,
					case
					when fmi_linux_flow_status = '3' then
					'Completed'
					when fmi_linux_flow_status = '5' then
					'In-progress'
					when fmi_linux_flow_status = '2' then
					'Re-assigned'
					when fmi_linux_flow_status = '1' then
					'Clarification'
					when fmi_linux_flow_status is null and linuxCount = 1 then
					'Assigned'
					when fmi_linux_flow_status is null and linuxCount > 1 then
					'Duplicate'					
					else
					'Not Assigned'
					end as linux_op,
					case
					when fmi_backup_flow_status = '3' then
					'Completed'
					when fmi_backup_flow_status = '5' then
					'In-progress'
					when fmi_backup_flow_status = '2' then
					'Re-assigned'
					when fmi_backup_flow_status = '1' then
					'Clarification'
					when fmi_backup_flow_status is null and backupCount = 1 then
					'Assigned'
					when fmi_backup_flow_status is null and backupCount > 1 then
					'Duplicate'			
					else
					'Not Assigned'
					end as backup_op,
					case
					when fmi_security_flow_status = '3' then
					'Completed'
					when fmi_security_flow_status = '5' then
					'In-progress'
					when fmi_security_flow_status = '2' then
					'Re-assigned'
					when fmi_security_flow_status = '1' then
					'Clarification'
					when fmi_security_flow_status is null and securityCount = 1 then
					'Assigned'
					when fmi_security_flow_status is null and securityCount > 1 then
					'Duplicate'				
					else
					'Not Assigned'
					end as security_op,
					case
					when fmi_db_flow_status = '3' then
					'Completed'
					when fmi_db_flow_status = '5' then
					'In-progress'
					when fmi_db_flow_status = '2' then
					'Re-assigned'
					when fmi_db_flow_status = '1' then
					'Clarification'
					when fmi_db_flow_status is null and dbCount = 1 then
					'Assigned'
					when fmi_db_flow_status is null and dbCount > 1 then
					'Duplicate'					
					else
					'Not Assigned'
					end as db_op,
					case
					when fmi_dc_flow_status = '3' then
					'Completed'
					when fmi_dc_flow_status = '5' then
					'In-progress'
					when fmi_dc_flow_status = '2' then
					'Re-assigned'
					when fmi_dc_flow_status = '1' then
					'Clarification'
					when fmi_dc_flow_status is null and dcCount = 1 then
					'Assigned'
					when fmi_dc_flow_status is null and dcCount > 1 then
					'Duplicate'			
					else
					'Not Assigned'
					end as dc_op,
				  case
				  when fmi_netops_flow_status = '3' then
				  'Completed'
				  when fmi_netops_flow_status = '5' then
				  'In-progress'
				  when fmi_netops_flow_status = '2' then
				  'Re-assigned'
				  when fmi_netops_flow_status = '1' then
				  'Clarification'
				  when fmi_netops_flow_status is null and netopsCount = 1 then
				  'Assigned'
				  when fmi_netops_flow_status is null and netopsCount > 1 then
				  'Duplicate'        
				  else
				  'Not Assigned'
				  end as netops_op
				  from fus_mitspost_impl im left join 
				  (select fmi_id,
					   sum(networkCnt) networkCount,
					   sum(cloudCnt) cloudCount,
					   sum(storageCnt) storageCount,
					   sum(windowsCnt) windowsCount,
					   sum(linuxCnt) linuxCount,
					   sum(backupCnt) backupCount,
					   sum(securityCnt) securityCount,
					   sum(dbCnt) dbCount,
					   sum(dcCnt) dcCount,
					   sum(noCnt) netopsCount
					   
								 from ms
								group by fmi_id) ms
								on ms.fmi_id=im.fmi_id
				 where fmi_active_status = 'Y' 
				   and fmi_order_no = '".$orderNo."'";	
	$spocView =  DB::ExecuteQuery($query);
	//echo $query;
	//print_pre($spocView);
	FUSIONPAGE::assign("spocView",$spocView);

}
#################### FUNCTION TO VIEW IT-SERVICES POST ORDER LOG DETAILS ENDS HERE ###################


#################### FUNCTION TO VIEW ORDER COMMERCIAL DETAILS STARTS HERE ###################
function orderCommercialView($orderNo){

	if(trim($orderNo)!=''){

		$query = "select customer_job,ordered_quantity,order_quantity_uom,unit_selling_price,order_linkid,order_number,tax_code,currency,po_number,po_date,billing_pattern,transaction_type,remarks,period,period_uom from fus_conn_commercial_view where order_number = '".trim($orderNo)."' order by order_linkid asc";

		$poOrderCommercial =  DB::ExecuteQuery($query);
		//echo $query;
		//print_pre($poOrderCommercial);
		FUSIONPAGE::assign("poOrderCommercial",$poOrderCommercial);
	}

}
#################### FUNCTION TO VIEW ORDER COMMERCIAL DETAILS ENDS HERE ###################

#################### FUNCTION TO VIEW SFA DOCUMENTS OF IT-POST ORDER STARTS HERE ###################
function sfaDocumentsList($orderNo){
	
	if(trim($orderNo)!=''){

		$countQuery = "select count(1) as CNT from FUS_SFA_DOCUMENTS where fsd_order_no='".trim($orderNo)."' and fsd_active_status='Y'";
		$countResult =  DB::ExecuteQuery($countQuery);

		if(trim($countResult[0]["CNT"]) > 0){
				
			$updQuery = "update FUS_SFA_DOCUMENTS set fsd_active_status='N' where fsd_order_no='".trim($orderNo)."' and fsd_active_status='Y'";
			DB::ExecuteNonQuery($updQuery);
			//echo "<br/>".$updQuery;

		}

		$sfaConvertQuery = "insert into FUS_SFA_DOCUMENTS SELECT FUS_SFA_DOCUMENTS_SEQ.NEXTVAL as fsd_id, ooh.ORDER_NUMBER as fsd_order_no, ooh.header_id as fsd_header_id, ooh .BOOKED_DATE as fsd_booked_date, fdct.user_name as fsd_category_type, fdt.description as fsd_description, fl.file_name as fsd_file_name, fl.file_content_type as fsd_file_content_type, fl.file_data as fsd_file_data, 'Y' as fsd_active_status,SYSDATE as fsd_created_date FROM apps.FND_ATTACHED_DOCUMENTS@FUSION2SFA fad, apps.fnd_documents_tl@FUSION2SFA fdt, apps.FND_LOBS@FUSION2SFA fl, apps.FND_DOCUMENT_CATEGORIES_TL@FUSION2SFA fdct, apps.oe_order_headers_all@FUSION2SFA ooh WHERE fad.ENTITY_NAME = 'OE_ORDER_HEADERS' AND fad.PK1_VALUE = ooh.header_id AND fad.document_id = fdt.document_id AND fdt.media_id = fl.file_id(+) AND fdct.category_id = fad.category_id AND ooh.ORDER_NUMBER = '".trim($orderNo)."'";

		$result = DB::ExecuteNonQuery($sfaConvertQuery);
		//echo "<br/>".$sfaConvertQuery;

		if ($result === false){
			$my_file = ROOTPATH.'upload/sfa_doc_error_log.txt';
			$handle = fopen($my_file, 'a') or die('Cannot open file:  '.$my_file);
			$data = "n Date: ".date('Y-m-d H:i:s').", Error Query: ".$sfaConvertQuery."n";
			fwrite($handle, $data);
			fclose($handle);
		}else if ($result === true){

			$sfaQuery = "select * from FUS_SFA_DOCUMENTS where fsd_order_no='".trim($orderNo)."' and fsd_active_status='Y'";
			$sfaDocResult =  DB::ExecuteQuery($sfaQuery);

			//echo "<br/>".$sfaQuery;
			//print_pre($sfaDocResult);

			FUSIONPAGE::assign("sfaDocResult",$sfaDocResult);

		}

		

	}

}
#################### FUNCTION TO VIEW SFA DOCUMENTS OF IT-POST ORDER ENDS HERE ###################

function uploadErrorLog($linkId,$lmType,$file){
	
		$my_file = ROOTPATH.'upload/upload_error_log.txt';
		$handle = fopen($my_file, 'a') or die('Cannot open file:  '.$my_file);
		$data = "n Date: ".date('Y-m-d H:i:s').", Filename: ".$_SERVER["SCRIPT_NAME"].",  Error Message: ".htmlentities($file['error']).", Link Id : ".$linkId.", Lastmile Type : ".$lmType.", File name : ".$file['name'].", type : ".$file['type'].", tmp_name : ".$file['tmp_name'].", error : ".$file['error'].", size : ".$file['size']."n";
		fwrite($handle, $data);
		fclose($handle);
}

#################### FUNCTION RELATED TO DOP STARTS HERE ###################

function lookupsDopLov($lookupType, $sel = ''){
	
	$queryLov = "SELECT LOOKUP_ID,LOOKUP_MEANING FROM DOP.DOP_LOOKUPS WHERE ENABLED_FLAG='Y' AND UPPER(LOOKUP_TYPE)='".strtoupper($lookupType)."'";
	$resLov = DB::ExecuteQuery($queryLov);
	
	$selOpt = '';
	
	foreach($resLov as $i=>$val){
	
		if(strtoupper(trim($sel)) == strtoupper(trim($val["LOOKUP_MEANING"]))){ 
		//	$selOpt .= "<option value="".$val["LOOKUP_MEANING"]."" selected="">".$val["LOOKUP_MEANING"]."</option>";
		}else{ 
			//$selOpt .= "<option value="".$val["LOOKUP_MEANING"]."" >".$val["LOOKUP_MEANING"]."</option>";
		}
	}
	
	return $selOpt;

}

function lookupsDopArray($lookupType){
	
	$queryArray = "SELECT LOOKUP_ID,LOOKUP_MEANING FROM DOP.DOP_LOOKUPS WHERE ENABLED_FLAG='Y' AND UPPER(LOOKUP_TYPE)='".strtoupper($lookupType)."'";
	$resArray = DB::ExecuteQuery($queryArray);
	
	return $resArray;

}

function lookupsDopId($lookupType){
	
	$queryLov = "SELECT LOOKUP_ID FROM DOP.DOP_LOOKUPS WHERE ENABLED_FLAG='Y' AND UPPER(LOOKUP_MEANING)='".strtoupper($lookupType)."'";
	$resLov = DB::ExecuteQuery($queryLov);
	
	return trim($resLov[0]['LOOKUP_ID']);

}

function orderDetailsBOM($wegId){

	$BOM_DETAILS = array();

	$query = "SELECT DHBR.DOP_HARDWARE_REQ_ID,DHBR.SITE_CODE,DHIM.ITEM_CODE,DHIM.ITEM_DESCRIPTION,DHBR.QUANTITY,DHBR.SUBMISSION_FLAG,DHBR.REQUEST_ID,DHBR.DESPATCH_ID,DHIM.DOP_HW_ITEM_ID
		   FROM DOP.SIFY_DOP_HARDWARE_BOM_REQUEST DHBR, DOP.SIFY_DOP_HW_ITEM_MASTER DHIM WHERE UPPER(SITE_CODE) = '".strtoupper($wegId)."' AND NVL(SUBMISSION_FLAG, 0) != 'N' AND DHBR.DOP_HW_ITEM_ID = DHIM.DOP_HW_ITEM_ID AND HARDWARE_ADDED_BY IS NULL AND (DHBR.ACTIVE_STATUS IS NULL OR DHBR.ACTIVE_STATUS NOT IN('R'))";
	$BOM_DETAILS = DB::ExecuteQuery($query);
	
	FUSIONPAGE::assign("BOM_DETAILS",$BOM_DETAILS);

}

function getSystemGeneratedBOM($wegId){

	$BOM_DETAILS = array();
	$query = "SELECT DHBR.DOP_HARDWARE_REQ_ID, DHBR.SITE_CODE, DHIM.ITEM_CODE, DHIM.ITEM_DESCRIPTION, DHBR.QUANTITY, DHBR.SUBMISSION_FLAG, DHBR.REQUEST_ID, DHBR.DESPATCH_ID, DHIM.DOP_HW_ITEM_ID, DHBR.HARDWARE_REPLACED_FOR FROM DOP.SIFY_DOP_HARDWARE_BOM_REQUEST DHBR, DOP.SIFY_DOP_HW_ITEM_MASTER DHIM WHERE UPPER(SITE_CODE) = '".strtoupper($wegId)."' AND NVL(SUBMISSION_FLAG, 0) != 'N' AND DHBR.DOP_HW_ITEM_ID = DHIM.DOP_HW_ITEM_ID AND HARDWARE_ADDED_BY = 'SYSTEM'";
	$BOM_DETAILS = DB::ExecuteQuery($query);

	FUSIONPAGE::assign("SYSTEM_BOM_DETAILS",$BOM_DETAILS);
}

function getReturnItems($wegId){
    $RETURN_ITEMS = array();

	$query = "SELECT DHBR.DOP_HARDWARE_REQ_ID,DHBR.SITE_CODE,DHIM.ITEM_CODE,DHIM.ITEM_DESCRIPTION,DHBR.QUANTITY,DHBR.SUBMISSION_FLAG,DHBR.REQUEST_ID,DHBR.DESPATCH_ID,DHIM.DOP_HW_ITEM_ID
		   FROM DOP.SIFY_DOP_HARDWARE_BOM_REQUEST DHBR, DOP.SIFY_DOP_HW_ITEM_MASTER DHIM WHERE UPPER(SITE_CODE) = '".strtoupper($wegId)."' AND NVL(SUBMISSION_FLAG, 0) != 'N' AND DHBR.DOP_HW_ITEM_ID = DHIM.DOP_HW_ITEM_ID AND HARDWARE_ADDED_BY IS NULL AND DHBR.ACTIVE_STATUS = 'R'";
	$RETURN_ITEMS = DB::ExecuteQuery($query);
	
	FUSIONPAGE::assign("RETURN_ITEMS",$RETURN_ITEMS);
}

#################### FUNCTION RELATED TO DOP ENDS HERE ###################

#################################### FUNCTION TO GENERATE RANDOM PASSWORD #######################

function randomPassword() {
	$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$randstring = '';
	for ($i = 0; $i < 6; $i++)
		$randstring .= $characters[rand(0, strlen($characters)-1)];
	return $randstring;
}

################################### END OF RANDOM PASSWORD ######################################

################################### START OF BILLING FUNCTION #################################################

function billingLookupsDopLov($tbl, $fld, $value, $disp, $sort, $prefill=''){ //echo "hi";
	
	$queryLov = '';
	$resLov = array();

	$queryLov = "SELECT ".$fld." FROM ".$tbl." ORDER BY ".$sort." ASC";
	$resLov = DB::ExecuteQuery($queryLov);
	//echo "<br/>".$queryLov;
	//print_pre($queryLov);
	
	$selOpt = '';
	
	foreach($resLov as $i=>$val){	

		$strsplit = $dstrsplit = $valueStr = $dispStr = '';
		$resStr = $dresStr = array();

		$strsplit = explode('~~~',$value);		
		foreach($strsplit as $j=>$jval){
			$resStr[] = $val[$jval]; 
		}
		$valueStr = implode('~~~',$resStr);

		$dstrsplit = explode('~~~',$disp);		
		foreach($dstrsplit as $k=>$kval){
			$dresStr[] = $val[$kval]; 
		}
		$dispStr = implode('||',$dresStr);

		if($prefill==$valueStr){
		//	$selOpt .= "<option value="".$valueStr."" selected="">".$dispStr."</option>";
			$selOpt .= "<option value=\"".$valueStr."\" selected=\"\">".$dispStr."</option>";
		}else{
		//	$selOpt .= "<option value="".$valueStr."" >".$dispStr."</option>";
			$selOpt .= "<option value=\"".$valueStr."\" >".$dispStr."</option>";
		}
		
	}
	
	return $selOpt;

}

################################### END OF BILLING FUNCTION #################################################


#################################### INCLUDE TABLE CLASSES END ##################################
function GetRequest($Request,$Return="", $Encode="") {
    if($Request !="")
    {
        if($Encode !="")
        {
            return isset($_REQUEST[$Request])?Si_Decode($_REQUEST[$Request]):$Return;
        }else
        {
            return isset($_REQUEST[$Request])?$_REQUEST[$Request]:$Return;
        }
    }else
    {
        return "";
    }
}
function Si_Encode($Value)
{
    $EncodeValue = base64_encode(base64_encode($Value));
    return str_replace("=", "", $EncodeValue);
}
function Si_Decode($Value)
{
    return  base64_decode(base64_decode($Value));
}
function get_tax_code() {
//    $tax_query = "select vat_tax_id,tax_code,description from apps.sify_dop_ar_tax_v@fusion2sfa";
    $tax_query = "select tax_id,tax_code,description from apps.SIFY_DOP_TAX_CODE_V@FUSION2sfa";
    $tax_results = DB::ExecuteQuery($tax_query);
    return json_encode($tax_results);
}
function getAMname($link_id, $cus_no){
	 $query = "SELECT *  FROM (SELECT DISTINCT A.LINK_ID,CUSTOMER_NO
          FROM FUS_LINK_CONNECTIVITY A
          join FUS_CONN_IMPL B
            ON A.LINK_ID = B.FCI_LINKID
           AND A.HEADER_ID = B.FCI_HEADER_ID
         WHERE 1 = 1) nml join (select distinct user_name,account_number from (with amd as
(SELECT papf.full_name as AM, hca.account_number, jrgt.group_name, jrgb.attribute1 acc_role, jrgb.attribute2 region,papf.CREATION_DATE,
NVL(SUBSTR(papf.email_address, 0, INSTR(papf.email_address, '@')-1), papf.email_address) AS user_name,papf.email_address
        FROM apps.as_accesses_all_all@fusion2sfa acc,
        apps.fnd_user@fusion2sfa            fu,
        apps.jtf_rs_groups_tl@fusion2sfa    jrgt,
        apps.jtf_rs_groups_b@fusion2sfa     jrgb,
        apps.hz_cust_accounts@fusion2sfa hca,
        apps.per_all_people_f@fusion2sfa papf
        WHERE fu.employee_id = acc.person_id
        and papf.PERSON_ID = acc.person_id
        and sysdate between papf.EFFECTIVE_START_DATE and papf.EFFECTIVE_END_DATE
        AND acc.SALES_LEAD_ID IS NULL
        AND acc.lead_id IS NULL
        and jrgt.GROUP_ID = jrgb.group_id
        AND jrgt.GROUP_ID = acc.sales_group_id
        AND hca.party_id = acc.customer_id
        and jrgt.GROUP_NAME not like '%OPG%' 
        and jrgb.attribute1 = 'Account Manager'
        order by papf.CREATION_DATE desc) 
        select lower(user_name ) user_name,account_number from (select user_name,account_number, creation_date,max(creation_date) over 
        (partition by account_number) last_creation_date from amd ) where creation_date = last_creation_date)) am 
        on am.account_number = nml.CUSTOMER_NO and nml.CUSTOMER_NO = '".$cus_no."' and link_id = '".$link_id."'";
		$result = DB::ExecuteQuery($query);
		return $am_name = $result[0]['USER_NAME'];
}
?>
