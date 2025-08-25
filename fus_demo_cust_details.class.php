<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R.VETRITHILAGAM
# DATE		   : April 11th, 2011
# DESCRIPTION  : FUS_DEMO_CUST_DETAILS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_CUST_DETAILS extends DBObject
{

	var $FCRC_ID;
	var $FCRC_REQ_NAME;
	var $FCRC_REQ_DATE;
	var $FCRC_REQ_CONTNO;
	var $FCRC_REQ_EMAIL;
	var $FCRC_REQ_REGION;
	var $FCRC_CUST_NAME;
	var $FCRC_CUST_ID;
	var $FCRC_COMP_DESC;
	var $FCRC_CUST_ADDR;
	var $FCRC_CUST_REGION;
	var $FCRC_CUST_MUL_LOC;
	var $FCRC_CUST_SPOKE_NO;
	var $FCRC_CUST_HUB_NO;
	var $FCRC_SALES_REMARK;
	var $FCRC_CUST_CREATED_BY;
	var $FCRC_CUST_CREATE_ON;
	var $FCRC_CUST_UPDATE_BY;
	var $FCRC_CUST_UPDATE_ON;
	var $FCRC_CUST_STATUS; 

	var $POC_ORDER;
	var $RMARKS;
	var $DELAY_ORDER_BOOKING;
	var $RF_TO_FIBER;
	var $FIBER_TO_RF;
	var $SIFY_INTRN_REQ;
	var $FEASIBILITY_ID;
	var $QUOTE_NO;
	var $PO_NUM;
	

	// SOW VERIFICATION REMARKS
	var $FCRC_SOW_SALES_REMARK;

	// PMO STATUS & REQUIRED FIELD



	function FUS_DEMO_CUST_DETAILS($FCRC_ID=null)
	{
		parent::DBObject("FUS_DEMO_CUST_DETAILS", array("FCRC_ID"));

		if (null != $FCRC_ID)
		{
			$this->FCRC_ID = $FCRC_ID;
			$result = $this->Load($this->FCRC_ID);
		}

		return $result;
	}

	function Load($FCRC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCRC_ID)))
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

		//		$this->FCRC_ID = $insertedId;
		return $insertedId;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCRC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCRC_ID);

		return $result;
	}


	function Delete($FCRC_ID=null)
	{
		if (null != $FCRC_ID)
		{
			$result = $this->DeleteByPK(array($FCRC_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCRC_ID",
			"FCRC_REQ_NAME",
			"FCRC_REQ_DATE",
			"FCRC_REQ_CONTNO",
			"FCRC_REQ_EMAIL",
			"FCRC_REQ_REGION",
			"FCRC_CUST_NAME",
			"FCRC_CUST_ID",
			"FCRC_COMP_DESC",
			"FCRC_CUST_ADDR",
			"FCRC_CUST_REGION",
			"FCRC_CUST_MUL_LOC",
			"FCRC_CUST_SPOKE_NO",
			"FCRC_CUST_HUB_NO",
			"FCRC_SALES_REMARK",
			"FCRC_CUST_CREATED_BY",
			"FCRC_CUST_CREATE_ON",
			"FCRC_CUST_UPDATE_BY",
			"FCRC_CUST_UPDATE_ON",
			"FCRC_SOW_SALES_REMARK",
			"FCRC_CUST_STATUS",
			"POC_ORDER",
			"RMARKS",
			"DELAY_ORDER_BOOKING",
			"RF_TO_FIBER",
			"FIBER_TO_RF",
			"SIFY_INTRN_REQ",
			"RF_TO_FIBER",
			"FEASIBILITY_ID",
			"QUOTE_NO",
			"PO_NUM"
					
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

	function cntCustName($CustName){ //cnt customer name

		if($CustName == '') return 0;

		$sql = "select COUNT(FCRC_CUST_NAME) as CNT from FUS_DEMO_CUST_DETAILS  WHERE TRIM(FCRC_CUST_NAME) = '".trim($CustName)."'";
		$result = DB::ExecuteQuery($sql);
		return $result[0]['CNT'];
	}

	function LoadByfcrcID($fcrcid)
	{

		$query = "select a.*, b.* from FUS_DEMO_CUST_DETAILS a,  FUS_CONN_SERVICE_CUST b  WHERE a.FCRC_ID=b.FCRC_ID and a.FCRC_ID='".$fcrcid."'";

		$res = DB::ExecuteQuery($query);

		foreach ($res[0] as $akey => $aval)
		{

			$this->custResult->{$akey} = $aval;
		}

		return $this->custResult;


	}
	
	function validCustID($CustID,$userID){ //cnt customer name

		if($CustID == '') return false;

		$sql = "select FCRC_CUST_ID,FCRC_ID from FUS_DEMO_CUST_DETAILS WHERE FCRC_CUST_ID= '".trim($CustID)."' AND LOWER(FCRC_CUST_CREATED_BY) ='".strtolower($userID)."'";
		$result = DB::ExecuteQuery($sql);
		return $result;
	}


}
?>