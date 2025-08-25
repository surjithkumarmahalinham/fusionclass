<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 19-03-2015
# DESCRIPTION  : FUS_CON_PO_LINK_SURREN

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CON_PO_LINK_SURREN extends DBObject {

 	var $FCPLS_ID;
	var $FCCP_ID;
	var $FCPLS_LINK_ID;
	var $FCPLS_SURRENDER_DATE;
	var $FCPLS_REMARKS;
	var $FCPLS_FILE1_NAME;
	var $FCPLS_FILE1_TMP_NAME;
	var $FCPLS_FILE1_TYPE;
	var $FCPLS_FILE2_NAME;
	var $FCPLS_FILE2_TMP_NAME;
	var $FCPLS_FILE2_TYPE;
	var $FCPLS_CREATE_ON;
	var $FCPLS_CRETED_BY;
	var $FCPLS_ACTIVE_STATUS;
        var $FCPLS_UPDATED_BY;
        var $FCPLS_UPDATED_ON;

function FUS_CON_PO_LINK_SURREN($FCPLS_ID = null) { 

        parent::DBObject("FUS_CON_PO_LINK_SURREN", array("FCPLS_ID"));

        if (null != $FCPLS_ID) {
            $this->FCPLS_ID = $FCPLS_ID;
            $result = $this->Load($this->FCPLS_ID);
        }
        return $result;

    }

function Load($FCPLS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPLS_ID)))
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

        $result = $this->UpdateByPK(array($this->FCPLS_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPLS_ID);

        return $result;
    }

function Delete($FCPLS_ID = null) {
        if (null != $FCPLS_ID) {
            $result = $this->DeleteByPK(array($FCPLS_ID), $rowsDeleted);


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
	"FCPLS_ID",
	"FCCP_ID",
	"FCPLS_LINK_ID",
	"FCPLS_SURRENDER_DATE",
	"FCPLS_REMARKS",
	"FCPLS_FILE1_NAME",
	"FCPLS_FILE1_TMP_NAME",
	"FCPLS_FILE1_TYPE",
	"FCPLS_FILE2_NAME",
	"FCPLS_FILE2_TMP_NAME",
	"FCPLS_FILE2_TYPE",
	"FCPLS_CREATE_ON",
	"FCPLS_CRETED_BY",
	"FCPLS_ACTIVE_STATUS",
        "FCPLS_UPDATED_BY",
        "FCPLS_UPDATED_ON"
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