<?php

############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Manikandan R 
# DATE          : Jul - 16 - 2014
# UPDATED DATE :
# DESCRIPTION  : DB OPERATION for tower Vendor
# MODULE NAME  : Tower Vendor.
############################################################################
//error_reporting(E_ALL);
//ini_set('display_errors', 1);
class fus_common_po {

    var $User_Session;
    var $FUS_CONN_COMM_PO;
	var $FUS_PO_LINKTYPE_ITEMS;
    var $FCCPS;
    var $FCCPF;
    var $FCAL;
    var $FCAR;
    var $FCARM;
    var $FCPH;
    var $FCPI;
    var $CLM_PREFIX = "C";
    var $Ajax = false;

    public function __construct() {
        $this->User_Session = HttpRequest::GetSessionParm('USER_SESSION');
        $this->FUS_CONN_COMM_PO = new FUS_CONN_COMM_PO();
		$this->FUS_PO_LINKTYPE_ITEMS = new FUS_PO_LINKTYPE_ITEMS();
        $this->FCCPS = new FUS_CONN_COMM_PO_STATUS();
        $this->FCCPF = new FUS_CONN_COMM_PO_FLOW();
        $this->FCAL = new FUS_CONN_APPROVER_LEVEL();
        $this->FCAR = new FUS_CONN_APPROVER_RANGE();
        $this->FCARM = new FUS_CONN_APP_RANGE_MAPP();
        $this->FCPH = new FUS_CONN_PO_HISTORY();
        $this->FCPI = new FUS_CONN_PO_IR();
    }

    /* Get Vendor List */

    function getvendorlist($value = "", $VENDOR_ID = "") {
        $Result = array();
        if ($value != "") {
            $query = "select vendor_id, vendor_code, upper(vendor_name) as vendor_name from apps.SIFY_LM_VENDORS_V@link2custom where (lower(vendor_name) like '" . strtolower($value) . "%' OR vendor_code like '" . $value . "%') and rownum <= 15 order by vendor_name asc ";
            $Result = $this->execute($query);
        } else if ($VENDOR_ID != "") {
            $query = "select vendor_id, vendor_code, upper(vendor_name) as vendor_name from apps.SIFY_LM_VENDORS_V@link2custom where vendor_id ='" . $VENDOR_ID . "'  order by vendor_name asc ";
            $Result = $this->execute($query);
        }
        return $Result;
    }
	 /* Get  Link TYpes Added By Victor */
	function getlinktypes($val,$organizationID) { 
			$Result = array();
			
			if($val == 'ARC') {
				$cdn = "sub_product = 'ARC' and description not like 'Modem%' and ";
			}else if($val == 'HWC') {
				$cdn = "sub_product = 'ARC' and description  like 'Modem%' and ";
			}
			else if($val == 'ONT'){
				$cdn = "sub_product = 'ONT' and ";
			}
            $query = "select distinct link_type,description,sub_product,inventory_item_id,tax_code from apps.sify_lm_link_type_v@link2custom where $cdn ORGANIZATION_ID = '" . $organizationID . "' order by description";
            $Result = $this->execute($query); 
        return $Result;
    }
	
	function getTaxCode($val,$type) {
		
		if($type == 'ARC') {
				$cdn = "sub_product = 'ARC' and description not like 'Modem%' and ";
			}else if($type == 'HWC') {
				$cdn = "sub_product = 'ARC' and description  like 'Modem%' and ";
			}
			else if($type == 'OTC'){
				$cdn = "sub_product = 'ONT' and ";
			}
		 $query = "select distinct tax_code from apps.sify_lm_link_type_v@link2custom where $cdn  inventory_item_id = '" . $val . "'";
         $Result = $this->execute($query); 
        return $Result;
	}

    /* Get Vendor site list */

    function getvendorsitelist($VendorId) {
        $Result = array();
        if ($VendorId != "") {
            $query = "select vendor_site_id, vendor_site_code from apps.SIFY_LM_VENDOR_SITES_V@link2custom where vendor_id = '" . $VendorId . "'";
            $Result = $this->execute($query);
        }
        return $Result;
    }

	function getChildValues($type,$fccp_id) {
        $Result = array();
            $query = "select fpli_descripton || '[' || fpli_link_type || ']' s_value,fpli_descripton || ':' || fpli_link_type || ':' || inventory_item_code s_option, i.*  from FUS_PO_LINKTYPE_ITEMS i where fpli_sub_product = '".$type."' and fpli_fccp_id = '" . $fccp_id . "'";
			
            $Result = $this->execute($query);
        return $Result;
    }
    public function getvendoraddressCode($VendorId) {
        $Result = array();
//  and supplier_gstin <> 'UNREGISTERED'
        if ($VendorId != "") {
            $query = "select supplier_SITE sify_address_code from apps.SIFY_SUPPLIER_ADDRESS_V@link2custom ss where vendor_id ='" . $VendorId . "'";
            $Result = $this->execute($query);
        }
        return $Result;
    }

    public function getvendoraddress($VendorId, $addressCode) {
        $Result = array();
//  and supplier_gstin <> 'UNREGISTERED'
        if ($VendorId != "") {
            $query = "select address_line1 sify_address_line1, address_line2 sify_address_line2, address_line3 sify_address_line3, city sify_address_town,state_name sify_address_state,'' sify_address_pin,''sify_address_country,supplier_gstin GSTIN from apps.SIFY_SUPPLIER_ADDRESS_V@link2custom ss  where vendor_id ='" . $VendorId . "' and supplier_SITE='" . $addressCode . "'";
            $Result = $this->execute($query);
        }
        return $Result;
    }
	
	public function getvendor_address($VendorId, $siteCode) {
        $Result = array();
        if ($VendorId != "") {
            $query = "select vendor_site_id, vendor_site_code,address_line1,address_line2,address_line3,city,zip,state from apps.SIFY_LM_VENDOR_SITES_V@link2custom ss  where vendor_id ='" . $VendorId . "' and vendor_site_id='" . $siteCode . "'";
            $Result = $this->execute($query);
        }
        return $Result;
    }

    private function execute($Query = "") {
        $Results = array();
        if ($Query != "") {
            $Results = DB::ExecuteQuery($Query);
        }
        return $Results;
    }

    public function getSBU() {
        $SBU = array();
        $query = "select FLEX_VALUE,DESCRIPTION from apps.SIFY_LM_PO_SBU_V@link2custom where flex_value = '011' order by FLEX_VALUE asc";
        $Result = $this->execute($query);
        // foreach ($Result as $row) {
            // $SBU[] = $row["FLEX_VALUE"];
        // }
        return $Result;
    }

    public function getPoClassification() {
        $Po = array();
        $query = "select FLEX_VALUE from apps.SIFY_LM_PO_CLASSIFICATION_V@link2custom order by FLEX_VALUE asc";
        $Result = $this->execute($query);
        foreach ($Result as $row) {
            $Po[] = $row["FLEX_VALUE"];
        }
        return $Po;
    }
    function get_requester_location_Search($Req,$INV_TYPE='STS') {
            $Result = array();
            if ($Req != "") {
                $query = "select location_id, location_code, inventory_organization_id, organization_code from apps.SIFY_LM_LOCATIONS_V@link2custom where upper(location_code) like upper('%" . $Req . "%')  and rownum <= 25 order by location_code asc ";
                $Result = $this->execute($query);
            }
            return $Result;
    }
    function get_requester_location($Req) {
        $Result = array();
        if ($Req != "") {
            $query = "select location_id, location_code, inventory_organization_id, organization_code from apps.SIFY_LM_LOCATIONS_V@link2custom where upper(location_code) like upper('%" . $Req . "%')  and rownum <= 25 order by location_code asc ";
            $Result = $this->execute($query);
        }
        return $Result;
    }

    // Get link type all records mapped by oraganization id
    function getlinktype($organizationID) {
        $Result = array();
        if ($organizationID != "") {
            $query = "select LINK_TYPE, DESCRIPTION, concat(concat(INVENTORY_ITEM_ID, ORGANIZATION_ID), concat('_',DIST_CODE_COMBINATION_ID)) as TYPE_ID from apps.sify_lm_link_type_v@link2custom where ORGANIZATION_ID = '" . $organizationID . "' order by description";
            $Result = $this->execute($query);
        }
        return $Result;
    }

