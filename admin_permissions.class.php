<?php

include_once (ROOTPATH."db/oracledbobject.class.php");

class AdminPermissions extends DBObject
{

	# System Generated ID

	var $PermissionID;


	# Admin User ID

	var $AdminUserID;


	# Admin Module Menu ID

	var $MenuID;


	# Array of Modification Permission For Various Admin Modules

	var $ArrIsAllowModify;

	# Array of View Permission For Various Admin Modules

	var $ArrIsAllowView;

	const Allowed = 1;
	const NotAllowed = 0;



	# Constructor for Class AdminPermissions

	function AdminPermissions()
	{
		parent::DBObject('admin_user_permissions',array('PermissionID'));
		if (null != $AdminUserId)
		{
			$this->AdminUserID = $AdminUserId;
			$this->Load($this->AdminUserID);
		}
	}


	# generate list of admin modules available

	function generateAdminFunctions()
	{
		global $g_RootPath;
		$skipItems;
		$menuReaderObj = new MenuDataReader($g_RootPath.'classes/menu/menustructure.xml');
		$adminFunctions = $menuReaderObj->GetMenu('admin_menu')->GetItems();
		foreach ($adminFunctions as $key => $menuItems)
		{
			if($menuItems->id == 'home' || $menuItems->action == '')
			{
				$skipItems = $key;
				unset($adminFunctions[$key]);
			}
		}
		return $adminFunctions;
	}


	#get Title of given Admin module

	function getAdminModuleTitle($MenuID)
	{
		global $g_RootPath;
		if (file_exists($g_RootPath.'classes/menu/menustructure.xml'))
		$menuXML = simplexml_load_file($g_RootPath.'classes/menu/menustructure.xml');
		else
		exit('Failed to open test.xml.');
		$result = $menuXML->xpath("//menu[@name='admin_menu']/item[@id='" . $MenuID ."']");
		return($result[0]->caption);
	}

	/**
	     * load permissions of admin modules for given admin user id
	     *
	     * @param int $AdminUserId admin user id
	     * @return array permissions of admin modules
	     * 
	     */
	function Load($AdminUserId)
	{
		$query = "SELECT * FROM admin_user_permissions WHERE AdminUserID = ".$AdminUserId . " order by IsAllowView desc,IsAllowModify desc";
		$resultPermissions = DB::ExecuteQuery($query);
		if (!$resultPermissions->HasError())
		{
			$iCount = 0;
			if (count($resultPermissions->mResultArray) > 0)
			{
				while ($iCount <count($resultPermissions->mResultArray))
				{
					$result->mResultArray[$iCount]['PermissionID'] = $resultPermissions->mResultArray[$iCount]['PermissionID'];
					$result->mResultArray[$iCount]['AdminUserID'] = $resultPermissions->mResultArray[$iCount]['AdminUserID'];
					$result->mResultArray[$iCount]['MenuID'] = $resultPermissions->mResultArray[$iCount]['MenuID'];
					$result->mResultArray[$iCount]['IsAllowView'] = $resultPermissions->mResultArray[$iCount]['IsAllowView'];
					$result->mResultArray[$iCount]['IsAllowModify'] = $resultPermissions->mResultArray[$iCount]['IsAllowModify'];
					$iCount++;
				}
			}
			return $result->mResultArray;
		}
	}

	/**
	     * delete permissions for given admin user id
	     *
	     * @param int $AdminUserId admin user id
	     * 
	     */
	function DeletePermissions($AdminUserID)
	{
		$deletePermissionQuery = "delete from admin_user_permissions where AdminUserID = " . $AdminUserID;
		$resultDelete = DB::ExecuteNonQuery($deletePermissionQuery);
		if($resultDelete->HasError())
		{
			return new Error($result->GetErrorDescription());
		}
	}

