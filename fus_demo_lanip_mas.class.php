<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE		   : 21/06/2011
# DESCRIPTION  : FUS_DEMO_LANIP_MAS CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_DEMO_LANIP_MAS extends DBObject
{

	var $FCLM_ID;
	var $FCLM_LAN_IP;
	var $FCLM_STATUS;
	var $FCIC_ID;
	

	function FUS_DEMO_LANIP_MAS($FCLM_ID=null)
	{
		parent::DBObject("FUS_DEMO_LANIP_MAS", array("FCLM_ID"));
		$result = null;
		if (null != $FCLM_ID)
		{
			$this->FCLM_ID = $FCLM_ID;
			$result = $this->Load($this->FCLM_ID);
		}

		return $result;
	}

	function Load($FCLM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCLM_ID)))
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
		//		$this->FCLM_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCLM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCLM_ID);

		return $result;
	}


	function Delete($FCLM_ID=null)
	{
		if (null != $FCLM_ID)
		{
			$result = $this->DeleteByPK(array($FCLM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FCLM_ID",
			"FCLM_LAN_IP",
			"FCLM_STATUS",
			"FCIC_ID");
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

	function LoadByLanDetail($fID)
	{
		
		$query = "SELECT FCLM_LAN_IP FROM FUS_DEMO_LANIP_MAS WHERE FCIC_ID='".$fID."' AND FCLM_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}

	function DeleteLANIP($fID)
	{
		
		$query = "DELETE FROM FUS_DEMO_LANIP_MAS WHERE FCIC_ID='".$fID."'";
		
		return DB::ExecuteQuery($query);

	}

	function LoadByAppDetail($fciID)
	{
		
		$query = "SELECT FCC_APPID, FCC_APP_IP FROM FUS_DEMO_CUSTAPP WHERE FCI_ID='".$fciID."' AND FCC_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}

	function LoadBySlaDetail($fciID)
	{
		
		$query = "SELECT * FROM FUS_DEMO_SLA_MAS WHERE FCI_ID='".$fciID."' AND FCSM_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}

	function LoadByPollDetail($fciID)
	{
		
		$query = "SELECT A.*, TO_CHAR(FCPM_CREATEDON,'DD-MM-YYYY HH12:MI:SS AM') as FCPM_CREATEDON FROM FUS_DEMO_POLLING_MAS A WHERE FCI_ID='".$fciID."' AND FCPM_ACTIVE_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}  
	
}
?>