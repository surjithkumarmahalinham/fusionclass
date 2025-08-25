<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : Balaji.K
# DATE		   : TUESDAY, JAN 28 2014
# DESCRIPTION  : FUS_CONN_NMS_IMPL CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");

class FUS_CONN_NMS_IMPL extends DBObject
{
	public $FCNI_ID;
	public $FCNI_LINK_ID;
	public $FCNI_FLOW_STATUS;
	public $FCNI_GNOC_HEAD_UPDATED_ON;
	public $FCNI_GNOC_HEAD_UPDATED_BY;
	public $FCNI_GNOC_HEAD_REMARKS;
	public $FCNI_GNOC_HEAD_CREATED_ON;
	public $FCNI_GNOC_HEAD_CREATED_BY;
	public $FCNI_STATUS;
	public $FCNI_ENG_UPDATED_ON;
	public $FCNI_ENG_UPDATED_BY;
	public $FCNI_ENG_CREATED_ON;
	public $FCNI_ENG_CREATED_BY;
	public $FCNI_BRANCH_CONTACT_NO;
	public $FCNI_ACCOUNT_MGR_CONTACT;
	public $FCNI_ACCOUNT_MANAGER;
	public $FCNI_PO_DATE;
	public $FCNI_PASSWORD;
	public $FCNI_ENABLE_PASSWORD;
	public $FCNI_USERNAME;
	public $FCNI_BANDWIDTH_TYPE;
	public $FCNI_BANDWIDTH;
	public $FCNI_TURN_UP_DATE;
	public $FCNI_ROUTER_INSTALL_DATE;
	public $FCNI_SIFY_SIDE_PE_INTERFACE;
	public $FCNI_SU_IP;
	public $FCNI_SIFY_SIDE_INTERFACE_IP;
	public $FCNI_LASTMILE;
	public $FCNI_ROUTER_AMC_STATUS;
	public $FCNI_ROUTER_SERIAL_NO;
	public $FCNI_ROUTER_MODEL;
	public $FCNI_ROUTER_MAKE;
	public $FCNI_LAN_IP;
	public $FCNI_WAN_IP;
	public $FCNI_ROUTER_WAN_INTERFACE;
	public $FCNI_HUB_SPOKE;
	public $FCNI_REGION;
	public $FCNI_STATE;
	public $FCNI_IMPL_ADDR;
	public $FCNI_MONITOR_TIME;
	public $FCNI_LOCATION;
	public $FCNI_SERVICE_TYPE;
	public $FCNI_LINK_TYPE;
	public $FCNI_FIRST_LEVEL_ESC;
	public $FCNI_FIRST_LEVEL_ESC_EMAIL;
	public $FCNI_FIRST_LEVEL_ESC_PHONE;
	public $FCNI_SECOND_LEVEL_ESC;
	public $FCNI_SECOND_LEVEL_ESC_EMAIL;
	public $FCNI_SECOND_LEVEL_ESC_PHONE;
	public $FCNI_THIRD_LEVEL_ESC;
	public $FCNI_THIRD_LEVEL_ESC_EMAIL;
	public $FCNI_THIRD_LEVEL_ESC_PHONE;
	public $FCNI_PURCHASE_ORDER_FNAME;
	public $FCNI_SOLUTION_DOC_FNAME;
	public $FCNI_NETWORK_DIAGRAM_FNAME;
	public $FCNI_BRANCH_NAME;
	public $FCNI_BRANCH_EMAIL;
	public $FCNI_ACCOUNT_MGR_EMAIL;
	public $FCNI_OSP_NAME;
	public $FCNI_OSP_CIR_ID;
	public $FCNI_SIFY_MGMT_IP;
	public $FCNI_AMC_DATE;
	public $FCNI_AMC_ESC_MOB1;
	public $FCNI_AMC_ESC_MOB2;
	public $FCNI_AMC_ESC_EMAIL1;
	public $FCNI_AMC_ESC_EMAIL2;
	public $FCNI_REMARKS;
	public $FCNI_AMC_VEND_NAME;
	public $FCNI_BU;
	public $FCNI_HUB;
	public $FCNI_MNGMT_LINK_INTR_NAME;
    public $FCNI_RSDE_NAME;
    public $FCNI_RSDM_REMARKS;
    public $FCNI_RSDM_CREATED_BY;
    public $FCNI_RSDM_CREATED_ON;
    public $FCNI_RSDM_MODIFIED_BY;
    public $FCNI_RSDM_MODIFIED_ON;
    public $FCNI_RSDM_NAME;
    public $FCNI_LICENSING_DETAIL_FEATURE;
    public $FCNI_PRODUCT_TYPE;
    public $FCNI_ZTP_SERVER_PRIMARY;
    public $FCNI_ZTP_SERVER_SECONDARY;
    public $FCNI_CONTROL_PRIMARY;
    public $FCNI_CONTROL_SECONDARY;
    public $FCNI_MANAGER_PRIMARY;
    public $FCNI_MANAGER_SECONDARY;
    public $FCNI_MANAGER_TERITARY;
    public $FCNI_ANALYTICS_PRIMARY;
    public $FCNI_ANALYTICS_SECONDARY;
    public $FCNI_LICENSING_THROUGHPUT;
	public $FCNI_ORDER_NO;
	public $FCNI_HEADER_ID;
	public $FCNI_LINE_ID;

