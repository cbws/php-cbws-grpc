<?php
// GENERATED CODE -- DO NOT EDIT!
// source: cbws/service_management/service_control/v1alpha1/service_control.proto

namespace Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1;

use Cbws\Grpc\Transport\ExtGrpcTransport;
use Cbws\Grpc\Transport\Transport;
use Cbws\Grpc\Transport\UnaryCall;

/**
 * The API a service producer calls to run its service on the platform: it
 * checks and reports the operations its consumers make, debits rate limits,
 * and gets credentials for its service agents in consumer projects.
 */
class ServiceControlServiceClient
{
    private Transport $transport;

    /**
     * @param Transport|string     $transport a transport, or a hostname to dial over native gRPC
     * @param array<string, mixed> $opts      options for ExtGrpcTransport when $transport is a hostname
     */
    public function __construct(Transport|string $transport, array $opts = [])
    {
        $this->transport = $transport instanceof Transport
            ? $transport
            : new ExtGrpcTransport($transport, $opts);
    }

    public function getTransport(): Transport
    {
        return $this->transport;
    }

    public function close(): void
    {
        $this->transport->close();
    }

    /**
     * Checks whether an operation may proceed: that the consumer project has
     * the service enabled and, for a caller-named consumer, that the caller
     * may attribute requests to it. Call it before executing the operation.
     *
     * A refusal is returned as `check_errors` in a successful response, not
     * as an RPC error. The operation must not proceed when `check_errors` is
     * not empty.
     *
     * Requires `Service/check` on the service.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\CheckOperationResponse>
     */
    public function CheckOperation(\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\CheckOperationRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_control.v1alpha1.ServiceControlService/CheckOperation', $argument, \Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\CheckOperationResponse::class, $metadata, $options);
    }

    /**
     * Reports completed operations, with their metric values and log
     * entries. Call it after an operation is completed.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\ReportOperationResponse>
     */
    public function ReportOperation(\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\ReportOperationRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_control.v1alpha1.ServiceControlService/ReportOperation', $argument, \Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\ReportOperationResponse::class, $metadata, $options);
    }

    /**
     * Atomically debits short-duration (rate-limit) quota metrics. Unlike
     * CheckOperation, it must be called for every guarded request and its
     * result must never be cached. See MetricCost for which metrics belong
     * here and which in CheckOperation.
     *
     * On a server error, the caller must fail open and accept the request.
     *
     * Requires `Service/check` on the service.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\AllocateOperationResponse>
     */
    public function AllocateOperation(\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\AllocateOperationRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_control.v1alpha1.ServiceControlService/AllocateOperation', $argument, \Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\AllocateOperationResponse::class, $metadata, $options);
    }

    /**
     * Generates an OAuth 2.0 access token for the service agent in a consumer
     * project. Requires `Service/generateAccessToken` on the service.
     *
     * The service must be enabled in the consumer project and have service
     * agents configured (Service.service_agent_role), or the call fails with
     * FAILED_PRECONDITION.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\GenerateAccessTokenResponse>
     */
    public function GenerateAccessToken(\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\GenerateAccessTokenRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_control.v1alpha1.ServiceControlService/GenerateAccessToken', $argument, \Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\GenerateAccessTokenResponse::class, $metadata, $options);
    }

    /**
     * Generates an OpenID Connect ID token for the service agent in a consumer
     * project. Requires `Service/generateIdToken` on the service, under the
     * same preconditions as GenerateAccessToken.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\GenerateIdTokenResponse>
     */
    public function GenerateIdToken(\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\GenerateIdTokenRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_control.v1alpha1.ServiceControlService/GenerateIdToken', $argument, \Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\GenerateIdTokenResponse::class, $metadata, $options);
    }

    /**
     * Signs a JWT as the service agent in a consumer project. Requires
     * `Service/signJwt` on the service, under the same preconditions as
     * GenerateAccessToken.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\SignJwtResponse>
     */
    public function SignJwt(\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\SignJwtRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_control.v1alpha1.ServiceControlService/SignJwt', $argument, \Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\SignJwtResponse::class, $metadata, $options);
    }

    /**
     * Signs a blob as the service agent in a consumer project. Requires
     * `Service/signBlob` on the service, under the same preconditions as
     * GenerateAccessToken.
     *
     * The platform chooses the signing key. A caller that must name the key
     * inside the signed bytes, such as an SSH certificate authority, compares
     * the returned key_id with the key it named and signs again on a mismatch.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\SignBlobResponse>
     */
    public function SignBlob(\Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\SignBlobRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_control.v1alpha1.ServiceControlService/SignBlob', $argument, \Cbws\Grpc\ServiceManagement\ServiceControl\V1alpha1\SignBlobResponse::class, $metadata, $options);
    }
}
