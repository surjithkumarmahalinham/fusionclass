<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 12-08-2012
# MODIFIED BY  : M.B.JOHN
# MODIFIED DATE: 05-11-2012
# DESCRIPTION  : FUS_MITS_CATALOG_MAPPING
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
/**
		 * Class related to MITS Catalog mapping master
*/
class FUS_MITS_CATALOG_MAPPING extends DBObject
{
	/**
		 * Primary id of this class		
	*/
	var $FMCM_ID;
	/**
		 * Product id of the Product Mapping table
	*/
	var $FMPM_ID;
	var $FMCM_MAP_ID;
	/**
		 * Name of the Catalog Name
	*/
	var $FMCM_NAME;
	/**
		 * Type of the Catalog
	*/
	var $FMCM_TYPE;
	/**
		* Description of the Catalog
	 */
	var $FMCM_DESC;
	/**
		 * Name of the Catalog map created	
	*/
	var $FMCM_CREATED_BY;
	/**
		 * Date of the Catalog map created
	*/
	var $FMCM_CREATED_ON;
	/**
		 * Name of the Catalog map modified	
	*/
	var $FMCM_MODIFIED_BY;
	/**
		 * Date of the Catalog map modified	
	*/
	var $FMCM_MODIFIED_ON;
	/**
		 * To maintain the status for which is active or not
		 * @param Y				- Catalog map is Active
		 * @param N				- Catalog map is In-Active		 
	*/
	var $FMCM_ACTIVE_STATUS;
	/**
		 * Oracle Catalog id
	*/
	var $FMCM_ORA_CAT_ID;		
	/**
	 * Oracle Catalog Name
	 */
	var $FMCM_ORA_CAT_NAME;		
	var $FMCM_PRICE_CODE;
	var $FMCM_PRICE_LIST;
	var $FMCM_PRICE1;
	var $FMCM_PRICE2;
	var $FMCM_PRICE3;


	function FUS_MITS_CATALOG_MAPPING($FMCM_ID=null)
	{
		parent::DBObject("FUS_MITS_CATALOG_MAPPING", array("FMCM_ID"));

		if (null != $FMCM_ID)
		{
			$this->FMCM_ID = $FMCM_ID;
			$result = $this->Load($this->FMCM_ID);
		}

		return $result;
	}

	function Load($FMCM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMCM_ID)))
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

		$result = $this->UpdateByPK(array($this->FMCM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMCM_ID);

		return $result;
	}


	function Delete($FMCM_ID=null)
	{
		if (null != $FMCM_ID)
		{
			$result = $this->DeleteByPK(array($FMCM_ID),$rowsDeleted);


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
				"FMCM_ID",
				"FMPM_ID",
				"FMCM_MAP_ID",
				"FMCM_NAME",
				"FMCM_TYPE",
				"FMCM_DESC",
				"FMCM_ORA_CAT_ID",
				"FMCM_ORA_CAT_NAME",
				"FMCM_CREATED_BY",
				"FMCM_CREATED_ON",
				"FMCM_MODIFIED_BY",
				"FMCM_MODIFIED_ON",
				"FMCM_ACTIVE_STATUS",	
				"FMCM_PRICE_CODE",
				"FMCM_PRICE_LIST",
				"FMCM_PRICE1",
				"FMCM_PRICE2",
				"FMCM_PRICE3"				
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
	
	
	function getCatalog($proID)	{
		$query	=	"SELECT * FROM FUS_MITS_CATALOG_MAPPING WHERE FMPM_ID ='".$proID."' AND FMCM_ACTIVE_STATUS='Y' ORDER BY FMCM_ID ASC";
		return	DB::ExecuteQuery($query);
	}

	function checkSubCatalog($catID,$FMCM_MAP_ID)	{
		$query	=	"SELECT * FROM FUS_MITS_CATALOG_MAPPING WHERE FMPM_ID ='".$catID."' AND FMCM_MAP_ID ='".$FMCM_MAP_ID."' AND FMCM_ACTIVE_STATUS='Y'";
		return	DB::ExecuteQuery($query);
	}
}
?>