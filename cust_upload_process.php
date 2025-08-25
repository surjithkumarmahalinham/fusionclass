<?php
#########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan.R
# DATE		   : July 8, 2016
# Modified By   : Manikandan    
# Modified On : July 28, 2016 
#########################################################################################
include_once("../../common.php");
FUSIONPAGE::$accessibleBy = array(USER_TYPE_USER);
FUSIONPAGE::Initialize(MEMBER_PAGE);
$usersession = HttpRequest::GetSessionParm('USER_SESSION');
$request = isset($_REQUEST["action"]) ? $_REQUEST["action"] : "";
if ($request == "download") {
    $CSV_SU = HttpRequest::GetSessionParm("CSV_SU");
    $CSV_SU_FNAME = HttpRequest::GetSessionParm("CSV_SU_FNAME");
    $filename = "AFC_RECORD";
    header("Content-type: text/csv");
    header("Content-Disposition: attachment; filename=$CSV_SU_FNAME");
    header("Pragma: no-cache");
    header("Expires: 0");
    $outputBuffer = fopen("php://output", 'w');
    //fputcsv($outputBuffer, array("Link ID", "SU IP", "AP IP", "Status"));
    foreach ($CSV_SU as $val) {
        unset($val["is_error"]);
        fputcsv($outputBuffer, $val);
    }
    fclose($outputBuffer);
    exit;
}
$Curr_date = date("d-M-Y ", time());
$Status = array("FN" => "-", "TNR" => 0, "TC" => 0, "TP" => 0, "TS" => 0, "TE" => 0, "TC" => 0, "STATUS" => 'Uploading..', "IProgress" => "0%");
$files = $_FILES["upload"];
$file_data = array();
if (!empty($files) && $files["error"] == 0) {
    $csvFile = $files["tmp_name"];
    $Status["FN"] = $files["name"];
    if (!empty($csvFile)) {
        $importer = new CsvImporter($csvFile, true);
        while ($datas = $importer->get()) {
            $file_data = $datas;
            $Status["TNR"] = count($file_data);
            $Status["STATUS"] = "Fetching data from file..";
            echo '<script language="javascript">
                if (typeof parent.Iprocess !== "undefined") { 
                    parent.UStatus(' . json_encode($Status) . ');                
                }  
                </script>';
            echo " n";
            ob_flush();
            flush();
        }
    } else {
        $Status["IProgress"] = "100%";
        $Status["STATUS"] = "No Records found..";
    }
} else {
    $Status["FN"] = $files["name"];
    $Status["IProgress"] = "100%";
    $Status["STATUS"] = "Invlaid file.";
}
$Status["STATUS"] = "Validate SFA Customer.";
$Status["TNR"] = count($file_data);
$Status["TP"] = count($file_data);
echo '<script language="javascript">
        if (typeof parent.Iprocess !== "undefined") { 
            parent.UStatus(' . json_encode($Status) . ');                
        }  
    </script>';
echo str_repeat(' ', 1024 * 64);
echo " n";
ob_flush();
flush();
$OSC = new OSC_CPQ();
$oppo_id = $_REQUEST["oppo_id"];
$oppo_no = $_REQUEST["oppo_no"];
$party_id = $_REQUEST["cust_id"];
$sales_id = $_REQUEST["sales_id"];
$party_name = $_REQUEST["cust_name"];
$OSCStatus = $OSC->Cust_Master($oppo_id,$party_id,$party_name,$oppo_no,$sales_id);
$SFA_PARTY_ID = $OSC->getPartyNumber($party_id); 
$msg = array("1"=>"OSC Party Id is not exist.  Please check with ERP Team.","2"=>"This Customer is not created in EBiz. Please check with ERP Team.");
if(isset($msg[$OSCStatus]))
{
    $Status["STATUS"] =  $msg[$OSCStatus];
    $Status["TNR"] = count($file_data);
    $Status["TP"] = 0;
    $Status["TC"] = count($file_data);
    $Status['TE'] =  count($file_data);
    $file_data = array();
}else
{
    $Status["STATUS"] = "Validate & Import data.";
    $Status["TNR"] = count($file_data);
$Status["TP"] = count($file_data);
}
//$Status["STATUS"] = "Validate & Import data.";

echo '<script language="javascript">
        if (typeof parent.Iprocess !== "undefined") { 
            parent.UStatus(' . json_encode($Status) . ');                
        }  
    </script>';
