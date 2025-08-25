<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : MONDAY, NOVEMBER 23 2009
# DESCRIPTION  : FUS_CONN_FTO_LL CLASS
############################################################################
class FUS_CONN_FTO_LL extends DBObject{

	// Declaring the class variables


	public $FCFL_ID;
	public $FCFL_OTC_CAPEX;
	public $FCFL_OTC_INSTALL;
	public $FCFL_RC_LL;
	public $FCFL_RC_MODEM;
	public $FCFL_TOTAL_OTC;
	public $FCFL_TOTAL_RC;
	public $FCFL_MODEM_TYPE;
	public $FCFL_NOOF_MODEM;
	public $FCFL_ARCHITECH;
	public $FCFL_REMARKS;
	public $FCFL_CREATED_BY;
	public $FCFL_CREATED_ON;
	public $FCFL_MODIFIED_BY;
	public $FCFL_MODIFIED_ON;
	public $FCFL_STATUS;
	public $FCF_FEASIBILITY_ID;
	public $FCFL_TIME_FRAME;
	public $FCFL_INTERFACE;
	public $FCFL_FEASIBLE_STATUS;
	public $FCFL_JUSTIFICATION;
	public $FCFL_TASK_ID;
	public $FCFL_VENDOR_ID;
	public $FCFL_FLOW_STATUS;
	public $FCFL_VENDOR_NAME;
	public $FCFL_CHARGE_DISTANCE;
	public $FCFL_SALES_REMARK;
	public $FCFL_SALES_DATE;
	public $FCFL_SALES_FLAG;
	public $FCFL_LMT_FLAG;
	public $FCFL_LMT_REMARK;
	public $FCFL_MODEM_OTHERS;
	public $FCFL_OTC_DESC;
	public $FCFL_RC_DESC;
	public $FCFL_OTC_AMOUNT;
	public $FCFL_RC_AMOUNT;
	public $FCFL_VSF_ID;
	public $FCFL_LINKHANDOFFTYPE;
	public $FCFL_CONTRACT_PERIOD;

	/*
	*  Constructor for Mailing PRE ORDER - BASS part class
	*/

	function FUS_CONN_FTO_LL($FCFL_ID = null) {

		parent::DBObject("FUS_CONN_FTO_LL",array("FCFL_ID"));
		$result = array();

		if($FCFL_ID != null){
			$this->FCFL_ID = $FCFL_ID;
			$result = $this->load($this->FCFL_ID);
		}
		return $result;
	}

	/*
	*  Function for loading the Connectivity BGP Details based on the FCFL_ID
	*
	* 	Parameter : $FCFL_ID
	*/

	function Load($FCFL_ID){

		if ($conn_records = $this->LoadByPK(array($FCFL_ID))){
			$this->SetValuesToMembers($conn_records[0]);
			return true;
		}
		else{
			return false;
		}
	}

	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		//echo"<pre>";
		//print_r($this->GetValuesFromFields());

		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

		//		if (!$success)	return false;
		//		$this->FEASIBILITYID = $insertedId;

