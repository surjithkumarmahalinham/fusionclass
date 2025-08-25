<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : FUS_CONN_CUSTSOW_GEN CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_CUSTSOW_GEN extends DBObject
{

	var  $FCSG_SOW_ID;
	var  $FCSG_CUSTOMER_NAME;
	var  $FCSG_SOW_REMARKS;
	var  $FCSG_CREATED_BY;
	var  $FCSG_CREATED_ON;
	var  $FCRC_ID;
	//PMO
	var  $FCSG_TECHNICAL_REQ;
	var  $FCSG_TECHNICAL_PMO;
	var  $FCSG_PMO_REMARKS;
	var  $FCSG_PMO_CREATED_BY;
	var  $FCSG_PMO_CREATED_ON;
	var  $FCSG_FLOW_STATUS;
	//OPG
	var $FCSG_COMMERCIAL_REQ;
	var $FCSG_OPG_REMARKS;
	var $FCSG_OPG_CREATED_BY;
	var $FCSG_OPG_CREATED_ON;

	//SALES HEAD
	var $FCSG_SH_REMARKS;
	var $FCSG_SH_CREATED_BY;
	var $FCSG_SH_CREATED_ON;

	//TECH HEAD
	var $FCSG_TH_REMARKS;
	var $FCSG_TH_CREATED_BY;
	var $FCSG_TH_CREATED_ON;
	//TECH HEAD
	var $FCSG_BH_REMARKS;
	var $FCSG_BH_CREATED_BY;
	var $FCSG_BH_CREATED_ON;


	function FUS_CONN_CUSTSOW_GEN($FCSG_SOW_ID=null)
	{
		parent::DBObject("FUS_CONN_CUSTSOW_GEN", array("FCSG_SOW_ID"));

		if (null != $FCSG_SOW_ID)
		{
			$this->FCSG_SOW_ID = $FCSG_SOW_ID;
			$result = $this->Load($this->FCSG_SOW_ID);
		}

		return $result;
	}

	function Load($FCSG_SOW_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCSG_SOW_ID)))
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
		//
		//		$this->FCSG_SOW_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCSG_SOW_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCSG_SOW_ID);

		return $result;
	}


	function Delete($FCSG_SOW_ID=null)
	{
		if (null != $FCSG_SOW_ID)
		{
			$result = $this->DeleteByPK(array($FCSG_SOW_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCSG_SOW_ID",
			"FCSG_CUSTOMER_NAME",
			"FCSG_SOW_REMARKS",
			"FCSG_CREATED_BY",
			"FCSG_CREATED_ON",
			"FCRC_ID",
			"FCSG_TECHNICAL_REQ",//PMO
			"FCSG_TECHNICAL_PMO",
			"FCSG_PMO_REMARKS",
			"FCSG_PMO_CREATED_BY",
			"FCSG_PMO_CREATED_ON",
			"FCSG_COMMERCIAL_REQ",
			"FCSG_OPG_REMARKS",//OPG
			"FCSG_OPG_CREATED_BY",
			"FCSG_OPG_CREATED_ON",
			"FCSG_SH_REMARKS",//SALES HEAD
			"FCSG_SH_CREATED_BY",
			"FCSG_SH_CREATED_ON",
			"FCSG_TH_REMARKS",//TECH HEAD
			"FCSG_TH_CREATED_BY",
			"FCSG_TH_CREATED_ON",
			"FCSG_BH_REMARKS",//BUSINESS HEAD
			"FCSG_BH_CREATED_BY",
			"FCSG_BH_CREATED_ON",
			"FCSG_FLOW_STATUS"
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
}
?>