<?php 
$class_label = 'col-md-4 col-xl-2 col-form-label';
$class_input = 'col-md-6';
?>
<h1>Change password</h1>

<?php echo( $form_open ); ?>

<?php echo validation_errors(); ?>

<div class="form-group row">
	<label for="login_string" class="<?php echo $class_label; ?>">Display name</label>
	<div class="<?php echo $class_input; ?> col-form-label">
		<?php echo htmlspecialchars( $display_name );  ?>
	</div>
</div>
<div class="form-group row">
	<label for="login_string" class="<?php echo $class_label; ?>">E-mail address</label>
	<div class="<?php echo $class_input; ?> col-form-label">
		<?php echo htmlspecialchars( $email ); ?>
	</div>
</div>
<div class="form-group row">
	<label for="login_pass" class="<?php echo $class_label; ?>">Password</label>
	<div class="<?php echo $class_input; ?>">
		<input type="password" name="password" id="login_pass" class="form-control password" autocomplete="off" />
	</div>
</div>
<div class="form-group row">
	<label for="login_pass" class="<?php echo $class_label; ?>">Password confirmation</label>
	<div class="<?php echo $class_input; ?>">
		<input type="password" name="passconf" id="login_pass" class="form-control password" autocomplete="off" />
	</div>
</div>
<input type="submit" name="submit" value="Change password" id="submit_button" class="btn btn-success"/>
</form>
