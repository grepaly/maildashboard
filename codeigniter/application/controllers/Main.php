<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Main extends MY_Controller {
 
function __construct()
{
	parent::__construct();

	/* Standard Libraries of codeigniter are required */
	$this->load->database();
	$this->load->helper('url');
	/* ------------------ */ 

	$this->load->library('grocery_CRUD');

}

public function index(){
	$this->require_min_level(1);
	$this->_output = array();
	$this->set_js_files();
	$this->set_css_files();
	$this->_output['output'] = "<h1>Welcome to the mail admin!</h1>";
	$this->_output['output'] .= '<p>'.anchor( 'main/user/add', 'New user', 'class="btn btn-primary"' ).'</p>';
	$this->_output['output'] .= '<p>'.anchor( 'main/alias/add', 'New alias', 'class="btn btn-primary"' ).'</p>';
	$this->_output['output'] .= '<p>'.anchor( 'main/domain/add', 'New domain', 'class="btn btn-primary"' ).'</p>';
	$this->_output['output'] .= '<p>'.anchor( 'main/acl/add', 'New ACL', 'class="btn btn-primary"' ).'</p>';
	$this->_example_output( $this->_output );
}

private function set_js( $js_file ){
	$this->_output['js_files'][sha1($js_file)] = base_url().$js_file;
}

private function set_css( $css_file ){
	$this->_output['css_files'][sha1($css_file)] = base_url().$css_file;
}

private function set_js_files(){
	$this->set_js( 'assets/grocery_crud/js/jquery-1.11.1.min.js' );
	$this->set_js( 'assets/grocery_crud/themes/bootstrap-v4/build/js/global-libs.min.js' );
	$this->set_js( 'assets/grocery_crud/themes/bootstrap-v4/js/jquery-plugins/gc-dropdown.min.js' );
	$this->set_js( 'assets/grocery_crud/themes/bootstrap-v4/js/jquery-plugins/gc-modal.min.js' );
	$this->set_js( 'assets/grocery_crud/themes/bootstrap-v4/js/jquery-plugins/bootstrap-growl.min.js' );
	$this->set_js( 'assets/grocery_crud/themes/bootstrap-v4/js/jquery-plugins/jquery.print-this.js' );
	$this->set_js( 'assets/grocery_crud/themes/bootstrap-v4/js/datagrid/gcrud.datagrid.js' );
	$this->set_js( 'assets/grocery_crud/themes/bootstrap-v4/js/datagrid/list.js' );
}

private function set_css_files(){
	$this->set_css( 'assets/grocery_crud/themes/bootstrap-v4/css/bootstrap/bootstrap.min.css' );
	$this->set_css( 'assets/grocery_crud/themes/bootstrap-v4/css/elusive-icons/css/elusive-icons.min.css' );
	$this->set_css( 'assets/grocery_crud/themes/bootstrap-v4/css/common.css' );
	$this->set_css( 'assets/grocery_crud/themes/bootstrap-v4/css/list.css' );
	$this->set_css( 'assets/grocery_crud/themes/bootstrap-v4/css/general.css' );
	$this->set_css( 'assets/grocery_crud/themes/bootstrap-v4/css/plugins/animate.min.css' );
	$this->set_css( 'assets/grocery_crud/themes/bootstrap-v4/css/main.css' );
}

public function user(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_subject('User');
		$crud->set_table('virtual_users');
		$crud->columns('email', 'display_name', 'enabled', 'disk_usage', 'last_login', 'account', 'language');
#		$crud->fields('email', 'display_name', 'enabled', 'password', 'password_verify');
#		$crud->change_field_type('password');
#		$crud->change_field_type('password_verify');
		$crud->add_action( 'Change password', '', '', '', array( $this,'change_password_link') );
		$crud->callback_before_insert(array($this,'unset_verification'));
		$crud->callback_before_update(array($this,'unset_verification'));
#		$crud->set_rules('password_verify', 'Verify Password', 'required|matches[password]');

		$crud->callback_after_insert(array($this, 'update_all'));
		$crud->callback_after_update(array($this, 'update_all'));
		$crud->callback_after_delete(array($this, 'update_all'));

		$output = $crud->render();
		$this->_example_output($output);
	}
}

