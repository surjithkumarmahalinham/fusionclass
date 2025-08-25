<?php
/**
	 *	!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*! Connectivity Post-Order !*!*!*!*!*!*!*!*!!*!*!*!*!*!*!*!*!*!*!
	 *	 File used to store the COS application details.
	 *   ^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^
	 *   Created by : P.Karthikeyan
	 * 	 Created on : 2nd Nov 2009
	 * !*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!*!!*!*!*!*!*!
	 */

	class FUS_CONN_IMPL_COS extends DBObject{

		// Declaring the class variables

		var $FCIC_ID;
		var $FCI_ID;
		var $FCIC_CUST_NAME;
		var $FCIC_PACK_MARK;
		var $FCIC_LOC;
		var $FCIC_DMD_BAND;
		var $FCIC_GLD_BAND;
		var $FCIC_BRZ_BAND;
		var $FCIC_DMD_DSCP;
		var $FCIC_GLD_DSCP;
		var $FCIC_BRZ_DSCP;
		var $FCIC_DMD_RMKS;
		var $FCIC_GLD_RMKS;
		var $FCIC_BRZ_RMKS;
		var $FCIC_BW_LOC;
		var $FCIC_APP_NAME;
		var $FCIC_IP_SUBNET;
		var $FCIC_APP_PORTNO;
		var $FCIC_BW_DSCP;
		var $FCIC_BW_PER;
		var $FCIC_STATUS;
		var $FCIC_CREATED_BY;
		var $FCIC_CREATED_ON;
		var $FCIC_MODIFIED_BY;
		var $FCIC_MODIFIED_ON;

		/*
		 *  Constructor for Connectivity Customer Application
		 */

		function FUS_CONN_IMPL_COS($FCI_ID = null) {
	    	
	    	parent::DBObject("FUS_CONN_IMPL_COS",array("FCI_ID"));
	    	$result = array();
	    	
	    	if($FCI_ID != null){
	    		$this->FCI_ID = $FCI_ID;
	    		$result = $this->load($this->FCI_ID);
	    	}	    	
	    	return $result;	    	
	    }

		/*
		 *  Function for loading the Connectivity BGP Details based on the FCI_ID
		 * 
		 * 	Parameter : $FCI_ID
		 */
	    
	    function Load($FCI_ID){
	    	
			if ($conn_records = $this->LoadByPK(array($FCI_ID))){				 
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

		function Update($valuesArray=null)
		{
			$this->SetAllTableFields();
			if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();
	
			$result = $this->UpdateByPK(array($this->FCI_ID), $valuesArray, $rowsUpdated);	
			if (!$result) return false;	
			$this->Load($this->FCI_ID);
	
			return $result;
		}
	
	
		function Delete($FCI_ID=null)
		{
			if (null != $FCI_ID)
			{
				$result = $this->DeleteByPK(array($FCI_ID),$rowsDeleted);				
				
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
				$this->fieldsArray = array(	"FCIC_ID",
											"FCI_ID",
											"FCIC_CUST_NAME",
											"FCIC_PACK_MARK",
											"FCIC_LOC",
											"FCIC_DMD_BAND",
											"FCIC_GLD_BAND",
											"FCIC_BRZ_BAND",
											"FCIC_DMD_DSCP",
											"FCIC_GLD_DSCP",
											"FCIC_BRZ_DSCP",
											"FCIC_DMD_RMKS",
											"FCIC_GLD_RMKS",
											"FCIC_BRZ_RMKS",
											"FCIC_BW_LOC",
											"FCIC_APP_NAME",
											"FCIC_IP_SUBNET",
											"FCIC_APP_PORTNO",
											"FCIC_BW_DSCP",
											"FCIC_BW_PER",
											"FCIC_STATUS",
											"FCIC_CREATED_BY",
											"FCIC_CREATED_ON",
											"FCIC_MODIFIED_BY",
											"FCIC_MODIFIED_ON");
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
		
		public function VIEW_RESULT($link_id,$header_id){

		$query 		= "SELECT * FROM FUS_LINK_CONNECTIVITY WHERE  LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."'";
		$res = DB::ExecuteQuery($query);

		########################################################################
		//ADD SEPECIAL COMMENTS
		$querySpecial 	 ="SELECT DISTINCT(OL.LINE_ID),OL.ORDERED_ITEM,OL.CUSTOMER_JOB FROM ";
		$querySpecial 	.="SIFY_ORDER_HEADER_VIEW OH,SIFY_ORDER_LINE_VIEW OL,SIFY_ORDER_LINES_ALL AL ";
		$querySpecial 	.="WHERE OH.HEADER_ID=OL.HEADER_ID AND OL.LINE_ID=AL.LINE_ID ";
		$querySpecial 	.="AND OL.LINE_TYPE_ID=AL.LINE_TYPE_ID AND AL.LINK_ID='".$link_id."' AND OH.HEADER_ID='".$header_id."' AND OL.ORDERED_ITEM LIKE '%RC-BWC'";

		$resSpecial = DB::ExecuteQuery($querySpecial);

		$cnt = count($resSpecial);
		$arrS = array();

		for($i=0;$i<$cnt;$i++){

			$arrS[] = substr($resSpecial[$i]['CUSTOMER_JOB'],18,13);

		}
		########################################################################

		foreach ($res[0] as $akey => $aval) {

			$this->ConnlinkResult->{$akey} = (is_null($aval) ? "N/A" : $aval);
		}

		$this->ConnlinkResult->{'SPL_CMD'} =  ($cnt > 0)  ? implode(",",$arrS) : "N/A";

		return 	$this->ConnlinkResult;
	}
	}
?>