echo str_repeat(' ', 1024 * 64);
echo " n";
ob_flush();
flush();
HttpRequest::SetSessionParm("CSV_SU_FNAME", $files["name"]);
$Success = 0;
$Error = 0;
$ReturnData = array("link_id" => "", "su_ip" => "", "ap_ip" => "", "msg" => "", "is_error" => "0");
//foreach ($file_data as $k=>$data){ 
$final_data = array();
HttpRequest::SetSessionParm("CSV_SU", $final_data);
$fiberCities = new FUS_CONN_FIBER_FEA_CITIES();
$fcities = $fiberCities->getFeasCities();
$batch_id = rand(10000, 50000) . time();
for ($i = 0; $i < count($file_data); $i++) { 
    $PARTY_NUMBER = $_REQUEST["PARTY_NUMBER"];
    $comp_name = $_REQUEST["cust_name"]; 
    $data = array_map('trim', $file_data[$i]);
    $pdata = array();
	
	$changeAddress = $data[29];
    $changeLastmile = $data[30];
    $changeBandwidth = $data[31];
	if(strtoupper(trim($changeLastmile)) == 'YES' || strtoupper(trim($data[19])) == 'NEW-LINK'){
	$lastmileBB = $data[32];
    $lastmileBSO = $data[33];
    $leasedLineValue = trim($data[3]);
    $wirelssValue = trim($data[1]);
    $fiberValue = trim($data[2]);
	}
	else{
	$lastmileBB = 'No';
    $lastmileBSO = 'No';
    $leasedLineValue = 'No';
    $wirelssValue = 'No';
    $fiberValue = 'No';
	}
    
	
	if (strtoupper(trim($data[19])) == 'NEW-LINK')
    {
        $data[19] = 'New-Link';
        $selectedActivity = 'New-Link';
        $changeAddress = '';
        $changeLastmile = '';
        $changeBandwidth = '';
    }
    else if(strtoupper(trim($changeAddress)) == 'YES' && (strtoupper(trim($changeLastmile)) == 'YES' || strtoupper(trim($changeLastmile)) == 'NO') && strtoupper(trim($changeBandwidth)) == 'NO')
    {
        $data[19] = 'Shift';
        $selectedActivity = 'Shift - CPQ Activity(Shift)';
    }
    else if(strtoupper(trim($changeAddress)) == 'NO' && strtoupper(trim($changeLastmile)) == 'YES'   && strtoupper(trim($changeBandwidth)) == 'NO'){
        $data[19] = 'Shift-LM'; 
        $selectedActivity = 'Shift Last mile - CPQ Activity(Shift LM)';

    }
    else if(strtoupper(trim($changeAddress)) == 'NO' && strtoupper(trim($changeLastmile)) == 'NO'   && strtoupper(trim($changeBandwidth)) == 'UPGRADE'){
        $data[19] = 'UPGRADE'; 
        $selectedActivity = 'Upgrade   - CPQ Activity(Upgrade)';

    }
    else if(strtoupper(trim($changeAddress)) == 'NO' && strtoupper(trim($changeLastmile)) == 'YES'   && strtoupper(trim($changeBandwidth)) == 'UPGRADE'){
        $data[19] = 'Lastmile-Upgrade';
        $selectedActivity = 'Shift Lastmile Upgrade  - CPQ Activity(Shift LM)';
 
    }
    else if(strtoupper(trim($changeAddress)) == 'NO' && strtoupper(trim($changeLastmile)) == 'YES'   && strtoupper(trim($changeBandwidth)) == 'DOWNGRADE'){
        $data[19] = 'Lastmile-DOWNGRADE';
        $selectedActivity = 'Shift Lastmile Downgrade  - CPQ Activity(Shift LM)';

    }
    else if(strtoupper(trim($changeAddress)) == 'YES' && (strtoupper(trim($changeLastmile)) == 'YES' || strtoupper(trim($changeLastmile)) == 'NO')   && strtoupper(trim($changeBandwidth)) == 'UPGRADE'){
        $data[19] = 'Shift-Upgrade-LastMile';
        $selectedActivity = 'Shift Upgrade with New LastMile  - CPQ Activity(Shift LM)';

    }
    else if(strtoupper(trim($changeAddress)) == 'YES' && (strtoupper(trim($changeLastmile)) == 'YES' || strtoupper(trim($changeLastmile)) == 'NO')   && strtoupper(trim($changeBandwidth)) == 'DOWNGRADE'){
        $data[19] = 'Shift-Downgrade-LastMile';
        $selectedActivity = 'Shift Downgrade with New LastMile   - CPQ Activity(Shift LM)';

    }
	
    $valFlag = true;
    
    echo str_repeat(' ', 1024 * 64);
    echo " n";
    ob_flush();
    flush();

#######################################################################
    $cityval = $pinval = false;
    $connLocObj = new FUS_SIFY_SFA_PARTY_SITE();
    //$connCity = new FUS_CITY_STATE_REGION();
    $state  =   trim($data[10]);
    $city  =   trim($data[11]);
    $connState  =   new FUS_CITY_STATE_REGION();
    $stateList    =   $connState->getstateList($state); 
    $cityState    =   $connState->getcityList($state);
    $wirelessGrp  =   $connState->getWsgGrp($city); 

#######################################################################

    
    $comp_name = isset($_REQUEST["cust_name"])?$_REQUEST["cust_name"]:"";
    $pdata[1] = $comp_name;
    $party = isset($_REQUEST["cust_id"])?$_REQUEST["cust_id"]:""; 
    //$PARTY_NUMBER = $party; 
   //$party= $SFA_PARTY_ID;

	// For change the array values in capital.  
	if (count($stateList) > 0) {
	$stateList = array_flip($stateList);    
	// Step 2: change case of new keys to upper 
	$stateList = array_change_key_case($stateList, CASE_UPPER);  				  
	// Step 3: reverse the flip process to  
	// regain strings as value 
	$stateList = array_flip($stateList);
	}


    if (trim($SFA_PARTY_ID) == trim($data[0]) && trim($SFA_PARTY_ID) !="" && trim($data[0]) !="") {
        //if(in_array('',array($data[0],$data[5],$data[6],$data[7],$data[10],$data[11],$data[12],$data[13],$data[15],$data[16],$data[17],$data[18],$data[19]))){
        if(in_array('',array($data[0],$data[5],$data[6],$data[7],$data[10],$data[11],$data[12],$data[13],$data[16],$data[17],$data[18],$data[20]))){
            $msg = "Please fill the required fields";
            $valFlag = false;
        }
		
		//added 09-03-2023
		$data[19] = strtoupper($data[19]);
		
		
		if(strtoupper($leasedLineValue) != 'NO' && !empty($leasedLineValue) && $leasedLineValue != '' && strtoupper(trim($data[19])) == 'NEW-LINK'){
			$ll_list_array = array('BTNL1','TCL01','TTL01','Vfon1','BSNL1');
			$leasedLine = explode(',',$leasedLineValue);
			$allMatch = true;

			foreach ($leasedLine as $value) {
				if (!in_array($value, $ll_list_array)) {
					$allMatch = false;
					break;
				}
			}
			
			if ($allMatch) {
				// All values in $leasedLine are present in $ll_list_array
			} else {
				$msg = "Some values in Sify OFF Net - Terrestrial (Vendor Code) are not valid. Valid OFF Net are BTNL1,TCL01,TTL01,Vfon1,BSNL1";  
				$valFlag = false;
			}
		
		}
		
        if (($valFlag) && (strlen(trim($data[6])) > 240 || strlen(trim($data[6])) < 3))
        {
            $msg = "Address1 must be between 3 to 240 characters only";
            $valFlag = false;  
        } 
		
        if (($valFlag) && (strlen(trim($data[7])) > 240 || strlen(trim($data[7])) < 3))
        {
            $msg = "Address2 must be between 3 to 240 characters only";
            $valFlag = false;  
        }
		
		if(($valFlag) && (trim($data[8]) != '')){
			if (($valFlag) && (strlen(trim($data[8])) > 240 || strlen(trim($data[8])) < 3))
			{
				$msg = "Address3 must be between 3 to 240 characters only";
				$valFlag = false;  
			}
		} 
		if(strtolower($lastmileBB) == 'yes' && $data["16"] <= 24){
            $msg = "Please note that the minimum required bandwidth for broadband requests is 25 Mbps and higher";
            $valFlag = false;
        }
		if($data["16"] > 100 && strtoupper($wirelssValue) == 'YES'){
            $msg = "Please note that the bandwidth for Sify RF should be lesser than or equal to 100 Mbps";
            $valFlag = false;
        }
		
		//added by tamil t
		if($valFlag == true && $data[27] !=''){
			/*
			if (!preg_match("/^-?([1-8]?[1-9]|[1-9]0)\.{1}\d{1,6}$/", $data[27])) {
				$msg = "Invalid Latitude";
				$valFlag = false;
			}
			else if(!preg_match("/^-?([1]?[1-7][1-9]|[1]?[1-8][0]|[1-9]?[0-9])\.{1}\d{1,6}$/",
			$data[28])) {
				$msg = "Invalid Longitude";
				$valFlag = false;
			}
			*/
			$tmp = explode('.',$data[27]);
			if((int)$tmp[0] == 0 || (int)$tmp[0]< 6 || (int)$tmp[0] > 40){
				$msg = "Invalid Latitude value. Please enter the range of 6-40";
				$valFlag = false;
			}
			else{	
				
				if (strlen($tmp[1]) < 3 || strlen($tmp[1]) > 9) {
					$msg = "Enter the range of 3-9 digits after decimal point in Latitude";
					$valFlag = false;
				}
			}
		}
		if(trim($data[24]) != '' && (strtoupper(trim($changeAddress))== 'NO') &&(strtoupper(trim($changeLastmile)) == 'NO') && (strtoupper(trim($changeBandwidth)) == 'NO')){
            $msg = "Set values to 'Change Address' or 'Change Lastmile' or 'Change Bandwidth'";
            $valFlag = false; 

		}
		
		
		if($valFlag == true && $data[28] !=''){
			$tmp2 = explode('.',$data[28]);
			if((int)$tmp2[0] == 0 || (int)$tmp2[0]< 60 || (int)$tmp2[0] > 97){
				$msg = "Invalid Longitude value. Please enter the range of 60-97";
				$valFlag = false;
			}
			else{	
				if (strlen($tmp2[1]) < 3 || strlen($tmp2[1]) > 9) {
					$msg = "Enter the range of 3-9 digits after decimal point in Longitude";
					$valFlag = false;
				}
			}
		}
		if($valFlag == true && $data[15] != ''){
			
			if (strpos(trim($data[15]), '-') !== false) {

				$landLINE = explode('-',$data[15]);
			
				$areaNam = strtoupper($data[11]);
			
			
				
				if(strlen($landLINE[0])<3 || strlen($landLINE[0])>5){
					$msg = "3 to 5 digits only allowed before '-' in the Landline Number";
					$valFlag = false;
				}
			
				if(strlen($landLINE[1])<6 || strlen($landLINE[1])>8){
					$msg = "6 to 8 digits only allowed after '-' in the Landline Number";
					$valFlag = false;
				}
			} else {
				$msg = "Invalid Landline Number. '-' is missing";
				$valFlag = false;
			}	
		}
		
		if($valFlag == true && $data[25] != ''){
			if(!is_numeric(trim($data[25]))){
					$msg = "Numbers only allowed in Building Height Column";
					$valFlag = false;
			}
		}
		if($valFlag == true && trim($data[19]) !="NEW-LINK")
            {
			if(strtoupper(trim($changeLastmile)) == 'YES' && (strtoupper(trim($wirelssValue))== 'NO') &&(strtoupper(trim($fiberValue)) == 'NO') && (strtoupper(trim($leasedLineValue))=='NO') && (strtoupper(trim($lastmileBB))== 'NO') && (strtoupper(trim($lastmileBSO))== 'NO') ){
            $msg = "Atlease one Lastmile has to set 'YES'";
            $valFlag = false; 

			}
		if(in_array('',array($data[29],$data[30],$data[31]))){
                $msg = "Please fill Change Address,Change Last Mile and Change Bandwidth";
                $valFlag = false;
            }
            else if(strtoupper(trim($changeAddress)) != 'YES' && strtoupper(trim($changeAddress)) != 'NO'){
                $msg = "Invalid value in Change-Address. Only Yes or No value is allowed";
                $valFlag = false;
            }
            else if(strtoupper(trim($changeLastmile)) != 'YES' && strtoupper(trim($changeLastmile)) != 'NO'){
                $msg = "Invalid value in Change-LastMile. Only Yes or No value is allowed";
                $valFlag = false;
            }
            else if(strtoupper(trim($changeBandwidth)) != 'UPGRADE' && strtoupper(trim($changeBandwidth)) != 'DOWNGRADE' && strtoupper(trim($changeBandwidth)) != 'NO' ){
                $msg = "Invalid value in Change-Bandwidth. Only Upgrade or NO or Downgrade  value is allowed";
                $valFlag = false;
            }
			if(($valFlag) && (strtolower(trim($data[1])) == 'yes' || strtolower(trim($data[2])) == 'yes' || strtolower(trim($data[3])) != 'no' ||strtolower(trim($lastmileBSO)) == 'yes')){
            if(strtoupper($lastmileBB) == 'YES'){
             
				$msg ="If 'Broadband' is set to 'Yes', ensure that any other remaining 'Last Mile' options are set to 'No'.";
				$valFlag = false;
				}
			}
			if(strtoupper($leasedLineValue) != 'NO' && !empty($leasedLineValue) && strtoupper(trim($changeLastmile)) == 'YES'){
          
			$ll_list_array = array('BTNL1','TCL01','TTL01','Vfon1','BSNL1');
			$leasedLine = explode(',',$leasedLineValue);
			$allMatch = true;
			foreach ($leasedLine as $value) {
               
				if (!in_array($value, $ll_list_array)) {
					$allMatch = false;
                    break;
				}
			}
			if ($allMatch) {
				// All values in $leasedLine are present in $ll_list_array
			} else {
				$msg = "Some values in Sify OFF Net (Vendor Code) are not valid.Valid OFF Net are BTNL1,TCL01,TTL01,Vfon1,BSNL1";  
				$valFlag = false;
			}
			
			$popQuery  =   "select POP_NAME,POP_ID,POP_ADDRESS,POP_STATE,POP_CITY,PIN_CODE from city_pop_name where UPPER(FEAS_CITY) = UPPER('".$cityName."')  and upper(FEAS_STATE) = upper('".$stateName."')";
			$popName = DB::ExecuteQuery($popQuery);
			if( ($valFlag) && !empty($popName)){
				$msg = "POP Details are not available for this State and City";  
				$valFlag = false;
			}
		
		}
			$data[31] = '';
			$data[32] = '';
			$data[33] = '';
			$data[34] = '';
	}
if(trim($data[19]) =="NEW-LINK"){
	
	$result1 = Check_Special_Chara_Fun($data[6]);
	$data[6] = $result1['modifiedValue'];
	$result2 = Check_Special_Chara_Fun($data[7]);
    $data[7] = $result2['modifiedValue'];
	$result3 = Check_Special_Chara_Fun($data[8]);
    $data[8] = $result3['modifiedValue'];
	if (($valFlag) && !preg_match("/^[a-zA-Z0-9\s().,'-\/]*$/", trim($data[6]))) {  
				$msg = "Please remove Invalid Characters in Address1";  
				$valFlag = false;
		} else if (($valFlag) && !preg_match("/^[a-zA-Z0-9\s().,'-\/]*$/", trim($data[7]))) {  
				$msg = "Please remove Invalid Characters in Address2";   
				$valFlag = false;
		}  else if (($valFlag) && !preg_match("/^[a-zA-Z0-9\s().,'-\/]*$/", trim($data[8]))) {  
				$msg = "Please remove Invalid Characters in Address3";   
				$valFlag = false;   
		}  

		if (($valFlag) && strtoupper(trim($data[6])) == "INDIA") {   
				$msg = "Please provide more details of Address1"; 
				$valFlag = false;
		} else if (($valFlag) && strtoupper(trim($data[7])) == "INDIA") {   
				$msg = "Please provide more details of Address2";   
				$valFlag = false;
		}  else if (($valFlag) && strtoupper(trim($data[8])) == "INDIA") {  
				$msg = "Please provide more details of Address3";    
				$valFlag = false; 
		}  
		if(($valFlag) && (strtolower(trim($data[1])) == 'yes' || strtolower(trim($data[2])) == 'yes' || strtolower(trim($data[3])) != 'no' ||strtolower(trim($lastmileBSO)) == 'yes')){
            if(strtoupper($lastmileBB) == 'YES'){
             
				$msg ="If 'Broadband' is set to 'Yes', ensure that any other remaining 'Last Mile' options are set to 'No'.";
				$valFlag = false;
				}
			}
		if (trim($data[6]) == trim($data[7])) {   
				$msg = "Address1 and Address2 must not be same";  
				$valFlag = false;
		} else if (trim($data[6]) == trim($data[8])) {   
				$msg = "Address1 and Address3 Name must not be same";     
				$valFlag = false;
		}  else if (trim($data[7]) == trim($data[8])) {   
				$msg = "Address2 and Address3 Name must not be same";      
				$valFlag = false; 
		} 
}
		  if (($valFlag) && strtolower($data[2]) == 'yes'){
			if ( !in_array(strtoupper($city), $fcities) ) {
                    $msg = "Fiber is not feasible for this city.";
                    $valFlag = false;  
                }
		}
        if ($valFlag) {
            $state  =   trim($data[10]);
            $city = trim($data[11]);
			$data[17] = 'Mbps';
			
		 if  ( !in_array(strtoupper($state), $stateList) ) {
                    $msg = "Invalid State.";
                    $valFlag = false;  
                }elseif( !in_array(strtoupper($city), $cityState) ){
                    $msg = "City not found under the given State.";
                    $valFlag = false;
                }else {
                    $pin = $data[12];
                    $pincode = str_replace(' ', '', $pin);
                    $statePincode   =   new TAPCITY_PINCODE_MASTER();
                    $pincodeList    =   $statePincode->listPincode($state,$pincode);
                    $getstateCount  =   $statePincode->getStateCnt($state);
                    $stateMaster    =   $getstateCount[0]["TM_S"];
                    $pinStateMaster =   $getstateCount[0]["TPM_S"];
                    
                    if($stateMaster != "" && $pinStateMaster != ""){
            
                        $pinFlag = $pincodeList[0]["PIN_FLAG"];   
                        if($pinFlag == "YES"){
                            $data[12] = trim($pincodeList[0]["PINCODE"]);
                            //$pinval = (($data[12] != '') ? true : false);
							$pinval = (($data[12] != '' && preg_match("/^d+$/", $data[12])) ? true : false);
                            if ($pinval) {
                                if (trim($data[3]) != "") {
                                    $connReqObj = new FUS_CONN_REQ_CUST(); 
                                    $popID = $connReqObj->getNearestPopId($data[12]);
                                    if (trim($popID[0]['POP_ID']) != '') {
                                        $popName = $connReqObj->LoadByPopName(trim($popID[0]['POP_ID']));
                                        $cityName = $connReqObj->LoadByStateReg($popName[0]['CITY_ID']);
                                $data[29] = str_replace(",", " ", trim($popName[0]['ADDRESS1']));
                                $data[30] = str_replace(",", " ", trim($popName[0]['ADDRESS2']));
                                $data[31] = str_replace(",", " ", trim($popName[0]['ADDRESS3']));
                                $data[32] = $popName[0]['PINCODE'];
                                $data[33] = $cityName[0]['CITY_NAME'];
                                $data[34] = $popName[0]['NODE_ID'];
                                    } else {
                                $data[29] = $data[30] = $data[31] = $data[32] = $data[33] = $data[34] = "";
                                    }
                                }
                            } 
                        }else {
                            $msg = "Invalid Pincode";
                            $valFlag = false;
                        }  

                    }elseif($stateMaster !="" && $pinStateMaster == ""){
                            $data[12] = trim($pincodeList[0]["PINCODE"]);
                            $pinval = (($data[12] != '') ? true : false);
                            if ($pinval) {
                                if (trim($data[3]) != "") {
                                    $connReqObj = new FUS_CONN_REQ_CUST(); 
                                    $popID = $connReqObj->getNearestPopId($data[12]);
                                    if (trim($popID[0]['POP_ID']) != '') {
                                        $popName = $connReqObj->LoadByPopName(trim($popID[0]['POP_ID']));
                                        $cityName = $connReqObj->LoadByStateReg($popName[0]['CITY_ID']);
                                        $data[29] = str_replace(",", " ", trim($popName[0]['ADDRESS1']));
                                        $data[30] = str_replace(",", " ", trim($popName[0]['ADDRESS2']));
                                        $data[31] = str_replace(",", " ", trim($popName[0]['ADDRESS3']));
                                        $data[32] = $popName[0]['PINCODE'];
                                        $data[33] = $cityName[0]['CITY_NAME'];
                                        $data[34] = $popName[0]['NODE_ID'];
                                    } else {
                                        $data[29] = $data[30] = $data[31] = $data[32] = $data[33] = $data[34] = "";
                                    }
                                }
                            }   
                    }
            }
        }
        if($valFlag)
        {
            if(trim($data[19]) !="NEW-LINK")
            {
				if(trim($data[24]) =="")
                {
                    $msg = "Link id is required";
                    $valFlag = false;
                }else
                {  
				$Linkdata = DB::ExecuteQuery("select distinct LINK_ID,
                CUSTOMER_NUMBER customer_name,
                HEADER_SHIP_TO_ADDRESS1 ADDRESS1,
                HEADER_SHIP_TO_ADDRESS2 Address2,
                HEADER_SHIP_TO_ADDRESS4 || ', ' || HEADER_SHIP_TO_ADDRESS5 address3,
                BANDWIDTH,
                UOM,
                LAST_MILE,
                city,
                state,
                postal_code
				from apps.XXSIFY_ORDER_WIP_DETLS_VIEW_MV@fusion2sfa OM_BOOKED
				where  link_id = '".$data["24"]."' and UOM is not null and  LAST_MILE is not null
				and BANDWIDTH is not null and OPG_CONTEXT in 
				('VAS','Secure Site Connect',
				'Site Connect IPVPN',
				'Other ISP',
				'SMB Unlimited Internet',
				'Other ISP MPLS',
				'Other ISP Site Connect L2',
				'Global Cloud Connect New',
				'CISecurity_New',
				'Express Connect Internet',
				'Site Connect MAN',
				'Site Connect MPLS Layer 2',
				'SDWAN',
				'International MPLS L3',
				'Express Connect VOIP-Inbound',
				'Site Connect MPLS Layer 3',
				'Global Site Connect MPLS L2',
				'Cloud Internet'
				)");
				
	
		
		 if(empty($Linkdata))
        {
			 $Linkdata = DB::ExecuteQuery("select LINK_ID,
       upper(LAST_MILE_TYPE) LAST_MILE,
       customer_name,
       /*CASE 
           WHEN TRIM(SHIP_ADDRESS1) IN ('0', ',', '.') THEN 
               TRIM(SUBSTR(SHIP_ADDRESS2, 1, INSTR(SHIP_ADDRESS2, ',') - 1))
           ELSE 
               TRIM(SHIP_ADDRESS1)
       END AS ADDRESS1,
       
       CASE 
           WHEN TRIM(SHIP_ADDRESS1) IN ('0', ',', '.') THEN 
               TRIM(SUBSTR(SHIP_ADDRESS2, INSTR(SHIP_ADDRESS2, ',') + 1))
           ELSE 
               TRIM(SHIP_ADDRESS2)
       END AS ADDRESS2,
           SHIP_ADDRESS3    as address3,*/ /*prabu Modified on 12_09_24*/
       CASE
         WHEN SHIP_ADDRESS1 IS NULL OR
              SHIP_ADDRESS1 IN ('', '.', ',', 'NA', '#NA') OR
              REGEXP_LIKE(SHIP_ADDRESS1, '^[^a-zA-Z0-9]+$') THEN
          COALESCE(SHIP_ADDRESS2, '')
         ELSE
          SHIP_ADDRESS1
       END AS ADDRESS1,
       CASE
         WHEN SHIP_ADDRESS1 IS NULL OR
              SHIP_ADDRESS1 IN ('', '.', ',', 'NA', '#NA') OR
              REGEXP_LIKE(SHIP_ADDRESS1, '^[^a-zA-Z0-9]+$') THEN
          COALESCE(SHIP_ADDRESS3, '')
         ELSE
          SHIP_ADDRESS2
       END AS address2,
       CASE
         WHEN SHIP_ADDRESS1 IS NULL OR
              SHIP_ADDRESS1 IN ('', '.', ',', 'NA', '#NA') OR
              REGEXP_LIKE(SHIP_ADDRESS1, '^[^a-zA-Z0-9]+$') THEN
          NULL
         ELSE
          SHIP_ADDRESS3
       END AS address3,
       SHIP_CITY as city,
       case
         when SHIP_STATE is null then
          SHIP_CITY
         else
          SHIP_STATE
       end as state,
       SHIP_POSTAL_CODE postal_code,
       BANDWIDTH,
       UOM
  from apps.SIFY_CONSOL_LINK_INV_V@fusion2sfa
 where LAST_MILE_TYPE is not null
   and link_id = '".$data["24"]."'
      /*AND customer_name='".$customer_name."'*/
   and UOM is not null
   and BANDWIDTH is not null
   and ORDERED_CODE not in ('LASTMILE-RC', 'TOWER-RC')
   and OPG_CONTEXT in ('VAS',
                       'Secure Site Connect',
                       'Site Connect IPVPN',
                       'Other ISP',
                       'SMB Unlimited Internet',
                       'Other ISP MPLS',
                       'Other ISP Site Connect L2',
                       'Global Cloud Connect New',
                       'CISecurity_New',
                       'Express Connect Internet',
                       'Site Connect MAN',
                       'Site Connect MPLS Layer 2',
                       'SDWAN',
                       'International MPLS L3',
                       'Express Connect VOIP-Inbound',
                       'Site Connect MPLS Layer 3',
                       'Global Site Connect MPLS L2',
                       'Cloud Internet',
                       'Career Services',
                       'Secure Remote Connect',
                       'Ethernet Private Line',
                       'Career Services New')");
			
			   
			   
			   if(isset($Linkdata[0]) && !empty($Linkdata[0]) && $Linkdata[0]['CUSTOMER_NAME'] != trim(strtoupper($comp_name)))
				{
					$Linkdata = array();  
				} 
			   
			}
			$result = isset($Linkdata[0])?$Linkdata[0]:array();  
                    if(empty($result))
                    {
                        $msg = "Invalid Link id";
                        $valFlag = false;
                    }else
                    {
                        if(in_array(strtoupper(trim($data[19])),array("SHIFT", "SHIFT-LASTMILE", "SHIFT-UPGRADE", "SHIFT-DOWNGRADE","SHIFT-UPGRADE-LASTMILE", "SHIFT-DOWNGRADE-LASTMILE", "UPGRADE", "DOWNGRADE")))
                        {
                            $linkIdEntered = $data["24"];
                            if (strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRED LINE (ETHERNET)'||
                            strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRELINE (ETHERNET) TELCO'||
                            strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRED LINE (ETHERNET)(TELCO)'||
                            strtoupper($result ["LAST_MILE"]) == 'LEASED LINE'){
                            
                                $circuit_ids = DB::ExecuteQuery("select fci_linkid,a.fcil_pro_name,a.fcil_cir_id from fus_conn_impl b, fus_conn_impl_leasedline a where a.fci_id = b.fci_id and a.fcil_active_status = 'Y' and fci_active_status = 'Y'and fci_linkid = '".$linkIdEntered."' ");
                                   
                                $circuit_id = $circuit_ids[0]['FCIL_CIR_ID'];
                                $circuit_id_name= $circuit_ids[0]['FCIL_PRO_NAME'];
                                
                            }
                            else{
                                $circuit_id = '';
                                $circuit_id_name= '';
                            }
							if(strtoupper(trim($changeAddress)) == 'NO' && strtoupper(trim($changeLastmile)) == 'NO'   && strtoupper(trim($changeBandwidth)) == 'DOWNGRADE'){
                                if (strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRED LINE (ETHERNET)'||
                                strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRELINE (ETHERNET) TELCO'||
                                strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRED LINE (ETHERNET)(TELCO)'||
                                strtoupper($result ["LAST_MILE"]) == 'LEASED LINE'){
                                        //Allow Pure Downgrade only for Leased Line Last mile
                                }
                                else{
                                    
                                $msg = "Downgrade - No feasibility is requried for only Downgrade Activity.  Unless there is a Shift of Address or Shift of Last Mile";
                                $valFlag = false;
                                }
                            }
                            $bw = $result["BANDWIDTH"];
                            $convert_bw = '';
                            if(strtoupper($result["UOM"]) == 'KBPS'){
                                $convert_bw = $bw / 1000;
                            }
                            if(strtoupper($result["UOM"]) == 'GBPS'){
                                $convert_bw = $bw * 1000; 
                            }
                            if(strtoupper(trim($changeBandwidth)) == 'UPGRADE' && $convert_bw >= $data[16]) 
                            {
                                $msg = "Bandwidth should be greater than existing bandwidth.";
                                $valFlag = false;
                          
                            }
							else if(strtoupper(trim($changeBandwidth)) == 'DOWNGRADE'  && convertToBytes($result["BANDWIDTH"]) <= convertToBytes($data[17])) 

                            {
                                $msg = "Bandwidth should be less than existing bandwidth.";
                                $valFlag = false;
                            }
							
							else {
                                if(strtoupper(trim($changeAddress)) == 'NO') 
                                {
                                    $data["6"] = $result["ADDRESS1"];
                                    $data["7"] = $result["ADDRESS2"];
                                    $data["8"] = $result["ADDRESS3"];
                                    $data["10"] = $result["STATE"];
                                    if($result["CITY"] !="")
                                    {
                                         $data["11"] = $result["CITY"];
                                    }
                                    if($result["POSTAL_CODE"] !="")
                                    {
                                         $data["12"] = $result["POSTAL_CODE"];
                                    }
                                }
                            }
								if(strtoupper(trim($changeBandwidth)) == 'NO'){

                                    $data["16"] = $result["BANDWIDTH"];
                                    
                                }
								if(strtoupper(trim($changeAddress)) == 'NO' && strtoupper(trim($changeLastmile)) == 'NO'   && strtoupper(trim($changeBandwidth)) == 'DOWNGRADE' ){
        
                                    if (strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRED LINE (ETHERNET)'||
                                    strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRELINE (ETHERNET) TELCO'||
                                    strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRED LINE (ETHERNET)(TELCO)'||
                                    strtoupper($result ["LAST_MILE"]) == 'LEASED LINE'){
                                        $data[20] = 'DOWNGRADE';
                                        $selectedActivity = 'Downgrade   - CPQ Activity(Downgrade)';
                                    }
                                    }
									if(strtoupper(trim($changeLastmile)) == 'NO'){

                                    if(strtoupper($result ["LAST_MILE"])== 'FIBER'|| strtoupper($result ["LAST_MILE"])== 'ETHERNET'|| strtoupper($result ["LAST_MILE"])== 'ETHERNET DROP'|| strtoupper($result ["LAST_MILE"])== 'SIFY FIBER'|| strtoupper($result ["LAST_MILE"])== 'ETHERNET DROP SIFY POP'|| strtoupper($result ["LAST_MILE"])== 'SIFYFIBER'|| strtoupper($result ["LAST_MILE"])== 'METRO ETHERNET'  || strtoupper($result ["LAST_MILE"])== 'ETHERNET DROP - SIFY POP'){ 
                                      
                                        $data["2"] = 'yes';
                                        $data["1"] = 'No';
                                        $data["3"] = 'No';
										$lastmileBB = 'No';
										$lastmileBSO = 'No';
                                        
                                    }
                                    else if(strtoupper($result ["LAST_MILE"])== 'WIRELESS'|| strtoupper($result ["LAST_MILE"])== 'SIFY RF'|| strtoupper($result ["LAST_MILE"])== 'BSO RF'|| strtoupper($result ["LAST_MILE"])== 'BSO WIRELESS'|| strtoupper($result ["LAST_MILE"])== 'ETHERNET DROP SIFY BSTN' || 
                                     strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRED NON-TELCO'|| 
                                     strtoupper($result ["LAST_MILE"]) == 'ETHERNET DROP - SIFY BSTN'){
                                       
                                        $data["1"] = 'yes';
                                        $data["2"] = 'No';
                                        $data["3"] = 'No';
										$lastmileBB = 'No';
										$lastmileBSO = 'No';
                                        
                                    }
									else if(strtoupper($result["LAST_MILE"])== 'BSO WIRELINE' || strtoupper($result["LAST_MILE"])== 'BSO WIRELESS'){
                                       
                                        $data["1"] = 'No';
                                        $data["2"] = 'No';
                                        $data["3"] = 'No';
										$lastmileBB = 'No';
										$lastmileBSO = 'yes';
                                        
                                    }
									else if(strtoupper($result["LAST_MILE"])== 'BROADBAND'){
                                       
                                        $data["1"] = 'No';
                                        $data["2"] = 'No';
                                        $data["3"] = 'No';
										$lastmileBB = 'yes';
										$lastmileBSO = 'No';
                                        
                                    }
                                    else if (strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRED LINE (ETHERNET)'||
                                    strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRELINE (ETHERNET) TELCO'||
                                    strtoupper($result ["LAST_MILE"]) == 'OFFNET WIRED LINE (ETHERNET)(TELCO)'||
                                    strtoupper($result ["LAST_MILE"]) == 'LEASED LINE'){
                                        
                                    $circuit_id = DB::ExecuteQuery("select fci_linkid,a.fcil_pro_name,a.fcil_cir_id from fus_conn_impl b, fus_conn_impl_leasedline a where a.fci_id = b.fci_id and a.fcil_active_status = 'Y' and fci_active_status = 'Y'and fci_linkid = '2018000386' ");
                                    $partyName =$circuit_id[0]['FCIL_PRO_NAME'];
                                    $Response["circuit_id"] = $circuit_id[0]['FCIL_CIR_ID'];
                                    $Response["circuit_id_name"] = $circuit_id[0]['FCIL_PRO_NAME'];

                                    $data["3"] = $partyName;
                                    $data["1"] = 'No';
                                    $data["2"] = 'No';
									$lastmileBB = 'No';
									$lastmileBSO = 'No';
                                    }
                                    
                                }
								
                        }else
                        {
                            
                        }
                    }
                    //print_r($Linkdata);
                }
            }
			else
            {
                if(trim($data[24]) !="" || trim($data[24]) != null)
                {
                    $msg = "Link id is not required";
                    $valFlag = false;
                } 
            }
        }
    } else {
        $msg = "Invalid Customer.";
        $valFlag = false;
    }
    if (!$valFlag) {
		
	 $pdata[0] = $data[0];
     $pdata[1] = $comp_name;
     $pdata[2] = $data[1].' / '.$data[2].' / '.$data[3];
     $pdata[3] = $lastmileBB .' / '. $lastmileBSO;
     $pdata[4] = $data[5];
     $pdata[5] = $data[6].', '.$data[7].', '.$data[8];
     $pdata[6] = $data[11];
     $pdata[7] = $data[12];
     $pdata[8] = $data[13];
	 $pdata[9] = $selectedActivity;
     $pdata[10] = $data[16]."- MBPS"; 
     
    $pdata["activity"] = "initiated";
    $pdata["status"] = "...";
    $pdata["is_error"] = "0";
    $pdata["FEAS_ID"] = "";
    echo '<script language="javascript">
        if (typeof parent.Iprocess !== "undefined") { 
           parent.UpdateData(' . json_encode($pdata) . ',' . $i . ');                
        }  
    </script>';
		
        $pdata["status"] = $msg;
        $pdata["activity"] = "Validation error";
        $pdata["FEAS_ID"] = "";
        $pdata["is_error"] = "1";
    } else {
        $pdata["status"] = "Validation Success";
        $pdata["activity"] = "Create Feasibility";
    }
    echo '<script language="javascript">
    if (typeof parent.Iprocess !== "undefined") { 
        parent.UPStatus("' . $pdata["activity"] . '","' . $pdata["status"] . '","' . $pdata["FEAS_ID"] . '","' . $pdata["is_error"] . '","' . $i . '");                
    }  
</script>';
    echo str_repeat(' ', 1024 * 64);
    echo " n";
    ob_flush();
    flush();
    if ($valFlag) {
        ################################################
        #FIND STATE & REGION NAME
       // $PARTY_NUMBER = $_REQUEST["PARTY_NUMBER"]; 
        $PARTY_NUMBER = $SFA_PARTY_ID;
        //$connCity = new FUS_CITY_STATE_REGION();
        //$res_city = $connCity->SelectRows("", "FUS_CITY='" . strtoupper(trim($data[10])) . "'");
        $connCustObj = new FUS_CONN_REQ_CUST();
        $arrCustRes = $connCustObj->SelectRows("FCRC_ID,FCRC_CUST_ID", "FCRC_CUST_ID='" . $PARTY_NUMBER . "'AND FCRC_CUST_CREATED_BY ='" . strtolower($usersession->UserLogin) . "'");
        if ($arrCustRes[0]['FCRC_ID'] > 0) {
            $connCustObj = new FUS_CONN_REQ_CUST($arrCustRes[0]['FCRC_ID']);
        }
        $custName = isset($_REQUEST["cust_name"])?$_REQUEST["cust_name"]:"";
        $nameAddress = $connLocObj->getPartyName($PARTY_NUMBER);
        $connCustObj->FCRC_CUST_NAME = oracleRemoveSlashes((isset($nameAddress[0]['PARTY_NAME']) && $nameAddress[0]['PARTY_NAME'] !='')?$nameAddress[0]['PARTY_NAME']:$custName);
        $connCustObj->FCRC_CUST_ADDR = oracleRemoveSlashes((isset($nameAddress[0]['CUST_ADDRESS']) && $nameAddress[0]['CUST_ADDRESS'] !='')?$nameAddress[0]['CUST_ADDRESS']:($data["6"].', '.$data['7'].', '.$data['8']));  
        $connCustObj->FCRC_CUST_ID = $PARTY_NUMBER;
        $connCustObj->FCRC_CUST_CREATED_BY = strtolower($usersession->UserLogin);
        $connCustObj->FCRC_REQ_NAME = strtolower($usersession->UserLogin);
        $connCustObj->FCRC_REQ_REGION = $usersession->UserRegion;
        $connCustObj->FCRC_CUST_CREATE_ON = $connCustObj->sysDate();
        $connCustObj->FCRC_CUST_UPDATE_ON = $connCustObj->sysDate();
        $connCustObj->FCRC_CUST_TYPE ='SFA';
        if ($arrCustRes[0]['FCRC_ID'] == '') {            
            $custID = $connCustObj->Insert();
            $pdata["status"] ="Site Location Created";
        } else {
            $res = $connCustObj->Update();
            $custID = $arrCustRes[0]['FCRC_ID'];
            $pdata["status"] ="Site Location Updated";
        }
        $pdata["status"] ="Site Location Created";
        echo '<script language="javascript">
            if (typeof parent.Iprocess !== "undefined") { 
                parent.UPStatus("' . $pdata["activity"] . '","' . $pdata["status"] . '","' . $pdata["FEAS_ID"] . '","' . $pdata["is_error"] . '","' . $i . '");                
            }  
        </script>';
        echo str_repeat(' ', 1024 * 64);
        echo " n";
        ob_flush();
        flush();
		 
        #####################################################################
        # INSERT LOCATION
        //$spokenDate = trim($data[22]);
        $connFeasObj = new FUS_CONN_FEASIBILITY();
		 if(strtolower(trim($data[1])) == 'yes'){
			$connFeasObj->FCF_LOCALLOOP_TYPE = 'Wireless';
			$connFeasObj->FCF_STATUS_WIRELESS = 37;
			
		}
		if(strtolower(trim($data[2])) == 'yes'){
			$connFeasObj->FCF_SIFYONNET_FIBER = 'Fiber';
			$connFeasObj->FCF_STATUS_FIBER = 37;
		}
		
		if(strtolower($lastmileBB) == 'yes'){
         

			$connFeasObj->FCF_STATUS_BROADBAND = 37;
			$connFeasObj->FCF_SIFYONNET_BROADBAND = 'Broadband';
		}
		if(strtolower($lastmileBSO) == 'yes'){
          $connFeasObj->FCF_BSO = 'BSO_Wireless';
		}
		
		$leasedLineValue = trim($data[3]);
		if(strtoupper($leasedLineValue) != 'NO' && !empty($leasedLineValue) && $leasedLineValue != ''){
		$ll_selected = $data[3];
		// $ll_selected_list = implode(',',$ll_selected);
		$connFeasObj->FCF_SIFYOFFNET_LL = oracleRemoveSlashes($ll_selected);
		$connFeasObj->FCF_STATUS_LL = 37;
		$connCityObj = new CITY_POP_NAME();
		$stateName = strtoupper(trim($data[11]));
		$cityName = strtoupper(trim($data[12]));
		$POPquery  =   "select POP_NAME,POP_ID,POP_ADDRESS,POP_STATE,POP_CITY,PIN_CODE from city_pop_name where UPPER(FEAS_CITY) = UPPER('".$cityName."')  and upper(FEAS_STATE) = upper('".$stateName."')";
		$popName = DB::ExecuteQuery($POPquery);
        $connFeasObj->FCF_SIFYEND_STATE =  $popName[0]['POP_STATE'];
        $connFeasObj->FCF_SIFYEND_CITY =  $popName[0]['POP_CITY'];
        $connFeasObj->FCF_SIFYEND_PIN =  $popName[0]['PIN_CODE'];
        $connFeasObj->FCF_SIFYEND_ADDRESSA =  $popName[0]['POP_ADDRESS'];
        $connFeasObj->FCF_SIFYEND_POP_ID =  $popName[0]['POP_ID'];
        $connFeasObj->FCF_POP_NAME =  $popName[0]['POP_NAME'];
    }

        //$connFeasObj->FCF_SIFYOFFNET_WL = oracleRemoveSlashes(trim($data[4]));
        $connFeasObj->FCF_ORDER_STATUS = oracleRemoveSlashes(trim($data[4]));
        $connFeasObj->FCF_CONT_NAME = oracleRemoveSlashes($data[5]); 
//added by tamil t
		//$connFeasObj->FCF_BRANCH_CODE = $data[6];
        $connFeasObj->FCF_ADDRESS1 = oracleRemoveSlashes($data[6]);
        $connFeasObj->FCF_ADDRESS2 = oracleRemoveSlashes($data[7]);
        $connFeasObj->FCF_ADDRESS3 = oracleRemoveSlashes($data[8]); 
       // $connFeasObj->FCF_AREA_NAME = oracleRemoveSlashes($data[10]); 
        $connFeasObj->FCF_EMAIL = oracleRemoveSlashes($data[9]);
        $connFeasObj->FCF_STATE = strtoupper(trim($data[10]));
        $connFeasObj->FCF_CITY = strtoupper(trim($data[11]));
        $connFeasObj->FCF_PIN = oracleRemoveSlashes($data[12]);
        $connFeasObj->FCF_PHONE1 = oracleRemoveSlashes($data[13]);
        $connFeasObj->FCF_PHONE2 = oracleRemoveSlashes($data[14]);
        $connFeasObj->FCF_LANDLINE_NO = oracleRemoveSlashes($data[15]);
        $connFeasObj->FCF_PORT_BW = oracleRemoveSlashes($data[16]);
        $connFeasObj->FCF_PORT_BW_TYPE = 'Mbps';
        $connFeasObj->FCF_INTERFACE_OUTPUT = oracleRemoveSlashes($data[18]);
        $connFeasObj->FCF_PROVISION_TYPE = oracleRemoveSlashes($data[19]);

        $connFeasObj->FCF_FEASIBLITY_STUDY = oracleRemoveSlashes($data[20]);
        $connFeasObj->FCF_SPOKEN_NAME = oracleRemoveSlashes($data[21]);
        $connFeasObj->FCF_SPOKEN_CONTNO = oracleRemoveSlashes($data[22]);
        //$connFeasObj->FCF_SPOKEN_DATE = $spokenDate;

        // $connFeasObj->FCF_SIFYEND_ADDRESSA = oracleRemoveSlashes($data[29]);
        // $connFeasObj->FCF_SIFYEND_ADDRESSB = oracleRemoveSlashes($data[30]);
        // $connFeasObj->FCF_SIFYEND_ADDRESSC = oracleRemoveSlashes($data[31]);
        // $connFeasObj->FCF_SIFYEND_PIN = oracleRemoveSlashes($data[32]);
        // $connFeasObj->FCF_SIFYEND_CITY = oracleRemoveSlashes($data[33]);
        // $connFeasObj->FCF_POP_NAME = oracleRemoveSlashes($data[34]);
        $connFeasObj->FCF_LINK_ID = oracleRemoveSlashes($data[24]);        
		$connFeasObj->FCF_BUILD_HEIGHT = oracleRemoveSlashes($data[25]);
		$connFeasObj->FCF_BUILD_TERRACE = oracleRemoveSlashes($data[26]);
		$connFeasObj->FCF_LATITUDE = oracleRemoveSlashes($data[27]);
		$connFeasObj->FCF_LONGITUDE = oracleRemoveSlashes($data[28]);
		$connFeasObj->FCF_ADDRESS_CHANGE = $changeAddress;
		$connFeasObj->FCF_LASTMILE_CHANGE = $changeLastmile;
		$connFeasObj->FCF_BW_CHANGE = $changeBandwidth;
		
        $connFeasObj->FCF_UPDATED_ON = $connFeasObj->sysDate();
        $connFeasObj->FCF_UPDATED_BY = $usersession->UserLogin;
        $connFeasObj->FCF_CUST_TYPE = 'SFA';
        $connFeasObj->FCF_OPPO_ID = $_REQUEST["oppo_id"];
		$connFeasObj->FCF_OPPO_NO = $_REQUEST["oppo_no"];
        $connFeasObj->FCF_OPPO_NAME = oracleRemoveSlashes("'","",str_replace($_REQUEST["oppo_name"]));
       // $connFeasObj->FCF_SHIP_TO_FLAG = 'Y';
        //$connFeasObj->FCF_BILL_TO_FLAG = 'Y'; 
        //$connFeasObj->FCF_COUNTRY = 'India';
        //$connFeasObj->FCF_ERP_UPDATE_ON = null;
        //$connFeasObj->FCF_SUB_SBU = 0;
        //$connFeasObj->FCF_BATCH_ID = $batch_id;
        $connFeasObj->FCF_PARTY_NUMBER = oracleRemoveSlashes($PARTY_NUMBER);
		$connFeasObj->FCF_STATUS = 'Y';
        $connFeasObj->FCF_FLOW_STATUS = '37';
        //NEW FIELD ADDED 26 APRIL 2010 END
        $connFeasObj->FCF_GROUP_NAME = ($wirelessGrp[0]['FUS_WIRELESS_GROUP'] != '' ? $wirelessGrp[0]['FUS_WIRELESS_GROUP'] : 2);
        $connFeasObj->FCF_LL_GROUP_NAME = ($wirelessGrp[0]['FUS_WIRELESS_GROUP'] != '' ? $wirelessGrp[0]['FUS_WIRELESS_GROUP'] : 1);
        ######################################################################################
        ##ABOVE ALL COMMON FIELDS FOR ALL LAST MILE TYPE
        ######################################################################################
        $connFeasObj->FCF_LOCALLOOP_BW = oracleRemoveSlashes($data[16]);
        $connFeasObj->FCF_LOCALLOOP_BW_TYPE = 'Mbps';
        $connFeasObj->FCF_CREATED_BY = $usersession->UserLogin;
        $connFeasObj->FCF_CREATED_ON = $connFeasObj->sysDate();
        $connFeasObj->FCRC_ID = $custID;
		$connFeasObj->FCF_TELCO_CIRCUIT = $circuit_id;
        $connFeasObj->FCF_TELCO_NAME = $circuit_id_name;
		$connFeasObj->FCF_IS_BULKUP = 'Y';  
		
        $resFeas = $connFeasObj->Insert();
        #####################################################################
        $address = $connFeasObj->FCF_ADDRESS1 . ", " . $connFeasObj->FCF_ADDRESS2 . ", " . $connFeasObj->FCF_ADDRESS3;


                                 $sales_remarks = 'Bulk Upload';
		$pincode = oracleRemoveSlashes($data[12]);
                                  $varRes =$resFeas;		
		$token='2a29688b-88ca-4fa6-8dae-4b2c4ca09cc3';
		$headers = array('Content-Type: application/json','token:'.$token);
		$data_arr=array("url"=>"https://sify.service-now.com/api/x_sitl_telco_sify/fusionservice/feasibility",
   "method"=>"POST","body" => array("linkId"=>$varRes,"shortDesc"=>$sales_remarks,"address"=>$address,"pincode"=>$pincode,"notes"=>"feasibility"));
		$jsonData=json_encode($data_arr);  
		 
		$method="POSTMETHOD";
       // $weburl="http://100.65.181.54/_performance/fusionServiceNowAPICalling";

$weburl = "http://223.31.219.22/_performance/fusionServiceNowAPICalling";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $weburl); 
		 
		if($method!="GETMETHOD")
		{
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
		}
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION  ,1); 
		curl_setopt($ch, CURLOPT_HEADER,0);  // DO NOT RETURN HTTP HEADERS 
		curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);

		curl_setopt($ch, CURLOPT_TIMEOUT, 0);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		
		$result = curl_exec($ch);

  $pdata[0] = $data[0];
    $pdata[1] = $comp_name;
    $pdata[2] = $data[1].' / '.$data[2].' / '.$data[3];
    $pdata[3] = $lastmileBB .' / '. $lastmileBSO;
     $pdata[4] = $data[5];
     $pdata[5] = $data[6].', '.$data[7].', '.$data[8];
     $pdata[6] = $data[11];
     $pdata[7] = $data[12];
     $pdata[8] = $data[13];
	 $pdata[9] = $selectedActivity;
     $pdata[10] = $data[16]."- MBPS"; 
    // $valFlag = true;
    $pdata["activity"] = "initiated";
    $pdata["status"] = "...";
    $pdata["is_error"] = "0";
    $pdata["FEAS_ID"] = "";
    $msg = 'Success';
    echo '<script language="javascript">
        if (typeof parent.Iprocess !== "undefined") { 
            parent.UpdateData(' . json_encode($pdata) . ',' . $i . ');                
        }  
    </script>';

		curl_close($ch);
		
		$values = json_decode($result);
				
		$SNL_TICKET_NUMBER = $values->result->number;
		$SNL_TYPE = "Feasibility";
		$SNL_FUSION_ID = $resFeas;
		$SNL_created_by = $usersession->UserLogin;
		$SNL_created_on = date('d-m-Y H:i:s');
		
		$query = "insert into service_now_logs values(service_now_logs_seq.nextval,'$SNL_TICKET_NUMBER','$SNL_TYPE','$SNL_FUSION_ID','$SNL_created_by',to_timestamp('$SNL_created_on', 'DD.MM.YYYY HH24:MI:SSFF3' ))";
		DB::ExecuteQuery($query);

if(strtolower($lastmileBB) == 'yes' || strtolower($lastmileBSO)  =='yes'){

            $feas_state =  strtoupper(trim($data[10]));
           

            if(strtolower($lastmileBB) == 'yes'){
				$getCity = DB :: ExecuteQuery("select VENDOR_ID from FUS_BB_VEND_STATE c where UPPER(STATE) =  '".$feas_state."'");
                $lastMile = 'Broadband';
				foreach($getCity as $val){
                $vendor_id = $val['VENDOR_ID'];
                $insQuery = "insert into FUS_VEND_FEAS_MAP(FVFM_ID,
                FVFM_FEAS_ID,
                FVFM_VEND_ID,
                FVFM_CREATED_ON,
                FVFM_CREATED_BY,
                FVFM_STATUS,
                LASTMILE_TYPE) values(FUS_VEND_FEAS_MAP_seq.nextval,'".$resFeas."','".$vendor_id."',sysdate,'".strtolower($usersession->UserLogin)."','Y','".$lastMile."')";
            
                DB::ExecuteNonQuery($insQuery);
            }
            }
            else if(strtolower($lastmileBSO)  =='yes'){
				$getCity = DB :: ExecuteQuery("select VENDORID from FUS_BSO_VEND_CITYS c where UPPER(STATE) =  '".$feas_state."'");
                $lastMile = 'BSO_Wireless';
				foreach($getCity as $val){
                $vendor_id = $val['VENDORID'];
                $insQuery = "insert into FUS_VEND_FEAS_MAP(FVFM_ID,
                FVFM_FEAS_ID,
                FVFM_VEND_ID,
                FVFM_CREATED_ON,
                FVFM_CREATED_BY,
                FVFM_STATUS,
                LASTMILE_TYPE) values(FUS_VEND_FEAS_MAP_seq.nextval,'".$resFeas."','".$vendor_id."',sysdate,'".strtolower($usersession->UserLogin)."','Y','".$lastMile."')";
            
                DB::ExecuteNonQuery($insQuery);
            }
            }

            
        }

        // SEND EMAIL TO GROUP
        if ($resFeas > 0 && is_numeric($resFeas)) {
            $real_cnt++;
            sendMailtoFesible($usersession->UserLogin, $connCustObj, $connFeasObj);
        } 
        $pdata["status"] ="Feasibility Request Created.";
        $pdata["FEAS_ID"] = $resFeas;
        echo '<script language="javascript">
            if (typeof parent.Iprocess !== "undefined") { 
                parent.UPStatus("' . $pdata["activity"] . '","' . $pdata["status"] . '","' . $pdata["FEAS_ID"] . '","' . $pdata["is_error"] . '","' . $i . '");                
            }  
        </script>';
        echo str_repeat(' ', 1024 * 64);
        echo " n";
        ob_flush();
        flush();
         
         
        $data["status"] ="Completed.";
        $data["FEAS_ID"] = $resFeas;
        $data["activity"] = "Feasibility";
        echo '<script language="javascript">
            if (typeof parent.Iprocess !== "undefined") { 
                parent.UPStatus("' . $pdata["activity"] . '","' . $pdata["status"] . '","' . $pdata["FEAS_ID"] . '","' . $pdata["is_error"] . '","' . $i . '");                
            }  
        </script>';
        echo str_repeat(' ', 1024 * 64);
        echo " n";
        ob_flush();
        flush();
    }

    if (!$valFlag) {
        $Error++;
        $ReturnData["is_error"] = 1;
    } else {
        $Success++;
    }
    //$ReturnData["msg"] = $msg;
    $percent = intval(($i + 1) / $Status["TNR"] * 100) . "%";
    $Status["IProgress"] = intval(($i + 1) / $Status["TNR"] * 100) . "%";
    $Status["TC"] = ($i + 1);
    $Status["TS"] = $Success;
    $Status["TE"] = $Error;
    $Status["TP"] = $Status["TNR"] - $Status["TC"];
    if ($Status["TNR"] == $Status["TC"]) {
        $Status["STATUS"] = "Completed.";
    }
    echo '<script language="javascript">
        if (typeof parent.Iprocess !== "undefined") {
            // the variable is defined
            parent.Iprocess = "' . $percent . '";
            parent.UStatus(' . json_encode($Status) . '); 
            //parent.pushData(' . json_encode($ReturnData) . '); 
        }  
    </script>';
    echo " n";

    $final_data[] = $data;

    HttpRequest::SetSessionParm("CSV_SU", $final_data);
    if ($Status["TNR"] == $Status["TC"]) {
        HttpRequest::SetSessionParm("CSV_SU", $final_data);
    }
    ob_flush();
    flush();
}

