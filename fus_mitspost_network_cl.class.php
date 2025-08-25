<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_NETWORK_CL extends DBObject
{
	var $FMNC_ID;
	var $FMMU_ID;
	var $FMNC_VLAN_NAME;
	var $FMNC_VLAN_IP;
	var $FMNC_PUBLIC_IP;
	var $FMNC_NAT_IP;
	var $FMNC_TAC_NO;
	var $FMNC_REMARKS;
	var $FMNC_CREATED_ON;
	var $FMNC_CREATED_BY;
	var $FMNC_MODIFIED_ON;
	var $FMNC_MODIFIED_BY;
	var $FMNC_ACTIVE_STATUS;
	var $FMI_ORDER_NO;
	var $FMNC_VFIREWALL;
	var $FMNC_BANDWIDTH;
	var $FMNC_BANDWIDTH_VALUE;
	var $FMNC_POLICIES_SUB;
	var $FMNC_VFIRE_MANG_IP;
	var $FMNC_LOAD_BAL;
	var $FMNC_NUM_OF_VIP;
	var $FMNC_VIP_IP;
	var $FMNC_LB_MANG_IP;
	var $FMI_LINK_ID;
	
	function FUS_MITSPOST_NETWORK_CL($FMNC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_NETWORK_CL", array("FMNC_ID"));

		if (null != $FMNC_ID)
		{
			$this->FMNC_ID = $FMNC_ID;
			$result = $this->Load($this->FMNC_ID);
		}

		return $result;
	}

	function Load($FMNC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMNC_ID)))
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
		//		$this->FMNC_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMNC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMNC_ID);

		return $result;
	}


	function Delete($FMNC_ID=null)
	{
		if (null != $FMNC_ID)
		{
			$result = $this->DeleteByPK(array($FMNC_ID),$rowsDeleted);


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
				"FMNC_ID",
				"FMMU_ID",
				"FMNC_VLAN_NAME",
				"FMNC_VLAN_IP",
				"FMNC_PUBLIC_IP",
				"FMNC_NAT_IP",
				"FMNC_TAC_NO",
				"FMNC_REMARKS",
				"FMNC_CREATED_ON",
				"FMNC_CREATED_BY",
				"FMNC_MODIFIED_ON",
				"FMNC_MODIFIED_BY",
				"FMNC_ACTIVE_STATUS",
				"FMI_ORDER_NO",
				"FMNC_VFIREWALL",
				"FMNC_BANDWIDTH",
				"FMNC_BANDWIDTH_VALUE",
				"FMNC_POLICIES_SUB",
				"FMNC_VFIRE_MANG_IP",
				"FMNC_LOAD_BAL",
				"FMNC_NUM_OF_VIP",
				"FMNC_VIP_IP",
				"FMNC_LB_MANG_IP",
				"FMI_LINK_ID"
			);

			//$this->fieldsArray = array("FMNC_ID","FBE_INV_NO");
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