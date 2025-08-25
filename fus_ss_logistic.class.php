<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : M.B.JOHN
# DATE		   : 14-DEC-2011
# DESCRIPTION  : FUS_SS_LOGISTIC CLASS
############################################################################
include_once(ROOTPATH."db/oracledbobject.class.php");
class FUS_SS_LOGISTIC extends DBObject
{
	var $FSL_ID;
	var $FSL_ORDER_NO;
	var $FSL_HEADER_ID;
	var $FSL_ORDERED_CITY;
	var $FSL_ORDERED_SITECODE;
	var $FSL_LINE_ID;
	var $FSL_ORDER_ITEM;
	var $FSL_QUANTITY;
	var $FSL_SERIAL_NO;
	var $FSL_INVOICE_NO;
	var $FSL_INVOICE_DATE;
	var $FSL_CHALLAN_NO;
	var $FSL_WARRANTY_FROM;
	var $FSL_WARRANTY_TO;
	var $FSL_WARRANTY_WITH;
	var $FSL_WARRANTY_PERIOD;
	var $FSL_AIRWAY_BILL_NO;
	var $FSL_COURIER;
	var $FSL_REMARKS;
	var $FSL_STATUS;
	var $FSL_CREATED_BY;
	var $FSL_CREATED_ON;
	var $FSL_MODIFIED_BY;
	var $FSL_MODIFIED_ON;


	function FUS_SS_LOGISTIC($FSL_ID=null)
	{
		parent::DBObject("FUS_SS_LOGISTIC", array("FSL_ID"));

		if (null != $FSL_ID)
		{
			$this->FSL_ID = $FSL_ID;
			$result = $this->Load($this->FSL_ID);
		}

		return $result;
	}

