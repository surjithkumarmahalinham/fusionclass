<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 10-11-2020
# DESCRIPTION  : FUS_CONN_BULK_PO

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_BULK_PO extends DBObject {

 	var $FCB_BULK_ID;
	var $FCB_CUSTOMER_NAME;
	var $FBI_COUNT;
	var $FBI_VENDOR;
	var $FBI_BANDWIDTH;
	var $FBI_DATA_CARDS;
	var $FBI_PO_REMARKS;
	var $FBI_PO_MODIFIED_BY;
	var $FBI_PO_MODIFIED_ON;
	var $FBI_PO_CREATED_BY;
	var $FBI_PO_CREATED_ON;
	var $FBI_BSO_QUOTE;
	var $FBI_LINK_REF_ID;
	var $FBI_LASTMILE;
	var $FBI_TYPE;
	var $FBI_FCI_REF_ID;
	var $FBI_ACTIVITY;
	var $FBI_CHANGED_COUNT;
	var $FBI_FLOW_STATUS;
	var $FBI_PO_NUMBER;
	var $FBI_ACTIVE_STATUS;
	var $FBI_DESABLE_STS;
	var $FBI_CLM_REF_ID;
	var $FBI_PR_CREATED_BY;
	var $FBI_PR_CREATED_ON;
	var $FBI_PR_REMARKS;
	var $FBI_BAND_WIDH_REQ_TYPE;
	var $FBI_REGION;
	var $FBI_FROM_LOCATION;
	var $FBI_FROM_ADDRESS;
	var $FBI_TO_LOCATION;
	var $FBI_LINK_TYPE;
	var $FBI_REQUESTOR;
	var $FBI_SUPPLIER_NAME;
	var $FBI_CURRENCY;
	var $FBI_LOCKING_PERIOD_UOM;
	var $FBI_LOCKING_PERIOD;
	var $FBI_VENDOR_DISTANCE;
	var $FBI_CAPACITY;
	var $FBI_SINGLE_CORE_UG_AMOUNT;
	var $FBI_BU_NAME;
	var $FBI_COST_CENTER;
	var $FBI_REMARKS;
	var $FBI_PO_SHIP_TO;
	var $FBI_PO_BILL_TO;
	var $FBI_PO_SUPPLIER_NAME;
	var $FBI_PO_SUPPLIER_SITE;
	var $FBI_PO_ITEM_TYPE;
	var $FBI_PO_USER_ITEM_DESCRIPTION;
	var $FBI_PO_UOM;
	var $FBI_PO_RATE;
	var $FBI_PO_STATUS;
	var $FBI_PO_REVISION_NUM;
	var $FBI_PO_LINE_NO;
	var $FBI_PO_LINE_STATUS;
	var $FBI_PO_CAN_REQ_ON;
	var $FBI_PO_CAN_REQ_RMK;
	var $FBI_PO_CAN_REQ_BY;
	var $FBI_TO_ADDRESS;
	var $FBI_COLO_ID;
	var $FBI_RSDE_LST_TYPE;
	var $FBI_SINGLE_CORE_OH_DIST;
	var $FBI_SINGLE_CORE_OH_AMOUNT;
	var $FBI_SINGLE_CORE_UG_DIST;
	var $FBI_DUAL_CORE_OH_DIST;
	var $FBI_DUAL_CORE_OH_AMOUNT;
	var $FBI_DUAL_CORE_UG_DIST;
	var $FBI_DUAL_CORE_UG_AMOUNT;
	var $FBI_LEASE_LINE_DIST;
	var $FBI_LEASE_LINE_DIST_AMOUNT;
	var $FBI_ORA_PO_STATUS;
	var $FBI_AD_PO_REQ_TYPE;
	var $FBI_AD_PO_CREATED_BY;
	var $FBI_AD_PO_CREATED_ON;
	var $FBI_AD_PO_APPROVED_BY;
	var $FBI_AD_PO_APPROVED_ON;
	var $FBI_AD_PO_APPROVED_STATUS;
	var $FBI_AD_PO_REMARK;
	var $FBI_AD_VC_PO_NUMBER;
	var $FBI_ONETIME_COST;
	var $FBI_NNI_NON;
	var $ORA_CLM_ID;
	var $FBI_ARC_CHARGE;
	var $FBI_ONE_TIME_CHARGE;
	var $FBI_FINANCE_REMARKS;
	var $FBI_REASON_CAPACITY;
	var $FBI_REASON_CAPACITY_LINK;
	var $FBI_FINANCE_QUOTE;
	var $FBI_SERVICE_QUOTE;
	var $FBI_OTHERS_REMARKS;
	var $FBI_PO_TYPE;
	var $FBI_ORG_ID;
	var $FBI_CUST_LINK_ID;
	var $FBI_PO_ACTIVITY; // added by ayyanar 13-04-2024
	var $FBI_SOURCE;
	var $FBI_IS_CRON;
	var $FBI_ORDER_NUMBER;
	var $FBI_HEADER_ID;
	var $SNOW_SR_NO;


function FUS_CONN_BULK_PO($FCB_BULK_ID = null) { 

        parent::DBObject("FUS_CONN_BULK_PO", array("FCB_BULK_ID"));
        $result = array();
        if (null != $FCB_BULK_ID) {
            $this->FCB_BULK_ID = $FCB_BULK_ID;
            $result = $this->Load($this->FCB_BULK_ID);
        }
        return $result;

    }

function Load($FCB_BULK_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCB_BULK_ID)))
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

        $result = $this->UpdateByPK(array($this->FCB_BULK_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCB_BULK_ID);

        return $result;
    }

