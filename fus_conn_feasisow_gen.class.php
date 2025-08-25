<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : FUS_CONN_FEASISOW_GEN CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_FEASISOW_GEN extends DBObject
{

	var  $FCFSG_ID;
	var  $FCSG_SOW_ID;
	var  $FCF_FEASIBILITY_ID;

	function FUS_CONN_FEASISOW_GEN($FCFSG_ID=null)
	{
		parent::DBObject("FUS_CONN_FEASISOW_GEN", array("FCFSG_ID"));

		if (null != $FCFSG_ID)
		{
			$this->FCFSG_ID = $FCFSG_ID;
			$result = $this->Load($this->FCFSG_ID);
		}

		return $result;
	}

	function Load($FCFSG_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCFSG_ID)))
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
		//		$this->FCFSG_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCFSG_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCFSG_ID);

		return $result;
	}


	function Delete($FCFSG_ID=null)
	{
		if (null != $FCFSG_ID)
		{
			$result = $this->DeleteByPK(array($FCFSG_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCFSG_ID",
			"FCSG_SOW_ID",
			"FCF_FEASIBILITY_ID");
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
	
	
	function showPMOedit($sowId){
		
		$query = "SELECT * FROM  FUS_CONN_FEASIBILITY A , FUS_CONN_FEASISOW_GEN B WHERE A.FCF_FEASIBILITY_ID = B.FCF_FEASIBILITY_ID AND FCSG_SOW_ID ='".$sowId."'";
		
		$res = DB::ExecuteQuery($query);
		
		return $res;
	}
	
	
}
?>