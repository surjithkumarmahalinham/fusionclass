<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Prabu
# DATE         : 30-10-2021
# DESCRIPTION  : FUS_CONN_IMPL_OPG_LOG

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IMPL_OPG_LOG extends DBObject {

 	var $FCIOL_ID;
	var $FCI_ID;
	var $FCIOL_FLOW_STATUS;
	var $FCIOL_CRE_DATE;
	var $FCIOL_CRA_BY;
	var $FCIOL_REMARKS;
	var $FCIOL_STATUS;

function FUS_CONN_IMPL_OPG_LOG($FCIOL_ID = null) { 

        parent::DBObject("FUS_CONN_IMPL_OPG_LOG", array("FCIOL_ID"));
        $result = array();
        if (null != $FCIOL_ID) {
            $this->FCIOL_ID = $FCIOL_ID;
            $result = $this->Load($this->FCIOL_ID);
        }
        return $result;

    }

function Load($FCIOL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIOL_ID)))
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

        $result = $this->UpdateByPK(array($this->FCIOL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIOL_ID);

        return $result;
    }

function Delete($FCIOL_ID = null) {
        if (null != $FCIOL_ID) {
            $result = $this->DeleteByPK(array($FCIOL_ID), $rowsDeleted);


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
			"FCIOL_ID",
			"FCI_ID",
			"FCIOL_FLOW_STATUS",
			"FCIOL_CRE_DATE",
			"FCIOL_CRA_BY",
			"FCIOL_REMARKS",
			"FCIOL_STATUS"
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