 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 19-11-2014
# DESCRIPTION  : FUS_CONN_PO_SCH_APP

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PO_SCH_APP extends DBObject {

 	var $FCPSA_ID;
	var $FCPSA_LEVEL;
	var $FCPSA_APPROVER;
	var $FCPSA_CATEGORY;
	var $FCPSA_CREATED_ON;
	var $FCPSA_CREATED_BY;
	var $FCPSA_STATUS;
	var $FCPSA_REMARKS;

function FUS_CONN_PO_SCH_APP($FCPSA_ID = null) { 

        parent::DBObject("FUS_CONN_PO_SCH_APP", array("FCPSA_ID"));

        if (null != $FCPSA_ID) {
            $this->FCPSA_ID = $FCPSA_ID;
            $result = $this->Load($this->FCPSA_ID);
        }
        return $result;

    }

function Load($FCPSA_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPSA_ID)))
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

        $result = $this->UpdateByPK(array($this->FCPSA_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPSA_ID);

        return $result;
    }

function Delete($FCPSA_ID = null) {
        if (null != $FCPSA_ID) {
            $result = $this->DeleteByPK(array($FCPSA_ID), $rowsDeleted);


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
	"FCPSA_ID",
	"FCPSA_LEVEL",
	"FCPSA_APPROVER",
	"FCPSA_CATEGORY",
	"FCPSA_CREATED_ON",
	"FCPSA_CREATED_BY",
	"FCPSA_STATUS",
	"FCPSA_REMARKS",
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