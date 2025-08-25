<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : K.SATHISH KUMAR
# DATE	       : OCT 06th, 2011
# DESCRIPTION  : SSN_LOCATION_MASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class SSN_LOCATION_MASTER extends DBObject
{

	public $LOC_ID;
	public $LOCATION;
	public $COUNTRY;
	public $REGION;
	public $MAPPED;


	function SSN_LOCATION_MASTER($LOC_ID=null)
	{
		parent::DBObject("SSN_LOCATION_MASTER", array("LOC_ID"));

		if (null != $LOC_ID)
		{
			$this->LOC_ID = $LOC_ID;
			$result = $this->Load($this->LOC_ID);
		}

		return $result;
	}

	function Load($LOC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($LOC_ID)))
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

		$result = $this->UpdateByPK(array($this->LOC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->LOC_ID);

		return $result;
	}

	function Delete($LOC_ID=null)
	{
		if (null != $LOC_ID)
		{
			$result = $this->DeleteByPK(array($LOC_ID),$rowsDeleted);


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
			$this->fieldsArray = array("LOC_ID",
						"LOCATION",
						"COUNTRY",
						"REGION",
						"MAPPED"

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