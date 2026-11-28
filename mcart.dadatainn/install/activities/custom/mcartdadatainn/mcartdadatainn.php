<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
global $APPLICATION;

class DadataINNClient {
    private $url,$url2,
            $token;
    public function __construct($url, $token, $secret) {
        $this->url = $url;
        $this->token = $token;
        $this->secret = $secret;
    }
    public function clean($data) {
        $httpClient = new \Bitrix\Main\Web\HttpClient();
        $httpClient->setHeader('Content-type','application/json', false);
        $httpClient->setHeader('Authorization','Token '.$this->token, false);
        $httpClient->setHeader('X-Secret',$this->secret, false);
        $result = $httpClient->post($this->url,json_encode($data),false);
        return $result;
    }
}

class CBPMCArtDadataInn
	extends CBPActivity

{
	private $taskId = 0;
	private $isInEventActivityMode = false;

	public function __construct($name)
	{

global $USER;
$arGroups = $USER->GetUserGroupArray();

		parent::__construct($name);
		$this->arProperties = array(
			"Token" => null,
			"Secret" => null,
			"Inn"=>"",
			"full_name"=>"",
			"short_name"=>"",
			"ur_address"=>"",
			"kpp"=>"",
			"ogrn"=>"",
			"opf"=>"",
			"okpo"=>"",
			"fio_ruk"=>"",
			"oktmo"=>"",
			"region"=>"",
            "isLight"=>"findById"
		);
	}

	public function Execute()
	{
		//$url = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/party';


        $bIsLight = $this->isLight;
        if ($bIsLight == "suggest") // poisk popodstroke
        {
            $url = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/suggest/party';
        }
        else // tochnoe sovpadenie
        {
            $url = 'https://suggestions.dadata.ru/suggestions/api/4_1/rs/findById/party';
        }
		$inn = $this->Inn;
		$token = $this->Token;
		$secret = $this->Secret;

		$data = array(
			"query" => $inn);

		$dadata = new DadataINNClient($url, $token, $secret);
		$resp = json_decode($dadata->clean($data));

		/*
		$hd = fopen(__DIR__."/log.txt", "a");
		fwrite($hd, print_r($resp, 1));
		fclose($hd);
		*/

		$this->full_name = $resp->suggestions[0]->data->name->full;
		$this->short_name = $resp->suggestions[0]->data->name->short;
		$this->ur_address = $resp->suggestions[0]->data->address->value;
		$this->kpp = $resp->suggestions[0]->data->kpp;
		$this->ogrn = $resp->suggestions[0]->data->ogrn;
		$this->opf = $resp->suggestions[0]->data->opf->code;
		$this->okpo = $resp->suggestions[0]->data->okpo;
		$this->fio_ruk = $resp->suggestions[0]->data->management->name;

		$this->oktmo = $resp->suggestions[0]->data->address->data->oktmo;
		$this->region = $resp->suggestions[0]->data->address->data->region_with_type;

		return CBPActivityExecutionStatus::Closed;
	}

	public static function GetPropertiesDialog($documentType, $activityName, $arWorkflowTemplate, $arWorkflowParameters, $arWorkflowVariables, $arCurrentValues = null, $formName = "", $popupWindow = null)
	{
		$runtime = CBPRuntime::GetRuntime();
		$documentService = $runtime->GetService("DocumentService");

		$arMap = array(
			"Token"=>"req_token",
			"Inn"=>'req_inn',
			"Secret" => "req_secret",
            "isLight" => "req_is_light"
		);

		if (!is_array($arWorkflowParameters))
			$arWorkflowParameters = array();
		if (!is_array($arWorkflowVariables))
			$arWorkflowVariables = array();

		if (!is_array($arCurrentValues))
		{
			$arCurrentValues = array();
			$arCurrentActivity = &CBPWorkflowTemplateLoader::FindActivityByName($arWorkflowTemplate, $activityName);
			if (is_array($arCurrentActivity["Properties"]))
			{
				foreach ($arMap as $k => $v)
				{
					if (array_key_exists($k, $arCurrentActivity["Properties"]))
					{

							$arCurrentValues[$arMap[$k]] = $arCurrentActivity["Properties"][$k];
					}
					else
					{
						$arCurrentValues[$arMap[$k]] = "";
					}
				}

			}
			else
			{
				foreach ($arMap as $k => $v)
					$arCurrentValues[$arMap[$k]] = "";
			}
		}

		$arFieldTypes = $documentService->GetDocumentFieldTypes($documentType);
		$arDocumentFields = $documentService->GetDocumentFields($documentType);


//		$javascriptFunctions = $documentService->GetJSFunctionsForFields($documentType, "objFields", $arDocumentFields, $arFieldTypes);

		return $runtime->ExecuteResourceFile(
			__FILE__,
			"properties_dialog.php",
			array(
				"arCurrentValues" => $arCurrentValues,
				"arDocumentFields" => $arDocumentFields,
				"arFieldTypes" => $arFieldTypes,
				"javascriptFunctions" => $javascriptFunctions,
				"formName" => $formName,
				"popupWindow" => &$popupWindow,
			)
		);
	}

	public static function GetPropertiesDialogValues($documentType, $activityName, &$arWorkflowTemplate, &$arWorkflowParameters, &$arWorkflowVariables, $arCurrentValues, &$arErrors)
	{
		$arErrors = array();

		$runtime = CBPRuntime::GetRuntime();

		$arMap = array(
			"req_token"=>"Token",
			'req_inn'=>"Inn",
			"req_secret"=>"Secret",
            "req_is_light"=>"isLight"
		);

		$arProperties = array();
		foreach ($arMap as $key => $value)
		{

			$arProperties[$value] = $arCurrentValues[$key];
		}

		$arCurrentActivity = &CBPWorkflowTemplateLoader::FindActivityByName($arWorkflowTemplate, $activityName);
		$arCurrentActivity["Properties"] = $arProperties;



		return true;
	}
}
?>