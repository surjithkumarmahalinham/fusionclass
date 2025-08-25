<?php 

if (!defined("ROOTPATH"))
define("ROOTPATH", $_SERVER['DOCUMENT_ROOT'] . '/');
include_once(ROOTPATH.'db/oracledbobject.class.php');
include_once(ROOTPATH."classes/fus_conn_temp_disconn.class.php");
include_once(ROOTPATH."classes/fus_conn_impl_api_disconn.class.php");
include_once(ROOTPATH."classes/fus_conn_impl.class.php");
include_once(ROOTPATH."classes/fus_email_id_details.class.php");
include_once(ROOTPATH."classes/email/email.class.php");
$connImplObj=new FUS_CONN_TEMP_DISCONN();
$up_date = " TO_TIMESTAMP(SYSDATE || TO_CHAR(SYSDATE,':HH24:MI:SS'),'DD-MON-YY:HH24:MI:SS')";
/*echo "1";
$fields = array(						
					"FCTD_OPG_FLOW_STATUS"		=> "'202'",
					"FCTD_CPE_DISC_FLOW_STATUS"			=> "'103'",
					"FCTD_RA_REC_FLOW_STATUS"		=> "'200'",
					"FCTD_SR_STATUS"		=> "'F'",				
					"FCTD_STATUS"	=> "'FTD'",
					"FCTD_FLAG"		=> "'2'",
					"FCTD_SR_STS_UPD_DATE"		=> $up_date
				);			
						
$res = $connImplObj->UpdateRecordCustom($fields,$fields,"FCTD_ID='37649'");
echo "2";
exit;*/
$fusapilink=new FUS_CONN_IMPL_API_DISCONN();

$objConnImpl	= new fus_conn_impl();
 $query = "select * from (select s.*, ROWNUM rnum,a.FUS_ID,a.FUS_TICKET_NUM,a.FUS_LINK_ID  from FUS_CONN_TEMP_DISCONN s, FUS_CONN_IMPL_API_DISCONN a 
where a.fus_link_id =s.fctd_link_id and  FCTD_ACTIVE_STATUS='Y' and a.fus_ticket_num=s.FCTD_TICKECT_RECONNECT 
and trunc(a.FUS_DIS_DATE) = trunc(s.FCTD_RA_RECONN_RAISED_ON)  and a.fus_flow_status=202 and FUS_ACTIVE_STATUS='Y') 
where rnum BETWEEN 0 AND 50 and fus_link_id = '2022145144'";

$values =DB::ExecuteQuery($query);

