<?php
namespace Wbs24\Dadataapi\SafeLogger;

class AgentManager
{
    private $moduleId;

    public function __construct(string $moduleId)
    {
        $this->moduleId = $moduleId;
    }

    public function recreate(): void
    {
        $this->disable();
        \CAgent::AddAgent($this->getAgentName(), $this->moduleId, 'N', 86400, '', 'Y', '', 100);
    }

    public function disable(): void
    {
        $agents = \CAgent::GetList([], [
            '=MODULE_ID' => $this->moduleId,
            '=NAME' => $this->getAgentName(),
        ]);

        while ($agent = $agents->Fetch()) {
            \CAgent::Delete((int) $agent['ID']);
        }
    }

    public function getAgentName(): string
    {
        return '\\Wbs24\\Dadataapi\\SafeLogger\\RetentionAgent::execute('.var_export($this->moduleId, true).');';
    }
}
