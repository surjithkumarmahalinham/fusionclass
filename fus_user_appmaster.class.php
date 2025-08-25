<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 22 2009
# DESCRIPTION  : FUS_USER_APPMASTER CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_USER_APPMASTER extends DBObject
{

	var $FUA_ID;
	var $FUA_USERID;
	var $FUA_LOGINNAME;
	var $FUA_FULLNAME;
	var $FUA_EMAIL;
	var $FUA_LOCATIONID;
	var $FUA_DESIGNATION;
	var $FUA_SBUID;
	var $FUA_GENDER;
	var $FUA_GRADE;
	var $FUA_USERTYPE_ID;
	var $FUA_STATUS;
	var $FUA_CREATED_BY;
	var $FUA_CREATED_ON;
	var $FUA_MODIFIED_BY;
	var $FUA_MODIFIED_ON;  
	var $FUA_REGION;
	var $FUM_UTID;
        var $FUA_MOBILE_NO;
        var $FUA_USER_ROLE;
        var $FUA_REF_USERID;

	function __construct($FUA_USERID = null)
    {
        parent::__construct("FUS_USER_APPMASTER", array("FUA_USERID"));

        if ($FUA_USERID !== null) {
            $this->FUA_USERID = $FUA_USERID;
            $result = $this->Load($this->FUA_USERID);
            return $result;
        }
    }

    // Legacy constructor alias for PHP 5/old calls
    function FUS_USER_APPMASTER($FUA_USERID = null)
    {
        self::__construct($FUA_USERID);
    }

	function Load($FUA_USERID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FUA_USERID)))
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
		//		$this->FUA_USERID = $insertedId;

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FUA_USERID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FUA_USERID);

		return $result;
	}


	function Delete($FUA_USERID=null)
	{
		if (null != $FUA_USERID)
		{
			$result = $this->DeleteByPK(array($FUA_USERID),$rowsDeleted);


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
			$this->fieldsArray = array(	"FUA_ID",
										"FUA_USERID",
										"FUA_LOGINNAME",
										"FUA_FULLNAME",
										"FUA_EMAIL",
										"FUA_LOCATIONID",
										"FUA_DESIGNATION",
										"FUA_SBUID",
										"FUA_GENDER",
										"FUA_GRADE",
										"FUA_USERTYPE_ID",
										"FUA_STATUS",
										"FUA_CREATED_BY",
										"FUA_CREATED_ON",
										"FUA_MODIFIED_BY",
										"FUA_MODIFIED_ON",  
										"FUA_REGION",
                                                                                "FUM_UTID",
                                                                                "FUA_MOBILE_NO",
				                                                "FUA_USER_ROLE",
				                                                "FUA_REF_USERID"		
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
	
	function LoadByUserId($UId= null)
	{
		
		if (null == $UId) return false;

		$query = "SELECT * FROM FUS_USER_APPMASTER WHERE FUA_ID='".$UId."'";
		
		return DB::ExecuteQuery($query);

	}

	function LoadByUserName($usrName= null)  
	{
		
		if (null == $usrName) return false;

		$query = "SELECT FUA_LOGINNAME FROM FUS_USER_APPMASTER WHERE FUA_LOGINNAME='".$usrName."' AND FUA_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByUserNameID($usrName= null, $usrID= null)
	{
		
		if (null == $usrName) return false;

		$query = "SELECT FUA_LOGINNAME FROM FUS_USER_APPMASTER WHERE FUA_LOGINNAME='".$usrName."' AND FUA_USERID !='".$usrID."' AND FUA_STATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
	function LoadByUserType()
	{
		$query = "SELECT FUM_UTID, FUM_UTNAME FROM FUS_USERTYPE_MASTER WHERE FUM_UTSTATUS='Y'";
		
		return DB::ExecuteQuery($query);

	}
}
?>