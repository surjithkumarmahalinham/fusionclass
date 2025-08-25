<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 05-11-2020
# DESCRIPTION  : FUS_MULTI_SERVICE

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_MULTI_SERVICE extends DBObject {

 	var $FUS_REF_ID;
	var $FUS_LINK_ID;
	var $FUS_LAST_MILE;
	var $FUS_PARENT_LINK;
	var $FUS_BANDWIDTH;
	var $FUS_ADDRESS;
	var $FUS_STATUS;
	var $FUS_CREATED_ON;
	var $FUS_CREATED_BY;
	var $FUS_MODIFIED_ON;
    var $FUS_MODIFIED_BY;
    var $FUS_APPROVEL;
    var $FUS_APPROVEL_STATUS;
function FUS_MULTI_SERVICE($FUS_REF_ID = null) { 

        parent::DBObject("FUS_MULTI_SERVICE", array("FUS_REF_ID"));
        $result = array();
        if (null != $FUS_REF_ID) {
            $this->FUS_REF_ID = $FUS_REF_ID;
            $result = $this->Load($this->FUS_REF_ID);
        }
        return $result;

    }

function Load($FUS_REF_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FUS_REF_ID)))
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

        $result = $this->UpdateByPK(array($this->FUS_REF_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FUS_REF_ID);

        return $result;
    }

function Delete($FUS_REF_ID = null) {
        if (null != $FUS_REF_ID) {
            $result = $this->DeleteByPK(array($FUS_REF_ID), $rowsDeleted);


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
	"FUS_REF_ID",
	"FUS_LINK_ID",
	"FUS_LAST_MILE",
	"FUS_PARENT_LINK",
	"FUS_BANDWIDTH",
	"FUS_ADDRESS",
	"FUS_STATUS",
	"FUS_CREATED_ON",
	"FUS_CREATED_BY",
	"FUS_MODIFIED_ON",
    "FUS_MODIFIED_BY",
    "FUS_APPROVEL",
    "FUS_APPROVEL_STATUS",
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