<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 12-05-2015
# DESCRIPTION  : FUS_CONN_STALE_HO_REG

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_STALE_HO_REG extends DBObject {

 	var $FCSHR_ID;
	var $FCSHR_HO_REG;
	var $FCSHR_RSDM;
	var $FCSHR_ACTIVE_STATUS;
	var $FCSHR_CREATED_BY;
	var $FCSHR_CREATED_ON;
	var $FCSHR_USER_ID;
        var $FCSHR_CUS_ID;
        var $FCSHR_PM;

function FUS_CONN_STALE_HO_REG($FCSHR_ID = null) { 

        parent::DBObject("FUS_CONN_STALE_HO_REG", array("FCSHR_ID"));

        if (null != $FCSHR_ID) {
            $this->FCSHR_ID = $FCSHR_ID;
            $result = $this->Load($this->FCSHR_ID);
        }
        return $result;

    }

function Load($FCSHR_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCSHR_ID)))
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

        $result = $this->UpdateByPK(array($this->FCSHR_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCSHR_ID);

        return $result;
    }

function Delete($FCSHR_ID = null) {
        if (null != $FCSHR_ID) {
            $result = $this->DeleteByPK(array($FCSHR_ID), $rowsDeleted);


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
			"FCSHR_ID",
			"FCSHR_HO_REG",
			"FCSHR_RSDM",
			"FCSHR_ACTIVE_STATUS",
			"FCSHR_CREATED_BY",
			"FCSHR_CREATED_ON",
			"FCSHR_USER_ID",
                        "FCSHR_CUS_ID",
                        "FCSHR_PM"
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