<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 22-NOV-2011
# DESCRIPTION  : FUS_HOSTING_SLA CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_HOSTING_SLA extends DBObject
{


	var $FHS_ID;
	var $FHS_CUST_NAME;
	var $FHS_STREET_NO;
	var $FHS_CITY;
	var $FHS_PINCODE;
	var $FHS_DATA_CENTER;
	var $FHS_CUST_BUSINESS;
	var $FHS_EFF_FROM;
	var $FHS_VALIDITY;
	var $FHS_COM_SCHE2;
	var $FHS_HSA_PREPARE_NAME;
	var $FHS_HSA_PREPARE_EMAIL;
	var $FHS_SIFY_NAME_AUTH;
	var $FHS_SIFY_DIS_AUTH;
	var $FHS_CUST_NAME_AUTH;
	var $FHS_CUST_DIS_AUTH;
	var $FHS_SALES_CREATED_BY;
	var $FHS_SALES_CREATED_ON;
	var $FHS_OPG_APPROVED_BY;
	var $FHS_OPG_APPROVED_ON;
	var $FHS_APPROVE_STATUS;
	var $FHS_APP_REJ_CMT;
	var $FHS_RESUBMIT_CMT;
	var $FHS_CUSTOMER_TYPE;
	var $FHS_SIGNED_SLA_FILENAME;
	var $FHS_SLA_UPLOAD_TYPE;
	var $FHS_SLA_UPLOADED_BY;
	var $FHS_MSA_UPLOADED_BY;


	function FUS_HOSTING_SLA($FHS_ID=null)
	{
		parent::DBObject("FUS_HOSTING_SLA", array("FHS_ID"));

		if (null != $FHS_ID)
		{
			$this->FHS_ID = $FHS_ID;
			$result = $this->Load($this->FHS_ID);
		}

		return $result;
	}

	function Load($FHS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FHS_ID)))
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

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FHS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FHS_ID);

		return $result;
	}


	function Delete($FHS_ID=null)
	{
		if (null != $FHS_ID)
		{
			$result = $this->DeleteByPK(array($FHS_ID),$rowsDeleted);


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
			$this->fieldsArray = array(
				"FHS_ID",
				"FHS_CUST_NAME",
				"FHS_STREET_NO",
				"FHS_CITY",
				"FHS_PINCODE",
				"FHS_DATA_CENTER",
				"FHS_CUST_BUSINESS",
				"FHS_EFF_FROM",
				"FHS_VALIDITY",
				"FHS_COM_SCHE2",
				"FHS_HSA_PREPARE_NAME",
				"FHS_HSA_PREPARE_EMAIL",
				"FHS_SIFY_NAME_AUTH",
				"FHS_SIFY_DIS_AUTH",
				"FHS_CUST_NAME_AUTH",
				"FHS_CUST_DIS_AUTH",
				"FHS_SALES_CREATED_BY",
				"FHS_SALES_CREATED_ON",
				"FHS_OPG_APPROVED_BY",
				"FHS_OPG_APPROVED_ON",
				"FHS_APPROVE_STATUS",
				"FHS_APP_REJ_CMT",
				"FHS_CUSTOMER_TYPE",
				"FHS_SIGNED_SLA_FILENAME",
				"FHS_SLA_UPLOAD_TYPE",
				"FHS_SLA_UPLOADED_BY",
				"FHS_MSA_UPLOADED_BY",
				"FHS_RESUBMIT_CMT"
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
	function viewSlaFiles($FHS_ID=null){
		$query = "select FHS_SIGNED_SLA_FILENAME from fus_hosting_sla where FHS_ID = '".$FHS_ID."'";		
		$viewfiles =  DB::ExecuteQuery($query);
		//print_pre($viewfiles);exit;
		return $viewfiles;
	}
}
?>