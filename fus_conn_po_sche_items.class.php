 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 25-11-2014
# DESCRIPTION  : FUS_CONN_PO_SCHE_ITEMS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PO_SCHE_ITEMS extends DBObject {

 	var $FCPSI_ID;
	var $FCPS_ID;
	var $FCPSI_AMOUNT;
	var $FCPSI_TAX;
	var $FCPSI_STATUS;
	var $FCPSI_ITEM_ID;
    var $FCPSI_EAMOUNT;
	var $FCPSI_SAC_CODE;
                var $FCPSI_LINK_TYPE;
	var $FCPSI_LINE_NO;
function FUS_CONN_PO_SCHE_ITEMS($FCPSI_ID = null) { 

        parent::DBObject("FUS_CONN_PO_SCHE_ITEMS", array("FCPSI_ID"));

        if (null != $FCPSI_ID) {
            $this->FCPSI_ID = $FCPSI_ID;
            $result = $this->Load($this->FCPSI_ID);
        }
        return $result;

    }

function Load($FCPSI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCPSI_ID)))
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

        $result = $this->UpdateByPK(array($this->FCPSI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCPSI_ID);

        return $result;
    }

function Delete($FCPSI_ID = null) {
        if (null != $FCPSI_ID) {
            $result = $this->DeleteByPK(array($FCPSI_ID), $rowsDeleted);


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
	"FCPSI_ID",
	"FCPS_ID",
	"FCPSI_AMOUNT",
	"FCPSI_TAX",
	"FCPSI_STATUS",
	"FCPSI_ITEM_ID",
                 "FCPSI_EAMOUNT",
	"FCPSI_SAC_CODE",
                 "FCPSI_LINK_TYPE",
	"FCPSI_LINE_NO",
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