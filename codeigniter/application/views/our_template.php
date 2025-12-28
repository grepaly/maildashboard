<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
<?php 
#if( isset( $css_files ) ){
	foreach($css_files as $file): ?>
    <link type="text/css" rel="stylesheet" href="<?php echo $file; ?>" />
<?php
	endforeach;
#} ?>
    <link type="text/css" rel="stylesheet" href="/dashboard/assets/dashboard.css" />
	<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
    <script src="/dashboard/assets/bootstrap.min.js"></script>
<?php
#if( isset( $js_files ) ){
	foreach($js_files as $file): ?>
    <script src="<?php echo $file; ?>"></script>
<?php
	endforeach;
#} ?>
</head>
<body>
    <header>
      <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
		<?php echo anchor( '', 'mail.tellum.hu', 'class="navbar-brand"' ); ?>
        <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

<?php if( ! @$not_logged_in ){ ?>
		<div class="navbar-text"><?php echo( $auth_email ); ?></div>

        <div class="collapse navbar-collapse" id="navbarsExampleDefault">
          <ul class="navbar-nav mr-auto">
<!--            <li class="nav-item active">
              <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Settings</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Help</a>
            </li>-->
            <li class="nav-item">
			<?php echo anchor( 'main/logout', 'Logout', 'class="nav-link"' ); ?>
            </li>
          </ul>
<!--          <form class="form-inline mt-2 mt-md-0">
            <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
          </form>-->
        </div>
<?php } ?>
      </nav>
    </header>

    <div class="container-fluid">
      <div class="row">
<?php if( ! @$not_logged_in ){ ?>
        <nav class="col-sm-3 col-md-2 d-none d-sm-block bg-light sidebar">
          <ul class="nav nav-pills flex-column">
            <li class="nav-item">
              <?php echo anchor( 'main/user', 'Users', 'class="nav-link'.($this->uri->segment(1)=="user" ? ' active' : '' ).'"' ); ?>
            </li>
            <li class="nav-item">
              <?php echo anchor( 'main/alias', 'Aliases', 'class="nav-link'.($this->uri->segment(1)=="alias" ? ' active' : '' ).'"' ); ?>
            </li>
            <li class="nav-item">
              <?php echo anchor( 'main/domain', 'Domains', 'class="nav-link'.($this->uri->segment(1)=="domain" ? ' active' : '' ).'"' ); ?>
            </li>
            <li class="nav-item">
              <?php echo anchor( 'main/acl', 'ACL', 'class="nav-link'.($this->uri->segment(1)=="acl" ? ' active' : '' ).'"' ); ?>
            </li>
            <li class="nav-item">
              <?php echo anchor( 'main/failed_login', 'Failures', 'class="nav-link'.($this->uri->segment(1)=="failed_login" ? ' active' : '' ).'"' ); ?>
            </li>

          <b>Rainloop vacation</b>
            <li class="nav-item">
              <?php echo anchor( 'main/rainloop_autoreply', 'Autoreply', 'class="nav-link'.($this->uri->segment(1)=="rainloop_autoreply" ? ' active' : '' ).'"' ); ?>
            </li>
            <li class="nav-item">
              <?php echo anchor( 'main/rainloop_vacation_notification', 'Notification', 'class="nav-link'.($this->uri->segment(1)=="rainloop_vacation_notification" ? ' active' : '' ).'"' ); ?>
            </li>
          </ul>
        </nav>
<?php } ?>

        <main role="main" class="col-sm-9 ml-sm-auto col-md-10 pt-3">

<!-- Beginning header -->
<!-- End of header-->
<?php echo $output; ?>
<!-- Beginning footer -->
<!-- End of Footer -->

        </main>
      </div>
    </div>

</body>
</html>