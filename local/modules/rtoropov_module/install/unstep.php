<?if(!check_bitrix_sessid()) return;?>

<style>
	.custom_basketshare_delete_button {
		text-decoration: none;
		display: inline-block;
		color: #fff;
		background: #024dbc;
		padding-left: 30px;
		padding-right: 30px;
		padding-top: 10px;
		padding-bottom: 10px;
		font-weight: bold;
		border-radius: 5px;
	}

	.custom_basketshare_delete_button:hover {
		text-decoration: none;
	}
</style>

<p>Это действие удалит модуль rtoropov_module.</p>

<p>Хотите сохранить данные?</p>

<a class="custom_basketshare_delete_button" href="<?=$_SERVER['REQUEST_URI']?>&action_delete=keepstat">Да</a> <a class="custom_basketshare_delete_button" href="<?=$_SERVER['REQUEST_URI']?>&action_delete=nokeepstat">Нет</a>