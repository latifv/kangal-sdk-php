<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class GatewayOverviewResponse
{
    public GatewayActivity $activity;
    public GatewayAnalytics $analytics;
    public GatewayChecklist $checklist;
    public ?GatewayDataPlaneSummary $dataPlanes = null;
    public ?GatewayEntityGraph $entityGraph = null;
    public GatewayResponse $gateway;
    public GatewayStats $stats;
}
