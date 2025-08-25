<?php
############################################################################
# ORGANIZATION : SIFY TECHNOLOGIES LIMITED
# DEVELOPED BY : KARUPPAIAH.R
# DATE		   : FRIDAY, JUNE 22 2009
# DESCRIPTION  : I18n CLASS
############################################################################
class I18n{

	public static $language;
	public static $country;
	public static $currentLocale;
	public static $escapeResults = true;
	public static $localeId = null;
	private static $vocabulary;
	private static $errorMsgXml;
	private static $sectionsToSearch = array();
	private static $sectionsToSearchString = "";
	private static $localeIdMap = array('en_us' => 1033);


	public static function LoadVocabulary(){
		 
		$className = strtolower(self::$language.(null != self::$country ? '_'.self::$country : '' ));
		self::$currentLocale = $className;
		if (isset(self::$localeIdMap[self::$currentLocale]))
		self::$localeId = self::$localeIdMap[self::$currentLocale];
		self::$errorMsgXml = simplexml_load_file(ROOTPATH."classes/i18n_classes/ErrorMsg_".$className.".xml");
		self::$vocabulary = simplexml_load_file(ROOTPATH."classes/i18n_classes/messages_".$className.".xml");
	}

	public static function UnLoadVocabulary(){
		self::$vocabulary = null;
		self::$errorMsgXml = null;
	}

	public static function Get($string){

		 
		$words = self::$vocabulary->xpath("/locale/vocabulary/section[".self::$sectionsToSearchString."]/word[@key='".$string."']");

		$returnValue = '';
		 
		$returnValue = trim($words[0]);
		return (null != $returnValue) ? ((self::$escapeResults) ? addslashes($returnValue) : $returnValue) : '';
	}

	public static function GetErrorMsg($nodeKeyName, $sectionName='common')
	{
		 
		//if (is_object(self::$errorMsgXml))
		{
			$messageNode = self::$errorMsgXml->xpath("/messages/section[@name='".$sectionName."']/node[@key='".$nodeKeyName."']");
			return trim($messageNode[0]->value);
			//} else {
			//exit();
			//return "";
		}
	}

	public static function SetSections($sections){
		foreach ($sections as $section)
		self::$sectionsToSearch[] = $section;

		if (count(self::$sectionsToSearch) > 0)
		self::$sectionsToSearch = array_unique(self::$sectionsToSearch);
 

		self::$sectionsToSearchString = implode("' or @name='",self::$sectionsToSearch);
		self::$sectionsToSearchString = "@name='".self::$sectionsToSearchString."'";
	}

	public static function GetDateTimeFormat(){
		$format = self::$vocabulary->xpath("/locale/date-time/date-time-format");
		return trim($format[0]);
	}

	public static function GetDateFormat(){
		$format = self::$vocabulary->xpath("/locale/date-time/date-format");
		return trim($format[0]);
	}
	public static function GetTimeFormat(){
		$format = self::$vocabulary->xpath("/locale/date-time/time-format");
		return trim($format[0]);
	}

	public static function GetLocaleId(){
		return self::$localeId;
	}
}

?>