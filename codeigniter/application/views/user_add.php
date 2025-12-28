<?php 
$class_label = 'col-md-4 col-xl-2 col-form-label';
$class_input = 'col-md-6';
?>
<h1>Add user</h1>

<?php echo( $form_open ); ?>

<?php echo validation_errors(); ?>

<div class="form-group row">
	<label for="login_string" class="<?php echo $class_label; ?>">Display name</label>
	<div class="<?php echo $class_input; ?>">
		<?php echo form_input('display_name', set_value('display_name'), 'class="form-control"'); ?>
	</div>
</div>
<div class="form-group row">
	<label for="login_string" class="<?php echo $class_label; ?>">E-mail address</label>
	<div class="<?php echo $class_input; ?>">
		<?php echo form_input('user_part', set_value('user_part'), 'class="form-control" style="width: 45%; display: inline"'); ?>
		@
		<?php echo form_dropdown('domain', $domains, '', 'class="form-control" style="width: 45%; display: inline"'); ?>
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
<div class="form-group row">
	<label for="login_string" class="<?php echo $class_label; ?>">Account</label>
	<div class="<?php echo $class_input; ?>">
		<?php echo form_input('account', set_value('account'), 'class="form-control"'); ?>
		<small>E.g.: abacus, jaffa, koffein, mediakutato, netvestor, tellum, ugh, w-production, zing</small>
	</div>
</div>
<div class="form-group row">
	<label for="login_string" class="<?php echo $class_label; ?>">Language</label>
	<div class="<?php echo $class_input; ?>">
		<?php echo form_dropdown('language', array( 'hu' => 'Magyar', 'en' => 'English' ), '', 'class="form-control"'); ?>
	</div>
</div>
<input type="submit" name="submit" value="Add user" id="submit_button" class="btn btn-success"/>
</form>
