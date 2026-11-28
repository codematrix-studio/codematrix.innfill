<?php
namespace Wbs24\Dadataapi\SafeLogger;

class RetentionAgent
{
    public static function execute(string $moduleId): string
    {
        try {
            (new RetentionCleaner($moduleId))->clean();
        } catch (\Throwable $exception) {
            // Агент должен оставаться запланированным при временной ошибке БД.
        }

        return (new AgentManager($moduleId))->getAgentName();
    }
}
