<?php
// GENERATED CODE -- DO NOT EDIT!
// source: cbws/kubernetes/v1alpha1/kubernetes.proto

namespace Cbws\Grpc\Kubernetes\V1alpha1;

use Cbws\Grpc\Transport\ExtGrpcTransport;
use Cbws\Grpc\Transport\Transport;
use Cbws\Grpc\Transport\UnaryCall;

/**
 * Manages Kubernetes clusters, their node pools and their nodes.
 */
class KubernetesServiceClient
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
     * Lists the clusters in a region, or in every region of a project.
     *
     * @return UnaryCall<\Cbws\Grpc\Kubernetes\V1alpha1\ListClustersResponse>
     */
    public function ListClusters(\Cbws\Grpc\Kubernetes\V1alpha1\ListClustersRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/ListClusters', $argument, \Cbws\Grpc\Kubernetes\V1alpha1\ListClustersResponse::class, $metadata, $options);
    }

    /**
     * Gets a cluster.
     *
     * @return UnaryCall<\Cbws\Grpc\Kubernetes\V1alpha1\Cluster>
     */
    public function GetCluster(\Cbws\Grpc\Kubernetes\V1alpha1\GetClusterRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/GetCluster', $argument, \Cbws\Grpc\Kubernetes\V1alpha1\Cluster::class, $metadata, $options);
    }

    /**
     * Changes the Kubernetes version or the settings of a cluster.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function UpdateCluster(\Cbws\Grpc\Kubernetes\V1alpha1\UpdateClusterRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/UpdateCluster', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Lists the node pools of a cluster.
     *
     * @return UnaryCall<\Cbws\Grpc\Kubernetes\V1alpha1\ListNodePoolsResponse>
     */
    public function ListNodePools(\Cbws\Grpc\Kubernetes\V1alpha1\ListNodePoolsRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/ListNodePools', $argument, \Cbws\Grpc\Kubernetes\V1alpha1\ListNodePoolsResponse::class, $metadata, $options);
    }

    /**
     * Gets a node pool.
     *
     * @return UnaryCall<\Cbws\Grpc\Kubernetes\V1alpha1\NodePool>
     */
    public function GetNodePool(\Cbws\Grpc\Kubernetes\V1alpha1\GetNodePoolRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/GetNodePool', $argument, \Cbws\Grpc\Kubernetes\V1alpha1\NodePool::class, $metadata, $options);
    }

    /**
     * Adds a node pool to a cluster.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function CreateNodePool(\Cbws\Grpc\Kubernetes\V1alpha1\CreateNodePoolRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/CreateNodePool', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Changes the size, machine type, version, autoscaling or service account of
     * a node pool.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function UpdateNodePool(\Cbws\Grpc\Kubernetes\V1alpha1\UpdateNodePoolRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/UpdateNodePool', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Removes a node pool and its nodes from a cluster. The nodes are drained
     * first.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function DeleteNodePool(\Cbws\Grpc\Kubernetes\V1alpha1\DeleteNodePoolRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/DeleteNodePool', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Lists the nodes of a node pool, or of every node pool in a cluster.
     *
     * @return UnaryCall<\Cbws\Grpc\Kubernetes\V1alpha1\ListNodesResponse>
     */
    public function ListNodes(\Cbws\Grpc\Kubernetes\V1alpha1\ListNodesRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/ListNodes', $argument, \Cbws\Grpc\Kubernetes\V1alpha1\ListNodesResponse::class, $metadata, $options);
    }

    /**
     * Gets a node.
     *
     * @return UnaryCall<\Cbws\Grpc\Kubernetes\V1alpha1\Node>
     */
    public function GetNode(\Cbws\Grpc\Kubernetes\V1alpha1\GetNodeRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.kubernetes.v1alpha1.KubernetesService/GetNode', $argument, \Cbws\Grpc\Kubernetes\V1alpha1\Node::class, $metadata, $options);
    }
}
