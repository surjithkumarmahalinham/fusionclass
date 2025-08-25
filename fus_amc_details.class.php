<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Balaji.K
# DATE		   : MONDAY, MAY 20 2013
# DESCRIPTION  : FUS_AMC_DETAILS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_AMC_DETAILS extends DBObject
{
	public $FAD_ID;
	public $FAD_CUST_NAME;
	public $FAD_PROD_CATEGORY;
	public $FAD_SUPPORT_TYPE;
	public $FAD_PRD_SUPPORT_NO;
	public $FAD_START_DATE;
	public $FAD_END_DATE;
	public $FAD_VENDOR;
	public $FAD_ACTIVE_STATUS;
	public $LAST_UPDATED_BY;
	public $LAST_UPDATED_DATE;

	function __construct($FAD_ID=null)
	{
		parent::DBObject("FUS_AMC_DETAILS", array("FAD_ID"));
		$result = null;
		if (null != $FAD_ID)
		{
			$this->FAD_ID = $FAD_ID;
			$result = $this->Load($this->FAD_ID);
		}

		return $result;
	}

	function Load($FAD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FAD_ID)))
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
		return array($success, $insertedId);
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FAD_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FAD_ID);

		return $result;
	}


	function Delete($FAD_ID=null)
	{
		if (null != $FAD_ID)
		{
			$result = $this->DeleteByPK(array($FAD_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FAD_ID",
			"FAD_CUST_NAME",
			"FAD_PROD_CATEGORY",
			"FAD_SUPPORT_TYPE",
			"FAD_PRD_SUPPORT_NO",
			"FAD_START_DATE",
			"FAD_END_DATE",
			"FAD_VENDOR",
			"FAD_ACTIVE_STATUS",
			"LAST_UPDATED_BY",
			"LAST_UPDATED_DATE"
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