class CsvImporter {

    private $fp;
    private $parse_header;
    private $header;
    private $delimiter;
    private $length;

    //-------------------------------------------------------------------- 
    function __construct($file_name, $parse_header = false, $delimiter = ",", $length = 8000) {
        $this->fp = fopen($file_name, "r");
        $this->parse_header = $parse_header;
        $this->delimiter = $delimiter;
        $this->length = $length;
        $this->lines = $lines;

        if ($this->parse_header) {
            $this->header = fgetcsv($this->fp, $this->length, $this->delimiter);
        }
    }

    //-------------------------------------------------------------------- 
    function __destruct() {
        if ($this->fp) {
            fclose($this->fp);
        }
    }

    //-------------------------------------------------------------------- 
    function get($max_lines = 0) {
        //if $max_lines is set to 0, then get all the data 

        $data = array();

        if ($max_lines > 0)
            $line_count = 0;
        else
            $line_count = -1; // so loop limit is ignored 

        while ($line_count < $max_lines && ($row = fgetcsv($this->fp, $this->length, $this->delimiter)) !== FALSE) {
            if (trim($row[0]) != "") {
                if ($this->parse_header) {
                    $row_new = array();
                    foreach ($this->header as $i => $heading_i) {
                        $row_new[] = $row[$i];
                    }
                    $data[] = $row_new;
                } else {
                    $data[] = $row;
                }

                if ($max_lines > 0)
                    $line_count++;
            }
        }
        return $data;
    }

