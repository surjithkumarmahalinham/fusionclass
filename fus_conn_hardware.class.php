<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.Vijayanand
# DATE		   : FRIDAY, November 19th 2009
# DESCRIPTION  : FUS_CONN_HARDWARE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_HARDWARE extends DBObject
{

	var $FCH_ID;
	var $FCH_MODEL;
	var $FCH_MAKE;
	var $FCRC_ID;

	function FUS_CONN_HARDWARE($FCH_ID=null)
	{
		parent::DBObject("FUS_CONN_HARDWARE", array("FCH_ID"));

		if (null != $FCH_ID)
		{
			$this->FCH_ID = $FCH_ID;
			$result = $this->Load($this->FCH_ID);
		}

		return $result;
	}

	function Load($FCH_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCH_ID)))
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
		//		$this->FCH_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCH_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCH_ID);

		return $result;
	}


	function Delete($FCH_ID=null)
	{
		if (null != $FCH_ID)
		{
			$result = $this->DeleteByPK(array($FCH_ID),$rowsDeleted);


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
			$this->fieldsArray =  array("FCH_ID",
			"FCH_MODEL",
			"FCH_MAKE",
			"FCRC_ID");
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
	function LoadByFcrcId($fcrc_id= null)
	{
		if (null == $fcrc_id) return false;

		$query = "select * from ".$this->tableName." where ";

		$query .= " FCRC_ID = '".$fcrc_id."'";

		return DB::ExecuteQuery($query);


	}

	function LoadByhardDet($fcrcID)
	{

		$query = "SELECT * FROM FUS_CONN_HARDWARE WHERE FCRC_ID='".$fcrcID."'";

		return DB::ExecuteQuery($query);


	}


}
?>