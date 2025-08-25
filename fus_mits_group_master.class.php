<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Murali.Ravindran
# DATE		   : FRIDAY, April 13 2012
# MODIFIED BY  : M.B.JOHN
# MODIFIED DATE: 05-11-2012
# DESCRIPTION  : FUS_MITS_GROUP_MASTER
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
/**
		 * Class related to MITS GROUP MASTER
*/
class FUS_MITS_GROUP_MASTER extends DBObject
{
	/**
		 * Primary id of this class		
	*/
	var $FMGM_ID;
	/**
		 * Name of the Group	
	*/
	var $FMGM_NAME;
	/**
		 * Name of the group created
	*/
	var $FMGM_CREATED_BY;
	/**
		 * Date of the group created
	*/
	var $FMGM_CREATED_ON;
	/**
		 * Name of the group modified
	*/
	var $FMGM_MODIFIED_BY;
	/**
		 * Date of the group modified
	*/
	var $FMGM_MODIFIED_ON;
	/**
		 * To maintain the status for which is active or not
		 * @param Y				- Group is Active
		 * @param N				- Group is In-Active		 
	*/
	var $FMGM_ACTIVE_STATUS;	
	


	function FUS_MITS_GROUP_MASTER($FMGM_ID=null)
	{
		parent::DBObject("FUS_MITS_GROUP_MASTER", array("FMGM_ID"));

		if (null != $FMGM_ID)
		{
			$this->FMGM_ID = $FMGM_ID;
			$result = $this->Load($this->FMGM_ID);
		}

		return $result;
	}

	function Load($FMGM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMGM_ID)))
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

		$result = $this->UpdateByPK(array($this->FMGM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMGM_ID);

		return $result;
	}


	function Delete($FMGM_ID=null)
	{
		if (null != $FMGM_ID)
		{
			$result = $this->DeleteByPK(array($FMGM_ID),$rowsDeleted);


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
			"FMGM_ID",
			"FMGM_NAME",
			"FMGM_CREATED_BY",
			"FMGM_CREATED_ON",
			"FMGM_MODIFIED_BY",
			"FMGM_MODIFIED_ON",
			"FMGM_ACTIVE_STATUS"
			);

			//$this->fieldsArray = array("FMGM_ID","FBE_INV_NO");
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
	
	function LoadByMITS($ID, $name)	{
		if($ID	== 1) {
			//$query="SELECT FMGM_ID,FMGM_NAME FROM FUS_MITS_GROUP_MASTER WHERE FMGM_NAME LIKE '".$name."%' AND FMGM_ACTIVE_STATUS = 'Y'"; 
			$query="SELECT DISTINCT G.FMGM_ID, G.FMGM_NAME, P.FMGM_ID AS PM_FMSM_ID
				FROM FUS_MITS_GROUP_MASTER G 
				LEFT JOIN FUS_MITS_PRODUCT_MAPPING P
			ON P.FMGM_ID = G.FMGM_ID  WHERE FMGM_NAME LIKE '".$name."%' AND G.FMGM_ACTIVE_STATUS = 'Y'"; 
		}
		elseif($ID	== 2) {
			//$query="SELECT FMSM_ID,FMSM_NAME FROM FUS_MITS_SERVICE_MASTER WHERE FMSM_NAME LIKE '".$name."%' AND FMSM_ACTIVE_STATUS = 'Y'"; 
			$query="SELECT DISTINCT S.FMSM_ID, S.FMSM_NAME AS FMSM_NAME, CASE WHEN P.FMSM_ID IS NULL OR P.FMPM_ACTIVE_STATUS = 'N' THEN 0 ELSE P.FMSM_ID END AS PM_FMSM_ID
			FROM FUS_MITS_SERVICE_MASTER S 
			LEFT JOIN FUS_MITS_PRODUCT_MAPPING P
			ON P.FMSM_ID = S.FMSM_ID  WHERE FMSM_NAME LIKE '".$name."%' AND S.FMSM_ACTIVE_STATUS = 'Y'";
		}
		return DB::ExecuteQuery($query);
	}
	
	function CheckGroupName($name) {
		$query = "select FMGM_NAME from FUS_MITS_GROUP_MASTER  where FMGM_NAME ='".$name."' AND FMGM_ACTIVE_STATUS = 'Y'";
		return DB::ExecuteQuery($query);
	}

	function loadAllGroupName() {
		$query = "select FMGM_NAME,FMGM_ID from FUS_MITS_GROUP_MASTER  where FMGM_ACTIVE_STATUS = 'Y'";
		return DB::ExecuteQuery($query);
	}
}
?>