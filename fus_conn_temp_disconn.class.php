 <?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE         : 10-12-2014
# DESCRIPTION  : FUS_CONN_TEMP_DISCONN
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_TEMP_DISCONN extends DBObject {

 	var $FCTD_ID;
	var $FCI_ID;
	var $FCTD_LINK_ID;
    var $FCTD_RA_DISC_REMARKS;
    var $FCTD_RA_DISC_RAISED_BY;
    var $FCTD_RA_DISC_RAISED_ON;
    var $FCTD_RA_RECONN_RAISED_BY;
    var $FCTD_RA_RECONN_RAISED_ON;
	var $FCTD_OPG_REMARKS;
	var $FCTD_OPG_CREATED_BY;
	var $FCTD_OPG_CREATED_ON;
	var $FCTD_OPG_MODIFIED_BY;
	var $FCTD_OPG_MODIFIED_ON;
    var $FCTD_CPE_DISC_REMARKS;
    var $FCTD_CPE_DISCONNECTED_BY;
    var $FCTD_CPE_DISCONNECTED_ON;
    var $FCTD_CPE_RECONNECTED_BY;
    var $FCTD_CPE_RECONNECTED_ON;
    var $FCTD_CPE_RECONN;
    var $FCTD_RA_DISC_FLOW_STATUS;
	var $FCTD_RA_REC_FLOW_STATUS;
    var $FCTD_OPG_FLOW_STATUS;
    var $FCTD_CPE_DISC_FLOW_STATUS;
	var $FCTD_CPE_REC_FLOW_STATUS;
    var $FCTD_ACTIVE_STATUS;
    var $FCTD_FLAG;
	var $FCTD_RA_RECON_REMARKS;
	var $FCTD_CPE_RECON_REMARKS;
	var $FCTD_RA_REMARKS;
	var $FCTD_RA_CREATED_BY;
	var $FCTD_RA_CREATED_ON;
	var $FCTD_RA_MODIFIED_BY;
	var $FCTD_RA_MODIFIED_ON;
	var $FCTD_CPE_REMARKS;
	var $FCTD_CPE_CREATED_BY;
	var $FCTD_CPE_CREATED_ON;
	var $FCTD_CPE_MODIFIED_BY;
	var $FCTD_CPE_MODIFIED_ON;
	var $FCTD_RA_FLOW_STATUS;
	var $FCTD_CPE_FLOW_STATUS;
	var $FCTD_DISC_PE_IP;
	var $FCTD_DISC_PE_INTER;
	var $FCTD_RECON_PE_IP;
	var $FCTD_RECON_PE_INTER;
	var $FCTD_DISC_TYPE;
	var $FCTD_DISC_STATUS;
	var $FCTD_MANL_RECONN;
	var $FCTD_TICKECT_DISCONNECT;
	var $FCTD_TICKECT_RECONNECT;
	var $FCTD_SR_CREA_DTE;
	var $FCTD_SR_STATUS;
	var $FCTD_SR_STS_UPD_DATE;
        var $FCTD_DISC_SR_CRE_ON;
        var $FCTD_DISC_SR_UPD_ON;
        var $FCTD_REC_SR_CRE_ON;
        var $FCTD_REC_SR_UPD_ON;



function FUS_CONN_TEMP_DISCONN($FCTD_ID = null) { 

        parent::DBObject("FUS_CONN_TEMP_DISCONN", array("FCTD_ID"));

        if (null != $FCTD_ID) {
            $this->FCTD_ID = $FCTD_ID;
            $result = $this->Load($this->FCTD_ID);
        }
        return $result;

    }

function Load($FCTD_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCTD_ID)))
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

        $result = $this->UpdateByPK(array($this->FCTD_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCTD_ID);

        return $result;
    }

function Delete($FCTD_ID = null) {
        if (null != $FCTD_ID) {
            $result = $this->DeleteByPK(array($FCTD_ID), $rowsDeleted);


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
			"FCTD_ID",
			"FCI_ID",
			"FCTD_LINK_ID",
			"FCTD_RA_DISC_REMARKS",
			"FCTD_RA_DISC_RAISED_BY",
			"FCTD_RA_DISC_RAISED_ON",
			"FCTD_RA_RECONN_RAISED_BY",
			"FCTD_RA_RECONN_RAISED_ON",
			"FCTD_OPG_REMARKS",
			"FCTD_OPG_CREATED_BY",
			"FCTD_OPG_CREATED_ON",
			"FCTD_OPG_MODIFIED_BY",
			"FCTD_OPG_MODIFIED_ON",
			"FCTD_CPE_DISC_REMARKS",
			"FCTD_CPE_DISCONNECTED_BY",
			"FCTD_CPE_DISCONNECTED_ON",
			"FCTD_CPE_RECONNECTED_BY",
			"FCTD_CPE_RECONNECTED_ON",
			"FCTD_CPE_RECONN",
			"FCTD_RA_DISC_FLOW_STATUS",
			"FCTD_RA_REC_FLOW_STATUS",
			"FCTD_OPG_FLOW_STATUS",
			"FCTD_CPE_DISC_FLOW_STATUS",
			"FCTD_CPE_REC_FLOW_STATUS",
			"FCTD_ACTIVE_STATUS",
			"FCTD_FLAG",
			"FCTD_RA_RECON_REMARKS",
			"FCTD_CPE_RECON_REMARKS",
			"FCTD_RA_REMARKS",
			"FCTD_RA_CREATED_BY",
			"FCTD_RA_CREATED_ON",
			"FCTD_RA_MODIFIED_BY",
			"FCTD_RA_MODIFIED_ON",
			"FCTD_CPE_REMARKS",
			"FCTD_CPE_CREATED_BY",
			"FCTD_CPE_CREATED_ON",
			"FCTD_CPE_MODIFIED_BY",
			"FCTD_CPE_MODIFIED_ON",
			"FCTD_RA_FLOW_STATUS",
			"FCTD_CPE_FLOW_STATUS",
			"FCTD_DISC_PE_IP",
			"FCTD_DISC_PE_INTER",
			"FCTD_RECON_PE_IP",
			"FCTD_RECON_PE_INTER",
			"FCTD_DISC_TYPE",
			"FCTD_DISC_STATUS",
			"FCTD_MANL_RECONN",
			"FCTD_TICKECT_DISCONNECT",
			"FCTD_TICKECT_RECONNECT",
			"FCTD_STATUS",
			"FCTD_SR_CREA_DTE",
			"FCTD_SR_STATUS",
			"FCTD_SR_STS_UPD_DATE",
                        "FCTD_DISC_SR_CRE_ON",
                        "FCTD_DISC_SR_UPD_ON",
                        "FCTD_REC_SR_CRE_ON",
                        "FCTD_REC_SR_UPD_ON"
		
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