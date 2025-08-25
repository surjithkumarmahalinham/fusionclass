<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI.RAVINDRAN
# DATE		   : JUL 14th, 2011
# DESCRIPTION  : FUS_STATUS_MAST CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_STATUS_MAST extends DBObject
{

	public $FSM_ID;
	public $FSM_STATUS_ID;
	public $FSM_STATUS_NAME;
	public $FSM_CREATED_BY;
	public $FSM_CREATED_ON;
	public $FSM_MODIFIED_BY;
	public $FSM_MODIFIED_ON;
	public $FSM_STATUS;
	public $FSM_FILTER_ID;
	public $FSM_PENDING_STATUS;
	public $FSM_CTRL_NAME;

	public function __construct($FSM_ID = null)
    {
        parent::__construct("FUS_STATUS_MAST", array("FSM_ID"));

        if ($FSM_ID !== null) {
            $this->FSM_ID = $FSM_ID;
            $this->Load($this->FSM_ID);
        }
    }
	
	function FUS_STATUS_MAST($FSM_ID=null)
	{
		parent::DBObject("FUS_STATUS_MAST", array("FSM_ID"));

		if (null != $FSM_ID)
		{
			$this->FSM_ID = $FSM_ID;
			$result = $this->Load($this->FSM_ID);
		}

		return $result;
	}

	function Load($FSM_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSM_ID)))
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

		$result = $this->UpdateByPK(array($this->FSM_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FSM_ID);

		return $result;
	}

	function Delete($FSM_ID=null)
	{
		if (null != $FSM_ID)
		{
			$result = $this->DeleteByPK(array($FSM_ID),$rowsDeleted);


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
			$this->fieldsArray = array("FSM_ID",
			"FSM_STATUS_ID",
			"FSM_STATUS_NAME",
			"FSM_CREATED_BY",
			"FST_CREATED_BY",
			"FSM_CREATED_ON",
			"FSM_MODIFIED_BY",
			"FSM_MODIFIED_ON",
			"FSM_STATUS",
			"FSM_FILTER_ID",
			"FSM_PENDING_STATUS",
			"FSM_CTRL_NAME"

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

}


?>