	function __construct($FCNI_ID=null)
	{
		parent::DBObject("FUS_CONN_NMS_IMPL", array("FCNI_ID"));
		$result = null;
		if (null != $FCNI_ID)
		{
			$this->FCNI_ID = $FCNI_ID;
			$result = $this->Load($this->FCNI_ID);
		}

		return $result;
	}

	function Load($FCNI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FCNI_ID)))
		{
			$this->SetValuesToMembers($loadedcbcusers[0]);
			return true;
		}
		else
		{
			return false;
		}
	}

	function Insert()
	{
		$this->SetAllTableFields();
		$insertedId = 0;
		$success = $this->InsertRecord($this->GetValuesFromFields(), $insertedId);
		return array($success, $insertedId);
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FCNI_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FCNI_ID);

		return $result;
	}


	function Delete($FCNI_ID=null)
	{
		if (null != $FCNI_ID)
		{
			$result = $this->DeleteByPK(array($FCNI_ID),$rowsDeleted);


			if (!$result) return false;
			return $result;
		}
	}

	function SetValuesToMembers($fieldValuePair)
	{
		foreach($fieldValuePair as $key => $value)
		{
			$this->$key = $value;
		}
	}
	
	function LoadBYLinkID($FCNI_LINK_ID)
	{
		$query  = "SELECT * FROM FUS_CONN_NMS_IMPL WHERE FCNI_STATUS = 'Y' AND FCNI_LINK_ID = ". $FCNI_LINK_ID;
		$resSet = DB::ExecuteQuery($query);
		if (array_key_exists(0, $resSet))
		{
			$this->SetValuesToMembers($resSet[0]);
			return true;
		}
		else
		{
			return false;
		}
	}
	
	function loadDefaultLinkVal ($FCNI_LINK_ID,$FCNI_ORDER_NO) 
	{
		$order_no = "";
		if($FCNI_ORDER_NO != ""){
			$order_no = " AND FCNI_ORDER_NO = '".$FCNI_ORDER_NO."'";
		}
		
		$query  = "SELECT FCNI_ID, FCNI_LINK_ID, FCNI_LINK_TYPE, FCNI_SERVICE_TYPE, FCNI_LOCATION, FCNI_MONITOR_TIME, FCNI_IMPL_ADDR, FCNI_STATE, FCNI_REGION, FCNI_HUB_SPOKE, FCNI_ROUTER_WAN_INTERFACE, FCNI_WAN_IP, FCNI_LAN_IP, FCNI_ROUTER_MAKE, FCNI_ROUTER_MODEL, FCNI_ROUTER_SERIAL_NO, FCNI_ROUTER_AMC_STATUS, FCNI_LASTMILE, FCNI_SIFY_SIDE_INTERFACE_IP, FCNI_SU_IP, FCNI_SIFY_SIDE_PE_INTERFACE, TO_CHAR(FCNI_ROUTER_INSTALL_DATE, 'YYYY-MM-DD') AS FCNI_ROUTER_INSTALL_DATE, TO_CHAR(FCNI_TURN_UP_DATE, 'YYYY-MM-DD') AS FCNI_TURN_UP_DATE, FCNI_BANDWIDTH, FCNI_BANDWIDTH_TYPE, FCNI_USERNAME, FCNI_PASSWORD, TO_CHAR(FCNI_PO_DATE, 'YYYY-MM-DD') AS FCNI_PO_DATE,FCNI_OSP_NAME,FCNI_OSP_CIR_ID,FCNI_SIFY_MGMT_IP,TO_CHAR(FCNI_AMC_DATE, 'YYYY-MM-DD') AS FCNI_AMC_DATE,FCNI_AMC_ESC_MOB1,FCNI_AMC_ESC_MOB2,FCNI_AMC_ESC_EMAIL1,FCNI_AMC_ESC_EMAIL2,FCNI_REMARKS, FCNI_ACCOUNT_MANAGER, FCNI_ACCOUNT_MGR_CONTACT, FCNI_BRANCH_CONTACT_NO, FCNI_FIRST_LEVEL_ESC, FCNI_SECOND_LEVEL_ESC, FCNI_THIRD_LEVEL_ESC, FCNI_ENG_CREATED_BY, FCNI_ENG_CREATED_ON, FCNI_ENG_UPDATED_BY, FCNI_ENG_UPDATED_ON, FCNI_STATUS, FCNI_GNOC_HEAD_CREATED_BY, FCNI_GNOC_HEAD_CREATED_ON, FCNI_GNOC_HEAD_REMARKS, FCNI_GNOC_HEAD_UPDATED_BY, FCNI_GNOC_HEAD_UPDATED_ON, FCNI_FLOW_STATUS, FCNI_FIRST_LEVEL_ESC_EMAIL, FCNI_FIRST_LEVEL_ESC_PHONE, FCNI_SECOND_LEVEL_ESC_EMAIL, FCNI_SECOND_LEVEL_ESC_PHONE, FCNI_THIRD_LEVEL_ESC_EMAIL, FCNI_THIRD_LEVEL_ESC_PHONE, FCNI_PURCHASE_ORDER_FNAME, FCNI_SOLUTION_DOC_FNAME, FCNI_NETWORK_DIAGRAM_FNAME, FCNI_ENABLE_PASSWORD,FCNI_BRANCH_NAME, FCNI_BRANCH_EMAIL, FCNI_ACCOUNT_MGR_EMAIL,FCNI_BU,FCNI_HUB,FCNI_MNGMT_LINK_INTR_NAME FROM FUS_CONN_NMS_IMPL  WHERE FCNI_STATUS = 'Y' AND FCNI_LINK_ID = '". $FCNI_LINK_ID."' ".$order_no;
		$resSet = DB::ExecuteQuery($query);
		if (array_key_exists(0, $resSet))
		{
			$this->SetValuesToMembers($resSet[0]);
			return true;
		}
		else
		{
			//$query  = "SELECT '' AS FCNI_ID, N.LINK_ID AS FCNI_LINK_ID, N.LINK_TYPE AS FCNI_LINK_TYPE, N.ORDERED_ITEM AS FCNI_SERVICE_TYPE, N.CITY AS FCNI_LOCATION, '24*7' AS FCNI_MONITOR_TIME, N.CUSTOMER_ADDRESS AS FCNI_IMPL_ADDR, N.STATE AS FCNI_STATE, N.REGION_NAME AS FCNI_REGION, N.HUB_SPOKE_POINT AS FCNI_HUB_SPOKE, '' AS FCNI_ROUTER_WAN_INTERFACE, C.FCIC_WANIP AS FCNI_WAN_IP, C.FCIC_VLANID AS FCNI_LAN_IP, '' AS FCNI_ROUTER_MAKE, '' AS FCNI_ROUTER_MODEL, '' AS FCNI_ROUTER_SERIAL_NO, '' AS FCNI_ROUTER_AMC_STATUS, I.FCI_LINK_LAST_MILE AS FCNI_LASTMILE, '' AS FCNI_SIFY_SIDE_INTERFACE_IP, W.FCIW_SU_IP AS FCNI_SU_IP, C.FCIC_PE_IP AS FCNI_SIFY_SIDE_PE_INTERFACE, '' AS FCNI_ROUTER_INSTALL_DATE, '' AS FCNI_TURN_UP_DATE, '' AS FCNI_BANDWIDTH, '' AS FCNI_BANDWIDTH_TYPE, '' AS FCNI_USERNAME, '' AS FCNI_PASSWORD, N.PO_DATE AS FCNI_PO_DATE, '' AS FCNI_ACCOUNT_MANAGER, '' AS FCNI_ACCOUNT_MGR_CONTACT, '' AS FCNI_BRANCH_CONTACT_NO, '' AS FCNI_FIRST_LEVEL_ESC, '' AS FCNI_SECOND_LEVEL_ESC, '' AS FCNI_THIRD_LEVEL_ESC, '' AS FCNI_STATUS, '' AS FCNI_GNOC_HEAD_CREATED_BY, '' AS FCNI_GNOC_HEAD_CREATED_ON, '' AS FCNI_GNOC_HEAD_REMARKS, '' AS FCNI_GNOC_HEAD_UPDATED_BY, '' AS FCNI_GNOC_HEAD_UPDATED_ON, '' AS FCNI_FLOW_STATUS FROM FUS_LINK_NMS N JOIN FUS_CONN_IMPL I ON I.FCI_LINKID = N.LINK_ID AND I.FCI_HEADER_ID = N.HEADER_ID LEFT JOIN FUS_CONN_IMPL_WIRELESS W ON W.FCI_ID = I.FCI_ID LEFT JOIN FUS_CONN_IMPL_CPE C ON C.FCI_ID = I.FCI_ID WHERE I.FCI_ACTIVE_STATUS = 'Y' AND N.LINK_ID = '".$FCNI_LINK_ID."'";
			
			$query  = "SELECT '' AS FCNI_ID, FLC.LINK_ID AS FCNI_LINK_ID, FLC.LINK_TYPE AS FCNI_LINK_TYPE, FLC.ORDERED_ITEM AS FCNI_SERVICE_TYPE, FLC.CITY  AS FCNI_LOCATION, '24*7' AS FCNI_MONITOR_TIME, FLC.CUSTOMER_ADDRESS AS FCNI_IMPL_ADDR, '' AS FCNI_STATE, FLC.REGION_NAME AS FCNI_REGION, FLC.HUB_SPOKE_POINT AS FCNI_HUB_SPOKE, '' AS FCNI_ROUTER_WAN_INTERFACE, CPE.FCIC_WANIP AS FCNI_WAN_IP, (select rtrim(xmlagg(xmlelement(e, FCLM_LAN_IP || ','))                     .extract('//text()'),',') AS LANIP   from FUS_CONN_LANIP_MAS LANIP WHERE LANIP.FCIC_ID = CPE.FCIC_ID GROUP BY LANIP.FCIC_ID) AS FCNI_LAN_IP, '' AS FCNI_ROUTER_MAKE, '' AS FCNI_ROUTER_MODEL, '' AS FCNI_ROUTER_SERIAL_NO, '' AS FCNI_ROUTER_AMC_STATUS, FLC.LINK_LAST_MILE AS FCNI_LASTMILE, '' AS FCNI_SIFY_SIDE_INTERFACE_IP, WSG.FCIW_SU_IP AS FCNI_SU_IP, CPE.FCIC_PE_IP AS FCNI_SIFY_SIDE_PE_INTERFACE, '' AS FCNI_ROUTER_INSTALL_DATE, TO_CHAR(IMPL.FCI_LINK_ACTIVE_DATE, 'YYYY-MM-DD') AS FCNI_TURN_UP_DATE, FLC.LINK_SPEED AS FCNI_BANDWIDTH, INITCAP(FLC.LINK_SPEED_UNIT) AS FCNI_BANDWIDTH_TYPE, '' AS FCNI_USERNAME, '' AS FCNI_PASSWORD, TO_CHAR(TO_DATE(FLC.PO_DATE), 'YYYY-MM-DD') AS FCNI_PO_DATE, '' AS FCNI_ACCOUNT_MANAGER, '' AS FCNI_ACCOUNT_MGR_CONTACT, '' AS FCNI_BRANCH_CONTACT_NO, '' AS FCNI_FIRST_LEVEL_ESC, '' AS FCNI_SECOND_LEVEL_ESC, '' AS FCNI_THIRD_LEVEL_ESC, '' AS FCNI_STATUS, '' AS FCNI_GNOC_HEAD_CREATED_BY, '' AS FCNI_GNOC_HEAD_CREATED_ON, '' AS FCNI_GNOC_HEAD_REMARKS, '' AS FCNI_GNOC_HEAD_UPDATED_BY, '' AS FCNI_GNOC_HEAD_UPDATED_ON, '' AS FCNI_FLOW_STATUS, '' AS FCNI_FIRST_LEVEL_ESC_EMAIL, '' AS FCNI_FIRST_LEVEL_ESC_PHONE, '' AS FCNI_SECOND_LEVEL_ESC_EMAIL, '' AS FCNI_SECOND_LEVEL_ESC_PHONE, '' AS FCNI_THIRD_LEVEL_ESC_EMAIL, '' AS FCNI_THIRD_LEVEL_ESC_PHONE, '' AS FCNI_PURCHASE_ORDER_FNAME, '' AS FCNI_SOLUTION_DOC_FNAME, '' AS FCNI_NETWORK_DIAGRAM_FNAME, '' AS FCNI_ENABLE_PASSWORD FROM FUS_LINK_CONNECTIVITY FLC JOIN FUS_CONN_IMPL IMPL ON FLC.LINK_ID = IMPL.FCI_LINKID AND FLC.HEADER_ID = IMPL.FCI_HEADER_ID LEFT JOIN FUS_CONN_IMPL_WIRELESS WSG ON IMPL.FCI_ID = WSG.FCI_ID LEFT JOIN FUS_CONN_IMPL_CPE CPE ON IMPL.FCI_ID = CPE.FCI_ID WHERE IMPL.FCI_ACTIVE_STATUS = 'Y' AND FLC.LINK_ID = '".$FCNI_LINK_ID."'";
                        
			$resSet = DB::ExecuteQuery($query);
			if (array_key_exists(0, $resSet))
			{
				$this->SetValuesToMembers($resSet[0]);
				return true;
			}
			else
			{
				return false;
			}
		}
	}

	function SetAllTableFields()
	{
		if (null == $this->fieldsArray)
		{
			$this->fieldsArray = array( "FCNI_ID",
				"FCNI_LINK_ID",
				"FCNI_FLOW_STATUS",
				"FCNI_GNOC_HEAD_UPDATED_ON",
				"FCNI_GNOC_HEAD_UPDATED_BY",
				"FCNI_GNOC_HEAD_REMARKS",
				"FCNI_GNOC_HEAD_CREATED_ON",
				"FCNI_GNOC_HEAD_CREATED_BY",
				"FCNI_STATUS",
				"FCNI_ENG_UPDATED_ON",
				"FCNI_ENG_UPDATED_BY",
				"FCNI_ENG_CREATED_ON",
				"FCNI_ENG_CREATED_BY",
				"FCNI_BRANCH_CONTACT_NO",
				"FCNI_ACCOUNT_MGR_CONTACT",
				"FCNI_ACCOUNT_MANAGER",
				"FCNI_PO_DATE",
				"FCNI_PASSWORD",
				"FCNI_ENABLE_PASSWORD",
				"FCNI_USERNAME",
				"FCNI_BANDWIDTH_TYPE",
				"FCNI_BANDWIDTH",
				"FCNI_TURN_UP_DATE",
				"FCNI_ROUTER_INSTALL_DATE",
				"FCNI_SIFY_SIDE_PE_INTERFACE",
				"FCNI_SU_IP",
				"FCNI_SIFY_SIDE_INTERFACE_IP",
				"FCNI_LASTMILE",
				"FCNI_ROUTER_AMC_STATUS",
				"FCNI_ROUTER_SERIAL_NO",
				"FCNI_ROUTER_MODEL",
				"FCNI_ROUTER_MAKE",
				"FCNI_LAN_IP",
				"FCNI_WAN_IP",
				"FCNI_ROUTER_WAN_INTERFACE",
				"FCNI_HUB_SPOKE",
				"FCNI_REGION",
				"FCNI_STATE",
				"FCNI_IMPL_ADDR",
				"FCNI_MONITOR_TIME",
				"FCNI_LOCATION",
				"FCNI_SERVICE_TYPE",
				"FCNI_LINK_TYPE",
				"FCNI_FIRST_LEVEL_ESC",
				"FCNI_FIRST_LEVEL_ESC_EMAIL",
				"FCNI_FIRST_LEVEL_ESC_PHONE",
				"FCNI_SECOND_LEVEL_ESC",
				"FCNI_SECOND_LEVEL_ESC_EMAIL",
				"FCNI_SECOND_LEVEL_ESC_PHONE",
				"FCNI_THIRD_LEVEL_ESC",
				"FCNI_THIRD_LEVEL_ESC_EMAIL",
				"FCNI_THIRD_LEVEL_ESC_PHONE",
				"FCNI_PURCHASE_ORDER_FNAME",
				"FCNI_SOLUTION_DOC_FNAME",
				"FCNI_NETWORK_DIAGRAM_FNAME",
				"FCNI_BRANCH_NAME",
				"FCNI_BRANCH_EMAIL",
				"FCNI_ACCOUNT_MGR_EMAIL",
				"FCNI_OSP_NAME",
				"FCNI_OSP_CIR_ID",
				"FCNI_SIFY_MGMT_IP",
				"FCNI_AMC_DATE",
				"FCNI_AMC_ESC_MOB1",
				"FCNI_AMC_ESC_MOB2",
				"FCNI_AMC_ESC_EMAIL1",
				"FCNI_AMC_ESC_EMAIL2",
				"FCNI_REMARKS",
				"FCNI_AMC_VEND_NAME",
                                "FCNI_BU",
                                "FCNI_HUB",
                "FCNI_MNGMT_LINK_INTR_NAME",
                "FCNI_RSDE_NAME",
                "FCNI_RSDM_REMARKS",
                "FCNI_RSDM_CREATED_BY",
                "FCNI_RSDM_CREATED_ON",
                "FCNI_RSDM_MODIFIED_BY",
                "FCNI_RSDM_MODIFIED_ON",
                "FCNI_RSDM_NAME",
                "FCNI_LICENSING_DETAIL_FEATURE",
                "FCNI_PRODUCT_TYPE",
                "FCNI_ZTP_SERVER_PRIMARY",
                "FCNI_ZTP_SERVER_SECONDARY",
                "FCNI_CONTROL_PRIMARY",
                "FCNI_CONTROL_SECONDARY",
                "FCNI_MANAGER_PRIMARY",
                "FCNI_MANAGER_SECONDARY",
                "FCNI_MANAGER_TERITARY",
                "FCNI_ANALYTICS_PRIMARY",
                "FCNI_ANALYTICS_SECONDARY",
                "FCNI_LICENSING_THROUGHPUT",
				"FCNI_ORDER_NO",
				"FCNI_HEADER_ID",
				"FCNI_LINE_ID",
			);
		}
	}
  
	function SetMemberValues($fieldValuesArray)
	{
		if (!empty($fieldValuesArray) > 0)
		{
			foreach ($fieldValuesArray as $field => $value)
			{
				$this->$field = $value;
			}
		}
	}

