<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sso extends MY_Controller {

	function __construct()
	{
		parent::__construct();

		/* Standard Libraries of codeigniter are required */
		$this->load->database();
		$this->load->helper('url');

	}

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function login()
	{

		define( 'CERTIFICATE', APPPATH.'sso.tellum.hu.crt' );
		define( 'SSO_TOLERANCE', 5*60 );

		$data = $this->input->get( 'sso_data' );
		$signature = base64_decode( $this->input->get( 'sso_signature' ) );

		$certificate = file_get_contents( CERTIFICATE );

		$pubkeyid = openssl_pkey_get_public( $certificate );

		$ok = openssl_verify( $data, $signature, $pubkeyid );

		openssl_free_key( $pubkeyid );

		if ($ok == 1) {
			$data = json_decode( $data, true );
			$time = $data['time'];

			$email = $data['principal'];

			if( abs( $time - time() ) > SSO_TOLERANCE ){
				error_log( 'SSO error time tolerance breached, user: '.$email );
				$this->require_min_level(10);
				exit;
			}

//			if( $user = _load_user_by_email( $email ) ){
			if( $auth_data = $this->sso_login( $email ) ){
//				_set_logged_user( $user );
				error_log( 'Successful SSO login: '.$email );
				redirect( site_url() );
			}else{
				error_log( 'SSO error user not found: '.$email );
				$this->require_min_level(10);
				exit;
			}
		} elseif ($ok == 0) {
			error_log( 'SSO error unable to verify signature, user: '.$email );
			$this->require_min_level(10);
			exit;
		} else {
			error_log( 'SSO error unknown error, user: '.$email );
			$this->require_min_level(10);
			exit;
		}
	}
}
