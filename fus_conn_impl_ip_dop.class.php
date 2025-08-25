<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : AROCKIA JOHNSON
# DATE         : 20-02-2015
# DESCRIPTION  : FUS_CONN_IMPL_IP_DOP
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class FUS_CONN_IMPL_IP_DOP extends DBObject {

    var $FCIID_ID;
    var $FCIID_SITECODE;
    var $FCIID_ROUTER_HOST_NAME;
    var $FCIID_SWITCH_HOST_NAME;
    var $FCIID_LAN_IP_V4;
    var $FCIID_LAN_IP_V6;
    var $FCIID_NSP1_WAN_IP_V4;
    var $FCIID_NSP1_WAN_IP_V6;
    var $FCIID_NSP2_WAN_IP_V4;
    var $FCIID_NSP2_WAN_IP_V6;
    var $FCIID_CRYPTO_LB_IP_V4;
    var $FCIID_CRYPTO_LB_IP_V6;
    var $FCIID_ROUTER_MGMT_IP_V4;
    var $FCIID_ROUTER_MGMT_IP_V6;
    var $FCIID_SWITCH_MGMT_IP_V4;
    var $FCIID_SWITCH_MGMT_IP_V6;
    var $FCIID_NAT_POOL;
    var $FCIID_ATM_IP_V4;
    var $FCIID_ATM_IP_V6;
    var $FCIID_WCTC_LAN_IP_V4;
    var $FCIID_WCTC_LAN_IP_V6;
    var $FCIID_CREATED_BY;
    var $FCIID_CREATED_ON;
    var $FCIID_MODIFIED_BY;
    var $FCIID_MODIFIED_ON;
    var $FCIID_ACTIVE_STATUS;

    function FUS_CONN_IMPL_IP_DOP($FCIID_ID = null) {

        parent::DBObject("FUS_CONN_IMPL_IP_DOP", array("FCIID_ID"));

        if (null != $FCIID_ID) {
            $this->FCIID_ID = $FCIID_ID;
            $result = $this->Load($this->FCIID_ID);
        }
        return $result;
    }

    function Load($FCIID_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCIID_ID))) {
            $this->SetValuesToMembers($loadedcbcusers[0]);
            return true;
        } else {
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
        if (null == $valuesArray) {
            $tmpArray = $this->GetValuesFromFields();
            foreach ($tmpArray as $key => $val) {
                if (!empty($val))
                    $valuesArray[$key] = $val;
            }
        }

        $result = $this->UpdateByPK(array($this->FCIID_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCIID_ID);

        return $result;
    }

    function Delete($FCIID_ID = null) {
        if (null != $FCIID_ID) {
            $result = $this->DeleteByPK(array($FCIID_ID), $rowsDeleted);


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
                "FCIID_ID",
                "FCIID_SITECODE",
                "FCIID_ROUTER_HOST_NAME",
                "FCIID_SWITCH_HOST_NAME",
                "FCIID_LAN_IP_V4",
                "FCIID_LAN_IP_V6",
                "FCIID_NSP1_WAN_IP_V4",
                "FCIID_NSP1_WAN_IP_V6",
                "FCIID_NSP2_WAN_IP_V4",
                "FCIID_NSP2_WAN_IP_V6",
                "FCIID_CRYPTO_LB_IP_V4",
                "FCIID_CRYPTO_LB_IP_V6",
                "FCIID_ROUTER_MGMT_IP_V4",
                "FCIID_ROUTER_MGMT_IP_V6",
                "FCIID_SWITCH_MGMT_IP_V4",
                "FCIID_SWITCH_MGMT_IP_V6",
                "FCIID_NAT_POOL",
                "FCIID_ATM_IP_V4",
                "FCIID_ATM_IP_V6",
                "FCIID_WCTC_LAN_IP_V4",
                "FCIID_WCTC_LAN_IP_V6",
                "FCIID_CREATED_BY",
                "FCIID_CREATED_ON",
                "FCIID_MODIFIED_BY",
                "FCIID_MODIFIED_ON",
                "FCIID_ACTIVE_STATUS",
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

    function labels() {
        return array(
            'FCIID_SITECODE' => 'Site Code',
            'FCIID_ROUTER_HOST_NAME' => 'Router Host Name',
            'FCIID_SWITCH_HOST_NAME' => 'Switch Host Name',
            'FCIID_LAN_IP_V4' => 'IPV4',
            'FCIID_LAN_IP_V6' => 'IPV6',
            'FCIID_NSP1_WAN_IP_V4' => 'NSP1 WAN IPV4',
            'FCIID_NSP1_WAN_IP_V6' => 'NSP1 WAN IPV6',
            'FCIID_NSP2_WAN_IP_V4' => 'NSP2  WAN IPV4',
            'FCIID_NSP2_WAN_IP_V6' => 'NSP2 WAN IPV6',
            'FCIID_CRYPTO_LB_IP_V4' => 'Crypto LB IPV4',
            'FCIID_CRYPTO_LB_IP_V6' => 'Crypto LB IPV6',
            'FCIID_ROUTER_MGMT_IP_V4' => 'Router IPV4',
            'FCIID_ROUTER_MGMT_IP_V6' => 'Router IPV6',
            'FCIID_SWITCH_MGMT_IP_V4' => 'Switch IPV4',
            'FCIID_SWITCH_MGMT_IP_V6' => 'Switch IPV6',
            'FCIID_NAT_POOL' => 'Nat Pool',);
    }

    function validate() {
        $rules = array(
            'FCIID_SITECODE' => 'Require',
            'FCIID_ROUTER_HOST_NAME' => 'Require',
            'FCIID_SWITCH_HOST_NAME' => 'Require',
            'FCIID_LAN_IP_V4' => 'Require',
            'FCIID_LAN_IP_V6' => 'Require',
            'FCIID_NSP1_WAN_IP_V4' => 'Require',
            'FCIID_NSP1_WAN_IP_V6' => 'Require',
            'FCIID_NSP2_WAN_IP_V4' => 'Require',
            'FCIID_NSP2_WAN_IP_V6' => 'Require',
            'FCIID_CRYPTO_LB_IP_V4' => 'Require',
            'FCIID_CRYPTO_LB_IP_V6' => 'Require',
            'FCIID_ROUTER_MGMT_IP_V4' => 'Require',
            'FCIID_ROUTER_MGMT_IP_V6' => 'Require',
            'FCIID_SWITCH_MGMT_IP_V4' => 'Require',
            'FCIID_SWITCH_MGMT_IP_V6' => 'Require',
            'FCIID_NAT_POOL' => 'Require',);
        $message = array(
            'FCIID_SITECODE' => 'Site Code is required',
            'FCIID_ROUTER_HOST_NAME' => 'Router Host Name is required',
            'FCIID_SWITCH_HOST_NAME' => 'Switch Host Name is required',
            'FCIID_LAN_IP_V4' => 'IPV4 is required',
            'FCIID_LAN_IP_V6' => 'IPV6 is required',
            'FCIID_NSP1_WAN_IP_V4' => 'NSP1 WAN IPV4 is required',
            'FCIID_NSP1_WAN_IP_V6' => 'NSP1 WAN IPV6 is required',
            'FCIID_NSP2_WAN_IP_V4' => 'NSP2  WAN IPV4 is required',
            'FCIID_NSP2_WAN_IP_V6' => 'NSP2 WAN IPV6 is required',
            'FCIID_CRYPTO_LB_IP_V4' => 'Crypto LB IPV4 is required',
            'FCIID_CRYPTO_LB_IP_V6' => 'Crypto LB IPV6 is required',
            'FCIID_ROUTER_MGMT_IP_V4' => 'Router IPV4 is required',
            'FCIID_ROUTER_MGMT_IP_V6' => 'Router IPV6 is required',
            'FCIID_SWITCH_MGMT_IP_V4' => 'Switch IPV4 is required',
            'FCIID_SWITCH_MGMT_IP_V6' => 'Switch IPV6 is required',
            'FCIID_NAT_POOL' => 'Nat Pool is required',);
        $objValidator = new Validator($rules, $message);
        if (!$objValidator->isValid($this)) {
            $errors = $objValidator->ErrorFields();
            $js_err = '';
            $err_msg = "You have total " . $objValidator->CountError() . " errors.";
            $err_msg .= "<br/><hr/>";
            foreach ($errors as $key => $var) {
                // $err_msg .= "For the field <b>$var</b> errors are: ";
                $value = $objValidator->getErrors($var);
                if (is_array($value))
                    $err_msg .= implode(" * ", $value);
                else
                    $err_msg .= $value;
                //$js_err = 'jQuery(\'#' . $var. '\').attr(\'style\',\'border-color:red;\');';
                $err_msg .= "<br/>";
            }
            $err_msg .= "<hr/>";
            $err_msg .= '<script type=\'text/javascript\'>jQuery(document).ready(function(){' . $js_err . '});</script>';
            return $err_msg;
        } else {
            return true;
        }
    }

}
