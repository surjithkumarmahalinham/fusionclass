 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 06-10-2014
# DESCRIPTION  : FUS_CONN_APPROVER_LEVEL

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_APPROVER_LEVEL extends DBObject {

 	var $FCAL_ID;
	var $FCAL_LEVEL;
	var $FCAL_DESCRIPTION;
	var $STATUS;
	var $CREATED_BY;
	var $CREATED_ON;

function FUS_CONN_APPROVER_LEVEL($FCAL_ID = null) { 

        parent::DBObject("FUS_CONN_APPROVER_LEVEL", array("FCAL_ID"));

        if (null != $FCAL_ID) {
            $this->FCAL_ID = $FCAL_ID;
            $result = $this->Load($this->FCAL_ID);
        }
        return $result;

    }

function Load($FCAL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCAL_ID)))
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

        $result = $this->UpdateByPK(array($this->FCAL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCAL_ID);

        return $result;
    }

function Delete($FCAL_ID = null) {
        if (null != $FCAL_ID) {
            $result = $this->DeleteByPK(array($FCAL_ID), $rowsDeleted);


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
	"FCAL_ID",
	"FCAL_LEVEL",
	"FCAL_DESCRIPTION",
	"STATUS",
	"CREATED_BY",
	"CREATED_ON",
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
	"required,FCAL_LEVEL,This field is required",
	"required,FCAL_DESCRIPTION,This field is required",
	"required,STATUS,This field is required",
	"required,CREATED_BY,This field is required",
	"required,CREATED_ON,This field is required",
 );
    }
} 