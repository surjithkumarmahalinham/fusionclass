<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : WEDNESDAY, OCTOBER 7 2009
# MODIFY DATE  : THURSDAY , NOVEMBER 26 2009 [26/11]
# DESCRIPTION  : FUS_CONN_FTO_BB CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_CONN_FTO_BB extends DBObject
{

	var $FCFB_ID;
	var $FCFB_WIRELESS_OPTION;
	//FEASIBILE
	var $FCFB_MAST_HEIGHT;
	var $FCFB_MAST_TYPE;
	var $FCFB_MAST_MODEL;
	var $FCFB_BUILDING_HEIGHT;
	var $FCFB_STP_LENGTH;
	var $FCFB_FIBRE_LENGTH;
	var $FCFB_DEPL_GUIDLINE;
	var $FCFB_BSTN_NAME;
	var $FCFB_HOP_REQ;
	var $FCFB_PROPOSED_AREA;
	var $FCFB_CAPEX;
	var $FCFB_OPEX;
	var $FCFB_TIMELINE;
	var $FCFB_BESTCASE_SCENARIO;
	var $FCFB_ANY_ADJACENT;
	var $FCFB_MAST_HEIGHT_OTHER;
	var $FCFB_MAST_TYPE_OTHER;
	var $FCFB_MAST_MODEL_OTHER;
	var $FCFB_BUILDING_HEIGHT_OTHER;
	var $FCFB_STP_LENGTH_OTHER;
	var $FCFB_FIBRE_LENGTH_OTHER;
	var $FCFB_DEPL_GUIDLINE_OTHER;
	var $FCFB_BSTN_NAME_OTHER;
	var $FCFB_GPS_READINGS;
	var $FCFB_AZIMUTH_ANGLE;
	var $FCFB_AIR_DISTANCE;
	var $FCFB_INDEPEND_HOP;
	var $FCFB_IH_PROBOSED_AREA;
	var $FCFB_IH_CAPEX;
	var $FCFB_IH_OPEX;
	var $FCFB_IH_TIMELINE;
	var $FCFB_EXIST_CUST;
	var $FCFB_CUST_NAME;
	var $FCRB_REMARKS;
	
	var $FCFB_AIR_DISTANCE_A;
	var $FCFB_AZIMUTH_ANGLE_A;
	var $FCFB_LAT;
	var $FCFB_LNG;
	var $FCFB_LAT_A;
	var $FCFB_LNG_A;
	
	//NEW BASESTATION
	var $FCFB_NB_PROBOSED_AREA;
	var $FCFB_NB_BSTN_LOCATION;
	var $FCFB_NB_BSO;
	var $FCFB_NB_CAPEX;
	var $FCFB_NB_OPEX;
	var $FCFB_NB_TIMELINES;
	var $FCFB_NB_PROPOSED;
	var $FCFB_NB_REMARKS;
	//EXCEPTION
	var $FCFB_EXCP_IDS;
	var $FCFB_EXCP_OTHERS;
	var $FCFB_EXCP_REASONS;
	var $FCFB_EXCP_REMARKS;
	var $FCFB_EXCP_MAST_HEIGHT;
	var $FCFB_EXCP_MAST_TYPE;
	var $FCFB_EXCP_MAST_MODEL;
	var $FCFB_EXCP_BUILDING_HEIGHT;
	var $FCFB_EXCP_STP_LENGTH;
	var $FCFB_EXCP_FIBER_LENGTH;
	var $FCFB_EXCP_DEPL_GUIDLINE;
	var $FCFB_EXCP_BSTN_NAME;
	//NON FEASIBILE
	var $FCFB_NF_QUESTION1;
	var $FCFB_NF_QUESTION2;
	var $FCFB_NF_QUESTION3;
	var $FCFB_NF_QUESTION4;
	// COMMON
	var $FCFB_CREATED_BY;
	var $FCFB_CREATED_ON;
	var $FCFB_UPDATED_BY;
	var $FCFB_UPDATED_ON;
	var $FCFB_STATUS;
	var $FCF_FEASIBILITY_ID;
	
	// WSM / WSH / T2WSM REMARKS
	var $FCFB_WSM_REMARKS;
	var $FCFB_WSH_REMARKS;
	var $FCFB_T2WSG_REMARKS;

	// FOR LAT and LNG 4th May 2010

	var $FCFB_LAT_DEG;
	var $FCFB_LAT_MIN;
	var $FCFB_LAT_SEC;
	var $FCFB_LAT_DEC;
	var $FCFB_LNG_DEG;
	var $FCFB_LNG_MIN;
	var $FCFB_LNG_SEC;
	var $FCFB_LNG_DEC;

	//Added by vetri on 6/5/10

	var $FCFB_POP_BSTN;
	var $FCFB_APPRO_COST;
	var $FCFB_POPBSTN_REMARKS;
	var $FCFB_POPBSTN_TLINE;
	var $FCFB_SECTOR;
	var $FCFB_SECTOR_REMARKS;

	var $FCFB_COMPLETED_BY;
	
	var $FCFB_IS_ROOF_TOWER;
	var $FCFB_IS_TOWER_LOC_CUST;
	var $FCFB_IS_REASON_DELAY;
	var $FCFB_DOMAIN;
	var $FCFB_DOMAIN_CLASIFICATION;
	var $FCFB_POSSESSOR;
	var $FCFB_OBSTRUCTION;
	var $FCFB_OBSTUCTION_COUNT;
	var $FCFB_BSTN_ID; // prabu 29
	var $L2_ENGINEER; // prabu 29
	
	

	function FUS_CONN_FTO_BB($FCF_FEASIBILITY_ID=null)
	{
		parent::DBObject("FUS_CONN_FTO_BB", array("FCF_FEASIBILITY_ID"));

		if (null != $FCF_FEASIBILITY_ID)
		{
			$this->FCF_FEASIBILITY_ID = $FCF_FEASIBILITY_ID;
			$result = $this->Load($this->FCF_FEASIBILITY_ID);
		}

		return $result;
	}

	function Load($FCF_FEASIBILITY_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCF_FEASIBILITY_ID)))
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


		if (!$success)	return false;

		$this->FCF_FEASIBILITY_ID = $insertedId;
		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();
                                 unset($valuesArray['FCFB_ID']);
		$result = $this->UpdateByPK(array($this->FCF_FEASIBILITY_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCF_FEASIBILITY_ID);

		return $result;
	}

	function UpdateRecord($fieldValueArray, &$rowsUpdated, $whereCondition = null)
	{
		// Generate the update query
		$query = "update ".$this->tableName." set";
		$idx=0;
		foreach($fieldValueArray as $key=>$value)
		{
			$query .= ($idx++ > 0 ? "," : "")." ".$key."='".DB::EscapeString($value)."'";
		}
		$query .= " where ".$whereCondition;
		//echo "<br><br>".$query; exit;
		$result = DB::ExecuteNonQuery($query);

		if (!$result) return false;

		return true;
	}


	function Delete($FCF_FEASIBILITY_ID=null)
	{
		if (null != $FCF_FEASIBILITY_ID)
		{
			$result = $this->DeleteByPK(array($FCF_FEASIBILITY_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FCFB_ID",
			"FCFB_WIRELESS_OPTION",
			"FCFB_MAST_HEIGHT",
			"FCFB_MAST_TYPE",
			"FCFB_MAST_MODEL",
			"FCFB_BUILDING_HEIGHT",
			"FCFB_STP_LENGTH",
			"FCFB_FIBRE_LENGTH",
			"FCFB_DEPL_GUIDLINE",
			"FCFB_BSTN_NAME",
			"FCFB_HOP_REQ",
			"FCFB_PROPOSED_AREA",
			"FCFB_CAPEX",
			"FCFB_OPEX",
			"FCFB_TIMELINE",
			"FCFB_BESTCASE_SCENARIO",
			"FCFB_ANY_ADJACENT",
			"FCFB_MAST_HEIGHT_OTHER",
			"FCFB_MAST_TYPE_OTHER",
			"FCFB_MAST_MODEL_OTHER",
			"FCFB_BUILDING_HEIGHT_OTHER",
			"FCFB_STP_LENGTH_OTHER",
			"FCFB_FIBRE_LENGTH_OTHER",
			"FCFB_DEPL_GUIDLINE_OTHER",
			"FCFB_BSTN_NAME_OTHER",
			"FCFB_GPS_READINGS",
			"FCFB_AZIMUTH_ANGLE",
			"FCFB_AIR_DISTANCE",
			"FCFB_INDEPEND_HOP",
			"FCFB_IH_PROBOSED_AREA",
			"FCFB_IH_CAPEX",
			"FCFB_IH_OPEX",
			"FCFB_IH_TIMELINE",
			"FCFB_EXIST_CUST",
			"FCFB_CUST_NAME",
			"FCRB_REMARKS",
			"FCFB_AIR_DISTANCE_A",
			"FCFB_AZIMUTH_ANGLE_A",
			"FCFB_LAT",
			"FCFB_LNG",
			"FCFB_LAT_A",
			"FCFB_LNG_A",
			"FCFB_NB_PROBOSED_AREA",
			"FCFB_NB_BSTN_LOCATION",
			"FCFB_NB_BSO",
			"FCFB_NB_CAPEX",
			"FCFB_NB_OPEX",
			"FCFB_NB_TIMELINES",
			"FCFB_NB_PROPOSED",
			"FCFB_NB_REMARKS",
			"FCFB_EXCP_IDS",
			"FCFB_EXCP_OTHERS",
			"FCFB_EXCP_REASONS",
			"FCFB_EXCP_REMARKS",
			"FCFB_EXCP_MAST_HEIGHT",
			"FCFB_EXCP_MAST_TYPE",
			"FCFB_EXCP_MAST_MODEL",
			"FCFB_EXCP_BUILDING_HEIGHT",
			"FCFB_EXCP_STP_LENGTH",
			"FCFB_EXCP_FIBER_LENGTH",
			"FCFB_EXCP_DEPL_GUIDLINE",
			"FCFB_EXCP_BSTN_NAME",
			"FCFB_NF_QUESTION1",
			"FCFB_NF_QUESTION2",
			"FCFB_NF_QUESTION3",
			"FCFB_NF_QUESTION4",
			"FCFB_CREATED_BY",
			"FCFB_CREATED_ON",
			"FCFB_UPDATED_BY",
			"FCFB_UPDATED_ON",
			"FCFB_STATUS",
			"FCFB_WSM_REMARKS",
			"FCFB_WSH_REMARKS",
			"FCFB_T2WSG_REMARKS",
			"FCF_FEASIBILITY_ID",
			"FCFB_LAT_DEG",
			"FCFB_LAT_MIN",
			"FCFB_LAT_SEC",
			"FCFB_LAT_DEC",
			"FCFB_LNG_DEG",
			"FCFB_LNG_MIN",
			"FCFB_LNG_SEC",
			"FCFB_LNG_DEC",
			"FCFB_POP_BSTN",
			"FCFB_APPRO_COST",
			"FCFB_POPBSTN_REMARKS",
			"FCFB_POPBSTN_TLINE",
			"FCFB_SECTOR",
			"FCFB_SECTOR_REMARKS",
			"FCFB_COMPLETED_BY",
			"FCFB_IS_ROOF_TOWER",
			"FCFB_IS_TOWER_LOC_CUST",
			"FCFB_IS_REASON_DELAY",
			"FCFB_DOMAIN",
			"FCFB_DOMAIN_CLASIFICATION",
			"FCFB_POSSESSOR",
			"FCFB_OBSTRUCTION",
			"FCFB_OBSTUCTION_COUNT",
			"FCFB_BSTN_ID", // prabu 29
			"L2_ENGINEER" 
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

	function ShowMastHeight($custName =''){ // IF WIRELESS IS FEASIBLE & MASTER HEIGHT > 12 
		$usersession   	=  HttpRequest::GetSessionParm('USER_SESSION');
		$res_region = str_split($usersession->UserRegion,5); 
		$query = "SELECT  FCRC_CUST_NAME,FCF_CREATED_BY,FCF_CREATED_ON,FCF_LOCATION,FCF_CITY,FCF_ADDRESS1 || ' , ' ||FCF_ADDRESS2 || ' , ' || FCF_ADDRESS3 AS ADDRESS,FCFB_CREATED_BY,FCFB_CREATED_ON,FCF_LOCALLOOP_TYPE,B.FCF_FEASIBILITY_ID,D.FUS_REGION || ' ' ||  D.FUS_STATE_CODE AS FUS_REGION,C.FCFB_WIRELESS_OPTION
		FROM FUS_CONN_REQ_CUST A, FUS_CONN_FEASIBILITY B,FUS_CONN_FTO_BB C,FUS_CITY_STATE_REGION D 
		WHERE  A.FCRC_ID = B.FCRC_ID AND B.FCF_FEASIBILITY_ID = C.FCF_FEASIBILITY_ID AND UPPER(TRIM(B.FCF_CITY)) = UPPER(D.FUS_CITY(+)) AND FCF_FLOW_STATUS  = 38 AND FCF_STATUS ='Y' AND FCFB_MAST_HEIGHT > '12' AND C.FCFB_WIRELESS_OPTION = 'Feasible' AND LOWER(A.FCRC_CUST_NAME) LIKE '".strtolower($custName)."%' AND D.FUS_REGION Like '".$res_region[0]."%'";
		
		return DB::ExecuteQuery($query);
	}
	function ShowException($custName =''){ // WIRELESS IS EXCEPTION
		$usersession   	=  HttpRequest::GetSessionParm('USER_SESSION');
		$res_region = str_split($usersession->UserRegion,5); 
		$query = "SELECT  FCRC_CUST_NAME,FCF_CREATED_BY,FCF_CREATED_ON,FCF_LOCATION,FCF_CITY,FCF_ADDRESS1 || ' , ' ||FCF_ADDRESS2 || ' , ' || FCF_ADDRESS3 AS ADDRESS,FCFB_CREATED_BY,FCFB_CREATED_ON,FCF_LINK_TYPE,FCF_LOCALLOOP_TYPE,FCF_SERVICE_TYPE, B.FCF_FEASIBILITY_ID,D.FUS_REGION || ' ' || D.FUS_STATE_CODE AS FUS_REGION,C.FCFB_WIRELESS_OPTION FROM FUS_CONN_REQ_CUST A, FUS_CONN_FEASIBILITY B , FUS_CONN_FTO_BB C,FUS_CITY_STATE_REGION D  WHERE  A.FCRC_ID = B.FCRC_ID AND B.FCF_FEASIBILITY_ID = C.FCF_FEASIBILITY_ID AND UPPER(TRIM(B.FCF_CITY)) = UPPER(D.FUS_CITY(+)) AND FCF_FLOW_STATUS  = 38 AND FCF_STATUS ='Y' AND FCFB_WIRELESS_OPTION IN ('Exception') AND LOWER(A.FCRC_CUST_NAME) LIKE '".strtolower($custName)."%' AND D.FUS_REGION Like '".$res_region[0]."%'";
		return DB::ExecuteQuery($query);
	}
	function ShowNewBSTN($custName =''){
		
		$query = "SELECT  FCRC_CUST_NAME,FCF_CREATED_BY,FCF_CREATED_ON,FCF_LOCATION,FCF_CITY,FCF_ADDRESS1 || ' , ' ||FCF_ADDRESS2 || ' , ' || FCF_ADDRESS3 AS ADDRESS,FCFB_CREATED_BY,FCFB_CREATED_ON,FCF_LINK_TYPE,FCF_LOCALLOOP_TYPE,FCF_SERVICE_TYPE, B.FCF_FEASIBILITY_ID,FCFB_WIRELESS_OPTION FROM FUS_CONN_REQ_CUST A, FUS_CONN_FEASIBILITY B , FUS_CONN_FTO_BB C  WHERE  A.FCRC_ID = B.FCRC_ID AND B.FCF_FEASIBILITY_ID = C.FCF_FEASIBILITY_ID AND  FCF_FLOW_STATUS  = 38 AND FCF_STATUS ='Y' AND FCFB_WIRELESS_OPTION IN('New Basestation','Non Feasible') AND LOWER(A.FCRC_CUST_NAME) LIKE '".strtolower($custName)."%'";
		return DB::ExecuteQuery($query);
	}

        function getFeasibilityDomain(){
          $query = "SELECT FFDM_ID, FFDM_DOMAIN_CLASS FROM FUS_FEA_DOMAIN_MASTER WHERE FFDM_DOMAIN_RELATION= 0 AND FFDM_STATUS='Y' GROUP BY FFDM_ID, FFDM_DOMAIN_CLASS";
          return DB::ExecuteQuery($query);
        }
       function getFeasDomainClass($domain_res){
         $query = "SELECT FFDM_ID, FFDM_DOMAIN_CLASS FROM FUS_FEA_DOMAIN_MASTER WHERE FFDM_DOMAIN_RELATION='".$domain_res."' AND FFDM_STATUS='Y'";
         //echo $query;
         return DB::ExecuteQuery($query);
       }
   function getNearestBSTN($feas_id=''){

		$query = "SELECT FFB_BSTN_ID,FFB_BSTN_NAME,FFB_DISTANCE,FFB_BSTN_LAT,FFB_BSTN_LNG,FFB_REMARKS,FFB_STATUS, FFB_AZIMUTU FROM FUS_FTO_BSTN WHERE FFB_ACTIVE_STATUS='Y' AND FEASIBILITY_ID=".$feas_id."";
		//echo $query;
		return DB::ExecuteQuery($query);
	}
	function getBSTNSector($feas_id=''){

		$query = "SELECT FTBS_SECTOR_IP,FTBS_AZIMUTH,FTBS_IN_TRAFFIC,FTBS_OUT_TRAFFIC,FTBS_BW_DEG FROM FUS_FTO_BSTN_SECTOR 
		WHERE  FEASIBILITY_ID=".$feas_id."";

		return DB::ExecuteQuery($query);
	}
	function getFeasibleBSTN($feas_id=''){
		$query = "SELECT FFB_BSTN_ID, FFB_BSTN_NAME, FFB_DISTANCE, FFB_BSTN_LAT, FFB_BSTN_LNG, FFB_REMARKS, FFB_STATUS, FFB_AZIMUTU FROM FUS_FTO_BSTN WHERE FFB_ACTIVE_STATUS='Y' AND FFB_STATUS='feasible' AND FEASIBILITY_ID=".$feas_id."";
		return DB::ExecuteQuery($query);
	}
	function DECtoDMS($dec)
	{
		$vars = explode(".",$dec);
		$deg = $vars[0];
		$tempma = "0.".$vars[1];
		$tempma = $tempma * 3600;
		$min = floor($tempma / 60);
		$sec = $tempma - ($min*60);
		return array("deg"=>$deg,"min"=>$min,"sec"=>$sec);
	}  
   
}
?>
