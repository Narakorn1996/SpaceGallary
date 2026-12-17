<form method="post" action="<?= esc(site_url('backend/logout'), 'attr') ?>" style="position:fixed;bottom:12px;right:16px;z-index:999">
	<?= csrf_field() ?>
	<button style="background:#4A2E22;color:white;padding:6px 12px;cursor:pointer">ออกจากระบบ</button>
</form>