    function updateLinkType($Linktypeid) {
        if ($Linktypeid != "") {
            $query = "select LINK_TYPE, DESCRIPTION, INVENTORY_ITEM_ID, ORGANIZATION_ID, DIST_CODE_COMBINATION_ID from apps.sify_lm_link_type_v@link2custom where   concat(concat(INVENTORY_ITEM_ID, ORGANIZATION_ID), concat('_',DIST_CODE_COMBINATION_ID)) = '" . $Linktypeid . "'";
            $Result = $this->execute($query);
            foreach ($Result as $Details) {
                $this->FUS_CONN_COMM_PO->LINK_TYPE = $Details['LINK_TYPE'];
                $this->FUS_CONN_COMM_PO->LINK_DESCRIPTION = $Details['DESCRIPTION'];
                $this->FUS_CONN_COMM_PO->INVENTORY_ITEM_ID = $Details['INVENTORY_ITEM_ID'];
                $this->FUS_CONN_COMM_PO->DIST_CODE_COMB_ID = $Details['DIST_CODE_COMBINATION_ID'];
            }
        }
    }
	function COMBINATION_ID($Linktypeid,$org_id) {
         
            $query = "select  DIST_CODE_COMBINATION_ID from apps.sify_lm_link_type_v@link2custom where   INVENTORY_ITEM_ID = '" . $Linktypeid . "' and ORGANIZATION_ID ='$org_id'";
            $Result = $this->execute($query);
            return isset($Result[0]["DIST_CODE_COMBINATION_ID"])?$Result[0]["DIST_CODE_COMBINATION_ID"]:"";
         
    }
    // create po for common flow
    function CreatePO($Filedvalues = array(), $Refvalue = "", $Ref_type_id = "", $Vendor_Quote="") {
        if (!empty($Filedvalues)) {
            $this->FUS_CONN_COMM_PO->VENDOR_NAME = oracleRemoveSlashes($Filedvalues['vendor_name']);
            $this->FUS_CONN_COMM_PO->VENDOR_ID = $Filedvalues['vendor_id'];
            $this->FUS_CONN_COMM_PO->SHIP_TO_LOCATION_ID = $Filedvalues['ship_to_location_id'];
            $this->FUS_CONN_COMM_PO->ORGANIZATION_ID = $Filedvalues['organization_id'];
            $this->FUS_CONN_COMM_PO->ORGANIZATION_CODE = $Filedvalues['organization_code'];
            $this->FUS_CONN_COMM_PO->REQUESTER_NAME = $Filedvalues['FCIL_REQ_NAME'];
            $this->FUS_CONN_COMM_PO->VENDOR_SITE_ID = $Filedvalues['vendor_site'];
            $this->FUS_CONN_COMM_PO->REQUESTER_LOCATION = $Filedvalues['req_location_id'];
            $this->FUS_CONN_COMM_PO->PO_CLASSIFICATION = oracleRemoveSlashes($Filedvalues['FCIL_POC']);
            $this->FUS_CONN_COMM_PO->VENDOR_ADDRESS_CODE = $Filedvalues['VendorAddressCode'];
            $this->FUS_CONN_COMM_PO->SBU = $Filedvalues['FCIL_SBU'];
            $this->FUS_CONN_COMM_PO->SHIP_TO_LOCATION_CODE = $Filedvalues['ship_to_location_code'];
            $this->FUS_CONN_COMM_PO->REQUESTER_LOCATION_CODE = $Filedvalues['req_location_code'];
            $this->FUS_CONN_COMM_PO->CURRENCY = $Filedvalues['currency'];
            $this->FUS_CONN_COMM_PO->FCCP_FROM_LOCATION= $Filedvalues['FCCP_FROM_LOCATION'];
            $this->FUS_CONN_COMM_PO->FCCP_TO_LOCATION= $Filedvalues['FCCP_TO_LOCATION'];
            $this->updateLinkType(GetRequest("LinkType"));
            //The ref val and ref type id
            
            //Detect the shId and append accordingly through the $_POST array
            $arry = array(1 => 'FCIL', 2 => 'FCIF', 3 => 'FCIM', 4 => 'FCIV', 5 => 'FCI3G', 11 => 'FCIC');
            //$apnd_ = $arry[$Ref_type_id];
            $apnd_ = $arry[$Ref_type_id];
            //Existing fields of other tables
            $this->FUS_CONN_COMM_PO->FCCP_ARC_AMOUNT = (array_key_exists($apnd_ . '_ARC_AMOUNT', $Filedvalues)) ? $Filedvalues[$apnd_ . '_ARC_AMOUNT'] : $Filedvalues[$apnd_ . '_COMM_ARC_AMOUNT'];
            $this->FUS_CONN_COMM_PO->FCCP_OTC_AMOUNT = (array_key_exists($apnd_ . '_OTC_AMOUNT', $Filedvalues)) ? $Filedvalues[$apnd_ . '_OTC_AMOUNT'] : $Filedvalues[$apnd_ . '_COMM_OTC_AMOUNT'];
            $this->FUS_CONN_COMM_PO->FCCP_HW_AMOUNT = (array_key_exists($apnd_ . '_HW_AMOUNT', $Filedvalues)) ? $Filedvalues[$apnd_ . '_HW_AMOUNT'] : $Filedvalues[$apnd_ . '_COMM_HW_AMOUNT'];
            $this->FUS_CONN_COMM_PO->FCCP_HW_TYPE = (array_key_exists($apnd_ . '_HW_TYPE', $Filedvalues)) ? $Filedvalues[$apnd_ . '_HW_TYPE'] : $Filedvalues[$apnd_ . '_COMM_HW_TYPE'];
            $this->FUS_CONN_COMM_PO->FCCP_INTERFACE = (array_key_exists($apnd_ . '_INTERFACE', $Filedvalues)) ? $Filedvalues[$apnd_ . '_INTERFACE'] : $Filedvalues[$apnd_ . '_COMM_INTERFACE'];
            $this->FUS_CONN_COMM_PO->FCCP_HW_NO = (array_key_exists($apnd_ . '_HW_NO', $Filedvalues)) ? $Filedvalues[$apnd_ . '_HW_NO'] : $Filedvalues[$apnd_ . '_COMM_HW_NO'];
            $this->FUS_CONN_COMM_PO->FCCP_COMM_CIRCUIT_ID = $Filedvalues[$apnd_ . '_COMM_CIRCUIT_ID'];
            $this->FUS_CONN_COMM_PO->FCCP_TOTAL_AMOUNT = (array_key_exists($apnd_ . '_TOTAL_AMOUNT', $Filedvalues)) ? $Filedvalues[$apnd_ . '_TOTAL_AMOUNT'] : $Filedvalues['FCIL_TOTAL_AMOUNT'];
            //$this->FUS_CONN_COMM_PO->FCCP_VENDOR_QUOTE = $Filedvalues[$apnd_ . '_VENDOR_QUOTE'];
            //$this->FUS_CONN_COMM_PO->FCCP_VENDOR_PO = $Filedvalues[$apnd_ . 'VENDOR_PO'];
            $this->FUS_CONN_COMM_PO->FCCP_SWAP_LM_TYPE = $Filedvalues['FCI_SWAP_LM_TYPE'];
            $this->FUS_CONN_COMM_PO->FCCP_SWAP_ACTIVITY = $Filedvalues['FCI_SWAP_ACTIVITY'];
            $this->FUS_CONN_COMM_PO->FCCP_BSO_LM_BW_SPEED = (array_key_exists($apnd_ . '_BSO_LM_BW_SPEED', $Filedvalues)) ? $Filedvalues[$apnd_ . '_BSO_LM_BW_SPEED'] : $Filedvalues[$apnd_ . '_COMM_BSO_BANDWIDTH'];
            $this->FUS_CONN_COMM_PO->FCCP_BSO_LM_BW_SPEED_UNIT = (array_key_exists($apnd_ . '_BSO_LM_BW_SPEED_UNIT', $Filedvalues)) ? $Filedvalues[$apnd_ . '_BSO_LM_BW_SPEED_UNIT'] : $Filedvalues[$apnd_ . '_COMM_BSO_BANDWIDTH_TYPE'];
            $this->FUS_CONN_COMM_PO->FCCP_EBSO_LM_BW_SPEED = $Filedvalues[$apnd_ . '_EBSO_LM_BW_SPEED'];
            $this->FUS_CONN_COMM_PO->FCCP_EBSO_LM_BW_SPEED_UNIT = $Filedvalues[$apnd_ . '_EBSO_LM_BW_SPEED_UNIT'];
            $this->FUS_CONN_COMM_PO->FCCP_A_END_ADDR = (array_key_exists($apnd_ . '_A_END_ADDR', $Filedvalues)) ? oracleRemoveSlashes($Filedvalues[$apnd_ . '_A_END_ADDR']) : $Filedvalues[$apnd_ . '_COMM_A_END_ADDR'];
            $this->FUS_CONN_COMM_PO->FCCP_B_END_ADDR = oracleRemoveSlashes($Filedvalues[$apnd_ . '_B_END_ADDR']);
            $this->FUS_CONN_COMM_PO->FCCP_COMM_REMARKS = oracleRemoveSlashes($Filedvalues[$apnd_ . '_COMM_REMARKS']);
            $this->FUS_CONN_COMM_PO->FCCP_EA_END_ADDR = oracleRemoveSlashes($Filedvalues[$apnd_ . '_EA_END_ADDR']);
            $this->FUS_CONN_COMM_PO->FCCP_EB_END_ADDR = oracleRemoveSlashes($Filedvalues[$apnd_ . '_EB_END_ADDR']);
            $this->FUS_CONN_COMM_PO->START_DATE = DateFormat(str_replace('/', '-', $Filedvalues['po_start_date']));
            $this->FUS_CONN_COMM_PO->FCCP_LINK_ID = $Filedvalues[$apnd_ . '_SIFY_PO_NO'];
            $this->FUS_CONN_COMM_PO->FCCP_STATUS = 'P';
            $this->FUS_CONN_COMM_PO->FCCP_MODIFIED_ON = $this->FUS_CONN_COMM_PO->sysDate();
            $this->FUS_CONN_COMM_PO->FCCP_MODIFIED_BY = $this->User_Session->UserLogin;
            $TOTAL_AMOUNT = $this->FUS_CONN_COMM_PO->FCCP_TOTAL_AMOUNT;
            $this->FUS_CONN_COMM_PO->TERMS_CONTRACT_TERMS = oracleRemoveSlashes($Filedvalues["TERMS_CONTRACT_TERMS"]);
            $this->FUS_CONN_COMM_PO->TERMS_PAYMENT_TERMS = oracleRemoveSlashes($Filedvalues["TERMS_PAYMENT_TERMS"]);
            $this->FUS_CONN_COMM_PO->TERMS_PO_VALID = oracleRemoveSlashes($Filedvalues["TERMS_PO_VALID"]);
            $this->FUS_CONN_COMM_PO->TERMS_SERVICE = oracleRemoveSlashes($Filedvalues["TERMS_SERVICE"]);
            $this->FUS_CONN_COMM_PO->TERMS_SPECIAL_TERMS = oracleRemoveSlashes($Filedvalues["TERMS_SPECIAL_TERMS"]);
            $this->FUS_CONN_COMM_PO->FCCP_PREVIOUS_DATE = $this->FUS_CONN_COMM_PO->sysDate();
            $this->FUS_CONN_COMM_PO->FCCP_REV_NO = $Filedvalues["FCCP_REV_NO"];
            $this->FUS_CONN_COMM_PO->FCCP_VENDOR_QUOTE = $Vendor_Quote;
			$orgId = $Filedvalues['organization_id'];
            $Remarks = "";
            $Com_Remarks = $this->FUS_CONN_COMM_PO->FCCP_COMM_REMARKS;
            $CLM_ID = "";
            $FCCP_ID = $Filedvalues["FCCP_ID"];
            $_IsAmendment = 1;
			
				// Added by Victor
				$arc_link =  explode(":", $Filedvalues['FCIF_HW_TYPE_ARC']);
				$otc_link =  explode(":", $Filedvalues['FCIF_HW_TYPE_OTC']);
				$hwc_link =  explode(":", $Filedvalues['FCIF_HW_TYPE_HWC']);
				
			
            if ($FCCP_ID == "") {
                $CLM_ID = $this->po_number();
                $this->FUS_CONN_COMM_PO->FCCP_REF_ID = $Refvalue;
                $this->FUS_CONN_COMM_PO->FCCP_REF_TYPE_ID = $Ref_type_id;
                $this->FUS_CONN_COMM_PO->CLM_ID = $CLM_ID;
                $this->FUS_CONN_COMM_PO->FCCP_CLM_ID = $this->CLM_PREFIX . $CLM_ID;
                $this->FUS_CONN_COMM_PO->FCCP_CREATED_BY = $this->User_Session->UserLogin;
                $this->FUS_CONN_COMM_PO->FCCP_CREATED_ON = $this->FUS_CONN_COMM_PO->sysDate();
                $this->FUS_CONN_COMM_PO->FCI_HEADER_ID = $Filedvalues["FCI_HEADER_ID"];
                $this->FUS_CONN_COMM_PO->FCI_ID = $Filedvalues["FCI_ID"];
                $Customer = $this->GetLinkCustomerDetails($Filedvalues["FCI_ID"]);
                $this->FUS_CONN_COMM_PO->FCCP_CUSTOMER_ID = $Customer["Customer_No"];
                $this->FUS_CONN_COMM_PO->FCCP_CUSTOMER_NAME = $Customer["Customer_Name"];
               $isSaved = $this->FUS_CONN_COMM_PO->Insert();
                $Remarks = "Created New Po Request.";
                //$this->PostPOEmail($isSaved, 3, '',"","COMMERCIAL PO REQUEST HAS BEEN SUBMITTED. DETAILS GIVEN BELOW");
				

				$FCCP_ARC_AMOUNT ='';
				$FCCP_HWC_AMOUNT ='';
				$FCCP_OTC_AMOUNT ='';
				$LINK_TYPE = '';
                $LINK_DESCRIPTION = '';
                $INVENTORY_ITEM_ID = '';
				$ie = 1;
				
				if($isSaved) {
					if($arc_link[1] != '') {
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_FCCP_ID = $isSaved;
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_LINK_TYPE =  $arc_link[1];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_DESCRIPTON = $arc_link[0];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_SUB_PRODUCT = 'ARC';
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_AMOUNT = $Filedvalues['FCIF_ARC_AMOUNT'];
						$this->FUS_PO_LINKTYPE_ITEMS->INVENTORY_ITEM_CODE = $arc_link[2];
						$this->FUS_PO_LINKTYPE_ITEMS->LINE_NUMBER = $ie++;
						$this->FUS_PO_LINKTYPE_ITEMS->COMBINATION_ID = $this->COMBINATION_ID($arc_link[2],$orgId);
						$this->FUS_PO_LINKTYPE_ITEMS->Insert();
						$FCCP_ARC_AMOUNT = $Filedvalues['FCIF_ARC_AMOUNT'];
						$LINK_TYPE = $arc_link[1];
						$LINK_DESCRIPTION = $arc_link[0];
						$INVENTORY_ITEM_ID = $arc_link[2]; 
					}
					if($otc_link[1] != '') {
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_FCCP_ID = $isSaved;
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_LINK_TYPE =  $otc_link[1];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_DESCRIPTON = $otc_link[0];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_SUB_PRODUCT = 'ONT';
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_AMOUNT = $Filedvalues['FCIF_OTC_AMOUNT'];
						$this->FUS_PO_LINKTYPE_ITEMS->INVENTORY_ITEM_CODE =  $otc_link[2];
						$this->FUS_PO_LINKTYPE_ITEMS->LINE_NUMBER = $ie++;
						$this->FUS_PO_LINKTYPE_ITEMS->COMBINATION_ID = $this->COMBINATION_ID($otc_link[2],$orgId);
						$this->FUS_PO_LINKTYPE_ITEMS->Insert();
						$FCCP_OTC_AMOUNT = $Filedvalues['FCIF_OTC_AMOUNT'];
					}
					if($hwc_link[1] != '') {
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_FCCP_ID = $isSaved;
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_LINK_TYPE =  $hwc_link[1];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_DESCRIPTON = $hwc_link[0];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_SUB_PRODUCT = 'HWC';
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_AMOUNT = $Filedvalues['FCIF_HW_AMOUNT'];
						$this->FUS_PO_LINKTYPE_ITEMS->INVENTORY_ITEM_CODE =  $hwc_link[2];
						$this->FUS_PO_LINKTYPE_ITEMS->COMBINATION_ID = $this->COMBINATION_ID($hwc_link[2],$orgId);
						$this->FUS_PO_LINKTYPE_ITEMS->LINE_NUMBER = $ie++;
						$this->FUS_PO_LINKTYPE_ITEMS->Insert();
						$FCCP_HWC_AMOUNT = $Filedvalues['FCIF_HWC_AMOUNT'];
					}
				}
				
				$f_total = $FCCP_ARC_AMOUNT+$FCCP_OTC_AMOUNT+$FCCP_HWC_AMOUNT;
				
				$this->execute("update FUS_CONN_COMM_PO set FCCP_ARC_AMOUNT='$FCCP_ARC_AMOUNT',FCCP_OTC_AMOUNT='$FCCP_OTC_AMOUNT',
				FCCP_HW_AMOUNT='$FCCP_HWC_AMOUNT',LINK_TYPE='$LINK_TYPE',LINK_DESCRIPTION='$LINK_DESCRIPTION',INVENTORY_ITEM_ID='$INVENTORY_ITEM_ID',FCCP_TOTAL_AMOUNT = '$f_total' where fccp_id ='$isSaved'");				
				
            } else {
                $Remarks = "Updated Po Request.";
                $Amendment = HttpRequest::GetRequestParm("Amendment");
                if ($Amendment != "") {
                    $this->POAmendment($FCCP_ID);
                    $Remarks = "Po Amendment - ";
                    $_IsAmendment = 2;
                    //$this->PostPOEmail($FCCP_ID, 3, '',"",$Remarks." - COMMERCIAL PO REQUEST HAS BEEN RE-SUBMITTED. DETAILS GIVEN BELOW");
                }else{
                    $Remarks = "Po Resubmit -";
                    $Details = $this->FUS_CONN_COMM_PO->SelectRows("FCCP_AMENDMENT_FLAG","FCCP_ID = '".$FCCP_ID."'");
                    $FCCP_AMENDMENT_FLAG = isset($Details[0]["FCCP_AMENDMENT_FLAG"])?$Details[0]["FCCP_AMENDMENT_FLAG"]:"";
                    if($FCCP_AMENDMENT_FLAG == "Y")
                    {
                        $_IsAmendment = 2;
                    }
                   // $this->PostPOEmail($FCCP_ID, 3, '',"",$Remarks." - COMMERCIAL PO REQUEST HAS BEEN RE-SUBMITTED. DETAILS GIVEN BELOW"); 
                }
                
                $this->FUS_CONN_COMM_PO->FCCP_ID = $FCCP_ID;
                $this->FUS_CONN_COMM_PO->CLM_ID = HttpRequest::GetRequestParm("CLM_ID");
				$this->FUS_CONN_COMM_PO->FCCP_ARC_AMOUNT = $Filedvalues['FCIF_ARC_AMOUNT'];
				$this->FUS_CONN_COMM_PO->FCCP_OTC_AMOUNT = $Filedvalues['FCIF_OTC_AMOUNT'];
				$this->FUS_CONN_COMM_PO->FCCP_HWC_AMOUNT = $Filedvalues['FCIF_HW_AMOUNT'];
                $CLM_ID = HttpRequest::GetRequestParm("CLM_ID");
                $this->FUS_CONN_COMM_PO->Update();
				
				$this->FUS_PO_LINKTYPE_ITEMS->FPLI_FCCP_ID =  $FCCP_ID;
				
				$ARC_COUNT = $this->execute("select count(1) c from FUS_PO_LINKTYPE_ITEMS where fpli_fccp_id = ".$FCCP_ID." and fpli_sub_product = 'ARC'");
				 $arc_cnt = $ARC_COUNT[0]['C'];
				 
				 $ONT_COUNT = $this->execute("select count(1) c from FUS_PO_LINKTYPE_ITEMS where fpli_fccp_id = ".$FCCP_ID." and fpli_sub_product = 'ONT'");
				 $ont_cnt = $ONT_COUNT[0]['C'];
				 
				 $HWC_COUNT = $this->execute("select count(1) c from FUS_PO_LINKTYPE_ITEMS where fpli_fccp_id = ".$FCCP_ID." and fpli_sub_product = 'HWC'");
				 $hwc_cnt = $HWC_COUNT[0]['C'];

				 $ie = $arc_cnt+$ont_cnt+$hwc_cnt; 
				 
				if($arc_link[1] != '' && $arc_cnt > 0 ) {
						$this->execute("update FUS_PO_LINKTYPE_ITEMS set FPLI_LINK_TYPE='".$arc_link[1]."',FPLI_DESCRIPTON='".$arc_link[0]."',
				FPLI_AMOUNT='".$Filedvalues['FCIF_ARC_AMOUNT']."',INVENTORY_ITEM_CODE='".$arc_link[2]."' where fpli_fccp_id ='".$FCCP_ID."' and FPLI_SUB_PRODUCT = 'ARC'");	
					} else if($arc_link[1] != '' && $arc_cnt == 0) {
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_FCCP_ID = $FCCP_ID;
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_LINK_TYPE =  $arc_link[1];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_DESCRIPTON = $arc_link[0];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_SUB_PRODUCT = 'ARC';
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_AMOUNT = $Filedvalues['FCIF_ARC_AMOUNT'];
						$this->FUS_PO_LINKTYPE_ITEMS->INVENTORY_ITEM_CODE = $arc_link[2];
						$this->FUS_PO_LINKTYPE_ITEMS->LINE_NUMBER = $ie++;
						$this->FUS_PO_LINKTYPE_ITEMS->COMBINATION_ID = $this->COMBINATION_ID($arc_link[2],$orgId);
						$this->FUS_PO_LINKTYPE_ITEMS->Insert();
					}
					if($otc_link[1] != '' && $ont_cnt > 0) {
						$this->execute("update FUS_PO_LINKTYPE_ITEMS set FPLI_LINK_TYPE='".$otc_link[1]."',FPLI_DESCRIPTON='".$otc_link[0]."',
				FPLI_AMOUNT='".$Filedvalues['FCIF_OTC_AMOUNT']."',INVENTORY_ITEM_CODE='".$otc_link[2]."' where fpli_fccp_id ='".$FCCP_ID."' and FPLI_SUB_PRODUCT = 'ONT'");	
					} else if($otc_link[1] != '' && $ont_cnt == 0) {
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_FCCP_ID = $FCCP_ID;
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_LINK_TYPE =  $otc_link[1];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_DESCRIPTON = $otc_link[0];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_SUB_PRODUCT = 'ONT';
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_AMOUNT = $Filedvalues['FCIF_OTC_AMOUNT'];
						$this->FUS_PO_LINKTYPE_ITEMS->INVENTORY_ITEM_CODE =  $otc_link[2];
						$this->FUS_PO_LINKTYPE_ITEMS->LINE_NUMBER = $ie++;
						$this->FUS_PO_LINKTYPE_ITEMS->COMBINATION_ID = $this->COMBINATION_ID($otc_link[2],$orgId);
						$this->FUS_PO_LINKTYPE_ITEMS->Insert();
					}
					if($hwc_link[1] != '' && $hwc_cnt > 0) {
						$this->execute("update FUS_PO_LINKTYPE_ITEMS set FPLI_LINK_TYPE='".$hwc_link[1]."',FPLI_DESCRIPTON='".$hwc_link[0]."',
				FPLI_AMOUNT='".$Filedvalues['FCIF_HW_AMOUNT']."',INVENTORY_ITEM_CODE='".$hwc_link[2]."' where fpli_fccp_id ='".$FCCP_ID."' and FPLI_SUB_PRODUCT = 'HWC'");
					}else if($hwc_link[1] != '' && $hwc_cnt == 0) {
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_FCCP_ID = $FCCP_ID;
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_LINK_TYPE =  $hwc_link[1];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_DESCRIPTON = $hwc_link[0];
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_SUB_PRODUCT = 'HWC';
						$this->FUS_PO_LINKTYPE_ITEMS->FPLI_AMOUNT = $Filedvalues['FCIF_HW_AMOUNT'];
						$this->FUS_PO_LINKTYPE_ITEMS->INVENTORY_ITEM_CODE =  $hwc_link[2];
						$this->FUS_PO_LINKTYPE_ITEMS->COMBINATION_ID = $this->COMBINATION_ID($hwc_link[2],$orgId);
						$this->FUS_PO_LINKTYPE_ITEMS->LINE_NUMBER = $ie++;
						$this->FUS_PO_LINKTYPE_ITEMS->Insert();
					}
				
                $isSaved = $FCCP_ID;
            }
            $FCCP_refid = isset($_REQUEST["OLD_PO_CLM_ID"])?$_REQUEST["OLD_PO_CLM_ID"]:"";
            $this->AddPOAutoClose($isSaved,$FCCP_refid);
            // History Table Maintain.
            $this->UpdateHistory($isSaved, $Remarks, $Filedvalues[$apnd_ . '_COMM_REMARKS']);
            $Data = array();
            $Data["CLM_ID"] = $this->CLM_PREFIX . $CLM_ID;
            $Data["LinkId"] = $Filedvalues[$apnd_ . '_SIFY_PO_NO'];
            HttpRequest::SetSessionParm("SuccessData", $Data);
            $FCAL_ID = $this->po_flowcreation($TOTAL_AMOUNT, $isSaved,$Filedvalues["FCI_ID"],$_IsAmendment);
            $APP  = isset($FCAL_ID[0])?$FCAL_ID[0]:"";
            $this->POFLOWMAIL($APP,$isSaved,$Remarks,$Com_Remarks); 
            if ($isSaved) {
                return $isSaved;
            }
        } else {
            echo 'Invalid Arguments';
            die;
        }
    }
    public function POFLOWMAIL($FCAL_ID,$FCCP_ID,$Remarks,$Cre_Remarks)
    {    
        if($FCAL_ID !="")
        {
            $Approver = $this->execute("select FCA_APPROVER from fus_conn_approver where fcal_id= '".$FCAL_ID."' and FCA_MAIL_NOTIF ='Y' ");
            if(!empty($Approver))
            {
                $result= array();
                foreach($Approver as $App)
                {
                    $result[] = $App["FCA_APPROVER"];
                }
                $to = implode(",", $result);
                $this->PostPOEmail($FCCP_ID, 3, $Cre_Remarks,$to,$Remarks." - COMMERCIAL PO REQUEST HAS BEEN RE-SUBMITTED. DETAILS GIVEN BELOW"); 
            }
        } 
    }
    PUBLIC function INVOICE_EMAIL($FCAL_ID,$FCCP_ID,$Remarks)
    {
        if($FCAL_ID !="")
        {
            $Approver = $this->execute("select fcpsa_approver as FCA_APPROVER  from FUS_CONN_PO_SCH_APP where  fcpsa_category = '2' and fcpsa_level = '$FCAL_ID'");
            if(!empty($Approver))
            {
                $result= array();
                foreach($Approver as $App)
                {
                    $result[] = $App["FCA_APPROVER"];
                }
                $to = implode(",", $result);
                $this->PostPOEmail($FCCP_ID, 8, '',$to,$Remarks); 
            }
        } 
    }
    public function POAmendment($Fccp_id) {
        $PODetails = $this->execute("insert into FUS_CONN_PO_AMENDMENT select * from FUS_CONN_COMM_PO where fccp_id='$Fccp_id'");
        $FCCPF_ARRAY = array();
        $FCCPF_ARRAY["FCCPF_APPROVED_BY"] = $this->User_Session->UserLogin;
        $FCCPF_ARRAY["FCCPF_APPROVED_ON"] = $this->FCCPF->sysDate();
        $FCCPF_ARRAY["FCCPS_STATUS"] = 'N';
        $FCCPF_ARRAY["FCCP_ID"] = $Fccp_id;
        $FCCPF_ARRAY["FCCPF_REMARKS"] = "PO Amendment.";
        $this->execute("update fus_conn_comm_po fc set fc.po_creation_flag='N', FCCP_AMENDMENT_FLAG = 'Y' where fccp_id='$Fccp_id'");
        $this->FCCPF->UpdateRecord($FCCPF_ARRAY, $FCCPF_ARRAY, "FCCP_ID='" . $Fccp_id . "'");
        $this->execute("update fus_conn_comm_po_status set FCCPS_STATUS = 'R' where fccp_id='" . $Fccp_id . "'");
    }

    public function GetLinkCustomerDetails($Fci_Id) {
        $Data = $this->execute("select fcl.CUSTOMER_NAME,fcl.CUSTOMER_NO
 from fus_link_connectivity fcl, fus_conn_impl flc  where flc.fci_linkid = fcl.LINK_ID and flc.fci_header_id = fcl.HEADER_ID
 and flc.fci_id = '$Fci_Id' and flc.fci_active_status = 'Y'");
        $Result["Customer_Name"] = isset($Data[0]["CUSTOMER_NAME"]) ? oracleRemoveSlashes($Data[0]["CUSTOMER_NAME"]) : "";
        $Result["Customer_No"] = isset($Data[0]["CUSTOMER_NO"]) ? $Data[0]["CUSTOMER_NO"] : "";
        return $Result;
    }

    public function UpdateHistory($FCCP_ID = "", $Status = "", $Remarks = "") {
        if ($FCCP_ID != "") {
            $this->FCPH->FCCP_ID = $FCCP_ID;
            $this->FCPH->FCPH_UPDATED_ON = $this->User_Session->UserLogin;
            $this->FCPH->FCPH_REMARKS = $Status . "<br>" . oracleRemoveSlashes($Remarks);
            $this->FCPH->FCPH_UPDATED_ON = $this->FCPH->sysDate();
            $this->FCPH->FCPH_UPDAED_BY = $this->User_Session->UserLogin;
            $this->FCPH->Insert();
        }
    }

    public function po_number($digit = 6, $Prefix = "") {
        $query = "SELECT FUS_COMM_PO_NUMBER.NEXTVAL AS RESULT FROM DUAL";
        $Results = $this->execute($query);
        $NextNumber = isset($Results[0]["RESULT"]) ? $Results[0]["RESULT"] : 0;
        $TotalNumber = "00000000000" . ($NextNumber + 1);
        return $Prefix . substr($TotalNumber, strlen($TotalNumber) - $digit);
    }

    public function po_flowcreation($Amount = "0", $FCCP_ID = "", $FCI_ID = "", $Approval_type = "1") {
        $Value = $this->Getrangevalue($Amount,"",$Approval_type);
        $APPROVER_LEVEL = array();
        if (!empty($Value)) {
            $Total_Approvel = count($Value);
            $this->FCCPS->FCCPS_NO_APPROVAL = $Total_Approvel;
            $this->FCCPS->FCCPS_NO_APPROVED = 0;
            $this->FCCPS->FCCPS_START_DATE = $this->FCCPS->sysDate();
            $this->FCCPS->FCCP_ID = $FCCP_ID;
            $this->FCCPS->FCCPS_STATUS = "P";
            $this->FCCPS->FCCPS_MODIFIED_ON = $this->FCCPS->sysDate();
            $FCCPS_ID = $this->FCCPS->insert();
            foreach ($Value as $Data) {
                $this->FCCPF->FCAL_ID = $Data["FCAL_ID"];
                $APPROVER_LEVEL[] = $Data["FCAL_ID"];
                $this->FCCPF->FCCP_ID = $FCCP_ID;
                $this->FCCPF->FCCPS_ID = $FCCPS_ID;
                $this->FCCPF->FCI_ID = $FCI_ID;
                $this->FCCPF->FCCPF_APPROVED_BY = '';
                $this->FCCPF->FCI_ID = '';
                $this->FCCPF->FCCPS_STATUS = '';
                $this->FCCPF->FCCPF_REMARKS = '';
                $this->FCCPF->insert();
            }
            return $APPROVER_LEVEL;
        }
    }

    function Getrangevalue($TotalAmount, $Verify = "", $Approval_type = "1") {
        $DataResult = array();
        $query = "select ap.FCAR_ID
            from fus_conn_approver_range ap
           where ($TotalAmount between ap.min_amount and NVL(ap.max_amount, $TotalAmount))
             AND SYSDATE > NVL(START_DATE, SYSDATE)
             and SYSDATE <= NVL(END_DATE, SYSDATE) and APPROVER_TYPE = '".$Approval_type."' ";
        $Result = $this->execute($query);
        if (!empty($Result)) {
            $data_id = isset($Result[0]["FCAR_ID"]) ? $Result[0]["FCAR_ID"] : "";
            if ($data_id != "") {
                $DataResult = $this->FCARM->SelectRows("FCAL_ID", "fcar_id='" . $data_id . "'");
            }
        } else {
            $DataResult = $this->FCAL->SelectRows("FCAL_ID", "FCAL_STATUS='Y'");
        }
        if ($Verify == "") {
            return $DataResult;
        } else {
            $Status = 0;
            if (count($Result) <= 1) {
                if (count($DataResult) != 0) {
                    $Status = 1;
                }
            }
            return $Status;
        }
    }
    function GetPOPDFDetails($FCCP_ID) {
        $query = "select fccp.clm_id as Ref_ID,fccp.vendor_address_code, fccp.CUR_COMM_VENDOR as vendor_name ,
            fccp.CUR_ARC_AMOUNT as ARC_AMOUNT,
            fccp.CUR_OTC_AMOUNT as OTC_AMOUNT,
            fccp.CUR_HW_AMOUNT as HARDWARE_AMOUNT,
            fccp.currency,
            fccp.SBU,
            fccp.CUR_HW_TYPE as fccp_hw_type,
            fccp.CUR_HW_NO as fccp_hw_no,
            fccp.CUR_TOT_AMOUNT as  TOTAL_AMOUNT, fccp.CUR_LINK_ID as fccp_link_id,fccp.vendor_id,fccp.CUR_CUSTOMER_NAME,
            fccp.CUR_SIFY_PO_NO,fccp.CUR_SWAP_LM_TYPE,fccp.CUR_SIFY_PO_DATE,fccp.CUR_SWAP_ACTIVITY,fccp.CUR_INTERFACE,
            fccp.CUR_LINK_SPEED_UNIT,fccp.CUR_LINK_SPEED,fccp.CUR_ELINK_SPEED_UNIT,fccp.CUR_ELINK_SPEED_UNIT,fccp.CUR_ELINK_SPEED,
            fccp.CUR_LINK_SPEED_UNIT,fccp.CUR_LINK_SPEED,fccp.CUR_A_END_ADDR,fccp.CUR_B_END_ADDR,fccp.CUR_EA_END_ADDR,fccp.CUR_EB_END_ADDR,
            fccp.CUR_COMM_REMARKS
            from CLM_PO_V fccp where FCCP_ID = '".$FCCP_ID."'";
        $Result = $this->execute($query); 
        if (!empty($Result)) {
            $VendorId = isset($Result[0]['VENDOR_ID']) ? $Result[0]['VENDOR_ID'] : "";
            $Address_code = isset($Result[0]['VENDOR_ADDRESS_CODE']) ? $Result[0]['VENDOR_ADDRESS_CODE'] : "";
            if ($VendorId != "" && $Address_code != "") {
                $Data = $this->getvendoraddress($VendorId, $Address_code);
                $Datas = array();
                $Datas[] = array_merge($Result[0], $Data[0]);
                return $Datas;
            }
            return $Result;
        }
    }
    function GetPODetails($Table_name, $linkId, $Ref_ID, $prefix) {
        $query = "select fccp.clm_id as Ref_ID,fccp.vendor_address_code, fccp.vendor_name ,
            fccp.fccp_arc_amount as ARC_AMOUNT,
            fccp.Fccp_Otc_Amount as OTC_AMOUNT,
            fccp.fccp_hw_amount as HARDWARE_AMOUNT,
            fccp.currency,
            fccp.SBU,
            fccp.fccp_hw_type,
            fccp.fccp_hw_no,
            fccp.fccp_total_amount as TOTAL_AMOUNT, fccp.fccp_link_id,fccp.vendor_id from $Table_name fcif 
            join fus_conn_comm_po fccp on fccp.fccp_link_id = fcif." . $prefix . "_sify_po_no and fccp.fccp_ref_id = " . $prefix . "_id
            where " . $prefix . "_id = '$Ref_ID' and fcif." . $prefix . "_sify_po_no = '$linkId'  order by " . $prefix . "_id desc";
        $Result = $this->execute($query);
        // echo $Table_name."d".$linkId."d".$Ref_ID."d".$prefix;
        if (!empty($Result)) {
            $VendorId = isset($Result[0]['VENDOR_ID']) ? $Result[0]['VENDOR_ID'] : "";
            $Address_code = isset($Result[0]['VENDOR_ADDRESS_CODE']) ? $Result[0]['VENDOR_ADDRESS_CODE'] : "";
            if ($VendorId != "" && $Address_code != "") {
                $Data = $this->getvendoraddress($VendorId, $Address_code);
                $Datas = array();
                $Datas[] = array_merge($Result[0], $Data[0]);
                return $Datas;
            }
        }
    }

    function ApprovePoFLow() {
        $FCCPLIST = GetRequest("FFCP_LIST", array());
        foreach ($FCCPLIST as $FCCP_ID) {
            $Data = $this->CheckFlowStatus($FCCP_ID);
            $RMRK = GetRequest("REMARKS");
            $Remarks = $RMRK[$FCCP_ID];
            if (!empty($Data)) {
                $FCCPF_ID = isset($Data[0]["FCCPF_ID"]) ? $Data[0]["FCCPF_ID"] : "";
                $FCCPS_ID = isset($Data[0]["FCCPS_ID"]) ? $Data[0]["FCCPS_ID"] : "";
                $FCAL_ID = isset($Data[0]["FCAL_ID"]) ? $Data[0]["FCAL_ID"] : "";
                $FCCPS_NO_APPROVED = isset($Data[0]["FCCPS_NO_APPROVED"]) ? $Data[0]["FCCPS_NO_APPROVED"] : "";
                $FCCPS_NO_APPROVAL = isset($Data[0]["FCCPS_NO_APPROVAL"]) ? $Data[0]["FCCPS_NO_APPROVAL"] : "";
                if ($FCCPF_ID != "" && $FCCPS_ID != "") {
                    $FCCPF_ARRAY = array();
                    $FCCPF_ARRAY["FCCPF_APPROVED_BY"] = $this->User_Session->UserLogin;
                    $FCCPF_ARRAY["FCCPF_APPROVED_ON"] = $this->FCCPF->sysDate();
                    $FCCPF_ARRAY["FCCPS_STATUS"] = 'Y';
                    $FCCPF_ARRAY["FCCPS_ID"] = $FCCPS_ID;
                    $FCCPF_ARRAY["FCCP_ID"] = $FCCP_ID;
                    $FCCPF_ARRAY["FCAL_ID"] = $FCAL_ID;
                    $FCCPF_ARRAY["FCCPF_REMARKS"] = $Remarks;
                    $this->FCCPF->UpdateRecord($FCCPF_ARRAY, $FCCPF_ARRAY, "FCCPF_ID='" . $FCCPF_ID . "'");
                    $FCCP_ARRAY = array();
                    $this->execute("update fus_conn_comm_po_status set FCCPS_NO_APPROVED = (FCCPS_NO_APPROVED + 1), FCCPS_MODIFIED_ON = '" . $this->FCCPS->sysDate() . "' where fccps_id='" . $FCCPS_ID . "'");
                    if ($FCCPS_NO_APPROVAL == ($FCCPS_NO_APPROVED + 1)) {
                        $FCCP_ARRAY["FCCP_STATUS"] = 'Y';                        
                        $this->PostPOEmail($FCCP_ID, 4, $Remarks,"ME","PO Accepted ");
                    }else
                    {
                        $FCAL_DETAILS = $this->POAP_MAIL($FCCP_ID);
                        $this->POFLOWMAIL($FCAL_DETAILS, $FCCP_ID, 'PO SUBMITTED', "");
                    }
                    $FCCP_ARRAY["FCCP_MODIFIED_ON"] = $this->FUS_CONN_COMM_PO->sysDate();
                    $FCCP_ARRAY["FCCP_MODIFIED_BY"] = $this->User_Session->UserLogin;
                    $this->FUS_CONN_COMM_PO->UpdateRecord($FCCP_ARRAY, $FCCP_ARRAY, "FCCP_ID='" . $FCCP_ID . "'");
                    $this->UpdateHistory($FCCP_ID, "Approval : " . ($FCCPS_NO_APPROVED + 1), $Remarks);
                    
                }
            }
        }
    }
    function POAP_MAIL($FCCP_ID)
    {
        $query = "select fccp.fccp_id,fccpfs.fcal_id from  fus_conn_comm_po fccp            
            JOIN Fus_Conn_Comm_Po_status fccps on fccps.fccp_id = fccp.fccp_id and fccps.fccps_status = 'P'
            join (select min(fccpf.fccpf_id) as fccpfs_id,fccps.fccps_id,fccpf.fccp_id from fus_conn_comm_po_flow fccpf 
            join fus_conn_comm_po_status fccps on fccps.fccps_id= fccpf.fccps_id and fccps.fccps_status = 'P'
            where fccpf.fccps_status is null group by fccpf.fccp_id,fccps.fccps_id) fccpfa on fccps.fccps_id = fccpfa.fccps_id
            join  fus_conn_comm_po_flow fccpfs on fccpfs.fccpf_id = fccpfa.fccpfs_id                
            where fccp.fccp_status='P' and fccp.fccp_id = '$FCCP_ID'";
        $Data = $this->execute($query);
        return isset($Data[0]["FCAL_ID"])?$Data[0]["FCAL_ID"]:"";
    }
    function CheckFlowStatus($FCCP_ID) {
         $ApprovalCheck = "select fccp.fccp_id,fccps.fccps_id,fccpfs.fccpf_id,fccpfs.fcal_id,fccps.FCCPS_NO_APPROVED,fccps.FCCPS_NO_APPROVAL from  fus_conn_comm_po fccp            
            JOIN Fus_Conn_Comm_Po_status fccps on fccps.fccp_id = fccp.fccp_id and fccps.fccps_status = 'P'
            join (select min(fccpf.fccpf_id) as fccpfs_id,fccps.fccps_id,fccpf.fccp_id from fus_conn_comm_po_flow fccpf 
            join fus_conn_comm_po_status fccps on fccps.fccps_id= fccpf.fccps_id and fccps.fccps_status = 'P'
            where fccpf.fccps_status is null group by fccpf.fccp_id,fccps.fccps_id) fccpfa on fccps.fccps_id = fccpfa.fccps_id
            join  fus_conn_comm_po_flow fccpfs on fccpfs.fccpf_id = fccpfa.fccpfs_id
            join fus_conn_approver fca on fca.fcal_id = fccpfs.fcal_id     
            where 
            fca.fca_approver = '" . $this->User_Session->UserLogin . "' and fccp.fccp_id = '$FCCP_ID' and fccp.fccp_status='P'";
        $Data = $this->execute($ApprovalCheck);
        return $Data;
    }

    function RejectPoFLow() {
        $FCCPLIST = GetRequest("FFCP_LIST", array());
        foreach ($FCCPLIST as $FCCP_ID) {
            $Data = $this->CheckFlowStatus($FCCP_ID);
            $Remarks = GetRequest("REMARKS[" . $FCCP_ID . "]");
            if (!empty($Data)) {
                $FCCPF_ID = isset($Data[0]["FCCPF_ID"]) ? $Data[0]["FCCPF_ID"] : "";
                $FCCPS_ID = isset($Data[0]["FCCPS_ID"]) ? $Data[0]["FCCPS_ID"] : "";
                $FCAL_ID = isset($Data[0]["FCAL_ID"]) ? $Data[0]["FCAL_ID"] : "";
                if ($FCCPF_ID != "" && $FCCPS_ID != "") {
                    $FCCPF_ARRAY = array();
                    $FCCPF_ARRAY["FCCPF_APPROVED_BY"] = $this->User_Session->UserLogin;
                    $FCCPF_ARRAY["FCCPF_APPROVED_ON"] = $this->FCCPF->sysDate();
                    $FCCPF_ARRAY["FCCPS_STATUS"] = 'N';
                    $FCCPF_ARRAY["FCCPS_ID"] = $FCCPS_ID;
                    $FCCPF_ARRAY["FCCP_ID"] = $FCCP_ID;
                    $FCCPF_ARRAY["FCAL_ID"] = $FCAL_ID;
                    $FCCPF_ARRAY["FCCPF_REMARKS"] = $Remarks;
                    $this->FCCPF->UpdateRecord($FCCPF_ARRAY, $FCCPF_ARRAY, "FCCPF_ID='" . $FCCPF_ID . "'");
                    $this->execute("update fus_conn_comm_po_status set FCCPS_STATUS = 'R' where fccps_id='" . $FCCPS_ID . "'");
                    //$this->execute("update fus_conn_comm_po set FCCP_STATUS='R' where FCCP_ID = '".$FCCP_ID."'");
                    $FCCP_ARRAY = array();
                    $FCCP_ARRAY["FCCP_STATUS"] = 'R';
                    $FCCP_ARRAY["FCCP_MODIFIED_ON"] = $this->FUS_CONN_COMM_PO->sysDate();
                    $FCCP_ARRAY["FCCP_MODIFIED_BY"] = $this->User_Session->UserLogin;
                    $this->FUS_CONN_COMM_PO->UpdateRecord($FCCP_ARRAY, $FCCP_ARRAY, "FCCP_ID='" . $FCCP_ID . "'");
                    $this->UpdateHistory($FCCP_ID, "Rejected :", $Remarks);
                    $this->PostPOEmail($FCCP_ID, 5, $Remarks, "ME", "PO Rejected ");
                }
            }
        }
    }

    function GetPoList($FCCP_ID) {
        $TotalResult = array();
        if ($FCCP_ID != "") {
            $POLIST = $this->FUS_CONN_COMM_PO->SelectRows("", "fccp_id='" . $FCCP_ID . "'");
            if (!empty($POLIST)) {
                
				$Vendor_ID = $POLIST[0]['VENDOR_ID'];
                $Address_Code = $POLIST[0]['VENDOR_ADDRESS_CODE'];
				$site_Code = $POLIST[0]['VENDOR_SITE_ID']; 
                $TotalResult["VendorLIST"] = $this->getvendorlist("", $Vendor_ID);
                $TotalResult["AddressCode"] = $this->getvendoraddressCode($Vendor_ID);
                $TotalResult["SiteCode"] = $this->getvendorsitelist($Vendor_ID);
                //$TotalResult["Address"] = $this->getvendor_address($Vendor_ID, $site_Code);
				$TotalResult["Address"] = $this->getvendoraddress($Vendor_ID, $Address_Code);
                $organizationID = $POLIST[0]['ORGANIZATION_ID'];
                $TotalResult["LinkType"] = $this->getlinktype($organizationID);
                $SHIP_TO_LOCATION_CODE = $POLIST[0]['SHIP_TO_LOCATION_CODE'];
                $TotalResult["ShipToLocation"] = $this->get_requester_location($SHIP_TO_LOCATION_CODE);
                $REQUESTER_LOCATION_CODE = $POLIST[0]['REQUESTER_LOCATION_CODE'];
                $TotalResult["RequesterLocation"] = $this->get_requester_location($REQUESTER_LOCATION_CODE);
                $TotalResult["POLIST"] = $POLIST[0];
				$TotalResult["POLIST_CHILD"] = $POLIST_CHILD;
				$TotalResult["POLIST_CHILD_ARC"] = $this->getChildValues("ARC",$FCCP_ID);
				$TotalResult["POLIST_CHILD_ONT"] = $this->getChildValues("ONT",$FCCP_ID);
				$TotalResult["POLIST_CHILD_HWC"] = $this->getChildValues("HWC",$FCCP_ID);
            }
        }
        return $TotalResult;
    }
    function GetUomDetails()
    { 
        $Result = array(); 
        $query = "Select * from apps.SIFY_LM_LASTMILE_TYPE_UOM_V@link2custom order by LM ASC";
        $data = $this->execute($query);
        foreach($data as $List)  
        {
            $Result[$List["LM"]][]=$List["LM_UOM"];
        }
        return $Result;
    }
    function Additional_PO_Request()
    {
        $FCPI = HttpRequest::GetRequestParm("APPList");
        $FORM = HttpRequest::GetRequestParm("form");
        $Remarks = HttpRequest::GetRequestParm("REMARKS");
        $FCCP_IDs = HttpRequest::GetRequestParm("PO_LIST");
        $FCPR_obj = new FUS_CONN_PO_REQUEST();
        foreach ($FCPI as $FCPI_ID) {
            $FCPR = array();
            $FCPR["FCPR_APPROVED_BY"] = $this->User_Session->UserLogin;
            $FCPR["FCPR_APPROVED_ON"] = $FCPR_obj->sysDate();
            $Rem = $Remarks[$FCPI_ID];
            $FCPR["FCPR_APPRVED_REMARKS"] = $Rem; 
            $FCPR_ID = $FCPI_ID;
            $SENT ="";
            if ($FORM == "Approve") {
                $FCPR["FCPR_STATUS"] = 'Y';
                $Status = "Additional PO Request Approved ";
                                 
            } else {
                $FCPR["FCPR_STATUS"] = 'R';
                $Status = "Additional PO Request Rejected ";
            } 
            $FCCP_DETAILS = $FCPR_obj->SelectRows("", "FCPR_ID='" . $FCPR_ID . "'");
            $Creator = isset($FCCP_DETAILS[0]["FCPR_CREATED_ON"]) ? isset($FCCP_DETAILS[0]["FCPR_CREATED_ON"]) : "";
            $Link_id = isset($FCCP_DETAILS[0]["FCPR_LINK_ID"]) ? isset($FCCP_DETAILS[0]["FCPR_LINK_ID"]) : "";
            $FCI_ID = isset($FCCP_DETAILS[0]["FCI_ID"]) ? isset($FCCP_DETAILS[0]["FCI_ID"]) : "";
            $TYPE = isset($FCCP_DETAILS[0]["FCPR_TYPE"]) ? isset($FCCP_DETAILS[0]["FCPR_TYPE"]) : "";
            $FCPR_obj->UpdateRecord($FCPR,$FCPR,"FCPR_ID='" . $FCPR_ID . "'");               
            $this->AdditionalPOEmail($Link_id,$FCI_ID, $TYPE, $Rem, $Creator , $Status) ;
        }
    }
    function PO_Cancel_FLOW1() {
        $FCPI = HttpRequest::GetRequestParm("APPList");
        $FORM = HttpRequest::GetRequestParm("form");
        $Remarks = HttpRequest::GetRequestParm("REMARKS");
        $FCCP_IDs = HttpRequest::GetRequestParm("PO_LIST");
        $FCPC_obj = new FUS_CONN_PO_CANCEL();
        foreach ($FCPI as $FCPI_ID) {
            $FCPC = array();
            $FCPC["FCPC_APP_LEV1_BY"] = $this->User_Session->UserId;
            $FCPC["FCPC_APP_LEV1_ON"] = $FCPC_obj->sysDate();
            $Rem = $Remarks[$FCPI_ID];
            $FCPC["FCPC_APP_LEV1_REMARKS"] = $Rem;
            $FCCP_ID = $FCCP_IDs[$FCPI_ID];
            $SENT ="";
            if ($FORM == "Approve") {
                $FCPC["FCPC_STATUS"] = 'Y';
                $Status = "PO Cancellation request Approved By level 2: " . $Remarks[$FCPI_ID];
                $FCCP_DETAILS = $this->FUS_CONN_COMM_PO->SelectRows("PO_CREATION_FLAG,PO_NUMBER", "Fccp_id='" . $FCCP_ID . "' and PO_NUMBER is null");
                $PO_NUMBER = isset($FCCP_DETAILS[0]["PO_NUMBER"]) ? isset($FCCP_DETAILS[0]["PO_NUMBER"]) : "";
                //$PO_CREATION_FLAG = isset($FCCP_DETAILS[0]["PO_CREATION_FLAG"])?isset($FCCP_DETAILS[0]["PO_CREATION_FLAG"]):"";
                if ($PO_NUMBER != "") {
                    $FCPC_DETAILS = $FCPC_obj->SelectRows("fcpc_reason as REASON","FCPC_id='$FCPI_ID'");
                    $FCCP_DATA = array();
                    $FCCP_DATA["FCCP_STATUS"] = "C";
                    $FCCP_DATA["FCCP_CANCEL_REMARKS"] = isset($FCPC_DETAILS[0]["REASON"])?$FCPC_DETAILS[0]["REASON"]:"";
                    $this->FUS_CONN_COMM_PO->UpdateRecord($FCCP_DATA, $FCCP_DATA, "Fccp_id='" . $FCCP_ID . "'");
                    $SENT="siddhesh.naik";
                }
            } else {
                $FCPC["FCPC_STATUS"] = 'R';
                $Status = "PO Cancellation request Rejected By level 1: " . $Remarks[$FCPI_ID];
                $SENT="siddhesh.naik";
            }
            $FCPC_obj->UpdateRecord($FCPC, $FCPC, "FCPC_id='$FCPI_ID'");
            $this->UpdateHistory($FCCP_ID, $Status, $Remarks); 
            if($SENT !="")
            {
                $this->PostPOEmail($FCCP_ID, 6, $Status,$SENT,$Rem);
            }
        }
    }

    function PO_Cancel_FLOW2() {
        $FCPI = HttpRequest::GetRequestParm("APPList");
        $FORM = HttpRequest::GetRequestParm("form");
        $Remarks = HttpRequest::GetRequestParm("REMARKS");
        $FCCP_ID_VAL = HttpRequest::GetRequestParm("PO_LIST");
        $FCPC_obj = new FUS_CONN_PO_CANCEL(); 
        foreach ($FCPI as $FCPI_ID) { 
            $FCPC = array();
            $FCPC["FCPC_APP_LEV2_BY"] = $this->User_Session->UserId;
            $FCPC["FCPC_APP_LEV2_ON"] = $FCPC_obj->sysDate();
            $FCPC["FCPC_APP_LEV2_REMARKS"] = $Remarks[$FCPI_ID];            
            $FCCP_ID = $FCCP_ID_VAL[$FCPI_ID];
            $MailStatus = "Po Cancellation Approved";
            if ($FORM == "Approve") {  
                $FCPC["FCPC_STATUS"] = 'C';
                $Status = "PO Cancellation request Approved level 2: " . $Remarks[$FCPI_ID];
                $FCPC_DETAILS = $FCPC_obj->SelectRows("fcpc_reason as REASON","FCPC_id='$FCPI_ID'");
                $FCCP_DATA = array();
                $FCCP_DATA["FCCP_STATUS"] = "C";
                $FCCP_DATA["FCCP_CANCEL_REMARKS"] = isset($FCPC_DETAILS[0]["REASON"])?$FCPC_DETAILS[0]["REASON"]:"";
                $this->FUS_CONN_COMM_PO->UpdateRecord($FCCP_DATA, $FCCP_DATA, "Fccp_id='" . $FCCP_ID . "'");
            } else {
                $MailStatus = "Po Cancellation Rejected";
                $FCPC["FCPC_STATUS"] = 'R';
                $Status = "PO Cancellation request Rejected by level 2: " . $Remarks[$FCPI_ID];                
            }
            $SENT="siddhesh.naik";
            $Rem = $Remarks[$FCPI_ID];
            $FCPC_obj->UpdateRecord($FCPC, $FCPC, "FCPC_id='$FCPI_ID'");
            $this->UpdateHistory($FCCP_ID, $Status, $Rem);
            $this->PostPOEmail($FCCP_ID, 7, $Rem,$SENT,$MailStatus);
        }
    }
    function PO_DOC_FLOW()
    {
        $FCPI = HttpRequest::GetRequestParm("APPList");
        $FORM = HttpRequest::GetRequestParm("form");
        $Remarks = HttpRequest::GetRequestParm("REMARKS");
        $FCCP_ID_VAL = HttpRequest::GetRequestParm("PO_LIST");
        $FCDF_ID_VAL = HttpRequest::GetRequestParm("FCDF_ID");
        $FCPC_obj = new FUS_CONN_PO_CANCEL(); 
        foreach ($FCPI as $FCPI_ID) { 
            $FCDF_DATA = array();
            $FCPI_DATA = array();
            $FCDF = new FUS_CONN_DOC_FLOW();
            $FCDF_DATA["FCDF_UPDATED_BY"] = $this->User_Session->UserId;
            $FCDF_DATA["FCDF_UPDATED_ON"] = $FCPC_obj->sysDate();
            $FCDF_DATA["FCDF_REMARKS"] = $Remarks[$FCPI_ID];            
            $FCCP_ID = $FCCP_ID_VAL[$FCPI_ID];
            $MailStatus = "PO DOC Approved";
            if ($FORM == "Approve") {  
                $FCDF_DATA["FCDF_STATUS"] = 'Y';
                $Status = "PO DOC request Approved : " . $Remarks[$FCPI_ID];                
                $FCDF->UpdateRecord($FCDF_DATA, $FCDF_DATA, "FCDF_ID='" . $FCDF_ID_VAL[$FCPI_ID] . "'");
                $TotalData = $FCDF->SelectRows("count(fcdf_id) as Total","FCPI_ID='" . $FCPI_ID . "' and FCDF_STATUS is null ");
                $Total = isset($TotalData[0]["TOTAL"])?$TotalData[0]["TOTAL"]:0;
                if($Total == 0)
                {
                    $FCPI_DATA["FCPI_STATUS"] = "P";
                    $this->FCPI->UpdateRecord($FCPI_DATA, $FCPI_DATA, "FCPI_ID='" . $FCPI_ID . "'");
                } 
            } else {
                $FCDF_DATA["FCDF_STATUS"] = 'Y';
                $Status = "PO DOC request Rejected : " . $Remarks[$FCPI_ID];                
                $FCDF->UpdateRecord($FCDF_DATA, $FCDF_DATA, "FCDF_ID='" . $FCDF_ID_VAL[$FCPI_ID] . "'");
                $FCPI_DATA["FCPI_STATUS"] = "R";
                $this->FCPI->UpdateRecord($FCPI_DATA, $FCPI_DATA, "FCPI_ID='" . $FCPI_ID . "'");                
            }  
            $this->UpdateHistory($FCCP_ID, $Status, $Remarks[$FCPI_ID]); 
        }
    }

    function PO_IR_FLOW() {
        $FCPI = HttpRequest::GetRequestParm("APPList");
        $FORM = HttpRequest::GetRequestParm("form");
        $Remarks = HttpRequest::GetRequestParm("REMARKS");
        $FCCP_ID = HttpRequest::GetRequestParm("PO_LIST");
        foreach ($FCPI as $FCPI_ID) {
            $this->FCPI->FCPI_ID = $FCPI_ID;
            $this->FCPI->FCPI_APPROVED_ON = $this->FCPI->sysDate();
            $this->FCPI->FCPI_APPROVED_BY = $this->User_Session->UserLogin;
            $Remarks = isset($Remarks[$FCPI_ID]) ? $Remarks[$FCPI_ID] : "";
            $this->FCPI->FCPI_APPROVED_REMARKS = $Remarks;
            $FCCP_Id = isset($FCCP_ID[$FCPI_ID]) ? $FCCP_ID[$FCPI_ID] : "";
            $Status = "Apprved :";
            if ($FORM == "Approve") {
                $this->FCPI->FCPI_STATUS = 'Y';
                $Status = "IR AND COMMISSION DATE HAS BEEN APPROVED.";
                $this->Updatesurrender($FCCP_Id,$FCPI_ID);
            } else {
                $this->FCPI->FCPI_STATUS = 'R';
                $Status = "IR AND COMMISSION DATE HAS BEEN REJECTED.";
                $Status = "Rejected :";
            }
            $this->FCPI->Update();
            $SENT="en.bwcomm";
            $this->UpdateHistory($FCCP_Id, $Status, $Remarks);
            $this->PostPOEmail($FCCP_ID, 12, $Rem,$SENT,$MailStatus);
        }
    }

    function SchedulApprove() {
        $FCPS = new FUS_CONN_PO_SCHEDULE();
    }
    function GetCustomerLocation()
    {
        $Record = array();
        $Details = $this->execute("select * from sify_lm_locations_cpm_v");
        foreach($Details as $data)
        {
            $Record[] = $data["LOCATIONS"];
        }
        return $Record;
    }
    function GetLastMileType()
    {
        $Record = array();
        $Details = $this->execute("select * from apps.sify_lm_lastmile_type_v@link2custom");
        foreach($Details as $data)
        {
            $Record[] = $data["LASTMILE_TYPE"];
        }
        return $Record;
    }
    function GetTermsFileds($Lm_type = "") {
        $Data = array();
        $Data["Terms_Payment_Terms"] = array("Quraterly", "Annually");
        $Data["Terms_Contract_Terms"] = array("Not Applicable","Zero Years","6 Months", "1 Years", "2 Years", "3 Years", "4 Years", "5 Years", "6 Years", "7 Years", "8 Years", "9 Years", "10 Years");
        if($Lm_type ==CUST_NO)//R12
        {
            $Data["DefaultLocation"] = array("LOCATION_ID" => "753832", "LOCATION_CODE" => "DOP-CHENNAI _TDL", "INVENTORY_ORGANIZATION_ID" => "109", "ORGANIZATION_CODE" => "DOP");
        }else
        {
            $Data["DefaultLocation"] = array("LOCATION_ID" => "798343", "LOCATION_CODE" => "STS-CHENNAI _TDL", "INVENTORY_ORGANIZATION_ID" => "109", "ORGANIZATION_CODE" => "STS");
        }        
        return $Data;
    }

    function PostPOEmail($FCCP_ID, $Status_Code, $Remrks = "", $SentTo = "", $sub = "") {
        $objMail = new Mail();
        if (trim($FCCP_ID) != '') {
            
            $FCCP_Info = new FUS_CONN_COMM_PO($FCCP_ID);
            $connObjView = new FUS_CONN_IMPL_PMO(trim($FCCP_Info->FCI_ID));
            $ConnObject = $connObjView->VIEW_RESULT($connObjView->FCI_LINKID, $connObjView->FCI_HEADER_ID);
            $usersession = HttpRequest::GetSessionParm('USER_SESSION');

            $dear = "Team";
            $mail_subject = $sub . " || PO Details: [" . $ConnObject->CUSTOMER_NAME . "] - " . $ConnObject->SITECODE . " - " . $ConnObject->LINK_ID . " - " . $ConnObject->ACTIVITY . " - " . $ConnObject->LINK_LAST_MILE;
           
            $mail_body =  ' <br /><br /><table style="font-size:9pt;font-family:Arial,Verdana;border:1px solid #cccccc;color:#333333;" cellpadding="2" width="85%" cellspacing="2" border="0">';
            if(trim($sub) != ''){
                $mail_body .= '<tr><th style="background-color: #606A74; color: #fff; font-weight: bold;" colspan="4">
                                ' .$sub . '
                             </th></tr>';
            }
            $x = 0;
            if(trim($FCCP_Info->VENDOR_NAME) != ''){
                $style = ($x % 2) ? "style='background-color:#DDDDDD;'" : " style='background-color:#E4F7BD;'";
                $mail_body .= "<tr  $style><td><b>Vendor Name </b></td><td>" . $FCCP_Info->VENDOR_NAME  . '</td></tr>';
                $x++;
            }
            if(trim($FCCP_Info->PO_NUMBER) != ''){
                $style = ($x % 2) ? "style='background-color:#DDDDDD;'" : " style='background-color:#E4F7BD;'";
                $mail_body .= "<tr  $style><td><b>PO Number</b></td><td>" . $FCCP_Info->PO_NUMBER  . '</td></tr>';
                $x++;
            }
            if(trim($FCCP_Info->PO_DATE) != ''){
                $style = ($x % 2) ? "style='background-color:#DDDDDD;'" : " style='background-color:#E4F7BD;'";
                $mail_body .= "<tr  $style><td><b>PO Date</b></td><td>" . $FCCP_Info->PO_DATE  . '</td></tr>';
                $x++;
            }
            if(trim($FCCP_Info->CLM_ID) != ''){
                $style = ($x % 2) ? "style='background-color:#DDDDDD;'" : " style='background-color:#E4F7BD;'";
                $mail_body .= "<tr  $style><td><b>CLM ID</b></td><td>" . $FCCP_Info->CLM_ID  . '</td></tr>';
                $x++;
            }
            if(trim($Remrks) != ''){
                $style = ($x % 2) ? "style='background-color:#DDDDDD;'" : " style='background-color:#E4F7BD;'";
                $mail_body .= "<tr  $style><td><b>Remarks</b></td><td>" . oracleRemoveSlashes($Remrks) . '</td></tr>';
                $x++;
            }
            if(trim($SentTo) == 'ME'){
                $SentTo = $FCCP_Info->FCCP_CREATED_BY;
            }
            $mail_body .= '</table><br /><br />';
            
            ###################################################################
            $objMail->SendPOMail($SentTo, '', $mail_subject, trim($mail_body), array(), "", '', '', 1, $ConnObject, $dear, $usersession->UserName);
            ###################################################################
        }
    }
    function AdditionalPOEmail($Link_ID,$FCI_ID, $Type, $Remrks = "", $SentTo = "", $sub = "") {
        $objMail = new Mail();
        if (trim($FCCP_ID) != '') {
            
           // $FCCP_Info = new FUS_CONN_COMM_PO($FCCP_ID);
            $connObjView = new FUS_CONN_IMPL_PMO(trim($FCI_ID));
            $ConnObject = $connObjView->VIEW_RESULT($connObjView->FCI_LINKID, $connObjView->FCI_HEADER_ID);
            $usersession = HttpRequest::GetSessionParm('USER_SESSION');

            $dear = "Team";
            $mail_subject = $sub . " || Additional PO Details: [" . $ConnObject->CUSTOMER_NAME . "] - " . $ConnObject->SITECODE . " - " . $ConnObject->LINK_ID . " - " . $ConnObject->ACTIVITY . " - " . $ConnObject->LINK_LAST_MILE;
           
            $mail_body =  ' <br /><br /><table style="font-size:9pt;font-family:Arial,Verdana;border:1px solid #cccccc;color:#333333;" cellpadding="2" width="85%" cellspacing="2" border="0">';
            if(trim($sub) != ''){
                $mail_body .= '<tr><th style="background-color: #606A74; color: #fff; font-weight: bold;" colspan="4">
                                ' .$sub . '
                             </th></tr>';
            }
            $x = 0;
            if(trim($Link_ID) != ''){
                $style = ($x % 2) ? "style='background-color:#DDDDDD;'" : " style='background-color:#E4F7BD;'";
                $mail_body .= "<tr  $style><td><b>Link Id</b></td><td>" .$Link_ID . '</td></tr>';
                $x++;
            }
            if(trim($Type) != ''){
                $style = ($x % 2) ? "style='background-color:#DDDDDD;'" : " style='background-color:#E4F7BD;'";
                $mail_body .= "<tr  $style><td><b>Request For</b></td><td>" . $Type  . '</td></tr>';
                $x++;
            }
            if(trim($Link_ID) != ''){
                $style = ($x % 2) ? "style='background-color:#DDDDDD;'" : " style='background-color:#E4F7BD;'";
                $mail_body .= "<tr  $style><td><b>Request Date</b></td><td>" . date("d-M-Y",time())  . '</td></tr>';
                $x++;
            }
            if(trim($Remrks) != ''){
                $style = ($x % 2) ? "style='background-color:#DDDDDD;'" : " style='background-color:#E4F7BD;'";
                $mail_body .= "<tr  $style><td><b>Remarks</b></td><td>" . $Remrks  . '</td></tr>';
                $x++;
            } 
            $mail_body .= '</table><br /><br />';
            
            ###################################################################
            $objMail->SendPOMail($SentTo, '', $mail_subject, trim($mail_body), array(), "", '', '', 1, $ConnObject, $dear, $usersession->UserName);
            ###################################################################
        }
    }
    var $email_config = array(
        'code_from' => array(
            3 => 'PO Raised by RSDE',
            4 => 'PO Accepted by commerical',
            5 => 'PO Rejected by commercial',
            6 => 'PO Accept/Reject by level-1',
            7 => 'PO Accept/Reject by level-2',
            8 => 'PO Commercial invoice request submission',
            9 => 'PO Cancel request submission',
            10 => 'PO IR and Commission date entered',
            11 => 'PO IR and Commission date Re submitted',
            12 => 'PO IR and Commission date Rejected Commercial',
        ),
        'commercial' => array(),
    );
    function GetinvoiceType()
    {
        return array("Invoice","Credit Note");
    }
    function GetTaxList()
    {
		//and  tax_id in ('22116','17426','27766','10876','28696','29416','31042','31818','13862','30234')
        //$Tax_query = "select tax_name, tax_type, tax_id,tax_rate from apps.sify_taxes_view@link2custom where org_id = 2 order by tax_name";
		$Tax_query = "select tax_name, tax_type, tax_id,tax_rate from APPS.SIFY_TAX_VIEW_V@link2custom /*where org_id = 101 */order by tax_name";
        return $Tax_Data = DB::ExecuteQuery($Tax_query);
        //return array(0=>array("TAX_NAME"=>"ST-12.36%","TAX_TYPE"=>"Service Tax", "TAX_ID"=>"10262","TAX_RATE"=>"12.36"),
           // 1=>array("TAX_NAME"=>"V5N","TAX_TYPE"=>"VAT", "TAX_ID"=>"10876","TAX_RATE"=>"5"));
    }
    function AddtionalPoType()
    {
        $Types = array("Ring Path","Colo","Cross Connect","Upgrade","Downgrade","Shift");
        return $Types;
    }
    function GetPOListId($link_id="")
    {
        $data = array(); 
        $data[] = array("FCCP_ID"=>"New","PO"=>"New PO");
        $data[] = array("FCCP_ID"=>"NO","PO"=>"NO PO");
        if($link_id !="")
        {
            $PO_Query = "select FCCP_ID,Concat(fccp_CLM_ID ,concat(' (PO NUMBER: ', concat(s.po_number,')'))) as PO from fus_conn_comm_po s where s.fccp_status in ('Y','R') and fccp_link_id = '$link_id'";
             $Results = DB::ExecuteQuery($PO_Query);   
             if(!empty($Results))
             {
                 return $Results;
             }else
             {
                 return $data;
             }
            /*$data= array();
            foreach($Results as $Ds)
            {
                $data[$Ds["FCCP_CLM_ID"]] = $Ds["PO"];
            }
            return $data;*/
        }else
        {
            return $data;
        }
    }
    function Podetails($FCCP_ID="")
    {
        if($FCCP_ID !="")
        {
            $PO_Data = $this->FUS_CONN_COMM_PO->SelectRows("","fccp_id='$FCCP_ID'");
        }
    }
    function Updatesurrender($fccp_id,$FCPI_ID)
    {
        if($fccp_id != "")
        {
            $FCPAC = new FUS_CONN_PO_AUTO_CLOSE();
            $DataList = $FCPAC->SelectRows("fccp_id,FCCP_REF_ID","fccp_id='".$fccp_id."'");
            $FCCP_REF_ID = isset($DataList[0]["FCCP_REF_ID"])?$DataList[0]["FCCP_REF_ID"]:"";
            if(!empty($DataList))
            {
                $FCAPC_Array["FCPAC_STATUS"] = "Y";
                $FCAPC_Array["FCPAC_UPDATED_BY"] = $this->User_Session->UserLogin;
                $FCAPC_Array["FCPAC_UPDATED_ON"] = $FCPAC->sysDate();
                $FCAPC_Array["FCPAC_CLOSED_BY"] = $this->User_Session->UserLogin;
                $FCAPC_Array["FCPAC_CLOSED_ON"] = $FCPAC->sysDate();
                $FCPAC->UpdateRecord($FCAPC_Array,$FCAPC_Array,"fccp_id='".$fccp_id."'");
                $FCPI = new FUS_CONN_PO_IR();
                $FCPI_record = $FCPI->SelectRows("FCPI_COMMISION_DATE","FCPI_ID='$FCPI_ID'"); 
                $IR_Date = isset($FCPI_record[0]["FCPI_COMMISION_DATE"])?$FCPI_record[0]["FCPI_COMMISION_DATE"]:"";
                if($IR_Date != "")
                {
                    $FCPLS = new FUS_CON_PO_LINK_SURREN();
                    $FCPLS_DATA  = $FCPLS->SelectRows("","FCCP_ID ='$FCCP_REF_ID' and FCPLS_ACTIVE_STATUS ='Y'");
                    print_pre($FCPLS_DATA);
                    if(empty($FCPLS_DATA))
                    {
                        $FCPLS->FCPLS_ACTIVE_STATUS = 'Y';
                        $FCPLS->FCCP_ID = $FCCP_REF_ID; 
                        $FCPLS->FCPLS_REMARKS = "This PO surrendered automatically.";
                        $FCPLS->FCPLS_SURRENDER_DATE = DateFormat(str_replace('/', '-', $IR_Date));
                        $FCPLS->FCPLS_CREATE_ON = $FCPLS->sysDate();
                        $FCPLS->FCPLS_CRETED_BY = $usersession->UserLogin;
                        $FCPLS->FCPLS_UPDATED_ON = $FCPLS->sysDate();
                        $FCPLS->FCPLS_UPDATED_BY = $usersession->UserLogin;                 
                        $FCPLS->insert();
                    }
                }
            } 
        }        
    }
    function AddPOAutoClose($fccp_id,$Ref_id)
    {
        if($Ref_id !="NO" && $Ref_id !="New" && $Ref_id !="")
        {
            $FCPAC = new FUS_CONN_PO_AUTO_CLOSE();
            $FCPAC_record = $FCPAC->SelectRows("count(1) as Total ","fccp_id='$fccp_id'" ) ;
            $total = isset($FCPAC_record[0]["TOTAL"])?$FCPAC_record[0]["TOTAL"]:0;
            $FCAPC_Array = array();
            if($total == 0 || $total == "")
            {
                $FCPAC->FCCP_ID = $fccp_id;
                $FCPAC->FCCP_REF_ID = $Ref_id;
                $FCPAC->FCPAC_CREATED_BY = $this->User_Session->UserLogin;
                $FCPAC->FCPAC_CREATE_ON = $FCPAC->sysDate();
                $FCPAC->FCPAC_STATUS = 'P';
                $FCPAC->FCPAC_UPDATED_BY = $this->User_Session->UserLogin;
                $FCPAC->FCPAC_UPDATED_ON= $FCPAC->sysDate();
                $FCPAC->insert();
            }else
            {
                $FCAPC_Array["FCCP_ID"] = $fccp_id;
                $FCAPC_Array["FCCP_REF_ID"] = $Ref_id;
                $FCAPC_Array["FCPAC_STATUS"] = "P";
                $FCAPC_Array["FCPAC_UPDATED_BY"] = $this->User_Session->UserLogin;
                $FCAPC_Array["FCPAC_UPDATED_ON"] = $FCPAC->sysDate();
                $FCPAC->UpdateRecord($FCAPC_Array,$FCAPC_Array,"FCCP_ID='".$fccp_id."'"); 
            }
        }
    }
    function PO_Cancel_Commercial()
    {
        $FCPI = HttpRequest::GetRequestParm("APPList");
        $FORM = HttpRequest::GetRequestParm("form");
        $Remarks = HttpRequest::GetRequestParm("REMARKS");
        $FCCP_IDs = HttpRequest::GetRequestParm("PO_LIST"); 
        $FCPC_obj = new FUS_CONN_PO_CANCEL();
        foreach ($FCPI as $FCPI_ID) {
            $FCPC = array();
            $FCPC_obj->FCCP_ID = $FCPI_ID;
            $FCPC_obj->FCPC_CREATED_BY = $this->User_Session->UserLogin;
            $FCPC_obj->FCPC_APP_LEV1_BY = $this->User_Session->UserLogin;
            $FCPC_obj->FCPC_APP_LEV1_ON  = $FCPC_obj->sysDate();
            $FCPC_obj->FCPC_CREATED_ON  = $FCPC_obj->sysDate();
            $FCPC_obj->FCPC_STATUS  = "Y";
            $FCPC_obj->FCPC_APP_LEV1_REMARKS  = $Remarks[$FCPI_ID];
            $FCPC_obj->FCPC_REASON  = $Remarks[$FCPI_ID];
            $FCPC_obj->Insert();             
            $FCCP_DATA = array();
            $FCCP_DATA["FCCP_STATUS"] = "C";
            $FCCP_DATA["FCCP_CANCEL_REMARKS"] = isset($Remarks[$FCPI_ID])?$Remarks[$FCPI_ID]:"";
            $this->FUS_CONN_COMM_PO->UpdateRecord($FCCP_DATA, $FCCP_DATA, "Fccp_id='" . $FCPI_ID . "'");
            $Status = "PO cancelled by Commercial".$Remarks[$FCPI_ID];                 
            $this->UpdateHistory($FCPI_ID, $Status, $Remarks);             
        }
    }
	function CLPOC_Cancel_Commercial()
    {
        $FCPI = HttpRequest::GetRequestParm("APPList");
        $FORM = HttpRequest::GetRequestParm("form");
        $Remarks = HttpRequest::GetRequestParm("REMARKS");
        $FCCP_IDs = HttpRequest::GetRequestParm("PO_LIST"); 
        $FCPC_obj = new FUS_CONN_PO_CANCEL();
        foreach ($FCPI as $FCPI_ID) {
            $FCPC = array();
            $FCPC_obj->FCCP_ID = $FCPI_ID;
            $FCPC_obj->FCPC_CREATED_BY = $this->User_Session->UserLogin;
            $FCPC_obj->FCPC_APP_LEV1_BY = $this->User_Session->UserLogin;
            $FCPC_obj->FCPC_APP_LEV1_ON  = $FCPC_obj->sysDate();
            $FCPC_obj->FCPC_CREATED_ON  = $FCPC_obj->sysDate();
            $FCPC_obj->FCPC_STATUS  = "Y";
            $FCPC_obj->FCPC_APP_LEV1_REMARKS  = $Remarks[$FCPI_ID];
            $FCPC_obj->FCPC_REASON  = $Remarks[$FCPI_ID];
            $FCPC_obj->Insert();             
            $FCCP_DATA = array();
            $FCCP_DATA["FCCP_STATUS"] = "C";
            $FCCP_DATA["FCCP_CANCEL_REMARKS"] = isset($Remarks[$FCPI_ID])?$Remarks[$FCPI_ID]:"";
            $this->FUS_CONN_COMM_PO->UpdateRecord($FCCP_DATA, $FCCP_DATA, "Fccp_id='" . $FCPI_ID . "'");
            $Status = "CLPOC cancelled by Commercial".$Remarks[$FCPI_ID];                 
            $this->UpdateHistory($FCPI_ID, $Status, $Remarks);             
        }
    }
}