<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan Ramar
# DATE         : 09-10-2018
# DESCRIPTION  : FUS_CONN_SDWAN_IMPL

############################################################################
include_once(ROOTPATH . 'db/oracledbobject.class.php');
class FUS_CONN_SDWAN_IMPL extends DBObject {

	var $FCSI_ID;
	var $FCSI_LINK_ID;
	var $FCSI_AMC_ESC_MOB1;
	var $FCSI_AMC_ESC_MOB2;
	var $FCSI_AMC_ESC_EMAIL1;
	var $FCSI_AMC_ESC_EMAIL2;
	var $FCSI_REMARKS;
	var $FCSI_AMC_VEND_NAME;
	var $FCSI_BU;
	var $FCSI_HUB1;
	var $FCSI_MNGMT_LINK_INTR_NAME;
	var $FCSI_RSDE_NAME;
	var $FCSI_RSDM_REMARKS;
	var $FCSI_RSDM_CREATED_BY;
	var $FCSI_RSDM_CREATED_ON;
	var $FCSI_RSDM_MODIFIED_BY;
	var $FCSI_RSDM_MODIFIED_ON;
	var $FCSI_RSDM_NAME;
	var $FCSI_LICENSING_DETAIL_FEATURE;
	var $FCSI_PRODUCT_TYPE;
	var $FCSI_ZTP_SERVER_PRIMARY;
	var $FCSI_ZTP_SERVER_SECONDARY;
	var $FCSI_CONTROL_PRIMARY;
	var $FCSI_CONTROL_SECONDARY;
	var $FCSI_MANAGER_PRIMARY;
	var $FCSI_MANAGER_SECONDARY;
	var $FCSI_MANAGER_TERITARY;
	var $FCSI_ANALYTICS_PRIMARY;
	var $FCSI_ANALYTICS_SECONDARY;
	var $FCSI_LICENSING_THROUGHPUT;
	var $MPLS_LINKID;
	var $FCSI_BILLING_DATE;
	var $FCSI_HUB2;
	var $FCSI_HUB3;
	var $FCSI_LOAD_BALANCING;
	var $FCSI_QOS;
	var $FCSI_MANAGED_SERVICE;
	var $FCSI_ROUTER_MAKE2;
	var $FCSI_ROUTER_MODEL2;
	var $FCSI_ROUTER_SERIAL_NO2;
	var $FCSI_WORKFLOW_TEMPLATE;
	var $FCSI_DEVICE_STATUS;
	var $FCSI_PRIMARY_DEVICE;
	var $FCSI_SECONDARY_DEVICE;
	var $FCSI_LINK_TYPE;
	var $FCSI_SERVICE_TYPE;
	var $FCSI_LOCATION;
	var $FCSI_MONITOR_TIME_FROM; 
	var $FCSI_MONITOR_TIME_TO; 	
	var $FCSI_IMPL_ADDR;
	var $FCSI_STATE;
	var $FCSI_REGION;
	var $FCSI_HUB_SPOKE;
	var $FCSI_ROUTER_WAN_INTERFACE;
	var $FCSI_WAN_IP;
	var $FCSI_LAN_IP;
	var $FCSI_ROUTER_MAKE1;
	var $FCSI_ROUTER_MODEL1;
	var $FCSI_ROUTER_SERIAL_NO1;
	var $FCSI_ROUTER_AMC_STATUS;
	var $FCSI_LASTMILE;
	var $FCSI_SIFY_SIDE_INTERFACE_IP;
	var $FCSI_SU_IP;
	var $FCSI_SIFY_SIDE_PE_INTERFACE;
	var $FCSI_ROUTER_INSTALL_DATE;
	var $FCSI_TURN_UP_DATE;
	var $FCSI_BANDWIDTH;
	var $FCSI_BANDWIDTH_TYPE;
	var $FCSI_USERNAME;
	var $FCSI_PASSWORD;
	var $FCSI_PO_DATE;
	var $FCSI_ACCOUNT_MANAGER;
	var $FCSI_ACCOUNT_MGR_CONTACT;
	var $FCSI_BRANCH_CONTACT_NO;
	var $FCSI_FIRST_LEVEL_ESC;
	var $FCSI_SECOND_LEVEL_ESC;
	var $FCSI_THIRD_LEVEL_ESC;
	var $FCSI_ENG_CREATED_BY;
	var $FCSI_ENG_CREATED_ON;
	var $FCSI_ENG_UPDATED_BY;
	var $FCSI_ENG_UPDATED_ON;
	var $FCSI_STATUS;
	var $FCSI_FLOW_STATUS;
	var $FCSI_OPG_UPDATED_BY;
	var $FCSI_OPG_UPDATED_ON;
	var $FCSI_OPG_REMARKS;
	var $FCSI_OPG_PORT_IR_DATE;
	var $FCSI_FIRST_LEVEL_ESC_EMAIL;
	var $FCSI_FIRST_LEVEL_ESC_PHONE;
	var $FCSI_SECOND_LEVEL_ESC_EMAIL;
	var $FCSI_SECOND_LEVEL_ESC_PHONE;
	var $FCSI_THIRD_LEVEL_ESC_EMAIL;
	var $FCSI_THIRD_LEVEL_ESC_PHONE;
	var $FCSI_PURCHASE_ORDER_FNAME;
	var $FCSI_SOLUTION_DOC_FNAME;
	var $FCSI_NETWORK_DIAGRAM_FNAME;
	var $FCSI_ENABLE_PASSWORD;
	var $FCSI_CUSTOMER_MAILNAME;
	var $FCSI_BRANCH_NAME;
	var $FCSI_BRANCH_EMAIL;
	var $FCSI_ACCOUNT_MGR_EMAIL;
	var $FCSI_OSP_NAME;
	var $FCSI_OSP_CIR_ID;
	var $FCSI_SIFY_MGMT_IP;
	var $FCSI_AMC_DATE;
	var $FCSI_AMC_END_DATE;	 
	var $FCSI_CPE_ENG_NAME;
	var $FCSI_CPE_ASSIGNEDBY;
	var $FCSI_CPE_ASSIGNEDON;
	var $FCSI_IR_UPLOAD_FNAME;
	var $FCSI_MISC1_FNAME; 
	var $FCSI_MISC2_FNAME; 
	var $FCSI_MISC3_FNAME; 
	var $FCSI_CPE_USER_NAME; 
	var $FCSI_CPE_PASSWORD;   
	var $FCSI_CPE_VALID_STATUS;
        var $FCSI_CPE_CLEARED_ON;
	var $FCSI_CPE_REJECTED_ON;
        var $FCSI_ORDER_NO;
        var $FCSI_HEADER_ID;
        var $FCSI_OVERALL_MOD; 
        var $FCSI_OVERALL_MOD_BY;
        var $FCSI_OVERALL_MOD_DATE; 		      
		
function FUS_CONN_SDWAN_IMPL($FCSI_ID = null) { 

        parent::DBObject("FUS_CONN_SDWAN_IMPL", array("FCSI_ID"));
        $result = array();
        if (null != $FCSI_ID) {
            $this->FCSI_ID = $FCSI_ID;
            $result = $this->Load($this->FCSI_ID);
        }
        return $result;

    }

function Load($FCSI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCSI_ID)))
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

        $result = $this->UpdateByPK(array($this->FCSI_ID), $valuesArray, $rowsUpdated);

        if (!$result)
            return false;

        $this->Load($this->FCSI_ID);

        return $result;
    }

