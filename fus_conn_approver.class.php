 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 06-10-2014
# DESCRIPTION  : FUS_CONN_APPROVER

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_APPROVER extends DBObject {

 	var $FCA_ID;
	var $FCAL_ID;
	var $FCA_APPROVER;
	var $FCA_DESCRIPTION;
	var $FCA_MAIL_NOTIF;
	var $CREATED_BY;
	var $CREATED_ON;

function FUS_CONN_APPROVER($FCA_ID = null) { 

        parent::DBObject("FUS_CONN_APPROVER", array("FCA_ID"));

        if (null != $FCA_ID) {
            $this->FCA_ID = $FCA_ID;
            $result = $this->Load($this->FCA_ID);
        }
        return $result;

    }

function Load($FCA_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCA_ID)))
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

        $result = $this->UpdateByPK(array($this->FCA_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCA_ID);

        return $result;
    }

function Delete($FCA_ID = null) {
        if (null != $FCA_ID) {
            $result = $this->DeleteByPK(array($FCA_ID), $rowsDeleted);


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
	"FCA_ID",
	"FCAL_ID",
	"FCA_APPROVER",
	"FCA_DESCRIPTION",
	"FCA_MAIL_NOTIF",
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
	"required,FCAL_ID,This field is required",
	"required,FCA_APPROVER,This field is required",
	"required,FCA_DESCRIPTION,This field is required",
	"required,FCA_MAIL_NOTIF,This field is required",
	"required,CREATED_BY,This field is required",
	"required,CREATED_ON,This field is required",
 );
    }
} 