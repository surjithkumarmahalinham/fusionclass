<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 08-09-2015
# DESCRIPTION  : FUS_CONN_PO_AUTO_CLOSE

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PO_AUTO_CLOSE extends DBObject {

 	var $FCPAC_ID;
	var $FCCP_ID;
	var $FCCP_REF_ID;
	var $FCPAC_CREATE_ON;
	var $FCPAC_CREATED_BY;
	var $FCPAC_CLOSED_ON;
	var $FCPAC_CLOSED_BY;
	var $FCPAC_STATUS;
        var $FCPAC_UPDATED_BY;
        var $FCPAC_UPDATED_ON;

function FUS_CONN_PO_AUTO_CLOSE($FCPAC_ID = null) { 

        parent::DBObject("FUS_CONN_PO_AUTO_CLOSE", array("FCPAC_ID"));
        $result = array();
        if (null != $FCPAC_ID) {
            $this->FCPAC_ID = $FCPAC_ID;
            $result = $this->Load($this->FCPAC_ID);
        }
        return $result;

    }

function Load($FCPAC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPAC_ID)))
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

        $result = $this->UpdateByPK(array($this->FCPAC_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPAC_ID);

        return $result;
    }

function Delete($FCPAC_ID = null) {
        if (null != $FCPAC_ID) {
            $result = $this->DeleteByPK(array($FCPAC_ID), $rowsDeleted);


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
	"FCPAC_ID",
	"FCCP_ID",
	"FCCP_REF_ID",
	"FCPAC_CREATE_ON",
	"FCPAC_CREATED_BY",
	"FCPAC_CLOSED_ON",
	"FCPAC_CLOSED_BY",
	"FCPAC_STATUS",
                "FCPAC_UPDATED_BY",
                "FCPAC_UPDATED_ON"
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