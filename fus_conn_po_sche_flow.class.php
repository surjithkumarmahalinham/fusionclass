 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 27-11-2014
# DESCRIPTION  : FUS_CONN_PO_SCHE_FLOW

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PO_SCHE_FLOW extends DBObject {

 	var $FCPSF_ID;
	var $FCPSF_LEVEL_ID;
	var $FCPS_ID;
	var $FCPSF_UPDATED_BY;
	var $FCPSF_UPDATED_ON;
	var $FCPSF_STATUS;
	var $FCPSF_REMARKS;

function FUS_CONN_PO_SCHE_FLOW($FCPSF_ID = null) { 

        parent::DBObject("FUS_CONN_PO_SCHE_FLOW", array("FCPSF_ID"));

        if (null != $FCPSF_ID) {
            $this->FCPSF_ID = $FCPSF_ID;
            $result = $this->Load($this->FCPSF_ID);
        }
        return $result;

    }

function Load($FCPSF_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPSF_ID)))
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

        $valuesArrays = array_filter($valuesArray, 'strlen');
        $result = $this->UpdateByPK(array($this->FCPSF_ID), $valuesArrays, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPSF_ID);

        return $result;
    }

function Delete($FCPSF_ID = null) {
        if (null != $FCPSF_ID) {
            $result = $this->DeleteByPK(array($FCPSF_ID), $rowsDeleted);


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
	"FCPSF_ID",
	"FCPSF_LEVEL_ID",
	"FCPS_ID",
	"FCPSF_UPDATED_BY",
	"FCPSF_UPDATED_ON",
	"FCPSF_STATUS",
	"FCPSF_REMARKS",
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