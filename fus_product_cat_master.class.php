<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE		   : FRIDAY, NOV 11 2011
# DESCRIPTION  : FUS PRODUCT CATEGORY MASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_PRODUCT_CAT_MASTER extends DBObject
{

	var $FPCM_CID;
	var $FPCM_CNAME;
	var $FPCM_CPARENT;
	var $FPCM_CSTATUS;
	var $FPCM_CCREATED_BY;
	var $FPCM_CCREATED_ON;
	var $FPCM_CMODIFIED_BY;
	var $FPCM_CMODIFIED_ON;
	var $FPCM_CAT_TYPE;


	function FUS_PRODUCT_CAT_MASTER($FPCM_CID=null)
	{
		parent::DBObject("FUS_PRODUCT_CAT_MASTER", array("FPCM_CID"));
		$result = null;
		if (null != $FPCM_CID)
		{
			$this->FPCM_CID = $FPCM_CID;
			$result = $this->Load($this->FPCM_CID);
		}

		return $result;
	}

	function Load($FPCM_CID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FPCM_CID)))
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
		//		$this->FPCM_CID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FPCM_CID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FPCM_CID);

		return $result;
	}


	function Delete($FPCM_CID=null)
	{
		if (null != $FPCM_CID)
		{
			$result = $this->DeleteByPK(array($FPCM_CID),$rowsDeleted);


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
			$this->fieldsArray = array("FPCM_CID",
				"FPCM_CNAME",
				"FPCM_CPARENT",
				"FPCM_CSTATUS",
				"FPCM_CCREATED_BY",
				"FPCM_CCREATED_ON",
				"FPCM_CMODIFIED_BY",
				"FPCM_CMODIFIED_ON",
				"FPCM_CAT_TYPE");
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

	function getCategories($catID){
		$cond = " WHERE FPCM_CAT_TYPE IS NULL AND FPCM_CSTATUS='Y' AND FPCM_CPARENT=0 ";
		if($catID != ""){
			$cond .= " AND FPCM_CID='".$catID."' ";
		}
		$qry	= "SELECT FPCM_CID, FPCM_CNAME FROM FUS_PRODUCT_CAT_MASTER ".$cond." ORDER BY FPCM_CNAME";
		$res    = DB::ExecuteQuery($qry);
		return $res;
	}
	
	function getBidMgmtCategories($catID){
		$cond = " WHERE FPCM_CSTATUS='Y' AND FPCM_CAT_TYPE = 'BID-MGMT' AND FPCM_CPARENT=0 ";
		if($catID != ""){
			$cond .= " AND FPCM_CID='".$catID."' ";
		}
		$qry	= "SELECT FPCM_CID, FPCM_CNAME FROM FUS_PRODUCT_CAT_MASTER ".$cond." ORDER BY FPCM_CNAME";
		$res    = DB::ExecuteQuery($qry);
		return $res;
	}
###################################################################

	function getParentCategories(){
		$qry	= "SELECT FPCM_CID, FPCM_CNAME FROM FUS_PRODUCT_CAT_MASTER WHERE FPCM_CSTATUS='Y' AND FPCM_CPARENT=0 AND FPCM_CAT_TYPE IS NULL ORDER BY FPCM_CNAME";
		$res    = DB::ExecuteQuery($qry);			
		$arrCat  = array();
		if(count($res) > 0 && !empty($res) ){	
				$arrCat[0] = "-Select Category-";
 			foreach($res as $value){
				$arrCat[$value['FPCM_CID']] = $value['FPCM_CNAME'];				
			}
		}		
		return $arrCat;	
	}
	function getBidMgmtParentCategories(){
		$qry	= "SELECT FPCM_CID, FPCM_CNAME FROM FUS_PRODUCT_CAT_MASTER WHERE FPCM_CSTATUS='Y' AND FPCM_CPARENT=0 AND FPCM_CAT_TYPE = 'BID-MGMT' ORDER BY FPCM_CNAME";
		$res    = DB::ExecuteQuery($qry);			
		$arrCat  = array();
		if(count($res) > 0 && !empty($res) ){	
				$arrCat[0] = "-Select Category-";
 			foreach($res as $value){
				$arrCat[$value['FPCM_CID']] = $value['FPCM_CNAME'];				
			}
		}		
		return $arrCat;	
	}
	function getSubCategories($catID){
		$qry	= "SELECT FPCM_CID, FPCM_CNAME FROM FUS_PRODUCT_CAT_MASTER WHERE FPCM_CSTATUS='Y' AND FPCM_CAT_TYPE IS NULL AND FPCM_CPARENT='".$catID."' ORDER BY FPCM_CNAME";
		$res    = DB::ExecuteQuery($qry);			
		return $res;
	}
	function getBidMgmtSubCategories($catID){
		$qry	= "SELECT FPCM_CID, FPCM_CNAME FROM FUS_PRODUCT_CAT_MASTER WHERE FPCM_CAT_TYPE = 'BID-MGMT' AND FPCM_CSTATUS='Y' AND FPCM_CPARENT='".$catID."' ORDER BY FPCM_CNAME";
		$res    = DB::ExecuteQuery($qry);			
		return $res;
	}	
	function chkCatSubCat($cat_name, $cat_id, $parent_id, $validID, $act){
		//$validID 1 is Category 2 is Sub Category
		$cond = '';
		if($validID == 1){
			if($cat_id != "" && $act == "edit"){
				$cond = " AND FPCM_CPARENT=0 AND FPCM_CID !=".$cat_id;
			}else{
				$cond = " AND FPCM_CPARENT=0";
			}
		}elseif($validID == 2){
			if($cat_id != ""){
				if($act == "edit" && $parent_id != ""){
					$cond = " AND FPCM_CPARENT =".$parent_id." AND FPCM_CID !=".$cat_id; 					
				}else{					
					$cond = " AND FPCM_CPARENT =".$cat_id; 
				}
			}

		}
		$qry = "SELECT COUNT(1) AS cnt FROM FUS_PRODUCT_CAT_MASTER WHERE FPCM_CSTATUS = 'Y' AND UPPER(FPCM_CNAME)='".strtoupper($cat_name)."'$cond";
		//echo $qry; //exit;
		$res = DB::ExecuteQuery($qry);
		return $res[0]['CNT'];
	}
}
?>