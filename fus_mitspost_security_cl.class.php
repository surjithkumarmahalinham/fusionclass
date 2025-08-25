<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_SECURITY_CL extends DBObject
{
		var $FMSC_ID;
		var $FMSC_OS_HARD_VERIFICATION;
		var $FMSC_SYSLOG_MONITORING;
		var $FMSC_IDS_MONITORING;
		var $FMSC_VUL_ASSESSMENT;
		var $FMSC_PORT_SCANNING;
		var $FMSC_CON_CHECK;
		var $FMSC_PATCH_MGMT;
		var $FMSC_FIRE_POL_REVIEW;
		var $FMSC_EXE_SUM_REP_CYCLE;
		var $FMSC_REMARKS;
		var $FMSC_CREATED_ON;
		var $FMSC_CREATED_BY;
		var $FMSC_MODIFIED_ON;
		var $FMSC_MODIFIED_BY;
		var $FMSC_ACTIVE_STATUS;
		var $FMSC_STATUS;
		var $FMI_ORDER_NO;
		var $FMI_LINK_ID;


	
	function FUS_MITSPOST_SECURITY_CL($FMSC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_SECURITY_CL", array("FMSC_ID"));

		if (null != $FMSC_ID)
		{
			$this->FMSC_ID = $FMSC_ID;
			$result = $this->Load($this->FMSC_ID);
		}

		return $result;
	}

	function Load($FMSC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMSC_ID)))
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
		//		$this->FMSC_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMSC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMSC_ID);

		return $result;
	}


	function Delete($FMSC_ID=null)
	{
		if (null != $FMSC_ID)
		{
			$result = $this->DeleteByPK(array($FMSC_ID),$rowsDeleted);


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
				"FMSC_ID",
				"FMSC_OS_HARD_VERIFICATION",
				"FMSC_SYSLOG_MONITORING",
				"FMSC_IDS_MONITORING",
				"FMSC_VUL_ASSESSMENT",
				"FMSC_PORT_SCANNING",
				"FMSC_CON_CHECK",
				"FMSC_PATCH_MGMT",
				"FMSC_FIRE_POL_REVIEW",
				"FMSC_EXE_SUM_REP_CYCLE",
				"FMSC_REMARKS",
				"FMSC_CREATED_ON",
				"FMSC_CREATED_BY",
				"FMSC_MODIFIED_ON",
				"FMSC_MODIFIED_BY",
				"FMSC_ACTIVE_STATUS",
				"FMS_ID",
				"FMSC_STATUS",
				"FMI_ORDER_NO",
				"FMI_LINK_ID"
			);

			//$this->fieldsArray = array("FMSC_ID","FBE_INV_NO");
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