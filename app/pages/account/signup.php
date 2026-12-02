<?php
bare_layout('account');
page_title('Sign Up');
?>
<div class="sign-header">
	<h1 class="text-4xl">Welcome to <span class="brand" data-assocs="<?= e(site('name')) ?>" data-menu="<?= e(site('site')) ?>" aria-label="<?= e(site('name')).e(site('site')) ?>"></span>
	</h1>
	<a href="<?= e(url('account','signin')) ?>">Sign In.</a>
</div>
<div class="signup-card">B</div>