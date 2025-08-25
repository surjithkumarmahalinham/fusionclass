<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 22-NOV-2011
# DESCRIPTION  : FUS_SS_IMPL CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_SS_IMPL extends DBObject
{
	var $FSI_ID;
	var $FSI_ORDER_NO;
	var	$FSI_HEADER_ID;
	var $FSI_ORDERED_CITY;
	var $FSI_ORDERED_SITECODE;
	/** 
		125 - Logtistics Finished/ RSDM Pending,
		126 - RSDM Finished/ Logistics Pending
		130 - Pending in RSDE(Post IR)
		134 - OPG Reject
		135	- Pending in OPG
		136 - OPG Accept		
	**/	
	var $FSI_FLOW_STATUS;
	var $FSI_LOG_CREATED_BY;
	var $FSI_LOG_CREATED_ON;
	var $FSI_LOG_MODIFIED_BY;
	var $FSI_LOG_MODIFIED_ON;
	var $FSI_ENG_NAME;
	var $FSI_RM_COMMENT;
	var $FSI_RM_CREATED_BY;
	var $FSI_RM_CREATED_ON;
	var $FSI_RM_MODIFIED_BY;
	var $FSI_RM_MODIFIED_ON;
	var $FSI_OPG_COMMENT;
	var $FSI_OPG_CREATED_BY;
	var $FSI_OPG_CREATED_ON;
	var $FSI_OPG_MODIFIED_BY;
	var $FSI_OPG_MODIFIED_ON;
	var $FSI_IR_UPLOAD_DOC;
	var $FSI_IR_EFF_DATE;
	var $FSI_IR_COMMENT;
	var $FSI_IR_CRM_COMMENT;
	var $FSI_IR_UPLOAD_DIAGRAM;
	var $FSI_IR_PROJECT_DOC;
	var $FSI_IR_CREATED_BY;
	var $FSI_IR_CREATED_ON;
	var $FSI_IR_MODIFIED_BY;
	var $FSI_IR_MODIFIED_ON;
	var $FSI_ACTIVE_STATUS;
	var $FSI_IR_TYPE;
	var $FSI_OPG_DATE;

	function FUS_SS_IMPL($FSI_ID=null)
	{
		parent::DBObject("FUS_SS_IMPL", array("FSI_ID"));

		if (null != $FSI_ID)
		{
			$this->FSI_ID = $FSI_ID;
			$result = $this->Load($this->FSI_ID);
		}

		return $result;
	}

	function Load($FSI_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSI_ID)))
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

		return $success;
	}


	function Update($valuesArray=null)
	{
		$this->SetAllTableFields();
		if (null == $valuesArray)  $valuesArray = $this->GetValuesFromFields();

		$result = $this->UpdateByPK(array($this->FSI_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FSI_ID);

		return $result;
	}


	function Delete($FSI_ID=null)
	{
		if (null != $FSI_ID)
		{
			$result = $this->DeleteByPK(array($FSI_ID),$rowsDeleted);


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


	function SetAllTableFields()
	{
	
		if (null == $this->fieldsArray)
		{				
			$this->fieldsArray = array("FSI_ID",
				"FSI_ORDER_NO",
				"FSI_HEADER_ID",
				"FSI_ORDERED_CITY",
				"FSI_ORDERED_SITECODE",
				"FSI_FLOW_STATUS",
				"FSI_LOG_CREATED_BY",
				"FSI_LOG_CREATED_ON",
				"FSI_LOG_MODIFIED_BY",
				"FSI_LOG_MODIFIED_ON",
				"FSI_ENG_NAME",
				"FSI_RM_COMMENT",
				"FSI_RM_CREATED_BY",
				"FSI_RM_CREATED_ON",
				"FSI_RM_MODIFIED_BY",
				"FSI_RM_MODIFIED_ON",
				"FSI_OPG_COMMENT",
				"FSI_OPG_CREATED_BY",
				"FSI_OPG_CREATED_ON",
				"FSI_OPG_MODIFIED_BY",
				"FSI_OPG_MODIFIED_ON",
				"FSI_IR_UPLOAD_DOC",
				"FSI_IR_EFF_DATE",
				"FSI_IR_COMMENT",
				"FSI_IR_CRM_COMMENT",
				"FSI_IR_UPLOAD_DIAGRAM",
				"FSI_IR_PROJECT_DOC",
				"FSI_IR_TYPE",
				"FSI_ACTIVE_STATUS",
				"FSI_IR_CREATED_BY",
				"FSI_IR_CREATED_ON",
				"FSI_IR_MODIFIED_BY",
				"FSI_IR_MODIFIED_ON", 
				"FSI_OPG_DATE"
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
	
	public function LoadByRSDE($regi_id)
	{
		$query = "SELECT FREM_ENG_NAME, FUA_LOGINNAME FROM FUS_REGIONAL_ENG_MAP, FUS_USER_APPMASTER WHERE FUA_USERID=FREM_ENG_NAME AND FREM_STATUS = 'Y' AND FREM_MANAGER_NAME = '".$regi_id."'";
		return DB::ExecuteQuery($query);
	}	

	function RMView($ID,$custName,$orderNO)	{
		$usersession	=	HttpRequest::GetSessionParm('USER_SESSION');
		if($usersession->UserRegion == 'Southern'){
			$region_name = " AND S.REGION_NAME like 'Southern%' and rownum < 200";
		}else{
			$region_name = " AND UPPER(S.REGION_NAME) = UPPER('".$usersession->UserRegion."')";			
		}
		if($ID	== 1) {
			$query="SELECT DISTINCT S.ORDER_NO, S.HEADER_ID, S.CUSTOMER_NO, S.CUSTOMER_NAME, S.SITECODE, replace(S.SITECODE, ' ', '|') as SITECODE1, S.CITY, replace(S.CITY, ' ', '|') as CITY1, S.REGION_NAME, to_char(S.BOOKED_DATE,'DD-MON-YY') AS DATE_ORDERED
			FROM FUS_LINK_SIFYASSURE S
			WHERE nvl(LINK_MOVED_FROM_ERP,'E') IN  ('E','L')  AND S.ORDER_NO NOT IN (SELECT A.FSI_ORDER_NO FROM FUS_SS_IMPL A WHERE A.FSI_ORDER_NO = S.ORDER_NO AND A.FSI_ENG_NAME IS NOT NULL) AND CUSTOMER_NAME LIKE '".strtoupper($custName)."%'  AND ORDER_NO LIKE '$orderNO%'";
			if($usersession->UserId == "10979" || $usersession->UserId == "C9752"){
				$query .= "";
			}else{
				$query .= $region_name;
			}
		}
		else if($ID	== 2) {
			$query="SELECT DISTINCT S.ORDER_NO, S.HEADER_ID, S.CUSTOMER_NO, S.CUSTOMER_NAME, S.SITECODE, replace(S.SITECODE, ' ', '|') as SITECODE1, S.CITY, replace(S.CITY, ' ', '|') as CITY1, S.REGION_NAME, to_char(S.BOOKED_DATE, 'DD-MON-YY') AS DATE_ORDERED
			FROM FUS_LINK_SIFYASSURE S JOIN fus_ss_impl i ON s.order_no = i.fsi_order_no
			WHERE (I.FSI_FLOW_STATUS = '130' OR I.FSI_FLOW_STATUS = '126')  AND S.CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND S.ORDER_NO LIKE '$orderNO%'"; 
			if($usersession->UserId == "10979" || $usersession->UserId == "C9752"){
				$query .= "";
			}else{
				$query .= $region_name;
			}
		}
		
		return DB::ExecuteQuery($query);
	}

	function RMItemUpdate($headerID, $ssCity, $ssSitecode) {
		$query = "UPDATE SIFY_ORDER_LINES_ALL SET PMG_ATTRIBUTE1 = PMG_ATTRIBUTE1 || 'R' WHERE LINE_ID IN (SELECT LINE_ID FROM SIFY_ORDER_LINE_VIEW WHERE HEADER_ID = '".$headerID."' AND CITY = '".$ssCity."' AND SHIP_TO = '".$ssSitecode."' AND SHIP_FROM in ('SES','SAB','SEI','SDC','SMS','STI','SAS','STS')) AND BUSINESS_LINE !='Telecom' AND ROWID = ROWID";
		DB::ExecuteNonQuery($query);
	}

	function REView($ID, $custName, $orderNO)	{
		$usersession   	=  HttpRequest::GetSessionParm('USER_SESSION');
		if($ID	== 1) {
			$query="SELECT DISTINCT S.ORDER_NO, S.HEADER_ID, S.CUSTOMER_NO, S.CUSTOMER_NAME, S.SITECODE, replace(S.SITECODE, ' ', '|') as SITECODE1, S.CITY, replace(S.CITY, ' ', '|') as CITY1, S.REGION_NAME, to_char(S.BOOKED_DATE, 'DD-MON-YY') AS DATE_ORDERED
			FROM FUS_LINK_SIFYASSURE S JOIN FUS_SS_IMPL I ON S.ORDER_NO = I.FSI_ORDER_NO AND S.SITECODE = I.FSI_ORDERED_SITECODE
			WHERE S.LINK_MOVED_FROM_ERP IN ('RL','LR','R') AND I.FSI_ENG_NAME = '".$usersession->UserLogin."' AND (I.FSI_FLOW_STATUS = '130' OR I.FSI_FLOW_STATUS = '126')  AND S.CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND S.ORDER_NO LIKE '$orderNO%'"; 
		}
		else if($ID	== 2) {
			$query="SELECT DISTINCT S.ORDER_NO, S.HEADER_ID, S.CUSTOMER_NO, S.CUSTOMER_NAME, S.SITECODE, replace(S.SITECODE, ' ', '|') as SITECODE1, S.CITY, replace(S.CITY, ' ', '|') as CITY1, S.REGION_NAME, to_char(S.BOOKED_DATE, 'DD-MON-YY') AS DATE_ORDERED
			FROM FUS_LINK_SIFYASSURE S JOIN FUS_SS_IMPL I ON S.ORDER_NO = I.FSI_ORDER_NO AND S.SITECODE = I.FSI_ORDERED_SITECODE
			WHERE (I.FSI_FLOW_STATUS = '130' OR I.FSI_FLOW_STATUS = '126') AND I.FSI_ENG_NAME = '".$usersession->UserLogin."' AND S.CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND S.ORDER_NO LIKE '$orderNO%'"; 
		}
		else if($ID	== 3) {
			$query="SELECT DISTINCT S.ORDER_NO, S.HEADER_ID, S.CUSTOMER_NO, S.CUSTOMER_NAME, S.SITECODE, replace(S.SITECODE, ' ', '|') as SITECODE1, S.CITY, replace(S.CITY, ' ', '|') as CITY1, S.REGION_NAME, to_char(S.BOOKED_DATE, 'DD-MON-YY') AS DATE_ORDERED
			FROM FUS_LINK_SIFYASSURE S JOIN FUS_SS_IMPL I ON S.ORDER_NO = I.FSI_ORDER_NO AND S.SITECODE = I.FSI_ORDERED_SITECODE
			WHERE nvl(S.LINK_MOVED_FROM_ERP,'E') IN ('E','RL','LR','R') AND I.FSI_FLOW_STATUS = '134' AND I.FSI_ENG_NAME = '".$usersession->UserLogin."' AND S.CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND S.ORDER_NO LIKE '$orderNO%'"; 
		}
		return DB::ExecuteQuery($query);
	}
	
	function OPGView($ID, $custName, $orderNO)	{
		$usersession   	=  HttpRequest::GetSessionParm('USER_SESSION');
		if($ID	== 1) {
			$status = "AND I.FSI_FLOW_STATUS = '135'";
		}
		else if($ID	== 2) {
			$status = "AND I.FSI_FLOW_STATUS = '136'";
		}
		else if($ID	== 3) {
			$status = "AND I.FSI_FLOW_STATUS = '134'";
		}
		$query="select * from 
				(SELECT DISTINCT S.ORDER_NO,s.link_id,/*s.ordered_item,*/null port_link,null port_ord,
								S.HEADER_ID,I.FSI_OPG_DATE,
								S.CUSTOMER_NO,
								S.CUSTOMER_NAME,
								S.SITECODE,
								replace(S.SITECODE, ' ', '|') as SITECODE1,
								S.CITY,
								replace(S.CITY, ' ', '|') as CITY1,
								S.REGION_NAME,
								to_char(S.DATE_ORDERED, 'DD-MON-YY') AS DATE_ORDERED,FSI_PORT_LINKID,FSI_PORT_ORDERNO
				  FROM FUS_LINK_SIFYASSURE S
				  JOIN FUS_SS_IMPL I
					ON ((S.HEADER_ID = I.FSI_HEADER_ID) or (S.ORDER_NO = I.fsi_order_no))
				   AND S.SITECODE = I.FSI_ORDERED_SITECODE
				 WHERE nvl(S.LINK_MOVED_FROM_ERP, 'E') IN ('E', 'RL', 'LR', 'R')
				 $status
				) s where 1=1 
				   AND S.CUSTOMER_NAME LIKE '".strtoupper($custName)."%' 
				   AND S.ORDER_NO LIKE '$orderNO%' order by DATE_ORDERED desc";
		return DB::ExecuteQuery($query);
	}

	function REVerification($headerID, $ssCity, $ssSitecode) { 
		//$usersession   	=  HttpRequest::GetSessionParm('USER_SESSION');
		//$query="SELECT S.ORDER_NO FROM FUS_LINK_SIFYASSURE S JOIN FUS_SS_IMPL I ON S.ORDER_NO = I.FSI_ORDER_NO WHERE LINK_MOVED_FROM_ERP IN ('L','R') AND S.ORDER_NO = '".$orderNO."' AND FSI_ENG_NAME = '".$usersession->UserLogin."'"; 
		$query="WITH SS_VIEW AS
				 (SELECT HEADER_ID, CITY, SITECODE, SUM(ORDERED_QUANTITY) AS SS_QTY
					FROM FUS_LINK_SIFYASSURE
				   WHERE LINE_TYPE IN ('PDTSEC-PRO-D(WITH LINK)',
									   'PDTSEC-PRO-D(WITHOUT LINK)',
									   'PDTSEC-PRO-I(WITH LINK)',
									   'PDTSEC-PRO-I(WITHOUT LINK)',
									   'SYSIN-PRO-D',
									   'AS-SECURITY-PRO-D',
									   'AS-SECURITY-PRO-I',
									   'DC-SECURITY-PRO-D',
									   'DC-SECURITY-PRO-I',
									   'MS-SECURITY-PRO-D',
									   'MS-SECURITY-PRO-I',
									   'TIS-SECURITY-PRO-D',
									   'TIS-SECURITY-PRO-I',
									   'TS-SECURITY-PRO-D',
									   'TS-SECURITY-PRO-I',
									   'MS-PROD-PRO-D',
										'TI-PRODUCT-PRO-D',
										'TIS-PROD-PRO-D',
										'TIS-SECURITY-PRO-D',
										'TS-PRO-D',
										'TS-PROD-PRO-D',
										'TS-SECURITY-PRO-D',
										'TS-TS_MGS-OT-D')
					 and NVL(LINK_MOVED_FROM_ERP, 'E') IN ('E', 'R', 'RL', 'LR', 'L')
				   GROUP BY HEADER_ID, CITY, SITECODE),
				SS_LOGTISTIC AS
				 (select FSL_HEADER_ID,
						 FSL_ORDERED_CITY,
						 FSL_ORDERED_SITECODE,
						 SUM(FSL_QUANTITY) AS LOG_QTY
					from FUS_SS_LOGISTIC
				   GROUP BY FSL_HEADER_ID, FSL_ORDERED_CITY, FSL_ORDERED_SITECODE)
				--SELECT S.HEADER_ID, S.SS_QTY, L.LOG_QTY, S.SS_QTY - nvl(L.LOG_QTY, 0) AS QTY
				SELECT S.SS_QTY - nvl(L.LOG_QTY, 0) AS QTY, nvl(L.LOG_QTY, 0) AS CQTY
				  FROM SS_VIEW S
				  LEFT JOIN SS_LOGTISTIC L
					on S.HEADER_ID = L.FSL_HEADER_ID
				   and S.CITY = L.FSL_ORDERED_CITY AND S.SITECODE = L.FSL_ORDERED_SITECODE
				 WHERE S.HEADER_ID = '".$headerID."' AND S.CITY = '".$ssCity."' AND S.SITECODE = '".$ssSitecode."'";
		return DB::ExecuteQuery($query);
	}
	
	function getCustomerInfo($headerID,$ssCity,$ssSitecode,$orderItem = null) {
		if($orderItem != null) $orderCon = " AND ORDERED_ITEM = '".$orderItem."'";
		//$query="SELECT ORDER_NO, HEADER_ID, CUSTOMER_NO, CUSTOMER_NAME, CUSTOMER_JOB,SITECODE, CITY, REGION_NAME, to_char(BOOKED_DATE, 'DD-MON-YY') AS DATE_ORDERED,  BILLING_ADDRESS, PO_NO,  case when PO_DATE is not null then to_char(to_date(PO_DATE, 'yyyy/mm/dd hh24:mi:ss'),'dd-MON-yy') else null end AS PO_DATE FROM FUS_LINK_SIFYASSURE WHERE HEADER_ID='".$headerID."' AND CITY = '".$ssCity."' AND SITECODE = '".$ssSitecode."' $orderCon"; 		
		$query="SELECT * FROM FUS_LINK_SIFYASSURE WHERE HEADER_ID='".$headerID."' AND CITY = '".$ssCity."' AND SITECODE = '".$ssSitecode."' $orderCon";
		return DB::ExecuteQuery($query);
	}
	
	function getRSDM($regionName) {
	
		$conn = DB::OpenConnection("SS","getRSDM");
		$query=" SELECT DISTINCT (A.FUA_LOGINNAME) AS FUA_LOGINNAME FROM FUS_USER_APPMASTER A, FUS_GRP_MOD_USERMAPPING B, FUS_REGIONAL_MANAGER C WHERE A.FUA_USERID = B.FGMU_USER_ID AND A.FUA_USERID = C.FRM_REGN_MANAGER_NAME AND B.FGMU_STATUS = 'Y' AND C.FRM_RM_TYPE = 'RSDE' AND C.FRM_REGION_NAME = '".$regionName."'";
				
		$parse_st	=	ociparse($conn,$query);
		$query_exec	=	ociexecute($parse_st);
		$resultset=array();
		while($row = oci_fetch_array($parse_st,OCI_ASSOC+OCI_RETURN_NULLS)){			
			$resultset[]= $row["FUA_LOGINNAME"];
		}
		oci_close($conn);
		return implode(",",$resultset);
	}
}
?>