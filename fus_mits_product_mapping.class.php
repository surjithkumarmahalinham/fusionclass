<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Murali.Ravindran
# DATE		   : FRIDAY, April 13 2012
# MODIFIED BY  : M.B.JOHN
# MODIFIED DATE: 05-11-2012
# DESCRIPTION  : FUS_MITS_PRODUCT_MAPPING
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
/**
		 * Class related to MITS Product mapping master
*/
class FUS_MITS_PRODUCT_MAPPING extends DBObject
{
	/**
		 * Primary id of this class		
	*/
	var $FMPM_ID;
	/**
		 * Group id of the Group master table
	*/
	var $FMGM_ID;
	/**
		 * Service id of the service master table
	*/
	var $FMSM_ID;
	/**
		 * Name of the product Name
	*/
	var $FMPM_NAME;
	/**
	 *	Type of the product Name
	 */
	var $FMPM_TYPE;
	/**
		 * ID's of the Item
	*/
	var $FMIM_ID;
	/**
		 * Name of the Product map created	
	*/
	var $FMPM_CREATED_BY;
	/**
		 * Date of the Product map created
	*/
	var $FMPM_CREATED_ON;
	/**
		 * Name of the Product map modified	
	*/
	var $FMPM_MODIFIED_BY;
	/**
		 * Date of the Product map modified	
	*/
	var $FMPM_MODIFIED_ON;
	/**
		 * To maintain the status for which is active or not
		 * @param Y				- Product map is Active
		 * @param N				- Product map is In-Active		 
	*/
	var $FMPM_ACTIVE_STATUS;
	/**
		 * Description of Product
	*/
	var $FMPM_DESC;		
	var $FMPM_PRICE_CODE;
	var $FMPM_PRICE_LIST;
	var $FMPM_PRICE1;
	var $FMPM_PRICE2;
	var $FMPM_PRICE3;
	var $FMPM_ORA_CAT_ID;
	var $FMPM_ORA_CAT_NAME;
	
	function FUS_MITS_PRODUCT_MAPPING($FMPM_ID=null)
	{
		parent::DBObject("FUS_MITS_PRODUCT_MAPPING", array("FMPM_ID"));

		if (null != $FMPM_ID)
		{
			$this->FMPM_ID = $FMPM_ID;
			$result = $this->Load($this->FMPM_ID);
		}

		return $result;
	}

