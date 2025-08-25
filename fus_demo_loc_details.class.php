<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R.VETRITHILAGAM
# DATE		   : April 11th, 2011
# DESCRIPTION  : FUS_DEMO_LOC_DETAILS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_LOC_DETAILS extends DBObject
{

	var $FCF_FEASIBILITY_ID;
	var $FCF_LOCATION;
	var $FCF_CONT_NAME;
	var $FCF_ADDRESS1;
	var $FCF_ADDRESS2;
	var $FCF_ADDRESS3;
	var $FCF_CITY;
	var $FCF_REGION;
	var $FCF_PIN ;
	var $FCF_EMAIL;
	var $FCF_PHONE1;
	var $FCF_PHONE2;
	var $FCF_LOCALLOOP_TYPE;
	var $FCF_LOCALLOOP_BW;
	var $FCF_LOCALLOOP_BW_TYPE;
	var $FCF_PORT_BW;
	var $FCF_PORT_BW_TYPE;	
	var $FCF_FEASIBLITY_STUDY;
	var $FCF_SPOKEN_NAME;
	var $FCF_SPOKEN_CONTNO;
	var $FCF_SPOKEN_DATE;
	var $FCF_SERVICE_TYPE;
	var $FCF_SERVICE_CATEGORY;
	var $FCF_MEDIA_TYPE;
	var $FCF_SERVICE_SUB_TYPE;
	var $FCF_CREATED_BY;
	var $FCF_CREATED_ON ;
	var $FCF_UPDATED_BY;
	var $FCF_UPDATED_ON;
	var $FCF_STATUS;
	var $FCRC_ID;
	var $FCF_PARTY_NUMBER;
	var $FCF_DEMOSTART_DATE;
	var $FCF_DEMOEND_DATE;
	var $FCF_DEMOFINALEND_DATE;
	var $FCF_FLOW_STATUS;
	var $FCF_REMARKS;
	var $FCF_LINK_ID;
	var $FCF_HEADER_ID;
	var $FCF_ORDER_NO; 
	var $FCF_LINK_SPEED;
	var $FCF_LINK_SPEED_UNIT;
	var $FCF_LINE_ID;
	var $FCF_APP_REJ_ON;
    var $FCF_JUSTIFICATION;
	var $FCF_DEMOFINALEND_DATE_STATUS;
    var $FCF_FLAG;
	var $FCF_CUSTOMER_NAME;
	//var $FCF_CUSTOMER_NO;
	//var $FCF_ACTIVITY;
	var $FCF_PROVISION_TYPE;
	var $FCF_SALESHEAD_NAME;
	var $FCF_GROUP_NAME;
	var $FCF_SALES_TYPE;
	var $POC_ORDER;
	var $RMARKS;
	var $DELAY_ORDER_BOOKING;
	var $FEASIBILITY_ID;
	var $QUOTE_NO;
	var $RF_TO_FIBER;
	var $FIBER_TO_RF;
	var $SIFY_INTRN_REQ;
	var $PO_NUM;

//	var $FCF_STATE;
//	var $FCF_PROVISION_TYPE;
//	var $FCF_LINK_TYPE;
//	var $FCF_OLD_LINKID;
//	var $FCF_OLD_ADDRESS;
//	var $FCF_INTERFACE_OUTPUT;
//	var $FCF_PREFERRED_OPERATOR;
//	var $FCF_FIBER_DESIGN;
//	var $FCF_GROUP_NAME;
//	var $FCF_SIFYEND_ADDRESSA;
//	var $FCF_SIFYEND_ADDRESSB;
//	var $FCF_SIFYEND_STDA;
//	var $FCF_SIFYEND_STDB;
//	var $FCF_BSNL;
//	var $FCF_FLOW_SOW_STATUS;
//	var $FCF_FLOW_PMO_STATUS;
//	var $FCF_ADDRESS_NAME; //NEW FIELD ADDED 26 APRIL 2010 By Karu
//	var $FCF_SHIP_TO_FLAG;
//	var $FCF_BILL_TO_FLAG;
//	var $FCF_COUNTRY;
//	var $FCF_SUB_SBU;
//	var $FCF_PARTY_SITE_ID;
//	var $FCF_ERROR_CODE;
//	var $FCF_ERROR_DESC;
//	var $FCF_BATCH_ID;
//	var $FCF_ERP_UPDATE_ON;
//	var $FCF_CUSTOMER_NAME;



	function FUS_DEMO_LOC_DETAILS($FCF_FEASIBILITY_ID=null)
	{
		parent::DBObject("FUS_DEMO_LOC_DETAILS", array("FCF_FEASIBILITY_ID"));

		if (null != $FCF_FEASIBILITY_ID)
		{
			$this->FCF_FEASIBILITY_ID = $FCF_FEASIBILITY_ID;
			$result = $this->Load($this->FCF_FEASIBILITY_ID);
		}

		return $result;
	}

	function Load($FCF_FEASIBILITY_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCF_FEASIBILITY_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}


	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);


		if (!$success)	return false;

		$this->FCF_FEASIBILITY_ID = $insertedId;
		return $success;
	}

	
	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCF_FEASIBILITY_ID), $valuesArray, $rowsUpdated);
		//echo $result;
		//print_pre($result);
		if (!$result) return false;

		$this->Load($this->FCF_FEASIBILITY_ID);

		return $result;
	}


	function Delete($FCF_FEASIBILITY_ID=null)
	{
		if (null != $FCF_FEASIBILITY_ID)
		{
			$result = $this->DeleteByPK(array($FCF_FEASIBILITY_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = $value;
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array("FCF_FEASIBILITY_ID",
			"FCF_LOCATION",
			"FCF_CONT_NAME",
			"FCF_ADDRESS1",
			"FCF_ADDRESS2",
			"FCF_ADDRESS3",
			"FCF_CITY",			
			"FCF_REGION",
			"FCF_PIN",
			"FCF_EMAIL",
			"FCF_PHONE1",
			"FCF_PHONE2",
			"FCF_LOCALLOOP_TYPE",
			"FCF_LOCALLOOP_BW",
			"FCF_LOCALLOOP_BW_TYPE",
			"FCF_PORT_BW",
			"FCF_PORT_BW_TYPE",
			"FCF_FEASIBLITY_STUDY",
			"FCF_SPOKEN_NAME",
			"FCF_SPOKEN_CONTNO",
			"FCF_SPOKEN_DATE",
			"FCF_SERVICE_TYPE",
			"FCF_SERVICE_CATEGORY",
			"FCF_MEDIA_TYPE",
			"FCF_SERVICE_SUB_TYPE",
			"FCF_CREATED_BY",
			"FCF_CREATED_ON",
			"FCF_UPDATED_BY",
			"FCF_UPDATED_ON",
			"FCF_STATUS",
			"FCRC_ID",
			"FCF_PARTY_NUMBER",
			"FCF_DEMOSTART_DATE",
			"FCF_DEMOEND_DATE",
			"FCF_DEMOFINALEND_DATE",
			"FCF_REMARKS",
			"FCF_FLOW_STATUS",
			"FCF_LINK_ID",
			"FCF_HEADER_ID",
			"FCF_ORDER_NO", 
			"FCF_LINE_ID",
			"FCF_LINK_SPEED",
			"FCF_LINK_SPEED_UNIT",			
			"FCF_APP_REJ_ON",
		    "FCF_JUSTIFICATION",
			"FCF_DEMOFINALEND_DATE_STATUS",
		    "FCF_FLAG",
			"FCF_PROVISION_TYPE",
			"FCF_CUSTOMER_NAME",
			"FCF_SALESHEAD_NAME",
			"FCF_GROUP_NAME",
			"FCF_SALES_TYPE",
			"POC_ORDER",
			"RMARKS",
			"DELAY_ORDER_BOOKING",
			"FEASIBILITY_ID",
			"QUOTE_NO",
			"RF_TO_FIBER",
			"FIBER_TO_RF",
			"SIFY_INTRN_REQ",
			"PO_NUM"
			//"FCF_CUSTOMER_NO"
			//"FCF_ACTIVITY"

//			"FCF_STATE",
//			"FCF_PROVISION_TYPE",
//			"FCF_LINK_TYPE",
//			"FCF_OLD_LINKID",
//			"FCF_OLD_ADDRESS",
//			"FCF_INTERFACE_OUTPUT",
//			"FCF_PREFERRED_OPERATOR",			
//			"FCF_FIBER_DESIGN",
//			"FCF_GROUP_NAME",
//			"FCF_SIFYEND_ADDRESSA",
//			"FCF_SIFYEND_ADDRESSB",
//			"FCF_SIFYEND_STDA",
//			"FCF_SIFYEND_STDB",
//			"FCF_BSNL",
//			"FCF_FLOW_SOW_STATUS",
//			"FCF_FLOW_PMO_STATUS",
//			"FCF_ADDRESS_NAME", // NEW FIELD ADDRED 26 APRIL 2010 BY KARU
//			"FCF_SHIP_TO_FLAG",
//			"FCF_BILL_TO_FLAG",
//			"FCF_COUNTRY",
//			"FCF_SUB_SBU",
//			"FCF_PARTY_SITE_ID",
//			"FCF_ERROR_CODE",
//			"FCF_ERROR_DESC",
//			"FCF_BATCH_ID",
//			"FCF_ERP_UPDATE_ON",
//			"FCF_CUSTOMER_NAME",
			
			);
		}
	}

	function SetMemberValues($fieldValuesArray)
	{
		if (!empty($fieldValuesArray) > 0)
		{
			foreach ($fieldValuesArray as $field => $value)
			{
				$this->$field = $value;
			}
		}
	}

	function cntLoc($locName,$custId){ //cnt location (hub / Spoke);

		$sql = "select count(FCF_LOCATION) as CNT from FUS_DEMO_LOC_DETAILS where FCF_LOCATION ='".$locName."' AND FCRC_ID=$custId AND FCF_STATUS='Y'";
		$result = DB::ExecuteQuery($sql);
		return $result[0]['CNT'];
	}

	function LoadByFcrcId($fcrc_id= null)
	{

		if (null == $fcrc_id) return false;

		$query = "select * from ".$this->tableName." where ";

		$query .= " FCF_SERVICE_TYPE LIKE 'Site%' AND FCF_STATUS='Y' AND FCRC_ID = '".$fcrc_id."'";

		return DB::ExecuteQuery($query);


	}

	function LoadByExpFcrcId($fcrc_id= null)
	{

		if (null == $fcrc_id) return false;

		$query = "select * from ".$this->tableName." where ";

		$query .= " FCF_SERVICE_TYPE LIKE 'Express%' AND FCF_STATUS='Y' AND FCRC_ID = '".$fcrc_id."'";

		return DB::ExecuteQuery($query);


	}


	function ShowGroupRecord($email,$flowStatus='',$custName='',$regionId='',$demoID='')
	{
		//FCF_FLOW_STATUS = 50 or 54	

		$demo_id = ($demoID != '') ? " AND B.FCF_FEASIBILITY_ID='$demoID'" : "";
		
		$query="SELECT FCF_LOCALLOOP_TYPE,FCF_FEASIBILITY_ID, REPLACE(FCF_JUSTIFICATION,'^||^',',') AS FCF_JUSTIFICATION,FCF_PORT_BW || ' ' || FCF_PORT_BW_TYPE AS PORT_BW,FCF_ADDRESS1 || ',' || FCF_ADDRESS2 || ',' || FCF_ADDRESS3 AS ADDRESS,FCF_REMARKS,FCRC_CUST_NAME,FCF_CREATED_BY,to_char(FCF_CREATED_ON,'DD-MON-YY') AS FCF_CREATED_ON,FCF_CITY,to_char(FCF_DEMOSTART_DATE,'DD-MON-YY') AS FCF_DEMOSTART_DATE,to_char(FCF_DEMOEND_DATE,'DD-MON-YY') AS FCF_DEMOEND_DATE,FCF_DEMOFINALEND_DATE,FCF_DEMOFINALEND_DATE_STATUS FROM FUS_DEMO_CUST_DETAILS A, FUS_DEMO_LOC_DETAILS B WHERE B.FCF_STATUS = 'Y' ".$flowStatus." AND A.FCRC_ID = B.FCRC_ID AND B.FCF_REGION='".$regionId."' AND LOWER(A.FCRC_CUST_NAME) LIKE '".strtolower($custName)."%' $demo_id";	
		//echo $query;

		//$query="SELECT FCF_REMARKS,FCRC_CUST_NAME,FCF_CREATED_BY,FCF_ADDRESS1 || ',' || FCF_ADDRESS2 || ',' || FCF_ADDRESS3 AS ADDRESS, FCF_CREATED_ON,FCF_LOCATION,FCF_CITY,FCF_LOCALLOOP_TYPE,FCF_SERVICE_TYPE, FCF_FEASIBILITY_ID,FCF_DEMOSTART_DATE,FCF_DEMOEND_DATE FROM FUS_DEMO_CUST_DETAILS A, FUS_DEMO_LOC_DETAILS B WHERE B.FCF_STATUS = 'Y' ".$flowStatus." AND A.FCRC_ID = B.FCRC_ID AND B.FCF_REGION='".$regionId."' AND LOWER(A.FCRC_CUST_NAME) LIKE '".strtolower($custName)."%' AND B.FCF_FEASIBILITY_ID='414'";	

		return DB::ExecuteQuery($query);		


	}

	
	function ShowGroupRecordExt($email,$flowStatus='',$custName='',$regionId='',$demoID='')
	{

		$demo_id = ($demoID != '') ? " AND B.FCF_FEASIBILITY_ID='$demoID'" : "";

		$query="SELECT FCF_FEASIBILITY_ID,REPLACE(FCF_JUSTIFICATION,'^||^',',') AS FCF_JUSTIFICATION,FCF_PORT_BW || ' ' || FCF_PORT_BW_TYPE AS PORT_BW,FCF_REMARKS,FCRC_CUST_NAME,FCF_CREATED_BY,TO_CHAR(B.FCF_CREATED_ON,'MM/DD/YYYY') AS FCF_CREATED_ON,FCF_CITY,TO_CHAR(B.FCF_DEMOSTART_DATE,'MM/DD/YYYY') AS FCF_DEMOSTART_DATE,TO_CHAR(B.FCF_DEMOEND_DATE,'MM/DD/YYYY') AS FCF_DEMOEND_DATE,TO_CHAR(B.FCF_DEMOFINALEND_DATE,'MM/DD/YYYY') AS FCF_DEMOFINALEND_DATE,FCF_DEMOFINALEND_DATE_STATUS FROM FUS_DEMO_CUST_DETAILS A, FUS_DEMO_LOC_DETAILS B WHERE B.FCF_STATUS = 'Y' AND A.FCRC_ID = B.FCRC_ID AND B.FCF_REGION='".$regionId."' AND FCF_FLAG='L' AND B.FCF_FLOW_STATUS =55 AND B.FCF_DEMOFINALEND_DATE_STATUS ='Y' AND LOWER(A.FCRC_CUST_NAME) LIKE '".strtolower($custName)."%' $demo_id";

		return DB::ExecuteQuery($query);		
	}

	function VIEW_RESULT($link_id,$header_id){

		$query 		= "SELECT * FROM OLD_LINK_VIEW WHERE LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."'";
		$res = DB::ExecuteQuery($query);
	
		$arrS = array();		

		foreach ($res[0] as $akey => $aval) {

			$this->ConnlinkResult->{$akey} = (is_null($aval) ? "N/A" : $aval);
		}
		
		return 	$this->ConnlinkResult;
	}

	function getBWByFeasID($feasId){

		$query 		= "SELECT 
							A.*, B.FCF_FEASIBILITY_ID, B.FCF_LINK_ID, B.FCF_PORT_BW, B.FCF_REMARKS, B.FCF_PORT_BW_TYPE, TO_CHAR(B.FCF_DEMOSTART_DATE,'DD-MON-YYYY') FCF_DEMOSTART_DATE, 
							CASE 
								WHEN B.FCF_DEMOFINALEND_DATE_STATUS='A' THEN TO_CHAR(B.FCF_DEMOFINALEND_DATE,'DD-MON-YYYY') 
							ELSE 
								TO_CHAR(B.FCF_DEMOEND_DATE,'DD-MON-YYYY') 
					  	    END AS FCF_DEMOEND_DATE, 
							B.FCF_JUSTIFICATION, B.FCF_DEMOFINALEND_DATE_STATUS, B.FCF_CREATED_BY
					   FROM 
						   OLD_LINK_VIEW A,  FUS_DEMO_LOC_DETAILS B  
					   WHERE 
						    A.LINK_ID = B.FCF_LINK_ID AND A.HEADER_ID = B.FCF_HEADER_ID AND B.FCF_STATUS = 'Y' AND B.FCF_FLAG='B' AND B.FCF_FEASIBILITY_ID=".$feasId;
		return $res = DB::ExecuteQuery($query);

	}
	
	function getBandwidthRecords($email,$flowStatus='',$custName='',$regionId='', $linkID='')
	{		
		($custName != '') ? $cust_name = " AND UPPER(A.CUSTOMER_NAME) LIKE '".strtoupper($custName)."%'" : $cust_name = '';
		($regionId != '') ? $regionID = " AND B.FCF_REGION ='".trim($regionId)."'" : $regionID = '';

		if($flowStatus == 'Y')
			$flowStatus = " AND B.FCF_FLOW_STATUS >=55 AND B.FCF_DEMOFINALEND_DATE_STATUS ='Y'";
		else
			($flowStatus != '') ? $flowStatus = "AND B.FCF_FLOW_STATUS =".$flowStatus : $flowStatus = '';

		($linkID != '') ? $link_id = " AND B.FCF_FEASIBILITY_ID ='".trim($linkID)."'" : $link_id = '';

		$query="SELECT B.FCF_FEASIBILITY_ID, B.FCF_LINK_ID, B.FCF_PORT_BW, B.FCF_REMARKS, B.FCF_PORT_BW || ' ' || B.FCF_PORT_BW_TYPE AS PORT_BW, A.CUSTOMER_ADDRESS, A.CITY, A.HEADER_ID, A.LINE_ID,A.ORDER_NO,A.LINK_ID, A.CUSTOMER_NAME,A.CUSTOMER_NO,".
		" A.LINK_SPEED ||' '||INITCAP(A.LINK_SPEED_UNIT) AS CURRENT_PORT_BW,".
		" TO_CHAR(B.FCF_DEMOSTART_DATE,'DD/MM/YYYY') AS FCF_DEMOSTART_DATE, TO_CHAR(B.FCF_DEMOEND_DATE,'DD/MM/YYYY') AS FCF_DEMOEND_DATE,  TO_CHAR(B.FCF_DEMOFINALEND_DATE,'DD/MM/YYYY') AS FCF_DEMOFINALEND_DATE, REPLACE(B.FCF_JUSTIFICATION,'^||^',',') AS FCF_JUSTIFICATION, B.FCF_DEMOFINALEND_DATE_STATUS, B.FCF_CREATED_BY, TO_CHAR( B.FCF_CREATED_ON,'DD/MM/YYYY')  AS FCF_CREATED_ON, FCF_LOCALLOOP_TYPE, A.OPG_FORM_CONTEXT AS SERVICE_TYPE".
		" FROM OLD_LINK_VIEW A, FUS_DEMO_LOC_DETAILS B".
		" WHERE A.LINK_ID = B.FCF_LINK_ID".
		" AND A.HEADER_ID = B.FCF_HEADER_ID".
		" AND B.FCF_STATUS = 'Y' AND B.FCF_FLAG='B'".
		"$cust_name".
		"$link_id".
		"$flowStatus".
		"$regionID";	
		//echo $query; exit;
		return DB::ExecuteQuery($query);
	}
		
}
?>