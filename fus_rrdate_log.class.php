<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 20-09-2017
# DESCRIPTION  : FUS_RRDATE_LOG

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_RRDATE_LOG extends DBObject {

 	var $FRL_ID;
	var $FCI_ID;
	var $FRL_RR_DATE;
	var $FRL_CREATED_DATE;
	var $FRL_CREATED_BY;
	var $FRL_MODIFIED_DATE;
	var $FRL_MODIFIED_BY;

function FUS_RRDATE_LOG($FRL_ID = null) { 

        parent::DBObject("FUS_RRDATE_LOG", array("FRL_ID"));
        $result = array();
        if (null != $FRL_ID) {
            $this->FRL_ID = $FRL_ID;
            $result = $this->Load($this->FRL_ID);
        }
        return $result;

    }

function Load($FRL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FRL_ID)))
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

        $result = $this->UpdateByPK(array($this->FRL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FRL_ID);

        return $result;
    }

function Delete($FRL_ID = null) {
        if (null != $FRL_ID) {
            $result = $this->DeleteByPK(array($FRL_ID), $rowsDeleted);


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
	"FRL_ID",
	"FCI_ID",
	"FRL_RR_DATE",
	"FRL_CREATED_DATE",
	"FRL_CREATED_BY",
	"FRL_MODIFIED_DATE",
	"FRL_MODIFIED_BY",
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