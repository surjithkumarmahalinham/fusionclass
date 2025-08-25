<?php

	/**
	 * If any word seems to be a quiet common word that
	 * could be used frequently, include it within the 
	 * 'common vocabulary' doc comments since that would help
	 * maintaining them easily. Also categorize the 
	 * vocabulary according to context to make maintenance easy.
	 */
	 
	include_once ($g_RootPath."classes/i18n_classes/vocab.class.php"); 

	class en_us implements Vocabulary{
		private $words = array();
		
		function __construct(){
			$this->_load();
		}
		
		function _load(){
		
			$this->words = array(
				
				/**@#+ common vocabulary */		
				'consumer' => 'Consumer',
				'company' => 'Company',
				'business' => 'Business',
				'home_address' => 'Home Address',
				'zipcode' => 'Zip Code',
				'phone_home' => 'Phone Home',
				'email' => 'E-Mail',
				'password' => 'Password',
				're_enter_password' => 'Re-enter password',
				'mailing_address' => 'Mailing Address',
				'first_name' => 'First Name',
				'last_name' => 'Last Name',
				'city' => 'City',
				'state' => 'State',
				'office_phone' => 'Office',
				'cell' => 'Cell',
				'office' => 'Office',
		
				/**@#- */
				
				/**@#+ vocabulary for the Registration process */		
				'registration_type' => 'Registration Type',
				'profile' => 'Profile',
				'membership_terms' => 'Membership Terms',
				'review' => 'Review',
				'step_1' => 'Step-1',
				'step_2' => 'Step-2',
				'step_3' => 'Step-3',
				'step_4' => 'Step-4',
				'same_as_home' => 'Same as home?',
				/**@#- */
			
				/**@#+ vocabulary for the tabsheet at the right of the homepage */			
				'real_estate' => 'Real Estate',
				'financial' => 'Financial',
				'accounting' => 'Accounting',
				'attorney' => 'Attorney'
				/**@#- */
				
			);
		
		}
		
		function Get($word){
			
			if (isset($this->words[trim($word)]))
				return $this->words[trim($word)];
			else
				return '';
		}
	}

?>