<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Mailing Pre-Order *!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *
	 * 	Class File for Mailing Pre-Order Sales Process.
	 *  All the basic operations for the mailing Pre-Order process Sales Part will be defined here.
	 * 	This class file will act as Main class for the Mailing Pre-Order process and handle only the sales related process.
	 * 	File which inherit this class can able to get use of the functions defined here.	 
	 *
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 26 Aug 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class MailingPreOrderSales extends DBObject{

		// Declaring the class variables

	  var $FMR_ID;
	  var $FMR_REQNAME;
	  var $FMR_SOWDATE;
	  var $FMR_SALESREGION;
	  var $FMR_PRESALES_NAME;
	  var $FMR_PRESALES_EMAIL;
	  var $FMR_PRESALES_CONTACTNO;
	  var $FMR_PRESALES_SOLDOC_REQ;
	  var $FMR_PRESALES_SOLDOC_CUSTACCEPT;
	  var $FMR_PRESALES_SOLDOC_FNAME;
	  var $FMR_PRESALES_REMARK;
	  var $FMR_CUSTNAME;
	  var $FMR_CUSTEMAIL;
	  var $FMR_CUSTCONTNO;
	  var $FMR_ITCONTNAME;
	  var $FMR_ITCONTEMAIL;
	  var $FMR_ITCONTNO;
	  var $FMR_LOCITCONTNAME;
	  var $FMR_LOCITCONTEMAIL;
	  var $FMR_LOCITCONTNO;
	  var $FMR_ORDERTYPE_IDS;
	  var $FMR_GEN_CUSTKNOW;
	  var $FMR_GEN_CUSTAWAR;
	  var $FMR_GEN_DEMOPROD;
	  var $FMR_GEN_TIMEFRAME;
	  var $FMR_WSD_PO_FILENAME;
	  var $FMR_CREATEDBY;
	  var $FMR_CREATEDON;
	  var $FMR_MODIFIEDBY;
	  var $FMR_MODIFIEDON;
	  var $FMR_STATUS;
	  var $FMR_PRESALES_UPDATEDON;
	  var $FMR_PRESALES_UPDATEDBY;
	  var $FMR_PMO_UPDATEDON;
	  var $FMR_PMO_UPDATEDBY;
	  var $FMR_PMO_REMARKS;
	  var $FMR_MSGTECH_UPDATEDON;
	  var $FMR_MSGTECH_UPDATEDBY;
	  var $FMR_MSGTECH_REMARKS;
	  var $FMR_OPG_UPDATEDON;
	  var $FMR_OPG_UPDATEDBY;
	  var $FMR_OPG_REMARKS;
	  var $FMR_ERP_ORDERID;
	  
	  
		/*
		 *  Constructor for Mailing PRE ORDER - Sales part class
		 */

		function MailingPreOrderSales($FMR_ID = null) {
	    	
	    	parent::DBObject("FUS_MAIL_REQUEST",array("FMR_ID"));
	    	$result = array();
	    	
	    	if($FMR_ID != null){
	    		$this->FMR_ID = $FMR_ID;
	    		$result = $this->load($this->FMR_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the EAS SOW Details based on the SOWID
		 * 
		 * 	Parameter : FMR_ID
		 */
	    
	    function Load($FMR_ID){
	    	
			if ($mail_records = $this->LoadByPK(array($FMR_ID))){				 
				$this->SetValuesToMembers($mail_records[0]);
				return true;
			}
			else{
				return false;
			}	    	
	    }

/*		function fetchTabValues($tabName,$fldName,$condPair=NULL){

			$sel_orn_sql = "";	
			$sel_orn_sql = "select $fldName from ".$tabName;

			if($condPair){
				$sel_orn_sql .= " where ".$condPair;
			}
			
			$fldSet = DB::ExecuteQuery($sel_orn_sql);
			return $fldSet;
		}
*/
		function Insert()
		{
			$this->SetAllTableFields();
			$insertedId = 0;
			
			//echo"<pre>";
			//print_r($this->GetValuesFromFields());
				
			$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);
	
			//		if (!$success)	return false;
			$this->FMR_ID = $insertedId;	
			
			return $success;
		}

		function Update($valuesArray=null)
		{
			$this->SetAllTableFields();
			if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();
	
			$result = $this->UpdateByPK(array($this->FMR_ID), $valuesArray, $rowsUpdated);
	
			if (!$result) return false;
	
			$this->Load($this->FMR_ID);
	
			return $result;
		}
	
	
		function Delete($FMR_ID=null)
		{
			if (null != $FMR_ID)
			{
				$result = $this->DeleteByPK(array($FMR_ID),$rowsDeleted);			
				if (!$result) return false;
				return $result;
			}
		}
	
		function joinSelect($mtFields=null,$jtFields=null,$jnTabName,$cndField=null,$mtJoinKey,$jtJoinKey){
			
			if($mtFields == "" ){
				$mtFields = 'mt.*';
			}else{
				$mtFields = "mt.".str_replace(",",",mt.",$mtFields);
			}
			
			if($jtFields == ""){
				$jtFields = 'jt.*';
			}else{				
				$jtFields = "jt.".str_replace(",",",jt.",$jtFields);
			}
			
			if($mtFields=="" && $jtFields==""){
				$selFields = '*';
			}else{
				$selFields = $mtFields.",".$jtFields;
			}

			if(!empty($cndField)){
				$cndField = " where ".$cndField;
			}
			
			$jnQuery = "select ".$selFields." from ".$this->tableName." mt left join ".$jnTabName." jt on mt.".$mtJoinKey."="."jt.".$jtJoinKey.$cndField;
			
			//echo"query===>$jnQuery";
			return DB::ExecuteQuery($jnQuery);
			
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
				$this->fieldsArray = array(  "FMR_ID",
											  "FMR_REQNAME",
											  "FMR_SOWDATE",
											  "FMR_SALESREGION",
											  "FMR_PRESALES_NAME",
											  "FMR_PRESALES_EMAIL",
											  "FMR_PRESALES_CONTACTNO",
											  "FMR_PRESALES_SOLDOC_REQ",
											  "FMR_PRESALES_SOLDOC_CUSTACCEPT",
											  "FMR_PRESALES_SOLDOC_FNAME",
											  "FMR_PRESALES_REMARK",
											  "FMR_CUSTNAME",
											  "FMR_CUSTEMAIL",
											  "FMR_CUSTCONTNO",
											  "FMR_ITCONTNAME",
											  "FMR_ITCONTEMAIL",
											  "FMR_ITCONTNO",
											  "FMR_LOCITCONTNAME",
											  "FMR_LOCITCONTEMAIL",
											  "FMR_LOCITCONTNO",
											  "FMR_ORDERTYPE_IDS",
											  "FMR_GEN_CUSTKNOW",
											  "FMR_GEN_CUSTAWAR",
											  "FMR_GEN_DEMOPROD",
											  "FMR_GEN_TIMEFRAME",
											  "FMR_WSD_PO_FILENAME",
											  "FMR_CREATEDBY",
											  "FMR_CREATEDON",
											  "FMR_MODIFIEDBY",
											  "FMR_MODIFIEDON",
											  "FMR_STATUS",
											  "FMR_PRESALES_UPDATEDON",
											  "FMR_PRESALES_UPDATEDBY",
											  "FMR_PMO_UPDATEDON",
											  "FMR_PMO_UPDATEDBY",
											  "FMR_PMO_REMARKS",
											  "FMR_MSGTECH_UPDATEDON",
											  "FMR_MSGTECH_UPDATEDBY",
											  "FMR_MSGTECH_REMARKS",
											  "FMR_OPG_UPDATEDON",
											  "FMR_OPG_UPDATEDBY",
											  "FMR_OPG_REMARKS",
											  "FMR_ERP_ORDERID");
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
	}

/*	*//**
	 * Dummy class for fetching the order type names from the database
	 * This class will extends the base DBObject class 
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *  Created by : P.Karthikeyan
	 * 	Created on : 29 Aug 2009
	 *//*

	class FetchFields extends DBObject{
		
		function fetchTabValues($fldName,$condPair=NULL){
			$sel_orn_sql = "";	
			if($condFld != NULL && $condValue != NULL){
				$condChunk =  "where $condFld = $condValue";
			}		

			$sel_orn_sql = "select $fldName from ".$tabName.($condFld != "" ? $condChunk : "");
			$fldSet = $this->ExecuteQuery($sel_orn_sql);
			
			//$this->tableName = $tabName;
			$fldSet = $this->SelectRows($fldName,$condPair);
			return $fldSet;
		}
	} 
*/
?>