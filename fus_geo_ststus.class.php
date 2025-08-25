<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 03-11-2020
# DESCRIPTION  : FUS_GEO_STSTUS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_GEO_STSTUS extends DBObject {

 	var $FUS_ID;
	var $FUS_STATUS_CODE;
	var $FUS_DATE;
	var $FUS_FEASIBILITY_ID;
	var $FUS_MESSAGE;
    var $FUS_CREATED_BY;
    var $FUS_STATUS;

function FUS_GEO_STSTUS($FUS_ID = null) { 

        parent::DBObject("FUS_GEO_STSTUS", array("FUS_ID"));
        $result = array();
        if (null != $FUS_ID) {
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

        $result = $this->UpdateByPK(array($this->FUS_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FUS_ID);

        return $result;
    }

function Delete($FUS_ID = null) {
        if (null != $FUS_ID) {
            $result = $this->DeleteByPK(array($FUS_ID), $rowsDeleted);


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
	"FUS_ID",
	"FUS_STATUS_CODE",
	"FUS_DATE",
	"FUS_FEASIBILITY_ID",
	"FUS_MESSAGE",
    "FUS_CREATED_BY",
    "FUS_STATUS",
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