<?php
// GENERATED CODE -- DO NOT EDIT!
// source: cbws/sts/v1alpha1/workload_identity_pools.proto

namespace Cbws\Grpc\Sts\V1alpha1;

use Cbws\Grpc\Transport\ExtGrpcTransport;
use Cbws\Grpc\Transport\Transport;
use Cbws\Grpc\Transport\UnaryCall;

/**
 * Manages workload identity pools and the providers they trust.
 *
 * A workload identity pool lets workloads outside CBWS, such as CI jobs or
 * pods in a Kubernetes cluster, act as a service account without a key file.
 * A provider names one external token issuer and says which of its tokens the
 * pool accepts. A workload exchanges a token from that issuer at the security
 * token service for a short-lived CBWS token, and then asks IAM for a token of
 * a service account it may impersonate.
 *
 * `{project}` in a request accepts the project's id or its name. Responses
 * name the project by its name, such as `projects/my-project`, as the other
 * CBWS APIs do.
 *
 * Every method checks its permission on the project, and needs
 * `sts.cbws.cloud` enabled on the project.
 */
class WorkloadIdentityPoolServiceClient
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
     * Lists the workload identity pools of a project, by name. Requires
     * `sts.cbws.cloud/WorkloadIdentityPool/list` on the project.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\ListWorkloadIdentityPoolsResponse>
     */
    public function ListWorkloadIdentityPools(\Cbws\Grpc\Sts\V1alpha1\ListWorkloadIdentityPoolsRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/ListWorkloadIdentityPools', $argument, \Cbws\Grpc\Sts\V1alpha1\ListWorkloadIdentityPoolsResponse::class, $metadata, $options);
    }

    /**
     * Gets a workload identity pool. Requires
     * `sts.cbws.cloud/WorkloadIdentityPool/get` on the project.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool>
     */
    public function GetWorkloadIdentityPool(\Cbws\Grpc\Sts\V1alpha1\GetWorkloadIdentityPoolRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/GetWorkloadIdentityPool', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool::class, $metadata, $options);
    }

    /**
     * Creates a workload identity pool in a project. Requires
     * `sts.cbws.cloud/WorkloadIdentityPool/create` on the project.
     *
     * A pool trusts nothing until a provider is created in it.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool>
     */
    public function CreateWorkloadIdentityPool(\Cbws\Grpc\Sts\V1alpha1\CreateWorkloadIdentityPoolRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/CreateWorkloadIdentityPool', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool::class, $metadata, $options);
    }

    /**
     * Updates a workload identity pool. Requires
     * `sts.cbws.cloud/WorkloadIdentityPool/update` on the project.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool>
     */
    public function UpdateWorkloadIdentityPool(\Cbws\Grpc\Sts\V1alpha1\UpdateWorkloadIdentityPoolRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/UpdateWorkloadIdentityPool', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool::class, $metadata, $options);
    }

    /**
     * Deletes a workload identity pool and returns it in state
     * `STATE_DELETED`. Requires `sts.cbws.cloud/WorkloadIdentityPool/delete`
     * on the project.
     *
     * No token is exchanged through the pool from then on, whatever the state
     * of its providers. The pool and its providers are kept, so
     * [UndeleteWorkloadIdentityPool][cbws.sts.v1alpha1.WorkloadIdentityPoolService.UndeleteWorkloadIdentityPool]
     * restores it as it was. Its name stays taken while it is kept.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool>
     */
    public function DeleteWorkloadIdentityPool(\Cbws\Grpc\Sts\V1alpha1\DeleteWorkloadIdentityPoolRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/DeleteWorkloadIdentityPool', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool::class, $metadata, $options);
    }

    /**
     * Restores a deleted workload identity pool. Requires
     * `sts.cbws.cloud/WorkloadIdentityPool/undelete` on the project.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool>
     */
    public function UndeleteWorkloadIdentityPool(\Cbws\Grpc\Sts\V1alpha1\UndeleteWorkloadIdentityPoolRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/UndeleteWorkloadIdentityPool', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityPool::class, $metadata, $options);
    }

    /**
     * Lists the providers of a workload identity pool, by name. Requires
     * `sts.cbws.cloud/WorkloadIdentityProvider/list` on the project.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\ListWorkloadIdentityProvidersResponse>
     */
    public function ListWorkloadIdentityProviders(\Cbws\Grpc\Sts\V1alpha1\ListWorkloadIdentityProvidersRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/ListWorkloadIdentityProviders', $argument, \Cbws\Grpc\Sts\V1alpha1\ListWorkloadIdentityProvidersResponse::class, $metadata, $options);
    }

    /**
     * Gets a workload identity provider. Requires
     * `sts.cbws.cloud/WorkloadIdentityProvider/get` on the project.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider>
     */
    public function GetWorkloadIdentityProvider(\Cbws\Grpc\Sts\V1alpha1\GetWorkloadIdentityProviderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/GetWorkloadIdentityProvider', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider::class, $metadata, $options);
    }

    /**
     * Creates a provider in a workload identity pool. Requires
     * `sts.cbws.cloud/WorkloadIdentityProvider/create` on the project.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider>
     */
    public function CreateWorkloadIdentityProvider(\Cbws\Grpc\Sts\V1alpha1\CreateWorkloadIdentityProviderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/CreateWorkloadIdentityProvider', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider::class, $metadata, $options);
    }

    /**
     * Updates a workload identity provider. Requires
     * `sts.cbws.cloud/WorkloadIdentityProvider/update` on the project.
     *
     * A change applies to the next exchange. Tokens that were already
     * exchanged stay valid until they expire.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider>
     */
    public function UpdateWorkloadIdentityProvider(\Cbws\Grpc\Sts\V1alpha1\UpdateWorkloadIdentityProviderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/UpdateWorkloadIdentityProvider', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider::class, $metadata, $options);
    }

    /**
     * Deletes a workload identity provider and returns it in state
     * `STATE_DELETED`. Requires
     * `sts.cbws.cloud/WorkloadIdentityProvider/delete` on the project.
     *
     * No token is exchanged through the provider from then on. The provider is
     * kept, so
     * [UndeleteWorkloadIdentityProvider][cbws.sts.v1alpha1.WorkloadIdentityPoolService.UndeleteWorkloadIdentityProvider]
     * restores it as it was. Its name stays taken while it is kept.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider>
     */
    public function DeleteWorkloadIdentityProvider(\Cbws\Grpc\Sts\V1alpha1\DeleteWorkloadIdentityProviderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/DeleteWorkloadIdentityProvider', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider::class, $metadata, $options);
    }

    /**
     * Restores a deleted workload identity provider. Requires
     * `sts.cbws.cloud/WorkloadIdentityProvider/undelete` on the project.
     *
     * @return UnaryCall<\Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider>
     */
    public function UndeleteWorkloadIdentityProvider(\Cbws\Grpc\Sts\V1alpha1\UndeleteWorkloadIdentityProviderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.sts.v1alpha1.WorkloadIdentityPoolService/UndeleteWorkloadIdentityProvider', $argument, \Cbws\Grpc\Sts\V1alpha1\WorkloadIdentityProvider::class, $metadata, $options);
    }
}
