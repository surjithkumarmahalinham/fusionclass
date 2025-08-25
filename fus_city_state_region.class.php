<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : TUESDAY, DEC 07 2010
# DESCRIPTION  : FUS_CITY_STATE_REGION CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_CITY_STATE_REGION extends DBObject
{



	public $FUS_ID;
	public $FUS_CITY;
	public $FUS_STATE;
	public $FUS_REGION;
	public $FUS_STATE_CODE;
	public $FUS_CREATED_BY;
	public $FUS_CREATED_ON;
	// Added by saranya
	public $FUS_WIRELESS_GROUP;
	public $FUS_BSO_LL_GROUP;
	public $FUS_BSO_WL_GROUP;
	public $FUS_FIBER_GROUP;
        public $FUS_STATUS;

	function __construct($FUS_ID=null)
	{
		parent::DBObject("FUS_CITY_STATE_REGION", array("FUS_ID"));
		$result = null;
		if (null != $FUS_ID)
		{
			$this->FUS_ID = $FUS_ID;
			$result = $this->Load($this->FUS_ID);
		}

		return $result;
	}

	function Load($FUS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FUS_ID)))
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
		//		$this->FUS_ID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FUS_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FUS_ID);

		return $result;
	}


	function Delete($FUS_ID=null)
	{
		if (null != $FUS_ID)
		{
			$result = $this->DeleteByPK(array($FUS_ID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FUS_ID",
			"FUS_CITY",
			"FUS_STATE",
			"FUS_REGION",
			"FUS_STATE_CODE",
			"FUS_CREATED_BY",
			"FUS_CREATED_ON",
			"FUS_WIRELESS_GROUP",
			"FUS_BSO_LL_GROUP",
			"FUS_BSO_WL_GROUP",
			"FUS_FIBER_GROUP",
                        "FUS_STATUS");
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

	function LoadByCity($cityName)
	{
		
		$query = "SELECT FUS_CITY FROM FUS_CITY_STATE_REGION WHERE FUS_CITY='".$cityName."'";
		
		return DB::ExecuteQuery($query);

	}

	function LoadByEditCity($FUS_ID,$cityName)
	{
		
		//$query = "SELECT FUS_CITY FROM FUS_CITY_STATE_REGION WHERE FUS_CITY='".$cityName."' AND FUS_ID !='".$FUS_ID."'"; 
		$query = "SELECT distinct upper(FUS_CITY) FUS_CITY FROM oracle_tap_city_v o,fus_city_state_region f where upper(o.CITY) = upper(f.fus_city) and upper(o.STATE) = upper(f.fus_state) and FUS_CITY='".$cityName."' AND FUS_ID !='".$FUS_ID."'"; 
		return DB::ExecuteQuery($query);

	}

      function getstateList($state){

        //$query = "select * from FUS_CITY_STATE_REGION where upper(FUS_STATE) = '". strtoupper($state)."' and FUS_STATUS = 'Y'";   
		$query = "select distinct upper(fus_city) fus_city,upper(fus_state) fus_state,fus_region,fus_state_code,fus_wireless_group from oracle_tap_city_v o,fus_city_state_region f where upper(o.STATE) = upper(f.fus_state) and FUS_STATUS = 'Y' and upper(FUS_STATE) = '". strtoupper($state)."'";
        $res = DB::ExecuteQuery($query);
        $retArr = array();
            foreach ($res as $val) {
                $retArr[] = $val['FUS_STATE'];
            }
            return $retArr;

    }
    
    function getcityList($state){

            //$query = "select FUS_STATE,FUS_CITY from FUS_CITY_STATE_REGION where upper(FUS_STATE) = '". strtoupper($state)."' and FUS_STATUS = 'Y' ";     
			$query = "select distinct upper(FUS_STATE) FUS_STATE,upper(FUS_CITY) FUS_CITY from oracle_tap_city_v o,fus_city_state_region f where upper(o.CITY) = upper(f.fus_city)
 and upper(state) = upper('$state') and FUS_STATUS = 'Y'";
            $res = DB::ExecuteQuery($query);
            $retArr = array();
                foreach ($res as $val) {
                    $retArr[] = $val['FUS_CITY'];
                }
                return $retArr;
            
    }
    
    function getWsgGrp($city){
        
            $query = "select FUS_WIRELESS_GROUP from FUS_CITY_STATE_REGION where FUS_CITY = '". strtoupper($city)."' and FUS_STATUS = 'Y'";   
            $res = DB::ExecuteQuery($query);
            return $res;
            
    }
    
    function getAllStateCityList(){
		//$query = "SELECT FUS_STATE,FUS_CITY,FUS_REGION FROM FUS_CITY_STATE_REGION where FUS_STATUS = 'Y' ORDER BY FUS_STATE ASC";
        $query = "SELECT distinct upper(FUS_STATE) FUS_STATE,upper(FUS_CITY) FUS_CITY,FUS_REGION FROM oracle_tap_city_v o,fus_city_state_region f where upper(o.CITY) = upper(f.fus_city) and upper(o.STATE) = upper(f.fus_state) and FUS_STATUS = 'Y' ORDER BY FUS_STATE ASC";
        return DB::ExecuteQuery($query);
    }
   function SelectWsgGroup($wsgGroupId){ 
        $query = "select FFGM_GNAME from fus_fea_grp_mas where ffgm_gid = '".$wsgGroupId."'";		
        return DB::ExecuteQuery($query);  
    }
}
?>