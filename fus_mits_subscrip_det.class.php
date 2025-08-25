<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY :
# DATE		   : FRIDAY, OCTOBER 23 2009
# DESCRIPTION  : FUS_CONN_IMPL_LEASEDLINE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_MITS_SUBSCRIP_DET extends DBObject
{
	var $FMSD_ID;
	var $FMPM_ID;
	var $FMSD_QTY;
	var $FMSD_FLAG;
	var $FMSD_CREATED_BY;
	var $FMSD_CREATED_ON;
	var $FMSD_MODIFIED_BY;
	var $FMSD_MODIFIED_ON;
	var $FMSD_ACTIVE_STATUS;
	var $FMS_ID;
	var $FMSD_SALESHEAD_DEVIATION;
	var $FMSD_SALESHEAD_REMARKS;
	var $FMSD_TRAN_ENG_REMARKS;
	var $FMSD_TRAN_ENG_TECH_APP;
	var $FMSD_TRAN_ENG_DEVIATION;
	var $FMSD_OTHERS;
	var $FMSD_COST;
	var $FMSD_SALES_SPE_DEVI;
	var $FMSD_SALES_SPE_REMARKS;
	var $FMSD_EIT_DEVIATION;
	var $FMSD_EIT_TECH_APP;
	var $FMSD_EIT_REMARKS;
	

	function FUS_MITS_SUBSCRIP_DET($FMSD_ID=null)
	{
		parent::DBObject("FUS_MITS_SUBSCRIP_DET", array("FMSD_ID"));

		if (null != $FMSD_ID)
		{
			$this->FMSD_ID = $FMSD_ID;
			$result = $this->Load($this->FMSD_ID);
		}

		return $result;
	}

	function Load($FMSD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FMSD_ID)))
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
		//		$this->FMSD_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FMSD_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FMSD_ID);

		return $result;
	}


	function Delete($FMSD_ID=null)
	{
		if (null != $FMSD_ID)
		{
			$result = $this->DeleteByPK(array($FMSD_ID),$rowsDeleted);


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
			"FMSD_ID",
			"FMPM_ID",
			"FMSD_QTY",
			"FMSD_FLAG",		
			"FMSD_CREATED_BY",
			"FMSD_CREATED_ON",
			"FMSD_MODIFIED_BY",
			"FMSD_MODIFIED_ON",
			"FMSD_ACTIVE_STATUS",
			"FMS_ID",
			"FMSD_SALESHEAD_DEVIATION",
			"FMSD_SALESHEAD_REMARKS",
			"FMSD_TRAN_ENG_REMARKS",
			"FMSD_TRAN_ENG_TECH_APP",
			"FMSD_TRAN_ENG_DEVIATION",
			"FMSD_OTHERS",
			"FMSD_COST",
			"FMSD_SALES_SPE_DEVI",	
			"FMSD_EIT_DEVIATION",
			"FMSD_EIT_TECH_APP",
			"FMSD_EIT_REMARKS",		
			"FMSD_SALES_SPE_REMARKS"
			);

			//$this->fieldsArray = array("FMSD_ID","FBE_INV_NO");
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

	function fetchProductInfo($fmsID) {	
		$query = "SELECT A.FMSD_QTY,A.FMSD_COST,A.FMSD_ID,A.FMSD_SALESHEAD_DEVIATION,A.FMSD_SALESHEAD_REMARKS,A.FMSD_TRAN_ENG_DEVIATION,A.FMSD_TRAN_ENG_TECH_APP,A.FMSD_TRAN_ENG_REMARKS,A.FMSD_EIT_DEVIATION,A.FMSD_EIT_TECH_APP,A.FMSD_EIT_REMARKS,A.FMSD_EIT_OVERALL_REMARKS,CASE WHEN A.FMPM_ID=12 THEN A.FMSD_OTHERS ELSE B.FMPM_NAME END AS PROD_NAME, B.FMPM_DESC AS PDESC,B.FMPM_ORA_CAT_NAME AS P_ORA_CAT, A.FMSD_FLAG FROM FUS_MITS_SUBSCRIP_DET A LEFT JOIN FUS_MITS_PRODUCT_MAPPING B ON A.FMPM_ID = B.FMPM_ID WHERE A.FMS_ID='".$fmsID."' AND FMSD_ACTIVE_STATUS = 'Y'";	
		$res =  DB::ExecuteQuery($query);

		$retres = array();
		foreach($res as $i => $val){
			// Transiton Team
			$retres[$i]["FMSD_QTY"]					= $val["FMSD_QTY"];
			$retres[$i]["FMSD_COST"]				= $val["FMSD_COST"];
			$retres[$i]["FMSD_ID"]					= $val["FMSD_ID"];
			$retres[$i]["FMSD_SALESHEAD_DEVIATION"] = $val["FMSD_SALESHEAD_DEVIATION"];
			$retres[$i]["FMSD_SALESHEAD_REMARKS"]	= RemarksContent($val["FMSD_SALESHEAD_REMARKS"]);
			$retres[$i]["PROD_NAME"]				= $val["PROD_NAME"];
			$retres[$i]["PROD_DESC"]				= $val["PDESC"];
			$retres[$i]["PROD_FLAG"]				= $val["FMSD_FLAG"];
			$retres[$i]["PROD_ORA_CAT"]				= $val["P_ORA_CAT"];
			$retres[$i]["FMSD_TRAN_ENG_DEVIATION"]	= $val["FMSD_TRAN_ENG_DEVIATION"];
			$retres[$i]["FMSD_TRAN_ENG_REMARKS"]	= RemarksContent($val["FMSD_TRAN_ENG_REMARKS"]);
			$retres[$i]["FMSD_TRAN_ENG_TECH_APP"]	= $val["FMSD_TRAN_ENG_TECH_APP"];
			
			// transition engineer
			$retres[$i]["FMSD_EIT_DEVIATION"]		= $val["FMSD_EIT_DEVIATION"];
			$retres[$i]["FMSD_EIT_TECH_APP"]		= $val["FMSD_EIT_TECH_APP"];
			$retres[$i]["FMSD_EIT_REMARKS"]			= RemarksContent($val["FMSD_EIT_REMARKS"]);
			$retres[$i]["FMSD_EIT_OVERALL_REMARKS"] = RemarksContent($val["FMSD_EIT_OVERALL_REMARKS"]);

		
		}
	
		return $retres;
	}

	
	function fetchSSInfo($fmsID) {	
		$query = "SELECT A.FMSD_QTY,A.FMSD_COST,A.FMSD_ID,A.FMSD_SALES_SPE_DEVI,A.FMSD_SALES_SPE_REMARKS,A.FMSD_TRAN_ENG_DEVIATION,A.FMSD_TRAN_ENG_TECH_APP,A.FMSD_TRAN_ENG_REMARKS,CASE WHEN A.FMPM_ID=12 THEN A.FMSD_OTHERS ELSE B.FMPM_NAME END AS PROD_NAME, B.FMPM_DESC AS PDESC, B.FMPM_ORA_CAT_NAME AS P_ORA_CAT, A.FMSD_FLAG FROM FUS_MITS_SUBSCRIP_DET A LEFT JOIN FUS_MITS_PRODUCT_MAPPING B ON A.FMPM_ID = B.FMPM_ID WHERE A.FMS_ID='".$fmsID."' AND FMSD_ACTIVE_STATUS = 'Y' ";	
		$res =  DB::ExecuteQuery($query);

		$retres = array();
		foreach($res as $i => $val){
			// transiton manager
			$retres[$i]["FMSD_QTY"]					= $val["FMSD_QTY"];
			$retres[$i]["FMSD_COST"]				= $val["FMSD_COST"];
			$retres[$i]["FMSD_ID"]					= $val["FMSD_ID"];
			$retres[$i]["FMSD_SALES_SPE_DEVI"]		= $val["FMSD_SALES_SPE_DEVI"];
			$retres[$i]["FMSD_SALES_SPE_REMARKS"]	= RemarksContent($val["FMSD_SALES_SPE_REMARKS"]);
			$retres[$i]["PROD_NAME"]				= $val["PROD_NAME"];
			$retres[$i]["PROD_DESC"]				= $val["PDESC"];
			$retres[$i]["PROD_FLAG"]				= $val["FMSD_FLAG"];
			$retres[$i]["PROD_ORA_CAT"]				= $val["P_ORA_CAT"];
			// transition engineer
			$retres[$i]["FMSD_TRAN_ENG_DEVIATION"]	= $val["FMSD_TRAN_ENG_DEVIATION"];
			$retres[$i]["FMSD_TRAN_ENG_REMARKS"]	= RemarksContent($val["FMSD_TRAN_ENG_REMARKS"]);
			$retres[$i]["FMSD_TRAN_ENG_TECH_APP"]	= $val["FMSD_TRAN_ENG_TECH_APP"];
		
		}
	
		return $retres;
	}
	
	
	
	function getDCStatus($fmsID) {	
		$dcQuery = "SELECT P.FMSD_DC_ID,P.FMDC_ID, P.FMSD_DC_ID, P.FMSD_ID FROM fus_mits_pre_dc P JOIN FUS_MITS_SUBSCRIP_DET S ON  P.FMSD_ID = S.FMSD_ID
		WHERE S.FMS_ID = '".$fmsID."' AND P.FMDC_ACTIVE_STATUS = 'Y' ORDER BY P.FMSD_DC_ID";
		$DCRes =  DB::ExecuteQuery($dcQuery);
		foreach($DCRes as $dcKey => $dcVal) {
			$retres[$dcVal["FMSD_ID"]][] = $dcVal['FMSD_DC_ID'];
		}
		return $retres;
		
	}
	
}
?>