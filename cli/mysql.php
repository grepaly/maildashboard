<?php

#############################################
# database functions
#############################################

#############################################################
# db_connect
#############################################################

function db_connect(){
	global $conn;
	$conn = mysqli_connect( DB_HOST, DB_USER, DB_PWD );
	if( ! $conn ){
    	return( false );
	}

	mysqli_select_db( $conn, DB_DATABASE );
	mysqli_query( $conn, "SET NAMES 'utf8'" );
	return( true );
}

#############################################################
# db_query
#############################################################

function db_query( $qs ){
	global $conn;
	if( !isset( $conn ) ){
		$c = db_connect();
		if( ! $c ){
			return( false );
		}
	}

#  global $error_warning_switch;
#  $error_warning_switch=false;
#    echo "<li>".$qs."</li>";
	if(! $res = mysqli_query( $conn, $qs ) ){
		$res = 0;
		echo mysqli_error( $conn );
	}
#  $error_warning_switch=true;

	return $res;
}


#############################################################
# db_fetch_array
#############################################################

function db_fetch_array( $res ){
	$a = mysqli_fetch_array( $res );
	if( $a ){
		foreach( $a as $k => $v ){
			if( strtoupper($k)<>strtolower($k) ){
				$arr[strtoupper($k)] = $v;
			}
		}
		return($arr);
	}else{
		return array();
	}
}

#############################################################
# db_ff
#############################################################

function db_ff($select){
	# only one version!
	$row = db_fetch_array( db_query($select) );
	if( sizeof( $row )>0 ){
		$v = reset( $row );
	}else{
		$v = null;
	}
	return( $v );
}


///////////////////////////////////////////////////////////////////////////
// text
///////////////////////////////////////////////////////////////////////////

function php2sql_text( $php ){
	$t = str_replace("'", "''", $php);
	$t = str_replace("\\", "\\\\", $t);
	$sql = "'".$t."'";
	return $sql;
}

function sql2php_text( $sql ){
	$php = $sql;
	return $php;
}

///////////////////////////////////////////////////////////////////////////
// numeric
///////////////////////////////////////////////////////////////////////////

function php2sql_numeric( $php ){
	if( is_null( $php ) ){
		$sql = "NULL";
	}else{
		$sql = (string) (float) $php;
	}
	return $sql;
}

function sql2php_numeric( $sql ){
	if( is_null( $sql ) ){
		$php = null;
	}else{
		$php = (float) $sql;
	}
	return $php;
}

///////////////////////////////////////////////////////////////////////////
// boolean
///////////////////////////////////////////////////////////////////////////

function sql2php_boolean( $sql ){
	$php = $sql=='t' ? true : false;
	return $php;
}

function php2sql_boolean( $php ){
	$sql = $php ? "'t'" : "'f'";
	return $sql;
}

///////////////////////////////////////////////////////////////////////////
// date
///////////////////////////////////////////////////////////////////////////

function sql2php_timestamp( $sql ){
	preg_match( '/^([0-9]+)\-([0-9]+)\-([0-9]+)\ ([0-9]+)\:([0-9]+)\:([0-9]+)$/', $sql, $match );
	$unix = mktime( $match[4], $match[5], $match[6], $match[2], $match[3], $match[1] );
	return $unix;
}

function sql2php_date( $sql ){
	preg_match( '/^([0-9]+)\-([0-9]+)\-([0-9]+)$/', $sql, $match );
	$unix = mktime( 0, 0, 0, $match[2], $match[3], $match[1] );
	return $unix;
}

function php2sql_date( $php ){
	return "'".date( 'Y-m-d', $php )."'";
}

function php2sql_timestamp( $php ){
	return "'".date( 'Y-m-d H:i:s', $php )."'";
}

?>
