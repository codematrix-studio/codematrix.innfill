<?php
namespace Wbs24\Dadataapi\SafeLogger;

class RetentionCleaner
{
    private const CLEANUP_THRESHOLD = 10000;
    private const RETAIN_AFTER_CLEANUP = 9500;
    private const MAX_DELETE_PER_RUN = 500;

    private $moduleId;

    public function __construct(string $moduleId)
    {
        $this->moduleId = $moduleId;
    }

    public function clean(): int
    {
        $auditTypes = Logger::getRegisteredAuditTypes($this->moduleId);

        if ($auditTypes === []) {
            return 0;
        }

        $events = \CEventLog::GetList(
            ['ID' => 'ASC'],
            [
                '=MODULE_ID' => $this->moduleId,
                '=AUDIT_TYPE_ID' => $auditTypes,
            ],
            ['nTopCount' => self::CLEANUP_THRESHOLD + 1]
        );
        $eventIds = [];

        while ($event = $events->Fetch()) {
            $eventIds[] = (int) $event['ID'];
        }

        if (count($eventIds) <= self::CLEANUP_THRESHOLD) {
            return 0;
        }

        $deleted = 0;
        $deleteCount = min(
            self::MAX_DELETE_PER_RUN,
            count($eventIds) - self::RETAIN_AFTER_CLEANUP
        );

        foreach (array_slice($eventIds, 0, $deleteCount) as $eventId) {
            if (\CEventLog::Delete($eventId)) {
                $deleted++;
            }
        }

        return $deleted;
    }
}
