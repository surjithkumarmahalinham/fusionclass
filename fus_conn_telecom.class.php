<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Prabu N
# DATE         : 28-06-2017
# DESCRIPTION  : FUS_CONN_TELECOM

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_TELECOM extends DBObject {
    var $FCT_ID;
 	var $FCT_HEADER_ID;
	var $FCT_RSDE_NAME;
	var $FCT_RM_REMARKS;
	var $FCT_PROJECTED_DATE;
	var $FCT_RM_NAME;
	var $FCT_REGION_ID;
	var $FCT_LINK_LAST_MILE;
	var $FCT_ORDER_NUMBER;
	var $FCT_LINK_ID;
	var $FCT_FEASIBILITY_ID;
	var $FCT_FLOW_STATUS;
	var $FCT_STATUS;
	var $FCT_BDM_REMARKS;
	var $FCT_AM_REMARKS;
	var $FCT_CREATED_DATE;
	var $FCT_CREATED_BY;
	var $FCT_MODIFIED_DATE;
	var $FCT_MODIFIED_BY;
	var $FCT_PREV_LINK_TYPE;
	var $FCT_NEW_LINK_TYPE;
	var $FCT_FCI_ID;
	var $FCT_RM_ASSIGNED_ON;
	var $FCT_RSDE_CREAT_ON;
	var $FCT_BDM_CREAT_BY;
	var $FCT_BDM_CREAT_ON;
	var $FCT_RM_FLOW_STATUS;
	var $FCT_RSDE_FLOW_STATUS;
	var $FCT_BDM_FLOW_STATUS;
	var $FCT_PMO_FLOW_STATUS;
	var $FCT_PMO_ASSIGNED_RSDE_ON;
	var $FCT_PMO_ASSIGNED_RSDE_BY;
	var $FCT_AM_FLOW_STATUS;
	var $FCT_PMO_ASSIGNED_AM_ON;
	var $FCT_PMO_ASSIGNED_AM_BY;
	var $FCT_CURRENT_STATUS;
	var $FCT_AM_ASSIGN_BDM_ON;
	var $FCT_AM_ASSIGN_BDM_BY;
	var $FCT_RSDE_REMARKS;
	var $FCT_FEAS_ID;
	var $FCT_PROPOSED_LM;
	var $FCT_PMO_REMARKS;
	var $FCT_PROPOSED_LL_TYPE;
	var $FCT_LINE_ID;
	var $FCT_LINE_TYPE_ID;
	var $FCT_LINK_TYPE;
	var $FCT_OPG_FLOW_STATUS;
	var $FCT_OPG_CREATED_BY;
	var $FCT_OPG_CREATED_ON;
	var $FCT_SERV_MOD_STATUS;
	var $FCT_SER_MOD;
	var $FCT_PRICE_REVISON;
	var $FCT_UPLOAD_NAME;
	var $FCT_OPG_REMARKS;
	var $FCT_LINK_STATUS; 
	var $FCT_CANCEL_BY;
	var $FCT_CANCEL_ON; 
	var $FCT_LM_FIRM;
	var $FCT_CUST_COMM_NEGO;
	var $FCT_BP_FLOW_STATUS;
	var $FCT_BP_REMARKS;
	var $FCT_BP_CREATED_ON;
	var $FCT_BP_CREATED_BY;
	var $FCT_BP_STATUS;

function FUS_CONN_TELECOM($FCT_ID = null) { 

        parent::DBObject("FUS_CONN_TELECOM", array("FCT_ID"));
        $result = array();
        if (null != $FCT_ID) {
            $this->FCT_ID = $FCT_ID;
            $result = $this->Load($this->FCT_ID);
        }
        return $result;

    }

function Load($FCT_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCT_ID)))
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

        $result = $this->UpdateByPK(array($this->FCT_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCT_ID);

        return $result;
    }

function Delete($FCT_ID = null) {
        if (null != $FCT_ID) {
            $result = $this->DeleteByPK(array($FCT_ID), $rowsDeleted);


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
				"FCT_ID",
				"FCT_HEADER_ID",
				"FCT_RSDE_NAME",
				"FCT_RM_REMARKS",
				"FCT_PROJECTED_DATE",
				"FCT_RM_NAME",
				"FCT_REGION_ID",
				"FCT_LINK_LAST_MILE",
				"FCT_ORDER_NUMBER",	
				"FCT_LINK_ID",
				"FCT_FEASIBILITY_ID",
				"FCT_FLOW_STATUS",
				"FCT_STATUS",
				"FCT_BDM_REMARKS",
				"FCT_AM_REMARKS",
				"FCT_CREATED_DATE",
				"FCT_CREATED_BY",
				"FCT_MODIFIED_DATE",
				"FCT_MODIFIED_BY",
				"FCT_PREV_LINK_TYPE",
				"FCT_NEW_LINK_TYPE",
				"FCT_FCI_ID",
				"FCT_RM_ASSIGNED_ON",
				"FCT_RSDE_CREAT_ON",
				"FCT_BDM_CREAT_BY",
				"FCT_BDM_CREAT_ON",
				"FCT_RM_FLOW_STATUS",
				"FCT_RSDE_FLOW_STATUS",
				"FCT_BDM_FLOW_STATUS",
				"FCT_PMO_FLOW_STATUS",
				"FCT_PMO_ASSIGNED_RSDE_ON",
				"FCT_PMO_ASSIGNED_RSDE_BY",
				"FCT_AM_FLOW_STATUS",
				"FCT_PMO_ASSIGNED_AM_ON",
				"FCT_PMO_ASSIGNED_AM_BY",
				"FCT_CURRENT_STATUS",
				"FCT_AM_ASSIGN_BDM_ON",
				"FCT_AM_ASSIGN_BDM_BY",
				"FCT_RSDE_REMARKS",
				"FCT_FEAS_ID",
				"FCT_PROPOSED_LM",
				"FCT_PMO_REMARKS",
				"FCT_PROPOSED_LL_TYPE",
				"FCT_LINE_ID",
				"FCT_LINE_TYPE_ID",
				"FCT_LINK_TYPE",
				"FCT_OPG_FLOW_STATUS",
				"FCT_OPG_CREATED_BY",
				"FCT_OPG_CREATED_ON",
				"FCT_SERV_MOD_STATUS",
				"FCT_SER_MOD",
				"FCT_PRICE_REVISON",
				"FCT_UPLOAD_NAME",
				"FCT_OPG_REMARKS",
				"FCT_LINK_STATUS",
				"FCT_CANCEL_BY",
				"FCT_CANCEL_ON" ,
				"FCT_LM_FIRM",
				"FCT_CUST_COMM_NEGO",
				"FCT_BP_FLOW_STATUS",
				"FCT_BP_REMARKS",
				"FCT_BP_CREATED_ON",
				"FCT_BP_CREATED_BY",
				"FCT_BP_STATUS"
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