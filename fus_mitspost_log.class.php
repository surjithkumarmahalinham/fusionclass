<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SATHISH KUMAR K
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_LOG extends DBObject
{
		VAR $FML_ID;                    
		VAR $FMI_ORDER_NO;                  
		VAR $FML_TEAM;
		VAR $FML_USER_NAME;                
		VAR $FML_START_DATE;                     
		VAR $FML_END_DATE;               
		VAR $FML_ACTIVE_STATUS;            

	function FUS_MITSPOST_LOG($FML_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_LOG", array("FML_ID"));

		if (null != $FML_ID)
		{
			$this->FML_ID = $FML_ID;
			$result = $this->Load($this->FML_ID);
		}

		return $result;
	}

	function Load($FML_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FML_ID)))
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

		$result = $this->UpdateByPK(array($this->FML_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FML_ID);

		return $result;
	}


	function Delete($FML_ID=null)
	{
		if (null != $FML_ID)
		{
			$result = $this->DeleteByPK(array($FML_ID),$rowsDeleted);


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
				"FML_ID",
				"FMI_ORDER_NO",
				"FML_TEAM",
				"FML_USER_NAME",
				"FML_START_DATE",
				"FML_END_DATE",
				"FML_ACTIVE_STATUS"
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
