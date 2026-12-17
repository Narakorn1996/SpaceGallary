<!doctype html>
<html lang="th">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>เข้าสู่ระบบ | The Space</title>
	<style>
		body {
			background: #FAF8F3;
			color: #4A2E22;
			font: 16px/1.6 "IBM Plex Sans Thai", sans-serif;
			margin: 0
		}

		main {
			max-width: 22rem;
			margin: 12vh auto;
			padding: 2rem
		}

		h1 {
			font: normal 3rem Georgia, serif;
			margin: 0
		}

		input,
		button {
			display: block;
			width: 100%;
			box-sizing: border-box;
			padding: .8rem;
			font: inherit;
			margin: .3rem 0 1.2rem;
			border: 1px solid #8C8A85
		}

		button {
			background: #4A2E22;
			color: white;
			cursor: pointer
		}

		p[role] {
			color: #8E2B26
		}
	</style>
</head>

<body>
	<main>
		<h1>The Space</h1>
		<p>เข้าสู่ระบบหลังบ้าน</p>
		<?php if (session('error')) : ?><p role="alert"><?= esc(session('error')) ?></p><?php endif ?>
		<form method="post" action="<?= esc(site_url('backend/login'), 'attr') ?>">
			<?= csrf_field() ?>
			<label>ชื่อผู้ใช้<input name="username" autocomplete="username" required></label>
			<label>รหัสผ่าน<input type="password" name="password" autocomplete="current-password" required></label>
			<button>เข้าสู่ระบบ</button>
		</form>
	</main>
</body>

</html>