function change_password_link( $primary_key, $row )
{
	return site_url('main/change_password').'/'.$primary_key;
}


function change_password()
{
	if( ! $this->require_min_level(1) ){
		exit;
	}
	$this->_output = array();
	$this->set_js_files();
	$this->set_css_files();

	$this->load->library('form_validation');

	if( $this->input->post() ){
		$validate_data = $this->input->post();
		$validate_data['email'] = $this->input->post('user_part').'@'.$this->input->post('domain');
		$this->form_validation->set_data( $validate_data );
	}

	$this->form_validation->set_rules('password', 'password', 'required|min_length[8]');
	$this->form_validation->set_rules('passconf', 'password Confirmation', 'required|matches[password]');

	$last = $this->uri->total_segments();
	$id = $this->uri->segment($last);

	if ($this->form_validation->run() == FALSE){
		$viewdata['form_open'] = form_open();

		$rows = $this->db->query(
			'SELECT * FROM virtual_users '
			.' WHERE id='.$this->db->escape( $id ) )->result_array();

		$viewdata['display_name'] = $rows[0]['display_name'];
		$viewdata['email'] = $rows[0]['email'];

		$this->_output['output'] = $this->load->view('change_password', $viewdata, TRUE);

		$this->_example_output( $this->_output );
	}else{
		$this->_output['output'] = 'Success';

		$hash = '{SHA512-CRYPT}';
		$salt = "";
		$salt_chars = array_merge( range('A','Z'), range('a','z'), range(0,9) );
		for( $i=0; $i < 8; $i++ ){
			$salt .= $salt_chars[ array_rand( $salt_chars ) ];
		}
		$hash .= crypt( set_value('password'), '$6$'.$salt);

		$data = array(
			'password'     => $hash,
		);

		$this->db->where( 'id', $id );
		$this->db->update( 'virtual_users', $data );
		$this->update_all();

		$this->db->where( 'id', $id );
		$a = $this->db->get('virtual_users')->row_array();

		$cmd = '/usr/bin/sudo /usr/bin/doveadm kick '.escapeshellarg( $a['email'] );
		error_log( $cmd );
		system( $cmd );

		redirect( site_url( 'main/user/read/'.$id ) ) ;
	}
}

public function user_add(){
	if( ! $this->require_min_level(1) ){
		exit;
	}
	$this->_output = array();
	$this->set_js_files();
	$this->set_css_files();

	$this->load->library('form_validation');

	if( $this->input->post() ){
		$validate_data = $this->input->post();
		$validate_data['email'] = $this->input->post('user_part').'@'.$this->input->post('domain');
		$this->form_validation->set_data( $validate_data );
		$this->form_validation->set_rules('email' , 'email address', 'required|valid_email|is_unique[virtual_users.email]');
	}

	$this->form_validation->set_rules('display_name', 'display name', 'required');
	$this->form_validation->set_rules('user_part', 'user part', 'required');
	$this->form_validation->set_rules('password', 'password', 'required|min_length[8]');
	$this->form_validation->set_rules('passconf', 'password Confirmation', 'required|matches[password]');

	if ($this->form_validation->run() == FALSE){
		$viewdata['form_open'] = form_open();
		$rows = $this->db->query('SELECT name FROM virtual_domains')->result_array();
		$domains = array();
		foreach( $rows as $row ){
			$domains[$row['name']] = $row['name'];
		}
		$viewdata['domains'] = $domains;
		$this->_output['output'] = $this->load->view('user_add', $viewdata, TRUE);
		$this->_example_output( $this->_output );
	}else{
		$this->_output['output'] = 'Success';

		$hash = '{SHA512-CRYPT}';
		$salt = "";
		$salt_chars = array_merge( range('A','Z'), range('a','z'), range(0,9) );
		for( $i=0; $i < 8; $i++ ){
			$salt .= $salt_chars[ array_rand( $salt_chars ) ];
		}
		$hash .= crypt( set_value('password'), '$6$'.$salt);

		$fields = array(
			'display_name' => set_value('display_name'),
			'email'        => set_value('email'),
			'account'      => set_value('account'),
			'language'     => set_value('language'),
			'password'     => $hash,
			'enabled'      => 't',
			'directory'    => 'maildir:/mail/'.set_value('domain').'/'.set_value('user_part').'/',
			'home'         => '/mail/'.set_value('domain').'/'.set_value('user_part').'/home/',
			'automation_secret' => '',
			'active'       => 't',
		);
		$sql = $this->db->insert( 'virtual_users', $fields );

		$this->update_all();

		$cmd = '/usr/bin/sudo /root/create_maildir_user.sh '
			.escapeshellarg( set_value('domain') ).' '.escapeshellarg( set_value('user_part') );
		`$cmd`;

		$query = $this->db->query('SELECT LAST_INSERT_ID()');
		$row = $query->row_array();

		redirect( site_url( 'main/user/read/'.$row['LAST_INSERT_ID()'] ) ) ;
	}
}

