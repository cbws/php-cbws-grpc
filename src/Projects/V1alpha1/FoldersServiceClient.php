<?php
// GENERATED CODE -- DO NOT EDIT!
// source: cbws/projects/v1alpha1/folders.proto

namespace Cbws\Grpc\Projects\V1alpha1;

use Cbws\Grpc\Transport\ExtGrpcTransport;
use Cbws\Grpc\Transport\Transport;
use Cbws\Grpc\Transport\UnaryCall;

/**
 * Manages folders, which group projects and other folders inside an
 * organization, and their IAM policies.
 *
 * Folders nest up to ten levels below an organization, and a parent holds at
 * most 300 folders directly.
 */
class FoldersServiceClient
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
     * Creates a folder and returns it. Requires
     * `projects.cbws.xyz/Folder/create` on the parent organization or folder.
     *
     * A display name already used by a sibling fails with ALREADY_EXISTS. A
     * folder that would be nested deeper than ten levels, or a parent that
     * already holds 300 folders, fails with FAILED_PRECONDITION.
     *
     * @return UnaryCall<\Cbws\Grpc\Projects\V1alpha1\Folder>
     */
    public function CreateFolder(\Cbws\Grpc\Projects\V1alpha1\CreateFolderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.projects.v1alpha1.FoldersService/CreateFolder', $argument, \Cbws\Grpc\Projects\V1alpha1\Folder::class, $metadata, $options);
    }

    /**
     * Lists the folders directly below an organization or a folder. Requires
     * `projects.cbws.xyz/Folder/list` on the parent.
     *
     * @return UnaryCall<\Cbws\Grpc\Projects\V1alpha1\ListFoldersResponse>
     */
    public function ListFolders(\Cbws\Grpc\Projects\V1alpha1\ListFoldersRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.projects.v1alpha1.FoldersService/ListFolders', $argument, \Cbws\Grpc\Projects\V1alpha1\ListFoldersResponse::class, $metadata, $options);
    }

    /**
     * Gets a folder. Requires `projects.cbws.xyz/Folder/get` on the folder.
     *
     * @return UnaryCall<\Cbws\Grpc\Projects\V1alpha1\Folder>
     */
    public function GetFolder(\Cbws\Grpc\Projects\V1alpha1\GetFolderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.projects.v1alpha1.FoldersService/GetFolder', $argument, \Cbws\Grpc\Projects\V1alpha1\Folder::class, $metadata, $options);
    }

    /**
     * Updates a folder and returns it. Requires
     * `projects.cbws.xyz/Folder/update` on the folder. Only the display name
     * can be changed; the parent changes with
     * [MoveFolder][cbws.projects.v1alpha1.FoldersService.MoveFolder].
     *
     * @return UnaryCall<\Cbws\Grpc\Projects\V1alpha1\Folder>
     */
    public function UpdateFolder(\Cbws\Grpc\Projects\V1alpha1\UpdateFolderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.projects.v1alpha1.FoldersService/UpdateFolder', $argument, \Cbws\Grpc\Projects\V1alpha1\Folder::class, $metadata, $options);
    }

    /**
     * Moves a folder, with everything inside it, below another organization
     * or folder in the same organization.
     *
     * Requires `projects.cbws.xyz/Folder/move` on the folder and
     * `projects.cbws.xyz/Folder/create` on the destination. Moving a folder
     * changes the policies everything inside it inherits, which is why both
     * ends are checked. A move below the folder itself or one of its
     * descendants fails with INVALID_ARGUMENT.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function MoveFolder(\Cbws\Grpc\Projects\V1alpha1\MoveFolderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.projects.v1alpha1.FoldersService/MoveFolder', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Deletes a folder. Requires `projects.cbws.xyz/Folder/delete` on the
     * folder.
     *
     * A folder that still holds a folder or a project cannot be deleted: the
     * call fails with FAILED_PRECONDITION.
     *
     * @return UnaryCall<\Cbws\Grpc\Longrunning\Operation>
     */
    public function DeleteFolder(\Cbws\Grpc\Projects\V1alpha1\DeleteFolderRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.projects.v1alpha1.FoldersService/DeleteFolder', $argument, \Cbws\Grpc\Longrunning\Operation::class, $metadata, $options);
    }

    /**
     * Gets the IAM policy of a folder. Requires
     * `projects.cbws.xyz/Folder/getIAMPolicy` on the folder. The `resource`
     * is the folder's resource name, such as `folders/{folder}`.
     *
     * @return UnaryCall<\Cbws\Grpc\Iam\Policy\V1alpha1\Policy>
     */
    public function GetPolicy(\Cbws\Grpc\Iam\Policy\V1alpha1\GetPolicyRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.projects.v1alpha1.FoldersService/GetPolicy', $argument, \Cbws\Grpc\Iam\Policy\V1alpha1\Policy::class, $metadata, $options);
    }

    /**
     * Replaces the IAM policy of a folder. Requires
     * `projects.cbws.xyz/Folder/setIAMPolicy` on the folder. The policy
     * applies to every folder and project inside it.
     *
     * @return UnaryCall<\Cbws\Grpc\Iam\Policy\V1alpha1\Policy>
     */
    public function SetPolicy(\Cbws\Grpc\Iam\Policy\V1alpha1\SetPolicyRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.projects.v1alpha1.FoldersService/SetPolicy', $argument, \Cbws\Grpc\Iam\Policy\V1alpha1\Policy::class, $metadata, $options);
    }

    /**
     * Returns which of the given permissions the caller has on a folder.
     *
     * @return UnaryCall<\Cbws\Grpc\Iam\Policy\V1alpha1\TestPermissionsResponse>
     */
    public function TestPermissions(\Cbws\Grpc\Iam\Policy\V1alpha1\TestPermissionsRequest $argument, array $metadata = [], array $options = []): UnaryCall
    {
        return $this->transport->unary('/cbws.projects.v1alpha1.FoldersService/TestPermissions', $argument, \Cbws\Grpc\Iam\Policy\V1alpha1\TestPermissionsResponse::class, $metadata, $options);
    }
}
