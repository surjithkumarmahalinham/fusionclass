<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 19 2009
# DESCRIPTION  : FUS_SUBMODULE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_SUBMODULE extends DBObject
{ 

	
	var $FSM_SMID;
	var $FSM_SMNAME;
	var $FSM_SMMODULE_ID;
	var $FSM_SMCREATED_BY;
	var $FSM_SMCREATED_ON;
	var $FSM_SMMODIFIED_BY;
	var $FSM_SMMODIFIED_ON;
	var $FSM_SMSTATUS;
	var $FMM_MID;
	var $FSM_SMPAGE_NAME;
 

	function FUS_SUBMODULE($FSM_SMID=null)
	{
		parent::DBObject("FUS_SUBMODULE", array("FSM_SMID"));

		if (null != $FSM_SMID)
		{
			$this->FSM_SMID = $FSM_SMID;
			$result = $this->Load($this->FSM_SMID);
		}

		return $result;
	}

	function Load($FSM_SMID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSM_SMID)))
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
		//		$this->FSM_SMID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FSM_SMID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FSM_SMID);

		return $result;
	}


	function Delete($FSM_SMID=null)
	{
		if (null != $FSM_SMID)
		{
			$result = $this->DeleteByPK(array($FSM_SMID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FSM_SMID",
										"FSM_SMNAME",
										"FSM_SMMODULE_ID",
										"FSM_SMCREATED_BY",
										"FSM_SMCREATED_ON",
										"FSM_SMMODIFIED_BY",
										"FSM_SMMODIFIED_ON",
										"FSM_SMSTATUS",
										"FMM_MID",
										"FSM_SMPAGE_NAME");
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