public function alias(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_table('virtual_aliases');
		$crud->callback_after_insert(array($this, 'update_all'));
		$crud->callback_after_update(array($this, 'update_all'));
		$crud->callback_after_delete(array($this, 'update_all'));
		$output = $crud->render();
		$this->_example_output($output);
	}
}

public function domain(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_subject('Domain');
		$crud->set_table('virtual_domains');
		$crud->callback_after_insert(array($this, 'insert_domain'));
		$crud->callback_before_update(array($this, 'update_domain')); // before!
		$crud->callback_before_delete(array($this, 'delete_domain')); // before!
		$output = $crud->render();
		$this->_example_output($output);
	}
}

public function acl(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_table('mailbox_acl');
		$crud->callback_after_insert(array($this, 'update_acl'));
		$crud->callback_after_update(array($this, 'update_acl'));
		$crud->callback_after_delete(array($this, 'update_acl'));
		$output = $crud->render();
		$this->_example_output($output);
	}
}

public function update_domain( $post_array, $primary_key ){
	$this->db->where( 'id', $primary_key );
	$domain = $this->db->get('virtual_domains')->row_array();
	$old_filename = '/usr/share/rainloop/data/_data_/_default_/domains/'.$domain['name'].'.ini';

	$new_filename = '/usr/share/rainloop/data/_data_/_default_/domains/'.$post_array['name'].'.ini';

	error_log( 'Renaming domain file from '.$old_filename.' to '.$new_filename );

	rename( $old_filename, $new_filename );

	$this->update_smtp_server();
	$this->update_acl();
}

public function insert_domain( $post_array, $primary_key ){
	$filename = '/usr/share/rainloop/data/_data_/_default_/domains/'.$post_array['name'].'.ini';
	$content = <<<END
imap_host = "mail.tellum.hu"
imap_port = 993
imap_secure = "SSL"
imap_short_login = Off
sieve_use = On
sieve_allow_raw = Off
sieve_host = "localhost"
sieve_port = 4190
sieve_secure = "None"
smtp_host = "mail.tellum.hu"
smtp_port = 587
smtp_secure = "TLS"
smtp_short_login = Off
smtp_auth = On
smtp_php_mail = Off
white_list = ""

END;

	error_log( 'Creating domain file '.$filename );

	file_put_contents( $filename, $content );

	$cmd = '/usr/bin/sudo /root/create_maildir_domain.sh '.escapeshellarg( $post_array['name'] );
	`$cmd`;

	$this->update_smtp_server();
	$this->update_acl();
}

