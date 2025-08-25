<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Prabu N
# DATE         : 28-06-2017
# DESCRIPTION  : FUS_CONN_PART_FEAS

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_PART_FEAS extends DBObject {
    var $FCT_ID;
 	var $FCT_HEADER_ID;
	var $FCT_AM_TYPE;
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
	var $FCT_FEA_STATUS;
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
	var $FCT_ONNET_WSG;
	var $FCT_ONNET_FIBER;
	var $FCT_OFFNET_LL;
	var $FCT_BDM_OPT;
	var $FCT_BP_CONFM_ON;
	var $FCT_BP_CONFM_BY;
	var $FCF_BDM_COMM_VAL;
	var $FCT_MST_HT;
	var $FCT_MST_TYPE;
	var $FCT_MST_BD_HT;
	var $FCT_FIB_KM;
	var $FCT_FIB_CAPEX;
	var $FCT_FIB_OPEX;
	var $FCT_LL_OTC;
	var $FCT_LL_RC;
	var $FCT_LL_CAPEX;
	var $FCT_LTE_OTC;
	var $FCT_LET_ARC;
	var $FCT_PO_FILE;
	var $FCT_NF_REASON;
	var $FCT_REFEAS_ID;
	var $FCT_ADDT_TWR_HT;
	var $FCT_ADDT_OTC;
	var $FCT_ADDT_ARC;
	var $FCT_IS_ADD_COST;

function FUS_CONN_PART_FEAS($FCT_ID = null) { 

        parent::DBObject("FUS_CONN_PART_FEAS", array("FCT_ID"));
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
				"FCT_AM_TYPE",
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
				"FCT_FEA_STATUS",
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
				"FCT_BP_STATUS",
				"FCT_ONNET_WSG",
				"FCT_ONNET_FIBER",
				"FCT_OFFNET_LL",
				"FCT_BDM_OPT",
				"FCT_BP_CONFM_BY",
				"FCT_BP_CONFM_ON",
				"FCF_BDM_COMM_VAL",
				"FCT_MST_HT",
				"FCT_MST_TYPE",
				"FCT_MST_BD_HT",
				"FCT_FIB_KM",
				"FCT_FIB_CAPEX",
				"FCT_FIB_OPEX",
				"FCT_LL_OTC",
				"FCT_LL_RC",
				"FCT_LL_CAPEX",
				"FCT_LTE_OTC",
				"FCT_LET_ARC",
				"FCT_PO_FILE",
				"FCT_NF_REASON",
				"FCT_REFEAS_ID",
				"FCT_ADDT_TWR_HT",
				"FCT_ADDT_OTC",
				"FCT_ADDT_ARC",
				"FCT_IS_ADD_COST"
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