public function VIEW_RESULT($link_id,$header_id){

		$query 		= "SELECT * FROM FUS_LINK_NMS WHERE  LINK_ID='".$link_id."' AND HEADER_ID='".$header_id."'";
		$res = DB::ExecuteQuery($query);
/* echo "<pre>";
print_r($res); exit; */      

		########################################################################
		//ADD SEPECIAL COMMENTS
		$querySpecial 	 ="SELECT DISTINCT(OL.LINE_ID),OL.ORDERED_ITEM,OL.CUSTOMER_JOB,OL.ORDERED_ITEM FROM ";
		$querySpecial 	.="SIFY_ORDER_HEADER_VIEW OH,SIFY_ORDER_LINE_VIEW OL,SIFY_ORDER_LINES_ALL AL ";
		$querySpecial 	.="WHERE OH.HEADER_ID=OL.HEADER_ID AND OL.LINE_ID=AL.LINE_ID ";
		$querySpecial 	.="AND OL.LINE_TYPE_ID=AL.LINE_TYPE_ID AND AL.LINK_ID='".$link_id."' AND OH.HEADER_ID='".$header_id."'";
//echo $querySpecial;
		$resSpecial = DB::ExecuteQuery($querySpecial);

		$cnt = count($resSpecial);
	
		$arrS = array();

		for($i=0;$i<$cnt;$i++){

			$arrS[] = substr($resSpecial[$i]['CUSTOMER_JOB'],18,13);

		}
		########################################################################

		foreach ($res[0] as $akey => $aval) {

			$this->ConnlinkResult->{$akey} = (is_null($aval) ? "N/A" : $aval);
		}

		$this->ConnlinkResult->{'SPL_CMD'} =  ($cnt > 0)  ? implode(",",$arrS) : "N/A";
		
		$this->ConnlinkResult->{'PO_HISTORY'} = "As per Sales Order - ".$this->ConnlinkResult->LINK_LAST_MILE.$this->poHistory($link_id); // PO HISTORY
		return 	$this->ConnlinkResult;
	}
	
	
		public function poHistory($link_id=null){
		
		if($link_id != null){
			
			$res = $resPo = array();
			
			$query = "SELECT B.FCNI_ID FROM FUS_LINK_NMS A, FUS_CONN_NMS_IMPL B WHERE A.LINK_ID=B.FCNI_LINK_ID AND  B.FCNI_ACTIVE_STATUS='Y' AND B.FCNI_LINK_ID='".trim($link_id)."'";
			$res = DB::ExecuteQuery($query);
			//print_pre($res);
			
			if(count($res)>0 && trim($res[0]['FCI_ID'])!=''){
			
				$poQuery = "SELECT CUR_LINK_ID,CUR_REF_ID,CUR_SWAP_LM_TYPE,CUR_PO_RAND,NVL(CUR_COMM_DATE,SYSDATE) FROM FUS_COMMON_RSDE_PO_VIEW WHERE CUR_FCI_ID='".trim($res[0]['FCNI_ID'])."' AND CUR_PO_FLOW_STATUS='10' AND NVL(CUR_PO_FILE,'1') NOT IN ('1') ORDER BY NVL(CUR_COMM_DATE,SYSDATE) ASC";
				$resPo = DB::ExecuteQuery($poQuery);
				//print_pre($resPo);
				
				$poText = '';
				$j=1;
				foreach ($resPo as $i => $val){
					//echo trim($val['CUR_SWAP_LM_TYPE']);
					if(trim($val['CUR_SWAP_LM_TYPE'])!=''){ //echo trim($val['CUR_SWAP_LM_TYPE']); 
						$poText .= ",<br>\nPo No: ".$val['CUR_PO_RAND']." - ".$val['CUR_SWAP_LM_TYPE']." [Ref No: ".$val['CUR_REF_ID']."]";
						$j++;
					}
				}
				//echo "txt=>".$poText;
				return $poText;
			
			}
		}		
	}

	
}
?>