 <?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : MURALI B R
# DATE         : 28-04-2016
# DESCRIPTION  : FIELD CALL REPORT UPLOAD
############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class SIFY_DOP_FCR_UPLOAD extends DBObject {

 	var $SDFU_ID;
	var $SDFU_SITE_CODE;
	var $SDFU_UAT_FILE;
	var $SDFU_CREATED_BY;
	var $SDFU_CREATED_ON;
	var $SDFU_UPDATED_BY;
	var $SDFU_UPDATED_ON;
	var $SDFU_ACTIVE_STATUS;
	var $SDFU_REMARKS;

function SIFY_DOP_FCR_UPLOAD($SDFU_ID = null) { 

        parent::DBObject("DOP.SIFY_DOP_FCR_UPLOAD", array("SDFU_ID"));

        if (null != $SDFU_ID) {
            $this->SDFU_ID = $SDFU_ID;
            $result = $this->Load($this->SDFU_ID);
        }
        return $result;

    }

function Load($SDFU_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($SDFU_ID)))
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

        $result = $this->UpdateByPK(array($this->SDFU_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->SDFU_ID);

        return $result;
    }

function Delete($SDFU_ID = null) {
        if (null != $SDFU_ID) {
            $result = $this->DeleteByPK(array($SDFU_ID), $rowsDeleted);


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
					"SDFU_ID",
					"SDFU_SITE_CODE",
					"SDFU_UAT_FILE",
					"SDFU_CREATED_BY",
					"SDFU_CREATED_ON",
					"SDFU_UPDATED_BY",
					"SDFU_UPDATED_ON",
					"SDFU_ACTIVE_STATUS",
					"SDFU_REMARKS"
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