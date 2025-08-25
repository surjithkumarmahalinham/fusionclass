<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 01-07-2017
# DESCRIPTION  : FUS_NON_IMPL_STALE_BIN

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_NON_IMPL_STALE_BIN extends DBObject {

 	var $FNI_ID;
	var $FCT_ID;
	var $FNI_ROOF_ISSUE;
	var $FNI_FIBER_ISSUE;
	var $FNI_LOS_ISSUE;
	var $FNI_CAPACITY_ISSUE;
	var $FNI_SITE_PREPARE;
	var $FNI_FEASIBILE_ISSUE;
	var $FNI_STATUS;
	var $FNI_CREATED_ON;
	var $FNI_CREATED_BY;
	var $FNI_MODIFIED_BY;
	var $FNI_MODIFIED_ON;
	var $FNI_FEASIBILITY_STATUS;
	var $FNI_PAY_ROOF_RIGHT;
	var $FNI_FEAS_NEIGH_BUILDING;
	var $FNI_BUILDING_ACCESS;
	var $FNI_ALTER_BSTN;
	var $FNI_BSTN_NAME;
	var $FNI_TOWER_HT_INC;
	var $FNI_ADD_TOWER_HT;
	var $FNI_NEW_HOP_FEAS;
	var $FNI_NEW_BSTN_FEAS;
	var $FNI_UPLOADED_FILE;
	var $FNI_RR_AMOUNT; 
	var $FNI_NEIGHBOUR_AMOUNT; 
	var $FNI_HOP_CAPEX; 
	var $FNI_HOP_OPEX; 
	var $FNI_BSTN_CAPEX; 
	var $FNI_BSTN_OPEX; 

function FUS_NON_IMPL_STALE_BIN($FNI_ID = null) { 

        parent::DBObject("FUS_NON_IMPL_STALE_BIN", array("FNI_ID"));
        $result = array();
        if (null != $FNI_ID) {
            $this->FNI_ID = $FNI_ID;
            $result = $this->Load($this->FNI_ID);
        }
        return $result;

    }

function Load($FNI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FNI_ID)))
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

        $result = $this->UpdateByPK(array($this->FNI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FNI_ID);

        return $result;
    }

function Delete($FNI_ID = null) {
        if (null != $FNI_ID) {
            $result = $this->DeleteByPK(array($FNI_ID), $rowsDeleted);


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
			"FNI_ID",
			"FCT_ID",
			"FNI_ROOF_ISSUE",
			"FNI_FIBER_ISSUE",
			"FNI_LOS_ISSUE",
			"FNI_CAPACITY_ISSUE",
			"FNI_SITE_PREPARE",
			"FNI_FEASIBILE_ISSUE",
			"FNI_STATUS",
			"FNI_CREATED_ON",
			"FNI_CREATED_BY",
			"FNI_MODIFIED_BY",
			"FNI_MODIFIED_ON",
			"FNI_FEASIBILITY_STATUS",
			"FNI_PAY_ROOF_RIGHT",
			"FNI_FEAS_NEIGH_BUILDING",
			"FNI_BUILDING_ACCESS",
			"FNI_ALTER_BSTN",
			"FNI_BSTN_NAME",
			"FNI_TOWER_HT_INC",
			"FNI_ADD_TOWER_HT",
			"FNI_NEW_HOP_FEAS",
			"FNI_NEW_BSTN_FEAS",
			"FNI_UPLOADED_FILE",
			"FNI_RR_AMOUNT",
			"FNI_NEIGHBOUR_AMOUNT",
			"FNI_HOP_CAPEX",
			"FNI_HOP_OPEX",
			"FNI_BSTN_CAPEX",
			"FNI_BSTN_OPEX"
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