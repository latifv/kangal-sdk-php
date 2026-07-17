<?php
declare(strict_types=1);

namespace Kangal\Generated;

final class KangalApiException extends \RuntimeException
{
    public function __construct(public readonly int $status, public readonly string $responseBody)
    {
        parent::__construct("Kangal API request failed: {$status}");
    }
}

final class KangalApiClient
{
    public ?string $apiKey = null;
    public ?string $bearerToken = null;
    public string $tenantId = '';
    public ?string $gatewayId = null;
    /** @var array<string, string> */ public array $headers = [];
    public int $timeoutMs = 30000;
    public int $maxRetries = 2;
    public int $retryDelayMs = 200;

    public function __construct(public readonly string $baseUrl) {}

    public function request(string $method, string $pathTemplate, array $options = []): mixed
    {
        $path = $pathTemplate;
        $pathParams = $options['pathParams'] ?? [];
        ksort($pathParams);
        foreach ($pathParams as $key => $value) $path = str_replace('{' . $key . '}', rawurlencode((string)$value), $path);
        if (str_contains($path, '{')) throw new \InvalidArgumentException('Missing path parameter');
        $query = $options['query'] ?? [];
        ksort($query);
        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($path, '/');
        if ($query !== []) $url .= '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $headers = ['Accept' => 'application/json'];
        if ($this->tenantId !== '') $headers['X-Tenant-ID'] = $this->tenantId;
        if ($this->gatewayId !== null && $this->gatewayId !== '') $headers['X-Gateway-ID'] = $this->gatewayId;
        $headers = array_merge($headers, $this->headers, $options['headers'] ?? []);
        if ($this->apiKey !== null) $headers['X-API-Key'] = $this->apiKey;
        if ($this->bearerToken !== null) $headers['Authorization'] = 'Bearer ' . $this->bearerToken;
        $body = array_key_exists('body', $options) ? json_encode($options['body'], JSON_THROW_ON_ERROR) : null;
        if ($body !== null) $headers['Content-Type'] ??= 'application/json';
        $retries = $options['maxRetries'] ?? $this->maxRetries;
        for ($attempt = 0; ; $attempt++) {
            $handle = curl_init($url);
            curl_setopt_array($handle, [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT_MS => $options['timeoutMs'] ?? $this->timeoutMs,
                CURLOPT_HTTPHEADER => array_map(fn($key, $value) => $key . ': ' . $value, array_keys($headers), $headers)]);
            if ($body !== null) curl_setopt($handle, CURLOPT_POSTFIELDS, $body);
            $responseBody = curl_exec($handle);
            $status = (int)curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
            $curlError = curl_error($handle);
            curl_close($handle);
            if ($responseBody !== false && $status >= 200 && $status < 300) {
                if ($status === 204 || $responseBody === '') return null;
                $decoded = json_decode($responseBody, true);
                return json_last_error() === JSON_ERROR_NONE ? $decoded : $responseBody;
            }
            $retryable = $status === 0 || in_array($status, [408, 429, 500, 502, 503, 504], true);
            if ($attempt >= $retries || !$retryable) {
                if ($status === 0) throw new \RuntimeException('Kangal API transport failed: ' . $curlError);
                throw new KangalApiException($status, (string)$responseBody);
            }
            usleep($this->retryDelayMs * (2 ** $attempt) * 1000);
        }
    }

    public function rootGet(array $options = []): mixed
    {
        return $this->request('GET', '/', $options);
    }

    public function discoverA2aAgentWellKnownAgentCardJsonGet(array $options = []): mixed
    {
        return $this->request('GET', '/.well-known/agent-card.json', $options);
    }

    public function a2aJsonRpcA2aResourceIdPost(array $options = []): mixed
    {
        return $this->request('POST', '/a2a/{resource_id}', $options);
    }

    public function listAdminApiTokensAdminApiTokensGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/api-tokens', $options);
    }

    public function createAdminApiTokenAdminApiTokensPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/api-tokens', $options);
    }

    public function revokeAdminApiTokenAdminApiTokensTokenIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/api-tokens/{token_id}', $options);
    }

    public function getAdminApiTokenAdminApiTokensTokenIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/api-tokens/{token_id}', $options);
    }

    public function listAuditsAdminAuditsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/audits/', $options);
    }

    public function listBackgroundJobsAdminBackgroundJobsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/background-jobs', $options);
    }

    public function backgroundWorkerHealthAdminBackgroundJobsHealthGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/background-jobs/health', $options);
    }

    public function getBackgroundJobAdminBackgroundJobsJobIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/background-jobs/{job_id}', $options);
    }

    public function cancelBackgroundJobAdminBackgroundJobsJobIdCancelPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/background-jobs/{job_id}/cancel', $options);
    }

    public function replayBackgroundJobAdminBackgroundJobsJobIdReplayPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/background-jobs/{job_id}/replay', $options);
    }

    public function diffConfigAdminConfigDiffPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/config/diff', $options);
    }

    public function exportConfigAdminConfigExportGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/config/export', $options);
    }

    public function importConfigAdminConfigImportPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/config/import', $options);
    }

    public function listConfigSnapshotsAdminConfigSnapshotsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/config/snapshots', $options);
    }

    public function createConfigSnapshotAdminConfigSnapshotsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/config/snapshots', $options);
    }

    public function rollbackConfigSnapshotAdminConfigSnapshotsSnapshotIdRollbackPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/config/snapshots/{snapshot_id}/rollback', $options);
    }

    public function syncConfigAdminConfigSyncPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/config/sync', $options);
    }

    public function validateConfigAdminConfigValidatePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/config/validate', $options);
    }

    public function listCredentialsAdminConsumerCredentialsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/consumer-credentials', $options);
    }

    public function createCredentialAdminConsumerCredentialsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/consumer-credentials', $options);
    }

    public function deleteCredentialAdminConsumerCredentialsCredentialIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/consumer-credentials/{credential_id}', $options);
    }

    public function rotateCredentialAdminConsumerCredentialsCredentialIdRotatePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/consumer-credentials/{credential_id}/rotate', $options);
    }

    public function listConsumerGroupsAdminConsumerGroupsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/consumer-groups', $options);
    }

    public function createConsumerGroupAdminConsumerGroupsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/consumer-groups', $options);
    }

    public function deleteConsumerGroupAdminConsumerGroupsGroupIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/consumer-groups/{group_id}', $options);
    }

    public function getConsumerGroupAdminConsumerGroupsGroupIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/consumer-groups/{group_id}', $options);
    }

    public function updateConsumerGroupAdminConsumerGroupsGroupIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/consumer-groups/{group_id}', $options);
    }

    public function removeConsumerFromGroupAdminConsumerGroupsGroupIdConsumersConsumerIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/consumer-groups/{group_id}/consumers/{consumer_id}', $options);
    }

    public function assignConsumerToGroupAdminConsumerGroupsGroupIdConsumersConsumerIdPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/consumer-groups/{group_id}/consumers/{consumer_id}', $options);
    }

    public function listConsumersAdminConsumersGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/consumers', $options);
    }

    public function createConsumerAdminConsumersPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/consumers', $options);
    }

    public function listConsumerRealmsAdminConsumersRealmsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/consumers/realms', $options);
    }

    public function deleteConsumerAdminConsumersConsumerIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/consumers/{consumer_id}', $options);
    }

    public function getConsumerAdminConsumersConsumerIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/consumers/{consumer_id}', $options);
    }

    public function listCredentialsForConsumerAdminConsumersConsumerIdCredentialsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/consumers/{consumer_id}/credentials', $options);
    }

    public function createCredentialForConsumerAdminConsumersConsumerIdCredentialsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/consumers/{consumer_id}/credentials', $options);
    }

    public function listDrDrillsAdminDrDrillsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/dr-drills', $options);
    }

    public function createDrDrillAdminDrDrillsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/dr-drills', $options);
    }

    public function updateDrDrillAdminDrDrillsDrillIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/dr-drills/{drill_id}', $options);
    }

    public function listGatewayDrStatusesAdminDrStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/dr-status', $options);
    }

    public function identityStatusAdminEnterpriseIdentityGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/enterprise-identity', $options);
    }

    public function issueInvitationAdminEnterpriseIdentityInvitationsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/enterprise-identity/invitations', $options);
    }

    public function revokeInvitationAdminEnterpriseIdentityInvitationsInvitationIdRevokePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/enterprise-identity/invitations/{invitation_id}/revoke', $options);
    }

    public function deleteProviderAdminEnterpriseIdentityProviderDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/enterprise-identity/provider', $options);
    }

    public function upsertProviderAdminEnterpriseIdentityProviderPut(array $options = []): mixed
    {
        return $this->request('PUT', '/admin/enterprise-identity/provider', $options);
    }

    public function createScimTokenAdminEnterpriseIdentityScimTokensPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/enterprise-identity/scim-tokens', $options);
    }

    public function revokeScimTokenAdminEnterpriseIdentityScimTokensTokenIdRevokePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/enterprise-identity/scim-tokens/{token_id}/revoke', $options);
    }

    public function assignTenantPlanAdminEntitlementsAssignmentsTenantIdPut(array $options = []): mixed
    {
        return $this->request('PUT', '/admin/entitlements/assignments/{tenant_id}', $options);
    }

    public function entitlementCatalogAdminEntitlementsCatalogGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/entitlements/catalog', $options);
    }

    public function entitlementHistoryAdminEntitlementsHistoryGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/entitlements/history', $options);
    }

    public function deleteEntitlementOverrideAdminEntitlementsOverridesTenantIdFeatureKeyDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/entitlements/overrides/{tenant_id}/{feature_key}', $options);
    }

    public function setEntitlementOverrideAdminEntitlementsOverridesTenantIdFeatureKeyPut(array $options = []): mixed
    {
        return $this->request('PUT', '/admin/entitlements/overrides/{tenant_id}/{feature_key}', $options);
    }

    public function entitlementStatusAdminEntitlementsStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/entitlements/status', $options);
    }

    public function resetEntitlementUsageAdminEntitlementsUsageTenantIdFeatureKeyResetPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/entitlements/usage/{tenant_id}/{feature_key}/reset', $options);
    }

    public function listFederationsAdminFederationsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/federations', $options);
    }

    public function createFederationAdminFederationsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/federations', $options);
    }

    public function getFederationAdminFederationsFederationIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/federations/{federation_id}', $options);
    }

    public function listGatewaysAdminGatewaysGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways', $options);
    }

    public function createGatewayAdminGatewaysPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways', $options);
    }

    public function deleteGatewayAdminGatewaysGatewayIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}', $options);
    }

    public function getGatewayAdminGatewaysGatewayIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}', $options);
    }

    public function updateGatewayAdminGatewaysGatewayIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}', $options);
    }

    public function listAiGatewayConfigsAdminGatewaysGatewayIdAiGatewayConfigsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/ai-gateway/configs', $options);
    }

    public function createAiGatewayConfigAdminGatewaysGatewayIdAiGatewayConfigsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/ai-gateway/configs', $options);
    }

    public function deleteAiGatewayConfigAdminGatewaysGatewayIdAiGatewayConfigsConfigIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/ai-gateway/configs/{config_id}', $options);
    }

    public function getAiGatewayConfigAdminGatewaysGatewayIdAiGatewayConfigsConfigIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/ai-gateway/configs/{config_id}', $options);
    }

    public function updateAiGatewayConfigAdminGatewaysGatewayIdAiGatewayConfigsConfigIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/ai-gateway/configs/{config_id}', $options);
    }

    public function listAiGatewayLiveTelemetryAdminGatewaysGatewayIdAiGatewayTelemetryLiveGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/ai-gateway/telemetry/live', $options);
    }

    public function listAiGatewayTelemetryRequestsAdminGatewaysGatewayIdAiGatewayTelemetryRequestsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/ai-gateway/telemetry/requests', $options);
    }

    public function getAiGatewayTelemetrySummaryAdminGatewaysGatewayIdAiGatewayTelemetrySummaryGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/ai-gateway/telemetry/summary', $options);
    }

    public function listCaCertificatesAdminGatewaysGatewayIdCaCertificatesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/ca-certificates', $options);
    }

    public function createCaCertificateAdminGatewaysGatewayIdCaCertificatesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/ca-certificates', $options);
    }

    public function deleteCaCertificateAdminGatewaysGatewayIdCaCertificatesCaCertificateIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/ca-certificates/{ca_certificate_id}', $options);
    }

    public function getCaCertificateAdminGatewaysGatewayIdCaCertificatesCaCertificateIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/ca-certificates/{ca_certificate_id}', $options);
    }

    public function updateCaCertificateAdminGatewaysGatewayIdCaCertificatesCaCertificateIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/ca-certificates/{ca_certificate_id}', $options);
    }

    public function listCertificatesAdminGatewaysGatewayIdCertificatesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/certificates', $options);
    }

    public function createCertificateAdminGatewaysGatewayIdCertificatesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/certificates', $options);
    }

    public function deleteCertificateAdminGatewaysGatewayIdCertificatesCertIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/certificates/{cert_id}', $options);
    }

    public function getCertificateAdminGatewaysGatewayIdCertificatesCertIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/certificates/{cert_id}', $options);
    }

    public function updateCertificateAdminGatewaysGatewayIdCertificatesCertIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/certificates/{cert_id}', $options);
    }

    public function rotateCertificateAdminGatewaysGatewayIdCertificatesCertIdRotatePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/certificates/{cert_id}/rotate', $options);
    }

    public function listSnisForCertificateAdminGatewaysGatewayIdCertificatesCertificateIdSnisGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/certificates/{certificate_id}/snis', $options);
    }

    public function createSniForCertificateAdminGatewaysGatewayIdCertificatesCertificateIdSnisPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/certificates/{certificate_id}/snis', $options);
    }

    public function listCustomDomainsAdminGatewaysGatewayIdCustomDomainsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/custom-domains', $options);
    }

    public function createCustomDomainAdminGatewaysGatewayIdCustomDomainsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/custom-domains', $options);
    }

    public function deleteCustomDomainAdminGatewaysGatewayIdCustomDomainsDomainIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/custom-domains/{domain_id}', $options);
    }

    public function getCustomDomainAdminGatewaysGatewayIdCustomDomainsDomainIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/custom-domains/{domain_id}', $options);
    }

    public function rotateCustomDomainChallengeAdminGatewaysGatewayIdCustomDomainsDomainIdChallengePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/custom-domains/{domain_id}/challenge', $options);
    }

    public function renewCustomDomainAdminGatewaysGatewayIdCustomDomainsDomainIdRenewPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/custom-domains/{domain_id}/renew', $options);
    }

    public function retryCustomDomainIssuanceAdminGatewaysGatewayIdCustomDomainsDomainIdRetryPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/custom-domains/{domain_id}/retry', $options);
    }

    public function verifyCustomDomainAdminGatewaysGatewayIdCustomDomainsDomainIdVerifyPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/custom-domains/{domain_id}/verify', $options);
    }

    public function listDataPlanesAdminGatewaysGatewayIdDataPlanesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/data-planes', $options);
    }

    public function registerDataPlaneAdminGatewaysGatewayIdDataPlanesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes', $options);
    }

    public function planConfigRolloutAdminGatewaysGatewayIdDataPlanesConfigRolloutPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/config-rollout', $options);
    }

    public function pauseConfigRolloutAdminGatewaysGatewayIdDataPlanesConfigRolloutPausePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/config-rollout/pause', $options);
    }

    public function promoteConfigRolloutAdminGatewaysGatewayIdDataPlanesConfigRolloutPromotePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/config-rollout/promote', $options);
    }

    public function resumeConfigRolloutAdminGatewaysGatewayIdDataPlanesConfigRolloutResumePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/config-rollout/resume', $options);
    }

    public function rollbackConfigRolloutAdminGatewaysGatewayIdDataPlanesConfigRolloutRollbackPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/config-rollout/rollback', $options);
    }

    public function getConfigRolloutStatusAdminGatewaysGatewayIdDataPlanesConfigRolloutStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/data-planes/config-rollout/status', $options);
    }

    public function requestHotReloadAdminGatewaysGatewayIdDataPlanesHotReloadPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/hot-reload', $options);
    }

    public function markStaleDataPlanesOfflineAdminGatewaysGatewayIdDataPlanesOfflineStalePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/offline-stale', $options);
    }

    public function getDataPlaneAdminGatewaysGatewayIdDataPlanesNodeIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/data-planes/{node_id}', $options);
    }

    public function pullDataPlaneConfigAdminGatewaysGatewayIdDataPlanesNodeIdConfigGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/data-planes/{node_id}/config', $options);
    }

    public function heartbeatDataPlaneAdminGatewaysGatewayIdDataPlanesNodeIdHeartbeatPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/{node_id}/heartbeat', $options);
    }

    public function reportDataPlaneSyncStatusAdminGatewaysGatewayIdDataPlanesNodeIdSyncStatusPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/{node_id}/sync-status', $options);
    }

    public function recordDataPlaneTelemetryAdminGatewaysGatewayIdDataPlanesNodeIdTelemetryPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/data-planes/{node_id}/telemetry', $options);
    }

    public function upsertGatewayDrPolicyAdminGatewaysGatewayIdDrPolicyPut(array $options = []): mixed
    {
        return $this->request('PUT', '/admin/gateways/{gateway_id}/dr-policy', $options);
    }

    public function getGatewayDrStatusAdminGatewaysGatewayIdDrStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/dr-status', $options);
    }

    public function runGatewayMockChecksAdminGatewaysGatewayIdMockChecksPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/mock-checks', $options);
    }

    public function getGatewayOverviewAdminGatewaysGatewayIdOverviewGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/overview', $options);
    }

    public function beginGatewayPromotionAdminGatewaysGatewayIdPromotionsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/promotions', $options);
    }

    public function confirmGatewayPromotionAdminGatewaysGatewayIdPromotionsConfirmPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/promotions/confirm', $options);
    }

    public function listProtocolOperationsAdminGatewaysGatewayIdProtocolGatewayOperationsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/protocol-gateway/operations', $options);
    }

    public function listProtocolResourcesAdminGatewaysGatewayIdProtocolGatewayResourcesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/protocol-gateway/resources', $options);
    }

    public function createProtocolResourceAdminGatewaysGatewayIdProtocolGatewayResourcesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/protocol-gateway/resources', $options);
    }

    public function deleteProtocolResourceAdminGatewaysGatewayIdProtocolGatewayResourcesResourceIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/protocol-gateway/resources/{resource_id}', $options);
    }

    public function getProtocolResourceAdminGatewaysGatewayIdProtocolGatewayResourcesResourceIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/protocol-gateway/resources/{resource_id}', $options);
    }

    public function updateProtocolResourceAdminGatewaysGatewayIdProtocolGatewayResourcesResourceIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/protocol-gateway/resources/{resource_id}', $options);
    }

    public function listRedisConfigsAdminGatewaysGatewayIdRedisConfigsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/redis-configs', $options);
    }

    public function createRedisConfigAdminGatewaysGatewayIdRedisConfigsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/redis-configs', $options);
    }

    public function deleteRedisConfigAdminGatewaysGatewayIdRedisConfigsConfigIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/redis-configs/{config_id}', $options);
    }

    public function getRedisConfigAdminGatewaysGatewayIdRedisConfigsConfigIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/redis-configs/{config_id}', $options);
    }

    public function updateRedisConfigAdminGatewaysGatewayIdRedisConfigsConfigIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/redis-configs/{config_id}', $options);
    }

    public function recordReplicationEvidenceAdminGatewaysGatewayIdReplicationEvidencePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/replication-evidence', $options);
    }

    public function listRoutesAdminGatewaysGatewayIdRoutesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/routes', $options);
    }

    public function createRouteAdminGatewaysGatewayIdRoutesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/routes', $options);
    }

    public function deleteRouteAdminGatewaysGatewayIdRoutesRouteIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/routes/{route_id}', $options);
    }

    public function updateRouteAdminGatewaysGatewayIdRoutesRouteIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/routes/{route_id}', $options);
    }

    public function listServicesAdminGatewaysGatewayIdServicesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/services', $options);
    }

    public function createServiceAdminGatewaysGatewayIdServicesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/services', $options);
    }

    public function listRoutesForServiceAdminGatewaysGatewayIdServicesServiceIdOrNameRoutesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/services/{service_id_or_name}/routes', $options);
    }

    public function createRouteForServiceAdminGatewaysGatewayIdServicesServiceIdOrNameRoutesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/services/{service_id_or_name}/routes', $options);
    }

    public function deleteServiceAdminGatewaysGatewayIdServicesServiceIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/services/{service_id}', $options);
    }

    public function getServiceAdminGatewaysGatewayIdServicesServiceIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/services/{service_id}', $options);
    }

    public function updateServiceAdminGatewaysGatewayIdServicesServiceIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/services/{service_id}', $options);
    }

    public function listSnisAdminGatewaysGatewayIdSnisGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/snis', $options);
    }

    public function createSniAdminGatewaysGatewayIdSnisPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/snis', $options);
    }

    public function deleteSniAdminGatewaysGatewayIdSnisSniIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/snis/{sni_id}', $options);
    }

    public function getSniAdminGatewaysGatewayIdSnisSniIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/snis/{sni_id}', $options);
    }

    public function updateSniAdminGatewaysGatewayIdSnisSniIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/snis/{sni_id}', $options);
    }

    public function createTargetAdminGatewaysGatewayIdTargetsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/targets', $options);
    }

    public function listTargetsByUpstreamAdminGatewaysGatewayIdTargetsUpstreamUpstreamIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/targets/upstream/{upstream_id}', $options);
    }

    public function deleteTargetAdminGatewaysGatewayIdTargetsTargetIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/targets/{target_id}', $options);
    }

    public function getGatewayRecentTrafficAdminGatewaysGatewayIdTrafficRecentGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/traffic/recent', $options);
    }

    public function listUpstreamsAdminGatewaysGatewayIdUpstreamsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/upstreams', $options);
    }

    public function createUpstreamAdminGatewaysGatewayIdUpstreamsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/upstreams', $options);
    }

    public function deleteUpstreamAdminGatewaysGatewayIdUpstreamsUpstreamIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/upstreams/{upstream_id}', $options);
    }

    public function getUpstreamAdminGatewaysGatewayIdUpstreamsUpstreamIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/upstreams/{upstream_id}', $options);
    }

    public function updateUpstreamAdminGatewaysGatewayIdUpstreamsUpstreamIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/upstreams/{upstream_id}', $options);
    }

    public function listTargetsForUpstreamAdminGatewaysGatewayIdUpstreamsUpstreamIdTargetsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/upstreams/{upstream_id}/targets', $options);
    }

    public function createTargetForUpstreamAdminGatewaysGatewayIdUpstreamsUpstreamIdTargetsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/upstreams/{upstream_id}/targets', $options);
    }

    public function listVaultsAdminGatewaysGatewayIdVaultsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/vaults', $options);
    }

    public function createVaultAdminGatewaysGatewayIdVaultsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/gateways/{gateway_id}/vaults', $options);
    }

    public function deleteVaultAdminGatewaysGatewayIdVaultsVaultIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/gateways/{gateway_id}/vaults/{vault_id}', $options);
    }

    public function getVaultAdminGatewaysGatewayIdVaultsVaultIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/gateways/{gateway_id}/vaults/{vault_id}', $options);
    }

    public function updateVaultAdminGatewaysGatewayIdVaultsVaultIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/gateways/{gateway_id}/vaults/{vault_id}', $options);
    }

    public function listIntegrationsAdminIntegrationsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/integrations', $options);
    }

    public function installIntegrationAdminIntegrationsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/integrations', $options);
    }

    public function getIntegrationSyncAnalyticsAdminIntegrationsSyncAnalyticsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/integrations/sync-analytics', $options);
    }

    public function uninstallIntegrationAdminIntegrationsIntegrationIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/integrations/{integration_id}', $options);
    }

    public function updateIntegrationConfigAdminIntegrationsIntegrationIdConfigPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/integrations/{integration_id}/config', $options);
    }

    public function updateIntegrationStateAdminIntegrationsIntegrationIdStatePatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/integrations/{integration_id}/state', $options);
    }

    public function requestIntegrationSyncAdminIntegrationsIntegrationIdSyncPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/integrations/{integration_id}/sync', $options);
    }

    public function listIntegrationSyncHistoryAdminIntegrationsIntegrationIdSyncHistoryGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/integrations/{integration_id}/sync-history', $options);
    }

    public function retryIntegrationSyncOperationAdminIntegrationsIntegrationIdSyncOperationsOperationIdRetryPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/integrations/{integration_id}/sync-operations/{operation_id}/retry', $options);
    }

    public function listAutoscalingPoliciesAdminLifecycleAutoscalingPoliciesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/lifecycle/autoscaling-policies', $options);
    }

    public function upsertAutoscalingPolicyAdminLifecycleAutoscalingPoliciesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/lifecycle/autoscaling-policies', $options);
    }

    public function listConfigDriftSummariesAdminLifecycleDriftSummariesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/lifecycle/drift-summaries', $options);
    }

    public function detectConfigDriftAdminLifecycleDriftSummariesDetectPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/lifecycle/drift-summaries/detect', $options);
    }

    public function listLifecycleStatesAdminLifecycleStatesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/lifecycle/states', $options);
    }

    public function upsertLifecycleStateAdminLifecycleStatesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/lifecycle/states', $options);
    }

    public function listUpgradeOrchestrationsAdminLifecycleUpgradesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/lifecycle/upgrades', $options);
    }

    public function createUpgradeOrchestrationAdminLifecycleUpgradesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/lifecycle/upgrades', $options);
    }

    public function updateUpgradeOrchestrationAdminLifecycleUpgradesUpgradeIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/lifecycle/upgrades/{upgrade_id}', $options);
    }

    public function exportInvoiceAdminMeteringBillingInvoiceExportGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/metering-billing/invoice/export', $options);
    }

    public function createBillingLedgerSnapshotAdminMeteringBillingLedgerSnapshotsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/metering-billing/ledger/snapshots', $options);
    }

    public function getBillingLedgerSnapshotAdminMeteringBillingLedgerSnapshotsLedgerIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/metering-billing/ledger/snapshots/{ledger_id}', $options);
    }

    public function finalizeBillingLedgerSnapshotAdminMeteringBillingLedgerSnapshotsLedgerIdFinalizePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/metering-billing/ledger/snapshots/{ledger_id}/finalize', $options);
    }

    public function billingOperationsStatusAdminMeteringBillingOperationsStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/metering-billing/operations/status', $options);
    }

    public function closeBillingPeriodAdminMeteringBillingPeriodsClosePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/metering-billing/periods/close', $options);
    }

    public function getClosedBillingPeriodAdminMeteringBillingPeriodsPeriodIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/metering-billing/periods/{period_id}', $options);
    }

    public function meteringBillingSummaryAdminMeteringBillingSummaryGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/metering-billing/summary', $options);
    }

    public function listObservabilityAnomaliesAdminObservabilityAnomaliesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/observability/anomalies', $options);
    }

    public function createObservabilityEventAdminObservabilityEventsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/observability/events', $options);
    }

    public function getLiveObservabilityEventsAdminObservabilityLiveGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/observability/live', $options);
    }

    public function listObservabilityRequestsAdminObservabilityRequestsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/observability/requests', $options);
    }

    public function correlateObservabilityRequestAdminObservabilityRequestsRequestIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/observability/requests/{request_id}', $options);
    }

    public function getObservabilityRetentionAdminObservabilityRetentionGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/observability/retention', $options);
    }

    public function updateObservabilityRetentionAdminObservabilityRetentionPut(array $options = []): mixed
    {
        return $this->request('PUT', '/admin/observability/retention', $options);
    }

    public function getObservabilitySummaryAdminObservabilitySummaryGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/observability/summary', $options);
    }

    public function listOrganizationsAdminRbacOrganizationsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/rbac/organizations', $options);
    }

    public function createOrganizationAdminRbacOrganizationsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/rbac/organizations', $options);
    }

    public function deleteOrganizationAdminRbacOrganizationsOrganizationIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/rbac/organizations/{organization_id}', $options);
    }

    public function getOrganizationAdminRbacOrganizationsOrganizationIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/rbac/organizations/{organization_id}', $options);
    }

    public function updateOrganizationAdminRbacOrganizationsOrganizationIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/rbac/organizations/{organization_id}', $options);
    }

    public function getPermissionMatrixAdminRbacPermissionMatrixGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/rbac/permission-matrix', $options);
    }

    public function replacePermissionMatrixAdminRbacPermissionMatrixPut(array $options = []): mixed
    {
        return $this->request('PUT', '/admin/rbac/permission-matrix', $options);
    }

    public function listPermissionsAdminRbacPermissionsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/rbac/permissions', $options);
    }

    public function listCustomRolesAdminRbacRolesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/rbac/roles', $options);
    }

    public function createCustomRoleAdminRbacRolesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/rbac/roles', $options);
    }

    public function deleteCustomRoleAdminRbacRolesRoleIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/rbac/roles/{role_id}', $options);
    }

    public function getCustomRoleAdminRbacRolesRoleIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/rbac/roles/{role_id}', $options);
    }

    public function updateCustomRoleAdminRbacRolesRoleIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/rbac/roles/{role_id}', $options);
    }

    public function listTeamsAdminRbacTeamsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/rbac/teams', $options);
    }

    public function createTeamAdminRbacTeamsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/rbac/teams', $options);
    }

    public function deleteTeamAdminRbacTeamsTeamIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/rbac/teams/{team_id}', $options);
    }

    public function getTeamAdminRbacTeamsTeamIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/rbac/teams/{team_id}', $options);
    }

    public function updateTeamAdminRbacTeamsTeamIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/rbac/teams/{team_id}', $options);
    }

    public function listRealmsAdminRealmsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/realms', $options);
    }

    public function createRealmAdminRealmsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/realms', $options);
    }

    public function listRegionsAdminRegionsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/regions', $options);
    }

    public function createRegionAdminRegionsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/regions', $options);
    }

    public function getRegionAdminRegionsRegionIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/regions/{region_id}', $options);
    }

    public function recordRegionHealthAdminRegionsRegionIdHealthEvidencePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/regions/{region_id}/health-evidence', $options);
    }

    public function listGroupsAdminScimV2GroupsGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/scim/v2/Groups', $options);
    }

    public function createGroupAdminScimV2GroupsPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/scim/v2/Groups', $options);
    }

    public function deleteGroupAdminScimV2GroupsGroupIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/scim/v2/Groups/{group_id}', $options);
    }

    public function getGroupAdminScimV2GroupsGroupIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/scim/v2/Groups/{group_id}', $options);
    }

    public function patchGroupAdminScimV2GroupsGroupIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/scim/v2/Groups/{group_id}', $options);
    }

    public function replaceGroupAdminScimV2GroupsGroupIdPut(array $options = []): mixed
    {
        return $this->request('PUT', '/admin/scim/v2/Groups/{group_id}', $options);
    }

    public function resourceTypesAdminScimV2ResourceTypesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/scim/v2/ResourceTypes', $options);
    }

    public function schemasAdminScimV2SchemasGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/scim/v2/Schemas', $options);
    }

    public function serviceProviderConfigAdminScimV2ServiceProviderConfigGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/scim/v2/ServiceProviderConfig', $options);
    }

    public function listUsersAdminScimV2UsersGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/scim/v2/Users', $options);
    }

    public function createUserAdminScimV2UsersPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/scim/v2/Users', $options);
    }

    public function deleteUserAdminScimV2UsersUserIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/scim/v2/Users/{user_id}', $options);
    }

    public function getUserAdminScimV2UsersUserIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/scim/v2/Users/{user_id}', $options);
    }

    public function patchUserAdminScimV2UsersUserIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/scim/v2/Users/{user_id}', $options);
    }

    public function replaceUserAdminScimV2UsersUserIdPut(array $options = []): mixed
    {
        return $this->request('PUT', '/admin/scim/v2/Users/{user_id}', $options);
    }

    public function listSlosAdminSlosGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/slos', $options);
    }

    public function createSloAdminSlosPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/slos', $options);
    }

    public function evaluateSlosAdminSlosEvaluatePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/slos/evaluate', $options);
    }

    public function deleteSloAdminSlosSloIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/slos/{slo_id}', $options);
    }

    public function getSloAdminSlosSloIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/slos/{slo_id}', $options);
    }

    public function updateSloAdminSlosSloIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/slos/{slo_id}', $options);
    }

    public function acknowledgeSloAlertAdminSlosSloIdAcknowledgePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/slos/{slo_id}/acknowledge', $options);
    }

    public function evaluateSloAdminSlosSloIdEvaluatePost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/slos/{slo_id}/evaluate', $options);
    }

    public function getSloTimelineAdminSlosSloIdTimelineGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/slos/{slo_id}/timeline', $options);
    }

    public function listWorkspacesAdminWorkspacesGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/workspaces', $options);
    }

    public function createWorkspaceAdminWorkspacesPost(array $options = []): mixed
    {
        return $this->request('POST', '/admin/workspaces', $options);
    }

    public function deleteWorkspaceAdminWorkspacesWorkspaceIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/admin/workspaces/{workspace_id}', $options);
    }

    public function getWorkspaceAdminWorkspacesWorkspaceIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/admin/workspaces/{workspace_id}', $options);
    }

    public function updateWorkspaceAdminWorkspacesWorkspaceIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/admin/workspaces/{workspace_id}', $options);
    }

    public function aiChatCompletionsAiV1ChatCompletionsPost(array $options = []): mixed
    {
        return $this->request('POST', '/ai/v1/chat/completions', $options);
    }

    public function listAdminApiTokensApiV1AdminApiTokensGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/api-tokens', $options);
    }

    public function createAdminApiTokenApiV1AdminApiTokensPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/api-tokens', $options);
    }

    public function revokeAdminApiTokenApiV1AdminApiTokensTokenIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/api-tokens/{token_id}', $options);
    }

    public function getAdminApiTokenApiV1AdminApiTokensTokenIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/api-tokens/{token_id}', $options);
    }

    public function listAuditsApiV1AdminAuditsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/audits/', $options);
    }

    public function listBackgroundJobsApiV1AdminBackgroundJobsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/background-jobs', $options);
    }

    public function backgroundWorkerHealthApiV1AdminBackgroundJobsHealthGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/background-jobs/health', $options);
    }

    public function getBackgroundJobApiV1AdminBackgroundJobsJobIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/background-jobs/{job_id}', $options);
    }

    public function cancelBackgroundJobApiV1AdminBackgroundJobsJobIdCancelPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/background-jobs/{job_id}/cancel', $options);
    }

    public function replayBackgroundJobApiV1AdminBackgroundJobsJobIdReplayPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/background-jobs/{job_id}/replay', $options);
    }

    public function diffConfigApiV1AdminConfigDiffPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/config/diff', $options);
    }

    public function exportConfigApiV1AdminConfigExportGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/config/export', $options);
    }

    public function importConfigApiV1AdminConfigImportPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/config/import', $options);
    }

    public function listConfigSnapshotsApiV1AdminConfigSnapshotsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/config/snapshots', $options);
    }

    public function createConfigSnapshotApiV1AdminConfigSnapshotsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/config/snapshots', $options);
    }

    public function rollbackConfigSnapshotApiV1AdminConfigSnapshotsSnapshotIdRollbackPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/config/snapshots/{snapshot_id}/rollback', $options);
    }

    public function syncConfigApiV1AdminConfigSyncPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/config/sync', $options);
    }

    public function validateConfigApiV1AdminConfigValidatePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/config/validate', $options);
    }

    public function listCredentialsApiV1AdminConsumerCredentialsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/consumer-credentials', $options);
    }

    public function createCredentialApiV1AdminConsumerCredentialsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/consumer-credentials', $options);
    }

    public function deleteCredentialApiV1AdminConsumerCredentialsCredentialIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/consumer-credentials/{credential_id}', $options);
    }

    public function rotateCredentialApiV1AdminConsumerCredentialsCredentialIdRotatePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/consumer-credentials/{credential_id}/rotate', $options);
    }

    public function listConsumerGroupsApiV1AdminConsumerGroupsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/consumer-groups', $options);
    }

    public function createConsumerGroupApiV1AdminConsumerGroupsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/consumer-groups', $options);
    }

    public function deleteConsumerGroupApiV1AdminConsumerGroupsGroupIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/consumer-groups/{group_id}', $options);
    }

    public function getConsumerGroupApiV1AdminConsumerGroupsGroupIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/consumer-groups/{group_id}', $options);
    }

    public function updateConsumerGroupApiV1AdminConsumerGroupsGroupIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/consumer-groups/{group_id}', $options);
    }

    public function removeConsumerFromGroupApiV1AdminConsumerGroupsGroupIdConsumersConsumerIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/consumer-groups/{group_id}/consumers/{consumer_id}', $options);
    }

    public function assignConsumerToGroupApiV1AdminConsumerGroupsGroupIdConsumersConsumerIdPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/consumer-groups/{group_id}/consumers/{consumer_id}', $options);
    }

    public function listConsumersApiV1AdminConsumersGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/consumers', $options);
    }

    public function createConsumerApiV1AdminConsumersPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/consumers', $options);
    }

    public function listConsumerRealmsApiV1AdminConsumersRealmsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/consumers/realms', $options);
    }

    public function deleteConsumerApiV1AdminConsumersConsumerIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/consumers/{consumer_id}', $options);
    }

    public function getConsumerApiV1AdminConsumersConsumerIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/consumers/{consumer_id}', $options);
    }

    public function listCredentialsForConsumerApiV1AdminConsumersConsumerIdCredentialsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/consumers/{consumer_id}/credentials', $options);
    }

    public function createCredentialForConsumerApiV1AdminConsumersConsumerIdCredentialsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/consumers/{consumer_id}/credentials', $options);
    }

    public function listDrDrillsApiV1AdminDrDrillsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/dr-drills', $options);
    }

    public function createDrDrillApiV1AdminDrDrillsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/dr-drills', $options);
    }

    public function updateDrDrillApiV1AdminDrDrillsDrillIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/dr-drills/{drill_id}', $options);
    }

    public function listGatewayDrStatusesApiV1AdminDrStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/dr-status', $options);
    }

    public function identityStatusApiV1AdminEnterpriseIdentityGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/enterprise-identity', $options);
    }

    public function issueInvitationApiV1AdminEnterpriseIdentityInvitationsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/enterprise-identity/invitations', $options);
    }

    public function revokeInvitationApiV1AdminEnterpriseIdentityInvitationsInvitationIdRevokePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/enterprise-identity/invitations/{invitation_id}/revoke', $options);
    }

    public function deleteProviderApiV1AdminEnterpriseIdentityProviderDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/enterprise-identity/provider', $options);
    }

    public function upsertProviderApiV1AdminEnterpriseIdentityProviderPut(array $options = []): mixed
    {
        return $this->request('PUT', '/api/v1/admin/enterprise-identity/provider', $options);
    }

    public function createScimTokenApiV1AdminEnterpriseIdentityScimTokensPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/enterprise-identity/scim-tokens', $options);
    }

    public function revokeScimTokenApiV1AdminEnterpriseIdentityScimTokensTokenIdRevokePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/enterprise-identity/scim-tokens/{token_id}/revoke', $options);
    }

    public function assignTenantPlanApiV1AdminEntitlementsAssignmentsTenantIdPut(array $options = []): mixed
    {
        return $this->request('PUT', '/api/v1/admin/entitlements/assignments/{tenant_id}', $options);
    }

    public function entitlementCatalogApiV1AdminEntitlementsCatalogGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/entitlements/catalog', $options);
    }

    public function entitlementHistoryApiV1AdminEntitlementsHistoryGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/entitlements/history', $options);
    }

    public function deleteEntitlementOverrideApiV1AdminEntitlementsOverridesTenantIdFeatureKeyDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/entitlements/overrides/{tenant_id}/{feature_key}', $options);
    }

    public function setEntitlementOverrideApiV1AdminEntitlementsOverridesTenantIdFeatureKeyPut(array $options = []): mixed
    {
        return $this->request('PUT', '/api/v1/admin/entitlements/overrides/{tenant_id}/{feature_key}', $options);
    }

    public function entitlementStatusApiV1AdminEntitlementsStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/entitlements/status', $options);
    }

    public function resetEntitlementUsageApiV1AdminEntitlementsUsageTenantIdFeatureKeyResetPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/entitlements/usage/{tenant_id}/{feature_key}/reset', $options);
    }

    public function listFederationsApiV1AdminFederationsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/federations', $options);
    }

    public function createFederationApiV1AdminFederationsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/federations', $options);
    }

    public function getFederationApiV1AdminFederationsFederationIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/federations/{federation_id}', $options);
    }

    public function listGatewaysApiV1AdminGatewaysGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways', $options);
    }

    public function createGatewayApiV1AdminGatewaysPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways', $options);
    }

    public function deleteGatewayApiV1AdminGatewaysGatewayIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}', $options);
    }

    public function getGatewayApiV1AdminGatewaysGatewayIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}', $options);
    }

    public function updateGatewayApiV1AdminGatewaysGatewayIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}', $options);
    }

    public function listAiGatewayConfigsApiV1AdminGatewaysGatewayIdAiGatewayConfigsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/ai-gateway/configs', $options);
    }

    public function createAiGatewayConfigApiV1AdminGatewaysGatewayIdAiGatewayConfigsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/ai-gateway/configs', $options);
    }

    public function deleteAiGatewayConfigApiV1AdminGatewaysGatewayIdAiGatewayConfigsConfigIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/ai-gateway/configs/{config_id}', $options);
    }

    public function getAiGatewayConfigApiV1AdminGatewaysGatewayIdAiGatewayConfigsConfigIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/ai-gateway/configs/{config_id}', $options);
    }

    public function updateAiGatewayConfigApiV1AdminGatewaysGatewayIdAiGatewayConfigsConfigIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/ai-gateway/configs/{config_id}', $options);
    }

    public function listAiGatewayLiveTelemetryApiV1AdminGatewaysGatewayIdAiGatewayTelemetryLiveGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/ai-gateway/telemetry/live', $options);
    }

    public function listAiGatewayTelemetryRequestsApiV1AdminGatewaysGatewayIdAiGatewayTelemetryRequestsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/ai-gateway/telemetry/requests', $options);
    }

    public function getAiGatewayTelemetrySummaryApiV1AdminGatewaysGatewayIdAiGatewayTelemetrySummaryGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/ai-gateway/telemetry/summary', $options);
    }

    public function listCaCertificatesApiV1AdminGatewaysGatewayIdCaCertificatesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/ca-certificates', $options);
    }

    public function createCaCertificateApiV1AdminGatewaysGatewayIdCaCertificatesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/ca-certificates', $options);
    }

    public function deleteCaCertificateApiV1AdminGatewaysGatewayIdCaCertificatesCaCertificateIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/ca-certificates/{ca_certificate_id}', $options);
    }

    public function getCaCertificateApiV1AdminGatewaysGatewayIdCaCertificatesCaCertificateIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/ca-certificates/{ca_certificate_id}', $options);
    }

    public function updateCaCertificateApiV1AdminGatewaysGatewayIdCaCertificatesCaCertificateIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/ca-certificates/{ca_certificate_id}', $options);
    }

    public function listCertificatesApiV1AdminGatewaysGatewayIdCertificatesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/certificates', $options);
    }

    public function createCertificateApiV1AdminGatewaysGatewayIdCertificatesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/certificates', $options);
    }

    public function deleteCertificateApiV1AdminGatewaysGatewayIdCertificatesCertIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/certificates/{cert_id}', $options);
    }

    public function getCertificateApiV1AdminGatewaysGatewayIdCertificatesCertIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/certificates/{cert_id}', $options);
    }

    public function updateCertificateApiV1AdminGatewaysGatewayIdCertificatesCertIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/certificates/{cert_id}', $options);
    }

    public function rotateCertificateApiV1AdminGatewaysGatewayIdCertificatesCertIdRotatePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/certificates/{cert_id}/rotate', $options);
    }

    public function listSnisForCertificateApiV1AdminGatewaysGatewayIdCertificatesCertificateIdSnisGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/certificates/{certificate_id}/snis', $options);
    }

    public function createSniForCertificateApiV1AdminGatewaysGatewayIdCertificatesCertificateIdSnisPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/certificates/{certificate_id}/snis', $options);
    }

    public function listCustomDomainsApiV1AdminGatewaysGatewayIdCustomDomainsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/custom-domains', $options);
    }

    public function createCustomDomainApiV1AdminGatewaysGatewayIdCustomDomainsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/custom-domains', $options);
    }

    public function deleteCustomDomainApiV1AdminGatewaysGatewayIdCustomDomainsDomainIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/custom-domains/{domain_id}', $options);
    }

    public function getCustomDomainApiV1AdminGatewaysGatewayIdCustomDomainsDomainIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/custom-domains/{domain_id}', $options);
    }

    public function rotateCustomDomainChallengeApiV1AdminGatewaysGatewayIdCustomDomainsDomainIdChallengePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/custom-domains/{domain_id}/challenge', $options);
    }

    public function renewCustomDomainApiV1AdminGatewaysGatewayIdCustomDomainsDomainIdRenewPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/custom-domains/{domain_id}/renew', $options);
    }

    public function retryCustomDomainIssuanceApiV1AdminGatewaysGatewayIdCustomDomainsDomainIdRetryPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/custom-domains/{domain_id}/retry', $options);
    }

    public function verifyCustomDomainApiV1AdminGatewaysGatewayIdCustomDomainsDomainIdVerifyPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/custom-domains/{domain_id}/verify', $options);
    }

    public function listDataPlanesApiV1AdminGatewaysGatewayIdDataPlanesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/data-planes', $options);
    }

    public function registerDataPlaneApiV1AdminGatewaysGatewayIdDataPlanesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes', $options);
    }

    public function planConfigRolloutApiV1AdminGatewaysGatewayIdDataPlanesConfigRolloutPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/config-rollout', $options);
    }

    public function pauseConfigRolloutApiV1AdminGatewaysGatewayIdDataPlanesConfigRolloutPausePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/config-rollout/pause', $options);
    }

    public function promoteConfigRolloutApiV1AdminGatewaysGatewayIdDataPlanesConfigRolloutPromotePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/config-rollout/promote', $options);
    }

    public function resumeConfigRolloutApiV1AdminGatewaysGatewayIdDataPlanesConfigRolloutResumePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/config-rollout/resume', $options);
    }

    public function rollbackConfigRolloutApiV1AdminGatewaysGatewayIdDataPlanesConfigRolloutRollbackPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/config-rollout/rollback', $options);
    }

    public function getConfigRolloutStatusApiV1AdminGatewaysGatewayIdDataPlanesConfigRolloutStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/data-planes/config-rollout/status', $options);
    }

    public function requestHotReloadApiV1AdminGatewaysGatewayIdDataPlanesHotReloadPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/hot-reload', $options);
    }

    public function markStaleDataPlanesOfflineApiV1AdminGatewaysGatewayIdDataPlanesOfflineStalePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/offline-stale', $options);
    }

    public function getDataPlaneApiV1AdminGatewaysGatewayIdDataPlanesNodeIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/data-planes/{node_id}', $options);
    }

    public function pullDataPlaneConfigApiV1AdminGatewaysGatewayIdDataPlanesNodeIdConfigGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/data-planes/{node_id}/config', $options);
    }

    public function heartbeatDataPlaneApiV1AdminGatewaysGatewayIdDataPlanesNodeIdHeartbeatPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/{node_id}/heartbeat', $options);
    }

    public function reportDataPlaneSyncStatusApiV1AdminGatewaysGatewayIdDataPlanesNodeIdSyncStatusPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/{node_id}/sync-status', $options);
    }

    public function recordDataPlaneTelemetryApiV1AdminGatewaysGatewayIdDataPlanesNodeIdTelemetryPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/data-planes/{node_id}/telemetry', $options);
    }

    public function upsertGatewayDrPolicyApiV1AdminGatewaysGatewayIdDrPolicyPut(array $options = []): mixed
    {
        return $this->request('PUT', '/api/v1/admin/gateways/{gateway_id}/dr-policy', $options);
    }

    public function getGatewayDrStatusApiV1AdminGatewaysGatewayIdDrStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/dr-status', $options);
    }

    public function runGatewayMockChecksApiV1AdminGatewaysGatewayIdMockChecksPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/mock-checks', $options);
    }

    public function getGatewayOverviewApiV1AdminGatewaysGatewayIdOverviewGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/overview', $options);
    }

    public function beginGatewayPromotionApiV1AdminGatewaysGatewayIdPromotionsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/promotions', $options);
    }

    public function confirmGatewayPromotionApiV1AdminGatewaysGatewayIdPromotionsConfirmPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/promotions/confirm', $options);
    }

    public function listProtocolOperationsApiV1AdminGatewaysGatewayIdProtocolGatewayOperationsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/protocol-gateway/operations', $options);
    }

    public function listProtocolResourcesApiV1AdminGatewaysGatewayIdProtocolGatewayResourcesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/protocol-gateway/resources', $options);
    }

    public function createProtocolResourceApiV1AdminGatewaysGatewayIdProtocolGatewayResourcesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/protocol-gateway/resources', $options);
    }

    public function deleteProtocolResourceApiV1AdminGatewaysGatewayIdProtocolGatewayResourcesResourceIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/protocol-gateway/resources/{resource_id}', $options);
    }

    public function getProtocolResourceApiV1AdminGatewaysGatewayIdProtocolGatewayResourcesResourceIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/protocol-gateway/resources/{resource_id}', $options);
    }

    public function updateProtocolResourceApiV1AdminGatewaysGatewayIdProtocolGatewayResourcesResourceIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/protocol-gateway/resources/{resource_id}', $options);
    }

    public function listRedisConfigsApiV1AdminGatewaysGatewayIdRedisConfigsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/redis-configs', $options);
    }

    public function createRedisConfigApiV1AdminGatewaysGatewayIdRedisConfigsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/redis-configs', $options);
    }

    public function deleteRedisConfigApiV1AdminGatewaysGatewayIdRedisConfigsConfigIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/redis-configs/{config_id}', $options);
    }

    public function getRedisConfigApiV1AdminGatewaysGatewayIdRedisConfigsConfigIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/redis-configs/{config_id}', $options);
    }

    public function updateRedisConfigApiV1AdminGatewaysGatewayIdRedisConfigsConfigIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/redis-configs/{config_id}', $options);
    }

    public function recordReplicationEvidenceApiV1AdminGatewaysGatewayIdReplicationEvidencePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/replication-evidence', $options);
    }

    public function listRoutesApiV1AdminGatewaysGatewayIdRoutesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/routes', $options);
    }

    public function createRouteApiV1AdminGatewaysGatewayIdRoutesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/routes', $options);
    }

    public function deleteRouteApiV1AdminGatewaysGatewayIdRoutesRouteIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/routes/{route_id}', $options);
    }

    public function updateRouteApiV1AdminGatewaysGatewayIdRoutesRouteIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/routes/{route_id}', $options);
    }

    public function listServicesApiV1AdminGatewaysGatewayIdServicesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/services', $options);
    }

    public function createServiceApiV1AdminGatewaysGatewayIdServicesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/services', $options);
    }

    public function listRoutesForServiceApiV1AdminGatewaysGatewayIdServicesServiceIdOrNameRoutesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/services/{service_id_or_name}/routes', $options);
    }

    public function createRouteForServiceApiV1AdminGatewaysGatewayIdServicesServiceIdOrNameRoutesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/services/{service_id_or_name}/routes', $options);
    }

    public function deleteServiceApiV1AdminGatewaysGatewayIdServicesServiceIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/services/{service_id}', $options);
    }

    public function getServiceApiV1AdminGatewaysGatewayIdServicesServiceIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/services/{service_id}', $options);
    }

    public function updateServiceApiV1AdminGatewaysGatewayIdServicesServiceIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/services/{service_id}', $options);
    }

    public function listSnisApiV1AdminGatewaysGatewayIdSnisGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/snis', $options);
    }

    public function createSniApiV1AdminGatewaysGatewayIdSnisPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/snis', $options);
    }

    public function deleteSniApiV1AdminGatewaysGatewayIdSnisSniIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/snis/{sni_id}', $options);
    }

    public function getSniApiV1AdminGatewaysGatewayIdSnisSniIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/snis/{sni_id}', $options);
    }

    public function updateSniApiV1AdminGatewaysGatewayIdSnisSniIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/snis/{sni_id}', $options);
    }

    public function createTargetApiV1AdminGatewaysGatewayIdTargetsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/targets', $options);
    }

    public function listTargetsByUpstreamApiV1AdminGatewaysGatewayIdTargetsUpstreamUpstreamIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/targets/upstream/{upstream_id}', $options);
    }

    public function deleteTargetApiV1AdminGatewaysGatewayIdTargetsTargetIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/targets/{target_id}', $options);
    }

    public function getGatewayRecentTrafficApiV1AdminGatewaysGatewayIdTrafficRecentGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/traffic/recent', $options);
    }

    public function listUpstreamsApiV1AdminGatewaysGatewayIdUpstreamsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/upstreams', $options);
    }

    public function createUpstreamApiV1AdminGatewaysGatewayIdUpstreamsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/upstreams', $options);
    }

    public function deleteUpstreamApiV1AdminGatewaysGatewayIdUpstreamsUpstreamIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/upstreams/{upstream_id}', $options);
    }

    public function getUpstreamApiV1AdminGatewaysGatewayIdUpstreamsUpstreamIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/upstreams/{upstream_id}', $options);
    }

    public function updateUpstreamApiV1AdminGatewaysGatewayIdUpstreamsUpstreamIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/upstreams/{upstream_id}', $options);
    }

    public function listTargetsForUpstreamApiV1AdminGatewaysGatewayIdUpstreamsUpstreamIdTargetsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/upstreams/{upstream_id}/targets', $options);
    }

    public function createTargetForUpstreamApiV1AdminGatewaysGatewayIdUpstreamsUpstreamIdTargetsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/upstreams/{upstream_id}/targets', $options);
    }

    public function listVaultsApiV1AdminGatewaysGatewayIdVaultsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/vaults', $options);
    }

    public function createVaultApiV1AdminGatewaysGatewayIdVaultsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/gateways/{gateway_id}/vaults', $options);
    }

    public function deleteVaultApiV1AdminGatewaysGatewayIdVaultsVaultIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/gateways/{gateway_id}/vaults/{vault_id}', $options);
    }

    public function getVaultApiV1AdminGatewaysGatewayIdVaultsVaultIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/gateways/{gateway_id}/vaults/{vault_id}', $options);
    }

    public function updateVaultApiV1AdminGatewaysGatewayIdVaultsVaultIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/gateways/{gateway_id}/vaults/{vault_id}', $options);
    }

    public function listIntegrationsApiV1AdminIntegrationsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/integrations', $options);
    }

    public function installIntegrationApiV1AdminIntegrationsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/integrations', $options);
    }

    public function getIntegrationSyncAnalyticsApiV1AdminIntegrationsSyncAnalyticsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/integrations/sync-analytics', $options);
    }

    public function uninstallIntegrationApiV1AdminIntegrationsIntegrationIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/integrations/{integration_id}', $options);
    }

    public function updateIntegrationConfigApiV1AdminIntegrationsIntegrationIdConfigPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/integrations/{integration_id}/config', $options);
    }

    public function updateIntegrationStateApiV1AdminIntegrationsIntegrationIdStatePatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/integrations/{integration_id}/state', $options);
    }

    public function requestIntegrationSyncApiV1AdminIntegrationsIntegrationIdSyncPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/integrations/{integration_id}/sync', $options);
    }

    public function listIntegrationSyncHistoryApiV1AdminIntegrationsIntegrationIdSyncHistoryGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/integrations/{integration_id}/sync-history', $options);
    }

    public function retryIntegrationSyncOperationApiV1AdminIntegrationsIntegrationIdSyncOperationsOperationIdRetryPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/integrations/{integration_id}/sync-operations/{operation_id}/retry', $options);
    }

    public function listAutoscalingPoliciesApiV1AdminLifecycleAutoscalingPoliciesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/lifecycle/autoscaling-policies', $options);
    }

    public function upsertAutoscalingPolicyApiV1AdminLifecycleAutoscalingPoliciesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/lifecycle/autoscaling-policies', $options);
    }

    public function listConfigDriftSummariesApiV1AdminLifecycleDriftSummariesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/lifecycle/drift-summaries', $options);
    }

    public function detectConfigDriftApiV1AdminLifecycleDriftSummariesDetectPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/lifecycle/drift-summaries/detect', $options);
    }

    public function listLifecycleStatesApiV1AdminLifecycleStatesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/lifecycle/states', $options);
    }

    public function upsertLifecycleStateApiV1AdminLifecycleStatesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/lifecycle/states', $options);
    }

    public function listUpgradeOrchestrationsApiV1AdminLifecycleUpgradesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/lifecycle/upgrades', $options);
    }

    public function createUpgradeOrchestrationApiV1AdminLifecycleUpgradesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/lifecycle/upgrades', $options);
    }

    public function updateUpgradeOrchestrationApiV1AdminLifecycleUpgradesUpgradeIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/lifecycle/upgrades/{upgrade_id}', $options);
    }

    public function exportInvoiceApiV1AdminMeteringBillingInvoiceExportGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/metering-billing/invoice/export', $options);
    }

    public function createBillingLedgerSnapshotApiV1AdminMeteringBillingLedgerSnapshotsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/metering-billing/ledger/snapshots', $options);
    }

    public function getBillingLedgerSnapshotApiV1AdminMeteringBillingLedgerSnapshotsLedgerIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/metering-billing/ledger/snapshots/{ledger_id}', $options);
    }

    public function finalizeBillingLedgerSnapshotApiV1AdminMeteringBillingLedgerSnapshotsLedgerIdFinalizePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/metering-billing/ledger/snapshots/{ledger_id}/finalize', $options);
    }

    public function billingOperationsStatusApiV1AdminMeteringBillingOperationsStatusGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/metering-billing/operations/status', $options);
    }

    public function closeBillingPeriodApiV1AdminMeteringBillingPeriodsClosePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/metering-billing/periods/close', $options);
    }

    public function getClosedBillingPeriodApiV1AdminMeteringBillingPeriodsPeriodIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/metering-billing/periods/{period_id}', $options);
    }

    public function meteringBillingSummaryApiV1AdminMeteringBillingSummaryGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/metering-billing/summary', $options);
    }

    public function listObservabilityAnomaliesApiV1AdminObservabilityAnomaliesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/observability/anomalies', $options);
    }

    public function createObservabilityEventApiV1AdminObservabilityEventsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/observability/events', $options);
    }

    public function getLiveObservabilityEventsApiV1AdminObservabilityLiveGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/observability/live', $options);
    }

    public function listObservabilityRequestsApiV1AdminObservabilityRequestsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/observability/requests', $options);
    }

    public function correlateObservabilityRequestApiV1AdminObservabilityRequestsRequestIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/observability/requests/{request_id}', $options);
    }

    public function getObservabilityRetentionApiV1AdminObservabilityRetentionGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/observability/retention', $options);
    }

    public function updateObservabilityRetentionApiV1AdminObservabilityRetentionPut(array $options = []): mixed
    {
        return $this->request('PUT', '/api/v1/admin/observability/retention', $options);
    }

    public function getObservabilitySummaryApiV1AdminObservabilitySummaryGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/observability/summary', $options);
    }

    public function listOrganizationsApiV1AdminRbacOrganizationsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/rbac/organizations', $options);
    }

    public function createOrganizationApiV1AdminRbacOrganizationsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/rbac/organizations', $options);
    }

    public function deleteOrganizationApiV1AdminRbacOrganizationsOrganizationIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/rbac/organizations/{organization_id}', $options);
    }

    public function getOrganizationApiV1AdminRbacOrganizationsOrganizationIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/rbac/organizations/{organization_id}', $options);
    }

    public function updateOrganizationApiV1AdminRbacOrganizationsOrganizationIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/rbac/organizations/{organization_id}', $options);
    }

    public function getPermissionMatrixApiV1AdminRbacPermissionMatrixGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/rbac/permission-matrix', $options);
    }

    public function replacePermissionMatrixApiV1AdminRbacPermissionMatrixPut(array $options = []): mixed
    {
        return $this->request('PUT', '/api/v1/admin/rbac/permission-matrix', $options);
    }

    public function listPermissionsApiV1AdminRbacPermissionsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/rbac/permissions', $options);
    }

    public function listCustomRolesApiV1AdminRbacRolesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/rbac/roles', $options);
    }

    public function createCustomRoleApiV1AdminRbacRolesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/rbac/roles', $options);
    }

    public function deleteCustomRoleApiV1AdminRbacRolesRoleIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/rbac/roles/{role_id}', $options);
    }

    public function getCustomRoleApiV1AdminRbacRolesRoleIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/rbac/roles/{role_id}', $options);
    }

    public function updateCustomRoleApiV1AdminRbacRolesRoleIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/rbac/roles/{role_id}', $options);
    }

    public function listTeamsApiV1AdminRbacTeamsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/rbac/teams', $options);
    }

    public function createTeamApiV1AdminRbacTeamsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/rbac/teams', $options);
    }

    public function deleteTeamApiV1AdminRbacTeamsTeamIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/rbac/teams/{team_id}', $options);
    }

    public function getTeamApiV1AdminRbacTeamsTeamIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/rbac/teams/{team_id}', $options);
    }

    public function updateTeamApiV1AdminRbacTeamsTeamIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/rbac/teams/{team_id}', $options);
    }

    public function listRealmsApiV1AdminRealmsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/realms', $options);
    }

    public function createRealmApiV1AdminRealmsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/realms', $options);
    }

    public function listRegionsApiV1AdminRegionsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/regions', $options);
    }

    public function createRegionApiV1AdminRegionsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/regions', $options);
    }

    public function getRegionApiV1AdminRegionsRegionIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/regions/{region_id}', $options);
    }

    public function recordRegionHealthApiV1AdminRegionsRegionIdHealthEvidencePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/regions/{region_id}/health-evidence', $options);
    }

    public function listGroupsApiV1AdminScimV2GroupsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/scim/v2/Groups', $options);
    }

    public function createGroupApiV1AdminScimV2GroupsPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/scim/v2/Groups', $options);
    }

    public function deleteGroupApiV1AdminScimV2GroupsGroupIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/scim/v2/Groups/{group_id}', $options);
    }

    public function getGroupApiV1AdminScimV2GroupsGroupIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/scim/v2/Groups/{group_id}', $options);
    }

    public function patchGroupApiV1AdminScimV2GroupsGroupIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/scim/v2/Groups/{group_id}', $options);
    }

    public function replaceGroupApiV1AdminScimV2GroupsGroupIdPut(array $options = []): mixed
    {
        return $this->request('PUT', '/api/v1/admin/scim/v2/Groups/{group_id}', $options);
    }

    public function resourceTypesApiV1AdminScimV2ResourceTypesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/scim/v2/ResourceTypes', $options);
    }

    public function schemasApiV1AdminScimV2SchemasGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/scim/v2/Schemas', $options);
    }

    public function serviceProviderConfigApiV1AdminScimV2ServiceProviderConfigGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/scim/v2/ServiceProviderConfig', $options);
    }

    public function listUsersApiV1AdminScimV2UsersGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/scim/v2/Users', $options);
    }

    public function createUserApiV1AdminScimV2UsersPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/scim/v2/Users', $options);
    }

    public function deleteUserApiV1AdminScimV2UsersUserIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/scim/v2/Users/{user_id}', $options);
    }

    public function getUserApiV1AdminScimV2UsersUserIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/scim/v2/Users/{user_id}', $options);
    }

    public function patchUserApiV1AdminScimV2UsersUserIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/scim/v2/Users/{user_id}', $options);
    }

    public function replaceUserApiV1AdminScimV2UsersUserIdPut(array $options = []): mixed
    {
        return $this->request('PUT', '/api/v1/admin/scim/v2/Users/{user_id}', $options);
    }

    public function listSlosApiV1AdminSlosGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/slos', $options);
    }

    public function createSloApiV1AdminSlosPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/slos', $options);
    }

    public function evaluateSlosApiV1AdminSlosEvaluatePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/slos/evaluate', $options);
    }

    public function deleteSloApiV1AdminSlosSloIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/slos/{slo_id}', $options);
    }

    public function getSloApiV1AdminSlosSloIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/slos/{slo_id}', $options);
    }

    public function updateSloApiV1AdminSlosSloIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/slos/{slo_id}', $options);
    }

    public function acknowledgeSloAlertApiV1AdminSlosSloIdAcknowledgePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/slos/{slo_id}/acknowledge', $options);
    }

    public function evaluateSloApiV1AdminSlosSloIdEvaluatePost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/slos/{slo_id}/evaluate', $options);
    }

    public function getSloTimelineApiV1AdminSlosSloIdTimelineGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/slos/{slo_id}/timeline', $options);
    }

    public function listWorkspacesApiV1AdminWorkspacesGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/workspaces', $options);
    }

    public function createWorkspaceApiV1AdminWorkspacesPost(array $options = []): mixed
    {
        return $this->request('POST', '/api/v1/admin/workspaces', $options);
    }

    public function deleteWorkspaceApiV1AdminWorkspacesWorkspaceIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/api/v1/admin/workspaces/{workspace_id}', $options);
    }

    public function getWorkspaceApiV1AdminWorkspacesWorkspaceIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/v1/admin/workspaces/{workspace_id}', $options);
    }

    public function updateWorkspaceApiV1AdminWorkspacesWorkspaceIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/api/v1/admin/workspaces/{workspace_id}', $options);
    }

    public function apiVersionsApiVersionsGet(array $options = []): mixed
    {
        return $this->request('GET', '/api/versions', $options);
    }

    public function requestEmailLoginCodeAuthEmailOtpRequestPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/email-otp/request', $options);
    }

    public function verifyEmailLoginCodeAuthEmailOtpVerifyPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/email-otp/verify', $options);
    }

    public function acceptInvitationAuthEnterpriseInvitationsAcceptPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/enterprise/invitations/accept', $options);
    }

    public function oidcCallbackAuthEnterpriseOidcCallbackGet(array $options = []): mixed
    {
        return $this->request('GET', '/auth/enterprise/oidc/callback', $options);
    }

    public function samlCallbackAuthEnterpriseSamlCallbackPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/enterprise/saml/callback', $options);
    }

    public function samlMetadataAuthEnterpriseSamlMetadataProviderIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/auth/enterprise/saml/metadata/{provider_id}', $options);
    }

    public function startEnterpriseLoginAuthEnterpriseStartPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/enterprise/start', $options);
    }

    public function loginUserAuthLoginPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/login', $options);
    }

    public function logoutUserAuthLogoutPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/logout', $options);
    }

    public function getCurrentUserInfoAuthMeGet(array $options = []): mixed
    {
        return $this->request('GET', '/auth/me', $options);
    }

    public function updateCurrentUserAuthMePut(array $options = []): mixed
    {
        return $this->request('PUT', '/auth/me', $options);
    }

    public function listOauthProvidersAuthOauthProvidersGet(array $options = []): mixed
    {
        return $this->request('GET', '/auth/oauth/providers', $options);
    }

    public function startOauthFlowAuthOauthProviderGet(array $options = []): mixed
    {
        return $this->request('GET', '/auth/oauth/{provider}', $options);
    }

    public function finishOauthFlowAuthOauthProviderCallbackGet(array $options = []): mixed
    {
        return $this->request('GET', '/auth/oauth/{provider}/callback', $options);
    }

    public function initiatePasskeyLoginAuthPasskeyLoginGet(array $options = []): mixed
    {
        return $this->request('GET', '/auth/passkey/login', $options);
    }

    public function requestPasswordResetCodeAuthPasswordForgotPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/password/forgot', $options);
    }

    public function confirmPasswordResetAuthPasswordResetPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/password/reset', $options);
    }

    public function refreshTokenAuthRefreshPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/refresh', $options);
    }

    public function registerUserAuthRegisterPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/register', $options);
    }

    public function getAllUsersAuthUsersGet(array $options = []): mixed
    {
        return $this->request('GET', '/auth/users', $options);
    }

    public function createTenantAdminAuthUsersAdminPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/users/admin', $options);
    }

    public function deleteUserByIdAuthUsersUserIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/auth/users/{user_id}', $options);
    }

    public function getUserByIdAuthUsersUserIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/auth/users/{user_id}', $options);
    }

    public function updateUserByIdAuthUsersUserIdPut(array $options = []): mixed
    {
        return $this->request('PUT', '/auth/users/{user_id}', $options);
    }

    public function resetUserPasswordAuthUsersUserIdResetPasswordPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/users/{user_id}/reset-password', $options);
    }

    public function changeUserRoleAuthUsersUserIdRolePost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/users/{user_id}/role', $options);
    }

    public function verifyTokenAuthVerifyTokenPost(array $options = []): mixed
    {
        return $this->request('POST', '/auth/verify-token', $options);
    }

    public function createUpstreamCreateUpstreamPost(array $options = []): mixed
    {
        return $this->request('POST', '/create-upstream', $options);
    }

    public function dashboardDashboardGet(array $options = []): mixed
    {
        return $this->request('GET', '/dashboard/', $options);
    }

    public function exportOpenapiExportOpenapiGet(array $options = []): mixed
    {
        return $this->request('GET', '/export-openapi', $options);
    }

    public function listGatewaysGatewaysGet(array $options = []): mixed
    {
        return $this->request('GET', '/gateways', $options);
    }

    public function createGatewayGatewaysPost(array $options = []): mixed
    {
        return $this->request('POST', '/gateways', $options);
    }

    public function importOpenapiImportOpenapiPost(array $options = []): mixed
    {
        return $this->request('POST', '/import-openapi', $options);
    }

    public function getPluginLogsLogsGet(array $options = []): mixed
    {
        return $this->request('GET', '/logs', $options);
    }

    public function getRecentLogsLogsRecentGet(array $options = []): mixed
    {
        return $this->request('GET', '/logs/recent', $options);
    }

    public function mcpDeleteSessionMcpResourceIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/mcp/{resource_id}', $options);
    }

    public function mcpServerStreamMcpResourceIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/mcp/{resource_id}', $options);
    }

    public function mcpStreamableHttpMcpResourceIdPost(array $options = []): mixed
    {
        return $this->request('POST', '/mcp/{resource_id}', $options);
    }

    public function metricsMetricsGet(array $options = []): mixed
    {
        return $this->request('GET', '/metrics', $options);
    }

    public function listPluginPackagesPluginPackagesGet(array $options = []): mixed
    {
        return $this->request('GET', '/plugin-packages', $options);
    }

    public function publishPluginPackagePluginPackagesPost(array $options = []): mixed
    {
        return $this->request('POST', '/plugin-packages', $options);
    }

    public function repairAllBuiltinPluginPackagesPluginPackagesRepairBuiltinsPost(array $options = []): mixed
    {
        return $this->request('POST', '/plugin-packages/repair-builtins', $options);
    }

    public function getPluginPackagePluginPackagesNameGet(array $options = []): mixed
    {
        return $this->request('GET', '/plugin-packages/{name}', $options);
    }

    public function installPluginPackagePluginPackagesNameInstallPost(array $options = []): mixed
    {
        return $this->request('POST', '/plugin-packages/{name}/install', $options);
    }

    public function repairBuiltinPluginPackagePluginPackagesNameRepairPost(array $options = []): mixed
    {
        return $this->request('POST', '/plugin-packages/{name}/repair', $options);
    }

    public function rollbackPluginPackagePluginPackagesNameRollbackPost(array $options = []): mixed
    {
        return $this->request('POST', '/plugin-packages/{name}/rollback', $options);
    }

    public function updatePluginPackagePluginPackagesNameUpdatePost(array $options = []): mixed
    {
        return $this->request('POST', '/plugin-packages/{name}/update', $options);
    }

    public function listPrivatePluginRegistriesPluginRegistriesGet(array $options = []): mixed
    {
        return $this->request('GET', '/plugin-registries', $options);
    }

    public function createPrivatePluginRegistryPluginRegistriesPost(array $options = []): mixed
    {
        return $this->request('POST', '/plugin-registries', $options);
    }

    public function syncPrivatePluginRegistryPackagePluginRegistriesRegistryIdPackagesNameSyncPost(array $options = []): mixed
    {
        return $this->request('POST', '/plugin-registries/{registry_id}/packages/{name}/sync', $options);
    }

    public function listPluginsPluginsGet(array $options = []): mixed
    {
        return $this->request('GET', '/plugins', $options);
    }

    public function createPluginPluginsPost(array $options = []): mixed
    {
        return $this->request('POST', '/plugins', $options);
    }

    public function updatePluginConfigPluginsIdConfigPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/plugins/{id}/config', $options);
    }

    public function togglePluginPluginsIdEnablePatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/plugins/{id}/enable', $options);
    }

    public function upsertPluginPluginsNamePut(array $options = []): mixed
    {
        return $this->request('PUT', '/plugins/{name}', $options);
    }

    public function deletePluginPluginsPluginIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/plugins/{plugin_id}', $options);
    }

    public function getPluginPluginsPluginIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/plugins/{plugin_id}', $options);
    }

    public function updatePluginConfigurationPluginsPluginIdConfigurationPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/plugins/{plugin_id}/configuration', $options);
    }

    public function portalApplicationsPortalApplicationsGet(array $options = []): mixed
    {
        return $this->request('GET', '/portal/applications', $options);
    }

    public function portalApproveApplicationPortalApplicationsApplicationIdApprovePost(array $options = []): mixed
    {
        return $this->request('POST', '/portal/applications/{application_id}/approve', $options);
    }

    public function portalRejectApplicationPortalApplicationsApplicationIdRejectPost(array $options = []): mixed
    {
        return $this->request('POST', '/portal/applications/{application_id}/reject', $options);
    }

    public function portalCatalogPortalCatalogGet(array $options = []): mixed
    {
        return $this->request('GET', '/portal/catalog', $options);
    }

    public function portalServiceDetailPortalServicesServiceIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/portal/services/{service_id}', $options);
    }

    public function portalRegisterApplicationPortalServicesServiceIdApplicationsPost(array $options = []): mixed
    {
        return $this->request('POST', '/portal/services/{service_id}/applications', $options);
    }

    public function portalServiceChangelogPortalServicesServiceIdChangelogGet(array $options = []): mixed
    {
        return $this->request('GET', '/portal/services/{service_id}/changelog', $options);
    }

    public function portalCreateChangelogPortalServicesServiceIdChangelogPost(array $options = []): mixed
    {
        return $this->request('POST', '/portal/services/{service_id}/changelog', $options);
    }

    public function portalServiceOpenapiPortalServicesServiceIdOpenapiGet(array $options = []): mixed
    {
        return $this->request('GET', '/portal/services/{service_id}/openapi', $options);
    }

    public function portalServiceVersionsPortalServicesServiceIdVersionsGet(array $options = []): mixed
    {
        return $this->request('GET', '/portal/services/{service_id}/versions', $options);
    }

    public function portalCreateServiceVersionPortalServicesServiceIdVersionsPost(array $options = []): mixed
    {
        return $this->request('POST', '/portal/services/{service_id}/versions', $options);
    }

    public function portalUpdateServiceVersionPortalServicesServiceIdVersionsVersionIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/portal/services/{service_id}/versions/{version_id}', $options);
    }

    public function portalExportServiceVersionSdkPortalServicesServiceIdVersionsVersionIdSdkGet(array $options = []): mixed
    {
        return $this->request('GET', '/portal/services/{service_id}/versions/{version_id}/sdk', $options);
    }

    public function portalThemePortalThemeGet(array $options = []): mixed
    {
        return $this->request('GET', '/portal/theme', $options);
    }

    public function portalUpdateThemePortalThemePut(array $options = []): mixed
    {
        return $this->request('PUT', '/portal/theme', $options);
    }

    public function reloadCacheReloadCacheGet(array $options = []): mixed
    {
        return $this->request('GET', '/reload-cache', $options);
    }

    public function getRoutersPathRoutersPathGet(array $options = []): mixed
    {
        return $this->request('GET', '/routers_path', $options);
    }

    public function listRoutesRoutesGet(array $options = []): mixed
    {
        return $this->request('GET', '/routes', $options);
    }

    public function createRouteRoutesPost(array $options = []): mixed
    {
        return $this->request('POST', '/routes', $options);
    }

    public function deleteRouteRoutesIdDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/routes/{id}', $options);
    }

    public function getRouteByIdRoutesIdGet(array $options = []): mixed
    {
        return $this->request('GET', '/routes/{id}', $options);
    }

    public function updateRouteRoutesIdPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/routes/{id}', $options);
    }

    public function listTenantsTenantsGet(array $options = []): mixed
    {
        return $this->request('GET', '/tenants/', $options);
    }

    public function createTenantTenantsPost(array $options = []): mixed
    {
        return $this->request('POST', '/tenants/', $options);
    }

    public function getCurrentTenantTenantsCurrentGet(array $options = []): mixed
    {
        return $this->request('GET', '/tenants/current', $options);
    }

    public function deleteTenantTenantsSlugDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/tenants/{slug}', $options);
    }

    public function getTenantTenantsSlugGet(array $options = []): mixed
    {
        return $this->request('GET', '/tenants/{slug}', $options);
    }

    public function listTenantActivityTenantsSlugActivityGet(array $options = []): mixed
    {
        return $this->request('GET', '/tenants/{slug}/activity', $options);
    }

    public function deactivateTenantTenantsSlugDeactivatePatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/tenants/{slug}/deactivate', $options);
    }

    public function impersonateTenantTenantsSlugImpersonatePost(array $options = []): mixed
    {
        return $this->request('POST', '/tenants/{slug}/impersonate', $options);
    }

    public function listUpstreamsUpstreamsGet(array $options = []): mixed
    {
        return $this->request('GET', '/upstreams', $options);
    }

    public function deleteUpstreamUpstreamsPathDelete(array $options = []): mixed
    {
        return $this->request('DELETE', '/upstreams/{path}', $options);
    }

    public function getUpstreamByIdUpstreamsPathGet(array $options = []): mixed
    {
        return $this->request('GET', '/upstreams/{path}', $options);
    }

    public function updateUpstreamUpstreamsPathPatch(array $options = []): mixed
    {
        return $this->request('PATCH', '/upstreams/{path}', $options);
    }

    public function getUpstreamByNameUpstreamsNameGet(array $options = []): mixed
    {
        return $this->request('GET', '/upstreams_name', $options);
    }

    public function openaiCompatibleChatCompletionsV1ChatCompletionsPost(array $options = []): mixed
    {
        return $this->request('POST', '/v1/chat/completions', $options);
    }
}