public function delete_domain( $primary_key ){
	$this->db->where( 'id', $primary_key );
	$domain = $this->db->get('virtual_domains')->row_array();
	$filename = '/usr/share/rainloop/data/_data_/_default_/domains/'.$domain['name'].'.ini';

	error_log( 'Deleting domain file '.$filename );

	unlink( $filename );

	$this->update_smtp_server();
	$this->update_acl();
	return( true );
}

public function update_all(){
	$this->update_smtp_server();
	$this->update_acl();
}

public function update_acl(){
	$this->update_rainloop_config();
}

public function update_smtp_server(){
	`/usr/bin/update_emails.sh`;
}

public function update_rainloop_config(){
	define( 'RAINLOOP_CFG_DIR', '/usr/share/rainloop/data/_data_/_default_/storage/cfg/' );
//	echo( '<pre>' );

	$users = $this->db->query('SELECT * FROM virtual_users')->result_array();
	foreach( $users as $user ){
#		print_r( $user );

		$dir = RAINLOOP_CFG_DIR.substr( $user['email'], 0, 2 ).'/'.$user['email'].'/';
		$this->make_sure_directory_exists( $dir );
		$file = $dir.'identities';

		$this->update_identity_file( $file, $user );
	}

	$valid_account_files = array();

	$main_users = $this->db->query('SELECT DISTINCT user, automation_secret '
		.' FROM mailbox_acl, virtual_users '
		.' WHERE virtual_users.email=mailbox_acl.user;')->result_array();
	foreach( $main_users as $main_user ){

		if( empty( $main_user['automation_secret'] ) ){
			$secret = substr( `pwgen 64 1`, 0, 64 );
			$this->db->query( 'UPDATE virtual_users '
				.' SET automation_secret='.$this->db->escape($secret)
				.' WHERE email='.$this->db->escape($main_user['user']) );
			$main_user['automation_secret'] = $secret;
		}

		//print_r( $main_user );
		$sub_users = $this->db->query(
			'SELECT DISTINCT virtual_users.* FROM mailbox_acl, virtual_users '
			.' WHERE mailbox_acl.mailbox=virtual_users.email '
			.' AND mailbox_acl.user='.$this->db->escape($main_user['user'])
			.' OR virtual_users.email='.$this->db->escape($main_user['user'])
			)->result_array();
		$mailboxes = array();
		foreach( $sub_users as $sub_user ){
			// print_r($sub_user);
			// print_r($sub_user);
			$mailboxes[$sub_user['email']] = array(
				'0' => 'token',
				'1' => $sub_user['email'],
				'2' => $sub_user['email'].'@@rainloop',
				'3' => $main_user['automation_secret'],
				'4' => 'da4804949398f905dcef757ac82cf2c0',
				'5' => '',
				'6' => $main_user['user'],
				'7' => '7b37662c72ab5c832114694ff851562b',
				'8' => '',
				'9' => '',
				'10' => 0,
			);

			$dir = RAINLOOP_CFG_DIR.substr( $main_user['user'], 0, 2 ).'/'.$main_user['user'].'/'.$sub_user['email'].'/';
			$this->make_sure_directory_exists( $dir );
			$file = $dir.'identities';

			$this->update_identity_file( $file, $sub_user );
		}
		$dir = RAINLOOP_CFG_DIR.substr( $main_user['user'], 0, 2 ).'/'.$main_user['user'].'/';
		$this->make_sure_directory_exists( $dir );
		$file = $dir.'accounts';
		//print_r( $file );
		$this->update_accounts_file( $file, $mailboxes );
		array_push( $valid_account_files, $file );
	}

	$all_files = `find /usr/share/rainloop/data/_data_/_default_/storage/cfg/`;
	$files = explode( "\n", $all_files );
	foreach( $files as $file ){
		if( substr( $file, -9 ) == '/accounts' ){
			if( !in_array( $file, $valid_account_files ) ){
				unlink( $file );
			}
		}
	}
}

function make_sure_directory_exists( $dir ){
	if( ! is_dir( $dir ) ){
		mkdir( $dir, 0755, true );
	}
}

