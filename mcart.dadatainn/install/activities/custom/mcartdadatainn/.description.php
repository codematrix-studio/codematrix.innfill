<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arActivityDescription = array(
	"NAME" => GetMessage("DADATA_INN_DESCR_NAME"),
	"DESCRIPTION" => GetMessage("DADATA_INN_DESCR_DESCR"),
	"TYPE" => "activity",
	"CLASS" => "MCArtDadataInn",
	"JSCLASS" => "BizProcActivity",
	"CATEGORY" => array(
		"ID" => "other",
	),
"RETURN" => array(
			"full_name" => array(
			"NAME" => GetMessage("DADATA_FULL_NAME"),
			"TYPE" => "string",
		),
			"short_name" => array(
			"NAME" => GetMessage("DADATA_SHORT_NAME"),
			"TYPE" => "string",
		),
			"ur_address" => array(
			"NAME" => GetMessage("DADATA_UR_ADDRESS"),
			"TYPE" => "string",
		),
			"kpp" => array(
			"NAME" => GetMessage("DADATA_KPP"),
			"TYPE" => "string",
		),
			"ogrn" => array(
			"NAME" => GetMessage("DADATA_OGRN"),
			"TYPE" => "string",
		),
			"opf" => array(
			"NAME" => GetMessage("DADATA_OPF"),
			"TYPE" => "string",
		),
			"okpo" => array(
			"NAME" => GetMessage("DADATA_OKPO"),
			"TYPE" => "string",
		),
			"oktmo" => array(
			"NAME" => GetMessage("DADATA_OKTMO"),
			"TYPE" => "string",
		),
			"fio_ruk" => array(
			"NAME" => GetMessage("DADATA_FIO_RUK"),
			"TYPE" => "string",
		),
			"region" => array(
			"NAME" => GetMessage("DADATA_REGION"),
			"TYPE" => "string",
		)
			)
);
?>