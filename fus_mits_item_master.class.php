<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : April 18 2012
# DESCRIPTION  : FUS_MITS_ITEM_MASTER
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_MITS_ITEM_MASTER extends DBObject
{
	var $FMIM_ID;
	var $FMIM_NAME;
	var $FMIM_CREATED_BY;
	var $FMIM_CREATED_ON;
	var $FMIM_MODIFIED_BY;
	var $FMIM_MODIFIED_ON;
	var $FMIM_ACTIVE_STATUS;		
	

	function FUS_MITS_ITEM_MASTER($FMIM_ID=null)
	{
		parent::DBObject("FUS_MITS_ITEM_MASTER", array("FMIM_ID"));

		if (null != $FMIM_ID)
		{
			$this->FMIM_ID = $FMIM_ID;
			$result = $this->Load($this->FMIM_ID);
		}

		return $result;
	}

	function Load($FMIM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMIM_ID)))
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

		$result = $this->UpdateByPK(array($this->FMIM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMIM_ID);

		return $result;
	}


	function Delete($FMIM_ID=null)
	{
		if (null != $FMIM_ID)
		{
			$result = $this->DeleteByPK(array($FMIM_ID),$rowsDeleted);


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
			"FMIM_ID",
			"FMIM_NAME",
			"FMIM_CREATED_BY",
			"FMIM_CREATED_ON",
			"FMIM_MODIFIED_BY",
			"FMIM_MODIFIED_ON",
			"FMIM_ACTIVE_STATUS"
			);

			//$this->fieldsArray = array("FMIM_ID","FBE_INV_NO");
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
	
	function LoadByItem($name)	{
		
		$query="SELECT FMIM_ID,FMIM_NAME,FMIM_VALUE FROM FUS_MITS_ITEM_MASTER WHERE FMIM_NAME LIKE '".$name."%' AND FMIM_ACTIVE_STATUS = 'Y'"; 
		
		return DB::ExecuteQuery($query);
	}
	
	function CheckItem($name,$value) {
		if(trim($value) == '') $value='00';
		$query = "select FMIM_ID from FUS_MITS_ITEM_MASTER  where FMIM_NAME ='".$name."' AND NVL(FMIM_VALUE,'00') = '".$value."' AND FMIM_ACTIVE_STATUS = 'Y'";
		return DB::ExecuteQuery($query);
	}

}
?>