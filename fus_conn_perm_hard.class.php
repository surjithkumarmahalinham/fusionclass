<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R.Vetrithilagam
# DATE		   : 16/2/2010
# DESCRIPTION  : FUS_CONN_PERM_HARD CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_CONN_PERM_HARD extends DBObject
{

	var $FCPH_ID;
	var $FCPH_UNIT;
	var $FCPH_MAKE;
	var $FCPH_MODEL;
	var $FCPD_ID;

	function FUS_CONN_PERM_HARD($FCPH_ID=null)
	{
		parent::DBObject("FUS_CONN_PERM_HARD", array("FCPH_ID"));

		if (null != $FCPH_ID)
		{
			$this->FCPH_ID = $FCPH_ID;
			$result = $this->Load($this->FCPH_ID);
		}

		return $result;
	}

	function Load($FCPH_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPH_ID)))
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
		//		$this->FCPH_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCPH_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCPH_ID);

		return $result;
	}


	function Delete($FCPH_ID=null)
	{
		if (null != $FCPH_ID)
		{
			$result = $this->DeleteByPK(array($FCPH_ID),$rowsDeleted);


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
			$this->fieldsArray =  array("FCPH_ID",
			"FCPH_UNIT",
			"FCPH_MAKE",
			"FCPH_MODEL",
			"FCPD_ID");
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
	
	function LoadByPermHard($fcpdID)
	{

		$query = "SELECT * FROM FUS_CONN_PERM_HARD WHERE FCPD_ID='".$fcpdID."'";

		return DB::ExecuteQuery($query);

	}


}
?>