function update_accounts_file( $file, $mailboxes ){
	//print_r($mailboxes);
	$key = file_get_contents( '/srv/mail.tellum.hu_dashboard/data/rainloop_xxtea_key' );

	$result = array();
	foreach( $mailboxes as $mailbox => $data ){
		$serialized = serialize( $data );
		$encrypted = XxteaEncrypt( $serialized, $key );
		$encoded = UrlSafeBase64Encode( $encrypted );
		$result[ $mailbox ] = $encoded;
	}
	//print_r( $result );

	file_put_contents( $file, json_encode( $result, JSON_FORCE_OBJECT ) );
}

function update_identity_file( $file, $user ){
	$identities = array();

	if( is_file( $file ) ){
		$json = file_get_contents( $file );
		$identities = json_decode( $json, true );
		while( isset( $identities[0] ) ){
			$identities = $identities[0];
		}
		// echo 'Updating '.$file."<br/>";
	}

	if( !isset( $identities['Id'] ) ){
		$identities['Id'] = '';
	}

	if( !isset( $identities['ReplyTo'] ) ){
		$identities['ReplyTo'] = '';
	}

	if( !isset( $identities['Bcc'] ) ){
		$identities['Bcc'] = '';
	}

	if( !isset( $identities['Signature'] ) ){
		$identities['Signature'] = '';
	}

	if( !isset( $identities['SignatureInsertBefore'] ) ){
		$identities['SignatureInsertBefore'] = false;
	}

	$identities["Email"] = $user['email'];
	$identities["Name"] = $user['display_name'];

	$json = '['.json_encode( $identities ).']';
	file_put_contents( $file, $json );
}

public function failed_login(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_table('failed_login');
		$output = $crud->render();
		$this->_example_output($output);
	}
}

public function roundcube_vacation_aliases(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_table('roundcube_vacation_aliases');
		$output = $crud->render();
		$this->_example_output($output);
	}
}

public function roundcube_vacation(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_table('roundcube_vacation');
		$crud->columns('email', 'name', 'subject', 'active', 'body' );
		$crud->unset_texteditor('body');
		$crud->unset_texteditor('cache');
		$output = $crud->render();
		$this->_example_output($output);
	}
}

public function roundcube_vacation_notification(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_table('roundcube_vacation_notification');
		$output = $crud->render();
		$this->_example_output($output);
	}
}

public function rainloop_autoreply(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_table('rainloop_autoreply');
		$crud->unset_texteditor('body');
		$output = $crud->render();
		$this->_example_output($output);
	}
}

public function rainloop_vacation_notification(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_table('rainloop_vacation_notification');
		$output = $crud->render();
		$this->_example_output($output);
	}
}

public function users(){
	if( $this->require_min_level(1) ){
		$crud = new grocery_CRUD();
		$crud->set_table('users');
		$output = $crud->render();
		$this->_example_output($output);
	}
}