$i=0;
foreach($values as $val){
					$fus_id=$val['FUS_ID'];
					$disrefid=$val['FCTD_ID'];
					$str_arr = $val['FUS_TICKET_NUM'];
					$linkarray=$val['FUS_LINK_ID'];
					$dimpl=$val['FCI_ID'];
					$remark='FCTD_OPG_REMARKS_'.$str_arr;
					$token='2a29688b-88ca-4fa6-8dae-4b2c4ca09cc3';
					$headers = array('Content-Type: application/json','token:'.$token);
					$data_arr=array("url"=>"https://sify.service-now.com/api/x_sitl_telco_sify/sifyservicerequest/getSRDetailsByNumber",
					"method"=>"POST","body" => array(
					"number"=>$str_arr,				 					
					 ));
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
			 
			 
					 curl_close($ch);
					 
					 $values = json_decode($result);
					print_r($values); exit;
					$api_status = $values->result->Data->status;
					$api_pe = $values->result->Data->u_pe;
					$api_int = $values->result->Data->u_peint;
					$api_msg = $values->result->Data->u_message;
					$api_cmd = $values->result->Data->u_precheck_cmd;
					$sr_status = $values->result->Data->u_process_state;
				
					 $query="select fci_order_numner,fci_customer_name from FUS_CONN_impl where fci_linkid='".$linkarray."'";
					
					 $vaue =DB::ExecuteQuery($query);
					 $FCI_ORDER_NUMNER=$vaue[0]['FCI_ORDER_NUMNER'];
					 $FCI_CUSTOMER_NAME=$vaue[0]['FCI_CUSTOMER_NAME'];
	//if($values->result->Data->state=="RESOLVED"){
		if($sr_status=='RECONNECTED')
			{
				$fields = array(				
				"FCTD_OPG_FLOW_STATUS"		=>"'202'",
				"FCTD_FLAG"					=> "'2'",
				"FCTD_RA_FLOW_STATUS"		=> "'202'",
				"FCTD_CPE_RECONNECTED_BY"	=> "'fusion.support'",
				"FCTD_CPE_RECONNECTED_ON"	=> $up_date,
				"FCTD_CPE_REC_FLOW_STATUS"	=> "'203'",
				"FCTD_CPE_RECON_REMARKS"	=> "'Reconnected by API'",				
				"FCTD_SR_STS_UPD_DATE"		=> $up_date,
				"FCTD_SR_STATUS"			=> "'Y'",
				"FCTD_STATUS"				=> "'RTD'",
				"FCTD_REC_SR_CRE_ON"		=> $up_date,
				"FCTD_SNOW_STATUS"			=> $sr_status
				);			
						
				$res = $connImplObj->UpdateRecordCustom($fields,$fields,"FCTD_ID='".$disrefid."'");
				$api = array(				
					"FUS_FLOW_STATUS"				=> "'220'",
					"FUS_DIS_API_MESSAGE"			=> "'$api_status'",
					"FUS_ACTIVE_STATUS"				=> "'N'",
					"FUS_PEIP"						=> "'$api_pe'",
					"FUS_DIS_CRON_STATUS_UPADTED"	=> $up_date,				
					//"FUS_PRECHECK_RESPONSE"			=> "'$api_msg'",
					"FUS_PRECHECK_CMD"				=> "'$api_cmd'",
					"SR_STATUS" => $sr_status

					);
				$res_api = $fusapilink->UpdateRecordCustom($api,$api,"FUS_ID='".$fus_id."'");
				
 $upd = "update FUS_CONN_IMPL_API_DISCONN set FUS_FLOW_STATUS = '220',FUS_DIS_API_MESSAGE = '".$api_status."',FUS_ACTIVE_STATUS = 'N',FUS_PEIP='".$api_pe."',FUS_DIS_CRON_STATUS_UPADTED=$up_date,FUS_PRECHECK_CMD='".$api_cmd."',SR_STATUS = '".$sr_status."' where FUS_ID='".$fus_id."'"; 
					$values =DB::ExecuteQuery($upd);
				
				$fields_impl = array("FCI_ACTIVE_STATUS"			=> 'Y');
				$res_impl = $objConnImpl->UpdateRecord($fields_impl,$fields_impl,"FCI_ID='".$dimpl."'");
			}
			else{ 
				$fields = array(				
					"FCTD_SNOW_STATUS"		=> $sr_status,					
					"FCTD_SR_STS_UPD_DATE"			=>$up_date,
					"FCTD_REC_SR_CRE_ON"			=>$up_date,
					);			
					
					$res = $connImplObj->UpdateRecordCustom($fields,$fields,"FCTD_ID='".$disrefid."'");
					
					echo $upd = "update FUS_CONN_IMPL_API_DISCONN set SR_STATUS = '".$sr_status."' where FUS_ID='".$fus_id."'";
					$values =DB::ExecuteQuery($upd);
					$api = array(				
						"SR_STATUS"	=> $sr_status,
						);
					$res = $fusapilink->UpdateRecordCustom($api,$api,"FUS_ID='".$fus_id."'");
						
				/*$fields = array(				
					"FCTD_OPG_FLOW_STATUS"		=> "'202'",
					"FCTD_CPE_DISC_FLOW_STATUS"	=> "'103'",
					"FCTD_RA_REC_FLOW_STATUS"	=> "'200'",
					"FCTD_SR_STATUS"			=> "'F'",				
					"FCTD_STATUS"				=> "'FTD'",
					"FCTD_FLAG"					=> "'2'",
					"FCTD_SR_STS_UPD_DATE"		=> $up_date,
					"FCTD_REC_SR_CRE_ON"		=> $up_date,
				);			
						
				$res = $connImplObj->UpdateRecordCustom($fields,$fields,"FCTD_ID='".$disrefid."'");
				
				
				$api = array(				
					"FUS_FLOW_STATUS"				=> "'150'",
					"FUS_DIS_API_MESSAGE"			=> "'$api_status'",
					"FUS_ACTIVE_STATUS"				=> "'N'",
					"FUS_PEIP"						=> "'$api_pe'",
					"FUS_PRECHECK_CMD"				=> "'$api_int'",
					"FUS_DIS_CRON_STATUS_UPADTED"	=> $up_date,				
					"FUS_DIS_API_MESSAGE"			=> "'$api_status'",
					//"FUS_PRECHECK_RESPONSE"			=> "'$api_msg'",
					"FUS_PRECHECK_CMD"				=> "'$api_cmd'"

					);
					$res = $fusapilink->UpdateRecordCustom($api,$api,"FUS_ID='".$fus_id."'");
			
				$fields_impl = array("FCI_ACTIVE_STATUS"			=> 'TD');
				$res_impl = $objConnImpl->UpdateRecord($fields_impl,$fields_impl,"FCI_ID='".$dimpl."'");*/
			}
		//}
			$table .= "Link   has been reconnected the below customer";
			$table .= "</br></br>";
			$table .= "<table id='main' style='font-size:9pt;font-family:Arial,Verdana;border:0px solid #fff;color:#fff;' cellpadding='0' width='50%' cellspacing='1' border='0'>	
							<tr bgcolor='#A3BB43' style='color:#000;height:25px;'>
							   <td align='center'><b>S.No</b></td><td align='center'><b>Link Id</b></td><td align='center'><b>Customer Name</b></td><td align='center'><b>HO Region</b></td><td align='center'><b>Band Width</b></td><td align='center'><b>Last Mile</b></td>
							</tr><tr bgcolor='#9DBB53' style='color:#000;height:25px;'>
							<td bgcolor='#E4F7BD' style='color:#000;height:25px;width:10%' align='center'>".($i+1)."</td>
							<td bgcolor='#E4F7BD' style='color:#000;height:25px;width:20%;' align='center'>".$FCI_ORDER_NUMNER."</td>
							<td bgcolor='#E4F7BD' style='color:#000;height:25px;width:20%;' align='center'>".$FCI_CUSTOMER_NAME."</td>
							
						</tr>";
					
						$table .= "</table>";
						$type == "D";
						$cc_list = getEmailId('RA',$FCI_CUSTOMER_NAME,("corporate_provisioning@sifycorp.com,".$ra_upd_by."@sifycorp.com"));
						//sendMail($table,$type,$team,$loginname,rtrim($cc_list,','),$FCI_CUSTOMER_NAME);
						$i++;
			
		}
		function sendMail($table,$type,$team,$loginname,$email,$region) {
			$mail_id_list_cc = "";
			if($region != ""){
				if($team != ""){
					//Set E-Mail from the table
					$List_Mail = array();
					$Mail_List = new FUS_EMAIL_ID_DETAILS();
					if($team == "RA" || $team == "OPGR"){
						$List_Mail = $Mail_List->SelectRows('FEID_TO,FEID_CC', "FEID_SENDER = '".$team."' AND FEID_ACTIVE_STATUS = 'Y'");
					} else{
						$List_Mail = $Mail_List->SelectRows('FEID_TO,FEID_CC', "FEID_SENDER = '".$team."' AND FEID_ACTIVE_STATUS = 'Y'");
						if($team == "OPG" || $team == "CPE"){					
							$mail_id_list_cc = $List_Mail[0]['FEID_CC'];
							if($mail_id_list_cc != ""){
								$mail_id_list_cc = ",".$mail_id_list_cc;
							}
						}
					}
					$mail_id_list = exp_imp_arr($email);
					$objMail = new Mail();
					$mail_subject = "Temporary Disconnection & Reconnection";
					$mail_body = '<br/><b>Temporary Disconnection</b><br/><br/>';
					$dear = "Team";
					$from = $loginname."@sifycorp.com";
					$to_mail = $List_Mail[0]['FEID_TO'];
					$cc_mail = $mail_id_list.$mail_id_list_cc;
					$mail_result = $objMail->SendDisconnMail($to_mail, $from, $mail_subject, trim($mail_body), '', $cc_mail, '', '', $dear, $loginname, NULL, 'TT', $table);
				}
			}
		}
		function exp_imp_arr($mail){
			/*$exp_mail = explode(',',$mail_array);
			$mail_diff  = array_diff( $exp_mail, array($remove_mail) );
			$imp_arr_cc = implode(",", $mail_diff);
			return $imp_arr_cc;*/
			
			$exp_mail = explode(',',$mail);
			$mail_uniq = array_unique($exp_mail);
			$imp_arr_cc = implode(",", $mail_uniq);
			return $imp_arr_cc;
		}
		
		function getEmailId($team,$region,$login_email){
			
			$objMail = new FUS_EMAIL_ID_DETAILS();
			$List_Mail = $objMail->SelectRows('FEID_TO,FEID_CC', "FEID_SENDER = '".$team."' AND FEID_ACTIVE_STATUS = 'Y' AND FEID_REGION = '".$region."'");
			$cc_mail = $List_Mail[0]['FEID_CC'].",".$login_email.",";
		
			return $cc_mail;
		}
		function getRegion($link_id){
			$query = "SELECT * FROM FUS_LINK_CONNECTIVITY WHERE LINK_ID = '".$link_id."'";
			$res = DB::ExecuteQuery($query);
			return $res[0]['REGION_NAME'];
		}
		function encodeDecode($values)
		{
			$fci_id_exp = explode("_", $values);
			$FCI_ID = $fci_id_exp[0];
			$LIN_ID = $fci_id_exp[1];
			$HO_REG = $fci_id_exp[2];
			$CUST_NAME = rawurldecode($fci_id_exp[5]); 
			$BAND_WID = $fci_id_exp[3];
			$LAST_MILE = rawurldecode($fci_id_exp[4]);
			$res_arr = array(0 => $FCI_ID, 1 => $LIN_ID, 2 => $HO_REG,3 => $CUST_NAME, 4 => $BAND_WID, 5 => $LAST_MILE);
			return $res_arr;
		}
?>