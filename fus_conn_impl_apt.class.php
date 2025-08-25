<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 13-04-2015
# DESCRIPTION  : FUS_CONN_IMPL_APT

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IMPL_APT extends DBObject {

 	var $FCIA_ID;
	var $FCI_ID;
	var $FCIA_CURFIRMWAREVER;
	var $FCIA_EXPFIRMWAREVER;
	var $FCIA_LATENCY;
	var $FCIA_MAKE;
	var $FCIA_MODE;
	var $FCIA_PACKLOSS;
	var $FCIA_PINGABLE;
	var $FCIA_RSSIVALUE;
	var $FCIA_SNRVALUE;

function FUS_CONN_IMPL_APT($FCIA_ID = null) { 

        parent::DBObject("FUS_CONN_IMPL_APT", array("FCIA_ID"));

        if (null != $FCIA_ID) {
            $this->FCIA_ID = $FCIA_ID;
            $result = $this->Load($this->FCIA_ID);
        }
        return $result;

    }

function Load($FCIA_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIA_ID)))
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

        $result = $this->UpdateByPK(array($this->FCIA_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIA_ID);

        return $result;
    }

function Delete($FCIA_ID = null) {
        if (null != $FCIA_ID) {
            $result = $this->DeleteByPK(array($FCIA_ID), $rowsDeleted);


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
	"FCIA_ID",
	"FCI_ID",
	"FCIA_CURFIRMWAREVER",
	"FCIA_EXPFIRMWAREVER",
	"FCIA_LATENCY",
	"FCIA_MAKE",
	"FCIA_MODE",
	"FCIA_PACKLOSS",
	"FCIA_PINGABLE",
	"FCIA_RSSIVALUE",
	"FCIA_SNRVALUE",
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