	function Load($FMPM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMPM_ID)))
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

		$result = $this->UpdateByPK(array($this->FMPM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMPM_ID);

		return $result;
	}


	function Delete($FMPM_ID=null)
	{
		if (null != $FMPM_ID)
		{
			$result = $this->DeleteByPK(array($FMPM_ID),$rowsDeleted);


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
			$this->fieldsArray = array(
			"FMPM_ID",
			"FMGM_ID",
			"FMSM_ID",
			"FMPM_NAME",
			"FMPM_TYPE",
			"FMIM_ID",
			"FMPM_CREATED_BY",
			"FMPM_CREATED_ON",
			"FMPM_MODIFIED_BY",
			"FMPM_MODIFIED_ON",
			"FMPM_ACTIVE_STATUS",
			"FMPM_DESC",
			"FMPM_PRICE_CODE",
			"FMPM_PRICE_LIST",
			"FMPM_PRICE1",
			"FMPM_PRICE2",
			"FMPM_PRICE3",
			"FMPM_ORA_CAT_ID",
			"FMPM_ORA_CAT_NAME"
			);
			//$this->fieldsArray = array("FMPM_ID","FBE_INV_NO");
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

	function DisplayGroupName($groupId){

		if(trim($groupId)!=''){
			$groupSQL	=	"SELECT FMGM_NAME FROM FUS_MITS_GROUP_MASTER WHERE FMGM_ACTIVE_STATUS='Y' AND FMGM_ID='".$groupId."'";
			$groupRes	=	DB::ExecuteQuery($groupSQL);
			return $groupRes[0]["FMGM_NAME"];
		}else{
			return "N/A";
		}

	}

	function DisplayServiceName($serviceId){

		if(trim($serviceId)!=''){
			$serviceSQL	=	"SELECT FMSM_NAME FROM FUS_MITS_SERVICE_MASTER WHERE FMSM_ACTIVE_STATUS='Y' AND FMSM_ID='".$serviceId."'";
			$serviceRes	=	DB::ExecuteQuery($serviceSQL);
			return $serviceRes[0]["FMSM_NAME"];
		}else{
			return "N/A";
		}
	}

	function CheckProductName($name)	{
		$query	=	"SELECT FMPM_NAME FROM FUS_MITS_PRODUCT_MAPPING WHERE FMPM_NAME ='".$name."' AND FMPM_ACTIVE_STATUS IN ('Y','D')";
		return	DB::ExecuteQuery($query);
	}
	
	function CheckOracleName($name)	{
		$query	=	"SELECT FMPM_NAME FROM FUS_MITS_PRODUCT_MAPPING WHERE FMPM_ORA_CAT_NAME ='".$name."' AND FMPM_ACTIVE_STATUS IN ('Y','D')";
		return	DB::ExecuteQuery($query);
	}
	
	
	function LoadByProducts($id,$name,$gName,$sName,$mStatus)	{
		//$query="SELECT FMPM_ID,FMPM_NAME FROM FUS_MITS_PRODUCT_MAPPING WHERE FMPM_NAME LIKE '".$name."%' AND FMPM_ACTIVE_STATUS = 'Y'"; 
		//print $gName.$sName;
		
		$groupCon = ($gName == 0)? "": "AND G.FMGM_ID = ".$gName;
		$serviceCon = ($sName == 0)? "":"AND S.FMSM_ID = ".$sName;
		if($mStatus == 'M' ) $mapStatus = 'AND FMPM_ORA_CAT_NAME IS NOT NULL';
		elseif($mStatus == 'NM' ) $mapStatus = 'AND FMPM_ORA_CAT_NAME IS NULL';
		else $mapStatus ='';
		
		
		
		if($id == 1 || $id == 2)	{
			$query = "SELECT P.FMPM_ID, P.FMPM_NAME ,P.FMPM_ORA_CAT_NAME ,P.FMPM_DESC, P.FMPM_TYPE, G.FMGM_NAME AS GROUP_NAME, S.FMSM_NAME AS SERVICE_NAME FROM FUS_MITS_PRODUCT_MAPPING P JOIN FUS_MITS_GROUP_MASTER G ON P.FMGM_ID = G.FMGM_ID AND P.FMPM_ACTIVE_STATUS = 'Y' AND G.FMGM_ACTIVE_STATUS='Y' JOIN  FUS_MITS_SERVICE_MASTER S ON P.FMSM_ID = S.FMSM_ID AND FMSM_ACTIVE_STATUS='Y' WHERE P.FMPM_NAME LIKE '".$name."%' $groupCon $serviceCon $mapStatus";
		}
		else if($id == 4)	{
			$query = "SELECT P.FMPM_ID, P.FMPM_NAME,P.FMPM_ORA_CAT_NAME ,P.FMPM_DESC , P.FMPM_TYPE, G.FMGM_NAME AS GROUP_NAME, S.FMSM_NAME AS SERVICE_NAME,P.FMPM_NAME, P.FMPM_ORA_CAT_NAME
			FROM FUS_MITS_PRODUCT_MAPPING P JOIN FUS_MITS_GROUP_MASTER G ON P.FMGM_ID = G.FMGM_ID AND P.FMPM_ACTIVE_STATUS = 'Y' AND G.FMGM_ACTIVE_STATUS='Y' JOIN FUS_MITS_SERVICE_MASTER S ON P.FMSM_ID = S.FMSM_ID AND FMSM_ACTIVE_STATUS='Y'
			WHERE P.FMPM_NAME LIKE '".$name."%' $groupCon $serviceCon ";
		}
		else if($id == 3)	{
			$query = "SELECT P.FMPM_ID, P.FMPM_NAME ,P.FMPM_ORA_CAT_NAME ,P.FMPM_DESC, P.FMPM_TYPE, G.FMGM_NAME AS GROUP_NAME, S.FMSM_NAME AS SERVICE_NAME FROM  FUS_MITS_PRODUCT_MAPPING P
			JOIN FUS_MITS_GROUP_MASTER G ON P.FMGM_ID = G.FMGM_ID AND P.FMPM_ACTIVE_STATUS = 'D' AND G.FMGM_ACTIVE_STATUS='Y'
			JOIN FUS_MITS_SERVICE_MASTER S ON P.FMSM_ID = S.FMSM_ID AND FMSM_ACTIVE_STATUS='Y'
			WHERE P.FMPM_NAME LIKE '".$name."%' $groupCon $serviceCon $mapStatus";
		}
		
		return DB::ExecuteQuery($query);
	}
	
	function getProducts($name,$proID = null)	{
		if($proID) $proID = " AND FMPM_ID NOT IN ('".$proID."')";
		$query	=	"SELECT FMPM_ID,FMPM_NAME,FMPM_TYPE FROM FUS_MITS_PRODUCT_MAPPING WHERE FMPM_ACTIVE_STATUS = 'Y' AND FMPM_NAME LIKE '".$name."%' $proID";
		return	DB::ExecuteQuery($query);
	}
}
?>