		return $success;
	}
	
	function Insert_test()
	{
		$this->SetAllTableFields();
		$insertedId = 0;

		//echo"<pre>";
		//print_r($this->GetValuesFromFields());

		$success = $this->InsertRecord_test($this->GetValuesFromFields(), $insertedId);

		//		if (!$success)	return false;
		//		$this->FEASIBILITYID = $insertedId;

		return $success;
	}

	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCFL_ID), $valuesArray, $rowsUpdated);
		if (!$result) return false;
		$this->Load($this->FCFL_ID);

		return $result;
	}
	
	function Update_test($valuesArray=null)
	{  
		echo 'Update_test';
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK_test(array($this->FCFL_ID), $valuesArray, $rowsUpdated);
		if (!$result) return false;
		$this->Load($this->FCFL_ID); 

		return $result;
	}

	function Delete($FCFL_ID=null)
	{
		if (null != $FCFL_ID)
		{
			$result = $this->DeleteByPK(array($FCFL_ID),$rowsDeleted);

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
			$this->fieldsArray = array("FCFL_ID",
			"FCFL_OTC_CAPEX",
			"FCFL_OTC_INSTALL",
			"FCFL_RC_LL",
			"FCFL_RC_MODEM",
			"FCFL_TOTAL_OTC",
			"FCFL_TOTAL_RC",
			"FCFL_MODEM_TYPE",
			"FCFL_NOOF_MODEM",
			"FCFL_ARCHITECH",
			"FCFL_REMARKS",
			"FCFL_CREATED_BY",
			"FCFL_CREATED_ON",
			"FCFL_MODIFIED_BY",
			"FCFL_MODIFIED_ON",
			"FCFL_STATUS",
			"FCF_FEASIBILITY_ID",
			"FCFL_TIME_FRAME",
			"FCFL_INTERFACE",
			"FCFL_FEASIBLE_STATUS",
			"FCFL_JUSTIFICATION",
			"FCFL_TASK_ID",
			"FCFL_VENDOR_ID",
			"FCFL_FLOW_STATUS",
			"FCFL_CHARGE_DISTANCE",
			"FCFL_SALES_REMARK",
			"FCFL_SALES_DATE",
			"FCFL_SALES_FLAG",
			"FCFL_LMT_FLAG",
			"FCFL_LMT_REMARK",
			"FCFL_OTC_DESC",
			"FCFL_RC_DESC",
			"FCFL_OTC_AMOUNT",
			"FCFL_RC_AMOUNT",
			"FCFL_MODEM_OTHERS",
			"FCFL_VENDOR_NAME",
			"FCFL_VSF_ID",
			"FCFL_LINKHANDOFFTYPE",
			"FCFL_CONTRACT_PERIOD");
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



	function getServiceProvider(){

		/*$sp_sql = "select FSP_ID,FSP_SPROVIDER_NAME from FUS_SERVICE_PROVIDER WHERE FSP_STATUS = 'Y' order by FSP_SPROVIDER_NAME asc"; */

                            $sp_sql = "select vendor_code FSP_ID, upper(vendor_name) as FSP_SPROVIDER_NAME from apps.SIFY_LM_VENDORS_V@link2custom  order by FSP_SPROVIDER_NAME asc";

		return DB::ExecuteQuery($sp_sql);
	} 
	
	function getServiceProvider_lte(){

	/*	$sp_sql = "select FSP_ID, FSP_SPROVIDER_NAME
  from FUS_SERVICE_PROVIDER p , FUS_BSO_VENDORS v
 WHERE upper(p.FSP_SPROVIDER_NAME) = upper(v.vendor_name) and p.FSP_STATUS = 'Y'
 order by FSP_SPROVIDER_NAME asc"; */
 
 $sp_sql = "select id FSP_ID, vendor_name FSP_SPROVIDER_NAME
  from  FUS_BSO_VENDORS v
 WHERE STATUS = 'Y'
 order by vendor_name asc";

		return DB::ExecuteQuery($sp_sql);
	} 
	
	function getAmount($ref_id,$flag){

		$sp_sql = "SELECT * FROM FUS_CONN_LL_AMOUNT WHERE FCFL_ID='".$ref_id."' AND FCLA_FLAG='".$flag."'";

		return DB::ExecuteQuery($sp_sql);
	}
	
	//saranya
	function getFeasId($fid,$venID){
		$query	=	"select FCFL_ID,FCF_FEASIBILITY_ID,FCFL_VENDOR_ID from FUS_CONN_FTO_LL where FCF_FEASIBILITY_ID='".$fid."' and FCFL_VENDOR_ID='".$venID."'";	
		$res = DB::ExecuteQuery($query);
		return $res[0];
	}
	
	function getCustName($fid){
		$query	=	"select fcrc_cust_name, fcrc_cust_id from fus_conn_feasibility a, fus_conn_req_cust b where a.fcrc_id = b.fcrc_id and a.fcf_feasibility_id ='".$fid."'";	
		$res = DB::ExecuteQuery($query);
		return $res[0];
	}
	
	function getNNAPoint($nodeSel){	
		$nna_sql = "SELECT FCNP_NNA_POINT_NAME,FCNP_NNA_POINT_ADDRESS FROM FUS_CONN_NNA_POINT WHERE FCNP_STATUS = 'Y' AND FCNP_ID = '".$nodeSel."' ";

		return DB::ExecuteQuery($nna_sql);
		
	}
	
	function LoadByNNAName(){
		$getNNAsql = "SELECT FCNP_ID,FCNP_NNA_POINT_NAME FROM FUS_CONN_NNA_POINT WHERE FCNP_STATUS = 'Y'";	
		
		return DB::ExecuteQuery($getNNAsql);
		
	}
	
}
?>