<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

/*
"req_token"=>"Token",
			'req_inn'=>"Address",
			"req_secret"=>"Secret" 
*/
?>
<tr id="ria_pd_list_form">
	<td colspan="2">
		<table width="100%" border="0" cellpadding="2" cellspacing="2">
			<tr>
				<td align="right" width="40%"><?= GetMessage("BPSS_REQ_TOKEN") ?>:</td>
				<td width="60%">
				<input type="text" size="50" id="id_req_token" name="req_token" value="<?=$arCurrentValues['req_token'] ?>">
				<input type="button" value="..." onclick="BPAShowSelector('id_req_token', 'string');">
				</td>
			</tr>
			<tr>
				<td align="right" width="40%"><?= GetMessage("BPSS_REQ_SECRET") ?>:</td>
				<td width="60%">
				<input type="text" size="50" id="id_req_secret" name="req_secret" value="<?=$arCurrentValues['req_secret'] ?>">
				<input type="button" value="..." onclick="BPAShowSelector('id_req_secret', 'string');">
				</td>
			</tr>
			<tr>
				<td align="right" width="40%"><?= GetMessage("BPSS_REQ_INN") ?>:</td>
				<td width="60%">
				<input type="text" size="50" id="id_req_inn" name="req_inn" value="<?=$arCurrentValues['req_inn'] ?>">
				<input type="button" value="..." onclick="BPAShowSelector('id_req_inn', 'string');">
				</td>
			</tr>
            <td align="right" width="40%"><?= GetMessage("BPSS_REQ_IS_LIGHT") ?>:</td>
            <td width="60%">
                <select name="req_is_light">
                    <option value="suggest"<?= $arCurrentValues["req_is_light"] == "suggest" ? " selected" : "" ?>><?= GetMessage("BPSS_REQ_IS_LIGHT_Y") ?></option>
                    <option value="findById"<?= $arCurrentValues["req_is_light"] == "findById" ? " selected" : "" ?>><?= GetMessage("BPSS_REQ_IS_LIGHT_N") ?></option>
                </select>
            </td>

		</table>
		
	</td>
</tr>