public function logout()
{
	$this->authentication->logout();

	// Set redirect protocol
	$redirect_protocol = USE_SSL ? 'https' : NULL;

	redirect( site_url( LOGIN_PAGE . '?' . AUTH_LOGOUT_PARAM . '=1', $redirect_protocol ) );
}

	/**
	* This login method only serves to redirect a user to a
	* location once they have successfully logged in. It does
	* not attempt to confirm that the user has permission to
	* be on the page they are being redirected to.
	*/
	public function login()
	{
		// Method should not be directly accessible
		if( $this->uri->uri_string() == 'examples/login')
			show_404();

		if( strtolower( $_SERVER['REQUEST_METHOD'] ) == 'post' )
		{
			$this->require_min_level(1);
		}

		$this->setup_login_form();

		$this->_output = array();
		$this->set_js_files();
		$this->set_css_files();

		$this->_output['not_logged_in'] = true;

		// Redirect to specified page
		$redirect = $this->input->get(AUTH_REDIRECT_PARAM)
			? '?' . AUTH_REDIRECT_PARAM . '=' . $this->input->get(AUTH_REDIRECT_PARAM)
			: '?' . AUTH_REDIRECT_PARAM . '=' . config_item('default_login_redirect');

		// Set the link protocol
		$link_protocol = USE_SSL ? 'https' : NULL;

		// Load URL helper for the site_url function
		$this->load->helper('url');

		$login_url = site_url( LOGIN_PAGE . $redirect, $link_protocol );
		$viewdata['form_open'] = form_open( $login_url, ['class' => 'std-form'] );
		$this->_output['output'] = $this->load->view('login', $viewdata, TRUE);
#		$this->_output['output'] = <<<END
#<h1>Login</h1>
#$form_open
#<label for="login_string" class="form_label">Username or Email</label>
#<input type="text" name="login_string" id="login_string" class="form_input" autocomplete="off" maxlength="255" /><br/>
#<label for="login_pass" class="form_label">Password</label>
#<input type="password" name="login_pass" id="login_pass" class="form_input password" autocomplete="off" readonly="readonly" onfocus="this.removeAttribute('readonly');" />
#<input type="submit" name="submit" value="Login" id="submit_button"  />
#</form>
#END;
		$this->_example_output( $this->_output );

#		$html = $this->load->view('examples/page_header', '', TRUE);
#		$html .= $this->load->view('examples/login_form', '', TRUE);
#		$html .= $this->load->view('examples/page_footer', '', TRUE);

#		echo $html;
	}


function _example_output($output = null)
{
	$this->load->view('our_template.php', $output);
}
function unset_verification($post_array){
	unset( $post_array['password_verify'] );
	return $post_array;
}

}


/* End of file Main.php */
/* Location: ./application/controllers/Main.php */


function UrlSafeBase64Decode($sValue){
	$sValue = \rtrim(\strtr($sValue, '-_.', '+/='), '=');
	return Base64Decode(\str_pad($sValue, \strlen($sValue) + (\strlen($sValue) % 4), '=', STR_PAD_RIGHT));
}

function UrlSafeBase64Encode($sValue)
{
	return \rtrim(\strtr(\base64_encode($sValue), '+/', '-_'), '=');
}

function Base64Decode($sString) {
	$sResultString = \base64_decode($sString, true);
	if (false === $sResultString)
	{
		$sString = \str_replace(array(' ', "\r", "\n", "\t"), '', $sString);
		$sString = \preg_replace('/[^a-zA-Z0-9=+\/](.*)$/', '', $sString);

		if (false !== \strpos(\trim(\trim($sString), '='), '='))
		{
			$sString = \preg_replace('/=([^=])/', '= $1', $sString);
			$aStrings = \explode(' ', $sString);
			foreach ($aStrings as $iIndex => $sParts)
			{
				$aStrings[$iIndex] = \base64_decode($sParts);
			}

			$sResultString = \implode('', $aStrings);
		}
		else
		{
			$sResultString = \base64_decode($sString);
		}
	}

	return $sResultString;
}



function XxteaDecrypt($sEncriptedString, $sKey)
{
	if (0 === \strlen($sEncriptedString))
	{
		return '';
	}

	$aV = str2long($sEncriptedString, false);
	$aK = str2long($sKey, false);

	if (\count($aK) < 4)
	{
		for ($iIndex = \count($aK); $iIndex < 4; $iIndex++)
		{
			$aK[$iIndex] = 0;
		}
	}

	$iN = \count($aV) - 1;

	$iZ = $aV[$iN];
	$iY = $aV[0];
	$iDelta = 0x9E3779B9;
	$iQ = \floor(6 + 52 / ($iN + 1));
	$iSum = int32($iQ * $iDelta);
	while ($iSum != 0)
	{
		$iE = $iSum >> 2 & 3;
		for ($iPIndex = $iN; $iPIndex > 0; $iPIndex--)
		{
			$iZ = $aV[$iPIndex - 1];
			$iMx = int32((($iZ >> 5 & 0x07ffffff) ^ $iY << 2) +
				(($iY >> 3 & 0x1fffffff) ^ $iZ << 4)) ^ int32(($iSum ^ $iY) + ($aK[$iPIndex & 3 ^ $iE] ^ $iZ));
			$iY = $aV[$iPIndex] = int32($aV[$iPIndex] - $iMx);
		}
		$iZ = $aV[$iN];
		$iMx = int32((($iZ >> 5 & 0x07ffffff) ^ $iY << 2) +
			(($iY >> 3 & 0x1fffffff) ^ $iZ << 4)) ^ int32(($iSum ^ $iY) + ($aK[$iPIndex & 3 ^ $iE] ^ $iZ));
		$iY = $aV[0] = int32($aV[0] - $iMx);
		$iSum = int32($iSum - $iDelta);
	}
		return long2str($aV, true);
}