function Delete($FCSI_ID = null) {
        if (null != $FCSI_ID) {
            $result = $this->DeleteByPK(array($FCSI_ID), $rowsDeleted);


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
	"FCSI_ID",
	"FCSI_LINK_ID",
	"FCSI_AMC_ESC_MOB1",
	"FCSI_AMC_ESC_MOB2",
	"FCSI_AMC_ESC_EMAIL1",
	"FCSI_AMC_ESC_EMAIL2",
	"FCSI_REMARKS",
	"FCSI_AMC_VEND_NAME",
	"FCSI_BU",
	"FCSI_HUB1",
	"FCSI_MNGMT_LINK_INTR_NAME",
	"FCSI_RSDE_NAME",
	"FCSI_RSDM_REMARKS",
	"FCSI_RSDM_CREATED_BY",
	"FCSI_RSDM_CREATED_ON",
	"FCSI_RSDM_MODIFIED_BY",
	"FCSI_RSDM_MODIFIED_ON",
	"FCSI_RSDM_NAME",
	"FCSI_LICENSING_DETAIL_FEATURE",
	"FCSI_PRODUCT_TYPE",
	"FCSI_ZTP_SERVER_PRIMARY",
	"FCSI_ZTP_SERVER_SECONDARY",
	"FCSI_CONTROL_PRIMARY",
	"FCSI_CONTROL_SECONDARY",
	"FCSI_MANAGER_PRIMARY",
	"FCSI_MANAGER_SECONDARY",
	"FCSI_MANAGER_TERITARY",
	"FCSI_ANALYTICS_PRIMARY",
	"FCSI_ANALYTICS_SECONDARY",
	"FCSI_LICENSING_THROUGHPUT",
	"MPLS_LINKID",
	"FCSI_BILLING_DATE",
	"FCSI_HUB2",
	"FCSI_HUB3",
	"FCSI_LOAD_BALANCING",
	"FCSI_QOS",
	"FCSI_MANAGED_SERVICE",
	"FCSI_ROUTER_MAKE2",
	"FCSI_ROUTER_MODEL2",
	"FCSI_ROUTER_SERIAL_NO2",
	"FCSI_WORKFLOW_TEMPLATE",
	"FCSI_DEVICE_STATUS",
	"FCSI_PRIMARY_DEVICE",
	"FCSI_SECONDARY_DEVICE",
	"FCSI_LINK_TYPE",
	"FCSI_SERVICE_TYPE",
	"FCSI_LOCATION",
	"FCSI_MONITOR_TIME_FROM",
	"FCSI_MONITOR_TIME_TO", 	
	"FCSI_IMPL_ADDR",
	"FCSI_STATE",
	"FCSI_REGION",
	"FCSI_HUB_SPOKE",
	"FCSI_ROUTER_WAN_INTERFACE",
	"FCSI_WAN_IP",
	"FCSI_LAN_IP",
	"FCSI_ROUTER_MAKE1",
	"FCSI_ROUTER_MODEL1",
	"FCSI_ROUTER_SERIAL_NO1",
	"FCSI_ROUTER_AMC_STATUS",
	"FCSI_LASTMILE",
	"FCSI_SIFY_SIDE_INTERFACE_IP",
	"FCSI_SU_IP",
	"FCSI_SIFY_SIDE_PE_INTERFACE",
	"FCSI_ROUTER_INSTALL_DATE",
	"FCSI_TURN_UP_DATE",
	"FCSI_BANDWIDTH",
	"FCSI_BANDWIDTH_TYPE",
	"FCSI_USERNAME",
	"FCSI_PASSWORD",
	"FCSI_PO_DATE",
	"FCSI_ACCOUNT_MANAGER",
	"FCSI_ACCOUNT_MGR_CONTACT",
	"FCSI_BRANCH_CONTACT_NO",
	"FCSI_FIRST_LEVEL_ESC",
	"FCSI_SECOND_LEVEL_ESC",
	"FCSI_THIRD_LEVEL_ESC",
	"FCSI_ENG_CREATED_BY",
	"FCSI_ENG_CREATED_ON",
	"FCSI_ENG_UPDATED_BY",
	"FCSI_ENG_UPDATED_ON",
	"FCSI_STATUS",
	"FCSI_FLOW_STATUS",
	"FCSI_OPG_UPDATED_BY",
	"FCSI_OPG_UPDATED_ON",
	"FCSI_OPG_REMARKS",
	"FCSI_OPG_PORT_IR_DATE",
	"FCSI_FIRST_LEVEL_ESC_EMAIL",
	"FCSI_FIRST_LEVEL_ESC_PHONE",
	"FCSI_SECOND_LEVEL_ESC_EMAIL",
	"FCSI_SECOND_LEVEL_ESC_PHONE",
	"FCSI_THIRD_LEVEL_ESC_EMAIL",
	"FCSI_THIRD_LEVEL_ESC_PHONE",
	"FCSI_PURCHASE_ORDER_FNAME",
	"FCSI_SOLUTION_DOC_FNAME",
	"FCSI_NETWORK_DIAGRAM_FNAME",
	"FCSI_ENABLE_PASSWORD",
	"FCSI_CUSTOMER_MAILNAME",
	"FCSI_BRANCH_NAME",
	"FCSI_BRANCH_EMAIL",
	"FCSI_ACCOUNT_MGR_EMAIL",
	"FCSI_OSP_NAME",
	"FCSI_OSP_CIR_ID",
	"FCSI_SIFY_MGMT_IP",
	"FCSI_AMC_DATE",
	"FCSI_AMC_END_DATE",	 
	"FCSI_CPE_ENG_NAME",
	"FCSI_CPE_ASSIGNEDBY",
	"FCSI_CPE_ASSIGNEDON",
	"FCSI_IR_UPLOAD_FNAME",
	"FCSI_MISC1_FNAME",
	"FCSI_MISC2_FNAME",
	"FCSI_MISC3_FNAME",
	"FCSI_QOS_FNAME",
	"FCSI_CPE_USER_NAME", 
	"FCSI_CPE_PASSWORD",  
	"FCSI_CPE_VALID_STATUS","FCSI_CPE_CLEARED_ON","FCSI_CPE_REJECTED_ON","FCSI_ORDER_NO","FCSI_HEADER_ID",
    "FCSI_OVERALL_MOD",
	"FCSI_OVERALL_MOD_BY",
	"FCSI_OVERALL_MOD_DATE" 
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
	
	function loadDefaultLinkVal($FCSI_LINK_ID,$OrderNO,$HeaderID) { 

				$query = "SELECT * FROM FUS_CONN_SDWAN_IMPL "
						. " WHERE FCSI_STATUS = 'Y' AND FCSI_LINK_ID = '" . $FCSI_LINK_ID . "' AND FCSI_ORDER_NO = '".$OrderNO."' AND FCSI_HEADER_ID = '".$HeaderID."'";  
				//echo $query;exit;  
				$resSet = DB::ExecuteQuery($query);    
				if (array_key_exists(0, $resSet)) {
					$this->SetValuesToMembers($resSet[0]);
					return true;
				} else {  
					$query = "SELECT '' AS FCSI_ID, FLC.LINK_ID AS FCSI_LINK_ID, FLC.LINK_TYPE AS FCSI_LINK_TYPE, FLC.ORDERED_ITEM AS FCSI_SERVICE_TYPE, FLC.CITY  AS FCSI_LOCATION, FCSI_MONITOR_TIME_FROM, FCSI_MONITOR_TIME_TO, FLC.CUSTOMER_ADDRESS AS FCSI_IMPL_ADDR, '' AS FCSI_STATE, FLC.REGION_NAME AS FCSI_REGION, FLC.HUB_SPOKE_POINT AS FCSI_HUB_SPOKE, '' AS FCSI_ROUTER_WAN_INTERFACE, CPE.FCIC_WANIP AS FCSI_WAN_IP, (select rtrim(xmlagg(xmlelement(e, FCLM_LAN_IP || ','))                     .extract('//text()'),',') AS LANIP   from FUS_CONN_LANIP_MAS LANIP WHERE LANIP.FCIC_ID = CPE.FCIC_ID GROUP BY LANIP.FCIC_ID) AS FCSI_LAN_IP, '' AS FCSI_ROUTER_MAKE, '' AS FCSI_ROUTER_MODEL, '' AS FCSI_ROUTER_SERIAL_NO, '' AS FCSI_ROUTER_AMC_STATUS, FLC.LINK_LAST_MILE AS FCSI_LASTMILE, '' AS FCSI_SIFY_SIDE_INTERFACE_IP, WSG.FCIW_SU_IP AS FCSI_SU_IP, CPE.FCIC_PE_IP AS FCSI_SIFY_SIDE_PE_INTERFACE, '' AS FCSI_ROUTER_INSTALL_DATE, TO_CHAR(IMPL.FCI_LINK_ACTIVE_DATE, 'YYYY-MM-DD') AS FCSI_TURN_UP_DATE, FLC.LINK_SPEED AS FCSI_BANDWIDTH, INITCAP(FLC.LINK_SPEED_UNIT) AS FCSI_BANDWIDTH_TYPE, '' AS FCSI_USERNAME, '' AS FCSI_PASSWORD, TO_CHAR(TO_DATE(FLC.PO_DATE), 'YYYY-MM-DD') AS FCSI_PO_DATE, '' AS FCSI_ACCOUNT_MANAGER, '' AS FCSI_ACCOUNT_MGR_CONTACT, '' AS FCSI_BRANCH_CONTACT_NO, '' AS FCSI_FIRST_LEVEL_ESC, '' AS FCSI_SECOND_LEVEL_ESC, '' AS FCSI_THIRD_LEVEL_ESC, '' AS FCSI_STATUS, '' AS FCSI_GNOC_HEAD_CREATED_BY, '' AS FCSI_GNOC_HEAD_CREATED_ON, '' AS FCSI_GNOC_HEAD_REMARKS, '' AS FCSI_GNOC_HEAD_UPDATED_BY, '' AS FCSI_GNOC_HEAD_UPDATED_ON, '' AS FCSI_FLOW_STATUS, '' AS FCSI_FIRST_LEVEL_ESC_EMAIL, '' AS FCSI_FIRST_LEVEL_ESC_PHONE, '' AS FCSI_SECOND_LEVEL_ESC_EMAIL, '' AS FCSI_SECOND_LEVEL_ESC_PHONE, '' AS FCSI_THIRD_LEVEL_ESC_EMAIL, '' AS FCSI_THIRD_LEVEL_ESC_PHONE, '' AS FCSI_PURCHASE_ORDER_FNAME, '' AS FCSI_SOLUTION_DOC_FNAME, '' AS FCSI_NETWORK_DIAGRAM_FNAME, '' AS FCSI_ENABLE_PASSWORD FROM FUS_LINK_CONNECTIVITY FLC JOIN FUS_CONN_IMPL IMPL ON FLC.LINK_ID = IMPL.FCI_LINKID AND FLC.HEADER_ID = IMPL.FCI_HEADER_ID LEFT JOIN FUS_CONN_IMPL_WIRELESS WSG ON IMPL.FCI_ID = WSG.FCI_ID LEFT JOIN FUS_CONN_IMPL_CPE CPE ON IMPL.FCI_ID = CPE.FCI_ID WHERE IMPL.FCI_ACTIVE_STATUS = 'Y' AND FLC.LINK_ID = '" . $FCSI_LINK_ID . "'";

					$resSet = DB::ExecuteQuery($query);
					if (array_key_exists(0, $resSet)) {
						$this->SetValuesToMembers($resSet[0]); 
						return true;
					} else {
						return false;
					}
				}
    }

	function loadPreLinkDetails($FCSI_LINK_ID) { 

		$query = "select *
				  from (select N.*,I.*,row_number() over(order by BOOKED_DATE desc) as row_num
						  from FUS_LINK_SDWAN N
							LEFT JOIN FUS_CONN_SDWAN_IMPL I 
						ON I.fcsi_link_id = N.link_id 
						and I.fcsi_header_id = N.header_id 
						and I.fcsi_order_no = N.order_number
						AND I.FCSI_STATUS = 'Y'  
						where N.link_id = '".$FCSI_LINK_ID."'       
						 ) 
				  where row_num = 2";      
	
	/* select * from ( select e.*, row_number() over (order by fcsi_id desc) as row_num from FUS_CONN_SDWAN_IMPL e where FCSI_LINK_ID = '5282810818' ) where row_num = 2 */  
	
		/* $query = "select * from (
					SELECT * FROM FUS_CONN_SDWAN_IMPL WHERE FCSI_STATUS = 'Y' 
							  AND FCSI_LINK_ID = '" . $FCSI_LINK_ID . "' AND FCSI_FLOW_STATUS IS NOT NULL order by fcsi_id desc
					) where rownum <=1"; */  					
		$resSet = DB::ExecuteQuery($query);   

		if (array_key_exists(0, $resSet)) {
			$this->SetValuesToMembers($resSet[0]);
			return true;
		} 								
	}
 	
	function loadHistoryDetails($FCSI_LINK_ID) {        
		$query = "
		    SELECT N.ORDER_NUMBER,
			N.LINK_ID,
			N.HEADER_ID, 
			N.ACTIVITY,
			N.LINK_SPEED || '-' || N.LINK_SPEED_UNIT as bandwidth,       
			CASE
				 WHEN I.FCSI_FLOW_STATUS  = '205' THEN
				  'Previous-Link'
				 ELSE
				  'Open'
			END AS STATUS,N.BOOKED_DATE
				FROM FUS_LINK_SDWAN N
				LEFT JOIN FUS_CONN_SDWAN_IMPL I 
				ON I.fcsi_link_id = N.link_id 
				and I.fcsi_header_id = N.header_id 
				and I.fcsi_order_no = N.order_number
				AND I.FCSI_STATUS = 'Y'  
				where N.link_id = '".$FCSI_LINK_ID."'";  
		    		  		 
		$resSet = DB::ExecuteQuery($query);    
		return $resSet;   						 		
	}   	 
	
	function LoadByCPEEng()
	{
		$query = "SELECT distinct(c.FUA_LOGINNAME) FROM FUS_GRP_MOD_USERMAPPING a, FUS_GROUP_MASTER b, FUS_USER_APPMASTER c WHERE a.FGMU_GROUP_ID=b.FGM_GID AND b.FGM_GNAME='CPE-CONFIG' AND a.FGMU_USER_ID=c.FUA_USERID AND a.FGMU_STATUS='Y' AND b.FGM_GSTATUS='Y' AND c.FUA_STATUS='Y' order by c.FUA_LOGINNAME";

		return DB::ExecuteQuery($query);
	}
	
	public function VIEW_RESULT($link_id) {

        $query = "SELECT sd.ORDERED_ITEM part_code,A.OPG_ATTRIBUTE1 service_type,A.OPG_ATTRIBUTE8 cpe_type,A.OPG_ATTRIBUTE48 feature_tier,A.OPG_ATTRIBUTE49 cpe_redundancy,A.OPG_ATTRIBUTE2 || '-' || A.OPG_ATTRIBUTE3 bw_slab,sd.customer_name,i.* FROM SIFY_ORDER_LINES_ALL A,FUS_CONN_SDWAN_IMPL i , fus_link_sdwan sd WHERE  i.fcsi_link_id = sd.link_id and  A.HEADER_ID = sd.HEADER_ID  AND A.OPG_FORM_CONTEXT = 'SDWAN'  and FCSI_LINK_ID='" . $link_id . "'";
        $res = DB::ExecuteQuery($query);
        return $res;
    }
	
}  
