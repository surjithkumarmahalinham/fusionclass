<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 06-08-2015
# DESCRIPTION  : FUS_SUBGROUP_MASTER

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_SUBGROUP_MASTER extends DBObject {

 	var $FSM_ID;
	var $FGM_GID;
	var $FMM_ID;
	var $FSM_TITLE;
	var $FSM_STATUS;
	var $FSM_CREATED_ON;
	var $FSM_CREATED_BY;
	var $FSM_UPDATED_ON;
	var $FSM_UPDATED_BY;

function FUS_SUBGROUP_MASTER($FSM_ID = null) { 

        parent::DBObject("FUS_SUBGROUP_MASTER", array("FSM_ID"));
        $result = array();
        if (null != $FSM_ID) {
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

function Insert() {

        $this->SetAllTableFields();
        $insertedId = 0;

        $success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);

        return $success;
    }

function Update($valuesArray = null) {
        $this->SetAllTableFields();
        if (null == $valuesArray)
            $valuesArray = $this->GetValuesFromFields();

        $result = $this->UpdateByPK(array($this->FSM_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FSM_ID);

        return $result;
    }

function Delete($FSM_ID = null) {
        if (null != $FSM_ID) {
            $result = $this->DeleteByPK(array($FSM_ID), $rowsDeleted);


            if (!$result)
                return false;
            return $result;
        }
    }

function SetValuesToMembers($fieldValuePair) {
        foreach ($fieldValuePair as $key => $value) {
            $this->$key = $value;
        }
    }

function SetAllTableFields() {
        if (null == $this->fieldsArray) {
            $this->fieldsArray = array(
	"FSM_ID",
	"FGM_GID",
	"FMM_ID",
	"FSM_TITLE",
	"FSM_STATUS",
	"FSM_CREATED_ON",
	"FSM_CREATED_BY",
	"FSM_UPDATED_ON",
	"FSM_UPDATED_BY",
           );
        }
    }

    function SetMemberValues($fieldValuesArray) {
        if (!empty($fieldValuesArray) > 0) {
            foreach ($fieldValuesArray as $field => $value) {
                $this->$field = $value;
            }
        }
    }
} 