    //-------------------------------------------------------------------- 
}
function convertToBytes($from){
    // $number=  trim(intval($from));
    $number=  trim($from);
    switch(strtoupper(substr($from,-4))){
        case "KBPS":
            return $number*1024;
        case "MBPS":
            return $number*pow(1024,2);
        case "GBPS":
            return $number*pow(1024,3);
        case "TBPS":
            return $number*pow(1024,4);
        case "PBPS":
            return $number*pow(1024,5);
        default:
            return $from;
    }
}
function Check_Special_Chara_Fun($value) {
    $SPLCHAR = array("&", "~", "$", "?", "{", "}", "*", "|", "!", "@", "#", "$", "%", "^", "*");
    
    $originalValue = $value;
    $modifiedValue = $originalValue;

    foreach ($SPLCHAR as $char) {
        if (strpos($modifiedValue, $char) !== false) {
            // Use str_replace to replace all occurrences
            $modifiedValue = str_replace($char, '', $modifiedValue);
        }
    }
		// $data[6] = $modifiedValue;
        return array('originalValue' => $originalValue, 'modifiedValue' => $modifiedValue);
}
function sendMailtoFesible($reqName, $connFeasObj, $status = 2) {

    $connCustObj = new FUS_CONN_REQ_CUST($connFeasObj->FCRC_ID);
    $wsgGrpObj = new FUS_FEA_GRP_MAS($connFeasObj->FCF_GROUP_NAME);
    $llGrpObj = new FUS_FEA_GRP_MAS($connFeasObj->FCF_LL_GROUP_NAME);


    $objMail = new Mail();
    $content = $objMail->ParseTemplate(ROOTPATH . "classes/email/feasibility_newreq.xml");

    if ($status == 1) {
        if ($connFeasObj->FCF_SIFYONNET_FIBER == "Fiber" || $connFeasObj->FCF_LOCALLOOP_TYPE == "Wireless")
            $mail_to = $wsgGrpObj->FFGM_GNAME;
        if ($connFeasObj->FCF_SIFYOFFNET_LL != '')
            $mail_to .= "," . $llGrpObj->FFGM_GNAME; //$MailID;
        $cc_to = $reqName;
        $label = "FEASIBILITY REQUEST SUBMITTED";
    }else {
        $mail_to = $reqName;
        $cc_to = "";
        $label = "NEW FEASIBILITY REQUEST";
    }

    $objMail->InsertItem($content['msg']['subject'], "#clientSubName#", "", "", "", "", $connCustObj->FCRC_CUST_NAME . " (" . $connFeasObj->FCF_CITY . ") - $label");
    $mail_subject = trim($content['msg']['subject']);
    $mail_body = trim($content['msg']['body']);

    $file_array = "";
   // $mail_result = $objMail->SendMailFeasi($mail_to, $reqName, $mail_subject, trim($mail_body), $cc_to, $connCustObj, $connFeasObj);
}
?> 
