<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 24-09-2021
# DESCRIPTION  : FUS_AIR_BACK_HAUL

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_AIR_BACK_HAUL extends DBObject {
	VAR $FABH_ID;                
	VAR $FABH_REF_ID;           
	VAR $FABH_FROM_LOCATION;      
	VAR $FABH_TO_LOCATION;       
	VAR $FABH_TO_LATITUDE;        
	VAR $FABH_FROM_LATITUDE;     
	VAR $FABH_ACTIVITY_TYPE;     
	VAR $FABH_EXISTING;        
	VAR $FABH_REQUEST_TYP;        
	VAR $FABH_REQ_DATE;     
	VAR $FABH_REQ_BY;            
	VAR $FABH_REGION;            
	VAR $FABH_BU_NAME;           
	VAR $FABH_LINK_TYPE;          
	VAR $FABH_CAPACITY;          
	VAR $FABH_CAPACITY_UMO;       
	VAR $FABH_SUPPLIER_NAME;      
	VAR $FABH_STATUS;             
	VAR $FABH_FROM_ADDRESS;       
	VAR $FABH_TO_ADDRESS;         
	VAR $FABH_NP_APPROVAL;        
	VAR $FABH_SETUP;             
	VAR $FABH_BW_APPROVED;        
	VAR $FABH_AP_IP;              
	VAR $FABH_AP_RADIO;          
	VAR $FABH_ABH_SU_IP;          
	VAR $FABH_DESIRED_RSSI;       
	VAR $FABH_AP_ANTENNA;         
	VAR $FABH_SU_RADIO;           
	VAR $FABH_NP_APPR_BY;         
	VAR $FABH_NP_APPR_ON;   
	VAR $FABH_RSDM_APPROVE;       
	VAR $FABH_RSDM_BY;            
	VAR $FABH_RSDM_ON;      
	VAR $FABH_INF_IP;             
	VAR $FABH_INF_RDO_MDL;        
	VAR $FABH_INF_ANTE_TYPE;      
	VAR $FABH_INF_ANT_BM_WDT;     
	VAR $FABH_INF_ANTE_HGHT;      
	VAR $FABH_INF_CONN_SW_IP;     
	VAR $FABH_INF_SW_INTR;        
	VAR $FABH_INF_ACHI;           
	VAR $FABH_INF_SU_IP;          
	VAR $FABH_INF_SU_RDO_MDL;     
	VAR $FABH_INF_SU_ANT_TYP;     
	VAR $FABH_INF_SU_ANT_BEWITH;  
	VAR $FABH_INF_SU_ANT_HGHT;    
	VAR $FABH_INF_SU_CONN_INTF;   
	VAR $FABH_INF_SU_TROPUT;      
	VAR $FABH_INF_SU_CONN_SW_IP;  
	VAR $FABH_INF_APPR_BY;       
	VAR $FABH_INF_APPR_ON;  
	VAR $FABH_ACTIVE_STATUS;     
	VAR $FABH_CLUST_REMARK;       
	VAR $FABH_NPT_REMARK;         
	VAR $FABH_RSDM_REMARK;        
	VAR $FABH_INF_REMARK;         
	VAR $FABH_BND_REQ_REG;        
	VAR $FABH_RESN_FOR_SURDER;    
	VAR $FABH_LMS_ID;             
	VAR $FABH_DE_COMM_DATE;       
	VAR $FABH_FROM_LONGITUDE;     
	VAR $FABH_TO_LONGITUDE;       
	VAR $FABH_COMPANY;            
	VAR $FABH_TO_FACILITY_ID;     
	VAR $FABH_NOC_NAME;           
	VAR $FABH_LINK_ACTIVE_TYPE;   
	VAR $FABH_INRA_MOD_DATE;
	VAR $FABH_INRA_MOD_BY;        
	VAR $FABH_NPAT_MOD_DATE;
	VAR $FABH_NPAT_MOD_BY;        
	VAR $FABH_RSDM_MOD_DATE;
	VAR $FABH_RSDM_MOD_BY;        
	VAR $FABH_NPAT_REJECT_STATUS; 
	VAR $FABH_RSDM_REJECT_STATUS; 
	VAR $FABH_FROM_FACILITY_ID;   
	VAR $FABH_FULL_APPR;          
	VAR $FABH_FULL_APPR_BY;       
	VAR $FABH_FULL_APPR_ON; 
	VAR $FABH_FULL_REMARK;        
	VAR $FABH_INF_DE_COMM_DATE;   
	VAR $FABH_CIRCLE;             
	VAR $FABH_INTERFACE;          
	VAR $FABH_SU_ANTENNA;         
	VAR $FABH_INF_AP_RADIO_MAKE;  
	VAR $FABH_INF_SU_RADIO_MAKE; 
	VAR $FABH_INF_DECO_URL;       
	VAR $FABH_ACTIVITY_PRI;       
	VAR $FABH_NPT_AP_RADIO_MAKE;  
	VAR $FABH_NPT_SU_RADIO_MAKE;
	var $FABH_AP_AZIMUTH;
	var $FABH_SU_AZIMUTH;
	var $FABH_SETUP_SU_BW;
	var $FABH_SETUP_AP_BW;

function FUS_AIR_BACK_HAUL($FABH_ID = null) { 

        parent::DBObject("FUS_AIR_BACK_HAUL", array("FABH_ID"));
        $result = array();
        if (null != $FABH_ID) {
            $this->FABH_ID = $FABH_ID;
            $result = $this->Load($this->FABH_ID);
        }
        return $result;

    }

function Load($FABH_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FABH_ID)))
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

        $result = $this->UpdateByPK(array($this->FABH_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FABH_ID);

        return $result;
    }

