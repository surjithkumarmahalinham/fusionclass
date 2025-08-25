<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 13-05-2016
# DESCRIPTION  : FUS_OT_HISTORY

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_OT_HISTORY extends DBObject {

 	var $FOH_ID;
	var $FOI_ID;
	var $FOI_CREATED_BY;
	var $FOI_CREATED_ON;
	var $FOI_REMARKS;
	var $FOI_ACTIVE_STATUS;
        var $FOI_STATUS;

function FUS_OT_HISTORY($FOH_ID = null) { 

        parent::DBObject("FUS_OT_HISTORY", array("FOH_ID"));
        $result = array();
        if (null != $FOH_ID) {
            $this->FOH_ID = $FOH_ID;
            $result = $this->Load($this->FOH_ID);
        }
        return $result;

    }

function Load($FOH_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FOH_ID)))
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

        $result = $this->UpdateByPK(array($this->FOH_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FOH_ID);

        return $result;
    }

function Delete($FOH_ID = null) {
        if (null != $FOH_ID) {
            $result = $this->DeleteByPK(array($FOH_ID), $rowsDeleted);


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
			"FOH_ID",
			"FOI_ID",
			"FOI_CREATED_BY",
			"FOI_CREATED_ON",
			"FOI_REMARKS",
			"FOI_ACTIVE_STATUS",
                        "FOI_STATUS"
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