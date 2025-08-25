<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : J.Vijayanand
# DATE		   : FRIDAY, November 19th 2009
# DESCRIPTION  : FUS_CONN_SERVICE_LOCATION CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_SERVICE_LOCATION extends DBObject
{
	var $FCSL_ID;
	var $FCSL_VALUE_ADDON;
	var $FCSL_BUNDLED_SERVICE;
	var $FCSL_CC_DETAILS;
	var $FCSL_BW_TYPE;
	var $FCSL_BURSTABLE_BW;
	var $FCSL_BURSTING_TYPE;
	var $FCSL_PERIOD_OF_BURST;
	var $FCSL_SITE_READINESS;
	var $FCSL_SITE_READINESS_DATE;
	var $FCSL_ROOF_RIGHT;
	var $FCSL_ROOF_RIGHT_DATE;
	var $FCSL_CUST_SITECODE;
	var $FCSL_CONTACT_PER_NAME2;
	var $FCSL_DIRECT_FAX;
	var $FCSL_OT_INSTALLATION;
	var $FCSL_OT_WBB;
	var $FCSL_OT_MAST;
	var $FCSL_OT_CPEHARD;
	var $FCSL_OT_LASTMILE;
	var $FCSL_OT_OTHERS;
	var $FCSL_OT_TOTAL;
	var $FCSL_RC_PP_RENTAL;
	var $FCSL_RC_SP_RENTAL;
	var $FCSL_RC_WBB;
	var $FCSL_RC_LASTMILE;
	var $FCSL_RC_CC_VAS;
	var $FCSL_RC_BURSTABLE_BW;
	var $FCSL_RC_TOTAL;
	var $FCF_FEASIBILITY_ID;
	var $FCRC_ID;
	var $FCSL_BRONZE;
	var $FCSL_GOLD;
	var $FCSL_DIAMOND;
	var $FCSL_MAST_TYPE;
	var $FCSL_MAST_OWN_BY;
	var $FCSL_PORT_BW;
	var $FCSL_LOC_IS_SELECT;


	function FUS_CONN_SERVICE_LOCATION($FCSL_ID=null)
	{
		parent::DBObject("FUS_CONN_SERVICE_LOCATION", array("FCSL_ID"));


		$this->FCSL_OT_INSTALLATION;
		$this->FCSL_OT_WBB;
		$this->FCSL_OT_MAST;
		$this->FCSL_OT_CPEHARD;
		$this->FCSL_OT_LASTMILE;
		$this->FCSL_OT_OTHERS;
		$this->FCSL_OT_TOTAL;
		$this->FCSL_RC_PP_RENTAL;
		$this->FCSL_RC_SP_RENTAL;
		$this->FCSL_RC_WBB;
		$this->FCSL_RC_LASTMILE;
		$this->FCSL_RC_CC_VAS;
		$this->FCSL_RC_BURSTABLE_BW;
		$this->FCSL_RC_TOTAL;
		$this->FCF_FEASIBILITY_ID;
		$this->FCRC_ID;
		$this->FCSL_BRONZE;
		$this->FCSL_GOLD;
		$this->FCSL_DIAMOND;

		if (null != $FCSL_ID)
		{
			$this->FCSL_ID = $FCSL_ID;
			$result = $this->Load($this->FCSL_ID);
		}

		return $result;
	}

	function Load($FCSL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCSL_ID)))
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
		$this->FCSL_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCSL_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCSL_ID);

		return $result;
	}


	function Delete($FCSL_ID=null)
	{
		if (null != $FCSL_ID)
		{
			$result = $this->DeleteByPK(array($FCSL_ID),$rowsDeleted);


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
			$this->fieldsArray =  array("FCSL_ID",
			"FCSL_VALUE_ADDON",
			"FCSL_BUNDLED_SERVICE",
			"FCSL_CC_DETAILS",
			"FCSL_BW_TYPE",
			"FCSL_BURSTABLE_BW",
			"FCSL_BURSTING_TYPE",
			"FCSL_PERIOD_OF_BURST",
			"FCSL_SITE_READINESS",
			"FCSL_SITE_READINESS_DATE",
			"FCSL_ROOF_RIGHT",
			"FCSL_ROOF_RIGHT_DATE",
			"FCSL_CUST_SITECODE",
			"FCSL_CONTACT_PER_NAME2",
			"FCSL_DIRECT_FAX",
			"FCSL_OT_INSTALLATION",
			"FCSL_OT_WBB",
			"FCSL_OT_MAST",
			"FCSL_OT_CPEHARD",
			"FCSL_OT_LASTMILE",
			"FCSL_OT_OTHERS",
			"FCSL_OT_TOTAL",
			"FCSL_RC_PP_RENTAL",
			"FCSL_RC_SP_RENTAL",
			"FCSL_RC_WBB",
			"FCSL_RC_LASTMILE",
			"FCSL_RC_CC_VAS",
			"FCSL_RC_BURSTABLE_BW",
			"FCSL_RC_TOTAL",
			"FCF_FEASIBILITY_ID",
			"FCRC_ID",
			"FCSL_BRONZE",
			"FCSL_GOLD",
			"FCSL_DIAMOND",
			"FCSL_MAST_TYPE",
			"FCSL_MAST_OWN_BY",
			"FCSL_PORT_BW",
			"FCSL_LOC_IS_SELECT");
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

	function LoadByFcrcId($fcrc_id= null)
	{
		if (null == $fcrc_id) return false;

		$query = "select * from ".$this->tableName." where ";

		$query .= " FCRC_ID = '".$fcrc_id."'";

		return DB::ExecuteQuery($query);


	}

	function LoadByFcrcIdSRF($fcrc_id= null,$serType=null) // by karuppaiah.ram
	{
		if (null == $fcrc_id) return false;

		$query .="SELECT * FROM FUS_CONN_FEASIBILITY A , FUS_CONN_SERVICE_LOCATION B WHERE A.FCF_FEASIBILITY_ID = B.FCF_FEASIBILITY_ID AND A.FCF_SERVICE_TYPE LIKE '".$serType."%' AND B.FCRC_ID = '".$fcrc_id."'";

		return DB::ExecuteQuery($query);


	}

}
?>