	/**
	     * update permissions of admin user
	     */		
	function UpdatePermissions()
	{
		$valueArray = array();
		$array_diff_view = array_diff($this->PermissionID,$this->ArrIsAllowView);
		$array_diff_modify = array_diff($this->PermissionID,$this->ArrIsAllowModify);
		if($this->PermissionID != $this->ArrIsAllowView && !is_array($array_diff_view))
		{
			$array_diff_view = $this->PermissionID;
		}
		if($this->PermissionID != $this->ArrIsAllowModify && !is_array($array_diff_modify))
		{
			$array_diff_modify = $this->PermissionID;
		}
		if(!is_array($this->ArrIsAllowModify))
		{
			$this->ArrIsAllowModify = $this->PermissionID;
			foreach ($this->ArrIsAllowModify as $val)
			{
				$valueArray = array('AdminUserID' => $this->AdminUserID,'IsAllowModify' => self::NotAllowed );
				$result = $this->UpdateByPK(array($val),$valueArray,$rowsUpdated);
			}
		}
		else
		{
			foreach ($this->ArrIsAllowModify as $val)
			{
				$valueArray = array('AdminUserID' => $this->AdminUserID,'IsAllowModify' => self::Allowed );
				$result = $this->UpdateByPK(array($val),$valueArray,$rowsUpdated);
			}
			foreach ($array_diff_modify as $val)
			{
				$valueArray = array('AdminUserID' => $this->AdminUserID,'IsAllowModify' => self::NotAllowed  );
				$result = $this->UpdateByPK(array($val),$valueArray,$rowsUpdated);
			}
		}
		foreach ($this->ArrIsAllowView as $val)
		{
			$valueArray = array('AdminUserID' => $this->AdminUserID,'IsAllowView' => self::Allowed );
			$result = $this->UpdateByPK(array($val),$valueArray,$rowsUpdated);
		}
		foreach ($array_diff_view as $val)
		{
			$valueArray = array('AdminUserID' => $this->AdminUserID,
			'IsAllowModify' => self::NotAllowed,'IsAllowView' => self::NotAllowed);
			$result = $this->UpdateByPK(array($val),$valueArray,$rowsUpdated);
		}
		if (!$result->HasError())
		return $result;
		else
		return new Error($result->GetErrorDescription());
	}

	/**
	     * create permissions for admin user
	     */		
	function InsertPermissions()
	{
		$insertedId = 0;
		if(is_array($this->ArrIsAllowModify) || is_array($this->ArrIsAllowView))
		{
			foreach ($this->ArrIsAllowModify as $menuID)
			{
				$result = $this->InsertRecord($this->GetAllowModifyPermissions($menuID), $insertedId);
			}
			if($this->ArrIsAllowView != $this->ArrIsAllowModify)
			{
				foreach ($this->ArrIsAllowView as $menuID)
				{
					$result = $this->InsertRecord($this->GetAllowViewPermissions($menuID), $insertedId);
				}
			}
			if (!$result->HasError())
			return $result;
			else
			return new Error($result->GetErrorDescription());
		}
	}

	/**
	     * get modify permission for given admin module menuid
	     * 
	     * @param string $menuID module menu id
	     */
	function GetAllowModifyPermissions($menuID)
	{
		return array(	'AdminUserID' => $this->AdminUserID,
		'MenuID' => $menuID,
		'IsAllowModify' => self::Allowed ,
		'IsAllowView' => self::Allowed);
	}

	/**
	     * get view permission for given admin module menuid
	     * 
	     * @param string $menuID module menu id
	     */
	function GetAllowViewPermissions($menuID)
	{
		return array(	'AdminUserID' => $this->AdminUserID,
		'MenuID' => $menuID,
		'IsAllowModify' => self::NotAllowed,
		'IsAllowView' => self::Allowed);
	}


	/**
	     * get accessible modules for given admin user id
	     * 
	     * @param int $AdminUserId admin user id
	     * @param string $menuID module menu id
	     * 
	     * @return array accessible admin modules with permissions
	     */
	function GetAvailableModules($AdminUserId,$MenuID=null)
	{
		$query = "SELECT DISTINCT MenuID,IsAllowView,IsAllowModify FROM admin_user_permissions WHERE (IsAllowView=1 or IsAllowModify=1)
	    	and AdminUserID = ".$AdminUserId;
		if($MenuID)
		{
			$query .= " and MenuID='" . $MenuID . "'";
		}
		$query .= " order by IsAllowView desc,IsAllowModify desc";
		$resultModules = DB::ExecuteQuery($query);
		if (!$resultModules->HasError())
		{
			$mCount = 0;
			if (count($resultModules->mResultArray) > 0)
			{
				while ($mCount <count($resultModules->mResultArray))
				{
					$result->mResultArray[$mCount]['MenuID'] = $resultModules->mResultArray[$mCount]['MenuID'];
					$result->mResultArray[$mCount]['IsAllowView'] = $resultModules->mResultArray[$mCount]['IsAllowView'];
					$result->mResultArray[$mCount]['IsAllowModify'] = $resultModules->mResultArray[$mCount]['IsAllowModify'];
					$mCount++;
				}
			}
			return $result->mResultArray;
		}
	}


	/**
		 * This function is used to set a value to
		 * a member given an array of fields and their values.
		 *
		 * @param array $fieldValuesArray
		 */	    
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

	/**
		 * This function is used to get value of permission by menuid and adminuserid
		 *
		 * @param   $menuid  varchar
		 * @param   $adminuserid  int
		 */	    
	function GetPerByMenuId($menuid,$adminuserid)
	{
		$qry="select * from admin_user_permissions where MenuID='$menuid' and AdminUserID='$adminuserid'";

		$res = DB::ExecuteQuery($qry);
		return $res;
	}
}
?>