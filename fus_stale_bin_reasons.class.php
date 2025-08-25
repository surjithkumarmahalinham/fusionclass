<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 256-0-2015
# DESCRIPTION  : FUS_STALE_BIN_REASONS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_STALE_BIN_REASONS extends DBObject {

 	var $FSBR_ID;
	var $FSBR_REASONS;
	var $FSBR_ACTIVE_STATUS;
	var $FSBR_CREATED_BY;
	var $FSBR_CREATED_ON;

function FUS_STALE_BIN_REASONS($FSBR_ID = null) { 

        parent::DBObject("FUS_STALE_BIN_REASONS", array("FSBR_ID"));

        if (null != $FSBR_ID) {
            $this->FSBR_ID = $FSBR_ID;
            $result = $this->Load($this->FSBR_ID);
        }
        return $result;

    }

function Load($FSBR_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSBR_ID)))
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

        $result = $this->UpdateByPK(array($this->FSBR_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FSBR_ID);

        return $result;
    }

function Delete($FSBR_ID = null) {
        if (null != $FSBR_ID) {
            $result = $this->DeleteByPK(array($FSBR_ID), $rowsDeleted);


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
	"FSBR_ID",
	"FSBR_REASONS",
	"FSBR_ACTIVE_STATUS",
	"FSBR_CREATED_BY",
	"FSBR_CREATED_ON",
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