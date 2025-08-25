<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : PRABU N
# DATE		   : 17TH JUL 2012
# DESCRIPTION  : SCLOUD_ORDER_INFO CLASS
############################################################################

include_once(ROOTPATH."db/oracledbobject.class.php");

class SCLOUD_ORDER_INFO extends DBObject
{
		var $header_id;
		var $line_id;
		var $link_id;
		var $line_type_id;
		var $unit_selling_price;
		var $db_number;
		var $link_moved_from_erp;
		var $last_update_date;
		var $customer_name;
		var $contact_person_name;
		var $customer_no;
		var $customer_email_id;
		var $customer_po;      
		var $phone_number;
		var $bill_to_location;
		var $sitecode;
		var $billing_address;
		var $city;
		var $customer_address;
		var $region_name;
		var $order_no;
		var $booked_date;
		var $date_ordered;
		var $opg_form_context;
		var $ordered_item;
		var $inv_organization;
		var $customer_job;
		var $sale_person_name;
		var $activity;         
		var $link_type;        
		var $last_mile_provide;
		var $link_last_mile;   
		var $customer_type;    
		var $link_speed;       
		var $link_speed_unit;  
		var $hub_spoke_point;  
		var $billing_pattern;  
		var $corresponding_hub;
		var $periodicity_desc; 
		var $periodicity_model;
		var $po_date;          
		var $burstable_model;  
		var $burstable_link_speed;
		var $burstable_link_speed_unit;
		var $internet_peering; 
		var $service_model;    
		var $primary_link_id;  
		var $remarks;
		var $party_site_id;     
		var $ip_address;       
		var $vpdc_name;        
		var $vpdc_id;  
		var $order_item_duration_type;
		var $order_item_duration;
		var $other_param1;
		var $other_param2;
		var $bandwidth;
		var $order_item_payment_term; 

	function SCLOUD_ORDER_INFO($VPDC_ID=null)
	{
		parent::DBObject("SCLOUD_ORDER_INFO", array("VPDC_ID"));

		if (null != $VPDC_ID)
		{
			$this->VPDC_ID = $VPDC_ID;
			$result = $this->Load($this->VPDC_ID);
		}

		return $result;
	}

	function Load($VPDC_ID)
	{
		if ($loadedcbcusers = $this->LoadByPK(array($VPDC_ID)))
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

		$result = $this->UpdateByPK(array($this->VPDC_ID), $valuesArray, $rowsUpdated);

		if (!$result) return false;

		$this->Load($this->VPDC_ID);

		return $result;
	}


	function Delete($VPDC_ID=null)
	{
		if (null != $VPDC_ID)
		{
			$result = $this->DeleteByPK(array($VPDC_ID),$rowsDeleted);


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
			"header_id",
			"line_id",
			"link_id",
			"line_type_id",
			"unit_selling_price",
			"db_number",
			"link_moved_from_erp",
			"last_update_date",
			"customer_name",
			"contact_person_name",
			"customer_no",
			"customer_email_id",
			"customer_po",      
			"phone_number",
			"bill_to_location",
			"sitecode",
			"billing_address",
			"city",
			"customer_address",
			"region_name",
			"order_no",
			"booked_date",
			"date_ordered",
			"opg_form_context",
			"ordered_item",
			"inv_organization",
			"customer_job",
			"sale_person_name",
			"activity",         
			"link_type",        
			"last_mile_provide",
			"link_last_mile",   
			"customer_type",    
			"link_speed",       
			"link_speed_unit",  
			"hub_spoke_point",  
			"billing_pattern",  
			"corresponding_hub",
			"periodicity_desc", 
			"periodicity_model",
			"po_date",          
			"burstable_model",  
			"burstable_link_speed",
			"burstable_link_speed_unit",
			"internet_peering", 
			"service_model",    
			"primary_link_id",  
			"remarks",
			"party_site_id",     
			"ip_address",       
			"vpdc_name",        
			"vpdc_id",  
			"order_item_duration_type",
			"order_item_duration",
			"other_param1",
			"other_param2",
			"bandwidth",
			"order_item_payment_term"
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
	
}
?>
