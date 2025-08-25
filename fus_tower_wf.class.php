<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 26-JUN-2014
# DESCRIPTION  : FUS_TOWER_WF
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_TOWER_WF extends DBObject
{
	var $ftwf_id;
	var $ftw_id;
	var $ftwf_flow_status;
	var $ftwf_wsg_flow_status;
	var $ftwf_rsde_flow_status;
	var $ftwf_comm_flow_status;
	var $ftwf_reg_heads_flow_status;
	var $ftwf_ap_flow_status;
	var $ftwf_wsg_created_by;
	var $ftwf_wsg_created_on;
	var $ftwf_wsg_modified_by;
	var $ftwf_wsg_modified_on;
	var $ftwf_rsde_created_by;
	var $ftwf_rsde_created_on;
	var $ftwf_rsde_modified_by;
	var $ftwf_rsde_modified_on;
	var $ftwf_comm_created_by;
	var $ftwf_comm_created_on;
	var $ftwf_comm_modified_by;
	var $ftwf_comm_modified_on;
	var $ftwf_reg_head_created_by;
	var $ftwf_reg_head_created_on;
	var $ftwf_reg_head_modified_by;
	var $ftwf_red_head_modifed_on;
	var $ftwf_remarks;
	var $ftwf_ap_modified_by;
	var $ftwf_ap_modifed_on;

	function FUS_TOWER_WF($FTWF_ID=null)
	{
		parent::DBObject("FUS_TOWER_WF", array("FTWF_ID"));

		if (null != $FTWF_ID)
		{
			$this->FTWF_ID = $FTWF_ID;
			$result = $this->Load($this->FTWF_ID);
		}

		return $result;
	}

	function Load($FTWF_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FTWF_ID)))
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

		$result = $this->UpdateByPK(array($this->FTWF_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FTWF_ID);

		return $result;
	}


	function Delete($FTWF_ID=null)
	{
		if (null != $FTWF_ID)
		{
			$result = $this->DeleteByPK(array($FTWF_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = trim($value);
		}
	}


	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array(
			"FTWF_ID",
			"FTW_ID",
			"FTWF_FLOW_STATUS",
			"FTWF_WSG_FLOW_STATUS",
			"FTWF_RSDE_FLOW_STATUS",
			"FTWF_COMM_FLOW_STATUS",
			"FTWF_REG_HEADS_FLOW_STATUS",
			"FTWF_AP_FLOW_STATUS",
			"FTWF_WSG_CREATED_BY",
			"FTWF_WSG_CREATED_ON",
			"FTWF_WSG_MODIFIED_BY",
			"FTWF_WSG_MODIFIED_ON",
			"FTWF_RSDE_CREATED_BY",
			"FTWF_RSDE_CREATED_ON",
			"FTWF_RSDE_MODIFIED_BY",
			"FTWF_RSDE_MODIFIED_ON",
			"FTWF_COMM_CREATED_BY",
			"FTWF_COMM_CREATED_ON",
			"FTWF_COMM_MODIFIED_BY",
			"FTWF_COMM_MODIFIED_ON",
			"FTWF_REG_HEAD_CREATED_BY",
			"FTWF_REG_HEAD_CREATED_ON",
			"FTWF_REG_HEAD_MODIFIED_BY",
			"FTWF_RED_HEAD_MODIFED_ON",
			"FTWF_REMARKS",
			"FTWF_AP_MODIFIED_BY",
			"FTWF_AP_MODIFED_ON"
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