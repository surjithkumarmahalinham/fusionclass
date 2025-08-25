<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : K.SATHISH KUMAR
# DATE		   : May 18th, 2011
# DESCRIPTION  : FUS_SERVICE_TYPE CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_SERVICE_TYPE extends DBObject
{

	public $FST_ID;
	public $FST_SERVICE_NAME;
	public $FST_PARENT_ID;
	public $FST_STATUS;
	public $FST_CREATED_BY;
	public $FST_CREATED_ON;
	public $FST_MODIFIED_BY;
	public $FST_MODIFIED_ON;

	public function __construct($FST_ID = null)
    {
        parent::__construct("FUS_SERVICE_TYPE", array("FST_ID"));

        if ($FST_ID !== null) {
            $this->FST_ID = $FST_ID;
            return $this->Load($this->FST_ID); // optional return
        }
    }
	
	function FUS_SERVICE_TYPE($FST_ID=null)
	{
		parent::DBObject("FUS_SERVICE_TYPE", array("FST_ID"));

		if (null != $FST_ID)
		{
			$this->FST_ID = $FST_ID;
			$result = $this->Load($this->FST_ID);
		}

		return $result;
	}

	function Load($FST_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FST_ID)))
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

		$result = $this->UpdateByPK(array($this->FST_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FST_ID);

		return $result;
	}

	function Delete($FST_ID=null)
	{
		if (null != $FST_ID)
		{
			$result = $this->DeleteByPK(array($FST_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FST_ID",
			"FST_SERVICE_NAME",
			"FST_PARENT_ID",
			"FST_STATUS",
			"FST_CREATED_BY",
			"FST_CREATED_ON",
			"FST_MODIFIED_BY",
			"FST_MODIFIED_ON"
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

	function listServiceIdType($ServiceId,$ParentId=''){ //list service type
		
		if($ServiceId == '') return 0;

		if($ParentId!='')
			$spl_SubQuery = "AND TRIM(FST_PARENT_ID) = ".trim($ParentId);
		else
			$spl_SubQuery = "";
	
		$spl_sql = "select FST_SERVICE_NAME from FUS_SERVICE_TYPE WHERE TRIM(FST_ID) = '".trim($ServiceId)."' AND TRIM(FST_STATUS) = 'Y' $spl_SubQuery";
		//echo $spl_sql;

		return DB::ExecuteQuery($spl_sql);
	} 

}


?>