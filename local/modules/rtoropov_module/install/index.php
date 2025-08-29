<?
use Bitrix\Highloadblock\HighloadBlockTable as HL;
use Bitrix\Main\Entity;

Class rtoropov_module extends CModule
{

    var $MODULE_ID = "rtoropov_module";
    var $MODULE_VERSION;
    var $MODULE_VERSION_DATE;
    var $MODULE_NAME;
    var $MODULE_DESCRIPTION;

    function __construct()
    {
        $arModuleVersion = array();
        $path = str_replace("\\", "/", __FILE__);
        $path = substr($path, 0, strlen($path) - strlen("/index.php"));

        include($path."/version.php");

        if (is_array($arModuleVersion) && array_key_exists("VERSION", $arModuleVersion))
        {
            $this->MODULE_VERSION = $arModuleVersion["VERSION"];
            $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        }

        $this->MODULE_NAME = "rtoropo_module – модуль с компонентом и hl блоком";
        $this->MODULE_DESCRIPTION = "После установки вы сможете пользоваться компонентом rtoropov:basketshare";
    }

    function InstallFiles()
    {
        CopyDirFiles($_SERVER["DOCUMENT_ROOT"]."/local/modules/rtoropov_module/install/components", $_SERVER["DOCUMENT_ROOT"]."/bitrix/components", true, true);

        return true;
    }

    function UnInstallFiles()
    {
        DeleteDirFilesEx("/local/components/rtoropov");

        return true;
    }

    function DoInstall()
    {
        global $DOCUMENT_ROOT, $APPLICATION;

        \Bitrix\Main\Loader::includeModule("highloadblock");

        $result = HL::add(array(
            'NAME' => 'BasketShareHL',
            'TABLE_NAME' => 'basketshare', 
        ));

        $id = $result->getId();

        $oUserTypeEntity = new CUserTypeEntity();

        $aUserFieldsLink = array(
            'ENTITY_ID' => 'HLBLOCK_'.$id,
            'FIELD_NAME' => 'UF_BASKETSHARELINK',
            'USER_TYPE_ID' => 'string',
            'EDIT_FORM_LABEL' => array(
                'ru' => 'Ссылка',
                'en' => 'Link'
            ),
            'LIST_COLUMN_LABEL' => array(
                'ru' => 'Ссылка',
                'en' => 'Link'
            ),
            'LIST_FILTER_LABEL' => array(
                'ru' => 'Ссылка',
                'en' => 'Link'
            )
        );

        $aUserFieldsUser = array(
            'ENTITY_ID' => 'HLBLOCK_'.$id,
            'FIELD_NAME' => 'UF_BASKETSHAREUSER',
            'USER_TYPE_ID' => 'string',
            'EDIT_FORM_LABEL' => array(
                'ru' => 'Пользователь',
                'en' => 'User'
            ),
            'LIST_COLUMN_LABEL' => array(
                'ru' => 'Пользователь',
                'en' => 'User'
            ),
            'LIST_FILTER_LABEL' => array(
                'ru' => 'Пользователь',
                'en' => 'User'
            )
        );

        $oUserTypeEntity->Add($aUserFieldsLink);
        $oUserTypeEntity->Add($aUserFieldsUser);

        $this->InstallFiles();

        RegisterModule("rtoropov_module");

        $APPLICATION->IncludeAdminFile("Установка модуля rtoropov_module", __DIR__ . "/step.php");
    }

    function DoUninstall()
    {
        global $DOCUMENT_ROOT, $APPLICATION;

        if(isset($_GET['action_delete'])){

            if($_GET['action_delete'] == 'nokeepstat'){

                \Bitrix\Main\Loader::includeModule("highloadblock");

                $hlblock = HL::getList(
                    array(
                        "filter" => array(
                            '=NAME' => 'BasketShareHL'
                        )
                    )
                )->fetch();

                HL::delete($hlblock['ID']);

            }

            $this->UnInstallFiles();

            UnRegisterModule("rtoropov_module");

        }else{
            $APPLICATION->IncludeAdminFile('Удаление модуля rtoropov_module', __DIR__ . '/unstep.php');
        }

        
    }

}