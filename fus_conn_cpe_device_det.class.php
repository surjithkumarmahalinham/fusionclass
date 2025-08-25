<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 08-06-2016
# DESCRIPTION  : FUS_CONN_CPE_DEVICE_DET

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_CPE_DEVICE_DET extends DBObject {

 	var $FCCDN_ID;
	var $FCCDN_LIST;
	var $FCCDN_TYPE;
	var $FCCDN_MAKE_ID;
	var $FCCDN_ACTIVE_STATUS;
	var $FCCDN_CREATED_BY;
	var $FCCDN_CREATED_DATE;
	var $FCCDN_MOD_BY;
	var $FCCDN_MOD_DATE;

function FUS_CONN_CPE_DEVICE_DET($FCCDN_ID = null) { 

        parent::DBObject("FUS_CONN_CPE_DEVICE_DET", array("FCCDN_ID"));
        $result = array();
        if (null != $FCCDN_ID) {
            $this->FCCDN_ID = $FCCDN_ID;
            $result = $this->Load($this->FCCDN_ID);
        }
        return $result;

    }

function Load($FCCDN_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCCDN_ID)))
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

        $result = $this->UpdateByPK(array($this->FCCDN_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCCDN_ID);

        return $result;
    }

function Delete($FCCDN_ID = null) {
        if (null != $FCCDN_ID) {
            $result = $this->DeleteByPK(array($FCCDN_ID), $rowsDeleted);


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
	"FCCDN_ID",
	"FCCDN_LIST",
	"FCCDN_TYPE",
	"FCCDN_MAKE_ID",
	"FCCDN_ACTIVE_STATUS",
	"FCCDN_CREATED_BY",
	"FCCDN_CREATED_DATE",
	"FCCDN_MOD_BY",
	"FCCDN_MOD_DATE",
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