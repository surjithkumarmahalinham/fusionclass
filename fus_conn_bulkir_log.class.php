<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 23-05-2019
# DESCRIPTION  : FUS_CONN_BULKIR_LOG

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_BULKIR_LOG extends DBObject {

 	var $FCBL_ID;
	var $FCBL_FCI_ID;
	var $FCBL_FCI_LINKID;
	var $FCBL_TEMP_FILENAME;
	var $FCBL_CREATED_BY;
	var $FCBL_CREATED_ON;

function FUS_CONN_BULKIR_LOG($FCBL_ID = null) { 

        parent::DBObject("FUS_CONN_BULKIR_LOG", array("FCBL_ID"));
        $result = array();
        if (null != $FCBL_ID) {
            $this->FCBL_ID = $FCBL_ID;
            $result = $this->Load($this->FCBL_ID);
        }
        return $result;

    }

function Load($FCBL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCBL_ID)))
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

        $result = $this->UpdateByPK(array($this->FCBL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCBL_ID);

        return $result;
    }

function Delete($FCBL_ID = null) {
        if (null != $FCBL_ID) {
            $result = $this->DeleteByPK(array($FCBL_ID), $rowsDeleted);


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
	"FCBL_ID",
	"FCBL_FCI_ID",
	"FCBL_FCI_LINKID",
	"FCBL_TEMP_FILENAME",
	"FCBL_CREATED_BY",
	"FCBL_CREATED_ON",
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