function long2str($aV, $aW)
{
	$iLen = \count($aV);
	$iN = ($iLen - 1) << 2;
	if ($aW)
	{
		$iM = $aV[$iLen - 1];
		if (($iM < $iN - 3) || ($iM > $iN))
		{
			return false;
		}
		$iN = $iM;
	}
	$aS = array();
	for ($iIndex = 0; $iIndex < $iLen; $iIndex++)
	{
		$aS[$iIndex] = \pack('V', $aV[$iIndex]);
	}
	if ($aW)
	{
		return \substr(\join('', $aS), 0, $iN);
	}
	else
	{
		return \join('', $aS);
	}
}

/**
 * @param string $sS
 * @param string $sW
 *
 * @return array
 */
function str2long($sS, $sW)
{
	$aV = \unpack('V*', $sS . \str_repeat("\0", (4 - \strlen($sS) % 4) & 3));
	$aV = \array_values($aV);
	if ($sW)
	{
		$aV[\count($aV)] = \strlen($sS);
	}
	return $aV;
}

/**
 * @param int $iN
 *
 * @return int
 */
function int32($iN)
{
	while ($iN >= 2147483648)
	{
		$iN -= 4294967296;
	}
	while ($iN <= -2147483649)
	{
		$iN += 4294967296;
	}
	return (int) $iN;
}


function XxteaEncrypt($sString, $sKey)
{
	if (0 === \strlen($sString))
	{
		return '';
	}

	$aV = str2long($sString, true);
	$aK = str2long($sKey, false);
	if (\count($aK) < 4)
	{
		for ($iIndex = \count($aK); $iIndex < 4; $iIndex++)
		{
			$aK[$iIndex] = 0;
		}
	}
	$iN = \count($aV) - 1;

	$iZ = $aV[$iN];
	$iY = $aV[0];
	$iDelta = 0x9E3779B9;
	$iQ = \floor(6 + 52 / ($iN + 1));
	$iSum = 0;
	while (0 < $iQ--)
	{
		$iSum = int32($iSum + $iDelta);
		$iE = $iSum >> 2 & 3;
		for ($iPIndex = 0; $iPIndex < $iN; $iPIndex++)
		{
			$iY = $aV[$iPIndex + 1];
			$iMx = int32((($iZ >> 5 & 0x07ffffff) ^ $iY << 2) +
				(($iY >> 3 & 0x1fffffff) ^ $iZ << 4)) ^ int32(($iSum ^ $iY) + ($aK[$iPIndex & 3 ^ $iE] ^ $iZ));
			$iZ = $aV[$iPIndex] = int32($aV[$iPIndex] + $iMx);
		}
		$iY = $aV[0];
		$iMx = int32((($iZ >> 5 & 0x07ffffff) ^ $iY << 2) +
			(($iY >> 3 & 0x1fffffff) ^ $iZ << 4)) ^ int32(($iSum ^ $iY) + ($aK[$iPIndex & 3 ^ $iE] ^ $iZ));
		$iZ = $aV[$iN] = int32($aV[$iN] + $iMx);
	}

	return long2str($aV, false);
}
