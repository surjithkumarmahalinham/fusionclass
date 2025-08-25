<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 05 2009
# DESCRIPTION  : FEASIBILITY CLASS
############################################################################
ob_start();
define ('HOMEPAGE',1);
define ('MEMBER_PAGE',2);
define ('GENERAL',3);
define ('NOHEADER',4);
define('MEMBER_PAGE_V1', 5);
define('NOSESSION', 6);
define ('SERVICENOW_PAGE',7); // added by Ayyanar 06-11-2023
ini_set("memory_limit","250M");
define('HEADER_INCLUSION_ALLOWED', 'fusion_header'); 
require_once(ROOTPATH . "classes/usersession.class.php");
session_start(); // Must come after including the class
# Class related to various System Page related operations
class FUSIONPAGE
{
	public static $profiletabs;
	public static $tabfiles;

	# HttpRequest holds the data in $_POST,$_GET,$_SESSION & $_REQUEST
	public static $formDataObj;

	#Path to the themes folder relative to the system root
	public static $themePath;

	# Name of the default theme folder
	public static $defaultTheme = 'default';

	# Name of the default css file to be linked to the document
	public static $css = 'fusion_style.css';

	#Path to the folder containing image files, relative to the system root.
	public static $imagePath;

	# Database connection resurce
	public static $dbConnForThisPage;

	#Current Page Type
	public static $pageType;

	# Title of the page to be displayed in browsers title bar
	public static $title;

	#Title to be shown within the page
	public static $secondaryTitle;

	#Text to be display on top part
	public static $topText;

	#list of .js files to be linked other than the default one
	public static $externalJsList = array();

	#list of .css files to be linked other than the default one
	public static $externalCssList  = array();

	#Embedded Javascript
	public static $embeddedJs = null;

	#path to the folder containing javascript scripts, relative to the sytem root
	public static $jsPath;

	#any error that occurs due to the user operations
	public static $errorMessage;

	#UserSession holds the information regarding logged in user
	public static $loggedInUser;

	#name of the menu that is to be displayed in the page
	public static $menu = null;

	#list of user types who can access the current page
	public static $accessibleBy = array();

	#Indicates if user is to be validated or not
	public static $validateUser = true;

	#Page Width
	public static $pageWidth = '99%';

	#User details
	public static $userInfo = null;
	public static $groupInfo = null;

	public static $moduleInfo = null;


	#Indicates if session started or not
	public static $sessionStarted  = false;

	#Function name to be called on body onunload event
	public static $onUnload = '';

	#Function name to be called on body onload event
	public static $onLoad= '';

	#ndicates Show headers or not
	public static $showHeaders = false;

	#Indicates Hide footers or not
	public static $hideFooters  = false;

	#Default header class
	public static $headerClass  = "titlePage";

	#Default Value to Display Footer
	public static $showFooter  = true;

	#Stores Current Admin User's View Permission
	public static $viewPermission;

	#Stores Current Admin User's Add/Edit Permission
	public static $modifyPermission;

	#Stores Super Admin Status
	public static $IsSuperAdmin;


	#$secHeaderWidth
	public static $secHeaderWidth;

	#smarty page
	public static $smartyPage = "index.tpl";

	# Shows the Top most Header, leftside bar and second level header according to the page type.
	# @param string $title
	# @param string $secondaryTitle
	# @param boolean $withoutContent
	# @param array $links
	# @param string $secHeaderWidth
	# @param string $header_space
	# 
	public static function showHeader($title,$secondaryTitle=null,$onLoad='',$links=null)
	{
		global $g_RootPath;
		self::$title 			= $title;
		self::$secondaryTitle 	= $secondaryTitle;
		self::$secHeaderWidth 	= $links;
		self::$pageWidth 		= '99%';
		self::$errorMessage = HttpRequest::GetSessionParm('ERROR');
		$file = $_SERVER['PHP_SELF'];
		// print_r(self::$pageType);exit;
		switch (self::$pageType)
		{
			case HOMEPAGE:
				include_once(ROOTPATH."header.php");				
				break;
			case MEMBER_PAGE:
				include_once(ROOTPATH."header.php");				 
				break;
			case GENERAL:
				include_once(ROOTPATH."header.php");
                break;
            case MEMBER_PAGE_V1:
                include_once(ROOTPATH . "top.php");
				break;	
			case NOHEADER:
				include_once(ROOTPATH."no_header.php");
				break;
			case NOSESSION:
				include_once(ROOTPATH."no_session.php"); 
				break;
			case SERVICENOW_PAGE:
				include_once(ROOTPATH."header_servicenow.php"); // added by Ayyanar 06-11-2023
				break;	
			case Registration:
				include_once(ROOTPATH."header_register.php");
				break;
		}
		
	}
	
