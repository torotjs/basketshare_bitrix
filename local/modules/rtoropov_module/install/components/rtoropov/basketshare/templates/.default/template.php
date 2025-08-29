<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
CJSCore::Init('ajax');

$this->addExternalCss($this->GetFolder() . "/assets/css/style.css");
$this->addExternalJs($this->GetFolder() . "/assets/js/script.js");
?>
<div class="basketshare_button_wrapper">
	<a href="#" class="basketshare_button_open">Поделиться корзиной</a>
</div>

<div class="basketshare_popup_wrapper">
	<div class="basketshare_popup">
		<span class="basketshare_popup_close">&times;</span>
		<div class="basketshare_popup_title">Поделиться корзиной</div>
		<p>Скопируйте ссылку, чтобы поделиться корзиной.<br>При открытии ссылки другим пользователем, товары из вашей корзины будут добавлены в его корзину.</p>
		<form class="basketshare_popup_form">
			<div class="basketshare_popup_input_wrapper">
				<input type="text" name="basketshare_link" value="qwerty123" class="basketshare_input">
			</div>
			<div class="basketshare_popup_input_wrapper">
				<a href="" class="basketshare_popup_copy">Скопировать</a>
			</div>
		</form>
	</div>
</div> 