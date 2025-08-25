 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 10-11-2014
# DESCRIPTION  : FUS_CONN_MUT_IR_COM

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_MUT_IR_COM extends DBObject {

 	var $FCMIC_ID;
	var $FCMIC_BRANCH_CODE;
	var $FMIU_ID;
	var $FCMIC_IR_DATE;
	var $FCMIC_IR_FILE;
	var $FCMIC_REMARKS;
	var $FCMIC_ACTIVE_STATUS;
	var $FCMIC_CREATED_BY;
	var $FCMIC_CREATED_ON;
	var $FCMIC_MODIFIED_BY;
	var $FCMIC_MODIFIED_ON;
	var $FCMIC_LINK_ID;
	var $FCMIC_ORDER_NO;

function FUS_CONN_MUT_IR_COM($FCMIC_ID = null) { 

        parent::DBObject("FUS_CONN_MUT_IR_COM", array("FCMIC_ID"));

        if (null != $FCMIC_ID) {
            $this->FCMIC_ID = $FCMIC_ID;
            $result = $this->Load($this->FCMIC_ID);
        }
        return $result;

    }

function Load($FCMIC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCMIC_ID)))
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

        $result = $this->UpdateByPK(array($this->FCMIC_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCMIC_ID);

        return $result;
    }

function Delete($FCMIC_ID = null) {
        if (null != $FCMIC_ID) {
            $result = $this->DeleteByPK(array($FCMIC_ID), $rowsDeleted);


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
			"FCMIC_ID",
			"FCMIC_BRANCH_CODE",
			"FMIU_ID",
			"FCMIC_IR_DATE",
			"FCMIC_IR_FILE",
			"FCMIC_REMARKS",
			"FCMIC_ACTIVE_STATUS",
			"FCMIC_CREATED_BY",
			"FCMIC_CREATED_ON",
			"FCMIC_MODIFIED_BY",
			"FCMIC_MODIFIED_ON",
			"FCMIC_LINK_ID",
			"FCMIC_ORDER_NO"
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
?>