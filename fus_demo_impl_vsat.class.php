<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY :
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_DEMO_IMPL_VSAT CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_IMPL_VSAT extends DBObject
{
	public $FCIV_ID;
	public $FCIV_PRO_NAME;
	public $FCIV_VSAT_IDU;
	public $FCIV_CIRC_HAND;
	public $FCIV_CIR_NUMBER;
	public $FCIV_MANAGED_BY;
	public $FCIV_REMARKS;
	public $FCIV_CREATED_BY;
	public $FCIV_CREATED_ON;
	public $FCIV_MODIFIED_BY;
	public $FCIV_MODIFIED_ON;
	public $FCIV_FLOW_STATUS;
	public $FCIV_ACTIVE_STATUS;
	public $FCI_ID;
	
	function FUS_DEMO_IMPL_VSAT($FCIV_ID=null)
	{
		parent::DBObject("FUS_DEMO_IMPL_VSAT", array("FCIV_ID"));

		if (null != $FCIV_ID)
		{
			$this->FCIV_ID = $FCIV_ID;
			$result = $this->Load($this->FCIV_ID);
		}

		return $result;
	}

	function Load($FCIV_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIV_ID)))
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
		//		$this->FCIL_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIV_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIV_ID);

		return $result;
	}


	function Delete($FCIV_ID=null)
	{
		if (null != $FCIV_ID)
		{
			$result = $this->DeleteByPK(array($FCIV_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCIV_ID",
			"FCIV_PRO_NAME",
			"FCIV_VSAT_IDU",
			"FCIV_CIRC_HAND",
			"FCIV_CIR_NUMBER",
			"FCIV_MANAGED_BY",
			"FCIV_REMARKS",	
			"FCIV_CREATED_BY",
			"FCIV_CREATED_ON",
			"FCIV_MODIFIED_BY",	
			"FCIV_MODIFIED_ON",
			"FCIV_FLOW_STATUS",
			"FCIV_ACTIVE_STATUS",			
			"FCI_ID");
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