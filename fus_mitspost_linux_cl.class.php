<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : SARANYA S
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_MITSPOST_LINUX_CL extends DBObject
{
		var $FMLC_ID;
		var $FML_ID;
		var $FMLC_REMARKS;
		var $FMLC_PORTS_OPENED;
		var $FMLC_LIB_INST;
		var $FMLC_PARTITION_VERIFI;
		var $FMLC_MON_CLIENT;
		var $FMLC_APP_INST;
		var $FMLC_DB_INST;
		var $FMLC_IP_ON;
		var $FMLC_LINUX_ON;
		var $FMLC_FILE_PRINTER_SER;
		var $FMLC_MAN_SER;
		var $FMLC_LICENSE_ACTIVATION;
		var $FMLC_PATCH_UPDATE;
		var $FMLC_WAR_DET;
		var $FMLC_VM_TOOLS;
		var $FMLC_SERVER_OWNED;
		var $FMLC_OS_HARDENING;
		var $FMLC_EXTENDED_SUPPORT;
		var $FMLC_ANTI_SUPPORT;
		var $FMLC_SSH_REM_CON_ALLOWED;
		var $FMLC_GRAPH_REM_CON_ALLOWED;
		var $FMLC_ACTIVE_STATUS;
		var $FMLC_CREATED_BY;
		var $FMLC_CREATED_ON;
		var $FMLC_MODIFIED_BY;
		var $FMLC_MODIFIED_ON;
		var $FMLC_WEBMIN;
		var $FMLC_THIRD_PARTY;
		var $FMI_LINK_ID;
		var $FMI_ORDER_NO;

	function FUS_MITSPOST_LINUX_CL($FMLC_ID=null)
	{
		parent::DBObject("FUS_MITSPOST_LINUX_CL", array("FMLC_ID"));

		if (null != $FMLC_ID)
		{
			$this->FMLC_ID = $FMLC_ID;
			$result = $this->Load($this->FMLC_ID);
		}

		return $result;
	}

	function Load($FMLC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMLC_ID)))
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

		$result = $this->UpdateByPK(array($this->FMLC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMLC_ID);

		return $result;
	}


	function Delete($FMLC_ID=null)
	{
		if (null != $FMLC_ID)
		{
			$result = $this->DeleteByPK(array($FMLC_ID),$rowsDeleted);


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
			"FMLC_ID",
			"FML_ID",
			"FMI_ORDER_NO",
			"FMLC_REMARKS",
			"FMLC_PORTS_OPENED",
			"FMLC_LIB_INST",
			"FMLC_PARTITION_VERIFI",
			"FMLC_MON_CLIENT",
			"FMLC_APP_INST",
			"FMLC_DB_INST",
			"FMLC_IP_ON",
			"FMLC_LINUX_ON",
			"FMLC_FILE_PRINTER_SER",
			"FMLC_MAN_SER",
			"FMLC_LICENSE_ACTIVATION",
			"FMLC_PATCH_UPDATE",
			"FMLC_WAR_DET",
			"FMLC_VM_TOOLS",
			"FMLC_SERVER_OWNED",
			"FMLC_OS_HARDENING",
			"FMLC_EXTENDED_SUPPORT",
			"FMLC_ANTI_SUPPORT",
			"FMLC_SSH_REM_CON_ALLOWED",
			"FMLC_GRAPH_REM_CON_ALLOWED",
			"FMLC_ACTIVE_STATUS",
			"FMLC_CREATED_BY",
			"FMLC_CREATED_ON",
			"FMLC_MODIFIED_BY",
			"FMLC_MODIFIED_ON",
			"FMLC_WEBMIN",
			"FMI_LINK_ID",
			"FMLC_THIRD_PARTY"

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