function Delete($FABH_ID = null) {
        if (null != $FABH_ID) {
            $result = $this->DeleteByPK(array($FABH_ID), $rowsDeleted);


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
				"FABH_ID",               
				"FABH_REF_ID",          
				"FABH_FROM_LOCATION",     
				"FABH_TO_LOCATION",      
				"FABH_TO_LATITUDE",       
				"FABH_FROM_LATITUDE",    
				"FABH_ACTIVITY_TYPE",    
				"FABH_EXISTING",       
				"FABH_REQUEST_TYP",       
				"FABH_REQ_DATE",    
				"FABH_REQ_BY",           
				"FABH_REGION",           
				"FABH_BU_NAME",          
				"FABH_LINK_TYPE",         
				"FABH_CAPACITY",         
				"FABH_CAPACITY_UMO",      
				"FABH_SUPPLIER_NAME",     
				"FABH_STATUS",            
				"FABH_FROM_ADDRESS",      
				"FABH_TO_ADDRESS",        
				"FABH_NP_APPROVAL",       
				"FABH_SETUP",            
				"FABH_BW_APPROVED",       
				"FABH_AP_IP",             
				"FABH_AP_RADIO",         
				"FABH_ABH_SU_IP",         
				"FABH_DESIRED_RSSI",      
				"FABH_AP_ANTENNA",        
				"FABH_SU_RADIO",          
				"FABH_NP_APPR_BY",        
				"FABH_NP_APPR_ON",  
				"FABH_RSDM_APPROVE",      
				"FABH_RSDM_BY",           
				"FABH_RSDM_ON",     
				"FABH_INF_IP",            
				"FABH_INF_RDO_MDL",       
				"FABH_INF_ANTE_TYPE",     
				"FABH_INF_ANT_BM_WDT",    
				"FABH_INF_ANTE_HGHT",     
				"FABH_INF_CONN_SW_IP",    
				"FABH_INF_SW_INTR",       
				"FABH_INF_ACHI",          
				"FABH_INF_SU_IP",         
				"FABH_INF_SU_RDO_MDL",    
				"FABH_INF_SU_ANT_TYP",    
				"FABH_INF_SU_ANT_BEWITH", 
				"FABH_INF_SU_ANT_HGHT",   
				"FABH_INF_SU_CONN_INTF",  
				"FABH_INF_SU_TROPUT",     
				"FABH_INF_SU_CONN_SW_IP", 
				"FABH_INF_APPR_BY",      
				"FABH_INF_APPR_ON", 
				"FABH_ACTIVE_STATUS",    
				"FABH_CLUST_REMARK",      
				"FABH_NPT_REMARK",        
				"FABH_RSDM_REMARK",       
				"FABH_INF_REMARK",        
				"FABH_BND_REQ_REG",       
				"FABH_RESN_FOR_SURDER",   
				"FABH_LMS_ID",            
				"FABH_DE_COMM_DATE",      
				"FABH_FROM_LONGITUDE",    
				"FABH_TO_LONGITUDE",      
				"FABH_COMPANY",           
				"FABH_TO_FACILITY_ID",    
				"FABH_NOC_NAME",          
				"FABH_LINK_ACTIVE_TYPE",  
				"FABH_INRA_MOD_DATE",
				"FABH_INRA_MOD_BY",       
				"FABH_NPAT_MOD_DATE",
				"FABH_NPAT_MOD_BY",       
				"FABH_RSDM_MOD_DATE",
				"FABH_RSDM_MOD_BY",       
				"FABH_NPAT_REJECT_STATUS",
				"FABH_RSDM_REJECT_STATUS",
				"FABH_FROM_FACILITY_ID",  
				"FABH_FULL_APPR",         
				"FABH_FULL_APPR_BY",      
				"FABH_FULL_APPR_ON",
				"FABH_FULL_REMARK",       
				"FABH_INF_DE_COMM_DATE",  
				"FABH_CIRCLE",            
				"FABH_INTERFACE",         
				"FABH_SU_ANTENNA",        
				"FABH_INF_AP_RADIO_MAKE", 
				"FABH_INF_SU_RADIO_MAKE",
				"FABH_INF_DECO_URL",      
				"FABH_ACTIVITY_PRI",      
				"FABH_NPT_AP_RADIO_MAKE", 
				"FABH_NPT_SU_RADIO_MAKE",
				"FABH_AP_AZIMUTH",
				"FABH_SU_AZIMUTH",
				"FABH_SETUP_SU_BW",
				"FABH_SETUP_AP_BW"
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