function Delete($FCB_BULK_ID = null) {
        if (null != $FCB_BULK_ID) {
            $result = $this->DeleteByPK(array($FCB_BULK_ID), $rowsDeleted);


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
	"FCB_BULK_ID",
	"FCB_CUSTOMER_NAME",
	"FBI_COUNT",
	"FBI_VENDOR",
	"FBI_BANDWIDTH",
	"FBI_DATA_CARDS",
	"FBI_PO_REMARKS",
	"FBI_PO_MODIFIED_BY",
	"FBI_PO_MODIFIED_ON",
	"FBI_PO_CREATED_BY",
	"FBI_PO_CREATED_ON",
	"FBI_BSO_QUOTE",
	"FBI_LINK_REF_ID",
	"FBI_LASTMILE",
	"FBI_TYPE",
	"FBI_FCI_REF_ID",
	"FBI_ACTIVITY",
	"FBI_CHANGED_COUNT",
	"FBI_FLOW_STATUS",
	"FBI_PO_NUMBER",
	"FBI_ACTIVE_STATUS",
	"FBI_DESABLE_STS",
	"FBI_CLM_REF_ID",
	"FBI_PR_CREATED_BY",
	"FBI_PR_CREATED_ON",
	"FBI_PR_REMARKS",
	"FBI_BAND_WIDH_REQ_TYPE",
	"FBI_REGION",
	"FBI_FROM_LOCATION",
	"FBI_FROM_ADDRESS",
	"FBI_TO_LOCATION",
	"FBI_LINK_TYPE",
	"FBI_REQUESTOR",
	"FBI_SUPPLIER_NAME",
	"FBI_CURRENCY",
	"FBI_LOCKING_PERIOD_UOM",
	"FBI_LOCKING_PERIOD",
	"FBI_VENDOR_DISTANCE",
	"FBI_CAPACITY",
	"FBI_SINGLE_CORE_UG_AMOUNT",
	"FBI_BU_NAME",
	"FBI_COST_CENTER",
	"FBI_REMARKS",
	"FBI_PO_SHIP_TO",
	"FBI_PO_BILL_TO",
	"FBI_PO_SUPPLIER_NAME",
	"FBI_PO_SUPPLIER_SITE",
	"FBI_PO_ITEM_TYPE",
	"FBI_PO_USER_ITEM_DESCRIPTION",
	"FBI_PO_UOM",
	"FBI_PO_RATE",
	"FBI_PO_STATUS",
	"FBI_PO_REVISION_NUM",
	"FBI_PO_LINE_NO",
	"FBI_PO_LINE_STATUS",
	"FBI_PO_CAN_REQ_ON",
	"FBI_PO_CAN_REQ_RMK",
	"FBI_PO_CAN_REQ_BY",
	"FBI_TO_ADDRESS",
	"FBI_COLO_ID",
	"FBI_RSDE_LST_TYPE",
	"FBI_SINGLE_CORE_OH_DIST",
	"FBI_SINGLE_CORE_OH_AMOUNT",
	"FBI_SINGLE_CORE_UG_DIST",
	"FBI_DUAL_CORE_OH_DIST",
	"FBI_DUAL_CORE_OH_AMOUNT",
	"FBI_DUAL_CORE_UG_DIST",
	"FBI_DUAL_CORE_UG_AMOUNT",
	"FBI_LEASE_LINE_DIST",
	"FBI_LEASE_LINE_DIST_AMOUNT",
	"FBI_ORA_PO_STATUS",	
	"FBI_AD_PO_REQ_TYPE",
	"FBI_AD_PO_CREATED_BY",
	"FBI_AD_PO_CREATED_ON",
	"FBI_AD_PO_APPROVED_BY",
	"FBI_AD_PO_APPROVED_ON",
	"FBI_AD_PO_APPROVED_STATUS",
	"FBI_AD_PO_REMARK",
	"FBI_AD_VC_PO_NUMBER",
	"FBI_ONETIME_COST",
	"FBI_NNI_NON",
	"ORA_CLM_ID",
	"FBI_ARC_CHARGE",
	"FBI_ONE_TIME_CHARGE",
	"FBI_FINANCE_REMARKS",
	"FBI_REASON_CAPACITY",
	"FBI_REASON_CAPACITY_LINK",
	"FBI_FINANCE_QUOTE",
	"FBI_SERVICE_QUOTE",
	"FBI_OTHERS_REMARKS",
	"FBI_PO_TYPE",
	"FBI_ORG_ID",
	"FBI_CUST_LINK_ID",
	"FBI_PO_ACTIVITY", // added by ayyanar 13-04-2024
	"FBI_SOURCE",
	"FBI_IS_CRON",
	"FBI_ORDER_NUMBER",
	"FBI_HEADER_ID",
	"SNOW_SR_NO"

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