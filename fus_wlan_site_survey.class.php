<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 13-10-2018
# DESCRIPTION  : FUS_WLAN_SITE_SURVEY

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_WLAN_SITE_SURVEY extends DBObject {
	var $FWSS_ID;
 	var $FWSS_AM_REM;
	var $FWSS_MWIFI_REM;
	var $FWSS_MWIFI_STATUS;
	var $FWSS_SURVEY_TYPE;
	var $FWSS_FTO_STATUS;
	var $FWSS_FTO_CREATED_BY;
	var $FWSS_FTO_CREATED_ON;
	var $FWSS_FTO_MODIFIED_BY;
	var $FWSS_FTO_MODIFIED_ON;
	var $FCRC_ID;
	var $FWSS_STATUS;
	var $FWSS_NO_OF_FLOORS;
	var $FWSS_AM_CREATED_BY;
	var $FWSS_AM_CREATED_ON;
	var $FWSS_AM_MODIFIED_BY;
	var $FWSS_AM_MODIFIED_ON;
	var $FWSS_AM_FLOW_STATUS;
	var $FWSS_MWIFI_CREATED_BY;
	var $FWSS_MWIFI_CREATED_ON;
	var $FWSS_MWIFI_MODIFIED_BY;
	var $FWSS_MWIFI_MODIFIED_ON;
	var $FWSS_CUST_ADDR;
	var $FWSS_CONTACT_PERSON;
	var $FWSS_CONTACT_PERSON_NUMBER; 
	var $FWSS_MWIFI_REMARK;
	var $FWSS_REQ_CONT_NUMBER; 
	var $FWSS_CITY; 
	var $FWSS_STATE; 
	var $FWSS_WSG_GROUP;        	
	var $FWSS_MWIFI_APPROVE_FILE;
                 var $FWSS_OPP_ID;	

function FUS_WLAN_SITE_SURVEY($FWSS_ID = null) { 

        parent::DBObject("FUS_WLAN_SITE_SURVEY", array("FWSS_ID"));
        $result = array();
        if (null != $FWSS_ID) {
            $this->FWSS_ID = $FWSS_ID;
            $result = $this->Load($this->FWSS_ID);
        }
        return $result;

    }

function Load($FWSS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FWSS_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}

function Insert() {

        $this->SetAllTableFields();
        $insertedId = 0;

        $success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

        return $success;
    }

function Update($valuesArray = null) {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->FWSS_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FWSS_ID);

        return $result;
    }

function Delete($FWSS_ID = null) {
        if (null != $FWSS_ID) {
            $result = $this->DeleteByPK(array($FWSS_ID), $rowsDeleted);


            if (!$result)
                return false;
            return $result;
        }
    }

function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = $value;
        }
    }

function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
					"FWSS_ID",
					"FWSS_AM_REM",
					"FWSS_MWIFI_REM",
					"FWSS_MWIFI_STATUS",
					"FWSS_SURVEY_TYPE",
					"FWSS_FTO_STATUS",
					"FWSS_FTO_CREATED_BY",
					"FWSS_FTO_CREATED_ON",
					"FWSS_FTO_MODIFIED_BY",
					"FWSS_FTO_MODIFIED_ON",
					"FCRC_ID",
					"FWSS_STATUS",
					"FWSS_NO_OF_FLOORS",
					"FWSS_AM_CREATED_BY",
					"FWSS_AM_CREATED_ON",
					"FWSS_AM_MODIFIED_BY",
					"FWSS_AM_MODIFIED_ON",
					"FWSS_AM_FLOW_STATUS",
					"FWSS_MWIFI_CREATED_BY",
					"FWSS_MWIFI_CREATED_ON",
					"FWSS_MWIFI_MODIFIED_BY",
					"FWSS_MWIFI_MODIFIED_ON",
					"FWSS_CUST_ADDR",
					"FWSS_CONTACT_PERSON",
					"FWSS_MWIFI_REMARK",
					"FWSS_REQ_CONT_NUMBER", 
					"FWSS_CITY",
					"FWSS_STATE",
					"FWSS_WSG_GROUP",  	    				
					"FWSS_MWIFI_APPROVE_FILE",  	
					"FWSS_CONTACT_PERSON_NUMBER", 
                                                                                   "FWSS_OPP_ID"   				    
           );     
        }
    }

    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }
   function WlanEmail($survey_Id,$survey_Type,$wsgGroup = null,$party_Name,$created_By,$created_On,$Remarks,$Status,$to,$team,$team1 = null){   
			$table = "";       
			$table .= "</br></br>";
							$odd = "#D9E2F3";
							$even = "white";
				$table .= "
							<table border='1' cellspacing='0' cellpadding='0' id='main' style='width:60%;border:1pt solid #4472C4;'> 
					
							<div style='background-color:#4472C4;border:1pt solid #9AE2FE;text-align:center;height:25px;width:60%;color:#fff;'><b>Wlan Site Survey</b></div>
							
							<tr style='height:25px;'>    
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;<b>Survey Id</b></td>    
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;SVY-".$survey_Id."</td>        	  			 
							</tr>             
							<tr style='height:25px;'>            
								<td style='background-color:".$even.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;<b>Survey Type</b></td>  
								<td style='background-color:".$even.";color:#000;padding:0.75pt;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;".$survey_Type."</td>   
							</tr>";	 		 	       
							if ($survey_Type == "Physical Survey") {
							$table .= "<tr style='height:25px;'>   
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;<b>WSG Group</b></td> 
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;".$wsgGroup."</td>  					 					     
							</tr> 
							<tr style='height:25px;'>  
								<td style='background-color:".$even.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;<b>Customer Name</b></td>
								<td style='background-color:".$even.";color:#000;padding:0.75pt;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;".$party_Name."</td>  
							</tr>";  
							$odd = "white";
							$even = "#D9E2F3"; 
							}else { 			 	
							$table .= "<tr style='height:25px;'> 
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;<b>Customer Name</b></td>
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;".$party_Name."</td>  
							</tr>";                      
							}   
							$table .= "<tr style='height:25px;'> 
								<td style='background-color:".$even.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;<b>".$team."  Rised By</b></td>
								<td style='background-color:".$even.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;".$created_By."</td>  
							</tr>
							<tr style='height:25px;'>   
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;<b>".$team."  Rised On</b></td>
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;".$created_On."</td>      
							</tr> 
							<tr style='height:25px;'>       
								<td style='background-color:".$even.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;<b>".$team1." Remarks</b></td>   
								<td style='background-color:".$even.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;".$Remarks."</td>    
							</tr>				
							<tr style='height:25px;'> 
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;<b>Status</b></td>
								<td style='background-color:".$odd.";color:#000;border:1pt solid #9AE2FE;' align='left'>&nbsp;&nbsp;&nbsp;".$Status."</td>       
							</tr>
							</table>";  
							   // echo $table;exit;             
				$this->SendMailWlan($table,$created_By,$to);  	     
			}			
			function SendMailWlan($table,$from,$to) {
						$mail_id_list_cc = ""; 
						//Set E-Mail from the table   
						$objMail = new Mail();
						$mail_subject = "Site Survey Mail"; 
						$dear = "Team";
						$from = $from."@sifycorp.com";   
						$to_mail = $to; 
						$cc_mail = ''; 
						$message = 'Mail From Wlan Site Survey';	      
						$mail_result = $objMail->SendMailWlan($to_mail, $from, $mail_subject,$message, $cc_mail, '', '', $dear, NULL, NULL, 'TT', $table);
							 		
 }
} 