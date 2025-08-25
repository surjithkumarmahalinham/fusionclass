<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 27-04-2017
# DESCRIPTION  : FUS_ALLIANCE_USERS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_ALLIANCE_USERS extends DBObject {

 	var $FAU_ID;
	var $FAU_USER_NAME;
	var $FAU_PASSWORD;
	var $FAU_STATUS;
        var $FAU_CREATED_BY;
        var $FAU_CREATED_ON;
        var $FAU_MODIFIED_BY;
        var $FAU_MODIFIED_ON;

function FUS_ALLIANCE_USERS($FAU_ID = null) { 

        parent::DBObject("FUS_ALLIANCE_USERS", array("FAU_ID"));
        $result = array();
        if (null != $FAU_ID) {
            $this->FAU_ID = $FAU_ID;
            $result = $this->Load($this->FAU_ID);
        }
        return $result;

    }

function Load($FAU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FAU_ID)))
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

        $result = $this->UpdateByPK(array($this->FAU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FAU_ID);

        return $result;
    }

function Delete($FAU_ID = null) {
        if (null != $FAU_ID) {
            $result = $this->DeleteByPK(array($FAU_ID), $rowsDeleted);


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
	"FAU_ID",
	"FAU_USER_NAME",
	"FAU_PASSWORD",
	"FAU_STATUS",
        "FAU_CREATED_BY",
        "FAU_CREATED_ON",
        "FAU_MODIFIED_BY",
        "FAU_MODIFIED_ON"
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