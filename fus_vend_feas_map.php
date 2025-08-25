<?php 
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : RAM 
# DATE		   : 4-6-2021 
# UPDATED BY   : 
# UPDATED DATE : 
# DESCRIPTION  : 
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_VEND_FEAS_MAP extends DBObject
{

	var $FVFM_ID;
	# START ERP ORDER RELATED ID
	var $FVFM_FEAS_ID;
	var $FVFM_VEND_ID;
	var $FVFM_CREATED_ON;
	var $FVFM_CREATED_BY;
	var $FVFM_UPDATED_ON;
	var $FVFM_UPDATED_BY;
	# END ERP ORDER RELATED ID
	#START RM ASSIGN TO ENGINEER
	var $FVFM_STATUS;
	var $FVFM_ORDER_NO;
	var $FVFM_LINK_ID;
	var $FVFM_HEADER_ID;		 
		
	function FUS_VEND_FEAS_MAP($FVFM_FEAS_ID=null)
	{
		parent::DBObject("FUS_VEND_FEAS_MAP", array("FVFM_FEAS_ID"));

		if (null != $FVFM_FEAS_ID)
		{
			$result = $this->Load($this->FVFM_FEAS_ID);
		}

		return $result;
	}

	function Load($FCI_LINKID,$FCI_HEADER_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCI_LINKID,$FCI_HEADER_ID)))
		{
			rsort($loadedcbcusers);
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
		//		$this->FCI_LINKID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();
		
		if($valuesArray['FCI_TOWER_DEPLOYED_DATE'] == '') {
		unset($valuesArray['FCI_TOWER_DEPLOYED_DATE']); 
		}
		if($valuesArray['FCI_SU_DEPLOYED_DATE'] == '') {
		unset($valuesArray['FCI_SU_DEPLOYED_DATE']); 
		}
	
		//echo "<pre>";print_r($valuesArray);exit; 
		$result = $this->UpdateByPK(array($this->FCI_LINKID,$this->FCI_HEADER_ID,$this->FCI_ID), $valuesArray, $rowsUpdated);
		//echo "<pre>"; 
		//var_dump($result);exit;   
		if (!$result) return false;

		$this->Load($this->FCI_LINKID);

		return $result;
	}


	function Delete($FCI_LINKID=null,$FCI_HEADER_ID=null)
	{
		if (null != $FCI_LINKID)
		{
			$result = $this->DeleteByPK(array($FCI_LINKID,$FCI_HEADER_ID),$rowsDeleted);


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
				"FVFM_ID",
				"FVFM_FEAS_ID",
				"FVFM_VEND_ID",
				"FVFM_CREATED_ON",
				"FVFM_CREATED_BY",
				"FVFM_UPDATED_ON",
				"FVFM_UPDATED_BY",
				"FVFM_STATUS",
				"FVFM_ORDER_NO",
				"FVFM_LINK_ID",
				"FVFM_HEADER_ID"		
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