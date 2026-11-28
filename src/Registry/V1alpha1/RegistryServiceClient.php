<?php
// GENERATED CODE -- DO NOT EDIT!
// source: cbws/registry/v1alpha1/registry.proto

namespace Cbws\Grpc\Registry\V1alpha1;

use Cbws\Grpc\Transport\ExtGrpcTransport;
use Cbws\Grpc\Transport\Transport;
use Cbws\Grpc\Transport\UnaryCall;

/**
 * Manages a project's container registry: its repositories, and the images and manifests in
 * them.
 *
 * Images are pushed, pulled and deleted with the OCI Distribution API at
 * `{region}.registry.cbws.cloud`, for example with `docker push`, not with this API.
 */
class RegistryServiceClient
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
     * Lists the repositories in a region, or in every region of a project.
     *
     * @return UnaryCall<\Cbws\Grpc\Registry\V1alpha1\ListRepositoriesResponse>
     */
    public function ListRepositories(\Cbws\Grpc\Registry\V1alpha1\ListRepositoriesRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/ListRepositories', $argument, \Cbws\Grpc\Registry\V1alpha1\ListRepositoriesResponse::class, $metadata, $options);
    }

    /**
     * Gets a repository.
     *
     * @return UnaryCall<\Cbws\Grpc\Registry\V1alpha1\Repository>
     */
    public function GetRepository(\Cbws\Grpc\Registry\V1alpha1\GetRepositoryRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/GetRepository', $argument, \Cbws\Grpc\Registry\V1alpha1\Repository::class, $metadata, $options);
    }

    /**
     * Creates a repository.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function CreateRepository(\Cbws\Grpc\Registry\V1alpha1\CreateRepositoryRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/CreateRepository', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Changes the description or the labels of a repository.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function UpdateRepository(\Cbws\Grpc\Registry\V1alpha1\UpdateRepositoryRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/UpdateRepository', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Deletes an empty repository, and its IAM policy with it, so a repository created later under
     * the same name starts without any of its bindings.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function DeleteRepository(\Cbws\Grpc\Registry\V1alpha1\DeleteRepositoryRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/DeleteRepository', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Gets the IAM policy of a repository. Requires
     * `registry.cbws.cloud/Repository/getIAMPolicy` on the repository.
     *
     * The `resource` is the resource name of a repository, such as
     * `projects/my-project-123/regions/nl-ein/repositories/releases`. A binding on a repository
     * applies to every image in it, and adds to what bindings on the project grant.
     *
     * A binding of the member `public` lets anyone pull the repository's images, including a client
     * that presents no credentials. Only pulling is ever granted that way, whatever the role.
     *
     * @return UnaryCall<\Cbws\Grpc\Iam\Policy\V1alpha1\Policy>
     */
    public function GetPolicy(\Cbws\Grpc\Iam\Policy\V1alpha1\GetPolicyRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/GetPolicy', $argument, \Cbws\Grpc\Iam\Policy\V1alpha1\Policy::class, $metadata, $options);
    }

    /**
     * Replaces the IAM policy of a repository. Requires
     * `registry.cbws.cloud/Repository/setIAMPolicy` on the repository. The accepted resources are
     * the same as for [GetPolicy][cbws.registry.v1alpha1.RegistryService.GetPolicy].
     *
     * @return UnaryCall<\Cbws\Grpc\Iam\Policy\V1alpha1\Policy>
     */
    public function SetPolicy(\Cbws\Grpc\Iam\Policy\V1alpha1\SetPolicyRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/SetPolicy', $argument, \Cbws\Grpc\Iam\Policy\V1alpha1\Policy::class, $metadata, $options);
    }

    /**
     * Returns which of the given permissions the caller has on a repository. The accepted resources
     * are the same as for [GetPolicy][cbws.registry.v1alpha1.RegistryService.GetPolicy].
     *
     * @return UnaryCall<\Cbws\Grpc\Iam\Policy\V1alpha1\TestPermissionsResponse>
     */
    public function TestPermissions(\Cbws\Grpc\Iam\Policy\V1alpha1\TestPermissionsRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/TestPermissions', $argument, \Cbws\Grpc\Iam\Policy\V1alpha1\TestPermissionsResponse::class, $metadata, $options);
    }

    /**
     * Lists the images in a repository.
     *
     * @return UnaryCall<\Cbws\Grpc\Registry\V1alpha1\ListImagesResponse>
     */
    public function ListImages(\Cbws\Grpc\Registry\V1alpha1\ListImagesRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/ListImages', $argument, \Cbws\Grpc\Registry\V1alpha1\ListImagesResponse::class, $metadata, $options);
    }

    /**
     * Gets an image.
     *
     * @return UnaryCall<\Cbws\Grpc\Registry\V1alpha1\Image>
     */
    public function GetImage(\Cbws\Grpc\Registry\V1alpha1\GetImageRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/GetImage', $argument, \Cbws\Grpc\Registry\V1alpha1\Image::class, $metadata, $options);
    }

    /**
     * Lists the manifests pushed to an image, most recently pushed first.
     *
     * @return UnaryCall<\Cbws\Grpc\Registry\V1alpha1\ListManifestsResponse>
     */
    public function ListManifests(\Cbws\Grpc\Registry\V1alpha1\ListManifestsRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/ListManifests', $argument, \Cbws\Grpc\Registry\V1alpha1\ListManifestsResponse::class, $metadata, $options);
    }

    /**
     * Gets a manifest, by its digest or by a tag.
     *
     * @return UnaryCall<\Cbws\Grpc\Registry\V1alpha1\Manifest>
     */
    public function GetManifest(\Cbws\Grpc\Registry\V1alpha1\GetManifestRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.registry.v1alpha1.RegistryService/GetManifest', $argument, \Cbws\Grpc\Registry\V1alpha1\Manifest::class, $metadata, $options);
    }
}
