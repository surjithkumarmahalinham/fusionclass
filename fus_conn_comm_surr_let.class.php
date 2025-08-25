<?php

########################################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 30 - JUNE - 2015
# UPDATED DATE :
# DESCRIPTION  : COMMERCIAL PERMANENT DISCONNECTION
# MODULE NAME  : FUS_CONN_COMM_SURR_LET
########################################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
require 'class.validator.inc';

class FUS_CONN_COMM_SURR_LET extends DBObject {

    var $FCCSL_ID;
    var $FCCSL_DATE;
    var $FCCSL_VENDOR_NAME;
    var $FCCSL_VENDOR_ADD;
    var $FCCSL_SUB;
    var $FCCSL_REF;
    var $FCCSL_AEND;
    var $FCCSL_BEND;
    var $FCCSL_CAPACITY;
    var $FCCSL_CIRCUIT_ID;
    var $FCCSL_LINK_ID;
    var $FCCSL_LMS_ID;
    var $FCCSL_FCCP_ID;
    var $FCCSL_ACTIVE_STATUS;
    var $FCCSL_CREATED_ON;
    var $FCCSL_CREATED_BY;
    var $FCCSL_UPDATED_ON;
    var $FCCSL_UPDATED_BY;
    var $FCCSL_INS_ID;
    var $FCCSL_SUR_REMARKS;
    var $FCCSL_CLOSED_DATE;
    var $FCCSL_EMAIL_ADD;
    var $FCCSL_COMM_UPLOAD;
    var $FCCSL_COMM_UPLOAD_REM;
    var $FCCSL_COMM_UPLOADED_BY;
    var $FCCSL_COMM_UPLOADED_ON;
    var $FCCSL_EMAIL_CC;
	var $FCCSL_TYPE;
	var $FCCSL_PO_NO;

    function FUS_CONN_COMM_SURR_LET($FCCSL_ID = null) {

        parent::DBObject("FUS_CONN_COMM_SURR_LET", array("FCCSL_ID"));

        if (null != $FCCSL_ID) {
            $this->FCCSL_ID = $FCCSL_ID;
            $result = $this->Load($this->FCCSL_ID);
        }
        return $result;
    }

    function Load($FCCSL_ID) {
        if ($loadedcbcusers = $this->LoadByPK(array($FCCSL_ID))) {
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

        $result = $this->UpdateByPK(array($this->FCCSL_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCCSL_ID);

        return $result;
    }

    function Delete($FCCSL_ID = null) {
        if (null != $FCCSL_ID) {
            $result = $this->DeleteByPK(array($FCCSL_ID), $rowsDeleted);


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
                "FCCSL_ID",
                "FCCSL_DATE",
                "FCCSL_VENDOR_NAME",
                "FCCSL_VENDOR_ADD",
                "FCCSL_SUB",
                "FCCSL_REF",
                "FCCSL_AEND",
                "FCCSL_BEND",
                "FCCSL_CAPACITY",
                "FCCSL_CIRCUIT_ID",
                "FCCSL_LINK_ID",
                "FCCSL_LMS_ID",
                "FCCSL_FCCP_ID",
                "FCCSL_ACTIVE_STATUS",
                "FCCSL_CREATED_ON",
                "FCCSL_CREATED_BY",
                "FCCSL_UPDATED_ON",
                "FCCSL_UPDATED_BY",
                "FCCSL_INS_ID",
                "FCCSL_SUR_REMARKS",
                "FCCSL_CLOSED_DATE",
                "FCCSL_EMAIL_ADD",
                "FCCSL_COMM_UPLOAD",
                "FCCSL_COMM_UPLOAD_REM",
                "FCCSL_COMM_UPLOADED_BY",
                "FCCSL_COMM_UPLOADED_ON",
                "FCCSL_EMAIL_CC",
				"FCCSL_TYPE",
				"FCCSL_PO_NO"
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
            'FCCSL_DATE' => 'Date',
            'FCCSL_VENDOR_NAME' => 'Vendor Name',
            'FCCSL_VENDOR_ADD' => 'Vendor Address',
            'FCCSL_SUB' => 'Sub',
            'FCCSL_REF' => 'Ref',
            'FCCSL_AEND' => 'A End',
            'FCCSL_BEND' => 'B End',
			'FCCSL_PO_NO' => 'PO Number',
            'FCCSL_CAPACITY' => 'Capacity',
            'FCCSL_CIRCUIT_ID' => 'Circuit ID',
            'FCCSL_LINK_ID' => 'Sify Link ID',
            'FCCSL_LMS_ID' => 'Sify LMS ID',
            'FCCSL_SUR_REMARKS' => 'Reason',
            'FCCSL_CLOSED_DATE' => 'Surrender Closing Date',
            'FCCSL_EMAIL_ADD' => 'Email ID TO',
            'FCCSL_EMAIL_CC' => 'Email ID CC',
			);
    }

    function validate() {

        $rules = array(
            'FCCSL_DATE' => 'Require',
            'FCCSL_VENDOR_NAME' => 'Require',
            'FCCSL_VENDOR_ADD' => 'Require',
            'FCCSL_SUB' => 'Require',
            'FCCSL_REF' => 'Require',
            'FCCSL_AEND' => 'Require',
            'FCCSL_BEND' => 'Require',
			'FCCSL_PO_NO' => 'Require',
            'FCCSL_CAPACITY' => 'Require',
            'FCCSL_CIRCUIT_ID' => 'Require',
            'FCCSL_LINK_ID' => 'Require',
            'FCCSL_LMS_ID' => 'Require',
            'FCCSL_SUR_REMARKS' => 'Require',
            'FCCSL_CLOSED_DATE' => 'Require',
            'FCCSL_EMAIL_ADD' => 'Require',
            'FCCSL_EMAIL_CC' => 'Require',);

        $message = array(
            'FCCSL_DATE' => 'Date is required',
            'FCCSL_VENDOR_NAME' => 'Vendor Name is required',
            'FCCSL_VENDOR_ADD' => 'Vendor Address is required',
            'FCCSL_SUB' => 'Sub is required',
            'FCCSL_REF' => 'Ref is required',
            'FCCSL_AEND' => 'A End is required',
            'FCCSL_BEND' => 'B End is required',
			'FCCSL_PO_NO' => 'PO Number is required',
            'FCCSL_CAPACITY' => 'Capacity is required',
            'FCCSL_CIRCUIT_ID' => 'Circuit ID is required',
            'FCCSL_LINK_ID' => 'Sify Link ID is required',
            'FCCSL_LMS_ID' => 'Sify LMS ID is required',
            'FCCSL_SUR_REMARKS' => 'Reason is required',
            'FCCSL_CLOSED_DATE' => 'Surrender Closing Date is required',
            'FCCSL_EMAIL_ADD' => 'Email ID TO is required',
            'FCCSL_EMAIL_CC' => 'Email ID CC is required',);

        $objValidator = new Validator($rules, $message);

        if (!$objValidator->isValid($this)) {
            $errors = $objValidator->ErrorFields();
            $err_msg = "You have total " . $objValidator->CountError() . " errors.";
            $err_msg .= "<br/><hr/>";
            foreach ($errors as $key => $var) {
                // $err_msg .= "For the field <b>$var</b> errors are: ";
                $value = $objValidator->getErrors($var);
                if (is_array($value))
                    $err_msg .= implode(" * ", $value);
                else
                    $err_msg .= $value;
                $err_msg .= "<br/>";
            }
            $err_msg .= "<hr/>";
            return $err_msg;
        } else {
            return true;
        }
    }

}
