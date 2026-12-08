<?php
// GENERATED CODE -- DO NOT EDIT!
// source: cbws/service_management/service_management/v1alpha1/service_management.proto

namespace Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1;

use Cbws\Grpc\Transport\ExtGrpcTransport;
use Cbws\Grpc\Transport\Transport;
use Cbws\Grpc\Transport\UnaryCall;

/**
 * Registration of service definitions: the producer-facing half of Service
 * Management.
 *
 * Service Usage answers "may this project use this service"; this service
 * answers "does this service exist, who produces it, and what does enabling it
 * entail". Its resources are named `services/{service}`, which is the resource
 * the platform's IAM policies for a service are already attached to.
 */
class ServiceManagementServiceClient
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
     * Registers a service. The caller needs the create permission on the
     * producer project, and a name under a reserved suffix additionally needs
     * the reserved-namespace permission on the organization.
     *
     * Creation also makes the service's IAM resource inherit from its producer
     * project, so that whoever administers that project can set the new
     * service's policy. It writes no policy bindings of its own.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\Service>
     */
    public function CreateService(\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\CreateServiceRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/CreateService', $argument, \Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\Service::class, $metadata, $options);
    }

    /**
     * Returns a service definition. This is producer data: a consumer sees a
     * service through
     * [ServiceUsageService.ListServices][cbws.service_management.service_usage.v1alpha1.ServiceUsageService.ListServices]
     * instead.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\Service>
     */
    public function GetService(\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\GetServiceRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/GetService', $argument, \Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\Service::class, $metadata, $options);
    }

    /**
     * Lists service definitions, optionally limited to one producer project.
     *
     * Deliberately not mounted under `projects/* /services`, which is Service
     * Usage's consumer-facing collection.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ListServicesResponse>
     */
    public function ListServices(\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ListServicesRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/ListServices', $argument, \Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ListServicesResponse::class, $metadata, $options);
    }

    /**
     * Lists the projects a service is enabled in, ordered by project.
     *
     * For the service's producer, to act on every project it serves. The
     * caller needs the listConsumers permission on the service.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ListServiceConsumersResponse>
     */
    public function ListServiceConsumers(\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ListServiceConsumersRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/ListServiceConsumers', $argument, \Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ListServiceConsumersResponse::class, $metadata, $options);
    }

    /**
     * Updates a service definition. `service_name`, `producer_project` and
     * `service_agent_domain_label` are immutable; everything else may be
     * changed through the update mask.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\Service>
     */
    public function UpdateService(\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\UpdateServiceRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/UpdateService', $argument, \Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\Service::class, $metadata, $options);
    }

    /**
     * Removes a service definition.
     *
     * Refused while any project still has the service enabled, or while another
     * service declares it as a dependency. The IAM policy and resource are not
     * removed: that is IAM's data and deleting it is a separate, explicit act.
     *
     * @return UnaryCall<\Google\Protobuf\GPBEmpty>
     */
    public function DeleteService(\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\DeleteServiceRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/DeleteService', $argument, \Google\Protobuf\GPBEmpty::class, $metadata, $options);
    }

    /**
     * Submits a new service config version: the metrics, metric rules,
     * quota limits, monitored resources and billing a producer declares,
     * plus the service agent and dependency settings that Service also has.
     * The caller needs the manage-config permission on the parent service.
     *
     * A config is meant to be managed as code and applied from the
     * producer's deployment, not written by application code at runtime.
     *
     * Submission is whole-document: the new version replaces the previous
     * version entirely. There is no rollout step, so a submitted version is
     * live immediately. UpdateService also creates a new version when it
     * changes a field that ServiceConfig carries.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ServiceConfig>
     */
    public function CreateServiceConfig(\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\CreateServiceConfigRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/CreateServiceConfig', $argument, \Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ServiceConfig::class, $metadata, $options);
    }

    /**
     * Returns a service config version.
     *
     * `name`'s last segment may be the literal `latest` instead of a config
     * id, which resolves to the newest version for that service by
     * `create_time`: the active config.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ServiceConfig>
     */
    public function GetServiceConfig(\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\GetServiceConfigRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/GetServiceConfig', $argument, \Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ServiceConfig::class, $metadata, $options);
    }

    /**
     * Lists a service's config versions, newest first.
     *
     * @return UnaryCall<\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ListServiceConfigsResponse>
     */
    public function ListServiceConfigs(\Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ListServiceConfigsRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/ListServiceConfigs', $argument, \Cbws\Grpc\ServiceManagement\ServiceManagement\V1alpha1\ListServiceConfigsResponse::class, $metadata, $options);
    }

    /**
     * Returns the IAM policy of a service resource.
     *
     * Only service resources are accepted; any other resource is refused.
     *
     * A service has two policies. `services/{service}` names the definition
     * policy: who may administer the definition and who may bind the service
     * into a project. `services/{service}/globalPolicy` names the global
     * policy, which IAM stores as `//{service}/global` and whose bindings every
     * resource of that service inherits, in every consumer's project. The
     * second is a sub-resource rather than a flag so that a truncated or
     * mistyped name fails instead of quietly widening a definition-policy write
     * into a platform-wide one.
     *
     * @return UnaryCall<\Cbws\Grpc\Iam\Policy\V1alpha1\Policy>
     */
    public function GetPolicy(\Cbws\Grpc\Iam\Policy\V1alpha1\GetPolicyRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/GetPolicy', $argument, \Cbws\Grpc\Iam\Policy\V1alpha1\Policy::class, $metadata, $options);
    }

    /**
     * Replaces the IAM policy of a service resource. Replaces rather than
     * merges, so the caller has to carry forward the bindings it wants kept.
     *
     * Takes the same two resource shapes as GetPolicy. Replacement is worth
     * more care on the global policy: what is dropped there is not one
     * producer's access but a grant every resource of the service was
     * inheriting.
     *
     * @return UnaryCall<\Cbws\Grpc\Iam\Policy\V1alpha1\Policy>
     */
    public function SetPolicy(\Cbws\Grpc\Iam\Policy\V1alpha1\SetPolicyRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/SetPolicy', $argument, \Cbws\Grpc\Iam\Policy\V1alpha1\Policy::class, $metadata, $options);
    }

    /**
     * Returns which of the given permissions the caller holds on a service
     * resource.
     *
     * @return UnaryCall<\Cbws\Grpc\Iam\Policy\V1alpha1\TestPermissionsResponse>
     */
    public function TestPermissions(\Cbws\Grpc\Iam\Policy\V1alpha1\TestPermissionsRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.service_management.service_management.v1alpha1.ServiceManagementService/TestPermissions', $argument, \Cbws\Grpc\Iam\Policy\V1alpha1\TestPermissionsResponse::class, $metadata, $options);
    }
}
