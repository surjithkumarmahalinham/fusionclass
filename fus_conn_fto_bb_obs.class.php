<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 20-01-2016
# DESCRIPTION  : FUS_CONN_FTO_BB_OBS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_FTO_BB_OBS extends DBObject {

 	var $FCFBO_ID;
	var $FCFB_ID;
	var $FCFB_TYPE;
	var $FCFB_LAT;
	var $FCFBO_LON;
	var $FCFBO_HEIGHT;

function FUS_CONN_FTO_BB_OBS($FCFBO_ID = null) { 

        parent::DBObject("FUS_CONN_FTO_BB_OBS", array("FCFBO_ID"));
        $result = array();
        if (null != $FCFBO_ID) {
            $this->FCFBO_ID = $FCFBO_ID;
            $result = $this->Load($this->FCFBO_ID);
        }
        return $result;

    }

function Load($FCFBO_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCFBO_ID)))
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

        $result = $this->UpdateByPK(array($this->FCFBO_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCFBO_ID);

        return $result;
    }

function Delete($FCFBO_ID = null) {
        if (null != $FCFBO_ID) {
            $result = $this->DeleteByPK(array($FCFBO_ID), $rowsDeleted);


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
	"FCFBO_ID",
	"FCFB_ID",
	"FCFB_TYPE",
	"FCFB_LAT",
	"FCFBO_LON",
	"FCFBO_HEIGHT",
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