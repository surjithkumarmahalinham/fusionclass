<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 19-08-2019
# DESCRIPTION  : FUS_CONN_IMPL_PROJ_TREMARKS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_IMPL_PROJ_TREMARKS extends DBObject {

 	var $FCIPT_ID;
	var $FCI_ID;
	var $FCIPT_REMARKS;
	var $FCIPT_ACTIVE_STATUS;
	var $FCIPT_CREATED_ON;
	var $FCIPT_CREATED_BY;
	var $FCIPT_LEVEL;
	var $FCIPT_UPDATE_TYPE;
	var $FCIPT_PMO_UPDATED_BY;

function FUS_CONN_IMPL_PROJ_TREMARKS($FCIPT_ID = null) { 

        parent::DBObject("FUS_CONN_IMPL_PROJ_TREMARKS", array("FCIPT_ID"));
        $result = array();
        if (null != $FCIPT_ID) {
            $this->FCIPT_ID = $FCIPT_ID;
            $result = $this->Load($this->FCIPT_ID);
        }
        return $result;

    }

function Load($FCIPT_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCIPT_ID)))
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

        $result = $this->UpdateByPK(array($this->FCIPT_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIPT_ID);

        return $result;
    }

function Delete($FCIPT_ID = null) {
        if (null != $FCIPT_ID) {
            $result = $this->DeleteByPK(array($FCIPT_ID), $rowsDeleted);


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
	"FCIPT_ID",
	"FCI_ID",
	"FCIPT_REMARKS",
	"FCIPT_ACTIVE_STATUS",
	"FCIPT_CREATED_ON",
	"FCIPT_CREATED_BY",
	"FCIPT_LEVEL","FCIPT_UPDATE_TYPE","FCIPT_PMO_UPDATED_BY" 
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
	
	function getRemarks($fci_id){
        $ret_remarks = '';
        $remarks = $this->SelectRows('FCIPT_REMARKS', " FCI_ID ='$fci_id' AND FCIPT_ACTIVE_STATUS='Y'");
        
        if(count($remarks) > 0){ 
            foreach($remarks as $remark){
                $ret_remarks .= (string)$remark['FCIPT_REMARKS']; 
            } 
        }
        return $ret_remarks;
    }
	
} 