 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 24-11-2014
# DESCRIPTION  : FUS_CONN_IMPL_CSS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IMPL_CSS extends DBObject {

 	var $FCIS_ID;
	var $FCIS_CUST_NAME;
	var $FCIS_SERVICE_TYPE;
	var $FCIS_TOPOLOGY;
	var $FCIS_ROUTING_PROTOCOL;
	var $FCIS_QOS;
	var $FCIS_CI;
	var $FCIS_AS_NO;
	var $FCIS_LOCATION_COUNT;
	var $FCIS_REMARKS;
	var $FCIS_CREATED_BY;
	var $FCIS_CREATED_ON;
	var $FCIS_UPDATED_BY;
	var $FCIS_UPDATED_ON;
	var $FCIS_ACTIVE_STATUS;
	var $FCIS_SOLUTION_DOC;

function FUS_CONN_IMPL_CSS($FCIS_ID = null) { 

        parent::DBObject("FUS_CONN_IMPL_CSS", array("FCIS_ID"));

        if (null != $FCIS_ID) {
            $this->FCIS_ID = $FCIS_ID;
            $result = $this->Load($this->FCIS_ID);
        }
        return $result;

    }

function Load($FCIS_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIS_ID)))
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

        $result = $this->UpdateByPK(array($this->FCIS_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIS_ID);

        return $result;
    }

function Delete($FCIS_ID = null) {
        if (null != $FCIS_ID) {
            $result = $this->DeleteByPK(array($FCIS_ID), $rowsDeleted);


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
	"FCIS_ID",
	"FCIS_CUST_NAME",
	"FCIS_SERVICE_TYPE",
	"FCIS_TOPOLOGY",
	"FCIS_ROUTING_PROTOCOL",
	"FCIS_QOS",
	"FCIS_CI",
	"FCIS_AS_NO",
	"FCIS_LOCATION_COUNT",
	"FCIS_REMARKS",
	"FCIS_CREATED_BY",
	"FCIS_CREATED_ON",
	"FCIS_UPDATED_BY",
	"FCIS_UPDATED_ON",
	"FCIS_ACTIVE_STATUS",
	"FCIS_SOLUTION_DOC",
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