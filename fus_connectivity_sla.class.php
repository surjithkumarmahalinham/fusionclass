<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA.R
# DATE		   : NOV 25 2011
# DESCRIPTION  : FUS_CONNECTIVITY_SLA CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
/**
		 * Class related to connectivity SLA (ES) related operations
*/
class FUS_CONNECTIVITY_SLA extends DBObject
{
	/**
		 * Primary id of this class
	*/
	var $FCS_ID;
	/**
		 * Date of the connectivity sla
	*/
	var $FCS_SLA_EFFECT_DATE ;
	/**
		 * Data type of the site connect in SLA
	*/
	var $FCS_SITE_DATA_TYPE;
	/**
		 * SLA Type of the site connect in SLA
	*/
	var $FCS_SITE_SLA_TYPE;
	/**
		 * Class of the express connect in SLA
	*/
	var $FCS_EXPRESS_CONNECT_CLASS;
	/**
		 * Service bandwidth speed of the express connect in SLA
	*/
	var $FCS_EXPRESS_SERVICE_BW_SPEED;
	/**
		 * Service bandwidth unit of the express connect in SLA
	*/
	var $FCS_EXPRESS_SERVICE_BW_UNIT;
	/**
		 * Name of the SLA customer name
	*/
	var $FCS_CUSTOMER_NAME;
	/**
		 * Door number and Street of the SLA customer
	*/
	var $FCS_NO_STREET;
	/**
		 * Area and City of the SLA customer
	*/
	var $FCS_AREA_CITY;
	/**
		 * Pincode of the SLA customer area
	*/
	var $FCS_PINCODE;
	/**
		 * Name of the SLA prepared by (both express and site connect)
	*/
	var $FCS_SLA_NAME;
	/**
		 * Email of the SLA prepared by (both express and site connect)
	*/
	var $FCS_SLA_EMAIL;
	/**
		 * Name of the Authorized sify signatory  
	*/
	var $FCS_SIGN_INFO_NAME_SIFY;
	/**
		 * Designation of the Authorized sify signatory  
	*/
	var $FCS_SIGN_INFO_DESI_SIFY;
	/**
		 * Name of the Authorized customer signatory  
	*/
	var $FCS_SIGN_INFO_NAME_CUSTOMER;
	/**
		 * Designation of the Authorized customer signatory  
	*/
	var $FCS_SIGN_INFO_DESI_CUSTOMER;
	/**
		 * To differentiate the site and express connect in SLA 
	*/
	var $FCS_FLAG;
	/**
		 * Name of the SLA created (by sales)
	*/
	var $FCS_SALES_CREATED_BY;
	/**
		 * Date of the SLA created (by sales)
	*/
	var $FCS_SALES_CREATED_ON;
	/**
		 * Name of the SLA approved (by OPG)
	*/
	var $FCS_OPG_APPROVED_BY;
	/**
		 * Date of the SLA approved (by OPG)
	*/
	var $FCS_OPG_APPROVED_ON;
	/**
		 * Status of the SLA
	*/
	var $FCS_SLA_FLOW_STATUS;
	/**
		 * Type of the SLA customer 
	*/
	var $FCS_CUSTOMER_TYPE;
	/**
		 * Name of the file name
	*/
	var $FCS_SIGNED_SLA_FILENAME; 
	/**
		 * Remarks of the SLA
	*/
	var $FCS_REMARKS;
	/**
		 * Name of the SLA Uploaded
	*/
	var $FCS_SLA_UPLOADED_BY;
	

	function FUS_CONNECTIVITY_SLA($FCS_ID=null)
	{
		parent::DBObject("FUS_CONNECTIVITY_SLA", array("FCS_ID"));

		if (null != $FCS_ID)
		{
			$this->FCS_ID = $FCS_ID;
			$result = $this->Load($this->FCS_ID);
		}

		return $result;
	}

	function Load($FCS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCS_ID)))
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
		//		if (!$success)	return false;		
		//		$this->FCIW_ID = $insertedId;
		return $success;
	}

	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCS_ID);

		return $result;
	}


	function Delete($FCS_ID=null)
	{
		if (null != $FCS_ID)
		{
			$result = $this->DeleteByPK(array($FCS_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCS_ID",
			"FCS_SLA_EFFECT_DATE",
			"FCS_SITE_DATA_TYPE",
			"FCS_SITE_SLA_TYPE",
			"FCS_EXPRESS_CONNECT_CLASS",
			"FCS_EXPRESS_SERVICE_BW_SPEED",
			"FCS_EXPRESS_SERVICE_BW_UNIT",
			"FCS_CUSTOMER_NAME",
			"FCS_NO_STREET",
			"FCS_AREA_CITY",
			"FCS_PINCODE",
			"FCS_SLA_NAME",
			"FCS_SLA_EMAIL",
			"FCS_SIGN_INFO_NAME_SIFY",
			"FCS_SIGN_INFO_DESI_SIFY",
			"FCS_SIGN_INFO_NAME_CUSTOMER",
			"FCS_SIGN_INFO_DESI_CUSTOMER",
			"FCS_FLAG",
			"FCS_SALES_CREATED_BY",
			"FCS_SALES_CREATED_ON",
			"FCS_OPG_APPROVED_BY",
			"FCS_OPG_APPROVED_ON",
			"FCS_SLA_FLOW_STATUS",			
			"FCS_CUSTOMER_TYPE",
			"FCS_SIGNED_SLA_FILENAME",
			"FCS_SLA_UPLOADED_BY",
			"FCS_REMARKS"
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
	function viewSlaFiles($FCS_ID=null){
		$query = "select FCS_SIGNED_SLA_FILENAME from fus_connectivity_sla where FCS_ID = '".$FCS_ID."'";		
		$viewfiles =  DB::ExecuteQuery($query);
		//print_pre($viewfiles);exit;
		return $viewfiles;
	}

}
?>