	#Show Footer
	public static function showFooter()
	{
					
		global $g_RootPath;
		//global $TimerObj;
		//$TimerObj->stop();
         switch (self::$pageType) {
            case MEMBER_PAGE_V1:
                include_once(ROOTPATH . "bootom.php");
                break;
            default:
		include_once(ROOTPATH."footer.php");
         }
	}

	public static function Initialize($pageType=MEMBER_PAGE)
	{
		global $g_RootPath;
                

        if (!empty($_GET)) {
            $_GET = $_GET;
        }
        if (!empty($_POST)) {
            $_POST = $_POST;
        }
        if (!empty($_COOKIE)) { // Fixed typo: should be $_COOKIE not $_COOKIES
            $_COOKIE = $_COOKIE;
		}
if (!self::$sessionStarted) {
        ini_set('session.gc_maxlifetime', 2 * 60 * 60);

        // Use default session handler unless logsession is confirmed working
        $userSessionObj = new logsession();
        session_set_save_handler(
            [$userSessionObj, "open"],
            [$userSessionObj, "close"],
            [$userSessionObj, "read"],
            [$userSessionObj, "write"],
            [$userSessionObj, "destroy"],
            [$userSessionObj, "gc"]
        );

        if (!session_id()) {
            session_start();
        }

        $inactive = 2 * 60 * 60;

        // Session timeout check
        if (isset($_SESSION['timeout'])) {
            $session_life = time() - $_SESSION['timeout'];
            if ($session_life > $inactive) {
                session_unset();
                session_destroy();
                $_SESSION = [];
                header("Location: " . LINK_PATH . "login.php");
                exit;
            }
        }

        $_SESSION['timeout'] = time();
        self::$formDataObj = new HttpRequest();
        self::$sessionStarted = true;

        // Session hijacking check
        $clientHash = md5($_SERVER['REMOTE_ADDR'] . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        if (isset($_SESSION['SIFY_FUSION_PORTAL_REMOTE_ADDR'])) {
            if ($_SESSION['SIFY_FUSION_PORTAL_REMOTE_ADDR'] !== $clientHash) {
                session_regenerate_id(true);
                $_SESSION = [];
                session_destroy();
                header("Location: " . LINK_PATH . "login.php");
                exit;
            }
        } else {
            $_SESSION['SIFY_FUSION_PORTAL_REMOTE_ADDR'] = $clientHash;
        }
    }


		$country = HttpRequest::GetSessionParm('country');
		$language = HttpRequest::GetSessionParm('lang');
		
		if (null == $language)
		{
			$country = HttpRequest::GetRequestParm('country');
			$language = HttpRequest::GetRequestParm('lang');
		}

		if (null == $language)
		{
			$country = 'us';
			$language = 'en';
		}



		I18n::$language = $language;
		I18n::$country = $country;
		I18n::LoadVocabulary();
		I18n::SetSections(array('common'));

		self::$jsPath = $g_RootPath."js/";
		self::$dbConnForThisPage = DB::OpenConnection();
		self::$pageType = $pageType;
		self::$loggedInUser = HttpRequest::GetSessionParm('USER_SESSION');
		self::$userInfo 	= HttpRequest::GetSessionParm("MENU_LIST_".self::$loggedInUser->UserId);

		// print_pre(self::$loggedInUser);

		if(isset(self::$loggedInUser))
		{
			switch (self::$loggedInUser->UserType)
			{
				case 'ADMIN':
					if(empty(self::$userInfo)){
					$objectMap 			= new FUS_GRP_MOD_USERMAPPING();
					self::$userInfo 	= $objectMap->LoadByUserId_NEW(self::$loggedInUser->UserId);
					HttpRequest::SetSessionParm("MENU_LIST_".self::$loggedInUser->UserId,self::$userInfo);
                                        }
				 	break;

				case 'USER':
                                         if(empty(self::$userInfo)){
					$objectMap 			= new FUS_GRP_MOD_USERMAPPING();
					self::$userInfo 	= $objectMap->LoadByUserId_NEW(self::$loggedInUser->UserId);
					HttpRequest::SetSessionParm("MENU_LIST_".self::$loggedInUser->UserId,self::$userInfo);
                    }
					break;
			}


		}




		self::$errorMessage = HttpRequest::GetSessionParm('ERROR');
		
		if(self::$loggedInUser->UserType == 'ADMIN') self::$accessibleBy = array('ADMIN','USER');

		if (self::$validateUser)
		{
			if (self::$pageType == MEMBER_PAGE)
			{
				if (!isset(self::$loggedInUser) || self::$loggedInUser == null)
				{
					self::SetError(new Error(I18n::Get('invalid_access')));
					HttpRequest::Redirect();
				}
				else
				{
					if (!isset(self::$accessibleBy) || null == self::$accessibleBy || count(self::$accessibleBy) == 0)
					{
						self::SetError(new Error("This feature is not available to you."));
						HttpRequest::Redirect();
					}
					if (!in_array(self::$loggedInUser->UserType,self::$accessibleBy))
					{
						self::SetError(new Error("This feature is not available to you."));
						HttpRequest::Redirect(self::GetMemberHomepage());
						 
					}
				}
			}
		}

	}

	public static function InitializeSession()
	{
		//		ini_set('session.gc_maxlifetime', 4*60*60);
		//		session_start();
		//		self::$formDataObj = new HttpRequest();
		//		session_start();
		//		$inactive = 1*60*60;
		//		if(isset($_SESSION['timeout']) ) {
		//			$session_life = time() - $_SESSION['timeout'];
		//			if($session_life > $inactive)
		//			{ session_destroy(); header("Location: ".ROOTPATH."login.php"); }
		//			$_SESSION['ERROR'] =	'Session Expired!';
		//		}
		//		$_SESSION['timeout'] = time();
		//		self::$formDataObj = new HttpRequest();
		//		self::$sessionStarted = true;
	}


	public static function LinkCss($cssFile)
	{

		if(is_array($cssFile))
		{
			foreach($cssFile as $cssFileName)
			{
				echo "<link rel='stylesheet' type='text/css' href='".CSSPATH.$cssFileName."' />";
			}

		}else{

			echo "<link rel='stylesheet' type='text/css' href='".CSSPATH.$cssFile."' />";

		}

	}
	public static function LinkCommonJs()
	{
		//COMMON CSS FILE INCLUDED
		echo	'<script type="text/javascript" src="'.JSPATH.'common.js"></script>';	
                 echo	'<script type="text/javascript" src="'.JSPATH.'validation.js"></script>';		 
		echo	'<script type="text/javascript">
				 var GB_ROOT_DIR = "'.LINK_PATH.'greybox/greybox/";
				 </script>';	 

	}

	public static function LinkCommonCss()
	{

		//COMMON CSS FILE INCLUDED
		if(self::$pageType == NOHEADER){
			echo 	'<link rel="stylesheet" type="text/css" href="'.CSSPATH.'fusion_style_3.css" />';
        }else if(self::$pageType == 5){}else {
			echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui/build/reset-fonts-grids/reset-fonts-grids.css" />';
			echo 	'<link rel="stylesheet" type="text/css" href="'.CSSPATH.self::$css.'" />';
		}
		//echo 	'<link rel="stylesheet" type="text/css" href="'.CSSPATH.'menu.css" />';


	}

	public static function LinkCommonYUI()
	{

		//YUI CSS AND JS FILE INCLUDED#############################################################################################
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui/build/fonts/fonts-min.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui/build/button/assets/skins/sam/button.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui/build/container/assets/skins/sam/container.css" />';
		echo	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui/build/autocomplete/assets/skins/sam/autocomplete.css" />';
		echo	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui/build/datatable/assets/skins/sam/datatable.css" />';
		###########################################################################################################################
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/yahoo-dom-event/yahoo-dom-event.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/connection/connection-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/json/json-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/autocomplete/autocomplete-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/element/element-beta-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/datasource/datasource-beta-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/datatable/datatable-beta-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/utilities/utilities.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/button/button-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui/build/container/container-min.js"></script>';
		###########################################################################################################################

	}

	public static function DemoCommonYUI2()
	{

		### YUI CSS FILE INCLUDED #############################################################################################
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui2/build/fonts/fonts-min.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui2/build/autocomplete/assets/skins/sam/autocomplete.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui2/build/calendar/assets/skins/sam/calendar.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui2/build/datatable/assets/skins/sam/datatable.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui2/build/paginator/assets/skins/sam/paginator.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'yui2/build/reset-fonts-grids/reset-fonts-grids.css" />';
		### YUI JS FILE INCLUDED ############################################################################################
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/yahoo-dom-event/yahoo-dom-event.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/connection/connection-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2//build/json/json-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/calendar/calendar-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/element/element-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/datasource/datasource-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/event-delegate/event-delegate-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/datatable/datatable-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/paginator/paginator-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/datatable/datatable-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui2/build/autocomplete/autocomplete-min.js"></script>';
		###########################################################################################################################

	}

/*	
	############### YUI3 INTEGRATED BY K.SATHISH KUMAR ON 08TH FEB 2013 STARTS HERE #######################
	public static function LinkCommonYUI3()
	{
		
		##################################### YUI CSS FILES #############################################
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_main.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_reset-fonts-grids.css" />'; // New
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_cssbutton.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_paginator.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_datatable.css" />';
		##################################### YUI JS FILES  #############################################
		echo	'<script type="text/javascript" src="'.LINK_PATH.'js/yui3-min.js"></script>';
		#################################################################################################	
	
	}
	############### YUI3 INTEGRATED - Yahoo LIVE URL changed to Offline file URL #######################
	public static function LinkCommonYUI31()
	{
		
		##################################### YUI CSS FILES #############################################
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_main.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_cssbutton.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_paginator.css" />';
		echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_datatable.css" />';
		##################################### YUI JS FILES  #############################################
		//echo	'<script type="text/javascript" src="'.LINK_PATH.'js/yui3-min.js"></script>';
		echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/yui/yui-min.js"></script>';
		#################################################################################################	
	
	}
	############### YUI3 INTEGRATED BY K.SATHISH KUMAR ON 08TH FEB 2013 ENDS HERE #########################

*/

public static function LinkCommonYUI3()

		{

			

			##################################### YUI CSS FILES #############################################

			echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_main.css" />';
			echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_cssbutton.css" />';
			echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_paginator.css" />';
			echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_datatable.css" />';
			##################################### YUI JS FILES  #############################################

			//echo	'<script type="text/javascript" src="'.LINK_PATH.'js/yui3-min.js"></script>';

			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/yui/yui-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/json-parse/json-parse-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/oop/oop-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-custom-base/event-custom-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/dom-core/dom-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/dom-base/dom-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/selector-native/selector-native-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/selector/selector-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-core/node-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-base/node-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-base/event-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-delegate/event-delegate-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-event-delegate/node-event-delegate-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/dom-style/dom-style-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-style/node-style-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-custom-complex/event-custom-complex-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/intl/intl-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-sort/lang/datatable-sort_en.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/escape/escape-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/array-extras/array-extras-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/array-invoke/array-invoke-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/arraylist/arraylist-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-core/attribute-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-observable/attribute-observable-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-extras/attribute-extras-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-base/attribute-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-core/base-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-observable/base-observable-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-base/base-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-build/base-build-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/model/model-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/model-list/model-list-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-core/datatable-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/view/view-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/classnamemanager/classnamemanager-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-head/datatable-head-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-body/datatable-body-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-table/datatable-table-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-complex/attribute-complex-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/pluginhost-base/pluginhost-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/pluginhost-config/pluginhost-config-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-pluginhost/base-pluginhost-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-synthetic/event-synthetic-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-focus/event-focus-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-base/widget-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-htmlparser/widget-htmlparser-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-skin/widget-skin-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-uievents/widget-uievents-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-base/datatable-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-sort/datatable-sort-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-column-widths/datatable-column-widths-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/dom-screen/dom-screen-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-scroll/datatable-scroll-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-pluginhost/node-pluginhost-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/button-core/button-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/button-plugin/button-plugin-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/button-group/button-group-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/querystring-stringify-simple/querystring-stringify-simple-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/io-base/io-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-datatable-paginator/gallery-datatable-paginator-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-paginator-view/gallery-paginator-view-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-paginator/gallery-paginator-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-querybuilder/gallery-querybuilder-min.js"></script>';
            echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-formmgr/gallery-formmgr-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-valuechange/event-valuechange-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-base/autocomplete-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-sources/autocomplete-sources-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-screen/node-screen-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-list/lang/autocomplete-list_en.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-resize/event-resize-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/selector-css2/selector-css2-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/selector-css3/selector-css3-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/shim-plugin/shim-plugin-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-position/widget-position-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-position-align/widget-position-align-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-list/autocomplete-list-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-list-keys/autocomplete-list-keys-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-plugin/autocomplete-plugin-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/text-data-wordbreak/text-data-wordbreak-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/text-wordbreak/text-wordbreak-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-filters/autocomplete-filters-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/highlight-base/highlight-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-highlighters/autocomplete-highlighters-min.js"></script>';
            echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-formmgr/gallery-formmgr-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-node-optimizations/gallery-node-optimizations-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-formmgr-css-validation/gallery-formmgr-css-validation-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-widget-io/gallery-widget-io-min.js"></script>';
			#################################################################################################	



		}



		public static function LinkCommonYUI31()

		{

			

			##################################### YUI CSS FILES #############################################

			echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_main.css" />';

			echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_cssbutton.css" />';

			echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_paginator.css" />';

			echo 	'<link rel="stylesheet" type="text/css" href="'.LINK_PATH.'css/yui3_datatable.css" />';

			##################################### YUI JS FILES  #############################################

			//echo	'<script type="text/javascript" src="'.LINK_PATH.'js/yui3-min.js"></script>';
						echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/yui/yui-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/json-parse/json-parse-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/oop/oop-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-custom-base/event-custom-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/dom-core/dom-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/dom-base/dom-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/selector-native/selector-native-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/selector/selector-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-core/node-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-base/node-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-base/event-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-delegate/event-delegate-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-event-delegate/node-event-delegate-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/dom-style/dom-style-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-style/node-style-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-custom-complex/event-custom-complex-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/intl/intl-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-sort/lang/datatable-sort_en.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/escape/escape-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/array-extras/array-extras-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/array-invoke/array-invoke-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/arraylist/arraylist-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-core/attribute-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-observable/attribute-observable-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-extras/attribute-extras-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-base/attribute-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-core/base-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-observable/base-observable-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-base/base-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-build/base-build-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/model/model-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/model-list/model-list-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-core/datatable-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/view/view-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/classnamemanager/classnamemanager-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-head/datatable-head-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-body/datatable-body-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-table/datatable-table-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/attribute-complex/attribute-complex-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/pluginhost-base/pluginhost-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/pluginhost-config/pluginhost-config-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/base-pluginhost/base-pluginhost-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-synthetic/event-synthetic-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-focus/event-focus-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-base/widget-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-htmlparser/widget-htmlparser-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-skin/widget-skin-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-uievents/widget-uievents-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-base/datatable-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-sort/datatable-sort-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-column-widths/datatable-column-widths-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/dom-screen/dom-screen-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/datatable-scroll/datatable-scroll-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-pluginhost/node-pluginhost-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/button-core/button-core-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/button-plugin/button-plugin-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/button-group/button-group-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/querystring-stringify-simple/querystring-stringify-simple-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/io-base/io-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-datatable-paginator/gallery-datatable-paginator-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-paginator-view/gallery-paginator-view-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-paginator/gallery-paginator-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-querybuilder/gallery-querybuilder-min.js"></script>';
            echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-formmgr/gallery-formmgr-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-valuechange/event-valuechange-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-base/autocomplete-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-sources/autocomplete-sources-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/node-screen/node-screen-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-list/lang/autocomplete-list_en.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/event-resize/event-resize-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/selector-css2/selector-css2-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/selector-css3/selector-css3-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/shim-plugin/shim-plugin-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-position/widget-position-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/widget-position-align/widget-position-align-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-list/autocomplete-list-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-list-keys/autocomplete-list-keys-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-plugin/autocomplete-plugin-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/text-data-wordbreak/text-data-wordbreak-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/text-wordbreak/text-wordbreak-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-filters/autocomplete-filters-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/highlight-base/highlight-base-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/autocomplete-highlighters/autocomplete-highlighters-min.js"></script>';
            echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-formmgr/gallery-formmgr-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-node-optimizations/gallery-node-optimizations-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-formmgr-css-validation/gallery-formmgr-css-validation-min.js"></script>';
			echo	'<script type="text/javascript" src="'.LINK_PATH.'yui3-3.8.1/build/gallery-widget-io/gallery-widget-io-min.js"></script>';			

			#################################################################################################	



		}
	/**
		 * Link external JavaScript files
		 *
		 * @param array $script
		 */
	public static function AddExternalJavaScript($jsScript)
	{

		if(is_array($jsScript))
		{
			foreach($jsScript as $jsFileName)
			{
				echo "<script type='text/javascript' language='javascript' src='".JSPATH.$jsFileName."' ></script>";
			}
		}
		else
		{
			echo "<script type='text/javascript' language='javascript' src='".JSPATH.$jsScript."' ></script>";
		}


	}
	
	public static function AddExternalCSS($cssScript)
	{

		if(is_array($cssScript))
		{
			foreach($cssScript as $cssFileName)
			{
				echo '<link rel="stylesheet" type="text/css" href="'.CSSPATH.$cssFileName.'" />';
			}
		}
		else
		{
			echo '<link rel="stylesheet" type="text/css" href="'.CSSPATH.$cssScript.'" />';
		}


	}



	public static function SetError($errorObj)
	{

		HttpRequest::SetSessionParm('ERROR',$errorObj->ToString());
	}

	public static function RemoveError()
	{
		self::$errorMessage = null;
		HttpRequest::RemoveSessionParm('ERROR');
	}

	public static function GetMemberHomepage($withRootPath=true)
	{
		global $g_RootPath;
		$userSession = HttpRequest::GetSessionParm('USER_SESSION');
		if (null != $userSession)
		{
			switch ($userSession->UserType)
			{
				case 'ADMIN':
					return LINK_PATH."admin/index.php";
					break;
				case 'USER':
					return "home.php";
					break;

			}
		}
		else
		{
			return false;
		}
	}


	// public function assign($tpl_var, $value = null)
	// {
	// 	global $smarty;
	// 	$smarty->assign($tpl_var, $value);
	// }

	// public function display($resource_name, $cache_id = null, $compile_id = null)
	// {
	// 	global $smarty;
	// 	$smarty->display($resource_name, $cache_id, $compile_id);
	// }
protected static $smarty;
	public static function init() {
        if (!self::$smarty) {
            self::$smarty = new Smarty();
            // set template directories if needed
            // self::$smarty->setTemplateDir(__DIR__ . "/templates/");
            // self::$smarty->setCompileDir(__DIR__ . "/templates_c/");
        }
    }

    public static function assign($key, $value) {
        self::init();
        self::$smarty->assign($key, $value);
    }

    public static function display($tpl) {
        self::init();
        self::$smarty->display($tpl);
    }

	public static  function can_start_session(){
		if(!empty($_REQUEST['PHPSESSID'])) {
			return true;
		}
		$session_id = session_id();
		return empty($session_id) ? true : false;
	}




	public static  function startSession(){

		//		print_r($_GET);

		if(isset($_REQUEST['MSID'])) {
			session_id($_REQUEST['MSID']);
			session_start();
			if(isset($_SESSION['user_id']) && isset($_SESSION['seamless_login'])){
				unset ($_SESSION['seamless_login']);
			}else{
				if(isset($_COOKIE['PHPSESSID'])){
					setcookie('PHPSESSID', '', time()-42000, '/');
				}

				session_destroy();
				exit('Not a valid entry method');
			}
		}else{
			if(self::can_start_session()){
				//				print_r($_SESSION);
				session_start();
			}
		}

		self::$formDataObj = new HttpRequest();
		self::$sessionStarted = true;

	}


	public static function endSession(){

		session_destroy();
	}



}


/**
	 * Un-quote given string 
	 *
	 * @param string $value
	 * @return string
	 * */
function astrip($value)
{
	$value = is_array($value) ?	array_map('astrip', $value) : $value = stripslashes($value);
	return $value;
}

/**
	 *  Class for Errors related operations
	 * 
	 * @author Gateway
	 * @package Feedisclosure
	 * 
	 */

class FusionError
{
	/**
		 * Error No
		 *
		 * @var int
		 */
	public $errNo;

	/**
		 * Error Message
		 *
		 * @var string
		 */
	public $errMsg;

	/**
		 * Error Description
		 *
		 * @var string
		 */
	public $errDesc;

	/**
		 * Class Constructor
		 *
		 * @param string $msg
		 * @param string $desc
		 * @param int $no
		 */		
	public function __construct($msg=null,$desc=null,$no=null)
	{
		$this->errNo = $no;
		$this->errMsg = $msg;
		$this->errDesc = $desc;
	}

	/**
		 * Get Custom String representation of given object
		 *
		 * @return string
		 */		
	public function ToString()
	{
		$msg  = '';
		if (null != $this->errNo)
		$msg .= $this->errNo.": ";
		if (null != $this->errMsg)
		$msg .= $this->errMsg;
		if (null != $this->errDesc)
		$msg .= "\\n".$this->errDesc;
		return $msg;
	}


}
?>
