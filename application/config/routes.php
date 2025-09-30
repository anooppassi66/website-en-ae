<?php
defined('BASEPATH') or exit ('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'home';
$route['about'] = 'about/index/$1';
$route['privacy-policy/(.*)'] = 'privacy_policy/index/$1';
$route['disclaimer/(.*)'] = 'disclaimer/index/$1';
$route['about/(.*)'] = 'about/about1/$1';
$route['services/(.*)'] = 'services/index/$1';
$route['services/(.*)'] = 'services/services1/$1';
$route['industries/(.*)'] = 'industries/index/$1';
$route['industries/(.*)'] = 'industries/industries1/$1';
$route['insights'] = 'insights/index/$1';
$route['insight/(.*)'] = 'insights/insights1/$1';
$route['blogs'] = 'blog/index/$1';
$route['blog/(.*)'] = 'blog/blog1/$1';
$route['news/(.*)'] = 'news/index/$1';
$route['careers'] = 'careers/index/$1';
$route['career-details/(.*)'] = 'careers/career1/$1';
$route['contact/(.*)'] = 'contact/index/$1';

$route['esr_reporting/(.*)'] = 'esr_reporting/index/$1';
$route['foreign_portfolio_investments/(.*)'] = 'foreign_portfolio_investments/index/$1';
$route['how_to_set_up_a_company_in_dubai_freezone_ifza/(.*)'] = 'how_to_set_up_a_company_in_dubai_freezone_ifza/index/$1';
$route['general_data_protection_regulation/(.*)'] = 'general_data_protection_regulation/index/$1';
$route['key_changes_under_new_uae_labour_law/(.*)'] = 'key_changes_under_new_uae_labour_law/index/$1';
$route['uae_labour_law/(.*)'] = 'uae_labour_law/index/$1';
$route['offshore_company_formation_in_uae/(.*)'] = 'offshore_company_formation_in_uae/index/$1';
$route['company_formation_in_qatar/(.*)'] = 'company_formation_in_qatar/index/$1';
$route['vital_clauses_of_shareholders_agreement/(.*)'] = 'vital_clauses_of_shareholders_agreement/index/$1';
$route['self_employed_taxes_in_canada/(.*)'] = 'self_employed_taxes_in_canada/index/$1';
$route[' company_formation_trade_licenses_and_business_setup_ded_dubai/(.*)'] = 'company_formation_trade_licenses_and_business_setup_ded_dubai/index/$1';
$route['how_long_does_it_take_to_set_up_a_company_in_singapore/(.*)'] = 'how_long_does_it_take_to_set_up_a_company_in_singapore/index/$1';
$route['benefits_of_incorporating_your_business_in_singapore/(.*)'] = 'benefits_of_incorporating_your_business_in_singapore/index/$1';
$route['forming_your_company_in_dubai/(.*)'] = 'forming_your_company_in_dubai/index/$1';
$route['list_documents_required_to_start_company_in_usa/(.*)'] = 'list_documents_required_to_start_company_in_usa/index/$1';
$route['costs_of_company_incorporation_in_singapore/(.*)'] = 'costs_of_company_incorporation_in_singapore/index/$1';
$route['costs_involved_in_company_formation_in_usa/(.*)'] = 'costs_involved_in_company_formation_in_usa/index/$1';
$route['india_to_use_artificial_intelligence_machine_learning_tax_assessments/(.*)'] = 'india_to_use_artificial_intelligence_machine_learning_tax_assessments/index/$1';
$route['sabka_vishwas_legacy_dispute_resolution_scheme/(.*)'] = 'sabka_vishwas_legacy_dispute_resolution_scheme/index/$1';

$route['how_to_select_a_state_for_company_incorporation_in_usa/(.*)'] = 'how_to_select_a_state_for_company_incorporation_in_usa/index/$1';





$route['blogs_page/(.*)'] = 'blogs_page/list_documents_required_to_start_company_in_usa/$1';

$route['locations/(.*)'] = 'locations/index/$1';
$route['locations/(.*)'] = 'locations/locations1/$1';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;
$route['ajax-request'] = 'home/qty';
$route['ajax-requestPost']['post'] = 'home/qty';

//country routes
// $route['en-au'] = 'locations/australia';
// $route['en-in'] = 'locations/india';
// $route['en-hk'] = 'locations/hongkong';
// $route['en-sg'] = 'locations/singapore';
// $route['en-za'] = 'locations/africa';
// $route['en-ae'] = 'locations/uae';
// $route['en-gb'] = 'locations/uk';
// $route['en-qa'] = 'locations/qatar';
// $route['en-eg'] = 'locations/egypt';
// $route['en-sa'] = 'locations/ksa';
// $route['en-ca'] = 'locations/canada';
// $route['en-us'] = 'locations/usa';
