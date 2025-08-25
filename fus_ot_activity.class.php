<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 13-05-2016
# DESCRIPTION  : FUS_OT_ACTIVITY
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_OT_ACTIVITY extends DBObject {

 	var $FOA_ID;
	var $FOA_ACTIVITY;
	var $FOA_ACTIVE_STATUS;
	var $FOA_CODE;
	var $FOA_CREATED_BY;
	var $FOA_CREATED_ON;
	var $FOA_MODIFIED_BY;
	var $FOA_MODIFIED_ON;

function FUS_OT_ACTIVITY($FOA_ID = null) { 

        parent::DBObject("FUS_OT_ACTIVITY", array("FOA_ID"));
        $result = array();
        if (null != $FOA_ID) {
            $this->FOA_ID = $FOA_ID;
            $result = $this->Load($this->FOA_ID);
        }
        return $result;

    }

function Load($FOA_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FOA_ID)))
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

        $result = $this->UpdateByPK(array($this->FOA_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FOA_ID);

        return $result;
    }

function Delete($FOA_ID = null) {
        if (null != $FOA_ID) {
            $result = $this->DeleteByPK(array($FOA_ID), $rowsDeleted);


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
			"FOA_ID",
			"FOA_ACTIVITY",
			"FOA_ACTIVE_STATUS",
			"FOA_CODE",
			"FOA_CREATED_BY",
			"FOA_CREATED_ON",
			"FOA_MODIFIED_BY",
			"FOA_MODIFIED_ON"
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