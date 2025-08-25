<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : R.Vetrithilagam
# DATE		   : 16/9/2009
# DESCRIPTION  : FUS_REGISTRATION CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_REGISTRATION extends DBObject
{
		 
	var $FR_ID;
	var $FR_LOGIN_NAME;
	var $FR_FIRST_NAME;
	var $FR_LAST_NAME;
	var $FR_EMAIL_ID;
	var $FR_EMP_NO;
	var $FR_SBU_ID;
	var $FR_CITY;
	var $FR_STATE;
	var $FR_COUNTRY;
	var $FR_REGION;
	var $FR_CONT_NO;
	var $FR_DBO;
	var $FR_GENDER;
	var $FR_MOD_ID;
	var $FR_GRP_ID;
	var $FR_USERTYPE_ID;  
	var $FR_DESIGNATION;
	var $FR_GRADE;
	var $FR_CREATED_BY;
	var $FR_CREATED_ON;
	var $FR_MODIFIED_BY;
	var $FR_MODIFIED_ON;
	var $FR_STATUS; 
	var $FR_MOVE_STATUS;
	var $FR_USER_ROLE;
	var $FR_REF_USERID;		


	function FUS_REGISTRATION($FR_ID=null)
	{
		parent::DBObject("FUS_REGISTRATION", array("FR_ID"));

		if (null != $FR_ID)
		{
			$this->FR_ID = $FR_ID;
			$result = $this->Load($this->FR_ID);
		}

		return $result;
	}

	function Load($FR_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FR_ID)))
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
		//		$this->FR_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FR_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FR_ID);

		return $result;
	}


	function Delete($FR_ID=null)
	{
		if (null != $FR_ID)
		{
			$result = $this->DeleteByPK(array($FR_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FR_ID",
										"FR_LOGIN_NAME",
										"FR_FIRST_NAME",
										"FR_LAST_NAME",
										"FR_EMAIL_ID",
										"FR_EMP_NO",
										"FR_SBU_ID",
										"FR_CITY",
										"FR_STATE",
										"FR_COUNTRY",
										"FR_REGION",
										"FR_CONT_NO",
										"FR_DBO",
										"FR_GENDER",
										"FR_MOD_ID",
										"FR_GRP_ID",
										"FR_USERTYPE_ID",
										"FR_DESIGNATION",
										"FR_GRADE",
										"FR_CREATED_BY",
										"FR_CREATED_ON",
										"FR_MODIFIED_BY",
										"FR_MODIFIED_ON",
										"FR_STATUS",
										"FR_MOVE_STATUS",
										"FR_USER_ROLE",
										"FR_REF_USERID"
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
	
	function LoadBySBU()
	{
		
		$query = "SELECT * FROM SIFY_SBU_V@LINK2APEX_USER ORDER BY SBU_NAME";
		
		return DB::ExecuteQuery($query);

	}
	function LoadBySBUName($sbuID)
	{
		
		$query = "SELECT SBU_NAME FROM SIFY_SBU_V@LINK2APEX_USER WHERE SBU_CODE='".$sbuID."'";
		
		return DB::ExecuteQuery($query);

	}

	function LoadByUTypeName($usrType)
	{
		
		$query = "SELECT FUM_UTNAME FROM FUS_USERTYPE_MASTER WHERE FUM_UTID='".$usrType."'";
		
		return DB::ExecuteQuery($query);

	}
	

	function LoadByGrp()
	{
		
		$query = "SELECT FGM_GID, FGM_GNAME FROM FUS_GROUP_MASTER WHERE FGM_GSTATUS='Y' ORDER BY FGM_GNAME";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByRegName($logName)  
	{
		
		$query = "SELECT FR_LOGIN_NAME FROM FUS_REGISTRATION WHERE FR_LOGIN_NAME='".$logName."'";
		
		return DB::ExecuteQuery($query);

	}

	function LoadByModName($mID)  
	{
		
		$query = "SELECT FMM_MID, FMM_MNAME FROM FUS_MODULE_MASTER WHERE FMM_MID='".$mID."'";
		
		return DB::ExecuteQuery($query);

	}

	function LoadByGrpName($gID)  
	{
		
		$query = "SELECT FGM_GID, FGM_GNAME FROM FUS_GROUP_MASTER WHERE FGM_GID='".$gID."'";
		
		return DB::ExecuteQuery($query);

	}
	
	function FetchLocationDet($location){				
		
		$query = "SELECT  distinct
						a.fus_id,
						CASE
								WHEN ( a.fus_region
								|| '-'
								|| a.fus_state_code ) = b.region_name THEN b.region_id
								ELSE 9
							END
						AS region_id
					FROM
						fus_city_state_region a,
						cpm.cpm_region_master b
					WHERE
						( a.fus_region
						|| '-'
						|| a.fus_state_code ) = b.region_name
						AND   a.fus_status = 'Y'
						AND   a.fus_city = '".strtoupper($location)."'";
						
		return DB::ExecuteQuery($query);
	}
	
	function getConstLocation(){
		
		$query = "SELECT  distinct
						a.fus_id,
						CASE
								WHEN ( a.fus_region
								|| '-'
								|| a.fus_state_code ) = b.region_name THEN b.region_id
								ELSE 9
							END
						AS region_id
					FROM
						fus_city_state_region a,
						cpm.cpm_region_master b
					WHERE
						( a.fus_region
						|| '-'
						|| a.fus_state_code ) = b.region_name
						AND   a.fus_status = 'Y'
						AND   a.fus_city = 'CHENNAI'";
						
		return DB::ExecuteQuery($query);
		
	}
	
	function DispLocationDetails($city){		
		
		$query = "SELECT DISTINCT
							a.fus_city as city_name,
							a.fus_state as state_name,
							CASE
									WHEN ( a.fus_region
									|| '-'
									|| a.fus_state_code ) = b.region_name THEN b.region_name
									ELSE 'Southern'
								END
							AS region_name
						FROM
							fus_city_state_region a,
							cpm.cpm_region_master b
						WHERE
							( a.fus_region
							|| '-'
							|| a.fus_state_code ) = b.region_name
							AND   a.fus_status = 'Y'
							AND   a.fus_id = '".$city."'";
		
		return DB::ExecuteQuery($query);

	}

	
}
?>