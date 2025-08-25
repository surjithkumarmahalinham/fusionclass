<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE		   : WEDNESDAY, December 01 2010
# DESCRIPTION  : FUS_DEMO_IMPL_3GDATACARD CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_IMPL_3GDATACARD extends DBObject
{
	public $FCI3G_ID;
	public $FCI3G_PRO_NAME;
	public $FCI3G_ME_ID;
	public $FCI3G_USER_NAME;
	public $FCI3G_PASS;
	public $FCI3G_VRF;
	public $FCI3G_DCARD;
	public $FCI3G_REMARKS;
	public $FCI3G_CREATED_BY;
	public $FCI3G_CREATED_ON;
	public $FCI3G_MODIFIED_BY;
	public $FCI3G_MODIFIED_ON;
	public $FCI3G_FLOW_STATUS;
	public $FCI3G_ACTIVE_STATUS;
	public $FCI_ID;

	function __construct($FCI3G_ID=null)
	{
		parent::DBObject("FUS_DEMO_IMPL_3GDATACARD", array("FCI3G_ID"));

		if (null != $FCI3G_ID)
		{
			$this->FCI3G_ID = $FCI3G_ID;
			$result = $this->Load($this->FCI3G_ID);
		}

		return $result;
	}

	function Load($FCI3G_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCI3G_ID)))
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
		//		$this->FCI3G_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCI3G_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCI3G_ID);

		return $result;
	}


	function Delete($FCI3G_ID=null)
	{
		if (null != $FCI3G_ID)
		{
			$result = $this->DeleteByPK(array($FCI3G_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCI3G_ID",
			"FCI3G_PRO_NAME",
			"FCI3G_ME_ID",
			"FCI3G_USER_NAME",
			"FCI3G_PASS",
			"FCI3G_VRF",
			"FCI3G_DCARD",
			"FCI3G_REMARKS",
			"FCI3G_CREATED_BY",
			"FCI3G_CREATED_ON",
			"FCI3G_MODIFIED_BY",
			"FCI3G_MODIFIED_ON",
			"FCI3G_FLOW_STATUS",
			"FCI3G_ACTIVE_STATUS",
			"FCI_ID");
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