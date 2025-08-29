<?
use \Bitrix\Main\Loader;
use \Bitrix\Main\Application;

use Bitrix\Highloadblock\HighloadBlockTable as HL;
use Bitrix\Main\Entity;

use \Bitrix\Sale\Basket as Sale;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();


\Bitrix\Main\Loader::includeModule("highloadblock");
\Bitrix\Main\Loader::includeModule("sale");

class BasketShare extends \CBitrixComponent implements \Bitrix\Main\Engine\Contract\Controllerable
{
	public function configureActions()
    {
        return [
            'test' => [
                'prefilters' => [],
                'postfilters' => []
            ]
        ];
    }
	
	protected function getAndSetUserBasket($userId)
	{
		$basket = Sale::loadItemsForFUser($userId, Bitrix\Main\Context::getCurrent()->getSite());
		$basketCurrent = Sale::loadItemsForFUser(CSaleBasket::GetBasketUserID(), Bitrix\Main\Context::getCurrent()->getSite());

		foreach ($basket as $basketItem) {

			if ($item = $basketCurrent->getExistsItem('catalog', $basketItem->getProductId())) {
			    $item->setField('QUANTITY', $item->getQuantity() + $basketItem->getQuantity());
			}
			else {
			    $item = $basketCurrent->createItem('catalog', $basketItem->getProductId());
			    $item->setFields(array(
			        'QUANTITY' => $basketItem->getQuantity(),
			        'CURRENCY' => Bitrix\Currency\CurrencyManager::getBaseCurrency(),
			        'LID' => Bitrix\Main\Context::getCurrent()->getSite(),
			        'PRODUCT_PROVIDER_CLASS' => 'CCatalogProductProvider',
			    ));
			}

		}

		
		$basketCurrent->save();
	}

	public function getLinkAction()
    {

		if (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on") {
		    $protocol = "https";
		} else {
		    $protocol = "http";
		}

		$siteDomain = $protocol."://".SITE_SERVER_NAME."/";

    	$hlblock = HL::getList(
		    array(
		        "filter" => array(
		            '=NAME' => 'BasketShareHL'
		        )
		    )
		)->fetch();

		$hlClassName = (HL::compileEntity($hlblock))->getDataClass();

		$res = $hlClassName::getList(array(
		    'select' => array('ID', 'UF_BASKETSHARELINK', 'UF_BASKETSHAREUSER'),
		    'filter' => array('=UF_BASKETSHAREUSER' => CSaleBasket::GetBasketUserID())
		));

		if($arItem = $res->Fetch()) {

			$strShortURI = $arItem['UF_BASKETSHARELINK'];

		}else{

			$strShortURI = CBXShortUri::GenerateShortUri();

			$arElementFields = array(
			    'UF_BASKETSHARELINK' => $strShortURI,
			    'UF_BASKETSHAREUSER' => CSaleBasket::GetBasketUserID(),
			);
			
			$obResult = $hlClassName::add($arElementFields);
			
			$idHlEntry = $obResult->getID();

			$arFields = Array(
	              "URI" => $siteDomain.'personal/cart/?basket_share_id='.$idHlEntry,
	              "SHORT_URI" => $siteDomain.$strShortURI,
	              "STATUS" => "301",
	        );
	            
	        $idShortUrl = CBXShortUri::Add($arFields);
			
		}

        return [
	        'link' => $siteDomain.$strShortURI
	    ];
    }

	public function executeComponent()
	{
		if(isset($_GET['basket_share_id']) && !empty($_GET['basket_share_id'])){

			$hlblock = HL::getList(
			    array(
			        "filter" => array(
			            '=NAME' => 'BasketShareHL'
			        )
			    )
			)->fetch();

			$hlClassName = (HL::compileEntity($hlblock))->getDataClass();

			$res = $hlClassName::getList(array(
			    'select' => array('ID', 'UF_BASKETSHARELINK', 'UF_BASKETSHAREUSER'),
			    'filter' => array('=ID' => $_GET['basket_share_id'])
			));

			if($arItem = $res->Fetch()) {
				$this->getAndSetUserBasket($arItem['UF_BASKETSHAREUSER']);
			}

		}

		$this->includeComponentTemplate();
	}
}