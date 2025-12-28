<h1>Login</h1>

<?php echo( $form_open ); ?>

<div class="form-group row">
	<label for="login_string" class="col-md-4 col-xl-2 col-form-label">Username or Email</label>
	<div class="col-md-6 col-xl-4">
		<input type="text" name="login_string" id="login_string" class="form-control" autocomplete="off" maxlength="255" />
	</div>
</div>
<div class="form-group row">
	<label for="login_pass" class="col-md-4 col-xl-2 col-form-label">Password</label>
	<div class="col-md-6 col-xl-4">
		<input type="password" name="login_pass" id="login_pass" class="form-control password" autocomplete="off" readonly="readonly" onfocus="this.removeAttribute('readonly');" />
	</div>
</div>
<input type="submit" name="submit" value="Login" id="submit_button" class="btn btn-success"/>
</form>
