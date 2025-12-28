<?php

include_once( 'config.php' );
include_once( 'mysql.php' );

$sql = 'SELECT directory FROM virtual_users';

$res = db_query( $sql );
if( !$res ) die( "Can not get virtual_users\n" );

while( $row = db_fetch_array( $res ) ){
	$dir = str_replace( 'maildir:', '', $row['DIRECTORY'] );
#	echo( $dir."\n" );
	if( ! is_dir( $dir ) ){
		$du = null;
	}else{
		$du_ = `du -d 0 $dir`;
		// the first word
		$du = substr( $du_, 0, strpos( $du_, "\t" ) );
	}
	$update = 'UPDATE virtual_users'
		.' SET disk_usage='.php2sql_numeric( $du )
		.' WHERE directory='.php2sql_text( $row['DIRECTORY'] );
	db_query( $update );
}


?>