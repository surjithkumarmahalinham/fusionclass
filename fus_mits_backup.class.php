<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE	       : 28-SEPT-2012
# DESCRIPTION  : 
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_MITS_BACKUP extends DBObject
{
	var $FMB_ID;
	var $FMS_ID;
	var $FMB_HOSTNAME;  
	var $FMB_IP;
	var $FMB_OS;       
	var $FMB_RETEN_DIFF;
	var $FMB_RETEN_WEEK;
	var $FMB_RETEN_WEEK_SPY;
	var $FMB_COPY_BACKUP;
	var $FMB_COPY_BKP_SPY;
	var $FMB_SYS_BKP;
	var	$FMB_SYS_BKP_DIR;
	var $FMB_DB_BKP;
	var $FMB_DB_BKP_TYPE;
	var $FMB_INSTANCE_NAME;
	var $FMB_CREATED_BY;
	var $FMB_CREATED_ON;
	var $FMB_MODIFIED_BY;
	var $FMB_MODIFIED_ON;
	var $FMB_ACTIVE_STATUS;
	var	$FMB_REMARKS;
	var $FMB_LINK_ID;
	var $FMB_FLAG;
	var $FMB_ITER;
	var $FMI_ORDER_NO;
	
	function FUS_MITS_BACKUP($FMB_ID=null)
	{
		parent::DBObject("FUS_MITS_BACKUP", array("FMB_ID"));

		if (null != $FMB_ID)
		{
			$this->FMB_ID = $FMB_ID;
			$result = $this->Load($this->FMB_ID);
		}

		return $result;
	}

	function Load($FMB_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMB_ID)))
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

		$result = $this->UpdateByPK(array($this->FMB_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMB_ID);

		return $result;
	}


	function Delete($FMB_ID=null)
	{
		if (null != $FMB_ID)
		{
			$result = $this->DeleteByPK(array($FMB_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FMB_ID",
				"FMS_ID",
				"FMB_HOSTNAME",  
				"FMB_IP",	
				"FMB_OS",
				"FMB_RETEN_DIFF",
				"FMB_RETEN_WEEK",
				"FMB_RETEN_WEEK_SPY",			
				"FMB_COPY_BACKUP",
				"FMB_COPY_BKP_SPY",
				"FMB_SYS_BKP",			
				"FMB_SYS_BKP_DIR",
				"FMB_DB_BKP",
				"FMB_DB_BKP_TYPE",
				"FMB_INSTANCE_NAME",
				"FMB_CREATED_BY",
				"FMB_CREATED_ON",
				"FMB_MODIFIED_BY",
				"FMB_MODIFIED_ON",
				"FMB_ACTIVE_STATUS",
				"FMB_REMARKS",
				"FMB_LINK_ID",
				"FMB_ITER",
				"FMB_FLAG",
				"FMI_ORDER_NO"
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
	
	function getBackupData($FMB_ID)	{
		$query = "SELECT * FROM FUS_MITS_BACKUP WHERE FMB_ID = '".$FMB_ID."'";
		return DB::ExecuteQuery($query);
	}
	

	
	
}
?>