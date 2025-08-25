<?php
########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Victor Shyam
# DATE         : 11-MAY-2017.
# MODULE NAME  : SALES FEASIBILITY REWAMP
########################################################################################
ob_start();
include_once("../../common.php");
FUSIONPAGE::$accessibleBy = array(USER_TYPE_USER);
FUSIONPAGE::Initialize(MEMBER_PAGE);
########################################################################################
$usersession = HttpRequest::GetSessionParm('USER_SESSION');
$connReqObj = new FUS_CONN_REQ_CUST();
if($_REQUEST['action'] == 'genList') { 
$fId = $_REQUEST['feas_id'];
$Datas = DB :: ExecuteQuery("select * from fus_conn_feasibility where fcf_feasibility_id = '" . $fId . "'");
echo json_encode($Datas);
} else if($_REQUEST['action'] == 'delEntry') {
	$fId = $_REQUEST['feas_id'];
	DB :: ExecuteNonQuery("update fus_conn_feasibility set fcf_status = 'N' where fcf_feasibility_id  = '" . $fId . "'");
}
else if($_REQUEST['action'] == 'linkIdHistory') {
	$linkId = $_REQUEST['linkId'];
	
	$linkHistory =  DB :: ExecuteQuery("select FCF_ADDRESS1,FCF_ADDRESS2,FCF_CITY,FCF_PIN,fcf_feasibility_id,fcf_created_by,fcf_created_on,FCF_PORT_BW_TYPE,FCF_PROVISION_TYPE,FCF_PORT_BW from fus_conn_feasibility  where FCF_LINK_ID  = '" . $linkId . "' and  (fcf_status is not null AND fcf_status = 'Y') order by fcf_feasibility_id desc");

	echo json_encode($linkHistory);
}
else if($_REQUEST['action'] == 'submitDatas') {
	$array = json_decode($_POST['array']);
	for($i=0;$i<count($array);$i++){
		$fId = $array[$i];
		$connFeasObj = new FUS_CONN_FEASIBILITY($fId);
		$Datas = DB :: ExecuteQuery("select * from fus_conn_feasibility where fcf_feasibility_id = '" . $fId . "' and fcf_status is null");
		
		$feas_state = strtoupper($Datas[0]['FCF_STATE']);

		$stateName = $Datas[0]['FCF_STATE'];
		$statesList = DB :: ExecuteQuery("select FUS_STATE from fus_city_state_region t where fus_other_coun is null and FUS_STATE = '".$stateName."'");
		//echo $Datas;
		$cntList = count($statesList);
		if($cntList == 0){
			$connFeasObj->FCF_COUNTRY =  $stateName;
		}
		else{
			$connFeasObj->FCF_COUNTRY =  'INDIA';
		}
		
		$locloop  = $Datas[0]['FCF_LOCALLOOP_TYPE'];
        $fiber    = $Datas[0]['FCF_SIFYONNET_FIBER'];
        $ll       = $Datas[0]['FCF_SIFYOFFNET_LL'];
        $wl       = $Datas[0]['FCF_SIFYOFFNET_WL'];
		$vsat    = $Datas[0]['FCF_SIFYONNET_VSAT'];
		$bso       = $Datas[0]['FCF_BSO'];
		$broadband    = $Datas[0]['FCF_SIFYONNET_BROADBAND'];
		$connFeasObj->FCF_CREATED_ON = $connFeasObj->sysDate();
        $connFeasObj->FCF_UPDATED_ON = $connFeasObj->sysDate();
        $connFeasObj->FCF_STATUS = 'Y'; 
        if ($locloop == 'Wireless') {
            $connFeasObj->FCF_FLOW_STATUS = 37; // FEASIBILITY REQUEST
            $connFeasObj->FCF_STATUS_WIRELESS = 37; // FEASIBILITY WIRELESS
        }
        if ($bso == 'BSOWireless' || $bso == 'BSO_Wireless' ) {
            $connFeasObj->FCF_FLOW_STATUS = 37; // FEASIBILITY REQUEST

			// $feas_city = 'CHENNAI';
		
			$getState = DB :: ExecuteQuery("select VENDORID from FUS_BSO_VEND_CITYS c where UPPER(STATE) =  '".$feas_state."'");
			foreach($getState as $val){
				$vendar_id = $val['VENDORID'];
				$insBSOQuery = "insert into FUS_VEND_FEAS_MAP(FVFM_ID,
				FVFM_FEAS_ID,
				FVFM_VEND_ID,
				FVFM_CREATED_ON,
				FVFM_CREATED_BY,
				fvfm_updated_on,
				fvfm_updated_by,
				FVFM_STATUS,fvfm_order_no,fvfm_link_id,fvfm_header_id,LASTMILE_TYPE) values(FUS_VEND_FEAS_MAP_seq.nextval,'".$fId."','".$vendar_id."',sysdate,'".strtolower($usersession->UserLogin)."','','','Y','','','','".$bso."')";
				
				DB::ExecuteNonQuery($insBSOQuery);
			}

        }
		//added by tamil t 20-09-2022
		if ($vsat == 'VSAT') {
            $connFeasObj->FCF_STATUS_VSAT = 40; // FEASIBILITY WIRELESS
			
			$insVsatQuery = "insert into fus_conn_fto_vsat(fcfv_id,			fcf_feasibility_id,fcfv_vsat_selection,fcfv_status,fcfv_created_on,fcfv_created_by) values(fus_conn_fto_vsat_seq.nextval,'".$fId."','Feasible','Y',sysdate,'".strtolower($usersession->UserLogin)."')";
			DB::ExecuteNonQuery($insVsatQuery);
        }
		
		if ($broadband == 'Broadband') {
            $connFeasObj->FCF_FLOW_STATUS = 37; // FEASIBILITY REQUEST
            $connFeasObj->FCF_STATUS_BROADBAND = 37; 
			$getCity = DB :: ExecuteQuery("select DISTINCT VENDOR_ID from FUS_BB_VEND_STATE c where UPPER(STATE) =  '".$feas_state."'");
			foreach($getCity as $val){
				$vendor_id = $val['VENDOR_ID'];
				$insBSOQuery = "insert into FUS_VEND_FEAS_MAP(FVFM_ID,
				FVFM_FEAS_ID,
				FVFM_VEND_ID,
				FVFM_CREATED_ON,
				FVFM_CREATED_BY,
				fvfm_updated_on,
				fvfm_updated_by,
				FVFM_STATUS,fvfm_order_no,fvfm_link_id,fvfm_header_id,
				LASTMILE_TYPE) values(FUS_VEND_FEAS_MAP_seq.nextval,'".$fId."','".$vendor_id."',sysdate,'".strtolower($usersession->UserLogin)."','','','Y','','','','".$broadband."')";
			
				DB::ExecuteNonQuery($insBSOQuery);
			}
        }
		
		if ($fiber == 'Fiber'){
            $connFeasObj->FCF_STATUS_FIBER = 37; // FEASIBILITY REQUEST
            $connFeasObj->FCF_LL_GROUP_NAME = 0;
        }
        if ($ll != '') {
            $connFeasObj->FCF_STATUS_LL = 37;   // FEASIBILITY OFF NET LL
            $connFeasObj->FCF_LL_GROUP_NAME = 1; // FEASIBILITY OFF NET LL
        }

        if ($wl != '') {
            $connFeasObj->FCF_STATUS_WL = 37; // FEASIBILITY OFF NET LL
            $connFeasObj->FCF_LL_GROUP_NAME = 1; // FEASIBILITY OFF NET LL
        }
		
		 
		$upRes = $connFeasObj->Update();
        sendMailtoFesible($usersession->UserLogin, $connFeasObj);
		
	  
		$provision_type = $Datas[0]['FCF_PROVISION_TYPE'];
		//$ex_linkid = $Datas[0]['FCF_LINK_ID'];
		//$getFciDetails = DB :: ExecuteQuery("select * from fus_conn_impl where fci_linkid = '" . $ex_linkid . "' and fci_active_status = 'Y'");		
		//$fci_id  = $getFciDetails[0]['FCI_ID'];
		
		if ($locloop == 'Wireless' && (($provision_type == 'Upgrade') || ($provision_type == 'Downgrade'))) {
			$sr_sql = "select fcf.FCF_FEASIBILITY_ID fcf_feasibility_id,
       fcf.FCRC_ID,
       fcf.FCF_LOCALLOOP_TYPE,
       fcf.FCF_PROVISION_TYPE,
       fcf.FCF_LOCALLOOP_BW,
       fcf.FCF_LOCALLOOP_BW_TYPE,
       fcf.FCF_ADDRESS1,
       fcf.FCF_ADDRESS2,
       fcf.FCF_ADDRESS3,
       fcf.FCF_AREA_NAME,
       fcf.FCF_CITY,
       fcf.FCF_STATE,
       fcf.FCF_PIN,
       fcf.FCF_LATITUDE,
       fcf.FCF_LONGITUDE,
       fcf.fcf_created_on,
       fcf.fcf_updated_on,
       fcf.fcf_port_bw,
       fcf.fcf_port_bw_type,
       fcf.FCF_BUILD_HEIGHT,
       fcf.FCF_LINK_ID,
       fcf.FCF_PHONE1,
       fcf.FCF_PHONE2,
       fcf.FCF_RESUBMIT_LOG,
       fciw.FCIW_C_LAT_CO FCIW_C_LAT_CO,
       fciw.FCIW_C_LNG_CO FCIW_C_LNG_CO,
	   fcrc.FCRC_CUST_ID,
	    fcrc.FCRC_CUST_NAME,
       case
         when bfsi.party_number is not null then
          'YES'
         else
          'NO'
       end as BFSI_CUSTOMER
  from fus_conn_feasibility fcf
  left join fus_conn_impl fci
    on fci_linkid = fcf.fcf_link_id
   and fci_active_status = 'Y'
  left join fus_conn_impl_wireless fciw
    on fciw.fci_id = fci.fci_id
   and fciw.fciw_active_status = 'Y'
  left join fus_conn_req_cust fcrc
    on fcrc.fcrc_id = fcf.fcrc_id
  left join bfsi_customers bfsi
    on bfsi.party_number = fcrc.fcrc_cust_id
   and bfsi.status = 'Y'
 where fcf_feasibility_id not in
       (select fcf_feasibility_id
          from fus_conn_feas_autoclose
         where fcf_feasibility_id is not null
           and fcfa_status = 'Y')
   and fcf_feasibility_id not in
       (select fcfa_feasibility_id fcf_feasibility_id
          from fus_conn_feas_auto
         where fcfa_feasibility_id is not null
           and ELIGIBLE_REPUSH is null)
   and fcf_feasibility_id not in
       (select fcf_feasibility_id
          from fus_conn_fto_bb
         where fcf_feasibility_id is not null
           and fcfb_status = 'Y')
   and FCIW_C_LAT_CO is not null
   and FCIW_C_LNG_CO is not null
   and fcf.FCF_RESUBMIT_log is null
   and fcf.FCF_WIRELESS_RESUBMIT is null
   and fcf.fcf_flow_status = 37
   and fcf.fcf_status_wireless = 37
   and FCF_LOCALLOOP_TYPE = 'Wireless'
   and fciw.FCIW_C_LAT_CO is not null
   and fciw.FCIW_C_LAT_CO != '-'
   and fciw.FCIW_C_LAT_CO != '_'
   and fciw.FCIW_C_LNG_CO is not null
   and fciw.FCIW_C_LNG_CO != '-'
   and fciw.FCIW_C_LNG_CO != '_'
   and ((fcf_port_bw < 51 and upper(fcf_port_bw_type) = 'MBPS') or
       (upper(fcf_port_bw_type) = 'KBPS'))
   and fcf_feasibility_id = '$fId'";
			
			$send_data = DB :: ExecuteQuery($sr_sql);
			
			if(count($send_data) > 0){
				
				
				//send values to SR Now
				//params starts
				$feas_id = $send_data[0]['FCF_LINK_ID'];
				if(strtoupper($send_data[0]['FCF_PORT_BW_TYPE']) == 'MBPS'){
				$u_bw_units = "MB"; 
				} elseif(strtoupper($send_data[0]['FCF_PORT_BW_TYPE']) == 'KBPS'){ 
				$u_bw_units = "KB";   
				}		
				$u_address = $send_data[0]['FCF_ADDRESS1'].','.$send_data[0]['FCF_ADDRESS2'].','.$send_data[0]['FCF_ADDRESS3'].','.$send_data[0]['FCF_AREA_NAME']; 

				if(trim($send_data[0]['FCF_BUILD_HEIGHT']) == ''){
				$u_building_height = '';
				} else {
				$u_building_height  = $send_data[0]['FCF_BUILD_HEIGHT'].' Mtr';
				} 

				$postValues = array(
				"u_feasibility_id" => $send_data[0]['FCF_FEASIBILITY_ID'],
				"u_type"=>$send_data[0]['FCF_LOCALLOOP_TYPE'],
				"u_req_type"=>$send_data[0]['FCF_PROVISION_TYPE'],
				"u_bandwidth"=>$send_data[0]['FCF_PORT_BW'], 
				"u_bw_units"=>$u_bw_units, 
				"u_address"=>$u_address,
				"u_city"=> $send_data[0]['FCF_CITY'],
				"u_state"=> $send_data[0]['FCF_STATE'],
				"u_pincode"=>$send_data[0]['FCF_PIN'],
				"u_latitude"=>$send_data[0]['FCF_LATITUDE'],
				"u_longitude"=>$send_data[0]['FCF_LONGITUDE'],
				"u_geo_latitude"=>$send_data[0]['FCIW_C_LAT_CO'],
				"u_geo_longitude"=>$send_data[0]['FCIW_C_LNG_CO'],
				"u_building_height"=>$u_building_height,
				"u_link_id"=>$feas_id,
				"u_local_contact_1"=>$send_data[0]['FCF_PHONE1'],
				"u_local_contact_2"=>$send_data[0]['FCF_PHONE2'],
				"u_premium_customer" => $send_data[0]['BFSI_CUSTOMER'],
				"u_customer_name"	=> $send_data[0]['FCRC_CUST_NAME']				
				);

				$postData = json_encode($postValues);
	//print_r($postData);die;			

$username = 'telcofusionagent';
$password = 'telcofusionagent'; 		 

$weburl="https://sify.service-now.com/api/now/table/x_sitl_telco_sify_sr_feasibility";


$curl = curl_init(); 

curl_setopt_array($curl, array(
CURLOPT_URL => 'https://sify.service-now.com/api/now/table/x_sitl_telco_sify_sr_feasibility',
CURLOPT_RETURNTRANSFER => true,
CURLOPT_ENCODING => '',
CURLOPT_MAXREDIRS => 10,
CURLOPT_TIMEOUT => 0,
CURLOPT_FOLLOWLOCATION => true,
CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
CURLOPT_CUSTOMREQUEST => 'POST',
CURLOPT_POSTFIELDS => $postData,
CURLOPT_HTTPHEADER => array(
'Authorization: Basic dGVsY29mdXNpb25hZ2VudDp0ZWxjb2Z1c2lvbmFnZW50',
'Content-Type: application/json',
'Cookie: BIGipServerpool_sify=88e23bdbac13f290d244159037bfe6f0; JSESSIONID=652672266D9F9D786DCA41E339DC583C; glide_session_store=3C48D2F5DB9770584B5864DAD3961992; glide_user_route=glide.fde4868ab561f304b16846161ec8176e'
),
));

$result = curl_exec($curl);

curl_close($curl);
//echo $response;


$values = json_decode($result);
$result_array = (array)$values->result;

//print_r($result_array);

$insQuery = "insert into fus_conn_feas_auto(fcfa_id,
fcfa_feasibility_id,fcfa_sr_number,fcfa_created_on) values(fus_conn_feas_auto_seq.nextval,'".$result_array['u_feasibility_id']."','".$result_array['number']."',sysdate)";

DB::ExecuteNonQuery($insQuery);
	 
			}
			
			
		}
		
		}
		
	}
		
	
	function sendMailtoFesible($reqName, $connFeasObj, $status = 1) {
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
		$mail_result = $objMail->SendMailFeasi($mail_to, $reqName, $mail_subject, trim($mail_body), $cc_to, $connCustObj, $connFeasObj);
	}
	

?>
