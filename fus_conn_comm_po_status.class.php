 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 10-10-2014
# DESCRIPTION  : FUS_CONN_COMM_PO_STATUS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_COMM_PO_STATUS extends DBObject {

 	var $FCCPS_ID;
	var $FCCP_ID;
	var $FCCPS_NO_APPROVAL;
	var $FCCPS_NO_APPROVED;
	var $FCCPS_STATUS;
	var $FCCPS_START_DATE;
	var $FCCPS_END_DATE;
        var $FCCPS_MODIFIED_ON;

function FUS_CONN_COMM_PO_STATUS($FCCPS_ID = null) { 

        parent::DBObject("FUS_CONN_COMM_PO_STATUS", array("FCCPS_ID"));

        if (null != $FCCPS_ID) {
            $this->FCCPS_ID = $FCCPS_ID;
            $result = $this->Load($this->FCCPS_ID);
        }
        return $result;

    }

function Load($FCCPS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCCPS_ID)))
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

        $result = $this->UpdateByPK(array($this->FCCPS_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCCPS_ID);

        return $result;
    }

function Delete($FCCPS_ID = null) {
        if (null != $FCCPS_ID) {
            $result = $this->DeleteByPK(array($FCCPS_ID), $rowsDeleted);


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
	"FCCPS_ID",
	"FCCP_ID",
	"FCCPS_NO_APPROVAL",
	"FCCPS_NO_APPROVED",
	"FCCPS_STATUS",
	"FCCPS_START_DATE",
	"FCCPS_END_DATE",
        "FCCPS_MODIFIED_ON"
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

 function validateRules(){
        return array(
	"required,FCCP_ID,This field is required",
	"required,FCCPS_NO_APPROVAL,This field is required",
	"required,FCCPS_NO_APPROVED,This field is required",
	"required,FCCPS_STATUS,This field is required",
	"required,FCCPS_START_DATE,This field is required",
	"required,FCCPS_END_DATE,This field is required",
 );
    }
} 