	function Load($FSL_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($FSL_ID)))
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

		$result = $this->UpdateByPK(array($this->FSL_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->FSL_ID);

		return $result;
	}


	function Delete($FSL_ID=null)
	{
		if (null != $FSL_ID)
		{
			$result = $this->DeleteByPK(array($FSL_ID),$rowsDeleted);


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
			$this->fieldsArray = array(
				"FSL_ID",
				"FSL_ORDER_NO",
				"FSL_HEADER_ID",
				"FSL_LINE_ID",
				"FSL_ORDERED_CITY",
				"FSL_ORDERED_SITECODE",
				"FSL_ORDER_ITEM",
				"FSL_QUANTITY",
				"FSL_SERIAL_NO",
				"FSL_INVOICE_NO",
				"FSL_INVOICE_DATE",
				"FSL_CHALLAN_NO",
				"FSL_WARRANTY_FROM",
				"FSL_WARRANTY_TO",
				"FSL_WARRANTY_WITH",
				"FSL_WARRANTY_PERIOD",
				"FSL_AIRWAY_BILL_NO",
				"FSL_COURIER",
				"FSL_REMARKS",
				"FSL_STATUS",
				"FSL_CREATED_BY",
				"FSL_CREATED_ON",
				"FSL_MODIFIED_BY",
				"FSL_MODIFIED_ON"				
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
	
	function chkItemQty($headerID, $lineId)	{
		$query = "SELECT ITEM_QTY
		  FROM (SELECT S.ORDERED_QUANTITY - NVL(L.FSL_QUANTITY, 0) AS ITEM_QTY
				  FROM FUS_LINK_SIFYASSURE S
				  JOIN (SELECT SUM(L.FSL_QUANTITY) AS FSL_QUANTITY, L.FSL_LINE_ID
						 FROM FUS_SS_LOGISTIC L
						GROUP BY L.FSL_LINE_ID) L
					ON L.FSL_LINE_ID = S.LINE_ID
				 WHERE S.LINE_TYPE IN ('PDTSEC-PRO-D(WITH LINK)',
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
									   'TS-SECURITY-PRO-I')
										AND HEADER_ID = '".$headerID."' AND LINE_ID ='".$lineId."')";
		$result = DB::ExecuteQuery($query);
		return $result[0]['ITEM_QTY'];
	}
	
	function logisticesView($ID, $custName, $orderNO)	{
		if($ID	== 1) {
			$query="SELECT DISTINCT ORDER_NO, HEADER_ID, CUSTOMER_NO, CUSTOMER_NAME, SITECODE,
                replace(SITECODE, ' ', '|') as SITECODE1,CITY, replace(CITY, ' ', '|') as CITY1, REGION_NAME, TO_CHAR(BOOKED_DATE,'DD-MON-YY') AS DATE_ORDERED
					FROM 
						FUS_LINK_SIFYASSURE
					WHERE 
						LINE_TYPE IN ('PDTSEC-PRO-D(WITH LINK)', 'PDTSEC-PRO-D(WITHOUT LINK)', 'PDTSEC-PRO-I(WITH LINK)','PDTSEC-PRO-I(WITHOUT LINK)','SYSIN-PRO-D',
					   'AS-SECURITY-PRO-D',
					   'AS-SECURITY-PRO-I',
					   'DC-SECURITY-PRO-D',
					   'DC-SECURITY-PRO-I',
					   'MS-SECURITY-PRO-D',
					   'MS-SECURITY-PRO-I',
					   'TIS-SECURITY-PRO-D',
					   'TIS-SECURITY-PRO-I',
					   'TS-SECURITY-PRO-D',
					   'TS-SECURITY-PRO-I') AND
						nvl(LINK_MOVED_FROM_ERP,'E') IN ('E','R') AND 
						CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND ORDER_NO LIKE '$orderNO%'"; 
		}
		else if($ID	== 2) {
			$query="SELECT DISTINCT S.ORDER_NO, S.HEADER_ID, S.CUSTOMER_NO, S.CUSTOMER_NAME, S.SITECODE, replace(S.SITECODE, ' ', '|') as SITECODE1, S.CITY, replace(S.CITY, ' ', '|') as CITY1, S.REGION_NAME, TO_CHAR(S.DATE_ORDERED,'DD-MON-YY') AS DATE_ORDERED 
			FROM FUS_LINK_SIFYASSURE S
			JOIN FUS_SS_LOGISTIC L
			ON S.HEADER_ID = L.FSL_HEADER_ID
				AND S.LINE_ID = L.FSL_LINE_ID
			WHERE LINE_TYPE IN ('PDTSEC-PRO-D(WITH LINK)',
                     'PDTSEC-PRO-D(WITHOUT LINK)',
                     'PDTSEC-PRO-I(WITH LINK)',
                     'PDTSEC-PRO-I(WITHOUT LINK)','SYSIN-PRO-D',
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
					'TS-TS_MGS-OT-D') AND
					CUSTOMER_NAME LIKE '".strtoupper($custName)."%' AND ORDER_NO LIKE '$orderNO%'"; 
		}
		return DB::ExecuteQuery($query);
	}


	function logisticesAction($ID, $headerID, $ssCity, $ssSitecode)	{
		if($ID == 1) {
			$query = "SELECT * FROM (
						SELECT S.*,
							   S.ORDERED_QUANTITY - NVL(L.FSL_QUANTITY,0) AS ITEM_QTY
						FROM FUS_LINK_SIFYASSURE S 
						LEFT JOIN 
							 (SELECT SUM(L.FSL_QUANTITY) AS FSL_QUANTITY,L.FSL_LINE_ID
														FROM FUS_SS_LOGISTIC L
														GROUP BY L.FSL_LINE_ID) L
						ON L.FSL_LINE_ID = S.LINE_ID                           
						WHERE S.LINE_TYPE IN ('PDTSEC-PRO-D(WITH LINK)',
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
									   'TS-SECURITY-PRO-I')
						AND S.HEADER_ID = '".$headerID."' AND CITY = '".$ssCity."'
						AND SITECODE = '".$ssSitecode."') 
						WHERE ITEM_QTY > 0 ";
		}
		else if($ID == 2) {
			$query= "SELECT 
						S.*, L.*, TO_CHAR(L.FSL_INVOICE_DATE,'DD-MON-YY') AS FSL_INVOICE_DATE,
						TO_CHAR(L.FSL_WARRANTY_FROM,'DD-MON-YY') AS FSL_WARRANTY_FROM,
						L.FSL_QUANTITY AS ITEM_QTY
					FROM 
						FUS_LINK_SIFYASSURE S 
					JOIN FUS_SS_LOGISTIC L ON L.FSL_LINE_ID = S.LINE_ID 
					WHERE 
						S.LINE_TYPE IN ('PDTSEC-PRO-D(WITH LINK)','PDTSEC-PRO-D(WITHOUT LINK)',
						'PDTSEC-PRO-I(WITH LINK)','PDTSEC-PRO-I(WITHOUT LINK)','SYSIN-PRO-D',
									   'AS-SECURITY-PRO-D',
									   'AS-SECURITY-PRO-I',
									   'DC-SECURITY-PRO-D',
									   'DC-SECURITY-PRO-I',
									   'MS-SECURITY-PRO-D',
									   'MS-SECURITY-PRO-I',
									   'TIS-SECURITY-PRO-D',
									   'TIS-SECURITY-PRO-I',
									   'TS-SECURITY-PRO-D',
									   'TS-SECURITY-PRO-I') AND S.HEADER_ID = '".$headerID."' AND CITY = '".$ssCity."'
						AND SITECODE = '".$ssSitecode."'
					ORDER BY FSL_LINE_ID";
		}

		return DB::ExecuteQuery($query);
	}

	function logisticsItemUpdate($lineId) {
		$query = "UPDATE SIFY_ORDER_LINES_ALL SET PMG_ATTRIBUTE1 = PMG_ATTRIBUTE1 || 'L' WHERE LINE_ID = '".$lineId."' AND ROWID = ROWID";
		DB::ExecuteNonQuery($query);
	}

}
?>