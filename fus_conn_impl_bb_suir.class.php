<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.VIJAYANAND
# DATE		   : FRIDAY, JANUARY 08 2010
# DESCRIPTION  : FUS_CONN_IMPL_BB_SUIR CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_IMPL_BB_SUIR extends DBObject
{
	var $FCIWS_ID;
    var $FCIWS_SUIR_DATE;
    var $FCIWS_MAKE;
    var $FCIWS_OTHERS_MAKE;
    var $FCIWS_QTY_INSTALL;
    var $FCIWS_MAST_TYPE;
    var $FCIWS_MAST_HEIGHT;
    var $FCIWS_CABLE_LENGTH;
    var $FCIWS_CUST_TYPE;
    var $FCIWS_MODE_INSTALL;
    var $FCIWS_SU_IP;
    var $FCIWS_AP_ID;
    var $FCIWS_BSTN;
    var $FCIWS_REMARKS;
    var $FCIWS_CREATED_BY;
    var $FCIWS_CREATED_ON;
    var $FCIWS_MODUFIED_BY;
    var $FCIWS_MODIFIED_ON;
    var $FCI_ID;

	


	function FUS_CONN_IMPL_BB_SUIR($FCIWS_ID=null)
	{
		parent::DBObject("FUS_CONN_IMPL_BB_SUIR", array("FCIWS_ID"));

		if (null != $FCIWS_ID)
		{
			$this->FCIWS_ID = $FCIWS_ID;
			$result = $this->Load($this->FCIWS_ID);
		}

		return $result;
	}

	function Load($FCIWS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIWS_ID)))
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
		//		$this->FCIWS_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCIWS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCIWS_ID);

		return $result;
	}


	function Delete($FCIWS_ID=null)
	{
		if (null != $FCIWS_ID)
		{
			$result = $this->DeleteByPK(array($FCIWS_ID),$rowsDeleted);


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
			$this->fieldsArray =  array("FCIWS_ID",
										"FCIWS_SUIR_DATE",
										"FCIWS_MAKE",
										"FCIWS_OTHERS_MAKE",
										"FCIWS_QTY_INSTALL",
										"FCIWS_MAST_TYPE",
										"FCIWS_MAST_HEIGHT",
										"FCIWS_CABLE_LENGTH",
										"FCIWS_CUST_TYPE",
										"FCIWS_MODE_INSTALL",
										"FCIWS_SU_IP",
										"FCIWS_AP_ID",
										"FCIWS_BSTN",
										"FCIWS_REMARKS",
										"FCIWS_CREATED_BY",
										"FCIWS_CREATED_ON",
										"FCIWS_MODUFIED_BY",
										"FCIWS_MODIFIED_ON",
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

	function LoadByFciwId($FCIWS_ID= null)
	{

		if (null == $FCIWS_ID) return false;

		$query = "select * from ".$this->tableName." where ";

		$query .= " FCIWS_ID = '".$FCIWS_ID."'";

		return DB::ExecuteQuery($query);
	}

	function LoadByLinkId($fci_linkid= null)
	{

		if (null == $fci_linkid) return false;

		$query = "select FCIWS_ID from FUS_CONN_IMPL a,FUS_CONN_IMPL_BB_SUIR b where a.fci_id=b.fci_id and a.FCI_LINKID = '".$fci_linkid."' AND a.FCI_TRK_STATUS >=28 AND a.FCI_ACTIVE_STATUS='Y' ORDER BY a.FCI_ID DESC";

		return DB::ExecuteQuery($query);
	}


}
?>