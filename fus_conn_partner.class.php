<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : K.SATHISH KUMAR
# DATE		   : January 18th, 2012
# DESCRIPTION  : FUS_CONN_PARTNER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_PARTNER extends DBObject
{
	public $FCP_ID;
	public $FCP_ORD_REF_NO;
	public $FCP_FEA_PRIOIR;
	public $FCP_CUST_NAME;
	public $FCP_CUST_ADDR;
	public $FCP_CITY;
	public $FCP_INTERFACE_REQ;
	public $FCP_CUST_CONT_NAME;
	public $FCP_CUST_CONT_NO;
	public $FCP_CUST_SEC_CONT_NO;
	public $FCP_PROJ_MANAGER_NAME;
	public $FCP_PROJ_MANAGER_NO;
	public $FCP_BANDWIDTH_SPEED;
	public $FCP_BANDWIDTH_TYPE;
	public $FCP_REMARKS;
	public $FCP_CREATED_ON;
	public $FCP_CREATED_BY;
	public $FCP_MODIFIED_ON;
	public $FCP_MODIFIED_BY;
	public $FCP_FLOW_STATUS;
	public $FCP_ACTIVE_STATUS;
	public $FCP_REQ_RAISED_DATE;
	public $FCP_REJECTED_DATE;
	public $FCP_REJECTED_REMARKS;
	public $FCRC_ID;
	public $FCRC_NAME;
	

	function __construct($FCP_ID=null)
	{
		parent::DBObject("FUS_CONN_PARTNER", array("FCP_ID"));

		if (null != $FCP_ID)
		{
			$this->FCP_ID = $FCP_ID;
			$result = $this->Load($this->FCP_ID);
		}

		return $result;
	}

	function Load($FCP_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCP_ID)))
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
		//		$this->FCP_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCP_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCP_ID);

		return $result;
	}


	function Delete($FCP_ID=null)
	{
		if (null != $FCP_ID)
		{
			$result = $this->DeleteByPK(array($FCP_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCP_ID",
			"FCP_ORD_REF_NO",
			"FCP_FEA_PRIOIR",
			"FCP_CUST_NAME",
			"FCP_CUST_ADDR",
			"FCP_CITY",
			"FCP_INTERFACE_REQ",
			"FCP_CUST_CONT_NAME",
			"FCP_CUST_CONT_NO",
			"FCP_CUST_SEC_CONT_NO",
			"FCP_PROJ_MANAGER_NAME",
			"FCP_PROJ_MANAGER_NO",
			"FCP_BANDWIDTH_SPEED",
			"FCP_BANDWIDTH_TYPE",
			"FCP_REMARKS",
			"FCP_CREATED_ON",
			"FCP_CREATED_BY",
			"FCP_MODIFIED_ON",
			"FCP_MODIFIED_BY",
			"FCP_FLOW_STATUS",
			"FCP_ACTIVE_STATUS",
			"FCP_REQ_RAISED_DATE",
			"FCP_REJECTED_DATE",
			"FCP_REJECTED_REMARKS",
			"FCRC_ID",
			"FCRC_NAME");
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